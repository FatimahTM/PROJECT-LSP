{{-- Pelacak progres pesanan: Dipesan -> Diterima -> Dibayar -> Selesai. Butuh $o (Order, dengan relasi payments). --}}
@php
    $pay = $o->payments->sortByDesc('id')->first();
    $rej = $o->status === 'ditolak';
    $accepted = in_array($o->status, ['diterima', 'selesai']);
    $payOk = $pay && $pay->status === 'diterima';
    $payWait = $pay && $pay->status === 'menunggu';
    $payRej = $pay && $pay->status === 'ditolak';

    $steps = [
        ['l' => 'Dipesan', 'i' => 'bi-bag-check', 's' => 'done'],
        ['l' => $rej ? 'Ditolak' : 'Diterima', 'i' => $rej ? 'bi-x-lg' : 'bi-check2', 's' => $rej ? 'fail' : ($accepted ? 'done' : 'now')],
        ['l' => $payRej ? 'Bukti ditolak' : 'Dibayar', 'i' => $payRej ? 'bi-x-lg' : 'bi-wallet2',
            's' => $rej ? 'idle' : ($payRej ? 'fail' : ($payOk ? 'done' : (($payWait || $accepted) ? 'now' : 'idle')))],
        ['l' => 'Selesai', 'i' => 'bi-patch-check', 's' => $o->status === 'selesai' ? 'done' : 'idle'],
    ];
@endphp
<div class="track">
    @foreach($steps as $st)
        <div class="tk {{ $st['s'] }}">
            <div class="dot"><i class="bi {{ $st['i'] }}"></i></div>
            {{ $st['l'] }}
        </div>
    @endforeach
</div>
