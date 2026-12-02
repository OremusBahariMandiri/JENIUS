@extends('layouts.app')
@section('title', 'Create EPDA')

@push('styles')
<style>
.tier-badge{background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe;border-radius:8px;padding:6px 12px;font-size:12.5px;display:inline-flex;align-items:center;gap:8px}
.cat-head{background:#f8fafc;font-weight:700;font-size:12px;text-transform:uppercase;color:#64748b;letter-spacing:.4px;padding:8px 18px;display:flex;align-items:center;justify-content:space-between}
.cat-head .btn-add-to-cat{font-size:10px;padding:1px 8px;text-transform:none;letter-spacing:0;font-weight:600}
.item-remove{flex:0 0 auto;margin-left:4px}
.item-remove .btn{width:28px;height:28px;padding:0;display:inline-flex;align-items:center;justify-content:center;border-radius:8px}
.epda-item-row{border-bottom:1px solid #f1f5f9;padding:12px 18px;display:flex;align-items:center;flex-wrap:wrap;gap:10px;text-align:left}
.epda-item-row.is-child{background:#fafbff}
.item-name{flex:0 0 220px;width:220px;font-weight:400;font-size:13.5px;text-align:left;display:flex;align-items:center;gap:8px}
.epda-item-row.is-child .item-name{padding-left:22px}
/* Blok 1 item induk + komponen2-nya — ini satuan yang bisa digeser */
.item-block{transition:background-color .15s}
.item-block.sortable-ghost{background:#eef2ff;opacity:.6}
.item-block.sortable-drag .epda-item-row{box-shadow:0 6px 16px rgba(15,23,42,.12)}
.drag-handle{flex:0 0 auto;cursor:grab;color:#cbd5e1;font-size:13px;touch-action:none}
.drag-handle:hover{color:#64748b}
.drag-handle:active{cursor:grabbing}
.item-name .arrow{color:#94a3b8;margin-right:4px}
.item-params{flex:1;display:flex;flex-wrap:wrap;align-items:flex-end;gap:10px;min-width:220px}
.param-chip{display:flex;flex-direction:column;gap:2px;width:160px;flex:0 0 160px}
.param-chip label{font-size:10px;color:#94a3b8;text-transform:uppercase;letter-spacing:.3px;margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.param-chip input{width:100%;font-size:12.5px;padding:.25rem .5rem;text-align:right;height:30px}
.param-chip.is-readonly input{background:#f1f5f9;color:#64748b;font-weight:600}
/* Badge mata uang (IDR/USD) ditaruh MENYATU di dalam kotak input yang sama
   (bukan kotak terpisah seperti Bootstrap input-group), supaya semua
   inputan — biasa, readonly, maupun nominal — persis sama ukurannya. */
.param-chip .currency-input-wrap{position:relative;width:100%}
.param-chip .currency-input-wrap input{padding-left:38px}
.param-chip .currency-input-wrap .curr-prefix{position:absolute;left:1px;top:1px;bottom:1px;display:flex;align-items:center;padding:0 6px;font-size:10.5px;font-weight:700;color:#4338ca;background:#eef2ff;border-radius:.375rem 0 0 .375rem;pointer-events:none}
.item-value{margin-left:auto;display:flex;align-items:center;gap:8px}
.item-value input{width:150px;text-align:right;font-weight:700;font-size:13.5px}
.item-value input.val-override{border-color:#f59e0b !important;background:#fffbeb}
.row-ppn{background:#fffbeb}
.grand-total{font-size:24px;font-weight:800;color:#0f172a}
#varInputs{display:grid;grid-template-columns:repeat(auto-fill, minmax(190px, 1fr));gap:10px}
.var-field-group{border:1px solid #e2e8f0;border-radius:8px;padding:8px 10px;background:#f8fafc;display:flex;flex-direction:column;gap:4px}
.var-field-group label{font-size:11px;color:#475569;font-weight:600;margin:0;line-height:1.3;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.var-field-group input{width:100%}
/* Satuan (Hari/Jam/Movement/dst) ditaruh MENYATU di sisi kanan kotak input
   — gaya yang sama seperti badge IDR/USD di chip parameter item, supaya
   tampilannya konsisten dengan rumus item terkait. */
.var-field-group .unit-input-wrap{position:relative;width:100%}
.var-field-group .unit-input-wrap input{padding-right:46px}
.var-field-group .unit-input-wrap .unit-suffix{position:absolute;right:1px;top:1px;bottom:1px;display:flex;align-items:center;padding:0 8px;font-size:10.5px;font-weight:700;color:#475569;background:#eef2f7;border-radius:0 .375rem .375rem 0;pointer-events:none;max-width:70px;overflow:hidden;text-overflow:ellipsis}
</style>
@endpush

@section('content')
<div class="container-fluid">

  @if($errors->any())
  <div class="alert alert-danger alert-dismissible fade show">
    @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
    <button class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  @endif

  {{-- ===================== CARD INFO (ATAS) ===================== --}}
  <div class="card shadow-sm mb-3" style="border:none;border-radius:10px">
    <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
      <span><i class="fas fa-ship me-1 text-primary"></i>EPDA Information</span>
      <div id="tierInfo" style="display:none">
        <span class="tier-badge"><i class="fas fa-layer-group"></i> <span id="tierName"></span></span>
      </div>
    </div>
    <div class="card-body">
      <div class="row g-3 align-items-end">
        <div class="col-md-2">
          <label class="form-label small">EPDA Date <span class="text-danger">*</span></label>
          <input type="date" id="f_tgl" class="form-control" value="{{ date('Y-m-d') }}" required>
        </div>
        <div class="col-md-3">
          <label class="form-label small">Vessel <span class="text-danger">*</span></label>
          <select id="f_vessel" class="form-select select2" style="width:100%" required>
            <option></option>
            @foreach($vessels as $v)
              <option value="{{ $v->id_md_vessel }}" data-loa="{{ $v->loa }}" data-grt="{{ $v->gt }}" data-hp="{{ $v->hp }}">{{ $v->vessel_name }} (LOA {{ $v->loa }}, GRT {{ $v->gt }})</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label small">Port <span class="text-danger">*</span></label>
          <select id="f_port" class="form-select select2" style="width:100%" required>
            <option></option>
            @foreach($ports as $p)<option value="{{ $p->id_md_port }}">{{ $p->name_port }}</option>@endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label small">Notes</label>
          <input type="text" id="f_note" class="form-control">
        </div>
      </div>

      <div id="calcSpinner" class="small text-muted mt-2" style="display:none"><i class="fas fa-spinner fa-spin me-1"></i>Calculating estimate...</div>
      <div id="noTierWarn" class="alert alert-warning mt-3 small mb-0" style="display:none"></div>

      <div id="varInputsWrap" class="mt-3" style="display:none">
        <div class="small fw-semibold text-muted mb-2"><i class="fas fa-sliders-h me-1"></i>Activity Variables (fill in to match actual conditions — may differ per item even with the same name)</div>
        <div id="varInputs"></div>
      </div>
    </div>
  </div>

  {{-- ===================== HASIL PERHITUNGAN (BAWAH) ===================== --}}
  <div class="card shadow-sm" style="border:none;border-radius:10px;overflow:hidden">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
      <span class="fw-bold"><i class="fas fa-receipt me-1 text-success"></i>EPDA Breakdown</span>
      <div class="d-flex gap-2">
        <button id="btnAddItemGlobal" class="btn btn-outline-primary btn-sm" disabled><i class="fas fa-plus me-1"></i>Add Item</button>
        <button id="btnSave" class="btn btn-success btn-sm" disabled><i class="fas fa-save me-1"></i>Save EPDA</button>
      </div>
    </div>
    <div class="card-body p-0">
      <div id="breakdownWrap" class="p-5 text-center text-muted">
        <i class="fas fa-ship fa-2x mb-2 d-block opacity-25"></i>
        Select a vessel &amp; port — the estimate will be calculated automatically.
      </div>
    </div>
  </div>
</div>

{{-- ===================== MODAL: TAMBAH ITEM BARU (khusus EPDA ini) ===================== --}}
<div class="modal fade" id="modalAddItem" tabindex="-1">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title"><i class="fas fa-plus-circle me-1 text-primary"></i>Add New Item</h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>
    <div class="modal-body">
      <div class="form-text mb-3">
        This item is <b>only added to the EPDA currently being created</b> — it does not change the Tier/Port Master.
      </div>
      <div class="mb-2">
        <label class="form-label small">Select Item <span class="text-danger">*</span></label>
        <select id="ai_invoice" class="form-select form-select-sm" style="width:100%" required></select>
        <div class="form-text">Category automatically follows this item's original category in the Invoice master — same as in the Tier wizard.</div>
      </div>
      <div class="mb-2">
        <label class="form-label small">Formula Template <span class="text-danger">*</span></label>
        <select id="ai_template" class="form-select form-select-sm" required>
          <option value="">— select a formula template —</option>
        </select>
        <div class="form-text" id="ai_template_expr"></div>
      </div>
      <div class="row g-2">
        <div class="col-6">
          <label class="form-label small">Unit</label>
          <select id="ai_satuan" class="form-select form-select-sm">
            <option value="IDR">IDR</option>
            <option value="USD">USD</option>
          </select>
        </div>
        <div class="col-6 d-flex align-items-end">
          <div class="form-check mb-1">
            <input type="checkbox" class="form-check-input" id="ai_ppn">
            <label class="form-check-label small" for="ai_ppn">VAT Item (counted as tax, not subtotal)</label>
          </div>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
      <button type="button" id="btnConfirmAddItem" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Add</button>
    </div>
  </div></div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<script>
const CSRF = '{{ csrf_token() }}';
let CURRENT = null; // { tier, groups:[{label,items:[{..., params:{}, param_schema:[], components:[...]}]}], subtotal, vat_total, grand_total, input }

// ───────────────────────── Mini formula evaluator (mirror FormulaEngine.php) ─────────────────────────
function evalExpr(expression, vars) {
  let sub = expression.replace(/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/g, (m, name) => {
    const v = vars[name];
    const n = (typeof v === 'number' && !isNaN(v)) ? v : (parseFloat(v) || 0);
    return '(' + n + ')';
  });
  if (!/^[0-9+\-*/().\s]+$/.test(sub)) return 0;
  try {
    // eslint-disable-next-line no-new-func
    const result = Function('"use strict"; return (' + sub + ');')();
    return (typeof result === 'number' && isFinite(result)) ? result : 0;
  } catch (e) { return 0; }
}
function r2(n) { return Math.round((n + Number.EPSILON) * 100) / 100; }
function fmt(n) { return Number(n || 0).toLocaleString('id-ID', { maximumFractionDigits: 2 }); }

// ───────────────────────── Kapal / Pelabuhan → deteksi Tier + load otomatis ─────────────────────────
// Begitu kapal & pelabuhan dua-duanya sudah terpilih, Tier & estimasi
// langsung dihitung otomatis — tidak perlu klik tombol apa pun lagi.
// Setelah itu, semua perubahan di "Variabel Kegiatan" / chip parameter
// item sudah realtime di sisi klien (lihat recomputeAll()).
$('#f_vessel, #f_port').on('change', function () {
  $('#tierInfo').hide(); $('#noTierWarn').hide();
  $('#varInputsWrap').hide(); $('#varInputs').empty();
  $('#breakdownWrap').html('<div class="p-5 text-center text-muted">Select a vessel &amp; port — the estimate will be calculated automatically.</div>');
  $('#btnSave').prop('disabled', true);
  $('#btnAddItemGlobal').prop('disabled', true);
  CURRENT = null;

  const vesselId = $('#f_vessel').val();
  const portId = $('#f_port').val();
  if (!vesselId || !portId) return;

  $('#calcSpinner').show();
  $.post('{{ route("epda.variables") }}', { id_md_vessel: vesselId, id_md_port: portId, _token: CSRF })
    .done(res => {
      $('#tierInfo').show();
      $('#tierName').text(res.tier.nama);
      renderVarInputs(res.variables || []);
      doCalculate();
    })
    .fail(xhr => {
      const msg = xhr.responseJSON?.message || 'No matching tariff tier found for this combination.';
      $('#noTierWarn').text(msg).show();
      $('#calcSpinner').hide();
    });
});

// Sama seperti chip parameter di tiap baris item: variabel "persen"/
// "presentase" selalu ditaruh paling belakang sendiri; variabel lain tetap
// di depan sesuai urutan aslinya. Kalau tidak ada yang persen, urutan tidak
// berubah sama sekali.
function sortVarsPercentLast(vars) {
  const normal = [], percent = [];
  vars.forEach(v => {
    const isPercent = /persen|presentase|%/i.test((v.label || '') + ' ' + (v.key || '') + ' ' + (v.unit || ''));
    (isPercent ? percent : normal).push(v);
  });
  return normal.concat(percent);
}

function renderVarInputs(vars) {
  const wrap = $('#varInputs').empty();
  if (!vars.length) { $('#varInputsWrap').hide(); return; }
  $('#varInputsWrap').show();
  vars = sortVarsPercentLast(vars);
  vars.forEach(v => {
    wrap.append(`
      <div class="var-field-group">
        <label>${v.label}</label>
        <div class="unit-input-wrap">
          <input type="number" step="any" class="form-control form-control-sm var-field" data-key="${v.key}" value="${v.default ?? 0}">
          ${v.unit ? `<span class="unit-suffix">${v.unit}</span>` : ''}
        </div>
      </div>
    `);
  });
}

// ───────────────────────── Hitung Estimasi (panggil server sekali di awal) ─────────────────────────
function doCalculate() {
  const variabelInput = {};
  $('.var-field').each(function () { variabelInput[$(this).data('key')] = parseFloat($(this).val() || 0); });

  const payload = {
    id_md_vessel: $('#f_vessel').val(),
    id_md_port: $('#f_port').val(),
    variabel_input: variabelInput,
    _token: CSRF,
  };

  $('#calcSpinner').show();
  $.post('{{ route("epda.calculate") }}', payload)
    .done(res => {
      $('#noTierWarn').hide();
      CURRENT = res.data;
      // tandai semua baris belum di-override manual
      CURRENT.groups.forEach(g => g.items.forEach(it => {
        it.is_manual_override = false;
        (it.components || []).forEach(c => c.is_manual_override = false);
      }));
      renderBreakdown();
      $('#btnSave').prop('disabled', false);
      $('#btnAddItemGlobal').prop('disabled', false);
    })
    .fail(xhr => {
      const msg = xhr.responseJSON?.message || 'No matching tariff tier found for this combination.';
      $('#noTierWarn').text(msg).show();
      $('#breakdownWrap').addClass('p-5 text-center text-muted').html('No estimate available for this combination.');
      $('#btnSave').prop('disabled', true);
      $('#btnAddItemGlobal').prop('disabled', true);
    })
    .always(() => $('#calcSpinner').hide());
}

// ───────────────────────── Render tabel hasil (editable) ─────────────────────────
function fmtRupiah(n) { return Math.round(n || 0).toLocaleString('id-ID'); }

function paramChipHtml(gi, ii, ci, p, satuan) {
  const ciAttr = (ci === null || ci === undefined) ? '' : ci;
  if (p.readonly) {
    return `
      <div class="param-chip is-readonly">
        <label>${p.label}</label>
        <input type="text" class="form-control form-control-sm" value="${p.value}" disabled readonly>
      </div>
    `;
  }
  if (p.is_currency) {
    const curr = p.currency || satuan || 'IDR';
    return `
      <div class="param-chip is-currency">
        <label>${p.label}</label>
        <div class="currency-input-wrap">
          <span class="curr-prefix">${curr}</span>
          <input type="text" inputmode="decimal" class="form-control form-control-sm param-edit param-edit-currency"
            data-gi="${gi}" data-ii="${ii}" data-ci="${ciAttr}" data-key="${p.key}" value="${fmtRupiah(p.value)}">
        </div>
      </div>
    `;
  }
  return `
    <div class="param-chip">
      <label>${p.label}${p.unit ? ' (' + p.unit + ')' : ''}</label>
      <input type="number" step="any" class="form-control form-control-sm param-edit"
        data-gi="${gi}" data-ii="${ii}" data-ci="${ciAttr}" data-key="${p.key}" value="${p.value}">
    </div>
  `;
}

function itemRowHtml(row, gi, ii, isChild, ci) {
  // Hanya item induk yang punya handle geser — komponen ikut pindah
  // otomatis bersama induknya (lihat renderBreakdown: dibungkus 1 .item-block).
  const handleHtml = isChild ? '' : '<span class="drag-handle" title="Drag to reorder"><i class="fas fa-grip-vertical"></i></span>';
  const nameHtml = isChild ? `<span class="arrow">&#8627;</span>${row.nama_item}` : row.nama_item;
  const ppnBadge = row.is_ppn ? '<span class="badge bg-warning text-dark ms-1">PPN</span>' : '';
  const ciAttr = (ci === null || ci === undefined) ? '' : ci;
  let html = `<div class="epda-item-row ${isChild ? 'is-child' : ''} ${row.is_ppn ? 'row-ppn' : ''}">
    <div class="item-name">${handleHtml}${nameHtml} ${ppnBadge}</div>
    <div class="item-params">
      ${(row.param_schema || []).map(p => paramChipHtml(gi, ii, isChild ? ci : null, p, row.satuan)).join('')}
    </div>
    <div class="item-value">
      <div class="input-group input-group-sm" style="width:170px">
        <span class="input-group-text">${row.satuan || 'IDR'}</span>
        <input type="number" step="any" class="form-control form-control-sm nilai-field"
          data-gi="${gi}" data-ii="${ii}" data-ci="${ciAttr}" value="${row.nilai}">
      </div>
    </div>
    <div class="item-remove">
      <button type="button" class="btn btn-sm btn-outline-light border text-danger btn-remove-item" title="${isChild ? 'Delete this component' : 'Delete this item'}"
        data-gi="${gi}" data-ii="${ii}" data-ci="${ciAttr}"><i class="fas fa-trash-alt"></i></button>
    </div>
  </div>`;
  return html;
}

function renderBreakdown() {
  let html = '';
  CURRENT.groups.forEach((g, gi) => {
    html += `<div class="cat-head"><span>${g.label}</span>
      <button type="button" class="btn btn-outline-primary btn-add-to-cat" data-kategori="${g.label}"><i class="fas fa-plus"></i> Item</button>
    </div>`;
    html += `<div class="cat-items" data-gi="${gi}">`;
    g.items.forEach((row, ii) => {
      // 1 item induk + semua komponennya dibungkus 1 blok, supaya saat
      // induknya digeser (drag), komponen2-nya ikut pindah bersamaan.
      html += `<div class="item-block" data-ii="${ii}">`;
      html += itemRowHtml(row, gi, ii, false, null);
      (row.components || []).forEach((child, ci) => {
        html += itemRowHtml(child, gi, ii, true, ci);
      });
      html += `</div>`;
    });
    html += `</div>`;
  });
  html += `<div class="d-flex justify-content-between align-items-center p-3 border-top bg-light">
    <div class="small text-muted" id="subtotalLine">Subtotal: <b>${fmt(CURRENT.subtotal)}</b> &nbsp;|&nbsp; VAT: <b>${fmt(CURRENT.vat_total)}</b></div>
    <div class="grand-total">Rp ${fmt(CURRENT.grand_total)}</div>
  </div>`;
  $('#breakdownWrap').removeClass('p-5 text-center text-muted').html(html);
  initDragReorder();
}

// Drag & drop untuk ubah urutan item (khusus item induk — komponennya ikut
// pindah karena satu .item-block). Reorder hanya di dalam kategori yang
// sama (pindah kategori lewat hapus + tambah item baru).
function initDragReorder() {
  if (typeof Sortable === 'undefined') return;
  $('#breakdownWrap .cat-items').each(function () {
    const gi = +$(this).data('gi');
    Sortable.create(this, {
      handle: '.drag-handle',
      animation: 150,
      ghostClass: 'sortable-ghost',
      dragClass: 'sortable-drag',
      onEnd: function () {
        const group = CURRENT.groups[gi];
        const newItems = [];
        $(this.el).children('.item-block').each(function () {
          newItems.push(group.items[+$(this).data('ii')]);
        });
        group.items = newItems;
        renderBreakdown(); // render ulang supaya data-gi/ii & handler ikut benar
      },
    });
  });
}

function findRow(gi, ii, ci) {
  const item = CURRENT.groups[gi].items[ii];
  if (ci === '' || ci === undefined || ci === null || isNaN(ci)) return item;
  return item.components[ci];
}

// Cari baris (item utama ATAU komponen) berdasarkan id_port_tier_item-nya —
// dipakai supaya input "Variabel Kegiatan" di atas tahu baris mana yang
// harus di-update (1 id_port_tier_item = 1 baris spesifik, lihat composite
// key di PortEpdaTemplate::requiredTransactionVariables()).
function findRowByTierItemId(idPortTierItem) {
  for (let gi = 0; gi < CURRENT.groups.length; gi++) {
    const items = CURRENT.groups[gi].items;
    for (let ii = 0; ii < items.length; ii++) {
      if (items[ii].id_port_tier_item === idPortTierItem) {
        return { gi, ii, ci: null, row: items[ii] };
      }
      const comps = items[ii].components || [];
      for (let ci = 0; ci < comps.length; ci++) {
        if (comps[ci].id_port_tier_item === idPortTierItem) {
          return { gi, ii, ci, row: comps[ci] };
        }
      }
    }
  }
  return null;
}

// ───────────────────────── Variabel Kegiatan (atas) → realtime ke item terkait ─────────────────────────
// Begitu kapal & pelabuhan dipilih, kotak "Variabel Kegiatan" di atas sudah
// berisi angka (jumlah hari, jam, movement, dst) untuk item-item yang
// butuh. Dulu ini cuma kepakai saat klik "Hitung" (butuh round-trip ke
// server & bisa menghapus perubahan manual seperti item yang sudah
// ditambah/dihapus). Sekarang diubah jadi update langsung di data klien +
// recompute instan, persis seperti mengedit chip parameter di tiap baris.
$(document).on('input', '.var-field', function () {
  if (!CURRENT) return;
  const compositeKey = $(this).data('key') || '';
  const sep = compositeKey.indexOf('__');
  if (sep < 0) return;

  const idPortTierItem = compositeKey.slice(0, sep);
  const paramKey = compositeKey.slice(sep + 2);
  const val = parseFloat($(this).val() || 0);

  const found = findRowByTierItemId(idPortTierItem);
  if (!found) return;
  const { gi, ii, ci, row } = found;

  row.params[paramKey] = val;
  row.is_manual_override = false; // variabel diubah → ikuti rumus lagi
  const schemaEntry = (row.param_schema || []).find(p => p.key === paramKey);
  if (schemaEntry) schemaEntry.value = val;
  if (!CURRENT.input) CURRENT.input = {};
  CURRENT.input[compositeKey] = val; // snapshot yang ikut tersimpan ke EPDA

  // Sinkronkan juga tampilan chip parameter di baris item itu (kalau ada
  // & sedang tidak difokus), supaya 2 input yang mewakili nilai sama
  // (kotak atas & chip di baris item) selalu kompak.
  const ciAttr = (ci === null || ci === undefined) ? '' : ci;
  const chipEl = $(`.param-edit[data-gi="${gi}"][data-ii="${ii}"][data-ci="${ciAttr}"][data-key="${paramKey}"]`);
  if (chipEl.length && !chipEl.is(':focus')) {
    chipEl.val(chipEl.hasClass('param-edit-currency') ? fmtRupiah(val) : val);
  }

  recomputeAll();
});

// ───────────────────────── Edit parameter → recompute semua (urutan dijaga utk {subtotal} PPN) ─────────────────────────
$(document).on('input', '.param-edit', function () {
  const gi = +$(this).data('gi'), ii = +$(this).data('ii');
  const ciRaw = $(this).data('ci');
  const ci = (ciRaw === '' || ciRaw === undefined) ? null : +ciRaw;
  const key = $(this).data('key');
  const rawStr = $(this).hasClass('param-edit-currency')
    ? ($(this).val() || '0').toString().replace(/\./g, '').replace(/,/g, '.')
    : ($(this).val() || '0');
  const val = parseFloat(rawStr) || 0;

  const row = findRow(gi, ii, ci);
  row.params[key] = val;
  row.is_manual_override = false; // param diubah → ikuti rumus lagi, bukan override manual
  const schemaEntry = (row.param_schema || []).find(p => p.key === key);
  if (schemaEntry) schemaEntry.value = val;

  recomputeAll();
});

// Input nominal (currency): tampilkan angka polos saat fokus (gampang diketik),
// format ribuan lagi saat blur.
$(document).on('focus', '.param-edit-currency', function () {
  const val = parseFloat(($(this).val() || '0').toString().replace(/\./g, '').replace(/,/g, '.')) || 0;
  $(this).val(val);
});
$(document).on('blur', '.param-edit-currency', function () {
  const val = parseFloat(($(this).val() || '0').toString().replace(/\./g, '').replace(/,/g, '.')) || 0;
  $(this).val(fmtRupiah(val));
});

$(document).on('change', '.nilai-field', function () {
  const gi = +$(this).data('gi'), ii = +$(this).data('ii');
  const ciRaw = $(this).data('ci');
  const ci = (ciRaw === '' || ciRaw === undefined) ? null : +ciRaw;
  const val = parseFloat($(this).val() || 0);

  const row = findRow(gi, ii, ci);
  row.nilai = val;
  row.is_manual_override = true;
  $(this).addClass('val-override');

  recomputeAll();
});

// Hitung ulang semua nilai (murni di data JS, tanpa sentuh DOM) — dipakai
// baik oleh edit-per-keystroke (recomputeAll, jaga fokus input) maupun oleh
// operasi struktural seperti tambah/hapus item (yang lanjut render ulang DOM
// penuh lewat renderBreakdown()).
function recomputeValues() {
  let subtotal = 0, vat = 0;

  CURRENT.groups.forEach(g => {
    g.items.forEach(item => {
      let componentsTotal = 0;
      (item.components || []).forEach(child => {
        if (!child.is_manual_override) {
          child.nilai = r2(evalExpr(child.expression, child.params));
        }
        componentsTotal += child.nilai;
      });

      item.params.components_total = r2(componentsTotal);
      if (item.is_ppn) item.params.subtotal = r2(subtotal);

      if (!item.is_manual_override) {
        item.nilai = r2(evalExpr(item.expression, item.params));
      }

      if (item.is_ppn) vat += item.nilai; else subtotal += item.nilai;
    });
  });

  CURRENT.subtotal = r2(subtotal);
  CURRENT.vat_total = r2(vat);
  CURRENT.grand_total = r2(subtotal + vat);
}

function recomputeAll() {
  recomputeValues();

  // update tampilan nilai & total TANPA render ulang param input (jaga fokus/cursor user)
  CURRENT.groups.forEach((g, gi) => {
    g.items.forEach((item, ii) => {
      const sel = `.nilai-field[data-gi="${gi}"][data-ii="${ii}"][data-ci=""]`;
      const el = $(sel);
      if (!el.is(':focus')) el.val(item.nilai);
      (item.components || []).forEach((child, ci) => {
        const selC = `.nilai-field[data-gi="${gi}"][data-ii="${ii}"][data-ci="${ci}"]`;
        const elC = $(selC);
        if (!elC.is(':focus')) elC.val(child.nilai);
      });
    });
  });
  $('#subtotalLine').html(`Subtotal: <b>${fmt(CURRENT.subtotal)}</b> &nbsp;|&nbsp; VAT: <b>${fmt(CURRENT.vat_total)}</b>`);
  $('.grand-total').text('Rp ' + fmt(CURRENT.grand_total));
}

// ───────────────────────── Hapus item / komponen (khusus EPDA ini) ─────────────────────────
$(document).on('click', '.btn-remove-item', function () {
  const gi = +$(this).data('gi'), ii = +$(this).data('ii');
  const ciRaw = $(this).data('ci');
  const ci = (ciRaw === '' || ciRaw === undefined) ? null : +ciRaw;

  if (ci === null) {
    if (!confirm('Delete this item along with all its components from this EPDA?')) return;
    CURRENT.groups[gi].items.splice(ii, 1);
    if (CURRENT.groups[gi].items.length === 0) CURRENT.groups.splice(gi, 1);
  } else {
    if (!confirm('Delete this component?')) return;
    CURRENT.groups[gi].items[ii].components.splice(ci, 1);
  }

  recomputeValues();
  renderBreakdown();
});

// ───────────────────────── Tambah item baru (khusus EPDA ini) ─────────────────────────
// Dipanggil dari master Template Rumus (bukan bikin rumus baru di sini) —
// item hasilnya cuma nempel di EPDA yang sedang dibuat, tidak mengubah Tier.
let TEMPLATES = null;
function ensureTemplatesLoaded(cb) {
  if (TEMPLATES) { cb(); return; }
  $.get('{{ route("epda-formula.options") }}')
    .done(res => { TEMPLATES = res.data || []; cb(); })
    .fail(() => { TEMPLATES = []; cb(); alert('Failed to load the list of formula templates.'); });
}

// Mirror dari EpdaService::editableParamSchema() (PHP) — supaya item baru
// yang ditambah di EPDA ini punya chip param yang sama persis aturannya
// (GRT readonly di depan, persen di belakang) seperti item dari Tier.
function buildClientParamSchema(tpl, params) {
  const systemVars = ['GRT', 'GT', 'LOA', 'HP', 'components_total', 'subtotal'];
  const schema = [];

  if (/\{GRT\}/.test(tpl.expression || '')) {
    schema.push({ key: 'GRT', label: 'GRT', unit: null, is_currency: false, currency: 'IDR', readonly: true, value: params.GRT || 0 });
  }

  const normal = [], percent = [];
  (tpl.param_schema || []).forEach(p => {
    const key = p.key;
    if (!key || systemVars.includes(key)) return;

    const entry = {
      key,
      label: p.label || key,
      unit: p.unit || null,
      is_currency: !!p.is_currency,
      currency: p.currency || 'IDR',
      readonly: false,
      value: (params[key] !== undefined ? params[key] : parseFloat(p.default || 0)),
    };
    const isPercent = p.type === 'percent' || /persen|presentase|%/i.test((p.label || '') + ' ' + key + ' ' + (p.unit || ''));
    (isPercent ? percent : normal).push(entry);
  });

  return schema.concat(normal, percent);
}

// Pilih item (sama persis seperti wizard Tier): Select2 + AJAX cari dari
// master Invoice. nama_item & kategori ikut otomatis dari item yang
// dipilih — tidak diketik manual.
let aiInvoiceSelected = null; // { id, invoice_typ, invoice_ctg }

function initAiInvoiceSelect() {
  if ($('#ai_invoice').hasClass('select2-hidden-accessible')) $('#ai_invoice').select2('destroy');
  $('#ai_invoice').empty();
  $('#ai_invoice').select2({
    dropdownParent: $('#modalAddItem'),
    ajax: {
      url: '{{ route("port-epda.invoice-options") }}',
      dataType: 'json',
      delay: 250,
      data: params => ({ q: params.term }),
    },
    placeholder: 'Search item...',
  });
}

$(document).on('select2:select', '#ai_invoice', function (e) {
  const d = e.params.data;
  aiInvoiceSelected = {
    id: d.id,
    invoice_typ: d.invoice_typ || d.text,
    invoice_ctg: d.invoice_ctg || null,
    tarif_dasar: (d.tarif_dasar !== undefined && d.tarif_dasar !== null) ? d.tarif_dasar : null,
  };
});

function openAddItemModal() {
  if (!CURRENT) return;
  aiInvoiceSelected = null;
  $('#ai_ppn').prop('checked', false);
  $('#ai_satuan').val('IDR');
  $('#ai_template_expr').text('');
  initAiInvoiceSelect();

  ensureTemplatesLoaded(() => {
    const sel = $('#ai_template').empty().append('<option value="">— select a formula template —</option>');
    TEMPLATES.forEach((t, idx) => sel.append(`<option value="${idx}">${t.nama} (${t.kode})</option>`));
    new bootstrap.Modal(document.getElementById('modalAddItem')).show();
  });
}

$('#btnAddItemGlobal').on('click', function () { openAddItemModal(); });
$(document).on('click', '.btn-add-to-cat', function () { openAddItemModal(); });

$(document).on('change', '#ai_template', function () {
  const idx = $(this).val();
  const t = (idx !== '' && TEMPLATES) ? TEMPLATES[+idx] : null;
  $('#ai_template_expr').text(t ? ('Formula: ' + t.expression) : '');
});

$('#btnConfirmAddItem').on('click', function () {
  const idx = $('#ai_template').val();

  if (!aiInvoiceSelected || !aiInvoiceSelected.id) {
    alert('Please select an item first.');
    return;
  }
  if (idx === '') {
    alert('Please select a formula template first.');
    return;
  }
  const tpl = TEMPLATES[+idx];
  const satuan = $('#ai_satuan').val();
  const isPpn = $('#ai_ppn').is(':checked');
  const nama = aiInvoiceSelected.invoice_typ || '(item not found)';
  const kategori = aiInvoiceSelected.invoice_ctg || 'Other';

  const baseVars = {
    GRT: CURRENT.vessel?.grt || 0,
    GT: CURRENT.vessel?.grt || 0,
    LOA: CURRENT.vessel?.loa || 0,
    HP: CURRENT.vessel?.hp || 0,
  };
  const params = Object.assign({}, baseVars);
  (tpl.param_schema || []).forEach(p => {
    if (!p.key) return;
    // Variabel tarif_dasar otomatis diisi dari Tarif Dasar di master Invoice
    // (kalau item yang dipilih punya nilainya) — tetap bisa diedit manual
    // lewat chip parameter setelah item ini dibuat.
    if (p.key === 'tarif_dasar' && aiInvoiceSelected.tarif_dasar !== null) {
      params[p.key] = parseFloat(aiInvoiceSelected.tarif_dasar);
    } else {
      params[p.key] = parseFloat(p.default || 0);
    }
  });

  const newRow = {
    id_port_tier_item: null,
    id_md_invoice: aiInvoiceSelected.id,
    nama_item: nama,
    kategori: kategori,
    role: 'utama',
    formula_template_kode: tpl.kode,
    formula_template_nama: tpl.nama,
    expression: tpl.expression,
    params: params,
    param_schema: buildClientParamSchema(tpl, params),
    satuan: satuan,
    is_ppn: isPpn,
    nilai: 0,
    is_manual_override: false,
    components: [],
  };

  let group = CURRENT.groups.find(g => g.label.trim().toLowerCase() === kategori.toLowerCase());
  if (!group) {
    group = { label: kategori, items: [], subtotal: 0 };
    CURRENT.groups.push(group);
  }
  group.items.push(newRow);

  recomputeValues();
  renderBreakdown();
  bootstrap.Modal.getInstance(document.getElementById('modalAddItem')).hide();
});

// ───────────────────────── Simpan ─────────────────────────
$('#btnSave').on('click', function () {
  if (!CURRENT) return;
  if (!$('#f_tgl').val()) { alert('Please fill in the EPDA date first.'); return; }

  const items = [];
  CURRENT.groups.forEach(g => {
    g.items.forEach(row => {
      items.push({
        id_port_tier_item: row.id_port_tier_item,
        id_md_invoice: row.id_md_invoice,
        nama_item: row.nama_item,
        kategori: row.kategori,
        role: 'utama',
        formula_template_kode: row.formula_template_kode,
        expression: row.expression,
        params: row.params,
        satuan: row.satuan,
        is_ppn: row.is_ppn,
        nilai: row.nilai,
        is_manual_override: !!row.is_manual_override,
        components: (row.components || []).map(child => ({
          id_port_tier_item: child.id_port_tier_item,
          id_md_invoice: child.id_md_invoice,
          nama_item: child.nama_item,
          formula_template_kode: child.formula_template_kode,
          expression: child.expression,
          params: child.params,
          satuan: child.satuan,
          nilai: child.nilai,
          is_manual_override: !!child.is_manual_override,
        })),
      });
    });
  });

  const payload = {
    tgl_epda: $('#f_tgl').val(),
    id_md_vessel: $('#f_vessel').val(),
    id_md_port: $('#f_port').val(),
    id_port_tier: CURRENT.tier.id,
    variabel_input: JSON.stringify(CURRENT.input || {}),
    items: JSON.stringify(items),
    note: $('#f_note').val(),
    _token: CSRF,
  };

  $('#btnSave').prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i>Saving...');
  $.post('{{ route("epda.store") }}', payload)
    .done((data, status, xhr) => { window.location = xhr.responseURL || window.location.href; })
    .fail(xhr => {
      alert(xhr.responseJSON?.message || 'Failed to save EPDA. Please check your input.');
      $('#btnSave').prop('disabled', false).html('<i class="fas fa-save me-1"></i>Save EPDA');
    });
});
</script>
@endpush
