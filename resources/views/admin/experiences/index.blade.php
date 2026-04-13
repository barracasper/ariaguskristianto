@extends('admin.layouts.admin')

@section('title', 'Manajemen Pengalaman')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Data Pengalaman Kerja</h6>
        <a href="{{ route('admin.experiences.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Pengalaman
        </a>
    </div>
    <div class="card-body">
        @if($experiences->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Posisi</th>
                            <th>Perusahaan</th>
                            <th>Periode</th>
                            <th>Logo</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($experiences as $key => $exp)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $exp->position }}</td>
                            <td>{{ $exp->company }}</td>
                            <td>{{ date('Y', strtotime($exp->start_date)) }} - {{ $exp->end_date ? date('Y', strtotime($exp->end_date)) : 'Sekarang' }}</td>
                            <td>
                                @if($exp->logo)
                                    <img src="{{ asset('storage/' . $exp->logo) }}" width="50" class="img-thumbnail">
                                @else
                                    <span class="text-muted">Tidak ada</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.experiences.edit', $exp->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.experiences.destroy', $exp->id) }}" method="POST" class="d-inline">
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
                <i class="fas fa-briefcase fa-3x text-muted mb-3"></i>
                <p class="text-muted">Belum ada data pengalaman kerja.</p>
                <a href="{{ route('admin.experiences.create') }}" class="btn btn-primary">Tambah Pengalaman</a>
            </div>
        @endif
    </div>
</div>
@endsection