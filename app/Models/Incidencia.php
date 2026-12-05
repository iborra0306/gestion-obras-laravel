<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Incidencia extends Model
{
    protected $table = 'incidencias';

    protected $fillable = ['texto', 'user_id'];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function incidentable(): MorphTo
    {
        return $this->morphTo();
    }
}
