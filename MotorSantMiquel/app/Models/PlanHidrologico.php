<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlanHidrologico extends Model
{
    protected $table = 'planes_hidrologicos';

    protected $fillable = [
        'nombre',
        'cultivo_id',
        'caseta_id',
        'fase',
        'riegos_completos_sem',
        'medios_riegos_sem',
    ];

    public function cultivo(): BelongsTo
    {
        return $this->belongsTo(Cultivo::class);
    }

    public function caseta(): BelongsTo
    {
        return $this->belongsTo(Caseta::class);
    }

    public function parcelas(): HasMany
    {
        return $this->hasMany(Parcela::class, 'plan_id');
    }
}
