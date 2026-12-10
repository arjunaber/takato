<?php

namespace App\Http\Controllers;

use App\Models\GrandSchedule;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class GrandScheduleController extends Controller
{
    // --- ADMIN SECTION ---

    public function index(Request $request)
    {
        // 1. Ambil data mentah (tetap urut tanggal DESC untuk logika grouping)
        $rawSchedules = GrandSchedule::orderBy('date', 'desc')->get(); // Ambil semua dulu untuk grouping yang akurat

        // 2. Logika Pengelompokan (Sama seperti sebelumnya)
        $groupedSchedules = collect([]);
        $currentGroup = null;

        foreach ($rawSchedules as $schedule) {
            if (!$currentGroup) {
                $currentGroup = $this->initGroup($schedule);
                continue;
            }

            $isStatusSame = $currentGroup['status'] === $schedule->status;
            $isContactSame = ($schedule->booked_email === $currentGroup['booked_email']) &&
                ($schedule->booked_phone === $currentGroup['booked_phone']);
            $isPaymentSame = $currentGroup['payment_status'] === $schedule->payment_status;

            $lastDateInGroup = Carbon::parse($currentGroup['min_date']);
            $currentDate = Carbon::parse($schedule->date);
            $diffInDays = $currentDate->diffInDays($lastDateInGroup);

            if ($isStatusSame && $isContactSame && $diffInDays == 1) {
                $currentGroup['min_date'] = $schedule->date->format('Y-m-d');
                $currentGroup['price_total'] += $schedule->price;
                $currentGroup['day_count']++;
                $currentGroup['ids'][] = $schedule->id;
            } else {
                $groupedSchedules->push($currentGroup);
                $currentGroup = $this->initGroup($schedule);
            }
        }

        if ($currentGroup) {
            $groupedSchedules->push($currentGroup);
        }

        // 3. SORTING LOGIC (BARU)
        // Kita sort Collection hasil grouping
        $sortBy = $request->input('sort_by', 'min_date'); // Default sort by date
        $sortOrder = $request->input('sort_order', 'desc'); // Default desc

        $groupedSchedules = $groupedSchedules->sort(function ($a, $b) use ($sortBy, $sortOrder) {
            $valA = $a[$sortBy] ?? '';
            $valB = $b[$sortBy] ?? '';

            // Khusus status booked, gabungkan dengan email agar sorting nama jelas
            if ($sortBy === 'notes_booked' && $a['status'] == 'booked') {
                $valA = $a['booked_email'] ?? '';
                $valB = $b['booked_email'] ?? '';
            }

            if ($valA == $valB) return 0;

            if ($sortOrder == 'asc') {
                return ($valA < $valB) ? -1 : 1;
            } else {
                return ($valA > $valB) ? -1 : 1;
            }
        });

        // 4. PAGINATION MANUAL (Karena kita sort collection, bukan query)
        // Kita perlu paginasi manual collection yang sudah disort
        $currentPage = \Illuminate\Pagination\Paginator::resolveCurrentPage() ?: 1;
        $perPage = 20;
        $currentItems = $groupedSchedules->slice(($currentPage - 1) * $perPage, $perPage)->all();
        $paginatedItems = new \Illuminate\Pagination\LengthAwarePaginator($currentItems, count($groupedSchedules), $perPage);
        $paginatedItems->setPath($request->url());
        $paginatedItems->appends($request->all());

        // Data Referensi
        $dayTypes = GrandSchedule::dayTypes();
        $statuses = GrandSchedule::statuses();

        return view('admin.grand-schedules.index', [
            'groupedSchedules' => $paginatedItems, // Kirim hasil paginasi
            'rawSchedules' => $paginatedItems, // Biar kompatibel sama view lama
            'dayTypes' => $dayTypes,
            'statuses' => $statuses,
            'paymentStatuses' => GrandSchedule::paymentStatuses(),
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder
        ]);
    }

    public function batchDelete(Request $request)
    {
        // Validasi data
        $request->validate([
            'ids' => 'required',
        ]);

        // Decode JSON string "[1,2,3]" menjadi array PHP [1,2,3]
        $ids = json_decode($request->ids);

        // Hapus data berdasarkan array ID
        if (!empty($ids)) {
            GrandSchedule::whereIn('id', $ids)->delete();
            return redirect()->back()->with('success', 'Data berhasil dihapus.');
        }

        return redirect()->back()->with('error', 'Gagal menghapus data.');
    }

    public function batchUpdate(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'ids' => 'required|string', // JSON string ID lama
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date', // Checkout date
            'day_type' => 'required',
            'price' => 'required|numeric',
            'status' => 'required',
            'payment_status' => 'required|in:unpaid,downpay,paid', // <-- Validasi
            'transfer_proof' => 'nullable|image|max:2048',
            'notes' => 'nullable|string',
            'booked_email' => 'nullable|required_if:status,booked|email',
            'booked_phone' => 'nullable|required_if:status,booked|string',
        ]);

        $oldIds = json_decode($request->ids, true);

        $proofPath = null;

        if ($request->hasFile('transfer_proof')) {
            $proofPath = $request->file('transfer_proof')->store('proofs', 'local');
        } else {
            $existing = GrandSchedule::whereIn('id', $oldIds)->first();
            $proofPath = $existing ? $existing->transfer_proof : null;
        }

        DB::beginTransaction();
        try {
            GrandSchedule::whereIn('id', $oldIds)->update([
                'status' => 'available',
                'booked_email' => null,
                'booked_phone' => null,
                'notes' => null,
                'payment_status' => 'unpaid', // Reset payment
                'transfer_proof' => null // Reset proof
            ]);

            // 3. PROSES TANGGAL BARU (LOOPING PER HARI)
            $startDate = Carbon::parse($request->start_date);
            $endDate = Carbon::parse($request->end_date);

            // Loop dari Start Date sampai H-1 End Date (Karena End Date adalah Checkout)
            // Contoh: 14-16. Loop: 14, 15. (16 tidak diproses karena tamu pulang)
            $period = \Carbon\CarbonPeriod::create($startDate, $endDate->subDay());

            foreach ($period as $dt) {
                $dateStr = $dt->format('Y-m-d');

                // A. Cek Konflik
                // Ambil data jika ada
                $existing = GrandSchedule::where('date', $dateStr)->first();

                // Jika tanggal sudah ada DAN statusnya 'booked'/'event', tolak.
                // (Kecuali jika itu adalah bekas ID lama yg baru saja kita reset di langkah 2, 
                // tapi karena langkah 2 sudah dijalankan, statusnya pasti available, jadi aman).
                if ($existing && ($existing->status == 'booked' || $existing->status == 'event')) {
                    throw new \Exception("Tanggal $dateStr sudah terbooking oleh orang lain.");
                }

                // B. Siapkan Data Update
                $upsertData = [
                    'day_type' => $request->day_type,
                    'price' => $request->price,
                    'status' => $request->status,
                    'notes' => $request->notes,
                    'booked_email' => $request->status === 'booked' ? $request->booked_email : null,
                    'booked_phone' => $request->status === 'booked' ? $request->booked_phone : null,
                    'payment_status' => $request->status === 'booked' ? $request->payment_status : 'unpaid',
                    'transfer_proof' => $request->status === 'booked' ? $proofPath : null,
                ];

                // C. UPDATE OR CREATE (KUNCI PERBAIKAN)
                // Jika tanggal ada -> Update. Jika tidak ada -> Create Baru.
                GrandSchedule::updateOrCreate(
                    ['date' => $dateStr], // Kunci pencarian
                    $upsertData           // Data yang disimpan
                );
            }

            DB::commit();
            return redirect()->route('admin.grand-schedules.index')->with('success', 'Schedule updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            if ($request->hasFile('transfer_proof') && $proofPath) {
                Storage::disk('local')->delete($proofPath);
            }
            return redirect()->back()->with('error', 'Update Failed: ' . $e->getMessage());
        }
    }

    private function initGroup($schedule)
    {
        return [
            'main_id' => $schedule->id, // ID representatif
            'ids' => [$schedule->id],
            'max_date' => $schedule->date->format('Y-m-d'), // Tanggal paling besar (Start date visual jika DESC)
            'min_date' => $schedule->date->format('Y-m-d'), // Tanggal paling kecil
            'status' => $schedule->status,
            'day_type' => $schedule->day_type,
            'price_total' => $schedule->price,
            'booked_email' => $schedule->booked_email,
            'booked_phone' => $schedule->booked_phone,
            'payment_status' => $schedule->payment_status,
            'transfer_proof' => $schedule->transfer_proof,
            'notes' => $schedule->notes,
            'day_count' => 1
        ];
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

    public function paymentProof(GrandSchedule $grandSchedule)
    {
        $path = $grandSchedule->transfer_proof;
        abort_unless($path && str_starts_with($path, 'proofs/'), 404);

        $disk = Storage::disk('local');
        if (! $disk->exists($path)) {
            $disk = Storage::disk('public');
        }
        abort_unless($disk->exists($path), 404);

        return $disk->response($path, headers: ['Cache-Control' => 'private, no-store']);
    }

    public function getCalendarData(Request $request)
    {
        $range = $request->validate([
            'start' => ['required', 'date'],
            'end' => ['required', 'date', 'after_or_equal:start'],
        ]);
        $start = Carbon::parse($range['start'])->toDateString();
        $end = Carbon::parse($range['end'])->toDateString();
        $isStaff = $request->routeIs('admin.grand-schedules.calendar-data');
        $columns = ['date', 'status', 'price', 'day_type'];
        if ($isStaff) {
            $columns = array_merge($columns, ['booked_email', 'booked_phone', 'notes']);
        }

        $schedules = GrandSchedule::whereBetween('date', [$start, $end])
            ->whereIn('status', ['booked', 'event'])->get($columns);

        $events = [];

        foreach ($schedules as $sched) {

            // --- LOGIKA BARU: AVAILABLE DI-SKIP ---
            // Jika statusnya 'available', kita 'continue' (lanjut ke loop berikutnya).
            // Artinya: Data ini TIDAK dimasukkan ke array $events, 
            // sehingga tidak akan muncul kotak/tulisan apapun di kalender.
            // --- LOGIKA UNTUK BOOKED & EVENT SAJA ---

            if ($sched->status === 'booked') {
                // KONDISI 1: BOOKED
                $color = '#6B7280'; // Abu-abu
                $title = 'Booked';
                $className = 'bg-booked cursor-not-allowed';
                $textColor = '#FFFFFF'; // Teks Putih

            } elseif ($sched->status === 'event' || $sched->day_type === 'special_event') {
                // KONDISI 2: EVENT
                $color = '#EAB308'; // Kuning Emas
                $title = 'Event';
                $className = 'bg-event';
                $textColor = '#4e3726'; // Teks Coklat
            }

            // Logic privasi admin
            if ($isStaff && $request->boolean('is_admin') && $sched->status === 'booked') {
                $contactInfo = $sched->booked_email ?? $sched->booked_phone ?? 'No Contact';
                $title = "Booked ($contactInfo)";
            }

            // Masukkan ke array events (Hanya Booked & Event yang sampai sini)
            $events[] = [
                'title' => $title,
                'start' => $sched->date->format('Y-m-d'),
                'display' => 'block',
                'backgroundColor' => $color,
                'textColor' => $textColor,
                'classNames' => [$className],
                'extendedProps' => [
                    'status' => $sched->status,
                    'price' => $sched->price,
                    'day_type' => $sched->day_type,
                    'is_event' => ($sched->status === 'event' || $sched->day_type === 'special_event'),
                    ...($isStaff ? $sched->only(['booked_email', 'booked_phone', 'notes']) : []),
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
        // 1. Ambil data jadwal yang diklik (misal ID 4 / Tgl 15)
        $currentSchedule = GrandSchedule::findOrFail($id);

        // 2. Validasi status
        if (!in_array($currentSchedule->status, ['booked', 'event'])) {
            return redirect()->back()->with('error', 'Invoice tidak tersedia.');
        }

        // 3. AMBIL SEMUA BOOKING MILIK TAMU INI
        // Kita filter berdasarkan Email ATAU No HP agar spesifik
        $query = GrandSchedule::where('status', 'booked')
            ->orderBy('date', 'asc'); // Wajib urut ASC (14, 15, 16...)

        if (!empty($currentSchedule->booked_email)) {
            $query->where('booked_email', $currentSchedule->booked_email);
        } elseif (!empty($currentSchedule->booked_phone)) {
            $query->where('booked_phone', $currentSchedule->booked_phone);
        }

        $allBookings = $query->get();

        // 4. LOGIKA "BLOCK BUILDING" (Membangun Blok Tanggal Berurutan)
        $targetGroup = collect([]);
        $currentGroup = collect([]);

        foreach ($allBookings as $booking) {
            // Jika grup kosong, isi item pertama
            if ($currentGroup->isEmpty()) {
                $currentGroup->push($booking);
                continue;
            }

            $lastItem = $currentGroup->last();

            // Gunakan startOfDay() untuk memastikan jam diabaikan
            $lastDate = Carbon::parse($lastItem->date)->startOfDay();
            $thisDate = Carbon::parse($booking->date)->startOfDay();

            // LOGIKA KETAT: Cek apakah tanggal ini ADALAH BESOKNYA dari tanggal terakhir?
            // (14 Jan + 1 Hari == 15 Jan) -> TRUE
            if ($lastDate->copy()->addDay()->isSameDay($thisDate)) {
                $currentGroup->push($booking);
            } else {
                // Jika tanggal putus (misal loncat dari 15 ke 20), cek apakah grup sebelumnya memuat ID target?
                if ($currentGroup->contains('id', $currentSchedule->id)) {
                    $targetGroup = $currentGroup;
                    break;
                }
                // Reset grup baru
                $currentGroup = collect([$booking]);
            }
        }

        // Cek pengaman untuk grup terakhir (jika loop selesai tanpa break)
        if ($targetGroup->isEmpty() && $currentGroup->contains('id', $currentSchedule->id)) {
            $targetGroup = $currentGroup;
        }

        // Fallback jika gagal total (jarang terjadi)
        if ($targetGroup->isEmpty()) {
            $targetGroup = collect([$currentSchedule]);
        }

        // 5. KALKULASI FINAL UNTUK VIEW
        $firstDate = Carbon::parse($targetGroup->first()->date); // Pasti 14 Jan
        $lastDate = Carbon::parse($targetGroup->last()->date);   // Pasti 15 Jan

        $checkIn = $firstDate;
        $checkOut = $lastDate->copy()->addDay(); // 15 + 1 = 16 Jan

        $duration = $targetGroup->count(); // 2 Item = 2 Malam
        $totalPrice = $targetGroup->sum('price'); // Total harga semua tanggal

        // Generate Invoice Number menggunakan ID item pertama dalam grup agar konsisten
        $invoiceId = str_pad($targetGroup->first()->id, 4, '0', STR_PAD_LEFT);
        $invoiceNumber = 'INV-' . $checkIn->format('Ymd') . '-' . $invoiceId;

        // Hitung Balance
        $amountPaid = 0;
        $balanceDue = $totalPrice - $amountPaid;

        return view('admin.grand-schedules.invoice', [
            'schedule' => $currentSchedule,
            'invoiceNumber' => $invoiceNumber,
            'checkIn' => $checkIn,
            'checkOut' => $checkOut,
            'duration' => $duration,
            'totalPrice' => $totalPrice,
            'amountPaid' => $amountPaid,
            'balanceDue' => $balanceDue,
            'pax' => $currentSchedule->pax ?? 1,
            'generatedDate' => now()
        ]);
    }
}
