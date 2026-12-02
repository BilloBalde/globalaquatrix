<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Liste des Virements</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            color: #333;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .badge-warning {
            color: #856404;
            background-color: #fff3cd;
        }
        .badge-danger {
            color: #721c24;
            background-color: #f8d7da;
        }
        .amount {
            font-weight: bold;
        }
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 10px;
            color: #666;
            padding: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Liste des Virements</h2>
        <p>Généré le {{ date('d/m/Y H:i:s') }}</p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Utilisateur</th>
                <th>Montant (FG)</th>
                <th>Frais</th>
                <th>Taux</th>
                <th>Montant (USD)</th>
                <th>Statut</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($virements as $virement)
            <tr>
                <td>#{{ $virement->id }}</td>
                <td>{{ $virement->user->name ?? 'N/A' }}</td>
                <td class="amount">{{ number_format($virement->montantFG, 2, ',', ' ') }} FG</td>
                <td>{{ number_format($virement->frais, 2, ',', ' ') }} FG</td>
                <td>{{ number_format($virement->taux, 2, ',', ' ') }}</td>
                <td class="amount">{{ number_format($virement->montantUSD, 2, ',', ' ') }} USD</td>
                <td>
                    @if($virement->status == 'en attente')
                        <span class="badge-warning">En attente</span>
                    @else
                        <span class="badge-danger">Refusé</span>
                    @endif
                </td>
                <td>{{ $virement->created_at->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="footer">
        Total: {{ count($virements) }} virement(s)
    </div>
</body>
</html>