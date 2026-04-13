@extends('admin.layouts.admin')

@section('title', 'Edit Pendidikan')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Edit Pendidikan</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.educations.update', $education->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="degree" class="form-label">Gelar *</label>
                        <input type="text" class="form-control @error('degree') is-invalid @enderror" 
                               id="degree" name="degree" value="{{ old('degree', $education->degree) }}" required>
                        @error('degree')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="institution" class="form-label">Institusi *</label>
                        <input type="text" class="form-control @error('institution') is-invalid @enderror" 
                               id="institution" name="institution" value="{{ old('institution', $education->institution) }}" required>
                        @error('institution')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="start_year" class="form-label">Tahun Mulai *</label>
                        <input type="number" class="form-control @error('start_year') is-invalid @enderror" 
                               id="start_year" name="start_year" value="{{ old('start_year', $education->start_year) }}" required>
                        @error('start_year')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="end_year" class="form-label">Tahun Selesai</label>
                        <input type="number" class="form-control @error('end_year') is-invalid @enderror" 
                               id="end_year" name="end_year" value="{{ old('end_year', $education->end_year) }}">
                        <small class="text-muted">Kosongkan jika masih berjalan</small>
                        @error('end_year')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea class="form-control @error('description') is-invalid @enderror" 
                          id="description" name="description" rows="3">{{ old('description', $education->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="image" class="form-label">Gambar Ijazah/Sertifikat</label>
                @if($education->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $education->image) }}" alt="Current Image" style="max-height: 100px;">
                    </div>
                @endif
                <input type="file" class="form-control @error('image') is-invalid @enderror" 
                       id="image" name="image" accept="image/*">
                <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar</small>
                @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('admin.educations.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection