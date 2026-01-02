@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Hero Section -->
    <div class="glass-card mb-5 overflow-hidden position-relative">
        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: var(--gradient-primary); opacity: 0.1; z-index: -1;"></div>
        <div class="container text-center py-5">
            <h1 class="display-4 fw-bold mb-3" style="background: var(--gradient-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Daftar Makanan Sehat</h1>
            <p class="lead mb-4">Temukan berbagai makanan bergizi untuk kebutuhan nutrisi Anda</p>
            
            <div class="d-flex justify-content-center gap-2 flex-wrap mb-4">
                <span class="badge rounded-pill bg-white text-primary shadow-sm px-3 py-2"><i class="fas fa-apple-alt me-1"></i> Buah</span>
                <span class="badge rounded-pill bg-white text-success shadow-sm px-3 py-2"><i class="fas fa-carrot me-1"></i> Sayuran</span>
                <span class="badge rounded-pill bg-white text-danger shadow-sm px-3 py-2"><i class="fas fa-drumstick-bite me-1"></i> Protein</span>
                <span class="badge rounded-pill bg-white text-warning shadow-sm px-3 py-2"><i class="fas fa-bread-slice me-1"></i> Karbohidrat</span>
                <span class="badge rounded-pill bg-white text-info shadow-sm px-3 py-2"><i class="fas fa-cheese me-1"></i> Dairy</span>
            </div>

            <a href="{{ route('foods.create') }}" class="btn btn-primary btn-lg shadow-lg">
                <i class="fas fa-plus-circle me-2"></i> Tambah Makanan Baru
            </a>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="glass-card p-4">
                <div class="d-flex align-items-center mb-4">
                    <div class="rounded-circle p-3 me-3 text-white shadow-sm" style="background: var(--gradient-primary);">
                        <i class="fas fa-filter fa-lg"></i>
                    </div>
                    <h3 class="mb-0 fw-bold">Filter Nutrisi</h3>
                </div>
                
                <form action="{{ route('foods.filter') }}" method="GET" class="row g-3">
                    <div class="col-md-9">
                        <select name="nutrient_id" id="nutrient_id" class="form-select form-select-lg border-0 shadow-sm">
                            <option value="" selected disabled>Pilih Nutrisi...</option>
                            @foreach(\App\Models\Nutrient::all() as $nutrient)
                                <option value="{{ $nutrient->id }}">{{ $nutrient->name }} ({{ $nutrient->unit }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100 h-100">
                            <i class="fas fa-search me-2"></i> Cari
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Food Grid -->
    <div class="row g-4">
        @forelse($foods as $food)
            <div class="col-md-4">
                <div class="glass-card h-100 d-flex flex-column">
                    <div class="position-relative overflow-hidden rounded-top" style="height: 220px;">
                        @if($food->image_path)
                            <img src="{{ asset($food->image_path) }}" class="w-100 h-100" alt="{{ $food->name }}" style="object-fit: cover; transition: transform 0.5s ease;">
                        @else
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light text-muted">
                                <i class="fas fa-image fa-3x"></i>
                            </div>
                        @endif
                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="badge bg-white text-dark shadow-sm">{{ $food->category }}</span>
                        </div>
                    </div>
                    
                    <div class="card-body p-4 d-flex flex-column flex-grow-1">
                        <h4 class="card-title fw-bold mb-2">{{ $food->name }}</h4>
                        <p class="card-text text-muted mb-4 small">{{ Str::limit($food->description, 80) }}</p>
                        
                        <div class="mt-auto">
                            <div class="mb-3">
                                <h6 class="text-uppercase text-muted small fw-bold mb-2"><i class="fas fa-flask me-1"></i> Nutrisi Utama</h6>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($food->nutrients->take(3) as $nutrient)
                                        <span class="badge bg-light text-primary border border-primary border-opacity-25 rounded-pill">
                                            {{ $nutrient->name }}
                                        </span>
                                    @endforeach
                                    @if($food->nutrients->count() > 3)
                                        <span class="badge bg-light text-muted border rounded-pill">+{{ $food->nutrients->count() - 3 }}</span>
                                    @endif
                                </div>
                            </div>
                            
                            <a href="{{ route('foods.show', $food->id) }}" class="btn btn-outline-primary w-100 rounded-pill">
                                Detail <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="glass-card p-5 text-center">
                    <div class="mb-4 text-muted opacity-50">
                        <i class="fas fa-search fa-4x"></i>
                    </div>
                    <h3>Tidak ada makanan yang ditemukan</h3>
                    <p class="text-muted">Coba ubah filter pencarian atau tambahkan makanan baru.</p>
                    <a href="{{ route('foods.create') }}" class="btn btn-primary mt-3">
                        <i class="fas fa-plus me-2"></i> Tambah Makanan
                    </a>
                </div>
            </div>
        @endforelse
    </div>
</div>

<style>
    .glass-card img:hover {
        transform: scale(1.1);
    }
</style>
@endsection