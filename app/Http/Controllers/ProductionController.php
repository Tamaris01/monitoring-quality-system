<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductionController extends Controller
{
    public function index(Request $request)
    {
        $items = new LengthAwarePaginator(
            [],
            0,
            10,
            LengthAwarePaginator::resolveCurrentPage(),
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('productions.index', compact('items'));
    }

    public function create()
    {
        return view('productions.create');
    }

    public function store(Request $request)
    {
        return redirect()
            ->route('productions.index')
            ->with('success', 'Data production berhasil disimpan.');
    }

    public function show(string $id)
    {
        abort(404);
    }

    public function edit(string $id)
    {
        abort(404);
    }

    public function update(Request $request, string $id)
    {
        return redirect()
            ->route('productions.index')
            ->with('success', 'Data production berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        return redirect()
            ->route('productions.index')
            ->with('success', 'Data production berhasil dihapus.');
    }
}
