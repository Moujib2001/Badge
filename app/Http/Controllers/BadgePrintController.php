<?php

namespace App\Http\Controllers;

use App\Models\Visitor;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;

class BadgePrintController extends Controller
{
    /**
     * Configuration du printer
     */
    private $printerName = 'USB001'; // Change selon ton imprimante Windows
    private $printerIp = '192.168.1.100';
    private $printerPort = 9100;

    /**
     * Afficher le badge preview
     */
    public function preview(Visitor $visitor)
    {
        $qrCode = $this->generateQRCodeBase64($visitor->qr_code);
        
        return view('badges.preview', [
            'visitor' => $visitor,
            'qrCode' => $qrCode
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

            // Imprimer le badge (simulation si pas d'imprimante)
            $printResult = $this->printBadge($visitor);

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
     * Imprimer le badge (SIMULATION MODE pour test sans imprimante)
     */
    private function printBadge(Visitor $visitor)
    {
        try {
            // MODE SIMULATION - À activer pour tests sans imprimante
            \Log::info('=== SIMULATION IMPRESSION BADGE ===', [
                'visitor_id' => $visitor->id,
                'name' => $visitor->first_name . ' ' . $visitor->last_name,
                'company' => $visitor->company_name,
                'qr_code' => $visitor->qr_code,
                'timestamp' => now()->toDateTimeString()
            ]);

            // Simuler délai d'impression
            sleep(1);

            return true;

            /* 
            // DÉCOMMENTER QUAND IMPRIMANTE CONNECTÉE:
            
            // Pour Windows USB Printer
            use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
            use Mike42\Escpos\Printer;
            use Mike42\Escpos\EscposImage;
            
            $connector = new WindowsPrintConnector($this->printerName);
            $printer = new Printer($connector);

            // Configuration
            $badgeNumber = str_pad($visitor->id, 6, '0', STR_PAD_LEFT);
            $fullName = $visitor->first_name . ' ' . $visitor->last_name;
            $company = $visitor->company_name ?? 'N/A';
            $type = $visitor->visitor_type ?? 'Visiteur';

            // Header
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->setEmphasis(true);
            $printer->setTextSize(2, 1);
            $printer->text("REFRIGAIR EXPO 2026\n");
            $printer->setTextSize(1, 1);
            $printer->setEmphasis(false);
            $printer->text("10-13 Avril 2027 - Casablanca\n");
            $printer->text(str_repeat("-", 32) . "\n");
            $printer->feed(1);

            // Visitor Info
            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->setEmphasis(true);
            $printer->setTextSize(2, 1);
            $this->printWrappedText($printer, $fullName, 16);
            $printer->feed(1);

            $printer->setTextSize(1, 1);
            $printer->setEmphasis(false);
            $printer->text("Entreprise:\n");
            $printer->setEmphasis(true);
            $this->printWrappedText($printer, $company, 32);
            $printer->setEmphasis(false);
            $printer->feed(1);

            $printer->text("Type: ");
            $printer->setEmphasis(true);
            $printer->text($type . "\n");
            $printer->setEmphasis(false);
            $printer->feed(1);

            // QR Code
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->text(str_repeat("-", 32) . "\n");
            
            $qrCodePath = $this->generateQRCodeImage($visitor->qr_code);
            if (file_exists($qrCodePath)) {
                $qrImage = EscposImage::load($qrCodePath);
                $printer->bitImage($qrImage);
                unlink($qrCodePath);
            }
            
            $printer->feed(1);

            // Footer
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->text(str_repeat("-", 32) . "\n");
            $printer->text("Badge N° " . $badgeNumber . "\n");
            $printer->text("www.refrigairexpo.com\n");
            $printer->feed(3);
            $printer->cut();
            $printer->close();

            return true;
            */

        } catch (\Exception $e) {
            \Log::error('Erreur ESC/POS: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Wrapper pour texte long
     */
    private function printWrappedText($printer, string $text, int $maxLength)
    {
        $lines = wordwrap($text, $maxLength, "\n", true);
        $printer->text($lines . "\n");
    }

    /**
     * Générer QR Code image temporaire
     */
    private function generateQRCodeImage(string $data): string
    {
        $tempPath = storage_path('app/temp/qr_' . md5($data) . '.png');
        
        if (!file_exists(dirname($tempPath))) {
            mkdir(dirname($tempPath), 0777, true);
        }

        QrCode::format('png')
            ->size(200)
            ->margin(1)
            ->errorCorrection('M')
            ->generate($data, $tempPath);

        return $tempPath;
    }

    /**
     * Générer QR Code en base64
     */
    private function generateQRCodeBase64(string $data): string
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
        $qrCode = $this->generateQRCodeBase64($visitor->qr_code);
        $badgeNumber = str_pad($visitor->id, 6, '0', STR_PAD_LEFT);
        
        $pdf = Pdf::loadView('badges.template', [
            'visitor' => $visitor,
            'qrCode' => $qrCode,
            'badgeNumber' => $badgeNumber
        ]);

        // 70mm x 40mm en points (1mm = 2.83465 points)
        $pdf->setPaper([0, 0, 198.43, 113.39], 'landscape');

        return $pdf->download('badge_' . $visitor->id . '.pdf');
    }

    /**
     * Test d'impression
     */
    public function testPrint()
    {
        try {
            \Log::info('=== TEST IMPRESSION ===', [
                'timestamp' => now()->toDateTimeString(),
                'printer' => $this->printerName
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Test d\'impression réussi (mode simulation)',
                'info' => [
                    'printer_name' => $this->printerName,
                    'mode' => 'simulation',
                    'note' => 'Décommenter le code dans printBadge() pour utiliser l\'imprimante réelle'
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }
}