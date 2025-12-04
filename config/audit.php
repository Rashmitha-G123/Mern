<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Eloquent CRUD Logging
    |--------------------------------------------------------------------------
    |
    | If true, Eloquent model events (create, update, delete) will be logged
    | using the LogsActivity trait. If false, only DB triggers will handle
    | CRUD logs, so you avoid duplicates.
    |
    */

    'eloquent_crud_enabled' => false, // triggers handle CRUD
];
