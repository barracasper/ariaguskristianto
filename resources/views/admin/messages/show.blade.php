@extends('admin.layouts.admin')

@section('title', 'Detail Pesan')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-envelope-open-text me-2"></i> Detail Pesan
                </h6>
                <a href="{{ route('admin.messages.index') }}" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                <!-- Status -->
                <div class="mb-4">
                    @if($message->is_read)
                        <span class="badge bg-success">
                            <i class="fas fa-check-circle"></i> Sudah Dibaca
                        </span>
                    @else
                        <span class="badge bg-warning text-dark">
                            <i class="fas fa-clock"></i> Belum Dibaca
                        </span>
                    @endif
                    <span class="badge bg-secondary ms-2">
                        <i class="fas fa-calendar"></i> {{ $message->created_at->format('d F Y H:i:s') }}
                    </span>
                </div>
                
                <!-- Informasi Pengirim -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title text-primary">Informasi Pengirim</h6>
                                <hr>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong><i class="fas fa-user"></i> Nama:</strong> {{ $message->name }}</p>
                                        <p><strong><i class="fas fa-envelope"></i> Email:</strong> {{ $message->email }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong><i class="fas fa-tag"></i> Subject:</strong> {{ $message->subject }}</p>
                                        <p><strong><i class="fas fa-globe"></i> IP Address:</strong> {{ $message->ip_address ?? 'Tidak tersedia' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Isi Pesan -->
                <div class="mb-4">
                    <h6 class="text-primary"><i class="fas fa-comment-dots"></i> Isi Pesan:</h6>
                    <div class="card">
                        <div class="card-body">
                            <p class="mb-0" style="white-space: pre-wrap;">{{ $message->message }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- Tombol Aksi -->
                <div class="d-flex justify-content-between">
                    <div>
                        @if(!$message->is_read)
                            <form action="{{ route('admin.messages.mark-read', $message->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-check-circle"></i> Tandai Sudah Dibaca
                                </button>
                            </form>
                        @endif
                    </div>
                    <div>
                        <a href="mailto:{{ $message->email }}" class="btn btn-primary">
                            <i class="fas fa-reply"></i> Balas Email
                        </a>
                        <form action="{{ route('admin.messages.destroy', $message->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus pesan ini?')">
                                <i class="fas fa-trash"></i> Hapus Pesan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection