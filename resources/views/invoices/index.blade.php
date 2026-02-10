@extends('layouts.app')

@section('content')
    <div class="py-4">
        <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-primary">
                    <i class="fas fa-file-invoice-dollar me-2"></i>Invoice List
                </h5>
                <a href="{{ route('invoices.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">
                    <i class="fas fa-plus me-1"></i> Add Invoice
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted small text-uppercase">
                        <tr>
                            <th class="ps-4">Id</th>
                            <th>Customer Name</th>
                            <th>Total Amount</th>
                            <th>Remarks</th>
                            <th>Invoice Date</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($invoices as $invoice)
                            <tr>
                                <td class="ps-4 fw-medium text-muted">#{{ $invoice->id }}</td>
                                <td class="fw-semibold text-dark">{{ $invoice->customer_name }}</td>
                                <td>
                                    <span class="text-primary fw-bold">${{ number_format($invoice->total_amount, 2) }}</span>
                                </td>
                                <td class="text-muted small">{{ $invoice->remarks }}</td>
                                <td>{{ date('M d, Y', strtotime($invoice->invoice_date)) }}</td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('invoices.show', $invoice->id) }}"
                                            class="btn btn-outline-info btn-sm rounded-3 px-3 shadow-sm" title="Show Details">
                                            <i class="fas fa-eye me-1"></i> Show
                                        </a>

                                        <a href="{{ route('invoices.edit', $invoice->id) }}"
                                            class="btn btn-outline-warning btn-sm rounded-3 px-3 shadow-sm"
                                            title="Edit Invoice">
                                            <i class="fas fa-edit me-1"></i> Edit
                                        </a>

                                        <form action="{{ route('invoices.destroy', $invoice->id) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this invoice?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-3 px-3 shadow-sm"
                                                title="Delete Invoice">
                                                <i class="fas fa-trash-alt me-1"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection