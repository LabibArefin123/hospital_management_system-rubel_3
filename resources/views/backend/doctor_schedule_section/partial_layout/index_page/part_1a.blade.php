    <div class="d-flex align-items-center">
        <div class="rounded-circle d-flex align-items-center justify-content-center mr-3" style="width:60px;height:60px;">
            @if ($doctorSchedule['doctor'] && !empty($doctorSchedule['doctor']->image))
                <img src="{{ asset($doctorSchedule['doctor']->image) }}" class="img-circle elevation-2" width="55"
                    height="55" style="object-fit:cover;" alt="{{ $doctorSchedule['doctor']->name ?? 'Doctor' }}">
            @else
                <img src="{{ asset('uploads/images/default.jpg') }}" class="img-circle elevation-2" width="55"
                    height="55" style="object-fit:cover;" alt="Default Doctor">
            @endif
        </div>
        <div>
            <h4 class="font-weight-bold mb-1">{{ $doctorSchedule['doctor']->name ?? 'N/A' }}</h4>
            <div class="d-flex flex-wrap">
                <span class="badge badge-success mr-2 px-3 py-2">{{ $doctorSchedule['available_count'] }}
                    Available</span>
                <span class="badge badge-danger px-3 py-2">{{ $doctorSchedule['booked_count'] }}
                    Booked</span>
            </div>
        </div>
    </div>
