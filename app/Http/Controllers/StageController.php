<?php

namespace App\Http\Controllers;

use App\Models\Mood;
use App\Models\Stage;
use App\Models\Trip;
use Illuminate\Http\Request;

class StageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Trip $trip)
    {
        //
         $moods = Mood::all(); 
         $this->authorizeTrip($trip);
        return view('stages.create', compact('trip','moods'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Trip $trip)
    {
        //
         $this->authorizeTrip($trip);

        $validated = $request->validate([
            'day' => 'required|integer|min:1',
            'date' => 'required|date',
            'description' => 'nullable|string|max:2000',
            'mood_id' => 'nullable|exists:moods,id',
        ]);

        $trip->stages()->create($validated);

        return redirect()->route('trips.show', $trip)
            ->with('success', 'Stage created successfully.');
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Trip $trip, Stage $stage)
    {
        //
                $this->authorizeTrip($trip);
        $this->authorizeStage($trip, $stage);

        return view('stages.show', compact('trip', 'stage'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Trip $trip, Stage $stage)
    {
        //
        $this->authorizeTrip($trip);
        $this->authorizeStage($trip, $stage);

        $moods = Mood::all(); // prendi tutti i mood disponibili

        return view('stages.edit', compact('trip', 'stage','moods'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Trip $trip, Stage $stage )
    {
        //
         $this->authorizeTrip($trip);
        $this->authorizeStage($trip, $stage);

        $validated = $request->validate([
            'day' => 'required|integer|min:1',
            'date' => 'required|date',
            'description' => 'nullable|string|max:2000',
            'mood_id' => 'nullable|exists:moods,id',
        ]);

        $stage->update($validated);

        return redirect()->route('trips.show', $trip)
            ->with('success', 'Stage updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Trip $trip, Stage $stage)
    {
        //
         $this->authorizeTrip($trip);
        $this->authorizeStage($trip, $stage);

        $stage->delete();

        return redirect()->route('trips.show', $trip)
            ->with('success', 'Stage deleted successfully.');
    }


    /**
     * Impedisce accesso a viaggi non dell’utente
     */
    private function authorizeTrip(Trip $trip)
    {
        if ($trip->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
    }

    /**
     * Impedisce accesso a tappe che non appartengono al viaggio
     */
    private function authorizeStage(Trip $trip, Stage $stage)
    {
        if ($stage->trip_id !== $trip->id) {
            abort(403, 'Stage does not belong to this trip.');
        }
    }
}
