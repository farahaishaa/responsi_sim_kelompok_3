{{-- Indikator langkah pemesanan. $aktif: 1 Pilih layanan, 2 Isi data, 3 Bayar, 4 Selesai, 5 semua selesai --}}
@php $langkah = ['Pilih layanan', 'Isi data', 'Bayar', 'Selesai']; @endphp
<ol class="stepper" aria-label="Langkah pemesanan">
    @foreach ($langkah as $i => $nama)
        @php
            $no = $i + 1;
            $kelas = $no < $aktif ? 'selesai' : ($no === $aktif ? 'aktif' : '');
        @endphp
        <li class="{{ $kelas }}" @if ($no === $aktif) aria-current="step" @endif>
            <span class="stepper-no">
                @if ($no < $aktif)@else{{ $no }}@endif
            </span>
            <span class="stepper-nama">{{ $nama }}</span>
        </li>
    @endforeach
</ol>
