@extends('admin.layouts.admin')

@section('title', 'Edit Skill')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Edit Skill</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.skills.update', $skill->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Skill *</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', $skill->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="category" class="form-label">Kategori *</label>
                        <select class="form-control @error('category') is-invalid @enderror" id="category" name="category" required>
                            <option value="Technical" {{ $skill->category == 'Technical' ? 'selected' : '' }}>Technical</option>
                            <option value="Soft Skill" {{ $skill->category == 'Soft Skill' ? 'selected' : '' }}>Soft Skill</option>
                            <option value="Certification" {{ $skill->category == 'Certification' ? 'selected' : '' }}>Certification</option>
                        </select>
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="percentage" class="form-label">Persentase (0-100)</label>
                        <input type="number" class="form-control @error('percentage') is-invalid @enderror" 
                               id="percentage" name="percentage" value="{{ old('percentage', $skill->percentage) }}" min="0" max="100">
                        @error('percentage')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="icon" class="form-label">Icon (Font Awesome)</label>
                        <input type="text" class="form-control @error('icon') is-invalid @enderror" 
                               id="icon" name="icon" value="{{ old('icon', $skill->icon) }}">
                        <small class="text-muted">Gunakan class Font Awesome</small>
                        @error('icon')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label>Preview Icon:</label>
                <div class="mt-2">
                    <i class="{{ $skill->icon ?? 'fas fa-code' }} fa-2x"></i>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('admin.skills.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection