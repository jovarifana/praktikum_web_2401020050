<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class LoginControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_is_redirected_to_login_from_buku(): void
    {
        $this->get(route('buku.index'))
            ->assertRedirect(route('login'));
    }

    public function test_login_form_contains_a_csrf_token(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('_token');
    }

    public function test_invalid_credentials_show_a_generic_error_without_flashing_password(): void
    {
        $this->from(route('login'))
            ->post(route('login.proses'), [
                'email' => 'mahasiswa@example.test',
                'password' => 'salah',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'email' => 'Email atau kata sandi salah.',
            ])
            ->assertSessionMissing('_old_input.password');
    }

    public function test_user_can_login_and_logout(): void
    {
        $password = 'LatihanWeb123!';
        $user = User::factory()->create([
            'email' => 'mahasiswa@example.test',
            'password' => $password,
        ]);

        $this->post(route('login.proses'), [
            'email' => $user->email,
            'password' => $password,
        ])->assertRedirect(route('buku.index'));

        $this->assertAuthenticatedAs($user);

        $this->get(route('buku.index'))
            ->assertOk()
            ->assertSeeText('Masuk sebagai '.$user->name)
            ->assertSeeText('Keluar')
            ->assertSee('_token');

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
        $this->get(route('buku.index'))
            ->assertRedirect(route('login'));
    }
}
