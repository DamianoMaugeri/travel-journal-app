@extends('layouts.trips')

@section('title', 'Tutti i Viaggi')
    
@section('content')



<h1 class="m-3 text-center">I miei viaggi sulla mappa</h1>
<div class="row gap-4">
    <div class="col-12">
        <div id="map" style="height: 520px; border-radius: 12px;"></div>

                    {{-- Rendi disponibili i trips in JS --}}
                    {{-- <script>
                        window.TRIPS = @json($trips);
                        // (opzionale) rotta create per redirect con lat/lng
                        window.TRIP_CREATE_URL = "{{ route('trips.create') }}";
                    </script>

                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            // Centra sull'Italia
                            const map = L.map('map').setView([41.9028, 12.4964], 6);

                            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                attribution: '© OpenStreetMap contributors'
                            }).addTo(map);

                            // Marker esistenti
                            (window.TRIPS || []).forEach(t => {
                                if (!t.latitude || !t.longitude) return;
                                L.marker([t.latitude, t.longitude])
                                .addTo(map)
                                .bindPopup(`<b>${t.title}</b><br>${t.location ?? ''}`);
                                
                            });

                            // Clic per creare un nuovo Trip a quella posizione
                            map.on('click', function (e) {
                                const lat = e.latlng.lat.toFixed(7);
                                const lng = e.latlng.lng.toFixed(7);
                                // Redirect al form di creazione con lat/lng precompilati
                                window.location.href = `${window.TRIP_CREATE_URL}?lat=${lat}&lng=${lng}`;
                            });
                        });

                        
                    </script> --}}

        <script>
            window.TRIPS = @json($trips);
            window.TRIP_CREATE_URL = "{{ route('trips.create') }}";
        </script>

        <script>
            window.TRIPS = @json($trips);
            window.TRIP_CREATE_URL = "{{ route('trips.create') }}";

            document.addEventListener('DOMContentLoaded', function () {
                const map = L.map('map').setView([41.9028, 12.4964], 6);

                

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(map);

                // (window.TRIPS || []).forEach(t => {
                //     if (!t.latitude || !t.longitude) return;

                //     const show_url = "{{ route('trips.show', ['trip' => ':id']) }}".replace(':id', t.id);

                //     const marker = L.marker([t.latitude, t.longitude]).addTo(map);

                //     marker.bindPopup(`
                //         <div class="card" style="width: 200px;">
                //             <div class="card-body text-center">
                //                 <h5 class="card-title">${t.title}</h5>
                //                 <p class="card-text">${t.location ?? ''}</p>
                //                 <div class="text-center my-3">${t.description}</div>   
                //                 <a href="${show_url}" class="btn text-white btn-primary">Vedi dettagli</a>
                //             </div>
                //         </div>

                //         <div class="card" style="width: 200px;">
                //             <!-- Mostra l'immagine se esiste -->
                //             ${t.image ? `<img src="${t.image}" class="card-img-top" style="height:150px; object-fit:cover;" alt="Anteprima">` : ''}

                //             <div class="card-body text-center">
                //                 <h5 class="card-title">${t.title}</h5>
                //                 <p class="card-text">${t.location ?? ''}</p>
                //                 <div class="text-center my-3">${t.description}</div>   
                //                 <a href="${show_url}" class="btn text-white btn-primary">Vedi dettagli</a>
                //             </div>
                //         </div>
                //     `);
                // });

                (window.TRIPS || []).forEach(t => {
                    if (!t.latitude || !t.longitude) return;

                    const show_url = "{{ route('trips.show', ['trip' => ':id']) }}".replace(':id', t.id);

                    const marker = L.marker([t.latitude, t.longitude]).addTo(map);

                    marker.bindPopup(`
                        <div class="card" style="width: 200px;">
                            ${t.image ? `<img src="${t.image}" class="card-img-top" style="height:150px; object-fit:cover;" alt="Anteprima">` : ''}
                            <div class="card-body text-center">
                                <h5 class="card-title">${t.title}</h5>
                                <p class="card-text">${t.location ?? ''}</p>
                                <div class="text-center my-3">${t.description ?? ''}</div>   
                                <a href="${show_url}" class="btn text-white btn-primary">Vedi dettagli</a>
                            </div>
                        </div>
                    `);
                });


                map.on('click', function (e) {
                    const lat = e.latlng.lat.toFixed(7);
                    const lng = e.latlng.lng.toFixed(7);
                    window.location.href = `${window.TRIP_CREATE_URL}?lat=${lat}&lng=${lng}`;
                });
            });
        </script>      
    </div>

    <hr>

    <h2 class="text-center">Tutti i viaggi</h2>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-4 mb-5">

        {{-- @foreach ($trips as $trip)
    
        <a href="{{route('trips.show', $trip)}}">{{$trip->title}}</a>
    
        {{-- <div>
            {{$trip->title}}
        </div> 
            
        @endforeach  --}}

        @foreach ($trips as $trip)
            <div class="col text-center">
                <a href="{{ route('trips.show', $trip) }}" class="text-decoration-none text-dark">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">{{ $trip->title }}</h5>
                            <p class="card-text">
                                {{-- in futuro puoi aggiungere qui location, date, ecc. --}}
                                <div>
                                    {{$trip->description}}
                                </div>
                            </p>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
        {{-- <div class="col text-center">
            <a href="{{ route('trips.create') }}" class="text-decoration-none text-dark">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Aggiungi un nuovo viaggio</h5>
                        <p class="card-text">
                            {{-- in futuro puoi aggiungere qui location, date, ecc. 
                            
                        </p>
                    </div>
                </div>
            </a>
        </div> --}}
    </div>
</div>
    
@endsection