<?php

namespace App\Http\Controllers;

use App\Models\MedicationIntake;
use Illuminate\Http\Request;

class MedicationIntakeController extends Controller
{
    public function index(Request $request)
    {
        $today = now()->startOfDay();
        $dayName = strtolower($today->format('l'));

        $medications = $request->user()
            ->medications()
            ->with('schedules')
            ->get();

        foreach ($medications as $medication) {
            foreach ($medication->schedules as $schedule) {

                if (!in_array($dayName, $schedule->days_of_week ?? [])) {
                    continue;
                }

                if ($today->lt($schedule->start_date->copy()->startOfDay())) {
                    continue;
                }

                if (
                    $schedule->end_date &&
                    $today->gt($schedule->end_date->copy()->startOfDay())
                ) {
                    continue;
                }

                $scheduledAt = $today->copy()
                    ->setTimeFromTimeString($schedule->reminder_time);

                MedicationIntake::firstOrCreate(
                    [
                        'medication_schedule_id' => $schedule->id,
                        'scheduled_at' => $scheduledAt,
                    ],
                    [
                        'medication_id' => $medication->id,
                        'status' => 'pending',
                    ]
                );
            }
        }

        $intakes = MedicationIntake::whereHas(
            'medication',
            function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            }
        )
        ->whereBetween('scheduled_at', [
            $today,
            $today->copy()->endOfDay()
        ])
        ->with('medication')
        ->orderBy('scheduled_at')
        ->get();

        return view('intakes.index', compact('intakes'));
    }

    public function taken(Request $request, MedicationIntake $intake)
    {
        $this->checkOwnership($request, $intake);

        if (!in_array($intake->status, ['pending', 'postponed'])) {
            return back();
        }

        $intake->update([
            'status' => 'taken',
            'taken_at' => now(),
            'postponed_until' => null,
        ]);

        return back()->with('success', 'Prise enregistrée avec succès !');
    }

    public function postpone(Request $request, MedicationIntake $intake)
    {
        $this->checkOwnership($request, $intake);

        if (!in_array($intake->status, ['pending', 'postponed'])) {
            return back();
        }

        $intake->update([
            'status' => 'postponed',
            'postponed_until' => now()->addMinutes(10),
        ]);

        return back()->with('success', 'Rappel reporté de 10 minutes.');
    }

    public function missed(Request $request, MedicationIntake $intake)
    {
        $this->checkOwnership($request, $intake);

        if (!in_array($intake->status, ['pending', 'postponed'])) {
            return back();
        }

        $intake->update([
            'status' => 'missed',
            'postponed_until' => null,
        ]);

        return back()->with('success', 'Prise marquée comme manquée.');
    }

    private function checkOwnership(
        Request $request,
        MedicationIntake $intake
    ) {
        abort_unless(
            $intake->medication()
                ->where('user_id', $request->user()->id)
                ->exists(),
            403
        );
    }
    public function history(Request $request)
    {
        $statusFilter = $request->query('status');
        $allowedStatuses = ['taken', 'pending', 'postponed', 'missed'];

        $query = MedicationIntake::whereHas(
            'medication',
            function ($q) use ($request) {
                $q->where('user_id', $request->user()->id);
            }
        )
        ->with(['medication', 'schedule'])
        ->orderByDesc('scheduled_at');

        if ($statusFilter && in_array($statusFilter, $allowedStatuses)) {
            $query->where('status', $statusFilter);
        }

        $intakes = $query->get();

        return view('intakes.history', compact('intakes', 'statusFilter'));
    }
}