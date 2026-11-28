<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\IncidentType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class IncidentTypeController extends Controller
{
    private const MESSAGES = [
        'name.required' => 'Le nom est obligatoire.',
        'name.max' => 'Le nom ne doit pas dépasser 100 caractères.',
        'name.unique' => 'Ce type existe déjà dans cette catégorie.',
    ];

    public function store(Request $request, Category $category)
    {
        $data = $request->validateWithBag('create', [
            'name' => [
                'required', 'string', 'max:100',
                Rule::unique('incident_types', 'name')->where('category_id', $category->id),
            ],
        ], self::MESSAGES);

        $type = $category->incidentTypes()->create($data);

        return redirect()
            ->route('categories.show', $category)
            ->with('success', "Le type « {$type->name} » a été ajouté.");
    }

    public function update(Request $request, IncidentType $incidentType)
    {
        $data = $request->validateWithBag('edit', [
            'name' => [
                'required', 'string', 'max:100',
                Rule::unique('incident_types', 'name')
                    ->where('category_id', $incidentType->category_id)
                    ->ignore($incidentType->id),
            ],
        ], self::MESSAGES);

        $incidentType->update($data);

        return redirect()
            ->route('categories.show', $incidentType->category_id)
            ->with('success', "Le type « {$incidentType->name} » a été modifié.");
    }

    public function toggle(IncidentType $incidentType)
    {
        $incidentType->update(['is_active' => ! $incidentType->is_active]);

        return back()->with('success', $incidentType->is_active
            ? "Le type « {$incidentType->name} » est activé."
            : "Le type « {$incidentType->name} » est désactivé : il n'apparaît plus dans « Nouveau ticket ».");
    }
}