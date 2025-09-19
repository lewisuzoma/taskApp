<?php
namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_and_login()
    {
        $response = $this->postJson('/api/register', [
            'name'=>'Test',
            'email'=>'test@example.com',
            'password'=>'secret123',
            'password_confirmation'=>'secret123',
            'role'=>'user'
        ]);
        $response->assertStatus(201)->assertJsonStructure(['user','token']);

        $login = $this->postJson('/api/login', [
            'email'=>'test@example.com',
            'password'=>'secret123',
        ]);
        $login->assertStatus(200)->assertJsonStructure(['user','token']);
    }

    public function test_logout_requires_auth()
    {
        $this->postJson('/api/logout')->assertStatus(401);
    }
}
