<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Model;

class Port extends Model
{
    protected $table = 'a06_md_port';
    protected $primaryKey = 'id_md_port';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_md_port',
        'no_port',
        'name_port',
        'alamat',
        'kota',
        'provinsi',
        'negara',
        'port_type',
        'operator_port',
        'draft',
        'panjang_kapal',
        'lebar_kapal',
        'dwt',
        'panjang_dermaga',
        'pasang_surut',
        'jam_ops',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ─── Relationships ───────────────────────────────────────────────────────

    /**
     * Semua Tier tarif EPDA milik pelabuhan ini.
     */
    public function epdaTemplates()
    {
        return $this->hasMany(PortEpdaTemplate::class, 'id_md_port', 'id_md_port')
                    ->where('is_active', true)
                    ->orderBy('loa_min');
    }

    // ─── Helpers untuk EPDA ──────────────────────────────────────────────────

    /**
     * Cari Tier tarif yang cocok dengan LOA & GRT kapal.
     * Otomatis dipanggil di EpdaService saat memilih kapal & pelabuhan.
     *
     * @param  float      $loa  LOA kapal (meter)
     * @param  float|null $grt  GRT kapal
     * @return PortEpdaTemplate|null
     */
    public function getEpdaTierForVessel(float $loa, ?float $grt = null): ?PortEpdaTemplate
    {
        return $this->epdaTemplates()
                    ->matchVessel($loa, $grt)
                    ->orderBy('loa_min')
                    ->first();
    }
}
