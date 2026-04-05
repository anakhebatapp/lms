@extends('layouts.app')
@section('title', 'Simulasi Keuangan Berkelanjutan')

@push('styles')
<style>
/* Base Styles */
body { background-color: #f8fafc; }
.sim-tabs { display: flex; gap: 8px; background: #e2e8f0; padding: 6px; border-radius: 16px; margin-bottom: 24px; box-shadow: inset 0 2px 4px rgba(0,0,0,0.05); }
.sim-tab { flex: 1; padding: 14px 10px; border-radius: 12px; border: none; cursor: pointer; font-weight: 700; font-size: 14px; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); background: transparent; color: #64748b; display: flex; align-items: center; justify-content: center; gap: 8px; }
.sim-tab.active { background: white; color: #0f172a; box-shadow: 0 4px 12px rgba(0,0,0,0.1); transform: translateY(-2px); }
.sim-tab:hover:not(.active) { background: #cbd5e1; color: #334155; }
.sim-panel { display: none; animation: fadeIn 0.4s ease-out; }
.sim-panel.active { display: block; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

/* Forms */
.form-group { margin-bottom: 20px; }
.form-label { font-weight: 600; font-size: 13px; color: #475569; margin-bottom: 8px; display: block; }
.form-input { width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 12px; font-size: 15px; font-weight: 600; color: #1e293b; transition: 0.2s; background: white; }
.form-input:focus { border-color: #3b82f6; outline: none; box-shadow: 0 0 0 4px rgba(59,130,246,0.15); }
.form-input::placeholder { color: #94a3b8; font-weight: 400; }

/* Sliders */
.slider-container { background: #f1f5f9; padding: 16px; border-radius: 16px; margin-bottom: 12px; border: 1px solid #e2e8f0; transition: border-color 0.2s; }
.slider-container:focus-within { border-color: #3b82f6; }
.slider-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
.slider-title { font-weight: 700; color: #334155; display: flex; align-items: center; gap: 6px; }
.slider-value { font-weight: 800; color: #0f172a; background: white; padding: 4px 12px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
.range-slider { width: 100%; height: 8px; background: #cbd5e1; border-radius: 8px; outline: none; -webkit-appearance: none; }
.range-slider::-webkit-slider-thumb { -webkit-appearance: none; appearance: none; width: 20px; height: 20px; border-radius: 50%; background: #3b82f6; cursor: pointer; box-shadow: 0 2px 6px rgba(59,130,246,0.4); border: 2px solid white; }

/* Radio Cards (Scenarios) */
.scenario-card { background: white; border: 2px solid #e2e8f0; border-radius: 16px; padding: 20px; margin-bottom: 16px; transition: 0.3s; }
.scenario-card:hover { border-color: #cbd5e1; shadow: 0 4px 12px rgba(0,0,0,0.05); }
.scenario-title { font-weight: 800; color: #1e293b; margin-bottom: 16px; font-size: 15px; line-height: 1.5; }
.radio-opt { display: block; margin-bottom: 10px; }
.radio-opt input { display: none; }
.radio-opt label { display: flex; align-items: center; padding: 14px 16px; border: 2px solid #e2e8f0; border-radius: 12px; cursor: pointer; font-size: 14px; font-weight: 600; color: #475569; transition: all 0.2s; background: #f8fafc; }
.radio-opt label:hover { background: #f1f5f9; border-color: #cbd5e1; }
.radio-opt input:checked + label { border-color: #22c55e; background: #f0fdf4; color: #166534; box-shadow: 0 4px 10px rgba(34,197,94,0.1); transform: translateX(4px); }
.radio-opt input:checked + label::before { content: '✓'; display: inline-flex; align-items: center; justify-content: center; width: 20px; height: 20px; background: #22c55e; color: white; border-radius: 50%; font-size: 12px; margin-right: 12px; }

/* Buttons & Results */
.btn-primary { width: 100%; padding: 16px; border: none; border-radius: 14px; font-weight: 800; font-size: 16px; cursor: pointer; transition: all 0.3s; color: white; background: linear-gradient(135deg, #2563eb, #1d4ed8); text-transform: uppercase; letter-spacing: 0.5px; box-shadow: 0 4px 15px rgba(37,99,235,0.3); }
.btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(37,99,235,0.4); }
.btn-success { background: linear-gradient(135deg, #059669, #047857); box-shadow: 0 4px 15px rgba(5,150,105,0.3); }
.btn-success:hover { box-shadow: 0 8px 25px rgba(5,150,105,0.4); }

.dashboard-card { border-radius: 24px; padding: 32px; border: 1px solid rgba(255,255,255,0.4); box-shadow: 0 20px 40px rgba(0,0,0,0.08); backdrop-filter: blur(20px); text-align: center; color: white; position: relative; overflow: hidden; }
.dash-sfl { background: linear-gradient(135deg, #1e3a8a, #3b82f6); }
.dash-carbon { background: linear-gradient(135deg, #064e3b, #10b981); }

.score-circle { width: 140px; height: 140px; background: rgba(255,255,255,0.1); border: 8px solid rgba(255,255,255,0.3); border-radius: 50%; display: flex; flex-direction: column; align-items: center; justify-content: center; margin: 0 auto 20px; box-shadow: inset 0 4px 10px rgba(0,0,0,0.1); }
.score-value { font-size: 48px; font-weight: 900; line-height: 1; letter-spacing: -1px; }

/* Step Navigation */
.step-container { display: none; animation: fadeIn 0.3s ease; }
.step-container.active { display: block; }
.step-indicator { display: flex; gap: 6px; margin-bottom: 24px; }
.step-dot { flex: 1; height: 6px; background: #e2e8f0; border-radius: 6px; transition: 0.3s; }
.step-dot.active { background: #3b82f6; }
.step-dot.completed { background: #22c55e; }

/* Error/Warning box */
.alert-box { padding: 12px 16px; border-radius: 12px; font-size: 14px; font-weight: 600; margin-bottom: 20px; display: none; align-items: center; gap: 8px; }
.alert-warning { background: #fffbeb; color: #b45309; border: 1px solid #fcd34d; }
.alert-error { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="mb-8 text-center">
        <h2 class="text-3xl font-extrabold text-slate-800 tracking-tight">🔬 Lab Simulasi Cerdas</h2>
        <p class="text-slate-500 mt-2 font-medium bg-white inline-block px-4 py-1 rounded-full border border-slate-200 shadow-sm">Uji Literasi & Gaya Hidup Berkelanjutanmu</p>
    </div>

    <!-- TABS -->
    <div class="sim-tabs shadow-sm">
        <button class="sim-tab active" onclick="switchTab('sfl')">
            <span class="material-symbols-outlined text-lg">account_balance_wallet</span> 
            <span class="hidden sm:inline">Anggaran Berkelanjutan</span><span class="sm:hidden">SFL</span>
        </button>
        <button class="sim-tab" onclick="switchTab('carbon')">
            <span class="material-symbols-outlined text-lg">eco</span> 
            <span class="hidden sm:inline">Kalkulator Jejak Karbon</span><span class="sm:hidden">Karbon</span>
        </button>
    </div>

    <!-- ========================================== -->
    <!-- TAB 1: SFL (Sustainable Financial Literacy)-->
    <!-- ========================================== -->
    <div id="panel-sfl" class="sim-panel active">
        <div class="bg-white rounded-3xl shadow-xl border border-slate-100 p-6 md:p-10">
            
            <div class="step-indicator" id="sfl-steps">
                <div class="step-dot active" id="dot-sfl-1"></div>
                <div class="step-dot" id="dot-sfl-2"></div>
                <div class="step-dot" id="dot-sfl-3"></div>
            </div>

            <!-- STEP 1: PROFIL KEUANGAN -->
            <div id="sfl-step-1" class="step-container active">
                <div class="mb-8">
                    <h3 class="text-2xl font-black text-slate-800 flex items-center gap-2"><span class="bg-blue-100 text-blue-600 w-8 h-8 rounded-lg flex items-center justify-center text-sm font-bold">1</span> Profil Keuangan</h3>
                    <p class="text-slate-500 mt-1 font-medium">Masukkan data pemasukan dan pengeluaran wajib bulanan Anda.</p>
                </div>
                
                <div class="grid md:grid-cols-2 gap-6 mb-6">
                    <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200">
                        <h4 class="font-bold text-slate-700 mb-4 flex items-center gap-2"><span class="material-symbols-outlined text-green-500">payments</span> Pemasukan</h4>
                        <div class="form-group"><label class="form-label">Gaji / Uang Saku Bulanan</label><input type="text" id="fp_income" class="form-input" placeholder="Rp 0" onkeyup="formatRupiah(this); calcFPBalance();"></div>
                    </div>
                    <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200">
                        <h4 class="font-bold text-slate-700 mb-4 flex items-center gap-2"><span class="material-symbols-outlined text-red-400">receipt_long</span> Pengeluaran Wajib (Fixed)</h4>
                        <div class="form-group mb-3"><label class="form-label">Kos / Tempat Tinggal</label><input type="text" id="fp_rent" class="form-input" placeholder="Rp 0" onkeyup="formatRupiah(this); calcFPBalance();"></div>
                        <div class="form-group mb-3"><label class="form-label">Makan & Minum Harian</label><input type="text" id="fp_food" class="form-input" placeholder="Rp 0" onkeyup="formatRupiah(this); calcFPBalance();"></div>
                        <div class="form-group mb-3"><label class="form-label">Transportasi Rutin</label><input type="text" id="fp_trans" class="form-input" placeholder="Rp 0" onkeyup="formatRupiah(this); calcFPBalance();"></div>
                        <div class="form-group mb-0"><label class="form-label">Internet / Komunikasi</label><input type="text" id="fp_comm" class="form-input" placeholder="Rp 0" onkeyup="formatRupiah(this); calcFPBalance();"></div>
                    </div>
                </div>

                <div class="bg-blue-50 border-2 border-blue-200 rounded-2xl p-6 mb-8 text-center">
                    <p class="text-blue-800 font-bold mb-1">Sisa Dana Tersedia (Available Balance)</p>
                    <p class="text-4xl font-black text-blue-600" id="fp_balanceDisplay">Rp 0</p>
                    <p class="text-xs text-blue-500 mt-2 font-medium">Dana ini akan dialokasikan pada tahap selanjutnya.</p>
                </div>

                <div class="alert-box alert-error" id="sfl-err-1"><span class="material-symbols-outlined">error</span> <span id="sfl-err-msg-1"></span></div>
                <button class="btn-primary" onclick="nextSflStep(2)">Lanjut ke Alokasi Anggaran <span class="material-symbols-outlined align-middle ml-1">arrow_forward</span></button>
            </div>

            <!-- STEP 2: ALOKASI ANGGARAN -->
            <div id="sfl-step-2" class="step-container">
                <div class="mb-8">
                    <button onclick="prevSflStep(1)" class="text-slate-400 hover:text-blue-600 mb-4 font-bold text-sm flex items-center gap-1 transition-colors"><span class="material-symbols-outlined text-sm">arrow_back</span> Kembali</button>
                    <h3 class="text-2xl font-black text-slate-800 flex items-center gap-2"><span class="bg-blue-100 text-blue-600 w-8 h-8 rounded-lg flex items-center justify-center text-sm font-bold">2</span> Alokasi Sisa Dana</h3>
                    <p class="text-slate-500 mt-1 font-medium">Sebar sisa dana <strong id="fb_total_balance_text" class="text-blue-600">Rp 0</strong> ke berbagai kategori kebutuhan fleksibel.</p>
                </div>

                <div class="bg-slate-800 text-white rounded-2xl p-4 mb-6 sticky top-4 z-10 shadow-lg flex justify-between items-center">
                    <span class="font-bold break-words w-1/3 text-sm text-slate-300">Sisa yang belum dialokasi:</span>
                    <span class="text-2xl font-black text-emerald-400 tracking-tight" id="fb_unallocated">Rp 0</span>
                </div>

                <div class="space-y-2 mb-8" id="fb-sliders">
                    <!-- Sliders injected via JS based on Remaining Balance -->
                </div>

                <div class="alert-box alert-warning" id="sfl-err-2"><span class="material-symbols-outlined">warning</span> <span id="sfl-err-msg-2"></span></div>
                <button class="btn-primary" onclick="nextSflStep(3)">Lanjut ke Skenario <span class="material-symbols-outlined align-middle ml-1">arrow_forward</span></button>
            </div>

            <!-- STEP 3: SKENARIO (Sustainable Decision) -->
            <div id="sfl-step-3" class="step-container">
                <div class="mb-6 flex justify-between items-end">
                    <div>
                        <button onclick="prevSflStep(2)" class="text-slate-400 hover:text-blue-600 mb-4 font-bold text-sm flex items-center gap-1 transition-colors"><span class="material-symbols-outlined text-sm">arrow_back</span> Kembali</button>
                        <h3 class="text-2xl font-black text-slate-800 flex items-center gap-2"><span class="bg-blue-100 text-blue-600 w-8 h-8 rounded-lg flex items-center justify-center text-sm font-bold">3</span> Skenario Keputusan</h3>
                        <p class="text-slate-500 mt-1 font-medium">Pilih tindakan yang paling merepresentasikan dirimu.</p>
                    </div>
                </div>

                <div id="sfl-scenarios-container" class="space-y-4 mb-8">
                    <!-- SCENARIOS INJECTED HERE -->
                </div>

                <div class="alert-box alert-error" id="sfl-err-3"><span class="material-symbols-outlined">error</span> Anda harus menjawab semua pertanyaan.</div>
                <button class="btn-primary btn-success" onclick="calculateSFL()">🎯 Selesaikan Simulasi & Hitung Skor</button>
            </div>

            <!-- RESULTS -->
            <div id="sfl-result" class="step-container">
                <div class="dashboard-card dash-sfl relative">
                    <div class="absolute inset-0 opacity-20" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
                    <div class="relative z-10">
                        <span class="bg-white/20 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest mb-6 inline-block">Sustainable Financial Literacy</span>
                        
                        <div class="score-circle">
                            <span class="score-value" id="sfl-final-score">0</span>
                            <span class="text-sm font-bold opacity-80 mt-1">/ 100</span>
                        </div>
                        
                        <h3 class="text-3xl font-black mb-2" id="sfl-category">Kategori</h3>
                        <p class="text-white/80 font-medium px-4 mb-8 text-sm" id="sfl-interpretation">Interpretasi skor</p>

                        <div class="grid grid-cols-3 gap-3">
                            <div class="bg-black/20 rounded-xl p-4 backdrop-blur-sm border border-white/10">
                                <span class="material-symbols-outlined text-white/60 mb-1">pie_chart</span>
                                <p class="text-[10px] uppercase font-bold text-white/70 mb-1">Fin. Planning</p>
                                <p class="text-2xl font-bold" id="sfl-fp-score">0</p>
                            </div>
                            <div class="bg-black/20 rounded-xl p-4 backdrop-blur-sm border border-white/10">
                                <span class="material-symbols-outlined text-white/60 mb-1">tune</span>
                                <p class="text-[10px] uppercase font-bold text-white/70 mb-1">Fin. Behavior</p>
                                <p class="text-2xl font-bold" id="sfl-fb-score">0</p>
                            </div>
                            <div class="bg-black/20 rounded-xl p-4 backdrop-blur-sm border border-white/10">
                                <span class="material-symbols-outlined text-white/60 mb-1">psychology</span>
                                <p class="text-[10px] uppercase font-bold text-white/70 mb-1">Sust. Decision</p>
                                <p class="text-2xl font-bold" id="sfl-sd-score">0</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 bg-white border-2 border-slate-100 rounded-2xl p-6 shadow-sm">
                    <h4 class="font-black text-slate-800 flex items-center gap-2 mb-4"><span class="material-symbols-outlined text-amber-500">lightbulb</span> Rekomendasi Pintar</h4>
                    <ul class="space-y-3" id="sfl-recommendations">
                        <!-- Injected via JS -->
                    </ul>
                </div>

                <button class="w-full mt-6 py-3 font-bold text-slate-500 hover:text-slate-800 transition-colors" onclick="resetSFL()">🔄 Ulangi Simulasi</button>
            </div>
        </div>
    </div>


    <!-- ========================================== -->
    <!-- TAB 2: KALKULATOR JEJAK KARBON             -->
    <!-- ========================================== -->
    <div id="panel-carbon" class="sim-panel">
        <div class="bg-white rounded-3xl shadow-xl border border-slate-100 p-6 md:p-10">
            
            <div id="carbo-quiz-container">
                <div class="mb-8 text-center">
                    <div class="inline-flex w-16 h-16 bg-emerald-100 rounded-2xl items-center justify-center mb-4 text-emerald-600">
                        <span class="material-symbols-outlined text-4xl">co2</span>
                    </div>
                    <h3 class="text-2xl font-black text-slate-800">Kalkulator Jejak Karbon</h3>
                    <p class="text-slate-500 mt-2 font-medium max-w-lg mx-auto">Jawab 20 pertanyaan tentang gaya hidup harianmu secara jujur untuk mengetahui estimasi emisi karbon yang kamu hasilkan.</p>
                </div>

                <div id="carbon-questions-list" class="space-y-5">
                    <!-- INJECTED VIA JS -->
                </div>

                <div class="alert-box alert-error mt-6" id="carbon-err"><span class="material-symbols-outlined">error</span> Anda harus menjawab semua pertanyaan.</div>
                <button class="btn-primary btn-success mt-8" onclick="calculateCarbon()">🌿 Hitung Jejak Karbon</button>
            </div>

            <!-- RESULTS -->
            <div id="carbon-result" style="display:none;">
                <div class="dashboard-card dash-carbon relative">
                    <div class="absolute inset-0 opacity-10" style="background-image: repeating-linear-gradient(45deg, transparent, transparent 10px, #fff 10px, #fff 20px);"></div>
                    <div class="relative z-10">
                        <span class="bg-white/20 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest mb-6 inline-block">Carbon Score Analysis</span>
                        
                        <div class="score-circle" style="border-color: rgba(255,255,255,0.5);">
                            <span class="score-value" id="cb-final-score">0</span>
                        </div>
                        
                        <h3 class="text-3xl font-black mb-2" id="cb-category">Kategori</h3>
                        <p class="text-white/90 font-medium px-4 mb-2 text-sm" id="cb-interpretation">Interpretasi</p>
                    </div>
                </div>

                <div class="mt-8 bg-slate-50 border border-slate-200 rounded-2xl p-6">
                    <h4 class="font-black text-slate-800 mb-4 border-b pb-3">Rincian Dimensi</h4>
                    <div class="space-y-4" id="cb-dimension-bars">
                        <!-- Progress bars injected via JS -->
                    </div>
                </div>

                <div class="mt-6 bg-emerald-50 border-l-4 border-emerald-500 rounded-r-2xl p-5">
                    <h4 class="font-bold text-emerald-800 flex items-center gap-2 mb-3"><span class="material-symbols-outlined">nature_people</span> Rekomendasi Aksi</h4>
                    <ul class="space-y-2 text-emerald-700 text-sm font-medium" id="cb-recommendations">
                        <!-- Injected -->
                    </ul>
                </div>

                <button class="w-full mt-6 py-3 font-bold text-slate-500 hover:text-slate-800 transition-colors" onclick="resetCarbon()">🔄 Ulangi Kalkulator</button>
            </div>

        </div>
    </div>
</div>

<script>
/* =======================================
   TAB LOGIC
   ======================================= */
function switchTab(tabId) {
    document.querySelectorAll('.sim-tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.sim-panel').forEach(p => p.classList.remove('active'));
    
    event.currentTarget.classList.add('active');
    document.getElementById('panel-' + tabId).classList.add('active');
}

/* =======================================
   UTILITY
   ======================================= */
function formatRupiah(obj) {
    let val = obj.value.replace(/[^,\d]/g, '').toString();
    let split = val.split(',');
    let sisa = split[0].length % 3;
    let rupiah = split[0].substr(0, sisa);
    let ribuan = split[0].substr(sisa).match(/\d{3}/gi);
    
    if (ribuan) {
        let separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
    }
    
    rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
    obj.value = rupiah ? 'Rp ' + rupiah : '';
}

function parseRupiah(val) {
    if(!val) return 0;
    return parseInt(val.replace(/Rp|\./g, '').trim()) || 0;
}

function formatC(num) {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(num);
}

/* =======================================
   SFL VARIABLES & DATA
   ======================================= */
let fp_income_val = 0;
let fp_total_expense = 0;
let fp_balance = 0;

let fbSliders = [
    { id: 'fb_save', name: 'Tabungan Pribadi', color: 'blue' },
    { id: 'fb_inv', name: 'Investasi (Reksadana/Saham)', color: 'emerald' },
    { id: 'fb_fun', name: 'Hiburan (Nongkrong/Streaming)', color: 'amber' },
    { id: 'fb_shop', name: 'Belanja Online / E-commerce', color: 'purple' },
    { id: 'fb_eco', name: 'Produk Berkelanjutan (Ramah Lingkungan)', color: 'teal' }
];

const sflScenarios = [
    { q: "Anda ingin membeli pakaian baru.", o: [{s:1, t:"Membeli fast fashion murah"}, {s:3, t:"Membeli produk lokal"}, {s:5, t:"Membeli produk ramah lingkungan (eco-friendly)"}] },
    { q: "Anda memiliki sisa uang Rp300.000.", o: [{s:1, t:"Menghabiskan untuk hiburan sepenuhnya"}, {s:3, t:"Menabung sebagian, hiburan sebagian"}, {s:5, t:"Menginvestasikan sebagian besar"}] },
    { q: "Ada promo besar (flash sale) di marketplace.", o: [{s:1, t:"Membeli banyak barang aji mumpung diskon"}, {s:3, t:"Membeli hanya barang yang sedang dibutuhkan"}, {s:5, t:"Tidak membeli karena memang tidak perlu"}] },
    { q: "Anda butuh membeli alat elektronik (misal: setrika/kipas).", o: [{s:1, t:"Produk paling murah (boros listrik)"}, {s:3, t:"Produk standar menengah"}, {s:5, t:"Produk bersertifikat hemat energi"}] },
    { q: "Anda mendapatkan dana tambahan (THR/Bonus).", o: [{s:1, t:"Membeli barang konsumtif baru"}, {s:3, t:"Menabung semuanya"}, {s:5, t:"Menginvestasikan ke instrumen produktif"}] },
    { q: "Teman mengajak nongkrong di kafe mahal padahal akhir bulan.", o: [{s:1, t:"Ikut saja tanpa mikir anggaran (pakai paylater)"}, {s:3, t:"Ikut tapi membatasi pesanan dengan ketat"}, {s:5, t:"Menolak jujur & menawarkan opsi lebih murah"}] },
    { q: "Anda tergoda ingin mengganti smartphone lama.", o: [{s:1, t:"Mengganti walaupun yang lama masih berfungsi normal"}, {s:3, t:"Menunda pembelian sampai akhir tahun"}, {s:5, t:"Menggunakan terus sampai benar-benar rusak (repair)"}] },
    { q: "Dalam memilih instrumen investasi uang pibadi:", o: [{s:1, t:"Tidak peduli asal keuntungannya paling tinggi"}, {s:3, t:"Fokus pada diversifikasi risiko konvensional"}, {s:5, t:"Mengutamakan perusahaan berprinsip ESG / Berkelanjutan"}] },
    { q: "Saat berbelanja bahan makanan bulanan:", o: [{s:1, t:"Memilih produk impor karena gengsi"}, {s:3, t:"Memilih produk lokal standar"}, {s:5, t:"Memilih produk lokal organik tanpa kemasan plastik"}] },
    { q: "Anda mendapat keuntungan besar dari investasi/tabungan.", o: [{s:1, t:"Mencairkan semua dan dihabiskan untuk liburan mewah"}, {s:3, t:"Menikmati sebagian, sisa dibiarkan"}, {s:5, t:"Menginvestasikan kembali (compounding) untuk masa depan"}] }
];

/* =======================================
   SFL LOGIC
   ======================================= */
function initSFL() {
    // Generate FB Sliders
    let sliderHtml = '';
    fbSliders.forEach(sl => {
        sliderHtml += `
        <div class="slider-container">
            <div class="slider-header">
                <span class="slider-title capitalize"><span class="w-3 h-3 rounded-full bg-${sl.color}-500 inline-block mr-1"></span> ${sl.name}</span>
                <span class="slider-value text-${sl.color}-600" id="${sl.id}_val">Rp 0</span>
            </div>
            <input type="range" id="${sl.id}" class="range-slider" min="0" max="100" value="0" step="10000" oninput="handleFBSlider(this)">
        </div>`;
    });
    document.getElementById('fb-sliders').innerHTML = sliderHtml;

    // Generate Scenarios
    let scHtml = '';
    sflScenarios.forEach((sc, i) => {
        scHtml += `<div class="scenario-card">
            <h4 class="scenario-title">${i+1}. ${sc.q}</h4>`;
        sc.o.forEach((opt, j) => {
            scHtml += `<div class="radio-opt">
                <input type="radio" name="sf_sc_${i}" id="sc_${i}_${j}" value="${opt.s}">
                <label for="sc_${i}_${j}">${opt.t}</label>
            </div>`;
        });
        scHtml += `</div>`;
    });
    document.getElementById('sfl-scenarios-container').innerHTML = scHtml;
}

function calcFPBalance() {
    fp_income_val = parseRupiah(document.getElementById('fp_income').value);
    let r = parseRupiah(document.getElementById('fp_rent').value);
    let f = parseRupiah(document.getElementById('fp_food').value);
    let t = parseRupiah(document.getElementById('fp_trans').value);
    let c = parseRupiah(document.getElementById('fp_comm').value);
    
    fp_total_expense = r + f + t + c;
    fp_balance = fp_income_val - fp_total_expense;
    
    let balDisp = document.getElementById('fp_balanceDisplay');
    balDisp.textContent = formatC(fp_balance);
    if(fp_balance < 0) { balDisp.classList.replace('text-blue-600', 'text-red-600'); }
    else { balDisp.classList.replace('text-red-600', 'text-blue-600'); }
}

function nextSflStep(target) {
    if(target === 2) {
        if(fp_income_val <= 0) { showErr('sfl', 1, 'Pemasukan tidak boleh kosong atau nol.'); return; }
        if(fp_balance < 0) { showErr('sfl', 1, 'Pengeluaran wajib melebihi Pemasukan! Perbaiki profil Anda.'); return; }
        if(fp_balance === 0) { showErr('sfl', 1, 'Tidak ada sisa dana untuk dialokasikan. Pastikan pendapatan lebih besar dari pengeluaran.'); return; }
        
        hideErr('sfl', 1);
        
        // Update slider max to balance
        document.getElementById('fb_total_balance_text').textContent = formatC(fp_balance);
        fbSliders.forEach(sl => {
            let el = document.getElementById(sl.id);
            el.max = fp_balance;
            el.value = 0; // reset
            document.getElementById(sl.id+'_val').textContent = 'Rp 0';
        });
        calcUnallocated();
    }
    
    if(target === 3) {
        let unalloc = calcUnallocated();
        if(unalloc < 0) { showErr('sfl', 2, 'Alokasi melebihi sisa dana yang tersedia!'); return; }
        if(unalloc > 0) { showErr('sfl', 2, 'Harap alokasikan seluruh sisa dana (Tidak Terpakai harus Rp 0).'); return; }
        hideErr('sfl', 2);
    }

    document.querySelectorAll('.step-container').forEach(e => e.classList.remove('active'));
    document.getElementById('sfl-step-'+target).classList.add('active');
    
    document.querySelectorAll('.step-dot').forEach((e, i) => {
        if(i < target-1) { e.className = 'step-dot completed'; }
        else if(i === target-1) { e.className = 'step-dot active'; }
        else { e.className = 'step-dot'; }
    });
}

function prevSflStep(target) {
    document.querySelectorAll('.step-container').forEach(e => e.classList.remove('active'));
    document.getElementById('sfl-step-'+target).classList.add('active');
    document.querySelectorAll('.step-dot').forEach((e, i) => {
        if(i < target-1) { e.className = 'step-dot completed'; }
        else if(i === target-1) { e.className = 'step-dot active'; }
        else { e.className = 'step-dot'; }
    });
}

function handleFBSlider(el) {
    let val = parseInt(el.value);
    // Prevent exceeding max by checking others
    let otherSum = 0;
    fbSliders.forEach(sl => { if(sl.id !== el.id) otherSum += parseInt(document.getElementById(sl.id).value); });
    
    if(otherSum + val > fp_balance) {
        val = fp_balance - otherSum;
        el.value = val;
    }
    
    document.getElementById(el.id+'_val').textContent = formatC(val);
    calcUnallocated();
}

function calcUnallocated() {
    let used = 0;
    fbSliders.forEach(sl => { used += parseInt(document.getElementById(sl.id).value); });
    let unalloc = fp_balance - used;
    
    let el = document.getElementById('fb_unallocated');
    el.textContent = formatC(unalloc);
    if(unalloc < 0) { el.classList.replace('text-emerald-400', 'text-red-400'); el.classList.replace('text-slate-300', 'text-red-400');}
    else if(unalloc === 0) { el.classList.replace('text-red-400', 'text-emerald-400'); el.classList.replace('text-slate-300', 'text-emerald-400'); }
    else { el.classList.replace('text-red-400', 'text-slate-300'); el.classList.replace('text-emerald-400', 'text-slate-300'); }
    return unalloc;
}

function calculateSFL() {
    // Validate Scenarios
    let sdScores = [];
    for(let i=0; i<10; i++) {
        let sel = document.querySelector(`input[name="sf_sc_${i}"]:checked`);
        if(!sel) { showErr('sfl', 3, 'Harap jawab semua skenario sebelum menghitung skor.'); return; }
        sdScores.push(parseInt(sel.value));
    }
    hideErr('sfl', 3);

    // --- 1. FINANCIAL PLANNING (FP) - 40% ---
    let totalSaveInvestFP = parseInt(document.getElementById('fb_save').value) + parseInt(document.getElementById('fb_inv').value);
    let saveRatioFP = (totalSaveInvestFP / fp_income_val) * 100;
    
    let fpRaw = 1;
    if(saveRatioFP >= 30) fpRaw = 5;
    else if(saveRatioFP >= 20) fpRaw = 4;
    else if(saveRatioFP >= 10) fpRaw = 3;
    else if(saveRatioFP >= 5)  fpRaw = 2;
    
    let fpScore = (fpRaw / 5) * 100; // Normalized 0-100

    // --- 2. FINANCIAL BEHAVIOR (FB) - 30% ---
    // Evaluates allocation quality (High Save/Invest/Eco vs Low Fun/Shop)
    let fb_save = parseInt(document.getElementById('fb_save').value);
    let fb_inv = parseInt(document.getElementById('fb_inv').value);
    let fb_eco = parseInt(document.getElementById('fb_eco').value);
    let fb_fun = parseInt(document.getElementById('fb_fun').value);
    let fb_shop = parseInt(document.getElementById('fb_shop').value);
    
    let goodAlloc = fb_save + fb_inv + fb_eco;
    let badAlloc = fb_fun + fb_shop;
    let goodRatio = (goodAlloc / fp_balance) * 100;
    
    let fbRaw = 1;
    if(goodRatio >= 70) fbRaw = 5;
    else if(goodRatio >= 50) fbRaw = 4;
    else if(goodRatio >= 30) fbRaw = 3;
    else if(goodRatio >= 10) fbRaw = 2;

    let fbScore = (fbRaw / 5) * 100; // Normalized 0-100

    // --- 3. SUSTAINABLE DECISION (SD) - 30% ---
    let sdSum = sdScores.reduce((a, b) => a + b, 0); // max 50
    let sdScore = (sdSum / 50) * 100; // Normalized 0-100

    // --- FINAL CALCULATION ---
    let finalSFL = Math.round((0.40 * fpScore) + (0.30 * fbScore) + (0.30 * sdScore));

    // Interpretation
    let cat = '', interp = '';
    if(finalSFL <= 59) { cat = 'Rendah'; interp = 'Pengelolaan keuangan belum baik, dan konsumsi masih kurang mempertimbangkan aspek keberlanjutan.'; }
    else if(finalSFL <= 79) { cat = 'Sedang'; interp = 'Pengelolaan keuangan sudah cukup baik, dan Anda mulai mempertimbangkan keberlanjutan.'; }
    else { cat = 'Tinggi'; interp = 'Luar biasa! Pengelolaan anggaran efektif, keputusan finansial mempertimbangkan dampak lingkungan & sosial.'; }

    // Recommendations gen
    let recs = [];
    if(fpScore < 80) recs.push('<li class="flex gap-2 text-sm"><span class="material-symbols-outlined text-green-500 text-lg">trending_up</span> Tingkatkan porsi tabungan/investasi (idealnya >20% dari total pendapatan).</li>');
    if(goodRatio < 50) recs.push('<li class="flex gap-2 text-sm"><span class="material-symbols-outlined text-amber-500 text-lg">cut</span> Tekan pengeluaran tersier (Hiburan & Belanja Online) pada alokasi sisa dana.</li>');
    if(sdScore < 70) recs.push('<li class="flex gap-2 text-sm"><span class="material-symbols-outlined text-teal-500 text-lg">eco</span> Terapkan prinsip konsumsi berkelanjutan (pilih produk ramah lingkungan & hemat energi).</li>');
    if(recs.length === 0) recs.push('<li class="flex gap-2 text-sm"><span class="material-symbols-outlined text-blue-500 text-lg">verified</span> Pertahankan gaya hidup finansial Anda yang sudah sangat ideal dan berkelanjutan!</li>');

    // UI Update
    document.getElementById('sfl-final-score').textContent = finalSFL;
    document.getElementById('sfl-category').textContent = cat;
    document.getElementById('sfl-interpretation').textContent = interp;
    document.getElementById('sfl-fp-score').textContent = Math.round(fpScore);
    document.getElementById('sfl-fb-score').textContent = Math.round(fbScore);
    document.getElementById('sfl-sd-score').textContent = Math.round(sdScore);
    document.getElementById('sfl-recommendations').innerHTML = recs.join('');

    // Hide steps, show res
    document.querySelectorAll('.step-container').forEach(e => e.classList.remove('active'));
    document.getElementById('sfl-result').classList.add('active');
    document.getElementById('sfl-steps').style.display = 'none';
}

function resetSFL() {
    document.getElementById('sfl-steps').style.display = 'flex';
    document.querySelectorAll('.form-input').forEach(e => e.value = '');
    document.getElementById('fp_balanceDisplay').textContent = 'Rp 0';
    initSFL(); // regenerate sliders to 0
    nextSflStep(1);
    document.querySelectorAll('input[type="radio"]').forEach(e => e.checked = false);
}


/* =======================================
   CARBON CALCULATOR LOGIC
   ======================================= */
const carbonQuestions = [
    { cat: "Transportasi", rev: false, q: "Saya menggunakan kendaraan bermotor pribadi (motor/mobil) untuk aktivitas sehari-hari." },
    { cat: "Transportasi", rev: false, q: "Saya menggunakan layanan transportasi online seperti ojek atau taksi online." },
    { cat: "Transportasi", rev: true,  q: "Saya menggunakan transportasi umum (bus, kereta, atau angkutan umum) untuk bepergian." },
    { cat: "Transportasi", rev: true,  q: "Saya berjalan kaki atau menggunakan sepeda untuk perjalanan jarak dekat." },
    
    { cat: "Makanan", rev: false, q: "Saya mengonsumsi daging merah (sapi/kambing) dalam aktivitas makan sehari-hari." },
    { cat: "Makanan", rev: false, q: "Saya membeli atau mengonsumsi makanan cepat saji (fast food)." },
    { cat: "Makanan", rev: true,  q: "Saya membeli atau mengonsumsi makanan lokal dibandingkan makanan impor." },
    { cat: "Makanan", rev: false, q: "Saya membuang makanan yang masih layak dikonsumsi (food waste)." },

    { cat: "Energi", rev: false, q: "Saya menggunakan pendingin ruangan (AC) dalam aktivitas sehari-hari." },
    { cat: "Energi", rev: false, q: "Saya menggunakan perangkat listrik (lampu, laptop, televisi) dalam waktu yang lama setiap hari." },
    { cat: "Energi", rev: true,  q: "Saya menggunakan peralatan listrik hemat energi secara sadar." },
    { cat: "Energi", rev: true,  q: "Saya rutin mematikan atau mencabut perangkat listrik ketika tidak digunakan." },

    { cat: "Fashion", rev: false, q: "Saya membeli pakaian baru secara rutin." },
    { cat: "Fashion", rev: false, q: "Saya membeli produk fast fashion." },
    { cat: "Fashion", rev: true,  q: "Saya menggunakan kembali pakaian yang masih layak digunakan (thrift/repair)." },
    { cat: "Fashion", rev: true,  q: "Saya membeli produk fashion yang ramah lingkungan atau berkelanjutan." },

    { cat: "Belanja", rev: false, q: "Saya membeli barang secara online secara rutin." },
    { cat: "Belanja", rev: false, q: "Saya membeli barang yang sebenarnya tidak terlalu diperlukan (impulsive)." },
    { cat: "Belanja", rev: false, q: "Saya menggunakan plastik sekali pakai ketika berbelanja." },
    { cat: "Belanja", rev: true,  q: "Saya membawa tas belanja sendiri atau memilih kemasan ramah lingkungan." }
];

const optionLabels = ["Sangat Sering", "Sering", "Kadang-kadang", "Jarang", "Tidak Pernah"];

function initCarbon() {
    let html = '';
    carbonQuestions.forEach((cq, i) => {
        html += `<div class="bg-slate-50 border border-slate-200 rounded-2xl p-5 hover:border-emerald-300 transition-colors">
            <div class="flex items-center gap-2 mb-3">
                <span class="bg-emerald-100 text-emerald-800 text-[10px] uppercase font-bold px-2 py-1 rounded">${cq.cat}</span>
            </div>
            <p class="font-bold text-slate-700 text-sm mb-4 leading-relaxed">${i+1}. ${cq.q}</p>
            <div class="grid grid-cols-2 lg:grid-cols-5 gap-2">`;
        
        // Value mapping (Normal: Sangat Sering=5 ... Tidak Pernah=1) (Reverse: Sangat Sering=1 ... Tidak Pernah=5)
        optionLabels.forEach((label, j) => {
            let val = cq.rev ? (j + 1) : (5 - j); // j=0 ("Sangat Sering") -> if rev: 1, if norm: 5
            html += `<div class="radio-opt !mb-0">
                <input type="radio" name="cb_q_${i}" id="cb_${i}_${j}" value="${val}" data-cat="${cq.cat}">
                <label for="cb_${i}_${j}" class="!text-xs !justify-center !px-2 !py-2 text-center h-full">${label}</label>
            </div>`;
        });
        html += `</div></div>`;
    });
    document.getElementById('carbon-questions-list').innerHTML = html;
}

function calculateCarbon() {
    let totalScore = 0;
    let catScores = {};
    let catCounts = {}; // To calculate percentages per category

    for(let i=0; i<20; i++){
        let sel = document.querySelector(`input[name="cb_q_${i}"]:checked`);
        if(!sel) { showErr('carbon', '', 'Ada pertanyaan yang terlewat. Harap jawab seluruh 20 pernyataan.'); return; }
        
        let val = parseInt(sel.value);
        let cat = sel.dataset.cat;
        
        totalScore += val;
        catScores[cat] = (catScores[cat] || 0) + val;
        catCounts[cat] = (catCounts[cat] || 0) + 1;
    }
    
    hideErr('carbon', '');
    
    // Total raw (20-100). Convert to Percentage percentage= (Score/100) * 100
    // Actually the logic provided: 20-46 Low, 47-73 Med, 74-100 High
    
    let catText = '', interp = '';
    let isGood = false;
    if(totalScore <= 46) { catText = 'Jejak Karbon Rendah'; interp = 'Sangat Bagus! Aktivitas Anda relatif ramah lingkungan.'; isGood = true;}
    else if(totalScore <= 73) { catText = 'Jejak Karbon Sedang'; interp = 'Cukup Baik. Masih ada aktivitas yang menghasilkan emisi tinggi yang bisa ditekan.';}
    else { catText = 'Jejak Karbon Tinggi'; interp = 'Peringatan! Pola konsumsi saat ini menghasilkan emisi karbon besar.'; }

    document.getElementById('cb-final-score').textContent = totalScore;
    document.getElementById('cb-category').textContent = catText;
    document.getElementById('cb-interpretation').textContent = interp;

    if(isGood) document.getElementById('cb-final-score').className = 'score-value text-white shadow-emerald-400 drop-shadow-lg';
    else if(totalScore <= 73) document.getElementById('cb-final-score').className = 'score-value text-amber-200';
    else document.getElementById('cb-final-score').className = 'score-value text-red-300';

    // Dimension Bars
    let barHtml = '';
    let recs = [];
    Object.keys(catScores).forEach(key => {
        let maxScoreCat = catCounts[key] * 5; // e.g 4 questions * 5 = 20
        let myScoreObj = catScores[key];
        let pct = (myScoreObj / maxScoreCat) * 100;
        
        let colorClass = 'bg-emerald-500';
        if(pct > 73) colorClass = 'bg-red-500';
        else if (pct > 46) colorClass = 'bg-amber-400';

        barHtml += `
            <div>
                <div class="flex justify-between text-xs font-bold text-slate-600 mb-1">
                    <span>${key}</span> <span>${myScoreObj}/${maxScoreCat}</span>
                </div>
                <div class="h-2 w-full bg-slate-200 rounded-full overflow-hidden">
                    <div class="${colorClass} h-full rounded-full transition-all duration-1000" style="width:${pct}%"></div>
                </div>
            </div>
        `;

        if(pct > 50) {
            if(key === 'Transportasi') recs.push('<li>🚌 Kurangi penggunaan kendaraan bermotor pribadi dan beralih ke angkutan umum.</li>');
            if(key === 'Makanan') recs.push('<li>🥦 Kurangi konsumsi daging merah dan fast food. Coba sehari tanpa daging (Meatless Monday).</li>');
            if(key === 'Energi') recs.push('<li>⚡ Tingkatkan efisiensi energi: matikan AC jika tidak perlu dan cabut colokan alat elektronik.</li>');
            if(key === 'Fashion') recs.push('<li>👕 Hindari fast fashion. Perpanjang umur pakai baju (repair/thrift).</li>');
            if(key === 'Belanja') recs.push('<li>🛍️ Kurangi belanja impulsif berplastik. Selalu bawa tas belanja sendiri.</li>');
        }
    });

    if(recs.length === 0) recs.push('<li>🌟 Teruskan gaya hidup hijau Anda yang sudah sangat luar biasa! Bagikan inspirasi ini ke teman.</li>');

    document.getElementById('cb-dimension-bars').innerHTML = barHtml;
    document.getElementById('cb-recommendations').innerHTML = recs.join('');

    document.getElementById('carbo-quiz-container').style.display = 'none';
    document.getElementById('carbon-result').style.display = 'block';
}

function resetCarbon() {
    document.getElementById('carbon-result').style.display = 'none';
    document.getElementById('carbo-quiz-container').style.display = 'block';
    document.querySelectorAll('input[type="radio"]').forEach(e => e.checked = false);
}

function showErr(mod, step, msg) {
    let sel = step ? `${mod}-err-${step}` : `${mod}-err`;
    let selMsg = step ? `${mod}-err-msg-${step}` : `${mod}-err-msg`;
    let el = document.getElementById(sel);
    if(el) { el.style.display = 'flex'; if(msg) document.getElementById(selMsg).textContent = msg; }
}
function hideErr(mod, step) {
    let sel = step ? `${mod}-err-${step}` : `${mod}-err`;
    let el = document.getElementById(sel);
    if(el) el.style.display = 'none';
}


// INITS
document.addEventListener('DOMContentLoaded', () => {
    initSFL();
    initCarbon();
});
</script>
@endsection