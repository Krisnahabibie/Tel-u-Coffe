@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Kelola Reservasi</h4>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($reservasis->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Customer</th>
                                        <th>Tanggal</th>
                                        <th>Jam</th>
                                        <th>Jumlah Orang</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($reservasis as $index => $reservasi)
                                        <tr>
                                            <td>{{ $reservasis->firstItem() + $index }}</td>
                                            <td>{{ $reservasi->user->name ?? 'N/A' }}</td>
                                            <td>{{ \Carbon\Carbon::parse($reservasi->tanggal_reservasi)->format('d M Y') }}</td>
                                            <td>{{ $reservasi->jam_reservasi }}</td>
                                            <td>{{ $reservasi->jumlah_orang }} orang</td>
                                            <td>
                                                @if($reservasi->status == 'pending')
                                                    <span class="badge bg-warning text-dark">Pending</span>
                                                @elseif($reservasi->status == 'confirmed')
                                                    <span class="badge bg-success">Confirmed</span>
                                                @elseif($reservasi->status == 'cancelled')
                                                    <span class="badge bg-danger">Cancelled</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ $reservasi->status }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <!-- Tombol Confirm -->
                                                    @if($reservasi->status == 'pending')
                                                        <form action="{{ route('reservasi.updateStatus', $reservasi->id) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="hidden" name="status" value="confirmed">
                                                            <button type="submit" class="btn btn-sm btn-success" 
                                                                    onclick="return confirm('Konfirmasi reservasi ini?')">
                                                                <i class="bi bi-check-circle"></i> Confirm
                                                            </button>
                                                        </form>
                                                    @endif

                                                    <!-- Tombol Cancel -->
                                                    @if($reservasi->status != 'cancelled')
                                                        <form action="{{ route('reservasi.updateStatus', $reservasi->id) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="hidden" name="status" value="cancelled">
                                                            <button type="submit" class="btn btn-sm btn-danger" 
                                                                    onclick="return confirm('Batalkan reservasi ini?')">
                                                                <i class="bi bi-x-circle"></i> Cancel
                                                            </button>
                                                        </form>
                                                    @endif

                                                    <!-- Tombol Delete -->
                                                    <form action="{{ route('reservasi.destroy', $reservasi->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                                onclick="return confirm('Hapus reservasi ini?')">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-3">
                            {{ $reservasis->links() }}
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> Belum ada reservasi.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection