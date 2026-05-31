# Profile Picture — Base64 Database Storage

## Why Base64 in the Database?

Platforms like **Railway, Render, Fly.io, and Heroku** use ephemeral (read-only) filesystems.
Any file written to disk during runtime is **deleted on every redeploy or container restart**.
Storing the image as a base64 string inside the database solves this permanently — the image
lives wherever your database lives, with zero dependency on the filesystem.

---

## How It Works

### Upload flow
1. User selects a JPEG or PNG (max 2 MB) on the Profile page
2. `ProfileController::update()` reads the raw bytes with `file_get_contents()`
3. The bytes are base64-encoded and prefixed with the data URI scheme:
   ```
   data:image/jpeg;base64,/9j/4AAQSkZJRgAB...
   ```
4. The full string is saved to `users.profile_picture_base64` (LONGTEXT)

### Display flow
Every view checks `profile_picture_base64` first:
```blade
@if($user->profile_picture_base64)
    <img src="{{ $user->profile_picture_base64 }}">
@else
    {{-- initials placeholder --}}
@endif
```
Because the `src` is a self-contained data URI, **no file on disk is needed**.

---

## Files Changed

| File | What changed |
|------|-------------|
| `database/migrations/2024_01_01_000004_add_profile_picture_base64_to_users_table.php` | Adds `profile_picture_base64 LONGTEXT NULL` column |
| `app/Models/User.php` | Added `profile_picture_base64` to `$fillable` |
| `app/Http/Controllers/ProfileController.php` | Converts upload to base64 data URI; removed Storage dependency |
| `resources/views/layouts/app.blade.php` | Topbar avatar uses `profile_picture_base64` |
| `resources/views/profile/show.blade.php` | Profile card uses `profile_picture_base64` |
| `resources/views/users/index.blade.php` | Users table avatar uses `profile_picture_base64` |
| `database/laut_medicine.sql` | Full SQL includes the new column |

The original `profile_picture` column is kept untouched for backward compatibility.

---

## Local Setup (XAMPP)

```bash
# 1. Import the database
#    Open phpMyAdmin → Import → select database/laut_medicine.sql

# 2. Set your DB password in .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laut_medicine
DB_USERNAME=root
DB_PASSWORD=your_password_here   # leave blank if no password

# 3. If the database already exists, just add the column:
#    Run in phpMyAdmin SQL tab:
ALTER TABLE users
    ADD COLUMN profile_picture_base64 LONGTEXT NULL AFTER profile_picture;

# 4. Or run the migration normally:
php artisan migrate

# 5. Start the server
php artisan serve
```

---

## Railway / Production Deployment

```bash
# Required environment variables on Railway dashboard:
APP_KEY=           # run: php artisan key:generate --show
APP_ENV=production
APP_DEBUG=false
DB_CONNECTION=mysql
DB_HOST=           # Railway MySQL host
DB_PORT=3306
DB_DATABASE=       # your Railway DB name
DB_USERNAME=       # your Railway DB user
DB_PASSWORD=       # your Railway DB password
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
FILESYSTEM_DISK=local
```

No S3 bucket, no external storage service, no API keys needed.

---

## Validation Rules

```php
'profile_picture' => 'nullable|image|mimes:jpeg,jpg,png|max:2048'
```

- Accepted formats: JPEG, JPG, PNG
- Maximum size: 2 MB (2048 KB)
- Field is optional — existing picture is kept if no new file is uploaded

---

## Storage Size Estimate

Base64 encoding adds ~33% overhead over the raw binary size.

| Original image | Stored size in DB |
|---------------|-------------------|
| 500 KB        | ~667 KB           |
| 1 MB          | ~1.33 MB          |
| 2 MB (max)    | ~2.67 MB          |

LONGTEXT supports up to **4 GB**, so this is well within limits.
