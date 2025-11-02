<?php

namespace App\Exports;

use App\Models\Visitor;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class VisitorsExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * Collection des visiteurs
     */
    public function collection()
    {
        return Visitor::all();
    }

    /**
     * En-têtes du fichier CSV
     */
    public function headings(): array
    {
        return [
            'ID',
            'Prénom',
            'Nom',
            'Email',
            'Téléphone',
            'Pays',
            'Ville',
            'Type de visiteur',
            'Fonction',
            'Entreprise',
            'Site web',
            'Taille entreprise',
            'Secteur',
            'Raison de la visite',
            'Comment a-t-il entendu',
            'Enregistré',
            'Date d\'enregistrement',
            'Date d\'inscription',
        ];
    }

    /**
     * Mapper les données
     */
    public function map($visitor): array
    {
        return [
            $visitor->id,
            $visitor->first_name,
            $visitor->last_name,
            $visitor->email,
            $visitor->phone,
            $visitor->country,
            $visitor->city,
            $visitor->visitor_type,
            $visitor->position,
            $visitor->company_name,
            $visitor->website,
            $visitor->company_size,
            $visitor->sector,
            $visitor->visit_reason,
            $visitor->how_heard,
            $visitor->checked_in ? 'Oui' : 'Non',
            $visitor->checked_in_at?->format('d/m/Y H:i'),
            $visitor->created_at->format('d/m/Y H:i'),
        ];
    }
}