@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="glass-card mb-5 overflow-hidden position-relative">
        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: var(--gradient-accent); opacity: 0.1; z-index: -1;"></div>
        <div class="container text-center py-5">
            <h1 class="display-4 fw-bold mb-3" style="background: var(--gradient-accent); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Daftar Nutrisi</h1>
            <p class="lead mb-4">Temukan berbagai nutrisi penting untuk kesehatan Anda</p>
        </div>
    </div>

    <div class="row g-4">
        @forelse($nutrients as $nutrient)
            <div class="col-md-4">
                <div class="glass-card h-100 d-flex flex-column hover-lift">
                    <div class="card-body p-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex align-items-center mb-3">
                            <div class="rounded-circle p-3 me-3 text-white shadow-sm" style="background: var(--gradient-accent);">
                                <i class="fas fa-atom fa-lg"></i>
                            </div>
                            <h5 class="card-title fw-bold mb-0">{{ $nutrient->name }}</h5>
                        </div>
                        
                        <p class="card-text text-muted small mb-4">{{ Str::limit($nutrient->description, 100) }}</p>
                        
                        <div class="mb-3">
                            <span class="badge bg-light text-dark border">{{ $nutrient->category ?: 'Umum' }}</span>
                        </div>
                        
                        <div class="mb-4">
                            <small class="text-muted d-block mb-2 fw-bold">Ditemukan pada:</small>
                            <div class="d-flex flex-wrap gap-1">
                                @foreach($nutrient->foods->take(3) as $food)
                                    <span class="badge bg-white text-success border border-success border-opacity-25">{{ $food->name }}</span>
                                @endforeach
                                @if($nutrient->foods->count() > 3)
                                    <span class="badge bg-light text-muted border">+{{ $nutrient->foods->count() - 3 }}</span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="mt-auto d-flex gap-2">
                            <a href="{{ route('nutrients.show', $nutrient->id) }}" class="btn btn-primary btn-sm flex-grow-1 rounded-pill">Detail</a>
                            <a href="{{ route('foods.filter') }}?nutrient_id={{ $nutrient->id }}" class="btn btn-outline-primary btn-sm flex-grow-1 rounded-pill">Cari Makanan</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="glass-card p-5">
                    <i class="fas fa-flask fa-3x mb-3 text-muted opacity-50"></i>
                    <h3>Tidak ada nutrisi yang ditemukan</h3>
                    <p class="text-muted">Silakan tambahkan data nutrisi terlebih dahulu.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>

<style>
    .hover-lift {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }
</style>
@endsection