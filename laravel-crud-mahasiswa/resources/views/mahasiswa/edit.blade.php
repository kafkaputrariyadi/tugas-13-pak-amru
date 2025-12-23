@extends('layouts.app')

@section('title', 'Edit Mahasiswa')

@section('content')
<div class="card">
    <div class="card-header bg-warning">
        <h4 class="mb-0">Edit Data Mahasiswa</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('mahasiswa.update', $mahasiswa) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nim" class="form-label">NIM *</label>
                    <input type="text" class="form-control @error('nim') is-invalid @enderror" id="nim" name="nim"
                        value="{{ old('nim', $mahasiswa->nim) }}" required>
                    @error('nim')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="nama" class="form-label">Nama Lengkap *</label>
                    <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama"
                        value="{{ old('nama', $mahasiswa->nama) }}" required>
                    @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="jurusan" class="form-label">Jurusan *</label>
                    <select class="form-select @error('jurusan') is-invalid @enderror" id="jurusan" name="jurusan"
                        required>
                        <option value="">Pilih Jurusan</option>
                        <option value="Teknik Informatika"
                            {{ old('jurusan', $mahasiswa->jurusan) == 'Teknik Informatika' ? 'selected' : '' }}>
                            Teknik Informatika
                        </option>
                        <option value="Sistem Informasi"
                            {{ old('jurusan', $mahasiswa->jurusan) == 'Sistem Informasi' ? 'selected' : '' }}>
                            Sistem Informasi
                        </option>
                        <option value="Teknik Komputer"
                            {{ old('jurusan', $mahasiswa->jurusan) == 'Teknik Komputer' ? 'selected' : '' }}>
                            Teknik Komputer
                        </option>
                        <option value="Manajemen Informatika"
                            {{ old('jurusan', $mahasiswa->jurusan) == 'Manajemen Informatika' ? 'selected' : '' }}>
                            Manajemen Informatika
                        </option>
                    </select>
                    @error('jurusan')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email *</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                        name="email" value="{{ old('email', $mahasiswa->email) }}" required>
                    @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat"
                    rows="3">{{ old('alamat', $mahasiswa->alamat) }}</textarea>
                @error('alamat')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
                <button type="submit" class="btn btn-warning">
                    Update Data
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
