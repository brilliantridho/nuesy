@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<div class="position-relative overflow-hidden mb-5" style="background: var(--gradient-primary); border-radius: 0 0 50px 50px;">
    <div class="container py-5">
        <div class="row align-items-center py-5">
            <div class="col-lg-6 text-white" data-aos="fade-right">
                <h1 class="display-3 fw-bold mb-4">Temukan Nutrisi untuk Hidup Lebih Sehat</h1>
                <p class="lead mb-5 opacity-75">Nuesy membantu Anda menemukan makanan berdasarkan nutrisi yang Anda butuhkan untuk gaya hidup yang lebih sehat dan berenergi.</p>
                <div class="d-flex gap-3 mb-4">
                    <a href="{{ route('foods.index') }}" class="btn btn-light btn-lg px-5 py-3 rounded-pill shadow-lg fw-bold text-primary">
                        <i class="fas fa-utensils me-2"></i> Jelajahi Makanan
                    </a>
                    <a href="{{ route('nutrients.index') }}" class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill fw-bold">
                        <i class="fas fa-leaf me-2"></i> Lihat Nutrisi
                    </a>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block" data-aos="fade-left">
                <div class="position-relative" style="height: 400px;">
                    <!-- Abstract shapes or images could go here -->
                    <div class="glass-card p-4 position-absolute top-50 start-50 translate-middle text-center" style="width: 300px; background: rgba(255,255,255,0.1);">
                        <i class="fas fa-heartbeat fa-5x text-white mb-3"></i>
                        <h3 class="text-white">Hidup Sehat</h3>
                        <p class="text-white opacity-75">Mulai dari makanan yang tepat</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">

    <div class="row mb-5 py-4">
        <div class="col-lg-5 mb-4 mb-lg-0" data-aos="fade-up">
            <div class="glass-card p-5 h-100">
                <h2 class="fw-bold mb-4" style="background: var(--gradient-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Cari Berdasarkan Nutrisi</h2>
                <p class="mb-4 text-muted">Pilih nutrisi yang Anda butuhkan dan temukan makanan yang mengandungnya.</p>
                <form action="{{ route('foods.filter') }}" method="GET">
                    <div class="form-group mb-4">
                        <select name="nutrient_id" id="nutrient_id" class="form-select form-select-lg border-0 shadow-sm">
                            @foreach($nutrients as $nutrient)
                                <option value="{{ $nutrient->id }}">{{ $nutrient->name }} ({{ $nutrient->unit }})</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-3 shadow-lg">
                        <i class="fas fa-search me-2"></i> Temukan Makanan
                    </button>
                </form>
            </div>
        </div>
        
        <div class="col-lg-7" data-aos="fade-up" data-aos-delay="100">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold mb-0">Makanan Populer</h2>
                <a href="{{ route('foods.index') }}" class="btn btn-outline-primary rounded-pill">Lihat Semua</a>
            </div>
            <div class="row g-4">
                @foreach($foods->take(4) as $index => $food)
                    <div class="col-md-6">
                        <div class="glass-card h-100 d-flex flex-column" data-aos="fade-up" data-aos-delay="{{ 150 + ($index * 50) }}">
                            <div class="position-relative overflow-hidden rounded-top" style="height: 180px;">
                                @if($food->image_path)
                                    <img src="{{ asset($food->image_path) }}" class="w-100 h-100" alt="{{ $food->name }}" style="object-fit: cover; transition: transform 0.5s ease;">
                                @else
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light text-muted">
                                        <i class="fas fa-image fa-3x"></i>
                                    </div>
                                @endif
                                <div class="position-absolute bottom-0 start-0 w-100 p-3" style="background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);">
                                    <h5 class="text-white mb-0 fw-bold">{{ $food->name }}</h5>
                                </div>
                            </div>
                            <div class="card-body p-4 d-flex flex-column flex-grow-1">
                                <p class="card-text text-muted small mb-3">{{ Str::limit($food->description, 80) }}</p>
                                <div class="mt-auto d-flex justify-content-between align-items-center">
                                    <span class="badge bg-light text-dark border">{{ $food->category }}</span>
                                    <a href="{{ route('foods.show', $food->id) }}" class="btn btn-sm btn-primary rounded-pill px-3">
                                        Detail <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="row py-5">
        <div class="col-12 text-center mb-5" data-aos="fade-up">
            <h2 class="fw-bold mb-3">Nutrisi Penting</h2>
            <p class="lead text-muted">Kenali nutrisi-nutrisi penting yang dibutuhkan tubuh Anda</p>
        </div>
    
        <div class="row g-4 px-4">
            @foreach($nutrients->take(6) as $index => $nutrient)
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    <div class="glass-card h-100 p-4 text-center hover-lift">
                        <div class="rounded-circle p-3 d-inline-block mb-3 text-white shadow-sm" style="background: var(--gradient-accent);">
                            <i class="fas fa-atom fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-2">{{ $nutrient->name }}</h4>
                        <p class="text-muted small mb-3">{{ Str::limit($nutrient->description ?? 'Nutrisi penting untuk tubuh.', 80) }}</p>
                        <a href="{{ route('nutrients.show', $nutrient->id) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                            Pelajari Lebih Lanjut
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<style>
    .glass-card img:hover {
        transform: scale(1.1);
    }
    .hover-lift {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .hover-lift:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }
</style>
@endsection