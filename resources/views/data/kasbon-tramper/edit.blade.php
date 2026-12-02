@extends('layouts.app')

@section('title', 'Edit Cash Advance Tramper')

@php
    $mergedItemsJs = collect($mergedItems)->map(
        fn($i) => [
            'id_jo_tram_item' => $i['id_jo_tram_item'],
            'invoice_typ' => $i['invoice_typ'],
            'invoice_ctg' => $i['invoice_ctg'],
            'hargajual_idr' => $i['hargajual_idr'],
            'hpp_ops' => $i['hpp_ops'],
            'id_kasbon_tram_item' => $i['id_kasbon_tram_item'],
            'nilai_hpp_tram_item' => $i['nilai_hpp_tram_item'],
            'nilai_kasbon' => $i['nilai_kasbon'],
            'total_kasbon' => $i['total_kasbon'],
            'has_kasbon' => $i['has_kasbon'],
            'has_lpj_amount' => $i['has_lpj_amount'], // ← TAMBAH
            'origin_lpj_tram'          => $i['origin_lpj_tram'] ?? null,
            'item_type'                => $i['item_type'] ?? 'item',
            'id_jo_tram_pajak'         => $i['id_jo_tram_pajak'] ?? null,
            'total_paid_other_kasbons' => $i['total_paid_other_kasbons'] ?? 0,
            'max_allowed'              => $i['max_allowed'] ?? 0,
        ],
    );

@endphp

@push('styles')
    <style>
        .kasbonTramperEditPage .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.08);
        }

        .kasbonTramperEditPage .card-header {
            border-radius: 10px 10px 0 0 !important;
            padding: 1rem 1.5rem;
            font-weight: 600;
        }

        .required-field::after {
            content: " *";
            color: #dc3545;
            font-weight: 600;
        }

        .floating-badge-alert {
            position: fixed;
            top: 80px;
            right: 30px;
            z-index: 9999;
            min-width: 260px;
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
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            color: white;
        }

        .floating-badge-alert.alert-success {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        .floating-badge-alert.alert-error {
            background: linear-gradient(135deg, #ef4444, #dc2626);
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

        /* CONFIRM MODAL */
        .confirm-modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 10000;
            display: none;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(3px);
        }

        .confirm-modal-overlay.show {
            display: flex;
        }

        .confirm-modal-box {
            background: white;
            border-radius: 16px;
            padding: 32px;
            max-width: 420px;
            width: 90%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: modalIn 0.25s ease-out;
        }

        @keyframes modalIn {
            from {
                transform: scale(0.9);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .confirm-modal-box .modal-icon {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin: 0 auto 16px;
        }

        .confirm-modal-box .modal-icon.danger {
            background: #fee2e2;
            color: #dc2626;
        }

        .confirm-modal-box .modal-icon.warning {
            background: #fef3c7;
            color: #d97706;
        }

        .confirm-modal-box h5 {
            text-align: center;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 8px;
        }

        .confirm-modal-box p {
            text-align: center;
            color: #6b7280;
            font-size: 0.9rem;
            margin-bottom: 24px;
        }

        .confirm-modal-box .modal-actions {
            display: flex;
            gap: 10px;
        }

        .confirm-modal-box .modal-actions .btn {
            flex: 1;
            padding: 10px;
            font-weight: 600;
        }

        /* INPUT ITEM CARD */
        .input-item-card {
            border: 2px dashed #10b981;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 20px;
            display: none;
        }

        .input-item-card.active {
            display: block;
            border: 2px solid #3b82f6;
            background: #f0f7ff;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.08);
        }

        .input-item-card .card-title-bar {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            padding-bottom: 14px;
            border-bottom: 1px solid #bfdbfe;
        }

        .input-item-card .card-title-bar i {
            color: #3b82f6;
            font-size: 1rem;
        }

        .input-item-card .card-title-bar span {
            font-weight: 700;
            color: #1e40af;
            font-size: 1rem;
        }

        .info-field {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 10px 14px;
        }

        .info-field .info-label {
            font-size: 0.72rem;
            font-weight: 600;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .info-field .info-value {
            font-size: 0.9rem;
            font-weight: 700;
            color: #1e40af;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .currency-group {
            display: flex;
            align-items: stretch;
        }

        .currency-group .currency-label {
            background-color: #2c3e50;
            color: white;
            padding: 0 14px;
            font-size: 0.7rem;
            border-radius: 8px 0 0 8px;
            min-width: 52px;
            text-align: center;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .currency-group .currency-input {
            border-radius: 0 8px 8px 0 !important;
            border-left: none !important;
            font-size: 1.05rem;
            font-weight: 600;
        }

        .currency-group .currency-input:focus {
            border-color: #10b981 !important;
            box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.25) !important;
        }

        .btn-save-item-input {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            border: none;
            color: white;
            padding: 10px 28px;
            border-radius: 8px;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.35);
            transition: all 0.25s;
        }

        .btn-save-item-input:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(59, 130, 246, 0.45);
            color: white;
        }

        .btn-cancel-item-input {
            background: white;
            border: 1px solid #d1d5db;
            color: #6b7280;
            padding: 10px 22px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.25s;
        }

        .btn-cancel-item-input:hover {
            background: #f3f4f6;
            color: #374151;
        }

        /* TABLE */
        .table-kasbon thead th {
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

        .table-kasbon tbody td {
            border: 1px solid #dee2e6;
            padding: 10px 12px;
            vertical-align: middle;
            font-size: 0.875rem;
            background-color: #fff;
        }

        .table-kasbon tbody tr:hover td {
            background-color: #f0fdf4;
        }

        .table-kasbon tbody tr.tr-active td {
            background-color: #d1fae5 !important;
        }

        .table-kasbon .category-cell {
            background: #e8f5e9 !important;
            font-weight: 600;
            color: #2c3e50;
            text-align: center;
            vertical-align: middle !important;
            border-right: 2px solid #dee2e6;
        }

        .table-kasbon .category-cell-tax {
            background: #fde68a !important;
            color: #92400e !important;
            text-align: center !important;
            font-weight: 700 !important;
        }

        .cell-right {
            text-align: right;
        }

        .cell-center {
            text-align: center;
        }

        .cell-readonly {
            background-color: #f8f9fa !important;
            color: #495057;
            font-weight: 500;
        }

        .table-kasbon tfoot td {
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

        /* IDR label in item rows */
        .currency-group-cell { display: flex; align-items: center; gap: 5px; }
        .currency-label-cell { background-color: #e9ecef; color: #495057; border: 1px solid #ced4da; padding: 0.2rem 0.4rem; font-size: 0.72rem; border-radius: 4px; min-width: 36px; text-align: center; font-weight: 600; white-space: nowrap; }
        .value-cell { font-size: 0.88rem; font-weight: 600; color: #2c3e50; text-align: right; flex: 1; }

        .footer-currency-label {
            background-color: #2c3e50;
            color: white;
            padding: 0.2rem 0.4rem;
            border-radius: 4px;
            font-size: 0.72rem;
            font-weight: 600;
            min-width: 36px;
            text-align: center;
            flex-shrink: 0;
        }

        .footer-value {
            color: #000;
            font-weight: 700;
            font-size: 0.88rem;
            text-align: right;
            flex: 1;
        }

        .btn-edit-row {
            background-color: #10b981;
            border-color: #10b981;
            padding: 0.3rem 0.6rem;
            font-size: 0.8rem;
            border-radius: 6px;
            transition: all 0.2s;
        }

        .btn-edit-row:hover {
            background-color: #059669;
            border-color: #059669;
            transform: scale(1.08);
        }

        .btn-clear-row {
            background-color: #ef4444;
            border-color: #ef4444;
            padding: 0.3rem 0.6rem;
            font-size: 0.8rem;
            border-radius: 6px;
            transition: all 0.2s;
        }

        .btn-clear-row:hover:not(:disabled) {
            background-color: #dc2626;
            border-color: #dc2626;
            transform: scale(1.08);
        }

        .btn-clear-row:disabled {
            opacity: 0.35;
            cursor: not-allowed;
            transform: none !important;
        }

        .items-count-badge {
            background: #10b981;
            color: white;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 10px;
            margin-left: 8px;
        }

        .no-items-row td {
            text-align: center;
            padding: 50px 20px;
            color: #6c757d;
            background: #f8f9fa !important;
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

        .jo-summary-card {
            background: #fff;
            border: 1.5px solid #10b981;
            border-radius: 12px;
            padding: 1.25rem 1.5rem;
            transition: all 0.3s;
            animation: fadeInDown 0.35s ease-out;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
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

        #joItemsModal .modal-content {
            border-radius: 12px;
            border: none;
        }

        #joItemsModal .modal-header {
            background: #d1fae5;
            border-radius: 12px 12px 0 0;
            border-bottom: none;
        }

        #joItemsModal table thead th {
            background: #2c3e50;
            color: white;
            border-color: #2c3e50;
            font-size: .85rem;
            padding: 10px;
        }

        #joItemsModal table tbody td {
            font-size: .875rem;
            padding: 8px 10px;
            vertical-align: middle;
        }

        #joItemsModal table tbody tr:hover {
            background: #e8f5e9;
        }

        #joItemsModal tfoot td {
            background: #f8f9fa;
            font-weight: 700;
            font-size: .875rem;
            padding: 10px;
        }
        .jo-modal-currency { display:flex; align-items:center; gap:5px; }
        .jo-modal-idr-label { background:#e9ecef; color:#495057; border:1px solid #ced4da; padding:.2rem .4rem; font-size:.72rem; border-radius:4px; min-width:36px; text-align:center; font-weight:600; white-space:nowrap; }
        .jo-modal-idr-value { font-size:.88rem; font-weight:600; color:#2c3e50; flex:1; text-align:right; }

        .validate-hint {
            font-size: .76rem;
            font-weight: 600;
            margin-top: 5px;
            min-height: 18px;
            transition: color .2s;
        }

        .validate-hint.hint-danger {
            color: #dc3545;
        }

        .validate-hint.hint-ok {
            color: #10b981;
        }

        .validate-hint.hint-info {
            color: #6b7280;
        }

        .currency-input.input-invalid {
            border-color: #dc3545 !important;
            box-shadow: 0 0 0 .2rem rgba(220, 53, 69, .2) !important;
        }

        .currency-input.input-valid {
            border-color: #10b981 !important;
            box-shadow: 0 0 0 .2rem rgba(16, 185, 129, .15) !important;
        }

        /* CONFLICT MODAL */
        .conflict-modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            z-index: 10500;
            display: none;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(4px);
        }

        .conflict-modal-overlay.show {
            display: flex;
        }

        .conflict-modal-box {
            background: white;
            border-radius: 16px;
            max-width: 460px;
            width: 92%;
            box-shadow: 0 24px 64px rgba(0, 0, 0, .25);
            animation: conflictModalIn 0.28s cubic-bezier(.34, 1.56, .64, 1);
            overflow: hidden;
        }

        @keyframes conflictModalIn {
            from {
                transform: scale(0.88);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .conflict-modal-header {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            padding: 22px 24px 18px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }

        .conflict-modal-header .icon-wrap {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .22);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1.3rem;
            color: white;
        }

        .conflict-modal-header .title-wrap h5 {
            color: white;
            font-weight: 700;
            font-size: 1.05rem;
            margin: 0 0 4px;
        }

        .conflict-modal-header .title-wrap p {
            color: rgba(255, 255, 255, .88);
            font-size: .82rem;
            margin: 0;
            line-height: 1.45;
        }

        .conflict-modal-body {
            padding: 22px 24px 0;
        }

        .conflict-detail-card {
            background: #fffbeb;
            border: 1.5px solid #fde68a;
            border-radius: 10px;
            padding: 14px 18px;
            margin-bottom: 16px;
        }

        .conflict-detail-card .label {
            font-size: .72rem;
            font-weight: 700;
            color: #92400e;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: 5px;
        }

        .conflict-detail-card .kasbon-no {
            font-size: 1rem;
            font-weight: 700;
            color: #b45309;
            font-family: monospace;
        }

        .conflict-detail-card .amount {
            font-size: .875rem;
            color: #78350f;
            margin-top: 3px;
        }

        .conflict-warning-text {
            background: #fee2e2;
            border: 1px solid #fca5a5;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: .82rem;
            color: #991b1b;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 20px;
        }

        .conflict-warning-text i {
            flex-shrink: 0;
            margin-top: 2px;
        }

        .conflict-modal-footer {
            padding: 0 24px 22px;
            display: flex;
            gap: 10px;
        }

        .conflict-modal-footer .btn {
            flex: 1;
            padding: 11px;
            font-weight: 600;
            border-radius: 9px;
        }

        .btn-conflict-cancel {
            background: white;
            border: 1.5px solid #d1d5db;
            color: #374151;
            transition: all .2s;
        }

        .btn-conflict-cancel:hover {
            background: #f3f4f6;
        }

        .btn-conflict-proceed {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            border: none;
            color: white;
            box-shadow: 0 4px 12px rgba(220, 38, 38, .35);
            transition: all .2s;
        }

        .btn-conflict-proceed:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(220, 38, 38, .45);
            color: white;
        }

        #caReleaseDateWrapper {
            transition: all 0.25s ease;
        }

        /* Rows added from LPJ — blue tint */
        .table-kasbon tbody tr.row-from-lpj td {
            background: #eff6ff !important;
        }

        .table-kasbon tbody tr.row-from-lpj:hover td {
            background: #dbeafe !important;
        }

        .table-kasbon tbody tr.row-from-lpj.tr-active td {
            background: #bfdbfe !important;
        }

        .table-kasbon tbody tr.row-from-lpj .category-cell {
            background: #dbeafe !important;
        }

        .table-kasbon tbody tr.row-from-lpj .cell-readonly {
            background: #e0eeff !important;
        }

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

        /* CONFLICT MODAL */
        .conflict-modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .55);
            z-index: 10500;
            display: none;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(4px);
        }

        .conflict-modal-overlay.show {
            display: flex;
        }

        .conflict-modal-box {
            background: white;
            border-radius: 16px;
            max-width: 460px;
            width: 92%;
            box-shadow: 0 24px 64px rgba(0, 0, 0, .25);
            animation: conflictModalIn .28s cubic-bezier(.34, 1.56, .64, 1);
            overflow: hidden;
        }

        @keyframes conflictModalIn {
            from {
                transform: scale(.88);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .conflict-modal-header {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            padding: 22px 24px 18px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }

        .conflict-modal-header .icon-wrap {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .22);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1.3rem;
            color: white;
        }

        .conflict-modal-header .title-wrap h5 {
            color: white;
            font-weight: 700;
            font-size: 1.05rem;
            margin: 0 0 4px;
        }

        .conflict-modal-header .title-wrap p {
            color: rgba(255, 255, 255, .88);
            font-size: .82rem;
            margin: 0;
            line-height: 1.45;
        }

        .conflict-modal-body {
            padding: 22px 24px 0;
        }

        .conflict-detail-card {
            background: #fffbeb;
            border: 1.5px solid #fde68a;
            border-radius: 10px;
            padding: 14px 18px;
            margin-bottom: 16px;
        }

        .conflict-detail-card .label {
            font-size: .72rem;
            font-weight: 700;
            color: #92400e;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: 5px;
        }

        .conflict-detail-card .kasbon-no {
            font-size: 1rem;
            font-weight: 700;
            color: #b45309;
            font-family: monospace;
        }

        .conflict-detail-card .amount {
            font-size: .875rem;
            color: #78350f;
            margin-top: 3px;
        }

        .conflict-warning-text {
            background: #fee2e2;
            border: 1px solid #fca5a5;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: .82rem;
            color: #991b1b;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 20px;
        }

        .conflict-warning-text i {
            flex-shrink: 0;
            margin-top: 2px;
        }

        .conflict-modal-footer {
            padding: 0 24px 22px;
            display: flex;
            gap: 10px;
        }

        .conflict-modal-footer .btn {
            flex: 1;
            padding: 11px;
            font-weight: 600;
            border-radius: 9px;
        }

        .btn-conflict-cancel {
            background: white;
            border: 1.5px solid #d1d5db;
            color: #374151;
        }

        .btn-conflict-cancel:hover {
            background: #f3f4f6;
        }

        .btn-conflict-proceed {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            border: none;
            color: white;
            box-shadow: 0 4px 12px rgba(220, 38, 38, .35);
        }

        .btn-conflict-proceed:hover {
            transform: translateY(-1px);
            color: white;
        }
        
    </style>
@endpush

@section('content')

    {{-- FLOATING BADGE ALERT --}}
    <div id="floatingBadgeAlert" class="floating-badge-alert">
        <i class="fas fa-circle-notch fa-spin" id="alertIcon"></i>
        <div class="alert-text" id="alertText">Processing...</div>
    </div>

    {{-- CONFIRM MODAL --}}
    <div class="confirm-modal-overlay" id="confirmModal">
        <div class="confirm-modal-box">
            <div class="modal-icon" id="confirmModalIcon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h5 id="confirmModalTitle">Are you sure?</h5>
            <p id="confirmModalDesc">This action cannot be undone.</p>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline-secondary" id="confirmModalCancel">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmModalOk">Yes, proceed</button>
            </div>
        </div>
    </div>

    {{-- CONFLICT MODAL --}}
    <div class="conflict-modal-overlay" id="conflictModal">
        <div class="conflict-modal-box">
            <div class="conflict-modal-header">
                <div class="icon-wrap"><i class="fas fa-triangle-exclamation"></i></div>
                <div class="title-wrap">
                    <h5>Item Already Filled in Another Cash Advance</h5>
                    <p>This item has an existing CA amount in a different Cash Advance record.</p>
                </div>
            </div>
            <div class="conflict-modal-body">
                <div class="conflict-detail-card">
                    <div class="label">Existing Cash Advance</div>
                    <div class="kasbon-no" id="conflictKasbonNo">—</div>
                    <div class="amount" id="conflictAmount">—</div>
                </div>
                <div class="conflict-warning-text">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>
                        If you proceed, the CA amount in Cash Advance
                        <strong id="conflictKasbonNoInline">—</strong>
                        will be <strong>removed and replaced</strong> with the new amount you entered.
                    </span>
                </div>
            </div>
            <div class="conflict-modal-footer">
                <button type="button" class="btn btn-conflict-cancel" id="conflictModalCancel">
                    <i class="fas fa-times me-1"></i> Cancel
                </button>
                <button type="button" class="btn btn-conflict-proceed" id="conflictModalProceed">
                    <i class="fas fa-check me-1"></i> Yes, Replace It
                </button>
            </div>
        </div>
    </div>

    <div class="container-fluid kasbonTramperEditPage">
        <div class="row">
            <div class="col-lg-12">

                {{-- PAGE HEADER --}}
                <div class="card shadow mb-4">
                    <div class="card-header text-black d-flex justify-content-between align-items-center"
                        style="background-color:#d1fae5">
                        <span class="fw-bold">
                            <i class="fas fa-edit me-2"></i>Edit Cash Advance Tramper
                        </span>
                        <a href="{{ route('kasbon-tramper.index') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> Back
                        </a>
                    </div>
                </div>

                <input type="hidden" id="current_kasbon_tramper_id" value="{{ $kasbonTramper->id }}">
                <input type="hidden" id="current_kasbon_tram_str" value="{{ $kasbonTramper->id_kasbon_tram }}">
                <input type="hidden" id="original_id_jo_tram" value="{{ $kasbonTramper->id_jo_tram }}">

                <form id="kasbonTramperForm">
                    @csrf

                    {{-- ===== HEADER CARD ===== --}}
                    <div class="card shadow mb-4">
                        <div class="card-header text-black" style="background-color:#d1fae5">
                            <h6 class="mb-0">
                                <i class="fas fa-money-bill-wave me-2"></i>Cash Advance Information
                            </h6>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">

                                {{-- CA No --}}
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

                                {{-- CA Date --}}
                                <div class="col-md-6">
                                    <label class="form-label required-field">Cash Advance Date</label>
                                    <input type="date" name="tgl_kasbon" id="tgl_kasbon" class="form-control"
                                        value="{{ $kasbonTramper->tgl_kasbon ? $kasbonTramper->tgl_kasbon->format('Y-m-d') : '' }}"
                                        required>
                                </div>

                                {{-- JO Tramper --}}
                                <div class="col-md-12">
                                    <label class="form-label required-field">JO Tramper</label>
                                    <select name="id_jo_tram" id="id_jo_tram" class="form-select select2-field" required>
                                        <option value="">-- Select JO Tramper --</option>
                                        @foreach ($joTrampers as $jo)
                                            <option value="{{ $jo->id_jo_tram }}" data-no="{{ $jo->no_jo_tram }}"
                                                data-title="{{ $jo->title }}"
                                                data-tgl="{{ optional($jo->tgl_jo_tram)->format('Y-m-d') ?? '' }}"
                                                data-vessel="{{ $jo->vessel->vessel_name ?? '—' }}"
                                                data-port="{{ $jo->port->name_port ?? '—' }}"
                                                data-start="{{ optional($jo->date_start)->format('Y-m-d') ?? '' }}"
                                                data-end="{{ optional($jo->date_end)->format('Y-m-d') ?? '' }}"
                                                data-customer="{{ $jo->customer->customer ?? '—' }}"
                                                data-note="{{ $jo->note ?? '' }}"
                                                {{ $kasbonTramper->id_jo_tram == $jo->id_jo_tram ? 'selected' : '' }}>
                                                {{ $jo->no_jo_tram }} — {{ $jo->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted mt-1 d-block">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Changing the JO Tramper will reload the page to refresh the items list.
                                    </small>
                                </div>

                                {{-- JO Tramper Summary Card --}}
                                <div class="col-md-12" id="joSummaryWrapper" style="display:none;">
                                    <div class="jo-summary-card">
                                        <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                                            <div class="d-flex align-items-center gap-3" style="flex:1; min-width:0;">
                                                <div
                                                    style="width:48px; height:48px; border-radius:10px; background:#d1fae5;
                                                    display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                                                    <i class="fas fa-ship" style="color:#059669; font-size:1.2rem;"></i>
                                                </div>
                                                <div style="min-width:0;">
                                                    <div id="joSummaryNo"
                                                        style="font-weight:700; font-size:1.05rem; color:#2c3e50; letter-spacing:.4px;">
                                                    </div>
                                                    <div id="joSummaryTitle"
                                                        style="font-size:.875rem; color:#6b7280; margin-top:3px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                                    </div>
                                                </div>
                                            </div>
                                            <button type="button" id="btnJoDetail"
                                                style="background:#2c3e50; color:#fff; border:none; border-radius:8px;
                                                    padding:8px 18px; font-size:.82rem; font-weight:600;
                                                    display:flex; align-items:center; gap:6px; cursor:pointer;
                                                    white-space:nowrap; flex-shrink:0;"
                                                onmouseover="this.style.background='#1a252f'"
                                                onmouseout="this.style.background='#2c3e50'">
                                                <i class="fas fa-list-ul"></i> View Items
                                            </button>
                                        </div>
                                        <div style="border-top:1px solid #d1fae5; margin:14px 0;"></div>
                                        <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:14px 24px;">
                                            <div>
                                                <div class="jo-meta-label">JO No.</div>
                                                <div class="jo-meta-value" id="joSummaryNo2"
                                                    style="font-family:monospace; font-size:.82rem;"></div>
                                            </div>
                                            <div>
                                                <div class="jo-meta-label">JO Date</div>
                                                <div class="jo-meta-value" id="joSummaryDate"></div>
                                            </div>
                                            <div>
                                                <div class="jo-meta-label">Total Items</div>
                                                <div class="jo-meta-value" id="joSummaryItemCount">
                                                    <i class="fas fa-circle-notch fa-spin"
                                                        style="color:#10b981; font-size:.8rem;"></i>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="jo-meta-label">Vessel</div>
                                                <div class="jo-meta-value" id="joSummaryVessel"></div>
                                            </div>
                                            <div>
                                                <div class="jo-meta-label">Port</div>
                                                <div class="jo-meta-value" id="joSummaryPort"></div>
                                            </div>
                                            <div>
                                                <div class="jo-meta-label">TA — TD</div>
                                                <div class="jo-meta-value" id="joSummaryDateRange"></div>
                                            </div>
                                            <div>
                                                <div class="jo-meta-label">Customer</div>
                                                <div class="jo-meta-value" id="joSummaryCustomer"></div>
                                            </div>
                                            <div>
                                                <div class="jo-meta-label">Note</div>
                                                <div class="jo-meta-value" id="joSummaryNote"
                                                    style="font-size:.82rem; line-height:1.4; white-space:pre-wrap;">—
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Department --}}
                                <div class="col-md-6">
                                    <label class="form-label required-field">Department</label>
                                    <select name="id_md_dep" id="id_md_dep" class="form-select select2-field" required>
                                        <option value="">-- Select Department --</option>
                                        @foreach ($departemens as $dep)
                                            <option value="{{ $dep->id_md_dep }}"
                                                {{ $kasbonTramper->id_md_dep == $dep->id_md_dep ? 'selected' : '' }}>
                                                {{ $dep->nama_dep }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Branch --}}
                                <div class="col-md-6">
                                    <label class="form-label required-field">Branch</label>
                                    <select name="id_md_cabang" id="id_md_cabang" class="form-select select2-field"
                                        required>
                                        <option value="">-- Select Branch --</option>
                                        @foreach ($cabangs as $cabang)
                                            <option value="{{ $cabang->id_md_branch }}"
                                                {{ $kasbonTramper->id_md_cabang == $cabang->id_md_branch ? 'selected' : '' }}>
                                                {{ $cabang->nama_branch }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Area --}}
                                <div class="col-md-6">
                                    <label class="form-label">Area</label>
                                    <select name="id_md_area" id="id_md_area" class="form-select select2-field">
                                        <option value="">-- Select Area --</option>
                                        @foreach ($areas as $area)
                                            <option value="{{ $area->id_md_area }}"
                                                {{ $kasbonTramper->id_md_area == $area->id_md_area ? 'selected' : '' }}>
                                                {{ $area->area }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Release To --}}
                                <div class="col-md-6">
                                    <label class="form-label required-field">Release To</label>
                                    <select name="id_md_release" id="id_md_release" class="form-select select2-field"
                                        required>
                                        <option value="">-- Select Release To --</option>
                                        @foreach ($releases as $rel)
                                            <option value="{{ $rel->id_md_release }}"
                                                {{ $kasbonTramper->id_md_release == $rel->id_md_release ? 'selected' : '' }}>
                                                {{ $rel->nama_release ?? $rel->id_md_release }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Release Date --}}
                                <div class="col-md-6">
                                    <label class="form-label">Release Date</label>
                                    <input type="date" name="tgl_release" id="tgl_release" class="form-control"
                                        value="{{ $kasbonTramper->tgl_release ? $kasbonTramper->tgl_release->format('Y-m-d') : '' }}">
                                </div>

                                {{-- Priority --}}
                                <div class="col-md-6">
                                    <label class="form-label required-field">Priority</label>
                                    <select name="priority" id="priority" class="form-select" required>
                                        <option value="normal"
                                            {{ $kasbonTramper->priority == 'normal' ? 'selected' : '' }}>Normal</option>
                                        <option value="high" {{ $kasbonTramper->priority == 'high' ? 'selected' : '' }}>
                                            High</option>
                                    </select>
                                </div>

                                {{-- Due Date --}}
                                <div class="col-md-6">
                                    <label class="form-label">Due Date & Time</label>
                                    <input type="datetime-local" name="due_date" id="due_date" class="form-control"
                                        value="{{ $kasbonTramper->due_date ? $kasbonTramper->due_date->format('Y-m-d\TH:i') : '' }}">
                                </div>

                                {{-- CA Release Status --}}
                                <div class="col-md-12" id="caReleaseStatusWrapper">
                                    <label class="form-label">CA Release Status</label>
                                    <select name="ca_release_status" id="ca_release_status" class="form-select">
                                        <option value="" {{ !$kasbonTramper->ca_release_status ? 'selected' : '' }}>
                                            -- No Status (Pending) --</option>
                                        <option value="pending"
                                            {{ $kasbonTramper->ca_release_status == 'pending' ? 'selected' : '' }}>Pending
                                        </option>
                                        <option value="release"
                                            {{ $kasbonTramper->ca_release_status == 'release' ? 'selected' : '' }}>Release
                                        </option>
                                    </select>
                                </div>

                                {{-- CA Release Date --}}
                                <div class="col-md-6" id="caReleaseDateWrapper" style="display:none;">
                                    <label class="form-label">CA Release Date</label>
                                    <input type="date" name="ca_release_date" id="ca_release_date"
                                        class="form-control"
                                        value="{{ $kasbonTramper->ca_release_date ? $kasbonTramper->ca_release_date->format('Y-m-d') : '' }}">
                                </div>

                                {{-- Note --}}
                                <div class="col-md-12">
                                    <label class="form-label">Note</label>
                                    <textarea name="note" id="note" class="form-control" rows="3">{{ $kasbonTramper->note }}</textarea>
                                </div>

                            </div>

                            <div class="d-flex justify-content-end mt-4">
                                <button type="button" class="btn btn-success px-4" id="btnSaveHeader">
                                    <i class="fas fa-save me-1"></i> Update Header
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- ===== ITEMS CARD ===== --}}
                    <div class="card shadow mb-4" id="itemsCard">
                        <div class="card-header text-black d-flex justify-content-between align-items-center"
                            style="background-color:#d1fae5">
                            <h6 class="mb-0">
                                <i class="fas fa-list me-2"></i>
                                Cash Advance Items
                                <span class="items-count-badge" id="itemsCountBadge">0</span>
                            </h6>
                            <button type="button" class="btn btn-sm btn-danger" id="btnResetAllItems"
                                style="border-radius:8px;">
                                <i class="fas fa-trash-alt me-1"></i> Reset All CA Amounts
                            </button>
                        </div>
                        <div class="d-flex align-items-center gap-2 px-4 py-2"
                            style="background:#eff6ff; border-bottom:1px solid #bfdbfe;">
                            <i class="fas fa-bolt" style="color:#2563eb; font-size:.8rem; flex-shrink:0;"></i>
                            <span style="font-size:.8rem; color:#1e40af;">
                                <strong>Auto-saved.</strong>
                                Items and amounts are saved instantly — once they appear in the table, they're already recorded.
                            </span>
                        </div>
                        <div class="card-body p-4">

                            {{-- INPUT CARD --}}
                            <div class="input-item-card" id="inputItemCard">
                                <div class="card-title-bar">
                                    <i class="fas fa-pen-to-square"></i>
                                    <span>Input CA Amount</span>
                                </div>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-12">
                                        <div class="info-field">
                                            <div class="info-label">Category</div>
                                            <div class="info-value" id="infoInvoiceCtg">—</div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="info-field">
                                            <div class="info-label">Item</div>
                                            <div class="info-value" id="infoInvoiceTyp">—</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-field">
                                            <div class="info-label">Selling Price (IDR)</div>
                                            <div class="info-value" id="infoHargaJual">—</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-field">
                                            <div class="info-label">HPP (IDR)</div>
                                            <div class="info-value" id="infoHpp">—</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-field">
                                            <div class="info-label">Paid in Other CAs (IDR)</div>
                                            <div class="info-value" id="infoPaidOther" style="color:#d97706;">—</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-field">
                                            <div class="info-label">Max Allowed for This CA (IDR)</div>
                                            <div class="info-value" id="infoMaxAllowed" style="color:#059669;">—</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-field">
                                            <div class="info-label">Already in This CA (IDR)</div>
                                            <div class="info-value" id="infoCurrentKasbon">—</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label fw-bold" style="color:#1e40af; font-size:0.875rem;">
                                            CA Amount (IDR) <span style="color:#dc3545;">*</span>
                                        </label>
                                        <div class="currency-group">
                                            <span class="currency-label">IDR</span>
                                            <input type="text" id="inputNilaiKasbon"
                                                class="form-control currency-input" placeholder="0,00"
                                                autocomplete="off">
                                        </div>
                                        <div id="caValidationHint" class="validate-hint hint-info"></div>
                                    </div>
                                    <div class="col-12 d-flex justify-content-end gap-2 mt-1">
                                        <button type="button" class="btn btn-cancel-item-input" id="btnCancelItemInput">
                                            <i class="fas fa-times me-1"></i> Cancel
                                        </button>
                                        <button type="button" class="btn btn-save-item-input" id="btnSaveItemInput">
                                            <i class="fas fa-save me-1"></i> Save CA Amount
                                        </button>
                                    </div>
                                </div>

                                {{-- Hidden fields --}}
                                <input type="hidden" id="activeJoContItemId" value="">
                                <input type="hidden" id="activeRowIndex" value="">
                                <input type="hidden" id="activeHppValue" value="0">
                                <input type="hidden" id="activeMaxAllowed" value="0">
                                <input type="hidden" id="activeItemType" value="item">
                                <input type="hidden" id="activeJoTramPajakId" value="">
                            </div>

                            {{-- TABLE --}}
                            <div class="table-responsive">
                                <table class="table table-kasbon table-bordered mb-0">
                                    <thead>
                                        <tr>
                                            <th style="width:4%;">No</th>
                                            <th style="width:13%;">Category</th>
                                            <th class="text-start" style="min-width:200px;">Item</th>
                                            <th style="width:15%;">Selling Price (IDR)</th>
                                            <th style="width:15%;">HPP (IDR)</th>
                                            <th style="width:15%;">CA Amount (IDR)</th>
                                            <th style="width:10%;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="kasbonItemsBody">
                                        <tr id="loadingRow">
                                            <td colspan="7" class="text-center py-4 text-muted">
                                                <i class="fas fa-circle-notch fa-spin me-2"></i> Loading data...
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="3" class="text-center pe-3"><strong>GRAND TOTAL</strong></td>
                                            <td>
                                                <div class="footer-currency-wrap">
                                                    <span class="footer-currency-label">IDR</span>
                                                    <span class="footer-value" id="footerTotalHargaJual">0,00</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="footer-currency-wrap">
                                                    <span class="footer-currency-label">IDR</span>
                                                    <span class="footer-value" id="footerTotalHPP">0,00</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="footer-currency-wrap">
                                                    <span class="footer-currency-label">IDR</span>
                                                    <span class="footer-value" id="footerTotalCA">0,00</span>
                                                </div>
                                            </td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                        </div>
                    </div>

                </form>

                <div class="final-save-section">
                    <div class="d-flex justify-content-between align-items-center">
                        <div></div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('kasbon-tramper.export-pdf', $kasbonTramper->id) }}" target="_blank"
                                class="btn"
                                style="padding:13px 35px; border-radius:10px; font-weight:700; font-size:1rem;
                                       border-color:red; background-color:rgb(255,237,237); color:red">
                                <i class="fas fa-file-pdf me-2"></i> Generate CA
                            </a>
                            <a href="{{ route('kasbon-tramper.index') }}" class="btn btn-final-back">
                                <i class="fas fa-arrow-left me-1"></i> Back
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- JO ITEMS MODAL --}}
    <div class="modal fade" id="joItemsModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content" style="border-radius:12px; border:none; box-shadow:0 20px 60px rgba(0,0,0,.15);">
                <div class="modal-header"
                    style="background:#d1fae5; border-radius:12px 12px 0 0; border-bottom:none; padding:1.25rem 1.5rem;">
                    <div>
                        <h5 class="modal-title fw-bold mb-0" style="color:#2c3e50;">
                            <i class="fas fa-list-ul me-2" style="color:#059669;"></i>JO Tramper Items
                        </h5>
                        <small id="joItemsModalSubtitle"
                            style="color:#6b7280; font-size:.8rem; display:block; margin-top:2px;"></small>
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
                            <div class="lpj-origin-note mt-2" id="lpjOriginNoteKasbon" style="display:none;">
                                <i class="fas fa-info-circle" style="color:#3b82f6; flex-shrink:0;"></i>
                                <span>Rows highlighted in <strong>blue</strong> are items that were added from an LPJ
                                    page.</span>
                            </div>
                        </div>
                    </div>
                    <div id="joItemsModalEmpty"
                        style="display:none; text-align:center; padding:40px 20px; color:#6c757d;">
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

    {{-- CONFLICT MODAL --}}
    <div class="conflict-modal-overlay" id="conflictModal">
        <div class="conflict-modal-box">
            <div class="conflict-modal-header">
                <div class="icon-wrap"><i class="fas fa-triangle-exclamation"></i></div>
                <div class="title-wrap">
                    <h5>Item Already Filled in Another Cash Advance</h5>
                    <p>This item has an existing CA amount in a different Cash Advance record.</p>
                </div>
            </div>
            <div class="conflict-modal-body">
                <div class="conflict-detail-card">
                    <div class="label">Existing Cash Advance</div>
                    <div class="kasbon-no" id="conflictKasbonNo">—</div>
                    <div class="amount" id="conflictAmount">—</div>
                </div>
                <div class="conflict-warning-text">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>
                        If you proceed, the CA amount in Cash Advance
                        <strong id="conflictKasbonNoInline">—</strong>
                        will be <strong>removed and replaced</strong> with the new amount you entered.
                    </span>
                </div>
            </div>
            <div class="conflict-modal-footer">
                <button type="button" class="btn btn-conflict-cancel" id="conflictModalCancel">
                    <i class="fas fa-times me-1"></i> Cancel
                </button>
                <button type="button" class="btn btn-conflict-proceed" id="conflictModalProceed">
                    <i class="fas fa-check me-1"></i> Yes, Replace It
                </button>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css">
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        // ══════════════════════════════════════════════════════════
        // CONSTANTS
        // ══════════════════════════════════════════════════════════
        const currentKasbonTramperId = {{ $kasbonTramper->id }};
        const currentKasbonTramStr = '{{ $kasbonTramper->id_kasbon_tram }}';
        const originalIdJoTram = '{{ $kasbonTramper->id_jo_tram }}';
        const bulkSaveUrl = '{{ route('kasbon-tramper.items.bulk-save', $kasbonTramper->id) }}';
        const clearConflictUrl = '{{ route('kasbon-tramper.item.clear-conflict') }}';
        const checkConflictUrl = '{{ route('kasbon-tramper.item.check-conflict') }}';
        const updateHeaderUrl = '/kasbon-tramper/header/update/{{ $kasbonTramper->id }}';
        const csrfToken = $('meta[name="csrf-token"]').attr('content');

        let mergedItems = @json($mergedItemsJs);
        let confirmCallback = null;
        let conflictProceedCb = null;
        let joItemsCache = [];

        function showConflictModal(kasbonNo, nilaiKasbon, onProceed) {
            $('#conflictKasbonNo').text(kasbonNo);
            $('#conflictKasbonNoInline').text(kasbonNo);
            $('#conflictAmount').text('Current CA Amount: IDR ' + formatNumber(nilaiKasbon));
            conflictProceedCb = onProceed;
            $('#conflictModal').addClass('show');
        }
        $('#conflictModal').on('click', function(e) {
            if (e.target === this) closeConflictModal(false);
        });
        $('#conflictModalCancel').on('click', function() {
            closeConflictModal(false);
        });
        $('#conflictModalProceed').on('click', function() {
            closeConflictModal(true);
        });

        function closeConflictModal(proceed) {
            $('#conflictModal').removeClass('show');
            if (proceed && typeof conflictProceedCb === 'function') {
                conflictProceedCb();
            } else {
                $('#btnSaveItemInput').prop('disabled', false);
            }
            conflictProceedCb = null;
        }

        // ══════════════════════════════════════════════════════════
        // CONFIRM MODAL
        // ══════════════════════════════════════════════════════════
        function showConfirm({
            title,
            desc,
            okLabel = 'Yes, proceed',
            okClass = 'btn-danger',
            iconClass = 'danger'
        }, callback) {
            $('#confirmModalTitle').text(title);
            $('#confirmModalDesc').text(desc);
            $('#confirmModalOk').text(okLabel).removeClass().addClass(`btn ${okClass}`);
            $('#confirmModalIcon').removeClass('danger warning').addClass(iconClass);
            confirmCallback = callback;
            $('#confirmModal').addClass('show');
        }

        $('#confirmModalCancel, #confirmModal').on('click', function(e) {
            if (e.target === this) {
                $('#confirmModal').removeClass('show');
                confirmCallback = null;
            }
        });
        $('#confirmModalOk').on('click', function() {
            $('#confirmModal').removeClass('show');
            if (typeof confirmCallback === 'function') confirmCallback();
            confirmCallback = null;
        });

        // ══════════════════════════════════════════════════════════
        // CONFLICT MODAL
        // ══════════════════════════════════════════════════════════
        function showConflictModal(kasbonNo, nilaiKasbon, onProceed) {
            $('#conflictKasbonNo').text(kasbonNo);
            $('#conflictKasbonNoInline').text(kasbonNo);
            $('#conflictAmount').text('Current CA Amount: IDR ' + formatNumber(nilaiKasbon));
            conflictProceedCb = onProceed;
            $('#conflictModal').addClass('show');
        }

        $('#conflictModal').on('click', function(e) {
            if (e.target === this) closeConflictModal(false);
        });
        $('#conflictModalCancel').on('click', function() {
            closeConflictModal(false);
        });
        $('#conflictModalProceed').on('click', function() {
            closeConflictModal(true);
        });

        function closeConflictModal(proceed) {
            $('#conflictModal').removeClass('show');
            if (proceed && typeof conflictProceedCb === 'function') {
                conflictProceedCb();
            } else {
                $('#btnSaveItemInput').prop('disabled', false);
            }
            conflictProceedCb = null;
        }

        // ══════════════════════════════════════════════════════════
        // FLOATING ALERT
        // ══════════════════════════════════════════════════════════
        function showFloatingAlert(type, message) {
            const $alert = $('#floatingBadgeAlert'),
                $icon = $('#alertIcon');
            $alert.removeClass('alert-saving alert-success alert-error hiding');
            switch (type) {
                case 'saving':
                    $alert.addClass('alert-saving');
                    $icon.attr('class', 'fas fa-circle-notch fa-spin');
                    break;
                case 'success':
                    $alert.addClass('alert-success');
                    $icon.attr('class', 'fas fa-check-circle');
                    break;
                default:
                    $alert.addClass('alert-error');
                    $icon.attr('class', 'fas fa-exclamation-circle');
                    break;
            }
            $('#alertText').text(message);
            $alert.addClass('show');
            if (type !== 'saving') setTimeout(hideFloatingAlert, 3000);
        }

        function hideFloatingAlert() {
            $('#floatingBadgeAlert').addClass('hiding');
            setTimeout(() => $('#floatingBadgeAlert').removeClass('show hiding'), 400);
        }

        // ══════════════════════════════════════════════════════════
        // NUMBER UTILS
        // ══════════════════════════════════════════════════════════
        function formatRupiah(value) {
            let number = value.toString().replace(/[^\d,]/g, '').replace(/\./g, '');
            if (number === '') return '';
            let parts = number.split(','),
                intPart = parts[0],
                dec = parts.length > 1 ? parts[1] : '';
            if (dec.length > 2) dec = dec.substring(0, 2);
            intPart = intPart.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            return parts.length > 1 ? intPart + ',' + dec : intPart + ',00';
        }

        function parseRupiah(value) {
            if (!value && value !== 0) return 0;
            return parseFloat(value.toString().replace(/\./g, '').replace(',', '.')) || 0;
        }

        function formatNumber(amount) {
            return parseFloat(amount || 0).toLocaleString('id-ID', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function setupRupiahInput(input) {
            input.addEventListener('input', function() {
                let cursor = this.selectionStart,
                    before = this.value.substring(0, cursor);
                this.value = formatRupiah(this.value);
                if (!before.includes(',')) {
                    let digits = before.replace(/\D/g, '').length,
                        newPos = 0,
                        count = 0;
                    for (let i = 0; i < this.value.length; i++) {
                        if (/\d/.test(this.value[i])) {
                            count++;
                            if (count === digits) {
                                newPos = i + 1;
                                break;
                            }
                        }
                    }
                    this.setSelectionRange(newPos, newPos);
                } else {
                    let commaPos = this.value.indexOf(','),
                        decDigits = (before.split(',')[1] || '').length;
                    this.setSelectionRange(commaPos + 1 + Math.min(decDigits, 2), commaPos + 1 + Math.min(decDigits,
                        2));
                }
            });
            input.addEventListener('blur', function() {
                if (this.value) {
                    if (!this.value.includes(',')) {
                        this.value += ',00';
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

        // ══════════════════════════════════════════════════════════
        // VALIDATION
        // ══════════════════════════════════════════════════════════
        function setHint($el, $input, msg, type) {
            $el.text(msg).removeClass('hint-danger hint-ok hint-info').addClass(type ? 'hint-' + type : '');
            if ($input) {
                $input.removeClass('input-invalid input-valid');
                if (type === 'danger') $input.addClass('input-invalid');
                if (type === 'ok') $input.addClass('input-valid');
            }
        }

        function validateCaInput() {
            const ca = parseRupiah($('#inputNilaiKasbon').val());
            const maxAllowed = parseFloat($('#activeMaxAllowed').val() || '0');
            const $input = $('#inputNilaiKasbon');
            const $hint = $('#caValidationHint');

            if (ca <= 0) {
                $input.removeClass('input-invalid input-valid');
                setHint($hint, null, '', '');
                return;
            }
            if (maxAllowed <= 0) {
                setHint($hint, $input,
                    `⚠ HPP for this item is fully covered by other Cash Advances. Cannot add more.`, 'danger');
                return;
            }
            if (ca > maxAllowed) {
                setHint($hint, $input,
                    `⚠ Exceeds remaining budget. Max allowed for this CA: IDR ${formatNumber(maxAllowed)}.`, 'danger');
            } else {
                const remaining = maxAllowed - ca;
                if (remaining > 0) {
                    setHint($hint, $input,
                        `✓ Remaining budget after this CA: IDR ${formatNumber(remaining)}`, 'ok');
                } else {
                    setHint($hint, $input, '✓ Fully covers the remaining budget.', 'ok');
                }
            }
        }

        function resetCaValidation() {
            $('#inputNilaiKasbon').removeClass('input-invalid input-valid');
            setHint($('#caValidationHint'), null, '', '');
        }

        // ══════════════════════════════════════════════════════════
        // GROUP BY CATEGORY
        // ══════════════════════════════════════════════════════════
        function groupByCategory(items) {
            const groups = {},
                order = [];
            items.forEach(function(item) {
                const cat = item.invoice_ctg || 'Uncategorized';
                if (!groups[cat]) {
                    groups[cat] = [];
                    order.push(cat);
                }
                groups[cat].push(item);
            });
            return {
                groups,
                order
            };
        }

        // ══════════════════════════════════════════════════════════
        // RENDER TABLE
        // ══════════════════════════════════════════════════════════
        function renderTable() {
            const $tbody = $('#kasbonItemsBody');
            $tbody.empty();
            $('#itemsCountBadge').text(mergedItems.length);

            if (!mergedItems.length) {
                $tbody.html(`
            <tr class="no-items-row">
                <td colspan="7">
                    <i class="fas fa-inbox fa-3x d-block mb-3 text-muted opacity-50"></i>
                    <p class="mb-1 fw-bold">No items found for this JO Tramper</p>
                    <small>Make sure the selected JO Tramper has items</small>
                </td>
            </tr>`);
                $('#lpjOriginNoteKasbon').hide(); // ← TAMBAH
                updateFooter();
                return;
            }

            const {
                groups,
                order
            } = groupByCategory(mergedItems);
            let rowNo = 1,
                hasOriginItems = false; // ← TAMBAH hasOriginItems

            order.forEach(function(category) {
                const items = groups[category],
                    rowspan = items.length;
                items.forEach(function(item, catIndex) {
                    const globalIndex = mergedItems.indexOf(item);
                    const hasFilled  = item.has_kasbon && item.nilai_kasbon > 0;
                    const isFromLpj  = !!item.origin_lpj_tram;
                    const isTaxRow   = item.item_type === 'tax';
                    if (isFromLpj) hasOriginItems = true;

                    const lpjBadge = isFromLpj ?
                        `<span class="badge ms-1" style="background:#3b82f6; font-size:.65rem;">From LPJ</span>` : '';

                    const clearBtn = `
                <button type="button" class="btn btn-danger btn-sm btn-clear-row"
                    onclick="clearItem(${globalIndex})"
                    ${!hasFilled ? 'disabled title="No CA amount to clear"' : 'title="Clear CA amount"'}>
                    <i class="fas fa-trash"></i>
                </button>`;

                    const catClass    = isTaxRow ? 'category-cell category-cell-tax' : 'category-cell';
                    const rowStyle    = isTaxRow ? ' style="background:#fefce8;"' : '';
                    const rowClass    = isFromLpj ? 'item-row row-from-lpj' : 'item-row';
                    const categoryCell = catIndex === 0 ?
                        `<td class="${catClass}" rowspan="${rowspan}">${category}</td>` : '';

                    $tbody.append(`
                <tr class="${rowClass}" id="row_${globalIndex}"${rowStyle}
                    data-index="${globalIndex}"
                    data-jo-item="${item.id_jo_tram_item || ''}"
                    data-category="${category}">
                    <td class="cell-center fw-bold text-muted">${rowNo++}</td>
                    ${categoryCell}
                    <td class="text-start">
                        <span class="fw-semibold" style="color:#2c3e50;">${item.invoice_typ}</span>
                        ${lpjBadge}
                    </td>
                    <td class="cell-readonly"><div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">${formatNumber(item.hargajual_idr)}</span></div></td>
                    <td class="cell-readonly"><div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell">${formatNumber(item.hpp_ops)}</span></div></td>
                    <td class="nilai-kasbon-cell"><div class="currency-group-cell"><span class="currency-label-cell">IDR</span><span class="value-cell nilai-kasbon-val">${formatNumber(item.nilai_kasbon)}</span></div></td>
                    <td class="cell-center">
                        <div class="d-flex gap-1 justify-content-center">
                            <button type="button" class="btn btn-primary btn-sm btn-edit-row"
                                onclick="openEditItem(${globalIndex})" title="Edit CA amount">
                                <i class="fas fa-edit"></i>
                            </button>
                            ${clearBtn}
                        </div>
                    </td>
                </tr>`);
                });
            });

            $('#lpjOriginNoteKasbon').toggle(hasOriginItems); // ← TAMBAH
            updateFooter();
        }

        function refreshRowAfterSave(globalIndex, nilaiKasbon, saved) {
            const $row = $(`#row_${globalIndex}`);
            $row.find('.nilai-kasbon-val').text(formatNumber(nilaiKasbon));
            $row.find('.btn-clear-row')
                .prop('disabled', !saved)
                .attr('title', saved ? 'Clear CA amount' : 'No CA amount to clear');
        }

        // ══════════════════════════════════════════════════════════
        // OPEN EDIT ITEM
        // ══════════════════════════════════════════════════════════
        function openEditItem(index) {
            const item = mergedItems[index];
            $('#infoInvoiceTyp').text(item.invoice_typ);
            $('#infoInvoiceCtg').text(item.invoice_ctg);
            $('#infoHargaJual').text(formatNumber(item.hargajual_idr));
            $('#infoHpp').text(formatNumber(item.hpp_ops));
            $('#infoPaidOther').text(formatNumber(item.total_paid_other_kasbons || 0));
            $('#infoMaxAllowed').text(formatNumber(item.max_allowed || 0));
            $('#infoCurrentKasbon').text(formatNumber(item.has_kasbon ? (item.nilai_kasbon || 0) : 0));

            $('#activeHppValue').val(item.hpp_ops || 0);
            $('#activeMaxAllowed').val(item.max_allowed || 0);
            $('#activeJoContItemId').val(item.id_jo_tram_item || '');
            $('#activeItemType').val(item.item_type || 'item');
            $('#activeJoTramPajakId').val(item.id_jo_tram_pajak || '');
            $('#activeRowIndex').val(index);

            if (item.has_kasbon && item.nilai_kasbon > 0) {
                $('#inputNilaiKasbon').val(formatRupiah(item.nilai_kasbon.toFixed(2).replace('.', ',')));
            } else {
                $('#inputNilaiKasbon').val('');
            }

            resetCaValidation();
            validateCaInput();
            $('.item-row').removeClass('tr-active');
            $(`#row_${index}`).addClass('tr-active');
            $('#inputItemCard').addClass('active');
            $('html, body').animate({
                scrollTop: $('#inputItemCard').offset().top - 120
            }, 400);
            setTimeout(() => $('#inputNilaiKasbon').focus(), 450);
        }

        $('#btnCancelItemInput').on('click', closeInputCard);

        function closeInputCard() {
            $('#inputItemCard').removeClass('active');
            $('#inputNilaiKasbon').val('');
            $('#activeJoContItemId').val('');
            $('#activeRowIndex').val('');
            $('#activeHppValue').val('0');
            resetCaValidation();
            $('.item-row').removeClass('tr-active');
            updateFooter(); // ← reset ke nilai aktual setelah cancel
        }

        // ══════════════════════════════════════════════════════════
        // SAVE ITEM — CORE
        // ══════════════════════════════════════════════════════════
        function doSaveItem(joTramItemId, rowIndex, nilaiKasbon) {
            const itemType    = $('#activeItemType').val() || 'item';
            const pajakId     = $('#activeJoTramPajakId').val() || null;
            const itemPayload = {
                id_jo_tram_item: joTramItemId || null,
                item_type:       itemType,
                nilai_kasbon:    nilaiKasbon,
            };
            if (itemType === 'tax' && pajakId) itemPayload.id_jo_tram_pajak = pajakId;

            $.ajax({
                url: bulkSaveUrl,
                method: 'POST',
                contentType: 'application/json',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                data: JSON.stringify({
                    items: [itemPayload],
                    _token: csrfToken
                }),
                success: function(response) {
                    $('#btnSaveItemInput').prop('disabled', false);
                    if (response.success) {
                        showFloatingAlert('success', 'CA Amount saved successfully!');
                        mergedItems[rowIndex].nilai_kasbon = nilaiKasbon;
                        mergedItems[rowIndex].has_kasbon = true;
                        refreshRowAfterSave(rowIndex, nilaiKasbon, true);
                        updateFooter();
                        closeInputCard();
                    } else {
                        showFloatingAlert('error', response.message || 'Failed to save');
                    }
                },
                error: function(xhr) {
                    $('#btnSaveItemInput').prop('disabled', false);
                    showFloatingAlert('error', xhr.responseJSON?.message || 'Failed to save item');
                }
            });
        }

        function executeSaveItem(joTramItemId, rowIndex, nilaiKasbon, hasConflict) {
            showFloatingAlert('saving', hasConflict ? 'Removing previous CA amount...' : 'Saving...');
            if (hasConflict) {
                $.ajax({
                    url: clearConflictUrl,
                    method: 'POST',
                    data: {
                        id_jo_tram_item: joTramItemId,
                        id_kasbon_tram: currentKasbonTramStr,
                        _token: csrfToken
                    },
                    success: function(res) {
                        if (res.success) {
                            showFloatingAlert('saving', 'Saving new CA amount...');
                            doSaveItem(joTramItemId, rowIndex, nilaiKasbon);
                        } else {
                            $('#btnSaveItemInput').prop('disabled', false);
                            showFloatingAlert('error', 'Failed to clear previous CA: ' + (res.message || ''));
                        }
                    },
                    error: function() {
                        showFloatingAlert('saving', 'Saving...');
                        doSaveItem(joTramItemId, rowIndex, nilaiKasbon);
                    }
                });
            } else {
                doSaveItem(joTramItemId, rowIndex, nilaiKasbon);
            }
        }

        // ══════════════════════════════════════════════════════════
        // SAVE ITEM — MAIN
        // ══════════════════════════════════════════════════════════
        function saveItemInput() {
            const itemType     = $('#activeItemType').val() || 'item';
            const joTramItemId = $('#activeJoContItemId').val();
            const pajakId      = $('#activeJoTramPajakId').val();
            const rowIndex     = parseInt($('#activeRowIndex').val());
            const nilaiKasbon  = parseRupiah($('#inputNilaiKasbon').val());
            const hpp          = parseFloat($('#activeHppValue').val() || '0');

            // Validate identifier based on item type
            if (itemType !== 'tax' && !joTramItemId) {
                showFloatingAlert('error', 'No item selected');
                return;
            }
            if (itemType === 'tax' && !pajakId) {
                showFloatingAlert('error', 'No tax item selected');
                return;
            }
            if (nilaiKasbon <= 0) {
                showFloatingAlert('error', 'Please enter a CA Amount');
                return;
            }
            const maxAllowed = parseFloat($('#activeMaxAllowed').val() || '0');
            if (nilaiKasbon > maxAllowed) {
                showFloatingAlert('error',
                    `CA Amount exceeds remaining budget. Max: IDR ${formatNumber(maxAllowed)}`);
                return;
            }

            $('#btnSaveItemInput').prop('disabled', true);

            // Tax rows: skip conflict check, save directly
            if (itemType === 'tax') {
                showFloatingAlert('saving', 'Saving...');
                doSaveItem(null, rowIndex, nilaiKasbon);
                return;
            }

            $.ajax({
                url: checkConflictUrl,
                method: 'GET',
                data: {
                    id_jo_tram_item: joTramItemId,
                    id_kasbon_tram: currentKasbonTramStr
                },
                success: function(res) {
                    if (res.success && res.has_conflict) {
                        showConflictModal(res.conflict.id_kasbon_tram, res.conflict.nilai_kasbon, function() {
                            executeSaveItem(joTramItemId, rowIndex, nilaiKasbon, true);
                        });
                    } else {
                        executeSaveItem(joTramItemId, rowIndex, nilaiKasbon, false);
                    }
                },
                error: function() {
                    executeSaveItem(joTramItemId, rowIndex, nilaiKasbon, false);
                }
            });
        }

        $('#btnSaveItemInput').on('click', saveItemInput);
        $('#inputNilaiKasbon').on('keydown', function(e) {
            if (e.key === 'Enter') saveItemInput();
        });
        $('#inputNilaiKasbon').on('input blur', validateCaInput);

        // ══════════════════════════════════════════════════════════
        // REALTIME FOOTER PREVIEW saat mengetik nilai kasbon
        // ══════════════════════════════════════════════════════════
        $('#inputNilaiKasbon').on('input', function() {
            const rowIndex = parseInt($('#activeRowIndex').val());
            if (isNaN(rowIndex) || rowIndex < 0) return;

            const newVal = parseRupiah($(this).val());
            const oldVal = parseFloat(mergedItems[rowIndex].nilai_kasbon) || 0;

            // Hitung preview total footer
            let totalHargaJual = 0,
                totalHPP = 0,
                totalCA = 0;
            mergedItems.forEach(function(item, idx) {
                totalHargaJual += parseFloat(item.hargajual_idr) || 0;
                totalHPP += parseFloat(item.hpp_ops) || 0;
                // Pakai nilai baru untuk baris yang sedang diedit
                totalCA += idx === rowIndex ? newVal : (parseFloat(item.nilai_kasbon) || 0);
            });

            $('#footerTotalHargaJual').text(formatNumber(totalHargaJual));
            $('#footerTotalHPP').text(formatNumber(totalHPP));
            $('#footerTotalCA').text(formatNumber(totalCA));
        });

        // ══════════════════════════════════════════════════════════
        // CLEAR SINGLE ITEM
        // ══════════════════════════════════════════════════════════
        // ══════════════════════════════════════════════════════════
        // BLOCKED CLEAR MODAL
        // ══════════════════════════════════════════════════════════
        function showBlockedClearModal(itemText) {
            $('#blockedClearModal').remove();

            const html = `
    <div class="modal fade" id="blockedClearModal" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius:12px;border:none;box-shadow:0 10px 40px rgba(0,0,0,0.15);">
                <div class="modal-header" style="background:linear-gradient(135deg,#f59e0b,#d97706);border-radius:12px 12px 0 0;border:none;">
                    <h5 class="modal-title text-white fw-bold">
                        <i class="fas fa-ban me-2"></i>Cannot Clear CA Amount
                    </h5>
                </div>
                <div class="modal-body p-4">
                    <p class="mb-2">The following item cannot be cleared:</p>
                    <div class="p-3 rounded mb-3" style="background:#fef3c7;border:1px solid #fcd34d;">
                        <strong style="color:#92400e;">${itemText}</strong>
                    </div>
                    <div class="alert alert-warning d-flex gap-2 align-items-start mb-3" style="border-radius:8px;">
                        <i class="fas fa-link mt-1" style="flex-shrink:0;"></i>
                        <div>
                            <strong>This item is still used in:</strong><br>
                            <strong>1</strong> LPJ item(s)
                        </div>
                    </div>
                    <div class="p-3 rounded" style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;font-size:.875rem;">
                        <i class="fas fa-info-circle me-2" style="color:#3b82f6;"></i>
                        To clear this CA amount, first remove its related LPJ amount,
                        then come back to clear it here.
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
            const modal = new bootstrap.Modal(document.getElementById('blockedClearModal'));
            modal.show();
            $('#blockedClearModal').on('hidden.bs.modal', function() {
                $(this).remove();
            });
        }

        // ══════════════════════════════════════════════════════════
        // CLEAR SINGLE ITEM
        // ══════════════════════════════════════════════════════════
        function clearItem(index) {
            const item = mergedItems[index];

            // ── Blokir jika dipakai di LPJ ──
            if (item.has_lpj_amount) {
                showBlockedClearModal(item.invoice_typ);
                return;
            }

            showConfirm({
                title: 'Clear CA Amount?',
                desc: `This will remove the CA amount for "${item.invoice_typ}".`,
                okLabel: 'Yes, clear it',
                okClass: 'btn-danger',
                iconClass: 'danger',
            }, function() {
                showFloatingAlert('saving', 'Clearing...');
                $.ajax({
                    url: bulkSaveUrl,
                    method: 'POST',
                    contentType: 'application/json',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    data: JSON.stringify({
                        items: [{
                            id_jo_tram_item: item.id_jo_tram_item,
                            nilai_kasbon: 0
                        }],
                        _token: csrfToken
                    }),
                    success: function(response) {
                        if (response.success) {
                            showFloatingAlert('success', 'CA Amount cleared!');
                            mergedItems[index].nilai_kasbon = 0;
                            mergedItems[index].has_kasbon = false;
                            mergedItems[index].has_lpj_amount = false;
                            refreshRowAfterSave(index, 0, false);
                            if (parseInt($('#activeRowIndex').val()) === index) closeInputCard();
                            updateFooter();
                        } else {
                            showBlockedClearModal(item.invoice_typ);
                        }
                    },
                    error: function(xhr) {
                        showBlockedClearModal(item.invoice_typ);
                    }
                });
            });
        }

        // ══════════════════════════════════════════════════════════
        // RESET ALL
        // ══════════════════════════════════════════════════════════
        $('#btnResetAllItems').on('click', function() {
            const filledCount = mergedItems.filter(i => i.has_kasbon && i.nilai_kasbon > 0).length;
            if (filledCount === 0) {
                showFloatingAlert('error', 'No CA amounts to reset');
                return;
            }
            showConfirm({
                title: 'Reset All CA Amounts?',
                desc: `This will clear the CA amount for all ${filledCount} filled item(s).`,
                okLabel: 'Yes, reset all',
                okClass: 'btn-danger',
                iconClass: 'danger',
            }, function() {
                showFloatingAlert('saving', 'Resetting all CA amounts...');
                const payload = mergedItems
                    .filter(i => i.has_kasbon && i.nilai_kasbon > 0)
                    .map(i => ({
                        id_jo_tram_item: i.id_jo_tram_item,
                        nilai_kasbon: 0
                    }));

                $.ajax({
                    url: bulkSaveUrl,
                    method: 'POST',
                    contentType: 'application/json',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    data: JSON.stringify({
                        items: payload,
                        _token: csrfToken
                    }),
                    success: function(response) {
                        if (response.success) {
                            showFloatingAlert('success', 'All CA amounts have been reset!');
                            mergedItems.forEach(function(item, idx) {
                                if (item.has_kasbon && item.nilai_kasbon > 0) {
                                    mergedItems[idx].nilai_kasbon = 0;
                                    mergedItems[idx].has_kasbon = false;
                                    refreshRowAfterSave(idx, 0, false);
                                }
                            });
                            closeInputCard();
                            updateFooter();
                        } else {
                            showFloatingAlert('error', response.message || 'Failed to reset');
                        }
                    },
                    error: function(xhr) {
                        showFloatingAlert('error', xhr.responseJSON?.message ||
                            'Failed to reset CA amounts');
                    }
                });
            });
        });

        // ══════════════════════════════════════════════════════════
        // UPDATE FOOTER
        // ══════════════════════════════════════════════════════════
        function updateFooter() {
            let totalHargaJual = 0,
                totalHPP = 0,
                totalCA = 0;
            mergedItems.forEach(function(item) {
                totalHargaJual += parseFloat(item.hargajual_idr) || 0;
                totalHPP += parseFloat(item.hpp_ops) || 0;
                totalCA += parseFloat(item.nilai_kasbon) || 0;
            });
            $('#footerTotalHargaJual').text(formatNumber(totalHargaJual));
            $('#footerTotalHPP').text(formatNumber(totalHPP));
            $('#footerTotalCA').text(formatNumber(totalCA));
        }

        // ══════════════════════════════════════════════════════════
        // JO ITEMS MODAL
        // ══════════════════════════════════════════════════════════
        function renderJoItemsModal(items) {
            $('#joItemsModalLoading').hide();
            if (!items || !items.length) { $('#joItemsModalEmpty').show(); return; }

            // Group by category, Tax always last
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
                const catItems  = groups[category];
                const rowspan   = catItems.length;
                const isTaxCat  = category === 'Tax';
                catItems.forEach(function(item, catIndex) {
                    const isTax  = item.item_type === 'tax';
                    const hpp    = parseFloat(item.hpp_ops || 0);
                    const sell   = parseFloat(item.hargajual_idr || 0);
                    const rowStyle    = isTax ? 'background:#fffbeb;' : '';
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

        // ══════════════════════════════════════════════════════════
        // UPDATE HEADER
        // ══════════════════════════════════════════════════════════
        $('#btnSaveHeader').on('click', function() {
            const idJoTram = $('#id_jo_tram').val();
            const idDep = $('#id_md_dep').val();
            const idCabang = $('#id_md_cabang').val();
            const idRelease = $('#id_md_release').val();
            const tglKasbon = $('#tgl_kasbon').val();

            if (!idJoTram || !idDep || !idCabang || !idRelease || !tglKasbon) {
                showFloatingAlert('error', 'Please fill in all required fields');
                return;
            }

            showFloatingAlert('saving', 'Updating header...');
            $('#btnSaveHeader').prop('disabled', true);

            $.ajax({
                url: updateHeaderUrl,
                method: 'POST',
                data: {
                    id_jo_tram: idJoTram,
                    id_md_dep: idDep,
                    id_md_cabang: idCabang,
                    id_md_area: $('#id_md_area').val(),
                    id_md_release: idRelease,
                    tgl_kasbon: tglKasbon,
                    tgl_release: $('#tgl_release').val(),
                    note: $('#note').val(),
                    priority: $('#priority').val(),
                    due_date: $('#due_date').val(),
                    ca_release_status: $('#ca_release_status').val(),
                    ca_release_date: $('#ca_release_date').val(),
                    _token: csrfToken,
                },
                success: function(response) {
                    $('#btnSaveHeader').prop('disabled', false);
                    if (response.success) {
                        showFloatingAlert('success', 'Header updated successfully!');
                        if (idJoTram !== originalIdJoTram) {
                            showFloatingAlert('saving', 'JO Tramper changed — reloading page...');
                            setTimeout(() => window.location.reload(), 1200);
                        }
                    } else {
                        showFloatingAlert('error', response.message || 'Failed to update header');
                    }
                },
                error: function(xhr) {
                    $('#btnSaveHeader').prop('disabled', false);
                    showFloatingAlert('error', xhr.responseJSON?.message || 'Failed to update header');
                }
            });
        });

        // ══════════════════════════════════════════════════════════
        // CA RELEASE STATUS TOGGLE
        // ══════════════════════════════════════════════════════════
        function handleReleaseStatusChange() {
            const status = $('#ca_release_status').val();
            if (status === 'release') {
                $('#caReleaseStatusWrapper').removeClass('col-md-12').addClass('col-md-6');
                $('#caReleaseDateWrapper').show();
            } else {
                $('#caReleaseStatusWrapper').removeClass('col-md-6').addClass('col-md-12');
                $('#caReleaseDateWrapper').hide();
                $('#ca_release_date').val('');
            }
        }

        // ══════════════════════════════════════════════════════════
        // INIT
        // ══════════════════════════════════════════════════════════
        $(document).ready(function() {

            $('.select2-field').select2({
                theme: 'bootstrap-5',
                width: '100%'
            });

            handleReleaseStatusChange();
            $('#ca_release_status').on('change', handleReleaseStatusChange);

            function populateJoSummary(idJoTram) {
                if (!idJoTram) return;
                const $opt = $('#id_jo_tram').find(`option[value="${idJoTram}"]`);
                const no = $opt.data('no') || idJoTram;
                const rawDate = $opt.data('tgl') || '';
                const rawStart = $opt.data('start') || '';
                const rawEnd = $opt.data('end') || '';

                const fmtDate = d => d ?
                    new Date(d).toLocaleDateString('id-ID', {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric'
                    }) :
                    '—';

                $('#joSummaryNo').text(no);
                $('#joSummaryNo2').text(no);
                $('#joSummaryTitle').text($opt.data('title') || '—');
                $('#joSummaryVessel').text($opt.data('vessel') || '—');
                $('#joSummaryCustomer').text($opt.data('customer') || '—');
                $('#joSummaryPort').text($opt.data('port') || '—');
                $('#joSummaryNote').text($opt.data('note') || '—');
                $('#joSummaryDate').text(fmtDate(rawDate));
                $('#joSummaryDateRange').text(
                    rawStart || rawEnd ? fmtDate(rawStart) + ' — ' + fmtDate(rawEnd) : '—'
                );
                $('#joSummaryItemCount').html(
                    '<i class="fas fa-circle-notch fa-spin" style="color:#10b981; font-size:.8rem;"></i>');
                $('#joSummaryWrapper').show();

                $.ajax({
                    url: '{{ route('kasbon-tramper.jo-items.get') }}',
                    method: 'GET',
                    data: {
                        id_jo_tram: idJoTram
                    },
                    success: function(r) {
                        const n = r.success ? r.data.length : 0;
                        $('#joSummaryItemCount').text(n + ' item' + (n !== 1 ? 's' : ''));
                        if (r.success) joItemsCache = r.data;
                    },
                    error: function() {
                        $('#joSummaryItemCount').text('—');
                    }
                });
            }

            populateJoSummary($('#id_jo_tram').val());

            $('#id_jo_tram').on('change', function() {
                const id = $(this).val();
                joItemsCache = [];
                if (!id) {
                    $('#joSummaryWrapper').hide();
                    return;
                }
                populateJoSummary(id);
            });

            $(document).on('click', '#btnJoDetail', function() {
                const id = $('#id_jo_tram').val();
                if (!id) return;
                const $opt = $('#id_jo_tram').find('option:selected');
                $('#joItemsModalSubtitle').text(($opt.data('no') || id) + ' — ' + ($opt.data('title') ||
                    ''));
                $('#joItemsModalLoading').show();
                $('#joItemsModalContent').hide();
                $('#joItemsModalEmpty').hide();
                $('#joItemsModal').modal('show');

                if (joItemsCache.length > 0) {
                    renderJoItemsModal(joItemsCache);
                } else {
                    $.ajax({
                        url: '{{ route('kasbon-tramper.jo-items.get') }}',
                        method: 'GET',
                        data: {
                            id_jo_tram: id
                        },
                        success: function(r) {
                            joItemsCache = r.success ? r.data : [];
                            renderJoItemsModal(joItemsCache);
                        },
                        error: function() {
                            renderJoItemsModal([]);
                        }
                    });
                }
            });

            setupRupiahInput(document.getElementById('inputNilaiKasbon'));
            renderTable();
        });
    </script>
@endpush
