<tr class="service-table-row"
    data-search="{{ strtolower($service->title . ' ' . $service->description . ' ' . $service->price) }}">

    <td>{{ $loop->iteration }}</td>

    <td>
        <button type="button" class="service-table-image-btn provider-modal-trigger" data-bs-toggle="modal"
            data-bs-target="#serviceModal" data-title="{{ $service->service_modal_data['title'] ?? $service->title }}"
            data-price="{{ $service->service_modal_data['price'] ?? $service->price }}"
            data-image="{{ $service->service_modal_data['image'] ?? '' }}"
            data-default-image="{{ asset('uploads/images/default.jpg') }}"
            data-description="{{ $service->service_modal_data['description'] ?? $service->description }}"
            data-instructions="{{ $service->service_modal_data['instructions'] ?? '' }}">

            <img src="{{ $service->service_image_url ?? asset('uploads/images/default.jpg') }}"
                alt="{{ $service->title }}"
                onerror="this.onerror=null;this.src='{{ asset('uploads/images/default.jpg') }}';">
        </button>
    </td>

    <td>
        <strong class="service-table-title">{{ $service->title }}</strong>
    </td>

    <td>
        <strong class="service-index-price">
            ৳ {{ number_format($service->price, 2) }}
        </strong>
    </td>

    <td>
        <span class="service-table-description">
            {{ \Illuminate\Support\Str::limit($service->description ?: 'No description', 65) }}
        </span>
    </td>

    <td>
        <div class="service-index-actions">
            <a href="{{ route('services.show', $service->id) }}" class="btn service-index-view-btn">
                <i class="fas fa-eye"></i>
                View
            </a>

            <a href="{{ route('services.edit', $service->id) }}" class="btn service-index-edit-btn">
                <i class="fas fa-edit"></i>
                Edit
            </a>

            <form action="{{ route('services.destroy', $service->id) }}" method="POST"
                class="service-index-delete-form"
                onsubmit="return confirm('Are you sure you want to delete this service?')">
                @csrf
                @method('DELETE')

                <button type="submit" class="btn service-index-delete-btn">
                    <i class="fas fa-trash"></i>
                    Delete
                </button>
            </form>
        </div>
    </td>
</tr>
