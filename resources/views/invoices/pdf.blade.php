<!DOCTYPE html>
<html>
<head>
    <title>Invoice PDF</title>
    <style>
        body{
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }
        table{
            width:100%;
            border-collapse: collapse;
        }
        th, td{
            border:1px solid #000;
            padding:6px;
        }
        th{
            background:#eee;
        }
    </style>
</head>

<body>

<h2>Invoice #{{ $invoice->id }}</h2>

<p>
Customer: {{ $invoice->customer_name }} <br>
Date: {{ $invoice->invoice_date }}
</p>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Product</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Total</th>
        </tr>
    </thead>

    <tbody>

    @php $grand = 0; @endphp

    @foreach($invoice->products as $key => $product)
        @php
            $sub = $product->pivot->price * $product->pivot->quantity;
            $grand += $sub;
        @endphp

        <tr>
            <td>{{ $key+1 }}</td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->pivot->price }}</td>
            <td>{{ $product->pivot->quantity }}</td>
            <td>{{ $sub }}</td>
        </tr>
    @endforeach

    </tbody>

    <tfoot>
        <tr>
            <th colspan="4">Grand Total</th>
            <th>{{ $grand }}</th>
        </tr>
    </tfoot>
</table>

</body>
</html>
