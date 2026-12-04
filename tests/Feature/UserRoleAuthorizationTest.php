<?php

namespace Tests\Feature;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class UserRoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function withMfa(User $user): User
    {
        $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

        return $user->fresh();
    }

    public function test_admin_cannot_access_user_management(): void
    {
        $this->actingAs($this->withMfa(User::factory()->admin()->create()));

        $this->get(UserResource::getUrl('index'))->assertForbidden();
        $this->get(UserResource::getUrl('create'))->assertForbidden();
    }

    public function test_admin_cannot_create_user_via_form(): void
    {
        $this->actingAs($this->withMfa(User::factory()->admin()->create()));

        Livewire::test(CreateUser::class)->assertForbidden();
    }

    public function test_super_admin_can_access_user_management(): void
    {
        $this->actingAs($this->withMfa(User::factory()->superAdmin()->create()));

        $this->get(UserResource::getUrl('index'))->assertSuccessful();
    }

    public function test_super_admin_can_create_admin(): void
    {
        $this->actingAs($this->withMfa(User::factory()->superAdmin()->create()));

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Admin Baru',
                'email' => 'admin.baru@example.com',
                'password' => 'password',
                'password_confirmation' => 'password',
                'role' => 'admin',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('users', ['email' => 'admin.baru@example.com', 'role' => 'admin']);
    }

    public function test_super_admin_cannot_edit_own_account(): void
    {
        $superAdmin = $this->withMfa(User::factory()->superAdmin()->create());
        $this->actingAs($superAdmin);

        $this->get(UserResource::getUrl('edit', ['record' => $superAdmin]))->assertForbidden();
    }

    public function test_admin_can_still_access_panel(): void
    {
        $this->actingAs($this->withMfa(User::factory()->admin()->create()));

        $this->get('/admin')->assertSuccessful();
    }

    public function test_inactive_user_cannot_access_panel(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'super_admin', 'is_active' => false]));

        $this->get('/admin')->assertForbidden();
    }
}
