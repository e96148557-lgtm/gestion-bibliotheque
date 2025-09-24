<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $book->title }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111; }
        .header { text-align: center; margin-bottom: 16px; }
        .title { font-size: 20px; font-weight: bold; }
        .meta { margin: 10px 0; }
        .meta div { margin: 2px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; }
        th { background: #f0f0f0; text-align: left; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Fiche Livre</div>
        <div>{{ $book->library->name ?? 'Bibliothèque' }}</div>
    </div>
    <div class="meta">
        <div><strong>Titre :</strong> {{ $book->title }}</div>
        <div><strong>Auteur :</strong> {{ $book->author }}</div>
        <div><strong>Genre :</strong> {{ $book->gender }}</div>
        <div><strong>Maison d'édition :</strong> {{ $book->house }}</div>
        <div><strong>Catégories :</strong> {{ $book->categories->pluck('name')->implode(', ') }}</div>
    </div>
    <div>
        <strong>Description :</strong>
        <p style="margin-top:6px;">{{ $book->description }}</p>
    </div>
    @if($book->stocks->count())
        <table>
            <thead>
                <tr>
                    <th>Salle</th>
                    <th>Étagère</th>
                    <th>Tiroir</th>
                    <th>Quantité</th>
                </tr>
            </thead>
            <tbody>
                @foreach($book->stocks as $stock)
                <tr>
                    <td>{{ $stock->salle->name ?? '-' }}</td>
                    <td>{{ $stock->etagere->name ?? '-' }}</td>
                    <td>{{ $stock->tiroir->name ?? '-' }}</td>
                    <td>{{ $stock->quantite }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>


