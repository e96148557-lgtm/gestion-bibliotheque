<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stocks</title>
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
        <div class="title">Inventaire des stocks</div>
    </div>
    <table>
        <thead>
            <tr>
                <th>Livre</th>
                <th>Auteur</th>
                <th>Salle</th>
                <th>Étagère</th>
                <th>Tiroir</th>
                <th>Quantité</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stocks as $stock)
                <tr>
                    <td>{{ $stock->book->title ?? '-' }}</td>
                    <td>{{ $stock->book->author ?? '-' }}</td>
                    <td>{{ $stock->salle->name ?? '-' }}</td>
                    <td>{{ $stock->etagere->name ?? '-' }}</td>
                    <td>{{ $stock->tiroir->name ?? '-' }}</td>
                    <td>{{ $stock->quantite }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
















