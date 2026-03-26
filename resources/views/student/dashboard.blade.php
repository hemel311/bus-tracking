<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard || Bus track</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        #map {
            width: 100%;
            height: 400px;
            margin-top: 20px;
            display: none;
        }

        @media (max-width: 768px) {
            #map {
                height: 50vh; /* Half screen height on mobile */
            }
        }
    </style>
    <meta name="theme-name" content="quixlab" />
    <link rel="icon" type="image/png" sizes="16x16" href="{{asset('/assets/student')}}/images/npi.png">
    <link href="{{asset('/assets/student')}}/plugins/pg-calendar/css/pignose.calendar.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('/assets/student')}}/plugins/chartist/css/chartist.min.css">
    <link rel="stylesheet" href="{{asset('/assets/student')}}/plugins/chartist-plugin-tooltips/css/chartist-plugin-tooltip.css">
    <link href="{{asset('/assets/student')}}/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf/notyf.min.css">
</head>

<body>

<div id="main-wrapper">

    <!-- Nav header -->
    <div class="nav-header">
        <div class="brand-logo">
            <a href="index.html">
                <b class="logo-abbr"><img src="{{asset('/assets/student')}}/images/npi.png" alt="logo"> </b>
                <span class="logo-compact"><img src="{{asset('/assets/student')}}/images/npi.png" alt="logo"></span>
            </a>
        </div>
    </div>

    <!-- Header -->
    <div class="header">
        <div class="header-content clearfix">
            <div class="header-right">
                <ul class="clearfix">
                    <li class="icons dropdown">
                        <div class="user-img c-pointer position-relative" data-toggle="dropdown">
                            <span class="activity active"></span>
                            <img src="{{asset('/assets/student')}}/images/user/form-user.png" height="40" width="40" alt="">
                        </div>
                        <div class="drop-down dropdown-profile animated fadeIn dropdown-menu">
                            <div class="dropdown-content-body">
                                <ul>
                                    <hr class="my-2">
                                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                        @csrf
                                        <li><button type="submit"><i class="icon-key"></i> <span>Logout</span></button></li>
                                    </form>
                                </ul>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Content body -->
    <div class="content-body">
        <div class="container mt-4">
            @if($buses->isEmpty())
                <p>No scheduled buses for your route at the moment.</p>
            @else
                <div class="row">
                    <div class="col-12">

                        <!-- Table for desktop -->
                        <div class="table-responsive d-none d-md-block">
                            <table class="table table-bordered mt-3">
                                <thead class="table-light">
                                <tr>
                                    <th>Bus No</th>
                                    <th>Bus Name</th>
                                    <th>Driver Name</th>
                                    <th>Driver Phone</th>
                                    <th>Departure Time</th>
                                    <th>Departure From</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($buses as $bus)
                                    @php
                                        $activeSchedule = $bus->schedules->first();
                                    @endphp
                                    <tr>
                                        <td>{{ $bus->bus_no ?? 'N/A' }}</td>
                                        <td>{{ $bus->bus_name ?? 'N/A' }}</td>
                                        <td>{{ optional($bus->driver)->name ?? 'N/A' }}</td>
                                        <td>{{ optional($bus->driver)->mobile ?? 'N/A' }}</td>
                                        <td>
                                            @if($activeSchedule)
                                                {{ \Carbon\Carbon::parse($activeSchedule->departure_time)->format('H:i') }}
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>{{ $bus->route->start_point }}</td>
                                        <td class="{{$bus->trip_status==1?'bg-success':'bg-danger'}} text-white">
                                            {{$bus->trip_status==1?"Bus started":"Bus stopped" }}
                                        </td>
                                        <td>
                                            <button class="btn btn-primary btn-sm see-location" data-bus="{{ $bus->id }}">See Location</button>
                                            @if($bus->driver)
                                                <a href="tel:{{ $bus->driver->mobile }}" class="btn btn-success btn-sm">Call Driver</a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Cards for mobile -->
                        <div class="d-block d-md-none">
                            @foreach($buses as $bus)
                                @php
                                    $activeSchedule = $bus->schedules->first();
                                @endphp
                                <div class="card mb-3 shadow-sm">
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $bus->bus_name ?? 'N/A' }} ({{ $bus->bus_no ?? 'N/A' }})</h5>
                                        <p class="mb-1"><strong>Driver:</strong> {{ optional($bus->driver)->name ?? 'N/A' }}</p>
                                        <p class="mb-1"><strong>Phone:</strong> {{ optional($bus->driver)->mobile ?? 'N/A' }}</p>
                                        <p class="mb-1"><strong>Departure:</strong>
                                            @if($activeSchedule)
                                                {{ \Carbon\Carbon::parse($activeSchedule->departure_time)->format('H:i') }}
                                            @else
                                                N/A
                                            @endif
                                        </p>
                                        <p class="mb-1"><strong>From:</strong> {{ $bus->route->start_point }}</p>
                                        <p class="mb-2">
                                            <span class="badge {{$bus->trip_status==1?'bg-success':'bg-danger'}}">
                                                {{$bus->trip_status==1?"Bus started":"Bus stopped" }}
                                            </span>
                                        </p>
                                        <div class="d-flex flex-wrap gap-2">
                                            <button class="btn btn-primary btn-sm see-location w-100" data-bus="{{ $bus->id }}">See Location</button>
                                            @if($bus->driver)
                                                <a href="tel:{{ $bus->driver->mobile }}" class="btn btn-success btn-sm w-100">Call Driver</a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                    </div>
                </div>

                <div id="map"></div>
            @endif
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <div class="copyright">
            <p>Copyright &copy; Designed & Developed by <a href="https://nrtechbd.com">NR TECH BD</a> 2025</p>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="{{asset('/assets/student')}}/plugins/common/common.min.js"></script>
<script src="{{asset('/assets/student')}}/js/custom.min.js"></script>
<script src="{{asset('/assets/student')}}/js/settings.js"></script>
<script src="{{asset('/assets/student')}}/js/gleek.js"></script>
<script src="{{asset('/assets/student')}}/js/styleSwitcher.js"></script>
<script src="https://cdn.jsdelivr.net/npm/notyf/notyf.min.js"></script>

<script>
    let map;
    let marker;
    let selectedBusId = localStorage.getItem('selectedBusId'); // restore last bus

    function initMap(lat = 23.8646, lng = 89.9505) {
        const center = { lat: lat, lng: lng };
        map = new google.maps.Map(document.getElementById("map"), {
            center: center,
            zoom: 12,
        });
        marker = new google.maps.Marker({
            map: map,
            position: center,
            title: "Bus Location",
        });
    }

    function loadBusLocation(busId) {
        fetch(`/student/bus/${busId}/location`)
            .then(res => res.json())
            .then(data => {
                if(data && data.latitude && data.longitude){
                    const pos = { lat: parseFloat(data.latitude), lng: parseFloat(data.longitude) };
                    document.getElementById('map').style.display = 'block';
                    if(!map) {
                        initMap(pos.lat, pos.lng);
                    } else {
                        map.setCenter(pos);
                        marker.setPosition(pos);
                    }
                    marker.setTitle('Bus Location');
                } else {
                    console.warn('Bus location not available yet.');
                }
            })
            .catch(err => console.error("Error fetching location:", err));
    }

    // Event: when user clicks "See Location"
    document.querySelectorAll('.see-location').forEach(btn => {
        btn.addEventListener('click', function() {
            let busId = this.dataset.bus;
            selectedBusId = busId;
            localStorage.setItem('selectedBusId', busId); // save for reloads
            loadBusLocation(busId);
            window.scrollTo({ top: document.getElementById('map').offsetTop - 70, behavior: 'smooth' });
        });
    });

    // Auto-refresh location every 5 seconds (no full page reload)
    setInterval(function() {
        if (selectedBusId) {
            loadBusLocation(selectedBusId);
        }
    }, 5000);

    // On page load, check if a bus was already selected
    document.addEventListener('DOMContentLoaded', function () {
        if (selectedBusId) {
            loadBusLocation(selectedBusId);
        }

        // Notifications
        var notyf = new Notyf({ duration: 3000, position: { x: 'right', y: 'top' } });
        @if(\Illuminate\Support\Facades\Session::has('success'))
        notyf.success("{{ \Illuminate\Support\Facades\Session::get('success') }}");
        @endif
        @if(\Illuminate\Support\Facades\Session::has('error'))
        notyf.error("{{ \Illuminate\Support\Facades\Session::get('error') }}");
        @endif
    });
</script>

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBPWjOIzGEk4bn_N5Uj4Jijb-evqQKyVqY&callback=initMap" async defer></script>
</body>
</html>
