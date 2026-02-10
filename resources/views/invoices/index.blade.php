@extends('layouts.app')

@section('content')

    <div class="container py-5">

        <div class="card shadow-sm">

            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Invoice List</span>

                <a href="{{ route('invoices.create') }}" class="btn btn-primary btn-sm">
                    + Add Invoice
                </a>
            </div>

            <table class="table table-bordered table-hover mb-0">

                <thead class="table-light">
                    <tr>
                        <th width="60">Id</th>
                        <th>Customer Name</th>
                        <th>Total Amount</th>
                        <th>Remarks</th>
                        <th>Invoice Date</th>
                        <th width="150">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($invoices as $invoice)
                        <tr>
                            <td>{{ $invoice->id }}</td>
                            <td>{{ $invoice->customer_name }}</td>
                            <td>{{ $invoice->total_amount }}</td>
                            <td>{{ $invoice->remarks }}</td>
                            <td>{{ $invoice->invoice_date }}</td>
                            <td>
                                <a href="{{ route('invoices.show', $invoice->id) }}" class="btn btn-sm btn-info">Show</a>

                                <a href="{{ route('invoices.edit', $invoice->id) }}" class="btn btn-sm btn-warning">Edit</a>


                                <form action="{{ route('invoices.destroy', $invoice->id) }}" method="POST"
                                    class="d-inline-block" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>

        </div>

    </div>

@endsection