<?php

namespace App\Models\Data;

use Illuminate\Database\Eloquent\Model;

class EpdaItem extends Model
{
    public $timestamps = true;

    protected $table      = 'b09_epda_item';
    protected $primaryKey = 'id_epda_item';
    public $incrementing  = false;
    protected $keyType    = 'string';

    protected $fillable = [
        'id_epda_item', 'id_epda',
        'id_port_tier_item', 'id_parent_epda_item',
        'id_md_invoice', 'nama_item', 'kategori', 'role',
        'formula_template_kode', 'expression_snapshot', 'params_snapshot',
        'satuan', 'is_ppn', 'nilai',
        'is_manual_override', 'urutan',
    ];

    protected $casts = [
        'params_snapshot'     => 'array',
        'is_ppn'              => 'boolean',
        'is_manual_override'  => 'boolean',
        'nilai'               => 'decimal:2',
    ];

    public function epda()
    {
        return $this->belongsTo(Epda::class, 'id_epda', 'id_epda');
    }

    public function invoice()
    {
        return $this->belongsTo(\App\Models\Master\Invoice::class, 'id_md_invoice', 'id_md_invoice');
    }

    /** Baris induk (jika baris ini adalah komponen a/b/c). */
    public function parent()
    {
        return $this->belongsTo(self::class, 'id_parent_epda_item', 'id_epda_item');
    }

    /** Baris komponen (a/b/c) milik baris induk ini. */
    public function components()
    {
        return $this->hasMany(self::class, 'id_parent_epda_item', 'id_epda_item')->orderBy('urutan');
    }
}
