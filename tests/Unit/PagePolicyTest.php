<?php

namespace Tests\Unit;

use App\Models\Page;
use App\Models\User;
use App\Policies\PagePolicy;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use PHPUnit\Framework\TestCase;

class PagePolicyTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    private PagePolicy $policy;

    protected function setUp(): void
    {
        parent::setUp();

        $this->policy = new PagePolicy();
    }

    public function test_owner_can_update_own_page(): void
    {
        $user = $this->userStub(1, User::ROLE_USER);
        $page = $this->pageStub(1);

        $this->assertTrue(
            $this->policy->update($user, $page)
        );
    }

    public function test_user_cannot_update_another_users_page(): void
    {
        $user = $this->userStub(1, User::ROLE_USER);
        $page = $this->pageStub(2);

        $this->assertFalse(
            $this->policy->update($user, $page)
        );
    }

    public function test_owner_can_delete_own_page(): void
    {
        $user = $this->userStub(1, User::ROLE_USER);
        $page = $this->pageStub(1);

        $this->assertTrue(
            $this->policy->delete($user, $page)
        );
    }

    public function test_user_cannot_delete_another_users_page(): void
    {
        $user = $this->userStub(1, User::ROLE_USER);
        $page = $this->pageStub(2);

        $this->assertFalse(
            $this->policy->delete($user, $page)
        );
    }

    public function test_admin_passes_policy_before_check(): void
    {
        $admin = $this->userStub(
            1,
            User::ROLE_ADMIN
        );

        $this->assertTrue(
            $this->policy->before($admin, 'update')
        );
    }

    private function userStub(
        int $id,
        string $role
    ): User {
        $user = Mockery::mock(User::class)
            ->makePartial();

        $user->id = $id;
        $user->role = $role;

        return $user;
    }

    private function pageStub(int $userId): Page
    {
        $page = Mockery::mock(Page::class)
            ->makePartial();

        $page->user_id = $userId;

        return $page;
    }
}