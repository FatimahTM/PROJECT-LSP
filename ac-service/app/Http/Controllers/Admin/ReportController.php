<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

/**
 * Laporan pemesanan & pendapatan untuk admin.
 * Pendapatan = pembayaran yang sudah DITERIMA admin, dihitung pada tanggal bayar.
 */
class ReportController extends Controller
{
    private const TZ = 'Asia/Jakarta';

    /** [label, jumlah, satuan (day|month)] */
    private const PERIODS = [
        '7h' => ['7 hari', 7, 'day'],
        '30h' => ['30 hari', 30, 'day'],
        '6b' => ['6 bulan', 6, 'month'],
        '12b' => ['12 bulan', 12, 'month'],
    ];

    public function index(Request $request)
    {
        $key = array_key_exists($request->query('periode'), self::PERIODS) ? $request->query('periode') : '6b';
        [$label, $count, $unit] = self::PERIODS[$key];

        // Rentang periode sekarang & periode sebelumnya (untuk perbandingan)
        $now = CarbonImmutable::now(self::TZ);
        $end = $now->endOfDay();
        $start = $unit === 'day'
            ? $now->subDays($count - 1)->startOfDay()
            : $now->subMonthsNoOverflow($count - 1)->startOfMonth();
        $prevStart = $unit === 'day' ? $start->subDays($count) : $start->subMonthsNoOverflow($count);

        // Slot waktu kosong (supaya hari/bulan tanpa transaksi tetap tampil 0)
        $buckets = [];
        for ($d = $start; $d <= $end; $d = $unit === 'day' ? $d->addDay() : $d->addMonthNoOverflow()) {
            $buckets[$this->bucketKey($d, $unit)] = [
                'label' => $d->locale('id')->translatedFormat($unit === 'day' ? 'j M' : 'M Y'),
                'revenue' => 0,
                'orders' => 0,
            ];
        }

        // Ambil data periode sekarang + sebelumnya sekaligus
        $payments = Payment::with('order.service')
            ->where('status', 'diterima')
            ->whereBetween('created_at', [$prevStart->utc(), $end->utc()])
            ->get();
        $orders = Order::whereBetween('created_at', [$prevStart->utc(), $end->utc()])->get();

        $isCurrent = fn ($m) => $m->created_at->copy()->timezone(self::TZ)->gte($start);
        $curPayments = $payments->filter($isCurrent);
        $prevPayments = $payments->reject($isCurrent);
        $curOrders = $orders->filter($isCurrent);
        $prevOrders = $orders->reject($isCurrent);

        foreach ($curPayments as $p) {
            $buckets[$this->bucketKey($p->created_at->copy()->timezone(self::TZ), $unit)]['revenue'] += $p->amount;
        }
        foreach ($curOrders as $o) {
            $buckets[$this->bucketKey($o->created_at->copy()->timezone(self::TZ), $unit)]['orders']++;
        }

        // Pendapatan per layanan (urut terbesar)
        $byService = $curPayments
            ->groupBy(fn ($p) => $p->order->service->name)
            ->map(fn ($g, $name) => ['name' => $name, 'revenue' => $g->sum('amount'), 'count' => $g->count()])
            ->sortByDesc('revenue')
            ->values();

        // Komposisi status pesanan pada periode ini
        $statusOrder = ['selesai' => 'Selesai', 'diterima' => 'Diterima', 'menunggu' => 'Menunggu', 'ditolak' => 'Ditolak'];
        $byStatus = collect($statusOrder)->map(fn ($name, $st) => [
            'key' => $st,
            'name' => $name,
            'count' => $curOrders->where('status', $st)->count(),
        ])->values();

        $revenue = $curPayments->sum('amount');
        $prevRevenue = $prevPayments->sum('amount');

        $summary = [
            'revenue' => $revenue,
            'revenue_delta' => $this->delta($revenue, $prevRevenue),
            'orders' => $curOrders->count(),
            'orders_delta' => $this->delta($curOrders->count(), $prevOrders->count()),
            'avg' => $curPayments->count() ? (int) round($revenue / $curPayments->count()) : 0,
            'paid_count' => $curPayments->count(),
            'pending_count' => Payment::where('status', 'menunggu')->count(),
            'pending_amount' => (int) Payment::where('status', 'menunggu')->sum('amount'),
        ];

        return view('admin.reports.index', [
            'periods' => array_map(fn ($p) => $p[0], self::PERIODS),
            'periodKey' => $key,
            'periodLabel' => $label,
            'range' => $start->locale('id')->translatedFormat('j M Y').' – '.$end->locale('id')->translatedFormat('j M Y'),
            'series' => array_values($buckets),
            'byService' => $byService,
            'byStatus' => $byStatus,
            'summary' => $summary,
        ]);
    }

    private function bucketKey(CarbonImmutable|\Carbon\Carbon $d, string $unit): string
    {
        return $d->format($unit === 'day' ? 'Y-m-d' : 'Y-m');
    }

    /** Persentase perubahan vs periode sebelumnya; null jika periode sebelumnya kosong. */
    private function delta(int|float $now, int|float $before): ?float
    {
        return $before > 0 ? round(($now - $before) / $before * 100, 1) : null;
    }
}
