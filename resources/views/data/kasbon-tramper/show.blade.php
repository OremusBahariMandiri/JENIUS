@extends('layouts.app')

@section('title', 'Cash Advance Tramper Detail')

@push('styles')
    <style>
        .kasbonTramperShowPage .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.08);
        }

        .kasbonTramperShowPage .card-header {
            border-radius: 10px 10px 0 0 !important;
            padding: 1rem 1.5rem;
            font-weight: 600;
            border-bottom: 1px solid #e2e8f0;
        }

        .kasbonTramperShowPage .btn {
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .kasbonTramperShowPage .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* ===== TABLE ITEMS ===== */
        .table-kasbon-show thead th {
            background-color: #2c3e50;
            color: white;
            border: 1px solid #2c3e50;
            padding: 12px 10px;
            font-weight: 600;
            font-size: 0.875rem;
            vertical-align: middle;
            text-align: center;
            white-space: nowrap;
        }

        .table-kasbon-show tbody td {
            border: 1px solid #dee2e6;
            padding: 10px 12px;
            vertical-align: middle;
            font-size: 0.875rem;
            background-color: #fff;
        }

        .table-kasbon-show tbody tr:hover td {
            background-color: #f0fdf4;
        }

        .table-kasbon-show .category-cell {
            background: #e8f5e9 !important;
            font-weight: 600;
            color: #2c3e50;
            text-align: center;
            vertical-align: middle !important;
            border-right: 2px solid #dee2e6;
        }

        .table-kasbon-show .item-number-cell {
            text-align: center;
            font-weight: 600;
            color: #2c3e50;
            background-color: #ecf0f1 !important;
        }

        .table-kasbon-show tbody tr.tax-row td {
            background: #ffffff !important;
        }

        .table-kasbon-show tbody tr.tax-row .category-cell,
        .table-kasbon-show tbody tr.tax-row .category-cell-tax {
            background: #fde68a !important;
            color: #92400e !important;
            text-align: center !important;
            font-weight: 700 !important;
        }

        .table-kasbon-show tbody tr.tax-row .item-number-cell {
            background: #ecf0f1 !important;
        }

        .table-kasbon-show tfoot td {
            background-color: #ffffff;
            color: #2C3E50;
            font-weight: 700;
            padding: 14px 12px;
            font-size: 0.9rem;
            border: 1px solid #dee2e6;
        }

        .footer-currency-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
        }

        .footer-currency-label {
            background-color: #2C3E50;
            color: white;
            padding: 0.2rem 0.4rem;
            border-radius: 4px;
            font-size: 0.72rem;
            font-weight: 700;
            min-width: 36px;
            text-align: center;
            flex-shrink: 0;
        }

        .footer-value {
            color: #2C3E50;
            font-weight: 700;
            font-size: .95rem;
            text-align: right;
            flex: 1;
        }

        /* ===== JO SUMMARY CARD ===== */
        .jo-summary-card {
            background: #fff;
            border: 1.5px solid #10b981;
            border-radius: 12px;
            padding: 1.25rem 1.5rem;
        }

        .jo-summary-card .jo-meta-label {
            font-size: .72rem;
            color: #9ca3af;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .jo-summary-card .jo-meta-value {
            font-size: .875rem;
            font-weight: 700;
            color: #2c3e50;
            margin-top: 2px;
        }

        .cell-right { text-align: right; }
        .cell-left { text-align: left; }
        .currency-group-cell { display: flex; align-items: center; gap: 5px; }
        .currency-label-cell { background-color: #e9ecef; color: #495057; border: 1px solid #ced4da; padding: 0.2rem 0.4rem; font-size: 0.72rem; border-radius: 4px; min-width: 36px; text-align: center; font-weight: 600; white-space: nowrap; }
        .value-cell { font-size: 0.88rem; font-weight: 600; color: #2c3e50; text-align: right; flex: 1; }
        .cell-center { text-align: center; }

        /* Remove layout bottom padding so sticky bar is truly last */
        main.content {
            padding-bottom: 0 !important;
        }

        .final-save-section {
            position: sticky;
            bottom: 0;
            background: white;
            padding: 18px 20px;
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.1);
            border-radius: 12px 12px 0 0;
            margin-top: 0;
            z-index: 100;
        }

        .btn-final-back {
            background: linear-gradient(135deg, #868686, #5e5e5e);
            border: none;
            color: white;
            padding: 13px 35px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 1rem;
            box-shadow: 0 4px 15px rgba(27, 27, 27, 0.3);
            transition: all 0.3s;
        }

        .btn-final-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(49, 49, 49, 0.45);
            color: white;
        }

        /* ===== JO ITEMS MODAL ===== */
        #joItemsModal .modal-content { border-radius: 12px; border: none; }
        #joItemsModal .modal-header { background: #d1fae5; border-radius: 12px 12px 0 0; border-bottom: none; }
        #joItemsModal table thead th { background: #2c3e50; color: white; border-color: #2c3e50; font-size: .85rem; padding: 10px; }
        #joItemsModal table tbody td { font-size: .875rem; padding: 8px 10px; vertical-align: middle; }
        #joItemsModal table tbody tr:hover { background: #f0fdf4; }
        #joItemsModal tfoot td { background: #f8f9fa; font-weight: 700; font-size: .875rem; padding: 10px; }
        .jo-modal-currency { display:flex; align-items:center; gap:5px; }
        .jo-modal-idr-label { background:#e9ecef; color:#495057; border:1px solid #ced4da; padding:.2rem .4rem; font-size:.72rem; border-radius:4px; min-width:36px; text-align:center; font-weight:600; white-space:nowrap; }
        .jo-modal-idr-value { font-size:.88rem; font-weight:600; color:#2c3e50; flex:1; text-align:right; }
    </style>
@endpush

@section('content')
    <div class="container-fluid kasbonTramperShowPage">
        <div class="row">
            <div class="col-lg-12">

                {{-- ===== PAGE HEADER ===== --}}
                <div class="card shadow mb-4">
                    <div class="card-header text-black d-flex justify-content-between align-items-center"
                        style="background-color: #d1fae5">
                        <span class="fw-bold">
                            <i class="fas fa-eye me-2"></i>Detail Cash Advance Tramper
                        </span>
                        <div class="d-flex gap-2 align-items-center">
                            @if (auth()->check() && (auth()->user()->is_admin || auth()->user()->hasAccess('kasbon-tramper', 'ubah')))
                                <a href="{{ route('kasbon-tramper.edit', $kasbonTramper->id) }}"
                                    class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit me-1"></i> Edit
                                </a>
                            @endif
                            <a href="{{ route('kasbon-tramper.index') }}" class="btn btn-light btn-sm">
                                <i class="fas fa-arrow-left me-1"></i> Back
                            </a>
                        </div>
                    </div>
                </div>

                {{-- ===== CA INFORMATION ===== --}}
                <div class="card shadow mb-4">
                    <div class="card-header text-black" style="background-color: #d1fae5">
                        <h6 class="mb-0">
                            <i class="fas fa-money-bill-wave me-2"></i>Cash Advance Information
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">Cash Advance No.</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-success text-white">
                                        <i class="fas fa-file-alt"></i>
                                    </span>
                                    <input type="text" class="form-control fw-bold"
                                        value="{{ $kasbonTramper->id_kasbon_tram }}" readonly
                                        style="background-color:#e9ecef; color:#2c3e50; letter-spacing:1px;">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Cash Advance Date</label>
                                <input type="text" class="form-control" readonly
                                    style="background-color:#e9ecef;"
                                    value="{{ $kasbonTramper->tgl_kasbon ? $kasbonTramper->tgl_kasbon->format('d M Y') : '-' }}">
                            </div>

                            {{-- JO Tramper Summary --}}
                            <div class="col-md-12">
                                <label class="form-label">JO Tramper</label>
                                @if($kasbonTramper->joTramper)
                                    <div class="jo-summary-card mt-1">
                                        <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                                            <div class="d-flex align-items-center gap-3" style="flex:1; min-width:0;">
                                                <div style="width:48px; height:48px; border-radius:10px; background:#d1fae5;
                                                    display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                                                    <i class="fas fa-ship" style="color:#059669; font-size:1.2rem;"></i>
                                                </div>
                                                <div style="min-width:0;">
                                                    <div style="font-weight:700; font-size:1.05rem; color:#2c3e50; letter-spacing:.4px;">
                                                        {{ $kasbonTramper->joTramper->no_jo_tram }}
                                                    </div>
                                                    <div style="font-size:.875rem; color:#6b7280; margin-top:3px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                                        {{ $kasbonTramper->joTramper->title ?? '—' }}
                                                    </div>
                                                </div>
                                            </div>
                                            <button type="button" id="btnViewJoDetail"
                                                data-jo-id="{{ $kasbonTramper->joTramper->id_jo_tram }}"
                                                data-jo-no="{{ $kasbonTramper->joTramper->no_jo_tram }}"
                                                data-jo-title="{{ $kasbonTramper->joTramper->title ?? '' }}"
                                                style="background:#2c3e50; color:#fff; border:none; border-radius:8px;
                                                    padding:8px 18px; font-size:.82rem; font-weight:600;
                                                    display:flex; align-items:center; gap:6px; cursor:pointer; white-space:nowrap; flex-shrink:0;">
                                                <i class="fas fa-list-ul me-1"></i> View Items
                                            </button>
                                        </div>
                                        <div style="border-top:1px solid #d1fae5; margin:14px 0;"></div>
                                        <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:14px 24px;">
                                            <div>
                                                <div class="jo-meta-label">JO Tramper No.</div>
                                                <div class="jo-meta-value" style="font-family:monospace; font-size:.82rem;">
                                                    {{ $kasbonTramper->joTramper->no_jo_tram }}</div>
                                            </div>
                                            <div>
                                                <div class="jo-meta-label">JO Date</div>
                                                <div class="jo-meta-value">
                                                    {{ $kasbonTramper->joTramper->tgl_jo_tram ? $kasbonTramper->joTramper->tgl_jo_tram->format('d M Y') : '-' }}
                                                </div>
                                            </div>
                                            <div>
                                                <div class="jo-meta-label">Total Items</div>
                                                <div class="jo-meta-value">
                                                    {{ ($kasbonTramper->joTramper->items ? $kasbonTramper->joTramper->items->count() : 0) + ($kasbonTramper->joTramper->pajakItems ? $kasbonTramper->joTramper->pajakItems->count() : 0) }} items
                                                </div>
                                            </div>
                                            <div>
                                                <div class="jo-meta-label">Title</div>
                                                <div class="jo-meta-value">{{ $kasbonTramper->joTramper->title ?? '—' }}</div>
                                            </div>
                                            <div>
                                                <div class="jo-meta-label">Vessel</div>
                                                <div class="jo-meta-value">{{ $kasbonTramper->joTramper->vessel->vessel_name ?? '—' }}</div>
                                            </div>
                                            <div>
                                                <div class="jo-meta-label">Note</div>
                                                <div class="jo-meta-value" style="font-size:.82rem; line-height:1.4; white-space:pre-wrap;">
                                                    {{ $kasbonTramper->joTramper->note ?? '—' }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <input type="text" class="form-control mt-1" readonly style="background-color:#e9ecef;"
                                        value="— No JO Tramper linked —">
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Department</label>
                                <input type="text" class="form-control" readonly style="background-color:#e9ecef;"
                                    value="{{ $kasbonTramper->departemen->nama_dep ?? '-' }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Branch</label>
                                <input type="text" class="form-control" readonly style="background-color:#e9ecef;"
                                    value="{{ $kasbonTramper->cabang->nama_branch ?? '-' }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Release To</label>
                                <input type="text" class="form-control" readonly style="background-color:#e9ecef;"
                                    value="{{ $kasbonTramper->release->nama_release ?? $kasbonTramper->id_md_release ?? '-' }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Release Date</label>
                                <input type="text" class="form-control" readonly style="background-color:#e9ecef;"
                                    value="{{ $kasbonTramper->tgl_release ? $kasbonTramper->tgl_release->format('d M Y') : '-' }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Priority</label>
                                <select class="form-select" disabled style="background-color:#e9ecef;">
                                    <option value="normal" {{ ($kasbonTramper->priority ?? 'normal') !== 'high' ? 'selected' : '' }}>Normal</option>
                                    <option value="high" {{ ($kasbonTramper->priority ?? '') === 'high' ? 'selected' : '' }}>High</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Due Date & Time</label>
                                <input type="text" class="form-control" readonly style="background-color:#e9ecef;"
                                    value="{{ $kasbonTramper->due_date ? $kasbonTramper->due_date->format('d M Y H:i') : '-' }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">CA Release Status</label>
                                <select class="form-select" disabled style="background-color:#e9ecef;">
                                    <option value="" {{ !$kasbonTramper->ca_release_status ? 'selected' : '' }}>-- No Status (Pending) --</option>
                                    <option value="pending" {{ $kasbonTramper->ca_release_status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="release" {{ $kasbonTramper->ca_release_status === 'release' ? 'selected' : '' }}>Release</option>
                                </select>
                            </div>

                            @if($kasbonTramper->ca_release_status === 'release')
                                <div class="col-md-6">
                                    <label class="form-label">CA Release Date</label>
                                    <input type="text" class="form-control" readonly style="background-color:#e9ecef;"
                                        value="{{ $kasbonTramper->ca_release_date ? $kasbonTramper->ca_release_date->format('d M Y') : '-' }}">
                                </div>
                            @endif

                            <div class="col-md-12">
                                <label class="form-label">Note</label>
                                <textarea class="form-control" rows="3" readonly
                                    style="background-color:#e9ecef;">{{ $kasbonTramper->note }}</textarea>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- ===== CA ITEMS ===== --}}
                <div class="card shadow mb-4">
                    <div class="card-header text-black d-flex justify-content-between align-items-center"
                        style="background-color: #d1fae5">
                        <h6 class="mb-0">
                            <i class="fas fa-list me-2"></i>Cash Advance Items
                            <span class="badge bg-light text-dark ms-2">{{ $summary['total_items'] }} items</span>
                        </h6>
                    </div>
                    <div class="card-body p-4">

                        {{-- Summary Stats --}}
                        <div class="row g-3 mb-3">
                            <div class="col-md-3">
                                <div class="p-3 rounded-3" style="background:#f0fdf4; border:1px solid #bbf7d0;">
                                    <div style="font-size:.75rem; color:#6b7280; font-weight:600; text-transform:uppercase;">Total Items</div>
                                    <div style="font-size:1.3rem; font-weight:700; color:#2c3e50; margin-top:4px;">
                                        {{ $summary['total_items'] }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3 rounded-3" style="background:#f0fdf4; border:1px solid #bbf7d0;">
                                    <div style="font-size:.75rem; color:#6b7280; font-weight:600; text-transform:uppercase;">Total Selling Price</div>
                                    <div style="font-size:1.1rem; font-weight:700; color:#2c3e50; margin-top:4px; font-family:monospace;">
                                        IDR {{ number_format($summary['total_selling'], 2, ',', '.') }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3 rounded-3" style="background:#f0fdf4; border:1px solid #bbf7d0;">
                                    <div style="font-size:.75rem; color:#6b7280; font-weight:600; text-transform:uppercase;">Total HPP</div>
                                    <div style="font-size:1.1rem; font-weight:700; color:#2c3e50; margin-top:4px; font-family:monospace;">
                                        IDR {{ number_format($summary['total_hpp'], 2, ',', '.') }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3 rounded-3" style="background:#f0fdf4; border:1px solid #bbf7d0;">
                                    <div style="font-size:.75rem; color:#6b7280; font-weight:600; text-transform:uppercase;">Total CA Amount</div>
                                    <div style="font-size:1.1rem; font-weight:700; color:#2c3e50; margin-top:4px; font-family:monospace;">
                                        IDR {{ number_format($summary['total_nilai_kasbon'], 2, ',', '.') }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-kasbon-show table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <th style="width:4%;">No</th>
                                        <th style="width:13%;">Category</th>
                                        <th style="min-width:200px;">Item</th>
                                        <th style="width:15%;">Selling Price (IDR)</th>
                                        <th style="width:15%;">HPP (IDR)</th>
                                        <th style="width:15%;">CA Amount (IDR)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        // Group by category; Tax always last
                                        $grouped = $displayRows->groupBy('category');
                                        $taxGroup = $grouped->pull('Tax');
                                        if ($taxGroup) $grouped->put('Tax', $taxGroup);
                                        $itemNumber = 0;
                                    @endphp
                                    @forelse($grouped as $category => $rows)
                                        @foreach($rows as $idx => $row)
                                            @php
                                                $itemNumber++;
                                                $isTax = ($row->type ?? 'item') === 'tax';
                                            @endphp
                                            <tr class="{{ $isTax ? 'tax-row' : '' }}">
                                                <td class="item-number-cell">{{ $itemNumber }}</td>

                                                @if($idx === 0)
                                                    <td class="{{ $isTax ? 'category-cell-tax' : 'category-cell' }}"
                                                        rowspan="{{ count($rows) }}">
                                                        {{ $category }}
                                                    </td>
                                                @endif

                                                <td class="cell-left">
                                                    <span class="fw-semibold" style="color:#2c3e50;">
                                                        {{ $row->name }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="currency-group-cell">
                                                        <span class="currency-label-cell">IDR</span>
                                                        <span class="value-cell">{{ number_format($row->hargajual_idr ?? 0, 2, ',', '.') }}</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="currency-group-cell">
                                                        <span class="currency-label-cell">IDR</span>
                                                        <span class="value-cell">{{ number_format($row->nilai_hpp ?? 0, 2, ',', '.') }}</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="currency-group-cell">
                                                        <span class="currency-label-cell">IDR</span>
                                                        <span class="value-cell" style="{{ $row->nilai_kasbon ? 'font-weight:700;' : 'color:#9ca3af;' }}">
                                                            {{ number_format($row->nilai_kasbon ?? 0, 2, ',', '.') }}
                                                        </span>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-5 text-muted">
                                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                                No items found.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" class="text-center pe-3">
                                            <strong>GRAND TOTAL</strong>
                                        </td>
                                        <td>
                                            <div class="currency-group-cell">
                                                <span class="footer-currency-label">IDR</span>
                                                <span class="value-cell fw-bold">{{ number_format($summary['total_selling'], 2, ',', '.') }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="currency-group-cell">
                                                <span class="footer-currency-label">IDR</span>
                                                <span class="value-cell fw-bold">{{ number_format($summary['total_hpp'], 2, ',', '.') }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="currency-group-cell">
                                                <span class="footer-currency-label">IDR</span>
                                                <span class="value-cell fw-bold">{{ number_format($summary['total_nilai_kasbon'], 2, ',', '.') }}</span>
                                            </div>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="final-save-section">
        <div class="d-flex justify-content-between align-items-center">
            <div></div>
            <div class="d-flex gap-2">
                <a href="{{ route('kasbon-tramper.export-pdf', $kasbonTramper->id) }}" target="_blank"
                    class="btn"
                    style="padding:13px 35px; border-radius:10px; font-weight:700; font-size:1rem;
                           border-color:red; background-color:rgb(255,237,237); color:red;">
                    <i class="fas fa-file-pdf me-2"></i> Generate CA
                </a>
                <a href="{{ route('kasbon-tramper.index') }}" class="btn btn-final-back">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>
    </div>

    {{-- JO ITEMS MODAL --}}
    <div class="modal fade" id="joItemsModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content" style="border-radius:12px; border:none; box-shadow:0 20px 60px rgba(0,0,0,.15);">
                <div class="modal-header" style="background:#d1fae5; border-radius:12px 12px 0 0; border-bottom:none; padding:1.25rem 1.5rem;">
                    <div>
                        <h5 class="modal-title fw-bold mb-0" style="color:#2c3e50;">
                            <i class="fas fa-list-ul me-2" style="color:#059669;"></i>JO Tramper Items
                        </h5>
                        <small id="joItemsModalSubtitle" style="color:#6b7280; font-size:.8rem; display:block; margin-top:2px;"></small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="padding:1.5rem; min-height:220px;">
                    <div id="joItemsModalLoading" class="text-center py-5">
                        <i class="fas fa-circle-notch fa-spin fa-2x" style="color:#10b981;"></i>
                        <p class="mt-2 text-muted mb-0">Loading items...</p>
                    </div>
                    <div id="joItemsModalContent" style="display:none;">
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0" style="font-size:.875rem;">
                                <thead>
                                    <tr>
                                        <th style="width:42px; text-align:center;">No</th>
                                        <th style="width:140px; text-align:center;">Category</th>
                                        <th style="text-align:center;">Item</th>
                                        <th style="width:170px; text-align:center;">Selling Price (IDR)</th>
                                        <th style="width:160px; text-align:center;">HPP Ops (IDR)</th>
                                    </tr>
                                </thead>
                                <tbody id="joItemsModalBody"></tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" style="text-align:center; font-weight:700;">GRAND TOTAL</td>
                                        <td><div class="jo-modal-currency"><span class="jo-modal-idr-label" style="background:#2c3e50;color:#fff;border-color:#2c3e50;">IDR</span><span class="jo-modal-idr-value" id="joItemsTotalSell"></span></div></td>
                                        <td><div class="jo-modal-currency"><span class="jo-modal-idr-label" style="background:#2c3e50;color:#fff;border-color:#2c3e50;">IDR</span><span class="jo-modal-idr-value" id="joItemsTotalHpp"></span></div></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    <div id="joItemsModalEmpty" style="display:none; text-align:center; padding:40px 20px; color:#6c757d;">
                        <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                        <p class="fw-bold mb-0">No items found for this JO Tramper</p>
                        <small>Items may not have been added yet.</small>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid #d1fae5; padding:.75rem 1.5rem;">
                    <small id="joItemsModalCount" class="text-muted me-auto"></small>
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
$(function() {
    function formatNumber(num) {
        if (isNaN(num) || num === null) return '0,00';
        return parseFloat(num).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function renderJoItemsModal(items) {
        $('#joItemsModalLoading').hide();
        if (!items || !items.length) { $('#joItemsModalEmpty').show(); return; }

        const groups = {}, order = [];
        items.forEach(function(item) {
            const isTax = item.item_type === 'tax';
            const cat   = isTax ? 'Tax' : (item.invoice_ctg || 'Uncategorized');
            if (!groups[cat]) { groups[cat] = []; if (cat !== 'Tax') order.unshift(cat); else order.push(cat); }
            groups[cat].push(item);
        });
        const tIdx = order.indexOf('Tax');
        if (tIdx > -1 && tIdx < order.length - 1) { order.splice(tIdx, 1); order.push('Tax'); }

        let rows = '', totalHpp = 0, totalSell = 0, rowNo = 1;
        items.forEach(i => { totalHpp += parseFloat(i.hpp_ops||0); totalSell += parseFloat(i.hargajual_idr||0); });

        order.forEach(function(category) {
            const catItems = groups[category];
            const rowspan  = catItems.length;
            const isTaxCat = category === 'Tax';
            catItems.forEach(function(item, catIndex) {
                const isTax = item.item_type === 'tax';
                const hpp   = parseFloat(item.hpp_ops || 0);
                const sell  = parseFloat(item.hargajual_idr || 0);
                const rowStyle     = isTax ? 'background:#fffbeb;' : '';
                const catCellStyle = isTaxCat
                    ? 'font-weight:700;color:#92400e;background:#fde68a !important;vertical-align:middle;text-align:center;'
                    : 'font-weight:700;color:#1a1a1a;vertical-align:middle;text-align:center;';
                const categoryCell = catIndex === 0
                    ? `<td rowspan="${rowspan}" style="${catCellStyle}">${category}</td>` : '';
                const sellDisp = `<div class="jo-modal-currency"><span class="jo-modal-idr-label">IDR</span><span class="jo-modal-idr-value">${formatNumber(sell)}</span></div>`;
                const hppDisp  = (isTax && hpp === 0)
                    ? '<span class="text-muted" style="display:block;text-align:center;">—</span>'
                    : `<div class="jo-modal-currency"><span class="jo-modal-idr-label">IDR</span><span class="jo-modal-idr-value">${formatNumber(hpp)}</span></div>`;
                rows += `<tr style="${rowStyle}">
                    <td style="text-align:center;vertical-align:middle;">${rowNo++}</td>
                    ${categoryCell}
                    <td style="vertical-align:middle;color:#1a1a1a;">${item.invoice_typ || item.id_jo_tram_item || '—'}</td>
                    <td style="vertical-align:middle;">${sellDisp}</td>
                    <td style="vertical-align:middle;">${hppDisp}</td>
                </tr>`;
            });
        });
        $('#joItemsModalBody').html(rows);
        $('#joItemsTotalSell').text(formatNumber(totalSell));
        $('#joItemsTotalHpp').text(formatNumber(totalHpp));
        $('#joItemsModalCount').text(items.length + ' item' + (items.length !== 1 ? 's' : '') + ' found');
        $('#joItemsModalContent').show();
    }

    $('#btnViewJoDetail').on('click', function() {
        const joId    = $(this).data('jo-id');
        const joNo    = $(this).data('jo-no');
        const joTitle = $(this).data('jo-title');

        $('#joItemsModalSubtitle').text(joNo + (joTitle ? ' — ' + joTitle : ''));
        $('#joItemsModalLoading').show();
        $('#joItemsModalContent').hide();
        $('#joItemsModalEmpty').hide();
        $('#joItemsModal').modal('show');

        $.ajax({
            url: '{{ route("kasbon-tramper.jo-items.get") }}',
            method: 'GET',
            data: { id_jo_tram: joId },
            success: function(res) {
                if (res && res.success && res.data) {
                    renderJoItemsModal(res.data);
                } else {
                    renderJoItemsModal([]);
                }
            },
            error: function() {
                renderJoItemsModal([]);
            }
        });
    });
});
</script>
@endpush
