<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Task;
use Carbon\Carbon;

class TaskController extends Controller
{
    // Lister toutes les taches
    public function index(Request $request)
    {
        $tasks = $request->user()->tasks()->with('category')->get();
        return response()->json($tasks, 200);
    }

    /**
     * Creation d'une nouvelle tache dans le stockage
     */
    public function store(Request $request)
    {
        $fields = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date',
            'estimated_hours' => 'required|numeric|min:0.5',
            'status' => 'nullable|string|in:pending,in_progress,completed',
        ]);

        $category = Category::where('id', $fields['category_id'])
            ->where('user_id', $request->user()->id)
            ->first();

        if(!$category){
            return response()->json(['message' => 'Categorie non valide'], 403);
        }

        $task = $request->user()->tasks()->create([
            'category_id' => $fields['category_id'],
            'title' => $fields['title'],
            'description' => $fields['description'] ?? null,
            'due_date' => $fields['due_date'],
            'estimated_hours' => $fields['estimated_hours'],
            'status' => $fields['status'] ?? 'pending',
        ]);

        return response()->json([
            'message' => 'Tache creee sans soucis',
            'task' => $task->load('category'),
        ], 201);
    }

    /**
     * Afficher les taches specifiques
     */
    public function show(Request $request, Task $task)
    {
        if($task->user_id !== $request->user()->id){
            return response()->json(['message' => 'Action non autorisee'], 403);
        }

        return response()->json($task->load('category'), 200);
    }

    /**
     * Mettre a jour une tache dans le stockage
     */
    public function update(Request $request, Task $task)
    {
        if($task->user_id !== $request->user()->id){
            return response()->json(['message' => 'Action non autorisee'], 403);
        }

        $fields = $request->validate([
            'category_id' => 'sometimes|required|exists:categories,id',
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'sometimes|required|date',
            'estimated_hours' => 'sometimes|required|numeric|min:0.5',
            'status' => 'sometimes|required|string|in:pending,in_progress,completed',
        ]);

        if(isset($fields['category_id'])){
            $category = Category::where('id', $fields['category_id'])
                ->where('user_id', $request->user()->id)
                ->first();

            if(!($category)){
                return response()->json(['message' => 'Categorie non valide'], 403);
            }
        }

        $task->update($fields);

        return response()->json([
            'message' => 'Tache mise a jour sans soucis',
            'task' => $task->load('category'),
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Task $task)
    {
        if($task->user_id !== $request->user()->id){
            return response()->json(['message' => 'Action non autorisee'], 403);
        }

        $task->delete();

        return response()->json([
            'message' => 'Tache supprimee sans soucis',
        ], 200);
    }

    public function dailyLoad(Request $request)
    {
        $date = $request->query('date', now()->toDateString());
        $maxHours = (float) $request->query('max_hours', 8);

        $totalHours = (float) $request->user()->tasks()
            ->whereDate('due_date', Carbon::parse($date)->toDateString())
            ->sum('estimated_hours');

        return response()->json([
            'date' =>Carbon::parse($date)->toDateString(),
            'total_hours' => $totalHours,
            'max_hours' => $maxHours,
            'is_overload' => $totalHours > $maxHours,
            'alert' => $totalHours > $maxHours ? 'Capacite journaliere depasse' : null,
        ], 200);
    }
}
