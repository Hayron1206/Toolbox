<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_open_profile_with_default_avatar(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee($user->name)
            ->assertSee($user->email)
            ->assertSee('images/user-default.svg')
            ->assertSeeInOrder(['Meu perfil', 'Sair'])
            ->assertSee('d-block w-100 text-left mb-2')
            ->assertDontSee('Log Out')
            ->assertDontSee('>Profile<');
    }

    public function test_user_can_update_name_and_email_without_changing_password(): void
    {
        $user = User::factory()->create();
        $originalPassword = $user->password;

        $this->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => 'Nome Atualizado',
                'email' => 'novo@example.com',
                'current_password' => '',
                'password' => '',
                'password_confirmation' => '',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nome Atualizado',
            'email' => 'novo@example.com',
            'password' => $originalPassword,
        ]);
    }

    public function test_user_can_change_password_with_the_current_password(): void
    {
        $user = User::factory()->create(['password' => 'senha-atual']);

        $this->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => $user->name,
                'email' => $user->email,
                'current_password' => 'senha-atual',
                'password' => 'senha-nova-segura',
                'password_confirmation' => 'senha-nova-segura',
            ])
            ->assertRedirect(route('profile.edit'));

        $this->assertTrue(Hash::check('senha-nova-segura', $user->fresh()->password));
    }

    public function test_changing_password_requires_the_current_password(): void
    {
        $user = User::factory()->create(['password' => 'senha-atual']);

        $this->actingAs($user)
            ->from(route('profile.edit'))
            ->patch(route('profile.update'), [
                'name' => $user->name,
                'email' => $user->email,
                'password' => 'senha-nova-segura',
                'password_confirmation' => 'senha-nova-segura',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('senha-atual', $user->fresh()->password));
    }
}
