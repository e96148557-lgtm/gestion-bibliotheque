<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emprunts</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111; }
        .header { text-align: center; margin-bottom: 16px; }
        .title { font-size: 18px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; }
        th { background: #f0f0f0; text-align: left; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Liste des emprunts</div>
    </div>
    <table>
        <thead>
            <tr>
                <th>Référence</th>
                <th>Abonné</th>
                <th>Date d'emprunt</th>
                <th>Nb. livres</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @foreach($loans as $loan)
                @php
                    $hasOverdue = $loan->bookloans->where('official_return_date', null)->where('return_date', '<', now())->count() > 0;
                    $allReturned = $loan->bookloans->where('official_return_date', null)->count() === 0;
                @endphp
                <tr>
                    <td>{{ $loan->reference }}</td>
                    <td>{{ $loan->subscriber->name ?? '-' }}</td>
                    <td>{{ optional($loan->loan_date)->format('d/m/Y') }}</td>
                    <td>{{ $loan->bookloans->count() }}</td>
                    <td>{{ $allReturned ? 'Retourné' : ($hasOverdue ? 'En retard' : 'En cours') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
















