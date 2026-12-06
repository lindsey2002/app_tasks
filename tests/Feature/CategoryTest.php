<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Category;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

class CategoryTest extends TestCase
{
    use RefreshDatabase;
    public function test_creation_categorie(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/categories', ['name' => 'Projets Laravel',]);
        
        $response->assertStatus(201)
                 ->assertJsonStructure(['message', 'category' =>['id', 'name', 'user_id']]);
        
        $this->assertDatabaseHas('categories', [
            'name' => 'Projets Laravel',
            'user_id' => $user->id,
        ]);
    }

    public function test_lister_catgories(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        Category::factory()->count(2)->create(['user_id' => $user->id]);
        Category::factory()->create(['user_id' => $otherUser->id]);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/categories');

        $response->assertStatus(200)
                 ->assertJsonCount(2);
    }

    public function test_impossible_acces(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $category = Category::factory()->create(['user_id' => $otherUser->id]);

        Sanctum::actingAs($user);

        $response = $this->getJson("/api/categories/{$category->id}");

        $response->assertStatus(403);
    }

    public function test_supprimer_plusieurs_categories(): void
    {
        $user = User::factory()->create();
        $categories = Category::factory()->count(3)->create(['user_id' => $user->id]);

        Sanctum::actingAs($user);

        $idsToDelete = $categories->pluck('id')->toArray();
        $response = $this->deleteJson('/api/categories/bulk-delete', ['ids' => $idsToDelete,]);

        $response->assertStatus(200);

        foreach($idsToDelete as $id){
            $this->assertDatabaseMissing('categories', ['id' => $id]);
        }
    }
}
