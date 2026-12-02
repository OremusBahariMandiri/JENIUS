@extends('layouts.app')
@section('title', 'Port — ' . $port->name_port)

@push('styles')
<style>
.info-label { font-size:.7rem; font-weight:600; text-transform:uppercase; letter-spacing:.05em; color:#94a3b8; display:block; margin-bottom:.15rem; }
.epda-item-table th { font-size:.7rem; text-transform:uppercase; letter-spacing:.05em; color:#94a3b8; background:#f8fafc; border-bottom:2px solid #e2e8f0; font-weight:600; padding:.5rem .75rem; white-space:nowrap; }
.epda-item-table td { vertical-align:middle; padding:.45rem .75rem; border-color:#f1f5f9; }
.epda-item-table tbody tr:hover { background:#fafbfc; }
.epda-item-table tr.is-child td:first-child { padding-left:1.8rem; }
.epda-item-table tr.is-child { background:#fafbff; }
.btn-xs { padding:.2rem .5rem; font-size:.72rem; }
.tmpl-card { border-radius:10px; overflow:hidden; }
.formula-badge { font-size:.7rem; padding:.25rem .6rem; border-radius:20px; font-weight:600; }
.ctg-btn.active { background:#3b82f6!important; color:#fff!important; border-color:#3b82f6!important; }
.fvar-btn,.fop-btn,.fnum-btn { font-size:.72rem; padding:.18rem .4rem; border-radius:4px; cursor:pointer; }
.fvar-btn:hover,.fop-btn:hover,.fnum-btn:hover { opacity:.8; transform:translateY(-1px); }
#formulaDisplay { letter-spacing:.01em; line-height:1.6; }
</style>
@endpush

@section('content')
<div class="container-fluid">
  <div class="row g-4">

    {{-- PORT INFO --}}
    <div class="col-12">
      <div class="card shadow-sm" style="border:none;border-radius:10px;overflow:hidden">
        <div class="card-header d-flex justify-content-between align-items-center" style="background:#d1fae5">
          <div class="d-flex align-items-center gap-2">
            <i class="fas fa-anchor text-success"></i>
            <span class="fw-bold">{{ $port->name_port }}</span>
            @if($port->kota)<span class="text-muted small">— {{ $port->kota }}{{ $port->negara ? ', '.$port->negara : '' }}</span>@endif
          </div>
          <div class="d-flex gap-2">
            <a href="{{ route('port.edit', $port->id_md_port) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit me-1"></i>Edit</a>
            <a href="{{ route('port.index') }}" class="btn btn-light btn-sm"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
          </div>
        </div>
        <div class="card-body p-4">
          <div class="row g-3">
            <div class="col-md-6">
              <span class="info-label">Alamat</span><p class="mb-2">{{ $port->alamat ?: '—' }}</p>
              <div class="row g-2">
                <div class="col-4"><span class="info-label">Kota</span><p class="mb-0 fw-semibold">{{ $port->kota ?: '—' }}</p></div>
                <div class="col-4"><span class="info-label">Provinsi</span><p class="mb-0 fw-semibold">{{ $port->provinsi ?: '—' }}</p></div>
                <div class="col-4"><span class="info-label">Negara</span><p class="mb-0 fw-semibold">{{ $port->negara ?: '—' }}</p></div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="row g-2">
                <div class="col-6"><span class="info-label">Tipe Port</span><p class="mb-0">{{ $port->port_type ?: '—' }}</p></div>
                <div class="col-6"><span class="info-label">Operator</span><p class="mb-0">{{ $port->operator_port ?: '—' }}</p></div>
                <div class="col-4"><span class="info-label">Max LOA</span><p class="mb-0 fw-semibold">{{ $port->panjang_kapal ? $port->panjang_kapal.' m' : '—' }}</p></div>
                <div class="col-4"><span class="info-label">Max Draft</span><p class="mb-0 fw-semibold">{{ $port->draft ? $port->draft.' m' : '—' }}</p></div>
                <div class="col-4"><span class="info-label">Max DWT</span><p class="mb-0 fw-semibold">{{ $port->dwt ?: '—' }}</p></div>
                <div class="col-12"><span class="info-label">Jam Operasional</span><p class="mb-0">{{ $port->jam_ops ?: '—' }}</p></div>
              </div>
            </div>
          </div>
          <div class="mt-3 pt-3 border-top d-flex gap-4 small text-muted">
            <span><i class="fas fa-calendar-plus me-1"></i>{{ $port->created_at->format('d M Y, H:i') }}</span>
            <span><i class="fas fa-calendar-check me-1"></i>{{ $port->updated_at->format('d M Y, H:i') }}</span>
          </div>
        </div>
      </div>
    </div>

    {{-- EPDA TIER TARIF --}}
    <div class="col-12">
      <div class="card shadow-sm" style="border:none;border-radius:10px;overflow:hidden">
        <div class="card-header d-flex justify-content-between align-items-center" style="background:#dbeafe">
          <div class="d-flex align-items-center gap-2">
            <i class="fas fa-file-invoice-dollar text-primary"></i>
            <span class="fw-bold">Tier Tarif EPDA</span>
            <small class="text-muted">— rumus &amp; harga per range LOA/GRT di pelabuhan ini</small>
          </div>
          <a href="{{ route('port-epda.create', ['id_md_port' => $port->id_md_port]) }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i>Tambah Tier
          </a>
        </div>
        <div class="card-body p-3">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>Nama Tier</th>
                  <th>Range LOA</th>
                  <th>Range GRT</th>
                  <th class="text-center">Jml Item</th>
                  <th class="text-center">Status</th>
                  <th class="text-center" style="width:110px">Aksi</th>
                </tr>
              </thead>
              <tbody>
                @forelse($port->epdaTemplates()->withCount('items')->orderBy('loa_min')->get() as $t)
                <tr>
                  <td class="fw-semibold">{{ $t->nama_tier }}</td>
                  <td>{{ $t->loa_min ?? 0 }} – {{ $t->loa_max ?? '∞' }} m</td>
                  <td>{{ $t->grt_min ?? '-' }} – {{ $t->grt_max ?? '-' }}</td>
                  <td class="text-center"><span class="badge bg-light text-dark border">{{ $t->items_count }}</span></td>
                  <td class="text-center">
                    @if($t->is_active)<span class="badge bg-success">Aktif</span>@else<span class="badge bg-secondary">Off</span>@endif
                  </td>
                  <td class="text-center">
                    <a href="{{ route('port-epda.show', $t->id_port_tier) }}" class="btn btn-sm btn-outline-primary" title="Kelola Item"><i class="fas fa-list"></i></a>
                    <a href="{{ route('port-epda.edit', $t->id_port_tier) }}" class="btn btn-sm btn-outline-warning" title="Edit"><i class="fas fa-edit"></i></a>
                  </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada Tier tarif untuk pelabuhan ini.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>
@endsection
