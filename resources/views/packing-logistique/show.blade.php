@extends('layouts.master')

@section('css')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Segoe+UI&display=swap');

    .info-header, .totals-header {
        display: flex;
        align-items: center;
        gap: 30px;
        padding: 12px 24px;
        border: 1px solid #e0e0e0;
        border-radius: 4px;
        background-color: #ffffff;
        margin: 20px 0 20px 15px;
        font-size: 14px;
        color: #1b2e4b;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        width: fit-content;
        flex-wrap: wrap;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
    }

    .info-label {
        font-weight: bold;
        color: #1b2e4b;
    }

    .info-value {
        color: #171ca5;
        font-weight: 600;
    }

    .table td, .table th {
        padding-top: 6px !important;
        padding-bottom: 6px !important;
        height: 30px !important;
        font-size: 13px !important;
        text-align: center;
        vertical-align: middle;
    }

    .table thead th {
        font-weight: 800 !important;
        font-size: 11px !important;
        color: #212529 !important;
        background-color: #b4b0b0 !important;
        text-transform: uppercase;
        border: 1px solid #dee2e6 !important;
    }

    .table tbody tr:hover {
        background-color: #f8f9fa;
    }

    .palette-number {
        font-weight: 700;
        font-size: 12px;
        color: #1b2e4b;
        text-align: center;
        padding: 4px 8px;
        background-color: #f8f9fa;
        border-radius: 3px;
        border: 1px solid #e0e0e0;
    }

    .totals-header .info-value {
        color: #28a745;
        font-weight: 700;
        font-size: 16px;
    }
</style>
@endsection

@section('content')
<div class="row row-sm">
    <div class="col-xl-12">
        <div class="info-header">
            <span>📋 <strong>Informations :</strong></span>
            <div class="info-item">
                <span class="info-label">Proforma:</span>
                <span class="info-value">{{ $packingList->proforma }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Client:</span>
                <span class="info-value">{{ $packingList->client }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Date:</span>
                <span class="info-value">{{ $packingList->date?->format('d/m/Y') }}</span>
            </div>
        </div>

        <div class="totals-header">
            <span>📊 <strong>Totaux :</strong></span>
            <div class="info-item">
                <span class="info-label">Total Gross Weight:</span>
                <span class="info-value">{{ number_format($totalGross, 2, ',', '.') }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Total Net Weight:</span>
                <span class="info-value">{{ number_format($totalNet, 2, ',', '.') }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Volume M³:</span>
                <span class="info-value">{{ number_format($totalVolume, 2, ',', '.') }}</span>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th rowspan="2">Numéro de Palette</th>
                                <th colspan="2" class="text-center">Poids</th>
                                <th colspan="4" class="text-center">Volume</th>
                            </tr>
                            <tr>
                                <th>Palettes PF</th>
                                <th>Palettes Vides</th>
                                <th>Hauteur</th>
                                <th>Largeur</th>
                                <th>Longueur</th>
                                <th>Vrac</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($mesures as $mesure)
                                <tr>
                                    <td><div class="palette-number">{{ $mesure->pal_number }}</div></td>
                                    <td>{{ $mesure->weight_pf ?? '—' }}</td>
                                    <td>{{ $mesure->weight_empty ?? '—' }}</td>
                                    <td>{{ $mesure->vrac ?? '—' }}</td>
                                    <td>{{ $mesure->height ?? '—' }}</td>
                                    <td>{{ $mesure->width ?? '—' }}</td>
                                    <td>{{ $mesure->length ?? '—' }}</td>
                                    <td>{{ $mesure->vrac_volume ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted">
                                        Aucune mesure disponible pour cette fiche logistique.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
