  <div class="newsletter-show-footer">
      <a href="{{ route('newsletters.index') }}" class="newsletter-footer-back">
          <i class="fas fa-arrow-left"></i>
          Back to Subscribers
      </a>

      <form action="{{ route('newsletters.destroy', $newsletter->id) }}" method="POST"
          onsubmit="return confirm('Are you sure you want to delete this subscriber?')">

          @csrf
          @method('DELETE')

          <button type="submit" class="newsletter-footer-delete">
              <i class="fas fa-trash-alt"></i>
              Delete Subscriber
          </button>
      </form>
  </div>
