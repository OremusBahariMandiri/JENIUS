<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Konfigurasi Item per Tier.
 *
 * Inilah tempat PERAN (utama/komponen), INDUK, TEMPLATE RUMUS, dan
 * PARAMETER ditentukan — khusus untuk satu Tier (satu Port + satu range
 * LOA/GRT). Item (invoice_typ di a04_md_invoice) yang sama bebas dipasang
 * dengan peran dan rumus yang sama sekali berbeda di Tier/Port lain.
 */
class PortEpdaItem extends Model
{
    use SoftDeletes;

    protected $table = 'a12_md_epda_port_tier_item';
    protected $primaryKey = 'id_port_tier_item';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_port_tier_item',
        'id_port_tier',
        'id_md_invoice',
        'kategori',
        'role',
        'id_parent_port_tier_item',
        'id_formula_template',
        'params',
        'satuan',
        'is_ppn',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'params'     => 'array',
        'is_ppn'     => 'boolean',
        'is_active'  => 'boolean',
    ];

    // ─── Relationships ───────────────────────────────────────────────────

    public function tier()
    {
        return $this->belongsTo(PortEpdaTemplate::class, 'id_port_tier', 'id_port_tier');
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'id_md_invoice', 'id_md_invoice');
    }

    public function formulaTemplate()
    {
        return $this->belongsTo(EpdaFormulaTemplate::class, 'id_formula_template', 'id_formula_template');
    }

    public function parent()
    {
        return $this->belongsTo(self::class, 'id_parent_port_tier_item', 'id_port_tier_item');
    }

    /** Komponen (anak) milik baris ini — hanya relevan jika role=utama. */
    public function components()
    {
        return $this->hasMany(self::class, 'id_parent_port_tier_item', 'id_port_tier_item')
                    ->where('is_active', true)
                    ->orderBy('urutan');
    }

    // ─── Helpers ─────────────────────────────────────────────────────────

    public function getNamaItemAttribute(): string
    {
        return $this->invoice?->invoice_typ ?? '(item tidak ditemukan)';
    }

    public function getKategoriTampilAttribute(): string
    {
        return $this->kategori ?: ($this->invoice?->invoice_ctg ?: 'Lainnya');
    }

    public function isKomponen(): bool
    {
        return $this->role === 'komponen';
    }
}
