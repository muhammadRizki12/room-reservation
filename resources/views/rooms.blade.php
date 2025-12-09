<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Meeting Rooms & Schedules') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    {{-- Accordion --}}
                    <div class="space-y-2">
                        @forelse($rooms ?? [] as $index => $room)
                            @php
                                $accordionId = 'accordion-' . $room->id;
                                $modalId = $accordionId . '-modal';
                                $today = now();
                                // Debug: check if reservation relation exists
                                $allReservations = $room->reservation ?? collect([]);
                                $upcomingReservations = $allReservations
                                    ->filter(function ($res) use ($today) {
                                        return \Carbon\Carbon::parse($res->start_time) >= $today;
                                    })
                                    ->sortBy('start_time');
                            @endphp

                            <div class="border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                                {{-- Accordion Header --}}
                                <button onclick="toggleAccordion('{{ $accordionId }}')"
                                    class="w-full px-6 py-4 text-left bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors flex items-center justify-between">
                                    <div class="flex-1">
                                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                            {{ $room->room_name }}
                                        </h3>
                                        <div class="flex gap-4 mt-1 text-sm text-gray-600 dark:text-gray-400">
                                            <span>👥 {{ $room->capacity }} people</span>
                                            <span>📍 {{ $room->location }}</span>
                                            <span class="text-indigo-600 dark:text-indigo-400">
                                                {{ $allReservations->count() }} total |
                                                {{ $upcomingReservations->count() }} upcoming
                                            </span>
                                        </div>
                                    </div>
                                    <svg id="{{ $accordionId }}-icon"
                                        class="w-5 h-5 text-gray-500 dark:text-gray-400 transition-transform duration-200"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>

                                {{-- Accordion Content --}}
                                <div id="{{ $accordionId }}" class="hidden">
                                    <div class="px-6 py-4 bg-white dark:bg-gray-800">
                                        <div class="space-y-5">
                                            <div
                                                class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                                                <div>
                                                    <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300">
                                                        Jadwal Reservasi
                                                    </h4>
                                                    <p class="text-xs text-gray-500 dark:text-gray-400">Buat reservasi
                                                        baru untuk ruangan ini.</p>
                                                </div>
                                                <button type="button" onclick="openModal('{{ $modalId }}')"
                                                    class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                                    Book This Room
                                                </button>
                                            </div>

                                            <div class="space-y-3">
                                                <div class="flex items-center justify-between">
                                                    <h5
                                                        class="text-xs font-semibold uppercase tracking-wide text-indigo-600 dark:text-indigo-400">
                                                        Upcoming</h5>
                                                    <span
                                                        class="text-xs text-gray-500 dark:text-gray-400">{{ $upcomingReservations->count() }}
                                                        jadwal</span>
                                                </div>
                                                @if ($upcomingReservations->count() > 0)
                                                    @foreach ($upcomingReservations as $reservation)
                                                        <div
                                                            class="border-l-4 border-indigo-500 pl-4 py-2 bg-gray-50 dark:bg-gray-700/50 rounded">
                                                            <div class="flex justify-between items-start">
                                                                <div class="flex-1">
                                                                    <h5
                                                                        class="font-medium text-gray-900 dark:text-gray-100">
                                                                        {{ $reservation->title }}
                                                                    </h5>
                                                                    <div
                                                                        class="mt-1 space-y-1 text-sm text-gray-600 dark:text-gray-400">
                                                                        <div>📅
                                                                            {{ \Carbon\Carbon::parse($reservation->start_time)->format('D, d M Y') }}
                                                                        </div>
                                                                        <div>🕐
                                                                            {{ \Carbon\Carbon::parse($reservation->start_time)->format('H:i') }}
                                                                            -
                                                                            {{ \Carbon\Carbon::parse($reservation->end_time)->format('H:i') }}
                                                                        </div>
                                                                        <div>👤 {{ $reservation->user->name }}</div>
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    @if ($reservation->status === 'confirmed')
                                                                        <span
                                                                            class="inline-block px-2 py-1 text-xs font-medium rounded bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">Confirmed</span>
                                                                    @elseif($reservation->status === 'pending')
                                                                        <span
                                                                            class="inline-block px-2 py-1 text-xs font-medium rounded bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">Pending</span>
                                                                    @elseif($reservation->status === 'cancelled')
                                                                        <span
                                                                            class="inline-block px-2 py-1 text-xs font-medium rounded bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">Cancelled</span>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <div class="text-sm text-gray-500 dark:text-gray-400">Belum ada
                                                        jadwal mendatang.</div>
                                                @endif
                                            </div>

                                            <div class="space-y-3">
                                                <div class="flex items-center justify-between">
                                                    <h5
                                                        class="text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">
                                                        Semua Jadwal</h5>
                                                    <span
                                                        class="text-xs text-gray-500 dark:text-gray-400">{{ $allReservations->count() }}
                                                        jadwal</span>
                                                </div>
                                                @if ($allReservations->count() > 0)
                                                    @foreach ($allReservations->sortBy('start_time') as $reservation)
                                                        <div
                                                            class="border-l-4 border-gray-300 pl-4 py-2 bg-gray-50 dark:bg-gray-700/50 rounded">
                                                            <div class="flex justify-between items-start">
                                                                <div class="flex-1">
                                                                    <h5
                                                                        class="font-medium text-gray-900 dark:text-gray-100">
                                                                        {{ $reservation->title }}
                                                                    </h5>
                                                                    <div
                                                                        class="mt-1 space-y-1 text-sm text-gray-600 dark:text-gray-400">
                                                                        <div>📅
                                                                            {{ \Carbon\Carbon::parse($reservation->start_time)->format('D, d M Y') }}
                                                                        </div>
                                                                        <div>🕐
                                                                            {{ \Carbon\Carbon::parse($reservation->start_time)->format('H:i') }}
                                                                            -
                                                                            {{ \Carbon\Carbon::parse($reservation->end_time)->format('H:i') }}
                                                                        </div>
                                                                        <div>👤 {{ $reservation->user->name }}</div>
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    @if ($reservation->status === 'confirmed')
                                                                        <span
                                                                            class="inline-block px-2 py-1 text-xs font-medium rounded bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">Confirmed</span>
                                                                    @elseif($reservation->status === 'pending')
                                                                        <span
                                                                            class="inline-block px-2 py-1 text-xs font-medium rounded bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">Pending</span>
                                                                    @elseif($reservation->status === 'cancelled')
                                                                        <span
                                                                            class="inline-block px-2 py-1 text-xs font-medium rounded bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">Cancelled</span>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <div class="text-sm text-gray-500 dark:text-gray-400">Belum ada
                                                        reservasi untuk ruangan ini.</div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Booking Modal --}}
                            <div id="{{ $modalId }}"
                                class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-4">
                                <div class="w-full max-w-xl rounded-lg bg-white p-6 shadow-lg dark:bg-gray-800">
                                    <div class="flex items-center justify-between mb-4">
                                        <div>
                                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Book
                                                {{ $room->room_name }}</h3>
                                            <p class="text-sm text-gray-600 dark:text-gray-400">Isi detail reservasi
                                                ruangan.</p>
                                        </div>
                                        <button type="button" onclick="closeModal('{{ $modalId }}')"
                                            class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">✕</button>
                                    </div>

                                    <form method="POST" action="{{ route('reservations.store') }}" class="space-y-4">
                                        @csrf
                                        <input type="hidden" name="room_id" value="{{ $room->id }}">

                                        <div>
                                            <label
                                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Judul</label>
                                            <input required name="title" type="text"
                                                class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm"
                                                placeholder="Contoh: Meeting Project" />
                                        </div>

                                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                                            <div class="sm:col-span-1">
                                                <label
                                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal</label>
                                                <input required name="date" type="date"
                                                    class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm" />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300">Mulai</label>
                                                <input required name="start_time" type="time"
                                                    class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm" />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300">Selesai</label>
                                                <input required name="end_time" type="time"
                                                    class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm" />
                                            </div>
                                        </div>

                                        <div class="flex justify-end gap-2">
                                            <button type="button" onclick="closeModal('{{ $modalId }}')"
                                                class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">Batal</button>
                                            <button type="submit"
                                                class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                                Simpan Reservasi
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                                <p>No rooms available.</p>
                            </div>
                        @endforelse
                    </div>
                    {{-- End Accordion --}}
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleAccordion(id) {
            const content = document.getElementById(id);
            const icon = document.getElementById(id + '-icon');

            if (content.classList.contains('hidden')) {
                content.classList.remove('hidden');
                icon.style.transform = 'rotate(180deg)';
            } else {
                content.classList.add('hidden');
                icon.style.transform = 'rotate(0deg)';
            }
        }

        function openModal(id) {
            const modal = document.getElementById(id);
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        }
    </script>
</x-app-layout>
