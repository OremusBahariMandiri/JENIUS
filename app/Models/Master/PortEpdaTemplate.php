<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Tier Tarif EPDA per Port (berdasarkan range LOA dan/atau GRT kapal).
 *
 * Satu Port bisa punya banyak Tier, misal:
 *   Tier "LOA 0-300"   → LOA 0 s/d 300 m
 *   Tier "LOA 301-600" → LOA 301 s/d 600 m
 *
 * Nama class & tabel dipertahankan (PortEpdaTemplate / a11_md_epda_port_tier)
 * meneruskan konsep lama "template", sekarang disebut "Tier" di UI.
 */
class PortEpdaTemplate extends Model
{
    use SoftDeletes;

    protected $table = 'a11_md_epda_port_tier';
    protected $primaryKey = 'id_port_tier';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_port_tier',
        'id_md_port',
        'nama_tier',
        'loa_min',
        'loa_max',
        'grt_min',
        'grt_max',
        'berlaku_dari',
        'berlaku_sampai',
        'keterangan',
        'is_active',
    ];

    protected $casts = [
        'loa_min'        => 'decimal:2',
        'loa_max'        => 'decimal:2',
        'grt_min'        => 'decimal:2',
        'grt_max'        => 'decimal:2',
        'berlaku_dari'   => 'date',
        'berlaku_sampai' => 'date',
        'is_active'      => 'boolean',
    ];

    // ─── Relationships ───────────────────────────────────────────────────

    public function port()
    {
        return $this->belongsTo(Port::class, 'id_md_port', 'id_md_port');
    }

    /** Semua baris konfigurasi item di tier ini (utama + komponen). */
    public function items()
    {
        return $this->hasMany(PortEpdaItem::class, 'id_port_tier', 'id_port_tier')
                    ->where('is_active', true)
                    ->orderBy('urutan');
    }

    /** Hanya item utama (yang masuk ke subtotal EPDA). */
    public function mainItems()
    {
        return $this->items()->where('role', 'utama');
    }

    /**
     * Kumpulkan semua parameter ber-scope "transaksi" (bukan "tier") dari
     * seluruh rumus yang dipakai di Tier ini — baik di item utama maupun
     * komponennya. Ini dipakai di halaman "Buat EPDA" untuk otomatis
     * menampilkan input (mis. jumlah hari, movement, jam, dst) begitu
     * kapal & pelabuhan dipilih, TANPA perlu set manual di sini.
     *
     * PENTING: TIDAK di-dedup berdasarkan nama variabel saja — dua item
     * yang sama-sama punya variabel "jumlah_hari" tetap dapat INPUT
     * TERPISAH (mis. "Jumlah Hari — Berth Dues" dan "Jumlah Hari —
     * Pilotage"), karena nilainya bisa beda per item. Setiap entri diberi
     * "key" unik gabungan id_port_tier_item + nama variabel, dipakai
     * EpdaService untuk mengambil nilai yang tepat milik item tersebut.
     *
     * @return array<int, array{key:string,param_key:string,id_port_tier_item:string,label:string,item_label:string,unit:?string,default:float}>
     */
    public function requiredTransactionVariables(): array
    {
        $items = $this->items()
            ->with(['formulaTemplate', 'invoice'])
            ->get();

        $vars = [];
        foreach ($items as $item) {
            if (!$item->formulaTemplate) {
                continue;
            }
            foreach ($item->formulaTemplate->param_schema ?? [] as $p) {
                $scope = $p['scope'] ?? 'tier';
                if ($scope !== 'transaksi') {
                    continue;
                }
                $paramKey = $p['key'] ?? null;
                if (!$paramKey) {
                    continue;
                }
                $compositeKey = $item->id_port_tier_item . '__' . $paramKey;
                $vars[$compositeKey] = [
                    'key'               => $compositeKey,
                    'param_key'         => $paramKey,
                    'id_port_tier_item' => $item->id_port_tier_item,
                    'label'             => ($p['label'] ?? $paramKey) . ' — ' . $item->nama_item,
                    'item_label'        => $item->nama_item,
                    'unit'              => $p['unit'] ?? null,
                    'default'           => $p['default'] ?? 0,
                ];
            }
        }

        return array_values($vars);
    }

    // ─── Scopes ──────────────────────────────────────────────────────────

    public function scopeForPort($query, string $idMdPort)
    {
        return $query->where('id_md_port', $idMdPort)->where('is_active', true);
    }

    /**
     * Cocokkan tier dengan LOA & GRT kapal. Batas bawah/atas yang NULL
     * dianggap tanpa batas (selalu cocok di sisi itu).
     */
    public function scopeMatchVessel($query, ?float $loa, ?float $grt)
    {
        return $query
            ->where(function ($q) use ($loa) {
                $q->whereNull('loa_min')->orWhere('loa_min', '<=', $loa ?? 0);
            })
            ->where(function ($q) use ($loa) {
                $q->whereNull('loa_max')->orWhere('loa_max', '>=', $loa ?? 0);
            })
            ->where(function ($q) use ($grt) {
                $q->whereNull('grt_min')->orWhere('grt_min', '<=', $grt ?? 0);
            })
            ->where(function ($q) use ($grt) {
                $q->whereNull('grt_max')->orWhere('grt_max', '>=', $grt ?? 0);
            });
    }
}
