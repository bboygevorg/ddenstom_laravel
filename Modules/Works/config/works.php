<?php

return [
    'linkable_to_page' => true,
    'per_page' => 30,
    'order' => [
        'id' => 'desc',
    ],
    'sidebar' => [
        'icon' => '<i class="bi bi-box"></i>',
        'weight' => 8,
    ],
    'permissions' => [
        'read works' => 'Read',
        'create works' => 'Create',
        'update works' => 'Update',
        'delete works' => 'Delete',
    ],
];
