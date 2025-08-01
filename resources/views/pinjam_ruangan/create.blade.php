<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold leading-tight ">
            {{ __('Tambah Pinjam Ruangan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6 overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                <form action="{{ route('pinjam_ruangan.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <label for="user_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama
                            Peminjam</label>
                        <select name="user_id" id="user_id" required
                            class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200">
                            <option value="" disabled selected>Pilih nama peminjam</option>
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        </select>
                        @error('user_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="nama_ruangan"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Ruangan</label>
                        <select name="nama_ruangan" id="nama_ruangan" required
                            class="block w-full mt-1 bg-white border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200">
                            <option value="" disabled selected>Pilih ruangan</option>
                            <option value="Ruang Ki Hadjar Dewantara">Ruang Ki Hadjar Dewantara</option>
                            <option value="Ruang R.A.Kartini">Ruang R.A.Kartini</option>
                            <option value="Ruang Dewi Sartika">Ruang Dewi Sartika</option>
                            <option value="Ruang dr.Wahidin Sudirohusodo">Ruang dr.Wahidin Sudirohusodo</option>
                        </select>
                        @error('nama_ruangan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="hari"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300">Hari</label>
                        <input type="text" name="hari" id="hari" required
                            class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200"
                            placeholder="Masukkan hari" />
                        @error('hari')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="tanggal"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal</label>
                        <input type="date" name="tanggal" id="tanggal" required
                            class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200" />
                        @error('tanggal')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>


                    <div>
                        <label for="jam" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Jam</label>
                        <select name="jam" id="jam" required
                            class="block w-full mt-1 bg-white border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200">
                            <option value="" disabled selected>Pilih Jadwal</option>
                            <option value="07:00-12:00">07:00-12:00</option>
                            <option value="13:00-16:00">13:00-16:00</option>
                            <option value="Satu Hari">Satu hari</option>
                        </select>
                        @error('jam')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <button type="submit"
                            class="inline-flex justify-center px-4 py-2 text-sm font-semibold text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            Submit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
