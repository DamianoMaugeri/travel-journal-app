<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Stage;
use App\Models\Tag;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ActivityController extends Controller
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
    public function create(Trip $trip, Stage $stage)
    {
        //
         $tags = Tag::all();
        return view('activities.create', compact('trip', 'stage', 'tags'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Trip $trip, Stage $stage)
    {
        //

        $data= $request->all();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'positive_description' => 'nullable|string',
            'negative_description' => 'nullable|string',
            'physical_effort' => 'required|integer|min:1|max:5',
            'economic_effort' => 'required|integer|min:1|max:5',
            'actual_expense' => 'nullable|numeric|min:0',
            'tags' => 'array',
            'tags.*' => 'exists:tags,id',
            'image' => 'nullable|image|max:2048', // <-- validazione per file immagine
        ]);

        

        if(array_key_exists('image', $data)){
            $img_path= Storage::putFile('uploads', $data['image']);
            $validated['image'] = $img_path;
  
        };


        // Crea activity legata alla stage
        $activity = $stage->activities()->create($validated);

        // Collega i tag
        if (!empty($validated['tags'])) {
            $activity->tags()->sync($validated['tags']);
        }

        return redirect()->route('trips.stages.show', [$trip, $stage])
                         ->with('success', 'Activity created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Trip $trip, Stage $stage, Activity $activity)
    {
        
        // Verifica che l'activity appartenga alla stage
        if ($activity->stage_id !== $stage->id) {
            abort(403, 'Unauthorized action.');
        }

        return view('activities.show', compact('trip', 'stage', 'activity'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Trip $trip, Stage $stage, Activity $activity)
    {
        //
        if ($activity->stage_id !== $stage->id) {
            abort(403, 'Unauthorized action.');
        }

        $tags = Tag::all();
        return view('activities.edit', compact('trip', 'stage', 'activity', 'tags'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Trip $trip, Stage $stage, Activity $activity)
    {
        //
        if ($activity->stage_id !== $stage->id) {
            abort(403, 'Unauthorized action.');
        }

        $data= $request->all();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'positive_description' => 'nullable|string',
            'negative_description' => 'nullable|string',
            'physical_effort' => 'required|integer|min:1|max:5',
            'economic_effort' => 'required|integer|min:1|max:5',
            'actual_expense' => 'nullable|numeric|min:0',
            'tags' => 'array',
            'tags.*' => 'exists:tags,id',
            'image' => 'nullable|image|max:2048', // <-- validazione per file immagine
        ]);

        

        if(array_key_exists('image', $data)){

            Storage::delete($activity->image);

            $img_path= Storage::putFile('uploads', $data['image']);

            $validated['image'] = $img_path;

  
        };

        $activity->update($validated);

        // Aggiorna i tag
        $activity->tags()->sync($validated['tags'] ?? []);

        return redirect()->route('trips.stages.show', [$trip, $stage])
                         ->with('success', 'Activity updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Trip $trip, Stage $stage, Activity $activity)
    {
        //
        if ($activity->stage_id !== $stage->id) {
            abort(403, 'Unauthorized action.');
        }

        if($activity->image){
             Storage::delete($activity->image);
        }

        $activity->tags()->detach();
        $activity->delete();

        return redirect()->route('trips.stages.show', [$trip, $stage])
                         ->with('success', 'Activity deleted successfully!');
    }
}
