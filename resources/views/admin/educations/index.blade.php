@extends('admin.layouts.admin')

@section('title', 'Manajemen Pendidikan')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Data Pendidikan</h6>
        <a href="{{ route('admin.educations.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Pendidikan
        </a>
    </div>
    <div class="card-body">
        @if($educations->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Gelar</th>
                            <th>Institusi</th>
                            <th>Tahun</th>
                            <th>Gambar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($educations as $key => $edu)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $edu->degree }}</td>
                            <td>{{ $edu->institution }}</td>
                            <td>{{ $edu->start_year }} - {{ $edu->end_year ?? 'Sekarang' }}</td>
                            <td>
                                @if($edu->image)
                                    <img src="{{ asset('storage/' . $edu->image) }}" width="50" class="img-thumbnail">
                                @else
                                    <span class="text-muted">Tidak ada</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.educations.edit', $edu->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.educations.destroy', $edu->id) }}" method="POST" class="d-inline">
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
                <i class="fas fa-graduation-cap fa-3x text-muted mb-3"></i>
                <p class="text-muted">Belum ada data pendidikan.</p>
                <a href="{{ route('admin.educations.create') }}" class="btn btn-primary">Tambah Pendidikan</a>
            </div>
        @endif
    </div>
</div>
@endsection