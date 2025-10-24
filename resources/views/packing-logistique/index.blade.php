@extends('layouts.master')

@section('css')
<style>

    .status-filter {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        padding: 12px 24px;
        border: 1px solid #e0e0e0;
        border-radius: 4px;
        background-color: #ffffff;
        margin: 20px 0 20px 15px; /* top right bottom left */
        font-size: 14px;
        color: #1b2e4b;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        width: fit-content;
    }


    .status-filter span {
        display: flex;
        align-items: center;
        font-weight: bold;
        margin-right: 10px;
    }

    .status-filter label {
        display: flex;
        align-items: center;
        gap: 5px;
        font-weight: 500;
        margin: 0;
        cursor: pointer;
    }


    .btn-reception {
        background-color: #5c60f5;
        color: white;
        font-weight: bold;
        border-radius: 4px;
        padding: 4px 10px;
    }

    .btn-reception:hover {
        background-color: #5998df;
    }

    .table td,
    .table th {
        padding-top: 6px !important;
        padding-bottom: 6px !important;
        height: 30px !important; /* Ajuste si besoin */
        font-size: 13px !important;
    }

    .table thead th {
        font-weight: 800 !important;     /* gras fort */
        font-size: 10px !important;      /* plus grand */
        color: #212529 !important;       /* texte foncé */
        background-color: #b4b0b0 !important; /* gris clair optionnel */
        vertical-align: middle !important;
        padding-top: 10px !important;
        padding-bottom: 10px !important;
        text-transform: uppercase;       /* optionnel : tout en majuscules */
    }
    .table td .btn {
        padding: 2px 6px !important;   /* réduit l'épaisseur et la largeur */
        font-size: 12px !important;    /* texte plus petit */
        line-height: 1.2 !important;   /* compact mais lisible */
        border-radius: 3px !important; /* coins un peu arrondis */
    }
    .table th.text-center, 
    .table td.text-center {
        text-align: center !important;
        vertical-align: middle !important;
        min-width: 160px; /* ajuste cette valeur selon le nombre de boutons */
    }


</style>
@endsection

@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <h4 class="content-title mb-0">Fiche Logistique</h4>
    </div>
</div>
@endsection

@section('content')
<div class="row row-sm">
    <div class="col-xl-12">
        <div class="mb-3" style="max-width: 300px;">
            <input type="text" id="searchInput" class="form-control" placeholder="🔍 Rechercher...">
        </div>

        <div class="card">
          {{--   
           <div class="status-filter">
                <span>📌 <strong>Statut :</strong></span>

                <label><input type="checkbox" name="status[]" value="Planifié" {{ in_array('Planifié', (array) request()->get('status')) ? 'checked' : '' }}> Planifié</label>
                <label><input type="checkbox" name="status[]" value="En cours" {{ in_array('En cours', (array) request()->get('status')) ? 'checked' : '' }}> En cours</label>
                <label><input type="checkbox" name="status[]" value="Réalisé" {{ in_array('Réalisé', (array) request()->get('status')) ? 'checked' : '' }}> Réalisé</label>
            </div> --}}

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>Proforma</th>
                                <th>Client</th>
                                <th>Date</th>
                                <th class="text-center">Action</th>

                                {{-- <th>Action</th> --}}
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($packingLists as $packingList)
                                <tr>
                                    <td>{{ $packingList->proforma }}</td>
                                    <td>{{ $packingList->client }}</td>
                                    <td>{{ $packingList->date->format('d/m/Y') }}</td>
                                    {{-- <td>
                                        @php
                                            $badge = [
                                                'Planifié' => 'secondary',
                                                'En cours' => 'warning',
                                                'Réalisé' => 'success'
                                            ][$packingList->status] ?? 'light';
                                        @endphp
                                        <span class="badge badge-{{ $badge }}">{{ ucfirst(str_replace('_', ' ', $packingList->status)) }}</span>
                                    </td> --}}
                                    <td class="text-center">
                                        @php
                                            $hasMesures = $packingList->mesures()->exists();
                                        @endphp

                                        @if (!$hasMesures)
                                            <a href="{{ route('packing-logistique.create', ['packingList' => $packingList->id]) }}" class="btn btn-success btn-sm" title="Ajouter une fiche">
                                                <i class="bi bi-plus-square"></i> 
                                            </a>
                                        @else
                                            <button class="btn btn-secondary btn-sm" disabled title="Fiche déjà créée">
                                                <i class="bi bi-check2-square"></i>
                                            </button>
                                        @endif


                                        <a href="{{ route('packing-logistique.edit', $packingList->id) }}" class="btn btn-warning btn-sm" title="Modifier">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="{{ route('packing-logistique.show', $packingList->id) }}" class="btn btn-primary btn-sm" title="Afficher">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <form action="{{ route('packing-logistique.destroy', $packingList->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Supprimer"
                                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer la fiche logistique liée à ce proforma ?')">
                                                <i class="bi bi-trash"></i> 
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
document.querySelectorAll('input[name="status[]"]').forEach(input => {
    input.addEventListener('change', function () {
        const selectedStatuses = Array.from(document.querySelectorAll('input[name="status[]"]:checked')).map(cb => cb.value);

        const url = new URL(window.location.href);
        url.searchParams.delete('status[]');
        url.searchParams.delete('status');

        selectedStatuses.forEach(status => {
            url.searchParams.append('status[]', status);
        });

        window.location.href = url.toString();
    });
});
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const input = document.getElementById("searchInput");
    input.addEventListener("input", function () {
        const filter = this.value.toLowerCase();
        const rows = document.querySelectorAll("tbody tr");

        rows.forEach(row => {
            const rowText = row.innerText.toLowerCase();
            row.style.display = rowText.includes(filter) ? "" : "none";
        });
    });
});
</script>

@endsection
