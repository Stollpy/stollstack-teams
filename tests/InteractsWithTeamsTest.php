<?php

declare(strict_types=1);

namespace StollStack\Feature\Teams\Tests;

use PHPUnit\Framework\Attributes\Test;
use StollStack\Feature\Teams\Models\Team;
use StollStack\Feature\Teams\Tests\Models\User;

class InteractsWithTeamsTest extends TestCase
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
    public function owned_teams_relationship(): void
    {
        $user = $this->createUser();
        $this->createTeam($user, ['name' => 'Team A']);
        $this->createTeam($user, ['name' => 'Team B']);

        $this->assertCount(2, $user->ownedTeams);
    }

    #[Test]
    public function teams_relationship(): void
    {
        $owner = $this->createUser();
        $member = $this->createUser(['name' => 'Member']);
        $team = $this->createTeam($owner);

        $team->addUser($member);

        $this->assertCount(1, $member->fresh()->teams);
    }

    #[Test]
    public function current_team_relationship(): void
    {
        $user = $this->createUser();
        $team = $this->createTeam($user);

        $user->update(['current_team_id' => $team->id]);

        $this->assertSame($team->id, $user->fresh()->currentTeam->id);
    }

    #[Test]
    public function switch_team_updates_current_team_id(): void
    {
        $user = $this->createUser();
        $teamA = $this->createTeam($user, ['name' => 'Team A']);
        $teamB = $this->createTeam($user, ['name' => 'Team B']);

        $user->switchTeam($teamA);
        $this->assertSame($teamA->id, $user->fresh()->current_team_id);

        $user->switchTeam($teamB);
        $this->assertSame($teamB->id, $user->fresh()->current_team_id);
    }

    #[Test]
    public function belongs_to_team_checks_membership(): void
    {
        $owner = $this->createUser();
        $member = $this->createUser(['name' => 'Member']);
        $outsider = $this->createUser(['name' => 'Outsider']);

        $team = $this->createTeam($owner);
        $team->addUser($member);

        $member->load(['teams', 'ownedTeams']);
        $outsider->load(['teams', 'ownedTeams']);

        $this->assertTrue($owner->belongsToTeam($team));
        $this->assertTrue($member->belongsToTeam($team));
        $this->assertFalse($outsider->belongsToTeam($team));
    }

    #[Test]
    public function all_teams_merges_owned_and_member_teams(): void
    {
        $user = $this->createUser();
        $anotherOwner = $this->createUser(['name' => 'Other Owner']);

        $ownedTeam = $this->createTeam($user, ['name' => 'Owned']);
        $memberTeam = $this->createTeam($anotherOwner, ['name' => 'Member']);
        $memberTeam->addUser($user);

        $user->load(['teams', 'ownedTeams']);

        $allTeams = $user->allTeams();

        $this->assertCount(2, $allTeams);
    }

    #[Test]
    public function has_team_returns_correct_boolean(): void
    {
        $user = $this->createUser();
        $user->load(['teams', 'ownedTeams']);

        $this->assertFalse($user->hasTeam());

        $this->createTeam($user);
        $user->load(['teams', 'ownedTeams']);

        $this->assertTrue($user->hasTeam());
    }
}
