@extends('layouts.app')

@section('title', 'Dashboard - DawaCare')
@section('topbar_title', 'Tableau de bord')

@section('styles')
<style>
    .dashboard-wrapper {
        max-width: 1320px;
        margin: 0 auto;
        width: 100%;
    }

    /* WELCOME */
    .welcome {
        background: linear-gradient(120deg, #268b80, #4aa99a);
        color: #ffffff;
        border-radius: 16px;
        padding: 30px 32px;
        margin-bottom: 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        box-shadow: 0 4px 16px rgba(38, 139, 128, 0.15);
    }

    .welcome h1 {
        font-size: 26px;
        margin-bottom: 10px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .welcome p {
        font-size: 14px;
        line-height: 1.7;
        color: #e8f7f3;
        margin: 0;
    }

    .add-btn {
        display: inline-block;
        background: #ffffff;
        color: #268b80;
        padding: 12px 19px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 700;
        font-size: 14px;
        white-space: nowrap;
        transition: transform 0.2s ease, background-color 0.2s ease;
    }

    .add-btn:hover {
        background: #f2fbf8;
        transform: translateY(-2px);
    }

    /* STATISTICS */
    .section-title {
        margin-bottom: 18px;
        font-size: 19px;
        font-weight: 700;
        color: #1f2d3d;
    }

    .stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 32px;
    }

    .stat-card {
        background: #ffffff;
        padding: 24px;
        border-radius: 14px;
        border: 1px solid #eef2f1;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
    }

    .stat-card .number {
        font-size: 30px;
        font-weight: 700;
        margin: 12px 0 6px;
        color: #1f2d3d;
    }

    .stat-card p {
        color: #6b7280;
        font-size: 13.5px;
        margin: 0;
    }

    .stat-icon {
        font-size: 23px;
    }

    /* MODULES */
    .modules {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 28px;
    }

    .module-card {
        background: #ffffff;
        padding: 23px;
        border-radius: 14px;
        border: 1px solid #eef2f1;
        text-decoration: none;
        color: inherit;
        transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        min-height: 165px;
        display: block;
    }

    a.module-card:hover {
        transform: translateY(-4px);
        border-color: #268b80;
        box-shadow: 0 6px 20px rgba(38, 139, 128, 0.1);
    }

    .module-icon {
        font-size: 25px;
        margin-bottom: 14px;
    }

    .module-card h3 {
        color: #268b80;
        font-size: 16px;
        margin-bottom: 8px;
        font-weight: 700;
    }

    .module-card p {
        font-size: 13.5px;
        color: #6b7280;
        line-height: 1.6;
        margin: 0;
    }

    .module-card.disabled {
        opacity: 0.72;
    }

    .module-card .status {
        display: inline-block;
        margin-top: 12px;
        color: #a18b54;
        font-size: 11px;
        font-weight: 600;
        background: #f8f3e8;
        padding: 4px 9px;
        border-radius: 6px;
    }

    /* STOCK ALERTS */
    .stock-section {
        background: #ffffff;
        border-radius: 14px;
        padding: 24px 26px;
        border: 1px solid #eef2f1;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
    }

    .stock-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 13px 0;
        border-bottom: 1px solid #eef2f1;
        gap: 15px;
        font-size: 14px;
    }

    .stock-item:last-child {
        border-bottom: none;
    }

    .stock-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .stock-warning {
        color: #c17a31;
        font-size: 13px;
        font-weight: 700;
        background: #fff7ed;
        padding: 5px 11px;
        border-radius: 999px;
    }

    .stock-update-link {
        color: #268b80;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .stock-update-link:hover {
        text-decoration: underline;
    }

    .empty-stock {
        color: #6b7280;
        font-size: 14px;
        margin: 0;
    }

    @media (max-width: 1000px) {
        .modules {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 700px) {
        .welcome {
            flex-direction: column;
            align-items: flex-start;
        }

        .modules,
        .stats {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="dashboard-wrapper">
    <!-- WELCOME -->
    <section class="welcome">
        <div>
            <h1>
                Bonjour, {{ auth()->user()->name }} !
            </h1>
            <p>
                Bienvenue sur votre espace personnel.
                Organisez et suivez vos médicaments facilement.
            </p>
        </div>

        <a href="{{ route('medications.create') }}" class="add-btn">
            + Ajouter un médicament
        </a>
    </section>

    <!-- STATISTICS -->
    <h2 class="section-title">Vue d'ensemble</h2>
    <section class="stats">
        <div class="stat-card">
            <div class="stat-icon">💊</div>
            <div class="number">
                {{ $medicationCount }}
            </div>
            <p>Médicaments enregistrés</p>
        </div>

        <div class="stat-card">
            <div class="stat-icon">⚠️</div>
            <div class="number">
                {{ $lowStockCount }}
            </div>
            <p>Médicaments avec stock faible</p>
        </div>
    </section>

    <!-- MODULES -->
    <h2 class="section-title">Mes fonctionnalités</h2>
    <section class="modules">
        <a href="{{ route('medications.index') }}" class="module-card">
            <div class="module-icon">💊</div>
            <h3>Gestion des médicaments</h3>
            <p>
                Ajouter, consulter et gérer vos médicaments.
            </p>
        </a>

        <a href="{{ route('schedules.index') }}" class="module-card">
            <div class="module-icon">⏰</div>
            <h3>Planning des prises</h3>
            <p>
                Organiser les horaires de vos médicaments.
            </p>
        </a>

        <a href="{{ route('intakes.index') }}" class="module-card">
            <div class="module-icon">✅</div>
            <h3>Suivi des prises</h3>
            <p>
                Confirmer et suivre l'état de vos prises du jour.
            </p>
        </a>

        <a href="{{ route('intakes.history') }}" class="module-card">
            <div class="module-icon">📋</div>
            <h3>Historique</h3>
            <p>
                Consulter le journal complet de vos prises passées.
            </p>
        </a>

        <a href="{{ route('statistics.index') }}" class="module-card">
            <div class="module-icon">📊</div>
            <h3>Statistiques</h3>
            <p>
                Consulter vos données de suivi.
            </p>
        </a>
    </section>

    <!-- STOCK ALERTS -->
    <section class="stock-section">
        <h2 class="section-title">Alertes de stock</h2>

        @forelse($lowStockMedications as $medication)
            <div class="stock-item">
                <strong>{{ $medication->name }}</strong>
                <div class="stock-actions">
                    <span class="stock-warning">
                        Stock restant : {{ $medication->stock_quantity }}
                    </span>
                    <a href="{{ route('medications.edit', $medication->id) }}" class="stock-update-link">
                        Mettre à jour
                    </a>
                </div>
            </div>
        @empty
            <p class="empty-stock">
                Aucun médicament en stock faible pour le moment.
            </p>
        @endforelse
    </section>
</div>
@endsection