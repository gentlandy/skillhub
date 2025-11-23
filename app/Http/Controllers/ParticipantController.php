<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ParticipantController extends Controller
{
    /**
     * Display a listing of the participants.
     */
    public function index(): View
    {
        $participants = Participant::latest()->paginate(10);

        return view('participants.index', compact('participants'));
    }

    /**
     * Show the form for creating a new participant.
     */
    public function create(): View
    {
        return view('participants.create');
    }

    /**
     * Store a newly created participant in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:participants,email',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
        ]);

        Participant::create($validated);

        return redirect()
            ->route('participants.index')
            ->with('success', 'Participant berhasil ditambahkan.');
    }

    /**
     * Display the specified participant.
     */
    public function show(Participant $participant): View
    {
        $participant->load('classes');

        return view('participants.show', compact('participant'));
    }

    /**
     * Show the form for editing the specified participant.
     */
    public function edit(Participant $participant): View
    {
        return view('participants.edit', compact('participant'));
    }

    /**
     * Update the specified participant in storage.
     */
    public function update(Request $request, Participant $participant): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:participants,email,' . $participant->id,
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
        ]);

        $participant->update($validated);

        return redirect()
            ->route('participants.index')
            ->with('success', 'Participant berhasil diupdate.');
    }

    /**
     * Remove the specified participant from storage.
     */
    public function destroy(Participant $participant): RedirectResponse
    {
        // Check if participant has registrations (soft delete behavior)
        if ($participant->hasRegistrations()) {
            return redirect()
                ->route('participants.index')
                ->with('error', 'Participant tidak dapat dihapus karena memiliki registrasi aktif.');
        }

        $participant->delete();

        return redirect()
            ->route('participants.index')
            ->with('success', 'Participant berhasil dihapus.');
    }
}
