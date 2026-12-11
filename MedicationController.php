<?php

namespace App\Http\Controllers;

use App\Models\Medication;
use Illuminate\Http\Request;

class MedicationController extends Controller
{
    public function index(Request $request)
    {
        $medications = $request->user()
            ->medications()
            ->with('familyMember')
            ->latest()
            ->get();

        return view('medications.index', compact('medications'));
    }

    public function create(Request $request)
    {
        $familyMembers = $request->user()
            ->familyMembers()
            ->orderBy('name')
            ->get();

        return view('medications.create', compact('familyMembers'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateMedication($request);

        $request->user()->medications()->create($validated);

        return redirect()->route('medications.index')
            ->with('success', 'Médicament ajouté avec succès !');
    }

    public function edit(Request $request, Medication $medication)
    {
        abort_unless($medication->user_id === $request->user()->id, 403);

        $familyMembers = $request->user()
            ->familyMembers()
            ->orderBy('name')
            ->get();

        return view('medications.edit', compact('medication', 'familyMembers'));
    }

    public function update(Request $request, Medication $medication)
    {
        abort_unless($medication->user_id === $request->user()->id, 403);

        $validated = $this->validateMedication($request);

        $medication->update($validated);

        return redirect()->route('medications.index')
            ->with('success', 'Médicament modifié avec succès !');
    }

    public function destroy(Request $request, Medication $medication)
    {
        abort_unless($medication->user_id === $request->user()->id, 403);

        $medication->delete();

        return redirect()->route('medications.index')
            ->with('success', 'Médicament supprimé avec succès !');
    }

    private function validateMedication(Request $request): array
    {
        $validated = $request->validate([
            'family_member_id' => 'nullable|integer',
            'name' => 'required|string|max:255',
            'dosage' => 'required|string|max:255',
            'form' => 'nullable|string|max:100',
            'stock_quantity' => 'required|integer|min:0',
            'stock_alert_threshold' => 'required|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        if (!empty($validated['family_member_id'])) {
            $member = $request->user()
                ->familyMembers()
                ->findOrFail($validated['family_member_id']);

            $validated['family_member_id'] = $member->id;
        } else {
            $validated['family_member_id'] = null;
        }

        return $validated;
    }
    public function renew(Request $request, Medication $medication)
{
    abort_if($medication->user_id !== auth()->id(), 403);

    // Exemple 1 : Réactiver / renouveler directement sur la fiche du médicament
    $newStock = $request->filled('stock_quantity')
        ? (int) $request->input('stock_quantity')
        : max((int) ($medication->stock_alert_threshold ?? 5) * 2, 10);

    $medication->update([
        'stock_quantity' => $newStock,
        'status' => 'active', // ila kan 3ndek champ status (sinon 7aydih)
    ]);

    return redirect()
        ->route('medications.index')
        ->with('success', 'Le traitement de ' . $medication->name . ' a été renouvelé avec succès.');
}
}