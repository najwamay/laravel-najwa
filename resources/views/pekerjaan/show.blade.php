<x-layout>
    <x-slot:heading>
        Detail Pekerjaan
    </x-slot:heading>

<h2 class="font-bold text-lg"> {{ $kerja['title']}} </h2>
<p>Pekerjaan ini memiliki gaji {{ $kerja['salary']}} / bulan.</p>

<p class="mt-6">
    <x-button href="/listkerja/{{ $kerja->id }}/edit">Edit Pekerjaan</x-button>
</p>
</x-layout>