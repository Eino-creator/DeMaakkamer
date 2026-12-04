<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #222; font-size: 12px; }
        h1 { font-size: 24px; margin-bottom: 4px; }
        .meta { margin-bottom: 24px; }
        .parties { width: 100%; margin-bottom: 24px; }
        .parties td { width: 50%; vertical-align: top; }
        table.items { width: 100%; border-collapse: collapse; }
        table.items th, table.items td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        table.items th { background: #f2f2f2; }
        .total { text-align: right; margin-top: 16px; font-size: 16px; }
    </style>
</head>
<body>
    <h1>{{ $title }}</h1>
    <div class="meta">
        Factuurnummer: {{ $invoice_number }}<br>
        Datum: {{ $date }}
    </div>

    <table class="parties">
        <tr>
            <td>
                <strong>Opdrachtgever</strong><br>
                {{ $requester->name }}<br>
                {{ $requester->email }}
            </td>
            <td>
                <strong>Aannemer</strong><br>
                {{ $contractor?->name ?? 'Nog niet toegewezen' }}<br>
                {{ $contractor?->email ?? '' }}
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th>Omschrijving</th>
                <th>Materiaal</th>
                <th>Afmetingen</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $project->name }}</td>
                <td>{{ $material?->name ?? '-' }}</td>
                <td>{{ $measurements }}</td>
            </tr>
        </tbody>
    </table>

    <div class="total"><strong>Totaal: &euro; {{ number_format((float) $cost, 2, ',', '.') }}</strong></div>
</body>
</html>
