<?php

namespace App\Http\Controllers;

use App\Services\Fiscalization\FiscalizationOrchestrator;
use App\Services\Pdf\PdfService;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

class DemoFiscalController extends Controller
{
    public function __construct(
        private readonly FiscalizationOrchestrator $orchestrator,
        private readonly PdfService $pdf
    ) {}

    public function run(Request $request)
    {
        $result = $this->orchestrator->runDemoFiscalBatch();
        return response()->json($result);
    }

    public function listPdfs()
    {
        $files = $this->pdf->listPdfs();
        $base = 'fiscal-pdfs/';
        $data = array_map(function ($f) use ($base) {
            return [
                'filename' => $f,
                'url' => url('/api/demo/pdfs/' . rawurlencode($f)),
            ];
        }, $files);
        return response()->json($data);
    }

    public function download(string $filename)
    {
        // Simple path traversal guard
        if (str_contains($filename, '..') || str_contains($filename, '/')) {
            abort(400, 'Invalid filename');
        }
        $path = 'fiscal-pdfs/' . $filename;
        if (!Storage::exists($path)) {
            abort(404);
        }
        $mime = Storage::mimeType($path) ?: 'application/pdf';
        return response(Storage::get($path), 200, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'attachment; filename="' . $filename . '"'
        ]);
    }
}

