@extends('layouts.trips')

@section('content')
<div class="container">
    <h2 class="text-center m-4">Modifica l'attività: {{ $activity->title }} del giorno  {{ $stage->day }} </h2>

    <form action="{{ route('trips.stages.activities.update', [$trip, $stage, $activity]) }}" method="POST" enctype="multipart/form-data" class="mb-5">
        @csrf
        @method('PUT')

        {{-- Titolo --}}
        <div class="mb-3">
            <label for="title" class="form-label">Titolo</label>
            <input type="text" name="title" id="title" class="form-control" 
                value="{{ old('title', $activity->title) }}" required>
        </div>

        {{-- Descrizione positiva --}}
        <div class="mb-3">
            <label for="positive_description" class="form-label">Descrizione positiva</label>
            <textarea name="positive_description" id="positive_description" class="form-control">{{ old('positive_description', $activity->positive_description) }}</textarea>
        </div>

        {{-- Descrizione negativa --}}
        <div class="mb-3">
            <label for="negative_description" class="form-label">Descrizione negativa</label>
            <textarea name="negative_description" id="negative_description" class="form-control">{{ old('negative_description', $activity->negative_description) }}</textarea>
        </div>

        {{-- Impegno fisico --}}
        <div class="mb-3">
            <label for="physical_effort" class="form-label">Impegno fisico (1-5)</label>
            <input type="number" name="physical_effort" id="physical_effort" class="form-control" 
                value="{{ old('physical_effort', $activity->physical_effort) }}" min="1" max="5" required>
        </div>

        {{-- Effort economico --}}
        <div class="mb-3">
            <label for="economic_effort" class="form-label">Effort economico (1-5)</label>
            <input type="number" name="economic_effort" id="economic_effort" class="form-control" 
                value="{{ old('economic_effort', $activity->economic_effort) }}" min="1" max="5" required>
        </div>

        {{-- Spesa effettiva --}}
        <div class="mb-3">
            <label for="actual_cost" class="form-label">Spesa effettiva (€)</label>
            <input type="number" step="0.01" name="actual_cost" id="actual_cost" class="form-control" 
                value="{{ old('actual_cost', $activity->actual_expense) }}">
        </div>

        {{-- file  --}}
        <div class="mb-3">
            <label for="image" class="form-label">immagine</label>
            <input type="file"  name="image" id="image" class="form-control" >

            @if ($activity->image)
                <figure>
                    <img src="{{asset("storage/" . $activity->image)}}" alt="" width='200px'>
                </figure>
            @endif
        </div>

        {{-- Tags --}}
        <div class="mb-5">
            <label class="form-label">Tags</label><br>
            @foreach($tags as $tag)
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="tags[]" value="{{ $tag->id }}"
                        {{ in_array($tag->id, old('tags', $activity->tags->pluck('id')->toArray())) ? 'checked' : '' }}>
                    <label class="form-check-label">{{ $tag->name }}</label>
                </div>
            @endforeach
        </div>

        <button type="submit" class="btn btn-primary">Aggiorna Activity</button>
        <a href="{{ route('trips.stages.show', [$trip, $stage]) }}" class="btn btn-secondary">← Torna alla Stage</a>
    </form>
</div>
@endsection