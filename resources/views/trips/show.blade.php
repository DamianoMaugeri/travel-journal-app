@extends('layouts.trips')

@section('title', $trip->title)
    
@section('content')

<h1 class="text-center m-3">{{$trip->title}}</h1>

<div class="row">

    <div class="col-12">
        <div id="map" style="height: 400px;" class="mb-4"></div>
    </div>

    <div class="col-6">
        <a class="btn btn-primary" href="{{route('trips.edit', $trip)}}">Modifica il viaggio</a>
    </div>

    <div class="col-6 d-flex justify-content-end">
        {{-- <form action="{{route('trips.destroy', $trip)}}" method="POST">

        @csrf
        @method('DELETE')

        <input type="submit" value="elimina il viaggio">

        </form> --}}
         <form action="{{ route('trips.destroy', $trip) }}" method="POST" onsubmit="return confirm('Sei sicuro di voler eliminare il viaggio?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-primary ml-auto">Elimina il viaggio</button>
        </form>
    </div>

</div>

<hr>
<h2 class="text-center">Tappe</h2>

<div class="row row-cols-1 row-cols-md-2  row-cols-xl-3 g-4 mb-5">



    @if($trip->stages->isEmpty())
        {{-- <p>ancora nessuna tappa <a href="{{ route('trips.stages.create', $trip) }}">aggiungi una tappa</a></p> --}}
    @else
       

        @foreach ($trip->stages as $stage)
            <div class="col text-center">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Giorno: {{ $stage->day }}</h5>
                        <div class="card-text d-flex justify-content-between">
                            <div class="">Data: {{ \Carbon\Carbon::parse($stage->date)->format('d/m/Y') }}</div>
                            <div class="">
                                @if($stage->mood)
                                    @php
                                        switch($stage->mood->name) {
                                            case 'positive':
                                                $moodColor = 'success';
                                                $moodText  = 'Molto soddisfatto';
                                                break;
                                            case 'neutral':
                                                $moodColor = 'warning';
                                                $moodText  = 'Soddisfazione media';
                                                break;
                                            case 'negative':
                                                $moodColor = 'danger';
                                                $moodText  = 'Insoddisfatto';
                                                break;
                                            default:
                                                $moodColor = 'secondary';
                                                $moodText  = $stage->mood->name;
                                        }
                                    @endphp
                                    <span class="badge bg-{{ $moodColor }}">{{ $moodText }}</span>
                                @endif

                                
                            </div> 
                        </div>
                        <div class="text-center my-3">{{$stage->description}}</div>       
                        <div class="col-12 d-flex mt-4  justify-content-between">
                            <a class="btn btn-outline-info" href="{{ route('trips.stages.show', [$trip, $stage]) }}">Visualizza</a>
                            <a class="btn btn-outline-warning" href="{{ route('trips.stages.edit', [$trip, $stage]) }}">Modifica</a>
                            <form action="{{ route('trips.stages.destroy', [$trip, $stage]) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger" type="submit" onclick="return confirm('Delete this stage?')">Elimina</button>
                            </form>
                        </div>
                    </div>
                </div>
                
            </div>
        @endforeach
    @endif

    <div class="col text-center ">
        <a href="{{ route('trips.stages.create', $trip) }}" class="text-decoration-none text-dark">
            <div class="card bg-light h-100 shadow-sm d-flex align-items-center justify-content-center">
                <div class="card-body text-center">
                    <h5 class="card-title mb-0">Aggiungi una nuova tappa</h5>
                </div>
            </div>
        </a>
    </div>


</div>




{{-- Script per la mappa --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const map = L.map('map', {
            dragging: false,
            scrollWheelZoom: false,
            doubleClickZoom: false,
            zoomControl: false
        }).setView([{{ $trip->latitude ?? 41.9028 }}, {{ $trip->longitude ?? 12.4964 }}], 6);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // Marker non interattivo
        L.marker([{{ $trip->latitude ?? 41.9028 }}, {{ $trip->longitude ?? 12.4964 }}])
            .addTo(map)
            .bindPopup("<b>{{ $trip->title }}</b><br>{{ $trip->location ?? '' }}")
            .openPopup();
    });
</script>

    
@endsection