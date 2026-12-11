<?php

namespace App\Http\Controllers;

use App\Models\MedicationIntake;
use Illuminate\Http\Request;

class StatisticsController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $totalMedications = $user->medications()->count();
        $lowStockCount = $user->medications()
            ->whereColumn('stock_quantity', '<=', 'stock_alert_threshold')
            ->count();

        $baseQuery = MedicationIntake::whereHas('medication', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        });

        $totalIntakes = (clone $baseQuery)->count();
        $takenCount = (clone $baseQuery)->where('status', 'taken')->count();
        $postponedCount = (clone $baseQuery)->where('status', 'postponed')->count();
        $missedCount = (clone $baseQuery)->where('status', 'missed')->count();
        $pendingCount = (clone $baseQuery)->where('status', 'pending')->count();

        // Taux d'observance (Pris / (Pris + Manqué))
        $evaluatedIntakes = $takenCount + $missedCount;
        $adherenceRate = $evaluatedIntakes > 0
            ? round(($takenCount / $evaluatedIntakes) * 100)
            : 0;

        // Statistiques par médicament
        $medicationsStats = $user->medications()
            ->withCount([
                'intakes as total_intakes',
                'intakes as taken_intakes' => function ($query) {
                    $query->where('status', 'taken');
                },
                'intakes as missed_intakes' => function ($query) {
                    $query->where('status', 'missed');
                },
            ])
            ->orderBy('name')
            ->get();

        return view('statistics.index', compact(
            'totalMedications',
            'lowStockCount',
            'totalIntakes',
            'takenCount',
            'postponedCount',
            'missedCount',
            'pendingCount',
            'adherenceRate',
            'medicationsStats'
        ));
    }
}