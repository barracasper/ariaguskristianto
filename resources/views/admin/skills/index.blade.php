@extends('admin.layouts.admin')

@section('title', 'Manajemen Skills')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Data Skills</h6>
        <a href="{{ route('admin.skills.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Skill
        </a>
    </div>
    <div class="card-body">
        @if($skills->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Icon</th>
                            <th>Nama Skill</th>
                            <th>Kategori</th>
                            <th>Persentase</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($skills as $key => $skill)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>
                                @if($skill->icon)
                                    <i class="{{ $skill->icon }} fa-2x"></i>
                                @else
                                    <i class="fas fa-code fa-2x text-muted"></i>
                                @endif
                            </td>
                            <td>{{ $skill->name }}</td>
                            <td>
                                <span class="badge bg-info">{{ $skill->category }}</span>
                            </td>
                            <td>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar" style="width: {{ $skill->percentage }}%">
                                        {{ $skill->percentage }}%
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a href="{{ route('admin.skills.edit', $skill->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.skills.destroy', $skill->id) }}" method="POST" class="d-inline">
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
                <i class="fas fa-code fa-3x text-muted mb-3"></i>
                <p class="text-muted">Belum ada data skill.</p>
                <a href="{{ route('admin.skills.create') }}" class="btn btn-primary">Tambah Skill</a>
            </div>
        @endif
    </div>
</div>
@endsection