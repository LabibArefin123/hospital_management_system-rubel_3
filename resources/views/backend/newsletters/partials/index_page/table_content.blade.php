<div class="newsletter-table-wrapper">
    <table class="table newsletter-table">
        <thead>
            <tr>
                <th class="newsletter-sl">#</th>
                <th>Email Address</th>
                <th>Domain</th>
                <th>Subscribed At</th>
                <th class="newsletter-action-heading">Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($newsletters as $key => $item)
                <tr>
                    <td class="newsletter-sl">{{ $loop->iteration }} </td>
                    <td>
                        <div class="newsletter-email">
                            <span class="newsletter-email-icon">
                                <i class="fas fa-envelope"></i>
                            </span>

                            <span>{{ $item->email }}</span>
                        </div>
                    </td>

                    <td>
                        <span class="newsletter-domain">
                            <i class="fas fa-globe"></i>
                            {{ $item->domain ?: 'N/A' }}
                        </span>
                    </td>

                    <td>
                        <div class="newsletter-date">
                            <span> {{ $item->created_at?->format('d M Y') ?? 'N/A' }} </span>
                            <small>{{ $item->created_at?->format('h:i:s A') ?? '' }} </small>
                        </div>
                    </td>

                    <td class="newsletter-action-cell">
                        <div class="newsletter-actions">
                            <a href="{{ route('newsletters.show', $item->id) }}"
                                class="newsletter-action-btn newsletter-view-btn" title="View Subscriber">
                                <i class="fas fa-eye"></i>
                                <span>View</span>
                            </a>

                            <form action="{{ route('newsletters.destroy', $item->id) }}" method="POST"
                                class="newsletter-delete-form"
                                onsubmit="return confirm('Are you sure you want to delete this subscriber?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="newsletter-action-btn newsletter-delete-btn"
                                    title="Delete Subscriber">
                                    <i class="fas fa-trash-alt"></i>
                                    <span>Delete</span>
                                </button>

                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        <div class="newsletter-empty-state">
                            <div class="newsletter-empty-icon">
                                <i class="fas fa-envelope-open"></i>
                            </div>

                            <h4>No Subscribers Found</h4>
                            <p>There are currently no newsletter subscribers available.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
