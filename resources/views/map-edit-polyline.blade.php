@extends('layouts.template')

@section('styles')
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />

    {{-- leaflet draw css --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css">

    <style>
        /* full height map container */
        #map {
            height: calc(100vh - 56px);
            width: 100%;
            margin: 0;
            padding: 0;
        }

        body,
        html {
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
        }
    </style>
@endsection

@section('content')
    <div id="map"></div>

    {{-- modal tentang --}}
    <div class="modal" tabindex="-1" id="modalTentang">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tentang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label"><strong>Nama:</strong></label>
                        <p>Eva Azalia</p>
                    </div>
                    <div class="mb-3">
                        <label for="nim" class="form-label"><strong>NIM:</strong></label>
                        <input type="text" class="form-control" id="nim" name="nim" value="24/535987/SV/24538"
                            readonly>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    {{-- modal form edit polyline --}}
    <div class="modal" tabindex="-1" id="modalEdit">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('polyline.update', $id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name"
                                placeholder="Fill name">
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" placeholder="Fill description" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="geometry" class="form-label">Geometry</label>
                            <textarea class="form-control" id="geometry" name="geometry" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="Image" class="form-label">Image</label>
                            <input class="form-control" type="file" id="image" name="image"
                                onchange="document.getElementById('preview-image').src = window.URL.createObjectURL(this.files[0])">
                        </div>
                        <div class="mb-3">
                            <img src="" alt="" id="preview-image" class="img-thumbnail"
                                width="400">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

    {{-- leaflet draw js --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>

    {{-- terraformer js --}}
    <script src="https://unpkg.com/@terraformer/wkt"></script>

    {{-- jquery --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
        // Handle Tentang button click
        document.getElementById('btnTentang').addEventListener('click', function() {
            var tentangModal = new bootstrap.Modal(document.getElementById('modalTentang'));
            tentangModal.show();
        });

        // initialize map centered on Yogyakarta
        var map = L.map('map').setView([-7.795580, 110.369490], 12);

        // add OpenStreetMap basemap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        /* Digitize Function */
        var drawnItems = new L.FeatureGroup();
        map.addLayer(drawnItems);

        var drawnItems = new L.FeatureGroup();
        map.addLayer(drawnItems);

        var drawControl = new L.Control.Draw({
            draw: false,
            edit: {
                featureGroup: drawnItems,
                edit: true,
                remove: false
            }
        });

        map.addControl(drawControl);

        map.on('draw:edited', function(e) {
            var layers = e.layers;

            layers.eachLayer(function(layer) {
                var drawnJSONObject = layer.toGeoJSON();
                console.log(drawnJSONObject);

                var objectGeometry = Terraformer.geojsonToWKT(drawnJSONObject.geometry);
                console.log(objectGeometry);

                // layer properties
                var properties = drawnJSONObject.properties;
                console.log(properties);

                drawnItems.addLayer(layer);
            });
        });

        // GeoJSON Polyline
        var polylines = L.geoJSON(null, {
            // Style

            // onEachFeature
            onEachFeature: function(feature, layer) {
                //memasukan layer ke dalam drawnItems agar bisa diedit
                drawnItems.addLayer(layer);

                //mengisi form edit dengan data dari feature yang diklik
                $('#name').val(feature.properties.name);
                $('#description').val(feature.properties.description);
                $('#geometry').val(Terraformer.geojsonToWKT(feature.geometry));
                $('#preview-image').attr('src', "{{ asset('storage/images') }}/" + feature.properties.image);

                //menampilkan modal form edit ketika layer diklik
                $('#modalEdit').modal('show');

                var properties = feature.properties;
                var objectGeometry = Terraformer.geojsonToWKT(feature.geometry);

                layer.on({
                    click: function(e) {
                        //mengisi form edit dengan data dari feature yang diklik
                        $('#name').val(feature.properties.name);
                        $('#description').val(feature.properties.description);
                        $('#geometry').val(Terraformer.geojsonToWKT(feature.geometry));
                        $('#preview-image').attr('src', "{{ asset('storage/images') }}/" + feature
                            .properties.image);

                        //menampilkan modal form edit ketika layer diklik
                        $('#modalEdit').modal('show');
                    },
                });
            },
        });

        $.getJSON("{{ route('geojson.polyline', $id) }}", function(data) {
            polylines.addData(data); // Menambahkan data ke dalam GeoJSON Polyline
            map.addLayer(polylines);
        });
    </script>
@endsection
