<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feature;
use Illuminate\Http\Request;

class FeatureController extends Controller
{
    public function index()
    {
        $features = Feature::all();
        return view('admin.features.index', compact('features'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'icon' => 'nullable'
        ]);
        Feature::create($request->all());
        return redirect()->route('admin.features.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function update(Request $request, Feature $feature)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'icon' => 'nullable'
        ]);
        $feature->update($request->all());
        return redirect()->route('admin.features.index')->with('success', 'Data berhasil diubah.');
    }

    public function destroy(Feature $feature)
    {
        $feature->delete();
        return redirect()->route('admin.features.index')->with('success', 'Data berhasil dihapus.');
    }
}
