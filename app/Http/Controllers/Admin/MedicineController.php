<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $medicines = \App\Models\Medicine::with(['category', 'manufacturer'])->latest()->paginate(10);
        return view('admin.medicines.index', compact('medicines'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = \App\Models\Category::all();
        $manufacturers = \App\Models\Manufacturer::all();
        return view('admin.medicines.create', compact('categories', 'manufacturers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'generic_name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'manufacturer_id' => 'required|exists:manufacturers,id',
            'dosage_form' => 'required|in:tablet,capsule,syrup,injection,cream,drops',
            'strength' => 'required|string',
            'pack_size' => 'required|string',
            'sku' => 'required|string|unique:medicines,sku',
            'status' => 'required|in:active,discontinued,banned',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('medicines', 'public');
        }

        \App\Models\Medicine::create($data);

        return redirect()->route('admin.medicines.index')->with('success', 'Medicine created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $medicine = \App\Models\Medicine::findOrFail($id);
        $categories = \App\Models\Category::all();
        $manufacturers = \App\Models\Manufacturer::all();
        return view('admin.medicines.edit', compact('medicine', 'categories', 'manufacturers'));
    }

    public function update(Request $request, string $id)
    {
        $medicine = \App\Models\Medicine::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'generic_name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'manufacturer_id' => 'required|exists:manufacturers,id',
            'dosage_form' => 'required|in:tablet,capsule,syrup,injection,cream,drops',
            'strength' => 'required|string',
            'pack_size' => 'required|string',
            'sku' => 'required|string|unique:medicines,sku,' . $id,
            'status' => 'required|in:active,discontinued,banned',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($medicine->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($medicine->image)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($medicine->image);
            }
            $data['image'] = $request->file('image')->store('medicines', 'public');
        }

        $medicine->update($data);

        return redirect()->route('admin.medicines.index')->with('success', 'Medicine updated successfully.');
    }

    public function destroy(string $id)
    {
        $medicine = \App\Models\Medicine::findOrFail($id);
        
        if ($medicine->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($medicine->image)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($medicine->image);
        }

        $medicine->delete();

        return redirect()->route('admin.medicines.index')->with('success', 'Medicine deleted successfully.');
    }
}
