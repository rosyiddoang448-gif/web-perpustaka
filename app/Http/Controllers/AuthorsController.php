<?php

namespace App\Http\Controllers;

use App\Models\Authors;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthorsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // 
        $authors = Authors::all();
        $no = 1;
        return view('authors.index', compact('authors', 'no'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('authors.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validasi = $request->validate([
            'name_author' => 'required|max:255',
            'age' => 'required',
            'alamat' => 'required|max:255',
        ]);

        if(!$validasi){
            return redirect()->route('penulis.index')->with('error', 'Data tidak valid');
        }
        Authors::create($validasi);
        return redirect()->route('penulis.index')->with('success', 'Data berhasil disimpan');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $penulis = Authors::find($id);
        return view('authors.show', compact('penulis',));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $edit = Authors::find($id);
        return view('authors.edit', compact('edit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Authors $authors)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $delete = Authors::find($id);
        if (!$delete) {
            return redirect()->route('penulis.index')->with('error', 'Data tidak ditemukan');
        }
        $delete->delete();
        return redirect()->route('penulis.index')->with('success', 'Data berhasil dihapus');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('home')->with('success', 'berhasil logout');
    }
}
