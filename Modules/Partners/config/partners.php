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
        'read partners' => 'Read',
        'create partners' => 'Create',
        'update partners' => 'Update',
        'delete partners' => 'Delete',
    ],
];
