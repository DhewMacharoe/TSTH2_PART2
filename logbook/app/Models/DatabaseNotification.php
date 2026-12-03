<?php

namespace App\Models;

use Illuminate\Notifications\DatabaseNotification as BaseDatabaseNotification;

class DatabaseNotification extends BaseDatabaseNotification
{
    /**
     * Tabel notifications tetap berada di database personal aplikasi (mysql).
     */
    protected $connection = 'mysql';
}
