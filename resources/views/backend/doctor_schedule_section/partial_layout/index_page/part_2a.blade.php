<div class="d-flex justify-content-between align-items-start">
    <div>
        <h6 class="font-weight-bold mb-2">
            <i class="fas fa-calendar text-info"></i>
            {{ \Carbon\Carbon::parse($schedule->date)->format('d M Y') }}
        </h6>
        <p class="mb-2">
            <i class="fas fa-clock text-success"></i>
            {{ \Carbon\Carbon::parse($schedule->time)->format('h:i A') }}
        </p>
    </div>
    <div>
        @if ($schedule->is_booked)
            <span class="badge badge-danger px-3 py-2">Booked</span>
        @else
            <span class="badge badge-success px-3 py-2">Available</span>
        @endif
    </div>
</div>
