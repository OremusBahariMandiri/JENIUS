@extends('layouts.app')

@section('title', 'Edit JO Tramper')

@push('styles')
    <style>
        .joTramperEditPage .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.08);
        }

        .joTramperEditPage .card-header {
            border-radius: 10px 10px 0 0 !important;
            padding: 1rem 1.5rem;
            font-weight: 600;
        }

        .joTramperEditPage .form-control:focus,
        .joTramperEditPage .form-select:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.25);
        }

        .joTramperEditPage .form-label {
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .joTramperEditPage .btn {
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .joTramperEditPage .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .joTramperEditPage .btn-success {
            background-color: var(--primary-green);
            border-color: var(--primary-green);
        }

        .joTramperEditPage .btn-success:hover {
            background-color: var(--dark-green);
            border-color: var(--dark-green);
        }

        .required-field::after {
            content: " *";
            color: #dc3545;
            font-weight: 600;
        }

        /* FLOATING BADGE ALERT */
        .floating-badge-alert {
            position: fixed;
            top: 80px;
            right: 30px;
            z-index: 9999;
            min-width: 250px;
            padding: 15px 20px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            display: none;
            animation: slideInRight 0.4s ease-out;
            backdrop-filter: blur(10px);
        }

        .floating-badge-alert.show {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .floating-badge-alert.alert-saving {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: white;
        }

        .floating-badge-alert.alert-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }

        .floating-badge-alert.alert-error {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
        }

        .floating-badge-alert i {
            font-size: 1.3rem;
        }

        .floating-badge-alert .alert-text {
            flex: 1;
            font-weight: 600;
            font-size: 0.95rem;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(400px);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideOutRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }

            to {
                transform: translateX(400px);
                opacity: 0;
            }
        }

        .floating-badge-alert.hiding {
            animation: slideOutRight 0.4s ease-in;
        }

        /* KURS SECTION */
        .kurs-section {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border-radius: 10px;
            padding: 20px;
            color: white;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

        .kurs-section .form-label {
            color: rgba(255, 255, 255, 0.95);
            font-weight: 600;
            font-size: 0.875rem;
            margin-bottom: 0.25rem;
        }

        .kurs-section .form-control {
            background: rgba(255, 255, 255, 0.95);
            border: none;
            padding: 0.5rem 0.75rem;
            font-weight: 500;
        }

        /* ADD ITEM FORM SECTION */
        .add-item-form-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border: 2px dashed #10b981;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            transition: all 0.3s;
        }

        .add-item-form-section.edit-mode {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            border: 2px solid #3b82f6;
            box-shadow: 0 0 20px rgba(59, 130, 246, 0.3);
        }

        .add-item-form-section h6 {
            color: #2c3e50;
            font-weight: 700;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .add-item-form-section.edit-mode h6 {
            color: #1e40af;
        }

        .add-item-form-section h6 i {
            color: var(--primary-green);
            font-size: 1.2rem;
        }

        .add-item-form-section.edit-mode h6 i {
            color: #3b82f6;
        }

        .add-item-form-section .form-label {
            font-weight: 600;
            color: #2c3e50;
            font-size: 0.875rem;
        }

        .add-item-form-section .form-control,
        .add-item-form-section .form-select {
            border: 2px solid #dee2e6;
            border-radius: 8px;
            padding: 0.6rem 0.75rem;
            transition: all 0.3s;
        }

        .add-item-form-section .form-control:focus,
        .add-item-form-section .form-select:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 0.3rem rgba(16, 185, 129, 0.15);
        }

        .add-item-form-section .currency-group {
            display: flex;
            align-items: stretch;
            gap: 0;
        }

        .add-item-form-section .currency-label {
            background-color: #2c3e50;
            color: white;
            border: 1px solid #2c3e50;
            padding: 0 0.75rem;
            font-size: 0.7rem;
            border-radius: 6px 0 0 6px;
            min-width: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-weight: 600;
            white-space: nowrap;
        }

        .add-item-form-section .currency-input {
            border-radius: 0 6px 6px 0 !important;
            border-left: none !important;
            flex: 1;
        }

        .btn-add-to-table {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            color: white;
            padding: 8px 20px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.875rem;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
            transition: all 0.2s;
            white-space: nowrap;
        }

        .btn-add-to-table:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
            color: white;
        }

        .btn-add-to-table i {
            margin-right: 6px;
        }

        .btn-cancel-edit-style {
            background: linear-gradient(135deg, #9ca3af 0%, #6b7280 100%);
            border: none;
            color: white;
            padding: 8px 20px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.875rem;
            box-shadow: 0 2px 8px rgba(107, 114, 128, 0.3);
            transition: all 0.2s;
            white-space: nowrap;
        }

        .btn-cancel-edit-style:hover {
            background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
            box-shadow: 0 4px 12px rgba(107, 114, 128, 0.4);
            color: white;
        }

        /* TABLE STYLES */
        .table-items {
            width: 100%;
            margin-bottom: 1rem;
            background-color: transparent;
        }

        .table-items thead th {
            background-color: #2c3e50;
            color: white;
            border: 1px solid #2c3e50;
            padding: 12px 10px;
            font-weight: 600;
            font-size: 0.875rem;
            vertical-align: middle;
            text-align: center;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .table-items tbody td {
            border: 1px solid #dee2e6;
            padding: 10px;
            vertical-align: middle;
            background-color: #fff;
            text-align: center;
        }

        .table-items tbody td.num-cell {
            text-align: right;
        }

        .table-items tbody td.item-text-cell,
        .table-items tbody td.category-cell,
        .table-items tbody td.item-number-cell {
            text-align: center;
        }

        .table-items tbody tr:hover {
            background-color: #f8f9fa;
        }

        .table-items .item-number-cell {
            font-weight: 600;
            color: #2c3e50;
            background-color: #ecf0f1 !important;
        }

        .table-items .category-cell {
            background: #e8f5e9 !important;
            color: #2c3e50;
            font-weight: 600;
        }

        .btn-remove-row,
        .btn-edit-row {
            padding: 0.4rem 0.6rem;
            font-size: 0.875rem;
            border-radius: 6px;
            transition: all 0.3s;
        }

        .btn-edit-row {
            background-color: #3b82f6;
            border-color: #3b82f6;
        }

        .btn-edit-row:hover {
            background-color: #2563eb;
            border-color: #2563eb;
            transform: scale(1.1);
            box-shadow: 0 2px 8px rgba(59, 130, 246, 0.4);
        }

        .btn-remove-row:hover {
            transform: scale(1.1);
            box-shadow: 0 2px 8px rgba(220, 53, 69, 0.4);
        }

        .table-footer {
            background: #2c3e50;
            color: white;
            font-weight: 700;
        }

        .table-footer td {
            padding: 15px 10px;
            font-size: 0.95rem;
        }

        .currency-group-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 5px;
        }

        .currency-label-footer {
            background-color: #2c3e50;
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 0.2rem 0.5rem;
            font-size: 0.78rem;
            border-radius: 4px;
            min-width: 42px;
            text-align: center;
            font-weight: 600;
        }

        .value-footer {
            flex: 1;
            color: #000;
            font-weight: 600;
            font-size: 0.88rem;
            padding-right: 0;
            text-align: right;
        }

        .currency-group-cell { display: flex; align-items: center; gap: 5px; }
        .currency-label-cell { background-color: #e9ecef; color: #495057; border: 1px solid #ced4da; padding: 0.2rem 0.5rem; font-size: 0.78rem; border-radius: 4px; min-width: 42px; text-align: center; font-weight: 600; white-space: nowrap; }
        .value-cell { flex: 1; text-align: right; font-weight: 600; font-size: 0.88rem; color: #2c3e50; }
        .no-items-row td {
            text-align: center;
            padding: 50px 20px;
            color: #6c757d;
            background: #f8f9fa !important;
        }

        /* FINAL SAVE */
        /* Remove layout bottom padding so sticky bar is truly last */
        main.content {
            padding-bottom: 0 !important;
        }

        .final-save-section {
            position: sticky;
            bottom: 0;
            background: white;
            padding: 20px;
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.1);
            border-radius: 12px 12px 0 0;
            margin-top: 20px;
            z-index: 100;
        }

        .btn-final-save {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            color: white;
            padding: 15px 40px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1.1rem;
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
            transition: all 0.3s;
        }

        .btn-final-save:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.5);
            color: white;
        }

        .btn-final-save i {
            margin-right: 10px;
        }

        .btn-final-back {
            background: linear-gradient(135deg, #868686 0%, #5e5e5e 100%);
            border: none;
            color: white;
            padding: 15px 40px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1.1rem;
            box-shadow: 0 6px 20px rgba(27, 27, 27, 0.4);
            transition: all 0.3s;
        }

        .btn-final-back:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(49, 49, 49, 0.5);
            color: white;
        }

        .btn-final-back i {
            margin-right: 10px;
        }

        /* Rows added from LPJ — blue tint */
        .joTramperEditPage .table-items tbody tr.row-from-lpj td {
            background: #eff6ff !important;
        }

        .joTramperEditPage .table-items tbody tr.row-from-lpj:hover td {
            background: #dbeafe !important;
        }

        .joTramperEditPage .table-items tbody tr.row-from-lpj .category-cell {
            background: #dbeafe !important;
        }

        .joTramperEditPage .table-items tbody tr.row-from-lpj .item-number-cell {
            background: #dbeafe !important;
        }

        /* LPJ origin note */
        .lpj-origin-note {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 10px;
            padding: 8px 14px;
            background: #eff6ff;
            border-radius: 8px;
            border-left: 3px solid #3b82f6;
            font-size: .8rem;
            color: #1e40af;
        }
    </style>
@endpush

@section('content')
    <!-- FLOATING BADGE ALERT -->
    <div id="floatingBadgeAlert" class="floating-badge-alert">
        <i class="fas fa-circle-notch fa-spin" id="alertIcon"></i>
        <div class="alert-text" id="alertText">Processing...</div>
    </div>

    <div class="container-fluid joTramperEditPage">
        <div class="row">
            <div class="col-lg-12">

                <!-- Page Header Card -->
                <div class="card shadow mb-4">
                    <div class="card-header text-black d-flex justify-content-between align-items-center"
                        style="background-color: #d1fae5">
                        <span class="fw-bold"><i class="fas fa-edit me-2"></i>Edit JO Tramper</span>
                    </div>
                </div>

                <!-- Hidden State -->
                <input type="hidden" id="current_jo_tramper_id" value="{{ $joTramper->id_jo_tram }}">

                <form id="joTramperForm">
                    @csrf

                    <!-- JO Tramper Info Card -->
                    <div class="card shadow mb-4">
                        <div class="card-header text-black" style="background-color: #d1fae5">
                            <h6 class="mb-0"><i class="fas fa-ship me-2"></i>JO Tramper Information</h6>
                        </div>
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">No. JO</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-success text-white">
                                            <i class="fas fa-file-alt"></i>
                                        </span>
                                        <input type="text" class="form-control fw-bold"
                                            value="{{ $joTramper->no_jo_tram ?? '-' }}" readonly
                                            style="background-color:#e9ecef; color:#2c3e50; letter-spacing:1px;">
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required-field">JO Date</label>
                                    <input type="date" name="tgl_jo_tram" id="tgl_jo_tram" class="form-control"
                                        value="{{ $joTramper->tgl_jo_tram ? $joTramper->tgl_jo_tram->format('Y-m-d') : '' }}">
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label required-field">Customer</label>
                                    <select name="id_md_cust" id="id_md_cust" class="form-select select2"
                                        data-placeholder="Search Customer...">
                                        <option value=""></option>
                                        @foreach ($customers as $customer)
                                            <option value="{{ $customer->id_md_cust }}"
                                                {{ $joTramper->id_md_cust == $customer->id_md_cust ? 'selected' : '' }}>
                                                {{ $customer->customer }}
                                                @if ($customer->no_customer)
                                                    ({{ $customer->no_customer }})
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required-field">Port</label>
                                    <select name="id_md_port" id="id_md_port" class="form-select select2"
                                        data-placeholder="Search Port...">
                                        <option value=""></option>
                                        @foreach ($ports as $port)
                                            <option value="{{ $port->id_md_port }}"
                                                {{ $joTramper->id_md_port == $port->id_md_port ? 'selected' : '' }}>
                                                {{ $port->name_port }}
                                                @if ($port->no_port)
                                                    ({{ $port->no_port }})
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Vessel</label>
                                    <select name="id_md_vessel" id="id_md_vessel" class="form-select select2"
                                        data-placeholder="Search Vessel...">
                                        <option value=""></option>
                                        @foreach ($vessels as $vessel)
                                            <option value="{{ $vessel->id_md_vessel }}"
                                                {{ $joTramper->id_md_vessel == $vessel->id_md_vessel ? 'selected' : '' }}>
                                                {{ $vessel->vessel_name }}
                                                @if ($vessel->no_imo)
                                                    (IMO: {{ $vessel->no_imo }})
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required-field">Start Date</label>
                                    <input type="date" name="date_start" id="date_start" class="form-control"
                                        value="{{ $joTramper->date_start ? $joTramper->date_start->format('Y-m-d') : '' }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required-field">End Date</label>
                                    <input type="date" name="date_end" id="date_end" class="form-control"
                                        value="{{ $joTramper->date_end ? $joTramper->date_end->format('Y-m-d') : '' }}">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required-field">Title</label>
                                <input type="text" name="title" id="title" class="form-control"
                                    value="{{ $joTramper->title }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Note</label>
                                <textarea name="note" id="note" class="form-control" rows="3">{{ $joTramper->note }}</textarea>
                            </div>

                            <!-- Save Header Button -->
                            <div class="d-flex justify-content-end">
                                <button type="button" class="btn btn-success" id="btnSaveHeader">
                                    <i class="fas fa-save me-1"></i> Update
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- JO Tramper Items Card -->
                    <div class="card shadow mb-4" id="itemsCard">
                        <div class="card-header text-black" style="background-color: #d1fae5">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center gap-2">
                                    <h6 class="mb-0"><i class="fas fa-list me-2"></i>JO Tramper Items</h6>
                                    <button type="button" id="btnCopyItems" class="btn btn-sm fw-semibold"
                                        style="background:#0ea5e9;color:#fff;border:none;border-radius:8px;padding:5px 14px;font-size:.8rem;">
                                        <i class="fas fa-copy me-1"></i>Copy from Other JO
                                    </button>
                                    <button type="button" id="btnEditAllItems" class="btn btn-sm fw-semibold"
                                        style="background:#f59e0b;color:#fff;border:none;border-radius:8px;padding:5px 14px;font-size:.8rem;">
                                        <i class="fas fa-table me-1"></i>Edit All Items
                                    </button>

                                </div>
                                <!-- KURS SECTION -->
                                <div class="kurs-section d-flex gap-3 align-items-center mb-0"
                                    style="padding: 10px 15px;">
                                    <div>
                                        <label class="form-label mb-1">Kurs Date</label>
                                        @php
                                            $firstItem = $joTramper->items->first();
                                            $defaultDate =
                                                $firstItem && $firstItem->tgl_kurs_usd
                                                    ? $firstItem->tgl_kurs_usd->format('Y-m-d\TH:i')
                                                    : '';
                                        @endphp
                                        <input type="datetime-local" id="global_tgl_kurs_usd"
                                            class="form-control form-control-sm" value="{{ $defaultDate }}"
                                            style="min-width: 190px;">
                                    </div>
                                    <div>
                                        <label class="form-label mb-1">Kurs Rate</label>
                                        @php $defaultKurs = $firstItem && $firstItem->kurs_usd ? $firstItem->kurs_usd : 0; @endphp
                                        <input type="text" id="global_kurs_usd_display"
                                            class="form-control form-control-sm"
                                            value="{{ $defaultKurs > 0 ? number_format($defaultKurs, 2, ',', '.') : '' }}"
                                            style="min-width: 130px;">
                                        <input type="hidden" id="global_kurs_usd" value="{{ $defaultKurs }}">
                                    </div>
                                    <div class="align-self-end">
                                        <button type="button" id="btnSyncKurs" class="btn btn-warning btn-sm fw-semibold" style="white-space:nowrap;">
                                            <i class="fas fa-sync-alt me-1"></i>Sync Kurs
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-4">

                            <!-- ADD ITEM FORM SECTION -->
                            <div class="add-item-form-section" id="addItemFormSection">
                                <h6 id="formSectionTitle">
                                    <i class="fas fa-plus-square"></i> Add New Item
                                </h6>

                                <!-- Hidden field for edit mode -->
                                <input type="hidden" id="editing_item_id" value="">

                                <div class="row">
                                    <!-- Category -->
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label required-field">Category</label>
                                        <select id="input_category" class="form-select select2"
                                            data-placeholder="Select Category" data-allow-clear="false">
                                            <option value=""></option>
                                            @foreach ($invoices->groupBy('invoice_ctg') as $category => $invoiceGroup)
                                                <option value="{{ $category }}">{{ $category }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Item -->
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label required-field">Item</label>
                                        <select id="input_item" class="form-select select2" disabled
                                            data-placeholder="Select category first" data-allow-clear="false">
                                            <option value=""></option>
                                        </select>
                                    </div>

                                    <!-- Note -->
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">Note (Optional)</label>
                                        <textarea id="input_note" class="form-control" rows="5" placeholder="Add notes for this item..."></textarea>
                                    </div>

                                    <!-- Income (IDR) -->
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Income (IDR)</label>
                                        <div class="currency-group">
                                            <span class="currency-label">IDR</span>
                                            <input type="text" id="input_pendapatan_idr"
                                                class="form-control currency-input">
                                        </div>
                                    </div>

                                    <!-- Income (USD) -->
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Income (USD)</label>
                                        <div class="currency-group">
                                            <span class="currency-label">USD</span>
                                            <input type="text" id="input_pendapatan_usd"
                                                class="form-control currency-input">
                                        </div>
                                    </div>

                                    <!-- Selling Price (Auto Calculate) -->
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Selling Price (IDR)</label>
                                        <div class="currency-group">
                                            <span class="currency-label">IDR</span>
                                            <input type="text" id="input_harga_jual"
                                                class="form-control currency-input" readonly
                                                style="background-color:#fff;">
                                        </div>
                                    </div>

                                    <!-- HPP -->
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">HPP (Ops Costs)</label>
                                        <div class="currency-group">
                                            <span class="currency-label">IDR</span>
                                            <input type="text" id="input_hpp" class="form-control currency-input">
                                        </div>
                                    </div>

                                    <!-- Buttons -->
                                    <div class="col-md-12 mb-3 d-flex gap-2 justify-content-end">
                                        <button type="button" class="btn btn-add-to-table" id="btnAddToTable">
                                            <i class="fas fa-arrow-down"></i> Add to Table
                                        </button>
                                        <button type="button" class="btn btn-cancel-edit-style" id="btnCancelEdit"
                                            style="display: none;">
                                            <i class="fas fa-times"></i> Cancel Edit
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- TABLE DISPLAY -->
                            <div class="table-responsive">
                                <table class="table table-items table-bordered">
                                    <thead>
                                        <tr>
                                            <th style="width:5%;">No</th>
                                            <th style="width:13%;">Category</th>
                                            <th style="width:13%;">Item</th>
                                            <th style="width:12%;">Income (IDR)</th>
                                            <th style="width:12%;">Income (USD)</th>
                                            <th style="width:12%;">Selling Price (IDR)</th>
                                            <th style="width:12%;">HPP (Ops Costs)</th>
                                            <th style="width:11%;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="itemsTableBody">
                                        @if ($joTramper->items->count() > 0)
                                            @php
                                                $groupedItems = $joTramper->items->groupBy(
                                                    fn($i) => $i->invoice->invoice_ctg,
                                                );
                                                $globalIndex = 1;
                                                $hasLpjItems = false;
                                            @endphp
                                            @foreach ($groupedItems as $category => $items)
                                                @foreach ($items as $index => $item)
                                                    @php
                                                        $isFromLpj = !empty($item->origin_lpj_tram);
                                                        if ($isFromLpj) {
                                                            $hasLpjItems = true;
                                                        }
                                                    @endphp
                                                    <tr class="item-row {{ $isFromLpj ? 'row-from-lpj' : '' }}"
                                                        data-item-id="{{ $item->id_jo_tram_item }}"
                                                        data-invoice-id="{{ $item->id_md_invoice }}"
                                                        data-category="{{ $item->invoice->invoice_ctg }}"
                                                        data-item-text="{{ $item->invoice->invoice_typ }}"
                                                        data-kurs-usd="{{ $item->kurs_usd ?? 0 }}"
                                                        data-kurs-date="{{ $item->tgl_kurs_usd ?? '' }}"
                                                        data-item-number="{{ $globalIndex }}"
                                                        data-origin-lpj="{{ $item->origin_lpj_tram ?? '' }}">
                                                        <td class="item-number-cell">{{ $globalIndex }}</td>
                                                        @if ($index === 0)
                                                            <td class="category-cell" rowspan="{{ $items->count() }}">
                                                                {{ $category }}</td>
                                                        @endif
                                                        <td class="item-text-cell text-start">
                                                            <span class="fw-semibold"
                                                                style="color:#2c3e50;">{{ $item->invoice->invoice_typ }}</span>
                                                            @if ($isFromLpj)
                                                                <span class="badge ms-1"
                                                                    style="background:#3b82f6; font-size:.65rem;">From
                                                                    LPJ</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <div class="currency-group-cell">
                                                                <span class="currency-label-cell">IDR</span>
                                                                <span class="value-cell">{{ number_format($item->pendapatan_idr, 2, ',', '.') }}</span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="currency-group-cell">
                                                                <span class="currency-label-cell">USD</span>
                                                                <span class="value-cell">{{ number_format($item->pendapatan_usd, 2, ',', '.') }}</span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="currency-group-cell">
                                                                <span class="currency-label-cell">IDR</span>
                                                                <span class="value-cell">{{ number_format($item->hargajual_idr, 2, ',', '.') }}</span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="currency-group-cell">
                                                                <span class="currency-label-cell">IDR</span>
                                                                <span class="value-cell">{{ number_format($item->hpp_ops, 2, ',', '.') }}</span>
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            <button type="button"
                                                                class="btn btn-primary btn-sm btn-edit-row me-1"
                                                                onclick="editItem('{{ $item->id_jo_tram_item }}')">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            <button type="button"
                                                                class="btn btn-danger btn-sm btn-remove-row"
                                                                onclick="removeItem(this, '{{ $item->id_jo_tram_item }}')">
                                                                <i class="fas fa-trash-alt"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                    @php $globalIndex++; @endphp
                                                @endforeach
                                            @endforeach
                                        @else
                                            <tr class="no-items-row">
                                                <td colspan="8">
                                                    <i class="fas fa-inbox fa-4x mb-3 d-block text-muted"></i>
                                                    <p class="mb-0 fw-bold">No data available</p>
                                                    <small class="text-muted">Fill the form above and click "Add to
                                                        Table"</small>
                                                </td>
                                            </tr>
                                        @endif
                                    </tbody>

                                    {{-- TAX ROWS --}}
                                    <tbody id="taxTableBody">
                                        @foreach($pajakItems as $pi)
                                        @php
                                            $allTaxRowNumber = ($globalIndex ?? 1) + $loop->index;
                                        @endphp
                                        <tr class="tax-row"
                                            data-tax-id="{{ $pi->id_jo_tram_pajak }}"
                                            data-raw="{{ $pi->nominal_pajak }}"
                                            data-raw-hpp="{{ $pi->nominal_pajak_hpp }}"
                                            data-include-selling="{{ $pi->include_selling ? 1 : 0 }}"
                                            data-include-hpp="{{ $pi->include_hpp ? 1 : 0 }}">
                                            <td class="item-number-cell text-center">{{ $allTaxRowNumber }}</td>
                                            <td class="category-cell" style="background:#fffbea !important; color:#92400e;">Tax</td>
                                            <td class="item-text-cell text-start">
                                                <span class="fw-semibold" style="color:#2c3e50;">{{ $pi->nama_pajak }}</span>
                                                <small class="text-muted ms-1">({{ $pi->persentase }}%)</small>
                                            </td>
                                            <td>
                                                <div class="currency-group-cell">
                                                    <span class="currency-label-cell">IDR</span>
                                                    <span class="value-cell">0,00</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="currency-group-cell">
                                                    <span class="currency-label-cell">USD</span>
                                                    <span class="value-cell">0,00</span>
                                                </div>
                                            </td>
                                            <td class="tax-selling">
                                                @if($pi->include_selling)
                                                    <div class="currency-group-cell">
                                                        <span class="currency-label-cell">IDR</span>
                                                        <span class="value-cell">{{ number_format($pi->nominal_pajak, 2, ',', '.') }}</span>
                                                    </div>
                                                @else
                                                    <div class="currency-group-cell">
                                                        <span class="currency-label-cell">IDR</span>
                                                        <span class="value-cell">0,00</span>
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="tax-hpp">
                                                @if($pi->include_hpp)
                                                    <div class="currency-group-cell">
                                                        <span class="currency-label-cell">IDR</span>
                                                        <span class="value-cell">{{ number_format($pi->nominal_pajak_hpp, 2, ',', '.') }}</span>
                                                    </div>
                                                @else
                                                    <div class="currency-group-cell">
                                                        <span class="currency-label-cell">IDR</span>
                                                        <span class="value-cell">0,00</span>
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-primary btn-sm btn-edit-row btn-edit-tax me-1"
                                                    onclick="editTax('{{ $pi->id_jo_tram_pajak }}', '{{ $pi->id_md_pajak }}', '{{ addslashes($pi->nama_pajak) }}', {{ $pi->include_selling ? 1 : 0 }}, {{ $pi->include_hpp ? 1 : 0 }}, {{ $pi->persentase }}, {{ $pi->nominal_pajak }}, {{ $pi->nominal_pajak_hpp }})" title="Edit Tax">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-danger btn-sm btn-remove-row"
                                                    onclick="deleteTax(this, '{{ $pi->id_jo_tram_pajak }}')" title="Remove Tax">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>

                                    <tfoot class="table-footer">
                                        <tr>
                                            <td colspan="3" class="text-end"><strong>GRAND TOTAL</strong></td>
                                            <td>
                                                <div class="currency-group-footer"><span
                                                        class="currency-label-footer">IDR</span><span class="value-footer"
                                                        id="footerTotalIDR">0,00</span></div>
                                            </td>
                                            <td>
                                                <div class="currency-group-footer"><span
                                                        class="currency-label-footer">USD</span><span class="value-footer"
                                                        id="footerTotalUSD">0,00</span></div>
                                            </td>
                                            <td>
                                                <div class="currency-group-footer"><span
                                                        class="currency-label-footer">IDR</span><span class="value-footer"
                                                        id="footerTotalSelling">0,00</span></div>
                                            </td>
                                            <td>
                                                <div class="currency-group-footer"><span
                                                        class="currency-label-footer">IDR</span><span class="value-footer"
                                                        id="footerTotalHPP">0,00</span></div>
                                            </td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                                <div class="lpj-origin-note mt-2" id="lpjOriginNote"
                                    style="{{ isset($hasLpjItems) && $hasLpjItems ? '' : 'display:none;' }}">
                                    <i class="fas fa-info-circle" style="color:#3b82f6; flex-shrink:0;"></i>
                                    <span>Rows highlighted in <strong>blue</strong> are items that were added from an LPJ
                                        page.</span>
                                </div>

                                {{-- TAX INPUT PANEL --}}
                                <div id="taxInputPanel" class="mt-3 p-3 rounded-3" style="background:#fffbf0; border:1px solid #ffc107;">
                                    {{-- Row 1: Tax Type full width --}}
                                    <div class="row mb-2">
                                        <div class="col-12">
                                            <label class="form-label form-label-sm fw-semibold mb-1" style="color:#856404;">
                                                <i class="fas fa-percent me-1"></i> Tax Type
                                            </label>
                                            <select id="selectTax" class="form-select form-select-sm">
                                                <option value="">-- Select Tax --</option>
                                            </select>
                                        </div>
                                    </div>
                                    {{-- Row 2: Include boxes (4 col each) + Add button --}}
                                    <div class="row g-2 align-items-center">
                                        {{-- Include Selling --}}
                                        <div class="col-4">
                                            <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-2 h-100" style="background:#fffdf0; border:1px solid #ffe08a;">
                                                <div class="form-check mb-0 flex-shrink-0">
                                                    <input class="form-check-input" type="checkbox" id="taxIncludeSelling" checked>
                                                    <label class="form-check-label fw-semibold" for="taxIncludeSelling" style="font-size:0.82rem; color:#856404;">
                                                        Include in <span style="color:#2e7d32;">Selling</span>
                                                    </label>
                                                </div>
                                                <div id="wrapTaxAmountSelling" class="input-group input-group-sm flex-nowrap" style="min-width:0;">
                                                    <span class="input-group-text" style="font-size:0.75rem;">IDR</span>
                                                    <input type="text" id="taxAmount" class="form-control text-end fw-bold" readonly
                                                        style="background:#f0fff4; color:#2e7d32; font-size:0.82rem; min-width:0;">
                                                </div>
                                            </div>
                                        </div>
                                        {{-- Include HPP --}}
                                        <div class="col-4">
                                            <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-2 h-100" style="background:#fff8f0; border:1px solid #ffd0a0;">
                                                <div class="form-check mb-0 flex-shrink-0">
                                                    <input class="form-check-input" type="checkbox" id="taxIncludeHpp">
                                                    <label class="form-check-label fw-semibold" for="taxIncludeHpp" style="font-size:0.82rem; color:#7b3f00;">
                                                        Include in <span style="color:#c0392b;">HPP</span>
                                                    </label>
                                                </div>
                                                <div id="wrapTaxAmountHpp" class="input-group input-group-sm flex-nowrap" style="min-width:0; display:none !important;">
                                                    <span class="input-group-text" style="font-size:0.75rem;">IDR</span>
                                                    <input type="text" id="taxAmountHpp" class="form-control text-end fw-bold" readonly
                                                        style="background:#fff0e8; color:#c0392b; font-size:0.82rem; min-width:0;">
                                                </div>
                                            </div>
                                        </div>
                                        {{-- Add Tax Button --}}
                                        <div class="col-4 d-flex align-items-center gap-2">
                                            <input type="hidden" id="editingTaxId" value="">
                                            <input type="hidden" id="editingTaxPersentase" value="">
                                            <button type="button" class="btn btn-warning btn-sm fw-bold flex-grow-1" id="addTaxBtn" style="height:36px;">
                                                <i class="fas fa-plus me-1"></i>Add Tax to Table
                                            </button>
                                            <button type="button" class="btn btn-secondary btn-sm fw-bold" id="cancelEditTaxBtn" style="height:36px; display:none;">
                                                <i class="fas fa-times me-1"></i>Cancel
                                            </button>
                                        </div>
                                    </div>
                                {{-- END TAX INPUT PANEL --}}
                            </div>

                            <div class="d-flex justify-content-end mt-2">
                                <button type="button" class="btn btn-danger" id="resetAllBtn">
                                    <i class="fas fa-trash-alt me-1"></i>Reset All Items
                                </button>
                            </div>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- FINAL SAVE SECTION -->
    <div class="final-save-section">
        <div class="d-flex justify-content-between align-items-center">
            <div></div>
            <div class="d-flex gap-2">
                <a href="{{ route('jo-tramper.export-pdf', $joTramper->id_jo_tram) }}" target="_blank"
                    class="btn"
                    style="padding:15px 40px; border-radius:12px; font-weight:700; font-size:1.1rem; border-color:red; background-color:rgb(255, 237, 237); color:red">
                    <i class="fas fa-file-pdf me-2"></i> Generate JO
                </a>
                <a href="{{ route('jo-tramper.index') }}" class="btn btn-final-back">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        // ── GLOBAL: editTax ──
        function editTax(taxId, pajakId, namaP, incSell, incHpp, persentase, nominalJual, nominalHpp) {
            $('#editingTaxId').val(taxId);
            $('#editingTaxPersentase').val(parseFloat(persentase) || 0);
            if ($('#selectTax').find('option[value="' + pajakId + '"]').length === 0) {
                var $opt = new Option(namaP, pajakId, true, true);
                $('#selectTax').append($opt);
            }
            $('#selectTax').val(pajakId).trigger('change');
            setTimeout(function() {
                $('#taxIncludeSelling').prop('checked', incSell == 1);
                $('#taxIncludeHpp').prop('checked', incHpp == 1);
                if (incSell == 1) {
                    $('#wrapTaxAmountSelling').css('display', 'flex');
                    $('#taxAmount').val((typeof formatNumber === 'function') ? formatNumber(parseFloat(nominalJual) || 0) : (parseFloat(nominalJual) || 0));
                } else {
                    $('#wrapTaxAmountSelling').hide();
                    $('#taxAmount').val('');
                }
                if (incHpp == 1) {
                    $('#wrapTaxAmountHpp').css('display', 'flex');
                    $('#taxAmountHpp').val((typeof formatNumber === 'function') ? formatNumber(parseFloat(nominalHpp) || 0) : (parseFloat(nominalHpp) || 0));
                } else {
                    $('#wrapTaxAmountHpp').hide();
                    $('#taxAmountHpp').val('');
                }
            }, 50);
            $('#addTaxBtn').removeClass('btn-warning').addClass('btn-success')
                .html('<i class="fas fa-save me-1"></i>Update Tax');
            $('#cancelEditTaxBtn').show();
            $('html, body').animate({ scrollTop: $('#selectTax').offset().top - 150 }, 300);
        }

        // ── GLOBAL: deleteTax — harus di luar document.ready agar onclick bisa memanggil ──
        function deleteTax(btn, id) {
            var row = $(btn).closest('tr');
            var destroyUrl = '/data/jo-tramper/pajak/destroy/' + id;
            var csrf = '{{ csrf_token() }}';
            Swal.fire({
                title: 'Remove Tax?',
                text: 'This tax entry will be removed.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Remove',
                cancelButtonText: 'Cancel'
            }).then(function(result) {
                if (!result.isConfirmed) return;
                $.ajax({
                    url: destroyUrl,
                    type: 'POST',
                    data: { _method: 'DELETE', _token: csrf },
                    headers: { 'X-CSRF-TOKEN': csrf },
                    success: function(res) {
                        if (res.success) {
                            row.remove();
                            var baseCount = $('.item-row').length;
                            $('#taxTableBody tr.tax-row').each(function(i) {
                                $(this).find('td:first').text(baseCount + i + 1);
                            });
                            if (typeof updateGrandTotal === 'function') updateGrandTotal();
                            Swal.fire({ icon: 'success', title: 'Removed', text: 'Tax entry removed.', timer: 1200, showConfirmButton: false });
                        } else {
                            Swal.fire({ icon: 'error', title: 'Failed', text: res.message || 'Could not remove this tax entry.' });
                        }
                    },
                    error: function(xhr) {
                        var err = xhr.responseJSON;
                        Swal.fire({ icon: 'error', title: 'Failed', text: err && err.message ? err.message : 'Could not remove this tax entry.' });
                    }
                });
            });
        }
    </script>
    <script>
        // ========================================
        // GLOBAL VARIABLES
        // ========================================
        const currentJoTramperId = '{{ $joTramper->id_jo_tram }}';
        const checkRelationsUrl = '{{ route('jo-tramper.item.check-relations', ':id') }}';
        const destroyItemUrl = '/data/jo-tramper/item/destroy/:id';
        let globalItemNumber = {{ $joTramper->items->count() }};

        const invoicesByCategory = {
            @foreach ($invoices->groupBy('invoice_ctg') as $category => $invoiceGroup)
                '{{ $category }}': [
                    @foreach ($invoiceGroup as $invoice)
                        {
                            id: '{{ $invoice->id_md_invoice }}',
                            type: '{{ $invoice->invoice_typ }}',
                            note: {!! json_encode($invoice->note ?? '') !!},
                        },
                    @endforeach
                ],
            @endforeach
        };

        // ========================================
        // FLOATING BADGE ALERT
        // ========================================
        function showFloatingAlert(type, message) {
            const alert = $('#floatingBadgeAlert');
            const icon = $('#alertIcon');
            const text = $('#alertText');

            alert.removeClass('alert-saving alert-success alert-error hiding');

            switch (type) {
                case 'saving':
                    alert.addClass('alert-saving');
                    icon.attr('class', 'fas fa-circle-notch fa-spin');
                    break;
                case 'success':
                    alert.addClass('alert-success');
                    icon.attr('class', 'fas fa-check-circle');
                    break;
                case 'error':
                    alert.addClass('alert-error');
                    icon.attr('class', 'fas fa-exclamation-circle');
                    break;
            }

            text.text(message);
            alert.addClass('show');

            if (type === 'success' || type === 'error') {
                setTimeout(hideFloatingAlert, 3000);
            }
        }

        function hideFloatingAlert() {
            const alert = $('#floatingBadgeAlert');
            alert.addClass('hiding');
            setTimeout(() => alert.removeClass('show hiding'), 400);
        }

        // ========================================
        // RUPIAH FORMATTING
        // ========================================
        function formatRupiah(value) {
            let number = value.replace(/[^\d,]/g, '').replace(/\./g, '');
            if (!number) return '';
            let [int, dec] = number.split(',');
            if (dec !== undefined && dec.length > 2) dec = dec.substring(0, 2);
            int = int.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            return (dec !== undefined) ? int + ',' + dec : int + ',00';
        }

        function parseRupiah(value) {
            if (!value) return 0;
            return parseFloat(value.toString().replace(/\./g, '').replace(',', '.')) || 0;
        }

        function formatNumber(amount) {
            return Number(amount).toLocaleString('id-ID', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function setupRupiahInput(input) {
            input.addEventListener('input', function() {
                const cursorPos = this.selectionStart;
                const before = this.value.substring(0, cursorPos);
                this.value = formatRupiah(this.value);

                if (!before.includes(',')) {
                    const digits = before.replace(/\D/g, '').length;
                    let pos = 0,
                        cnt = 0;
                    for (let i = 0; i < this.value.length; i++) {
                        if (/\d/.test(this.value[i]) && ++cnt === digits) {
                            pos = i + 1;
                            break;
                        }
                    }
                    this.setSelectionRange(pos, pos);
                } else {
                    const cp = this.value.indexOf(',');
                    const dec = (before.split(',')[1] || '').length;
                    const np = cp + 1 + Math.min(dec, 2);
                    this.setSelectionRange(np, np);
                }
            });

            input.addEventListener('blur', function() {
                if (!this.value) return;
                if (!this.value.includes(',')) {
                    this.value += ',00';
                } else {
                    const p = this.value.split(',');
                    if (!p[1] || p[1].length === 0) this.value = p[0] + ',00';
                    else if (p[1].length < 2) this.value = p[0] + ',' + p[1].padEnd(2, '0');
                }
            });
        }

        // Setup all rupiah inputs
        ['global_kurs_usd_display', 'input_pendapatan_idr', 'input_pendapatan_usd', 'input_hpp'].forEach(id => {
            const el = document.getElementById(id);
            if (el) setupRupiahInput(el);
        });

        // ========================================
        // AUTO-CALCULATE Selling Price
        // ========================================
        function calculateHargaJual() {
            const kursRate = parseRupiah($('#global_kurs_usd_display').val());
            const idrValue = parseRupiah($('#input_pendapatan_idr').val());
            const usdValue = parseRupiah($('#input_pendapatan_usd').val());

            let hargaJual = 0;
            if (idrValue > 0) {
                hargaJual = idrValue;
            } else if (usdValue > 0 && kursRate > 0) {
                hargaJual = usdValue * kursRate;
            }

            $('#input_harga_jual').val(formatRupiah(hargaJual.toFixed(2).replace('.', ',')));

            // Re-validasi HPP setiap kali selling price berubah
            validateHPP();
        }

        function validateHPP(clamp = false) {
            const hargaJual = parseRupiah($('#input_harga_jual').val());
            const hpp = parseRupiah($('#input_hpp').val());
            const hppInput = document.getElementById('input_hpp');

            if (hargaJual <= 0) return;

            if (hpp > hargaJual) {
                hppInput.style.borderColor = '#dc3545';
                hppInput.style.boxShadow = '0 0 0 0.2rem rgba(220,53,69,0.25)';

                if (!document.getElementById('hpp-warning')) {
                    const warning = document.createElement('small');
                    warning.id = 'hpp-warning';
                    warning.style.color = '#dc3545';
                    warning.style.fontWeight = '600';
                    warning.innerHTML =
                        '<i class="fas fa-exclamation-triangle me-1"></i>HPP must not exceed Selling Price (' + $(
                            '#input_harga_jual').val() + ')';
                    hppInput.closest('.currency-group').after(warning);
                }

                if (clamp) {
                    $('#input_hpp').val($('#input_harga_jual').val());
                    hppInput.style.borderColor = '';
                    hppInput.style.boxShadow = '';
                    const warn = document.getElementById('hpp-warning');
                    if (warn) warn.remove();
                }
            } else {
                hppInput.style.borderColor = '';
                hppInput.style.boxShadow = '';
                const warn = document.getElementById('hpp-warning');
                if (warn) warn.remove();
            }
        }

        $('#input_pendapatan_idr').on('input', function() {
            if (parseRupiah($(this).val()) > 0) $('#input_pendapatan_usd').val('');
            calculateHargaJual();
        });

        $('#input_pendapatan_usd').on('input', function() {
            if (parseRupiah($(this).val()) > 0) $('#input_pendapatan_idr').val('');
            calculateHargaJual();
        });

        $('#input_hpp').on('input', function() {
            validateHPP();
        });

        $('#input_hpp').on('blur', function() {
            validateHPP(true);
        });

        $('#global_kurs_usd_display').on('input', function() {
            $('#global_kurs_usd').val(parseRupiah($(this).val()));
            calculateHargaJual();
        });

        // Track committed kurs (the kurs currently saved to all existing USD items)
        // SYNC KURS BUTTON
        $('#btnSyncKurs').on('click', function() {
            const newKurs = parseRupiah($('#global_kurs_usd_display').val()) || 0;
            const newDate = $('#global_tgl_kurs_usd').val() || null;

            if (!newKurs) {
                Swal.fire({ icon: 'warning', title: 'Kurs Empty', text: 'Please fill in the Kurs Rate first.', confirmButtonColor: '#6c757d' });
                return;
            }

            const usdItems = [];
            $('#itemsTableBody tr.item-row').each(function() {
                const usdVal = parseFloat($(this).data('pendapatan-usd')) || 0;
                if (usdVal > 0) usdItems.push($(this).data('item-id'));
            });

            if (!usdItems.length) {
                Swal.fire({ icon: 'info', title: 'No USD Items', text: 'There are no items with USD revenue to sync.', confirmButtonColor: '#6c757d' });
                return;
            }

            Swal.fire({
                title: 'Sync Exchange Rate?',
                html: `All USD items will be updated to <strong>IDR ${formatNumber(newKurs)}</strong> and selling prices will be recalculated.`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#f0a500',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-sync-alt me-1"></i>Yes, Sync All',
                cancelButtonText: 'Cancel'
            }).then(function(result) {
                if (!result.isConfirmed) return;
                syncAllUsdItemsKurs(newKurs, newDate);
            });
        });

        let _committedKurs = parseRupiah($('#global_kurs_usd_display').val()) || 0;

        // Helper: sync all USD items to new kurs then recalc tax + update DOM
        function syncAllUsdItemsKurs(newKurs, kursDate) {
            return $.ajax({
                url: `/data/jo-tramper/items/update-kurs-all/${currentJoTramperId}`,
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                data: { kurs_usd: newKurs, tgl_kurs_usd: kursDate }
            }).then(function(res) {
                if (!res || !res.success) return;
                if (res.updated && res.updated.length) {
                    res.updated.forEach(function(u) {
                        const $row = $(`.item-row[data-item-id="${u.id}"]`);
                        if ($row.length) {
                            const hasCat = $row.find('.category-cell').length > 0;
                            const off = hasCat ? 0 : -1;
                            $row.find('td').eq(5 + off).find('.value-cell').text(formatNumber(u.hargajual_idr));
                        }
                    });
                    updateGrandTotal();
                }
                return $.ajax({
                    url: `/data/jo-tramper/pajak/recalc/${currentJoTramperId}`,
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
                });
            }).then(function(res) {
                if (!res || !res.success || !res.items) return;
                res.items.forEach(function(p) {
                    const $row = $(`#taxTableBody tr.tax-row[data-tax-id="${p.id}"]`);
                    if ($row.length) {
                        if (p.include_selling) {
                            $row.find('.tax-selling').html('<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">' + formatNumber(p.nominal_pajak) + '</span></div>');
                        }
                        if (p.include_hpp) {
                            $row.find('.tax-hpp').html('<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">' + formatNumber(p.nominal_pajak_hpp) + '</span></div>');
                        }
                        $row.attr('data-raw', p.nominal_pajak).attr('data-raw-hpp', p.nominal_pajak_hpp);
                    }
                });
                updateGrandTotal();
                _committedKurs = newKurs;
            });
        }

        // ========================================
        // CATEGORY DROPDOWN CHANGE
        // ========================================
        $('#input_category').on('change', function() {
            const category = $(this).val();
            const itemSelect = $('#input_item');

            if (!category) {
                itemSelect.prop('disabled', true).html('<option value="">Select category first</option>');
                return;
            }

            const invoices = invoicesByCategory[category] || [];
            let options = '<option value="">Select Item</option>';
            invoices.forEach(inv => {
                options += `<option value="${inv.id}" data-note="${inv.note ?? ''}">${inv.type}</option>`;
            });
            itemSelect.prop('disabled', false).html(options);
        });

        // Isi note dari master saat item dipilih (hanya saat mode tambah baru)
        let _skipNoteUpdate = false;

        $('#input_item').on('change', function() {
            if (_skipNoteUpdate) return;
            const masterNote = $(this).find('option:selected').data('note') || '';
            $('#input_note').val(masterNote);
        });

        // ========================================
        // UPDATE HEADER
        // ========================================
        $('#btnSaveHeader').on('click', function() {
            const custId = $('#id_md_cust').val();
            const portId = $('#id_md_port').val();
            const title = $('#title').val();
            const ds = $('#date_start').val();
            const de = $('#date_end').val();
            const note = $('#note').val();
            const tglJo = $('#tgl_jo_tram').val();

            if (!custId || !portId || !title || !ds || !de) {
                showFloatingAlert('error', 'Please fill all required fields');
                return;
            }

            showFloatingAlert('saving', 'Updating header...');

            $.ajax({
                url: `/data/jo-tramper/header/update/${currentJoTramperId}`,
                method: 'POST',
                data: {
                    id_md_cust: custId,
                    id_md_port: portId,
                    id_md_vessel: $('#id_md_vessel').val(), // tambah ini
                    tgl_jo_tram: tglJo,
                    date_start: ds,
                    date_end: de,
                    title: title,
                    note: note,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(r) {
                    if (r.success) {
                        showFloatingAlert('success', 'Header updated successfully!');
                    } else {
                        showFloatingAlert('error', r.message || 'Failed to update header');
                    }
                },
                error: function(xhr) {
                    const msg = xhr.responseJSON?.message || 'Failed to update header';
                    showFloatingAlert('error', msg);
                }
            });
        });

        // ── Tambah fungsi ini ──
        function syncLpjNote() {
            if ($('.item-row.row-from-lpj').length > 0) {
                $('#lpjOriginNote').show();
            } else {
                $('#lpjOriginNote').hide();
            }
        }

        // ========================================
        // ADD / UPDATE ITEM TO TABLE
        // ========================================
        $('#btnAddToTable').on('click', function() {
            const editingId = $('#editing_item_id').val();
            const category = $('#input_category').val();
            const itemId = $('#input_item').val();
            const itemText = $('#input_item option:selected').text();
            const note = $('#input_note').val();
            const pendapatanIDR = parseRupiah($('#input_pendapatan_idr').val());
            const pendapatanUSD = parseRupiah($('#input_pendapatan_usd').val());
            const hpp = parseRupiah($('#input_hpp').val());
            const hargaJual = parseRupiah($('#input_harga_jual').val());
            const kursRate = parseRupiah($('#global_kurs_usd_display').val()) || 0;
            const kursDate = $('#global_tgl_kurs_usd').val() || null;

            if (!category || !itemId) {
                showFloatingAlert('error', 'Please select category and item');
                return;
            }

            if (pendapatanUSD > 0 && (!kursDate || kursRate <= 0)) {
                showFloatingAlert('error', 'Kurs rate and date are required when USD is filled');
                return;
            }

            // Validate HPP tidak melebihi selling price
            if (hargaJual > 0 && hpp > hargaJual) {
                showFloatingAlert('error', 'HPP must not exceed Selling Price');
                $('#input_hpp').focus();
                return;
            }

            // Check kurs mismatch: if new kurs differs from committed kurs AND there are existing USD items
            const hasExistingUsdItems = $('.item-row').filter(function() {
                const hasCat = $(this).find('.category-cell').length > 0;
                const off = hasCat ? 0 : -1;
                const usdVal = parseRupiah($(this).find('td').eq(4 + off).find('.value-cell').text());
                return usdVal > 0;
            }).length > 0;

            const kursChanged = kursRate > 0 && _committedKurs > 0 && Math.abs(kursRate - _committedKurs) > 0.01;

            if (pendapatanUSD > 0 && hasExistingUsdItems && kursChanged) {
                // Show mismatch modal
                Swal.fire({
                    title: 'Exchange Rate Mismatch Detected',
                    html: `<div style="text-align:left;font-size:0.9rem;">
                        <p>This item has a different exchange rate from other USD items in this JO.</p>
                        <div style="display:flex;gap:12px;margin-top:12px;">
                            <div style="flex:1;background:#f1f5f9;border-radius:8px;padding:10px;text-align:center;">
                                <div style="font-size:0.7rem;color:#64748b;font-weight:600;margin-bottom:4px;">OTHER ITEMS RATE</div>
                                <div style="font-size:1.1rem;font-weight:700;color:#334155;">${formatNumber(_committedKurs)}</div>
                            </div>
                            <div style="flex:1;background:#fef3c7;border-radius:8px;padding:10px;text-align:center;">
                                <div style="font-size:0.7rem;color:#92400e;font-weight:600;margin-bottom:4px;">THIS ITEM RATE</div>
                                <div style="font-size:1.1rem;font-weight:700;color:#92400e;">${formatNumber(kursRate)}</div>
                            </div>
                        </div>
                        <p style="margin-top:12px;color:#64748b;font-size:0.82rem;">If <b>Yes</b>, all existing USD items will be updated to the new exchange rate and taxes will be recalculated.</p>
                    </div>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, update all',
                    cancelButtonText: 'No, keep old rate',
                    confirmButtonColor: '#f59e0b',
                    cancelButtonColor: '#6c757d',
                    reverseButtons: true
                }).then(function(result) {
                    if (result.isConfirmed) {
                        // Sync all items to new kurs first, then proceed
                        syncAllUsdItemsKurs(kursRate, kursDate).then(function() {
                            if (editingId) {
                                updateItemToDatabase(editingId, category, itemId, itemText, pendapatanIDR, pendapatanUSD, hpp, hargaJual, kursRate, kursDate, note);
                            } else {
                                doAddItem(category, itemId, itemText, pendapatanIDR, pendapatanUSD, hpp, kursRate, kursDate, note);
                            }
                        });
                    } else {
                        // Proceed with old committed kurs for other items, only this item gets new kurs
                        if (editingId) {
                            updateItemToDatabase(editingId, category, itemId, itemText, pendapatanIDR, pendapatanUSD, hpp, hargaJual, kursRate, kursDate, note);
                        } else {
                            doAddItem(category, itemId, itemText, pendapatanIDR, pendapatanUSD, hpp, kursRate, kursDate, note);
                        }
                    }
                });
                return;
            }

            if (editingId) {
                updateItemToDatabase(
                    editingId, category, itemId, itemText,
                    pendapatanIDR, pendapatanUSD, hpp, hargaJual,
                    kursRate, kursDate, note
                );
                return;
            }

            doAddItem(category, itemId, itemText, pendapatanIDR, pendapatanUSD, hpp, kursRate, kursDate, note);
        });

        function doAddItem(category, itemId, itemText, pendapatanIDR, pendapatanUSD, hpp, kursRate, kursDate, note) {
            showFloatingAlert('saving', 'Adding item...');

            $.ajax({
                url: '/data/jo-tramper/item/store',
                method: 'POST',
                data: {
                    id_jo_tram: currentJoTramperId,
                    id_md_invoice: itemId,
                    invoice_ctg: category,
                    pendapatan_idr: pendapatanIDR,
                    pendapatan_usd: pendapatanUSD,
                    hpp_ops: hpp,
                    kurs_usd: kursRate,
                    tgl_kurs_usd: kursDate,
                    note: note,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(r) {
                    if (!r.success) {
                        showFloatingAlert('error', 'Failed to add item');
                        return;
                    }

                    showFloatingAlert('success', 'Item added successfully!');
                    $('.no-items-row').remove();

                    const newItemId = r.data.id_jo_tram_item || r.data.id;
                    if (!newItemId) {
                        showFloatingAlert('error', 'Item created but ID is invalid. Please refresh.');
                        return;
                    }

                    // Update committed kurs if this item is USD
                    if (pendapatanUSD > 0 && kursRate > 0) _committedKurs = kursRate;

                    insertRowWithCategoryGrouping(newItemId, category, itemText, r.data, kursRate, kursDate);
                    updateGrandTotal();
                    clearItemForm();
                    syncLpjNote();

                    // Recalculate tax after adding item
                    $.ajax({
                        url: `/data/jo-tramper/pajak/recalc/${currentJoTramperId}`,
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
                    }).then(function(res) {
                        if (!res || !res.success || !res.items) return;
                        res.items.forEach(function(p) {
                            const $row = $(`#taxTableBody tr.tax-row[data-tax-id="${p.id}"]`);
                            if (!$row.length) return;
                            if (p.include_selling) {
                                $row.find('.tax-selling').html('<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">' + formatNumber(p.nominal_pajak) + '</span></div>');
                            }
                            if (p.include_hpp) {
                                $row.find('.tax-hpp').html('<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">' + formatNumber(p.nominal_pajak_hpp) + '</span></div>');
                            }
                            $row.attr('data-raw', p.nominal_pajak).attr('data-raw-hpp', p.nominal_pajak_hpp);
                        });
                        updateGrandTotal();
                    });
                },
                error: function(xhr) {
                    const msg = xhr.responseJSON?.message || 'Failed to add item';
                    showFloatingAlert('error', msg);
                }
            });
        }

        // ========================================
        // INSERT ROW WITH CATEGORY GROUPING
        // ========================================
        function insertRowWithCategoryGrouping(itemId, category, itemText, data, kursUsd, kursDate) {
            globalItemNumber++;

            var invoiceId = data.id_md_invoice || '';
            var kursVal   = kursUsd || data.kurs_usd || 0;
            var kursDateVal = kursDate || data.tgl_kurs_usd || '';

            let categoryExists = false;
            let insertAfterRow = null;

            $('#itemsTableBody tr.item-row').each(function() {
                if ($(this).data('category') === category) {
                    categoryExists = true;
                    insertAfterRow = $(this);
                    const catCell = $(this).find('.category-cell');
                    if (catCell.length) {
                        const span = parseInt(catCell.attr('rowspan') || 1);
                        catCell.attr('rowspan', span + 1);
                    }
                }
            });

            const actionBtns = `
        <button type="button" class="btn btn-primary btn-sm btn-edit-row me-1"
            onclick="editItem('${itemId}')"><i class="fas fa-edit"></i></button>
        <button type="button" class="btn btn-danger btn-sm btn-remove-row"
            onclick="removeItem(this,'${itemId}')"><i class="fas fa-trash-alt"></i></button>`;

            let newRow;
            if (categoryExists) {
                newRow = `<tr class="item-row" data-item-id="${itemId}" data-category="${category}" data-item-text="${itemText}" data-invoice-id="${invoiceId}" data-kurs-usd="${kursVal}" data-kurs-date="${kursDateVal}">
            <td class="item-number-cell">${globalItemNumber}</td>
            <td class="item-text-cell text-start"><span class="fw-semibold" style="color:#2c3e50;">${itemText}</span></td>
<td><div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">${formatNumber(data.pendapatan_idr)}</span></div></td>
<td><div class="currency-group-cell"><span class="currency-label-cell">USD</span><span class="value-cell">${formatNumber(data.pendapatan_usd)}</span></div></td>
<td><div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">${formatNumber(data.hargajual_idr)}</span></div></td>
<td><div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">${formatNumber(data.hpp_ops)}</span></div></td>
            <td class="text-center">${actionBtns}</td>
        </tr>`;
                insertAfterRow.after(newRow);
            } else {
                newRow = `<tr class="item-row" data-item-id="${itemId}" data-category="${category}" data-item-text="${itemText}" data-invoice-id="${invoiceId}" data-kurs-usd="${kursVal}" data-kurs-date="${kursDateVal}">
            <td class="item-number-cell">${globalItemNumber}</td>
            <td class="category-cell" rowspan="1">${category}</td>
            <td class="item-text-cell text-start"><span class="fw-semibold" style="color:#2c3e50;">${itemText}</span></td>
<td><div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">${formatNumber(data.pendapatan_idr)}</span></div></td>
<td><div class="currency-group-cell"><span class="currency-label-cell">USD</span><span class="value-cell">${formatNumber(data.pendapatan_usd)}</span></div></td>
<td><div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">${formatNumber(data.hargajual_idr)}</span></div></td>
<td><div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">${formatNumber(data.hpp_ops)}</span></div></td>
            <td class="text-center">${actionBtns}</td>
        </tr>`;
                $('#itemsTableBody').append(newRow);
            }

            renumberAllItems();
        }

        // ========================================
        // EDIT ITEM — LOAD TO FORM
        // ========================================
        function editItem(itemId) {
            if (!itemId) {
                showFloatingAlert('error', 'Invalid item ID');
                return;
            }

            showFloatingAlert('saving', 'Loading item data...');

            $.ajax({
                url: `/data/jo-tramper/item/show/${itemId}`,
                method: 'GET',
                success: function(r) {
                    if (!r.success) {
                        showFloatingAlert('error', 'Failed to load item data');
                        return;
                    }
                    hideFloatingAlert();

                    const item = r.data;

                    $('#editing_item_id').val(itemId);
                    $('#formSectionTitle').html('<i class="fas fa-edit"></i> Edit Item');
                    $('#addItemFormSection').addClass('edit-mode');
                    $('#btnAddToTable').html('<i class="fas fa-save"></i> Update Item');
                    $('#btnCancelEdit').show();

                    $('#input_category').val(item.invoice_ctg).trigger('change');

                    setTimeout(() => {
                        _skipNoteUpdate = true;
                        $('#input_item').val(item.id_md_invoice).trigger('change.select2');

                        const idr = parseFloat(item.pendapatan_idr) || 0;
                        const usd = parseFloat(item.pendapatan_usd) || 0;
                        const hpp = parseFloat(item.hpp_ops) || 0;
                        const kurs = parseFloat(item.kurs_usd) || 0;

                        $('#input_pendapatan_idr').val(idr > 0 ? formatRupiah(idr.toFixed(2).replace(
                            '.', ',')) : '');
                        $('#input_pendapatan_usd').val(usd > 0 ? formatRupiah(usd.toFixed(2).replace(
                            '.', ',')) : '');
                        $('#input_hpp').val(formatRupiah(hpp.toFixed(2).replace('.', ',')));
                        $('#input_note').val(item.note || '');

                        if (usd > 0 && kurs > 0) {
                            $('#global_kurs_usd_display').val(formatRupiah(kurs.toFixed(2).replace('.',
                                ',')));
                            $('#global_kurs_usd').val(kurs);
                        }

                        if (item.tgl_kurs_usd) {
                            // Format: "2024-01-15T08:30" untuk datetime-local input
                            const dt = item.tgl_kurs_usd.substring(0, 16).replace(' ', 'T');
                            $('#global_tgl_kurs_usd').val(dt);
                        }

                        _skipNoteUpdate = false;

                        calculateHargaJual();
                    }, 300);

                    $('html, body').animate({
                        scrollTop: $('#addItemFormSection').offset().top - 100
                    }, 500);
                },
                error: function(xhr) {
                    const msg = xhr.responseJSON?.message || 'Failed to load item data';
                    showFloatingAlert('error', msg);
                }
            });
        }

        $('#btnCancelEdit').on('click', function() {
            clearItemForm();
            $('html, body').animate({
                scrollTop: $('#itemsTableBody').offset().top - 200
            }, 500);
        });

        // ========================================
        // UPDATE ITEM TO DATABASE
        // ========================================
        function updateItemToDatabase(
            itemId, category, invoiceId, itemText,
            pendapatanIDR, pendapatanUSD, hpp, hargaJual,
            kursRate, kursDate, note
        ) {
            showFloatingAlert('saving', 'Updating item...');

            $.ajax({
                url: `/data/jo-tramper/item/update/${itemId}`,
                method: 'PUT',
                data: {
                    id_jo_tram: currentJoTramperId,
                    id_md_invoice: invoiceId,
                    invoice_ctg: category,
                    pendapatan_idr: pendapatanIDR,
                    pendapatan_usd: pendapatanUSD,
                    hpp_ops: hpp,
                    kurs_usd: kursRate,
                    tgl_kurs_usd: kursDate,
                    note: note,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(r) {
                    if (!r.success) {
                        showFloatingAlert('error', 'Failed to update item');
                        return;
                    }
                    showFloatingAlert('success', 'Item updated successfully!');

                    // Update committed kurs if this item is USD
                    if (pendapatanUSD > 0 && kursRate > 0) _committedKurs = kursRate;

                    const row = $(`.item-row[data-item-id="${itemId}"]`);
                    const oldCat = row.data('category');

                    if (oldCat !== category) {
                        removeRowFromTable(row, oldCat);
                        insertRowWithCategoryGrouping(itemId, category, itemText, r.data, kursRate, kursDate);
                    } else {
                        row.attr('data-item-text', itemText)
                           .attr('data-invoice-id', invoiceId)
                           .attr('data-kurs-usd', kursRate || 0)
                           .attr('data-kurs-date', kursDate || '');
                        row.find('.item-text-cell')
                           .addClass('text-start')
                           .html('<span class="fw-semibold" style="color:#2c3e50;">' + itemText + '</span>');

                        // Offset: row dengan category cell = 0, tanpa = -1
                        const hasCat = row.find('.category-cell').length > 0;
                        const off = hasCat ? 0 : -1;
                        const badge = (lbl, val) => '<div class="currency-group-cell"><span class="currency-label-cell">' + lbl + '</span><span class="value-cell">' + formatNumber(val) + '</span></div>';
                        row.find('td').eq(3 + off).html(badge('IDR', r.data.pendapatan_idr));
                        row.find('td').eq(4 + off).html(badge('USD', r.data.pendapatan_usd));
                        row.find('td').eq(5 + off).html(badge('IDR', r.data.hargajual_idr));
                        row.find('td').eq(6 + off).html(badge('IDR', r.data.hpp_ops));
                    }

                    updateGrandTotal();
                    clearItemForm();

                    // Recalculate tax after item update
                    $.ajax({
                        url: `/data/jo-tramper/pajak/recalc/${currentJoTramperId}`,
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
                    }).then(function(res) {
                        if (res && res.success && res.items) {
                            res.items.forEach(function(p) {
                                const $row = $(`#taxTableBody tr.tax-row[data-tax-id="${p.id}"]`);
                                if ($row.length) {
                                    if (p.include_selling) {
                                        $row.find('.tax-selling').html('<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">' + formatNumber(p.nominal_pajak) + '</span></div>');
                                    }
                                    if (p.include_hpp) {
                                        $row.find('.tax-hpp').html('<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">' + formatNumber(p.nominal_pajak_hpp) + '</span></div>');
                                    }
                                    $row.attr('data-raw', p.nominal_pajak).attr('data-raw-hpp', p.nominal_pajak_hpp);
                                }
                            });
                            updateGrandTotal();
                        }
                    });

                    $('html, body').animate({
                        scrollTop: $(`.item-row[data-item-id="${itemId}"]`).offset().top - 200
                    }, 500);
                },
                error: function(xhr) {
                    const errors = xhr.responseJSON?.errors ?
                        Object.values(xhr.responseJSON.errors).flat().join(', ') :
                        xhr.responseJSON?.message || 'Failed to update item';
                    showFloatingAlert('error', errors);
                }
            });
        }

        // ========================================
        // REMOVE ITEM (REALTIME DELETE)
        // ========================================
        function removeItem(button, itemId) {
            if (!itemId || itemId == 0) {
                showFloatingAlert('error', 'Invalid item ID');
                return;
            }

            const row = $(button).closest('tr');
            const itemText = row.find('.item-text-cell .fw-semibold').text().trim() || 'this item';
            const checkUrl = checkRelationsUrl.replace(':id', itemId);

            showFloatingAlert('saving', 'Checking item relations...');

            $.ajax({
                url: checkUrl,
                method: 'GET',
                success: function(response) {
                    hideFloatingAlert();
                    if (!response.success) {
                        showFloatingAlert('error', response.message || 'Failed to check relations');
                        return;
                    }
                    if (response.has_relations) {
                        showBlockedDeleteModal(itemText, response.kasbon_count, response.lpj_count);
                    } else {
                        showSimpleDeleteModal(button, itemId, itemText);
                    }
                },
                error: function() {
                    hideFloatingAlert();
                    showSimpleDeleteModal(button, itemId, itemText);
                }
            });
        }

        function showBlockedDeleteModal(itemText, kasbonCount, lpjCount) {
            $('#deleteItemModal').remove();

            const relParts = [];
            if (kasbonCount > 0) relParts.push(`<strong>${kasbonCount}</strong> Cash Advance item(s)`);
            if (lpjCount > 0) relParts.push(`<strong>${lpjCount}</strong> LPJ item(s)`);

            const html = `
        <div class="modal fade" id="deleteItemModal" tabindex="-1" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border-radius:12px;border:none;box-shadow:0 10px 40px rgba(0,0,0,0.15);">
                    <div class="modal-header" style="background:linear-gradient(135deg,#f59e0b,#d97706);border-radius:12px 12px 0 0;border:none;">
                        <h5 class="modal-title text-white fw-bold">
                            <i class="fas fa-ban me-2"></i>Cannot Delete Item
                        </h5>
                    </div>
                    <div class="modal-body p-4">
                        <p class="mb-2">The following item cannot be deleted:</p>
                        <div class="p-3 rounded mb-3" style="background:#fef3c7;border:1px solid #fcd34d;">
                            <strong style="color:#92400e;">${itemText}</strong>
                        </div>
                        <div class="alert alert-warning d-flex gap-2 align-items-start mb-3" style="border-radius:8px;">
                            <i class="fas fa-link mt-1" style="flex-shrink:0;"></i>
                            <div>
                                <strong>This item is still used in:</strong><br>
                                ${relParts.join('<br>')}
                            </div>
                        </div>
                        <div class="p-3 rounded" style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;font-size:.875rem;">
                            <i class="fas fa-info-circle me-2" style="color:#3b82f6;"></i>
                            To delete this item, first remove its related Cash Advance and LPJ records,
                            then come back to delete it here.
                        </div>
                    </div>
                    <div class="modal-footer border-0 px-4 pb-4">
                        <button type="button" class="btn btn-secondary w-100" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i> Close
                        </button>
                    </div>
                </div>
            </div>
        </div>`;

            $('body').append(html);
            const modal = new bootstrap.Modal(document.getElementById('deleteItemModal'));
            modal.show();
            $('#deleteItemModal').on('hidden.bs.modal', function() {
                $(this).remove();
            });
        }

        function showSimpleDeleteModal(button, itemId, itemText) {
            $('#deleteItemModal').remove();

            const html = `
        <div class="modal fade" id="deleteItemModal" tabindex="-1" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border-radius:12px;border:none;box-shadow:0 10px 40px rgba(0,0,0,0.15);">
                    <div class="modal-header" style="background:linear-gradient(135deg,#ef4444,#dc2626);border-radius:12px 12px 0 0;border:none;">
                        <h5 class="modal-title text-white fw-bold">
                            <i class="fas fa-trash-alt me-2"></i>Delete Item
                        </h5>
                    </div>
                    <div class="modal-body p-4">
                        <p class="mb-2">You are about to delete:</p>
                        <div class="p-3 rounded mb-3" style="background:#fee2e2;border:1px solid #fca5a5;">
                            <strong style="color:#dc2626;">${itemText}</strong>
                        </div>
                        <p class="mb-0 text-muted" style="font-size:.875rem;">
                            This item has no related Cash Advance or LPJ records. It is safe to delete.
                        </p>
                    </div>
                    <div class="modal-footer border-0 px-4 pb-4 gap-2">
                        <button type="button" class="btn btn-outline-secondary flex-fill" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i> Cancel
                        </button>
                        <button type="button" class="btn btn-danger flex-fill fw-bold" id="btnConfirmDelete">
                            <i class="fas fa-trash me-1"></i> Yes, Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>`;

            $('body').append(html);
            const modal = new bootstrap.Modal(document.getElementById('deleteItemModal'));
            modal.show();

            $('#btnConfirmDelete').on('click', function() {
                modal.hide();
                $('#deleteItemModal').on('hidden.bs.modal', function() {
                    $(this).remove();
                    executeDeleteItem(button, itemId);
                });
            });
        }

        // ─── Modal hapus dengan peringatan relasi (ada kasbon / lpj) ───
        function showDeleteConfirmModal(button, itemId, itemText, kasbonCount, lpjCount) {
            $('#deleteItemModal').remove();

            const relInfo = [];
            if (kasbonCount > 0) relInfo.push(`<strong>${kasbonCount}</strong> item Cash Advance (Kasbon)`);
            if (lpjCount > 0) relInfo.push(`<strong>${lpjCount}</strong> item LPJ`);

            const html = `
        <div class="modal fade" id="deleteItemModal" tabindex="-1" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content" style="border-radius:12px;border:none;box-shadow:0 10px 40px rgba(0,0,0,0.15);">
                    <div class="modal-header" style="background:linear-gradient(135deg,#f59e0b,#d97706);border-radius:12px 12px 0 0;border:none;">
                        <h5 class="modal-title text-white fw-bold">
                            <i class="fas fa-exclamation-triangle me-2"></i>Peringatan — Item Memiliki Relasi
                        </h5>
                    </div>
                    <div class="modal-body p-4">
                        <p class="mb-2">Anda akan menghapus item:</p>
                        <div class="p-3 rounded mb-3" style="background:#fef3c7;border:1px solid #fcd34d;">
                            <strong style="color:#92400e;">${itemText}</strong>
                        </div>

                        <div class="alert alert-warning d-flex gap-2 align-items-start mb-3" style="border-radius:8px;">
                            <i class="fas fa-link mt-1" style="flex-shrink:0;"></i>
                            <div>
                                <strong>Item ini masih digunakan di:</strong><br>
                                ${relInfo.join('<br>')}
                            </div>
                        </div>

                        <div class="p-3 rounded" style="background:#fef2f2;border:1px solid #fecaca;border-radius:8px;">
                            <p class="mb-1 fw-bold" style="color:#991b1b;">
                                <i class="fas fa-trash-alt me-1"></i>Jika Anda memilih <em>"Hapus Semua"</em>:
                            </p>
                            <ul class="mb-0 ps-3" style="color:#7f1d1d;font-size:0.9rem;">
                                ${kasbonCount > 0 ? `<li>${kasbonCount} item Kasbon Tramper terkait akan ikut dihapus</li>` : ''}
                                ${lpjCount    > 0 ? `<li>${lpjCount} item LPJ Tramper terkait akan ikut dihapus</li>` : ''}
                                <li>Tindakan ini <strong>tidak dapat dibatalkan</strong></li>
                            </ul>
                        </div>
                    </div>
                    <div class="modal-footer border-0 px-4 pb-4 gap-2 flex-wrap">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" style="min-width:120px;">
                            <i class="fas fa-times me-1"></i>Batal
                        </button>
                        <button type="button" class="btn fw-bold" id="btnConfirmCascadeDelete"
                                style="background:linear-gradient(135deg,#ef4444,#dc2626);color:white;min-width:200px;">
                            <i class="fas fa-trash-alt me-1"></i>Hapus Semua (JO + Kasbon + LPJ)
                        </button>
                    </div>
                </div>
            </div>
        </div>`;
            $('body').append(html);
            const modal = new bootstrap.Modal(document.getElementById('deleteItemModal'));
            modal.show();

            $('#btnConfirmCascadeDelete').on('click', function() {
                modal.hide();
                $('#deleteItemModal').on('hidden.bs.modal', function() {
                    $(this).remove();
                    executeDeleteItem(button, itemId, true);
                });
            });
        }

        // ─── Eksekusi hapus (dengan atau tanpa cascade) ───
        function executeDeleteItem(button, itemId) {
            showFloatingAlert('saving', 'Deleting item...');

            const deleteUrl = destroyItemUrl.replace(':id', itemId);

            $.ajax({
                url: deleteUrl,
                method: 'DELETE',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        showFloatingAlert('success', 'Item deleted successfully!');

                        const row = $(button).closest('tr');
                        const category = row.data('category');
                        const catCell = row.find('.category-cell');

                        if (catCell.length > 0) {
                            const rowspan = parseInt(catCell.attr('rowspan') || 1);
                            if (rowspan > 1) {
                                const nextRow = row.next(`.item-row[data-category="${category}"]`);
                                if (nextRow.length > 0) {
                                    nextRow.find('.item-text-cell').before(
                                        `<td class="category-cell" rowspan="${rowspan - 1}">${category}</td>`
                                    );
                                }
                            }
                        } else {
                            const prevRow = row.prevAll(`.item-row[data-category="${category}"]`).first();
                            const prevCatCell = prevRow.find('.category-cell');
                            if (prevCatCell.length > 0) {
                                const cur = parseInt(prevCatCell.attr('rowspan') || 1);
                                if (cur > 1) prevCatCell.attr('rowspan', cur - 1);
                            }
                        }

                        row.remove();
                        renumberAllItems();
                        updateGrandTotal();
                        if (typeof syncLpjNote === 'function') syncLpjNote();

                        if ($('#itemsTableBody tr.item-row').length === 0) {
                            $('#itemsTableBody').html(`
                        <tr class="no-items-row">
                            <td colspan="8">
                                <i class="fas fa-inbox fa-4x mb-3 d-block text-muted"></i>
                                <p class="mb-0 fw-bold">No data available</p>
                                <small class="text-muted">Fill the form above and click "Add to Table"</small>
                            </td>
                        </tr>`);
                        }
                    } else {
                        showFloatingAlert('error', response.message || 'Failed to delete item');
                    }
                },
                error: function(xhr) {
                    showFloatingAlert('error', xhr.responseJSON?.message || 'Failed to delete item');
                }
            });
        }

        function removeRowFromTable(row, category) {
            const catCell = row.find('.category-cell');
            if (catCell.length) {
                const span = parseInt(catCell.attr('rowspan') || 1);
                if (span > 1) {
                    const next = row.next(`.item-row[data-category="${category}"]`);
                    if (next.length) {
                        next.find('.item-text-cell').before(
                            `<td class="category-cell" rowspan="${span - 1}">${category}</td>`
                        );
                    }
                }
            } else {
                const prev = row.prevAll(`.item-row[data-category="${category}"]`).first();
                const prevCat = prev.find('.category-cell');
                if (prevCat.length) {
                    const s = parseInt(prevCat.attr('rowspan') || 1);
                    if (s > 1) prevCat.attr('rowspan', s - 1);
                }
            }
            row.remove();
        }

        // ========================================
        // RESET ALL ITEMS
        // ========================================
        $('#resetAllBtn').on('click', function() {
            Swal.fire({
                title: 'Reset All Items?',
                text: 'Semua item dan tax akan dihapus dari database.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus Semua',
                cancelButtonText: 'Batal'
            }).then(function(result) {
                if (!result.isConfirmed) return;

                const csrf = $('meta[name="csrf-token"]').attr('content');

                // Collect item IDs
                const itemIds = [];
                $('.item-row').each(function() {
                    const id = $(this).data('item-id');
                    if (id) itemIds.push(id);
                });

                // Collect tax IDs
                const taxIds = [];
                $('#taxTableBody tr.tax-row').each(function() {
                    const id = $(this).data('tax-id');
                    if (id) taxIds.push(id);
                });

                if (!itemIds.length && !taxIds.length) {
                    showFloatingAlert('error', 'Tidak ada item atau tax untuk dihapus');
                    return;
                }

                const itemRequests = itemIds.map(id => $.ajax({
                    url: `/data/jo-tramper/item/destroy/${id}`,
                    type: 'POST',
                    data: { _method: 'DELETE', _token: csrf }
                }));

                const taxRequests = taxIds.map(id => $.ajax({
                    url: `/data/jo-tramper/pajak/destroy/${id}`,
                    type: 'POST',
                    data: { _method: 'DELETE', _token: csrf }
                }));

                Promise.allSettled([...itemRequests, ...taxRequests]).then(function(results) {
                    const failed = results.filter(r => r.status === 'rejected').length;
                    $('#itemsTableBody').html(emptyRowHtml());
                    $('#taxTableBody').empty();
                    globalItemNumber = 0;
                    updateGrandTotal();
                    if (typeof syncLpjNote === 'function') syncLpjNote();
                    if (failed === 0) {
                        Swal.fire({ icon: 'success', title: 'All Cleared', text: 'All items and tax entries have been removed.', timer: 1800, showConfirmButton: false });
                    } else {
                        const detailLines = [];
                        detailLines.push('\u2022 ' + failed + ' record(s) could not be deleted — they may be linked to another record.');
                        Swal.fire({ icon: 'warning', title: 'Partially Cleared', html: detailLines.join('<br>') + '<br><small class="text-muted">The table has been refreshed. Items still in use remain in the database.</small>', confirmButtonColor: '#6c757d', confirmButtonText: 'Understood' });
                    }
                });
            });
        });

        // ========================================
        // FINAL SAVE ALL CHANGES
        // ========================================
        $('#btnFinalSave').on('click', function() {
            const custId = $('#id_md_cust').val();
            const portId = $('#id_md_port').val();
            const title = $('#title').val();
            const ds = $('#date_start').val();
            const de = $('#date_end').val();

            if (!custId || !portId || !title || !ds || !de) {
                showFloatingAlert('error', 'Please fill all required fields');
                return;
            }

            if (!confirm('Save all changes and return to JO Tramper list?')) return;

            showFloatingAlert('saving', 'Saving all changes...');

            $.ajax({
                url: `/data/jo-tramper/save-all/${currentJoTramperId}`,
                method: 'POST',
                data: {
                    id_md_cust: custId,
                    id_md_port: portId,
                    id_md_vessel: $('#id_md_vessel').val(), // tambah ini
                    date_start: ds,
                    date_end: de,
                    title: title,
                    note: $('#note').val(),
                    global_kurs_usd: parseRupiah($('#global_kurs_usd_display').val()),
                    global_tgl_kurs_usd: $('#global_tgl_kurs_usd').val(),
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(r) {
                    if (!r.success) {
                        showFloatingAlert('error', r.message || 'Failed to save changes');
                        return;
                    }
                    showFloatingAlert('success', 'All changes saved successfully!');
                    setTimeout(() => {
                        window.location.href = '{{ route('jo-tramper.index') }}';
                    }, 1500);
                },
                error: function(xhr) {
                    const msg = xhr.responseJSON?.message || 'Failed to save all changes';
                    showFloatingAlert('error', msg);
                }
            });
        });

        // ========================================
        // UTILITY FUNCTIONS
        // ========================================
        function clearItemForm() {
            _skipNoteUpdate = false;
            $('#editing_item_id').val('');
            $('#formSectionTitle').html('<i class="fas fa-plus-square"></i> Add New Item');
            $('#addItemFormSection').removeClass('edit-mode');
            $('#btnAddToTable').html('<i class="fas fa-arrow-down"></i> Save to Table');
            $('#btnCancelEdit').hide();
            $('#input_category').val(null).trigger('change');
            $('#input_item').prop('disabled', true).html('<option value="">Select category first</option>');
            $('#input_note').val('');
            ['input_pendapatan_idr', 'input_pendapatan_usd', 'input_hpp', 'input_harga_jual']
            .forEach(id => $('#' + id).val(''));
        }

        function renumberAllItems() {
            $('.item-row').each(function(i) {
                $(this).find('.item-number-cell').text(i + 1);
                $(this).attr('data-item-number', i + 1);
            });
            globalItemNumber = $('.item-row').length;
        }

        function updateGrandTotal() {
            let totalIDR = 0, totalUSD = 0, totalHPP = 0, totalSelling = 0;

            $('.item-row').each(function() {
                const hasCat = $(this).find('.category-cell').length > 0;
                const off = hasCat ? 0 : -1;
                totalIDR     += parseRupiah($(this).find('td').eq(3 + off).find('.value-cell').text());
                totalUSD     += parseRupiah($(this).find('td').eq(4 + off).find('.value-cell').text());
                totalSelling += parseRupiah($(this).find('td').eq(5 + off).find('.value-cell').text());
                totalHPP     += parseRupiah($(this).find('td').eq(6 + off).find('.value-cell').text());
            });

            // Simpan subtotal item sebelum tax untuk perhitungan live tax
            const itemSell = totalSelling;
            const itemHpp  = totalHPP;
            // Hitung ulang tax secara realtime dari persentase x subtotal item saat ini
            $('#taxTableBody tr.tax-row').each(function() {
                const incSell  = parseInt($(this).attr('data-include-selling')) || 0;
                const incHpp   = parseInt($(this).attr('data-include-hpp'))     || 0;
                const pct      = parseFloat($(this).attr('data-persentase'))    || 0;
                const liveSell = incSell ? (itemSell * pct / 100) : 0;
                const liveHpp  = incHpp  ? (itemHpp  * pct / 100) : 0;
                // Update atribut agar tetap sinkron
                $(this).attr('data-raw',     liveSell);
                $(this).attr('data-raw-hpp', liveHpp);
                // Update tampilan sel tax di tabel secara realtime
                if (incSell) $(this).find('.tax-selling').html('<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">' + formatNumber(liveSell) + '</span></div>');
                if (incHpp)  $(this).find('.tax-hpp').html('<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">' + formatNumber(liveHpp) + '</span></div>');
                totalSelling += liveSell;
                totalHPP     += liveHpp;
            });

            $('#footerTotalIDR').text(formatNumber(totalIDR));
            $('#footerTotalUSD').text(formatNumber(totalUSD));
            $('#footerTotalSelling').text(formatNumber(totalSelling));
            $('#footerTotalHPP').text(formatNumber(totalHPP));
        }

        function emptyRowHtml() {
            return `<tr class="no-items-row"><td colspan="8">
        <i class="fas fa-inbox fa-4x mb-3 d-block text-muted"></i>
        <p class="mb-0 fw-bold">No data available</p>
        <small class="text-muted">Fill the form above and click "Save to Table"</small>
    </td></tr>`;
        }

        $(document).ready(function() {
            updateGrandTotal();
            syncLpjNote();
        });

        // ============================================================
        // TAX JAVASCRIPT
        // ============================================================
        {
            const joTramId   = '{{ $joTramper->id_jo_tram }}';
            const storeUrl   = '{{ route("jo-tramper.pajak.store") }}';
            const selectUrl  = '{{ route("pajak.select") }}';
            const csrf       = '{{ csrf_token() }}';

            $('#selectTax').select2({
                theme: 'bootstrap-5',
                placeholder: '-- Select Tax --',
                allowClear: true,
                width: '100%',
                ajax: {
                    url: selectUrl,
                    dataType: 'json',
                    delay: 250,
                    data: function(params) { return { q: params.term }; },
                    processResults: function(res) { return { results: res.data || [] }; },
                    cache: true
                }
            });

            function getItemsSellingTotal() {
                let total = 0;
                $('.item-row').each(function() {
                    const hasCat = $(this).find('.category-cell').length > 0;
                    const off = hasCat ? 0 : -1;
                    total += parseRupiah($(this).find('td').eq(5 + off).find('.value-cell').text());
                });
                return total;
            }

            function getItemsHppTotal() {
                let total = 0;
                $('.item-row').each(function() {
                    const hasCat = $(this).find('.category-cell').length > 0;
                    const off = hasCat ? 0 : -1;
                    total += parseRupiah($(this).find('td').eq(6 + off).find('.value-cell').text());
                });
                return total;
            }

            function recalcPreview(forcePct) {
                const sel = $('#selectTax').select2('data');
                if (!sel || !sel.length || !sel[0].id) { $('#taxAmount').val(''); $('#taxAmountHpp').val(''); return; }
                const pct      = (forcePct !== undefined) ? forcePct : (parseFloat(sel[0].persentase) || parseFloat($('#editingTaxPersentase').val()) || 0);
                const baseSell = getItemsSellingTotal();
                const baseHpp  = getItemsHppTotal();
                $('#taxAmount').val(formatNumber(Math.round(baseSell * pct / 100 * 100) / 100));
                $('#taxAmountHpp').val(formatNumber(Math.round(baseHpp  * pct / 100 * 100) / 100));
            }

            $('#selectTax').on('select2:select select2:unselect select2:clear', function(e) {
                if (e.type === 'select2:select' && e.params && e.params.data && e.params.data.persentase !== undefined) {
                    const pct = parseFloat(e.params.data.persentase) || 0;
                    // Store so recalcPreview() (called later by syncAmountVisibility) can use it
                    $('#editingTaxPersentase').val(pct);
                    recalcPreview(pct);
                } else {
                    $('#editingTaxPersentase').val('');
                    recalcPreview();
                }
            });

            // Toggle amount fields based on checkboxes
            function syncAmountVisibility() {
                if ($('#taxIncludeSelling').is(':checked')) {
                    $('#wrapTaxAmountSelling').css('display', 'flex');
                } else {
                    $('#wrapTaxAmountSelling').hide();
                    $('#taxAmount').val('');
                }
                if ($('#taxIncludeHpp').is(':checked')) {
                    $('#wrapTaxAmountHpp').css('display', 'flex');
                } else {
                    $('#wrapTaxAmountHpp').hide();
                    $('#taxAmountHpp').val('');
                }
                recalcPreview();
            }
            $('#taxIncludeSelling').on('change', syncAmountVisibility);
            $('#taxIncludeHpp').on('change', syncAmountVisibility);
            syncAmountVisibility();

            function nextRowNumber() {
                return $('.item-row').length + $('#taxTableBody tr.tax-row').length + 1;
            }

            $('#addTaxBtn').on('click', function() {
                const pajakId   = $('#selectTax').val();
                const editingId = $('#editingTaxId').val();
                if (!pajakId) {
                    Swal.fire({ icon: 'warning', title: 'Select Tax', text: 'Please select a tax type first.', confirmButtonColor: '#ffc107' });
                    return;
                }
                const incSelling = $('#taxIncludeSelling').is(':checked') ? 1 : 0;
                const incHpp     = $('#taxIncludeHpp').is(':checked') ? 1 : 0;
                if (!incSelling && !incHpp) {
                    Swal.fire({ icon: 'warning', title: 'Select Target', text: 'Please check at least one of Selling Price or HPP.', confirmButtonColor: '#ffc107' });
                    return;
                }

                // ── UPDATE MODE ──
                if (editingId) {
                    const btn = $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i>Updating...');
                    $.ajax({
                        url: '/data/jo-tramper/pajak/update/' + editingId,
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrf },
                        data: { _method: 'PUT', include_selling: incSelling, include_hpp: incHpp },
                        success: function(res) {
                            if (res.success) {
                                const row = $('#taxTableBody tr.tax-row[data-tax-id="' + editingId + '"]');
                                const zero_cell = '<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">0,00</span></div>';
                                row.attr('data-raw', res.data.nominal_pajak)
                                   .attr('data-raw-hpp', res.data.nominal_pajak_hpp)
                                   .attr('data-include-selling', res.data.include_selling ? 1 : 0)
                                   .attr('data-include-hpp', res.data.include_hpp ? 1 : 0);
                                const sellingHtml = res.data.include_selling
                                    ? '<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">' + formatNumber(res.data.nominal_pajak) + '</span></div>'
                                    : zero_cell;
                                const hppHtml = res.data.include_hpp
                                    ? '<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">' + formatNumber(res.data.nominal_pajak_hpp) + '</span></div>'
                                    : zero_cell;
                                row.find('.tax-selling').html(sellingHtml);
                                row.find('.tax-hpp').html(hppHtml);
                                // Update edit button onclick/handler with fresh values so re-edit loads correctly
                                const incSell2 = res.data.include_selling ? 1 : 0;
                                const incHpp2  = res.data.include_hpp ? 1 : 0;
                                const nomJual2 = parseFloat(res.data.nominal_pajak) || 0;
                                const nomHpp2  = parseFloat(res.data.nominal_pajak_hpp) || 0;
                                const taxPajakId  = $('#selectTax').val();
                                const taxPajakNama = $('#selectTax option:selected').text().trim();
                                const taxPct = parseFloat($('#editingTaxPersentase').val()) || 0;
                                const $editBtn = row.find('.btn-edit-row').first();
                                // Remove old handler (onclick attr + jQuery) and set new one
                                $editBtn.attr('onclick', null).off('click').on('click', function() {
                                    editTax(editingId, taxPajakId, taxPajakNama, incSell2, incHpp2, taxPct, nomJual2, nomHpp2);
                                });
                                updateGrandTotal();
                                $('#editingTaxId').val('');
                                $('#editingTaxPersentase').val('');
                                $('#selectTax').val(null).trigger('change');
                                $('#taxIncludeSelling').prop('checked', true);
                                $('#taxIncludeHpp').prop('checked', false);
                                syncAmountVisibility();
                                $('#addTaxBtn').removeClass('btn-success').addClass('btn-warning')
                                    .html('<i class="fas fa-plus me-1"></i>Add Tax to Table');
                                $('#cancelEditTaxBtn').hide();
                            } else {
                                Swal.fire({ icon: 'error', title: 'Failed', text: res.message || 'Something went wrong.' });
                            }
                        },
                        error: function(xhr) {
                            const err = xhr.responseJSON;
                            Swal.fire({ icon: 'error', title: 'Failed', text: err && err.message ? err.message : 'Request failed.' });
                        },
                        complete: function() { btn.prop('disabled', false).html('<i class="fas fa-save me-1"></i>Update Tax'); }
                    });
                    return;
                }

                // ── ADD MODE ──
                const btn = $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i>Adding...');
                $.ajax({
                    url: storeUrl,
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrf },
                    data: { id_jo_tram: joTramId, id_md_pajak: pajakId, include_selling: incSelling, include_hpp: incHpp },
                    success: function(res) {
                        if (res.success) {
                            appendTaxRow(res.data, nextRowNumber());
                            updateGrandTotal();
                            recalcPreview();
                            $('#selectTax').val(null).trigger('change');
                            $('#taxIncludeSelling').prop('checked', true);
                            $('#taxIncludeHpp').prop('checked', false);
                        } else {
                            Swal.fire({ icon: 'error', title: 'Failed', text: res.message || 'Something went wrong.' });
                        }
                    },
                    error: function(xhr) {
                        const err = xhr.responseJSON;
                        Swal.fire({ icon: 'error', title: 'Failed', text: err && err.message ? err.message : 'Request failed.' });
                    },
                    complete: function() {
                        btn.prop('disabled', false).html('<i class="fas fa-plus me-1"></i>Add Tax to Table');
                    }
                });
            });

            $('#cancelEditTaxBtn').on('click', function() {
                $('#editingTaxId').val('');
                $('#editingTaxPersentase').val('');
                $('#selectTax').val(null).trigger('change');
                $('#taxIncludeSelling').prop('checked', true);
                $('#taxIncludeHpp').prop('checked', false);
                syncAmountVisibility();
                $('#addTaxBtn').removeClass('btn-success').addClass('btn-warning')
                    .html('<i class="fas fa-plus me-1"></i>Add Tax to Table');
                $(this).hide();
            });

            function appendTaxRow(d, rowNum) {
                const zero_cell  = '<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">0,00</span></div>';
                const sellingVal = d.include_selling
                    ? '<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">' + formatNumber(d.nominal_pajak) + '</span></div>'
                    : zero_cell;
                const hppVal = d.include_hpp
                    ? '<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">' + formatNumber(d.nominal_pajak_hpp) + '</span></div>'
                    : zero_cell;
                const taxId   = d.id;
                const pajakId = d.id_md_pajak;
                const nama    = d.nama_pajak;
                const persen  = parseFloat(d.persentase) || 0;
                const nomJual = parseFloat(d.nominal_pajak) || 0;
                const nomHpp  = parseFloat(d.nominal_pajak_hpp) || 0;
                const incSell = d.include_selling ? 1 : 0;
                const incHpp  = d.include_hpp     ? 1 : 0;
                const $tr = $('<tr class="tax-row"></tr>')
                    .attr('data-tax-id',         taxId)
                    .attr('data-raw',             d.nominal_pajak)
                    .attr('data-raw-hpp',         d.nominal_pajak_hpp)
                    .attr('data-include-selling', incSell)
                    .attr('data-include-hpp',     incHpp);
                $tr.append('<td class="item-number-cell text-center">' + rowNum + '</td>');
                $tr.append('<td class="category-cell" style="background:#fffbea !important;color:#92400e;">Tax</td>');
                $tr.append('<td class="item-text-cell text-start"><span class="fw-semibold" style="color:#2c3e50;">' + $('<span>').text(nama).html() + '</span><small class="text-muted ms-1">(' + persen + '%)</small></td>');
                $tr.append('<td><div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">0,00</span></div></td>');
                $tr.append('<td><div class="currency-group-cell"><span class="currency-label-cell">USD</span><span class="value-cell">0,00</span></div></td>');
                $tr.append('<td class="tax-selling">' + sellingVal + '</td>');
                $tr.append('<td class="tax-hpp">' + hppVal + '</td>');
                const $editBtn = $('<button type="button" class="btn btn-primary btn-sm btn-edit-row me-1" title="Edit Tax"><i class="fas fa-edit"></i></button>')
                    .on('click', function() { editTax(taxId, pajakId, nama, incSell, incHpp, persen, nomJual, nomHpp); });
                const $delBtn  = $('<button type="button" class="btn btn-danger btn-sm btn-remove-row" title="Remove Tax"><i class="fas fa-trash-alt"></i></button>')
                    .on('click', function() { deleteTax(this, taxId); });
                $tr.append($('<td class="text-center"></td>').append($editBtn).append($delBtn));
                $('#taxTableBody').append($tr);
            }
        } // end TAX block scope

    </script>

{{-- ============================================================ --}}
{{-- COPY ITEMS FROM OTHER JO MODAL --}}
{{-- ============================================================ --}}
<div class="modal fade" id="copyItemsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius:14px;border:none;box-shadow:0 15px 50px rgba(0,0,0,0.18);">
            <div class="modal-header text-black" style="background-color:#d1fae5;border-radius:14px 14px 0 0;border-bottom:1px solid #a7f3d0;">
                <h5 class="modal-title fw-bold" style="color:#065f46;">
                    <i class="fas fa-copy me-2"></i>Copy Items from Other JO Tramper
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div id="copyStep1" class="p-4">
                    <p class="text-muted mb-3" style="font-size:.88rem;">
                        <i class="fas fa-info-circle me-1 text-info"></i>
                        Select a JO Tramper to copy items from.
                    </p>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Search JO Tramper</label>
                        <input type="text" id="copyJoSearch" class="form-control" placeholder="Type JO number or title to filter...">
                    </div>
                    <div id="copyJoList" style="max-height:380px;overflow-y:auto;border:1px solid #e5e7eb;border-radius:10px;">
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-spinner fa-spin me-2"></i>Loading JO list...
                        </div>
                    </div>
                </div>
                <div id="copyStep2" class="p-4" style="display:none;">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <button type="button" id="copyBackBtn" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Back
                        </button>
                        <div>
                            <div class="fw-bold" id="copySelectedJoTitle" style="font-size:.95rem;"></div>
                            <div class="text-muted" style="font-size:.8rem;" id="copySelectedJoSub"></div>
                        </div>
                    </div>
                    <div class="p-3 mb-3 rounded" style="background:#f0fdf4;border:1px solid #bbf7d0;">
                        <div class="fw-semibold mb-2" style="font-size:.85rem;color:#166534;">
                            <i class="fas fa-sliders-h me-1"></i>Fields to copy (checked = will be copied, unchecked = set to 0):
                        </div>
                        <div class="d-flex flex-wrap gap-4">
                            <div class="form-check mb-0">
                                <input class="form-check-input" type="checkbox" id="copyOptIncome" checked>
                                <label class="form-check-label fw-semibold" for="copyOptIncome" style="font-size:.85rem;">
                                    Income <span class="text-muted" style="font-weight:400;">(auto-detect IDR / USD)</span>
                                </label>
                            </div>
                            <div class="form-check mb-0">
                                <input class="form-check-input" type="checkbox" id="copyOptHpp" checked>
                                <label class="form-check-label fw-semibold" for="copyOptHpp" style="font-size:.85rem;">HPP (Ops Costs)</label>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" id="copySelectAll">
                            <label class="form-check-label fw-semibold" for="copySelectAll" style="font-size:.85rem;">Select All Items</label>
                        </div>
                        <span class="text-muted" id="copyItemCountLabel" style="font-size:.8rem;"></span>
                    </div>
                    <div id="copyKursInfo" style="display:none;" class="mb-2 px-1"></div>
                    <div style="max-height:340px;overflow-y:auto;border:1px solid #e5e7eb;border-radius:10px;">
                        <table class="table table-sm table-bordered mb-0">
                            <thead>
                                <tr>
                                    <th style="width:4%;background-color:#2c3e50;color:#fff;font-weight:600;position:sticky;top:0;z-index:1;" class="text-center">No</th>
                                    <th style="width:4%;background-color:#2c3e50;color:#fff;font-weight:600;position:sticky;top:0;z-index:1;" class="text-center"><i class="fas fa-check-square"></i></th>
                                    <th style="width:16%;background-color:#2c3e50;color:#fff;font-weight:600;position:sticky;top:0;z-index:1;">Category</th>
                                    <th style="width:22%;background-color:#2c3e50;color:#fff;font-weight:600;position:sticky;top:0;z-index:1;">Item</th>
                                    <th style="width:16%;background-color:#2c3e50;color:#fff;font-weight:600;position:sticky;top:0;z-index:1;">Income IDR</th>
                                    <th style="width:13%;background-color:#2c3e50;color:#fff;font-weight:600;position:sticky;top:0;z-index:1;">Income USD</th>
                                    <th style="width:11%;background-color:#2c3e50;color:#fff;font-weight:600;position:sticky;top:0;z-index:1;">Kurs</th>
                                    <th style="width:14%;background-color:#2c3e50;color:#fff;font-weight:600;position:sticky;top:0;z-index:1;">HPP</th>
                                </tr>
                            </thead>
                            <tbody id="copyItemsTableBody">
                                <tr><td colspan="8" class="text-center py-3 text-muted">
                                    <i class="fas fa-spinner fa-spin me-1"></i> Loading items...
                                </td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer" style="border-top:1px solid #f1f5f9;">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="copyConfirmBtn" class="btn fw-semibold" style="display:none;background:#059669;color:#fff;border:none;border-radius:8px;padding:8px 22px;">
                    <i class="fas fa-download me-1"></i><span id="copyConfirmBtnText">Copy Selected Items</span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    var copyJoList = [];
    var copySelectedJo = null;
    var copyItems = [];

    $('#btnCopyItems').on('click', function () {
        showCopyStep(1);
        $('#copyItemsModal').modal('show');
        loadCopyJoList();
    });

    function loadCopyJoList() {
        $('#copyJoList').html('<div class="text-center py-5 text-muted"><i class="fas fa-spinner fa-spin me-2"></i>Loading JO list...</div>');
        $.get('/data/jo-tramper-select', function (res) {
            if (!res.success) { $('#copyJoList').html('<div class="text-center py-4 text-danger">Failed to load</div>'); return; }
            copyJoList = res.data.filter(function(jo){ return jo.id != currentJoTramperId; });
            renderCopyJoList(copyJoList);
        }).fail(function(){ $('#copyJoList').html('<div class="text-center py-4 text-danger">Failed to load JO list</div>'); });
    }

    function renderCopyJoList(list) {
        if (!list.length) { $('#copyJoList').html('<div class="text-center py-5 text-muted">No other JO Trampers found.</div>'); return; }
        var html = '<div class="list-group list-group-flush">';
        list.forEach(function(jo){
            var sub = [jo.contract, jo.area].filter(Boolean).join(' · ');
            html += '<button type="button" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 px-4 copy-jo-btn"'
                + ' data-jo-id="' + jo.id + '" data-jo-text="' + escCopy(jo.text) + '" data-jo-sub="' + escCopy(sub) + '">'
                + '<div>'
                + '<div class="fw-semibold" style="font-size:.9rem;">' + escCopy(jo.text) + '</div>'
                + (sub ? '<div class="text-muted" style="font-size:.78rem;">' + escCopy(sub) + '</div>' : '')
                + '</div>'
                + '<i class="fas fa-chevron-right text-muted"></i>'
                + '</button>';
        });
        html += '</div>';
        $('#copyJoList').html(html);
    }

    $('#copyJoSearch').on('input', function(){
        var q = $(this).val().toLowerCase();
        renderCopyJoList(copyJoList.filter(function(jo){
            return jo.text.toLowerCase().includes(q)
                || (jo.contract && jo.contract.toLowerCase().includes(q))
                || (jo.area && jo.area.toLowerCase().includes(q));
        }));
    });

    $(document).on('click', '.copy-jo-btn', function(){
        copySelectedJo = { id: $(this).data('jo-id'), text: $(this).data('jo-text'), sub: $(this).data('jo-sub') };
        $('#copySelectedJoTitle').text(copySelectedJo.text);
        $('#copySelectedJoSub').text(copySelectedJo.sub || '');
        showCopyStep(2);
        loadCopyItems(copySelectedJo.id);
    });

    $('#copyBackBtn').on('click', function(){ showCopyStep(1); });

    function loadCopyItems(joId) {
        $('#copyItemsTableBody').html('<tr><td colspan="8" class="text-center py-3 text-muted"><i class="fas fa-spinner fa-spin me-1"></i> Loading...</td></tr>');
        $('#copyConfirmBtn').hide();
        $.get('/data/jo-tramper/' + joId + '/items', function(res){
            if (!res.success){ $('#copyItemsTableBody').html('<tr><td colspan="8" class="text-center py-3 text-danger">Failed to load items</td></tr>'); return; }
            copyItems = res.data;
            renderCopyItemsTable(copyItems);
            $('#copyItemCountLabel').text(copyItems.length + ' item(s) available');
            $('#copySelectAll').prop('checked', false);
            updateCopyConfirmBtn();
        }).fail(function(){ $('#copyItemsTableBody').html('<tr><td colspan="8" class="text-center py-3 text-danger">Failed to load items</td></tr>'); });
    }

    function renderCopyItemsTable(items) {
        if (!items.length) {
            $('#copyItemsTableBody').html('<tr><td colspan="8" class="text-center py-3 text-muted">This JO has no items.</td></tr>');
            $('#copyKursInfo').hide();
            return;
        }
        var kursItem = items.find(function(it){ return parseFloat(it.kurs_usd) > 0; });
        if (kursItem) {
            var kursDateStr = '';
            if (kursItem.tgl_kurs_usd) {
                var d = new Date(kursItem.tgl_kurs_usd);
                var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
                kursDateStr = d.getDate() + ' ' + months[d.getMonth()] + ' ' + d.getFullYear();
            }
            $('#copyKursInfo').html(
                '<div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded" style="background:#fefce8;border:1px solid #fde68a;font-size:.82rem;">'
                + '<i class="fas fa-exchange-alt" style="color:#d97706;"></i>'
                + '<span style="color:#92400e;"><strong>Exchange Rate:</strong> IDR ' + formatNumber(kursItem.kurs_usd)
                + (kursDateStr ? ' &nbsp;·&nbsp; <strong>Date:</strong> ' + kursDateStr : '')
                + '</span>'
                + '</div>'
            ).show();
        } else {
            $('#copyKursInfo').hide();
        }
        var grouped = {}, order = [];
        items.forEach(function(item, idx) {
            item._idx = idx;
            if (!grouped[item.invoice_ctg]) { grouped[item.invoice_ctg] = []; order.push(item.invoice_ctg); }
            grouped[item.invoice_ctg].push(item);
        });
        var html = '', rowNum = 1;
        order.forEach(function(cat) {
            var catItems = grouped[cat];
            catItems.forEach(function(item, ci) {
                var isUsd = parseFloat(item.pendapatan_usd) > 0;
                var incomeIDR = parseFloat(item.pendapatan_idr) || 0;
                var incomeUSD = parseFloat(item.pendapatan_usd) || 0;
                var kursVal   = parseFloat(item.kurs_usd) || 0;
                var incomeIDRHtml = '<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell' + (isUsd ? '" style="color:#9ca3af;"' : '"') + '>' + (isUsd ? '0,00' : formatNumber(incomeIDR)) + '</span></div>';
                var incomeUSDHtml = '<div class="currency-group-cell"><span class="currency-label-cell">USD</span><span class="value-cell' + (!isUsd ? '" style="color:#9ca3af;"' : '"') + '>' + (isUsd ? formatNumber(incomeUSD) : '0,00') + '</span></div>';
                var kursHtml = '<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell' + (!isUsd || !kursVal ? '" style="color:#9ca3af;"' : '"') + '>' + (isUsd && kursVal > 0 ? formatNumber(kursVal) : '0,00') + '</span></div>';
                var categoryCell = '';
                if (ci === 0) categoryCell = '<td class="align-middle" style="font-size:.82rem;font-weight:600;" rowspan="' + catItems.length + '">' + escCopy(cat) + '</td>';
                html += '<tr>'
                    + '<td class="text-center align-middle" style="font-size:.82rem;">' + rowNum + '</td>'
                    + '<td class="text-center align-middle"><input type="checkbox" class="form-check-input copy-item-chk" data-item-idx="' + item._idx + '"></td>'
                    + categoryCell
                    + '<td class="align-middle fw-semibold" style="font-size:.82rem;">' + escCopy(item.invoice_typ) + '</td>'
                    + '<td class="align-middle" style="font-size:.82rem;">' + incomeIDRHtml + '</td>'
                    + '<td class="align-middle" style="font-size:.82rem;">' + incomeUSDHtml + '</td>'
                    + '<td class="align-middle" style="font-size:.82rem;">' + kursHtml + '</td>'
                    + '<td class="align-middle" style="font-size:.82rem;"><div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">' + formatNumber(parseFloat(item.hpp_ops)||0) + '</span></div></td>'
                    + '</tr>';
                rowNum++;
            });
        });
        $('#copyItemsTableBody').html(html);
    }

    $('#copySelectAll').on('change', function(){
        $('.copy-item-chk').prop('checked', $(this).is(':checked'));
        updateCopyConfirmBtn();
    });

    $(document).on('change', '.copy-item-chk', function(){
        var all = $('.copy-item-chk').length, checked = $('.copy-item-chk:checked').length;
        $('#copySelectAll').prop('checked', all===checked).prop('indeterminate', checked>0 && checked<all);
        updateCopyConfirmBtn();
    });

    function updateCopyConfirmBtn(){
        var n = $('.copy-item-chk:checked').length;
        if (n > 0){ $('#copyConfirmBtnText').text('Copy ' + n + ' Item(s)'); $('#copyConfirmBtn').show(); }
        else { $('#copyConfirmBtn').hide(); }
    }

    $('#copyConfirmBtn').on('click', function(){
        var idxs = [];
        $('.copy-item-chk:checked').each(function(){ idxs.push(parseInt($(this).data('item-idx'))); });
        if (!idxs.length) return;
        var copyIncome = $('#copyOptIncome').is(':checked');
        var copyHpp    = $('#copyOptHpp').is(':checked');
        var items      = idxs.map(function(i){ return copyItems[i]; });
        $('#copyItemsModal').modal('hide');
        showFloatingAlert('saving', 'Copying ' + items.length + ' item(s)...');
        var chain = Promise.resolve(), ok = 0, fail = 0;
        items.forEach(function(item){
            chain = chain.then(function(){
                var isUsd = parseFloat(item.pendapatan_usd) > 0;
                return $.ajax({
                    url: '/data/jo-tramper/item/store',
                    method: 'POST',
                    data: {
                        id_jo_tram:    currentJoTramperId,
                        id_md_invoice: item.id_md_invoice,
                        invoice_ctg:   item.invoice_ctg,
                        pendapatan_idr: (copyIncome && !isUsd) ? item.pendapatan_idr : 0,
                        pendapatan_usd: (copyIncome && isUsd)  ? item.pendapatan_usd : 0,
                        kurs_usd:       (copyIncome && isUsd)  ? item.kurs_usd       : 0,
                        tgl_kurs_usd:   (copyIncome && isUsd)  ? item.tgl_kurs_usd   : null,
                        hpp_ops:        copyHpp ? item.hpp_ops : 0,
                        note: '',
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(res){
                        if (res.success){
                            ok++;
                            var newId = res.data.id_jo_tram_item || res.data.id;
                            $('.no-items-row').remove();
                            insertRowWithCategoryGrouping(newId, item.invoice_ctg, item.invoice_typ, res.data, item.kurs_usd, false);
                        } else { fail++; }
                    },
                    error: function(){ fail++; }
                });
            });
        });
        chain.then(function(){
            updateGrandTotal();
            syncLpjNote();
            if (fail===0) showFloatingAlert('success', ok + ' item(s) copied successfully!');
            else showFloatingAlert('error', ok + ' copied, ' + fail + ' failed.');
        });
    });

    function showCopyStep(step){
        if (step===1){ $('#copyStep1').show(); $('#copyStep2').hide(); $('#copyConfirmBtn').hide(); $('#copyJoSearch').val(''); }
        else { $('#copyStep1').hide(); $('#copyStep2').show(); }
    }

    function escCopy(str){ if(!str) return ''; return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
})();
</script>


{{-- ============================================================ --}}
{{-- EDIT ALL ITEMS MODAL --}}
{{-- ============================================================ --}}
<div class="modal fade" id="editAllModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width:1100px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius:16px;overflow:hidden;">
            <div class="modal-header border-0" style="background-color:#d1fae5;padding:1rem 1.5rem;">
                <div>
                    <h5 class="modal-title fw-bold mb-0" style="color:#065f46;"><i class="fas fa-table me-2"></i>Edit All Items</h5>
                    <div style="font-size:.8rem;color:#059669;margin-top:2px;">Edit nominal for all items at once</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 pt-3">
                <div id="editAllBody"></div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success fw-bold px-4" id="btnSaveAllItems"><i class="fas fa-save me-1"></i>Save All</button>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    var editAllRows = [];

    $('#btnEditAllItems').on('click', function () {
        if (!$('#itemsTableBody .item-row').length) {
            showFloatingAlert('error', 'No items to edit.');
            return;
        }
        openEditAllModal();
    });

    function openEditAllModal() {
        editAllRows = [];
        var rowNum = 0;

        // Kumpulkan semua data dulu untuk hitung rowspan category
        $('#itemsTableBody .item-row').each(function () {
            var $row = $(this);
            var itemId   = $row.data('item-id');
            var invoiceId = $row.data('invoice-id');
            var category = $row.data('category') || '';
            var itemText = $row.data('item-text') || '';
            var kursVal  = parseFloat($row.data('kurs-usd')) || 0;

            var hasCategoryCell = $row.find('.category-cell').length > 0;
            var offset = hasCategoryCell ? 0 : -1;
            var idrVal = parseRupiah($row.find('td').eq(3 + offset).find('.value-cell').text().trim()) || 0;
            var usdVal = parseRupiah($row.find('td').eq(4 + offset).find('.value-cell').text().trim()) || 0;
            var hppVal = parseRupiah($row.find('td').eq(6 + offset).find('.value-cell').text().trim()) || 0;

            var sellVal = idrVal > 0 ? idrVal : (usdVal > 0 && kursVal > 0 ? usdVal * kursVal : 0);
            editAllRows.push({ itemId: itemId, invoiceId: invoiceId, category: category, itemText: itemText, idr: idrVal, usd: usdVal, hpp: hppVal, kurs: kursVal, sell: sellVal });
        });

        // Hitung rowspan per category
        var categorySpans = {};
        editAllRows.forEach(function(r) {
            categorySpans[r.category] = (categorySpans[r.category] || 0) + 1;
        });
        var categoryRendered = {};

        var tbody = '';
        editAllRows.forEach(function(r) {
            var isUsd      = r.usd > 0;
            var idrDisabled = isUsd ? 'readonly style="background:#f3f4f6;color:#9ca3af;text-align:right;"' : 'style="text-align:right;"';
            var usdDisabled = !isUsd ? 'readonly style="background:#f3f4f6;color:#9ca3af;text-align:right;"' : 'style="text-align:right;"';

            tbody += '<tr>';

            // Category cell — hanya render sekali per category (rowspan)
            if (!categoryRendered[r.category]) {
                var span = categorySpans[r.category];
                tbody += '<td rowspan="' + span + '" class="category-cell" style="vertical-align:middle;font-size:.78rem;color:#6b7280;text-align:center;background:#f8f9fa;font-weight:600;">' + r.category + '</td>';
                categoryRendered[r.category] = true;
            }

            tbody += '<td style="vertical-align:middle;font-size:.82rem;">' + r.itemText + '</td>';
            tbody += '<td style="vertical-align:middle;min-width:150px;"><div class="currency-group-cell"><span class="currency-label-cell">IDR</span>';
            tbody += '<input type="text" class="form-control form-control-sm edit-all-idr" data-idx="' + rowNum + '" ' + idrDisabled + ' value="' + (r.idr > 0 ? formatNumber(r.idr) : '') + '" placeholder="0,00" autocomplete="off"></div></td>';
            tbody += '<td style="vertical-align:middle;min-width:150px;"><div class="currency-group-cell"><span class="currency-label-cell">USD</span>';
            tbody += '<input type="text" class="form-control form-control-sm edit-all-usd" data-idx="' + rowNum + '" ' + usdDisabled + ' value="' + (r.usd > 0 ? formatNumber(r.usd) : '') + '" placeholder="0,00" autocomplete="off"></div></td>';
            tbody += '<td style="vertical-align:middle;min-width:150px;"><div class="currency-group-cell"><span class="currency-label-cell">IDR</span>';
            tbody += '<input type="text" class="form-control form-control-sm edit-all-hpp" data-idx="' + rowNum + '" data-sell="' + r.sell + '" style="text-align:right;" value="' + (r.hpp > 0 ? formatNumber(r.hpp) : '') + '" placeholder="0,00" autocomplete="off"></div></td>';
            tbody += '</tr>';
            rowNum++;
        });

        var tableHtml = '<div class="table-responsive" style="max-height:60vh;overflow-y:auto;">';
        tableHtml += '<table class="table table-sm table-bordered mb-0 align-middle" style="font-size:.82rem;">';
        tableHtml += '<thead><tr>';
        tableHtml += '<th style="background-color:#2c3e50;color:#fff;font-weight:600;position:sticky;top:0;z-index:1;min-width:90px;">Category</th>';
        tableHtml += '<th style="background-color:#2c3e50;color:#fff;font-weight:600;position:sticky;top:0;z-index:1;">Item</th>';
        tableHtml += '<th style="background-color:#2c3e50;color:#fff;font-weight:600;position:sticky;top:0;z-index:1;min-width:150px;">Income IDR</th>';
        tableHtml += '<th style="background-color:#2c3e50;color:#fff;font-weight:600;position:sticky;top:0;z-index:1;min-width:150px;">Income USD</th>';
        tableHtml += '<th style="background-color:#2c3e50;color:#fff;font-weight:600;position:sticky;top:0;z-index:1;min-width:150px;">HPP</th>';
        tableHtml += '</tr></thead><tbody>' + tbody + '</tbody></table></div>';

        $('#editAllBody').html(tableHtml);

        // Auto-format rupiah saat mengetik (sama seperti setupRupiahInput)
        $('#editAllBody').on('input', '.edit-all-idr,.edit-all-usd,.edit-all-hpp', function(){
            var cursorPos    = this.selectionStart;
            var beforeCursor = this.value.substring(0, cursorPos);
            var formatted    = formatRupiah(this.value);
            this.value       = formatted;

            // Pertahankan posisi cursor
            if (!beforeCursor.includes(',')) {
                var digitsBeforeCursor = beforeCursor.replace(/\D/g, '').length;
                var newPos = 0, digitCount = 0;
                for (var i = 0; i < this.value.length; i++) {
                    if (/\d/.test(this.value[i])) {
                        digitCount++;
                        if (digitCount === digitsBeforeCursor) { newPos = i + 1; break; }
                    }
                }
                this.setSelectionRange(newPos, newPos);
            } else {
                var commaPos     = this.value.indexOf(',');
                var decimalDigits = (beforeCursor.split(',')[1] || '').length;
                var newPos       = commaPos + 1 + Math.min(decimalDigits, 2);
                this.setSelectionRange(newPos, newPos);
            }

            // IDR/USD mutual exclusion
            var cls = $(this).hasClass('edit-all-idr') ? 'idr' : ($(this).hasClass('edit-all-usd') ? 'usd' : null);
            if (cls) {
                var idx  = $(this).data('idx');
                var val  = parseRupiah(this.value);
                if (cls === 'idr') {
                    var $usd = $('#editAllBody .edit-all-usd[data-idx="' + idx + '"]');
                    if (val > 0) { $usd.val('').prop('readonly', true).css({'background':'#f3f4f6','color':'#9ca3af'}); }
                    else         { $usd.prop('readonly', false).css({'background':'','color':''}); }
                } else {
                    var $idr = $('#editAllBody .edit-all-idr[data-idx="' + idx + '"]');
                    if (val > 0) { $idr.val('').prop('readonly', true).css({'background':'#f3f4f6','color':'#9ca3af'}); }
                    else         { $idr.prop('readonly', false).css({'background':'','color':''}); }
                }
                // Update data-sell pada input HPP agar validasi memakai sell terbaru
                var kursRow = editAllRows[idx] ? editAllRows[idx].kurs : 0;
                var idrNow  = parseRupiah($('#editAllBody .edit-all-idr[data-idx="' + idx + '"]').val()) || 0;
                var usdNow  = parseRupiah($('#editAllBody .edit-all-usd[data-idx="' + idx + '"]').val()) || 0;
                var newSell = idrNow > 0 ? idrNow : (usdNow > 0 && kursRow > 0 ? usdNow * kursRow : 0);
                $('#editAllBody .edit-all-hpp[data-idx="' + idx + '"]').data('sell', newSell).attr('data-sell', newSell);
                // Re-trigger HPP validation
                $('#editAllBody .edit-all-hpp[data-idx="' + idx + '"]').trigger('input');
            }
        });

        // Validasi realtime HPP vs Sell Price di Edit All
        $('#editAllBody').on('input', '.edit-all-hpp', function(){
            var $inp    = $(this);
            var idx     = $inp.data('idx');
            var hppVal  = parseRupiah($inp.val()) || 0;
            var sellVal = parseFloat($inp.data('sell')) || 0;
            var idrNow  = parseRupiah($('#editAllBody .edit-all-idr[data-idx="' + idx + '"]').val()) || 0;
            var usdNow  = parseRupiah($('#editAllBody .edit-all-usd[data-idx="' + idx + '"]').val()) || 0;
            var kursNow = editAllRows[idx] ? editAllRows[idx].kurs : 0;
            if (idrNow > 0) sellVal = idrNow;
            else if (usdNow > 0 && kursNow > 0) sellVal = usdNow * kursNow;

            var $warn = $inp.closest('td').find('.hpp-warn-edit-all');
            if (sellVal > 0 && hppVal > sellVal) {
                $inp.css({'border-color':'#dc3545','box-shadow':'0 0 0 0.2rem rgba(220,53,69,0.25)'});
                if (!$warn.length) {
                    $inp.closest('td').append('<small class="hpp-warn-edit-all d-block mt-1" style="color:#dc3545;font-weight:600;font-size:.75rem;"><i class="fas fa-exclamation-triangle me-1"></i>HPP must not exceed Sell Price</small>');
                }
            } else {
                $inp.css({'border-color':'','box-shadow':''});
                $warn.remove();
            }
        });

        // Blur: pastikan selalu ada 2 angka di belakang koma
        $('#editAllBody').on('blur', '.edit-all-idr,.edit-all-usd,.edit-all-hpp', function(){
            if (this.value) {
                if (!this.value.includes(',')) {
                    this.value = this.value + ',00';
                } else {
                    var parts = this.value.split(',');
                    if (parts[1] !== undefined) {
                        if (parts[1].length === 0)      this.value = parts[0] + ',00';
                        else if (parts[1].length < 2)   this.value = parts[0] + ',' + parts[1].padEnd(2, '0');
                    }
                }
            }
        });

        $('#editAllModal').modal('show');
    }

    $('#btnSaveAllItems').on('click', function () {
        var rows = [];
        var hasError = false;

        editAllRows.forEach(function (r, idx) {
            var idrVal = parseRupiah($('#editAllBody .edit-all-idr[data-idx="' + idx + '"]').val()) || 0;
            var usdVal = parseRupiah($('#editAllBody .edit-all-usd[data-idx="' + idx + '"]').val()) || 0;
            var hppVal = parseRupiah($('#editAllBody .edit-all-hpp[data-idx="' + idx + '"]').val()) || 0;

            var kursVal = r.kurs, kursDate = null;
            if (usdVal > 0) {
                kursVal  = parseRupiah($('#global_kurs_usd_display').val()) || r.kurs;
                kursDate = $('#global_tgl_kurs_usd').val() || null;
                if (!kursVal || !kursDate) { showFloatingAlert('error', 'Kurs rate and date are required for USD items'); hasError = true; return; }
            }
            rows.push({ itemId: r.itemId, invoiceId: r.invoiceId, category: r.category, idr: idrVal, usd: usdVal, hpp: hppVal, kurs: usdVal > 0 ? kursVal : 0, kursDate: usdVal > 0 ? kursDate : null });
        });

        // Validasi HPP tidak melebihi sell price
        editAllRows.forEach(function(r, idx) {
            var idrNow  = parseRupiah($('#editAllBody .edit-all-idr[data-idx="' + idx + '"]').val()) || 0;
            var usdNow  = parseRupiah($('#editAllBody .edit-all-usd[data-idx="' + idx + '"]').val()) || 0;
            var hppNow  = parseRupiah($('#editAllBody .edit-all-hpp[data-idx="' + idx + '"]').val()) || 0;
            var kursNow = (usdNow > 0 ? (parseRupiah($('#global_kurs_usd_display').val()) || r.kurs) : r.kurs);
            var sellNow = idrNow > 0 ? idrNow : (usdNow > 0 && kursNow > 0 ? usdNow * kursNow : 0);
            if (sellNow > 0 && hppNow > sellNow) {
                showFloatingAlert('error', 'HPP item "' + r.itemText + '" exceeds Sell Price (' + formatNumber(sellNow) + '). Please fix before saving.');
                hasError = true;
            }
        });

        if (hasError || !rows.length) return;

        var $btn = $('#btnSaveAllItems');
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i>Saving...');
        showFloatingAlert('saving', 'Saving ' + rows.length + ' item(s)...');

        var chain = Promise.resolve(), ok = 0, fail = 0;
        rows.forEach(function (r) {
            chain = chain.then(function () {
                return $.ajax({
                    url: '/data/jo-tramper/item/update/' + r.itemId,
                    method: 'PUT',
                    data: {
                        id_jo_tram:    currentJoTramperId,
                        id_md_invoice: r.invoiceId,
                        invoice_ctg:   r.category,
                        pendapatan_idr: r.idr,
                        pendapatan_usd: r.usd,
                        hpp_ops:        r.hpp,
                        kurs_usd:       r.kurs,
                        tgl_kurs_usd:   r.kursDate,
                        note:           '',
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (res) {
                        if (res.success) {
                            ok++;
                            var $tr = $('#itemsTableBody .item-row[data-item-id="' + r.itemId + '"]');
                            $tr.attr('data-kurs-usd', r.kurs);
                            var hasCat = $tr.find('.category-cell').length > 0;
                            var off = hasCat ? 0 : -1;
                            var newIdr  = parseFloat(res.data.pendapatan_idr) || 0;
                            var newUsd  = parseFloat(res.data.pendapatan_usd) || 0;
                            var newSell = parseFloat(res.data.hargajual_idr)   || 0;
                            var newHpp  = parseFloat(res.data.hpp_ops)          || 0;
                            $tr.find('td').eq(3 + off).html('<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell' + (newUsd > 0 ? '" style="color:#9ca3af;"' : '"') + '>' + (newUsd > 0 ? '0,00' : formatNumber(newIdr)) + '</span></div>');
                            $tr.find('td').eq(4 + off).html('<div class="currency-group-cell"><span class="currency-label-cell">USD</span><span class="value-cell' + (newUsd <= 0 ? '" style="color:#9ca3af;"' : '"') + '>' + (newUsd > 0 ? formatNumber(newUsd) : '0,00') + '</span></div>');
                            $tr.find('td').eq(5 + off).html('<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">' + formatNumber(newSell) + '</span></div>');
                            $tr.find('td').eq(6 + off).html('<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">' + formatNumber(newHpp) + '</span></div>');
                            updateGrandTotal();
                        } else { fail++; }
                    }
                // Tangkap rejection agar chain tidak berhenti
                }).catch(function () { fail++; });
            });
        });

        chain.then(function () {
            $('#editAllModal').modal('hide');
            updateGrandTotal();
            $.ajax({
                url: '/data/jo-tramper/pajak/recalc/' + currentJoTramperId,
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
            }).then(function (res) {
                if (res && res.success && res.items) {
                    res.items.forEach(function (p) {
                        var $r = $('#taxTableBody tr.tax-row[data-tax-id="' + p.id + '"]');
                        if ($r.length) {
                            if (p.include_selling) $r.find('.tax-selling').html('<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">' + formatNumber(p.nominal_pajak) + '</span></div>');
                            if (p.include_hpp)     $r.find('.tax-hpp').html('<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">' + formatNumber(p.nominal_pajak_hpp) + '</span></div>');
                        }
                    });
                    updateGrandTotal();
                }
            });
            $btn.prop('disabled', false).html('<i class="fas fa-save me-1"></i>Save All');
            syncLpjNote();
            if (fail === 0) showFloatingAlert('success', ok + ' item(s) saved successfully!');
            else showFloatingAlert('error', ok + ' saved, ' + fail + ' failed.');
        }).catch(function () {
            $btn.prop('disabled', false).html('<i class="fas fa-save me-1"></i>Save All');
            showFloatingAlert('error', 'An unexpected error occurred. ' + ok + ' item(s) saved, ' + fail + ' failed.');
        });
    });

    $('#editAllModal').on('hidden.bs.modal', function() {
        $('#editAllBody').off('focus blur input');
        $('#editAllBody').html('');
    });
})();
</script>

@endpush
