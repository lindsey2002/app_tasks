<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    // Lister les categories de l'utilsateur connecte
    public function index(Request $request)
    {
        $categories = $request->user()->categories;

        return response()->json($categories, 200);
    }

    // Creer une categorie
    public function store(Request $request)
    {
        $fields = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category = $request->user()->categories()->create([
            'name' => $fields['name'],
        ]);

        return response()->json([
            'message' => 'Categorie creee avec succes',
            'category' => $category,
        ], 201);
    }

    // Afficher une categorie specifique
    public function show(Request $request, Category $category)
    {
        if($category->user_id !== $request->user()->id)
            {
                return response()->json(['message' => 'Action non autorisee'], 403);
            }
            return response()->json($category, 200);
    }

    public function update(Request $request, Category $category)
    {
        if($category->user_id !== $request->user()->id){
            return response()->json(['message' => 'Action non autorisee'], 403);
        }

        $fields =  $request->validate(['name' => 'required|string|max:255',]);
        $category->update(['name' => $fields['name']]);
        return response()->json([
            'message' => 'Categorie mise a jour avec bravour',
            'category' => $category ,
        ], 200);
    }

    // Supprimer une categorie
    public function destroy(Request $request, Category $category)
    {
        if($category->user_id !== $request->user()->id){
            return response()->json(['message' => 'Action non autorisee',], 403);
        }

        $category->delete();
        return response()->json(['message' => 'Categorie suprimee',], 200);
    }

    // Suppresion de plusieur categories d'un coup
    public function destroyMultiple(Request $request)
    {
        $fields = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:categories,id',
        ]);

        // On ne supprime que les categories selectionnes et qui appartiennent a l'utilisateur
        $deletedCount = $request->user()->categories()
                ->whereIn('id', $fields['ids'])
                ->delete();
        return response()->json([
            'message' => '{$deletedCount} categories supprimees',], 200);
    }

}
