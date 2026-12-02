@extends('layouts.app')
@section('title', 'EPDA Data')

@section('content')
<div class="container-fluid">
  <div class="card shadow-sm" style="border:none;border-radius:10px;overflow:hidden">
    <div class="card-header d-flex justify-content-between align-items-center" style="background:#dcfce7">
      <span class="fw-bold"><i class="fas fa-file-invoice me-2 text-success"></i>EPDA Data</span>
      <a href="{{ route('epda.create') }}" class="btn btn-success btn-sm"><i class="fas fa-plus me-1"></i>Create EPDA</a>
    </div>
    <div class="card-body p-3">

      @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>
      @endif

      <form class="row g-2 mb-3" method="GET">
        <div class="col-md-3"><input type="text" name="no_epda" class="form-control form-control-sm" placeholder="EPDA No." value="{{ request('no_epda') }}"></div>
        <div class="col-md-3">
          <select name="id_md_port" class="form-select form-select-sm">
            <option value="">— All Ports —</option>
            @foreach($ports as $p)<option value="{{ $p->id_md_port }}" {{ request('id_md_port')==$p->id_md_port?'selected':'' }}>{{ $p->name_port }}</option>@endforeach
          </select>
        </div>
        <div class="col-md-2">
          <select name="status" class="form-select form-select-sm">
            <option value="">— All Statuses —</option>
            <option value="draft" {{ request('status')=='draft'?'selected':'' }}>Draft</option>
            <option value="final" {{ request('status')=='final'?'selected':'' }}>Final</option>
          </select>
        </div>
        <div class="col-auto"><button class="btn btn-sm btn-outline-secondary">Filter</button></div>
      </form>

      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>EPDA No.</th><th>Vessel</th><th>Port</th><th>Tier</th>
              <th class="text-end">Grand Total</th><th class="text-center">Status</th><th class="text-center" style="width:110px">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($epdas as $e)
            <tr>
              <td class="fw-semibold">{{ $e->no_epda }}</td>
              <td>{{ $e->vessel->vessel_name ?? '-' }}</td>
              <td>{{ $e->port->name_port ?? '-' }}</td>
              <td>{{ $e->tier->nama_tier ?? '-' }}</td>
              <td class="text-end">{{ number_format($e->grand_total,0,',','.') }}</td>
              <td class="text-center">
                @if($e->status=='final')<span class="badge bg-success">Final</span>@else<span class="badge bg-secondary">Draft</span>@endif
              </td>
              <td class="text-center">
                <a href="{{ route('epda.show',$e->id_epda) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></a>
                @if($e->status!='final')
                <button class="btn btn-sm btn-outline-danger btn-delete" data-id="{{ $e->id_epda }}"><i class="fas fa-trash"></i></button>
                @endif
              </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center text-muted py-4">No EPDA data yet.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      {{ $epdas->links() }}
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
$(document).on('click', '.btn-delete', function(){
  const id = $(this).data('id');
  if (!confirm('Delete this EPDA?')) return;
  $.ajax({ url: `{{ url('epda') }}/${id}`, method: 'DELETE', data: { _token: '{{ csrf_token() }}' } })
    .done(() => location.reload())
    .fail(xhr => alert(xhr.responseJSON?.message || 'Failed to delete.'));
});
</script>
@endpush
