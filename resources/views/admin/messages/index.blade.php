@extends('admin.layouts.admin')

@section('title', 'Pesan Masuk')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-envelope me-2"></i> Pesan dari Pengunjung
        </h6>
        <span class="badge bg-primary">{{ $messages->count() }} Total Pesan</span>
    </div>
    <div class="card-body">
        @if($messages->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">Nama</th>
                            <th width="20%">Email</th>
                            <th width="20%">Subject</th>
                            <th width="15%">Tanggal</th>
                            <th width="10%">Status</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($messages as $key => $message)
                        <tr class="{{ !$message->is_read ? 'table-warning' : '' }}">
                            <td>{{ $key + 1 }}</td>
                            <td>
                                <strong>{{ $message->name }}</strong>
                                @if(!$message->is_read)
                                    <span class="badge bg-danger ms-2">New</span>
                                @endif
                            </td>
                            <td>{{ $message->email }}</td>
                            <td>{{ $message->subject }}</td>
                            <td>{{ $message->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($message->is_read)
                                    <span class="badge bg-success">
                                        <i class="fas fa-check-circle"></i> Dibaca
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark">
                                        <i class="fas fa-clock"></i> Belum Dibaca
                                    </span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.messages.show', $message->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                                <form action="{{ route('admin.messages.destroy', $message->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus pesan ini?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-center mt-4">
                {{ $messages->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                <p class="text-muted">Belum ada pesan masuk.</p>
            </div>
        @endif
    </div>
</div>
@endsection