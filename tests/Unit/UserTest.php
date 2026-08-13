<?php

namespace Tests\Unit;

use App\Models\User;
use PHPUnit\Framework\TestCase;

class UserTest extends TestCase
{
    public function test_admin_role_is_recognized_as_admin(): void
    {
        $user = new User();
        $user->role = User::ROLE_ADMIN;

        $this->assertTrue($user->isAdmin());
    }

    public function test_user_role_is_not_recognized_as_admin(): void
    {
        $user = new User();
        $user->role = User::ROLE_USER;

        $this->assertFalse($user->isAdmin());
    }
}