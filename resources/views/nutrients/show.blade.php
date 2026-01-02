@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb glass-card px-4 py-3 mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none"><i class="fas fa-home me-1"></i> Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('nutrients.index') }}" class="text-decoration-none"><i class="fas fa-leaf me-1"></i> Nutrisi</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $nutrient->name }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-8">
            <div class="glass-card p-5 mb-4">
                <div class="d-flex align-items-center mb-4">
                    <div class="rounded-circle p-3 me-3 text-white shadow-sm" style="background: var(--gradient-accent);">
                        <i class="fas fa-atom fa-2x"></i>
                    </div>
                    <h1 class="display-5 fw-bold mb-0" style="background: var(--gradient-accent); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">{{ $nutrient->name }}</h1>
                </div>
                
                <div class="mb-4">
                    <span class="badge bg-light text-dark border me-2 p-2 px-3">{{ $nutrient->category ?: 'Umum' }}</span>
                    <span class="badge bg-primary p-2 px-3">Satuan: {{ $nutrient->unit }}</span>
                </div>
                
                <div class="mb-5">
                    <h5 class="fw-bold mb-3 text-muted text-uppercase small"><i class="fas fa-align-left me-2"></i>Deskripsi</h5>
                    <p class="lead" style="line-height: 1.8;">{{ $nutrient->description }}</p>
                </div>
            </div>

            <div class="glass-card p-4">
                <div class="d-flex align-items-center mb-4">
                    <div class="rounded-circle p-2 me-3 bg-success text-white shadow-sm">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h4 class="mb-0 fw-bold">Makanan yang Mengandung {{ $nutrient->name }}</h4>
                </div>
                
                <div class="table-responsive rounded-3 overflow-hidden shadow-sm">
                    <table class="table table-hover mb-0 bg-white bg-opacity-50">
                        <thead class="bg-light">
                            <tr>
                                <th class="py-3 ps-4">Makanan</th>
                                <th class="py-3">Jumlah</th>
                                <th class="py-3">Kategori</th>
                                <th class="py-3 pe-4 text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($nutrient->foods as $food)
                                <tr>
                                    <td class="ps-4 py-3 fw-bold">{{ $food->name }}</td>
                                    <td class="py-3">{{ $food->pivot->amount }} {{ $nutrient->unit }}</td>
                                    <td class="py-3"><span class="badge bg-light text-dark border">{{ $food->category }}</span></td>
                                    <td class="pe-4 py-3 text-end">
                                        <a href="{{ route('foods.show', $food->id) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                            Detail <i class="fas fa-arrow-right ms-1"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <i class="fas fa-search fa-2x mb-3 opacity-50"></i>
                                        <p class="mb-0">Tidak ada makanan yang mengandung nutrisi ini</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="glass-card p-4 mb-4 text-center">
                <div class="mb-3 text-primary">
                    <i class="fas fa-search fa-3x"></i>
                </div>
                <h4 class="fw-bold mb-3">Cari Makanan</h4>
                <p class="text-muted mb-4">Ingin menemukan makanan yang mengandung {{ $nutrient->name }}?</p>
                <a href="{{ route('foods.filter') }}?nutrient_id={{ $nutrient->id }}" class="btn btn-primary w-100 rounded-pill shadow-sm">
                    <i class="fas fa-search me-2"></i> Cari Sekarang
                </a>
            </div>

            <div class="glass-card p-4">
                <h5 class="fw-bold mb-4 pb-2 border-bottom">Nutrisi Terkait</h5>
                <ul class="list-group list-group-flush bg-transparent">
                    @foreach(\App\Models\Nutrient::where('category', $nutrient->category)->where('id', '!=', $nutrient->id)->take(5)->get() as $relatedNutrient)
                        <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center px-0 py-3 border-bottom-0">
                            <a href="{{ route('nutrients.show', $relatedNutrient->id) }}" class="text-decoration-none fw-bold text-dark hover-primary">
                                {{ $relatedNutrient->name }}
                            </a>
                            <span class="badge bg-light text-primary border rounded-pill">{{ $relatedNutrient->foods->count() }} makanan</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-primary:hover {
        color: var(--primary-color) !important;
    }
</style>
@endsection