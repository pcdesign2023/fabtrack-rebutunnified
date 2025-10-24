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
    .readonly-field {
        background-color: #f8f9fa;
        cursor: not-allowed;
    }
</style>
@endsection

@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <h4 class="content-title mb-0">Modifier la Tâche</h4>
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
                <h5 class="card-title mb-0">
                    Modifier la tâche
                    @if(auth()->user()->role->label !== 'Administrateur')
                        <small class="text-muted">(Modification limitée au statut et commentaire)</small>
                    @endif
                </h5>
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

                <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <!-- Département -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="departement">Département <span class="required">*</span></label>
                                @if(auth()->user()->role->label === 'Administrateur')
                                    <select class="form-control" id="departement" name="departement" required>
                                        <option value="">Sélectionner un département</option>
                                        <option value="Production" {{ old('departement', $task->departement) == 'Production' ? 'selected' : '' }}>Production</option>
                                        <option value="Qualité" {{ old('departement', $task->departement) == 'Qualité' ? 'selected' : '' }}>Qualité</option>
                                        <option value="Maintenance" {{ old('departement', $task->departement) == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                                        <option value="Logistique" {{ old('departement', $task->departement) == 'Logistique' ? 'selected' : '' }}>Logistique</option>
                                        <option value="RH" {{ old('departement', $task->departement) == 'RH' ? 'selected' : '' }}>RH</option>
                                        <option value="IT" {{ old('departement', $task->departement) == 'IT' ? 'selected' : '' }}>IT</option>
                                    </select>
                                @else
                                    <input type="text" class="form-control readonly-field" value="{{ $task->departement }}" readonly>
                                    <input type="hidden" name="departement" value="{{ $task->departement }}">
                                @endif
                            </div>
                        </div>

                        <!-- Service -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="service">Service <span class="required">*</span></label>
                                @if(auth()->user()->role->label === 'Administrateur')
                                    <input type="text" class="form-control" id="service" name="service" 
                                           value="{{ old('service', $task->service) }}" placeholder="Ex: Assemblage, Sérigraphie..." required>
                                @else
                                    <input type="text" class="form-control readonly-field" value="{{ $task->service }}" readonly>
                                    <input type="hidden" name="service" value="{{ $task->service }}">
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Problème -->
                    <div class="form-group">
                        <label for="probleme">Description du problème <span class="required">*</span></label>
                        @if(auth()->user()->role->label === 'Administrateur')
                            <textarea class="form-control" id="probleme" name="probleme" rows="3" 
                                      placeholder="Décrivez le problème en détail..." required>{{ old('probleme', $task->probleme) }}</textarea>
                        @else
                            <textarea class="form-control readonly-field" rows="3" readonly>{{ $task->probleme }}</textarea>
                            <input type="hidden" name="probleme" value="{{ $task->probleme }}">
                        @endif
                    </div>

                    <!-- Solution -->
                    <div class="form-group">
                        <label for="solution">Solution proposée</label>
                        @if(auth()->user()->role->label === 'Administrateur')
                            <textarea class="form-control" id="solution" name="solution" rows="3" 
                                      placeholder="Décrivez la solution à mettre en place...">{{ old('solution', $task->solution) }}</textarea>
                        @else
                            <textarea class="form-control readonly-field" rows="3" readonly>{{ $task->solution ?? '-' }}</textarea>
                            <input type="hidden" name="solution" value="{{ $task->solution }}">
                        @endif
                    </div>

                    <div class="row">
                        <!-- Responsable -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="responsable">Responsable <span class="required">*</span></label>
                                @if(auth()->user()->role->label === 'Administrateur')
                                    <select class="form-control" id="responsable" name="responsable" required>
                                        <option value="">Sélectionner un responsable</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->name }}" {{ old('responsable', $task->responsable) == $user->name ? 'selected' : '' }}>
                                                {{ $user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                @else
                                    <input type="text" class="form-control readonly-field" value="{{ $task->responsable }}" readonly>
                                    <input type="hidden" name="responsable" value="{{ $task->responsable }}">
                                @endif
                            </div>
                        </div>

                        <!-- Statut - Modifiable par tous -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="statut">Statut <span class="required">*</span></label>
                                <select class="form-control" id="statut" name="statut" required>
                                    <option value="en_attente" {{ old('statut', $task->statut) == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                    <option value="en_cours" {{ old('statut', $task->statut) == 'en_cours' ? 'selected' : '' }}>En cours</option>
                                    <option value="termine" {{ old('statut', $task->statut) == 'termine' ? 'selected' : '' }}>Terminé</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Date limite -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="date_limite">Date limite <span class="required">*</span></label>
                                @if(auth()->user()->role->label === 'Administrateur')
                                    <input type="date" class="form-control" id="date_limite" name="date_limite" 
                                           value="{{ old('date_limite', $task->date_limite->format('Y-m-d')) }}" required>
                                @else
                                    <input type="text" class="form-control readonly-field" value="{{ $task->date_limite->format('d/m/Y') }}" readonly>
                                    <input type="hidden" name="date_limite" value="{{ $task->date_limite->format('Y-m-d') }}">
                                @endif
                            </div>
                        </div>

                        <!-- Date de réalisation -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="date_realisation">Date de réalisation</label>
                                <input type="date" class="form-control" id="date_realisation" name="date_realisation" 
                                       value="{{ old('date_realisation', $task->date_realisation ? $task->date_realisation->format('Y-m-d') : '') }}">
                            </div>
                        </div>
                    </div>

                    <!-- Commentaire - Modifiable par tous -->
                    <div class="form-group">
                        <label for="commentaire">Commentaire</label>
                        <textarea class="form-control" id="commentaire" name="commentaire" rows="2" 
                                  placeholder="Commentaires supplémentaires...">{{ old('commentaire', $task->commentaire) }}</textarea>
                    </div>

                    <!-- Boutons -->
                    <div class="form-group d-flex justify-content-end">
                        <a href="{{ route('tasks.index') }}" class="btn btn-secondary mr-2">Annuler</a>
                        <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
// Validation côté client pour admin
@if(auth()->user()->role->label === 'Administrateur')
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
@endif

// Auto-remplir date de réalisation si statut = "terminé"
document.getElementById('statut').addEventListener('change', function() {
    const dateRealisation = document.getElementById('date_realisation');
    if (this.value === 'termine' && !dateRealisation.value) {
        const today = new Date().toISOString().split('T')[0];
        @if(auth()->user()->role->label === 'Administrateur')
            dateRealisation.value = today;
        @endif
    }
});
</script>
@endsection