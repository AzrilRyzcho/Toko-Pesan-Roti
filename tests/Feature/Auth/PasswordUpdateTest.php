<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->put('/password', [
                'current_password' => 'password',
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertTrue(Hash::check('new-password', $user->refresh()->password));
    }

    public function test_form_is_available_to_customer_and_admin(): void
    {
        $this->actingAs(User::factory()->create())->get('/profile')->assertOk()->assertSee('Ulangi Password Baru');
        $this->actingAs(User::factory()->create(['role' => 'admin']))->get('/admin/settings')->assertOk()->assertSee('Ulangi Password Baru');
    }

    public function test_changing_password_keeps_this_session_and_ends_the_others(): void
    {
        $user = User::factory()->create();
        $login = fn (string $password) => $this->post('/login', ['email' => $user->email, 'password' => $password]);

        $login('password');
        $this->get('/profile')->assertOk();
        $this->put('/password', ['current_password' => 'password', 'password' => 'new-password', 'password_confirmation' => 'new-password'])->assertSessionHasNoErrors();
        $this->get('/profile')->assertOk();

        // Password diganti dari perangkat lain: sesi ini ikut berakhir
        $user->refresh()->update(['password' => 'dari-perangkat-lain']);
        $this->app['auth']->forgetGuards();
        $this->get('/profile')->assertRedirect('/login');
    }

    public function test_correct_password_must_be_provided_to_update_password(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->put('/password', [
                'current_password' => 'wrong-password',
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('updatePassword', 'current_password')
            ->assertRedirect('/profile');
    }
}
