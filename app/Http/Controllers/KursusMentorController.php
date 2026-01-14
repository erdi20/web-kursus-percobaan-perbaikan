<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class KursusMentorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil kursus milik mentor yang login
        $courses = Course::where('created_by', auth()->id())
            ->latest()
            ->get();

        return view('mentor.kursus.index', compact('courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return \view('mentor.kursus.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required',
            'short_description' => 'required|string|max:255',
            'thumbnail' => 'required|image|mimes:jpg,png,jpeg|max:2048',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|lt:price',
            'discount_end_date' => 'nullable|date|after:now',
            'status' => 'required|in:draft,open,closed,archived',
            'enrollment_start' => 'required|date',
            'enrollment_end' => 'required|date|after:enrollment_start',
            'essay_weight' => 'required|numeric|min:0|max:100',
            'quiz_weight' => 'required|numeric|min:0|max:100',
            'attendance_weight' => 'required|numeric|min:0|max:100',
            'min_attendance_percentage' => 'required|numeric|min:0|max:100',
            'min_final_score' => 'required|numeric|min:0|max:100',
        ]);

        // Logic validasi total bobot (harus 100%)
        $totalWeight = $request->essay_weight + $request->quiz_weight + $request->attendance_weight;
        if ($totalWeight != 100) {
            return back()->withErrors(['weight' => 'Total bobot nilai harus 100%. Saat ini: ' . $totalWeight . '%'])->withInput();
        }

        // Handle Thumbnail
        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        // Otomatisasi Kolom
        $validated['slug'] = Str::slug($request->name) . '-' . Str::random(5);
        $validated['created_by'] = Auth::id();

        Course::create($validated);

        return redirect()->route('mentor.kursus')->with('success', 'Kursus berhasil diterbitkan!');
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
        return \view('mentor.kursus.edit');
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

    public function manage($id)
    {
        $course = Course::where('created_by', auth()->id())->findOrFail($id);

        // Kita arahkan ke menu default pertama yaitu 'curriculum'
        return view('mentor.kursus.manage', compact('course'));
    }

    public function classes($id)
    {
        $course = Course::findOrFail($id);

        // Asumsi nanti relasinya namanya 'classes' atau 'batches'
        // $classes = $course->classes()->latest()->get();

        return view('mentor.kelas.index', compact('course'));
    }
}
