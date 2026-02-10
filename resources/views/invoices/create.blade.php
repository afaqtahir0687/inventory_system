@extends('layouts.app')

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">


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
                    <h6 class="mb-0">Add Invoice</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('invoices.store') }}" method="POST">
                        @csrf

                        <!-- Customer -->
                        <div class="mb-3">
                            <label>Customer Name</label>
                            <input type="text" name="customer_name" class="form-control" required>
                        </div>

                        <!-- Invoice Date -->
                        <div class="mb-3">
                            <label>Invoice Date</label>
                            <input type="date" name="invoice_date" value="{{ date('Y-m-d') }}" class="form-control">
                        </div>

                        <!-- Remarks -->
                        <div class="mb-3">
                            <label>Remarks</label>
                            <textarea name="remarks" class="form-control"></textarea>
                        </div>


                        <!-- ================= Products Table ================= -->

                        <table class="table table-bordered" id="productsTable">
                            <thead class="table-light">
                                <tr>
                                    <th>Product</th>
                                    <th width="120">Price</th>
                                    <th width="120">Qty</th>
                                    <th width="120">Subtotal</th>
                                    <th width="80">Action</th>
                                </tr>
                            </thead>

                            <tbody id="rows">
                                <tr>
                                    <td>
                                        <select name="products[0][product_id]" class="form-select product">
                                            <option value="">Select</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                                                    {{ $product->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>

                                    <td>
                                        <input type="number" class="form-control price" readonly>
                                    </td>

                                    <td>
                                        <input type="number" name="products[{{ $product->id }}]" value="0">

                                    </td>

                                    <td>
                                        <input type="number" class="form-control subtotal" readonly>
                                    </td>

                                    <td>
                                        <button type="button" class="btn btn-danger remove">X</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <button type="button" id="addRow" class="btn btn-success btn-sm mb-3">
                            + Add Product
                        </button>


                        <!-- Total -->
                        <div class="mb-3">
                            <label>Total Amount</label>
                            <input type="number" name="total_amount" id="total" class="form-control" readonly>
                        </div>

                        <button class="btn btn-primary w-100">Save Invoice</button>

                    </form>

                </div>

            </div>

        </div>
    </div>
</div>
<script>
    let rowIndex = 1;

    // Add row
    document.getElementById('addRow').onclick = function () {

        let row = `
    <tr>
        <td>
            <select name="products[${rowIndex}][product_id]" class="form-select product">
                <option value="">Select</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                        {{ $product->name }}
                    </option>
                @endforeach
            </select>
        </td>
        <td><input type="number" class="form-control price" readonly></td>
        <td><input type="number" name="products[${rowIndex}][qty]" class="form-control qty" value="1"></td>
        <td><input type="number" class="form-control subtotal" readonly></td>
        <td><button type="button" class="btn btn-danger remove">X</button></td>
    </tr>
    `;

        document.getElementById('rows').insertAdjacentHTML('beforeend', row);
        rowIndex++;
    };


    // Auto calculations
    document.addEventListener('change', function (e) {

        if (e.target.classList.contains('product')) {
            let price = e.target.selectedOptions[0].dataset.price;
            let row = e.target.closest('tr');
            row.querySelector('.price').value = price;
            calculate(row);
        }

        if (e.target.classList.contains('qty')) {
            let row = e.target.closest('tr');
            calculate(row);
        }
    });


    function calculate(row) {
        let price = row.querySelector('.price').value;
        let qty = row.querySelector('.qty').value;

        let subtotal = price * qty;
        row.querySelector('.subtotal').value = subtotal;

        updateTotal();
    }

    function updateTotal() {
        let total = 0;

        document.querySelectorAll('.subtotal').forEach(el => {
            total += Number(el.value);
        });

        document.getElementById('total').value = total;
    }


    // Remove row
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove')) {
            e.target.closest('tr').remove();
            updateTotal();
        }
    });
</script>

</body>

</html>