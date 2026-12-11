@extends('layouts.app')

@section('title', 'Historique des prises - DawaCare')
@section('topbar_title', 'Historique des prises')

@section('styles')
<style>
    .history-wrapper {
        max-width: 1120px;
        margin: 0 auto;
        width: 100%;
    }

    .history-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }

    .history-top h1 {
        font-size: 30px;
        font-weight: 700;
        color: #1f2d3d;
        margin: 0 0 6px 0;
    }

    .history-top p {
        color: #6b7280;
        margin: 0;
        font-size: 14px;
    }

    .filter-bar {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .filter-btn {
        text-decoration: none;
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        background-color: #ffffff;
        color: #4b5563;
        border: 1px solid #e5e7eb;
        transition: all 0.2s ease;
    }

    .filter-btn:hover,
    .filter-btn.is-active {
        background-color: #268b80;
        color: #ffffff;
        border-color: #268b80;
    }

    .history-card {
        background-color: #ffffff;
        padding: 26px 28px;
        border-radius: 14px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
        border: 1px solid #eef2f1;
        overflow-x: auto;
    }

    .history-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .history-summary {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        font-size: 13px;
        color: #6b7280;
    }

    .summary-pill {
        background-color: #e8f5f2;
        color: #1f7a70;
        padding: 4px 11px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 700;
    }

    .search-box {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .search-input {
        padding: 8px 12px;
        border: 1px solid #d5dde0;
        border-radius: 8px;
        font-size: 13.5px;
        color: #1f2d3d;
        outline: none;
        min-width: 210px;
    }

    .search-input:focus {
        border-color: #268b80;
    }

    .reset-btn {
        background-color: #f4f8f7;
        color: #344b59;
        border: 1px solid #dce6e3;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.2s ease, color 0.2s ease;
    }

    .reset-btn:hover {
        background-color: #e5f3ef;
        color: #268b80;
    }

    .history-table {
        width: 100%;
        border-collapse: collapse;
    }

    .history-table th,
    .history-table td {
        padding: 14px 16px;
        text-align: left;
        border-bottom: 1px solid #eef2f1;
        font-size: 14px;
    }

    .history-table th {
        color: #268b80;
        font-weight: 700;
        background-color: #f9fbfb;
        white-space: nowrap;
    }

    .med-name {
        text-transform: capitalize;
    }

    .nowrap-cell {
        white-space: nowrap;
    }

    .status {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-taken {
        background-color: #e3f5e9;
        color: #25804a;
    }

    .status-pending {
        background-color: #eaf1f5;
        color: #4b6b82;
    }

    .status-postponed {
        background-color: #fff3df;
        color: #a87322;
    }

    .status-missed {
        background-color: #ffeded;
        color: #cd5555;
    }

    .empty-state {
        text-align: center;
        padding: 38px 16px;
        color: #6b7280;
    }

    .empty-state h3 {
        color: #1f2d3d;
        margin-bottom: 6px;
        font-size: 17px;
    }

    .no-match-row td {
        text-align: center;
        color: #6b7280;
        padding: 24px 16px;
    }

    @media (max-width: 700px) {
        .search-input {
            width: 100%;
            min-width: 0;
        }
    }
</style>
@endsection

@section('content')
@php
    $totalCount = $intakes->count();
    $takenCount = $intakes->where('status', 'taken')->count();
@endphp

<div class="history-wrapper">
    <div class="history-top">
        <div>
            <h1>Historique des prises</h1>
            <p>Consultez l'historique complet de vos prises de médicaments.</p>
        </div>
    </div>

    <div class="filter-bar">
        <a href="{{ route('intakes.history') }}"
           class="filter-btn {{ empty($statusFilter) ? 'is-active' : '' }}">
            Toutes
        </a>
        <a href="{{ route('intakes.history', ['status' => 'taken']) }}"
           class="filter-btn {{ ($statusFilter ?? '') === 'taken' ? 'is-active' : '' }}">
            Pris
        </a>
        <a href="{{ route('intakes.history', ['status' => 'postponed']) }}"
           class="filter-btn {{ ($statusFilter ?? '') === 'postponed' ? 'is-active' : '' }}">
            Reporté
        </a>
        <a href="{{ route('intakes.history', ['status' => 'missed']) }}"
           class="filter-btn {{ ($statusFilter ?? '') === 'missed' ? 'is-active' : '' }}">
            Manqué
        </a>
        <a href="{{ route('intakes.history', ['status' => 'pending']) }}"
           class="filter-btn {{ ($statusFilter ?? '') === 'pending' ? 'is-active' : '' }}">
            En attente
        </a>
    </div>

    <div class="history-card">
        @if($intakes->isEmpty())
            <div class="empty-state">
                <h3>Aucun enregistrement trouvé</h3>
                <p>L'historique de vos prises s'affichera ici au fil du temps.</p>
            </div>
        @else
            <div class="history-card-header">
                <div class="history-summary">
                    <span class="summary-pill">{{ $takenCount }} / {{ $totalCount }} pris</span>
                    <span>Affichage : <strong id="visibleHistoryCount">{{ $totalCount }}</strong> entrée(s)</span>
                </div>

                <div class="search-box">
                    <input
                        type="text"
                        id="historySearch"
                        class="search-input"
                        placeholder="Rechercher un médicament..."
                        oninput="filterHistory()"
                    >
                    <button type="button" class="reset-btn" onclick="resetHistorySearch()">
                        Réinitialiser
                    </button>
                </div>
            </div>

            @php
                $statusLabels = [
                    'taken' => 'Pris',
                    'pending' => 'En attente',
                    'postponed' => 'Reporté',
                    'missed' => 'Manqué',
                ];
            @endphp

            <table class="history-table" id="historyTable">
                <thead>
                    <tr>
                        <th>Médicament</th>
                        <th>Dosage</th>
                        <th>Date et heure prévues</th>
                        <th>Pris le</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($intakes as $intake)
                        <tr class="history-row" data-med="{{ strtolower($intake->medication->name ?? '') }}">
                            <td><strong class="med-name">{{ $intake->medication->name }}</strong></td>
                            <td>{{ $intake->medication->dosage }}</td>
                            <td class="nowrap-cell">{{ $intake->scheduled_at->format('d/m/Y H:i') }}</td>
                            <td class="nowrap-cell">
                                {{ $intake->taken_at ? $intake->taken_at->format('d/m/Y H:i') : '-' }}
                            </td>
                            <td>
                                <span class="status status-{{ $intake->status }}">
                                    {{ $statusLabels[$intake->status] ?? $intake->status }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                    <tr id="noHistoryMatch" class="no-match-row" style="display: none;">
                        <td colspan="5">Aucune prise ne correspond à ce médicament.</td>
                    </tr>
                </tbody>
            </table>
        @endif
    </div>
</div>

<script>
    function filterHistory() {
        const input = document.getElementById('historySearch');
        const query = input ? input.value.trim().toLowerCase() : '';
        const rows = document.querySelectorAll('#historyTable .history-row');
        const noMatch = document.getElementById('noHistoryMatch');
        const countEl = document.getElementById('visibleHistoryCount');
        let visible = 0;

        rows.forEach((row) => {
            const med = row.getAttribute('data-med') || '';
            if (!query || med.includes(query)) {
                row.style.display = '';
                visible++;
            } else {
                row.style.display = 'none';
            }
        });

        if (countEl) {
            countEl.textContent = visible;
        }
        if (noMatch) {
            noMatch.style.display = visible === 0 ? '' : 'none';
        }
    }

    function resetHistorySearch() {
        const input = document.getElementById('historySearch');
        if (input) {
            input.value = '';
        }
        filterHistory();
    }
</script>
@endsection