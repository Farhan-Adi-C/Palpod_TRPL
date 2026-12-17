<?php

namespace Tests\Unit;

use App\Enums\UserRole;
use PHPUnit\Framework\TestCase;

class UserRoleTest extends TestCase
{
    public function test_user_role_exposes_expected_values_and_ui_metadata(): void
    {
        $this->assertSame('super_admin', UserRole::SuperAdmin->value);
        $this->assertSame('content_manager', UserRole::ContentManager->value);
        $this->assertSame('operations_manager', UserRole::OperationsManager->value);

        foreach (UserRole::cases() as $role) {
            $this->assertNotEmpty($role->label());
            $this->assertNotEmpty($role->description());
            $this->assertNotEmpty($role->badgeClass());
        }
    }
}
