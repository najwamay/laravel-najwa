<x-layout>
    <x-slot:heading>
        Halaman LIST KERJA NAJWA
    </x-slot:heading>
    <div class="space-y-4">
        @foreach ($pekerjaan as $kerja)
        <a href="listkerja/{{ $kerja['id'] }}" class="block px-4 py-6 border border-gray-200 rounded-lg">
            <div class="font-bold text-blue-500 text-sm">
                Perusahaan : {{ $kerja->perusahaan->name }}
            </div>
            <div>
                <b>{{ $kerja['title'] }} :</b> {{ $kerja['salary'] }} / bulan
            </div>
        </a>
        @endforeach

        <div>
            {{ $pekerjaan -> links() }}
        </div>
    </div>
</x-layout>