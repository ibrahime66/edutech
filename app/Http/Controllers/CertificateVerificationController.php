<?php

namespace App\Http\Controllers;

use App\Services\CertificateService;
use Illuminate\Http\Request;

class CertificateVerificationController extends Controller
{
    public function __construct(
        private CertificateService $certificateService
    ) {
        // Pas d'authentification requise - route publique
    }
    
    /**
     * Landing page — formulaire de recherche de certificat
     */
    public function index()
    {
        return view('certificates.verify', [
            'found' => null,
            'uuid'  => null,
        ]);
    }

    /**
     * Page de vérification de certificat
     */
    public function verify(string $uuid)
    {
        $certificate = $this->certificateService->verify($uuid);
        
        if (!$certificate) {
            return view('certificates.verify', [
                'found' => false,
                'uuid' => $uuid,
            ]);
        }
        
        $certificate->load(['user', 'course.teacher']);
        
        return view('certificates.verify', [
            'found' => true,
            'certificate' => $certificate,
            'uuid' => $uuid,
        ]);
    }
    
    /**
     * Recherche de certificat par UUID
     */
    public function search(Request $request)
    {
        $request->validate([
            'uuid' => 'required|string',
        ]);
        
        $uuid = trim($request->input('uuid'));
        
        return redirect()->route('certificates.verify', $uuid);
    }
}
