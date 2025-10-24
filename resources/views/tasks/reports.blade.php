@extends('layouts.master')

@section('css')
<style>
    .kpi-card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        text-align: center;
        margin-bottom: 20px;
    }
    .kpi-number {
        font-size: 2.5rem;
        font-weight: bold;
        margin: 10px 0;
    }
    .kpi-label {
        color: #666;
        font-size: 0.9rem;
        text-transform: uppercase;
    }
    .kpi-completion { color: #28a745; }
    .kpi-overdue { color: #dc3545; }
    .kpi-total { color: #007bff; }
    .kpi-active { color: #ffc107; }
    
    .chart-container {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        margin-bottom: 20px;
        height: 400px; /* Hauteur fixe */
    }
    .chart-title {
        font-size: 1.2rem;
        font-weight: bold;
        margin-bottom: 15px;
        color: #333;
    }
    .chart-canvas {
        position: relative;
        height: 300px !important; /* Hauteur fixe pour les canvas */
        width: 100% !important;
    }
    .overdue-list {
        max-height: 300px;
        overflow-y: auto;
    }
    .table-responsive {
        border-radius: 8px;
    }
    
    /* Styles pour l'impression/export PDF */
    @media print {
        .no-print {
            display: none !important;
        }
        
        .pdf-header {
            display: block !important;
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #1e4d72;
            padding-bottom: 20px;
        }
        
        .pdf-logo {
            max-height: 80px;
            margin-bottom: 10px;
        }
        
        .pdf-title {
            font-size: 24px;
            font-weight: bold;
            color: #1e4d72;
            margin: 0;
        }
        
        .pdf-subtitle {
            font-size: 14px;
            color: #666;
            margin: 5px 0 0 0;
        }
        
        .pdf-date {
            font-size: 12px;
            color: #888;
            margin-top: 10px;
        }
        
        .kpi-card {
            break-inside: avoid;
            margin-bottom: 15px;
            border: 1px solid #ddd;
        }
        
        .chart-container {
            break-inside: avoid;
            margin-bottom: 20px;
            border: 1px solid #ddd;
        }
        
        .page-break {
            page-break-before: always;
        }
        
        body {
            font-size: 12px;
        }
        
        .breadcrumb-header {
            display: none;
        }
    }
    
    .pdf-header {
        display: none;
    }
</style>
@endsection

@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <h4 class="content-title mb-0">📊 Rapports Plan d'action</h4>
    </div>
    <div>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary no-print">← Retour à la liste</a>
        <button class="btn btn-success no-print" onclick="exportToPDF()">📄 Export PDF</button>
    </div>
</div>
@endsection

@section('content')
<!-- En-tête PDF (visible seulement à l'impression) -->
<div class="pdf-header">
    <img src="{{ URL::asset('assets/img/brand/main.png') }}" alt="PC Design Logo" class="pdf-logo">
    <h1 class="pdf-title">PC DESIGN</h1>
    <p class="pdf-subtitle">PERFUMES & COSMETICS</p>
    <h2 style="margin-top: 20px; color: #1e4d72;">Rapport Plan d'action</h2>
    <p class="pdf-date">Généré le {{ \Carbon\Carbon::now()->format('d/m/Y à H:i') }}</p>
</div>

<!-- Section 1: Cartes KPI -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-label">Total des Tâches</div>
            <div class="kpi-number kpi-total">{{ $stats['total_tasks'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-label">Taux de Completion</div>
            <div class="kpi-number kpi-completion">{{ $stats['completion_rate'] }}%</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-label">Tâches en Retard</div>
            <div class="kpi-number kpi-overdue">{{ $stats['overdue_count'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-label">Tâches Actives</div>
            <div class="kpi-number kpi-active">
                {{ ($stats['tasks_by_status']['en_attente'] ?? 0) + ($stats['tasks_by_status']['en_cours'] ?? 0) }}
            </div>
            <small>En attente + En cours</small>
        </div>
    </div>
</div>

<!-- Section 2: Graphiques de répartition -->
<div class="row mb-4">
    <!-- Tâches par Statut -->
    <div class="col-md-6">
        <div class="chart-container">
            <div class="chart-title">🔄 Répartition par Statut</div>
            <canvas id="statusChart" class="chart-canvas"></canvas>
        </div>
    </div>
    
    <!-- Tâches par Service -->
    <div class="col-md-6">
        <div class="chart-container">
            <div class="chart-title">🏢 Répartition par Service</div>
            <canvas id="serviceChart" class="chart-canvas"></canvas>
        </div>
    </div>
</div>

<!-- Section 3: Tâches en retard -->
@if($stats['overdue_count'] > 0)
<div class="page-break"></div>
<div class="row">
    <div class="col-12">
        <div class="chart-container">
            <div class="chart-title">⚠️ Tâches en Retard ({{ $stats['overdue_count'] }})</div>
            <div class="overdue-list">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Département</th>
                                <th>Problème</th>
                                <th>Responsable</th>
                                <th>Date Limite</th>
                                <th>Retard (jours)</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stats['overdue_tasks'] as $task)
                            <tr>
                                <td>{{ $task->departement }}</td>
                                <td>{{ Str::limit($task->probleme, 50) }}</td>
                                <td>{{ $task->responsable }}</td>
                                <td>{{ $task->date_limite->format('d/m/Y') }}</td>
                                <td class="text-danger font-weight-bold">
                                    {{ \Carbon\Carbon::now()->diffInDays($task->date_limite) }} j
                                </td>
                                <td>
                                    <span class="badge badge-{{ $task->statut == 'en_cours' ? 'warning' : 'secondary' }}">
                                        {{ ucfirst(str_replace('_', ' ', $task->statut)) }}
                                    </span>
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
@else
<div class="row">
    <div class="col-12">
        <div class="chart-container text-center">
            <div class="chart-title">✅ Aucune tâche en retard</div>
            
        </div>
    </div>
</div>
@endif

<!-- Pied de page PDF (visible seulement à l'impression) -->
<div style="display: none;" class="pdf-footer">
    <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd; font-size: 10px; color: #666;">
        <p>PC Design - Perfumes & Cosmetics | Rapport Plan d'action | Page <span class="page-number"></span></p>
        <p>{{ \Carbon\Carbon::now()->format('d/m/Y à H:i') }}</p>
    </div>
</div>
@endsection

@section('js')
<!-- Chart.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
<!-- Chart.js DataLabels Plugin -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/chartjs-plugin-datalabels/2.2.0/chartjs-plugin-datalabels.min.js"></script>

<script>
// Enregistrer le plugin datalabels
Chart.register(ChartDataLabels);

// Données des graphiques depuis PHP
const chartData = @json($chartData);
console.log('Chart Data:', chartData); // Debug

// Configuration des couleurs - Alignées avec les badges de statut
const colors = {
    // Couleurs correspondant aux badges de statut de votre interface
    en_attente: '#6c757d',    // gris (badge-secondary)
    en_cours: '#ffc107',      // jaune/orange (badge-warning) 
    termine: '#28a745',       // vert (badge-success)
    primary: '#007bff',
    info: '#17a2b8'
};

// Vérifier que les données existent
if (chartData.statusLabels && chartData.statusLabels.length > 0) {
    // 1. Graphique Tâches par Statut (Pie Chart)
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: chartData.statusLabels.map(label => {
                const labels = {
                    'en_attente': 'En attente',
                    'en_cours': 'En cours', 
                    'termine': 'Terminé'
                };
                return labels[label] || label;
            }),
            datasets: [{
                data: chartData.statusData,
                backgroundColor: chartData.statusLabels.map(status => {
                    // Utiliser les couleurs correspondant aux badges
                    return colors[status] || '#6c757d';
                }),
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((value / total) * 100).toFixed(1);
                            return `${label}: ${value} (${percentage}%)`;
                        }
                    }
                },
                datalabels: {
                    display: true,
                    color: 'white',
                    font: {
                        weight: 'bold',
                        size: 14
                    },
                    formatter: function(value, context) {
                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = ((value / total) * 100).toFixed(1);
                        return value + '\n(' + percentage + '%)';
                    }
                }
            }
        }
    });
} else {
    // Afficher un message si pas de données
    document.getElementById('statusChart').parentElement.innerHTML = 
        '<div class="chart-title">🔄 Répartition par Statut</div><p class="text-center text-muted">Aucune donnée disponible</p>';
}

// 2. Graphique Tâches par Service (Stacked Bar Chart)
if (chartData.serviceStatusData && Object.keys(chartData.serviceStatusData).length > 0) {
    const serviceCtx = document.getElementById('serviceChart').getContext('2d');
    
    // Préparer les données pour le graphique empilé
    const services = Object.keys(chartData.serviceStatusData);
    const enAttenteData = services.map(service => chartData.serviceStatusData[service].en_attente || 0);
    const enCoursData = services.map(service => chartData.serviceStatusData[service].en_cours || 0);
    const termineData = services.map(service => chartData.serviceStatusData[service].termine || 0);
    
    new Chart(serviceCtx, {
        type: 'bar',
        data: {
            labels: services,
            datasets: [
                {
                    label: 'En attente',
                    data: enAttenteData,
                    backgroundColor: colors.en_attente,
                    borderColor: colors.en_attente,
                    borderWidth: 1
                },
                {
                    label: 'En cours',
                    data: enCoursData,
                    backgroundColor: colors.en_cours,
                    borderColor: colors.en_cours,
                    borderWidth: 1
                },
                {
                    label: 'Terminé',
                    data: termineData,
                    backgroundColor: colors.termine,
                    borderColor: colors.termine,
                    borderWidth: 1
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    callbacks: {
                        title: function(context) {
                            return 'Service: ' + context[0].label;
                        },
                        label: function(context) {
                            return context.dataset.label + ': ' + context.parsed.y;
                        },
                        footer: function(tooltipItems) {
                            let total = 0;
                            tooltipItems.forEach(function(tooltipItem) {
                                total += tooltipItem.parsed.y;
                            });
                            return 'Total: ' + total;
                        }
                    }
                }
            },
            scales: {
                x: {
                    stacked: true,
                    ticks: {
                        maxRotation: 45
                    }
                },
                y: {
                    stacked: true,
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
} else {
    document.getElementById('serviceChart').parentElement.innerHTML = 
        '<div class="chart-title">🏢 Répartition par Service</div><p class="text-center text-muted">Aucune donnée disponible</p>';
}

// Fonction d'export PDF améliorée
function exportToPDF() {
    // Masquer les éléments non nécessaires pour l'impression
    const noprint = document.querySelectorAll('.no-print');
    noprint.forEach(el => el.style.display = 'none');
    
    // Afficher l'en-tête PDF
    const pdfHeader = document.querySelector('.pdf-header');
    if (pdfHeader) {
        pdfHeader.style.display = 'block';
    }
    
    // Afficher le pied de page PDF
    const pdfFooter = document.querySelector('.pdf-footer');
    if (pdfFooter) {
        pdfFooter.style.display = 'block';
    }
    
    // Configurer l'impression
    const originalTitle = document.title;
    document.title = `Rapport_Task_Management_${new Date().toISOString().slice(0,10)}`;
    
    // Options d'impression
    window.print();
    
    // Restaurer l'état original après impression
    setTimeout(() => {
        noprint.forEach(el => el.style.display = '');
        if (pdfHeader) pdfHeader.style.display = 'none';
        if (pdfFooter) pdfFooter.style.display = 'none';
        document.title = originalTitle;
    }, 1000);
}
</script>
@endsection