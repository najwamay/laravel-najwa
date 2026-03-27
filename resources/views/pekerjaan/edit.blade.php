<x-layout>
  <x-slot:heading>
    Edit Pekerjaan : {{ $kerja->title }}
  </x-slot:heading>

  <form method="POST" action="/listkerja/{{ $kerja->id }}">
    @csrf
    @method('PATCH')
    <div class="space-y-12">
      <div class="border-b border-gray-900/10 pb-12">
        <h2 class="text-base/7 font-semibold text-gray-900">Edit Pekerjaan</h2>
        <p class="mt-1 text-sm/6 text-gray-600">Detail pekerjaan yang akan disimpan</p>

        <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
          <div class="sm:col-span-4">
            <label for="posisi" class="block text-sm/6 font-medium text-gray-900">Posisi</label>
            <div class="mt-2">
              <div class="flex rounded-md shadow-sm ring-1 ring-inset ring-gray-300 focus-within:ring-2 focus-within:ring-inset focus-within:ring-indigo-600 sm:max-w-md">
                <input type="text"
                  name="posisi"
                  id="posisi"
                  class="block flex-1 border-0 bg-transparent py-1.5 pl-1 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm/6"
                  placeholder="Kepala Toko"
                  value="{{ $kerja->title }}"
                  required>
              </div>
            </div>

            @error('posisi')
            <p class="text-xs text-red-500 font-semibold mt-1">{{ message }}</p>
            @enderror

          </div>
        </div>

        <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
          <div class="sm:col-span-4">
            <label for="salary" class="block text-sm/6 font-medium text-gray-900">Gaji</label>
            <div class="mt-2">
              <div class="flex rounded-md shadow-sm ring-1 ring-inset ring-gray-300 focus-within:ring-2 focus-within:ring-inset focus-within:ring-indigo-600 sm:max-w-md">
                <input type="text" name="salary" id="salary" class="block flex-1 border-0 bg-transparent py-1.5 pl-1 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm/6" placeholder="90.000.000 juta per Tahun" value="{{ $kerja->salary }}" required>
              </div>
            </div>

            @error('salary')
            <p class="text-xs text-red-500 font-semibold mt-1">{{ message }}</p>
            @enderror

          </div>
        </div>


      </div>
      <div class="mt-6 flex items-center justify-between gap-x-6">
        <div>
          <button class="text-red-600 text-sm font-bold" form="hapus-data">Delete</button>
        </div>
        <div class="flex items-center gap-x-6">
          <a href="/listkerja/{{ $kerja->id }}" class="text-sm/6 font-semibold text-gray-900">Cancel</a>
          <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
        </div>
      </div>
    </div>
  </form>

  <form action="/listkerja/{{ $kerja->id }}" id="hapus-data" method="post" class="hidden">
    @csrf
    @method('DELETE')
  </form>
</x-layout>