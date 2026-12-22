<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Parcela extends Model
{
    protected $fillable = [
        'ref_catastral',
        'fase',
        'user_id',
        'caseta_id',
        'cultivo_id',
        'plan_id',
        'riegos_manual_sem',
        'dosis_pct',
        'pausada',
        'pausada_regaor',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function caseta(): BelongsTo
    {
        return $this->belongsTo(Caseta::class);
    }

    public function cultivo(): BelongsTo
    {
        return $this->belongsTo(Cultivo::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(PlanHidrologico::class, 'plan_id');
    }
}
