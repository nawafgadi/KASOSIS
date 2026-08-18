<?php

use Illuminate\Support\Facades\Route;

use App\Models\Student;
use App\Models\Payment;
use App\Models\Meeting;
use App\Models\SpecialEvent;
use App\Models\EventPayment;
use Illuminate\Http\Request;

Route::get('/', function () {
    $students = Student::with(['payments.meeting', 'eventPayments'])->get();
    $meetings = Meeting::orderBy('date', 'asc')->get();
    $specialEvents = SpecialEvent::orderBy('deadline_date', 'asc')->get();
    
    $totalKas = Payment::sum('amount');
    $totalTarget = $meetings->sum('amount');
    $totalIuranKhusus = EventPayment::sum('amount');
    
    return view('welcome', compact('students', 'meetings', 'specialEvents', 'totalKas', 'totalTarget', 'totalIuranKhusus'));
});

Route::post('/special-events', function (Request $request) {
    $request->validate([
        'name' => 'required|string',
        'description' => 'nullable|string',
        'deadline_date' => 'nullable|date',
        'amount' => 'required|numeric|min:0'
    ]);
    
    $event = SpecialEvent::create($request->all());
    
    $waMessage = "*INFO IURAN KHUSUS (NON-KAS)*\n\n"
               . "Halo teman-teman semuanya,\n"
               . "Selain uang kas rutin, terdapat iuran khusus untuk keperluan berikut:\n\n"
               . "📌 *Kegiatan*: " . $event->name . "\n"
               . "📝 *Keterangan*: " . ($event->description ?? '-') . "\n"
               . "💰 *Nominal Iuran*: Rp " . number_format($event->amount, 0, ',', '.') . "\n";
               
    if ($event->deadline_date) {
        \Carbon\Carbon::setLocale('id');
        $deadline = \Carbon\Carbon::parse($event->deadline_date)->translatedFormat('l, d F Y');
        $waMessage .= "⏳ *Batas Pembayaran*: " . $deadline . "\n\n";
    } else {
        $waMessage .= "\n";
    }
               
    $waMessage .= "Mohon partisipasinya ya. Pembukuan iuran ini dicatat *terpisah* dari uang kas OSIS. Terima kasih! 🙏";
               
    return redirect()->back()->with('wa_message', $waMessage);
});

Route::post('/event-payments', function (Request $request) {
    $request->validate([
        'student_id' => 'required|exists:students,id',
        'special_event_id' => 'required|exists:special_events,id',
        'payment_date' => 'required|date'
    ]);
    
    $event = SpecialEvent::findOrFail($request->special_event_id);
    
    $exists = EventPayment::where('student_id', $request->student_id)
                ->where('special_event_id', $request->special_event_id)
                ->exists();
                
    if (!$exists) {
        EventPayment::create([
            'student_id' => $request->student_id,
            'special_event_id' => $request->special_event_id,
            'amount' => $event->amount,
            'payment_date' => $request->payment_date
        ]);
        return redirect()->back()->with('message', 'Pembayaran iuran khusus berhasil dicatat!');
    }
    
    return redirect()->back()->with('message', 'Siswa tersebut sudah melunasi iuran ini.');
});

Route::post('/meetings', function (Request $request) {
    $request->validate([
        'name' => 'required|string',
        'date' => 'required|date',
        'time' => 'required',
        'location' => 'required|string',
        'amount' => 'required|numeric|min:0'
    ]);
    
    $meeting = Meeting::create($request->all());
    
    \Carbon\Carbon::setLocale('id');
    $hariTanggal = \Carbon\Carbon::parse($meeting->date)->translatedFormat('l, d F Y');
    
    // Sesuaikan waktu (pagi/siang/sore/malam) berdasarkan zona waktu lokal (WIB)
    $hour = now('Asia/Jakarta')->format('H');
    $waktu = 'pagi';
    if ($hour >= 10 && $hour < 15) $waktu = 'siang';
    elseif ($hour >= 15 && $hour < 18) $waktu = 'sore';
    elseif ($hour >= 18) $waktu = 'malam';
    
    $waMessage = "*Assalamualaikum Warahmatullahi Wabarakatuh.*\n\n"
               . "Selamat " . $waktu . ", teman-teman semuanya.\n\n"
               . "Diberitahukan kepada seluruh pengurus OSIS bahwa akan diadakan *" . $meeting->name . "* yang akan dilaksanakan pada:\n\n"
               . "*Hari/Tanggal:* " . $hariTanggal . "\n"
               . "*Waktu:* " . \Carbon\Carbon::parse($meeting->time)->format('H.i') . " WIB – selesai\n"
               . "*Tempat:* " . $meeting->location . "\n\n"
               . "*Note:* Rapat *wajib dihadiri oleh seluruh pengurus OSIS* yang tidak memiliki kepentingan mendesak. Mohon seluruh pengurus dapat hadir tepat waktu dan mengikuti rapat sampai selesai agar kegiatan dapat berjalan dengan lancar.\n\n"
               . "*(PENTING - INFO KAS)*\n"
               . "Sesuai kesepakatan, pada rapat ini terdapat tagihan uang kas sebesar *Rp " . number_format($meeting->amount, 0, ',', '.') . "*. Bagi yang masih memiliki tunggakan kas pada rapat-rapat sebelumnya, mohon untuk dilunaskan terlebih dahulu saat rapat ini berlangsung.\n\n"
               . "Demikian informasi ini disampaikan. Atas perhatian dan kerja samanya, kami ucapkan terima kasih.\n\n"
               . "Wassalamualaikum Warahmatullahi Wabarakatuh.";
               
    return redirect()->back()->with('wa_message', $waMessage);
});

Route::post('/payments', function (Request $request) {
    $request->validate([
        'student_id' => 'required|exists:students,id',
        'payment_date' => 'required|date',
        'pay_count' => 'required|integer|min:1'
    ]);
    
    $student = Student::findOrFail($request->student_id);
    $payCount = $request->pay_count;
    
    // Ambil sejumlah rapat terlama yang belum lunas
    $paidMeetingIds = $student->payments->pluck('meeting_id')->toArray();
    $unpaidMeetings = Meeting::whereNotIn('id', $paidMeetingIds)->orderBy('date', 'asc')->limit($payCount)->get();
    
    $totalPaid = 0;
    foreach ($unpaidMeetings as $meeting) {
        Payment::create([
            'student_id' => $student->id,
            'meeting_id' => $meeting->id,
            'amount' => $meeting->amount,
            'payment_date' => $request->payment_date
        ]);
        $totalPaid++;
    }
    
    if ($totalPaid > 0) {
        return redirect()->back()->with('message', "Berhasil mencatat pelunasan untuk $totalPaid rapat.");
    } else {
        return redirect()->back()->with('message', "Siswa ini sudah lunas semua tagihannya.");
    }
});

Route::post('/students/import', function (Request $request) {
    $request->validate(['csv_file' => 'required|file']);
    $file = $request->file('csv_file');
    $extension = strtolower($file->getClientOriginalExtension());
    
    if (in_array($extension, ['csv', 'txt', 'xls', 'xlsx'])) {
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getRealPath());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();
        
        foreach ($rows as $index => $row) {
            if ($index == 0) continue; // Skip header
            if (!empty($row[0])) {
                Student::firstOrCreate(['name' => $row[0]], ['class' => $row[1] ?? 'Umum']);
            }
        }
    } elseif ($extension === 'docx') {
        $zip = new ZipArchive;
        if ($zip->open($file->getRealPath()) === true) {
            if (($index = $zip->locateName('word/document.xml')) !== false) {
                $xml = $zip->getFromIndex($index);
                $zip->close();
                // Replace paragraph tags with newlines
                $xml = str_replace(['</w:p>', '</w:tr>'], "\n", $xml);
                $text = strip_tags($xml);
                $lines = array_filter(array_map('trim', explode("\n", $text)));
                
                foreach ($lines as $line) {
                    if (strlen($line) > 2) { // Asumsi nama valid lebih dari 2 karakter
                        Student::firstOrCreate(['name' => $line], ['class' => 'Umum']);
                    }
                }
            }
        }
    }
    
    return redirect()->back()->with('message', 'Data siswa berhasil diimport!');
});

Route::post('/students', function (Request $request) {
    $request->validate(['name' => 'required|string']);
    Student::create($request->all());
    return redirect()->back();
});
