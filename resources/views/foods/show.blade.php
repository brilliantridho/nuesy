@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb glass-card px-4 py-3 mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none"><i class="fas fa-home me-1"></i> Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('foods.index') }}" class="text-decoration-none"><i class="fas fa-apple-alt me-1"></i> Makanan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $food->name }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-5">
            <div class="glass-card p-4 mb-4 h-100">
                <div class="position-relative overflow-hidden rounded-4 mb-4 shadow-sm" style="height: 400px;">
                    @if($food->image_path)
                        <img src="{{ asset($food->image_path) }}" class="w-100 h-100" alt="{{ $food->name }}" style="object-fit: cover;">
                    @else
                        <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light text-muted">
                            <i class="fas fa-image fa-4x"></i>
                        </div>
                    @endif
                    <div class="position-absolute top-0 end-0 m-3">
                        <span class="badge bg-white text-dark shadow-sm p-2 px-3">
                            @php
                                $categoryIcons = [
                                    'Buah' => 'apple-alt',
                                    'Sayuran' => 'carrot',
                                    'Protein' => 'drumstick-bite',
                                    'Karbohidrat' => 'bread-slice',
                                    'Dairy' => 'cheese'
                                ];
                                $icon = $categoryIcons[$food->category] ?? 'utensils';
                            @endphp
                            <i class="fas fa-{{ $icon }} me-1"></i> {{ $food->category }}
                        </span>
                    </div>
                </div>
                
                <div class="glass-card p-4 bg-white bg-opacity-50">
                    <h5 class="mb-3 fw-bold"><i class="fas fa-info-circle me-2 text-primary"></i>Fakta Makanan</h5>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2 d-flex align-items-center"><i class="fas fa-check-circle me-2 text-success"></i>Sumber nutrisi penting</li>
                        <li class="mb-2 d-flex align-items-center"><i class="fas fa-check-circle me-2 text-success"></i>Bagian dari diet seimbang</li>
                        <li class="d-flex align-items-center"><i class="fas fa-check-circle me-2 text-success"></i>Mendukung kesehatan optimal</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="col-md-7">
            <div class="glass-card p-5 mb-4">
                <h1 class="display-5 fw-bold mb-4" style="background: var(--gradient-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">{{ $food->name }}</h1>
                
                <div class="mb-5">
                    <h5 class="mb-3 fw-bold text-uppercase text-muted small"><i class="fas fa-align-left me-2"></i>Deskripsi</h5>
                    <p class="lead" style="line-height: 1.8;">{{ $food->description }}</p>
                </div>

                <div class="d-flex align-items-center mb-4">
                    <div class="rounded-circle p-3 me-3 text-white shadow-sm" style="background: var(--gradient-primary);">
                        <i class="fas fa-flask fa-lg"></i>
                    </div>
                    <h4 class="mb-0 fw-bold">Kandungan Nutrisi</h4>
                </div>
                
                <div class="table-responsive rounded-3 overflow-hidden shadow-sm">
                    <table class="table table-hover mb-0 bg-white bg-opacity-50">
                        <thead class="bg-light">
                            <tr>
                                <th class="py-3 ps-4">Nutrisi</th>
                                <th class="py-3">Jumlah</th>
                                <th class="py-3">Satuan</th>
                                <th class="py-3 pe-4 text-end">Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($food->nutrients as $nutrient)
                                <tr>
                                    <td class="ps-4 py-3 fw-bold">{{ $nutrient->name }}</td>
                                    <td class="py-3">{{ $nutrient->pivot->amount }}</td>
                                    <td class="py-3">{{ $nutrient->unit }}</td>
                                    <td class="pe-4 py-3 text-end">
                                        <a href="{{ route('nutrients.show', $nutrient->id) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                            <i class="fas fa-info-circle"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <i class="fas fa-exclamation-circle fa-2x mb-3 text-muted opacity-50"></i>
                                        <p class="text-muted mb-0">Tidak ada data nutrisi tersedia</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-12 text-center mb-4">
            <h2 class="fw-bold mb-3" style="background: var(--gradient-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Makanan Terkait</h2>
            <p class="lead text-muted">Makanan lain dalam kategori {{ $food->category }}</p>
        </div>
        
        <div class="row g-4">
            @foreach(\App\Models\Food::where('category', $food->category)->where('id', '!=', $food->id)->take(3)->get() as $relatedFood)
                <div class="col-md-4">
                    <div class="glass-card h-100 d-flex flex-column">
                        <div class="position-relative overflow-hidden rounded-top" style="height: 200px;">
                            @if($relatedFood->image_path)
                                <img src="{{ asset($relatedFood->image_path) }}" class="w-100 h-100" alt="{{ $relatedFood->name }}" style="object-fit: cover; transition: transform 0.5s ease;">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light text-muted">
                                    <i class="fas fa-image fa-3x"></i>
                                </div>
                            @endif
                            <div class="position-absolute bottom-0 start-0 w-100 p-3" style="background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);">
                                <h5 class="text-white mb-0 fw-bold">{{ $relatedFood->name }}</h5>
                            </div>
                        </div>
                        <div class="card-body p-4 d-flex flex-column flex-grow-1">
                            <p class="card-text text-muted small mb-3">{{ Str::limit($relatedFood->description, 80) }}</p>
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <span class="badge bg-light text-dark border">{{ $relatedFood->category }}</span>
                                <a href="{{ route('foods.show', $relatedFood->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                    Detail <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="col-12 text-center mt-5">
            <a href="{{ route('foods.index') }}" class="btn btn-outline-primary rounded-pill px-5 py-3 shadow-sm">
                <i class="fas fa-list-ul me-2"></i> Lihat Semua Makanan
            </a>
        </div>
    </div>
</div>

<style>
    .glass-card img:hover {
        transform: scale(1.1);
    }
</style>
@endsection