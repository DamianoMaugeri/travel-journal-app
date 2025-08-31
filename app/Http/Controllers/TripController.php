<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use Illuminate\Http\Request;

class TripController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //

        $trips = auth()->user()->trips()->with('stages.activities')->get();

            $trips->map(function($trip) {
                $firstActivity = $trip->stages
                    ->flatMap->activities
                    ->first(fn($a) => $a->image);

                // Se c'è un'immagine, costruisci l'URL pubblico
                $trip->image = $firstActivity ? asset('storage/' . $firstActivity->image) : null;

                return $trip;

               });
        return view('trips.index', compact('trips'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

        $lat = request('lat');
        $lng = request('lng');

        return view('trips.create', compact('lat','lng'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'title'      => 'required|string|max:255',
            'start_date' => 'required|string|max:255', //'required|date',
            'end_date'   => 'required|string|max:255',//'nullable|date|after_or_equal:start_date',
            'latitude'   => 'nullable|numeric|between:-90,90',
            'longitude'  => 'nullable|numeric|between:-180,180',
            'description' => 'nullable|string|max:2000',

        ]);

        // Crea il viaggio associandolo all’utente loggato
        auth()->user()->trips()->create($validated);

        return redirect()->route('trips.index')
                         ->with('success', 'Trip created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Trip $trip)
    {
        //
        $trip->load(['stages' => function ($query) {
        $query->orderBy('day');
        }]);
        
        $this->authorizeTrip($trip);

        return view('trips.show', compact('trip'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Trip $trip)
    {
        //
         $this->authorizeTrip($trip);

        return view('trips.edit', compact('trip'));
    
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Trip $trip)
    {
        //
         $this->authorizeTrip($trip);

        $validated = $request->validate([
            'title'      => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date'   => 'nullable|date|after_or_equal:start_date',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'description' => 'nullable|string|max:2000',
        ]);

     

        $trip->update($validated);

        return redirect()->route('trips.show', $trip)
                         ->with('success', 'Trip updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Trip $trip)
    {
        //
         $this->authorizeTrip($trip);

        $trip->delete();

        return redirect()->route('trips.index')
                         ->with('success', 'Trip deleted successfully.');
    }

    /**
     * Metodo privato per impedire l’accesso a viaggi non dell’utente.
     */
    private function authorizeTrip(Trip $trip)
    {
        if ($trip->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
    }


}
