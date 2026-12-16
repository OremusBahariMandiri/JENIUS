@push('styles')
<style>
.param-row{background:#fff;border:1px solid #e2e8f0 !important;border-radius:10px;padding:10px 14px;margin-bottom:10px;display:flex;align-items:flex-end;gap:10px;transition:box-shadow .15s}
.param-row:hover{box-shadow:0 2px 10px rgba(15,23,42,.06)}
.param-row .pf-num{flex:0 0 22px;height:22px;border-radius:50%;background:#eef2ff;color:#4338ca;font-size:11px;font-weight:700;display:flex;align-items:center;justify-content:center;margin-bottom:7px}
.param-row .pf-grid{flex:1;display:grid;grid-template-columns:1.45fr 1.3fr .9fr .85fr .7fr 1.2fr;gap:0 10px;min-width:0}
.param-row .pf-grid .input-group .form-control{min-width:0}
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
.op-toolbar .btn{min-width:40px;font-weight:700;font-size:.95rem}
.epda-formula-form .section-title{font-size:13px;font-weight:700;color:#334155;text-transform:uppercase;letter-spacing:.3px;display:flex;align-items:center;gap:6px;margin-bottom:10px}
.epda-formula-form .section-title i{color:#4338ca}
</style>
@endpush

<div class="container-fluid epda-formula-form">
  <div class="card shadow-sm" style="border:none;border-radius:10px;max-width:1140px">
    <div class="card-header text-black d-flex justify-content-between align-items-center" style="background-color: #d1fae5">
      <span class="fw-bold">
        <i class="fas fa-calculator me-2"></i>
        @if($mode === 'edit')
          Edit Formula Template: {{ $template->nama }}
        @else
          Add Formula Template
        @endif
      </span>
      <a href="{{ route('epda-formula.index') }}" class="btn btn-sm btn-light"><i class="fas fa-arrow-left me-1"></i>Back</a>
    </div>
    <div class="card-body p-4">

      <form id="formFormula">
        <div class="section-title"><i class="fas fa-file-signature"></i>Template Information</div>
        <div class="row g-3 mb-2">
          <div class="col-md-5">
            <label class="form-label">Code <span class="text-danger">*</span></label>
            <input type="text" id="f_kode" class="form-control" placeholder="e.g. BASIC_PLUS_VARIABLE" value="{{ old('kode', optional($template)->kode) }}" required>
            <div class="form-text">Uppercase letters & underscores, used internally.</div>
          </div>
          <div class="col-md-7">
            <label class="form-label">Display Name <span class="text-danger">*</span></label>
            <input type="text" id="f_nama" class="form-control" placeholder="e.g. Basic + Variable x Multiplier" value="{{ old('nama', optional($template)->nama) }}" required>
          </div>
          <div class="col-12">
            <label class="form-label">Description</label>
            <input type="text" id="f_deskripsi" class="form-control" placeholder="Optional" value="{{ old('deskripsi', optional($template)->deskripsi) }}">
          </div>
        </div>

        <hr>
        <div class="d-flex justify-content-between align-items-center mb-2">
          <div class="section-title mb-0"><i class="fas fa-sliders-h"></i>1. Parameters of This Formula</div>
          <button type="button" class="btn btn-sm btn-primary" onclick="addParamRow()"><i class="fas fa-plus me-1"></i>Add Parameter</button>
        </div>
        <div class="form-text mb-2">Fill in the Label of each input this formula needs (e.g. "Base Rate", "Multiplier") — the Key fills itself in. Do this first so you can build the formula below by clicking, not typing.</div>
        <div id="paramRows"></div>
        <div class="param-scope-hint">
          <b>Fixed at Port/Tier</b> — the value is fixed per port (e.g. rate per GRT), filled in when this item is attached to a Tier.<br>
          <b>When creating EPDA</b> — the value varies per activity (e.g. number of days, movements, hours); <u>not</u> filled in at the Tier, automatically appears as an input on the "Create EPDA" page once the vessel &amp; port are selected.
        </div>

        <hr>
        <div class="section-title"><i class="fas fa-square-root-variable"></i>2. Formula</div>
        <div class="mb-2">
          <div class="form-text mb-1">Click the variables and operators below to build it — you never need to type <code>{ }</code> yourself.</div>

          <span class="pf-label d-block mb-1">Variables always available</span>
          <div class="mb-2">
            @foreach(['GRT','LOA','HP','components_total','subtotal'] as $v)
              <span class="var-chip" onclick="insertVar('{{ $v }}')">{{ '{'.$v.'}' }}</span>
            @endforeach
          </div>

          <div id="paramVarChipsWrap" class="mb-2" style="display:none">
            <span class="pf-label d-block mb-1">Your parameters (from above)</span>
            <div id="paramVarChips"></div>
          </div>

          <span class="pf-label d-block mb-1">Operators</span>
          <div class="btn-group btn-group-sm op-toolbar mb-2" role="group">
            <button type="button" class="btn btn-outline-secondary" onclick="insertToken(' + ')">+</button>
            <button type="button" class="btn btn-outline-secondary" onclick="insertToken(' - ')">&minus;</button>
            <button type="button" class="btn btn-outline-secondary" onclick="insertToken(' * ')">&times;</button>
            <button type="button" class="btn btn-outline-secondary" onclick="insertToken(' / ')">&divide;</button>
            <button type="button" class="btn btn-outline-secondary" onclick="insertToken('(')">(</button>
            <button type="button" class="btn btn-outline-secondary" onclick="insertToken(')')">)</button>
            <button type="button" class="btn btn-outline-secondary" onclick="backspaceExpr()" title="Backspace"><i class="fas fa-delete-left"></i></button>
            <button type="button" class="btn btn-outline-danger" onclick="clearExpr()" title="Clear everything">Clear</button>
          </div>

          <label class="form-label">Expression (built automatically from your clicks above) <span class="text-danger">*</span></label>
          <textarea id="f_expression" class="form-control expr-box" rows="2" required
            placeholder="Click the variables & operators above — e.g. ({tarif_dasar} + {GRT} * {tarif_variabel}) * {multiplier}">{{ old('expression', optional($template)->expression) }}</textarea>
          <div id="exprWarning" class="small mt-1"></div>
        </div>

        <hr>
        <div class="form-check form-switch mb-3">
          <input type="checkbox" class="form-check-input" id="f_active" role="switch" {{ old('is_active', $template ? $template->is_active : true) ? 'checked' : '' }}>
          <label class="form-check-label fw-semibold" for="f_active">Active</label>
        </div>

        <div class="d-flex gap-2 justify-content-end">
          <a href="{{ route('epda-formula.index') }}" class="btn btn-light"><i class="fas fa-times me-1"></i>Cancel</a>
          <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Save</button>
        </div>
      </form>

    </div>
  </div>
</div>

@push('scripts')
<script>
const CSRF = '{{ csrf_token() }}';
const SAVE_URL = @json($mode === 'edit' ? url('master/epda-formula/'.$template->id_formula_template) : route('epda-formula.store'));
const SAVE_METHOD = '{{ $mode === "edit" ? "PUT" : "POST" }}';
const INDEX_URL = @json(route('epda-formula.index'));
const INITIAL_PARAMS = @json(optional($template)->param_schema ?? []);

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
        <div class="input-group input-group-sm">
          <input type="text" class="form-control form-control-sm param-key" placeholder="tarif_dasar" value="${p.key||''}" data-autoslug="${p.key?'0':'1'}">
          <button type="button" class="btn btn-outline-secondary btn-insert-var" title="Insert {key} into the formula" tabindex="-1"><i class="fas fa-arrow-right"></i></button>
        </div>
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
      <button type="button" class="btn btn-sm btn-outline-light border text-danger" title="Delete parameter" onclick="$(this).closest('.param-row').remove(); renumberParamRows(); renderParamVarChips(); validateExpressionVars();"><i class="fas fa-trash-alt"></i></button>
    </div>
  </div>`;
}
function addParamRow(p) {
  $('#paramRows').append(paramRowHtml(p || {}));
  renderParamVarChips();
  if (p && p.key) validateReservedKey($('#paramRows .param-row:last .param-key'));
}
function renumberParamRows() { $('#paramRows .param-row .pf-num').each(function(idx){ $(this).text(idx + 1); }); }

const FIXED_FORMULA_VARS = ['GRT','LOA','HP','components_total','subtotal'];
// Dicocokkan tanpa peka besar/kecil huruf dengan Controller::RESERVED_VAR_NAMES.
const RESERVED_VAR_NAMES = ['grt','gt','loa','hp','components_total','subtotal'];

// Auto-generate a safe {key} from the Label the user types, so most of the
// time the user never has to type a variable key by hand. Stops once the
// user edits the Key field directly (data-autoslug flips to 0), so it never
// clobbers a key that was already saved or typed manually.
function slugifyKey(str) {
  let s = (str || '').toLowerCase().trim().replace(/[^a-z0-9]+/g, '_').replace(/^_+|_+$/g, '');
  if (s && /^[0-9]/.test(s)) s = '_' + s;
  return s;
}

// Renders a clickable {key} chip for every Parameter currently in the form,
// so the user can build the Expression by clicking instead of retyping each
// variable name (and risking a typo that silently evaluates to 0).
function renderParamVarChips() {
  const keys = [];
  $('#paramRows .param-key').each(function () {
    const k = $(this).val().trim();
    if (k && !keys.includes(k)) keys.push(k);
  });
  const wrap = $('#paramVarChips').empty();
  if (keys.length) {
    keys.forEach(k => wrap.append(`<span class="var-chip" onclick="insertVar('${k}')">{${k}}</span>`));
    $('#paramVarChipsWrap').show();
  } else {
    $('#paramVarChipsWrap').hide();
  }
}

// Live-checks every {variable} used in the Expression against the fixed
// system variables and the Parameters declared below, and warns about any
// that aren't registered (those silently evaluate to 0 at runtime).
function validateExpressionVars() {
  const expr = $('#f_expression').val() || '';
  const used = [...expr.matchAll(/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/g)].map(m => m[1]);
  const known = new Set([
    ...FIXED_FORMULA_VARS,
    ...$('#paramRows .param-key').map(function () { return $(this).val().trim(); }).get(),
  ]);
  const unknown = [...new Set(used.filter(v => !known.has(v)))];
  const warn = $('#exprWarning');
  if (unknown.length) {
    warn.html(`<span class="text-danger"><i class="fas fa-triangle-exclamation me-1"></i>Not registered as a parameter yet: ${unknown.map(v => '<code>{' + v + '}</code>').join(', ')} — add it as a Parameter above, otherwise it will be read as 0.</span>`);
  } else if (used.length) {
    warn.html('<span class="text-success"><i class="fas fa-check me-1"></i>All variables are recognized.</span>');
  } else {
    warn.html('');
  }
}

$(document).on('input', '#f_expression', validateExpressionVars);

$(document).on('input', '.param-label', function () {
  const row = $(this).closest('.param-row');
  const keyInput = row.find('.param-key');
  if (keyInput.data('autoslug') == 0 || keyInput.data('autoslug') === '0') return;
  keyInput.val(slugifyKey($(this).val()));
  renderParamVarChips();
  validateExpressionVars();
});

$(document).on('input', '.param-key', function () {
  $(this).data('autoslug', 0);
  renderParamVarChips();
  validateExpressionVars();
  validateReservedKey($(this));
});

// Cegah user membuat Parameter bernama GRT/LOA/HP/dst (dalam kapitalisasi
// apa pun) — nama itu sudah otomatis tersedia dari data kapal, dan kalau
// dipakai ulang sebagai Parameter akan diam-diam menimpa nilai aslinya.
function validateReservedKey($input) {
  const val = ($input.val() || '').trim().toLowerCase();
  const row = $input.closest('.param-row');
  row.find('.reserved-key-warning').remove();
  if (val && RESERVED_VAR_NAMES.includes(val)) {
    $input.closest('.input-group').after(`<div class="reserved-key-warning text-danger small mt-1">
      <i class="fas fa-triangle-exclamation me-1"></i>"${val}" is a reserved system variable (already auto-available as {${val.toUpperCase()}}) — pick a different name, or delete this Parameter if you meant to use the system one.
    </div>`);
  }
}

$(document).on('click', '.btn-insert-var', function () {
  const key = $(this).closest('.param-row').find('.param-key').val().trim();
  if (key) insertVar(key);
});

function insertToken(token) {
  const el = document.getElementById('f_expression');
  const start = el.selectionStart, end = el.selectionEnd;
  el.value = el.value.slice(0, start) + token + el.value.slice(end);
  const pos = start + token.length;
  el.focus();
  el.setSelectionRange(pos, pos);
  validateExpressionVars();
}
function insertVar(name) { insertToken(`{${name}}`); }
function backspaceExpr() {
  const el = document.getElementById('f_expression');
  const start = el.selectionStart, end = el.selectionEnd;
  if (start !== end) {
    el.value = el.value.slice(0, start) + el.value.slice(end);
    el.focus(); el.setSelectionRange(start, start);
  } else if (start > 0) {
    el.value = el.value.slice(0, start - 1) + el.value.slice(start);
    el.focus(); el.setSelectionRange(start - 1, start - 1);
  }
  validateExpressionVars();
}
function clearExpr() {
  const el = document.getElementById('f_expression');
  el.value = '';
  el.focus();
  validateExpressionVars();
}

$(function () {
  if (INITIAL_PARAMS.length) {
    INITIAL_PARAMS.forEach(p => addParamRow(p));
  } else {
    addParamRow();
  }
  validateExpressionVars();
});

$('#formFormula').on('submit', function (e) {
  e.preventDefault();
  const params = [];
  $('#paramRows .param-row').each(function () {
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

  const reserved = params.filter(p => RESERVED_VAR_NAMES.includes(String(p.key).toLowerCase()));
  if (reserved.length) {
    alert('Cannot save: "' + reserved.map(p => p.key).join('", "') + '" is a reserved system variable name and cannot be used as a Parameter key. Please rename or remove it.');
    return;
  }

  const payload = {
    kode: $('#f_kode').val(),
    nama: $('#f_nama').val(),
    deskripsi: $('#f_deskripsi').val(),
    expression: $('#f_expression').val(),
    param_schema: params,
    is_active: $('#f_active').is(':checked') ? 1 : 0,
    _token: CSRF,
  };
  if (SAVE_METHOD === 'PUT') payload._method = 'PUT';

  $.post(SAVE_URL, payload)
    .done(() => { window.location = INDEX_URL; })
    .fail((xhr) => alert(xhr.responseJSON?.message || 'Failed to save. Please check your input.'));
});
</script>
@endpush
