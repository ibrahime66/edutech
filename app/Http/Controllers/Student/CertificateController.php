<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Certificate, Course, Enrollment};
use App\Services\CertificateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{
    public function __construct(
        private CertificateService $certificateService
    ) {
        $this->middleware(['auth', 'role:student']);
    }
    
    /**
     * Liste des certificats de l'étudiant
     */
    public function index()
    {
        $certificates = Certificate::with(['course.teacher'])
            ->where('user_id', auth()->id())
            ->orderBy('issued_at', 'desc')
            ->paginate(12);
        
        // Récupérer les cours éligibles pour certificat mais pas encore généré
        $eligibleCourses = Enrollment::with(['course' => function($query) {
            $query->with(['modules.lessons', 'quizzes']);
        }])
            ->where('user_id', auth()->id())
            ->where('certificate_issued', false)
            ->get()
            ->filter(function($enrollment) {
                return $this->certificateService->isEligible(
                    auth()->user(),
                    $enrollment->course
                );
            })
            ->pluck('course');
        
        return view('student.certificates.index', compact('certificates', 'eligibleCourses'));
    }
    
    /**
     * Génère un certificat pour un cours
     */
    public function generate(Course $course)
    {
        // Vérifier que l'étudiant est inscrit
        $enrollment = Enrollment::where('user_id', auth()->id())
            ->where('course_id', $course->id)
            ->first();
        
        if (!$enrollment) {
            return back()->with('error', 'Vous devez être inscrit à ce cours');
        }
        
        // Vérifier l'éligibilité
        if (!$this->certificateService->isEligible(auth()->user(), $course)) {
            return back()->with('error', 'Vous devez compléter 100% du cours et réussir tous les quiz pour obtenir le certificat');
        }
        
        // Générer le certificat
        $certificate = $this->certificateService->generate(auth()->user(), $course);
        
        if (!$certificate) {
            return back()->with('error', 'Erreur lors de la génération du certificat');
        }
        
        return redirect()->route('student.certificates.show', $certificate)
            ->with('success', '🎉 Félicitations ! Votre certificat est en cours de génération. Il sera disponible dans quelques secondes.');
    }
    
    /**
     * Affiche un certificat
     */
    public function show(Certificate $certificate)
    {
        // Vérifier que le certificat appartient à l'étudiant
        if ($certificate->user_id !== auth()->id()) {
            abort(403);
        }
        
        $certificate->load(['course.teacher']);
        
        return view('student.certificates.show', compact('certificate'));
    }
    
    /**
     * Télécharge le PDF du certificat
     */
    public function download(Certificate $certificate)
    {
        // Vérifier que le certificat appartient à l'étudiant
        if ($certificate->user_id !== auth()->id()) {
            abort(403);
        }

        $certificate->load(['course']);

        // Régénérer si le PDF est absent, vide ou corrompu (< 1 Ko)
        $needsRegen = !$certificate->pdf_path
            || !Storage::disk('public')->exists($certificate->pdf_path)
            || Storage::disk('public')->size($certificate->pdf_path) < 1000;

        if ($needsRegen) {
            try {
                $pdfPath = $this->certificateService->generatePDF($certificate);
                $certificate->update(['pdf_path' => $pdfPath]);
                $certificate->refresh();
            } catch (\Throwable $e) {
                \Log::error('PDF generation failed on download', [
                    'certificate_id' => $certificate->id,
                    'error'          => $e->getMessage(),
                    'trace'          => $e->getTraceAsString(),
                ]);
                return back()->with('error', 'Impossible de générer le PDF. Veuillez réessayer ou contacter le support.');
            }
        }

        // Nom de fichier propre pour le téléchargement
        $safeTitle = preg_replace('/[^a-zA-Z0-9\-_]/', '-', $certificate->course->title);
        $filename  = 'Certificat-EduTech-' . $safeTitle . '-' . substr($certificate->uuid, 0, 8) . '.pdf';

        return Storage::disk('public')->download($certificate->pdf_path, $filename);
    }
}
