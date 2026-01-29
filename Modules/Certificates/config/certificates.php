<?php

return [
    'linkable_to_page' => true,
    'per_page' => 30,
    'order' => [
        'position' => 'asc',
    ],
    'sidebar' => [
        'icon' => '<i class="bi bi-box"></i>',
        'weight' => 8,
    ],
    'permissions' => [
        'read certificates' => 'Read',
        'create certificates' => 'Create',
        'update certificates' => 'Update',
        'delete certificates' => 'Delete',
    ],
];
