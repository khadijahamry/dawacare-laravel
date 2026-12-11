@extends('layouts.app')

@section('title', 'Statistiques - DawaCare')
@section('topbar_title', 'Statistiques')

@section('styles')
<style>
    .stats-wrapper {
        max-width: 1120px;
        margin: 0 auto;
        width: 100%;
    }

    .stats-top {
        margin-bottom: 24px;
    }

    .stats-top h1 {
        font-size: 30px;
        font-weight: 700;
        color: #1f2d3d;
        margin: 0 0 6px 0;
    }

    .stats-top p {
        color: #6b7280;
        margin: 0;
        font-size: 14px;
    }

    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 18px;
        margin-bottom: 26px;
    }

    .kpi-card {
        background-color: #ffffff;
        padding: 22px 24px;
        border-radius: 14px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
        border: 1px solid #eef2f1;
    }

    .kpi-label {
        font-size: 13px;
        font-weight: 600;
        color: #6b7280;
        margin-bottom: 8px;
    }

    .kpi-value {
        font-size: 28px;
        font-weight: 800;
        color: #268b80;
    }

    .kpi-value.warn {
        color: #d97706;
    }

    .kpi-value.danger {
        color: #dc2626;
    }

    .kpi-note {
        font-size: 12px;
        color: #6b7280;
        margin-top: 6px;
    }

    .stats-section-grid {
        display: grid;
        grid-template-columns: 1fr 1.4fr;
        gap: 22px;
        align-items: start;
    }

    .stats-card {
        background-color: #ffffff;
        padding: 24px 26px;
        border-radius: 14px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
        border: 1px solid #eef2f1;
        overflow-x: auto;
    }

    .stats-card h2 {
        font-size: 18px;
        font-weight: 700;
        color: #1f2d3d;
        margin: 0 0 18px 0;
    }

    .bar-row {
        margin-bottom: 16px;
    }

    .bar-row:last-child {
        margin-bottom: 0;
    }

    .bar-header {
        display: flex;
        justify-content: space-between;
        font-size: 13.5px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 6px;
    }

    .bar-track {
        width: 100%;
        height: 10px;
        background-color: #eef2f1;
        border-radius: 999px;
        overflow: hidden;
    }

    .bar-fill {
        height: 100%;
        border-radius: 999px;
    }

    .fill-taken { background-color: #25804a; }
    .fill-postponed { background-color: #d97706; }
    .fill-missed { background-color: #dc2626; }
    .fill-pending { background-color: #4b6b82; }

    .med-stats-table {
        width: 100%;
        border-collapse: collapse;
    }

    .med-stats-table th,
    .med-stats-table td {
        padding: 12px 14px;
        text-align: left;
        border-bottom: 1px solid #eef2f1;
        font-size: 13.5px;
    }

    .med-stats-table th {
        color: #268b80;
        font-weight: 700;
        background-color: #f9fbfb;
        white-space: nowrap;
    }

    .med-name-cap {
        text-transform: capitalize;
    }

    .low-stock-tag {
        display: inline-block;
        margin-left: 6px;
        padding: 2px 8px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        background-color: #fff3df;
        color: #a87322;
        white-space: nowrap;
    }

    .empty-msg {
        color: #6b7280;
        font-size: 14px;
        text-align: center;
        padding: 24px 10px;
    }

    @media (max-width: 900px) {
        .stats-section-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="stats-wrapper">
    <div class="stats-top">
        <h1>Statistiques de suivi</h1>
        <p>Visualisez votre régularité de prise et l'état global de vos traitements.</p>
    </div>

    <div class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-label">Taux d'observance</div>
            <div class="kpi-value">{{ $adherenceRate }}%</div>
            <div class="kpi-note">Sur prises traitées (pris / manqués)</div>
        </div>

        <div class="kpi-card">
            <div class="kpi-label">Prises confirmées</div>
            <div class="kpi-value">{{ $takenCount }} / {{ $totalIntakes }}</div>
        </div>

        <div class="kpi-card">
            <div class="kpi-label">Prises manquées</div>
            <div class="kpi-value {{ $missedCount > 0 ? 'danger' : '' }}">{{ $missedCount }}</div>
        </div>

        <div class="kpi-card">
            <div class="kpi-label">Médicaments en stock faible</div>
            <div class="kpi-value {{ $lowStockCount > 0 ? 'warn' : '' }}">{{ $lowStockCount }} / {{ $totalMedications }}</div>
        </div>
    </div>

    <div class="stats-section-grid">
        <div class="stats-card">
            <h2>Répartition des prises</h2>

            @php
                $safeTotal = max($totalIntakes, 1);
                $rows = [
                    ['label' => 'Pris', 'count' => $takenCount, 'class' => 'fill-taken'],
                    ['label' => 'Reporté', 'count' => $postponedCount, 'class' => 'fill-postponed'],
                    ['label' => 'Manqué', 'count' => $missedCount, 'class' => 'fill-missed'],
                    ['label' => 'En attente', 'count' => $pendingCount, 'class' => 'fill-pending'],
                ];
            @endphp

            @foreach($rows as $row)
                @php
                    $percent = $totalIntakes > 0 ? round(($row['count'] / $safeTotal) * 100) : 0;
                @endphp
                <div class="bar-row">
                    <div class="bar-header">
                        <span>{{ $row['label'] }}</span>
                        <span>{{ $row['count'] }} ({{ $percent }}%)</span>
                    </div>
                    <div class="bar-track">
                        <div class="bar-fill {{ $row['class'] }}" style="width: {{ $percent }}%;"></div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="stats-card">
            <h2>Détail par médicament</h2>

            @if($medicationsStats->isEmpty())
                <div class="empty-msg">Aucun médicament enregistré pour le moment.</div>
            @else
                <table class="med-stats-table">
                    <thead>
                        <tr>
                            <th>Médicament</th>
                            <th>Pris</th>
                            <th>Manqués</th>
                            <th>Stock restant</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($medicationsStats as $med)
                            @php
                                $isLowStock = isset($med->stock_alert_threshold)
                                    ? ($med->stock_quantity <= $med->stock_alert_threshold)
                                    : ($med->stock_quantity <= 5);
                            @endphp
                            <tr>
                                <td><strong class="med-name-cap">{{ $med->name }}</strong> ({{ $med->dosage }})</td>
                                <td>{{ $med->taken_intakes }} / {{ $med->total_intakes }}</td>
                                <td>{{ $med->missed_intakes }}</td>
                                <td>
                                    {{ $med->stock_quantity }}
                                    @if($isLowStock)
                                        <span class="low-stock-tag">Stock faible</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>
@endsection