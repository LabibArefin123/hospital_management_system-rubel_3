  <div class="doctor-schedule-actions">
      <a href="{{ route('doctor-schedules.show', $schedule->id) }}"
          class="btn btn-info btn-sm doctor-schedule-action-btn">
          <i class="fas fa-eye"></i>
      </a>
      <a href="{{ route('doctor-schedules.edit', $schedule->id) }}"
          class="btn btn-warning btn-sm doctor-schedule-action-btn">
          <i class="fas fa-edit"></i>
      </a>
      <form action="{{ route('doctor-schedules.destroy', $schedule->id) }}" method="POST"
          class="doctor-schedule-action-form">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-danger btn-sm doctor-schedule-action-btn"
              onclick="return confirm('Delete schedule?')">
              <i class="fas fa-trash"></i>
          </button>
      </form>
  </div>
