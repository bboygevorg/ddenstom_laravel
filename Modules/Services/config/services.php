<?php

return [
    'linkable_to_page' => true,
    'per_page' => 30,
    'front_per_page' => 12,
    'order' => [
        'position' => 'asc',
    ],
    'sidebar' => [
        'icon' => '<i class="bi bi-box"></i>',
        'weight' => 8,
    ],
    'permissions' => [
        'read services' => 'Read',
        'create services' => 'Create',
        'update services' => 'Update',
        'delete services' => 'Delete',
    ],
];
