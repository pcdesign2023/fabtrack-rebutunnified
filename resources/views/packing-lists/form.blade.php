{{-- resources/views/packing-lists/_form.blade.php --}}
<form id="packing-list-form">
    @csrf
    <div class="row mb-3">
        <div class="col-md-3">
            <label for="container" class="form-label">Container</label>
            <input type="text" class="form-control" id="container" name="container" required autocomplete="off">
        </div>

        <div class="col-md-3">
            <label for="client" class="form-label">Client</label>
            <div class="position-relative">
                <input type="text" class="form-control" id="client" name="client" required autocomplete="off" placeholder="Tapez pour rechercher...">
                <div id="client-dropdown" class="dropdown-menu" style="display: none; position: absolute; top: 100%; left: 0; right: 0; z-index: 1000; max-height: 200px; overflow-y: auto;">
                    <!-- Les options seront ajoutées dynamiquement -->
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <label for="proforma" class="form-label">Proforma N°</label>
            <input type="text" class="form-control" id="proforma" name="proforma" required autocomplete="off">
        </div>

        <div class="col-md-3">
            <label for="date" class="form-label">Date</label>
            <input type="date" class="form-control" id="date" name="date" value="{{ date('Y-m-d') }}" required autocomplete="off">
        </div>
    </div>

    <hr>
    <h5>Lignes de Packing List</h5>

        <div class="table-responsive">
            <div class="mb-3 row">
            <div class="col-md-4">
                <label for="linesCount" class="form-label">Nombre de lignes à remplir</label>
                <input type="number" min="1" class="form-control" id="linesCount" placeholder="Ex: 10">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="button" class="btn btn-outline-primary" onclick="addCustomRows()">Générer</button>
            </div>
        </div>

        <table class="table table-bordered align-middle" id="items-table">
            <thead class="table-light">
                <tr>
                    <th>PAL N°</th>
                    <th>TYPE PAL</th> 
                    <th>PAL KGS</th>
                    <th style="width:50%">DESIGNATION</th>
                    <th>QUANTITY</th>
                    <th>BOXES</th>
                    <th>PIECES</th>
                    <th>Action</th>
                </tr>
            </thead>
           <tbody id="items-body">
                {{-- Les lignes vont être générées par JavaScript --}}
            </tbody>

        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
    <button type="button" class="btn btn-secondary" id="add-row">Ajouter une ligne</button>
    <button type="submit" class="btn btn-primary">Enregistrer la Packing List</button>
</div>


</form>
