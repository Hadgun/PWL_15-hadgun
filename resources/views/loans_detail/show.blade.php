@extends('layout')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <h1>Daftar Pinjaman Buku</h1>
            <hr>
            
            @if($loanDetails->isEmpty())
                <div class="alert alert-info">
                    Tidak ada data pinjaman buku.
                </div>
            @else
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Judul Buku</th>
                            <th>Peminjam</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($loanDetails as $detail)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $detail->loan->book->title ?? '-' }}</td>
                                <td>{{ $detail->loan->user->fullName ?? '-' }}</td>
                                <td>{{ $detail->loan->loan_date ?? '-' }}</td>
                                <td>{{ $detail->loan->return_date ?? '-' }}</td>
                                <td>
                                    @if($detail->loan->status == 'returned')
                                        <span class="badge bg-success">Dikembalikan</span>
                                    @elseif($detail->loan->status == 'pending')
                                        <span class="badge bg-warning">Menunggu</span>
                                    @else
                                        <span class="badge bg-danger">Belum Dikembalikan</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="#" class="btn btn-sm btn-info">Lihat</a>
                                    <a href="#" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="#" class="btn btn-sm btn-danger">Hapus</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data pinjaman</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            @endif
            
            <a href="{{ route('loans_detail.create') }}" class="btn btn-primary mt-3">
                <i class="fas fa-plus"></i> Tambah Pinjaman Buku
            </a>
        </div>
    </div>
</div>
@endsection
