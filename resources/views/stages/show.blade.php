@extends('layouts.trips')

@section('title', $stage->day)
    
@section('content')

<h1 class="text-center m-4">Le attività del giorno {{$stage->day}} di: {{$trip->title}}</h1>


<div class="row mb-5">

    <div class="col-6">
            
    <a href="{{ route('trips.stages.activities.create', [$trip, $stage]) }}" class="btn btn-outline-success">
        + Aggiungi un' attività
    </a>

        <a href="{{ route('trips.show', $trip) }}" class="btn btn-outline-secondary">
        ← Torna al viaggio
    </a>
    </div>


    <div class="col-6 text-end">
        <a class="btn btn-warning" href="{{ route('trips.stages.edit', [$trip, $stage]) }}">Modifica la tappa</a>
        <form action="{{ route('trips.stages.destroy', [$trip, $stage]) }}" method="POST" style="display:inline;">
                       @csrf
                       @method('DELETE')
                       <button class="btn btn-danger" type="submit" onclick="return confirm('Delete this stage?')">Elimina la Tappa</button>
                   </form>

    </div>


</div>

<div class="row">
    



      {{-- <a href="{{route('trips.index')}}">torna alla home</a> --}}


    {{-- eliminazione di un viaggio  aggiungere modale --}}



     
{{-- @if($trip->stages->isEmpty())
    <p>ancora nessuna tappa <a href="{{ route('trips.stages.create', $trip) }}">aggiungi una tappa</a></p>
@else
    <ul>
        @foreach($trip->stages as $stage)
            <li>
                <strong>giorno: {{ $stage->day }}   data:{{ $stage->date }}</strong><br>
                {{ $stage->description }}<br>
                Mood: {{ $stage->mood ? $stage->mood->name : 'Nessun mood' }}
                <br>
                <a href="{{ route('trips.stages.show', [$trip, $stage]) }}">View</a> |
                <a href="{{ route('trips.stages.edit', [$trip, $stage]) }}">Edit</a> |
                <form action="{{ route('trips.stages.destroy', [$trip, $stage]) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Delete this stage?')">Delete</button>
                </form>
            </li>
        @endforeach
    </ul>
@endif --}}

 {{-- @if ($stage->activities->isEmpty())
        <p>Nessuna activity inserita.</p>
    @else
        <ul class="list-group mb-3">
            @foreach ($stage->activities as $activity)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong>{{ $activity->title }}</strong>
                        {{-- Tags -
                        <div>
                            @foreach ($activity->tags as $tag)
                                <span class="badge bg-primary">{{ $tag->name }}</span>
                            @endforeach
                        </div>
                    </div>

                    <div class="btn-group">
                        <a href="{{ route('trips.stages.activities.show', [$trip, $stage, $activity]) }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ route('trips.stages.activities.edit', [$trip, $stage, $activity]) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('trips.stages.activities.destroy', [$trip, $stage, $activity]) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Sei sicuro di voler eliminare questa activity?')">Delete</button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif --}}


 @forelse($stage->activities as $activity)
        <div class="col-12 col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm">
                
                {{-- Foto con altezza fissa --}}
                @if($activity->image)
                    <img src="{{ asset('storage/' . $activity->image) }}" 
                         class="card-img-top fixed-img" 
                         alt="{{ $activity->title }}">
                @else
                    <img src="https://via.placeholder.com/400x200?text=Nessuna+Immagine" 
                         class="card-img-top fixed-img" 
                         alt="placeholder">
                @endif

                <div class="card-body d-flex flex-column">
                    
                    {{-- Titolo --}}
                    <h5 class="card-title">{{ $activity->title }}</h5>

                    {{-- Tags --}}
                    @if($activity->tags && $activity->tags->count())
                        <div class="mb-2">
                            @foreach($activity->tags as $tag)
                                <span class="badge bg-primary me-1 mb-2">{{ $tag->name }}</span>
                            @endforeach
                        </div>
                    @endif
                    
                    <div class="mt-auto d-flex justify-content-between">
                        <a href="{{ route('trips.stages.activities.show', [$stage->trip, $stage, $activity]) }}" 
                           class="btn btn-sm btn-outline-primary">Vedi dettagli</a>

                            <form action="{{ route('trips.stages.activities.destroy', [$trip, $stage, $activity]) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Sei sicuro di voler eliminare questa attività?')">Elimina</button>
                        </form>
                    </div>
                    
                </div>
            </div>
        </div>
    @empty
        <p>Non ci sono attività per questa tappa. 
           <a href="{{ route('trips.stages.activities.create', [$stage->trip, $stage]) }}">Aggiungi un'attività</a>
        </p>
    @endforelse






@endsection