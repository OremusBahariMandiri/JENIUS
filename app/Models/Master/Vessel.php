<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Model;

class Vessel extends Model
{
    protected $table = 'a05_md_vessel';
    protected $primaryKey = 'id_md_vessel';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_md_vessel',
        'vessel_name',
        'vessel_type',
        'no_imo',
        'no_mmsi',
        'call_sign',
        'gt',
        'dwt',
        'year_built',
        'breadth',
        'loa',
        'hp',
        'flag',
        'ga',
        'ship_particular',
    ];

    protected $casts = [
        'gt'         => 'decimal:2',
        'loa'        => 'decimal:2',
        'hp'         => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ─── Helpers untuk EPDA ──────────────────────────────────────────────────

    /**
     * Kembalikan variabel kapal siap pakai untuk formula EPDA.
     */
    public function getEpdaVariables(): array
    {
        return [
            'GT'  => (float) $this->gt,
            'LOA' => (float) $this->loa,
            'HP'  => (float) $this->hp,
        ];
    }
}
