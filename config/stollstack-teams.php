<?php

declare(strict_types=1);

return [
    'roles' => ['administrator', 'developer', 'member'],
    'default_role' => 'member',
    'owner_role' => 'administrator',
    'models' => [
        'team' => StollStack\Feature\Teams\Models\Team::class,
        'invitation' => StollStack\Feature\Teams\Models\TeamInvitation::class,
    ],
];
