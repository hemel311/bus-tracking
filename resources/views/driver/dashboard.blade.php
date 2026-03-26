<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="theme-name" content="quixlab" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Driver Dashboard</title>
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('/assets/driver/images/npi.png') }}">

    <!-- Styles -->
    <link href="{{ asset('/assets/driver/plugins/pg-calendar/css/pignose.calendar.min.css') }}" rel="stylesheet">
    <link href="{{ asset('/assets/driver/plugins/chartist/css/chartist.min.css') }}" rel="stylesheet">
    <link href="{{ asset('/assets/driver/plugins/chartist-plugin-tooltips/css/chartist-plugin-tooltip.css') }}" rel="stylesheet">
    <link href="{{ asset('/assets/driver/css/style.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf/notyf.min.css">
</head>

<body>
<div id="preloader">
    <div class="loader">
        <svg class="circular" viewBox="25 25 50 50">
            <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="3" stroke-miterlimit="10"/>
        </svg>
    </div>
</div>

<div id="main-wrapper">

    <!-- Nav header -->
    <div class="nav-header">
        <div class="brand-logo">
            <a href="{{ url('/') }}">
                <b class="logo-abbr">
                    <img src="{{ asset('/assets/driver/images/npi.png') }}" alt="logo" style="max-height: 40px;">
                </b>
                <span class="brand-title">
                    <img src="{{ asset('/assets/driver/images/npi.png') }}" alt="full logo" style="max-height: 60px;">
                </span>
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
                            <img src="{{ asset('/assets/driver/images/user/form-user.png') }}" height="40" width="40" alt="">
                        </div>
                        <div class="drop-down dropdown-profile animated fadeIn dropdown-menu">
                            <div class="dropdown-content-body">
                                <ul>
                                    <form action="{{ route('driver.logout') }}" method="POST">
                                        @csrf
                                        <li>
                                            <button type="submit" @if($bus && $bus->trip_status) disabled @endif>
                                                <i class="icon-key"></i> Logout
                                            </button>
                                        </li>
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
        <div class="container-fluid mt-3">
            <h3>Assigned Bus</h3>

            @if($bus && $activeSchedule)
                <table class="table table-bordered mt-3">
                    <tbody>
                    <tr>
                        <th>Bus No</th>
                        <td>{{ $bus->bus_no }}</td>
                    </tr>
                    <tr>
                        <th>Bus Name</th>
                        <td>{{ $bus->bus_name }}</td>
                    </tr>
                    <tr>
                        <th>Route</th>
                        <td>{{ $bus->route->name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Departure Time</th>
                        <td>{{ \Carbon\Carbon::parse($activeSchedule->departure_time)->format('H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Trip Status</th>
                        <td>
                            <button id="startTrip" class="btn btn-primary">
                                {{ $bus->trip_status ? 'Stop Trip' : 'Start Trip' }}
                            </button>
                            <p id="status" class="mt-2">{{ $bus->trip_status ? 'Trip started.' : 'Trip stopped.' }}</p>
                        </td>
                    </tr>
                    </tbody>
                </table>
            @else
                <p>No active schedule at the moment.</p>
            @endif
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <div class="copyright">
            <p>Copyright &copy; Designed & Developed by <a href="https://nrtechbd.com">NR IT INSTITUTE</a></p>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="{{ asset('/assets/driver/plugins/common/common.min.js') }}"></script>
<script src="{{ asset('/assets/driver/js/custom.min.js') }}"></script>
<script src="{{ asset('/assets/driver/js/settings.js') }}"></script>
<script src="{{ asset('/assets/driver/js/gleek.js') }}"></script>
<script src="{{ asset('/assets/driver/js/styleSwitcher.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/notyf/notyf.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const startTripBtn = document.getElementById('startTrip');
        const statusEl = document.getElementById('status');
        let tripStarted = {{ $bus->trip_status ? 'true' : 'false' }};
        let watchId = null;

        function startWatching(){
            if(navigator.geolocation){
                watchId = navigator.geolocation.watchPosition(function(position){
                    const formData = new FormData();
                    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
                    formData.append('latitude', position.coords.latitude);
                    formData.append('longitude', position.coords.longitude);

                    fetch('{{ route('driver.location.update') }}', {
                        method: 'POST',
                        body: formData
                    })
                        .then(res => res.json())
                        .then(data => {
                            if(data.success){
                                statusEl.innerText = 'Location sent: ' + new Date().toLocaleTimeString();
                            }
                        });
                }, console.error, { enableHighAccuracy: true, maximumAge: 0, timeout: 5000 });
            } else {
                alert('Geolocation not supported by this browser.');
            }
        }

        function stopWatching(){
            if(watchId !== null){
                navigator.geolocation.clearWatch(watchId);
                watchId = null;
            }
        }

        if(tripStarted) startWatching();

        startTripBtn?.addEventListener('click', function(){
            const action = tripStarted ? 'stop' : 'start';

            fetch('{{ route('driver.trip.status') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ action })
            })
                .then(res => res.json())
                .then(data => {
                    if(data.success){
                        tripStarted = !tripStarted;
                        startTripBtn.innerText = tripStarted ? 'Stop Trip' : 'Start Trip';
                        statusEl.innerText = tripStarted ? 'Trip started. Sending location...' : 'Trip stopped.';
                        tripStarted ? startWatching() : stopWatching();
                    } else {
                        alert(data.message || 'Failed to update trip status.');
                    }
                })
                .catch(err => console.error(err));
        });

        // Notyf notifications
        const notyf = new Notyf({ duration: 3000, position: { x: 'right', y: 'top' } });
        @if(session('success'))
        notyf.success("{{ session('success') }}");
        @endif
        @if(session('error'))
        notyf.error("{{ session('error') }}");
        @endif
    });
</script>

</body>
</html>
