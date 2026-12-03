<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Logbook;
use App\Models\User;

class Comment extends Model
{
    use HasFactory;

    protected $connection = 'mysql';

    protected $fillable = [
        'logbook_id',
        'user_id',
        'comment',
    ];

    public function logbook(): BelongsTo
    {
        return $this->belongsTo(Logbook::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
