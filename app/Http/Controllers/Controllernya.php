<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Backlog;

class Controllernya extends Controller
{
    public function index()
    {
        $backlogs = Backlog::latest()->get();

        return view('index', compact('backlogs'));
    }

    public function create()
    {
        return view('create');
    }

    public function edit($id)
    {
        $backlog = Backlog::findOrFail($id);

        return view('edit', compact('backlog'));
    }

    public function store(Request $request)
    {
        $request->validate([

        'tanggal' => 'required',
        'teknologi' => 'required',
        'estimasi' => 'required|integer',
        'presentase' => 'required|integer|min:0|max:100',
        'status' => 'required',
        'deskripsi' => 'required|min:15'
        ], 
        [
            // Required
            'tanggal.required' => 'Tanggal diisi.',
            'teknologi.required' => 'Teknologi diisi.',
            'estimasi.required' => 'Estimasi diisi.',
            'presentase.required' => 'Presentase diisi.',
            'status.required' => 'Status dipilih.',
            'deskripsi.required' => 'Deskripsi diisi.',

            // tambahan
            'presentase.min' => 'Presentase min 0%.',
            'presentase.max' => 'Presentase max 100%.',
            'deskripsi.min' => 'Deskripsi min 15 karakter.'
        ]);
    
        $backlog = Backlog::create([
            'tanggal' => $request->tanggal,
            'teknologi' => $request->teknologi,
            'estimasi' => $request->estimasi,
            'presentase' => $request->presentase,
            'status' => $request->status,
            'deskripsi' => $request->deskripsi
            ]);
            
            session()->flash('popup', [
                'type' => 'create',
                'judul' => 'Berhasil',
                'message' => 'Backlog ditambahkan'
        ]);

        return response()->json([
            'success' => true,
            'redirect' => '/'
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required',
            'teknologi' => 'required',
            'estimasi' => 'required|integer',
            'presentase' => 'required|integer|min:0|max:100',
            'status' => 'required',
            'deskripsi' => 'required|min:15'
            ],
            [
            // Required
            'tanggal.required' => 'Tanggal diisi.',
            'teknologi.required' => 'Teknologi diisi.',
            'estimasi.required' => 'Estimasi diisi.',
            'presentase.required' => 'Presentase diisi.',
            'status.required' => 'Status dipilih.',
            'deskripsi.required' => 'Deskripsi diisi.',

            // tambahan
            'presentase.min' => 'Presentase min 0%.',
            'presentase.max' => 'Presentase max 100%.',
            'deskripsi.min' => 'Deskripsi min 15 karakter.'
        ]);

        $backlog = Backlog::findOrFail($id);

        $backlog->update([
            'tanggal' => $request->tanggal,
            'teknologi' => $request->teknologi,
            'estimasi' => $request->estimasi,
            'presentase' => $request->presentase,
            'status' => $request->status,
            'deskripsi' => $request->deskripsi
        ]);

        session()->flash('popup', [
            'type' => 'update',
            'judul' => 'Berhasil',
            'message' => 'Backlog diupdate'
        ]);
            
        return response()->json([
            'success' => true,
            'redirect' => '/'
        ]);
    }
                
    public function destroy($id)
        {
            Backlog::findOrFail($id)->delete();
                    
            return response()->json([
                'success' => true,
                'type' => 'delete',
                'judul' => 'Berhasil',
                'message' => 'Backlog dihapus'
            ]);
        }
}