<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;


class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $invoices = Invoice::all();
        return view('invoices.index', compact('invoices'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
        $products = Product::all();
        return view('invoices.create', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'customer_name' => 'required|string|max:255',
        'remarks' => 'nullable|string',
        'invoice_date' => 'required|date',
    ]);

    $total = 0;

    // create invoice first
    $invoice = Invoice::create([
        'customer_name' => $request->customer_name,
        'remarks' => $request->remarks,
        'invoice_date' => $request->invoice_date,
        'total_amount' => 0 // temporary
    ]);

   foreach ($request->products ?? [] as $productId => $qty) {

    $qty = (int) $qty; // force integer

    $product = Product::find($productId);

    if (!$product || $qty <= 0) {
        continue;
    }

    $subtotal = (float)$product->price * $qty;

    $total += $subtotal;

    $invoice->products()->attach($productId, [
        'quantity' => $qty,
        'price' => $product->price
    ]);
}


    // update total after calculation
    $invoice->update([
        'total_amount' => $total
    ]);

   return redirect()->route('invoices.show', $invoice->id)
       ->with('success', 'Invoice created successfully!');

}


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $invoice = Invoice::findOrFail($id);
        return view('invoices.show', compact('invoice'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $invoice = Invoice::findOrFail($id);
        return view('invoices.edit', compact('invoice'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'total_amount' => 'required|numeric',
            'remarks' => 'nullable|string',
            'invoice_date' => 'required|date',
        ]);

        $invoice = Invoice::findOrFail($id);
        $invoice->update([
            'customer_name' => $request->customer_name,
            'total_amount' => $request->total_amount,
            'remarks' => $request->remarks,
            'invoice_date' => $request->invoice_date,
        ]);

        return back()->with('success', 'Invoice updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $invoice = Invoice::findOrFail($id);
        $invoice->delete();

        return back()->with('success', 'Invoice deleted successfully!');
    }

    public function pdf($id)
{
    $invoice = Invoice::with('products')->findOrFail($id);

    $pdf = Pdf::loadView('invoices.pdf', compact('invoice'));

    return $pdf->download('invoice-'.$invoice->id.'.pdf');
}
}
