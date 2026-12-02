@extends('layouts.app')
@section('title', 'Add EPDA Tariff Tier')

@section('content')
<div class="container-fluid">
  <div class="card shadow-sm" style="border:none;border-radius:10px;max-width:720px">
    <div class="card-header d-flex justify-content-between align-items-center" style="background:#dbeafe">
      <span class="fw-bold"><i class="fas fa-plus me-2"></i>Add Tariff Tier</span>
      <a href="{{ route('port-epda.index') }}" class="btn btn-sm btn-light"><i class="fas fa-arrow-left me-1"></i>Back</a>
    </div>
    <div class="card-body p-4">
      <form id="formTier">
        <div class="mb-3">
          <label class="form-label">Port <span class="text-danger">*</span></label>
          <select name="id_md_port" class="form-select select2" required>
            <option></option>
            @foreach($ports as $p)
              <option value="{{ $p->id_md_port }}" {{ $selectedPort == $p->id_md_port ? 'selected' : '' }}>{{ $p->name_port }}</option>
            @endforeach
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Tier Name <span class="text-danger">*</span></label>
          <input type="text" name="nama_tier" class="form-control" placeholder="e.g. LOA 0-300" required>
        </div>
        <div class="row g-2 mb-3">
          <div class="col-6"><label class="form-label">LOA Min (m)</label><input type="number" step="any" name="loa_min" class="form-control" placeholder="Leave blank = no limit"></div>
          <div class="col-6"><label class="form-label">LOA Max (m)</label><input type="number" step="any" name="loa_max" class="form-control" placeholder="Leave blank = no limit"></div>
        </div>
        <div class="row g-2 mb-3">
          <div class="col-6"><label class="form-label">GRT Min</label><input type="number" step="any" name="grt_min" class="form-control"></div>
          <div class="col-6"><label class="form-label">GRT Max</label><input type="number" step="any" name="grt_max" class="form-control"></div>
        </div>
        <div class="mb-3">
          <label class="form-label">Notes</label>
          <textarea name="keterangan" class="form-control" rows="2"></textarea>
        </div>
        <div class="form-check mb-3">
          <input type="checkbox" class="form-check-input" name="is_active" id="is_active" checked>
          <label class="form-check-label" for="is_active">Active</label>
        </div>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Save &amp; Continue to Add Items</button>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
$('#formTier').on('submit', function(e){
  e.preventDefault();
  const data = $(this).serializeArray().reduce((o,x)=>{o[x.name]=x.value;return o;},{});
  data.is_active = $('#is_active').is(':checked') ? 1 : 0;
  data._token = '{{ csrf_token() }}';
  $.post('{{ route("port-epda.store") }}', data)
    .done(res => { window.location = res.redirect; })
    .fail(xhr => alert(JSON.stringify(xhr.responseJSON?.errors || xhr.responseJSON?.message || 'Failed to save')));
});
</script>
@endpush
