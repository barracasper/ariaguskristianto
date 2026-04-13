@extends('admin.layouts.admin')

@section('title', 'Manajemen Portofolio')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Data Portofolio</h6>
        <a href="{{ route('admin.portfolios.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Portofolio
        </a>
    </div>
    <div class="card-body">
        @if($portfolios->count() > 0)
            <div class="row">
                @foreach($portfolios as $portfolio)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        @if($portfolio->featured_image)
                            <img src="{{ asset('storage/' . $portfolio->featured_image) }}" 
                                 class="card-img-top" style="height: 200px; object-fit: cover;">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $portfolio->title }}</h5>
                            <p class="card-text">{{ Str::limit($portfolio->description, 100) }}</p>
                            <p class="text-muted small">
                                <strong>Technologies:</strong> {{ $portfolio->technologies }}
                            </p>
                        </div>
                        <div class="card-footer bg-transparent">
                            <a href="{{ route('admin.portfolios.edit', $portfolio->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('admin.portfolios.destroy', $portfolio->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-4">
                <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                <p class="text-muted">Belum ada data portofolio.</p>
                <a href="{{ route('admin.portfolios.create') }}" class="btn btn-primary">Tambah Portofolio</a>
            </div>
        @endif
    </div>
</div>
@endsection