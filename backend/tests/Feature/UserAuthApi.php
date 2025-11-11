<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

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

  public function test_me_api_requires_authentication()
  {
    $user = User::factory()->create([
        'password' => bcrypt('111')
    ]);
  }
}
