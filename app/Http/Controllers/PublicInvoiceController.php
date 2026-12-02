<?php
// app/Http/Controllers/PublicInvoiceController.php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Models\Customer;
use App\Models\Sale;
use Illuminate\Http\Request;

class PublicInvoiceController extends Controller
{
    public function show($id, $ref)
    {
        $laFacture = Facture::with(['customer', 'store'])->findOrFail($id);
        
        // Verify the reference matches
        if ($laFacture->numero_facture !== $ref) {
            abort(404);
        }
        
        $customer = $laFacture->customer;
        $facture = $laFacture->numero_facture;
        
        $invoice = Sale::where('numeroFacture', $facture)
            ->join('products', 'sales.product_id', '=', 'products.id')
            ->select('sales.*', 'products.description as produit')
            ->get();
        
        $company = \App\Models\Company::latest()->first();
        
        // Return a clean view without layout, header, sidebar
        return view('public.invoice', compact('laFacture', 'customer', 'facture', 'invoice', 'company'));
    }
}