<?php

declare(strict_types=1);

namespace StollStack\Feature\Teams\Tests;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\Test;
use StollStack\Feature\Teams\Concerns\WithTeam;
use StollStack\Feature\Teams\Models\Team;
use StollStack\Feature\Teams\Tests\Models\User;

class TeamResource extends Model
{
    use WithTeam;

    protected $table = 'team_resources';

    protected $fillable = ['team_id', 'title'];
}

class WithTeamTest extends TestCase
{
    protected function defineDatabaseMigrations(): void
    {
        parent::defineDatabaseMigrations();

        Schema::create('team_resources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->timestamps();
        });
    }

    private function createUser(array $attributes = []): User
    {
        return User::create(array_merge([
            'name' => 'Test User',
            'email' => 'test-'.uniqid().'@example.com',
            'password' => bcrypt('password'),
        ], $attributes));
    }

    #[Test]
    public function team_relationship(): void
    {
        $user = $this->createUser();
        $team = Team::create(['name' => 'Team', 'user_id' => $user->id]);
        $resource = TeamResource::create(['team_id' => $team->id, 'title' => 'Resource']);

        $this->assertSame($team->id, $resource->team->id);
    }

    #[Test]
    public function scope_for_team(): void
    {
        $user = $this->createUser();
        $teamA = Team::create(['name' => 'Team A', 'user_id' => $user->id]);
        $teamB = Team::create(['name' => 'Team B', 'user_id' => $user->id]);

        TeamResource::create(['team_id' => $teamA->id, 'title' => 'A Resource']);
        TeamResource::create(['team_id' => $teamB->id, 'title' => 'B Resource']);

        $this->assertCount(1, TeamResource::forTeam($teamA)->get());
        $this->assertCount(1, TeamResource::forTeam($teamB->id)->get());
    }

    #[Test]
    public function belongs_to_team(): void
    {
        $user = $this->createUser();
        $teamA = Team::create(['name' => 'Team A', 'user_id' => $user->id]);
        $teamB = Team::create(['name' => 'Team B', 'user_id' => $user->id]);

        $resource = TeamResource::create(['team_id' => $teamA->id, 'title' => 'Resource']);

        $this->assertTrue($resource->belongsToTeam($teamA));
        $this->assertFalse($resource->belongsToTeam($teamB));
        $this->assertTrue($resource->belongsToTeam($teamA->id));
    }
}
