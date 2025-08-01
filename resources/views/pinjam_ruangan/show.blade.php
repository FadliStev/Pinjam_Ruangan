<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-white dark:text-gray-500"> {{ __('Detail Ruangan') }} </h2>
    </x-slot>
    <div class="max-w-xl py-6 mx-auto sm:px-6 lg:px-8">
    <div class="p-6 space-y-6 text-gray-900 bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg dark:text-gray-100">
        <div>
            <h3 class="text-lg font-semibold">Nama Ruangan</h3>
            <p>{{ $pinjam_ruangan->nama_ruangan }}</p>
        </div>
        <div>
            <h3 class="text-lg font-semibold">Nama Peminjam</h3>
            <p>{{ $pinjam_ruangan->user ? $pinjam_ruangan->user->name : 'User Tidak Ditemukan' }}</p>
        </div>
        <div>
            <h3 class="text-lg font-semibold">Hari</h3>
            <p>{{ $pinjam_ruangan->hari }}</p>
        </div>
        <div>
            <h3 class="text-lg font-semibold">Tanggal</h3>
            <p>{{ $pinjam_ruangan->tanggal }}</p>
        </div>
        <div>
            <h3 class="text-lg font-semibold">Jam</h3>
            <p>{{ $pinjam_ruangan->jam }}</p>
        </div>
    </div>
</div>

</x-app-layout>
