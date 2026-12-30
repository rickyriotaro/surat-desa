{{-- Satu kolom isian: $nama, $label, dan opsional $nilai, $jenis, $petunjuk, $pilihan, $atribut, $wajib, $lebar --}}
@php
    $wajib = $wajib ?? true;
    $jenis = $jenis ?? 'text';
    $kunci = str_replace(['[', ']'], ['.', ''], $nama);
    $id = 'f-'.str_replace('.', '-', $kunci);
    $galat = $errors->first($kunci);
    $isi = in_array($jenis, ['password', 'file']) ? null : old($kunci, $nilai ?? null);
    $isi = is_array($isi) ? null : $isi;
    $ket = trim((($petunjuk ?? null) ? "$id-ket " : '').($galat ? "$id-galat" : ''));
@endphp
<div class="isian {{ ($lebar ?? false) ? 'lebar' : '' }}">
    <label for="{{ $id }}">{{ $label }}@unless($wajib) <span class="opsional">(boleh kosong)</span>@endunless</label>
    @if (isset($pilihan))
        <select id="{{ $id }}" name="{{ $nama }}" @required($wajib) @foreach($atribut ?? [] as $k => $v) {{ $k }}="{{ $v }}" @endforeach @if($ket) aria-describedby="{{ $ket }}" @endif @if($galat) aria-invalid="true" @endif>
            <option value="">{{ $kosong ?? 'Pilih' }}</option>
            @foreach ($pilihan as $k => $opsi)@php $v = is_int($k) ? $opsi : $k; @endphp<option value="{{ $v }}" @selected($isi === $v)>{{ $opsi }}</option>@endforeach
        </select>
    @elseif ($jenis === 'textarea')
        <textarea id="{{ $id }}" name="{{ $nama }}" rows="{{ $baris ?? 3 }}" @required($wajib) @foreach($atribut ?? [] as $k => $v) {{ $k }}="{{ $v }}" @endforeach @if($ket) aria-describedby="{{ $ket }}" @endif @if($galat) aria-invalid="true" @endif>{{ $isi }}</textarea>
    @else
        <input id="{{ $id }}" name="{{ $nama }}" type="{{ $jenis }}" value="{{ $isi }}" @required($wajib) @foreach($atribut ?? [] as $k => $v) {{ $k }}="{{ $v }}" @endforeach @if($ket) aria-describedby="{{ $ket }}" @endif @if($galat) aria-invalid="true" @endif>
    @endif
    @if ($petunjuk ?? null)<small id="{{ $id }}-ket">{{ $petunjuk }}</small>@endif
    @if ($galat)<p class="galat" id="{{ $id }}-galat">{{ $galat }}</p>@endif
</div>
