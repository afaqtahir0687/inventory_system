@extends('layouts.app')

@push('styles')
    <style>
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
@endpush

@section('content')

    <div class="container py-5">

        <div class="card shadow">

            <!-- Header -->



            <div class="card-header d-flex justify-content-between align-items-center no-print">
                <h5 class="mb-0">Invoice Details</h5>

                <div>
                    <a href="{{ route('invoices.index') }}" class="btn btn-secondary btn-sm">Back</a>
                    <button onclick="window.print()" class="btn btn-success btn-sm">Print</button>
                </div>
            </div>

            <div class="card-body">

                <!-- Invoice Info -->
                <table class="table table-bordered mb-4">

                    <tr>
                        <th width="200">Invoice ID</th>
                        <td>{{ $invoice->id }}</td>
                    </tr>

                    <tr>
                        <th>Customer Name</th>
                        <td>{{ $invoice->customer_name }}</td>
                    </tr>

                    <tr>
                        <th>Remarks</th>
                        <td>{{ $invoice->remarks }}</td>
                    </tr>

                    <tr>
                        <th>Invoice Date</th>
                        <td>{{ $invoice->invoice_date }}</td>
                    </tr>

                </table>


                <!-- Products Table -->
                <h6 class="mb-3">Products</h6>

                <table class="table table-striped table-bordered">

                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Product Name</th>
                            <th width="120">Price</th>
                            <th width="120">Qty</th>
                            <th width="150">Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>

                        @php $grandTotal = 0; @endphp

                        @foreach($invoice->products as $key => $product)

                            @php
                                $subtotal = $product->pivot->price * $product->pivot->quantity;
                                $grandTotal += $subtotal;
                            @endphp

                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $product->name }}</td>
                                <td>Rs. {{ $product->pivot->price }}</td>
                                <td>{{ $product->pivot->quantity }}</td>
                                <td>Rs. {{ $subtotal }}</td>
                            </tr>

                        @endforeach


                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end">Total</th>
                            <th>Rs. {{ $grandTotal }}</th>
                        </tr>
                    </tfoot>

                </table>

            </div>

        </div>

    </div>

@endsection