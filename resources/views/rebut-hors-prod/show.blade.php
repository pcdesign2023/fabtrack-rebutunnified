@extends('layouts.master')

@section('css')
<style>
    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    .card-header {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        color: white;
        border-radius: 12px 12px 0 0;
        padding: 20px 25px;
    }

    .card-title {
        margin: 0;
        font-size: 1.25rem;
        font-weight: 600;
    }

    .info-item {
        padding: 15px 0;
        border-bottom: 1px solid #f1f3f4;
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 5px;
    }

    .info-value {
        color: #6c757d;
        font-size: 1.1rem;
    }

    .badge-custom {
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .btn-back {
        background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
        border: none;
        color: white;
        padding: 12px 30px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-back:hover {
        background: linear-gradient(135deg, #5a6268 0%, #343a40 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(108, 117, 125, 0.4);
        color: white;
        text-decoration: none;
    }
</style>
@endsection

@section('content')
<div class="main-content app-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div>
                <p class="fw-semibold fs-18 mb-0">Détails du Rebut Hors Production</p>
            </div>
            <div class="btn-list">
                <a href="{{ route('rebut-hors-prod.index') }}" class="btn btn-back">
                    <i class="fa fa-arrow-left me-2"></i>
                    Retour à la Liste
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-8 col-lg-10 mx-auto">
                <div class="card custom-card">
                    <div class="card-header">
                        <div class="card-title">
                            <i class="fa fa-exclamation-triangle me-2"></i>
                            Rebut Hors Production #{{ $rebutHorsProd->id }}
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fa fa-box me-2"></i>
                                        Produit
                                    </div>
                                    <div class="info-value">
                                        <strong>{{ $rebutHorsProd->Produit }}</strong>
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fa fa-cog me-2"></i>
                                        Composant
                                    </div>
                                    <div class="info-value">
                                        {{ $rebutHorsProd->composant }}
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fa fa-hashtag me-2"></i>
                                        Quantité
                                    </div>
                                    <div class="info-value">
                                        <span class="badge bg-primary badge-custom">
                                            {{ $rebutHorsProd->formatted_qty }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fa fa-exclamation-triangle me-2"></i>
                                        Défaut
                                    </div>
                                    <div class="info-value">
                                        <span class="badge bg-warning text-dark badge-custom">
                                            {{ $rebutHorsProd->defaut }}
                                        </span>
                                    </div>
                                </div>

        <div class="info-item">
            <div class="info-label">
                <i class="fa fa-user me-2"></i>
                Demandeur
            </div>
            <div class="info-value">
                {{ $rebutHorsProd->demandeur }}
            </div>
        </div>

        <div class="info-item">
            <div class="info-label">
                <i class="fa fa-lock me-2"></i>
                Statut
            </div>
            <div class="info-value">
                @if($rebutHorsProd->status)
                    <span class="badge bg-success">Déverrouillé</span>
                @else
                    <span class="badge bg-danger">Verrouillé</span>
                @endif
            </div>
        </div>

        @if($rebutHorsProd->updated_by)
        <div class="info-item">
            <div class="info-label">
                <i class="fa fa-user-edit me-2"></i>
                Modifié par
            </div>
            <div class="info-value">
                {{ $rebutHorsProd->updated_by }}
            </div>
        </div>
        @endif

                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fa fa-user me-2"></i>
                                        Créé par
                                    </div>
                                    <div class="info-value">
                                        {{ $rebutHorsProd->created_by }}
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fa fa-calendar me-2"></i>
                                        Date de Création
                                    </div>
                                    <div class="info-value">
                                        {{ $rebutHorsProd->created_at->format('d/m/Y H:i') }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($rebutHorsProd->comment)
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fa fa-comment me-2"></i>
                                    Commentaire
                                </div>
                                <div class="info-value">
                                    <div class="bg-light p-3 rounded">
                                        {{ $rebutHorsProd->comment }}
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="mt-4 pt-3 border-top">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('rebut-hors-prod.index') }}" class="btn btn-back">
                                    <i class="fa fa-arrow-left me-2"></i>
                                    Retour à la Liste
                                </a>
                                
                                <div>
                                    <a href="{{ route('rebut-hors-prod.edit', $rebutHorsProd) }}" 
                                       class="btn btn-warning me-2">
                                        <i class="fa fa-edit me-2"></i>
                                        Modifier
                                    </a>
                                    
                                    <form action="{{ route('rebut-hors-prod.destroy', $rebutHorsProd) }}" 
                                          method="POST" 
                                          style="display: inline;"
                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce rebut ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            <i class="fa fa-trash me-2"></i>
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
