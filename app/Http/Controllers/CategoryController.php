<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    private const MESSAGES = [
        'name.required' => 'Le nom est obligatoire.',
        'name.max' => 'Le nom ne doit pas dépasser 100 caractères.',
        'name.unique' => 'Cette catégorie existe déjà.',
    ];

    public function index()
    {
        return view('categories.index', [
            'categories' => Category::withCount(['incidentTypes', 'tickets'])->orderBy('name')->get(),
        ]);
    }

    public function show(Category $category)
    {
        $category->load(['incidentTypes' => fn ($q) => $q->withCount('tickets')->orderBy('name')]);

        return view('categories.show', compact('category'));
    }

    public function store(Request $request)
    {
        $data = $request->validateWithBag('create', [
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
        ], self::MESSAGES);

        $category = Category::create($data);

        return redirect()
            ->route('categories.show', $category)
            ->with('success', "La catégorie « {$category->name} » a été ajoutée. Vous pouvez maintenant lui ajouter des types d'incidents.");
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validateWithBag('edit', [
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category->id)],
        ], self::MESSAGES);

        $category->update($data);

        return back()->with('success', "La catégorie « {$category->name} » a été modifiée.");
    }

    public function destroy(Category $category)
    {
        if ($category->tickets()->exists()) {
            return back()->withErrors(['delete' => "La catégorie « {$category->name} » est utilisée par des tickets et ne peut pas être supprimée."]);
        }

        $name = $category->name;
        $category->delete(); // supprime aussi ses types et ses liens avec les ingénieurs

        return redirect()
            ->route('categories.index')
            ->with('success', "La catégorie « {$name} » a été supprimée.");
    }
}