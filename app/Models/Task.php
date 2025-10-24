<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Task extends Model
{
    use HasFactory;

    // Indiquer la table associée à ce modèle (optionnel si le nom de la table est au pluriel et suit les conventions Laravel)
    protected $table = 'tasks';

    // Les champs qui peuvent être assignés en masse
    protected $fillable = [
        'departement',
        'probleme',
        'solution',
        'responsable',
        'service',
        'date_limite',
        'date_realisation',
        'statut',
        'commentaire'
    ];

    // Conversion automatique des dates
    protected $casts = [
        'date_limite' => 'date',
        'date_realisation' => 'date',
    ];

    // ===============================
    // MÉTHODES POUR LES STATISTIQUES
    // ===============================

    /**
     * 1. Obtenir le nombre total de tâches par statut
     */
    public static function getTasksByStatus()
    {
        return self::selectRaw('statut, COUNT(*) as total')
                   ->groupBy('statut')
                   ->pluck('total', 'statut')
                   ->toArray();
    }

    /**
     * 2. Obtenir le nombre de tâches par service
     */
    public static function getTasksByService()
    {
        return self::selectRaw('service, COUNT(*) as total')
                   ->groupBy('service')
                   ->orderBy('total', 'desc')
                   ->pluck('total', 'service')
                   ->toArray();
    }

    /**
     * 2.1. Obtenir le nombre de tâches par service ET par statut (pour graphique empilé)
     */
    public static function getTasksByServiceAndStatus()
    {
        $data = self::selectRaw('service, statut, COUNT(*) as total')
                   ->groupBy('service', 'statut')
                   ->get();

        $result = [];
        $services = [];
        
        // Organiser les données par service
        foreach ($data as $item) {
            $service = $item->service;
            $statut = $item->statut;
            $total = $item->total;
            
            if (!isset($result[$service])) {
                $result[$service] = [
                    'en_attente' => 0,
                    'en_cours' => 0,
                    'termine' => 0
                ];
            }
            
            $result[$service][$statut] = $total;
            $services[] = $service;
        }
        
        // S'assurer que tous les services ont toutes les données de statut
        foreach (array_unique($services) as $service) {
            if (!isset($result[$service])) {
                $result[$service] = [
                    'en_attente' => 0,
                    'en_cours' => 0,
                    'termine' => 0
                ];
            }
        }
        
        return $result;
    }

    /**
     * 3. Calculer le taux de completion (tâches terminées / total)
     */
    public static function getCompletionRate()
    {
        $total = self::count();
        if ($total == 0) return 0;
        
        $completed = self::where('statut', 'termine')->count();
        return round(($completed / $total) * 100, 1);
    }

    /**
     * 4. Obtenir les tâches en retard
     */
    public static function getOverdueTasks()
    {
        return self::where('date_limite', '<', Carbon::now()->toDateString())
                   ->whereIn('statut', ['en_attente', 'en_cours'])
                   ->get();
    }

    /**
     * 4.1. Compter les tâches en retard
     */
    public static function getOverdueTasksCount()
    {
        return self::where('date_limite', '<', Carbon::now()->toDateString())
                   ->whereIn('statut', ['en_attente', 'en_cours'])
                   ->count();
    }

    /**
     * Obtenir toutes les statistiques en une fois
     */
    public static function getAllStats()
    {
        return [
            'total_tasks' => self::count(),
            'tasks_by_status' => self::getTasksByStatus(),
            'tasks_by_service' => self::getTasksByService(),
            'completion_rate' => self::getCompletionRate(),
            'overdue_count' => self::getOverdueTasksCount(),
            'overdue_tasks' => self::getOverdueTasks(),
        ];
    }
}