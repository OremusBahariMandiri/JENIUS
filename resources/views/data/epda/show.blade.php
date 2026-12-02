@extends('layouts.app')
@section('title', 'EPDA ' . $epda->no_epda)

@push('styles')
<style>
.cat-head{background:#f8fafc;font-weight:700;font-size:12px;text-transform:uppercase;color:#64748b;letter-spacing:.4px}
.row-sub td:first-child{padding-left:32px !important;color:#475569}
.row-ppn{background:#fffbeb}
.grand-total{font-size:22px;font-weight:800;color:#0f172a}
@media print { .no-print{display:none !important} }
</style>
@endpush

@section('content')
<div class="container-fluid">
  <div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <div>
      <div class="small text-muted"><a href="{{ route('epda.index') }}">EPDA Data</a> &rsaquo; {{ $epda->no_epda }}</div>
      <h5 class="mb-0 fw-bold">{{ $epda->no_epda }}
        @if($epda->status=='final')<span class="badge bg-success">Final</span>@else<span class="badge bg-secondary">Draft</span>@endif
      </h5>
    </div>
    <div class="d-flex gap-2">
      <button class="btn btn-sm btn-outline-secondary" onclick="window.print()"><i class="fas fa-print me-1"></i>Print</button>
      @if($epda->status!='final')
      <button id="btnFinalize" class="btn btn-sm btn-success"><i class="fas fa-check me-1"></i>Finalize</button>
      <button id="btnDelete" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash me-1"></i>Delete</button>
      @endif
      <a href="{{ route('epda.index') }}" class="btn btn-sm btn-light"><i class="fas fa-arrow-left me-1"></i>Back</a>
    </div>
  </div>

  <div class="card shadow-sm" style="border:none;border-radius:10px;overflow:hidden">
    <div class="card-body">
      <div class="row mb-4">
        <div class="col-md-6">
          <table class="table table-borderless table-sm mb-0 small">
            <tr><td class="text-muted" style="width:140px">EPDA No.</td><td class="fw-semibold">: {{ $epda->no_epda }}</td></tr>
            <tr><td class="text-muted">Date</td><td>: {{ \Carbon\Carbon::parse($epda->tgl_epda)->format('d-m-Y') }}</td></tr>
            <tr><td class="text-muted">Vessel</td><td>: {{ $epda->vessel->vessel_name ?? '-' }}</td></tr>
            <tr><td class="text-muted">Port</td><td>: {{ $epda->port->name_port ?? '-' }}</td></tr>
          </table>
        </div>
        <div class="col-md-6">
          <table class="table table-borderless table-sm mb-0 small">
            <tr><td class="text-muted" style="width:140px">Tariff Tier</td><td>: {{ $epda->tier->nama_tier ?? '-' }}</td></tr>
            <tr><td class="text-muted">GRT at calculation</td><td>: {{ $epda->grt_saat_hitung }}</td></tr>
            <tr><td class="text-muted">LOA at calculation</td><td>: {{ $epda->loa_saat_hitung }} m</td></tr>
            @if($epda->note)<tr><td class="text-muted">Notes</td><td>: {{ $epda->note }}</td></tr>@endif
          </table>
        </div>
      </div>

      <table class="table mb-0">
        <tbody>
          @php $grouped = $epda->mainItems->groupBy('kategori'); @endphp
          @foreach($grouped as $kategori => $rows)
          <tr class="cat-head"><td colspan="2" style="text-align:left">{{ $kategori ?? 'Other' }}</td></tr>
          @foreach($rows as $row)
          <tr class="{{ $row->is_ppn ? 'row-ppn' : '' }}">
            <td style="text-align:left;font-weight:400">{{ $row->nama_item }}
              @if($row->is_manual_override)<span class="badge bg-warning text-dark ms-1" title="Manually overridden value">Override</span>@endif
              @if($row->is_ppn)<span class="badge bg-warning text-dark ms-1">PPN</span>@endif
            </td>
            <td class="text-end" style="width:160px">{{ number_format($row->nilai,2,',','.') }}</td>
          </tr>
          @foreach($row->components as $child)
          <tr class="row-sub">
            <td style="text-align:left">&#8627; {{ $child->nama_item }}
              @if($child->is_manual_override)<span class="badge bg-warning text-dark ms-1">Override</span>@endif
            </td>
            <td class="text-end" style="width:160px">{{ number_format($child->nilai,2,',','.') }}</td>
          </tr>
          @endforeach
          @endforeach
          @endforeach
        </tbody>
      </table>

      <div class="d-flex justify-content-end mt-3">
        <table class="table table-borderless table-sm" style="max-width:360px">
          <tr><td class="text-muted">Subtotal</td><td class="text-end">{{ number_format($epda->subtotal,2,',','.') }}</td></tr>
          <tr><td class="text-muted">VAT</td><td class="text-end">{{ number_format($epda->vat_total,2,',','.') }}</td></tr>
          <tr class="border-top"><td class="fw-bold">Grand Total</td><td class="text-end grand-total">{{ number_format($epda->grand_total,2,',','.') }}</td></tr>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
$('#btnFinalize').on('click', function(){
  if (!confirm('Finalize this EPDA? Once final, it can no longer be deleted.')) return;
  $.post('{{ route("epda.finalize", $epda->id_epda) }}', { _token: '{{ csrf_token() }}' })
    .done(() => location.reload())
    .fail(xhr => alert(xhr.responseJSON?.message || 'Failed to finalize.'));
});
$('#btnDelete').on('click', function(){
  if (!confirm('Delete this EPDA? This action cannot be undone.')) return;
  $.ajax({ url: '{{ route("epda.destroy", $epda->id_epda) }}', method: 'DELETE', data: { _token: '{{ csrf_token() }}' } })
    .done(() => window.location = '{{ route("epda.index") }}')
    .fail(xhr => alert(xhr.responseJSON?.message || 'Failed to delete.'));
});
</script>
@endpush
