<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Lowongan\App\Models\Lowongan;

class LowonganController extends Controller
{
    public function index()
    {
        $lowongans = Lowongan::all();
        return view('lowongan::index', compact('lowongans'));
    }

    public function create()
    {
        return view('lowongan::create');
    }

    public function store(Request $request)
    {
        Lowongan::create($request->all());
        return redirect()->route('lowongan.index');
    }

    public function edit($id)
    {
        $lowongan = Lowongan::findOrFail($id);
        return view('lowongan::edit', compact('lowongan'));
    }

    public function update(Request $request, $id)
    {
        $lowongan = Lowongan::findOrFail($id);
        $lowongan->update($request->all());
        return redirect()->route('lowongan.index');
    }

    public function destroy($id)
    {
        Lowongan::destroy($id);
        return redirect()->route('lowongan.index');
    }
}
