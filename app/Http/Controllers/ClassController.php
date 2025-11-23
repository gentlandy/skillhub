<?php

namespace App\Http\Controllers;

use App\Models\Classes;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClassController extends Controller
{
    /**
     * Display a listing of the classes.
     */
    public function index(): View
    {
        $classes = Classes::latest()->paginate(10);

        return view('classes.index', compact('classes'));
    }

    /**
     * Show the form for creating a new class.
     */
    public function create(): View
    {
        return view('classes.create');
    }

    /**
     * Store a newly created class in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'instructor' => 'required|string|max:255',
        ]);

        Classes::create($validated);

        return redirect()
            ->route('classes.index')
            ->with('success', 'Kelas berhasil ditambahkan.');
    }

    /**
     * Display the specified class.
     */
    public function show(Classes $class): View
    {
        $class->load('participants');

        return view('classes.show', compact('class'));
    }

    /**
     * Show the form for editing the specified class.
     */
    public function edit(Classes $class): View
    {
        return view('classes.edit', compact('class'));
    }

    /**
     * Update the specified class in storage.
     */
    public function update(Request $request, Classes $class): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'instructor' => 'required|string|max:255',
        ]);

        $class->update($validated);

        return redirect()
            ->route('classes.index')
            ->with('success', 'Kelas berhasil diupdate.');
    }

    /**
     * Remove the specified class from storage.
     */
    public function destroy(Classes $class): RedirectResponse
    {
        // Check if class has registrations
        if ($class->hasRegistrations()) {
            return redirect()
                ->route('classes.index')
                ->with('error', 'Kelas tidak dapat dihapus karena memiliki registrasi aktif.');
        }

        $class->delete();

        return redirect()
            ->route('classes.index')
            ->with('success', 'Kelas berhasil dihapus.');
    }
}
