<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Planning;
use Illuminate\Support\Facades\DB;

class PlanningController extends Controller
{
    public function getSaleOrders(Request $request)
    {
        $client_id = $request->input('client_id');

        $saleOrders = \App\Models\Planning::where('Client_id', $client_id)
            ->select('id', 'N_commande as sale_order_id') // make sure N_commande has values
            ->distinct()
            ->get();

        return response()->json($saleOrders);
    }

   /* public function ganttFabOrders()
    {
        // Get valid N_commande values
        $validOrderIds = DB::table('planning')->pluck('N_commande')->toArray();

        // Get fab orders that match
        $fabOrders = DB::table('fab_orders')
            ->whereIn('saleOrderId', $validOrderIds)
            ->get();

        $tasks = [];
        $grouped = [];

        // Step 1: Create parent project for each saleOrderId
        foreach ($fabOrders->groupBy('saleOrderId') as $orderId => $group) {
            $tasks[] = [
                'id' => 'proj_' . $orderId,
                'text' => 'Order #' . $orderId,
                'type' => 'project',
                'open' => true
            ];

            // Step 2: Add lines under each project
            foreach ($group as $index => $fabOrder) {
                $tasks[] = [
                    'id' => $fabOrder->id,
                    'text' => $fabOrder->description ?? "Line #" . ($index + 1),
                    'parent' => 'proj_' . $orderId
                    // No start_date / end_date
                ];
            }
        }

        return response()->json([
            "data" => $tasks
        ]);
    }*/
    public function ganttFabOrders()
    {
        // Fetch all planning records as project tasks with client information
        $planningRecords = \App\Models\Planning::with('client')
            ->orderBy('date_debut')
            ->get()
            ->keyBy('N_commande');

        // Fetch all fab_orders related to planning
        $fabOrders = DB::table('fab_orders')
            ->select([
                'fab_orders.*',
                'clients.name as client_name',
                'chaine.Num_chaine as chaine_name'
            ])
            ->leftJoin('clients', 'fab_orders.client_id', '=', 'clients.id')
            ->leftJoin('chaine', 'fab_orders.chaineID', '=', 'chaine.id')
            ->whereIn('saleOrderId', $planningRecords->keys())
            ->get()
            ->groupBy('saleOrderId');

        $tasks = [];
        $links = [];
        $linkId = 1;

        foreach ($planningRecords as $commande => $planning) {
            $projectId = 'proj_' . str_replace(['/', ' ', '.'], '_', $commande);
            $clientName = $planning->client ? $planning->client->name : 'Client non spécifié';
            
            // Calculate progress based on the ratio of fabricated quantities to planned quantities
            $totalPlannedQty = 0;
            $totalFabricatedQty = 0;

            if (isset($fabOrders[$commande])) {
                foreach ($fabOrders[$commande] as $fab) {
                    // Accumulate planned quantities
                    $totalPlannedQty += ($fab->Pf_Qty ?? 0) + ($fab->Set_qty ?? 0) + ($fab->Tester_qty ?? 0);
                    
                    // Get fabrication records for this OF to accumulate fabricated quantities
                    $fabricationRecords = DB::table('fabrication')
                        ->where('OFID', $fab->OFID)
                        ->select(
                            DB::raw('SUM(Pf_Qty) as fabrication_Pf_Qty'),
                            DB::raw('SUM(Set_qty) as fabrication_Set_qty'),
                            DB::raw('SUM(Tester_qty) as fabrication_Tester_qty')
                        )
                        ->first();
                        
                    if ($fabricationRecords) {
                        $totalFabricatedQty += ($fabricationRecords->fabrication_Pf_Qty ?? 0) + 
                                              ($fabricationRecords->fabrication_Set_qty ?? 0) + 
                                              ($fabricationRecords->fabrication_Tester_qty ?? 0);
                    }
                }
            }

            // Calculate progress ratio (prevent division by zero)
            $progress = ($totalPlannedQty > 0) ? min(100, $totalFabricatedQty / $totalPlannedQty * 100) : 0;

            // Normalize dates to be just Y-m-d without time
            $startDate = $planning->date_debut ? date('Y-m-d', strtotime($planning->date_debut)) : null;
            $endDate = $planning->date_fin ? date('Y-m-d', strtotime($planning->date_fin)) : null;
            $datePlanif = $planning->date_Planif ? date('Y-m-d', strtotime($planning->date_Planif)) : null;

            // Parent task (from planning) - This represents the Commande
            $tasks[] = [
                'id' => $projectId,
                'text' => $commande,
                'type' => 'project',
                'open' => false,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'progress' => $progress / 100, // Convert percentage to decimal for Gantt chart
                'duration' => $startDate && $endDate ? 
                    ceil((strtotime($endDate) - strtotime($startDate)) / (60 * 60 * 24)) : null,
                'instruction' => $planning->Instruction,
                'client_name' => $clientName,
                'date_planif' => $datePlanif
            ];

            // Add related fab_order lines (if any)
            $prevTaskId = null;
            
            if (isset($fabOrders[$commande])) {
                foreach ($fabOrders[$commande] as $fab) {
                    $taskId = 'task_' . $fab->id;
                    
                    // Ensure all dates are Y-m-d format without time
                    $taskStartDate = $startDate; // Always use parent start date
                    $taskEndDate = $fab->End_Prod ? date('Y-m-d', strtotime($fab->End_Prod)) : null;
                    
                    // Flag to track if this is a task without dates
                    $hasDates = !empty($taskEndDate);
                    
                    // Calculate progress for this task based on quantities rather than status
                    $totalPlannedQty = ($fab->Pf_Qty ?? 0) + ($fab->Set_qty ?? 0) + ($fab->Tester_qty ?? 0);
                    $totalFabricatedQty = 0;

                    // Get fabrication records for this OF to calculate actual quantities produced
                    $fabricationRecords = DB::table('fabrication')
                        ->where('OFID', $fab->OFID)
                        ->select(
                            DB::raw('SUM(Pf_Qty) as fabrication_Pf_Qty'),
                            DB::raw('SUM(Set_qty) as fabrication_Set_qty'),
                            DB::raw('SUM(Tester_qty) as fabrication_Tester_qty')
                        )
                        ->first();

                    if ($fabricationRecords) {
                        $totalFabricatedQty = ($fabricationRecords->fabrication_Pf_Qty ?? 0) + 
                                              ($fabricationRecords->fabrication_Set_qty ?? 0) + 
                                              ($fabricationRecords->fabrication_Tester_qty ?? 0);
                    }

                    // Calculate progress as ratio of fabricated to planned quantities (prevent division by zero)
                    if ($totalPlannedQty > 0) {
                        $taskProgress = min(1, $totalFabricatedQty / $totalPlannedQty); // Cap at 100%
                    } else {
                        // Fallback to status-based progress if no quantities are planned
                        if ($fab->Statut_of === 'Réalisé') {
                            $taskProgress = 1; // 100%
                        } else if ($fab->Statut_of === 'En cours') {
                            $taskProgress = 0.5; // 50%
                        } else {
                            $taskProgress = 0; // 0%
                        }
                    }
                    
                    // This represents an OF under the Commande
                    $tasks[] = [
                        'id' => $taskId,
                        'text' => $fab->OFID,
                        'parent' => $projectId,
                        'start_date' => $taskStartDate,
                        'end_date' => $taskEndDate,
                        'has_dates' => $hasDates,
                        'duration' => ($hasDates && $taskStartDate && $taskEndDate) ? 
                            ceil((strtotime($taskEndDate) - strtotime($taskStartDate)) / (60 * 60 * 24)) : null,
                        'progress' => $taskProgress,
                        'status' => $fab->Statut_of ?? 'Non défini',
                        'chaine' => $fab->chaine_name ?? 'Non assigné',
                        'client_name' => $clientName,
                        'product_name' => $fab->prod_name ?? 'Non spécifié',
                        'instruction' => $fab->instruction ?? '',
                        'comment' => $fab->comment ?? '',
                        'pf_qty' => $fab->Pf_Qty ?? 0,
                        'set_qty' => $fab->Set_qty ?? 0,
                        'tester_qty' => $fab->Tester_qty ?? 0,
                        'fabricated_pf_qty' => $fabricationRecords->fabrication_Pf_Qty ?? 0,
                        'fabricated_set_qty' => $fabricationRecords->fabrication_Set_qty ?? 0,
                        'fabricated_tester_qty' => $fabricationRecords->fabrication_Tester_qty ?? 0
                    ];
                    
                    // Create links between consecutive tasks (finish-to-start)
                    if ($prevTaskId) {
                        $links[] = [
                            'id' => $linkId++,
                            'source' => $prevTaskId,
                            'target' => $taskId,
                            'type' => '0' // 0 = finish-to-start
                        ];
                    }
                    
                    $prevTaskId = $taskId;
                }
            }
        }

        return response()->json([
            'data' => $tasks,
            'links' => $links
        ]);
    }

    public function addplanning()
    {
        $clients = Client::all();
        $plannings = Planning::with('client')->latest()->get();

        return view('planning.add', compact('clients', 'plannings'));
    }
    public function index()
    {
        $clients = Client::all();
        $plannings = Planning::with('client')->latest()->get();

        return view('planning.index', compact('clients', 'plannings'));
    }
    public function calendar()
    {
        $clients = Client::all();
        $plannings = Planning::with('client')->latest()->get();

        return view('planning.calendar', compact('clients', 'plannings'));
    }
    public function getEvents()
    {
        $plannings = Planning::all();

        $events = [];
        $colors = ['#467fcf', '#5eba00', '#f10075', '#ffb52b', '#00cccc', '#0a2ba5', '#560bd0'];

        foreach ($plannings as $planning) {
            $colorIndex = $planning->id % count($colors); // Ensure consistent color for same event
            $events[] = [
                'id' => $planning->id,
                'title' => 'Commande #' . $planning->N_commande,
                'start' => $planning->date_debut,
                'end' => $planning->date_fin,
                'description' => $planning->Instruction,
                'client_id' => $planning->Client_id,
                'backgroundColor' => $colors[$colorIndex],
                'borderColor' => $colors[$colorIndex],
                'textColor' => '#ffffff',
                'extendedProps' => [
                    'n_commande' => $planning->N_commande,
                    'date_planif' => $planning->date_Planif,
                    'instruction' => $planning->Instruction
                ]
            ];
        }

        return response()->json($events);
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'N_commande'    => 'required|string',
            'Client_id'     => 'required|exists:clients,id',
            'date_Planif'   => 'nullable|date',
            'date_debut'    => 'nullable|date',
            'date_fin'      => 'nullable|date',
            'Instruction'   => 'nullable|string',
        ]);

        $planning = Planning::findOrFail($id);
        $planning->update($request->all());

        return redirect()->back()->with('success', 'Planning mis à jour avec succès.');
    }

    public function destroy($id)
    {
        Planning::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Planning supprimé.');
    }
    // Store a new planning record
    public function store(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'N_commande'    => 'required|string|max:255',
            'Client_id'     => 'required|exists:clients,id',
            'date_Planif'   => 'nullable|date',
            'date_debut'    => 'nullable|date',
            'date_fin'      => 'nullable|date',
            'Instruction'   => 'nullable|string|max:1000',
        ]);

        // Create planning
        Planning::create($validated);

        return redirect()->back()->with('success', 'Planning enregistré avec succès.');
    }

}
