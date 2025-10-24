<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Task::latest()->paginate(10);
        return view('tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = \App\Models\User::orderBy('name')->get();
        return view('tasks.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'departement' => 'required|string|max:255',
            'probleme' => 'required|string',
            'solution' => 'nullable|string',
            'responsable' => 'required|string|max:255',
            'service' => 'required|string|max:255',
            'date_limite' => 'required|date',
            'date_realisation' => 'nullable|date',
            'statut' => 'required|in:en_attente,en_cours,termine',
            'commentaire' => 'nullable|string'
        ]);

        Task::create($request->all());

        return redirect()->route('tasks.index')
                        ->with('success', 'Tâche créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        return view('tasks.show', compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    
    public function edit(Task $task)
    {
        $users = \App\Models\User::orderBy('name')->get();
        return view('tasks.edit', compact('task', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $request->validate([
            'departement' => 'required|string|max:255',
            'probleme' => 'required|string',
            'solution' => 'nullable|string',
            'responsable' => 'required|string|max:255',
            'service' => 'required|string|max:255',
            'date_limite' => 'required|date',
            'date_realisation' => 'nullable|date',
            'statut' => 'required|in:en_attente,en_cours,termine',
            'commentaire' => 'nullable|string'
        ]);

        $task->update($request->all());

        return redirect()->route('tasks.index')
                        ->with('success', 'Tâche mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index')
                        ->with('success', 'Tâche supprimée avec succès.');
    }
    /**
     * Afficher la page des rapports avec tous les indicateurs
     */
    public function reports()
    {
        // Récupérer toutes les statistiques
        $stats = Task::getAllStats();
        
        // Préparer les données pour le graphique par service avec statuts
        $serviceStatusData = Task::getTasksByServiceAndStatus();
        
        // Préparer les données pour les graphiques JavaScript
        $chartData = [
            'statusLabels' => array_keys($stats['tasks_by_status']),
            'statusData' => array_values($stats['tasks_by_status']),
            'serviceLabels' => array_keys($stats['tasks_by_service']),
            'serviceData' => array_values($stats['tasks_by_service']),
            'serviceStatusData' => $serviceStatusData,
        ];

        return view('tasks.reports', compact('stats', 'chartData'));
    }
}