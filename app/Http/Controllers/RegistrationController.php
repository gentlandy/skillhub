<?php

namespace App\Http\Controllers;

use App\Models\Classes;
use App\Models\Participant;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class RegistrationController extends Controller
{
    /**
     * Display a listing of the registrations.
     */
    public function index(): View
    {
        $registrations = Registration::with(['participant', 'class'])
            ->latest()
            ->paginate(15);

        return view('registrations.index', compact('registrations'));
    }

    /**
     * Show the form for creating a new registration.
     */
    public function create(): View
    {
        $participants = Participant::orderBy('name')->get();
        $classes = Classes::orderBy('name')->get();

        return view('registrations.create', compact('participants', 'classes'));
    }

    /**
     * Store a newly created registration in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'participant_id' => 'required|exists:participants,id',
            'class_id' => 'required|exists:classes,id',
            'registration_date' => 'required|date',
        ]);

        // Check for duplicate registration
        $exists = Registration::where('participant_id', $validated['participant_id'])
            ->where('class_id', $validated['class_id'])
            ->exists();

        if ($exists) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Participant sudah terdaftar di kelas ini.');
        }

        Registration::create($validated);

        return redirect()
            ->route('registrations.index')
            ->with('success', 'Registrasi berhasil ditambahkan.');
    }

    /**
     * Display the specified registration.
     */
    public function show(Registration $registration): View
    {
        $registration->load(['participant', 'class']);

        return view('registrations.show', compact('registration'));
    }

    /**
     * Remove the specified registration from storage.
     */
    public function destroy(Registration $registration): RedirectResponse
    {
        $registration->delete();

        return redirect()
            ->route('registrations.index')
            ->with('success', 'Registrasi berhasil dihapus.');
    }

    /**
     * Display classes for a specific participant.
     */
    public function participantClasses(Participant $participant): View
    {
        $participant->load('classes');

        return view('registrations.participant-classes', compact('participant'));
    }

    /**
     * Display participants for a specific class.
     */
    public function classParticipants(Classes $class): View
    {
        $class->load('participants');

        return view('registrations.class-participants', compact('class'));
    }
}
