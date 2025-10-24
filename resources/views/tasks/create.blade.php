@extends('layouts.master')

@section('css')
<style>
    .form-group {
        margin-bottom: 1rem;
    }
    .required {
        color: red;
    }
    .card-header {
        background-color: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
    }
</style>
@endsection

@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <h4 class="content-title mb-0">Ajouter une Tâche</h4>
    </div>
    <div>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">← Retour à la liste</a>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Informations de la tâche</h5>
            </div>
            <div class="card-body">
                <!-- Affichage des erreurs -->
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('tasks.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <!-- Département -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="departement">Zone <span class="required">*</span></label>
                                <select class="form-control" id="departement" name="departement" required>
                                    <option value="">Sélectionner un département</option>
                                    <option value="Atelier" {{ old('departement') == 'Atelier' ? 'selected' : '' }}>Atelier</option>
                                    <option value="Injection" {{ old('departement') == 'Injection' ? 'selected' : '' }}>Injection</option>
                                    <option value="Laquage" {{ old('departement') == 'Laquage' ? 'selected' : '' }}>Laquage</option>
                                    <option value="Serigraphie" {{ old('departement') == 'Serigraphie' ? 'selected' : '' }}>Serigraphie</option>
                                    <option value="Laboratoire" {{ old('departement') == 'Laboratoire' ? 'selected' : '' }}>Laboratoire</option>
                                    <option value="Magasin PF" {{ old('departement') == 'Magasin PF' ? 'selected' : '' }}>Magasin PF</option>
                                    <option value="Magasin MP PC" {{ old('departement') == 'Magasin MP PC' ? 'selected' : '' }}>Magasin MP PC</option>
                                    <option value="Magasin MP FR" {{ old('departement') == 'Magasin MP FR' ? 'selected' : '' }}>Magasin MP FR</option>
                                    <option value="Administration" {{ old('departement') == 'Administration' ? 'selected' : '' }}>Administration</option>
                                    <option value="Maintenance" {{ old('departement') == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                                    <option value="Zone 35" {{ old('departement') == 'Zone 35' ? 'selected' : '' }}>Zone 35</option>
                                    <option value="Deodorant" {{ old('departement') == 'Deodorant' ? 'selected' : '' }}>Deodorant</option>
                                    <option value="General" {{ old('departement') == 'General' ? 'selected' : '' }}>General</option>
                                    <option value="Dechet" {{ old('departement') == 'Dechet' ? 'selected' : '' }}>Dechet</option>
                                </select>
                            </div>
                        </div>

                        <!-- Service -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="service">Service <span class="required">*</span></label>
                                <select class="form-control" id="service" name="service" required>
                                    <option value="">Sélectionner un service</option>
                                    <option value="Production" {{ old('service') == 'Production' ? 'selected' : '' }}>Production</option>
                                    <option value="Maintenance" {{ old('service') == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                                    <option value="Qualité" {{ old('service') == 'Qualité' ? 'selected' : '' }}>Qualité</option>
                                    <option value="Moyens généraux" {{ old('service') == 'Moyens généraux' ? 'selected' : '' }}>Moyens généraux</option>
                                    <option value="Méthode" {{ old('service') == 'Méthode' ? 'selected' : '' }}>Méthode</option>
                                    <option value="RH" {{ old('service') == 'RH' ? 'selected' : '' }}>RH</option>
                                    <option value="IT" {{ old('service') == 'IT' ? 'selected' : '' }}>IT</option>
                                    <option value="Achat" {{ old('service') == 'Achat' ? 'selected' : '' }}>Achat</option>
                                    <option value="Direction" {{ old('service') == 'Direction' ? 'selected' : '' }}>Direction</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Problème -->
                    <div class="form-group">
                        <label for="probleme">Description du problème <span class="required">*</span></label>
                        <textarea class="form-control" id="probleme" name="probleme" rows="3" 
                                  placeholder="Décrivez le problème en détail..." required>{{ old('probleme') }}</textarea>
                    </div>

                    <!-- Solution -->
                    <div class="form-group">
                        <label for="solution">Solution proposée</label>
                        <textarea class="form-control" id="solution" name="solution" rows="3" 
                                  placeholder="Décrivez la solution à mettre en place...">{{ old('solution') }}</textarea>
                    </div>

                    <div class="row">
                        <!-- Responsable -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="responsable">Responsable <span class="required">*</span></label>
                                <select class="form-control" id="responsable" name="responsable" required>
                                    <option value="">Sélectionner un responsable</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->name }}" {{ old('responsable') == $user->name ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Statut -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="statut">Statut <span class="required">*</span></label>
                                <select class="form-control" id="statut" name="statut" required>
                                    <option value="en_attente" {{ old('statut') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                    <option value="en_cours" {{ old('statut') == 'en_cours' ? 'selected' : '' }}>En cours</option>
                                    <option value="termine" {{ old('statut') == 'termine' ? 'selected' : '' }}>Terminé</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Date limite -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="date_limite">Date limite <span class="required">*</span></label>
                                <input type="date" class="form-control" id="date_limite" name="date_limite" 
                                       value="{{ old('date_limite') }}" required>
                            </div>
                        </div>

                        <!-- Date de réalisation -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="date_realisation">Date de réalisation</label>
                                <input type="date" class="form-control" id="date_realisation" name="date_realisation" 
                                       value="{{ old('date_realisation') }}">
                            </div>
                        </div>
                    </div>

                    <!-- Commentaire -->
                    <div class="form-group">
                        <label for="commentaire">Commentaire</label>
                        <textarea class="form-control" id="commentaire" name="commentaire" rows="2" 
                                  placeholder="Commentaires supplémentaires...">{{ old('commentaire') }}</textarea>
                    </div>

                    <!-- Boutons -->
                    <div class="form-group d-flex justify-content-end">
                        <a href="{{ route('tasks.index') }}" class="btn btn-secondary mr-2">Annuler</a>
                        <button type="submit" class="btn btn-primary">Créer la tâche</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
// Auto-remplir la date limite avec aujourd'hui + 7 jours par défaut
document.addEventListener('DOMContentLoaded', function() {
    const dateLimiteInput = document.getElementById('date_limite');
    if (!dateLimiteInput.value) {
        const today = new Date();
        today.setDate(today.getDate() + 7); // Ajouter 7 jours
        const formattedDate = today.toISOString().split('T')[0];
        dateLimiteInput.value = formattedDate;
    }
});

// Validation côté client
document.querySelector('form').addEventListener('submit', function(e) {
    const dateLimite = new Date(document.getElementById('date_limite').value);
    const dateRealisation = document.getElementById('date_realisation').value;
    
    if (dateRealisation) {
        const dateRealisationObj = new Date(dateRealisation);
        if (dateRealisationObj > dateLimite) {
            alert('La date de réalisation ne peut pas être postérieure à la date limite.');
            e.preventDefault();
        }
    }
});
</script>
@endsection