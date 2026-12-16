@extends('layouts.app')
@section('title', 'EPDA Formula Template Master')

@push('styles')
<style>
.kode-badge{font-family:ui-monospace,monospace;font-size:.7rem;background:#f1f5f9;color:#475569;padding:.15rem .5rem;border-radius:6px}
</style>
@endpush

@section('content')
<div class="container-fluid">
  <div class="card shadow-sm" style="border:none;border-radius:10px;overflow:hidden">
    <div class="card-header text-black d-flex justify-content-between align-items-center" style="background-color: #d1fae5">
      <div class="d-flex align-items-center gap-2">
        <i class="fas fa-calculator text-black"></i>
        <span class="fw-bold">Formula Template Master</span>
      </div>
      <a href="{{ route('epda-formula.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus me-1"></i>Add Formula Template
      </a>
    </div>
    <div class="card-body p-3">

      @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>
      @endif

      <form class="row g-2 mb-3" method="GET">
        <div class="col-md-4">
          <input type="text" name="search" class="form-control form-control-sm" placeholder="Search name / code..." value="{{ request('search') }}">
        </div>
        <div class="col-auto"><button class="btn btn-sm btn-outline-secondary">Search</button></div>
      </form>

      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th style="width:160px">Code</th>
              <th style="width:220px">Name</th>
              <th>Expression</th>
              <th style="width:220px">Parameters</th>
              <th class="text-center" style="width:70px">Status</th>
              <th class="text-center" style="width:90px">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($templates as $t)
            <tr>
              <td><span class="kode-badge">{{ $t->kode }}</span></td>
              <td class="fw-semibold">{{ $t->nama }}</td>
              <td><code class="small text-muted">{{ $t->expression }}</code>
                @if($t->deskripsi)<div class="small text-muted mt-1">{{ $t->deskripsi }}</div>@endif
              </td>
              <td>
                @foreach($t->param_schema ?? [] as $p)
                  <span class="badge {{ ($p['scope'] ?? 'tier') === 'transaksi' ? 'bg-info-subtle text-info-emphasis border-info' : 'bg-light text-dark border' }} me-1 mb-1">
                    {{ $p['label'] ?? $p['key'] }}{{ ($p['scope'] ?? 'tier') === 'transaksi' ? ' (EPDA)' : '' }}{{ !empty($p['is_currency']) ? ' · '.($p['currency'] ?? 'IDR') : '' }}
                  </span>
                @endforeach
              </td>
              <td class="text-center">
                @if($t->is_active)<span class="badge bg-success">Active</span>@else<span class="badge bg-secondary">Off</span>@endif
              </td>
              <td class="text-center">
                <a href="{{ route('epda-formula.edit', $t->id_formula_template) }}" class="btn btn-sm btn-outline-warning" title="Edit"><i class="fas fa-edit"></i></a>
                <button class="btn btn-sm btn-outline-danger btn-delete" data-id="{{ $t->id_formula_template }}" data-nama="{{ $t->nama }}" title="Delete">
                  <i class="fas fa-trash"></i>
                </button>
              </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted py-4">No formula templates yet.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      {{ $templates->links() }}
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
const CSRF = '{{ csrf_token() }}';
$(document).on('click', '.btn-delete', function(){
  const id = $(this).data('id');
  if (!confirm(`Delete template "${$(this).data('nama')}"?`)) return;
  $.ajax({ url: `{{ url('master/epda-formula') }}/${id}`, method: 'DELETE', data: { _token: CSRF } })
    .done(() => location.reload())
    .fail((xhr) => alert(xhr.responseJSON?.message || 'Failed to delete.'));
});
</script>
@endpush
