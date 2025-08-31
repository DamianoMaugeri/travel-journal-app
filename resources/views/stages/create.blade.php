@extends('layouts.trips')

@section('title', 'inserisci una nuova tappa')
    
@section('content')

<div class="row mb-5">
     <h1 class="text-center m-4">Aggiungi una tappa a: {{ $trip->title }}</h1>
    
    <form action="{{route('trips.stages.store', $trip)}}" method="POST" class="d-flex flex-wrap row-gap-4">

        @csrf

        <div class="col-12">
            <label class="form-label" for="day">Day</label>
            <input class="form-control" type="number" name="day" value="{{ old('day') }}" required>
        </div>

        <div class="col-12">
            <label class="form-label" for="date">Date</label>
            <input class="form-control" type="date" name="date" value="{{ old('date') }}" required>
        </div>

        <div class="col-12">
                @php
                    $moodLabels = [
                        'positive' => 'Molto soddisfatto',
                        'neutral'    => 'Soddisfazione media',
                        'negative' => 'Insoddisfatto',
                    ];
                @endphp
            
            <label class="form-label" for="mood_id">Mood</label>
            <select class="form-control" name="mood_id">
                <option value="">Come ti sei trovato?</option>
                @foreach($moods as $mood)
                    <option value="{{ $mood->id }}">{{ $moodLabels[$mood->name] ?? $mood->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-12">
            <label for="description" class="form-label">Descrizione:</label>
            <textarea name="description" id="description"  rows="5" class="form-control"></textarea>
        </div>


        <div class="col-12 d-flex justify-content-between">
            <input class="btn btn-primary" type="submit" value="Aggiungi Tappa">

            <a href="{{ route('trips.show', $trip) }}" class="btn btn-secondary">
            Torna a: {{ $trip->title }}
        </a>
        </div>

    </form>


    
</div>
    
@endsection