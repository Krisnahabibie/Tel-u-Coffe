@extends('layouts.app')

@section('content')
<div class="container py-5">
    
    {{-- HEADER dengan TOMBOL BACK --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark">Riwayat Reservasi Saya</h2>
            <p class="text-muted mb-0">Status booking meja Anda</p>
        </div>
        <a href="{{ route('home') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Home
        </a>
    </div>

    {{-- LIST RESERVASI --}}
    <div class="row">
        @forelse($reservasis as $reservasi)
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                {{-- BADGE STATUS --}}
                <div class="position-absolute top-0 end-0 m-3">
                    @if($reservasi->status == 'confirmed')
                        <span class="badge bg-success px-3 py-2">
                            <i class="bi bi-check-circle-fill"></i> Confirmed
                        </span>
                    @elseif($reservasi->status == 'cancelled')
                        <span class="badge bg-danger px-3 py-2">
                            <i class="bi bi-x-circle-fill"></i> Cancelled
                        </span>
                    @else
                        <span class="badge bg-warning text-dark px-3 py-2">
                            <i class="bi bi-clock-fill"></i> Pending
                        </span>
                    @endif
                </div>

                <div class="card-body p-4">
                    {{-- INFO RESERVASI --}}
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-calendar3 fs-4 text-primary me-3"></i>
                            <div>
                                <div class="fw-bold">
                                    {{ \Carbon\Carbon::parse($reservasi->tanggal_reservasi)->isoFormat('dddd, D MMMM Y') }}
                                </div>
                                <div class="text-muted small">
                                    Pukul {{ \Carbon\Carbon::parse($reservasi->jam_reservasi)->format('H:i') }} WIB
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-6">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-person-circle fs-5 text-secondary me-2"></i>
                                <div>
                                    <small class="text-muted d-block">Nama Pemesan</small>
                                    <span class="fw-bold">{{ $reservasi->nama_pemesan }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-people-fill fs-5 text-secondary me-2"></i>
                                <div>
                                    <small class="text-muted d-block">Jumlah Orang</small>
                                    <span class="fw-bold">{{ $reservasi->jumlah_orang }} Orang</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-telephone-fill fs-5 text-secondary me-2"></i>
                                <div>
                                    <small class="text-muted d-block">Nomor Kontak</small>
                                    <span class="fw-bold">{{ $reservasi->no_hp }}</span>
                                </div>
                            </div>
                        </div>

                        @if($reservasi->catatan)
                        <div class="col-12">
                            <div class="alert alert-light mb-0 small">
                                <strong><i class="bi bi-chat-left-text me-1"></i> Catatan:</strong><br>
                                {{ $reservasi->catatan }}
                            </div>
                        </div>
                        @endif
                    </div>

                    {{-- TIMESTAMP --}}
                    <div class="mt-3 pt-3 border-top text-muted small">
                        <i class="bi bi-clock-history"></i> Dibuat {{ $reservasi->created_at->diffForHumans() }}
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card border-0 bg-light">
                <div class="card-body text-center py-5">
                    <i class="bi bi-calendar-x display-1 text-muted opacity-25"></i>
                    <h5 class="mt-3 text-muted">Belum Ada Riwayat Reservasi</h5>
                    <p class="text-muted">Ayo booking meja untuk pengalaman terbaik!</p>
                    <a href="{{ route('reservasi.index') }}" class="btn btn-primary mt-2">
                        <i class="bi bi-calendar-plus"></i> Buat Reservasi
                    </a>
                </div>
            </div>
        </div>
        @endforelse
    </div>

    {{-- PAGINATION --}}
    <div class="mt-4 d-flex justify-content-center">
        {{ $reservasis->links() }}
    </div>

</div>
@endsection