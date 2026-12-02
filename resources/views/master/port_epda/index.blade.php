@extends('layouts.app')
@section('title', 'Port & EPDA Tariff Master')

@section('content')
<div class="container-fluid">
  <div class="card shadow-sm" style="border:none;border-radius:10px;overflow:hidden">
    <div class="card-header d-flex justify-content-between align-items-center" style="background:#dbeafe">
      <div class="d-flex align-items-center gap-2">
        <i class="fas fa-file-invoice-dollar text-primary"></i>
        <span class="fw-bold">Port &amp; EPDA Tariff Master</span>
        <small class="text-muted">— tariff tiers per port, matched against vessel LOA/GRT</small>
      </div>
      <a href="{{ route('port-epda.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Add Tier</a>
    </div>
    <div class="card-body p-3">

      <form class="row g-2 mb-3" method="GET">
        <div class="col-md-4">
          <select name="id_md_port" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">— All Ports —</option>
            @foreach($ports as $p)
              <option value="{{ $p->id_md_port }}" {{ request('id_md_port')==$p->id_md_port?'selected':'' }}>{{ $p->name_port }}</option>
            @endforeach
          </select>
        </div>
      </form>

      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>Port</th>
              <th>Tier Name</th>
              <th>LOA Range</th>
              <th>GRT Range</th>
              <th class="text-center">Item Count</th>
              <th class="text-center">Status</th>
              <th class="text-center" style="width:120px">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($templates as $t)
            <tr>
              <td>{{ $t->port->name_port ?? '-' }}</td>
              <td class="fw-semibold">{{ $t->nama_tier }}</td>
              <td>{{ $t->loa_min ?? '0' }} – {{ $t->loa_max ?? '∞' }} m</td>
              <td>{{ $t->grt_min ?? '-' }} – {{ $t->grt_max ?? '-' }}</td>
              <td class="text-center"><span class="badge bg-light text-dark border">{{ $t->items_count }}</span></td>
              <td class="text-center">
                @if($t->is_active)<span class="badge bg-success">Active</span>@else<span class="badge bg-secondary">Off</span>@endif
              </td>
              <td class="text-center">
                <a href="{{ route('port-epda.show', $t->id_port_tier) }}" class="btn btn-sm btn-outline-primary" title="Manage Items"><i class="fas fa-list"></i></a>
                <a href="{{ route('port-epda.edit', $t->id_port_tier) }}" class="btn btn-sm btn-outline-warning" title="Edit"><i class="fas fa-edit"></i></a>
              </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center text-muted py-4">No Tiers yet. Click "Add Tier" to get started.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
