@extends('layout')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <h1>Detail User dan Riwayat Pinjaman</h1>
            <hr>
        </div>
    </div>

    <!-- Informasi User -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5>Informasi Pengguna</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>NPM:</strong>
                        </div>
                        <div class="col-md-8">
                            {{ $user->npm }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Username:</strong>
                        </div>
                        <div class="col-md-8">
                            {{ $user->username }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Nama Lengkap:</strong>
                        </div>
                        <div class="col-md-8">
                            {{ $user->fullName }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Email:</strong>
                        </div>
                        <div class="col-md-8">
                            {{ $user->email }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Pinjaman -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5>Riwayat Pinjaman Buku</h5>
                </div>
                <div class="card-body">
                    @if($user->loans->isEmpty())
                        <div class="alert alert-info">
                            Pengguna ini belum memiliki riwayat pinjaman buku.
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>No</th>
                                        <th>Judul Buku</th>
                                        <th>Tanggal Pinjam</th>
                                        <th>Tanggal Kembali</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($user->loans as $loan)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $loan->book->title ?? 'N/A' }}</td>
                                            <td>{{ $loan->loan_date ?? '-' }}</td>
                                            <td>{{ $loan->return_date ?? '-' }}</td>
                                            <td>
                                                @if($loan->status == 'returned')
                                                    <span class="badge bg-success">Dikembalikan</span>
                                                @elseif($loan->status == 'pending')
                                                    <span class="badge bg-warning">Menunggu</span>
                                                @else
                                                    <span class="badge bg-danger">Belum Dikembalikan</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="#" class="btn btn-sm btn-info">Detail</a>
                                                <a href="#" class="btn btn-sm btn-warning">Edit</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">Tidak ada data pinjaman</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Tombol Aksi -->
    <div class="row mt-3">
        <div class="col-md-12">
            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <a href="{{ route('loans.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Pinjaman
            </a>
        </div>
    </div>
</div>
@endsection
