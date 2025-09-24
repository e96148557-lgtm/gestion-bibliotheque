<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emprunt {{ $loan->reference }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111; }
        .header { text-align: center; margin-bottom: 16px; }
        .title { font-size: 18px; font-weight: bold; }
        .meta { margin: 10px 0; }
        .meta div { margin: 2px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; }
        th { background: #f0f0f0; text-align: left; }
    </style>
    </head>
<body>
    <div class="header">
        <div class="title">Récapitulatif d'emprunt</div>
        <div>{{ $loan->library->name ?? 'Bibliothèque' }}</div>
    </div>
    <div class="meta">
        <div><strong>Référence :</strong> {{ $loan->reference }}</div>
        <div><strong>Abonné :</strong> {{ $loan->subscriber->name ?? '-' }}</div>
        <div><strong>Date d'emprunt :</strong> {{ optional($loan->loan_date)->format('d/m/Y') }}</div>
    </div>
    <table>
        <thead>
            <tr>
                <th>Titre</th>
                <th>Catégorie</th>
                <th>Quantité</th>
                <th>Retour prévu</th>
            </tr>
        </thead>
        <tbody>
            @foreach($loan->bookloans as $item)
                <tr>
                    <td>{{ $item->book->title ?? '-' }}</td>
                    <td>{{ $item->category->name ?? '-' }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ optional($item->return_date)->format('d/m/Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
















