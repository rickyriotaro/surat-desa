<form method="post" action="{{ route('status.cek') }}" class="tumpuk">
    @csrf
    @include('komponen.isian', ['nama' => 'nomor_referensi', 'label' => 'Nomor referensi', 'petunjuk' => 'Contoh: TL-AB23-CD45-EF67', 'atribut' => ['maxlength' => 20, 'autocomplete' => 'off', 'autocapitalize' => 'characters', 'spellcheck' => 'false', 'data-referensi' => 1]])
    @include('komponen.isian', ['nama' => 'nik', 'label' => 'NIK pemohon', 'petunjuk' => '16 angka', 'atribut' => ['inputmode' => 'numeric', 'maxlength' => 25, 'autocomplete' => 'off', 'pattern' => '\s*([0-9][\s\-]*){16}', 'title' => 'NIK terdiri dari 16 angka', 'data-hitung' => 16]])
    <button class="tombol utama penuh">@include('komponen.ikon', ['n' => 'search'])Cek status</button>
</form>
