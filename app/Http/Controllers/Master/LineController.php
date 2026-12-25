<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Line;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LineController extends Controller
{
    /**
     * Menampilkan daftar Master Line.
     */
    public function index(Request $request)
    {
        $items = Line::query()
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('master.lines.index', compact('items'));
    }

    /**
     * Menampilkan form tambah Line.
     */
    public function create()
    {
        return view('master.lines.create');
    }

    /**
     * Menyimpan data Line baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:lines,name',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        Line::create($validated);

        return redirect()
            ->route('master.lines.index')
            ->with('success', 'Data Line berhasil disimpan.');
    }

    /**
     * Menampilkan detail Line.
     */
    public function show(string $id)
    {
        $item = Line::findOrFail($id);

        return view('master.lines.show', compact('item'));
    }

    /**
     * Menampilkan form edit Line.
     */
    public function edit(string $id)
    {
        $item = Line::findOrFail($id);

        return view('master.lines.edit', compact('item'));
    }

    /**
     * Memperbarui data Line.
     */
    public function update(Request $request, string $id)
    {
        $item = Line::findOrFail($id);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('lines', 'name')->ignore($item->id),
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        $item->update($validated);

        return redirect()
            ->route('master.lines.index')
            ->with('success', 'Data Line berhasil diperbarui.');
    }

    /**
     * Menghapus data Line.
     */
    public function destroy(string $id)
    {
        $item = Line::findOrFail($id);

        $item->delete();

        return redirect()
            ->route('master.lines.index')
            ->with('success', 'Data Line berhasil dihapus.');
    }
}
