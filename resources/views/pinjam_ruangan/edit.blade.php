<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold leading-tight">
            {{ __('Edit Pinjam Ruangan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6 overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                <form method="POST" action="{{ route('pinjam_ruangan.update', $pinjam_ruangan) }}"
                    class="space-y-6">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="user_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Peminjam</label>
                        <select name="user_id" id="user_id" required
                            class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200">
                            <option value="" disabled selected>Pilih nama peminjam</option>
                                <option value="{{ $user->id }}" {{ $user->id == $pinjam_ruangan->user_id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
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
                            <option value="" disabled {{ old('nama_ruangan', $pinjam_ruangan->nama_ruangan) ? '' :
                                'selected' }}>Pilih ruangan</option>
                            <option value="Ruang Ki Hadjar Dewantara" {{ old('nama_ruangan', $pinjam_ruangan->nama_ruangan) == 'Ruang Ki Hadjar Dewantara' ? 'selected' : '' }}>Ruang Ki Hadjar Dewantara</option>
                            <option value="Ruang R.A.Kartini" {{ old('nama_ruangan', $pinjam_ruangan->nama_ruangan) == 'Ruang R.A.Kartini' ? 'selected' : '' }}>Ruang R.A.Kartini</option>
                            <option value="Ruang Dewi Sartika" {{ old('nama_ruangan', $pinjam_ruangan->nama_ruangan) == 'Ruang Dewi Sartika' ? 'selected' : '' }}>Ruang Dewi Sartika</option>
                            <option value="Ruang dr.Wahidin Sudirohusodo" {{ old('nama_ruangan', $pinjam_ruangan->nama_ruangan) == 'Ruang dr.Wahidin Sudirohusodo' ? 'selected' : '' }}>Ruang dr.Wahidin Sudirohusodo</option>
                        </select>
                        @error('nama_ruangan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="hari"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300">Hari</label>
                        <input type="text" name="hari" id="hari" required
                            value="{{ old('hari', $pinjam_ruangan->hari) }}"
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
                            value="{{ old('tanggal', $pinjam_ruangan->tanggal) }}"
                            class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200" />
                        @error('tanggal')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="jam"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300">Jam</label>
                        <select name="jam" id="jam" required
                            class="block w-full mt-1 bg-white border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200">
                            <option value="" disabled {{ old('jam', $pinjam_ruangan->jam) ? '' :
                                'selected' }}>Pilih Jadwal</option>
                            <option value="07:00-12:00" {{ old('jam', $pinjam_ruangan->jam) == '07:00-12:00' ? 'selected' : '' }}>07:00-12:00</option>
                            <option value="13:00-16:00" {{ old('jam', $pinjam_ruangan->jam) == '13:00-16:00' ? 'selected' : '' }}>13:00-16:00</option>
                            <option value="Satu Hari" {{ old('jam', $pinjam_ruangan->jam) == 'Satu Hari' ? 'selected' : '' }}>Satu Hari</option>
                        </select>
                        @error('jam')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <button type="submit"
                            class="inline-flex justify-center px-4 py-2 text-sm font-semibold text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            Update
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
