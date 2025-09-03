@extends('layouts.trips')

@section('content')


<h2 class="text-center m-4">{{ $activity->title }}</h2>


<h4 class="mb-5">
    Giorno {{ $stage->day }}  
    Data: {{ \Carbon\Carbon::parse($stage->date)->format('d/m/Y') }}
</h4>

<div class="row mb-5">

    <div class="col-12 col-md-6" >
        <figure>
         <img class="w-100 show-img" src="{{asset("storage/" . $activity->image)}}" alt="">
        </figure>

    </div>

    <div class="col-12 col-md-6" >
        
        {{-- Descrizioni --}}
        <p><strong>Impressioni positive:</strong></p>
        <p>{{ $activity->positive_description ?? '-' }}</p>
    
        <p><strong>Cosa non ti è piaciuto:</strong></p>
        <p>{{ $activity->negative_description ?? '-' }}</p>
    
        {{-- Effort --}}
        <p><strong>Impegno fisico:</strong> {{ $activity->physical_effort }}/5</p>
        <p><strong>Effort economico:</strong> {{ $activity->economic_effort }}/5</p>
    
        {{-- Spesa effettiva --}}
        <p><strong>Spesa effettiva:</strong> € {{ number_format($activity->actual_expense ?? 0, 2, ',', '.') }}</p>
    
        {{-- Tags --}}
        <p class="mb-4"><strong>Tags:</strong>
            @forelse ($activity->tags as $tag)
                <span class="badge bg-primary">{{ $tag->name }}</span>
            @empty
                Nessun tag
            @endforelse
        </p>

        <div>    {{-- Bottoni --}}
    <a href="{{ route('trips.stages.activities.edit', [$trip, $stage, $activity]) }}" class="btn btn-outline-warning">Modifica</a>
    <form action="{{ route('trips.stages.activities.destroy', [$trip, $stage, $activity]) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button class="btn btn-outline-danger" onclick="return confirm('Sei sicuro di voler eliminare questa activity?')">Elimina</button>
    </form>
    <a href="{{ route('trips.stages.show', [$trip, $stage]) }}" class="btn btn-outline-secondary">← Torna al giorno {{$stage->day}}</a> </div>
    </div>


@endsection