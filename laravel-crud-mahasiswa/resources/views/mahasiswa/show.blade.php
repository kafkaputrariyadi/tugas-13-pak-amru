@extends('layouts.app')

@section('title', 'Detail Mahasiswa')

@section('content')
<div class="card">
    <div class="card-header bg-info text-white">
        <h4 class="mb-0">Detail Mahasiswa</h4>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <th width="30%">NIM</th>
                        <td>: {{ $mahasiswa->nim }}</td>
                    </tr>
                    <tr>
                        <th>Nama</th>
                        <td>: {{ $mahasiswa->nama }}</td>
                    </tr>
                    <tr>
                        <th>Jurusan</th>
                        <td>: {{ $mahasiswa->jurusan }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>: {{ $mahasiswa->email }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>: {{ $mahasiswa->alamat ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Dibuat</th>
                        <td>: {{ $mahasiswa->created_at->format('d-m-Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="mt-3">
            <a href="{{ route('mahasiswa.edit', $mahasiswa) }}" class="btn btn-warning">
                Edit Data
            </a>
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">
                Kembali ke Daftar
            </a>
        </div>
    </div>
</div>
@endsection