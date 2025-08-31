@extends('layouts.trips')

@section('title', 'inserisci una nuova tappa')
    
@section('content')

<div class="row">
     <h1 class="text-center m-4">Modifica il Giorno {{$stage->day}} di: {{ $trip->title }}</h1>
    
    <form action="{{route('trips.stages.update', [$trip, $stage])}}" method="POST" class="d-flex flex-wrap row-gap-4 mb-5">

        @csrf
        @method('PUT')

        {{-- <div class="form-control">
            <label for="day">Day</label>
            <input type="number" name="day" value="{{ $stage->day }}" required >
        </div>  --}}
        <div class="col-12">
            <label class="form-label" for="day">Girono: </label>
            <input class="form-control" type="number" name="day" value="{{ $stage->day }}" required>
        </div>




        {{-- <div class="form-control">
            <label for="date">Data: </label>
            <input type="date" name="date" value="{{ $stage->date }}" required >
        </div> --}}
        <div class="col-12">
            <label class="form-label" for="date">Data: </label>
            <input class="form-control" type="date" name="date" value="{{$stage->date}}" required>
        </div>






        {{-- <label for="mood_id">Mood</label>
        <select name="mood_id">
            <option value="">-- Select mood --</option>
            @foreach($moods as $mood)
                <option value="{{ $mood->id }}"  {{ old('mood_id', $stage->mood_id) == $mood->id ? 'selected' : '' }}>{{ $mood->name }}</option>
            @endforeach
        </select> --}}
        <div class="col-12">

                @php
                    $moodLabels = [
                        'positive' => 'Molto soddisfatto',
                        'neutral'    => 'Soddisfazione media',
                        'negative' => 'Insoddisfatto',
                    ];
                @endphp
            
            <label class="form-label" for="mood_id">Mood: </label>
            <select class="form-control" name="mood_id">
                <option value="">Come ti sei trovato? </option>
                @foreach($moods as $mood)
                    <option value="{{ $mood->id }}"  {{ old('mood_id', $stage->mood_id) == $mood->id ? 'selected' : '' }}>  {{ $moodLabels[$mood->name] ?? $mood->name }}</option>
                @endforeach
            </select>
        </div>


        <div class="col-12">
            <label for="description" class="form-label">Descrizione:</label>
            <textarea name="description" id="description"  rows="5" class="form-control">{{$stage->description}}</textarea>
        </div>



    


        <div class="col-12 d-flex justify-content-between">
            <input class="btn btn-primary" type="submit" value="Modifica la Tappa">

            <a href="{{ route('trips.show', $trip) }}" class="btn btn-secondary">
            Torna a: {{ $trip->title }}
        </a>
        </div>


    </form>
    
</div>
    
@endsection