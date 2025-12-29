<?php

namespace App\Http\Controllers;

use App\Models\GrandSchedule;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class GrandScheduleController extends Controller
{
    // --- ADMIN SECTION ---

    public function index()
    {
        // Ambil data jadwal
        $schedules = GrandSchedule::orderBy('date', 'desc')->paginate(30);

        // AMBIL DATA REFERENSI DARI MODEL
        $dayTypes = GrandSchedule::dayTypes();
        $statuses = GrandSchedule::statuses();

        // Kirim ke view menggunakan compact
        return view('admin.grand-schedules.index', compact('schedules', 'dayTypes', 'statuses'));
    }

    public function calendar()
    {
        // Tampilan kalender admin
        return view('admin.grand-schedules.calendar');
    }

    // Fungsi create single schedule (dari tombol Add di index)
    public function store(Request $request)
    {
        $data = $request->validate([
            'date' => 'required|date|unique:grand_schedules,date',
            'day_type' => 'required',
            'price' => 'required|numeric',
            'status' => 'required',
            'notes' => 'nullable|string',
            'booked_email' => 'nullable|required_if:status,booked|email',
            'booked_phone' => 'nullable|required_if:status,booked|string',
        ]);

        GrandSchedule::create($data);

        return redirect()->route('admin.grand-schedules.index')
            ->with('success', 'Schedule created successfully.');
    }

    // Fungsi update single schedule (dari tombol Edit di index)
    public function update(Request $request, GrandSchedule $grandSchedule)
    {
        $data = $request->validate([
            'day_type' => 'required',
            'price' => 'required|numeric',
            'status' => 'required',
            'notes' => 'nullable|string',
            'booked_email' => 'nullable|required_if:status,booked|email',
            'booked_phone' => 'nullable|required_if:status,booked|string',
        ]);

        $grandSchedule->update($data);

        return redirect()->route('admin.grand-schedules.index')
            ->with('success', 'Schedule updated successfully.');
    }

    // Fungsi untuk menyimpan booking manual BANYAK TANGGAL SEKALIGUS (Bulk Store)
    public function bulkStore(Request $request)
    {
        $request->validate([
            'dates' => 'required|array',
            'status' => 'required|in:available,booked,event',
            'price' => 'nullable|numeric',
            'notes' => 'nullable|string',
            'booked_email' => 'nullable|required_if:status,booked|email',
            'booked_phone' => 'nullable|required_if:status,booked|string',
        ]);

        DB::beginTransaction();
        try {
            foreach ($request->dates as $dateStr) {
                // Hapus data lama jika ada, lalu buat baru (upsert logic)
                GrandSchedule::where('date', $dateStr)->delete();

                // --- PERBAIKAN LOGIKA DISINI ---
                // Karena DB enum hanya punya 'weekday_weekend' dan 'special_event',
                // kita set default ke 'weekday_weekend'.
                $defaultDayType = 'weekday_weekend';

                // Gunakan input day_type dari request jika ada, jika tidak pakai default
                $dayTypeToSave = $request->day_type ?? $defaultDayType;

                $price = $request->price ?? GrandSchedule::getPriceForDate($dateStr);

                GrandSchedule::create([
                    'date' => $dateStr,
                    'day_type' => $dayTypeToSave,
                    'price' => $price,
                    'status' => $request->status,
                    'notes' => $request->notes,
                    'booked_email' => $request->booked_email,
                    'booked_phone' => $request->booked_phone,
                ]);
            }
            DB::commit();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // --- PUBLIC/USER SECTION ---

    public function userView()
    {
        // Halaman booking untuk user dengan tema retreat.blade.php
        return view('booking');
    }

    public function getCalendarData(Request $request)
    {
        $start = $request->start;
        $end = $request->end;

        $schedules = GrandSchedule::whereBetween('date', [$start, $end])->get();

        $events = [];

        foreach ($schedules as $sched) {
            // --- LOGIKA WARNA ---

            // 1. Jika Status BOOKED -> Merah/Abu
            if ($sched->status === 'booked') {
                $color = '#6B7280';
                $title = 'Booked';
                $className = 'bg-booked cursor-not-allowed';

                // 2. Jika Status EVENT atau Day Type SPECIAL EVENT -> KUNING (EAB308)
            } elseif ($sched->status === 'event' || $sched->day_type === 'special_event') {
                $color = '#EAB308';
                $title = 'Event';
                $className = 'bg-event';

                // 3. Sisanya (Available) -> Hijau
            }

            // Logic privasi admin
            if ($request->is_admin && $sched->status == 'booked') {
                $contactInfo = $sched->booked_email ?? $sched->booked_phone ?? 'No Contact';
                $title = "Booked ($contactInfo)";
            }

            $events[] = [
                'title' => $title,
                'start' => $sched->date->format('Y-m-d'),
                'display' => 'background',
                'backgroundColor' => $color,
                'classNames' => [$className],
                'extendedProps' => [
                    'status' => $sched->status,
                    'price' => $sched->price,
                    'day_type' => $sched->day_type,
                    'is_event' => ($sched->status === 'event' || $sched->day_type === 'special_event'),
                    'booked_email' => $sched->booked_email,
                    'booked_phone' => $sched->booked_phone,
                    'notes' => $sched->notes
                ]
            ];
        }

        return response()->json($events);
    }

    // API Kalkulator Harga Otomatis
    public function calculatePrice(Request $request)
    {
        $dates = $request->dates;
        if (empty($dates)) return response()->json(['total' => 0]);

        $total = 0;
        $details = [];

        foreach ($dates as $dateStr) {
            // Cek validasi booking/event
            $existing = GrandSchedule::where('date', $dateStr)
                ->whereIn('status', ['booked'])
                ->first();

            if ($existing) {
                return response()->json(['error' => "Tanggal $dateStr sudah terbooking!"], 422);
            }

            // Ambil data schedule
            $schedule = GrandSchedule::where('date', $dateStr)->first();

            // Logika Harga
            $price = $schedule ? $schedule->price : GrandSchedule::getPriceForDate($dateStr);

            // --- LOGIKA LABEL UNTUK FRONTEND ---
            $carbonDate = Carbon::parse($dateStr);
            $label = 'Weekday';
            $labelColor = 'green'; // Default

            // Prioritas 1: Special Event / Event Status
            if ($schedule && ($schedule->status === 'event' || $schedule->day_type === 'special_event')) {
                $label = 'Special Event';
                $labelColor = 'gold';
            }
            // Prioritas 2: Weekend
            elseif ($carbonDate->isWeekend()) {
                $label = 'Weekend';
                $labelColor = 'orange';
            }

            $total += $price;

            $details[] = [
                'date' => $carbonDate->translatedFormat('D, d M Y'),
                'raw_date' => $dateStr,
                'price' => $price,
                'formatted' => number_format($price, 0, ',', '.'),
                'label' => $label,
                'color' => $labelColor
            ];
        }

        return response()->json([
            'total' => $total,
            'total_formatted' => number_format($total, 0, ',', '.'),
            'details' => $details
        ]);
    }

    // --- DASHBOARD FIX ---
    public function dashboard(Request $request)
    {
        // PERBAIKAN UTAMA: Casting ke (int) agar Carbon tidak error membaca string "02"
        $year = (int) $request->input('year', Carbon::now()->year);
        $month = $request->filled('month') ? (int) $request->input('month') : null;

        // Query Dasar
        $query = GrandSchedule::whereYear('date', $year)->where('status', 'booked');

        if ($month) {
            $query->whereMonth('date', $month);
        }

        // Statistik Utama
        $totalRevenue = $query->sum('price');
        $totalBookings = $query->count();
        $detailedBookings = $query->orderBy('date', 'asc')->get();

        // Data Grafik
        $chartLabels = [];
        $chartData = [];
        $chartLabelText = '';

        if ($month) {
            // Mode Bulanan (Harian)
            $daysInMonth = Carbon::createFromDate($year, $month, 1)->daysInMonth;

            for ($d = 1; $d <= $daysInMonth; $d++) {
                $chartLabels[] = (string)$d;
            }

            $dailyRevenue = GrandSchedule::select(
                DB::raw('sum(price) as total'),
                DB::raw("DATE_FORMAT(date, '%e') as day_num")
            )
                ->whereYear('date', $year)
                ->whereMonth('date', $month)
                ->where('status', 'booked')
                ->groupBy('day_num')
                ->pluck('total', 'day_num')
                ->toArray();

            foreach ($chartLabels as $day) {
                $chartData[] = $dailyRevenue[$day] ?? 0;
            }
            $chartLabelText = 'Daily Revenue (' . Carbon::create()->month($month)->format('F') . ' ' . $year . ')';
        } else {
            // Mode Tahunan (Bulanan)
            $chartLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

            $monthlyRevenue = GrandSchedule::select(
                DB::raw('sum(price) as total'),
                DB::raw("DATE_FORMAT(date, '%c') as month_num")
            )
                ->whereYear('date', $year)
                ->where('status', 'booked')
                ->groupBy('month_num')
                ->pluck('total', 'month_num')
                ->toArray();

            for ($m = 1; $m <= 12; $m++) {
                $chartData[] = $monthlyRevenue[$m] ?? 0;
            }
            $chartLabelText = 'Monthly Revenue (' . $year . ')';
        }

        // Status Distribution
        $statusQuery = GrandSchedule::whereYear('date', $year);
        if ($month) $statusQuery->whereMonth('date', $month);

        $statusDistribution = $statusQuery->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return view('admin.grand-schedules.dashboard', compact(
            'totalRevenue',
            'totalBookings',
            'detailedBookings',
            'chartLabels',
            'chartData',
            'chartLabelText',
            'statusDistribution',
            'year',
            'month'
        ));
    }

    /**
     * Export Laporan ke PDF
     */
    public function exportPdf(Request $request)
    {
        $year = $request->input('year', Carbon::now()->year);
        $month = $request->input('month'); // Jika null, berarti laporan tahunan

        $query = GrandSchedule::whereYear('date', $year)->where('status', 'booked');

        if ($month) {
            $query->whereMonth('date', $month);
            $title = "Financial Report - " . Carbon::create()->month($month)->format('F') . " $year";
        } else {
            $title = "Annual Financial Report - $year";
        }

        $bookings = $query->orderBy('date', 'asc')->get();
        $totalRevenue = $bookings->sum('price');

        $pdf = Pdf::loadView('admin.reports.pdf', compact('bookings', 'totalRevenue', 'title', 'year', 'month'));

        return $pdf->download('report_' . time() . '.pdf');
    }

    public function printInvoice($id)
    {
        // 1. Ambil data jadwal berdasarkan ID
        $schedule = GrandSchedule::findOrFail($id);

        // 2. Validasi Keamanan:
        // Invoice hanya boleh dicetak jika statusnya 'booked' atau 'event'.
        // Jika user mencoba akses URL manual untuk status 'available', tolak akses.
        if (!in_array($schedule->status, ['booked', 'event'])) {
            return redirect()->back()->with('error', 'Invoice tidak tersedia untuk jadwal yang belum dibooking.');
        }

        // 3. Generate Nomor Invoice (Opsional / Custom Format)
        // Contoh format: INV-TAHUNBULANTANGGAL-ID (misal: INV-20231025-0045)
        $invoiceNumber = 'INV-' . $schedule->date->format('Ymd') . '-' . str_pad($schedule->id, 4, '0', STR_PAD_LEFT);

        // 4. Return ke View Invoice
        return view('admin.grand-schedules.invoice', [
            'schedule' => $schedule,
            'invoiceNumber' => $invoiceNumber,
            'generatedDate' => now() // Tanggal cetak
        ]);
    }
}
