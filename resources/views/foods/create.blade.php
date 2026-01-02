@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="glass-card p-5">
                <h2 class="text-center mb-4 fw-bold" style="background: var(--gradient-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Tambah Makanan Baru</h2>
                
                @if ($errors->any())
                    <div class="alert alert-danger rounded-3 border-0 shadow-sm">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('foods.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="name" class="form-label fw-bold">Nama Makanan</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Contoh: Nasi Goreng" required>
                    </div>

                    <div class="mb-4">
                        <label for="category" class="form-label fw-bold">Kategori</label>
                        <select class="form-select" id="category" name="category" required>
                            <option value="" selected disabled>Pilih Kategori</option>
                            <option value="Buah">Buah</option>
                            <option value="Sayuran">Sayuran</option>
                            <option value="Protein">Protein</option>
                            <option value="Karbohidrat">Karbohidrat</option>
                            <option value="Dairy">Dairy</option>
                            <option value="Minuman">Minuman</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-bold">Deskripsi</label>
                        <textarea class="form-control" id="description" name="description" rows="4" placeholder="Jelaskan tentang makanan ini..." required></textarea>
                    </div>

                    <div class="mb-4">
                        <label for="image" class="form-label fw-bold">Gambar Makanan</label>
                        <div class="input-group">
                            <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
                            <label class="input-group-text" for="image"><i class="fas fa-upload"></i></label>
                        </div>
                        <div class="form-text">Format: JPG, PNG, GIF. Maksimal 2MB.</div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Nutrisi Terkandung</label>
                        <div class="row g-3">
                            @foreach($nutrients as $nutrient)
                                <div class="col-md-6">
                                    <div class="form-check p-3 rounded border bg-white">
                                        <input class="form-check-input" type="checkbox" name="nutrients[]" value="{{ $nutrient->id }}" id="nutrient_{{ $nutrient->id }}">
                                        <label class="form-check-label d-flex justify-content-between w-100" for="nutrient_{{ $nutrient->id }}">
                                            <span>{{ $nutrient->name }}</span>
                                            <span class="text-muted small">({{ $nutrient->unit }})</span>
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="d-grid gap-2 mt-5">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save me-2"></i> Simpan Makanan
                        </button>
                        <a href="{{ route('foods.index') }}" class="btn btn-outline-secondary btn-lg rounded-pill">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
