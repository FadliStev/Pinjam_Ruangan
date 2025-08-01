<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold leading-tight">
            {{ __('Pinjam Ruangan') }}
        </h2>
    </x-slot>

    <div class="w-full h-full min-h-screen p-4 pt-12">
  <div class="grid gap-14 md:grid-cols-2 md:gap-5">
    <div class="p-6 text-center bg-white shadow-xl rounded-xl">
        <img src="{{ asset('images/r.Ki_Hadjar_Dewantara.jpg') }}" alt="images" width="full">
      <h1 class="mb-3 text-xl font-medium text-darken lg:px-14">Ruang Ki Hadjar Dewantara</h1>
      <p class="px-4 py-6 text-gray-500">Lantai 1 Gedung A</p>
        <x-detail-button href="{{ route('pinjam_ruangan.roomsA') }}" class="text-white"></x-detail-button>
    </div>
    <div data-aos-delay="150" class="p-6 text-center bg-white shadow-xl rounded-xl">
        <img src="{{ asset('images/r.RA_Kartini.jpg') }}" alt="iamges" width="full">
      <h1 class="mb-3 text-xl font-medium text-darken lg:px-14 ">Ruang R.A.Kartini</h1>
      <p class="px-4 py-6 text-gray-500">Lantai 1 Gedung B</p>
        <x-detail-button href="{{ route('pinjam_ruangan.roomsB') }}" class="text-white"></x-detail-button>
    </div>
    <div data-aos-delay="300" class="p-6 text-center bg-white shadow-xl rounded-xl">
      <img src="{{ asset('images/r.Dewi_Sartika.jpg') }}" alt="images" width="full">
      <h1 class="pt-3 mb-3 text-xl font-medium text-darken lg:h-14 lg:px-14">Ruang Dewi Sartika</h1>
      <p class="px-4 py-6 text-gray-500">Lantai 1 Gedung B</p>
        <x-detail-button href="{{ route('pinjam_ruangan.roomsC') }}" class="text-white"></x-detail-button>
    </div>
    <div data-aos-delay="300" class="p-6 text-center bg-white shadow-xl rounded-xl">
      <img src="{{ asset('images/r.dr.Wahidin_Sudirohusodo.jpg') }}" alt="images" width="full">
      <h1 class="pt-3 mb-3 text-xl font-medium text-darken lg:h-14 lg:px-14">Ruang dr.Wahidin Sudirohusodo</h1>
      <p class="px-4 py-6 text-gray-500">Lantai 1 Gedung UKS</p>
        <x-detail-button href="{{ route('pinjam_ruangan.roomsD') }}" class="text-white"></x-detail-button>
    </div>
  </div>

</div>

</x-app-layout>
