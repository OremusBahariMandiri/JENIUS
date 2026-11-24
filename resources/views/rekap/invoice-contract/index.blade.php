@extends('layouts.app')
@section('title', 'Invoice List – Contract')


@section('content')
<div class="container-fluid invoiceContractPage">
    <div class="card shadow">
        <div class="card-header text-black d-flex justify-content-between align-items-center"
             style="background-color:#d1fae5">
            <span class="fw-bold">
                <i class="fas fa-file-invoice me-2"></i>
                Invoice List
                <span class="badge bg-success ms-1">Contract</span>
            </span>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-light btn-sm" id="filterButton">
                    <i class="fas fa-filter me-1"></i>Filter
                </button>
                <a href="{{ route('invoice-contract.create') }}" class="btn btn-success btn-sm">
                    <i class="fas fa-plus me-1"></i>Create Invoice
                </a>
            </div>
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle me-1"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-circle me-1"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table id="invoiceContractTable" class="table table-bordered table-striped table-hover align-middle small">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" width="3%">No.</th>
                            <th>Invoice No.</th>
                            <th>JO No.</th>
                            <th>JO Title</th>
                            <th>Customer</th>
                            <th class="text-center">Invoice Date</th>
                            <th class="text-center">Due Date</th>
                            <th class="text-end">Base Amount</th>
                            <th class="text-end">VAT</th>
                            <th class="text-end">Reimbursement</th>
                            <th class="text-end">Total Invoice</th>
                            <th class="text-end">Amount Received</th>
                            <th>Close Note</th>
                            <th>Reopen Note</th>
                            <th class="text-center" width="8%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $i => $row)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td>
                                <span class="fw-semibold text-success">{{ $row['no_invoice'] }}</span>
                                @if($row['status'] !== 'draft')
                                    <br><span class="badge bg-{{ $row['status'] === 'closed' ? 'secondary' : 'success' }} mt-1" style="font-size:.68rem">{{ ucfirst($row['status']) }}</span>
                                @else
                                    <br><span class="badge bg-warning text-dark mt-1" style="font-size:.68rem">Draft</span>
                                @endif
                            </td>
                            <td><span class="fw-semibold">{{ $row['no_jo'] ?? '-' }}</span></td>
                            <td>{{ $row['jo_title'] ?? '-' }}</td>
                            <td>{{ $row['customer'] }}</td>
                            <td class="text-center">
                                {{ $row['tgl_invoice'] ? \Carbon\Carbon::parse($row['tgl_invoice'])->format('d/m/Y') : '-' }}
                            </td>
                            <td class="text-center">
                                @if($row['due_date'])
                                    @php $dd = \Carbon\Carbon::parse($row['due_date']); @endphp
                                    <span class="{{ $dd->isPast() && $row['status'] !== 'closed' ? 'text-danger fw-semibold' : '' }}">
                                        {{ $dd->format('d/m/Y') }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if($row['dpp'] > 0)
                                    {{ number_format($row['dpp'], 0, ',', '.') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if($row['ppn'] > 0)
                                    {{ number_format($row['ppn'], 0, ',', '.') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if($row['reimbursement'] > 0)
                                    {{ number_format($row['reimbursement'], 0, ',', '.') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-end fw-semibold">
                                {{ number_format($row['total_invoice'], 0, ',', '.') }}
                            </td>
                            <td class="text-end">
                                @if($row['diterima'] > 0)
                                    <span class="text-success fw-semibold">{{ number_format($row['diterima'], 0, ',', '.') }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="small text-muted" style="max-width:120px;white-space:normal">{{ $row['close_note'] ?? '-' }}</td>
                            <td class="small text-muted" style="max-width:120px;white-space:normal">{{ $row['reopen_note'] ?? '-' }}</td>
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center">
                                    <a href="{{ route('invoice-contract.show', $row['id']) }}"
                                       class="btn btn-sm btn-outline-info" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('invoice-contract.edit', $row['id']) }}"
                                       class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                            onclick="confirmDelete({{ $row['id'] }}, '{{ $row['no_invoice'] }}')"
                                            title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="15" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>No invoices found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Filter Modal --}}
<div class="modal fade" id="filterModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="GET" action="{{ route('invoice-contract.index') }}">
                <div class="modal-header" style="background-color:#d1fae5">
                    <h5 class="modal-title fw-bold"><i class="fas fa-filter me-2"></i>Filter Invoices</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Invoice Number</label>
                        <input type="text" name="no_invoice" class="form-control"
                               value="{{ $currentFilters['no_invoice'] ?? '' }}" placeholder="Search invoice number...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Customer</label>
                        <select name="id_md_cust" class="form-select s2-cust">
                            <option value="">-- All Customers --</option>
                            @foreach($customers as $c)
                                <option value="{{ $c->id_md_cust }}"
                                    {{ ($currentFilters['id_md_cust'] ?? '') == $c->id_md_cust ? 'selected' : '' }}>
                                    {{ $c->customer }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="">-- All Statuses --</option>
                            <option value="draft"  {{ ($currentFilters['status'] ?? '') === 'draft'  ? 'selected' : '' }}>Draft</option>
                            <option value="sent"   {{ ($currentFilters['status'] ?? '') === 'sent'   ? 'selected' : '' }}>Sent</option>
                            <option value="closed" {{ ($currentFilters['status'] ?? '') === 'closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="{{ route('invoice-contract.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-1"></i>Reset
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-search me-1"></i>Apply Filter
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Delete Form --}}
<form id="deleteForm" method="POST" style="display:none">
    @csrf @method('DELETE')
</form>
@endsection



@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
<style>
#invoiceContractTable td {
    max-width: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
/* Kolom yang boleh wrap */
#invoiceContractTable td:nth-child(2),
#invoiceContractTable td:nth-child(5) {
    white-space: normal;
    word-break: break-word;
}
/* Kolom angka jangan wrap */
#invoiceContractTable td:nth-child(8),
#invoiceContractTable td:nth-child(9),
#invoiceContractTable td:nth-child(10),
#invoiceContractTable td:nth-child(11),
#invoiceContractTable td:nth-child(12) {
    white-space: nowrap;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    if ($.fn.DataTable.isDataTable('#invoiceContractTable')) {
        $('#invoiceContractTable').DataTable().destroy();
    }
    var table = $('#invoiceContractTable').DataTable({
        responsive: true,
        autoWidth: false,
        pageLength: 25,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'Semua']],
        order: [[1, 'asc']],
        columnDefs: [
            { orderable: false, targets: 0 },
            { orderable: false, targets: 14 },
            // responsivePriority: 1 = selalu tampil, makin besar makin duluan disembunyikan
            { responsivePriority: 1,  targets: 0  },  // No.
            { responsivePriority: 2,  targets: 14 },  // Actions
            { responsivePriority: 3,  targets: 1 },   // Invoice No.
            { responsivePriority: 4,  targets: 10 },  // Total Invoice
            { responsivePriority: 5,  targets: 4 },   // Customer
            { responsivePriority: 6,  targets: 2 },   // JO No.
            { responsivePriority: 7,  targets: 3 },   // JO Title
            { responsivePriority: 8,  targets: 11 },  // Diterima
            { responsivePriority: 9,  targets: 7 },   // DPP/Base
            { responsivePriority: 10, targets: 5 },   // Date
            { responsivePriority: 11, targets: 6 },   // Due Date
            { responsivePriority: 12, targets: 8 },   // PPN
            { responsivePriority: 13, targets: 9 },   // Reimbursement
            { responsivePriority: 14, targets: 12 },  // Close Note
            { responsivePriority: 15, targets: 13 },  // Reopen Note
            // Width constraints
            { width: '3%',  targets: 0  },
            { width: '10%', targets: 1  },
            { width: '9%',  targets: 2  },
            { width: '10%', targets: 3  },
            { width: '11%', targets: 4  },
            { width: '7%',  targets: 5  },
            { width: '7%',  targets: 6  },
            { width: '7%',  targets: 7  },
            { width: '5%',  targets: 8  },
            { width: '6%',  targets: 9  },
            { width: '8%',  targets: 10 },
            { width: '8%',  targets: 11 },
            { width: '5%',  targets: 12 },
            { width: '5%',  targets: 13 },
            { width: '8%',  targets: 14 },
        ],
        language: {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_ s/d _END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data',
            infoFiltered: '(difilter dari _MAX_ total data)',
            paginate: { first: 'Pertama', last: 'Terakhir', next: 'Berikutnya', previous: 'Sebelumnya' }
        },
        drawCallback: function(settings) {
            var api = this.api();
            var start = api.page.info().start;
            api.column(0, {page: 'current'}).nodes().each(function(cell, i) {
                cell.innerHTML = start + i + 1;
            });
            api.columns.adjust();
        }
    });

    $(window).on('resize', function() {
        if ($.fn.DataTable.isDataTable('#invoiceContractTable')) {
            $('#invoiceContractTable').DataTable().columns.adjust().responsive.recalc();
        }
    });
});
</script>
@endpush

