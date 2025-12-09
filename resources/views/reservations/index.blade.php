@extends('template.layout')

@section('title', 'Reservations')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1">Reservations</h1>
            <p class="text-muted mb-0">Daftar pemesanan ruangan.</p>
        </div>
        <div class="d-flex gap-2">
            <form class="d-flex" role="search">
                <input class="form-control" type="search" placeholder="Cari reservasi" aria-label="Search">
            </form>
            <a href="#" class="btn btn-primary">Buat Reservasi</a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            @php($reservationList = $reservations ?? [['title' => 'Meeting Project A', 'room_name' => 'Ruangan 001', 'start_time' => '2025-12-10 09:00', 'end_time' => '2025-12-10 10:00', 'status' => 'confirmed'], ['title' => 'Planning Sprint', 'room_name' => 'Ruangan 002', 'start_time' => '2025-12-11 14:00', 'end_time' => '2025-12-11 15:00', 'status' => 'cancelled']])

            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Judul</th>
                        <th scope="col">Room</th>
                        <th scope="col">Waktu</th>
                        <th scope="col" style="width: 120px;">Status</th>
                        <th scope="col" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reservationList as $reservation)
                        <tr>
                            <td>{{ $reservation['title'] ?? $reservation->title }}</td>
                            <td>{{ $reservation['room_name'] ?? optional($reservation->room)->room_name }}</td>
                            <td>
                                <div class="small text-muted">Start:
                                    {{ $reservation['start_time'] ?? $reservation->start_time }}</div>
                                <div class="small text-muted">End: {{ $reservation['end_time'] ?? $reservation->end_time }}
                                </div>
                            </td>
                            <td>
                                @php($status = $reservation['status'] ?? $reservation->status)
                                <span
                                    class="badge bg-{{ $status === 'confirmed' ? 'success' : 'secondary' }} text-uppercase">{{ $status }}</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-outline-secondary">View</a>
                                    <a href="#" class="btn btn-sm btn-primary">Edit</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada data reservasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
