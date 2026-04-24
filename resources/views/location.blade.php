<!DOCTYPE html>
<html>

<head>
    <title>mark location</title>
    <script src="https://polyfill.io/v3/polyfill.min.js?features=default"></script>
    <link rel="stylesheet" href="{{ asset('map.css') }}">
</head>

<body>
    <div id="map"></div>
    <script>
        let map, infoWindow;

        function initMap() {
            //titik awal maps
            map = new google.maps.Map(document.getElementById("map"), {
                center: {
                    lat: parseFloat({!! json_encode($lat) !!}),
                    lng: parseFloat({!! json_encode($lng) !!})
                },
                zoom: 20,
            });
            const pos = {
                lat: parseFloat({!! json_encode($lat) !!}),
                lng: parseFloat({!! json_encode($lng) !!})
            };
            infoWindow = new google.maps.InfoWindow();

            //buat tombol cari lokasi
            const locationButton = document.createElement("button");
            locationButton.textContent ='JARAK DARI KIOS : ' + {!! json_encode($meters) !!} + ' meter';
            locationButton.classList.add("custom-map-control-button");
            map.controls[google.maps.ControlPosition.TOP_CENTER].push(locationButton);

            const coordinate = [{
                    lat: -6.3429218845921636,
                    lng: 106.71925371688451
                },
                {
                    lat: parseFloat({!! json_encode($lat) !!}),
                    lng: parseFloat({!! json_encode($lng) !!})
                },
            ];

            //memberikan marker di setiap titik
            coordinate.forEach(
                function(el) {
                    var marker = new google.maps.Marker({
                        position: el,
                        map: map,
                        animation: google.maps.Animation.DROP
                    });
                }
            );


            const flightPath = new google.maps.Polyline({
                path: coordinate,
                strokeColor: "#FF0000",
                strokeOpacity: 1.0,
                strokeWeight: 1,
            });

            flightPath.setMap(map);
        }
    </script>

    <script
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBm3arcWdL-NKDf0lc4r-CnObRUqMfQf80&callback=initMap&v=weekly"
        async></script>
</body>

</html>
