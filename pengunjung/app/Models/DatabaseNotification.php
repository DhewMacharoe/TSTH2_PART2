<?php

namespace App\Models;

use Illuminate\Notifications\DatabaseNotification as BaseDatabaseNotification;

class DatabaseNotification extends BaseDatabaseNotification
{
    /**
     * Tabel notifications dipusatkan di mysql_auth agar tersinkron di semua portal untuk akun yang sama.
     */
    protected $connection = 'mysql_auth';
}
