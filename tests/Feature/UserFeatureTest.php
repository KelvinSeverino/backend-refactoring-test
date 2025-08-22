<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;
use App\Models\User;

class UserFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite']);
        config(['database.connections.sqlite.database' => ':memory:']);
        Artisan::call('migrate');
    }

    protected function actingAsUser()
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'api');
        return $user;
    }
    
    public function test_list_users_requires_authentication()
    {
        $response = $this->getJson('/api/users');
        $response->assertStatus(401);
        $response->assertJson(['message' => 'Unauthenticated.']);
    }

    public function test_can_list_users()
    {
        $this->actingAsUser();
        User::factory()->count(3)->create();

        $response = $this->getJson('/api/users');
        $response->assertStatus(200)
                ->assertJsonCount(4, 'data');
    }

    public function test_show_user_requires_authentication()
    {
        $user = \App\Models\User::factory()->create();
        $response = $this->getJson("/api/users/{$user->id}");
        $response->assertStatus(401);
        $response->assertJson(['message' => 'Unauthenticated.']);
    }

    public function test_can_show_user()
    {
        $user = $this->actingAsUser();

        $response = $this->getJson("/api/users/{$user->id}");
        $response->assertStatus(200)
                 ->assertJsonFragment(['id' => $user->id]);
    }

    public function test_show_user_not_found()
    {
        $this->actingAsUser();
        $response = $this->getJson('/api/users/999');
        $response->assertStatus(404);
        $response->assertJsonStructure([
            'message'
        ]);
    }

    public function test_create_user_requires_authentication()
    {
        $data = [
            'name' => 'Usuario Teste',
            'email' => 'usuario@teste.com',
            'password' => 'pass1234',
        ];
        $response = $this->postJson('/api/users', $data);
        $response->assertStatus(401);
        $response->assertJson(['message' => 'Unauthenticated.']);
    }

    public function test_can_create_user()
    {
        $this->actingAsUser();
        $data = [
            'name' => 'Usuario Teste',
            'email' => 'usuario@teste.com',
            'password' => 'pass1234',
        ];

        $response = $this->postJson('/api/users', $data);
        $response->assertStatus(201)
                 ->assertJsonFragment(['email' => 'usuario@teste.com']);

        $this->assertDatabaseHas('users', ['email' => 'usuario@teste.com']);
    }

    public function test_create_user_with_invalid_data()
    {
        $this->actingAsUser();
        $data = [
            'name' => '',
            'email' => 'invalid-email',
            'password' => '',
        ];

        $response = $this->postJson('/api/users', $data);
        $response->assertStatus(422);
        $response->assertJsonStructure([
            'message',
            'errors' => ['name', 'email', 'password']
        ]);
        $response->assertJsonValidationErrors(['name', 'email', 'password']);
    }

    public function test_update_user_requires_authentication()
    {
        $user = \App\Models\User::factory()->create();
        $data = ['name' => 'Nome atualizado'];
        $response = $this->putJson("/api/users/{$user->id}", $data);
        $response->assertStatus(401);
        $response->assertJson(['message' => 'Unauthenticated.']);
    }

    public function test_can_update_user()
    {
        $user = $this->actingAsUser();
        $data = ['name' => 'Nome atualizado'];

        $response = $this->putJson("/api/users/{$user->id}", $data);
        $response->assertStatus(200)
                 ->assertJsonFragment(['name' => 'Nome atualizado']);
    }

    public function test_update_user_with_invalid_data()
    {
        $user = $this->actingAsUser();
        $data = ['email' => 'invalid-email'];

        $response = $this->putJson("/api/users/{$user->id}", $data);
        $response->assertStatus(422);
        $response->assertJsonStructure([
            'message',
            'errors' => ['email']
        ]);
        $response->assertJsonValidationErrors(['email']);
    }    

    public function test_delete_user_requires_authentication()
    {
        $user = \App\Models\User::factory()->create();
        $response = $this->deleteJson("/api/users/{$user->id}");
        $response->assertStatus(401);
        $response->assertJson(['message' => 'Unauthenticated.']);
    }

    public function test_can_delete_user()
    {
        $user = $this->actingAsUser();

        $response = $this->deleteJson("/api/users/{$user->id}");
        $response->assertStatus(200);

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_delete_user_not_found()
    {
        $this->actingAsUser();
        $response = $this->deleteJson('/api/users/999');
        $response->assertStatus(404);
        $response->assertJsonStructure([
            'message'
        ]);
    }
}
