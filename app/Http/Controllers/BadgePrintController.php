<?php

namespace App\Http\Controllers;

use App\Models\Visitor;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;
use Mike42\Escpos\PrintConnectors\NetworkPrintConnector;
use Mike42\Escpos\PrintConnectors\FilePrintConnector;
use Mike42\Escpos\Printer;
use Mike42\Escpos\EscposImage;

class BadgePrintController extends Controller
{
    /**
     * Configuration du printer
     */
    private $printerIp = '192.168.1.100'; // IP de la borne/printer
    private $printerPort = 9100;

    /**
     * Afficher le badge en HTML (preview)
     */
    public function preview(Visitor $visitor)
    {
        $qrCode = $this->generateQRCode($visitor->qr_code);
        
        return view('badges.preview', [
            'visitor' => $visitor,
            'qrCode' => $qrCode,
            'badgeNumber' => str_pad($visitor->id, 6, '0', STR_PAD_LEFT)
        ]);
    }

    /**
     * Imprimer le badge via thermal printer
     */
    public function print(Request $request)
    {
        try {
            $request->validate([
                'qr_code' => 'required|string',
            ]);

            // Récupérer le visiteur
            $visitor = Visitor::where('qr_code', $request->qr_code)->first();

            if (!$visitor) {
                return response()->json([
                    'success' => false,
                    'message' => 'Visiteur introuvable'
                ], 404);
            }

            // Vérifier si déjà check-in
            if (!$visitor->checked_in) {
                $visitor->update([
                    'checked_in' => true,
                    'checked_in_at' => now(),
                ]);
            }

            // Imprimer le badge
            $this->printBadge($visitor);

            return response()->json([
                'success' => true,
                'message' => 'Badge imprimé avec succès',
                'visitor' => [
                    'full_name' => $visitor->first_name . ' ' . $visitor->last_name,
                    'company_name' => $visitor->company_name,
                    'position' => $visitor->position,
                    'visitor_type' => $visitor->visitor_type,
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Erreur impression badge: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'impression: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Imprimer le badge sur thermal printer
     */
    private function printBadge(Visitor $visitor)
    {
        try {
            // Connexion au printer (via réseau ou USB)
            // Option 1: Network printer
            // $connector = new NetworkPrintConnector($this->printerIp, $this->printerPort);
            
            // Option 2: USB/Serial (pour Android)
            $connector = new FilePrintConnector("/dev/usb/lp0"); // Adapter selon votre config
            
            $printer = new Printer($connector);

            // Configuration du badge
            $badgeNumber = str_pad($visitor->id, 6, '0', STR_PAD_LEFT);
            $fullName = $visitor->first_name . ' ' . $visitor->last_name;
            $company = $visitor->company_name ?? 'N/A';
            $type = $visitor->visitor_type ?? 'Visiteur';

            // === HEADER ===
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->setEmphasis(true);
            $printer->setTextSize(2, 1);
            $printer->text("REFRIGAIR EXPO 2027\n");
            $printer->setTextSize(1, 1);
            $printer->setEmphasis(false);
            $printer->text("16-18 Fevrier 2027 - OFEC\n");
            $printer->text(str_repeat("-", 32) . "\n");
            $printer->feed(1);

            // === VISITOR INFO ===
            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->setEmphasis(true);
            $printer->setTextSize(2, 1);
            
            // Nom (max 16 caractères par ligne en mode large)
            $this->printWrappedText($printer, $fullName, 16);
            $printer->feed(1);

            $printer->setTextSize(1, 1);
            $printer->setEmphasis(false);
            
            // Entreprise
            $printer->text("Entreprise:\n");
            $printer->setEmphasis(true);
            $this->printWrappedText($printer, $company, 32);
            $printer->setEmphasis(false);
            $printer->feed(1);

            // Type de visiteur
            $printer->text("Type: ");
            $printer->setEmphasis(true);
            $printer->text($type . "\n");
            $printer->setEmphasis(false);
            $printer->feed(1);

            // === QR CODE ===
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->text(str_repeat("-", 32) . "\n");
            
            // Générer et imprimer le QR Code
            $qrCodePath = $this->generateQRCodeImage($visitor->qr_code);
            if (file_exists($qrCodePath)) {
                $qrImage = EscposImage::load($qrCodePath);
                $printer->bitImage($qrImage);
                unlink($qrCodePath); // Nettoyer le fichier temporaire
            }
            
            $printer->feed(1);

            // === FOOTER ===
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->text(str_repeat("-", 32) . "\n");
            $printer->text("Badge N° " . $badgeNumber . "\n");
            $printer->text("www.refrigairexpo.com\n");
            $printer->feed(3);

            // Couper le papier
            $printer->cut();

            // Fermer la connexion
            $printer->close();

            return true;

        } catch (\Exception $e) {
            \Log::error('Erreur ESC/POS: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Imprimer du texte avec retour à la ligne automatique
     */
    private function printWrappedText(Printer $printer, string $text, int $maxLength)
    {
        $lines = wordwrap($text, $maxLength, "\n", true);
        $printer->text($lines . "\n");
    }

    /**
     * Générer QR Code comme image temporaire
     */
    private function generateQRCodeImage(string $data): string
    {
        $tempPath = storage_path('app/temp/qr_' . md5($data) . '.png');
        
        // Créer le dossier si nécessaire
        if (!file_exists(dirname($tempPath))) {
            mkdir(dirname($tempPath), 0777, true);
        }

        // Générer le QR code
        QrCode::format('png')
            ->size(200)
            ->margin(1)
            ->errorCorrection('M')
            ->generate($data, $tempPath);

        return $tempPath;
    }

    /**
     * Générer QR Code en base64 pour preview
     */
    private function generateQRCode(string $data): string
    {
        return base64_encode(
            QrCode::format('png')
                ->size(200)
                ->margin(1)
                ->errorCorrection('H')
                ->generate($data)
        );
    }

    /**
     * Télécharger le badge en PDF
     */
    public function downloadPdf(Visitor $visitor)
    {
        $qrCode = $this->generateQRCode($visitor->qr_code);
        
        $pdf = Pdf::loadView('badges.pdf', [
            'visitor' => $visitor,
            'qrCode' => $qrCode,
            'badgeNumber' => str_pad($visitor->id, 6, '0', STR_PAD_LEFT)
        ]);

        $pdf->setPaper([0, 0, 198.43, 113.39], 'landscape'); // 70mm x 40mm en points

        return $pdf->download('badge_' . $visitor->id . '.pdf');
    }

    /**
     * Test d'impression
     */
    public function testPrint()
    {
        try {
            $connector = new FilePrintConnector("/dev/usb/lp0");
            $printer = new Printer($connector);

            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->setTextSize(2, 2);
            $printer->text("TEST IMPRESSION\n");
            $printer->setTextSize(1, 1);
            $printer->text("RefrigAir Expo 2027\n");
            $printer->text("16-18 Fevrier 2027 - OFEC\n");
            $printer->feed(3);
            $printer->cut();
            $printer->close();

            return response()->json([
                'success' => true,
                'message' => 'Test d\'impression réussi'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }
}