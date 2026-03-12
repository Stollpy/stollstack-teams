<?php

declare(strict_types=1);

namespace StollStack\Feature\Teams\Tests;

use PHPUnit\Framework\Attributes\Test;
use StollStack\Feature\Teams\Models\Team;
use StollStack\Feature\Teams\Tests\Models\User;

class TeamModelTest extends TestCase
{
    private function createUser(array $attributes = []): User
    {
        return User::create(array_merge([
            'name' => 'Test User',
            'email' => 'test-'.uniqid().'@example.com',
            'password' => bcrypt('password'),
        ], $attributes));
    }

    private function createTeam(User $owner, array $attributes = []): Team
    {
        return Team::create(array_merge([
            'name' => 'Test Team',
            'user_id' => $owner->id,
        ], $attributes));
    }

    #[Test]
    public function has_user_checks_membership(): void
    {
        $owner = $this->createUser();
        $member = $this->createUser(['name' => 'Member']);
        $outsider = $this->createUser(['name' => 'Outsider']);

        $team = $this->createTeam($owner);
        $team->addUser($member);
        $team->load('users');

        $this->assertTrue($team->hasUser($owner));
        $this->assertTrue($team->hasUser($member));
        $this->assertFalse($team->hasUser($outsider));
    }

    #[Test]
    public function is_owned_by_checks_owner(): void
    {
        $owner = $this->createUser();
        $other = $this->createUser(['name' => 'Other']);
        $team = $this->createTeam($owner);

        $this->assertTrue($team->isOwnedBy($owner));
        $this->assertFalse($team->isOwnedBy($other));
    }

    #[Test]
    public function add_user_with_default_role(): void
    {
        $owner = $this->createUser();
        $member = $this->createUser(['name' => 'Member']);
        $team = $this->createTeam($owner);

        $team->addUser($member);

        $pivot = $team->users()->where('user_id', $member->id)->first()->pivot;

        $this->assertSame('member', $pivot->role);
    }

    #[Test]
    public function add_user_with_custom_role(): void
    {
        $owner = $this->createUser();
        $member = $this->createUser(['name' => 'Admin Member']);
        $team = $this->createTeam($owner);

        $team->addUser($member, 'administrator');

        $pivot = $team->users()->where('user_id', $member->id)->first()->pivot;

        $this->assertSame('administrator', $pivot->role);
    }

    #[Test]
    public function remove_user(): void
    {
        $owner = $this->createUser();
        $member = $this->createUser(['name' => 'Member']);
        $team = $this->createTeam($owner);

        $team->addUser($member);
        $this->assertSame(1, $team->users()->count());

        $team->removeUser($member);
        $this->assertSame(0, $team->users()->count());
    }

    #[Test]
    public function update_user_role(): void
    {
        $owner = $this->createUser();
        $member = $this->createUser(['name' => 'Member']);
        $team = $this->createTeam($owner);

        $team->addUser($member);
        $team->updateUserRole($member, 'administrator');

        $pivot = $team->users()->where('user_id', $member->id)->first()->pivot;

        $this->assertSame('administrator', $pivot->role);
    }

    #[Test]
    public function members_count_attribute(): void
    {
        $owner = $this->createUser();
        $member = $this->createUser(['name' => 'Member']);
        $team = $this->createTeam($owner);

        $team->addUser($member);

        $this->assertSame(2, $team->members_count);
    }

    #[Test]
    public function initials_attribute_with_multiple_words(): void
    {
        $owner = $this->createUser();
        $team = $this->createTeam($owner, ['name' => 'Acme Corp']);

        $this->assertSame('AC', $team->initials);
    }

    #[Test]
    public function initials_attribute_with_single_word(): void
    {
        $owner = $this->createUser();
        $team = $this->createTeam($owner, ['name' => 'Acme']);

        $this->assertSame('AC', $team->initials);
    }
}
