<?php

use Laravel\Passport\Passport;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_bisa_mendapatkan_daftar_user()
    {
        User::factory()->count(3)->create();

        $response = $this->getJson('/api/users');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'data' => [
                         'data' => [
                             '*' => ['id', 'name', 'email', 'kelas'], // pakai name
                         ],
                         'pagination' => ['total', 'current_page', 'last_page', 'from', 'to']
                     ],
                 ]);
    }

    public function test_api_bisa_menambah_user()
    {
        $data = [
            'name' => 'Kayla Anggi',
            'email' => 'kayla@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $response = $this->postJson('/api/users', $data);

        $response->assertStatus(201)
                 ->assertJsonFragment([
                     'name' => 'Kayla Anggi',
                     'email' => 'kayla@example.com',
                 ]);

        $this->assertDatabaseHas('users', [
            'email' => 'kayla@example.com',
        ]);
    }

    public function test_api_bisa_melihat_detail_user()
    {
        $user = User::factory()->create();

        Passport::actingAs($user);

        $response = $this->getJson('/api/users/' . $user->id);

        $response->assertStatus(200)
                 ->assertJsonFragment([
                     'id' => $user->id,
                     'name' => $user->name,   // konsisten pakai name
                     'email' => $user->email,
                 ]);
    }

    public function test_api_bisa_update_user()
    {
        $user = User::factory()->create();

        Passport::actingAs($user);

        $data = [
            'name' => 'Updated Name',
            'email' => $user->email,
        ];

        $response = $this->putJson('/api/users/' . $user->id, $data);

        $response->assertStatus(200)
                 ->assertJsonFragment(['name' => 'Updated Name']);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
        ]);
    }

    public function test_api_bisa_hapus_user()
    {
        $user = User::factory()->create();

        Passport::actingAs($user);

        $response = $this->deleteJson("/api/users/{$user->id}")
            ->assertStatus(200)
            ->assertJson([
                'message' => 'User berhasil dihapus',
            ]);

        $this->assertDatabaseMissing('users', [
            'id' => $user->id,
        ]);
    }
}
