@extends('admin.layouts.admin')

@section('title', 'Manajemen Sertifikasi')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Data Sertifikasi</h6>
        <a href="{{ route('admin.certifications.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Sertifikasi
        </a>
    </div>
    <div class="card-body">
        @if($certifications->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Title</th>
                            <th>Issuer</th>
                            <th>Tanggal Terbit</th>
                            <th>Sertifikat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($certifications as $key => $cert)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $cert->title }}</td>
                            <td>{{ $cert->issuer }}</td>
                            <td>{{ date('d/m/Y', strtotime($cert->issued_date)) }}</td>
                            <td>
                                @if($cert->certificate_image)
                                    <a href="{{ asset('storage/' . $cert->certificate_image) }}" target="_blank">
                                        <img src="{{ asset('storage/' . $cert->certificate_image) }}" width="50" class="img-thumbnail">
                                    </a>
                                @else
                                    <span class="text-muted">Tidak ada</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.certifications.edit', $cert->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.certifications.destroy', $cert->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-4">
                <i class="fas fa-certificate fa-3x text-muted mb-3"></i>
                <p class="text-muted">Belum ada data sertifikasi.</p>
                <a href="{{ route('admin.certifications.create') }}" class="btn btn-primary">Tambah Sertifikasi</a>
            </div>
        @endif
    </div>
</div>
@endsection