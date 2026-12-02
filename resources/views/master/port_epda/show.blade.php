@extends('layouts.app')
@section('title', 'Tier: ' . $tier->nama_tier)

@push('styles')
<style>
.itemrow{border-bottom:1px solid #f1f5f9}
.itemhead{display:flex;align-items:center;justify-content:space-between;padding:12px 18px;background:#fafbff}
.itemname{font-weight:700;font-size:13.5px}
.badge-role{font-size:10.5px;padding:2px 9px;border-radius:999px;font-weight:600;background:#eef2ff;color:#4338ca;margin-left:8px}
.badge-formula{font-size:10.5px;padding:2px 9px;border-radius:999px;font-weight:600;background:#f1f5f9;color:#64748b;margin-left:6px}
.itemtotal{font-weight:700;font-size:13px}
.components{padding:4px 18px 12px 40px;display:flex;flex-direction:column;gap:6px}
.comprow{display:flex;align-items:center;gap:10px;font-size:12.5px;padding:4px 0}
.comprow .lbl{color:#475569;min-width:160px}
.arrow{color:#94a3b8}
.rowaction a,.rowaction button{color:#94a3b8;background:none;border:none;font-size:12px;cursor:pointer}
.addrow{padding:13px 18px;font-size:12.5px;color:#4f46e5;font-weight:600;cursor:pointer;border-top:1px dashed #e2e8f0}
.infobar{background:#eef2ff;border:1px solid #c7d2fe;color:#3730a3;font-size:12px;padding:10px 14px;border-radius:8px;margin-bottom:14px}
.param-input-row{display:flex;align-items:center;gap:8px;margin-bottom:8px}
.param-input-row label{min-width:140px;font-size:12.5px;color:#334155;font-weight:600;margin:0}
.step-label{font-size:11px;font-weight:700;text-transform:uppercase;color:#94a3b8;letter-spacing:.4px;margin:14px 0 6px}
</style>
@endpush

@section('content')
<div class="container-fluid">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <div class="small text-muted"><a href="{{ route('port-epda.index') }}">Port &amp; Tariff Master</a> &rsaquo; {{ $tier->port->name_port ?? '-' }}</div>
      <h5 class="mb-0 fw-bold">{{ $tier->nama_tier }}
        <span class="badge rounded-pill" style="background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe;font-size:.72rem">
          LOA {{ $tier->loa_min ?? 0 }}–{{ $tier->loa_max ?? '∞' }} m
        </span>
      </h5>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('port-epda.edit', $tier->id_port_tier) }}" class="btn btn-sm btn-outline-warning"><i class="fas fa-edit me-1"></i>Edit Tier</a>
      <a href="{{ route('port-epda.index') }}" class="btn btn-sm btn-light"><i class="fas fa-arrow-left me-1"></i>Back</a>
    </div>
  </div>

  <div class="infobar">
    <i class="fas fa-circle-info me-1"></i>
    The item role (main/component), parent, formula template, and parameters you set below <b>apply only to this Tier</b>.
    The same item can have a different role &amp; formula in other Tiers/Ports.
  </div>

  <div class="row g-3">
    <div class="col-lg-8">
      <div class="card shadow-sm" style="border:none;border-radius:10px;overflow:hidden">
        <div class="card-body p-0">
          @forelse($mainItems as $item)
          <div class="itemrow">
            <div class="itemhead">
              <div class="itemname">
                {{ $item->nama_item }}
                <span class="badge-role">Main Item</span>
                @if($item->components->count())<span class="badge-formula">{{ $item->components->count() }} component(s)</span>@endif
                @if($item->formulaTemplate)<span class="badge-formula">{{ $item->formulaTemplate->nama }}</span>@endif
                @if($item->is_ppn)<span class="badge bg-warning text-dark" style="font-size:10.5px">VAT</span>@endif
              </div>
              <div class="d-flex align-items-center gap-2">
                <button class="btn btn-sm btn-outline-primary btn-add-component" data-parent="{{ $item->id_port_tier_item }}" data-parentname="{{ $item->nama_item }}" title="Add Component"><i class="fas fa-plus"></i> Component</button>
                <button class="btn btn-sm btn-outline-warning btn-edit-item" data-id="{{ $item->id_port_tier_item }}" title="Edit"><i class="fas fa-edit"></i></button>
                <button class="btn btn-sm btn-outline-danger btn-delete-item" data-id="{{ $item->id_port_tier_item }}" data-nama="{{ $item->nama_item }}" title="Delete"><i class="fas fa-trash"></i></button>
              </div>
            </div>
            @if($item->components->count())
            <div class="components">
              @foreach($item->components as $child)
              <div class="comprow">
                <div class="lbl"><span class="arrow">&#8627;</span> {{ $child->nama_item }}</div>
                <span class="badge-formula">{{ $child->formulaTemplate->nama ?? '-' }}</span>
                <span class="text-muted small">{{ collect($child->params ?? [])->map(fn($v,$k)=>"$k=$v")->implode(', ') }}</span>
                <span class="rowaction ms-auto">
                  <button class="btn btn-sm btn-link btn-edit-item" data-id="{{ $child->id_port_tier_item }}"><i class="fas fa-edit"></i></button>
                  <button class="btn btn-sm btn-link text-danger btn-delete-item" data-id="{{ $child->id_port_tier_item }}" data-nama="{{ $child->nama_item }}"><i class="fas fa-trash"></i></button>
                </span>
              </div>
              @endforeach
            </div>
            @endif
          </div>
          @empty
          <div class="text-center text-muted py-5">
            <i class="fas fa-inbox fa-2x mb-2 d-block opacity-25"></i>
            No items in this Tier yet. Click "Add Item to This Tier" below.
          </div>
          @endforelse
          <div class="addrow" data-bs-toggle="modal" data-bs-target="#modalItem" onclick="openAddItem()">
            <i class="fas fa-plus me-1"></i>Add Item to This Tier
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card shadow-sm" style="border:none;border-radius:10px">
        <div class="card-header bg-white fw-bold"><i class="fas fa-circle-info me-1 text-primary"></i>Tier Summary</div>
        <div class="card-body small">
          <div class="d-flex justify-content-between mb-2"><span class="text-muted">Port</span><span class="fw-semibold">{{ $tier->port->name_port ?? '-' }}</span></div>
          <div class="d-flex justify-content-between mb-2"><span class="text-muted">LOA</span><span>{{ $tier->loa_min ?? 0 }} – {{ $tier->loa_max ?? '∞' }} m</span></div>
          <div class="d-flex justify-content-between mb-2"><span class="text-muted">GRT</span><span>{{ $tier->grt_min ?? '-' }} – {{ $tier->grt_max ?? '-' }}</span></div>
          <div class="d-flex justify-content-between mb-2"><span class="text-muted">Main Item Count</span><span>{{ $mainItems->count() }}</span></div>
          <div class="d-flex justify-content-between"><span class="text-muted">Status</span>
            @if($tier->is_active)<span class="badge bg-success">Active</span>@else<span class="badge bg-secondary">Off</span>@endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- ============ MODAL: Tambah / Edit Item ============ --}}
<div class="modal fade" id="modalItem" tabindex="-1">
  <div class="modal-dialog modal-lg"><div class="modal-content">
    <form id="formItem">
      <input type="hidden" id="it_id" value="">
      <div class="modal-header">
        <h5 class="modal-title" id="modalItemTitle">Add Item to This Tier</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">

        <div class="step-label">1. Select Item</div>
        <select id="it_invoice" class="form-select" style="width:100%" required></select>

        <div class="step-label">2. Role in This Tier</div>
        <div class="btn-group w-100" role="group">
          <input type="radio" class="btn-check" name="it_role" id="role_utama" value="utama" checked>
          <label class="btn btn-outline-primary" for="role_utama">Main Item</label>
          <input type="radio" class="btn-check" name="it_role" id="role_komponen" value="komponen">
          <label class="btn btn-outline-primary" for="role_komponen">Component of Another Item</label>
        </div>

        <div id="parentWrap" class="mt-2" style="display:none">
          <label class="form-label small">Parent (main item in this tier)</label>
          <select id="it_parent" class="form-select">
            @foreach($mainItems as $m)
              <option value="{{ $m->id_port_tier_item }}">{{ $m->nama_item }}</option>
            @endforeach
          </select>
        </div>

        <div class="row g-2 mt-1">
          <div class="col-md-6">
            <label class="form-label small">Unit</label>
            <select id="it_satuan" class="form-select form-select-sm">
              <option value="IDR">IDR</option><option value="USD">USD</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label small">Order</label>
            <input type="number" id="it_urutan" class="form-control form-control-sm" value="0">
          </div>
        </div>
        <div class="form-text">Display category automatically follows this item's original category in the Invoice master — no need to fill in manually.</div>

        <div class="form-check mt-2">
          <input type="checkbox" class="form-check-input" id="it_ppn">
          <label class="form-check-label small" for="it_ppn">Mark as a VAT row (calculated from the running subtotal)</label>
        </div>

        <div class="step-label">3. Formula Template</div>
        <select id="it_template" class="form-select" required>
          <option value="">— select a template —</option>
          @foreach($formulaTemplates as $ft)
            <option value="{{ $ft->id_formula_template }}">{{ $ft->nama }}</option>
          @endforeach
        </select>
        <div class="form-text" id="templateHint"></div>

        <div class="step-label">4. Parameters</div>
        <div id="paramInputs"><div class="text-muted small">Select a formula template first.</div></div>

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
const TIER_ID = '{{ $tier->id_port_tier }}';
const CSRF = '{{ csrf_token() }}';
const TEMPLATES = @json($formulaTemplates->keyBy('id_formula_template'));

// Tarif Dasar item yang sedang dipilih di dropdown "Pilih Item" (dari master
// Invoice) — dipakai sebagai default untuk parameter rumus berkey
// "tarif_dasar", supaya tidak perlu isi manual tiap kali item ini dipasang
// ke Tier manapun (tetap bisa ditimpa manual kalau perlu).
let selectedInvoiceTarifDasar = null;

function renderParamInputs(templateId, values) {
  values = values || {};
  const tpl = TEMPLATES[templateId];
  const wrap = $('#paramInputs').empty();
  if (!tpl) { wrap.html('<div class="text-muted small">Select a formula template first.</div>'); return; }
  $('#templateHint').text(tpl.expression);

  const allParams = tpl.param_schema || [];
  const tierParams = allParams.filter(p => (p.scope || 'tier') !== 'transaksi');
  const txParams = allParams.filter(p => (p.scope || 'tier') === 'transaksi');

  tierParams.forEach(p => {
    let val = values[p.key];
    if (val === undefined || val === null) {
      val = (p.key === 'tarif_dasar' && selectedInvoiceTarifDasar !== null)
        ? selectedInvoiceTarifDasar
        : (p.default ?? 0);
    }
    wrap.append(`
      <div class="param-input-row">
        <label>${p.label || p.key}${p.unit ? ' ('+p.unit+')' : ''}</label>
        <input type="number" step="any" class="form-control form-control-sm param-field" data-key="${p.key}" value="${val}">
      </div>
    `);
  });

  if (txParams.length) {
    wrap.append(`
      <div class="text-muted small mt-1 mb-1">
        <i class="fas fa-circle-info me-1"></i>The following variables <b>are not filled in here</b> — they are automatically requested when the user creates an EPDA:
        ${txParams.map(p => `<span class="badge bg-info-subtle text-info-emphasis border border-info me-1">${p.label || p.key}</span>`).join('')}
      </div>
    `);
  }

  if (!allParams.length) {
    wrap.append('<div class="text-muted small">This template does not need any additional parameters.</div>');
  }
}

$('#it_template').on('change', function(){ renderParamInputs($(this).val(), {}); });

$('input[name=it_role]').on('change', function(){
  $('#parentWrap').toggle($('#role_komponen').is(':checked'));
});

function initInvoiceSelect(selectedId, selectedText, selectedTarifDasar) {
  selectedInvoiceTarifDasar = (selectedTarifDasar !== undefined && selectedTarifDasar !== null) ? selectedTarifDasar : null;
  $('#it_invoice').select2({
    dropdownParent: $('#modalItem'),
    ajax: {
      url: '{{ route("port-epda.invoice-options") }}',
      dataType: 'json',
      delay: 250,
      data: params => ({ q: params.term }),
    },
    placeholder: 'Search item...',
  });
  if (selectedId) {
    const opt = new Option(selectedText, selectedId, true, true);
    $('#it_invoice').append(opt).trigger('change');
  }
}

$(document).on('select2:select', '#it_invoice', function (e) {
  const d = e.params.data;
  selectedInvoiceTarifDasar = (d.tarif_dasar !== undefined && d.tarif_dasar !== null) ? d.tarif_dasar : null;
  // Kalau template rumus sudah dipilih & ada parameter "tarif_dasar", render
  // ulang supaya nilai defaultnya ikut ter-update sesuai item baru ini.
  // TIDAK berlaku saat mode Edit (sudah ada #it_id) — supaya nilai yang
  // sudah tersimpan sebelumnya tidak ketiban default baru begitu saja.
  const tplId = $('#it_template').val();
  if (tplId && !$('#it_id').val()) renderParamInputs(tplId, {});
});

function resetItemForm() {
  $('#it_id').val('');
  $('#modalItemTitle').text('Add Item to This Tier');
  $('#role_utama').prop('checked', true);
  $('#parentWrap').hide();
  $('#it_parent').val($('#it_parent option:first').val());
  $('#it_satuan').val('IDR');
  $('#it_urutan').val(0);
  $('#it_ppn').prop('checked', false);
  $('#it_template').val('');
  renderParamInputs(null, {});
  if ($('#it_invoice').hasClass('select2-hidden-accessible')) $('#it_invoice').select2('destroy');
  $('#it_invoice').empty();
  initInvoiceSelect();
}

function openAddItem() { resetItemForm(); }

$(document).on('click', '.btn-add-component', function(){
  resetItemForm();
  $('#role_komponen').prop('checked', true).trigger('change');
  $('#it_parent').val($(this).data('parent'));
  $('#modalItemTitle').text('Add Component for "' + $(this).data('parentname') + '"');
  new bootstrap.Modal('#modalItem').show();
});

$(document).on('click', '.btn-edit-item', function(){
  const id = $(this).data('id');
  $.get(`{{ url('master/port-epda') }}/${TIER_ID}/items/${id}`).done(res => {
    const d = res.data;
    resetItemForm();
    $('#it_id').val(d.id_port_tier_item);
    $('#modalItemTitle').text('Edit Item');
    if (d.role === 'komponen') { $('#role_komponen').prop('checked', true).trigger('change'); $('#it_parent').val(d.id_parent_port_tier_item); }
    else { $('#role_utama').prop('checked', true).trigger('change'); }
    $('#it_satuan').val(d.satuan);
    $('#it_urutan').val(d.urutan);
    $('#it_ppn').prop('checked', !!d.is_ppn);
    $('#it_template').val(d.id_formula_template);
    renderParamInputs(d.id_formula_template, d.params || {});
    initInvoiceSelect(d.id_md_invoice, d.invoice ? (d.invoice.invoice_typ + ' — ' + d.invoice.invoice_ctg) : d.id_md_invoice, d.invoice ? d.invoice.tarif_dasar : null);
    new bootstrap.Modal('#modalItem').show();
  }).fail(() => alert('Failed to load item data.'));
});

$(document).on('click', '.btn-delete-item', function(){
  const id = $(this).data('id');
  if (!confirm(`Delete item "${$(this).data('nama')}"?`)) return;
  $.ajax({ url: `{{ url('master/port-epda') }}/${TIER_ID}/items/${id}`, method: 'DELETE', data: { _token: CSRF } })
    .done(() => location.reload())
    .fail(xhr => alert(xhr.responseJSON?.message || 'Failed to delete.'));
});

$('#formItem').on('submit', function(e){
  e.preventDefault();
  const id = $('#it_id').val();
  const params = {};
  $('.param-field').each(function(){ params[$(this).data('key')] = parseFloat($(this).val() || 0); });

  const payload = {
    id_md_invoice: $('#it_invoice').val(),
    role: $('input[name=it_role]:checked').val(),
    id_parent_port_tier_item: $('#role_komponen').is(':checked') ? $('#it_parent').val() : '',
    id_formula_template: $('#it_template').val(),
    params: params,
    satuan: $('#it_satuan').val(),
    urutan: $('#it_urutan').val(),
    is_ppn: $('#it_ppn').is(':checked') ? 1 : 0,
    _token: CSRF,
  };

  if (!payload.id_md_invoice) { alert('Please select an item first.'); return; }
  if (!payload.id_formula_template) { alert('Please select a formula template first.'); return; }

  const url = id
    ? `{{ url('master/port-epda') }}/${TIER_ID}/items/${id}`
    : `{{ url('master/port-epda') }}/${TIER_ID}/items`;
  if (id) payload._method = 'PUT';

  $.post(url, payload)
    .done(() => location.reload())
    .fail(xhr => alert(xhr.responseJSON?.message || 'Failed to save item.'));
});

$('#modalItem').on('hidden.bs.modal', resetItemForm);
$(document).ready(() => initInvoiceSelect());
</script>
@endpush
