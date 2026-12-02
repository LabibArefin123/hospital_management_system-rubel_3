<div class="service-grid-item"
    data-search="{{ strtolower($service->title . ' ' . $service->description . ' ' . $service->price) }}">

    <div class="service-grid-card">

        <div class="service-grid-image">
            <img src="{{ $service->service_image_url ?? asset('uploads/images/default.jpg') }}"
                alt="{{ $service->title }}" loading="lazy"
                onerror="this.onerror=null;this.src='{{ asset('uploads/images/default.jpg') }}';">

            <span class="service-grid-number">
                #{{ $loop->iteration }}
            </span>
        </div>

        <div class="service-grid-content">

            <h4>{{ $service->title }}</h4>

            <p class="service-grid-description">
                {{ $service->description ?: 'No description available.' }}
            </p>

            <div class="service-grid-price">
                <span>Service Price</span>
                <strong>৳ {{ number_format($service->price, 2) }}</strong>
            </div>

            <div class="service-grid-divider"></div>

            <div class="service-grid-actions">

                <button type="button" class="service-card-action service-card-view provider-modal-trigger"
                    data-bs-toggle="modal" data-bs-target="#serviceModal"
                    data-title="{{ $service->service_modal_data['title'] ?? $service->title }}"
                    data-price="{{ $service->service_modal_data['price'] ?? $service->price }}"
                    data-image="{{ $service->service_modal_data['image'] ?? '' }}"
                    data-default-image="{{ asset('uploads/images/default.jpg') }}"
                    data-description="{{ $service->service_modal_data['description'] ?? $service->description }}"
                    data-instructions="{{ $service->service_modal_data['instructions'] ?? '' }}"
                    aria-label="View service details">
                    <i class="fas fa-eye"></i>
                    View
                </button>

                <a href="{{ route('services.edit', $service->id) }}" class="service-card-action service-card-edit">
                    <i class="fas fa-edit"></i>
                    Edit
                </a>

                <form action="{{ route('services.destroy', $service->id) }}" method="POST"
                    onsubmit="return confirm('Are you sure you want to delete this service?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="service-card-action service-card-delete">
                        <i class="fas fa-trash"></i>
                        Delete
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>
