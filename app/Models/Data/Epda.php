<?php

namespace App\Models\Data;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Epda extends Model
{
    use SoftDeletes;

    protected $table      = 'b08_epda';
    protected $primaryKey = 'id_epda';
    public $incrementing  = false;
    protected $keyType    = 'string';

    protected $fillable = [
        'id_epda', 'no_epda', 'tgl_epda',
        'id_md_port', 'id_md_vessel', 'id_port_tier',
        'grt_saat_hitung', 'loa_saat_hitung',
        'variabel_input',
        'subtotal', 'vat_total', 'grand_total',
        'status', 'note',
    ];

    protected $casts = [
        'tgl_epda'        => 'date',
        'grt_saat_hitung' => 'decimal:2',
        'loa_saat_hitung' => 'decimal:2',
        'variabel_input'  => 'array',
        'subtotal'        => 'decimal:2',
        'vat_total'       => 'decimal:2',
        'grand_total'     => 'decimal:2',
    ];

    public function port()
    {
        return $this->belongsTo(\App\Models\Master\Port::class, 'id_md_port', 'id_md_port');
    }

    public function vessel()
    {
        return $this->belongsTo(\App\Models\Master\Vessel::class, 'id_md_vessel', 'id_md_vessel');
    }

    public function tier()
    {
        return $this->belongsTo(\App\Models\Master\PortEpdaTemplate::class, 'id_port_tier', 'id_port_tier');
    }

    /** Semua baris (utama + komponen), terurut. */
    public function items()
    {
        return $this->hasMany(EpdaItem::class, 'id_epda', 'id_epda')->orderBy('urutan');
    }

    /** Hanya baris utama (yang masuk ke subtotal). */
    public function mainItems()
    {
        return $this->items()->where('role', 'utama');
    }

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }
}
