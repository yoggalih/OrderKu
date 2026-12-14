@extends('layouts.app')
@section('title', $store->exists ? 'Edit Toko' : 'Tambah Toko')

@section('content')
    <div class="mb-3">
        <a href="{{ route('stores.index') }}" class="text-decoration-none">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <h4 class="fw-bold mt-2">{{ $store->exists ? 'Edit Toko' : 'Tambah Toko' }}</h4>
    </div>

    <div class="card shadow-sm p-3">
        <form method="POST" action="{{ $store->exists ? route('stores.update', $store) : route('stores.store') }}">
            @csrf
            @if ($store->exists)
                @method('PUT')
            @endif

            <div class="mb-3">
                <label class="form-label">Nama toko *</label>
                <input name="name" class="form-control" value="{{ old('name', $store->name) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama pemilik / kontak</label>
                <input name="owner_name" class="form-control" value="{{ old('owner_name', $store->owner_name) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Nomor telepon</label>
                <input name="phone" type="tel" class="form-control" value="{{ old('phone', $store->phone) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="address" class="form-control" rows="2">{{ old('address', $store->address) }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Catatan</label>
                <textarea name="notes" class="form-control" rows="2">{{ old('notes', $store->notes) }}</textarea>
            </div>
            <button class="btn btn-primary w-100">Simpan Toko</button>
        </form>
    </div>
@endsection
