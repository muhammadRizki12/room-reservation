@extends('template.layout')

@section('title', 'Rooms')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1">Rooms</h1>
            <p class="text-muted mb-0">Waktu Reservasi: 08.00 - 17.00</p>
        </div>
        <div class="d-flex gap-2">
            <form class="d-flex" role="search">
                <input class="form-control" type="search" placeholder="Cari ruangan" aria-label="Search">
            </form>
            <a href="#" class="btn btn-primary">Tambah Room</a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Room name</th>
                        <th scope="col" class="text-center" style="width: 120px;">Capacity</th>
                        <th scope="col" style="width: 180px;">Location</th>
                        <th scope="col" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rooms as $room)
                        <tr>
                            <td>{{ $room->room_name }}</td>
                            <td class="text-center">{{ $room->capacity }}</td>
                            <td>{{ $room->location }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#exampleModal">
                                        Reservation
                                    </button>

                                    <button class="btn btn-sm btn-outline-secondary" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#room-panel-{{ $room->id }}"
                                        aria-expanded="false" aria-controls="room-panel-{{ $room->id }}">
                                        View
                                    </button>
                                </div>
                            </td>
                        </tr>

                        {{-- Collapse room details --}}
                        <tr class="collapse" id="room-panel-{{ $room->id }}">
                            <td colspan="4" class="bg-light">
                                <div class="p-3 border rounded">

                                    <div class="accordion" id="accordion-room-{{ $room->id }}">

                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="heading-{{ $room->id }}">
                                                <button class="accordion-button collapsed" type="button"
                                                    data-bs-toggle="collapse" data-bs-target="#collapse-{{ $room->id }}"
                                                    aria-expanded="false" aria-controls="collapse-{{ $room->id }}">
                                                    Detail Reservasi
                                                </button>
                                            </h2>
                                            <div id="collapse-{{ $room->id }}" class="collapse"
                                                aria-labelledby="heading-{{ $room->id }}"
                                                data-bs-parent="#accordion-room-{{ $room->id }}">
                                                <div class="accordion-body p-0">
                                                    <ul class="list-group list-group-flush">
                                                        @forelse ($room->reservation as $reservation)
                                                            <li class="list-group-item">
                                                                <div class="fw-semibold">{{ $reservation->title }}</div>
                                                                <div class="small text-muted">
                                                                    {{ \Carbon\Carbon::parse($reservation->start_time)->format('d M H:i') }}
                                                                    -
                                                                    {{ \Carbon\Carbon::parse($reservation->end_time)->format('d M H:i') }}
                                                                </div>
                                                                <div class="small">Oleh:
                                                                    {{ $reservation->user->name ?? 'Tanpa nama' }}</div>
                                                            </li>
                                                        @empty
                                                            <li class="list-group-item text-muted">Belum ada reservasi</li>
                                                        @endforelse
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Belum ada data ruangan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection


<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                ...
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
            </div>
        </div>
    </div>
</div>
