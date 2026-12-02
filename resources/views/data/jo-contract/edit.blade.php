@extends('layouts.app')

@section('title', 'Edit JO Contract')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css"
        rel="stylesheet" />
    <style>
        .joContractEditPage .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.08);
        }

        .joContractEditPage .card-header {
            border-radius: 10px 10px 0 0 !important;
            padding: 1rem 1.5rem;
            font-weight: 600;
        }

        .joContractEditPage .form-control:focus,
        .joContractEditPage .form-select:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.25);
        }

        .joContractEditPage .form-label {
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .joContractEditPage .btn {
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .joContractEditPage .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .joContractEditPage .btn-success {
            background-color: var(--primary-green);
            border-color: var(--primary-green);
        }

        .joContractEditPage .btn-success:hover {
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

        .floating-badge-alert .spinner-border {
            width: 1.2rem;
            height: 1.2rem;
            border-width: 2px;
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

        .btn-edit-item {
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

        .btn-edit-item:hover {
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

        .table-items tbody tr:hover td {
            background-color: #f8f9fa;
        }

        .table-items .item-number-cell {
            font-weight: 600;
            color: #2c3e50;
            background-color: #ecf0f1 !important;
            text-align: center;
        }

        .table-items .category-cell {
            background: #e8f5e9 !important;
            color: #2c3e50;
            font-weight: 600;
        }

        /* ── Rows added from LPJ — blue tint ── */
        .joContractEditPage .table-items tbody tr.row-from-lpj td {
            background: #eff6ff !important;
        }

        .joContractEditPage .table-items tbody tr.row-from-lpj:hover td {
            background: #dbeafe !important;
        }

        .joContractEditPage .table-items tbody tr.row-from-lpj .category-cell {
            background: #dbeafe !important;
        }

        .joContractEditPage .table-items tbody tr.row-from-lpj .item-number-cell {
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


        .currency-group-cell {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .currency-label-cell {
            background-color: #e9ecef;
            color: #495057;
            border: 1px solid #ced4da;
            padding: 0.2rem 0.5rem;
            font-size: 0.78rem;
            border-radius: 4px;
            min-width: 42px;
            text-align: center;
            font-weight: 600;
            white-space: nowrap;
        }

        .value-cell {
            flex: 1;
            text-align: right;
            font-weight: 600;
            font-size: 0.88rem;
            color: #2c3e50;
        }
        .no-items-row td {
            text-align: center;
            padding: 50px 20px;
            color: #6c757d;
            background: #f8f9fa !important;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .action-buttons .btn {
            border-radius: 8px;
            padding: 0.6rem 1.2rem;
            font-weight: 600;
            transition: all 0.3s;
        }

        .action-buttons .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        /* FINAL SAVE BUTTON */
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

        /* Radio button group — override Bootstrap blue dengan hijau */
        .btn-check:checked+.btn-outline-primary {
            background-color: #059669 !important;
            border-color: #059669 !important;
            color: white !important;
        }

        .btn-outline-primary {
            color: #059669 !important;
            border-color: #059669 !important;
        }

        .btn-outline-primary:hover {
            background-color: #d1fae5 !important;
            border-color: #059669 !important;
            color: #059669 !important;
        }

        .btn-check:focus+.btn-outline-primary {
            box-shadow: 0 0 0 0.2rem rgba(5, 150, 105, 0.25) !important;
        }
    </style>
@endpush

@section('content')
    <!-- FLOATING BADGE ALERT -->
    <div id="floatingBadgeAlert" class="floating-badge-alert">
        <i class="fas fa-circle-notch fa-spin" id="alertIcon"></i>
        <div class="alert-text" id="alertText">Processing...</div>
    </div>

    <div class="container-fluid joContractEditPage">
        <div class="row">

            <div class="col-lg-12">
                <!-- Page Header Card -->
                <div class="card shadow mb-4">
                    <div class="card-header text-black d-flex justify-content-between align-items-center"
                        style="background-color: #d1fae5">
                        <span class="fw-bold"><i class="fas fa-edit me-2"></i>Edit JO Contract</span>
                        <div class="d-flex gap-2 align-items-center">
                            <a href="{{ route('jo-contract.index') }}" class="btn btn-light btn-sm">
                                <i class="fas fa-arrow-left me-1"></i> Back
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Hidden State -->
                <input type="hidden" id="current_jo_contract_id" value="{{ $joContract->id_jo_cont }}">

                <form id="joContractForm">
                    @csrf

                    <!-- JO Contract Info Card -->
                    <div class="card shadow mb-4">
                        <div class="card-header text-black" style="background-color: #d1fae5">
                            <h6 class="mb-0"><i class="fas fa-file-contract me-2"></i>JO Contract Information</h6>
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
                                            value="{{ $joContract->no_jo_cont ?? '-' }}" readonly
                                            style="background-color:#e9ecef; color:#2c3e50; letter-spacing:1px;">
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required-field">JO Date</label>
                                    <input type="date" name="tgl_jo_cont" id="tgl_jo_cont" class="form-control"
                                        value="{{ $joContract->tgl_jo_cont ? $joContract->tgl_jo_cont->format('Y-m-d') : '' }}">
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label required-field">Contract</label>

                                    <!-- Search Type Selection -->
                                    <div class="mb-2">
                                        <div class="btn-group" role="group">
                                            <input type="radio" class="btn-check" name="search_type" id="search_nomor"
                                                value="nomor" checked>
                                            <label class="btn btn-outline-primary btn-sm" for="search_nomor">
                                                <i class="fas fa-hashtag me-1"></i>Nomor
                                            </label>

                                            <input type="radio" class="btn-check" name="search_type" id="search_name"
                                                value="name">
                                            <label class="btn btn-outline-primary btn-sm" for="search_name">
                                                <i class="fas fa-file-contract me-1"></i>Name
                                            </label>

                                            <input type="radio" class="btn-check" name="search_type" id="search_customer"
                                                value="customer">
                                            <label class="btn btn-outline-primary btn-sm" for="search_customer">
                                                <i class="fas fa-user me-1"></i>Customer
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Search Input -->
                                    <div class="input-group mb-2">
                                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                                        <input type="text" id="contract_search" class="form-control"
                                            placeholder="Search contract by number..." autocomplete="off"
                                            value="{{ $joContract->contract->no_contract }} - {{ $joContract->contract->contract }}">
                                        <button class="btn btn-outline-secondary" type="button" id="clear_search">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>

                                    <!-- Search Results Dropdown -->
                                    <div style="position: relative;">
                                        <div id="search_results" class="list-group"
                                            style="display: none; max-height: 250px; overflow-y: auto; position: absolute;
                                                   top: 0; left: 0; right: 0; z-index: 1000;
                                                   box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                                                   border-radius: 0 0 6px 6px;">
                                        </div>
                                    </div>

                                    <!-- Hidden Select for Form Submission -->
                                    <select name="id_md_cont" id="id_md_cont" class="form-select d-none" required>
                                        <option value="{{ $joContract->id_md_cont }}" selected>
                                            {{ $joContract->contract->no_contract }}
                                        </option>
                                    </select>

                                    @error('id_md_cont')
                                        <div class="invalid-feedback d-block">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror

                                    <!-- Contract Preview Card -->
                                    <div id="contract_preview" class="card mt-3" style="display: block;">
                                        <div class="card-header bg-light">
                                            <strong><i class="fas fa-file-contract me-2"></i>Selected Contract</strong>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <table class="table table-sm table-borderless">
                                                        <tr>
                                                            <td width="40%"><strong>No. Contract</strong></td>
                                                            <td width="5%">:</td>
                                                            <td id="preview_no_contract">
                                                                {{ $joContract->contract->no_contract }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Contract</strong></td>
                                                            <td>:</td>
                                                            <td id="preview_contract_name">
                                                                {{ $joContract->contract->contract }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Customer</strong></td>
                                                            <td>:</td>
                                                            <td id="preview_customer">
                                                                {{ $joContract->contract->customer->customer ?? '-' }}</td>
                                                        </tr>
                                                    </table>
                                                </div>
                                                <div class="col-md-6">
                                                    <table class="table table-sm table-borderless">
                                                        <tr>
                                                            <td width="40%"><strong>Expenditure</strong></td>
                                                            <td width="5%">:</td>
                                                            <td id="preview_expenditure">
                                                                {{ $joContract->contract->expenditure ? 'Rp ' . number_format($joContract->contract->expenditure, 0, ',', '.') : '-' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Start Date</strong></td>
                                                            <td>:</td>
                                                            <td id="preview_start_date">
                                                                {{ $joContract->contract->date_start ? \Carbon\Carbon::parse($joContract->contract->date_start)->format('d M Y') : '-' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>End Date</strong></td>
                                                            <td>:</td>
                                                            <td id="preview_end_date">
                                                                {{ $joContract->contract->date_end ? \Carbon\Carbon::parse($joContract->contract->date_end)->format('d M Y') : '-' }}
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                            @if ($joContract->contract->note)
                                                <div class="row" id="preview_note_section">
                                                    <div class="col-12">
                                                        <hr>
                                                        <strong>Note:</strong>
                                                        <p class="mb-0 text-muted" id="preview_note">
                                                            {{ $joContract->contract->note }}
                                                        </p>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label class="form-label required-field">Area</label>
                                    <select name="id_md_area" id="id_md_area" class="form-select">
                                        <option value="">Select Area</option>
                                        @foreach ($areas as $area)
                                            <option value="{{ $area->id_md_area }}"
                                                {{ $joContract->id_md_area == $area->id_md_area ? 'selected' : '' }}>
                                                {{ $area->area }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required-field">Title</label>
                                <input type="text" name="title" id="title" class="form-control"
                                    value="{{ $joContract->title }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Note</label>
                                <textarea name="note" id="note" class="form-control" rows="3">{{ $joContract->note }}</textarea>
                            </div>

                            <!-- Save Header Button -->
                            <div class="d-flex justify-content-end">
                                <button type="button" class="btn btn-success" id="btnSaveHeader">
                                    <i class="fas fa-save me-1"></i> Update
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- JO Contract Items Card -->
                    <div class="card shadow mb-4" id="itemsCard">
                        <div class="card-header text-black" style="background-color: #d1fae5">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center gap-2">
                                    <h6 class="mb-0"><i class="fas fa-list me-2"></i>JO Contract Items</h6>
                                    <button type="button" id="btnCopyItems" class="btn btn-sm fw-semibold"
                                        style="background:#0ea5e9;color:#fff;border:none;border-radius:7px;padding:5px 14px;font-size:.82rem;">
                                        <i class="fas fa-copy me-1"></i>Copy from Other JO
                                    </button>
                                    <button type="button" id="btnEditAllItems" class="btn btn-sm fw-semibold"
                                        style="background:#f59e0b;color:#fff;border:none;border-radius:7px;padding:5px 14px;font-size:.82rem;">
                                        <i class="fas fa-table me-1"></i>Edit All Items
                                    </button>

                                </div>
                                <!-- KURS SECTION -->
                                <div class="kurs-section d-flex gap-3 align-items-center mb-0"
                                    style="padding: 10px 15px;">
                                    <div>
                                        <label class="form-label mb-1">Kurs Date</label>
                                        <input type="datetime-local" name="global_tgl_kurs_usd" id="global_tgl_kurs_usd"
                                            class="form-control form-control-sm" style="min-width: 200px;">
                                    </div>
                                    <div>
                                        <label class="form-label mb-1">Kurs Rate</label>
                                        <input type="text" id="global_kurs_usd_display"
                                            class="form-control form-control-sm" style="min-width: 130px;">
                                        <input type="hidden" name="global_kurs_usd" id="global_kurs_usd"
                                            value="">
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

                                <input type="hidden" id="editing_item_id" value="">

                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label required-field">Category</label>
                                        <select id="input_category" class="form-select">
                                            <option value="">Select Category</option>
                                            @foreach ($invoices->groupBy('invoice_ctg') as $category => $invoiceGroup)
                                                <option value="{{ $category }}">{{ $category }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label class="form-label required-field">Item</label>
                                        <select id="input_item" class="form-select" disabled>
                                            <option value="">Select category first</option>
                                        </select>
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">Note (Optional)</label>
                                        <textarea id="input_note" class="form-control" rows="5" placeholder="Add notes for this item..."></textarea>
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Income (IDR)</label>
                                        <div class="currency-group">
                                            <span class="currency-label">IDR</span>
                                            <input type="text" id="input_pendapatan_idr"
                                                class="form-control currency-input">
                                        </div>
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Income (USD)</label>
                                        <div class="currency-group">
                                            <span class="currency-label">USD</span>
                                            <input type="text" id="input_pendapatan_usd"
                                                class="form-control currency-input">
                                        </div>
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Selling Price (IDR)</label>
                                        <div class="currency-group">
                                            <span class="currency-label">IDR</span>
                                            <input type="text" id="input_harga_jual"
                                                class="form-control currency-input" readonly>
                                        </div>
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">HPP (Ops Costs)</label>
                                        <div class="currency-group">
                                            <span class="currency-label">IDR</span>
                                            <input type="text" id="input_hpp" class="form-control currency-input">
                                        </div>
                                    </div>

                                    <div class="col-12 mb-3 d-flex justify-content-end gap-2">
                                        <button type="button" class="btn btn-add-to-table"
                                            id="btnAddToTable">
                                            <i class="fas fa-arrow-down"></i> Add to Table
                                        </button>
                                        <button type="button" class="btn btn-edit-item" id="btnCancelEdit"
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
                                            <th style="width: 5%;">No</th>
                                            <th style="width: 13%;">Category</th>
                                            <th style="width: 13%;">Item</th>
                                            <th style="width: 12%;">Income (IDR)</th>
                                            <th style="width: 12%;">Income (USD)</th>
                                            <th style="width: 12%;">Selling Price (IDR)</th>
                                            <th style="width: 12%;">HPP (Ops Costs)</th>
                                            <th style="width: 11%;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="itemsTableBody">
                                        @if ($joContract->items->count() > 0)
                                            @php
                                                $groupedItems = $joContract->items->groupBy(function ($item) {
                                                    return $item->invoice->invoice_ctg;
                                                });
                                                $globalIndex = 1;
                                                $hasLpjItems = false;
                                            @endphp

                                            @foreach ($groupedItems as $category => $items)
                                                @foreach ($items as $index => $item)
                                                    @php
                                                        $isFromLpj = !empty($item->origin_lpj_cont);
                                                        if ($isFromLpj) {
                                                            $hasLpjItems = true;
                                                        }
                                                    @endphp
                                                    <tr class="item-row {{ $isFromLpj ? 'row-from-lpj' : '' }}"
                                                        data-item-id="{{ $item->id_jo_cont_item }}"
                                                        data-invoice-id="{{ $item->id_md_invoice }}"
                                                        data-category="{{ $item->invoice->invoice_ctg }}"
                                                        data-item-text="{{ $item->invoice->invoice_typ }}"
                                                        data-item-number="{{ $globalIndex }}"
                                                        data-pendapatan-usd="{{ $item->pendapatan_usd }}"
                                                        data-kurs-usd="{{ $item->kurs_usd ?? 0 }}"
                                                        data-origin-lpj="{{ $item->origin_lpj_cont ?? '' }}">

                                                        <td class="item-number-cell">{{ $globalIndex }}</td>

                                                        @if ($index === 0)
                                                            <td class="category-cell" rowspan="{{ $items->count() }}">
                                                                {{ $category }}
                                                            </td>
                                                        @endif

                                                        <td class="item-text-cell text-start">
                                                            <span class="fw-semibold" style="color:#2c3e50;">
                                                                {{ $item->invoice->invoice_typ }}
                                                            </span>
                                                            @if ($isFromLpj)
                                                                <span class="badge ms-1"
                                                                    style="background:#3b82f6; font-size:.65rem;">
                                                                    From LPJ
                                                                </span>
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
                                                                onclick="editItem('{{ $item->id_jo_cont_item }}')">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            <button type="button"
                                                                class="btn btn-danger btn-sm btn-remove-row"
                                                                onclick="removeItem(this, '{{ $item->id_jo_cont_item }}')">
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

                                    {{-- TAX ROWS (populated by JS) --}}
                                    <tbody id="taxTableBody">
                                        @foreach($pajakItems as $pi)
                                        @php
                                            $allTaxRowNumber = ($globalIndex ?? 1) + $loop->index;
                                        @endphp
                                        <tr class="tax-row"
                                            data-tax-id="{{ $pi->id_jo_cont_pajak }}"
                                            data-pajak-id="{{ $pi->id_md_pajak }}"
                                            data-nama-pajak="{{ addslashes($pi->nama_pajak) }}"
                                            data-persentase="{{ $pi->persentase }}"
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
                                                <button type="button" class="btn btn-primary btn-sm btn-edit-row btn-edit-tax-row" title="Edit Tax">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-danger btn-sm btn-remove-row"
                                                    onclick="deleteTax(this, '{{ $pi->id_jo_cont_pajak }}')" title="Remove Tax">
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
                                                <div class="currency-group-footer">
                                                    <span class="currency-label-footer">IDR</span>
                                                    <span class="value-footer" id="footerTotalIDR">0,00</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="currency-group-footer">
                                                    <span class="currency-label-footer">USD</span>
                                                    <span class="value-footer" id="footerTotalUSD">0,00</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="currency-group-footer">
                                                    <span class="currency-label-footer">IDR</span>
                                                    <span class="value-footer" id="footerTotalSelling">0,00</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="currency-group-footer">
                                                    <span class="currency-label-footer">IDR</span>
                                                    <span class="value-footer" id="footerTotalHPP">0,00</span>
                                                </div>
                                            </td>
                                            <td></td>
                                        </tr>

                                    </tfoot>
                                </table>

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
                                        {{-- Add / Update Tax Button --}}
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

                                {{-- LPJ origin note — ditampilkan via Blade jika ada, JS akan toggle saat add/remove --}}
                                <div class="lpj-origin-note mt-2" id="lpjOriginNote"
                                    style="{{ isset($hasLpjItems) && $hasLpjItems ? '' : 'display:none;' }}">
                                    <i class="fas fa-info-circle" style="color:#3b82f6; flex-shrink:0;"></i>
                                    <span>Rows highlighted in <strong>blue</strong> are items that were added from an LPJ
                                        page.</span>
                                </div>
                            </div>

                            <div class="action-buttons d-flex justify-content-end mt-3">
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
                <a href="{{ route('jo-contract.export-pdf', $joContract->id_jo_cont) }}" target="_blank"
                    class="btn"
                    style="padding:15px 40px; border-radius:12px; font-weight:700; font-size:1.1rem;
                           border-color:red; background-color:rgb(255, 237, 237); color:red">
                    <i class="fas fa-file-pdf me-2"></i> Generate JO
                </a>
                <a href="{{ route('jo-contract.index') }}" class="btn btn-final-back">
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
        // ── GLOBAL: deleteTax — harus di luar document.ready agar onclick bisa memanggil ──
        function deleteTax(btn, id) {
            var row = $(btn).closest('tr');
            var destroyUrl = '/jo-contract/pajak/destroy/' + id;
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

        // ── GLOBAL: editTax — fetch fresh data from server ──
        function editTax(taxId) {
            $('#addTaxBtn').prop('disabled', true)
                .html('<i class="fas fa-spinner fa-spin me-1"></i>Loading...');
            $('#cancelEditTaxBtn').show();

            $.get('/jo-contract/pajak/get/' + taxId, function(res) {
                if (!res.success) {
                    Swal.fire({ icon: 'error', title: 'Failed', text: res.message || 'Could not load tax data.' });
                    $('#addTaxBtn').prop('disabled', false)
                        .removeClass('btn-success').addClass('btn-warning')
                        .html('<i class="fas fa-plus me-1"></i>Add Tax to Table');
                    $('#cancelEditTaxBtn').hide();
                    return;
                }
                var d = res.data;
                $('#editingTaxId').val(taxId);
                $('#editingTaxPersentase').val(d.persentase);

                if ($('#selectTax').find('option[value="' + d.id_md_pajak + '"]').length === 0) {
                    var $opt = new Option(d.nama_pajak, d.id_md_pajak, true, true);
                    $('#selectTax').append($opt);
                }
                $('#selectTax').val(d.id_md_pajak).trigger('change');

                setTimeout(function() {
                    $('#taxIncludeSelling').prop('checked', d.include_selling == 1);
                    $('#taxIncludeHpp').prop('checked', d.include_hpp == 1);
                    if (d.include_selling == 1) {
                        $('#wrapTaxAmountSelling').css('display', 'flex');
                        $('#taxAmount').val((typeof formatNumber === 'function') ? formatNumber(d.nominal_pajak) : d.nominal_pajak);
                    } else {
                        $('#wrapTaxAmountSelling').hide();
                        $('#taxAmount').val('');
                    }
                    if (d.include_hpp == 1) {
                        $('#wrapTaxAmountHpp').css('display', 'flex');
                        $('#taxAmountHpp').val((typeof formatNumber === 'function') ? formatNumber(d.nominal_pajak_hpp) : d.nominal_pajak_hpp);
                    } else {
                        $('#wrapTaxAmountHpp').hide();
                        $('#taxAmountHpp').val('');
                    }
                }, 50);

                $('#addTaxBtn').prop('disabled', false)
                    .removeClass('btn-warning').addClass('btn-success')
                    .html('<i class="fas fa-save me-1"></i>Update Tax');
                $('html, body').animate({ scrollTop: $('#selectTax').offset().top - 150 }, 300);
            }).fail(function() {
                Swal.fire({ icon: 'error', title: 'Failed', text: 'Could not load tax data.' });
                $('#addTaxBtn').prop('disabled', false)
                    .removeClass('btn-success').addClass('btn-warning')
                    .html('<i class="fas fa-plus me-1"></i>Add Tax to Table');
                $('#cancelEditTaxBtn').hide();
            });
        }

        // ========================================
        // GLOBAL VARIABLES
        // ========================================
        const contracts = @json($contracts);
        const checkRelationsUrl = '{{ route('jo-contract.item.check-relations', ':id') }}';
        let selectedContract = @json($joContract->contract);
        let currentJoContractId = {{ $joContract->id_jo_cont }};
        let globalItemNumber = {{ $joContract->items->count() }};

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
        // RUPIAH FORMATTING
        // ========================================
        function formatRupiah(value) {
            let number = value.replace(/[^\d,]/g, '');
            number = number.replace(/\./g, '');
            if (number === '') return '';

            let parts = number.split(',');
            let integerPart = parts[0];
            let decimalPart = parts.length > 1 ? parts[1] : '';

            if (decimalPart.length > 2) decimalPart = decimalPart.substring(0, 2);
            integerPart = integerPart.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

            return parts.length > 1 ?
                integerPart + ',' + decimalPart :
                integerPart + ',00';
        }

        function parseRupiah(value) {
            if (!value) return 0;
            let cleaned = value.toString().replace(/\./g, '').replace(',', '.');
            return parseFloat(cleaned) || 0;
        }

        function setupRupiahInput(input) {
            input.addEventListener('input', function() {
                let cursorPosition = this.selectionStart;
                let beforeCursor = this.value.substring(0, cursorPosition);
                let formatted = formatRupiah(this.value);
                this.value = formatted;

                if (!beforeCursor.includes(',')) {
                    let digitsBeforeCursor = beforeCursor.replace(/\D/g, '').length;
                    let newPos = 0,
                        digitCount = 0;
                    for (let i = 0; i < this.value.length; i++) {
                        if (/\d/.test(this.value[i])) {
                            digitCount++;
                            if (digitCount === digitsBeforeCursor) {
                                newPos = i + 1;
                                break;
                            }
                        }
                    }
                    this.setSelectionRange(newPos, newPos);
                } else {
                    let commaPos = this.value.indexOf(',');
                    let decimalDigits = (beforeCursor.split(',')[1] || '').length;
                    let newPos = commaPos + 1 + Math.min(decimalDigits, 2);
                    this.setSelectionRange(newPos, newPos);
                }
            });

            input.addEventListener('blur', function() {
                if (this.value) {
                    if (!this.value.includes(',')) {
                        this.value = this.value + ',00';
                    } else {
                        let parts = this.value.split(',');
                        if (parts[1] !== undefined) {
                            if (parts[1].length === 0) this.value = parts[0] + ',00';
                            else if (parts[1].length < 2) this.value = parts[0] + ',' + parts[1].padEnd(2, '0');
                        }
                    }
                }
            });
        }

        function formatNumber(amount) {
            // Format identik dengan PHP number_format($x, 2, ',', '.')
            // ribuan: titik, desimal: koma — konsisten tanpa bergantung locale browser
            const num = parseFloat(amount) || 0;
            const fixed = num.toFixed(2);
            const parts = fixed.split('.');
            parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            return parts[0] + ',' + parts[1];
        }

        setupRupiahInput(document.getElementById('global_kurs_usd_display'));
        setupRupiahInput(document.getElementById('input_pendapatan_idr'));
        setupRupiahInput(document.getElementById('input_pendapatan_usd'));
        setupRupiahInput(document.getElementById('input_hpp'));

        // ========================================
        // LOAD KURS EXISTING DARI ITEMS
        // ========================================
        function loadExistingKurs() {
            @php
                $firstUsdItem = $joContract->items->first(fn($i) => $i->kurs_usd > 0);
            @endphp
            @if ($firstUsdItem)
                const existingKurs = {{ (float) $firstUsdItem->kurs_usd }};
                const existingDate = '{{ $firstUsdItem->tgl_kurs_usd?->format('Y-m-d\TH:i') ?? '' }}';

                if (existingKurs > 0) {
                    $('#global_kurs_usd_display').val(
                        formatRupiah(existingKurs.toFixed(2).replace('.', ','))
                    );
                    $('#global_kurs_usd').val(existingKurs);
                }
                if (existingDate) {
                    $('#global_tgl_kurs_usd').val(existingDate);
                }
            @endif
        }

        // ========================================
        // GLOBAL KURS CHANGE
        // ========================================
        $('#global_kurs_usd_display').on('input', function() {
            $('#global_kurs_usd').val(parseRupiah($(this).val()));
            calculateHargaJual();
        });

        function updateRowSellingPrice(row, newHargaJual) {
            const hasCategoryCell = row.find('.category-cell').length > 0;
            const offset = hasCategoryCell ? 0 : -1;
            row.find('td').eq(5 + offset).find('.value-cell').text(formatNumber(newHargaJual));
        }

        // ========================================
        // CONTRACT SEARCH
        // ========================================
        document.getElementById('contract_search').addEventListener('focus', function() {
            const searchType = document.querySelector('input[name="search_type"]:checked').value;
            displaySearchResults(contracts, '', searchType);
        });

        document.getElementById('contract_search').addEventListener('blur', function() {
            setTimeout(() => hideSearchResults(), 200);
        });

        document.getElementById('contract_search').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            const searchType = document.querySelector('input[name="search_type"]:checked').value;

            if (searchTerm.length === 0) {
                displaySearchResults(contracts, '', searchType);
                return;
            }

            const filteredContracts = contracts.filter(contract => {
                switch (searchType) {
                    case 'nomor':
                        return contract.no_contract?.toLowerCase().includes(searchTerm);
                    case 'name':
                        return contract.contract?.toLowerCase().includes(searchTerm);
                    case 'customer':
                        return contract.customer?.customer?.toLowerCase().includes(searchTerm);
                    default:
                        return false;
                }
            });

            displaySearchResults(filteredContracts, searchTerm, searchType);
        });

        document.querySelectorAll('input[name="search_type"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const placeholders = {
                    'nomor': 'Search contract by number...',
                    'name': 'Search contract by name...',
                    'customer': 'Search contract by customer name...'
                };
                document.getElementById('contract_search').placeholder = placeholders[this.value];
                document.getElementById('contract_search').value = '';
                hideSearchResults();
                clearContractPreview();
            });
        });

        document.getElementById('clear_search').addEventListener('click', function() {
            document.getElementById('contract_search').value = '';
            hideSearchResults();
            clearContractPreview();
        });

        function hideSearchResults() {
            document.getElementById('search_results').style.display = 'none';
        }

        function clearContractPreview() {
            document.getElementById('contract_preview').style.display = 'none';
            document.getElementById('id_md_cont').innerHTML = '<option value="">Select Contract</option>';
            selectedContract = null;
        }

        function highlightText(text, term) {
            if (!term || !text) return text || '';
            const escaped = term.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            return text.replace(new RegExp(`(${escaped})`, 'gi'),
                '<mark style="background:#fef08a;padding:0;border-radius:2px;">$1</mark>');
        }

        function formatDate(dateString) {
            if (!dateString) return '-';
            return new Date(dateString).toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric'
            });
        }

        function selectContract(contractId) {
            selectedContract = contracts.find(c => c.id_md_cont == contractId);
            if (!selectedContract) return;

            const selectElement = document.getElementById('id_md_cont');
            selectElement.innerHTML =
                `<option value="${selectedContract.id_md_cont}" selected>${selectedContract.no_contract}</option>`;
            document.getElementById('contract_search').value =
                selectedContract.no_contract + ' - ' + selectedContract.contract;

            hideSearchResults();
            displayContractPreview(selectedContract);
        }

        function displayContractPreview(contract) {
            document.getElementById('preview_no_contract').textContent = contract.no_contract || '-';
            document.getElementById('preview_contract_name').textContent = contract.contract || '-';
            document.getElementById('preview_customer').textContent = contract.customer?.customer ?? '-';

            const expenditure = contract.expenditure ?
                new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR'
                }).format(contract.expenditure) :
                '-';
            document.getElementById('preview_expenditure').textContent = expenditure;
            document.getElementById('preview_start_date').textContent = formatDate(contract.date_start);
            document.getElementById('preview_end_date').textContent = formatDate(contract.date_end);

            const noteSection = document.getElementById('preview_note_section');
            if (noteSection) {
                if (contract.note) {
                    document.getElementById('preview_note').textContent = contract.note;
                    noteSection.style.display = 'block';
                } else {
                    noteSection.style.display = 'none';
                }
            }

            document.getElementById('contract_preview').style.display = 'block';
        }

        function displaySearchResults(contractsList, searchTerm, searchType) {
            const resultsContainer = document.getElementById('search_results');
            const filterLabels = {
                nomor: 'Nomor',
                name: 'Contract',
                customer: 'Customer'
            };
            const activeLabel = filterLabels[searchType] || 'Contract';

            if (contractsList.length === 0) {
                resultsContainer.innerHTML = `
                    <div class="list-group-item text-center text-muted py-4">
                        <i class="fas fa-search-minus mb-2 d-block" style="font-size:1.8rem;opacity:0.4;"></i>
                        <p class="mb-0 small">No contracts found</p>
                    </div>`;
                resultsContainer.style.display = 'block';
                return;
            }

            const headerHtml = `
                <div class="d-flex justify-content-between px-3 py-1"
                     style="font-size:11px; color:#6c757d; background:#f8f9fa;
                            border:1px solid #dee2e6; border-bottom:none;
                            border-radius:6px 6px 0 0;">
                    <small><i class="fas fa-filter me-1"></i>By ${activeLabel}</small>
                    <small>${contractsList.length} result${contractsList.length > 1 ? 's' : ''}</small>
                </div>`;

            const itemsHtml = contractsList.map((contract, index) => {
                const isLast = index === contractsList.length - 1;
                const customerName = contract.customer?.customer ?? '-';
                const contractName = contract.contract || '-';
                const noContract = contract.no_contract || '-';
                const expenditure = contract.expenditure ?
                    new Intl.NumberFormat('id-ID', {
                        style: 'currency',
                        currency: 'IDR',
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }).format(contract.expenditure) :
                    '-';
                const periode = (contract.date_start && contract.date_end) ?
                    `${formatDate(contract.date_start)} – ${formatDate(contract.date_end)}` : '-';

                const noContractHtml = searchType === 'nomor' ? highlightText(noContract, searchTerm) : noContract;
                const namaHtml = searchType === 'name' ? highlightText(contractName, searchTerm) : contractName;
                const customerHtml = searchType === 'customer' ? highlightText(customerName, searchTerm) :
                    customerName;
                const borderRadius = isLast ? 'border-radius:0 0 6px 6px;' : '';

                return `
                    <a href="#" class="list-group-item list-group-item-action contract-search-item px-3 py-2"
                       data-contract-id="${contract.id_md_cont}"
                       style="display:flex; align-items:center; gap:0; ${borderRadius}">
                        <span style="font-size:13px;white-space:nowrap;width:130px;">${noContractHtml}</span>
                        <span style="color:#adb5bd;padding:0 8px;">|</span>
                        <span style="font-size:13px;white-space:nowrap;width:200px;overflow:hidden;text-overflow:ellipsis;">${namaHtml}</span>
                        <span style="color:#adb5bd;padding:0 8px;">|</span>
                        <span style="font-size:13px;color:#6c757d;white-space:nowrap;width:160px;overflow:hidden;text-overflow:ellipsis;">${customerHtml}</span>
                        <span style="color:#adb5bd;padding:0 8px;">|</span>
                        <span style="font-size:12px;color:#6c757d;white-space:nowrap;width:160px;">${periode}</span>
                        <span style="font-size:13px;white-space:nowrap;text-align:right;margin-left:auto;padding-left:16px;color:#2c3e50;">${expenditure}</span>
                    </a>`;
            }).join('');

            resultsContainer.innerHTML = headerHtml + itemsHtml;
            resultsContainer.style.display = 'block';

            resultsContainer.querySelectorAll('.contract-search-item').forEach(item => {
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    selectContract(this.getAttribute('data-contract-id'));
                });
            });
        }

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
                default:
                    alert.addClass('alert-error');
                    icon.attr('class', 'fas fa-exclamation-circle');
                    break;
            }

            text.text(message);
            alert.addClass('show');

            if (type === 'success' || type === 'error') {
                setTimeout(() => hideFloatingAlert(), 3000);
            }
        }

        function hideFloatingAlert() {
            const alert = $('#floatingBadgeAlert');
            alert.addClass('hiding');
            setTimeout(() => alert.removeClass('show hiding'), 400);
        }

        // ========================================
        // AUTO-CALCULATE SELLING PRICE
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
            validateHPP();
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
                        `<i class="fas fa-exclamation-triangle me-1"></i>HPP must not exceed Selling Price (${$('#input_harga_jual').val()})`;
                    hppInput.closest('.currency-group').after(warning);
                }

                if (clamp) {
                    $('#input_hpp').val($('#input_harga_jual').val());
                    hppInput.style.borderColor = '';
                    hppInput.style.boxShadow = '';
                    document.getElementById('hpp-warning')?.remove();
                }
            } else {
                hppInput.style.borderColor = '';
                hppInput.style.boxShadow = '';
                document.getElementById('hpp-warning')?.remove();
            }
        }

        // ========================================
        // CATEGORY DROPDOWN
        // ========================================
        $('#input_category').on('change', function() {
            const category = $(this).val();
            const itemSelect = $('#input_item');

            if (!category) {
                itemSelect.prop('disabled', true)
                    .html('<option value="">Select category first</option>')
                    .trigger('change.select2'); // ← tambahkan ini
                return;
            }

            const invoices = invoicesByCategory[category] || [];
            let options = '<option value="">Select Item</option>';
            invoices.forEach(invoice => {
                options +=
                    `<option value="${invoice.id}" data-note="${invoice.note}">${invoice.type}</option>`;
            });

            itemSelect.prop('disabled', false)
                .html(options)
                .trigger('change.select2'); // ← tambahkan ini
        });

        $('#input_item').on('change', function() {
            if ($('#editing_item_id').val()) return;
            const masterNote = $(this).find('option:selected').data('note') || '';
            $('#input_note').val(masterNote);
        });

        // ========================================
        // UPDATE HEADER
        // ========================================
        $('#btnSaveHeader').on('click', function() {
            const contractId = $('#id_md_cont').val();
            const areaId = $('#id_md_area').val();
            const title = $('#title').val();
            const tglJo = $('#tgl_jo_cont').val();

            if (!contractId || !areaId || !title) {
                showFloatingAlert('error', 'Please fill all required fields');
                return;
            }

            showFloatingAlert('saving', 'Updating header...');

            $.ajax({
                url: `/jo-contract/header/update/${currentJoContractId}`,
                method: 'POST',
                data: {
                    id_md_cont: contractId,
                    id_md_area: areaId,
                    tgl_jo_cont: tglJo,
                    title: title,
                    note: $('#note').val(),
                    global_tgl_kurs_usd: $('#global_tgl_kurs_usd').val(),
                    global_kurs_usd: $('#global_kurs_usd').val(),
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(r) {
                    if (r.success) showFloatingAlert('success', 'Header updated successfully!');
                    else showFloatingAlert('error', r.message || 'Failed to update header');
                },
                error: function(xhr) {
                    showFloatingAlert('error', xhr.responseJSON?.message || 'Failed to update header');
                }
            });
        });

        // ========================================
        // LPJ ORIGIN NOTE — toggle helper
        // ========================================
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
            const editingItemId = $('#editing_item_id').val();
            const category = $('#input_category').val();
            const itemId = $('#input_item').val();
            const itemText = $('#input_item option:selected').text();
            const pendapatanIDR = parseRupiah($('#input_pendapatan_idr').val());
            const pendapatanUSD = parseRupiah($('#input_pendapatan_usd').val());
            const hpp = parseRupiah($('#input_hpp').val());
            const hargaJual = parseRupiah($('#input_harga_jual').val());
            const inputKursRate = parseRupiah($('#global_kurs_usd_display').val()) || 0;
            const inputKursDate = $('#global_tgl_kurs_usd').val() || null;
            const note = $('#input_note').val();

            if (!category || !itemId) {
                showFloatingAlert('error', 'Please select category and item');
                return;
            }

            if (pendapatanUSD > 0 && (!inputKursDate || inputKursRate <= 0)) {
                showFloatingAlert('error', 'Kurs rate and date are required for USD items');
                $('#global_kurs_usd_display').focus();
                return;
            }

            if (hargaJual > 0 && hpp > hargaJual) {
                showFloatingAlert('error', 'HPP must not exceed Selling Price');
                $('#input_hpp').focus();
                return;
            }

            if (pendapatanUSD > 0 && inputKursRate > 0) {
                const existingKurs = getExistingKursFromTable();

                if (existingKurs !== null && existingKurs !== inputKursRate) {
                    showKursConflictConfirm(
                        existingKurs, inputKursRate, inputKursDate,
                        function() {
                            proceedSaveItem(editingItemId, category, itemId, itemText,
                                pendapatanIDR, pendapatanUSD, hpp, hargaJual,
                                inputKursRate, inputKursDate, note, true);
                        },
                        function() {
                            const hargaJualWithOldKurs = pendapatanUSD * existingKurs;
                            proceedSaveItem(editingItemId, category, itemId, itemText,
                                pendapatanIDR, pendapatanUSD, hpp, hargaJualWithOldKurs,
                                existingKurs, inputKursDate, note, false);
                        }
                    );
                    return;
                }
            }

            proceedSaveItem(editingItemId, category, itemId, itemText,
                pendapatanIDR, pendapatanUSD, hpp, hargaJual,
                inputKursRate, inputKursDate, note, false);
        });

        function getExistingKursFromTable() {
            let existingKurs = null;
            $('#itemsTableBody tr.item-row').each(function() {
                const usdVal = parseFloat($(this).data('pendapatan-usd')) || 0;
                const kurs = parseFloat($(this).data('kurs-usd')) || 0;
                if (usdVal > 0 && kurs > 0) {
                    existingKurs = kurs;
                    return false;
                }
            });
            return existingKurs;
        }

        function showKursConflictConfirm(oldKurs, newKurs, newDate, onConfirm, onReject) {
            $('#kursConflictModal').remove();

            const oldFormatted = formatNumber(oldKurs);
            const newFormatted = formatNumber(newKurs);

            const modalHtml = `
                <div class="modal fade" id="kursConflictModal" tabindex="-1" data-bs-backdrop="static">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content" style="border-radius:12px; border:none; box-shadow:0 10px 40px rgba(0,0,0,0.15);">
                            <div class="modal-header"
                                 style="background:linear-gradient(135deg,#fbbf24,#f59e0b); border-radius:12px 12px 0 0; border:none;">
                                <h5 class="modal-title text-white fw-bold">
                                    <i class="fas fa-exclamation-triangle me-2"></i>Exchange Rate Mismatch Detected
                                </h5>
                            </div>
                            <div class="modal-body p-4">
                                <p class="mb-3">This item has a <strong>different</strong> exchange rate from other USD items in the table:</p>
                                <div class="d-flex gap-3 mb-3">
                                    <div class="flex-fill text-center p-3 rounded"
                                         style="background:#fee2e2; border:1px solid #fca5a5;">
                                        <div style="font-size:0.75rem; color:#991b1b; font-weight:600; margin-bottom:4px;">OTHER ITEMS RATE</div>
                                        <div style="font-size:1.1rem; font-weight:700; color:#dc2626;">IDR ${oldFormatted}</div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-arrow-right text-muted"></i>
                                    </div>
                                    <div class="flex-fill text-center p-3 rounded"
                                         style="background:#d1fae5; border:1px solid #6ee7b7;">
                                        <div style="font-size:0.75rem; color:#065f46; font-weight:600; margin-bottom:4px;">THIS ITEM RATE</div>
                                        <div style="font-size:1.1rem; font-weight:700; color:#059669;">IDR ${newFormatted}</div>
                                    </div>
                                </div>
                                <div class="alert alert-warning py-2 mb-0" style="font-size:0.875rem;">
                                    <i class="fas fa-info-circle me-1"></i>
                                    If <strong>Yes, update all</strong> — all USD items' exchange rate will be changed to
                                    <strong>IDR ${newFormatted}</strong> and selling prices will be recalculated.
                                </div>
                            </div>
                            <div class="modal-footer border-0 pt-0 px-4 pb-4 gap-2">
                                <button type="button" class="btn btn-outline-secondary flex-fill" id="btnKursReject">
                                    <i class="fas fa-times me-1"></i>No, keep old rate
                                </button>
                                <button type="button" class="btn btn-warning flex-fill fw-bold" id="btnKursConfirm">
                                    <i class="fas fa-check me-1"></i>Yes, update all
                                </button>
                            </div>
                        </div>
                    </div>
                </div>`;

            $('body').append(modalHtml);
            const modal = new bootstrap.Modal(document.getElementById('kursConflictModal'));
            modal.show();

            $('#btnKursConfirm').on('click', function() {
                modal.hide();
                $('#kursConflictModal').on('hidden.bs.modal', function() {
                    $(this).remove();
                    onConfirm();
                });
            });

            $('#btnKursReject').on('click', function() {
                modal.hide();
                $('#kursConflictModal').on('hidden.bs.modal', function() {
                    $(this).remove();
                    onReject();
                });
            });
        }

        function proceedSaveItem(editingItemId, category, itemId, itemText,
            pendapatanIDR, pendapatanUSD, hpp, hargaJual,
            kursRate, kursDate, note, syncAllKurs) {

            if (editingItemId) {
                updateItemToDatabase(editingItemId, category, itemId, itemText,
                    pendapatanIDR, pendapatanUSD, hpp, hargaJual,
                    kursRate, kursDate, note, syncAllKurs);
                return;
            }

            showFloatingAlert('saving', 'Adding item...');

            $.ajax({
                url: '/jo-contract/item/store',
                method: 'POST',
                data: {
                    id_jo_cont: currentJoContractId,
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
                success: function(response) {
                    if (response.success) {
                        showFloatingAlert('success', 'Item added successfully!');
                        $('.no-items-row').remove();

                        const newItemId = response.data.id_jo_cont_item || response.data.id;
                        if (!newItemId || newItemId === 0) {
                            showFloatingAlert('error', 'Item created but ID is invalid. Please refresh.');
                            return;
                        }

                        // Item baru dari form tidak memiliki origin_lpj_cont
                        insertRowWithCategoryGrouping(newItemId, category, itemText, response.data, kursRate,
                            false);
                        updateGrandTotal();
                        clearItemForm();
                        syncKursDisplayField(kursRate, kursDate);
                        syncLpjNote();

                        if (syncAllKurs) {
                            syncAllOtherUsdItems(newItemId, kursRate, kursDate);
                        } else {
                            // Recalc tax after adding item (no kurs sync needed)
                            $.ajax({
                                url: `/jo-contract/pajak/recalc/${currentJoContractId}`,
                                method: 'POST',
                                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
                            }).then(function(res) {
                                if (!res || !res.success || !res.items) return;
                                res.items.forEach(function(p) {
                                    const $row = $(`#taxTableBody tr.tax-row[data-tax-id="${p.id}"]`);
                                    if (!$row.length) return;
                                    if (p.include_selling) {
                                        $row.find('.tax-selling').html(
                                            '<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">' + formatNumber(p.nominal_pajak) + '</span></div>'
                                        );
                                    }
                                    if (p.include_hpp) {
                                        $row.find('.tax-hpp').html(
                                            '<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">' + formatNumber(p.nominal_pajak_hpp) + '</span></div>'
                                        );
                                    }
                                    $row.attr('data-raw', p.nominal_pajak).attr('data-raw-hpp', p.nominal_pajak_hpp);
                                });
                                updateGrandTotal();
                            });
                        }
                    } else {
                        showFloatingAlert('error', 'Failed to add item');
                    }
                },
                error: function(xhr) {
                    showFloatingAlert('error', xhr.responseJSON?.message || 'Failed to add item');
                }
            });
        }

        function syncAllOtherUsdItems(excludeItemId, kursRate, kursDate) {
            const usdItems = [];

            $('#itemsTableBody tr.item-row').each(function() {
                const id = $(this).data('item-id');
                const usdVal = parseFloat($(this).data('pendapatan-usd')) || 0;
                if (usdVal > 0 && id != excludeItemId) {
                    usdItems.push({
                        id,
                        row: $(this),
                        usdVal
                    });
                }
            });

            if (usdItems.length === 0) return;

            showFloatingAlert('saving', `Menyamakan kurs ${usdItems.length} item lain...`);

            const promises = usdItems.map(item => {
                const newHargaJual = item.usdVal * kursRate;
                return $.ajax({
                    url: `/jo-contract/item/update-kurs/${item.id}`,
                    method: 'PATCH',
                    data: {
                        kurs_usd: kursRate,
                        tgl_kurs_usd: kursDate || null,
                        hargajual_idr: newHargaJual,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    }
                }).then(response => {
                    if (response.success) {
                        item.row.attr('data-kurs-usd', kursRate);
                        updateRowSellingPrice(item.row, newHargaJual);
                    }
                });
            });

            Promise.all(promises)
                .then(() => {
                    updateGrandTotal();
                    return $.ajax({
                        url: `/jo-contract/pajak/recalc/${currentJoContractId}`,
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
                    });
                })
                .then(res => {
                    if (res && res.success && res.items) {
                        res.items.forEach(function(p) {
                            const $row = $(`#taxTableBody tr.tax-row[data-tax-id="${p.id}"]`);
                            if ($row.length) {
                                if (p.include_selling) {
                                    $row.find('.tax-selling').html(
                                        '<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">' + formatNumber(p.nominal_pajak) + '</span></div>'
                                    );
                                }
                                if (p.include_hpp) {
                                    $row.find('.tax-hpp').html(
                                        '<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">' + formatNumber(p.nominal_pajak_hpp) + '</span></div>'
                                    );
                                }
                                $row.attr('data-raw', p.nominal_pajak).attr('data-raw-hpp', p.nominal_pajak_hpp);
                            }
                        });
                        updateGrandTotal();
                    }
                    showFloatingAlert('success', 'Exchange rate & taxes updated for all items!');
                })
                .catch(() => showFloatingAlert('error', 'Failed to update exchange rate for some items'));
        }

        function syncKursDisplayField(kursRate, kursDate) {
            if (kursRate > 0) {
                $('#global_kurs_usd_display').val(formatRupiah(kursRate.toFixed(2).replace('.', ',')));
                $('#global_kurs_usd').val(kursRate);
            }
            if (kursDate) {
                $('#global_tgl_kurs_usd').val(kursDate);
            }
        }

        // ========================================
        // SYNC KURS BUTTON
        // ========================================
        $('#btnSyncKurs').on('click', function() {
            const newKurs = parseRupiah($('#global_kurs_usd_display').val()) || 0;
            const newDate = $('#global_tgl_kurs_usd').val() || null;

            if (!newKurs) {
                Swal.fire({ icon: 'warning', title: 'Kurs Empty', text: 'Please fill in the Kurs Rate first.', confirmButtonColor: '#6c757d' });
                return;
            }

            // Check if there are USD items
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
                syncAllOtherUsdItems(null, newKurs, newDate);
            });
        });

        // ========================================
        // INSERT ROW WITH CATEGORY GROUPING
        // isFromLpj: selalu false untuk item baru dari form
        // ========================================
        function insertRowWithCategoryGrouping(itemId, category, itemText, data, kursRate = 0, isFromLpj = false) {
            globalItemNumber++;

            let categoryExists = false;
            let insertAfterRow = null;

            $('#itemsTableBody tr.item-row').each(function() {
                if ($(this).data('category') === category) {
                    categoryExists = true;
                    insertAfterRow = $(this);

                    const categoryCell = $(this).find('.category-cell');
                    if (categoryCell.length > 0) {
                        categoryCell.attr('rowspan', parseInt(categoryCell.attr('rowspan') || 1) + 1);
                    }
                }
            });

            const pendapatanUsd = data.pendapatan_usd || 0;
            const lpjBadge = isFromLpj ?
                `<span class="badge ms-1" style="background:#3b82f6; font-size:.65rem;">From LPJ</span>` :
                '';
            const rowClass = isFromLpj ? 'item-row row-from-lpj' : 'item-row';

            const actionBtns = `
                <button type="button" class="btn btn-primary btn-sm btn-edit-row"
                    onclick="editItem('${itemId}')">
                    <i class="fas fa-edit"></i>
                </button>
                <button type="button" class="btn btn-danger btn-sm btn-remove-row"
                    onclick="removeItem(this, '${itemId}')">
                    <i class="fas fa-trash-alt"></i>
                </button>`;

            let newRow;

            if (categoryExists) {
                newRow = `
                    <tr class="${rowClass}"
                        data-item-id="${itemId}"
                        data-invoice-id="${data.id_md_invoice || ''}"
                        data-category="${category}"
                        data-item-text="${itemText}"
                        data-pendapatan-usd="${pendapatanUsd}"
                        data-kurs-usd="${kursRate}"
                        data-origin-lpj="${isFromLpj ? '1' : ''}">
                        <td class="item-number-cell">${globalItemNumber}</td>
                        <td class="item-text-cell text-start">
                            <span class="fw-semibold" style="color:#2c3e50;">${itemText}</span>${lpjBadge}
                        </td>
                        <td><div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">${formatNumber(data.pendapatan_idr)}</span></div></td>
                        <td><div class="currency-group-cell"><span class="currency-label-cell">USD</span><span class="value-cell">${formatNumber(data.pendapatan_usd)}</span></div></td>
                        <td><div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">${formatNumber(data.hargajual_idr)}</span></div></td>
                        <td><div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">${formatNumber(data.hpp_ops)}</span></div></td>
                        <td class="text-center">${actionBtns}</td>
                    </tr>`;
                insertAfterRow.after(newRow);
            } else {
                newRow = `
                    <tr class="${rowClass}"
                        data-item-id="${itemId}"
                        data-invoice-id="${data.id_md_invoice || ''}"
                        data-category="${category}"
                        data-item-text="${itemText}"
                        data-pendapatan-usd="${pendapatanUsd}"
                        data-kurs-usd="${kursRate}"
                        data-origin-lpj="${isFromLpj ? '1' : ''}">
                        <td class="item-number-cell">${globalItemNumber}</td>
                        <td class="category-cell" rowspan="1">${category}</td>
                        <td class="item-text-cell text-start">
                            <span class="fw-semibold" style="color:#2c3e50;">${itemText}</span>${lpjBadge}
                        </td>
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
        // EDIT ITEM
        // ========================================
        function editItem(itemId) {
            if (!itemId || itemId == 0) {
                showFloatingAlert('error', 'Invalid item ID');
                return;
            }

            showFloatingAlert('saving', 'Loading item data...');

            $.ajax({
                url: `/jo-contract/item/show/${itemId}`,
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        hideFloatingAlert();
                        const item = response.data;

                        $('#editing_item_id').val(itemId);
                        $('#formSectionTitle').html('<i class="fas fa-edit"></i> Edit Item');
                        $('#addItemFormSection').addClass('edit-mode');
                        $('#btnAddToTable').html('<i class="fas fa-save"></i> Update Item');
                        $('#btnCancelEdit').show();

                        $('#input_category').val(item.invoice_ctg).trigger('change');

                        setTimeout(() => {
                            $('#input_item').val(item.id_md_invoice).trigger('change.select2');

                            const pendapatanIDR = parseFloat(item.pendapatan_idr) || 0;
                            const pendapatanUSD = parseFloat(item.pendapatan_usd) || 0;
                            const hpp = parseFloat(item.hpp_ops) || 0;
                            const kursUSD = parseFloat(item.kurs_usd) || 0;

                            $('#input_pendapatan_idr').val(pendapatanIDR > 0 ?
                                formatRupiah(pendapatanIDR.toFixed(2).replace('.', ',')) : '');
                            $('#input_pendapatan_usd').val(pendapatanUSD > 0 ?
                                formatRupiah(pendapatanUSD.toFixed(2).replace('.', ',')) : '');
                            $('#input_hpp').val(formatRupiah(hpp.toFixed(2).replace('.', ',')));
                            $('#input_note').val(item.note || '');

                            if (pendapatanUSD > 0 && kursUSD > 0) {
                                const currentGlobalKurs = parseRupiah($('#global_kurs_usd_display')
                                    .val());
                                if (currentGlobalKurs <= 0) {
                                    $('#global_kurs_usd_display').val(
                                        formatRupiah(kursUSD.toFixed(2).replace('.', ','))
                                    );
                                    $('#global_kurs_usd').val(kursUSD);
                                }
                                if (!$('#global_tgl_kurs_usd').val() && item.tgl_kurs_usd) {
                                    $('#global_tgl_kurs_usd').val(item.tgl_kurs_usd.substring(0, 16));
                                }
                            }

                            calculateHargaJual();
                        }, 300);

                        $('html, body').animate({
                            scrollTop: $('#addItemFormSection').offset().top - 100
                        }, 500);
                    } else {
                        showFloatingAlert('error', 'Failed to load item data');
                    }
                },
                error: function(xhr) {
                    showFloatingAlert('error', xhr.responseJSON?.message || 'Failed to load item data');
                }
            });
        }

        $('#btnCancelEdit').on('click', function() {
            clearItemForm();
            $('html, body').animate({
                scrollTop: $('#itemsTableBody').offset().top - 200
            }, 500);
        });

        function updateItemToDatabase(itemId, category, invoiceId, itemText,
            pendapatanIDR, pendapatanUSD, hpp, hargaJual,
            kursRate, kursDate, note, syncAllKurs = false) {

            showFloatingAlert('saving', 'Updating item...');

            $.ajax({
                url: `/jo-contract/item/update/${itemId}`,
                method: 'PUT',
                data: {
                    id_jo_cont: currentJoContractId,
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
                success: function(response) {
                    if (response.success) {
                        showFloatingAlert('success', 'Item updated successfully!');

                        const row = $(`.item-row[data-item-id="${itemId}"]`);
                        const oldCategory = row.data('category');

                        row.attr('data-kurs-usd', kursRate);
                        row.attr('data-pendapatan-usd', pendapatanUSD);

                        syncKursDisplayField(kursRate, kursDate);

                        if (syncAllKurs) {
                            syncAllOtherUsdItems(itemId, kursRate, kursDate);
                        }

                        if (oldCategory !== category) {
                            // Pertahankan status LPJ saat pindah kategori
                            const isFromLpj = row.data('origin-lpj') ? true : false;
                            removeRowWithoutDelete(row, oldCategory);
                            insertRowWithCategoryGrouping(itemId, category, itemText, response.data, kursRate,
                                isFromLpj);
                            syncLpjNote();
                        } else {
                            row.attr('data-invoice-id', invoiceId);
                            row.attr('data-item-text', itemText);
                            row.find('.item-text-cell').find('span.fw-semibold').text(itemText);

                            const hasCategoryCell = row.find('.category-cell').length > 0;
                            const offset = hasCategoryCell ? 0 : -1;

                            row.find('td').eq(3 + offset).find('.value-cell').text(formatNumber(response.data.pendapatan_idr));
                            row.find('td').eq(4 + offset).find('.value-cell').text(formatNumber(response.data.pendapatan_usd));
                            row.find('td').eq(5 + offset).find('.value-cell').text(formatNumber(response.data.hargajual_idr));
                            row.find('td').eq(6 + offset).find('.value-cell').text(formatNumber(response.data.hpp_ops));
                        }

                        updateGrandTotal();

                        // Recalc tax based on updated item values
                        $.ajax({
                            url: `/jo-contract/pajak/recalc/${currentJoContractId}`,
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
                        }).then(function(res) {
                            if (res && res.success && res.items) {
                                res.items.forEach(function(p) {
                                    const $row = $(`#taxTableBody tr.tax-row[data-tax-id="${p.id}"]`);
                                    if ($row.length) {
                                        if (p.include_selling) {
                                            $row.find('.tax-selling').html(
                                                '<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">' + formatNumber(p.nominal_pajak) + '</span></div>'
                                            );
                                        }
                                        if (p.include_hpp) {
                                            $row.find('.tax-hpp').html(
                                                '<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">' + formatNumber(p.nominal_pajak_hpp) + '</span></div>'
                                            );
                                        }
                                    }
                                });
                                updateGrandTotal();
                            }
                        });

                        clearItemForm();

                        $('html, body').animate({
                            scrollTop: $(`.item-row[data-item-id="${itemId}"]`).offset().top - 200
                        }, 500);
                    }
                },
                error: function(xhr) {
                    let errorMessage = 'Failed to update item';
                    if (xhr.responseJSON?.errors) {
                        errorMessage = Object.values(xhr.responseJSON.errors).flat().join(', ');
                    } else if (xhr.responseJSON?.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    showFloatingAlert('error', errorMessage);
                }
            });
        }

        function clearItemForm() {
            $('#editing_item_id').val('');
            $('#formSectionTitle').html('<i class="fas fa-plus-square"></i> Add New Item');
            $('#addItemFormSection').removeClass('edit-mode');
            $('#btnAddToTable').html('<i class="fas fa-arrow-down"></i> Add to Table');
            $('#btnCancelEdit').hide();

            $('#input_category').val(null).trigger('change');
            $('#input_item').prop('disabled', true).html('<option value="">Select category first</option>');
            $('#input_pendapatan_idr').val('');
            $('#input_pendapatan_usd').val('');
            $('#input_hpp').val('');
            $('#input_harga_jual').val('');
            $('#input_note').val('');
        }

        // ========================================
        // REMOVE ITEM
        // ========================================
        // ========================================
        // REMOVE ITEM — dengan cek relasi & modal konfirmasi
        // ========================================
        function removeItem(button, itemId) {
            if (!itemId || itemId == 0) {
                showFloatingAlert('error', 'Invalid item ID');
                return;
            }

            // Ambil nama item dari baris tabel
            const row = $(button).closest('tr');
            const itemText = row.find('.item-text-cell .fw-semibold').text().trim() ||
                'item ini';

            // Cek relasi dulu ke server
            showFloatingAlert('saving', 'Memeriksa relasi item...');

            $.ajax({
                url: checkRelationsUrl.replace(':id', itemId),
                method: 'GET',
                success: function(response) {
                    hideFloatingAlert();

                    if (!response.success) {
                        showFloatingAlert('error', response.message || 'Gagal memeriksa relasi');
                        return;
                    }

                    if (response.has_relations) {
                        showBlockedDeleteModal(itemText, response.kasbon_count, response.lpj_count);
                    } else {
                        showSimpleDeleteModal(button, itemId, itemText);
                    }
                },
                error: function(xhr) {
                    hideFloatingAlert();
                    showFloatingAlert('error', 'Failed to check item relations. Please try again.');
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
                            <i class="fas fa-trash-alt me-2"></i>Confirm Delete Item
                        </h5>
                    </div>
                    <div class="modal-body p-4">
                        <p class="mb-2">You are about to delete this item:</p>
                        <div class="p-3 rounded mb-3" style="background:#fee2e2;border:1px solid #fca5a5;">
                            <strong style="color:#dc2626;">${itemText}</strong>
                        </div>
                        <p class="mb-0 text-muted">This item has no related Kasbon or LPJ records. Safe to delete.</p>
                    </div>
                    <div class="modal-footer border-0 px-4 pb-4 gap-2">
                        <button type="button" class="btn btn-outline-secondary flex-fill" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i>Cancel
                        </button>
                        <button type="button" class="btn btn-danger flex-fill fw-bold" id="btnConfirmSimpleDelete">
                            <i class="fas fa-trash me-1"></i>Yes, Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>`;

            $('body').append(html);
            const modal = new bootstrap.Modal(document.getElementById('deleteItemModal'));
            modal.show();

            $('#btnConfirmSimpleDelete').on('click', function() {
                modal.hide();
                $('#deleteItemModal').on('hidden.bs.modal', function() {
                    $(this).remove();
                    executeDeleteItem(button, itemId, false);
                });
            });
        }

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
                            <i class="fas fa-exclamation-triangle me-2"></i>Warning — Item Has Related Records
                        </h5>
                    </div>
                    <div class="modal-body p-4">
                        <p class="mb-2">You are about to delete this item:</p>
                        <div class="p-3 rounded mb-3" style="background:#fef3c7;border:1px solid #fcd34d;">
                            <strong style="color:#92400e;">${itemText}</strong>
                        </div>

                        <div class="alert alert-warning d-flex gap-2 align-items-start mb-3" style="border-radius:8px;">
                            <i class="fas fa-link mt-1" style="flex-shrink:0;"></i>
                            <div>
                                <strong>This item is still used in:</strong><br>
                                ${relInfo.join('<br>')}
                            </div>
                        </div>

                        <div class="p-3 rounded" style="background:#fef2f2;border:1px solid #fecaca;border-radius:8px;">
                            <p class="mb-1 fw-bold" style="color:#991b1b;">
                                <i class="fas fa-trash-alt me-1"></i>If you choose <em>&quot;Delete + Remove Relations&quot;</em>:
                            </p>
                            <ul class="mb-0 ps-3" style="color:#7f1d1d;font-size:0.9rem;">
                                ${kasbonCount > 0 ? `<li>${kasbonCount} related Kasbon item(s) will also be deleted</li>` : ''}
                                ${lpjCount > 0    ? `<li>${lpjCount} related LPJ item(s) will also be deleted</li>` : ''}
                                <li>This action <strong>cannot be undone</strong></li>
                            </ul>
                        </div>
                    </div>
                    <div class="modal-footer border-0 px-4 pb-4 gap-2 flex-wrap">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" style="min-width:120px;">
                            <i class="fas fa-times me-1"></i>Cancel
                        </button>
                        <button type="button" class="btn fw-bold" id="btnConfirmCascadeDelete"
                                style="background:linear-gradient(135deg,#ef4444,#dc2626);color:white;min-width:200px;">
                            <i class="fas fa-trash-alt me-1"></i>Delete + Remove Relations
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

        function executeDeleteItem(button, itemId, cascade) {
            showFloatingAlert('saving', cascade ? 'Menghapus item & relasi...' : 'Menghapus item...');

            $.ajax({
                url: `/jo-contract/item/destroy/${itemId}?cascade=${cascade ? 1 : 0}`,
                method: 'DELETE',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        showFloatingAlert('success', cascade ?
                            'Item & relasi kasbon/LPJ berhasil dihapus!' :
                            'Item berhasil dihapus!');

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
                        syncLpjNote();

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
                        showFloatingAlert('error', response.message || 'Gagal menghapus item');
                    }
                },
                error: function(xhr) {
                    showFloatingAlert('error', xhr.responseJSON?.message || 'Gagal menghapus item');
                }
            });
        }

        function removeRowWithoutDelete(row, category) {
            const categoryCell = row.find('.category-cell');
            if (categoryCell.length > 0) {
                const rowspan = parseInt(categoryCell.attr('rowspan') || 1);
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
        }

        // ========================================
        // RESET ALL ITEMS
        // ========================================
        $('#resetAllBtn').on('click', function() {
            Swal.fire({
                title: 'Reset All Items?',
                text: 'All items and tax entries will be permanently removed from this JO Contract.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Reset All',
                cancelButtonText: 'Cancel'
            }).then(function(result) {
                if (!result.isConfirmed) return;

                const csrf = $('meta[name="csrf-token"]').attr('content');

                const itemIds = [];
                $('.item-row').each(function() {
                    const id = $(this).data('item-id');
                    if (id && id != 0) itemIds.push(id);
                });

                const taxIds = [];
                $('#taxTableBody tr.tax-row').each(function() {
                    const id = $(this).data('tax-id');
                    if (id) taxIds.push(id);
                });

                if (!itemIds.length && !taxIds.length) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Nothing to Remove',
                        text: 'There are no items or tax entries to delete.',
                        confirmButtonColor: '#6c757d'
                    });
                    return;
                }


                const itemRequests = itemIds.map(id => ({
                    id,
                    type: 'item',
                    promise: $.ajax({ url: `/jo-contract/item/destroy/${id}`, type: 'POST', data: { _method: 'DELETE', _token: csrf } })
                }));

                const taxRequests = taxIds.map(id => ({
                    id,
                    type: 'tax',
                    promise: $.ajax({ url: `/jo-contract/pajak/destroy/${id}`, type: 'POST', data: { _method: 'DELETE', _token: csrf } })
                }));

                const allRequests = [...itemRequests, ...taxRequests];

                Promise.allSettled(allRequests.map(r => r.promise)).then(results => {
                    const failedItems = [];
                    const succeededIds = { item: [], tax: [] };

                    results.forEach((res, i) => {
                        const req = allRequests[i];
                        if (res.status === 'fulfilled') {
                            succeededIds[req.type].push(req.id);
                        } else {
                            failedItems.push(req);
                        }
                    });

                    // Remove successfully deleted items from DOM
                    succeededIds.item.forEach(id => {
                        const row = $(`.item-row[data-item-id="${id}"]`);
                        const category = row.data('category');
                        const categoryRows = $(`.item-row[data-category="${category}"]`);
                        if (categoryRows.length === 1) {
                            row.remove();
                        } else {
                            const catCell = row.find('.category-cell');
                            if (catCell.length > 0) {
                                const nextRow = row.next(`.item-row[data-category="${category}"]`);
                                if (nextRow.length > 0) {
                                    const newRowspan = categoryRows.length - 1;
                                    nextRow.prepend(catCell.clone().attr('rowspan', newRowspan));
                                }
                            }
                            row.remove();
                        }
                    });
                    succeededIds.tax.forEach(id => {
                        $(`#taxTableBody tr.tax-row[data-tax-id="${id}"]`).remove();
                    });

                    if ($('.item-row').length === 0) {
                        $('#itemsTableBody').html(`
                            <tr class="no-items-row">
                                <td colspan="8">
                                    <i class="fas fa-inbox fa-4x mb-3 d-block text-muted"></i>
                                    <p class="mb-0 fw-bold">No data available</p>
                                    <small class="text-muted">Fill the form above and click "Add to Table"</small>
                                </td>
                            </tr>`);
                    }

                    renumberAllItems();
                    updateGrandTotal();
                    if (typeof syncLpjNote === 'function') syncLpjNote();

                    if (failedItems.length === 0) {
                        showFloatingAlert('success', 'All items and tax entries removed successfully!');
                    } else {
                        const totalDone = allRequests.length - failedItems.length;
                        const failedItemCount = failedItems.filter(r => r.type === 'item').length;
                        const failedTaxCount = failedItems.filter(r => r.type === 'tax').length;

                        let detailLines = [];
                        if (failedItemCount > 0) detailLines.push(`• ${failedItemCount} item(s) could not be deleted — they may be linked to another record.`);
                        if (failedTaxCount > 0) detailLines.push(`• ${failedTaxCount} tax entr${failedTaxCount > 1 ? 'ies' : 'y'} could not be deleted.`);

                        Swal.fire({
                            icon: 'warning',
                            title: 'Partially Completed',
                            html: `<p>${totalDone} of ${allRequests.length} entr${allRequests.length > 1 ? 'ies' : 'y'} removed successfully.</p>` +
                                  `<p class="text-start mt-2 mb-0" style="font-size:0.9rem;">${detailLines.join('<br>')}</p>`,
                            confirmButtonColor: '#f59e0b',
                            confirmButtonText: 'Understood'
                        });
                    }
                });
            });
        });

        // ========================================
        // UTILITY
        // ========================================
        function renumberAllItems() {
            $('.item-row').each(function(index) {
                $(this).find('.item-number-cell').text(index + 1);
                $(this).attr('data-item-number', index + 1);
            });
            globalItemNumber = $('.item-row').length;
        }

        function updateGrandTotal() {
            let totalIDR = 0, totalUSD = 0, totalHPP = 0, totalSelling = 0;
            $('.item-row').each(function() {
                const hasCategoryCell = $(this).find('.category-cell').length > 0;
                const off = hasCategoryCell ? 0 : -1;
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

        // ========================================
        // INIT
        // ========================================
        $(document).ready(function() {
            updateGrandTotal();
            loadExistingKurs();
            syncLpjNote();

            // ── SELECT2 INIT ──
            $('#id_md_area').select2({
                theme: 'bootstrap-5',
                placeholder: 'Select Area',
                allowClear: true,
                width: '100%',
            });

            $('#input_category').select2({
                theme: 'bootstrap-5',
                placeholder: 'Select Category',
                allowClear: true,
                width: '100%',
            });

            $('#input_item').select2({
                theme: 'bootstrap-5',
                placeholder: 'Select category first',
                allowClear: true,
                width: '100%',
            });
        // ============================================================
        // TAX JAVASCRIPT
        // ============================================================

        // isolated block scope to avoid const conflicts
        {
            const joContId   = '{{ $joContract->id_jo_cont }}';
            const storeUrl   = '{{ route("jo-contract.pajak.store") }}';
            const destroyUrl = (id) => `/jo-contract/pajak/destroy/${id}`;
            const selectUrl  = '{{ route("pajak.select") }}';
            const csrf       = '{{ csrf_token() }}';

            // Init Select2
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
                    processResults: function(res) {
                        return { results: res.data || [] };
                    },
                    cache: true
                }
            });

            // Recalc tax amount preview based on current selling total (items only, no tax)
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
                if (!sel || !sel.length || !sel[0].id) {
                    $('#taxAmount').val('');
                    $('#taxAmountHpp').val('');
                    return;
                }
                const pct      = (forcePct !== undefined) ? forcePct : (parseFloat(sel[0].persentase) || parseFloat($('#editingTaxPersentase').val()) || 0);
                const baseSell = getItemsSellingTotal();
                const baseHpp  = getItemsHppTotal();
                $('#taxAmount').val(formatNumber(Math.round(baseSell * pct / 100 * 100) / 100));
                $('#taxAmountHpp').val(formatNumber(Math.round(baseHpp  * pct / 100 * 100) / 100));
            }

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

            $('#selectTax').on('select2:select select2:unselect select2:clear', function(e) {
                // On fresh AJAX pick, clear override so AJAX persentase is used
                if (e.type === 'select2:select' && e.params && e.params.data && e.params.data.persentase !== undefined) {
                    $('#editingTaxPersentase').val('');
                }
                recalcPreview();
            });

            // Next row number after all item-rows and existing tax-rows
            function nextRowNumber() {
                const itemCount = $('.item-row').length;
                const taxCount  = $('#taxTableBody tr.tax-row').length;
                return itemCount + taxCount + 1;
            }

            // Add / Update Tax
            $('#addTaxBtn').on('click', function() {
                const editingId  = $('#editingTaxId').val();
                const isEditMode = !!editingId;

                const taxId = $('#selectTax').val();
                if (!taxId && !isEditMode) {
                    Swal.fire({ icon: 'warning', title: 'Select Tax', text: 'Please select a tax type first.', confirmButtonColor: '#ffc107' });
                    return;
                }
                const incSelling = $('#taxIncludeSelling').is(':checked') ? 1 : 0;
                const incHpp     = $('#taxIncludeHpp').is(':checked') ? 1 : 0;
                if (!incSelling && !incHpp) {
                    Swal.fire({ icon: 'warning', title: 'Select Target', text: 'Please check at least one of Selling Price or HPP.', confirmButtonColor: '#ffc107' });
                    return;
                }

                const btn = $(this);
                btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i>' + (isEditMode ? 'Updating...' : 'Adding...'));

                if (isEditMode) {
                    // UPDATE existing tax
                    $.ajax({
                        url: `/jo-contract/pajak/update/${editingId}`,
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrf },
                        data: { _method: 'PUT', include_selling: incSelling, include_hpp: incHpp },
                        success: function(res) {
                            if (res.success) {
                                const row = $(`#taxTableBody tr.tax-row[data-tax-id="${editingId}"]`);
                                row.attr('data-raw', res.data.nominal_pajak)
                                   .attr('data-raw-hpp', res.data.nominal_pajak_hpp)
                                   .attr('data-include-selling', res.data.include_selling ? 1 : 0)
                                   .attr('data-include-hpp', res.data.include_hpp ? 1 : 0);

                                const sellingHtml = res.data.include_selling
                                    ? '<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">' + formatNumber(res.data.nominal_pajak) + '</span></div>'
                                    : '<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">0,00</span></div>';
                                const hppHtml = res.data.include_hpp
                                    ? '<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">' + formatNumber(res.data.nominal_pajak_hpp) + '</span></div>'
                                    : '<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">0,00</span></div>';

                                row.find('.tax-selling').html(sellingHtml);
                                row.find('.tax-hpp').html(hppHtml);
                                updateGrandTotal();

                                // Reset form to Add mode
                                $('#editingTaxId').val('');
                                $('#selectTax').val(null).trigger('change');
                                $('#taxIncludeSelling').prop('checked', true);
                                $('#taxIncludeHpp').prop('checked', false);
                                syncAmountVisibility();
                                btn.prop('disabled', false)
                                   .removeClass('btn-success').addClass('btn-warning')
                                   .html('<i class="fas fa-plus me-1"></i>Add Tax to Table');
                                $('#cancelEditTaxBtn').hide();
                                showFloatingAlert('success', 'Tax updated successfully!');
                            } else {
                                Swal.fire({ icon: 'error', title: 'Failed', text: res.message || 'Something went wrong.' });
                                btn.prop('disabled', false).html('<i class="fas fa-save me-1"></i>Update Tax');
                            }
                        },
                        error: function(xhr) {
                            const err = xhr.responseJSON;
                            Swal.fire({ icon: 'error', title: 'Failed', text: err && err.message ? err.message : 'Request failed.' });
                            btn.prop('disabled', false).html('<i class="fas fa-save me-1"></i>Update Tax');
                        }
                    });
                } else {
                    // ADD new tax
                    $.ajax({
                        url: storeUrl,
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrf },
                        data: {
                            id_jo_cont:       joContId,
                            id_md_pajak:      taxId,
                            include_selling:  incSelling,
                            include_hpp:      incHpp
                        },
                        success: function(res) {
                            if (res.success) {
                                appendTaxRow(res.data, nextRowNumber());
                                updateGrandTotal();
                                recalcPreview();
                                $('#selectTax').val(null).trigger('change');
                                $('#taxIncludeSelling').prop('checked', true);
                                $('#taxIncludeHpp').prop('checked', false);
                                syncAmountVisibility();
                            } else {
                                Swal.fire({ icon: 'error', title: 'Failed', text: res.message || 'Something went wrong.' });
                            }
                        },
                        error: function(xhr) {
                            const err = xhr.responseJSON;
                            const msg = err && err.message ? err.message :
                                (err && err.errors ? Object.values(err.errors).flat().join(', ') : 'Request failed.');
                            Swal.fire({ icon: 'error', title: 'Failed', text: msg });
                        },
                        complete: function() {
                            if (!$('#editingTaxId').val()) {
                                btn.prop('disabled', false).html('<i class="fas fa-plus me-1"></i>Add Tax to Table');
                            }
                        }
                    });
                }
            });

            // Delete Tax — handled by global deleteTax() function below

            function renumberTaxRows() {
                const baseCount = $('.item-row').length;
                $('#taxTableBody tr.tax-row').each(function(i) {
                    $(this).find('td:first').text(baseCount + i + 1);
                });
            }

            // Cancel edit mode
            $('#cancelEditTaxBtn').on('click', function() {
                $('#editingTaxId').val('');
                $('#selectTax').val(null).trigger('change');
                $('#taxIncludeSelling').prop('checked', true);
                $('#taxIncludeHpp').prop('checked', false);
                syncAmountVisibility();
                $('#addTaxBtn').prop('disabled', false)
                    .removeClass('btn-success').addClass('btn-warning')
                    .html('<i class="fas fa-plus me-1"></i>Add Tax to Table');
                $(this).hide();
            });

            // Event delegation — always fetch fresh data from server
            $('#taxTableBody').on('click', '.btn-edit-tax-row', function() {
                const taxId = $(this).closest('tr.tax-row').data('tax-id');
                editTax(taxId);
            });

            function appendTaxRow(d, rowNum) {
                const sellingVal = d.include_selling
                    ? '<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">' + formatNumber(d.nominal_pajak) + '</span></div>'
                    : '<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">0,00</span></div>';
                const hppVal = d.include_hpp
                    ? '<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">' + formatNumber(d.nominal_pajak_hpp) + '</span></div>'
                    : '<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">0,00</span></div>';
                const taxId   = d.id;
                const pajakId = d.id_md_pajak;
                const nama    = d.nama_pajak;
                const incSell = d.include_selling ? 1 : 0;
                const incHpp  = d.include_hpp     ? 1 : 0;
                const $tr = $('<tr class="tax-row"></tr>')
                    .attr('data-tax-id',         taxId)
                    .attr('data-pajak-id',        pajakId)
                    .attr('data-nama-pajak',      nama)
                    .attr('data-persentase',      parseFloat(d.persentase) || 0)
                    .attr('data-raw',             d.nominal_pajak)
                    .attr('data-raw-hpp',         d.nominal_pajak_hpp)
                    .attr('data-include-selling', incSell)
                    .attr('data-include-hpp',     incHpp);
                $tr.append('<td class="item-number-cell text-center">' + rowNum + '</td>');
                $tr.append('<td class="category-cell" style="background:#fffbea !important;color:#92400e;">Tax</td>');
                $tr.append('<td class="item-text-cell text-start"><span class="fw-semibold" style="color:#2c3e50;">' + $('<span>').text(nama).html() + '</span><small class="text-muted ms-1">(' + (parseFloat(d.persentase) || 0) + '%)</small></td>');
                $tr.append('<td><div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">0,00</span></div></td>');
                $tr.append('<td><div class="currency-group-cell"><span class="currency-label-cell">USD</span><span class="value-cell">0,00</span></div></td>');
                $tr.append('<td class="tax-selling">' + sellingVal + '</td>');
                $tr.append('<td class="tax-hpp">' + hppVal + '</td>');
                const $editBtn = $('<button type="button" class="btn btn-primary btn-sm btn-edit-row btn-edit-tax-row me-1" title="Edit Tax"><i class="fas fa-edit"></i></button>');
                const $delBtn  = $('<button type="button" class="btn btn-danger btn-sm btn-remove-row" title="Remove Tax"><i class="fas fa-trash-alt"></i></button>')
                    .on('click', function() { deleteTax(this, taxId); });
                $tr.append($('<td class="text-center"></td>').append($editBtn).append($delBtn));
                $('#taxTableBody').append($tr);
            }
        } // end TAX block scope

        });



    </script>


{{-- ============================================================ --}}
{{-- COPY ITEMS FROM OTHER JO MODAL --}}
{{-- ============================================================ --}}
<div class="modal fade" id="copyItemsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius:14px;border:none;box-shadow:0 15px 50px rgba(0,0,0,0.18);">
            <div class="modal-header text-black" style="background-color:#d1fae5;border-radius:14px 14px 0 0;border-bottom:1px solid #a7f3d0;">
                <h5 class="modal-title fw-bold" style="color:#065f46;">
                    <i class="fas fa-copy me-2"></i>Copy Items from Other JO Contract
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                {{-- STEP 1: Select JO --}}
                <div id="copyStep1" class="p-4">
                    <p class="text-muted mb-3" style="font-size:.88rem;">
                        <i class="fas fa-info-circle me-1 text-info"></i>
                        Select a JO Contract to copy items from.
                    </p>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Search JO Contract</label>
                        <input type="text" id="copyJoSearch" class="form-control" placeholder="Type JO number or title to filter...">
                    </div>
                    <div id="copyJoList" style="max-height:380px;overflow-y:auto;border:1px solid #e5e7eb;border-radius:10px;">
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-spinner fa-spin me-2"></i>Loading JO list...
                        </div>
                    </div>
                </div>
                {{-- STEP 2: Select Items --}}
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
                    {{-- Field copy options --}}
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
                    {{-- Select all --}}
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" id="copySelectAll">
                            <label class="form-check-label fw-semibold" for="copySelectAll" style="font-size:.85rem;">Select All Items</label>
                        </div>
                        <span class="text-muted" id="copyItemCountLabel" style="font-size:.8rem;"></span>
                    </div>
                    {{-- Items table --}}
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
        $.get('/jo-contract/for-select', function (res) {
            if (!res.success) { $('#copyJoList').html('<div class="text-center py-4 text-danger">Failed to load</div>'); return; }
            copyJoList = res.data.filter(function(jo){ return jo.id != currentJoContractId; });
            renderCopyJoList(copyJoList);
        }).fail(function(){ $('#copyJoList').html('<div class="text-center py-4 text-danger">Failed to load JO list</div>'); });
    }

    function renderCopyJoList(list) {
        if (!list.length) { $('#copyJoList').html('<div class="text-center py-5 text-muted">No other JO Contracts found.</div>'); return; }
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
        $.get('/jo-contract/' + joId + '/items', function(res){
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

        // Detect kurs info from first USD item (all items in one JO share the same kurs)
        var kursItem = items.find(function(it){ return parseFloat(it.kurs_usd) > 0; });
        if (kursItem) {
            var kursDateStr = '';
            if (kursItem.tgl_kurs_usd) {
                // Format: YYYY-MM-DDTHH:mm → "DD MMM YYYY"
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

        // Group by category for rowspan
        var grouped = {};
        var order = [];
        items.forEach(function(item, idx) {
            item._idx = idx;
            if (!grouped[item.invoice_ctg]) {
                grouped[item.invoice_ctg] = [];
                order.push(item.invoice_ctg);
            }
            grouped[item.invoice_ctg].push(item);
        });

        var html = '';
        var rowNum = 1;
        order.forEach(function(cat) {
            var catItems = grouped[cat];
            catItems.forEach(function(item, ci) {
                // detect income type: USD if pendapatan_usd > 0, else IDR
                var isUsd = parseFloat(item.pendapatan_usd) > 0;
                var incomeIDR = parseFloat(item.pendapatan_idr) || 0;
                var incomeUSD = parseFloat(item.pendapatan_usd) || 0;
                var kursVal   = parseFloat(item.kurs_usd) || 0;

                var incomeIDRHtml = '<div class="currency-group-cell">'
                    + '<span class="currency-label-cell">IDR</span>'
                    + '<span class="value-cell' + (isUsd ? '" style="color:#9ca3af;"' : '"') + '>'
                    + (isUsd ? '0,00' : formatNumber(incomeIDR)) + '</span></div>';
                var incomeUSDHtml = '<div class="currency-group-cell">'
                    + '<span class="currency-label-cell">USD</span>'
                    + '<span class="value-cell' + (!isUsd ? '" style="color:#9ca3af;"' : '"') + '>'
                    + (isUsd ? formatNumber(incomeUSD) : '0,00') + '</span></div>';
                var kursHtml = '<div class="currency-group-cell">'
                    + '<span class="currency-label-cell">IDR</span>'
                    + '<span class="value-cell' + (!isUsd || !kursVal ? '" style="color:#9ca3af;"' : '"') + '>'
                    + (isUsd && kursVal > 0 ? formatNumber(kursVal) : '0,00') + '</span></div>';

                var categoryCell = '';
                if (ci === 0) {
                    categoryCell = '<td class="align-middle" style="font-size:.82rem;font-weight:600;" rowspan="' + catItems.length + '">' + escCopy(cat) + '</td>';
                }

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
                // Detect income type per item
                var isUsd = parseFloat(item.pendapatan_usd) > 0;
                return $.ajax({
                    url: '/jo-contract/item/store',
                    method: 'POST',
                    data: {
                        id_jo_cont:    currentJoContractId,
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
                            var newId = res.data.id_jo_cont_item || res.data.id;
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
    var editAllRows = []; // [{itemId, invoiceId, category, itemText, idr, usd, hpp, kurs}]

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
            tbody += '<td style="vertical-align:middle;min-width:150px;">';
            tbody += '<div class="currency-group-cell"><span class="currency-label-cell">IDR</span>';
            tbody += '<input type="text" class="form-control form-control-sm edit-all-idr" data-idx="' + rowNum + '" ' + idrDisabled + ' value="' + (r.idr > 0 ? formatNumber(r.idr) : '') + '" placeholder="0,00" autocomplete="off">';
            tbody += '</div></td>';
            tbody += '<td style="vertical-align:middle;min-width:150px;">';
            tbody += '<div class="currency-group-cell"><span class="currency-label-cell">USD</span>';
            tbody += '<input type="text" class="form-control form-control-sm edit-all-usd" data-idx="' + rowNum + '" ' + usdDisabled + ' value="' + (r.usd > 0 ? formatNumber(r.usd) : '') + '" placeholder="0,00" autocomplete="off">';
            tbody += '</div></td>';
            tbody += '<td style="vertical-align:middle;min-width:150px;">';
            tbody += '<div class="currency-group-cell"><span class="currency-label-cell">IDR</span>';
            tbody += '<input type="text" class="form-control form-control-sm edit-all-hpp" data-idx="' + rowNum + '" data-sell="' + r.sell + '" style="text-align:right;" value="' + (r.hpp > 0 ? formatNumber(r.hpp) : '') + '" placeholder="0,00" autocomplete="off">';
            tbody += '</div></td>';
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
        tableHtml += '</tr></thead>';
        tableHtml += '<tbody>' + tbody + '</tbody></table></div>';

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

            var kursVal  = r.kurs;
            var kursDate = null;
            if (usdVal > 0) {
                kursVal  = parseRupiah($('#global_kurs_usd_display').val()) || r.kurs;
                kursDate = $('#global_tgl_kurs_usd').val() || null;
                if (!kursVal || !kursDate) {
                    showFloatingAlert('error', 'Kurs rate and date are required for USD items');
                    hasError = true;
                    return;
                }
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
                    url: '/jo-contract/item/update/' + r.itemId,
                    method: 'PUT',
                    data: {
                        id_jo_cont:    currentJoContractId,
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
                            // Update the main table row display
                            var $tr = $('#itemsTableBody .item-row[data-item-id="' + r.itemId + '"]');
                            $tr.attr('data-kurs-usd', r.kurs);
                            var hasCat = $tr.find('.category-cell').length > 0;
                            var off = hasCat ? 0 : -1;
                            var newIdr     = parseFloat(res.data.pendapatan_idr) || 0;
                            var newUsd     = parseFloat(res.data.pendapatan_usd) || 0;
                            var newSell    = parseFloat(res.data.hargajual_idr)   || 0;
                            var newHpp     = parseFloat(res.data.hpp_ops)          || 0;
                            $tr.find('td').eq(3 + off).html('<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell' + (newUsd > 0 ? '" style="color:#9ca3af;"' : '"') + '>' + (newUsd > 0 ? '0,00' : formatNumber(newIdr)) + '</span></div>');
                            $tr.find('td').eq(4 + off).html('<div class="currency-group-cell"><span class="currency-label-cell">USD</span><span class="value-cell' + (newUsd <= 0 ? '" style="color:#9ca3af;"' : '"') + '>' + (newUsd > 0 ? formatNumber(newUsd) : '0,00') + '</span></div>');
                            $tr.find('td').eq(5 + off).html('<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">' + formatNumber(newSell) + '</span></div>');
                            $tr.find('td').eq(6 + off).html('<div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">' + formatNumber(newHpp) + '</span></div>');
                            updateGrandTotal();
                        } else { fail++; }
                    }
                // Tangkap rejection agar chain tidak berhenti saat satu item gagal
                }).catch(function () { fail++; });
            });
        });

        chain.then(function () {
            $('#editAllModal').modal('hide');
            updateGrandTotal();
            $.ajax({
                url: '/jo-contract/pajak/recalc/' + currentJoContractId,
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
            // Pastikan button selalu di-reset walau terjadi error tak terduga
            $btn.prop('disabled', false).html('<i class="fas fa-save me-1"></i>Save All');
            showFloatingAlert('error', 'An unexpected error occurred. ' + ok + ' item(s) saved, ' + fail + ' failed.');
        });
    });

    // Clean up event handlers when modal closes
    $('#editAllModal').on('hidden.bs.modal', function() {
        $('#editAllBody').off('focus blur input');
        $('#editAllBody').html('');
    });
})();
</script>

@endpush
