<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationLog extends Model
{
    use HasFactory;

    protected $fillable = ['type', 'message', 'meta'];

    protected function casts(): array
    {
        return ['meta' => 'array'];
    }
}
