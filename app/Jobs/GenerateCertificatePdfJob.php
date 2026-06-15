<?php

namespace App\Jobs;

use App\Models\Certificate;
use App\Services\CertificateService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateCertificatePdfJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Nombre de tentatives avant abandon
     */
    public int $tries = 3;

    /**
     * Timeout en secondes
     */
    public int $timeout = 120;

    public function __construct(public Certificate $certificate) {}

    /**
     * Générer le PDF et mettre à jour le certificat.
     */
    public function handle(CertificateService $certificateService): void
    {
        // Ne pas régénérer si le PDF existe déjà sur le disque
        if (
            $this->certificate->pdf_path
            && \Illuminate\Support\Facades\Storage::disk('public')->exists($this->certificate->pdf_path)
            && \Illuminate\Support\Facades\Storage::disk('public')->size($this->certificate->pdf_path) >= 500
        ) {
            return;
        }

        $pdfPath = $certificateService->generatePDF($this->certificate);
        $this->certificate->update(['pdf_path' => $pdfPath]);
    }

    /**
     * En cas d'échec après toutes les tentatives.
     */
    public function failed(\Throwable $exception): void
    {
        \Log::error('GenerateCertificatePdfJob failed', [
            'certificate_id' => $this->certificate->id,
            'error' => $exception->getMessage(),
        ]);
    }
}
