  <div class="col-md-3 mb-3">
      <div
          class="border rounded-lg p-3 h-100 {{ $schedule->is_booked ? 'border-danger bg-light' : 'border-success bg-white' }}">
          @include('backend.doctor_schedule_section.partial_layout.index_page.part_2a')
          <hr>
          @include('backend.doctor_schedule_section.partial_layout.index_page.part_2b')
      </div>
  </div>
