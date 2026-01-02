@extends('layouts.app')

@section('content')
<div class="container">
    <div class="hero-section rounded">
        <div class="container text-center">
            <h1 class="display-4">Makanan dengan {{ $nutrient->name }}</h1>
            <p class="lead">Daftar makanan yang mengandung {{ $nutrient->name }}</p>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h3>Tentang {{ $nutrient->name }}</h3>
                </div>
                <div class="card-body">
                    <p>{{ $nutrient->description }}</p>
                    <a href="{{ route('nutrients.show', $nutrient->id) }}" class="btn btn-outline-info">Lihat Detail Nutrisi</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        @forelse($foods as $food)
            <div class="col-md-4 mb-4">
                <div class="card h-100 food-card">
                    <img src="{{ asset($food->image_path) }}" class="card-img-top" alt="{{ $food->name }}">
                    <div class="card-body">
                        <h5 class="card-title">{{ $food->name }}</h5>
                        <p class="card-text">{{ Str::limit($food->description, 100) }}</p>
                        
                        <div class="mb-3">
                            <strong>Kandungan {{ $nutrient->name }}:</strong>
                            <p>
                                @php
                                    $amount = $food->nutrients->where('id', $nutrient->id)->first()->pivot->amount ?? 0;
                                @endphp
                                {{ $amount }} {{ $nutrient->unit }}
                            </p>
                        </div>
                        
                        <a href="{{ route('foods.show', $food->id) }}" class="btn btn-primary">Lihat Detail</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <h3>Tidak ada makanan yang mengandung {{ $nutrient->name }}</h3>
                <p>Silakan coba nutrisi lainnya.</p>
                <a href="{{ route('foods.index') }}" class="btn btn-primary mt-3">Kembali ke Daftar Makanan</a>
            </div>
        @endforelse
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <a href="{{ route('foods.index') }}" class="btn btn-secondary">Kembali ke Daftar Makanan</a>
        </div>
    </div>
</div>
@endsection