@extends('layouts.trips')

@section('title', 'inserisci un nuovo viaggio')
    
@section('content')

<h1 class="text-center m-4">Aggiungi un nuovo viaggio</h1>

<div class="row">
    
    <form action="{{route('trips.store')}}" method="POST">

        @csrf

        <div class="form-control">
            <label class="form-label" for="title">Nome del viaggio:</label>
            <input class="form-control" type="text" name="title" id="title">
        </div>

        <div class="form-control">
            <label class="form-label" for="start_date">Data di inizio:</label>
            <input class="form-control" type="text" name="start_date" id="start_date">
        </div>

        <div class="form-control">
            <label class="form-label" for="end_date">Data della fine:</label>
            <input class="form-control" type="text" name="end_date" id="end_date">
        </div>

        <div class="form-control">
            <label for="description" class="form-label">Descrizione:</label>
            <textarea name="description" id="description"  rows="5" class="form-control"></textarea>
        </div>



        <div class="">
            <input type="hidden" step="0.0000001" name="latitude" class="form-control"
            value="{{ old('latitude', $lat) }}" placeholder="Latitudine">
        </div>

        <div class="">
            <input type="hidden" step="0.0000001" name="longitude" class="form-control"
            value="{{ old('longitude', $lng) }}" placeholder="Longitudine">
        </div>

        <input class="btn btn-primary" type="submit" value="Aggiungi il viaggio">


    </form>

    
</div>
    
@endsection