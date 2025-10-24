@extends('layouts.master')

@section('css')
<style>
    .small-input { width: 90px; }
    .action-buttons i { font-size: 1rem; }
    .table thead th {
        font-weight: 800 !important;
        font-size: 10px !important;
        color: #212529 !important;
        background-color: #b4b0b0 !important;
        vertical-align: middle !important;
        padding-top: 10px !important;
        padding-bottom: 10px !important;
        text-transform: uppercase;
    }
    .alert { margin-bottom: 20px; }

    .status-filter {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        padding: 12px 24px;
        border: 2px solid #b5b6b7;
        border-radius: 8px;
        background-color: #f9f9f9;
        margin: 20px 0 20px 15px;
        font-size: 14px;
        color: #1b2e4b;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        width: fit-content;
    }

    .status-filter label {
        display: flex;
        align-items: center;
        gap: 5px;
        font-weight: 500;
        margin: 0;
        cursor: pointer;
    }

    .status-filter span {
        display: flex;
        align-items: center;
        font-weight: bold;
        margin-right: 10px;
    }

    #product_list,
    #client_list,
    #edit_client_list,
    #chef_list,
    #edit_chef_list,
    #edit_product_list {
        position: absolute;
        top: 100%;
        left: 0;
        z-index: 10;
        width: 100%;
        max-height: 200px;
        overflow-y: auto;
        background-color: #fff;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        border-radius: 5px;
        margin-top: 5px;
        padding: 0;
        list-style-type: none;
        border: 1px solid #ddd;
    }

    #client_list li,
    #edit_client_list li,
    #chef_list li,
    #edit_chef_list li,
    #edit_product_list li {
        padding: 8px 12px;
        border-bottom: 1px solid #eee;
        cursor: pointer;
        transition: background-color 0.2s ease-in-out;
    }

    #client_list li:hover,
    #edit_client_list li:hover,
    #chef_list li:hover,
    #edit_chef_list li:hover,
    #edit_product_list li:hover {
        background-color: #f8f9fa;
    }
</style>
@endsection

@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <h4 class="content-title mb-0 my-auto">Fiche de Production</h4>
    </div>
</div>
@endsection

@section('content')
<div class="row row-sm">
    <div class="col-xl-12">
        {{-- Success/Error Alerts --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Erreurs de validation:</strong>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif

        {{-- Toolbar --}}
        <div class="d-flex justify-content-start align-items-center mb-4">
            <button type="button" class="btn btn-primary mr-2" data-toggle="modal" data-target="#createProductionSheetModal">
                Ajouter une déclaration
            </button>
            <div style="width: 300px;">
                <input type="text" id="searchInput" class="form-control" placeholder=" 🔎 Rechercher...">
            </div>
            <form method="GET" action="{{ route('production-sheet.export') }}" class="form-inline ml-2">
                <input type="date" name="filter_date" class="form-control mr-2" required>
                <button type="submit" class="btn btn-success">Exporter en Excel (par date)</button>
            </form>
        </div>

        {{-- Production Table --}}
        <div class="card">
            <div class="card-header">Fiches enregistrées</div>
            <div class="card-body table-responsive">
                <div class="status-filter">
                    <span>📌 <strong>Statut :</strong></span>
                    <label><input type="checkbox" name="status[]" value="Livrer" {{ in_array('Livrer', (array) request()->get('status')) ? 'checked' : '' }}> Livrer</label>
                    <label><input type="checkbox" name="status[]" value="Valider" {{ in_array('Valider', (array) request()->get('status')) ? 'checked' : '' }}> Valider</label>
                    <label><input type="checkbox" name="status[]" value="Refuser" {{ in_array('Refuser', (array) request()->get('status')) ? 'checked' : '' }}> Refuser</label>
                </div>
                <table class="table table-bordered" id="productionSheetsTable">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>PAL N°</th>
                            <th>Désignation</th>
                            <th>Nbre Caisses</th>
                            <th>P/C</th>
                            <th>Client</th>
                            <th>Chef</th>
                            <th>Avec Lilial</th>
                            <th>Sans Lilial</th>
                            <th>Statut</th>
                            <th>Commentaire</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sheets as $sheet)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($sheet->date)->format('d/m/Y') }}</td>
                                <td>{{ $sheet->pal_no }}</td>
                                <td>{{ $sheet->designation }}</td>
                                <td>{{ $sheet->nbre_caisses }}</td>
                                <td>{{ $sheet->pc }}</td>
                                <td>{{ $sheet->client }}</td>
                                <td>{{ $sheet->chef }}</td>
                                <td><input type="checkbox" disabled {{ $sheet->avec_lilial ? 'checked' : '' }}></td>
                                <td><input type="checkbox" disabled {{ $sheet->sans_lilial ? 'checked' : '' }}></td>
                                @php
                                    $badge = ['Livrer' => 'primary', 'Valider' => 'success', 'Refuser' => 'danger'][$sheet->status] ?? 'light';
                                @endphp
                                <td><span class="badge badge-{{ $badge }}">{{ ucfirst($sheet->status) }}</span></td>
                                <td>{{ $sheet->commentaire }}</td>
                                <td class="text-center action-buttons">
                                    @if(auth()->check() && auth()->user()->role->label != 'Chef de Production')
                                        <button class="btn btn-sm btn-warning" title="Modifier" onclick='openEditModal(@json($sheet))'><i class="fe fe-edit"></i></button>
                                    @endif
                                    <button onclick="deleteSheet({{ $sheet->id }})" class="btn btn-sm btn-danger" title="Supprimer"><i class="fe fe-trash"></i></button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="12" class="text-center">Aucune fiche enregistrée.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Modal: Create --}}
        <div class="modal fade" id="createProductionSheetModal" tabindex="-1" role="dialog" aria-labelledby="createModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <form action="{{ route('production-sheet.store') }}" method="POST">@csrf
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="createModalLabel">Nouvelle Fiche de Production</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Fermer"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body row">
                  <div class="form-group col-md-6">
                    <label>Date</label>
                    <input type="date" name="date" class="form-control" required>
                  </div>
                    {{--<div class="form-group col-md-6">
                    <label>Référence</label>
                    <input type="text" name="reference" class="form-control" required>
                  </div>--}}
                  <div class="form-group col-md-4">
                    <label>PAL N°</label>
                    <input type="text" name="pal_no" class="form-control" required>
                  </div>
                  <div class="form-group col-md-8" style="position: relative;">
                    <label>Désignation</label>
                    <input type="text" id="product_search" name="designation" class="form-control" autocomplete="off" onkeyup="searchProducts(this.value)" required>
                    <ul id="product_list" class="list-group" style="display:none;"></ul>
                  </div>
                  <div class="form-group col-md-4"><label>Nb Caisses</label><input type="number" name="nbre_caisses" class="form-control" required></div>
                  <div class="form-group col-md-4"><label>P/C</label><input type="number" name="pc" class="form-control" required></div>
                  <div class="form-group col-md-6" style="position: relative;">
                    <label>Client</label>
                    <input type="text" id="client_search" name="client" class="form-control" autocomplete="off" onkeyup="searchClients(this.value)" required>
                    <ul id="client_list" class="list-group" style="display:none;"></ul>
                  </div>
                  <div class="form-group col-md-6" style="position: relative;">
                    <label>Chef</label>
                    <input type="text" id="chef_search" name="chef" class="form-control" autocomplete="off" onkeyup="searchChefs(this.value)" required>
                    <ul id="chef_list" class="list-group" style="display:none;"></ul>
                  </div>
                  <div class="form-group col-md-3"><div class="form-check mt-4"><input class="form-check-input" type="checkbox" name="avec_lilial" value="1" id="avec_lilial"><label class="form-check-label">Avec Lilial</label></div></div>
                  <div class="form-group col-md-3"><div class="form-check mt-4"><input class="form-check-input" type="checkbox" name="sans_lilial" value="1" id="sans_lilial"><label class="form-check-label">Sans Lilial</label></div></div>
                  <div class="form-group col-md-6"><label>Statut</label><select name="status" class="form-control" required><option value="Livrer">Livrer</option></select></div>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-success">Enregistrer</button>
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                </div>
              </div>
            </form>
          </div>
        </div>

        {{-- Modal: Edit --}}
        <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <form method="POST" id="editForm">@csrf @method('PUT')
              <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Modifier la Fiche</h5><button type="button" class="close" data-dismiss="modal"><span>&times;</span></button></div>
                <div class="modal-body row">
                  <div class="form-group col-md-6"><label>Date</label><input type="date" name="date" id="edit_date" class="form-control" required></div>
                  {{--<div class="form-group col-md-6"><label>Référence</label><input type="text" name="reference" id="edit_reference" class="form-control" required></div>--}}
                  <div class="form-group col-md-4"><label>PAL N°</label><input type="text" name="pal_no" id="edit_pal_no" class="form-control" required></div>
                  <div class="form-group col-md-8" style="position: relative;">
                    <label>Désignation</label><input type="text" name="designation" id="edit_designation" class="form-control" autocomplete="off" onkeyup="searchProductsEdit(this.value)" required><ul id="edit_product_list" class="list-group" style="display:none;"></ul>
                  </div>
                  <div class="form-group col-md-4"><label>Nb Caisses</label><input type="number" name="nbre_caisses" id="edit_nbre_caisses" class="form-control" required></div>
                  <div class="form-group col-md-4"><label>P/C</label><input type="number" name="pc" id="edit_pc" class="form-control" required></div>
                  <div class="form-group col-md-4" style="position: relative;">
                    <label>Client</label><input type="text" id="edit_client" name="client" class="form-control" autocomplete="off" onkeyup="searchClientsEdit(this.value)" required><ul id="edit_client_list" class="list-group" style="display:none;"></ul>
                  </div>
                  <div class="form-group col-md-6" style="position: relative;">
                    <label>Chef</label><input type="text" name="chef" id="edit_chef" class="form-control"autocomplete="off" onkeyup="searchChefsEdit(this.value)" required><ul id="edit_chef_list" class="list-group" style="display:none;"></ul>
                  </div>
                  <div class="form-group col-md-3"><div class="form-check mt-4"><input class="form-check-input" type="checkbox" name="avec_lilial" value="1" id="edit_avec_lilial"><label class="form-check-label">Avec Lilial</label></div></div>
                  <div class="form-group col-md-3"><div class="form-check mt-4"><input class="form-check-input" type="checkbox" name="sans_lilial" value="1" id="edit_sans_lilial"><label class="form-check-label">Sans Lilial</label></div></div>
                  <div class="form-group col-md-6"><label>Statut</label><select name="status" id="edit_status" class="form-control" required><option value="Livrer">Livrer</option><option value="Valider">Valider</option><option value="Refuser">Refuser</option></select></div>
                  <div class="form-group col-md-6"><label>Commentaire</label><input type="text" name="commentaire" id="edit_commentaire" class="form-control"></div>
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-primary">Mettre à jour</button><button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button></div>
              </div>
            </form>
          </div>
        </div>

    </div>
</div>
@endsection

@section('js')
<script>
function deleteSheet(id) {
    if (!confirm("Voulez-vous vraiment supprimer cette fiche ?")) return;

    fetch(`/fiche-production/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert('Erreur lors de la suppression');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors de la suppression');
    });
}

function openEditModal(sheet) {
    const form = document.getElementById('editForm');
    form.action = `/fiche-production/${sheet.id}`;
    document.getElementById('edit_date').value = new Date(sheet.date).toISOString().split('T')[0];
    //document.getElementById('edit_reference').value = sheet.reference || '';
    document.getElementById('edit_pal_no').value = sheet.pal_no || '';
    document.getElementById('edit_designation').value = sheet.designation || '';
    document.getElementById('edit_nbre_caisses').value = sheet.nbre_caisses || '';
    document.getElementById('edit_pc').value = sheet.pc || '';
    document.getElementById('edit_client').value = sheet.client || '';
    document.getElementById('edit_chef').value = sheet.chef || '';
    document.getElementById('edit_status').value = sheet.status || 'Livrer';
    document.getElementById('edit_commentaire').value = sheet.commentaire || '';
    document.getElementById('edit_avec_lilial').checked = Boolean(sheet.avec_lilial);
    document.getElementById('edit_sans_lilial').checked = Boolean(sheet.sans_lilial);

    $('#editModal').modal('show');
}

document.getElementById('editForm').addEventListener('submit', function(e) {
    const formData = new FormData(this);
    console.log('📤 Checkboxes dans FormData :', {
        avec_lilial: formData.has('avec_lilial'),
        sans_lilial: formData.has('sans_lilial')
    });
});

document.getElementById('searchInput').addEventListener('input', function () {
    let filter = this.value.toLowerCase();
    document.querySelectorAll('#productionSheetsTable tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
    });
});

document.querySelectorAll('input[name="status[]"]').forEach(input => {
    input.addEventListener('change', function () {
        const selected = Array.from(document.querySelectorAll('input[name="status[]"]:checked')).map(cb => cb.value);
        const base = window.location.origin + window.location.pathname;
        const params = new URLSearchParams();
        selected.forEach(s => params.append('status[]', s));
        new URLSearchParams(window.location.search).forEach((v,k) => {
            if (!k.startsWith('status')) params.append(k, v);
        });
        window.location.href = params.toString() ? `${base}?${params}` : base;
    });
});

function searchProducts(query) {
    if (query.length < 2) {
        document.getElementById('product_list').style.display = 'none';
        return;
    }
    fetch('/products/search?searchTerm='+query)
        .then(r => r.json()).then(data => {
            const list = document.getElementById('product_list');
            list.innerHTML = '';
            data.forEach(p => {
                const li = document.createElement('li'); li.className='list-group-item'; li.textContent=p.product_name;
                li.onclick = ()=> {
                    document.getElementById('product_search').value = p.product_name;
                    list.style.display='none';
                };
                list.appendChild(li);
            });
            list.style.display = data.length ? 'block' : 'none';
        }).catch(() => {});
}

function searchClients(query) {
    if (query.length < 2) {document.getElementById('client_list').style.display='none'; return;}
    fetch('/clients/search?searchTerm='+encodeURIComponent(query), {
        headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content,'X-Requested-With':'XMLHttpRequest','Accept':'application/json'},
        credentials:'same-origin'
    })
    .then(r => r.json()).then(data => {
        const list = document.getElementById('client_list'); list.innerHTML='';
        data.forEach(c => {
            const li = document.createElement('li'); li.className='list-group-item'; li.textContent=c.name;
            li.onclick = ()=> { document.getElementById('client_search').value = c.name; list.style.display = 'none'; };
            list.appendChild(li);
        });
        list.style.display = data.length ? 'block' : 'none';
    }).catch(() => document.getElementById('client_list').style.display='none');
}

function searchChefs(query) {
    if (query.length < 2) {document.getElementById('chef_list').style.display='none'; return;}
    fetch('/chefs/search?searchTerm='+encodeURIComponent(query))
    .then(r => r.json()).then(data => {
        const list = document.getElementById('chef_list'); list.innerHTML='';
        data.forEach(u => {
            const li = document.createElement('li'); li.className='list-group-item'; li.textContent=u.name;
            li.onclick = ()=> { document.getElementById('chef_search').value = u.name; list.style.display='none'; };
            list.appendChild(li);
        });
        list.style.display = data.length ? 'block' : 'none';
    }).catch(() => document.getElementById('chef_list').style.display='none');
}

function searchClientsEdit(query) {
    if (query.length < 2) {document.getElementById('edit_client_list').style.display='none'; return;}
    fetch('/clients/search?searchTerm='+encodeURIComponent(query))
    .then(r=>r.json()).then(data=> { const list=document.getElementById('edit_client_list'); list.innerHTML='';
        data.forEach(c=>{ const li=document.createElement('li'); li.className='list-group-item'; li.textContent=c.name;
            li.onclick=()=>{ document.getElementById('edit_client').value=c.name; list.style.display='none'; };
            list.appendChild(li);
        });
        list.style.display=data.length?'block':'none';
    }).catch(()=>document.getElementById('edit_client_list').style.display='none');
}

function searchChefsEdit(query) {
    if (query.length < 2) {document.getElementById('edit_chef_list').style.display='none'; return;}
    fetch('/chefs/search?searchTerm='+encodeURIComponent(query))
    .then(r=>r.json()).then(data=> { const list=document.getElementById('edit_chef_list'); list.innerHTML='';
        data.forEach(c=>{ const li=document.createElement('li'); li.className='list-group-item'; li.textContent=c.name;
            li.onclick=()=>{ document.getElementById('edit_chef').value=c.name; list.style.display='none'; };
            list.appendChild(li);
        });
        list.style.display=data.length?'block':'none';
    }).catch(()=>document.getElementById('edit_chef_list').style.display='none');
}

function searchProductsEdit(query) {
    if (query.length < 2) {document.getElementById('edit_product_list').style.display='none'; return;}
    fetch('/products/search?searchTerm='+encodeURIComponent(query))
    .then(r=>r.json()).then(data=> { const list=document.getElementById('edit_product_list'); list.innerHTML='';
        data.forEach(p=>{ const li=document.createElement('li'); li.className='list-group-item'; li.textContent=p.product_name;
            li.onclick=()=>{ document.getElementById('edit_designation').value=p.product_name; list.style.display='none'; };
            list.appendChild(li);
        });
        list.style.display=data.length?'block':'none';
    }).catch(()=>document.getElementById('edit_product_list').style.display='none');
}

document.addEventListener('click', e => {
    const pairs = [
        ['#client_search','#client_list'],
        ['#edit_client','#edit_client_list'],
        ['#chef_search','#chef_list'],
        ['#edit_chef','#edit_chef_list'],
        ['#edit_designation','#edit_product_list']
    ];
    pairs.forEach(([inp,list])=>{
        if (!e.target.closest(inp) && !e.target.closest(list)) document.querySelector(list).style.display='none';
    });
});
</script>
@endsection
