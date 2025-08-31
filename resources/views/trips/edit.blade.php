@extends('layouts.trips')

@section('title', 'Modifica un viaggio')

@section('content')

<div class="row">
    
    <h1 class="text-center m-3">Modifica il Viaggio</h1>
    
    
    
    <form action="{{route('trips.update', $trip )}}" method="POST" class="d-flex flex-wrap row-gap-4 mb-5">
        
        @csrf
        @method('PUT')
        
        <!-- Mappa -->
        <div class="mb-3 col-12" id="map" style="height: 400px;"></div>


        <div class="col-12" >
            <label class="form-label" for="title">titolo</label>
            <input class="form-control" type="text" name="title" id="title" value="{{$trip->title}}">
        </div>

        <div class="col-6" >
            <label class="form-label" for="start_date">Data di inizio:</label>
            <input class="form-control" type="text" name="start_date" id="start_date" value="{{$trip->start_date}}">
        </div>

        <div  class="col-6">
            <label class="form-label" for="end_date">Data della fine:</label>
            <input class="form-control" type="text" name="end_date" id="end_date" value="{{$trip->end_date}}">
        </div>


        <!-- Lat e Lng nascosti -->
        <input type="hidden" name="latitude" id="latitude" value="{{ $trip->latitude }}">
        <input type="hidden" name="longitude" id="longitude" value="{{ $trip->longitude }}">



        <input class="btn btn-primary" type="submit" value="modifica">


    </form>


    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const map = L.map('map').setView([{{ $trip->latitude ?? 41.9028 }}, {{ $trip->longitude ?? 12.4964 }}], 6);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        let marker = L.marker([{{ $trip->latitude ?? 41.9028 }}, {{ $trip->longitude ?? 12.4964 }}], {draggable: true}).addTo(map);

        marker.on('dragend', function(e) {
            const coords = e.target.getLatLng();
            document.getElementById('latitude').value = coords.lat.toFixed(7);
            document.getElementById('longitude').value = coords.lng.toFixed(7);
        });

        map.on('click', function(e) {
            const lat = e.latlng.lat.toFixed(7);
            const lng = e.latlng.lng.toFixed(7);
            marker.setLatLng([lat, lng]);
            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;
        });
    });
</script>

    
</div>
    
@endsection