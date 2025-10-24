<!-- main-sidebar -->
<div class="app-sidebar__overlay" data-toggle="sidebar"></div>
<aside class="app-sidebar sidebar-scroll">
    <div class="main-sidebar-header">
        <!-- Desktop Logo -->
        <a class="desktop-logo logo-light" href="{{ url('/') }}">
            <img src="{{ URL::asset('assets/img/brand/main.png') }}" class="main-logo" alt="logo">
        </a>
        <a class="desktop-logo logo-dark" href="{{ url('/') }}">
            <img src="{{ URL::asset('assets/img/brand/logo-white.png') }}" class="main-logo dark-theme" alt="logo">
        </a>

        <!-- Mobile Logo -->
        <a class="logo-icon mobile-logo icon-light" href="{{ url('/') }}">
            <img src="{{ URL::asset('assets/img/brand/favicon.png') }}" class="logo-icon" alt="logo">
        </a>
        <a class="logo-icon mobile-logo icon-dark" href="{{ url('/') }}">
            <img src="{{ URL::asset('assets/img/brand/favicon-white.png') }}" class="logo-icon dark-theme" alt="logo">
        </a>
    </div>

    <div class="main-sidemenu">
        <!-- User Info -->
        <div class="app-sidebar__user clearfix">
            <div class="dropdown user-pro-body">
                <!--<div>
                   <img alt="user-img" class="avatar avatar-xl brround" src="{{ URL::asset('assets/img/faces/6.jpg') }}">
                    <span class="avatar-status profile-status bg-green"></span>
                </div >-->
                <div class="user-info">
                    <h4 class="font-weight-semibold mt-3 mb-0">{{ Auth::user()->name }}</h4>
                    <span class="mb-0 text-muted">{{ Auth::user()->role->label ?? 'No Role Assigned' }}</span>
                </div>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <ul class="side-menu">
            {{-- Hide all menus for Agent logistique except Transfert Fabrication --}}
            @if(auth()->user()->role->label !== 'Agent logistique')
             @if(auth()->user()->role->label === 'Administrateur')
        {{-- Menu Administration --}}
        <li class="slide">
            <a class="side-menu__item" data-toggle="slide" href="#">
                <i class="fa fa-users side-menu__icon"></i>
                <span class="side-menu__label">Administration</span>
                <i class="angle fe fe-chevron-down"></i>
            </a>
            <ul class="slide-menu">
                <li><a class="slide-item" href="{{ route('list-users') }}">Utilisateurs</a></li>
                <li><a class="slide-item" href="{{ route('roles') }}">Rôles</a></li>
                <li><a class="slide-item" href="#">Permissions</a></li>
                <li><a class="slide-item" href="{{ route('backups.index') }}">Sauvegardes</a></li>
                <li><a class="slide-item" href="{{ route('rebut-hors-prod.index') }}">Rebut Hors Production</a></li>
                <li><a class="slide-item" href="{{ route('unified-rebut.index') }}">Rebut Unifiés</a></li>
            </ul>
        </li>

        {{-- Menu Éléments d'Entrée --}}
        <li class="slide">
            <a class="side-menu__item" data-toggle="slide" href="#">
                <i class="fa fa-archive side-menu__icon"></i>
                <span class="side-menu__label">Éléments d'Entrée</span>
                <i class="angle fe fe-chevron-down"></i>
            </a>
            <ul class="slide-menu">
                <li><a class="slide-item" href="{{ route('clients.index') }}">Clients</a></li>
                <li><a class="slide-item" href="/default-entries">List des Défauts</a></li>
                <li><a class="slide-item" href="{{ route('chaine.index') }}">Chaines</a></li>
                <li><a class="slide-item" href="{{ route('products.index') }}">Produits</a></li>
                <li><a class="slide-item" href="{{ route('data_import.index') }}">Importation (Odoo)</a></li>
            </ul>
        </li>

    @elseif(auth()->user()->role->label === 'Planificatrice')

        {{-- Menu Éléments d'Entrée pour Planificatrice --}}
        <li class="slide">
            <a class="side-menu__item" data-toggle="slide" href="#">
                <i class="fa fa-archive side-menu__icon"></i>
                <span class="side-menu__label">Éléments d'Entrée</span>
                <i class="angle fe fe-chevron-down"></i>
            </a>
            <ul class="slide-menu">
                <li><a class="slide-item" href="{{ route('clients.index') }}">Clients</a></li>
            </ul>
        </li>

    @elseif(auth()->user()->role->label === 'Responsable MagasinPF')

        {{-- Menu Éléments d'Entrée pour Responsable MagasinPF --}}
        <li class="slide">
            <a class="side-menu__item" data-toggle="slide" href="#">
                <i class="fa fa-archive side-menu__icon"></i>
                <span class="side-menu__label">Éléments d'Entrée</span>
                <i class="angle fe fe-chevron-down"></i>
            </a>
            <ul class="slide-menu">
                <li><a class="slide-item" href="{{ route('products.index') }}">Produits</a></li>
            </ul>
        </li>

    @endif

            
            
            @if(auth()->check() && in_array(auth()->user()->role->label, ['Administrateur', 'Chef de Chaine','Planificatrice']))

                <li class="slide">
                    <a class="side-menu__item" data-toggle="slide" href="#">
                        <i class="fa fa-calendar side-menu__icon"></i>
                        <span class="side-menu__label">Planning</span>
                        <i class="angle fe fe-chevron-down"></i>
                    </a>
                    <ul class="slide-menu">
                        <li>
                            <a class="slide-item {{ request()->routeIs('planning.index') ? 'active' : '' }}" href="{{ route('planning.index') }}">
                                Commandes
                            </a>
                        </li>
                        <li>
                            <a class="slide-item {{ request()->routeIs('planning.gantt') ? 'active' : '' }}" href="{{ route('planning.gantt') }}">
                                Planning Gantt
                            </a>
                        </li>
                        <li>
                            <a class="slide-item {{ request()->routeIs('fabrication.comparison-sale-order') ? 'active' : '' }}" href="{{ route('fabrication.comparison-sale-order') }}">
                                Rapport Commande
                            </a>
                        </li>
                        <li>
                            <a class="slide-item {{ request()->routeIs('component-changes.index') ? 'active' : '' }}" href="{{ route('component-changes.index') }}">
                                Déclaration Composant
                            </a>
                        </li>
                        <li>
                            <a class="slide-item {{ request()->routeIs('conformity-details.index') ? 'active' : '' }}" href="{{ route('conformity-details.index') }}">
                                Rapport Rebut
                            </a>
                        </li>
                    </ul>
                </li>

            @endif


           
              <!-- Fabrication Access -->
            @if(auth()->check() && in_array(auth()->user()->role->label, ['Administrateur', 'Chef de Chaine', 'Agent Qualité','Planificatrice']))

                <li class="slide">
                    <a class="side-menu__item" data-toggle="slide" href="#">
                        <i class="fa fa-industry side-menu__icon"></i>
                        <span class="side-menu__label">Atelier Assemblage</span>
                        <i class="angle fe fe-chevron-down"></i>
                    </a>
                    <ul class="slide-menu">
                        @if(in_array(auth()->user()->role->label, ['Chef de Chaine', 'Administrateur']))
                            <li>
                                <a class="slide-item {{ request()->routeIs('fab_orders.index') ? 'active' : '' }}" href="{{ route('fab_orders.index') }}">
                                    Ordre de Fabrication
                                </a>
                            </li>
                        {{-- Rôle Planificatrice et Chef de Chaine peuvent voir Déclaration de Fabrication --}}
                        @if(in_array(auth()->user()->role->label, ['Chef de Chaine', 'Administrateur', 'Planificatrice']))
                            <li>
                                <a class="slide-item {{ request()->routeIs('fab_chain.index') ? 'active' : '' }}" href="{{ route('fab_chain.index') }}">
                                    Déclaration de Fabrication
                                </a>
                            </li>
                        @endif
                        @endif
                        @if(in_array(auth()->user()->role->label, ['Agent Qualité', 'Administrateur']))
                            <li>
                                <a class="slide-item {{ request()->routeIs('quality.index') ? 'active' : '' }}" href="{{ route('quality.index') }}">
                                    Déclaration Défaut
                                </a>
                            </li>
                        @endif
                        @if(in_array(auth()->user()->role->label, ['Chef de Chaine', 'Administrateur']))
                            <li>
                                <a class="slide-item {{ request()->routeIs('suiver-fabrication') ? 'active' : '' }}" href="{{ route('suiver-fabrication') }}">
                                    Suivi Journalier
                                </a>
                            </li>
                        
                            <li>
                                <a class="slide-item {{ request()->routeIs('fabrication.comparison') ? 'active' : '' }}" href="{{ route('fabrication.comparison') }}">
                                    Rapport Fabrication
                                </a>
                            </li>
                             <li>
                                <a class="slide-item {{ request()->routeIs('fabrication.report') ? 'active' : '' }}" href="{{ route('fabrication.report') }}">
                                    <i class="fa fa-chart-bar me-2"></i>
                                    Rapport Détaillé
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>

            @endif


     
              <!-- Reporting Section ( Only) -->
            @if(auth()->check() && in_array(auth()->user()->role->label, ['Administrateur', 'Chef de Chaine', 'Responsable Magasin', 'Responsable MagasinPF','Planificatrice']))

                <li class="slide">
                    <a class="side-menu__item" data-toggle="slide" href="#">
                        <i class="fa fa-print side-menu__icon"></i>
                        <span class="side-menu__label">Sérigraphie</span>
                        <i class="angle fe fe-chevron-down"></i>
                    </a>
                    <ul class="slide-menu">
                        {{-- Responsable Magasin ou Admin --}}
                        @if(in_array(auth()->user()->role->label, ['Responsable Magasin', 'Administrateur']))
                            <li>
                                <a class="slide-item {{ request()->routeIs('ofplanning.index') ? 'active' : '' }}" href="{{ route('ofplanning.index') }}">
                                    Ordre de pré-fabrication
                                </a>
                            </li>
                            <li>
                                <a class="slide-item {{ request()->routeIs('ofplanning.supchain') ? 'active' : '' }}" href="{{ route('ofplanning.supchain') }}">
                                    Planning Magasin
                                </a>
                            </li>
                        @endif

                        {{-- Responsable MagasinPF ou Admin --}}
                        @if(in_array(auth()->user()->role->label, ['Responsable MagasinPF', 'Administrateur']))
                            <li>
                                <a class="slide-item {{ request()->routeIs('ofplanning.cerigmp') ? 'active' : '' }}" href="{{ route('ofplanning.cerigmp') }}">
                                    Planning Sérigraphie
                                </a>
                            </li>
                            <li>
                                <a class="slide-item {{ request()->routeIs('serigraphie.index') ? 'active' : '' }}" href="{{ route('serigraphie.index') }}">
                                    Déclaration Sérigraphie
                                </a>
                            </li>
                        @endif
                        {{-- Planificatrice uniquement peut voir Déclaration Sérigraphie --}}
                        @if(auth()->user()->role->label === 'Planificatrice')
                            <li>
                                <a class="slide-item {{ request()->routeIs('serigraphie.index') ? 'active' : '' }}" href="{{ route('serigraphie.index') }}">
                                    Déclaration Sérigraphie
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>

            @endif


                @if(auth()->check() && in_array(auth()->user()->role->label, ['Administrateur','Responsable MagasinPF','Chef d\'equipe PF', 'Responsable transport','Planificatrice']))
            <li class="slide">
                <a class="side-menu__item" data-toggle="slide" href="#">
                    <i class="fa fa-boxes side-menu__icon"></i>
                    <span class="side-menu__label">Packing List</span>
                    <i class="angle fe fe-chevron-down"></i>
                </a>
                <ul class="slide-menu">
                    @if(in_array(auth()->user()->role->label, ['Administrateur','Responsable MagasinPF', 'Responsable transport','Planificatrice']))
                        <li>
                            <a class="slide-item {{ request()->routeIs('packing-lists.index') ? 'active' : '' }}" href="{{ route('packing-lists.index') }}">
                                Packing List
                            </a>
                        </li>
                    @endif

                    @if(auth()->user()->role->label === 'Chef d\'equipe PF' || in_array(auth()->user()->role->label, ['Administrateur','Responsable MagasinPF','Responsable transport','Planificatrice']))
                        <li>
                            <a class="slide-item {{ request()->routeIs('packing-progression.index') ? 'active' : '' }}" href="{{ route('packing-progression.index') }}">
                                Préparation
                            </a>
                        </li>
                    @endif

                    @if(auth()->user()->role->label === 'Chef d\'equipe PF' ||in_array(auth()->user()->role->label, ['Administrateur','Responsable MagasinPF','Responsable transport']))
                        <li>
                            <a class="slide-item {{ request()->routeIs('packing-logistique.index') ? 'active' : '' }}" href="{{ route('packing-logistique.index') }}">
                                Fiche Logistique
                            </a>
                        </li>
                    @endif
                </ul>
            </li>
        @endif
         @if(auth()->check() && in_array(auth()->user()->role->label, ['Administrateur','Responsable MagasinPF','Chef d\'equipe PF','Planificatrice','Chef de Production']))
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="#">
            <i class="fa fa-cogs side-menu__icon"></i> 
            <span class="side-menu__label">Reception PF</span>
            <i class="angle fe fe-chevron-down"></i>
        </a>
        <ul class="slide-menu">
            <li>
                <a class="slide-item" href="{{ route('production-sheet.index') }}">
                    Fiche de Production
                </a>

            </li>
            <li>
                <a class="slide-item" href="javascript:void(0)">
                    Bon Atelier
                </a>
            </li>
            <li>
                <a class="slide-item" href="javascript:void(0)">
                    Bon de Sortie
                </a>
            </li>
        </ul>
    </li>
@endif

@if(auth()->check() && auth()->user()->role->label === 'Administrateur')
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="#">
            <i class="fa fa-spray-can side-menu__icon"></i>
            <span class="side-menu__label">Laquage</span>
            <i class="angle fe fe-chevron-down"></i>
        </a>
        <ul class="slide-menu">
            <li>
                <a class="slide-item {{ request()->routeIs('laquage.index') ? 'active' : '' }}" href="{{ route('laquage.index') }}">
                    Création des ordres
                </a>
            </li>
            <li>
                <a class="slide-item {{ request()->routeIs('declaration-laquage.index') ? 'active' : '' }}" href="{{ route('declaration-laquage.index') }}">
                    Déclaration Laquage
                </a>
            </li>
             <li>
                <a class="slide-item {{ request()->routeIs('laquage-rebut.index') ? 'active' : '' }}" href="{{ route('laquage-rebut.index') }}">
                    Déclaration Rebut
                </a>
            </li>
          
        </ul>
    </li>
@endif
@endif {{-- End of condition to hide menus for specific roles --}}

{{-- Transfert Fabrication - For specific roles (moved outside exclusion) --}}
@if(auth()->check() && (in_array(auth()->user()->role->id, [1, 14]) || auth()->user()->role->label === 'Agent logistique'|| auth()->user()->role->label === 'Agent magasin'|| auth()->user()->role->label === 'Responsable MagasinPF'))
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="#">
            <i class="fa fa-exchange-alt side-menu__icon"></i>
            <span class="side-menu__label"> Transfert Fabrication</span>
            <i class="angle fe fe-chevron-down"></i>
        </a>
        <ul class="slide-menu">
            <li>
                <a class="slide-item {{ request()->routeIs('transfert-fabrication.index') ? 'active' : '' }}" href="{{ route('transfert-fabrication.index') }}">
                    <i class="fa fa-list-ul me-2"></i>
                    Gestion des Transferts
                </a>
            </li>
            <li>
                <a class="slide-item {{ request()->routeIs('transfert-fabrication.rapport') ? 'active' : '' }}" href="{{ route('transfert-fabrication.rapport') }}">
                    <i class="fa fa-chart-line me-2"></i>
                    Rapport Fabrication
                </a>
            </li>
        </ul>
    </li>
@endif




<!-- Task Management Section - Accessible à tous les rôles except Agent logistique -->
@if(auth()->user()->role->label !== 'Agent logistique')
<li class="slide">
    <a class="side-menu__item" data-toggle="slide" href="#">
        <i class="fa fa-tasks side-menu__icon"></i>
        <span class="side-menu__label">Gestion des Tâches</span>
        <i class="angle fe fe-chevron-down"></i>
    </a>
    <ul class="slide-menu">
        <li>
            <a class="slide-item {{ request()->routeIs('tasks.index') ? 'active' : '' }}" href="{{ route('tasks.index') }}">
                Plan d'action
            </a>
        </li>
        <li>
            <a class="slide-item {{ request()->routeIs('tasks.reports') ? 'active' : '' }}" href="{{ route('tasks.reports') }}">
                Rapport
            </a>
        </li>
    </ul>
</li>
@endif



        </ul>
    </div>
</aside>
<!-- End Main Sidebar -->
<style>
    .side-menu__item.active {
        color: blue !important;
        font-weight: bold;
    }
    
    /* Add these styles to fix the sidebar scrolling issue */
    .main-sidemenu {
        margin-top: 70px;
        height: calc(100vh - 70px);
        overflow-y: auto;
        overflow-x: hidden;
    }
    
    /* Ensure the aside element has a fixed height */
    .app-sidebar {
        height: 100vh;
        overflow: hidden;
    }
</style>
