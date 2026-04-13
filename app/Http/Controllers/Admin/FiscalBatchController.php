<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Services\Fiscalization\FiscalizationOrchestrator;
use App\Services\Pdf\PdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FiscalBatchController extends Controller
{
    public function __construct(
        private readonly FiscalizationOrchestrator $orchestrator,
        private readonly PdfService $pdf
    ) {}

    public function run(Tenant $tenant)
    {
        $result = $this->orchestrator->runDemoFiscalBatch();
        return response()->json($result);
    }

    public function listPdfs(Tenant $tenant)
    {
        $files = $this->pdf->listPdfs();
        $data = array_map(function ($f) use ($tenant) {
            return [
                'filename' => $f,
                'url' => url('/api/admin/tenants/' . $tenant->id . '/pdfs/' . rawurlencode($f)),
            ];
        }, $files);
        return response()->json($data);
    }

    public function download(Tenant $tenant, string $filename)
    {
        if (str_contains($filename, '..') || str_contains($filename, '/')) {
            abort(400, 'Invalid filename');
        }
        $path = 'fiscal-pdfs/' . $tenant->id . '/' . $filename;
        if (!Storage::exists($path)) {
            abort(404);
        }
        $mime = Storage::mimeType($path) ?: 'application/pdf';
        return response(Storage::get($path), 200, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'attachment; filename="' . $filename . '"'
        ]);
    }

    public function rebuildPdfs(Tenant $tenant, Request $request)
    {
        $generated = [
            'invoices' => [],
            'credit_notes' => [],
            'debit_notes' => [],
        ];

        // Optional filters
        $only = collect(explode(',', (string) $request->query('types', 'invoices,credit,debit')))
            ->map(fn($t) => strtolower(trim($t)))
            ->filter()
            ->values();
        if ($only->isEmpty()) {
            $only = collect(['invoices', 'credit', 'debit']);
        }

        // Regenerate invoice PDFs
        if ($only->contains('invoices')) {
            $invoices = \App\Models\Invoice::with(['items', 'client', 'taxInfo'])->get();
            foreach ($invoices as $inv) {
                $generated['invoices'][] = $this->pdf->generateInvoice($inv);
            }
        }

        // Regenerate credit note PDFs
        if ($only->contains('credit')) {
            $creditNotes = \App\Models\CreditNote::with(['invoice', 'taxInfo'])->get();
            foreach ($creditNotes as $cn) {
                // Ensure invoice relation is loaded with minimal fields needed by views
                $cn->loadMissing('invoice.items', 'invoice.client', 'invoice.taxInfo');
                $generated['credit_notes'][] = $this->pdf->generateCreditNote($cn);
            }
        }

        // Regenerate debit note PDFs
        if ($only->contains('debit')) {
            $debitNotes = \App\Models\DebitNote::with(['invoice', 'taxInfo'])->get();
            foreach ($debitNotes as $dn) {
                $dn->loadMissing('invoice.items', 'invoice.client', 'invoice.taxInfo');
                $generated['debit_notes'][] = $this->pdf->generateDebitNote($dn);
            }
        }

        // Build response with download URLs for convenience
        $response = [
            'counts' => [
                'invoices' => count($generated['invoices']),
                'credit_notes' => count($generated['credit_notes']),
                'debit_notes' => count($generated['debit_notes']),
            ],
            'files' => [],
        ];
        foreach (['invoices', 'credit_notes', 'debit_notes'] as $group) {
            foreach ($generated[$group] as $filename) {
                $response['files'][] = [
                    'filename' => $filename,
                    'url' => url('/api/admin/tenants/' . $tenant->id . '/pdfs/' . rawurlencode($filename)),
                    'type' => rtrim($group, 's'),
                ];
            }
        }

        return response()->json($response);
    }
}
