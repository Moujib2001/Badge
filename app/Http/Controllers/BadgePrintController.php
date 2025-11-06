<?php

namespace App\Http\Controllers;

use App\Models\Visitor;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Log;

class BadgePrintController extends Controller
{
    /**
     * Configuration de l'imprimante thermique
     */
    private $printerIp;
    private $printerPort;

    public function __construct()
    {
        $this->printerIp = env('THERMAL_PRINTER_IP', '192.168.1.100');
        $this->printerPort = env('THERMAL_PRINTER_PORT', 9100);
    }

    /**
     * Afficher le badge preview
     */
    public function preview(Visitor $visitor)
    {
        $qrCode = $this->generateQRCodeBase64($visitor->qr_code);
        
        return view('badges.template', [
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

            // Imprimer le badge
            $printResult = $this->printBadge($visitor);

            if ($printResult) {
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
            } else {
                throw new \Exception('Erreur lors de l\'impression');
            }

        } catch (\Exception $e) {
            Log::error('Erreur impression badge: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'impression: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Imprimer le badge sur imprimante thermique
     */
    private function printBadge(Visitor $visitor)
    {
        try {
            // MODE SIMULATION - Pour tester sans imprimante
            $simulationMode = env('PRINTER_SIMULATION_MODE', true);

            if ($simulationMode) {
                Log::info('=== SIMULATION IMPRESSION BADGE ===', [
                    'visitor_id' => $visitor->id,
                    'name' => $visitor->first_name . ' ' . $visitor->last_name,
                    'company' => $visitor->company_name,
                    'qr_code' => $visitor->qr_code,
                    'timestamp' => now()->toDateTimeString()
                ]);

                // Simuler délai d'impression
                sleep(2);
                return true;
            }

            // MODE PRODUCTION - Impression réelle
            // Installation: composer require mike42/escpos-php
            
            $connector = new \Mike42\Escpos\PrintConnectors\NetworkPrintConnector(
                $this->printerIp, 
                $this->printerPort
            );
            $printer = new \Mike42\Escpos\Printer($connector);

            // Configuration
            $fullName = $visitor->first_name . ' ' . $visitor->last_name;
            $company = $visitor->company_name ?? 'N/A';
            $type = $visitor->visitor_type ?? 'Visiteur';

            // Start printing - Left side text, Right side QR
            $printer->setJustification(\Mike42\Escpos\Printer::JUSTIFY_LEFT);
            
            // Visitor Name (Bold, Large)
            $printer->setEmphasis(true);
            $printer->setTextSize(2, 1);
            $this->printWrappedText($printer, $fullName, 12);
            $printer->setTextSize(1, 1);
            $printer->setEmphasis(false);
            $printer->feed(1);

            // Company Name
            $printer->setTextSize(1, 1);
            $this->printWrappedText($printer, $company, 16);
            $printer->feed(1);

            // Visitor Type (in black box)
            $printer->setEmphasis(true);
            $printer->text("[" . $type . "]");
            $printer->setEmphasis(false);
            $printer->feed(2);

            // QR Code - Large and centered
            $printer->setJustification(\Mike42\Escpos\Printer::JUSTIFY_CENTER);
            
            $qrCodePath = $this->generateQRCodeImage($visitor->qr_code);
            if (file_exists($qrCodePath)) {
                $qrImage = \Mike42\Escpos\EscposImage::load($qrCodePath);
                $printer->bitImage($qrImage);
                @unlink($qrCodePath); // Clean up
            }

            // Final spacing and cut
            $printer->feed(3);
            $printer->cut();
            $printer->close();

            Log::info('Badge imprimé avec succès', [
                'visitor_id' => $visitor->id,
                'name' => $fullName
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error('Erreur ESC/POS: ' . $e->getMessage());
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
     * Générer QR Code image temporaire pour l'imprimante
     */
    private function generateQRCodeImage(string $data): string
    {
        $tempPath = storage_path('app/temp/qr_' . md5($data) . '.png');
        
        if (!file_exists(dirname($tempPath))) {
            mkdir(dirname($tempPath), 0777, true);
        }

        QrCode::format('png')
            ->size(250)  // Large QR code
            ->margin(2)
            ->errorCorrection('H')
            ->generate($data, $tempPath);

        return $tempPath;
    }

    /**
     * Générer QR Code en base64 pour l'affichage web
     */
    private function generateQRCodeBase64(string $data): string
    {
        return base64_encode(
            QrCode::format('png')
                ->size(300)
                ->margin(2)
                ->errorCorrection('H')
                ->generate($data)
        );
    }

    /**
     * Test d'impression
     */
    public function testPrint()
    {
        try {
            $simulationMode = env('PRINTER_SIMULATION_MODE', true);

            if ($simulationMode) {
                Log::info('=== TEST IMPRESSION (MODE SIMULATION) ===', [
                    'timestamp' => now()->toDateTimeString(),
                    'printer_ip' => $this->printerIp,
                    'printer_port' => $this->printerPort
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Test d\'impression réussi (mode simulation)',
                    'info' => [
                        'mode' => 'simulation',
                        'printer_ip' => $this->printerIp,
                        'printer_port' => $this->printerPort,
                        'note' => 'Mettez PRINTER_SIMULATION_MODE=false dans .env pour utiliser l\'imprimante réelle'
                    ]
                ]);
            }

            // Test réel de l'imprimante
            $connector = new \Mike42\Escpos\PrintConnectors\NetworkPrintConnector(
                $this->printerIp, 
                $this->printerPort
            );
            $printer = new \Mike42\Escpos\Printer($connector);
            
            $printer->setJustification(\Mike42\Escpos\Printer::JUSTIFY_CENTER);
            $printer->setTextSize(2, 2);
            $printer->text("TEST BADGE\n");
            $printer->setTextSize(1, 1);
            $printer->text("RefrigAir Expo 2027\n");
            $printer->text(date('d/m/Y H:i:s') . "\n");
            $printer->feed(3);
            $printer->cut();
            $printer->close();

            return response()->json([
                'success' => true,
                'message' => 'Test d\'impression réussi',
                'info' => [
                    'mode' => 'production',
                    'printer_ip' => $this->printerIp,
                    'printer_port' => $this->printerPort
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur test impression: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }
}