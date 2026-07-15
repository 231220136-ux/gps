const tabelBarang = document.getElementById("tabel_barang");
const formBarang = document.getElementById("formBarang");
const alertBox = document.getElementById("alert");

const API_URL = "";

// Ambil token dari localStorage
function getToken() {
    return localStorage.getItem("token_toko");
}

function tampilAlert(pesan, tipe) {
    // tipe: 'success' | 'error'
    alertBox.innerHTML = pesan;
    if (tipe === 'success' || (typeof tipe === 'string' && tipe.includes('emerald'))) {
        alertBox.style.cssText = 'display:block;background:#ecfdf5;color:#065f46;border:1px solid #6ee7b7;';
    } else {
        alertBox.style.cssText = 'display:block;background:#fef2f2;color:#b91c1c;border:1px solid #fca5a5;';
    }
    setTimeout(() => { alertBox.style.display = 'none'; }, 4000);
}

let currentPage = 1;
let currentSearch = "";

async function getTable(page = 1, cari = "") {
    try {
        const response = await fetch(`${API_URL}get_barang.php?page=${page}&cari=${encodeURIComponent(cari)}&v=${new Date().getTime()}`, {
            method: "GET",
            cache: "no-store"
        });

        const hasil = await response.json();

        tabelBarang.innerHTML = "";

        if (hasil.status === "success") {
            if (hasil.data.length === 0) {
                tabelBarang.innerHTML = '<tr class="empty-row"><td colspan="5">Tidak ada data barang.</td></tr>';
            } else {
            hasil.data.forEach(function (barang, index) {
                let no = (page - 1) * 5 + index + 1;
                const gambarHtml = barang.gambar
                    ? `<img src="${API_URL}uploads/${barang.gambar}" alt="${barang.nama_barang}" class="prod-img" style="display:block;margin:auto;">`
                    : `<div class="no-image" style="margin:auto;"><svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div>`;

                tabelBarang.innerHTML += `
                    <tr>
                        <td class="center" style="color:#6b7280;font-size:0.82rem;">${no}</td>
                        <td class="center">${gambarHtml}</td>
                        <td style="font-weight:500;">${barang.nama_barang}</td>
                        <td style="color:#1a73e8;font-weight:600;">Rp ${Number(barang.harga).toLocaleString('id-ID')}</td>
                        <td>
                            <div style="font-size:0.75rem; color:#4b5563;">QR: <strong style="color:#111;">${barang.kode_qr || '-'}</strong></div>
                            ${barang.latitude && barang.longitude ? `<a href="https://maps.google.com/?q=${barang.latitude},${barang.longitude}" target="_blank" style="font-size:0.75rem; color:#10b981; text-decoration:none; display:inline-flex; align-items:center; gap:2px; margin-top:2px;">📍 Lihat Map</a>` : '<div style="font-size:0.75rem; color:#9ca3af; margin-top:2px;">Tanpa GPS</div>'}
                        </td>
                        <td class="center">
                            <div style="display:flex;align-items:center;justify-content:center;gap:0.4rem;">
                                <button class="btn-edit" onclick="isiFormEdit(${barang.id}, '${barang.nama_barang}', ${barang.harga}, '${barang.kode_qr || ''}', '${barang.latitude || ''}', '${barang.longitude || ''}')" title="Edit">
                                    <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    Edit
                                </button>
                                <button class="btn-hapus" onclick="hapusBarang(${barang.id})" title="Hapus">
                                    <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            });
            }
            renderPagination(hasil.current_page, hasil.total_pages);
        } else {
            tampilAlert(hasil.message, "error");
        }

    } catch (error) {
        tampilAlert("Gagal mengambil data dari server.", "error");
        console.log(error);
    }
}

function isiFormEdit(id, nama, harga, kode_qr, latitude, longitude) {
    document.getElementById("id_barang").value = id;
    document.getElementById("nama_barang").value = nama;
    document.getElementById("harga").value = harga;
    document.getElementById("kode_qr").value = kode_qr || '';
    document.getElementById("latitude").value = latitude || '';
    document.getElementById("longitude").value = longitude || '';
}

async function editBarang(id, nama_barang, harga, fileGambar, kode_qr, latitude, longitude) {
    const formData = new FormData();
    formData.append("id", id);
    formData.append("nama_barang", nama_barang);
    formData.append("harga", harga);
    formData.append("kode_qr", kode_qr);
    formData.append("latitude", latitude);
    formData.append("longitude", longitude);
    if (fileGambar) {
        formData.append("gambar", fileGambar);
    }

    const response = await fetch(API_URL + "edit_barang.php", {
        method: "POST",
        headers: {
            "Authorization": "Bearer " + getToken()
        },
        body: formData
    });

    return await response.json();
}

formBarang.addEventListener("submit", async function (e) {
    e.preventDefault();

    const id = document.getElementById("id_barang").value;
    const nama_barang = document.getElementById("nama_barang").value;
    const harga = document.getElementById("harga").value;
    const kode_qr = document.getElementById("kode_qr").value;
    const latitude = document.getElementById("latitude").value;
    const longitude = document.getElementById("longitude").value;

    let hasil;

    try {
        if (id) {
            const fileGambar = document.getElementById("gambar").files[0];
            hasil = await editBarang(id, nama_barang, harga, fileGambar, kode_qr, latitude, longitude);
        } else {
            const formData = new FormData();
            formData.append("nama_barang", nama_barang);
            formData.append("harga", harga);
            formData.append("kode_qr", kode_qr);
            formData.append("latitude", latitude);
            formData.append("longitude", longitude);

            // Append file gambar jika ada
            const fileGambar = document.getElementById("gambar").files[0];
            if (fileGambar) {
                formData.append("gambar", fileGambar);
            }

            const response = await fetch(API_URL + "tambah_barang.php", {
                method: "POST",
                headers: {
                    "Authorization": "Bearer " + getToken()
                },
                body: formData
            });

            hasil = await response.json();
        }

        if (hasil.status === "success") {
            formBarang.reset();
            document.getElementById("id_barang").value = "";
            document.getElementById("gambar").value = "";
            tampilAlert(hasil.message, "success");
            getTable(currentPage, currentSearch);
        } else {
            tampilAlert(hasil.message, "error");
        }

    } catch (error) {
        tampilAlert("Terjadi kesalahan, coba lagi.", "error");
        console.log(error);
    }
});

async function hapusBarang(id) {
    const yakin = confirm("Yakin ingin menghapus data ini?");
    if (!yakin) return;

    const formData = new FormData();
    formData.append("id", id);

    try {
        const response = await fetch(API_URL + "hapus_barang.php", {
            method: "POST",
            headers: {
                "Authorization": "Bearer " + getToken()
            },
            body: formData
        });

        const hasil = await response.json();

        if (hasil.status === "success") {
            tampilAlert("Data berhasil dihapus.", "success");
            getTable(currentPage, currentSearch);
        } else {
            tampilAlert(hasil.message, "error");
        }

    } catch (error) {
        tampilAlert("Hapus gagal, coba lagi.", "error");
        console.log(error);
    }
}

function renderPagination(currentPage, totalPages) {
    const paginationContainer = document.getElementById("pagination");
    if (!paginationContainer) return;

    let html = "";

    if (currentPage > 1) {
        html += `<button onclick="changePage(${currentPage - 1})">← Prev</button>`;
    } else {
        html += `<span></span>`;
    }

    html += `<span>Halaman <strong>${currentPage}</strong> dari ${totalPages}</span>`;

    if (currentPage < totalPages) {
        html += `<button onclick="changePage(${currentPage + 1})">Next →</button>`;
    } else {
        html += `<span></span>`;
    }

    paginationContainer.innerHTML = html;
}

function changePage(page) {
    currentPage = page;
    getTable(currentPage, currentSearch);
}

function cariData() {
    currentSearch = document.getElementById("inputCari").value;
    currentPage = 1; 
    getTable(currentPage, currentSearch);
}

getTable();

// ─── TAB SWITCHING ────────────────────────────────
function switchTab(tabId) {
    document.getElementById('tab-barang').style.display = tabId === 'barang' ? 'block' : 'none';
    document.getElementById('tab-dashboard').style.display = tabId === 'dashboard' ? 'block' : 'none';
    
    document.getElementById('nav-data-barang').classList.toggle('active', tabId === 'barang');
    document.getElementById('nav-dashboard').classList.toggle('active', tabId === 'dashboard');

    const titleEl = document.querySelector('.topbar-title');
    if (titleEl) {
        titleEl.textContent = tabId === 'dashboard' ? 'Laporan Penjualan' : 'Kelola Inventori Barang';
    }

    if (tabId === 'dashboard' && !window.dashboardLoaded) {
        loadDashboardData();
    }
}

// ─── DASHBOARD LOGIC ──────────────────────────────
let dashboardChart = null;

async function loadDashboardData() {
    try {
        const res = await fetch('statistik.php');
        const json = await res.json();

        if (json.status !== 'success') throw new Error(json.message || 'Gagal memuat data');

        const labels = json.labels;
        const values = json.values;

        if (!labels.length) {
            document.getElementById('loading-chart').innerHTML = 'Belum ada data barang';
            return;
        }

        const total = values.reduce((a, b) => a + b, 0);
        const max   = Math.max(...values);
        const min   = Math.min(...values);

        const formatRp = (angka) => 'Rp ' + Number(angka).toLocaleString('id-ID');

        document.getElementById('stat-total-item').textContent = labels.length;
        document.getElementById('stat-harga-total').textContent = formatRp(total);
        document.getElementById('stat-harga-max').textContent = formatRp(max);
        document.getElementById('stat-harga-min').textContent = formatRp(min);

        // Render Chart
        const canvas = document.getElementById('chartBarang');
        document.getElementById('loading-chart').style.display = 'none';
        canvas.style.display = 'block';

        if (dashboardChart) { dashboardChart.destroy(); }

        dashboardChart = new Chart(canvas, {
            type: 'bar',
            data: { 
                labels, 
                datasets: [{
                    label: 'Harga Barang (Rp)',
                    data: values,
                    backgroundColor: 'rgba(26, 115, 232, 0.75)',
                    borderColor: 'rgba(26, 115, 232, 1)',
                    borderWidth: 1,
                    borderRadius: 4
                }] 
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: ctx => ' ' + formatRp(ctx.parsed.y)
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: v => 'Rp ' + v.toLocaleString('id-ID')
                        }
                    }
                }
            }
        });

        window.dashboardLoaded = true;

    } catch (err) {
        document.getElementById('loading-chart').innerHTML = err.message;
    }
}

// ─── GPS & LOKASI ──────────────────────────────
function dapatkanLokasi() {
    if (navigator.geolocation) {
        tampilAlert("Mendapatkan lokasi...", "success");
        navigator.geolocation.getCurrentPosition(
            function (position) {
                document.getElementById('latitude').value = position.coords.latitude;
                document.getElementById('longitude').value = position.coords.longitude;
                tampilAlert("Lokasi berhasil didapatkan!", "success");
            },
            function (error) {
                tampilAlert("Gagal mendapatkan lokasi. Pastikan izin GPS diberikan.", "error");
            }
        );
    } else {
        tampilAlert("Geolocation tidak didukung di browser ini.", "error");
    }
}

// ─── QR SCANNER ────────────────────────────────
let html5QrcodeScanner = null;
let currentQrMode = 'main'; // 'main' = scan barang di tabel, 'form' = scan di form tambah/edit

function bukaModalQrScan(mode) {
    currentQrMode = mode;
    document.getElementById('modalQrScan').style.display = 'flex';
    document.getElementById('qrStatus').style.display = 'none';
    document.getElementById('qrAction').style.display = 'none';
    initMainQrScanner();
}

function closeModalQrScan() {
    document.getElementById('modalQrScan').style.display = 'none';
    if (html5QrcodeScanner) {
        try {
            let state = typeof html5QrcodeScanner.getState === 'function' ? html5QrcodeScanner.getState() : 0;
            if (state === 2 || state === 3) {
                html5QrcodeScanner.stop().then(() => {
                    html5QrcodeScanner.clear();
                }).catch(error => {
                    console.error("Gagal mematikan scanner.", error);
                });
            } else {
                html5QrcodeScanner.clear();
            }
        } catch (error) {
            console.error(error);
        }
    }
}

function pindahKeFormTambah() {
    closeModalQrScan();
    // Buka form tambah barang
    document.getElementById('id_barang').value = "";
    document.getElementById('nama_barang').value = "";
    document.getElementById('harga').value = "";
    document.getElementById('gambar').value = "";
    document.getElementById('latitude').value = "";
    document.getElementById('longitude').value = "";
    // kode_qr sudah terisi dari scan
}

function tampilQrStatus(status, data) {
    const statusEl = document.getElementById('qrStatus');
    const actionEl = document.getElementById('qrAction');
    statusEl.style.display = 'block';
    
    if (status === 'loading') {
        statusEl.style.cssText = 'display:block; background:#f3f4f6; color:#4b5563; border:1px solid #d1d5db;';
        statusEl.innerHTML = 'Memeriksa ke server...';
        actionEl.style.display = 'none';
    } else if (status === 'ditemukan') {
        statusEl.style.cssText = 'display:block; background:#ecfdf5; color:#065f46; border:1px solid #6ee7b7;';
        statusEl.innerHTML = `<strong>Data Ditemukan!</strong><br>Nama: ${data.nama_barang} | Harga: Rp ${Number(data.harga).toLocaleString('id-ID')}`;
        actionEl.style.display = 'none';
    } else if (status === 'tidak_ditemukan') {
        statusEl.style.cssText = 'display:block; background:#fef3c7; color:#92400e; border:1px solid #fcd34d;';
        statusEl.innerHTML = `Barang belum ada di database.`;
        actionEl.style.display = 'block';
    }
}

async function cekQrKeServer(kode_qr) {
    tampilQrStatus('loading');
    
    try {
        const response = await fetch(`${API_URL}get_barang.php?kode_qr=${encodeURIComponent(kode_qr)}`);
        const hasil = await response.json();
        
        if (hasil.status === 'success' && hasil.data.length > 0) {
            // Karena backend memfilter exact match, index 0 adalah data yg dicari
            const barangMatch = hasil.data[0];
            tampilQrStatus('ditemukan', barangMatch);
        } else {
            tampilQrStatus('tidak_ditemukan');
            document.getElementById('kode_qr').value = kode_qr;
        }
    } catch (err) {
        console.error(err);
        tampilAlert("Error menghubungi server.", "error");
    }
}

function initMainQrScanner() {
    if (html5QrcodeScanner) {
        try {
            let state = typeof html5QrcodeScanner.getState === 'function' ? html5QrcodeScanner.getState() : 0;
            if (state === 2 || state === 3) {
                html5QrcodeScanner.stop().then(() => {
                    html5QrcodeScanner.clear();
                    startScannerInternal();
                }).catch(e => {
                    console.error(e);
                    startScannerInternal();
                });
                return;
            } else {
                html5QrcodeScanner.clear();
            }
        } catch (e) {
            console.error(e);
        }
    }
    startScannerInternal();
}

function startScannerInternal() {
    html5QrcodeScanner = new Html5Qrcode("qrReader");
    const config = { fps: 10, qrbox: { width: 250, height: 250 } };

    html5QrcodeScanner.start({ facingMode: "environment" }, config, (decodedText) => {
        // Setelah berhasil scan
        if (currentQrMode === 'form') {
            document.getElementById('kode_qr').value = decodedText;
            closeModalQrScan();
            tampilAlert("Kode QR berhasil disalin ke form.", "success");
        } else {
            // Mode main (gudang)
            html5QrcodeScanner.pause();
            cekQrKeServer(decodedText).finally(() => {
                setTimeout(() => {
                    try {
                        let state = html5QrcodeScanner.getState();
                        if (state === 3) html5QrcodeScanner.resume();
                    } catch(e){}
                }, 3000);
            });
        }
    }, (error) => {
        // scan error sering terjadi jika frame tidak ada QR, diamkan saja
    }).catch(err => {
        let errorMsg = err.toString();
        if (errorMsg.includes("NotAllowedError") || errorMsg.includes("Permission dismissed")) {
            errorMsg = "Akses kamera ditolak atau diabaikan oleh browser. Silakan izinkan akses kamera pada ikon gembok/kamera di address bar browser Anda, lalu muat ulang halaman.";
        } else if (errorMsg.includes("NotFoundError")) {
            errorMsg = "Kamera tidak ditemukan di perangkat ini.";
        }
        document.getElementById('qrReader').innerHTML = `<div style="padding: 2rem 1rem; color: #b91c1c; text-align: center; font-size: 0.9rem;"><strong>Gagal mengakses kamera:</strong><br><br>${errorMsg}</div>`;
    });
}