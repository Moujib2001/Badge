<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVisitorRequest;
use App\Models\Visitor;
use App\Mail\VisitorWelcomeMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class VisitorController extends Controller
{
    /**
     * Afficher le formulaire d'inscription
     */
    public function create()
    {
        return view('visitors.register');
    }

    /**
     * Enregistrer un nouveau visiteur
     */
    public function store(StoreVisitorRequest $request)
    {
        try {
            // Créer le visiteur
            $visitor = Visitor::create($request->validated());

            // Générer le QR code (image PNG) en tant que données brutes
            $qrCodeData = QrCode::format('png')
                ->size(300)
                ->margin(1)
                ->errorCorrection('H')
                ->generate($visitor->qr_code);
            
            // Convertir en chaîne si nécessaire
            $qrCode = is_string($qrCodeData) ? $qrCodeData : (string) $qrCodeData;

            // Envoyer l'email avec le QR code
            Mail::to($visitor->email)->send(new VisitorWelcomeMail($visitor, $qrCode));

            return redirect()
                ->route('visitors.success')
                ->with('success', 'Votre inscription a été enregistrée avec succès ! Vérifiez votre email pour votre QR code.')
                ->with('visitor', $visitor)
                ->with('qr_code', $qrCode);

        } catch (\Exception $e) {
            // Logger l'erreur pour le débogage
            \Log::error('Erreur lors de l\'inscription du visiteur: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return back()
                ->withInput()
                ->with('error', 'Une erreur est survenue lors de l\'inscription. Veuillez réessayer. Erreur: ' . $e->getMessage());
        }
    }

    /**
     * Page de succès après inscription
     */
    public function success()
    {
        return view('visitors.success');
    }

    /**
     * Afficher le scanner QR
     */
    public function scanner()
    {
        return view('visitors.scanner');
    }

    /**
     * Vérifier le QR code
     */
    public function verify(Request $request)
    {
        $request->validate([
            'qr_code' => 'required|string',
        ]);

        $visitor = Visitor::where('qr_code', $request->qr_code)->first();

        if (!$visitor) {
            return response()->json([
                'success' => false,
                'message' => 'QR code invalide.'
            ], 404);
        }

        if (!$visitor->checked_in) {
            $visitor->update([
                'checked_in' => true,
                'checked_in_at' => now(),
            ]);
        }

        return response()->json([
            'success' => true,
            'visitor' => [
                'qr_code' => $visitor->qr_code,
                'full_name' => $visitor->first_name . ' ' . $visitor->last_name,
                'company_name' => $visitor->company_name,
                'position' => $visitor->position,
                'visitor_type' => $visitor->visitor_type,
                'email' => $visitor->email,
                'phone' => $visitor->phone,
                'checked_in' => $visitor->checked_in,
                'checked_in_at' => $visitor->checked_in_at?->format('d/m/Y H:i'),
            ]
        ]);
    }
}