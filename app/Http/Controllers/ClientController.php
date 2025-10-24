<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clients = Client::all();
        return view('clients.index', compact('clients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'=> 'required|string|max:255',
            'designation'=> 'required|string|max:255',
            'instruction'=> 'required|string|max:2000',
            'instruction_logistique'=> 'nullable|string|max:2000',

        ]);
        Client::create([
            'name'        => $request->name,
            'instruction'  => $request->instruction,
            'designation'  => $request->designation,
            'instruction_logistique'  => $request->instruction_logistique,
            'created_by' => Auth::id(),
        ]);
        return redirect()->back()->with('success', 'Client saved successfully.');

    }

    /**
     * Display the specified resource.
     */
    public function show(Client $client)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Client $client)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Client $client)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'instruction' => 'nullable|string',
            'instruction_logistique'=> 'nullable|string|max:2000',
        ]);

        //$client->update($request->only(['name', 'instruction']));
        $data = $request->only(['name', 'designation', 'instruction','instruction_logistique']);
        $data['updated_by'] = Auth::id(); // ✅ ajouter user connecté

        $client->update($data);

        return redirect()->route('clients.index')->with('success', 'Client updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Client $client)
    {
        $client->delete();
        return redirect()->back()->with('success', 'Client deleted successfully.');
    }

}
