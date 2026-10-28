<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Vkchat extends Model
{
        protected $fillable = ['peer_id','state'];

        public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

