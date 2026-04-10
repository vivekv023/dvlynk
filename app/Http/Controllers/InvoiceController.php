<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Quote;
use App\Models\Product;
use App\Services\FeatureAccessService;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $user = auth()->user();
            $hasInvoiceAccess = FeatureAccessService::check($user, 'invoice-generation');
            $hasQuoteAccess = FeatureAccessService::check($user, 'quote-request');
            
            $routeName = $request->route()->getName();
            
            if (str_contains($routeName, 'quote') && !$hasQuoteAccess) {
                abort(403, 'This feature requires the Quote Request add-on.');
            }
            
            if (!$hasInvoiceAccess && !$hasQuoteAccess) {
                abort(403, 'This feature requires the Invoice Generation or Quote Request add-on.');
            }
            
            return $next($request);
        });
    }
    
    public function index(Request $request)
    {
        $user = auth()->user();
        $cards = $user->cards;
        
        $query = Invoice::whereHas('card', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->with('card');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        if ($request->filled('search')) {
            $searchTerm = trim($request->search);
            $query->where(function($q) use ($searchTerm) {
                $q->where('invoice_number', 'like', '%' . $searchTerm . '%')
                  ->orWhere('customer_name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('customer_email', 'like', '%' . $searchTerm . '%');
            });
        }

        $invoices = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('invoices.index', compact('invoices'));
    }

    public function create(Request $request)
    {
        $user = auth()->user();
        $cards = $user->cards;
        
        if ($cards->isEmpty()) {
            return redirect()->route('invoices.index')->with('error', 'Please create a card first before creating an invoice.');
        }

        $products = Product::whereHas('card', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->get();

        return view('invoices.create', compact('products', 'cards'));
    }

    public function edit(Invoice $invoice)
    {
        $user = auth()->user();
        
        if ($invoice->card->user_id !== $user->id) {
            abort(403, 'Unauthorized access');
        }

        $cards = $user->cards;
        
        return view('invoices.edit', compact('invoice', 'cards'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $user = auth()->user();
        
        if ($invoice->card->user_id !== $user->id) {
            abort(403, 'Unauthorized access');
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'customer_address' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.name' => 'required|string|max:255',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'due_date' => 'nullable|date',
            'status' => 'nullable|in:pending,paid,overdue,cancelled',
        ]);

        $invoice->update([
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'] ?? null,
            'customer_address' => $validated['customer_address'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'due_date' => $validated['due_date'] ?? null,
            'status' => $validated['status'] ?? $invoice->status,
        ]);

        $invoice->items()->delete();
        $subtotal = 0;
        foreach ($validated['items'] as $item) {
            $total = $item['quantity'] * $item['unit_price'];
            $invoice->items()->create([
                'name' => $item['name'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total' => $total,
            ]);
            $subtotal += $total;
        }

        $tax = $validated['tax'] ?? 0;
        $discount = $validated['discount'] ?? 0;
        $total = $subtotal + $tax - $discount;

        $invoice->update([
            'subtotal' => $subtotal,
            'tax' => $tax,
            'discount' => $discount,
            'total' => $total,
        ]);

        return redirect()->route('invoices.show', $invoice)
            ->with('success', 'Invoice updated successfully.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'customer_address' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.name' => 'required|string|max:255',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'due_date' => 'nullable|date',
        ]);

        $user = auth()->user();
        $card = $user->cards()->first();

        if (!$card) {
            return back()->with('error', 'Please create a card first before creating an invoice.');
        }

        $invoice = Invoice::create([
            'card_id' => $card->id,
            'invoice_number' => Invoice::generateInvoiceNumber(),
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'] ?? null,
            'customer_address' => $validated['customer_address'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'due_date' => $validated['due_date'] ?? null,
            'status' => 'pending',
        ]);

        $subtotal = 0;
        foreach ($validated['items'] as $item) {
            $total = $item['quantity'] * $item['unit_price'];
            $invoice->items()->create([
                'name' => $item['name'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total' => $total,
            ]);
            $subtotal += $total;
        }

        $tax = $validated['tax'] ?? 0;
        $discount = $validated['discount'] ?? 0;
        $total = $subtotal + $tax - $discount;

        $invoice->update([
            'subtotal' => $subtotal,
            'tax' => $tax,
            'discount' => $discount,
            'total' => $total,
        ]);

        return redirect()->route('invoices.show', $invoice)
            ->with('success', 'Invoice created successfully.');
    }

    public function show(Invoice $invoice)
    {
        $user = auth()->user();
        
        if ($invoice->card->user_id !== $user->id) {
            abort(403, 'Unauthorized access');
        }

        return view('invoices.show', compact('invoice'));
    }

    public function downloadPdf(Invoice $invoice)
    {
        $user = auth()->user();
        
        if ($invoice->card->user_id !== $user->id) {
            abort(403, 'Unauthorized access');
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('invoices.pdf', [
            'invoice' => $invoice->load('items', 'card'),
            'user' => $user,
        ]);

        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('invoice-' . $invoice->invoice_number . '.pdf');
    }

    public function share(Invoice $invoice)
    {
        $user = auth()->user();
        
        if ($invoice->card->user_id !== $user->id) {
            abort(403, 'Unauthorized access');
        }

        $shareData = $invoice->getProfessionalShareMessage();
        
        return response()->json([
            'success' => true,
            'url' => $invoice->getShareUrl(),
            'title' => $shareData['title'],
            'message' => $shareData['message'],
            'short_message' => $shareData['short_message'],
            'invoice_number' => $invoice->invoice_number,
            'total' => $invoice->formatted_total,
            'status' => $invoice->status,
            'due_date' => $invoice->due_date?->format('M d, Y'),
        ]);
    }

    public function shareShow(string $token)
    {
        $invoice = Invoice::findByShareToken($token);
        
        if (!$invoice) {
            abort(404, 'Invoice not found or link has expired.');
        }

        return view('invoices.share-show', compact('invoice'));
    }

    public function markAsPaid(Invoice $invoice)
    {
        $this->authorize('update', $invoice);

        $invoice->markAsPaid();

        return back()->with('success', 'Invoice marked as paid.');
    }

    public function destroy(Invoice $invoice)
    {
        $this->authorize('delete', $invoice);

        $invoice->delete();

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice deleted.');
    }

    public function quotes(Request $request)
    {
        $quotes = Quote::whereHas('card', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->with('card')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('quotes.index', compact('quotes'));
    }

    public function createQuote(Request $request)
    {
        $products = Product::whereHas('card', function ($query) {
                $query->where('user_id', auth()->id());
            })->get();

        return view('quotes.create', compact('products'));
    }

    public function storeQuote(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'customer_company' => 'nullable|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.name' => 'required|string|max:255',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'valid_until' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $user = auth()->user();
        $card = $user->cards()->first();

        if (!$card) {
            return back()->with('error', 'Please create a card first before creating a quote.');
        }

        $quote = Quote::create([
            'card_id' => $card->id,
            'quote_number' => Quote::generateQuoteNumber(),
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'] ?? null,
            'customer_company' => $validated['customer_company'] ?? null,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'valid_until' => $validated['valid_until'] ?? null,
            'status' => 'pending',
        ]);

        $subtotal = 0;
        foreach ($validated['items'] as $item) {
            $total = $item['quantity'] * $item['unit_price'];
            $quote->items()->create([
                'name' => $item['name'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total' => $total,
            ]);
            $subtotal += $total;
        }

        $tax = $validated['tax'] ?? 0;
        $discount = $validated['discount'] ?? 0;
        $total = $subtotal + $tax - $discount;

        $quote->update([
            'subtotal' => $subtotal,
            'tax' => $tax,
            'discount' => $discount,
            'total' => $total,
        ]);

        return redirect()->route('quotes.show', $quote)
            ->with('success', 'Quote created successfully.');
    }

    public function showQuote(Quote $quote)
    {
        $this->authorize('view', $quote);

        return view('quotes.show', compact('quote'));
    }
}
