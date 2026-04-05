// ═══ TAB SWITCHING ═══
function switchTab(id) {
    document.querySelectorAll('.sim-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.sim-tab').forEach(t => t.classList.remove('active'));
    document.getElementById('panel-' + id).classList.add('active');
    event.currentTarget.classList.add('active');
}

// ═══ FORMAT RUPIAH ═══
function rp(n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); }

// ═══════════════════════════════════════
// SIMULASI 1: ANGGARAN BERKELANJUTAN
// ═══════════════════════════════════════
const BUDGET_TIPS = {
    kos: {
        green: ["Luar biasa! Kamu tinggal di tempat yang ramah energi. Dengan menggunakan solar panel dan sistem hemat air, kamu tidak hanya menghemat biaya listrik dan air dalam jangka panjang, tapi juga berkontribusi langsung untuk mengurangi emisi karbon dari sektor perumahan yang cukup besar.", "Keren sekali pilihanmu tinggal di kos ramah energi! Ini adalah investasi jangka panjang yang sangat cerdas. Selain tagihan listrik dan air yang lebih rendah, kamu juga menjadi contoh gaya hidup berkelanjutan bagi teman-teman di sekitarmu."],
        normal: ["Kos biasa memang pilihan yang umum dan praktis. Kamu tetap bisa membuat perbedaan dengan kebiasaan kecil seperti mematikan lampu saat keluar kamar, mencabut charger yang tidak dipakai, dan menggunakan air secukupnya saat mandi.", "Meskipun kos biasa, kamu bisa mulai menerapkan gaya hidup hemat energi lho! Coba pasang timer pada stopkontak, gunakan lampu LED, dan kurangi penggunaan air panas. Langkah kecil ini bisa menghemat hingga 15 persen tagihan bulananmu."]
    },
    transport: {
        walk: ["Luar biasa! Kamu memilih cara transportasi paling hijau yang ada. Dengan berjalan kaki atau bersepeda setiap hari, kamu tidak hanya menghemat uang transportasi secara signifikan tapi juga menjaga kesehatan tubuhmu tetap prima dan bugar.", "Salut dengan pilihanmu berjalan kaki dan bersepeda! Ini adalah investasi terbaik untuk kesehatanmu sekaligus masa depan Bumi kita. Tahukah kamu bahwa satu orang yang beralih ke sepeda bisa mengurangi emisi karbon hingga satu ton per tahun?", "Hebat! Dengan memilih berjalan kaki atau bersepeda, kamu sudah mengurangi jejak karbon harianmu menjadi nol untuk kategori transportasi. Ini kontribusi nyata yang patut dibanggakan untuk lingkungan dan kesehatanmu sendiri."],
        public: ["Bagus sekali! Menggunakan angkutan umum adalah pilihan cerdas yang lebih ramah lingkungan dibanding kendaraan pribadi. Satu bus bisa menggantikan puluhan mobil pribadi, sehingga emisi per penumpang jauh lebih rendah dan jalanan menjadi lebih lengang.", "Pilihan transportasi umum sangat bijak! Selain mengurangi emisi karbon secara signifikan, kamu juga menghemat biaya bahan bakar, parkir, dan perawatan kendaraan. Dana yang tersisa bisa dialokasikan untuk tabungan atau investasi hijau."],
        motor: ["Kamu menggunakan motor yang memang efisien untuk mobilitas. Untuk membuatnya lebih ramah lingkungan, coba lakukan servis rutin agar emisi tetap rendah, dan pertimbangkan sesekali menggunakan angkutan umum atau nebeng teman kuliah.", "Motor memang praktis untuk perjalanan sehari-hari. Tips untuk lebih berkelanjutan yaitu jaga tekanan ban tetap optimal, hindari gas mendadak, dan pertimbangkan motor listrik saat ganti kendaraan nanti. Langkah kecil ini sudah sangat membantu."],
        car: ["Kamu menggunakan mobil pribadi yang memang nyaman untuk perjalanan. Ada peluang besar untuk lebih ramah lingkungan lho, coba sesekali gunakan transportasi umum atau ajak teman nebeng bareng ke kampus untuk mengurangi emisi karbon.", "Mobil pribadi memang memberikan kenyamanan, namun kontribusi emisinya cukup besar. Pertimbangkan untuk carpooling dengan teman kuliah, atau gunakan angkutan umum di hari-hari tertentu. Setiap kilometer yang dialihkan sudah sangat berarti."]
    },
    food: {
        cook: ["Hebat! Memasak sendiri dengan bahan lokal adalah langkah yang sangat cerdas secara finansial dan lingkungan. Selain menghemat hingga empat puluh persen biaya makan bulanan, kamu juga mengurangi sampah kemasan plastik dan mendukung petani lokal.", "Masak sendiri adalah kebiasaan yang luar biasa! Kamu bisa mengontrol nutrisi makananmu, mengurangi food waste, dan menghemat pengeluaran secara signifikan. Coba gunakan bahan organik dan lokal untuk dampak lingkungan yang lebih positif lagi.", "Fantastis! Dengan memasak sendiri, kamu sudah mengurangi jejak karbon dari rantai distribusi makanan kemasan dan fast food. Plus, kamu bisa memilih bahan-bahan yang lebih sehat dan segar untuk tubuhmu sendiri."],
        warung: ["Makan di warung adalah pilihan yang cukup baik dan mendukung ekonomi lokal! UMKM kuliner adalah tulang punggung perekonomian masyarakat. Untuk lebih ramah lingkungan, bawa wadah sendiri saat beli makanan untuk mengurangi sampah styrofoam.", "Bagus, makan di warung lokal berarti kamu mendukung pengusaha kecil di sekitarmu. Coba pilih warung yang menggunakan bahan lokal dan segar, serta bawa tempat makan sendiri agar lebih ramah lingkungan dan mengurangi sampah plastik."],
        fast: ["Fast food memang praktis dan cepat, tapi dampak lingkungannya cukup besar karena kemasan sekali pakai dan rantai distribusi yang panjang. Coba kurangi frekuensinya secara bertahap dan ganti dengan masak sendiri dua kali seminggu.", "Kebiasaan fast food bisa diubah secara perlahan lho! Mulai dengan membawa bekal dari rumah dua sampai tiga kali seminggu. Selain lebih sehat dan hemat hingga Rp200 ribu per bulan, kamu juga mengurangi sampah kemasan yang signifikan."]
    },
    fashion: {
        thrift: ["Keren banget! Belanja thrift atau second hand adalah tren yang sangat positif untuk lingkungan. Industri fast fashion adalah penyumbang polusi terbesar kedua di dunia, dan dengan memilih thrift kamu langsung mengurangi permintaan produksi baru.", "Pilihan thrift shopping yang sangat bijak! Setiap pakaian bekas yang kamu beli menyelamatkan sekitar tujuh ribu liter air yang dibutuhkan untuk memproduksi satu kaos baru. Kamu juga menghemat uang sambil tetap tampil stylish dan unik."],
        local: ["Bagus! Memilih produk lokal berarti mendukung pengrajin dan UMKM Indonesia sekaligus mengurangi jejak karbon dari transportasi impor. Produk lokal juga sering lebih awet dan memiliki cerita unik di balik pembuatannya yang bisa kamu banggakan.", "Mendukung produk lokal adalah langkah berkelanjutan yang sangat baik! Selain mengurangi emisi dari pengiriman internasional, kamu juga membantu perekonomian dalam negeri dan melestarikan budaya kerajinan Indonesia yang sangat kaya."],
        fast: ["Fast fashion memang murah dan trendi, tapi dampaknya pada lingkungan sangat besar. Industri ini menghasilkan sepuluh persen emisi karbon global. Coba mulai beralih ke thrift store atau brand lokal untuk sebagian kebutuhan pakaianmu."]
    },
    energy: {
        hemat: ["Luar biasa! Kebiasaan hemat energi seperti mematikan lampu dan jarang menggunakan AC sangat berdampak positif. Kamu tidak hanya menghemat tagihan listrik bulanan, tapi juga mengurangi emisi karbon dari pembangkit listrik berbahan bakar fosil.", "Kamu sudah menerapkan gaya hidup hemat energi yang patut diacungi jempol! Setiap kilowatt-hour yang dihemat berarti mengurangi sekitar setengah kilogram emisi CO2. Dalam setahun, penghematan ini bisa setara menanam beberapa pohon."],
        normal: ["Penggunaan energi yang normal sudah cukup baik. Untuk meningkatkan efisiensi, coba ganti lampu konvensional dengan LED yang menghemat hingga delapan puluh persen listrik, dan atur suhu AC di 24-26 derajat yang optimal.", "Penggunaan listrik normalmu sudah oke! Ada beberapa tips mudah untuk lebih hemat, seperti mencabut charger saat tidak dipakai, manfaatkan cahaya alami di siang hari, dan gunakan timer pada peralatan elektronik yang sering standby."],
        boros: ["Penggunaan energi yang tinggi bisa diperbaiki dengan langkah-langkah kecil namun berdampak besar. Mulai dari mematikan AC saat keluar kamar, menggunakan kipas angin sebagai alternatif, dan mencuci pakaian saat sudah terkumpul cukup banyak."]
    },
    gadget: {
        min: ["Gaya hidup minimalis digital sangat baik untuk kesehatan mental dan dompetmu! Dengan membatasi langganan dan screen time, kamu juga mengurangi konsumsi energi data center yang ternyata menyumbang dua persen emisi karbon global.", "Hebat! Pendekatan minimalis terhadap gadget dan hiburan menunjukkan kedewasaan finansial yang tinggi. Kamu mengalokasikan dana dengan bijak untuk hal-hal yang benar-benar penting dan bermakna bagi kehidupanmu."],
        mod: ["Penggunaan gadget dan hiburan yang moderat adalah keseimbangan yang baik antara produktivitas dan rekreasi. Coba evaluasi langganan yang jarang dipakai dan pertimbangkan untuk berbagi akun dengan teman untuk menghemat biaya.", "Moderat dalam penggunaan gadget menunjukkan keseimbangan yang sehat! Tips tambahan yaitu manfaatkan versi gratis dari aplikasi yang tersedia, dan gunakan perpustakaan digital kampus untuk akses buku dan jurnal tanpa biaya tambahan."],
        banyak: ["Banyak langganan digital memang menggoda, tapi seringkali kita tidak memanfaatkan semuanya secara optimal. Coba audit semua langgananmu dan cancel yang jarang dipakai. Kamu bisa menghemat ratusan ribu rupiah per bulan!"]
    },
    edu: {
        digital: ["Bravo! Menggunakan e-book dan materi online adalah pilihan paling ramah lingkungan untuk pendidikan. Setiap buku cetak membutuhkan sekitar satu pohon untuk memproduksi lima ratus eksemplar, jadi pilihanmu sangat berdampak positif bagi hutan.", "Pilihan digital untuk kebutuhan pendidikan sangat cerdas! Selain lebih murah dan mudah diakses kapan saja, kamu juga mengurangi konsumsi kertas yang berarti lebih sedikit pohon ditebang dan lebih sedikit limbah dari proses produksi kertas."],
        mix: ["Pendekatan campuran antara digital dan cetak adalah kompromi yang masuk akal. Untuk materi yang sering dibaca, gunakan format digital. Cetak hanya materi yang benar-benar perlu dianotasi secara fisik, dan gunakan kertas bolak-balik.", "Kombinasi digital dan cetak menunjukkan fleksibilitas yang baik! Tips tambahan yaitu coba print bolak-balik dengan font yang lebih kecil untuk materi kuliah, dan manfaatkan Google Drive atau Notion untuk catatan digital yang lebih terorganisir."],
        print: ["Mencetak semua materi memang nyaman untuk belajar, tapi dampak lingkungannya cukup besar. Coba mulai bertahap beralih ke digital untuk catatan harian dan hanya cetak materi yang benar-benar perlu dipelajari secara fisik."]
    },
    saving: {
        high: ["Fantastis! Kamu sudah menerapkan prinsip keuangan yang sangat sehat dengan menabung lebih dari dua puluh persen penghasilan. Ini menunjukkan kedisiplinan tinggi yang akan sangat berguna untuk masa depanmu dan bisa mulai investasi hijau!", "Luar biasa! Rasio tabungan di atas dua puluh persen adalah pencapaian yang jarang dimiliki anak muda. Kamu sudah membangun fondasi keuangan yang kokoh. Pertimbangkan untuk mengalokasikan sebagian tabunganmu ke instrumen investasi berkelanjutan.", "Superb! Dengan menabung lebih dari seperlima penghasilanmu, kamu sudah melampaui standar perencanaan keuangan yang direkomendasikan para ahli. Dana darurat dan investasi jangka panjangmu pasti sudah dalam kondisi yang sangat sehat."],
        med: ["Bagus! Menabung sepuluh hingga dua puluh persen penghasilan sudah merupakan kebiasaan keuangan yang baik. Pertahankan dan coba tingkatkan secara bertahap. Setiap satu persen tambahan tabungan akan membuat perbedaan besar dalam jangka panjang.", "Rasio tabunganmu sudah berada di jalur yang tepat! Untuk meningkatkannya, coba terapkan metode pay yourself first di mana kamu langsung menyisihkan tabungan begitu menerima uang saku sebelum mengalokasikan untuk pengeluaran lain."],
        low: ["Menabung memang tidak mudah, tapi setiap rupiah yang disisihkan sangat berarti untuk masa depanmu. Coba mulai dengan menyisihkan lima persen pendapatan terlebih dahulu, lalu naikkan secara bertahap setiap bulan hingga mencapai target.", "Setiap langkah kecil dalam menabung adalah langkah maju yang positif! Tips praktis yaitu gunakan rekening terpisah khusus tabungan dengan auto-debit, sehingga kamu tidak tergoda untuk menggunakan uang tersebut untuk hal lain."],
        none: ["Belum menabung bukan berarti gagal, ini adalah kesempatan untuk mulai dari sekarang! Coba tantang dirimu untuk menyisihkan minimal lima puluh ribu rupiah per minggu. Dalam setahun kamu sudah punya dana darurat dua koma enam juta rupiah.", "Tidak ada kata terlambat untuk mulai menabung! Banyak orang sukses yang memulai kebiasaan menabung dari jumlah yang sangat kecil. Yang penting adalah konsistensi, bukan nominal. Mulai dari hari ini dan rasakan perubahannya dalam tiga bulan."]
    }
};

function calcBudget() {
    const income = (parseInt(document.getElementById('b_income').value) || 0) + (parseInt(document.getElementById('b_extra').value) || 0);
    if (income <= 0) { alert('Isi pemasukan terlebih dahulu!'); return; }
    const cats = ['kos','trans','food','fashion','energy','gadget','edu','saving'];
    const ids = ['b_kos','b_trans','b_food','b_fashion','b_energy','b_gadget','b_edu','b_saving'];
    const radios = ['b_kos_t','b_trans_t','b_food_t','b_fash_t','b_energy_t','b_gadget_t','b_edu_t','b_save_t'];
    const tipKeys = ['kos','transport','food','fashion','energy','gadget','edu','saving'];
    const scoreMap = {
        b_kos_t: {green:10,normal:0}, b_trans_t: {walk:20,public:15,motor:5,car:0},
        b_food_t: {cook:15,warung:10,fast:0}, b_fash_t: {thrift:15,local:10,fast:0},
        b_energy_t: {hemat:10,normal:5,boros:0}, b_gadget_t: {min:10,mod:5,banyak:0},
        b_edu_t: {digital:10,mix:5,print:0}, b_save_t: {high:10,med:7,low:3,none:0}
    };
    let score = 0, totalExp = 0;
    const choices = {};
    radios.forEach((r, i) => {
        const v = document.querySelector(`input[name="${r}"]:checked`).value;
        choices[tipKeys[i]] = v;
        score += scoreMap[r][v] || 0;
        totalExp += parseInt(document.getElementById(ids[i]).value) || 0;
    });
    const saveAmt = parseInt(document.getElementById('b_saving').value) || 0;
    const saveRatio = income > 0 ? Math.round((saveAmt / income) * 100) : 0;
    const remain = income - totalExp;

    // Gauge
    const deg = Math.min(score, 100) * 1.8;
    const color = score >= 80 ? '#16a34a' : score >= 60 ? '#2563eb' : score >= 40 ? '#f59e0b' : '#dc2626';
    document.getElementById('gaugeFill').style.cssText = `background:${color};transform:rotate(${deg - 180}deg)`;
    document.getElementById('gaugeVal').textContent = score;
    document.getElementById('gaugeVal').style.color = color;
    const labels = {80:'🌟 Sangat Berkelanjutan!',60:'👍 Baik, Terus Tingkatkan!',40:'⚠️ Perlu Perbaikan',0:'🔴 Kurang Berkelanjutan'};
    document.getElementById('budgetLabel').textContent = Object.entries(labels).sort((a,b)=>b[0]-a[0]).find(([k])=>score>=k)[1];
    document.getElementById('budgetLabel').style.color = color;
    document.getElementById('bRemain').textContent = rp(remain);
    document.getElementById('bSaveRatio').textContent = saveRatio + '%';
    document.getElementById('bTotalExp').textContent = rp(totalExp);

    // Tips
    let tipsHTML = '<p class="font-bold text-gray-800 mb-3">💡 Tips Personalisasi Untukmu:</p>';
    tipKeys.forEach(key => {
        const pool = BUDGET_TIPS[key]?.[choices[key]];
        if (pool) {
            const tip = pool[Math.floor(Math.random() * pool.length)];
            const isGood = scoreMap[radios[tipKeys.indexOf(key)]]?.[choices[key]] >= 10;
            tipsHTML += `<div class="tip-card ${isGood ? '' : 'warn'}">${isGood ? '✅' : '💡'} ${tip}</div>`;
        }
    });
    document.getElementById('budgetTips').innerHTML = tipsHTML;
    document.getElementById('budgetResult').classList.remove('hidden');
    document.getElementById('budgetResult').scrollIntoView({behavior:'smooth',block:'start'});
}

// ═══════════════════════════════════
// SIMULASI 2: INVESTASI VIRTUAL
// ═══════════════════════════════════
const PRODUCTS = {
    green_bond: {name:'Green Bonds',color:'#16a34a',returns:[6.2,5.8,6.5,5.9,6.1,6.8,5.5,6.3,7.0,6.0],avgReturn:.062,esg:5,trees:12},
    sukuk: {name:'Sukuk Hijau',color:'#059669',returns:[5.5,5.2,5.8,5.3,5.6,6.0,5.1,5.7,5.9,5.4],avgReturn:.055,esg:5,trees:10},
    reksa_esg: {name:'Reksadana ESG',color:'#2563eb',returns:[10.5,8.2,12.1,-3.5,15.2,9.8,7.6,11.3,8.9,10.0],avgReturn:.10,esg:4,trees:6},
    saham: {name:'Saham Konvensional',color:'#f59e0b',returns:[12.0,5.5,15.8,-8.2,18.5,7.3,13.2,-2.1,16.4,11.0],avgReturn:.12,esg:2,trees:1},
    deposito: {name:'Deposito',color:'#6b7280',returns:[4.0,3.8,3.5,3.8,3.5,3.2,3.0,3.2,3.5,3.8],avgReturn:.035,esg:3,trees:2}
};

function calcInvest() {
    const modal = parseInt(document.getElementById('i_modal').value);
    const monthly = parseInt(document.getElementById('i_monthly').value);
    const prodKey = document.querySelector('input[name="i_product"]:checked').value;
    const prod = PRODUCTS[prodKey];
    const canvas = document.getElementById('investChart');
    const ctx = canvas.getContext('2d');
    canvas.width = canvas.offsetWidth * 2; canvas.height = 440;
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    // Calculate historical (10yr) + prediction (5yr)
    let values = [modal];
    let val = modal;
    for (let i = 0; i < 10; i++) { val = val * (1 + prod.returns[i] / 100) + monthly * 12; values.push(Math.round(val)); }
    for (let i = 0; i < 5; i++) { val = val * (1 + prod.avgReturn) + monthly * 12; values.push(Math.round(val)); }

    // Draw chart
    const maxVal = Math.max(...values) * 1.1;
    const w = canvas.width, h = canvas.height, pad = 60, chartW = w - pad * 2, chartH = h - pad * 2;
    // Grid
    ctx.strokeStyle = '#e5e7eb'; ctx.lineWidth = 1;
    for (let i = 0; i <= 4; i++) {
        const y = pad + (chartH / 4) * i;
        ctx.beginPath(); ctx.moveTo(pad, y); ctx.lineTo(w - pad, y); ctx.stroke();
        ctx.fillStyle = '#94a3b8'; ctx.font = '18px Inter'; ctx.textAlign = 'right';
        ctx.fillText(rp(maxVal - (maxVal / 4) * i), pad - 8, y + 5);
    }
    // Labels
    ctx.textAlign = 'center'; ctx.fillStyle = '#64748b'; ctx.font = '16px Inter';
    for (let i = 0; i <= 15; i++) {
        const x = pad + (chartW / 15) * i;
        const yr = 2016 + i;
        if (i % 2 === 0) ctx.fillText(yr, x, h - 20);
    }
    // Historical line
    ctx.beginPath(); ctx.strokeStyle = prod.color; ctx.lineWidth = 3;
    for (let i = 0; i <= 10; i++) {
        const x = pad + (chartW / 15) * i, y = pad + chartH - (values[i] / maxVal) * chartH;
        i === 0 ? ctx.moveTo(x, y) : ctx.lineTo(x, y);
    }
    ctx.stroke();
    // Prediction (dashed)
    ctx.beginPath(); ctx.setLineDash([8, 4]); ctx.strokeStyle = prod.color; ctx.lineWidth = 3;
    const x10 = pad + (chartW / 15) * 10, y10 = pad + chartH - (values[10] / maxVal) * chartH;
    ctx.moveTo(x10, y10);
    for (let i = 11; i <= 15; i++) {
        const x = pad + (chartW / 15) * i, y = pad + chartH - (values[i] / maxVal) * chartH;
        ctx.lineTo(x, y);
    }
    ctx.stroke(); ctx.setLineDash([]);
    // Divider line at 2025
    ctx.beginPath(); ctx.strokeStyle = '#dc2626'; ctx.lineWidth = 1; ctx.setLineDash([4, 4]);
    ctx.moveTo(x10, pad); ctx.lineTo(x10, pad + chartH); ctx.stroke(); ctx.setLineDash([]);
    ctx.fillStyle = '#dc2626'; ctx.font = 'bold 16px Inter'; ctx.fillText('← Historis | Prediksi →', x10, pad - 10);

    const finalVal = values[15], totalInvested = modal + monthly * 12 * 15, profit = finalVal - totalInvested;
    const treesPlanted = Math.round(prod.trees * (totalInvested / 1000000));
    document.getElementById('iFinal').textContent = rp(finalVal);
    document.getElementById('iProfit').textContent = rp(profit);
    document.getElementById('iInvested').textContent = rp(totalInvested);
    document.getElementById('iImpact').textContent = '🌳 ' + treesPlanted + ' pohon';
    document.getElementById('iInsight').innerHTML = `<p class="text-sm"><b>💡 Insight:</b> Jika kamu investasi <b>${rp(monthly)}/bulan</b> di <b>${prod.name}</b> dengan modal awal <b>${rp(modal)}</b> selama 15 tahun, kamu bisa mendapat <b>${rp(finalVal)}</b> (keuntungan ${rp(profit)}). ${prod.esg >= 4 ? 'Investasimu juga mendukung proyek ramah lingkungan setara penanaman 🌳 ' + treesPlanted + ' pohon!' : 'Pertimbangkan produk ESG untuk dampak lingkungan yang lebih positif.'}</p>`;
    document.getElementById('investResult').classList.remove('hidden');
    document.getElementById('investResult').scrollIntoView({behavior:'smooth'});
}

// ═══════════════════════════════════
// SIMULASI 3: JEJAK KARBON
// ═══════════════════════════════════
const CARBON_TIPS = [
    {cat:'Transportasi', tips:["Ganti perjalanan motor/mobil dengan sepeda atau jalan kaki untuk jarak dekat, bisa mengurangi emisi hingga 2 kg CO₂ per hari.","Coba carpooling dengan teman kuliah, selain hemat BBM juga mengurangi kemacetan dan emisi karbon secara signifikan.","Gunakan transportasi umum minimal 3 hari per minggu untuk mengurangi jejak karbonmu dari sektor transportasi."]},
    {cat:'Makanan', tips:["Kurangi konsumsi daging merah 1 hari per minggu (Meatless Monday). Produksi 1 kg daging sapi menghasilkan 27 kg CO₂!","Pilih makanan lokal dan musiman yang tidak perlu transportasi jarak jauh dan penyimpanan dingin berlebihan.","Bawa bekal dari rumah dan gunakan wadah reusable untuk mengurangi sampah kemasan makanan sekali pakai."]},
    {cat:'Energi', tips:["Matikan AC 1 jam lebih awal setiap hari, bisa menghemat hingga 15 kg CO₂ per bulan dari penggunaan listrik.","Ganti semua lampu ke LED dan cabut charger saat tidak dipakai, hemat hingga 10% tagihan listrik bulananmu.","Manfaatkan ventilasi alami dan kipas angin sebagai alternatif AC saat cuaca tidak terlalu panas."]},
    {cat:'Konsumsi', tips:["Bawa tumbler dan tas belanja sendiri setiap hari untuk mengurangi plastik sekali pakai yang mencemari lingkungan.","Kurangi belanja online yang tidak perlu, setiap pengiriman paket menghasilkan emisi dari transportasi dan pengemasan.","Pilih produk dengan kemasan minimal atau kemasan daur ulang untuk mengurangi sampah dan emisi dari produksi kemasan."]}
];
const CHALLENGES = [
    "🚶 Tantangan minggu ini: Jalan kaki atau sepeda ke kampus selama 5 hari berturut-turut!",
    "🍱 Tantangan minggu ini: Bawa bekal dari rumah setiap hari dan gunakan wadah reusable!",
    "🥤 Tantangan minggu ini: Zero plastik sekali pakai selama 7 hari, bawa tumbler sendiri!",
    "💡 Tantangan minggu ini: Matikan semua peralatan listrik yang tidak dipakai selama seminggu penuh!",
    "🌱 Tantangan minggu ini: Meatless Monday selama sebulan penuh, mulai dari minggu ini!",
    "♻️ Tantangan minggu ini: Pilah sampah organik dan anorganik setiap hari selama seminggu!",
    "📱 Tantangan minggu ini: Kurangi screen time 1 jam per hari dan gunakan waktu untuk aktivitas outdoor!",
    "🛒 Tantangan minggu ini: Tidak belanja online selama 7 hari, beli kebutuhan di toko lokal!"
];

function calcCarbon() {
    let total = 0;
    const distFactor = {0:0,15:0.5,40:1.2,80:2.5,30:0.8};
    const c1Val = parseInt(document.querySelector('input[name="c1"]:checked').value);
    const dist = parseInt(document.getElementById('c2').value);
    total += c1Val + (dist * (distFactor[c1Val] || 1));
    for (let i = 3; i <= 10; i++) total += parseInt(document.querySelector(`input[name="c${i}"]:checked`).value);

    total = Math.round(Math.max(total, 0));
    // Animate count
    const el = document.getElementById('cTotal');
    let cur = 0; const step = Math.max(1, Math.round(total / 40));
    const anim = setInterval(() => { cur = Math.min(cur + step, total); el.textContent = cur; if (cur >= total) clearInterval(anim); }, 30);
    document.getElementById('cYou').textContent = total;

    // Bar
    const pct = Math.min((total / 350) * 100, 100);
    const barColor = total <= 100 ? '#16a34a' : total <= 150 ? '#f59e0b' : '#dc2626';
    document.getElementById('cBar').style.cssText = `width:${pct}%;background:${barColor}`;
    document.getElementById('cBarLabel').textContent = `Emisimu: ${total} kg | Rata-rata Mhs: 150 kg | Global: 350 kg`;

    // Equivalent
    const trees = Math.round(total * 12 / 22);
    document.getElementById('cEquiv').innerHTML = total <= 100
        ? `🌟 <b>Luar biasa!</b> Emisimu di bawah rata-rata. Setara menanam 🌳 ${trees} pohon/tahun untuk menyerapnya.`
        : total <= 150
        ? `👍 <b>Cukup baik!</b> Emisimu setara rata-rata mahasiswa Indonesia. Butuh 🌳 ${trees} pohon/tahun untuk menyerapnya.`
        : `⚠️ <b>Di atas rata-rata.</b> Emisimu butuh 🌳 ${trees} pohon/tahun untuk diserap. Yuk kurangi!`;

    // Tips
    let tipsHTML = '<p class="font-bold text-gray-800 mb-2">🌱 Tips Mengurangi Emisi:</p>';
    CARBON_TIPS.forEach(c => {
        const tip = c.tips[Math.floor(Math.random() * c.tips.length)];
        tipsHTML += `<div class="tip-card">🍃 <b>${c.cat}:</b> ${tip}</div>`;
    });
    document.getElementById('carbonTips').innerHTML = tipsHTML;
    document.getElementById('cChallenge').innerHTML = `<p class="font-bold text-emerald-800 mb-1">🎯 Challenge!</p><p class="text-sm text-emerald-700">${CHALLENGES[Math.floor(Math.random()*CHALLENGES.length)]}</p>`;
    document.getElementById('carbonResult').classList.remove('hidden');
    document.getElementById('carbonResult').scrollIntoView({behavior:'smooth'});
}
