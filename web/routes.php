<?php

return [

    '~^$~' => [\controllers\MainController::class, 'index'],
    
    '~^children$~' => [\controllers\ChildController::class, 'index'],
    '~^children/add$~' => [\controllers\ChildController::class, 'add'],
    '~^children/(\d+)/edit$~' => [\controllers\ChildController::class, 'edit'],
    '~^children/(\d+)/delete$~' => [\controllers\ChildController::class, 'delete'],

    '~^users$~' => [\controllers\UserController::class, 'index'],
    '~^users/add$~' => [\controllers\UserController::class, 'add'],
    '~^users/(\d+)/edit$~' => [\controllers\UserController::class, 'edit'],
    '~^users/(\d+)/delete$~' => [\controllers\UserController::class, 'delete'],

    '~^countries$~' => [\controllers\CountryController::class, 'index'],
    '~^countries/add$~' => [\controllers\CountryController::class, 'add'],
    '~^countries/(\d+)/edit$~' => [\controllers\CountryController::class, 'edit'],
    '~^countries/(\d+)/delete$~' => [\controllers\CountryController::class, 'delete'],

    '~^formats$~' => [\controllers\FormatController::class, 'index'],
    '~^formats/add$~' => [\controllers\FormatController::class, 'add'],
    '~^formats/(\d+)/edit$~' => [\controllers\FormatController::class, 'edit'],
    '~^formats/(\d+)/delete$~' => [\controllers\FormatController::class, 'delete'],

    '~^statuses$~' => [\controllers\StatusController::class, 'index'],
    '~^statuses/add$~' => [\controllers\StatusController::class, 'add'],
    '~^statuses/(\d+)/edit$~' => [\controllers\StatusController::class, 'edit'],
    '~^statuses/(\d+)/delete$~' => [\controllers\StatusController::class, 'delete'],
];

?>