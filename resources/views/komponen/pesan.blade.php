@foreach (['sukses' => 'circle-check', 'gagal' => 'circle-alert', 'info' => 'info'] as $jenisPesan => $ikonPesan)
    @if (session($jenisPesan))<div class="pesan {{ $jenisPesan }}" role="{{ $jenisPesan === 'gagal' ? 'alert' : 'status' }}">@include('komponen.ikon', ['n' => $ikonPesan])<span>{{ session($jenisPesan) }}</span></div>@endif
@endforeach
