<?php

namespace App\Http\Controllers;

use App\Models\UserInvoice;
use App\Models\StandardElement;
use App\Models\Template;
use App\Services\InvoiceService;
use App\Services\ExportService;
use App\Services\MobilePaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class InvoiceController extends Controller
{
    protected $invoiceService;
    protected $exportService;
    protected $paymentService;

    public function __construct(
        InvoiceService $invoiceService, 
        ExportService $exportService,
        MobilePaymentService $paymentService
    ) {
        $this->invoiceService = $invoiceService;
        $this->exportService = $exportService;
        $this->paymentService = $paymentService;
    }

    /**
     * Generate a single invoice.
     */
    public function store(Request $request)
    {
        $request->validate([
            'element_id' => 'required|exists:standard_elements,id',
            'template_id' => 'required|exists:template,id',
            'logo_url' => 'nullable|url',
        ]);

        $invoice = UserInvoice::create([
            'user_id' => Auth::id(),
            'template_id' => $request->template_id,
            'element_id' => $request->element_id,
            'logo_url' => $request->logo_url,
            'status' => 'pending',
            'timestamp' => now(),
        ]);

        return redirect()->route('invoices.show', $invoice->id);
    }

    /**
     * Bulk generate invoices.
     */
    public function bulkStore(Request $request)
    {
        $request->validate([
            'element_ids' => 'required|array',
            'element_ids.*' => 'exists:standard_elements,id',
            'template_id' => 'required|exists:template,id',
        ]);

        $invoices = [];
        foreach ($request->element_ids as $id) {
            $invoices[] = UserInvoice::create([
                'user_id' => Auth::id(),
                'template_id' => $request->template_id,
                'element_id' => $id,
                'status' => 'pending',
                'timestamp' => now(),
            ]);
        }

        // Logic for bulk payment could be initiated here
        return redirect()->route('home')->with('success', count($invoices) . ' invoices generated.');
    }

    /**
     * Export invoice (Requires 7 GHS payment check).
     */
    public function export(Request $request, $id, $format)
    {
        $invoice = UserInvoice::with(['standardElement', 'template'])->findOrFail($id);

        // Check if user has paid the 7 GHS export fee
        // For this demo, we check if 'status' is 'paid'. 
        // In real life, you might have a 'is_exported' boolean or similar.
        if ($invoice->status !== 'paid') {
            return redirect()->route('payment.initiate_export', $invoice->id)
                ->with('info', 'Please pay 7 GHS to export this invoice as ' . strtoupper($format));
        }

        $html = $this->invoiceService->render($invoice->standardElement, $invoice->template, $invoice->logo_url);
        $data = ['invoice' => $invoice];

        if ($format === 'pdf') {
            return $this->exportService->toPdf($html, $data, "invoice-{$invoice->id}.pdf");
        }

        return $this->exportService->toDocx($html, $data, "invoice-{$invoice->id}.docx");
    }
}
