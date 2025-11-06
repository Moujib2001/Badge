<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVisitorRequest;
use App\Models\Visitor;
use App\Mail\VisitorWelcomeMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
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

            // Générer le QR code (image PNG)
            $qrCodeData = QrCode::format('png')
                ->size(300)
                ->margin(1)
                ->errorCorrection('H')
                ->generate($visitor->qr_code);
            
            // Convertir en chaîne si nécessaire
            $qrCode = is_string($qrCodeData) ? $qrCodeData : (string) $qrCodeData;

            // Envoyer l'email avec le QR code depuis expo@smart-events.ma
            try {
                Mail::to($visitor->email)
                    ->send(new VisitorWelcomeMail($visitor, $qrCode));
                
                Log::info('Email envoyé avec succès à: ' . $visitor->email);
            } catch (\Exception $mailError) {
                Log::error('Erreur envoi email: ' . $mailError->getMessage());
                Log::error('Mail trace: ' . $mailError->getTraceAsString());
                // Continue même si l'email échoue
            }

            // Rediriger vers la page de succès avec les données
            return redirect()
                ->route('visitors.success')
                ->with([
                    'success' => 'Inscription réussie ! Vérifiez votre email.',
                    'visitor' => $visitor,
                    'qr_code_base64' => base64_encode($qrCode), // Pour affichage
                    'qr_code' => $qrCode // Pour download
                ]);

        } catch (\Exception $e) {
            Log::error('Erreur inscription visiteur: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return back()
                ->withInput()
                ->with('error', 'Une erreur est survenue. Veuillez réessayer.');
        }
    }

    /**
     * Page de succès après inscription
     */
    public function success()
    {
        // Vérifier qu'il y a des données de visiteur
        if (!session()->has('visitor')) {
            return redirect()
                ->route('visitors.create')
                ->with('error', 'Session expirée. Veuillez vous réinscrire.');
        }

        return view('visitors.success');
    }

    /**
     * Scanner QR code
     */
    public function scanner()
    {
        return view('visitors.scanner');
    }

    /**
     * Vérifier un QR code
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

        // Marquer comme enregistré si pas déjà fait
        if (!$visitor->checked_in) {
            $visitor->update([
                'checked_in' => true,
                'checked_in_at' => now(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Visiteur vérifié avec succès !',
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