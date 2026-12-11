<?php

namespace App\Http\Controllers;

use App\Models\MedicationSchedule;
use Illuminate\Http\Request;

class MedicationScheduleController extends Controller
{
    // Afficher tous les rappels de l'utilisateur
    public function index(Request $request)
    {
        $schedules = MedicationSchedule::whereHas(
            'medication',
            function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            }
        )
        ->with('medication')
        ->orderBy('reminder_time')
        ->get();

        return view('schedules.index', compact('schedules'));
    }

    // Afficher le formulaire d'ajout
    public function create(Request $request)
    {
        $medications = $request->user()
            ->medications()
            ->orderBy('name')
            ->get();

        return view('schedules.create', compact('medications'));
    }

    // Enregistrer un nouveau rappel
    public function store(Request $request)
    {
        $validated = $request->validate([
            'medication_id' => 'required|integer',
            'reminder_time' => 'required|date_format:H:i',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'days_of_week' => 'required|array|min:1',
            'days_of_week.*' => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'dose_instruction' => 'nullable|string|max:255',
        ]);

        $medication = $request->user()
            ->medications()
            ->findOrFail($validated['medication_id']);

        unset($validated['medication_id']);

        $medication->schedules()->create($validated);

        return redirect()->route('schedules.index')
            ->with('success', 'Rappel ajouté avec succès !');
    }

    // Afficher le formulaire de modification
    public function edit(Request $request, MedicationSchedule $schedule)
    {
        $this->checkOwnership($request, $schedule);

        return view('schedules.edit', compact('schedule'));
    }

    // Modifier un rappel
    public function update(Request $request, MedicationSchedule $schedule)
    {
        $this->checkOwnership($request, $schedule);

        $validated = $request->validate([
            'reminder_time' => 'required|date_format:H:i',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'days_of_week' => 'required|array|min:1',
            'days_of_week.*' => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'dose_instruction' => 'nullable|string|max:255',
        ]);

        $schedule->update($validated);

        return redirect()->route('schedules.index')
            ->with('success', 'Rappel modifié avec succès !');
    }

    // Supprimer un rappel
    public function destroy(Request $request, MedicationSchedule $schedule)
    {
        $this->checkOwnership($request, $schedule);

        $schedule->delete();

        return redirect()->route('schedules.index')
            ->with('success', 'Rappel supprimé avec succès !');
    }

    // Vérifier que le rappel appartient à l'utilisateur
    private function checkOwnership(Request $request, MedicationSchedule $schedule)
    {
        abort_unless(
            $schedule->medication()
                ->where('user_id', $request->user()->id)
                ->exists(),
            403
        );
    }
}