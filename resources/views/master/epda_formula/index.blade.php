@extends('layouts.app')
@section('title', 'EPDA Formula Template Master')

@push('styles')
<style>
/* ---- Parameter row: satu baris rapi ---- */
.param-row{background:#fff;border:1px solid #e2e8f0 !important;border-radius:10px;padding:10px 14px;margin-bottom:10px;display:flex;align-items:flex-end;gap:10px;transition:box-shadow .15s}
.param-row:hover{box-shadow:0 2px 10px rgba(15,23,42,.06)}
.param-row .pf-num{flex:0 0 22px;height:22px;border-radius:50%;background:#eef2ff;color:#4338ca;font-size:11px;font-weight:700;display:flex;align-items:center;justify-content:center;margin-bottom:7px}
.param-row .pf-grid{flex:1;display:grid;grid-template-columns:1.1fr 1.3fr .9fr .85fr .7fr 1.2fr;gap:0 10px;min-width:0}
.param-row .pf-grid>div{display:flex;flex-direction:column;gap:3px;min-width:0}
.param-row label.pf-label{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.3px;color:#94a3b8;margin:0}
.param-row input,.param-row select{font-size:.8rem}
.param-row .pf-currency{flex:0 0 auto;display:flex;align-items:center;gap:6px;margin-bottom:7px;padding-left:10px;border-left:1px solid #e2e8f0}
.param-row .pf-currency .form-check{margin:0}
.param-row .pf-currency label{font-size:11px;color:#64748b;white-space:nowrap;margin:0}
.param-row select.param-currency-type{width:78px}
.param-row .pf-remove{flex:0 0 auto;margin-bottom:7px}
.param-row .pf-remove .btn{width:30px;height:30px;padding:0;display:inline-flex;align-items:center;justify-content:center;border-radius:8px}
.param-scope-hint{font-size:11.5px;color:#64748b;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:10px 12px;line-height:1.6}
@media (max-width:991px){
  .param-row{flex-wrap:wrap}
  .param-row .pf-grid{grid-template-columns:repeat(3,1fr);width:100%;order:2}
  .param-row .pf-num{order:1}
  .param-row .pf-currency{order:3;border-left:none;padding-left:0;margin-top:6px}
  .param-row .pf-remove{order:4;margin-left:auto}
}
.expr-box{font-family:ui-monospace,Menlo,Consolas,monospace;font-size:.85rem;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:.6rem .8rem}
.var-chip{display:inline-block;font-size:.7rem;padding:.2rem .55rem;border-radius:20px;background:#eef2ff;color:#4338ca;border:1px solid #c7d2fe;cursor:pointer;margin:2px;transition:background .15s}
.var-chip:hover{background:#e0e7ff}
.kode-badge{font-family:ui-monospace,monospace;font-size:.7rem;background:#f1f5f9;color:#475569;padding:.15rem .5rem;border-radius:6px}
#modalFormula .modal-content{border:none;border-radius:14px;overflow:hidden}
#modalFormula .modal-header{background:#fef3c7;border-bottom:1px solid #fde68a}
#modalFormula .section-title{font-size:13px;font-weight:700;color:#334155;text-transform:uppercase;letter-spacing:.3px;display:flex;align-items:center;gap:6px;margin-bottom:10px}
#modalFormula .section-title i{color:#4338ca}
#modalFormula hr{margin:1.25rem 0}
</style>
@endpush

@section('content')
<div class="container-fluid">
  <div class="card shadow-sm" style="border:none;border-radius:10px;overflow:hidden">
    <div class="card-header d-flex justify-content-between align-items-center" style="background:#fef3c7">
      <div class="d-flex align-items-center gap-2">
        <i class="fas fa-calculator text-warning"></i>
        <span class="fw-bold">Formula Template Master</span>
        <small class="text-muted">— reusable "formula types" that can be applied to many Items / Tiers</small>
      </div>
      <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalFormula" onclick="resetFormModal()">
        <i class="fas fa-plus me-1"></i>Add Formula Template
      </button>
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
                <button class="btn btn-sm btn-outline-warning btn-edit"
                  data-id="{{ $t->id_formula_template }}"
                  data-kode="{{ $t->kode }}" data-nama="{{ $t->nama }}"
                  data-deskripsi="{{ $t->deskripsi }}" data-expression="{{ $t->expression }}"
                  data-active="{{ $t->is_active ? 1 : 0 }}"
                  data-params='@json($t->param_schema ?? [])'
                  data-bs-toggle="modal" data-bs-target="#modalFormula">
                  <i class="fas fa-edit"></i>
                </button>
                <button class="btn btn-sm btn-outline-danger btn-delete" data-id="{{ $t->id_formula_template }}" data-nama="{{ $t->nama }}">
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

{{-- Modal Tambah/Edit --}}
<div class="modal fade" id="modalFormula" tabindex="-1">
  <div class="modal-dialog modal-xl" style="max-width:1140px"><div class="modal-content">
    <form id="formFormula">
      <input type="hidden" id="f_id" value="">
      <div class="modal-header">
        <h5 class="modal-title" id="modalFormulaTitle">Add Formula Template</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="section-title"><i class="fas fa-file-signature"></i>Template Information</div>
        <div class="row g-3 mb-2">
          <div class="col-md-5">
            <label class="form-label">Code <span class="text-danger">*</span></label>
            <input type="text" id="f_kode" class="form-control" placeholder="e.g. BASIC_PLUS_VARIABLE" required>
            <div class="form-text">Uppercase letters & underscores, used internally.</div>
          </div>
          <div class="col-md-7">
            <label class="form-label">Display Name <span class="text-danger">*</span></label>
            <input type="text" id="f_nama" class="form-control" placeholder="e.g. Basic + Variable x Multiplier" required>
          </div>
          <div class="col-12">
            <label class="form-label">Description</label>
            <input type="text" id="f_deskripsi" class="form-control" placeholder="Optional">
          </div>
        </div>

        <hr>
        <div class="section-title"><i class="fas fa-square-root-variable"></i>Formula</div>
        <div class="mb-2">
          <label class="form-label">Expression <span class="text-danger">*</span></label>
          <textarea id="f_expression" class="form-control expr-box" rows="2" required
            placeholder="({tarif_dasar} + {GRT} * {tarif_variabel}) * {multiplier}"></textarea>
          <div class="form-text mb-1">
            Write using <code>{variable_name}</code>. Variables always available — click to insert:
          </div>
          <div>
            @foreach(['GRT','LOA','HP','components_total','subtotal'] as $v)
              <span class="var-chip" onclick="insertVar('{{ $v }}')">{{ '{'.$v.'}' }}</span>
            @endforeach
          </div>
        </div>

        <hr>
        <div class="d-flex justify-content-between align-items-center mb-2">
          <div class="section-title mb-0"><i class="fas fa-sliders-h"></i>Parameters of This Formula</div>
          <button type="button" class="btn btn-sm btn-primary" onclick="addParamRow()"><i class="fas fa-plus me-1"></i>Add Parameter</button>
        </div>
        <div id="paramRows"></div>
        <div class="param-scope-hint">
          <b>Fixed at Port/Tier</b> — the value is fixed per port (e.g. rate per GRT), filled in when this item is attached to a Tier.<br>
          <b>When creating EPDA</b> — the value varies per activity (e.g. number of days, movements, hours); <u>not</u> filled in at the Tier, automatically appears as an input on the "Create EPDA" page once the vessel &amp; port are selected.
        </div>

        <hr>
        <div class="form-check form-switch">
          <input type="checkbox" class="form-check-input" id="f_active" role="switch" checked>
          <label class="form-check-label fw-semibold" for="f_active">Active</label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Save</button>
      </div>
    </form>
  </div></div>
</div>
@endsection

@push('scripts')
<script>
const CSRF = '{{ csrf_token() }}';
let paramIdx = 0;

function paramRowHtml(p = {}) {
  const i = paramIdx++;
  const scope = p.scope || 'tier';
  // Hati-hati: jangan pakai !!p.is_currency saja — nilai lama yang pernah
  // tersimpan sebagai string "0" (dari form-urlencoded) itu truthy di JS.
  const isCurrency = p.is_currency === true || p.is_currency === 1
    || p.is_currency === '1' || p.is_currency === 'true';
  const currency = p.currency || 'IDR';
  return `<div class="param-row" data-idx="${i}">
    <div class="pf-num">${$('#paramRows .param-row').length + 1}</div>
    <div class="pf-grid">
      <div>
        <label class="pf-label">Key</label>
        <input type="text" class="form-control form-control-sm param-key" placeholder="tarif_dasar" value="${p.key||''}">
      </div>
      <div>
        <label class="pf-label">Label</label>
        <input type="text" class="form-control form-control-sm param-label" placeholder="Base Rate" value="${p.label||''}">
      </div>
      <div>
        <label class="pf-label">Unit</label>
        <input type="text" class="form-control form-control-sm param-unit" placeholder="Days" value="${p.unit||''}">
      </div>
      <div>
        <label class="pf-label">Type</label>
        <select class="form-select form-select-sm param-type">
          <option value="number" ${p.type==='number'?'selected':''}>Number</option>
          <option value="percent" ${p.type==='percent'?'selected':''}>Percent</option>
        </select>
      </div>
      <div>
        <label class="pf-label">Default</label>
        <input type="number" step="any" class="form-control form-control-sm param-default" value="${p.default??0}">
      </div>
      <div>
        <label class="pf-label">When Filled</label>
        <select class="form-select form-select-sm param-scope" title="When this is filled in">
          <option value="tier" ${scope==='tier'?'selected':''}>Fixed at Port/Tier</option>
          <option value="transaksi" ${scope==='transaksi'?'selected':''}>When creating EPDA</option>
        </select>
      </div>
    </div>
    <div class="pf-currency">
      <div class="form-check">
        <input type="checkbox" class="form-check-input param-currency" id="curr_${i}" ${isCurrency?'checked':''} onchange="$(this).closest('.param-row').find('.param-currency-type').toggle(this.checked)">
        <label class="form-check-label" for="curr_${i}"><i class="fas fa-coins text-warning me-1"></i>Amount</label>
      </div>
      <select class="form-select form-select-sm param-currency-type" style="${isCurrency?'':'display:none'}" title="Currency of this variable">
        <option value="IDR" ${currency==='IDR'?'selected':''}>IDR</option>
        <option value="USD" ${currency==='USD'?'selected':''}>USD</option>
      </select>
    </div>
    <div class="pf-remove">
      <button type="button" class="btn btn-sm btn-outline-light border text-danger" title="Delete parameter" onclick="$(this).closest('.param-row').remove(); renumberParamRows();"><i class="fas fa-trash-alt"></i></button>
    </div>
  </div>`;
}
function addParamRow(p) { $('#paramRows').append(paramRowHtml(p || {})); }
function renumberParamRows() { $('#paramRows .param-row .pf-num').each(function(idx){ $(this).text(idx + 1); }); }

function insertVar(name) {
  const el = document.getElementById('f_expression');
  const txt = `{${name}}`;
  const start = el.selectionStart, end = el.selectionEnd;
  el.value = el.value.slice(0,start) + txt + el.value.slice(end);
  el.focus();
}

function resetFormModal() {
  document.getElementById('modalFormulaTitle').innerText = 'Add Formula Template';
  $('#f_id').val('');
  $('#f_kode,#f_nama,#f_deskripsi,#f_expression').val('');
  $('#f_active').prop('checked', true);
  $('#paramRows').empty();
  addParamRow();
}

$(document).on('click', '.btn-edit', function(){
  document.getElementById('modalFormulaTitle').innerText = 'Edit Formula Template';
  $('#f_id').val($(this).data('id'));
  $('#f_kode').val($(this).data('kode'));
  $('#f_nama').val($(this).data('nama'));
  $('#f_deskripsi').val($(this).data('deskripsi'));
  $('#f_expression').val($(this).data('expression'));
  $('#f_active').prop('checked', $(this).data('active') == 1);
  $('#paramRows').empty();
  const params = $(this).data('params') || [];
  if (params.length) { params.forEach(p => addParamRow(p)); } else { addParamRow(); }
});

$('#formFormula').on('submit', function(e){
  e.preventDefault();
  const id = $('#f_id').val();
  const params = [];
  $('#paramRows .param-row').each(function(){
    const key = $(this).find('.param-key').val().trim();
    if (!key) return;
    params.push({
      key: key,
      label: $(this).find('.param-label').val(),
      unit: $(this).find('.param-unit').val(),
      type: $(this).find('.param-type').val(),
      default: parseFloat($(this).find('.param-default').val() || 0),
      scope: $(this).find('.param-scope').val(),
      is_currency: $(this).find('.param-currency').is(':checked') ? 1 : 0,
      currency: $(this).find('.param-currency-type').val(),
    });
  });

  const payload = {
    kode: $('#f_kode').val(),
    nama: $('#f_nama').val(),
    deskripsi: $('#f_deskripsi').val(),
    expression: $('#f_expression').val(),
    param_schema: params,
    is_active: $('#f_active').is(':checked') ? 1 : 0,
    _token: CSRF,
  };

  const url = id ? `{{ url('master/epda-formula') }}/${id}` : `{{ route('epda-formula.store') }}`;
  if (id) payload._method = 'PUT';

  $.post(url, payload)
    .done(() => location.reload())
    .fail((xhr) => alert(xhr.responseJSON?.message || 'Failed to save. Please check your input.'));
});

$(document).on('click', '.btn-delete', function(){
  const id = $(this).data('id');
  if (!confirm(`Delete template "${$(this).data('nama')}"?`)) return;
  $.ajax({ url: `{{ url('master/epda-formula') }}/${id}`, method: 'DELETE', data: { _token: CSRF } })
    .done(() => location.reload())
    .fail((xhr) => alert(xhr.responseJSON?.message || 'Failed to delete.'));
});

$('#modalFormula').on('hidden.bs.modal', resetFormModal);
</script>
@endpush
