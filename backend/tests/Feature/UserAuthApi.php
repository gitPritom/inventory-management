<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;

class UserAuthApi extends TestCase
{
  use RefreshDatabase;

  public function test_register_api_creates_user()
  {
    $response = $this->post('/register', [
      'name' => 'Pritom',
      'email' => 'p@gmail.com',
      'password' => '111'
    ]);

    $response->assertStatus(201);
    $response->assertJson([
      'success' => true,
      'message' => 'User created Succesfully!'
    ]);

    $this->assertDatabaseHas('users', ['email' => 'p@gmail.com']);
  }

  public function test_me_api_returns_authenticated_user()
  {
    $user = User::factory()->create([
      'password' => bcrypt('password123')
    ]);

    // Login to get token
    $login = $this->post('/login', [
      'email' => $user->email,
      'password' => 'password123'
    ]);

    $token = $login->json('token');

    // Call /me with token
    $response = $this->withHeaders([
      'Authorization' => "Bearer $token"
    ])->get('/me');

    $response->assertStatus(200);
    $response->assertJson([
      'email' => $user->email
    ]);
  }
}
