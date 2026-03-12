<?php

declare(strict_types=1);

namespace StollStack\Feature\Teams\Models;

use Illuminate\Database\Eloquent\Model;
use StollStack\Feature\Teams\Concerns\WithTeam;

class TeamInvitation extends Model
{
    use WithTeam;

    protected $fillable = [
        'team_id',
        'email',
        'role',
    ];
}
