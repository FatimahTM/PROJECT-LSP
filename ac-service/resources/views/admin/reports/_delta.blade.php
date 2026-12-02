{{-- Perubahan vs periode sebelumnya: ikon + tanda + teks (tidak hanya warna) --}}
@if(is_null($value))
    <span class="delta">Belum ada data pembanding</span>
@else
    @php $up = $value >= 0; @endphp
    <span class="delta {{ $up ? 'up' : 'down' }} {{ $dark ? 'on-dark' : '' }}">
        <i class="bi {{ $up ? 'bi-arrow-up-right' : 'bi-arrow-down-right' }}"></i>
        {{ $up ? '+' : '' }}{{ str_replace('.', ',', $value) }}% dari periode lalu
    </span>
@endif
