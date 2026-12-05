<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Observacion extends Model
{
    protected $table = 'observaciones';

    protected $fillable = ['texto', 'user_id'];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function observable(): MorphTo
    {
        return $this->morphTo();
    }
}
