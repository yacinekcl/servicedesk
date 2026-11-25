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

    public function destroy(IncidentType $incidentType)
    {
        if ($incidentType->tickets()->exists()) {
            return back()->withErrors(['delete' => "Le type « {$incidentType->name} » est utilisé par des tickets et ne peut pas être supprimé."]);
        }

        $categoryId = $incidentType->category_id;
        $name = $incidentType->name;
        $incidentType->delete();

        return redirect()
            ->route('categories.show', $categoryId)
            ->with('success', "Le type « {$name} » a été supprimé.");
    }
}