<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Admin Kas OSIS</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style>
  [x-cloak] { display: none !important; }
  .material-symbols-outlined { font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24 }
  .hide-scrollbar::-webkit-scrollbar { display: none; }
  .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>
<script id="tailwind-config">
  tailwind.config = {
    darkMode: "class",
    theme: {
      extend: {
        "colors": {
            "primary": "#006d37",
            "secondary": "#006397",
            "tertiary": "#b4271d",
            "background": "#f7f9fb",
            "surface": "#ffffff",
            "on-surface": "#191c1e",
            "on-surface-variant": "#3d4a3e",
            "outline-variant": "#bbcbbb",
            "surface-container-lowest": "#ffffff",
            "surface-container-low": "#f2f4f6",
        },
        "fontFamily": {
            "body-lg": ["Inter"],
            "title-md": ["Inter"],
            "numeric-data": ["Inter"]
        }
      }
    }
  }
</script>
</head>
<body class="bg-background text-on-surface font-body-lg min-h-screen pb-24" x-data="{ showPaymentModal: false, showImportModal: false, showStudentModal: false, showMeetingModal: false, showSpecialEventModal: false, showEventPaymentModal: false }">

<!-- TopAppBar -->
<header class="fixed top-0 w-full z-40 bg-surface/80 backdrop-blur-md shadow-sm flex justify-between items-center px-4 md:px-8 h-16 border-b border-outline-variant/30">
<div class="flex items-center gap-2">
    <div class="w-8 h-8 rounded-lg bg-primary text-white flex items-center justify-center font-bold">O</div>
    <span class="font-bold text-xl tracking-tight text-primary">KasOSIS</span>
</div>
<div class="flex items-center gap-3">
    <button @click="showMeetingModal = true" class="hidden sm:inline-block px-4 py-2 text-sm font-semibold text-secondary bg-secondary/10 hover:bg-secondary/20 rounded-full transition-all">
        + Agenda Rapat
    </button>
    <button @click="showPaymentModal = true" class="px-4 py-2 text-sm font-semibold text-white bg-primary hover:bg-primary/90 shadow-sm rounded-full transition-all">
        Catat Bayar
    </button>
</div>
</header>

<main class="pt-24 px-4 md:px-8 max-w-7xl mx-auto space-y-8 pb-12">
    
    @if(session('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <strong class="font-bold">Sukses!</strong>
            <span class="block sm:inline">{{ session('message') }}</span>
        </div>
    @endif

    <!-- Dashboard Header -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <!-- Total Kas Card -->
        <div class="md:col-span-2 bg-gradient-to-br from-primary to-green-600 rounded-2xl p-6 shadow-lg text-white relative overflow-hidden">
            <div class="absolute top-0 right-0 p-4 opacity-20">
                <span class="material-symbols-outlined text-[80px]">account_balance_wallet</span>
            </div>
            <div class="relative z-10">
                <h2 class="text-sm font-medium opacity-90 uppercase tracking-wider mb-1">Total Kas OSIS Terkumpul</h2>
                <div class="text-4xl sm:text-5xl font-extrabold tracking-tight">Rp {{ number_format($totalKas, 0, ',', '.') }}</div>
            </div>
        </div>
        
        <!-- Total Iuran Khusus Card -->
        <div class="bg-gradient-to-br from-secondary to-blue-600 rounded-2xl p-6 shadow-lg text-white relative overflow-hidden">
            <div class="absolute top-0 right-0 p-4 opacity-20">
                <span class="material-symbols-outlined text-[80px]">volunteer_activism</span>
            </div>
            <div class="relative z-10">
                <h2 class="text-sm font-medium opacity-90 uppercase tracking-wider mb-1">Total Iuran Khusus</h2>
                <div class="text-3xl font-extrabold tracking-tight">Rp {{ number_format($totalIuranKhusus, 0, ',', '.') }}</div>
            </div>
        </div>

        <!-- Quick Info -->
        <div class="bg-surface rounded-2xl p-6 shadow-sm border border-outline-variant/30 flex flex-col justify-center items-center text-center">
            <span class="material-symbols-outlined text-secondary text-4xl mb-2">event_note</span>
            <p class="text-sm text-on-surface-variant font-medium">Tagihan Kas (Rapat)</p>
            <p class="text-3xl font-bold text-on-surface">{{ $meetings->count() }}</p>
            <p class="text-xs text-on-surface-variant mt-1">Target Kas: Rp {{ number_format($totalTarget, 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Actions Row -->
    <div class="flex flex-wrap gap-4">
        <button @click="showPaymentModal = true" class="flex items-center gap-2 bg-surface px-5 py-3 rounded-xl border border-outline-variant/30 shadow-sm hover:shadow transition-all font-semibold">
            <span class="material-symbols-outlined text-primary">add_circle</span> Catat Bayar Kas
        </button>
        <button @click="showEventPaymentModal = true" class="flex items-center gap-2 bg-surface px-5 py-3 rounded-xl border border-outline-variant/30 shadow-sm hover:shadow transition-all font-semibold">
            <span class="material-symbols-outlined text-secondary">monetization_on</span> Catat Iuran Khusus
        </button>
        <button @click="showMeetingModal = true" class="flex items-center gap-2 bg-surface px-5 py-3 rounded-xl border border-outline-variant/30 shadow-sm hover:shadow transition-all font-semibold">
            <span class="material-symbols-outlined text-tertiary">groups</span> + Agenda Rapat (Kas)
        </button>
        <button @click="showSpecialEventModal = true" class="flex items-center gap-2 bg-surface px-5 py-3 rounded-xl border border-outline-variant/30 shadow-sm hover:shadow transition-all font-semibold">
            <span class="material-symbols-outlined text-blue-600">volunteer_activism</span> + Iuran Khusus
        </button>
        <button @click="showImportModal = true" class="flex items-center gap-2 bg-surface px-5 py-3 rounded-xl border border-outline-variant/30 shadow-sm hover:shadow transition-all font-semibold">
            <span class="material-symbols-outlined text-secondary">upload_file</span> Import Data Siswa
        </button>
        <button @click="showStudentModal = true" class="flex items-center gap-2 bg-surface px-5 py-3 rounded-xl border border-outline-variant/30 shadow-sm hover:shadow transition-all font-semibold">
            <span class="material-symbols-outlined text-primary">person_add</span> Tambah Siswa
        </button>
    </div>

    <!-- Student List Table -->
    <section class="bg-surface rounded-2xl border border-outline-variant/30 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-outline-variant/30 flex justify-between items-center bg-surface-container-low/50">
            <h3 class="font-bold text-lg">Laporan Pembayaran Siswa</h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low text-on-surface-variant text-sm border-b border-outline-variant/30">
                        <th class="p-4 font-semibold">Nama Siswa</th>
                        <th class="p-4 font-semibold text-center">Total Bayar</th>
                        <th class="p-4 font-semibold text-center">Status Rapat</th>
                        <th class="p-4 font-semibold text-right">Tunggakan Kas</th>
                        <th class="p-4 font-semibold text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20">
                    @forelse($students as $student)
                        @php
                            $paidAmount = $student->payments->sum('amount');
                            $arrears = max(0, $totalTarget - $paidAmount);
                            $isPaidOff = $arrears == 0;
                            
                            $paidMeetingIds = $student->payments->pluck('meeting_id')->toArray();
                            $unpaidCount = $meetings->whereNotIn('id', $paidMeetingIds)->count();
                        @endphp
                        <tr class="hover:bg-surface-container-low/30 transition-colors">
                            <td class="p-4 font-medium text-on-surface">
                                {{ $student->name }}
                                <div class="text-xs text-on-surface-variant">{{ $student->class ?? '-' }}</div>
                            </td>
                            <td class="p-4 text-center font-numeric-data text-primary font-bold">Rp {{ number_format($paidAmount, 0, ',', '.') }}</td>
                            <td class="p-4 text-center text-sm">
                                @if($unpaidCount == 0)
                                    <span class="text-green-600 font-semibold">Semua Lunas</span>
                                @else
                                    <span class="text-tertiary font-semibold">Kurang {{ $unpaidCount }} Rapat</span>
                                @endif
                            </td>
                            <td class="p-4 text-right font-numeric-data text-tertiary font-semibold">{{ $arrears > 0 ? 'Rp '.number_format($arrears, 0, ',', '.') : '-' }}</td>
                            <td class="p-4 text-center">
                                @if($isPaidOff)
                                    <span class="inline-flex items-center gap-1 bg-green-100 text-green-700 px-2.5 py-0.5 rounded-full text-xs font-bold">
                                        <span class="material-symbols-outlined text-[14px]">check_circle</span> Lunas
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 bg-red-100 text-red-700 px-2.5 py-0.5 rounded-full text-xs font-bold">
                                        <span class="material-symbols-outlined text-[14px]">warning</span> Nunggak
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-on-surface-variant">
                                Belum ada data siswa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- Special Events List Table -->
    @if($specialEvents->count() > 0)
    <section class="bg-surface rounded-2xl border border-outline-variant/30 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-outline-variant/30 flex justify-between items-center bg-blue-50/50">
            <h3 class="font-bold text-lg text-blue-900">Laporan Iuran Khusus (Non-Kas)</h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low text-on-surface-variant text-sm border-b border-outline-variant/30">
                        <th class="p-4 font-semibold">Nama Siswa</th>
                        @foreach($specialEvents as $event)
                            <th class="p-4 font-semibold text-center">{{ $event->name }}<br><span class="text-xs font-normal">Rp {{ number_format($event->amount, 0, ',', '.') }}</span></th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20">
                    @forelse($students as $student)
                        <tr class="hover:bg-surface-container-low/30 transition-colors">
                            <td class="p-4 font-medium text-on-surface">
                                {{ $student->name }}
                                <div class="text-xs text-on-surface-variant">{{ $student->class ?? '-' }}</div>
                            </td>
                            @foreach($specialEvents as $event)
                                @php
                                    $hasPaid = $student->eventPayments->contains('special_event_id', $event->id);
                                @endphp
                                <td class="p-4 text-center">
                                    @if($hasPaid)
                                        <span class="inline-flex items-center gap-1 text-green-600 px-2.5 py-0.5 rounded-full text-xs font-bold">
                                            <span class="material-symbols-outlined text-[16px]">check_circle</span> Lunas
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-on-surface-variant/50 px-2.5 py-0.5 rounded-full text-xs font-bold">
                                            <span class="material-symbols-outlined text-[16px]">horizontal_rule</span> Belum
                                        </span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @empty
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    @endif

</main>

<!-- Modal Catat Pembayaran -->
<div x-cloak x-show="showPaymentModal" class="fixed inset-0 z-50 overflow-y-auto">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div x-show="showPaymentModal" x-transition.opacity class="fixed inset-0 bg-black/40 backdrop-blur-sm" @click="showPaymentModal = false"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div x-show="showPaymentModal" x-transition.scale.origin.bottom class="inline-block align-bottom bg-surface rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full border border-outline-variant/30">
            <div class="px-6 pt-6 pb-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-bold text-xl text-on-surface">Bayar Kas (Sistem Rapat)</h3>
                    <button @click="showPaymentModal = false" class="text-on-surface-variant hover:text-on-surface bg-surface-container-low p-2 rounded-full">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>
                <form action="/payments" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div class="bg-blue-50 text-blue-800 p-3 rounded-lg text-xs font-medium border border-blue-100">
                            Sistem akan otomatis mencatat pembayaran untuk rapat paling lama yang belum dilunasi oleh siswa.
                        </div>
                        <div x-data="{
                            search: '',
                            open: false,
                            selectedId: '',
                            selectedName: '-- Pilih Siswa --',
                            students: [
                                @foreach($students as $student)
                                    @php
                                        $paidMeetingIds = $student->payments->pluck('meeting_id')->toArray();
                                        $unpaidCount = $meetings->whereNotIn('id', $paidMeetingIds)->count();
                                        $label = $student->name . ($unpaidCount == 0 ? ' (Semua Lunas)' : ' (Nunggak ' . $unpaidCount . ' Rapat)');
                                    @endphp
                                    { id: '{{ $student->id }}', name: '{{ addslashes($student->name) }}', label: '{{ addslashes($label) }}', disabled: {{ $unpaidCount == 0 ? 'true' : 'false' }} },
                                @endforeach
                            ],
                            get filteredStudents() {
                                if (this.search === '') return this.students;
                                return this.students.filter(s => s.name.toLowerCase().includes(this.search.toLowerCase()) || s.label.toLowerCase().includes(this.search.toLowerCase()));
                            },
                            select(student) {
                                if(student.disabled) return;
                                this.selectedId = student.id;
                                this.selectedName = student.label;
                                this.open = false;
                                this.search = '';
                            }
                        }" class="relative w-full">
                            <label class="block text-sm font-bold text-on-surface-variant mb-1">Pilih Siswa (Bisa Cari Nama)</label>
                            <input type="hidden" name="student_id" x-model="selectedId" required>
                            
                            <button type="button" @click="open = !open" @click.away="open = false" class="w-full text-left px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-xl focus:ring-2 focus:ring-primary font-body-lg flex justify-between items-center shadow-sm">
                                <span x-text="selectedName" class="truncate text-on-surface"></span>
                                <span class="material-symbols-outlined text-on-surface-variant">search</span>
                            </button>
                            
                            <div x-show="open" x-transition class="absolute z-[60] w-full mt-2 bg-surface border border-outline-variant rounded-xl shadow-xl overflow-hidden">
                                <div class="p-3 bg-surface-container-low border-b border-outline-variant/30">
                                    <input type="text" x-model="search" placeholder="Ketik nama siswa..." class="w-full px-4 py-2 border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary text-sm font-medium" @click.stop autofocus>
                                </div>
                                <ul class="max-h-60 overflow-y-auto divide-y divide-outline-variant/20">
                                    <template x-for="student in filteredStudents" :key="student.id">
                                        <li @click="select(student)" 
                                            :class="{'opacity-50 cursor-not-allowed bg-surface-container-low': student.disabled, 'hover:bg-surface-container-low cursor-pointer': !student.disabled, 'bg-primary/10': selectedId === student.id}"
                                            class="px-4 py-3 text-sm transition-colors"
                                        >
                                            <span x-text="student.label" class="font-medium text-on-surface"></span>
                                        </li>
                                    </template>
                                    <li x-show="filteredStudents.length === 0" class="px-4 py-4 text-sm text-on-surface-variant text-center italic">
                                        Nama siswa tidak ditemukan
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-on-surface-variant mb-1">Jumlah Rapat (Berapa Kali?)</label>
                                <input type="number" name="pay_count" value="1" min="1" required class="w-full px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-xl focus:ring-2 focus:ring-primary font-numeric-data font-bold text-primary">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-on-surface-variant mb-1">Tanggal Bayar</label>
                                <input type="date" name="payment_date" required value="{{ date('Y-m-d') }}" class="w-full px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-xl focus:ring-2 focus:ring-primary font-body-sm">
                            </div>
                        </div>
                    </div>
                    <div class="mt-8">
                        <button type="submit" class="w-full py-3 bg-primary text-white rounded-xl font-bold hover:bg-primary/90 transition-all">Lunasi Pembayaran</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Rapat (Tagihan) -->
<div x-cloak x-show="showMeetingModal" class="fixed inset-0 z-50 overflow-y-auto">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div x-show="showMeetingModal" x-transition.opacity class="fixed inset-0 bg-black/40 backdrop-blur-sm" @click="showMeetingModal = false"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div x-show="showMeetingModal" x-transition.scale.origin.bottom class="inline-block align-bottom bg-surface rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full border border-outline-variant/30">
            <div class="px-6 pt-6 pb-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-bold text-xl text-on-surface">Buat Agenda Rapat Baru</h3>
                    <button @click="showMeetingModal = false" class="text-on-surface-variant hover:text-on-surface bg-surface-container-low p-2 rounded-full">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>
                <form action="/meetings" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div class="bg-yellow-50 border border-yellow-100 text-yellow-800 p-3 rounded-lg text-xs font-medium">
                            Menambah Rapat otomatis menambah tagihan kas OSIS dan otomatis membuat Teks Surat Undangan WA.
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-on-surface-variant mb-1">Nama Rapat</label>
                            <input type="text" name="name" required class="w-full px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-xl focus:ring-2 focus:ring-tertiary" placeholder="Contoh: Rapat Evaluasi Agustus">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-on-surface-variant mb-1">Tanggal Rapat</label>
                                <input type="date" name="date" required class="w-full px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-xl focus:ring-2 focus:ring-tertiary">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-on-surface-variant mb-1">Jam (WIB)</label>
                                <input type="time" name="time" required class="w-full px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-xl focus:ring-2 focus:ring-tertiary">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-on-surface-variant mb-1">Tempat / Lokasi</label>
                            <input type="text" name="location" required class="w-full px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-xl focus:ring-2 focus:ring-tertiary" placeholder="Contoh: Ruang OSIS">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-on-surface-variant mb-1">Kas yang Wajib Dibayar (Rp)</label>
                            <input type="number" name="amount" value="3000" required class="w-full px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-xl focus:ring-2 focus:ring-tertiary font-numeric-data font-bold">
                        </div>
                    </div>
                    <div class="mt-8">
                        <button type="submit" class="w-full py-3 bg-tertiary text-white rounded-xl font-bold hover:bg-tertiary/90 transition-all">Simpan & Buat Undangan WA</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal WA Undangan -->
@if(session('wa_message'))
<div x-data="{ showWAModal: true }" x-cloak x-show="showWAModal" class="fixed inset-0 z-[60] overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4 text-center">
        <div x-show="showWAModal" x-transition.opacity class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="showWAModal = false"></div>
        <div x-show="showWAModal" x-transition.scale class="relative inline-block align-bottom bg-surface rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:align-middle sm:max-w-lg w-full border border-outline-variant/30">
            <div class="px-6 pt-6 pb-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-bold text-xl text-green-700 flex items-center gap-2">
                        <span class="material-symbols-outlined">forum</span> Undangan WhatsApp Siap!
                    </h3>
                    <button @click="showWAModal = false" class="text-on-surface-variant hover:text-on-surface bg-surface-container-low p-2 rounded-full">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>
                <div class="bg-[#e5ddd5] p-4 rounded-xl mb-4 relative">
                    <textarea id="wa-text" readonly class="w-full bg-white text-sm p-4 rounded-lg border-0 focus:ring-0 resize-none h-64 font-body-lg">{{ session('wa_message') }}</textarea>
                </div>
                <button onclick="navigator.clipboard.writeText(document.getElementById('wa-text').value); alert('Teks berhasil disalin!');" class="w-full py-3 bg-green-600 text-white rounded-xl font-bold hover:bg-green-700 transition-all flex justify-center items-center gap-2">
                    <span class="material-symbols-outlined">content_copy</span> Copy Teks ke Clipboard
                </button>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Modal Import CSV -->
<div x-cloak x-show="showImportModal" class="fixed inset-0 z-50 overflow-y-auto">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div x-show="showImportModal" x-transition.opacity class="fixed inset-0 bg-black/40 backdrop-blur-sm" @click="showImportModal = false"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div x-show="showImportModal" x-transition.scale.origin.bottom class="inline-block align-bottom bg-surface rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full border border-outline-variant/30">
            <div class="px-6 pt-6 pb-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-bold text-xl text-on-surface">Import Data Siswa</h3>
                    <button @click="showImportModal = false" class="text-on-surface-variant hover:text-on-surface bg-surface-container-low p-2 rounded-full">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>
                <form action="/students/import" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="space-y-4">
                        <div class="bg-blue-50 border border-blue-100 text-blue-800 p-4 rounded-xl text-sm">
                            <p class="font-bold mb-1">Format File yang Didukung:</p>
                            <p>✅ <strong>Excel (.xlsx, .xls) / CSV:</strong> Kolom 1 = Nama Siswa, Kolom 2 = Kelas</p>
                            <p>✅ <strong>Word (.docx):</strong> Setiap baris/paragraf dianggap 1 nama siswa (Kelas otomatis menjadi Umum).</p>
                        </div>
                        <div>
                            <input type="file" name="csv_file" accept=".csv,.xls,.xlsx,.doc,.docx" required class="w-full px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-xl focus:ring-2 focus:ring-secondary font-body-sm">
                        </div>
                    </div>
                    <div class="mt-8">
                        <button type="submit" class="w-full py-3 bg-secondary text-white rounded-xl font-bold hover:bg-secondary/90 transition-all">Upload & Import</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Siswa Manual -->
<div x-cloak x-show="showStudentModal" class="fixed inset-0 z-50 overflow-y-auto">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div x-show="showStudentModal" x-transition.opacity class="fixed inset-0 bg-black/40 backdrop-blur-sm" @click="showStudentModal = false"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div x-show="showStudentModal" x-transition.scale.origin.bottom class="inline-block align-bottom bg-surface rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full border border-outline-variant/30">
            <div class="px-6 pt-6 pb-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-bold text-xl text-on-surface">Tambah Siswa</h3>
                    <button @click="showStudentModal = false" class="text-on-surface-variant hover:text-on-surface bg-surface-container-low p-2 rounded-full">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>
                <form action="/students" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-on-surface-variant mb-1">Nama Siswa</label>
                            <input type="text" name="name" required class="w-full px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-xl focus:ring-2 focus:ring-primary font-body-lg" placeholder="Contoh: Budi">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-on-surface-variant mb-1">Kelas</label>
                            <input type="text" name="class" class="w-full px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-xl focus:ring-2 focus:ring-primary font-body-sm" placeholder="Contoh: XII IPA 1">
                        </div>
                    </div>
                    <div class="mt-8">
                        <button type="submit" class="w-full py-3 bg-primary text-white rounded-xl font-bold hover:bg-primary/90 transition-all">Simpan Siswa</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Catat Iuran Khusus -->
<div x-cloak x-show="showEventPaymentModal" class="fixed inset-0 z-50 overflow-y-auto">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div x-show="showEventPaymentModal" x-transition.opacity class="fixed inset-0 bg-black/40 backdrop-blur-sm" @click="showEventPaymentModal = false"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div x-show="showEventPaymentModal" x-transition.scale.origin.bottom class="inline-block align-bottom bg-surface rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full border border-outline-variant/30">
            <div class="px-6 pt-6 pb-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-bold text-xl text-on-surface">Catat Bayar Iuran Khusus</h3>
                    <button @click="showEventPaymentModal = false" class="text-on-surface-variant hover:text-on-surface bg-surface-container-low p-2 rounded-full">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>
                <form action="/event-payments" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div class="bg-blue-50 text-blue-800 p-3 rounded-lg text-xs font-medium border border-blue-100">
                            Iuran khusus terpisah dari buku kas OSIS. Pastikan memilih kegiatan yang tepat.
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-on-surface-variant mb-1">Pilih Siswa</label>
                            <select name="student_id" required class="w-full px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-xl focus:ring-2 focus:ring-secondary font-body-lg">
                                <option value="">-- Pilih Siswa --</option>
                                @foreach($students as $student)
                                    <option value="{{ $student->id }}">{{ $student->name }} ({{ $student->class }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-on-surface-variant mb-1">Pilih Iuran Kegiatan</label>
                            <select name="special_event_id" required class="w-full px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-xl focus:ring-2 focus:ring-secondary font-body-lg">
                                <option value="">-- Pilih Iuran --</option>
                                @foreach($specialEvents as $event)
                                    <option value="{{ $event->id }}">{{ $event->name }} - Rp {{ number_format($event->amount, 0, ',', '.') }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-on-surface-variant mb-1">Tanggal Bayar</label>
                            <input type="date" name="payment_date" required value="{{ date('Y-m-d') }}" class="w-full px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-xl focus:ring-2 focus:ring-secondary font-body-sm">
                        </div>
                    </div>
                    <div class="mt-8">
                        <button type="submit" class="w-full py-3 bg-secondary text-white rounded-xl font-bold hover:bg-secondary/90 transition-all">Catat Iuran Khusus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Iuran Khusus (Event) -->
<div x-cloak x-show="showSpecialEventModal" class="fixed inset-0 z-50 overflow-y-auto">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div x-show="showSpecialEventModal" x-transition.opacity class="fixed inset-0 bg-black/40 backdrop-blur-sm" @click="showSpecialEventModal = false"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div x-show="showSpecialEventModal" x-transition.scale.origin.bottom class="inline-block align-bottom bg-surface rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full border border-outline-variant/30">
            <div class="px-6 pt-6 pb-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-bold text-xl text-on-surface">Buat Iuran Khusus Baru</h3>
                    <button @click="showSpecialEventModal = false" class="text-on-surface-variant hover:text-on-surface bg-surface-container-low p-2 rounded-full">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>
                <form action="/special-events" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div class="bg-blue-50 border border-blue-100 text-blue-800 p-3 rounded-lg text-xs font-medium">
                            Iuran khusus digunakan untuk menggalang dana di luar kas (Misal: Iuran 17 Agustus, Beli Kado, dsb). Otomatis generate Undangan WA.
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-on-surface-variant mb-1">Nama Kegiatan / Tujuan Iuran</label>
                            <input type="text" name="name" required class="w-full px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-xl focus:ring-2 focus:ring-blue-600" placeholder="Contoh: Iuran 17 Agustus">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-on-surface-variant mb-1">Keterangan Singkat (Opsional)</label>
                            <input type="text" name="description" class="w-full px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-xl focus:ring-2 focus:ring-blue-600" placeholder="Contoh: Untuk beli perlengkapan lomba">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-on-surface-variant mb-1">Batas Waktu Pembayaran (Opsional)</label>
                            <input type="date" name="deadline_date" class="w-full px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-xl focus:ring-2 focus:ring-blue-600">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-on-surface-variant mb-1">Nominal Iuran per Siswa (Rp)</label>
                            <input type="number" name="amount" required class="w-full px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-xl focus:ring-2 focus:ring-blue-600 font-numeric-data font-bold">
                        </div>
                    </div>
                    <div class="mt-8">
                        <button type="submit" class="w-full py-3 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition-all">Simpan & Buat Teks WA</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>
