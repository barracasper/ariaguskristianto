@extends('admin.layouts.admin')

@section('title', 'Edit Portofolio')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Edit Portofolio</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.portfolios.update', $portfolio->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="title" class="form-label">Judul Proyek *</label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                       id="title" name="title" value="{{ old('title', $portfolio->title) }}" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi *</label>
                <textarea class="form-control @error('description') is-invalid @enderror" 
                          id="description" name="description" rows="4" required>{{ old('description', $portfolio->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="technologies" class="form-label">Teknologi yang Digunakan *</label>
                <input type="text" class="form-control @error('technologies') is-invalid @enderror" 
                       id="technologies" name="technologies" value="{{ old('technologies', $portfolio->technologies) }}" required>
                @error('technologies')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="project_url" class="form-label">URL Proyek (Live Demo)</label>
                        <input type="url" class="form-control @error('project_url') is-invalid @enderror" 
                               id="project_url" name="project_url" value="{{ old('project_url', $portfolio->project_url) }}">
                        @error('project_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="github_url" class="form-label">URL GitHub</label>
                        <input type="url" class="form-control @error('github_url') is-invalid @enderror" 
                               id="github_url" name="github_url" value="{{ old('github_url', $portfolio->github_url) }}">
                        @error('github_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="featured_image" class="form-label">Gambar Utama</label>
                @if($portfolio->featured_image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $portfolio->featured_image) }}" alt="Current Featured Image" style="max-height: 150px;">
                    </div>
                @endif
                <input type="file" class="form-control @error('featured_image') is-invalid @enderror" 
                       id="featured_image" name="featured_image" accept="image/*">
                <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar</small>
                @error('featured_image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="images" class="form-label">Gambar Tambahan (Multiple)</label>
                @if($portfolio->images->count() > 0)
                    <div class="mb-2">
                        <strong>Gambar Saat Ini:</strong>
                        <div class="row mt-2">
                            @foreach($portfolio->images as $image)
                            <div class="col-md-3 mb-2 position-relative">
                                <img src="{{ asset('storage/' . $image->image_path) }}" class="img-thumbnail">
                                <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 delete-image" data-id="{{ $image->id }}">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            @endforeach
                        </div>
                    </div>
                @endif
                <input type="file" class="form-control" id="images" name="images[]" accept="image/*" multiple>
                <small class="text-muted">Anda dapat menambahkan gambar baru (gambar lama akan tetap ada)</small>
            </div>
            
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('admin.portfolios.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $('.delete-image').on('click', function() {
            if(confirm('Yakin ingin menghapus gambar ini?')) {
                var imageId = $(this).data('id');
                $.ajax({
                    url: '{{ route("admin.portfolio.deleteImage", "") }}/' + imageId,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        location.reload();
                    }
                });
            }
        });
    });
</script>
@endpush
@endsection