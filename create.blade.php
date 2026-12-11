@extends('layouts.app')

@section('title', 'Ajouter un rappel - DawaCare')
@section('topbar_title', 'Ajouter un rappel')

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
        margin-bottom: 22px;
        color: #1f2d3d;
        font-size: 24px;
        font-weight: 700;
    }

    .notice {
        background: #eaf5f2;
        color: #266c60;
        padding: 13px 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 13.5px;
        line-height: 1.5;
    }

    .notice a {
        color: #1f7a70;
        font-weight: 700;
        text-decoration: underline;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .label-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 8px;
    }

    .form-group > label,
    .label-row > label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #263445;
        font-size: 14px;
    }

    .label-row > label {
        margin-bottom: 0;
    }

    .select-all-btn {
        background: #eaf5f2;
        color: #268b80;
        border: 1px solid #cde6e0;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.2s ease, color 0.2s ease;
    }

    .select-all-btn:hover {
        background: #268b80;
        color: #ffffff;
    }

    .med-meta-hint {
        display: block;
        color: #6b7280;
        font-size: 12.5px;
        margin-top: 5px;
    }

    .form-group input[type="time"],
    .form-group input[type="date"],
    .form-group select,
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
    .form-group select:focus,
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
    <h2>Ajouter un rappel</h2>

    @if($medications->isEmpty())
        <div class="notice">
            Vous devez d'abord ajouter un médicament.
            <a href="{{ route('medications.create') }}">
                Ajouter un médicament
            </a>
        </div>
    @else
        <p class="notice">
            Définissez les horaires selon les instructions de votre professionnel de santé.
        </p>

        <form action="{{ route('schedules.store') }}" method="POST" onsubmit="return validateScheduleForm()">
            @csrf

            <div class="form-group">
                <label for="medication_id">Médicament</label>
                <select id="medication_id" name="medication_id" onchange="updateMedicationMeta()" required>
                    <option value="" data-form="">Choisir un médicament</option>
                    @foreach($medications as $medication)
                        <option
                            value="{{ $medication->id }}"
                            data-form="{{ $medication->form ?? '' }}"
                            {{ old('medication_id') == $medication->id ? 'selected' : '' }}
                        >
                            {{ $medication->name }} - {{ $medication->dosage }}
                        </option>
                    @endforeach
                </select>
                <span id="medFormHint" class="med-meta-hint" style="display: none;"></span>
                @error('medication_id')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="reminder_time">Heure de prise</label>
                <input
                    id="reminder_time"
                    type="time"
                    name="reminder_time"
                    value="{{ old('reminder_time') }}"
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
                    value="{{ old('start_date', date('Y-m-d')) }}"
                    onchange="syncEndDateMin()"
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
                    value="{{ old('end_date') }}"
                    min="{{ old('start_date', date('Y-m-d')) }}"
                >
                @error('end_date')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <div class="label-row">
                    <label>Jours de prise</label>
                    <button type="button" id="toggleAllDaysBtn" class="select-all-btn" onclick="toggleAllDays()">
                        Tous les jours
                    </button>
                </div>
                <div class="days">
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
                    @endphp

                    @foreach($days as $key => $label)
                        <label>
                            <input
                                type="checkbox"
                                name="days_of_week[]"
                                class="day-checkbox"
                                value="{{ $key }}"
                                onchange="syncToggleDaysButton()"
                                {{ in_array($key, old('days_of_week', [])) ? 'checked' : '' }}
                            >
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
                <span id="daysClientError" class="error" style="display: none;">
                    Veuillez sélectionner au moins un jour de prise.
                </span>
                @error('days_of_week')
                    <span class="error">{{ $message }}</span>
                @enderror
                @error('days_of_week.*')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="dose_instruction">Instruction de prise (facultatif)</label>
                <textarea
                    id="dose_instruction"
                    name="dose_instruction"
                    rows="3"
                    placeholder="Instruction indiquée sur la prescription..."
                >{{ old('dose_instruction') }}</textarea>
                @error('dose_instruction')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="buttons">
                <button type="submit" class="btn-submit">
                    Enregistrer le rappel
                </button>

                <a href="{{ route('schedules.index') }}" class="btn-cancel">
                    Annuler
                </a>
            </div>
        </form>
    @endif
</div>

<script>
    function updateMedicationMeta() {
        const select = document.getElementById('medication_id');
        const hint = document.getElementById('medFormHint');
        if (!select || !hint) return;

        const selected = select.options[select.selectedIndex];
        const form = selected ? selected.getAttribute('data-form') : '';

        if (form) {
            hint.textContent = 'Forme : ' + form;
            hint.style.display = 'block';
        } else {
            hint.textContent = '';
            hint.style.display = 'none';
        }
    }

    function syncEndDateMin() {
        const startInput = document.getElementById('start_date');
        const endInput = document.getElementById('end_date');
        if (!startInput || !endInput) return;

        if (startInput.value) {
            endInput.min = startInput.value;
        }
    }

    function getDayCheckboxes() {
        return Array.from(document.querySelectorAll('.day-checkbox'));
    }

    function syncToggleDaysButton() {
        const boxes = getDayCheckboxes();
        const btn = document.getElementById('toggleAllDaysBtn');
        const err = document.getElementById('daysClientError');
        if (!boxes.length || !btn) return;

        const checkedCount = boxes.filter(b => b.checked).length;
        btn.textContent = (checkedCount === boxes.length) ? 'Tout décocher' : 'Tous les jours';

        if (checkedCount > 0 && err) {
            err.style.display = 'none';
        }
    }

    function toggleAllDays() {
        const boxes = getDayCheckboxes();
        if (!boxes.length) return;

        const allChecked = boxes.every(b => b.checked);
        boxes.forEach(b => {
            b.checked = !allChecked;
        });
        syncToggleDaysButton();
    }

    function validateScheduleForm() {
        const checkedCount = getDayCheckboxes().filter(b => b.checked).length;
        const err = document.getElementById('daysClientError');

        if (checkedCount === 0) {
            if (err) err.style.display = 'block';
            return false;
        }

        if (err) err.style.display = 'none';
        return true;
    }

    document.addEventListener('DOMContentLoaded', function () {
        updateMedicationMeta();
        syncEndDateMin();
        syncToggleDaysButton();
    });
</script>
@endsection     