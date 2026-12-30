<div class="kisi">
    @include('komponen.isian', ['nama' => 'nik', 'label' => 'NIK', 'nilai' => $p->nik, 'petunjuk' => '16 angka, lihat di KTP atau KK', 'atribut' => ['inputmode' => 'numeric', 'pattern' => '\s*([0-9][\s\-]*){16}', 'maxlength' => 25, 'autocomplete' => 'off', 'title' => 'NIK terdiri dari 16 angka', 'data-hitung' => 16]])
    @include('komponen.isian', ['nama' => 'nama', 'label' => 'Nama lengkap', 'nilai' => $p->nama, 'petunjuk' => 'Sesuai KTP', 'atribut' => ['maxlength' => 100, 'autocomplete' => 'name']])
    @include('komponen.isian', ['nama' => 'tempat_lahir', 'label' => 'Tempat lahir', 'nilai' => $p->tempat_lahir, 'atribut' => ['maxlength' => 100]])
    @include('komponen.isian', ['nama' => 'tanggal_lahir', 'label' => 'Tanggal lahir', 'jenis' => 'date', 'nilai' => $p->tanggal_lahir?->format('Y-m-d'), 'atribut' => ['max' => now()->subDay()->format('Y-m-d'), 'min' => '1900-01-02']])
    @include('komponen.isian', ['nama' => 'jenis_kelamin', 'label' => 'Jenis kelamin', 'nilai' => $p->jenis_kelamin, 'pilihan' => config('surat.jenis_kelamin')])
    @include('komponen.isian', ['nama' => 'agama', 'label' => 'Agama', 'nilai' => $p->agama, 'pilihan' => config('surat.agama')])
    @include('komponen.isian', ['nama' => 'pekerjaan', 'label' => 'Pekerjaan', 'nilai' => $p->pekerjaan, 'atribut' => ['maxlength' => 100]])
    @include('komponen.isian', ['nama' => 'no_hp', 'label' => 'Nomor HP', 'jenis' => 'tel', 'nilai' => $p->no_hp, 'petunjuk' => 'Contoh: 081234567890', 'atribut' => ['inputmode' => 'tel', 'maxlength' => 20, 'pattern' => '\s*([0-9][\s\-]*){10,15}', 'autocomplete' => 'tel', 'title' => 'Nomor HP 10 sampai 15 angka']])
    @include('komponen.isian', ['nama' => 'alamat', 'label' => 'Alamat', 'jenis' => 'textarea', 'baris' => 2, 'nilai' => $p->alamat, 'petunjuk' => 'Tulis lengkap dengan RT dan RW', 'lebar' => true, 'atribut' => ['maxlength' => 255]])
</div>
