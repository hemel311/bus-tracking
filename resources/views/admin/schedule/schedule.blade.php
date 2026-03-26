@extends("admin.master")

@section('title')
    Manage Schedule || Bus Track
@endsection

@section('body')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Manage Schedule</h4>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered zero-configuration">
                                <thead>
                                <tr>
                                    <th>Bus No</th>
                                    <th>Bus Name</th>
                                    <th>Bus Route</th>
                                    <th>Departure Time</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($buses as $bus)
                                    @php
                                        $schedule = $bus->schedules->first();
                                        $departure = $schedule->departure_time ?? '';
                                        $isActive = $schedule->is_active ?? 0;
                                    @endphp
                                    <tr>
                                        <td>{{ $bus->bus_no }}</td>
                                        <td>{{ $bus->bus_name }}</td>
                                        <td>{{ $bus->route->name ?? 'N/A' }}</td>
                                        <td>
                                            <input type="time" class="form-control departure-time" data-bus-id="{{ $bus->id }}" value="{{ old('departure_time', $departure) }}">
                                        </td>
                                        <td>
                                            @if($isActive)
                                                <span class="badge bg-success text-white">Active</span>
                                            @else
                                                <span class="badge bg-danger text-white">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <form action="{{ route('schedules.update', $bus->id) }}" method="POST" class="d-flex">
                                                @csrf
                                                <input type="hidden" name="departure_time" value="{{ $departure }}" class="hidden-time">
                                                <button type="submit"
                                                        name="action"
                                                        value="activate"
                                                        class="btn btn-success me-2 activate-btn"
                                                        {{ $isActive ? 'disabled' : '' }}>
                                                    Activate
                                                </button>

                                                <button type="submit"
                                                        name="action"
                                                        value="deactivate"
                                                        class="btn btn-danger deactivate-btn"
                                                        {{ !$isActive ? 'disabled' : '' }}>
                                                    Deactivate
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                                <tfoot>
                                <tr>
                                    <th>Bus No</th>
                                    <th>Bus Name</th>
                                    <th>Bus Route</th>
                                    <th>Departure Time</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Add JavaScript to copy departure time to hidden input --}}
    <script>
        document.querySelectorAll('.activate-btn, .deactivate-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                const row = this.closest('tr');
                const timeInput = row.querySelector('.departure-time');
                const hiddenInput = row.querySelector('.hidden-time');
                hiddenInput.value = timeInput.value;
            });
        });
    </script>
@endsection
