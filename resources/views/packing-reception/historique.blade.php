<div class="mb-3">
    <strong>Palette N° :</strong> {{ $pal_no }}<br>
    <strong>Désignation :</strong> {{ $designation }}<br>

    @php
        // On récupère les dernières personnes si dispo
        $latestPersons = $receptions->last()?->persons ?? [];
    @endphp

    @if (!empty($latestPersons))
        <strong>Personnes :</strong> {{ implode(', ', array_filter($latestPersons)) }}
    @else
        <strong>Personnes :</strong> <span class="text-muted">Aucune personne renseignée</span>
    @endif
</div>

<table class="table table-sm table-bordered">
    <thead>
        <tr>
            <th>Date</th>
            <th>Boxes</th>
            <th>Pièces</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($receptions as $r)
        <tr>
            <td>{{ $r->datetime }}</td>
            <td>{{ $r->boxes_received }}</td>
            <td>{{ $r->pieces_received ?? 0 }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
