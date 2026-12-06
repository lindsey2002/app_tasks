<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_creer_tache(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['user_id' => $user->id]);

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/tasks', [
            'category_id'     => $category->id,
            'title'           => 'Implémenter le TaskController',
            'description'     => 'Créer les méthodes CRUD et les validations.',
            'due_date'        => '2026-09-30',
            'estimated_hours' => 3.5,
            'status'          => 'pending',
        ]);

        $response->assertStatus(201)
                 ->assertJsonStructure(['message', 'task' => ['id', 'title', 'category_id']]);

        $this->assertDatabaseHas('tasks', [
            'title'     => 'Implémenter le TaskController',
            'user_id'   => $user->id,
            'category_id' => $category->id,
        ]);
    }

    public function test_lister_taches(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $categoryUser = Category::factory()->create(['user_id' => $user->id]);
        $categoryOther = Category::factory()->create(['user_id' => $otherUser->id]);

        Task::factory()->count(3)->create(['user_id' => $user->id, 'category_id' => $categoryUser->id]);
        Task::factory()->create(['user_id' => $otherUser->id, 'category_id' => $categoryOther->id]);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/tasks');

        $response->assertStatus(200)
                 ->assertJsonCount(3);
    }

    public function test_peut_pas_voir_la_tache_d_un_autre(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        
        $category = Category::factory()->create(['user_id' => $otherUser->id]);
        $task = Task::factory()->create(['user_id' => $otherUser->id, 'category_id' => $category->id]);

        Sanctum::actingAs($user);

        $response = $this->getJson("/api/tasks/{$task->id}");

        $response->assertStatus(403);
    }

    public function test_peut_pas_assigner_une_categorie_d_un_autre(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $categoryOther = Category::factory()->create(['user_id' => $otherUser->id]);

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/tasks', [
            'category_id'     => $categoryOther->id,
            'title'           => 'Tâche invalide',
            'due_date'        => '2026-09-30',
            'estimated_hours' => 2,
        ]);

        $response->assertStatus(403);
    }

    public function test_supprimer_sa_tache(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $task = Task::factory()->create(['user_id' => $user->id, 'category_id' => $category->id]);

        Sanctum::actingAs($user);

        $response = $this->deleteJson("/api/tasks/{$task->id}");

        $response->assertStatus(200);

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }
}
