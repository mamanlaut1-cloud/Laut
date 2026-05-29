<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers     = User::count();
        $totalMedicines = Medicine::count();
        $myMedicines    = Medicine::where('user_id', Auth::id())->count();
        $lowStock       = Medicine::where('stock', '<', 10)->count();

        $categoryData = Medicine::selectRaw('category, COUNT(*) as count')
            ->groupBy('category')
            ->pluck('count', 'category');

        $monthlyData = Medicine::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month');

        $months = collect(range(1, 12))->map(fn($m) => $monthlyData->get($m, 0));

        return view('dashboard', compact(
            'totalUsers', 'totalMedicines', 'myMedicines',
            'lowStock', 'categoryData', 'months'
        ));
    }
}
