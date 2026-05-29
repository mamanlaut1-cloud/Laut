<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MedicineController extends Controller
{
    public function index()
    {
        $medicines = Medicine::where('user_id', Auth::id())->latest()->get();
        return view('medicines.index', compact('medicines'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'category'    => 'required|string|max:100',
            'dosage'      => 'required|string|max:100',
            'stock'       => 'required|integer|min:0',
            'price'       => 'required|numeric|min:0',
            'expiry_date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        Medicine::create(array_merge($request->all(), ['user_id' => Auth::id()]));
        return back()->with('toast_success', 'Medicine added successfully!');
    }

    public function update(Request $request, Medicine $medicine)
    {
        $this->authorize('update', $medicine);

        $request->validate([
            'name'        => 'required|string|max:255',
            'category'    => 'required|string|max:100',
            'dosage'      => 'required|string|max:100',
            'stock'       => 'required|integer|min:0',
            'price'       => 'required|numeric|min:0',
            'expiry_date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $medicine->update($request->all());
        return back()->with('toast_success', 'Medicine updated successfully!');
    }

    public function destroy(Medicine $medicine)
    {
        $this->authorize('delete', $medicine);
        $medicine->delete();
        return back()->with('toast_success', 'Medicine deleted successfully!');
    }
}
