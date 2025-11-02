<?php

namespace App\Http\Controllers;

use App\Models\Visitor;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Exports\VisitorsExport;

class DashboardController extends Controller
{
    /**
     * Afficher le tableau de bord
     */
    public function index(Request $request)
    {
        $query = Visitor::query();

        // Filtres
        if ($request->filled('visitor_type')) {
            $query->where('visitor_type', $request->visitor_type);
        }

        if ($request->filled('sector')) {
            $query->where('sector', $request->sector);
        }

        if ($request->filled('country')) {
            $query->where('country', $request->country);
        }

        if ($request->filled('checked_in')) {
            $query->where('checked_in', $request->checked_in === 'true');
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('company_name', 'like', "%{$search}%");
            });
        }

        $visitors = $query->latest()->paginate(20);

        // Statistiques
        $stats = [
            'total' => Visitor::count(),
            'checked_in' => Visitor::where('checked_in', true)->count(),
            'not_checked_in' => Visitor::where('checked_in', false)->count(),
            'by_type' => Visitor::selectRaw('visitor_type, COUNT(*) as count')
                ->groupBy('visitor_type')
                ->pluck('count', 'visitor_type'),
        ];

        // Options pour les filtres
        $filters = [
            'types' => Visitor::distinct()->pluck('visitor_type'),
            'sectors' => Visitor::distinct()->pluck('sector'),
            'countries' => Visitor::distinct()->pluck('country'),
        ];

        return view('dashboard.index', compact('visitors', 'stats', 'filters'));
    }

    /**
     * Exporter en CSV
     */
    public function exportCsv()
    {
        return Excel::download(new VisitorsExport, 'visitors_' . now()->format('Y-m-d') . '.csv');
    }

    /**
     * Exporter en PDF
     */
    public function exportPdf()
    {
        $visitors = Visitor::all();
        $pdf = Pdf::loadView('dashboard.pdf', compact('visitors'));
        
        return $pdf->download('visitors_' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Voir les détails d'un visiteur
     */
    public function show(Visitor $visitor)
    {
        $qrCode = QrCode::format('svg')
            ->size(200)
            ->generate($visitor->qr_code);

        return view('dashboard.show', compact('visitor', 'qrCode'));
    }
}