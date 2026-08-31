<div class="row g-4">
    @forelse($equipmentList as $eq)
        <div class="col-md-6 col-lg-4">
            <div class="equipment-card">
                <div class="card-img-wrap">
                    <img src="{{ $eq->image_url }}" alt="{{ $eq->name }}">
                    <span class="card-badge status-{{ $eq->status }}">{{ str_replace('_', ' ', $eq->status) }}</span>
                    @if($eq->is_verified)
                        <span class="badge badge-verified position-absolute bottom-0 end-0 m-2">
                            <i class="fa-solid fa-circle-check text-success me-1"></i> Verified
                        </span>
                    @endif
                </div>
                <div class="p-3 d-flex flex-column flex-grow-1">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="badge bg-light text-muted border text-uppercase" style="font-size: 0.7rem;">{{ $eq->category->name ?? 'Agri Machine' }}</span>
                        <div class="text-warning small fw-bold">
                            <i class="fa-solid fa-star"></i> {{ number_format($eq->rating_avg, 1) }}
                            <span class="text-muted fw-normal">({{ $eq->rating_count }})</span>
                        </div>
                    </div>
                    <h5 class="fw-bold text-dark mb-1" style="font-size: 1.05rem;">
                        <a href="{{ route('equipment.show', $eq->slug) }}" class="text-dark text-decoration-none">{{ $eq->name }}</a>
                    </h5>
                    <p class="text-muted small mb-2"><i class="fa-solid fa-location-dot text-danger me-1"></i> {{ Str::limit($eq->current_location_name, 35) }}</p>

                    <!-- Specs Chips -->
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        @if($eq->hp_power)
                            <span class="badge bg-light text-dark border"><i class="fa-solid fa-bolt text-warning me-1"></i> {{ $eq->hp_power }} HP</span>
                        @endif
                        <span class="badge bg-light text-dark border"><i class="fa-solid fa-gas-pump text-primary me-1"></i> {{ $eq->fuel_type }}</span>
                        @if($eq->brand)
                            <span class="badge bg-light text-dark border">{{ $eq->brand }}</span>
                        @endif
                    </div>

                    <div class="mt-auto pt-3 border-top d-flex align-items-center justify-content-between">
                        <div>
                            <div class="price-tag">
                                ₹{{ number_format($eq->pricing->daily_rate ?? 0) }}
                                <span>/ day</span>
                            </div>
                            @if($eq->pricing && $eq->pricing->hourly_rate)
                                <div class="text-muted" style="font-size: 0.72rem;">₹{{ number_format($eq->pricing->hourly_rate) }} / hr</div>
                            @endif
                        </div>
                        <a href="{{ route('equipment.show', $eq->slug) }}" class="btn btn-agri-primary btn-sm px-3">
                            View & Book
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5">
            <div class="py-4">
                <i class="fa-solid fa-tractor fa-3x text-muted mb-3 opacity-50"></i>
                <h5 class="fw-bold text-dark">No Equipment Found</h5>
                <p class="text-muted small">Try adjusting your filters or search keywords.</p>
                <a href="{{ route('equipment.index') }}" class="btn btn-agri-outline btn-sm mt-2">Reset Filters</a>
            </div>
        </div>
    @endforelse
</div>
