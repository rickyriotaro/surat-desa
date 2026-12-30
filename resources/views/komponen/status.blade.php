<span class="status {{ strtolower($status) }}">@include('komponen.ikon', ['n' => ['Menunggu' => 'clock', 'Selesai' => 'circle-check', 'Ditolak' => 'circle-x'][$status] ?? 'info']){{ $status }}</span>
