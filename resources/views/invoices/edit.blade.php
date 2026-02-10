@extends('layouts.app')

@section('content')

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5">


                @if (session()->has('success'))
                    <div class="alert alert-dismissable alert-success">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <strong>
                            {!! session()->get('success') !!}
                        </strong>
                    </div>
                @endif

                <a href="{{ route('invoices.index') }}" class="btn btn-secondary btn-sm mb-3">All List</a>

                <div class="card shadow-sm rounded-3">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0">Edit Invoice</h6>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('invoices.update', $invoice->id) }}" method="POST">
                            <!-- Laravel -->
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label">Customer Name</label>
                                <input type="text" name="customer_name" class="form-control"
                                    placeholder="Enter customer name" value="{{ $invoice->customer_name }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Total Amount</label>
                                <input type="number" name="total_amount" class="form-control"
                                    placeholder="Enter total amount" value="{{ $invoice->total_amount }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Remarks</label>
                                <input type="text" name="remarks" class="form-control" placeholder="Enter remarks"
                                    value="{{ $invoice->remarks }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Invoice Date</label>
                                <input type="date" name="invoice_date" class="form-control"
                                    value="{{ $invoice->invoice_date }}" required>
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                        </form>
                    </div>

                </div>

            </div>
        </div>
    </div>

@endsection