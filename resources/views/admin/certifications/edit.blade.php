@extends('admin.layouts.admin')

@section('title', 'Edit Sertifikasi')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Edit Sertifikasi</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.certifications.update', $certification->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="title" class="form-label">Judul Sertifikasi *</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title', $certification->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="issuer" class="form-label">Penerbit *</label>
                        <input type="text" class="form-control @error('issuer') is-invalid @enderror" 
                               id="issuer" name="issuer" value="{{ old('issuer', $certification->issuer) }}" required>
                        @error('issuer')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="issued_date" class="form-label">Tanggal Terbit *</label>
                        <input type="date" class="form-control @error('issued_date') is-invalid @enderror" 
                               id="issued_date" name="issued_date" value="{{ old('issued_date', $certification->issued_date) }}" required>
                        @error('issued_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="expiry_date" class="form-label">Tanggal Kadaluarsa</label>
                        <input type="date" class="form-control @error('expiry_date') is-invalid @enderror" 
                               id="expiry_date" name="expiry_date" value="{{ old('expiry_date', $certification->expiry_date) }}">
                        <small class="text-muted">Kosongkan jika tidak ada kadaluarsa</small>
                        @error('expiry_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="credential_id" class="form-label">Credential ID</label>
                <input type="text" class="form-control @error('credential_id') is-invalid @enderror" 
                       id="credential_id" name="credential_id" value="{{ old('credential_id', $certification->credential_id) }}">
                @error('credential_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="certificate_image" class="form-label">Gambar Sertifikat</label>
                @if($certification->certificate_image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $certification->certificate_image) }}" alt="Current Certificate" style="max-height: 100px;">
                    </div>
                @endif
                <input type="file" class="form-control @error('certificate_image') is-invalid @enderror" 
                       id="certificate_image" name="certificate_image" accept="image/*,application/pdf">
                <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar</small>
                @error('certificate_image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('admin.certifications.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection