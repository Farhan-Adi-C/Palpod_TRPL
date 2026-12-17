<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_user_seeder_creates_initial_super_admin_idempotently(): void
    {
        $this->seed(AdminUserSeeder::class);
        $this->seed(AdminUserSeeder::class);

        $email = (string) config('palpod.admin.email');

        $this->assertDatabaseCount('users', 1);

        $seededAdmin = User::query()->where('email', $email)->firstOrFail();
        $this->assertSame(UserRole::SuperAdmin, $seededAdmin->role);
        $this->assertTrue($seededAdmin->is_active);
    }

    public function test_non_super_admin_roles_receive_403_on_all_user_management_routes(): void
    {
        $targetUser = User::factory()->contentManager()->create();

        $restrictedActors = [
            User::factory()->contentManager()->create(),
            User::factory()->operationsManager()->create(),
        ];

        foreach ($restrictedActors as $actor) {
            $this->actingAs($actor)->get(route('admin.users.index'))->assertForbidden();
            $this->actingAs($actor)->get(route('admin.users.create'))->assertForbidden();
            $this->actingAs($actor)->post(route('admin.users.store'), [
                'name' => 'Blocked User',
                'email' => 'blocked@palpod.id',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role' => UserRole::ContentManager->value,
                'is_active' => '1',
            ])->assertForbidden();
            $this->actingAs($actor)->get(route('admin.users.edit', $targetUser))->assertForbidden();
            $this->actingAs($actor)->put(route('admin.users.update', $targetUser), [
                'name' => 'Updated Name',
                'email' => $targetUser->email,
                'role' => UserRole::OperationsManager->value,
                'is_active' => '1',
            ])->assertForbidden();
            $this->actingAs($actor)->delete(route('admin.users.destroy', $targetUser))->assertForbidden();
        }
    }

    public function test_super_admin_can_list_and_filter_admin_users(): void
    {
        $superAdmin = User::factory()->superAdmin()->create(['name' => 'Alpha Lead']);
        User::factory()->contentManager()->create(['name' => 'Bella Producer']);
        User::factory()->operationsManager()->inactive()->create(['name' => 'Citra Ops']);

        $this->actingAs($superAdmin)
            ->get(route('admin.users.index', ['role' => UserRole::ContentManager->value]))
            ->assertOk()
            ->assertSee('Bella Producer')
            ->assertDontSee('Citra Ops');

        $this->actingAs($superAdmin)
            ->get(route('admin.users.index', ['status' => 'inactive']))
            ->assertOk()
            ->assertSee('Citra Ops')
            ->assertDontSee('Bella Producer');
    }

    public function test_super_admin_can_create_new_admin_user(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $response = $this->actingAs($superAdmin)->post(route('admin.users.store'), [
            'name' => 'Dimas Konten',
            'email' => 'DIMAS@PALPOD.ID',
            'password' => 'securepass123',
            'password_confirmation' => 'securepass123',
            'role' => UserRole::ContentManager->value,
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('success');

        $created = User::query()->where('email', 'dimas@palpod.id')->firstOrFail();
        $this->assertSame('Dimas Konten', $created->name);
        $this->assertSame(UserRole::ContentManager, $created->role);
        $this->assertTrue($created->is_active);
        $this->assertTrue(Hash::check('securepass123', $created->password));
    }

    public function test_store_user_validates_unique_email_and_password_confirmation(): void
    {
        $superAdmin = User::factory()->superAdmin()->create(['email' => 'taken@palpod.id']);

        $response = $this->actingAs($superAdmin)->post(route('admin.users.store'), [
            'name' => '',
            'email' => 'taken@palpod.id',
            'password' => 'short',
            'password_confirmation' => 'mismatch',
            'role' => 'invalid_role',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'password', 'role']);
    }

    public function test_super_admin_can_update_user_without_overwriting_existing_password(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $managed = User::factory()->contentManager()->create([
            'password' => 'original-pass-123',
        ]);

        $response = $this->actingAs($superAdmin)->put(route('admin.users.update', $managed), [
            'name' => 'Updated Producer',
            'email' => $managed->email,
            'password' => '',
            'password_confirmation' => '',
            'role' => UserRole::OperationsManager->value,
            'is_active' => '0',
        ]);

        $response->assertRedirect(route('admin.users.index'));

        $managed->refresh();
        $this->assertSame('Updated Producer', $managed->name);
        $this->assertSame(UserRole::OperationsManager, $managed->role);
        $this->assertFalse($managed->is_active);
        $this->assertTrue(Hash::check('original-pass-123', $managed->password));
    }

    public function test_super_admin_cannot_demote_deactivate_or_delete_own_account(): void
    {
        $primaryAdmin = User::factory()->superAdmin()->create();
        User::factory()->superAdmin()->create();

        $demoteResponse = $this->actingAs($primaryAdmin)->put(route('admin.users.update', $primaryAdmin), [
            'name' => $primaryAdmin->name,
            'email' => $primaryAdmin->email,
            'role' => UserRole::ContentManager->value,
            'is_active' => '1',
        ]);
        $demoteResponse->assertSessionHasErrors('role');

        $deactivateResponse = $this->actingAs($primaryAdmin)->put(route('admin.users.update', $primaryAdmin), [
            'name' => $primaryAdmin->name,
            'email' => $primaryAdmin->email,
            'role' => UserRole::SuperAdmin->value,
            'is_active' => '0',
        ]);
        $deactivateResponse->assertSessionHasErrors('is_active');

        $deleteResponse = $this->actingAs($primaryAdmin)
            ->from(route('admin.users.index'))
            ->delete(route('admin.users.destroy', $primaryAdmin));

        $deleteResponse->assertRedirect(route('admin.users.index'));
        $deleteResponse->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $primaryAdmin->id]);
    }

    public function test_super_admin_can_delete_another_user_when_at_least_one_active_super_admin_remains(): void
    {
        $primaryAdmin = User::factory()->superAdmin()->create();
        $secondSuperAdmin = User::factory()->superAdmin()->create();

        $response = $this->actingAs($primaryAdmin)->delete(route('admin.users.destroy', $secondSuperAdmin));

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $secondSuperAdmin->id]);
    }

    public function test_last_active_super_admin_cannot_be_demoted_deactivated_or_deleted(): void
    {
        $inactiveActor = User::factory()->superAdmin()->create(['is_active' => true]);
        $soleOtherActiveSuperAdmin = User::factory()->superAdmin()->create(['is_active' => true]);

        // Simulate edge case where actor was flipped inactive right before action in DB
        User::query()->whereKey($inactiveActor->id)->update(['is_active' => false]);
        $inactiveActor->is_active = true;

        $this->actingAs($inactiveActor)->put(route('admin.users.update', $soleOtherActiveSuperAdmin), [
            'name' => $soleOtherActiveSuperAdmin->name,
            'email' => $soleOtherActiveSuperAdmin->email,
            'role' => UserRole::ContentManager->value,
            'is_active' => '1',
        ])->assertSessionHasErrors('role');

        $this->actingAs($inactiveActor)
            ->from(route('admin.users.index'))
            ->delete(route('admin.users.destroy', $soleOtherActiveSuperAdmin))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', [
            'id' => $soleOtherActiveSuperAdmin->id,
            'role' => UserRole::SuperAdmin->value,
            'is_active' => true,
        ]);
    }
}
