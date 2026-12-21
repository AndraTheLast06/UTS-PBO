<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Requests\StoreEquipmentRequest;
use App\Http\Requests\UpdateEquipmentRequest;

class EquipmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Equipment::with('category');

        // Pencarian berdasarkan kode, nama, atau merek
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        // Filter kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter kondisi
        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        $equipments = $query->latest()
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('category_name')->get();

        return view('equipments.index', compact(
            'equipments',
            'categories'
        ));
    }

    public function create()
    {
        $categories = Category::orderBy('category_name')->get();

        return view('equipments.create', compact('categories'));
    }

    public function store(StoreEquipmentRequest $request)
    {
        Equipment::create($request->validated());

        return redirect()
            ->route('equipments.index')
            ->with('success', 'Data inventaris berhasil ditambahkan.');
    }

    public function show(Equipment $equipment)
    {
        $equipment->load('category');

        return view('equipments.show', compact('equipment'));
    }

    public function edit(Equipment $equipment)
    {
        $categories = Category::orderBy('category_name')->get();

        return view('equipments.edit', compact(
            'equipment',
            'categories'
        ));
    }

    public function update(
        UpdateEquipmentRequest $request,
        Equipment $equipment
    ) {
        $equipment->update($request->validated());

        return redirect()
            ->route('equipments.index')
            ->with('success', 'Data inventaris berhasil diperbarui.');
    }

    public function destroy(Equipment $equipment)
    {
        $equipment->delete();

        return redirect()
            ->route('equipments.index')
            ->with('success', 'Data inventaris berhasil dihapus.');
    }
}
