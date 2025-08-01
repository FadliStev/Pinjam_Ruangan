<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight">
            {{ __('Ruang Ki Hadjar Dewantara') }}
        </h2>

    </x-slot>
    <div class="grid p-6 md:grid-cols-2">
        <div class="flex-col">
            <div class="flex items-center justify-start mb-3">
                <x-users-icon class="h-10 mr-2 w-7" fill="none" viewBox="0 0 24 24" stoke="currentColor" />
                <div class="flex-col">
                    <p class="font-extrabold">Kapasitas</p>
                    <p>30 Orang</p>
                </div>
            </div>
            <div class="flex items-center justify-start mb-3">
                <x-location-icon class="h-10 mr-2 w-7" fill="none" viewBox="0 0 24 24" stoke="currentColor" />
                <div class="flex-col">
                    <p class="font-extrabold">Lokasi</p>
                    <p>Lantai 1, Gedung A</p>
                </div>
            </div>
            <div class="flex items-center justify-start mb-3">
                <div class="flex-col">
                    <p class="font-extrabold">Status</p>
                    <div class="flex items-center">
                        <x-ri-circle-fill class="h-10 w-5 {{ $iconColor }}" />
                        <span class="ml-2">{{ $isFullyBooked ? 'Penuh' : 'Tersedia' }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="place-items-end">
            <img src="{{ asset('images/r.Ki_Hadjar_Dewantara.jpg') }}" alt="Images" width="250px">
        </div>
    </div>
    <div class="flex-col px-6 py-0">
        <div class="flex items-center justify-start mb-3">
            <div class="flex-col">
                <p class="font-extrabold">Fasilitas</p>
                <div class="flex justify-between space-x-2">
                    <div
                        class="flex items-center justify-center px-3 py-1 text-white bg-gradient-to-r from-light-background to-light-primary rounded-xl">
                        <x-desk-icon class="w-6 h-6 pr-2" />
                        Meja & Kursi
                    </div>
                    <div
                        class="flex items-center justify-center px-3 py-1 text-white bg-gradient-to-r from-light-background to-light-primary rounded-xl">
                        <x-bolt-icon class="w-6 h-6 pr-2" />
                        Stop Kontak
                    </div>
                    <div
                        class="flex items-center justify-center px-3 py-1 text-white bg-gradient-to-r from-light-background to-light-primary rounded-xl">
                        <x-snowflakes-icon class="w-6 h-6 pr-2" />
                        AC
                    </div>
                    <div
                        class="flex items-center justify-center px-3 py-1 text-white bg-gradient-to-r from-light-background to-light-primary rounded-xl">
                        <x-wifi-icon class="w-6 h-6 pr-2" />
                        Wifi
                    </div>
                </div>
            </div>
        </div>
        <div class="flex items-center justify-start mb-3">
            <div class="flex-col w-full">
                <p class="mb-2 text-lg font-extrabold">Jadwal Pemakaian</p>
                <form method="GET" action="{{ route('pinjam_ruangan.roomsA') }}" class="mb-4">
                    <div class="flex space-x-2">
                        <input type="date" name="tanggal" class="p-2 border border-gray-300 rounded-md" required>
                        <button type="submit"
                            class="px-4 py-2 text-white rounded-md bg-light-primary hover:bg-light-background">Search</button>
                    </div>
                </form>
                <table class="min-w-full overflow-hidden shadow-md bg-light-primary rounded-xl">
                    <thead>
                        <tr class="text-white bg-gray-800">
                            <th class="px-4 py-2 text-center">Hari</th>
                            <th class="px-4 py-2 text-center">Tanggal</th>
                            <th class="px-4 py-2 text-center">Waktu</th>
                            <th class="px-4 py-2 text-center">Aksi</th>
                            <th class="px-4 py-2 text-center">
                                <button onclick="checkAvailability(event)"
                                    class="px-4 py-2 text-white rounded-md bg-light-primary hover:bg-light-background">Create</button>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pinjam_ruangans as $pinjam_ruangan)
                        <tr class="text-white border-b border-gray-200">
                            <td class="px-4 py-2 text-center">{{ $pinjam_ruangan->hari }}</td>
                            <td class="px-4 py-2 text-center">{{ $pinjam_ruangan->tanggal }}</td>
                            <td class="px-4 py-2 text-center">{{ $pinjam_ruangan->jam }}</td>
                            <td class="px-4 py-2">
                                <div class="flex justify-center space-x-2">
                                    <a href="{{ route('pinjam_ruangan.show', $pinjam_ruangan) }}"
                                        class="text-blue-500 hover:text-blue-700">Detail</a>
                                        @if (Auth::user()->role->role_name == 'admin')
                                    <a href="{{ route('pinjam_ruangan.edit', $pinjam_ruangan) }}"
                                        class="text-yellow-500 hover:text-yellow-700">Edit</a>
                                    <form action="{{ route('pinjam_ruangan.destroy', $pinjam_ruangan) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this data?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700">Delete</button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-4 text-center text-white">Belum ada data pada hari ini</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-4">
                    {{ $pinjam_ruangans->links() }}
                </div>
            </div>
        </div>
        <div class="p-2 text-white rounded-md bg-light-primary">
            <h3 class="text-lg font-bold">Catatan:</h3>
            <ul class="list-disc list-inside">
                <li>Mohon matikan AC dan Listrik ketika sudah selesai rapat.</li>
                <li>Mohon untuk menjaga kebersihan pada saat sebelum atau setelah rapat.</li>
            </ul>
        </div>
        <script>
            function checkAvailability(event) {
            // Check if the room is fully booked
            const morningBooked = @json($morningBooked);
            const afternoonBooked = @json($afternoonBooked);
            const fullDayBooked = @json($fullDayBooked);

            // Alert if the room is fully booked
            if (fullDayBooked || (morningBooked && afternoonBooked)) {
                event.preventDefault(); // Prevent form submission
                alert("Tidak bisa tambah jadwal lagi pada hari ini");
                return false;
            } else {
                // Proceed to create a new booking
                window.location.href = "{{ route('pinjam_ruangan.create') }}";
            }
        }
        </script>
</x-app-layout>
