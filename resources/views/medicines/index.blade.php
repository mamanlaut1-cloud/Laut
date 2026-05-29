@extends('layouts.app')
@section('title', 'Medicine List')

@section('content')
<div class="card stat-card">
    <div class="card-header bg-white border-0 pt-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0"><i class="bi bi-capsule me-2 text-success"></i>My Medicine List</h6>
        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#addMedModal">
            <i class="bi bi-plus-lg me-1"></i>Add Medicine
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th><th>Name</th><th>Category</th><th>Dosage</th>
                        <th>Stock</th><th>Price</th><th>Expiry</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($medicines as $i => $med)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td class="fw-semibold">{{ $med->name }}</td>
                        <td><span class="badge bg-info text-dark">{{ $med->category }}</span></td>
                        <td>{{ $med->dosage }}</td>
                        <td>
                            <span class="badge {{ $med->stock < 10 ? 'bg-danger' : 'bg-success' }}">
                                {{ $med->stock }}
                            </span>
                        </td>
                        <td>₱{{ number_format($med->price, 2) }}</td>
                        <td>
                            <span class="{{ $med->expiry_date->isPast() ? 'text-danger fw-semibold' : '' }}">
                                {{ $med->expiry_date->format('M d, Y') }}
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editMed{{ $med->id }}">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form method="POST" action="{{ route('medicines.destroy', $med) }}" class="d-inline"
                                  onsubmit="return confirm('Delete this medicine?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>

                    {{-- Edit Modal --}}
                    <div class="modal fade" id="editMed{{ $med->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h6 class="modal-title fw-bold">Edit Medicine</h6>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form method="POST" action="{{ route('medicines.update', $med) }}">
                                    @csrf @method('PUT')
                                    <div class="modal-body">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Medicine Name</label>
                                                <input type="text" name="name" class="form-control" value="{{ $med->name }}" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Category</label>
                                                <input type="text" name="category" class="form-control" value="{{ $med->category }}" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Dosage</label>
                                                <input type="text" name="dosage" class="form-control" value="{{ $med->dosage }}" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Stock</label>
                                                <input type="number" name="stock" class="form-control" value="{{ $med->stock }}" min="0" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Price (₱)</label>
                                                <input type="number" name="price" class="form-control" value="{{ $med->price }}" min="0" step="0.01" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Expiry Date</label>
                                                <input type="date" name="expiry_date" class="form-control" value="{{ $med->expiry_date->format('Y-m-d') }}" required>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label">Description</label>
                                                <textarea name="description" class="form-control" rows="2">{{ $med->description }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Save Changes</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">
                        <i class="bi bi-capsule fs-2 d-block mb-2"></i>No medicines added yet.
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Add Medicine Modal --}}
<div class="modal fade" id="addMedModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Add New Medicine</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('medicines.store') }}">
                @csrf
                <div class="modal-body">
                    @if($errors->any())
                        <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
                    @endif
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Medicine Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Category</label>
                            <input type="text" name="category" class="form-control" value="{{ old('category') }}"
                                   placeholder="e.g. Antibiotic, Vitamin" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Dosage</label>
                            <input type="text" name="dosage" class="form-control" value="{{ old('dosage') }}"
                                   placeholder="e.g. 500mg" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Stock</label>
                            <input type="number" name="stock" class="form-control" value="{{ old('stock', 0) }}" min="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Price (₱)</label>
                            <input type="number" name="price" class="form-control" value="{{ old('price', 0) }}" min="0" step="0.01" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Expiry Date</label>
                            <input type="date" name="expiry_date" class="form-control" value="{{ old('expiry_date') }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description <small class="text-muted">(optional)</small></label>
                            <textarea name="description" class="form-control" rows="2">{{ old('description') }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Add Medicine</button>
                </div>
            </form>
        </div>
    </div>
</div>

@if($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', () => {
        new bootstrap.Modal(document.getElementById('addMedModal')).show();
    });
</script>
@endif
@endsection
