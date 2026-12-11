<?php

return [
    'title' => 'Activity log',
    'description' => 'Track administrative changes in SANAD',
    'actor' => 'Performed by',
    'action' => 'Action',
    'subject' => 'Item',
    'date' => 'Date and time',
    'system' => 'System or deleted account',
    'empty' => 'No activities recorded yet.',

    'subjects' => [
        'admin' => 'Staff member',
        'role' => 'Role',
        'distribution' => 'Aid distribution',
    ],

    'actions' => [
        'admin_created' => 'Created staff account',
        'admin_updated' => 'Updated staff details',
        'admin_activated' => 'Activated staff account',
        'admin_deactivated' => 'Deactivated staff account',
        'role_created' => 'Created role',
        'role_updated' => 'Updated role and permissions',
        'role_deleted' => 'Deleted role',
        'roles_assigned' => 'Updated staff roles',
        'distribution_created' => 'Completed aid distribution',
        'distribution_updated' => 'Updated distribution notes',
    ],
];