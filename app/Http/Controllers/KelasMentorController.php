<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KelasMentorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'max_quota' => 'required|integer',
            'enrollment_start' => 'required|date',
            'enrollment_end' => 'required|date|after_or_equal:enrollment_start',
            // tambahkan validasi lain...
        ]);

        // Tambahkan user id dan course id otomatis
        $validated['course_id'] = $id;
        $validated['created_by'] = auth()->id();

        // Handle upload thumbnail jika ada
        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('class-thumbnails', 'public');
        }

        \App\Models\Kelas::create($validated);

        return back()->with('success', 'Kelas berhasil dibuat!');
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
