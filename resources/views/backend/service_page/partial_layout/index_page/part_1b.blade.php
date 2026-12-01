<tbody>
    @forelse ($services as $service)
        <tr>
            <td class="service-index-number">
                {{ $loop->iteration }}
            </td>
            <td class="service-index-image-cell">

                {{-- Service Image --}}
                {{-- <div class="service-index-image-frame">
                    <img src="{{ $service->service_image_url }}" alt="{{ $service->service_name ?? 'Service' }}"
                        class="service-index-image" loading="lazy"
                        onerror="this.onerror=null; this.src='{{ asset('uploads/images/default.jpg') }}';">
                </div> --}}

                {{-- Provider Information --}}
                <button type="button" class="provider-cell provider-modal-trigger" data-bs-toggle="modal"
                    data-bs-target="#serviceModal" data-title="{{ $service->service_modal_data['title'] ?? '' }}"
                    data-price="{{ $service->service_modal_data['price'] ?? '0.00' }}"
                    data-image="{{ $service->service_modal_data['image'] ?? '' }}"
                    data-default-image="{{ asset('uploads/images/default.jpg') }}"
                    data-description="{{ $service->service_modal_data['description'] ?? '' }}"
                    data-instructions="{{ $service->service_modal_data['instructions'] ?? '' }}"
                    aria-label="View service details">

                    <div class="service-index-image-frame">
                        <img src="{{ $service->service_image_url }}" alt="{{ $service->service_name ?? 'Service' }}"
                            class="service-index-image" loading="lazy"
                            onerror="this.onerror=null; this.src='{{ asset('uploads/images/default.jpg') }}';">
                    </div>
                </button>
            </td>
            <td>
                <span class="service-index-title">
                    {{ $service->title }}
                </span>
            </td>
            <td>
                <span class="service-index-price">
                    ৳ {{ number_format($service->price, 2) }}
                </span>
            </td>
            <td class="service-index-action-cell">
                <div class="service-index-actions d-flex align-items-center">
                    <a href="{{ route('services.show', $service->id) }}" class="btn service-index-view-btn"
                        title="View Service">
                        <i class="fas fa-eye"></i>
                        <span>View Data</span>
                    </a>
                    <a href="{{ route('services.edit', $service->id) }}" class="btn service-index-edit-btn"
                        title="Edit Service">
                        <i class="fas fa-edit"></i>
                        <span>Edit Data</span>
                    </a>
                    <form action="{{ route('services.destroy', $service->id) }}" method="POST"
                        class="service-index-delete-form"
                        onsubmit="return confirm('Are you sure you want to delete this service?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn service-index-delete-btn" title="Delete Service">
                            <i class="fas fa-trash"></i>
                            <span>Delete Data</span>
                        </button>
                    </form>
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5" class="service-index-empty">
                <i class="fas fa-notes-medical fa-2x mb-2 d-block"></i>
                No services found.
            </td>
        </tr>
    @endforelse
</tbody>
