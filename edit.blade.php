@extends('layouts.app')

@section('title', 'Modifier un rappel - DawaCare')
@section('topbar_title', 'Modifier un rappel')

@section('styles')
<style>
    .schedule-form-container {
        max-width: 680px;
        margin: 15px auto;
        padding: 32px;
        background: #ffffff;
        border-radius: 14px;
        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.04);
        border: 1px solid #eef2f1;
    }

    .schedule-form-container h2 {
        margin-bottom: 10px;
        color: #1f2d3d;
        font-size: 24px;
        font-weight: 700;
    }

    .med-summary {
        margin-bottom: 22px;
        padding: 12px 15px;
        background: #f4f8f7;
        border-radius: 8px;
        color: #4b5563;
        font-size: 14px;
    }

    .med-summary strong {
        color: #1f2d3d;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group > label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #263445;
        font-size: 14px;
    }

    .form-group input[type="time"],
    .form-group input[type="date"],
    .form-group textarea {
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #d5dde0;
        border-radius: 8px;
        font-size: 15px;
        color: #1f2d3d;
        background-color: #ffffff;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #268b80;
        box-shadow: 0 0 0 3px rgba(38, 139, 128, 0.12);
    }

    .days {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        padding: 12px;
        background: #f9fbfb;
        border: 1px solid #e6ecea;
        border-radius: 8px;
    }

    .days label {
        display: flex;
        align-items: center;
        gap: 7px;
        font-weight: 500;
        font-size: 13.5px;
        color: #263445;
        cursor: pointer;
        margin: 0;
    }

    .days input[type="checkbox"] {
        width: auto;
        accent-color: #268b80;
        cursor: pointer;
    }

    .error {
        display: block;
        color: #d9534f;
        margin-top: 6px;
        font-size: 13px;
        font-weight: 500;
    }

    .buttons {
        display: flex;
        gap: 12px;
        margin-top: 26px;
        flex-wrap: wrap;
    }

    .btn-submit {
        background: #268b80;
        color: #ffffff;
        border: none;
        padding: 12px 22px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        transition: background-color 0.2s ease;
    }

    .btn-submit:hover {
        background: #1f746b;
    }

    .btn-cancel {
        background: #6b7280;
        color: #ffffff;
        padding: 12px 22px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        transition: background-color 0.2s ease;
    }

    .btn-cancel:hover {
        background: #4b5563;
    }

    @media (max-width: 600px) {
        .days {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>
@endsection

@section('content')
<div class="schedule-form-container">
    <h2>Modifier un rappel</h2>

    <p class="med-summary">
        Médicament : <strong>{{ $schedule->medication->name }}</strong>
        @if(!empty($schedule->medication->dosage))
            ({{ $schedule->medication->dosage }})
        @endif
    </p>

    <form action="{{ route('schedules.update', $schedule) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="reminder_time">Heure de prise</label>
            <input
                id="reminder_time"
                type="time"
                name="reminder_time"
                value="{{ old('reminder_time', substr($schedule->reminder_time, 0, 5)) }}"
                required
            >
            @error('reminder_time')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="start_date">Date de début</label>
            <input
                id="start_date"
                type="date"
                name="start_date"
                value="{{ old('start_date', $schedule->start_date->format('Y-m-d')) }}"
                required
            >
            @error('start_date')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="end_date">Date de fin (facultatif)</label>
            <input
                id="end_date"
                type="date"
                name="end_date"
                value="{{ old('end_date', $schedule->end_date?->format('Y-m-d')) }}"
            >
            @error('end_date')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>Jours de prise</label>
            @php
                $days = [
                    'monday' => 'Lundi',
                    'tuesday' => 'Mardi',
                    'wednesday' => 'Mercredi',
                    'thursday' => 'Jeudi',
                    'friday' => 'Vendredi',
                    'saturday' => 'Samedi',
                    'sunday' => 'Dimanche',
                ];

                $selectedDays = old('days_of_week', $schedule->days_of_week ?? []);
            @endphp

            <div class="days">
                @foreach($days as $key => $label)
                    <label>
                        <input
                            type="checkbox"
                            name="days_of_week[]"
                            value="{{ $key }}"
                            {{ in_array($key, $selectedDays) ? 'checked' : '' }}
                        >
                        <span>{{ $label }}</span>
                    </label>
                @endforeach
            </div>

            @error('days_of_week')
                <span class="error">{{ $message }}</span>
            @enderror
            @error('days_of_week.*')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="dose_instruction">Instruction de prise</label>
            <textarea
                id="dose_instruction"
                name="dose_instruction"
                rows="3"
            >{{ old('dose_instruction', $schedule->dose_instruction) }}</textarea>
            @error('dose_instruction')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="buttons">
            <button type="submit" class="btn-submit">
                Enregistrer les modifications
            </button>

            <a href="{{ route('schedules.index') }}" class="btn-cancel">
                Annuler
            </a>
        </div>
    </form>
</div>
@endsection