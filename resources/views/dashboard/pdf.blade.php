<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des visiteurs</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #3b82f6;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #1e40af;
            font-size: 24px;
            margin: 0 0 5px 0;
        }
        .header p {
            color: #6b7280;
            margin: 0;
        }
        .stats {
            display: table;
            width: 100%;
            margin-bottom: 20px;
            background: #f3f4f6;
            padding: 15px;
            border-radius: 5px;
        }
        .stat-item {
            display: inline-block;
            width: 23%;
            text-align: center;
            margin: 0 1%;
        }
        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #1e40af;
        }
        .stat-label {
            font-size: 11px;
            color: #6b7280;
            text-transform: uppercase;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table thead {
            background-color: #3b82f6;
            color: white;
        }
        table th {
            padding: 10px 8px;
            text-align: left;
            font-weight: bold;
            font-size: 11px;
        }
        table td {
            padding: 8px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 10px;
        }
        table tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: bold;
        }
        .badge-blue {
            background-color: #dbeafe;
            color: #1e40af;
        }
        .badge-green {
            background-color: #d1fae5;
            color: #065f46;
        }
        .badge-yellow {
            background-color: #fef3c7;
            color: #92400e;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #9ca3af;
            border-top: 1px solid #e5e7eb;
            padding-top: 10px;
        }
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📋 Liste des Visiteurs</h1>
        <p>Rapport généré le {{ now()->format('d/m/Y à H:i') }}</p>
    </div>

    <!-- Statistiques -->
    <div class="stats">
        <div class="stat-item">
            <div class="stat-number">{{ $visitors->count() }}</div>
            <div class="stat-label">Total Visiteurs</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ $visitors->where('checked_in', true)->count() }}</div>
            <div class="stat-label">Enregistrés</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ $visitors->where('checked_in', false)->count() }}</div>
            <div class="stat-label">En attente</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">
                {{ $visitors->count() > 0 ? round(($visitors->where('checked_in', true)->count() / $visitors->count()) * 100) : 0 }}%
            </div>
            <div class="stat-label">Taux présence</div>
        </div>
    </div>

    <!-- Tableau des visiteurs -->
    <table>
        <thead>
            <tr>
                <th>Nom & Prénom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Entreprise</th>
                <th>Type</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @foreach($visitors as $visitor)
                <tr>
                    <td><strong>{{ $visitor->full_name }}</strong></td>
                    <td>{{ $visitor->email }}</td>
                    <td>{{ $visitor->phone }}</td>
                    <td>
                        {{ $visitor->company_name }}<br>
                        <small style="color: #6b7280;">{{ $visitor->position }}</small>
                    </td>
                    <td>
                        <span class="badge badge-blue">{{ ucfirst($visitor->visitor_type) }}</span>
                    </td>
                    <td>
                        @if($visitor->checked_in)
                            <span class="badge badge-green">✓ Enregistré</span><br>
                            <small style="color: #6b7280;">{{ $visitor->checked_in_at->format('d/m H:i') }}</small>
                        @else
                            <span class="badge badge-yellow">En attente</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Pied de page -->
    <div class="footer">
        <p>Document confidentiel - Liste des visiteurs</p>
        <p>&copy; {{ date('Y') }} - Tous droits réservés</p>
    </div>
</body>
</html>