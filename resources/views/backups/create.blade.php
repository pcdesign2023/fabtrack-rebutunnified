@extends('layouts.master')

@section('css')
<style>
    .form-group {
        margin-bottom: 25px;
    }

    .form-group label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 8px;
        font-size: 0.95rem;
        display: block;
    }

    .form-control {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 12px 16px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background-color: #fff;
    }

    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        background-color: #fff;
    }

    .btn-create {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        color: white;
        padding: 12px 30px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
    }

    .btn-create:hover {
        background: linear-gradient(135deg, #218838 0%, #1ea085 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
    }

    .btn-cancel {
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

    .btn-cancel:hover {
        background: linear-gradient(135deg, #5a6268 0%, #343a40 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(108, 117, 125, 0.4);
        color: white;
        text-decoration: none;
    }

    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    .card-header {
        background: linear-gradient(135deg, #007bff 0%, #6610f2 100%);
        color: white;
        border-radius: 12px 12px 0 0;
        padding: 20px 25px;
    }

    .card-title {
        margin: 0;
        font-size: 1.25rem;
        font-weight: 600;
    }

    .info-box {
        background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%);
        border: 1px solid #bbdefb;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 25px;
    }

    .info-box h6 {
        color: #1976d2;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .info-box p {
        color: #424242;
        margin-bottom: 8px;
    }

    .warning-box {
        background: linear-gradient(135deg, #fff3e0 0%, #fce4ec 100%);
        border: 1px solid #ffcc02;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 25px;
    }

    .warning-box h6 {
        color: #f57c00;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .warning-box p {
        color: #424242;
        margin-bottom: 8px;
    }
</style>
@endsection

@section('content')
<div class="main-content app-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div>
                <p class="fw-semibold fs-18 mb-0">Créer une Sauvegarde</p>
            </div>
            <div class="btn-list">
                <a href="{{ route('backups.index') }}" class="btn btn-cancel">
                    <i class="fa fa-arrow-left me-2"></i>
                    Retour à la Liste
                </a>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fa fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fa fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fa fa-exclamation-circle me-2"></i>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-xl-8 col-lg-10 mx-auto">
                <div class="card custom-card">
                    <div class="card-header">
                        <div class="card-title">
                            <i class="fa fa-database me-2"></i>
                            Nouvelle Sauvegarde de Base de Données
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Information Box -->
                        <div class="info-box">
                            <h6><i class="fa fa-info-circle me-2"></i>Informations sur la Sauvegarde</h6>
                            <p><strong>Base de données :</strong> {{ config('database.connections.mysql.database') }}</p>
                            <p><strong>Serveur :</strong> {{ config('database.connections.mysql.host') }}:{{ config('database.connections.mysql.port') }}</p>
                            <p><strong>Format :</strong> Fichier SQL (.sql)</p>
                            <p><strong>Emplacement :</strong> storage/app/backups/</p>
                        </div>

                        <!-- Warning Box -->
                        <div class="warning-box">
                            <h6><i class="fa fa-exclamation-triangle me-2"></i>Important</h6>
                            <p>• La création de la sauvegarde peut prendre quelques minutes selon la taille de la base de données.</p>
                            <p>• Assurez-vous que l'utilisateur MySQL a les permissions nécessaires pour créer des sauvegardes.</p>
                            <p>• La sauvegarde inclura toutes les tables, routines et triggers de la base de données.</p>
                        </div>

                        <!-- Backup Form -->
                        <form action="{{ route('backups.store') }}" method="POST" id="backupForm">
                            @csrf
                            
                            <div class="form-group">
                                <label for="description">
                                    <i class="fa fa-comment me-1"></i>
                                    Description (optionnel)
                                </label>
                                <textarea 
                                    name="description" 
                                    id="description" 
                                    class="form-control" 
                                    rows="3" 
                                    placeholder="Ajoutez une description pour cette sauvegarde (ex: Sauvegarde avant mise à jour, Sauvegarde mensuelle, etc.)"
                                    maxlength="500"
                                >{{ old('description') }}</textarea>
                                <small class="form-text text-muted">
                                    Maximum 500 caractères. Actuellement : <span id="charCount">0</span>
                                </small>
                            </div>

                            <div class="form-group">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="confirmBackup" required>
                                    <label class="form-check-label" for="confirmBackup">
                                        <strong>Je confirme que je souhaite créer une sauvegarde de la base de données</strong>
                                    </label>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('backups.index') }}" class="btn btn-cancel">
                                    <i class="fa fa-times me-2"></i>
                                    Annuler
                                </a>
                                
                                <button type="submit" class="btn btn-create" id="submitBtn">
                                    <i class="fa fa-database me-2"></i>
                                    Créer la Sauvegarde
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
$(document).ready(function() {
    // Character counter for description
    $('#description').on('input', function() {
        var length = $(this).val().length;
        $('#charCount').text(length);
        
        if (length > 450) {
            $('#charCount').css('color', '#dc3545');
        } else if (length > 400) {
            $('#charCount').css('color', '#ffc107');
        } else {
            $('#charCount').css('color', '#6c757d');
        }
    });

    // Form submission with loading state
    $('#backupForm').on('submit', function() {
        var submitBtn = $('#submitBtn');
        var originalText = submitBtn.html();
        
        submitBtn.prop('disabled', true);
        submitBtn.html('<i class="fa fa-spinner fa-spin me-2"></i>Création en cours...');
        
        // Re-enable button after 30 seconds in case of timeout
        setTimeout(function() {
            submitBtn.prop('disabled', false);
            submitBtn.html(originalText);
        }, 30000);
    });

    // Initialize character count on page load
    $('#description').trigger('input');
});
</script>
@endsection
