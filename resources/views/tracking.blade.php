@extends('layouts.app')

@section('title', 'Tracking Pesanan - Farisa Wedding Organizer')

@section('content')
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-2xl mx-auto">
            <h1 class="text-3xl font-bold text-center mb-8">Tracking Pesanan</h1>

            <!-- Form cari pesanan -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <form id="trackingForm" class="flex gap-3">
                    <input type="text" id="orderNumber" placeholder="Masukkan nomor pesanan (contoh: WO-2026-0001)" class="flex-1 border rounded px-4 py-2">
                    <button type="submit" id="searchBtn" class="bg-pink-500 text-white px-6 py-2 rounded-full hover:bg-pink-600 transition flex items-center gap-2">
                        <i class="fas fa-search"></i> Cari
                    </button>
                </form>
            </div>

            <!-- Hasil tracking -->
            <div id="trackingResult" class="hidden bg-white rounded-lg shadow p-6"></div>
        </div>
    </div>
</section>

<!-- Toast Notification -->
<div id="toast" class="fixed bottom-5 right-5 z-50 transform transition-all duration-300 translate-y-20 opacity-0">
    <div class="bg-gray-800 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3">
        <i id="toastIcon" class="fas fa-info-circle"></i>
        <span id="toastMessage"></span>
    </div>
</div>
@endsection

@push('styles')
<style>
    .loading-spinner {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 2px solid #f3f3f3;
        border-top: 2px solid #ec489a;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    .btn-loading {
        opacity: 0.7;
        pointer-events: none;
    }
    .fade-enter {
        animation: fadeIn 0.3s ease;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endpush

@push('scripts')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

    // Toast notification function
    function showToast(message, type = 'info') {
        const toast = document.getElementById('toast');
        const toastIcon = document.getElementById('toastIcon');
        const toastMessage = document.getElementById('toastMessage');
        
        toastIcon.className = '';
        if (type === 'success') {
            toastIcon.classList.add('fas', 'fa-check-circle', 'text-green-400');
        } else if (type === 'error') {
            toastIcon.classList.add('fas', 'fa-exclamation-circle', 'text-red-400');
        } else if (type === 'warning') {
            toastIcon.classList.add('fas', 'fa-exclamation-triangle', 'text-yellow-400');
        } else {
            toastIcon.classList.add('fas', 'fa-info-circle', 'text-blue-400');
        }
        
        toastMessage.innerText = message;
        
        toast.classList.remove('translate-y-20', 'opacity-0');
        toast.classList.add('translate-y-0', 'opacity-100');
        
        setTimeout(() => {
            toast.classList.remove('translate-y-0', 'opacity-100');
            toast.classList.add('translate-y-20', 'opacity-0');
        }, 3000);
    }

    function setButtonLoading(btn, isLoading) {
        if (isLoading) {
            btn.classList.add('btn-loading');
            btn.disabled = true;
            const originalHtml = btn.innerHTML;
            btn.setAttribute('data-original-html', originalHtml);
            btn.innerHTML = '<div class="loading-spinner"></div> Memuat...';
        } else {
            btn.classList.remove('btn-loading');
            btn.disabled = false;
            const originalHtml = btn.getAttribute('data-original-html');
            if (originalHtml) btn.innerHTML = originalHtml;
        }
    }

    document.getElementById('trackingForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const orderNumber = document.getElementById('orderNumber').value.trim();
        if (!orderNumber) {
            showToast('Masukkan nomor pesanan terlebih dahulu', 'warning');
            return;
        }

        const searchBtn = document.getElementById('searchBtn');
        setButtonLoading(searchBtn, true);

        const resultDiv = document.getElementById('trackingResult');
        resultDiv.innerHTML = '<div class="text-center py-8"><div class="loading-spinner"></div><p class="mt-2 text-gray-500">Memuat data...</p></div>';
        resultDiv.classList.remove('hidden');

        try {
            const res = await fetch(`/tracking/${encodeURIComponent(orderNumber)}`);
            const data = await res.json();

            if (!data.order) {
                resultDiv.innerHTML = '<div class="text-red-500 text-center py-4">Pesanan tidak ditemukan</div>';
                showToast('Pesanan tidak ditemukan', 'error');
                return;
            }

            const order = data.order;
            const payments = data.payments || [];
            const fitting = data.fitting;

            // Status badge
            const statusBadge = {
                'pending': '<span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-sm">Menunggu DP</span>',
                'dp_paid': '<span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-sm">DP Dibayar</span>',
                'installment': '<span class="bg-orange-100 text-orange-800 px-2 py-1 rounded-full text-sm">Cicilan</span>',
                'paid': '<span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-sm">Lunas</span>',
                'completed': '<span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-sm">Selesai</span>',
                'cancelled': '<span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-sm">Dibatalkan</span>'
            };

            let html = `
                <div class="fade-enter">
                    <h2 class="font-bold text-xl mb-4">Detail Pesanan: ${escapeHtml(order.order_number)}</h2>
                    <div class="space-y-3">
                        <div class="flex justify-between"><span class="font-semibold">Nama:</span> ${escapeHtml(order.customer_name)}</div>
                        <div class="flex justify-between"><span class="font-semibold">Tanggal Acara:</span> ${new Date(order.event_date).toLocaleDateString('id-ID')}</div>
                        <div class="flex justify-between"><span class="font-semibold">Paket:</span> ${escapeHtml(order.package_name || order.package_code)}</div>
                        <div class="flex justify-between"><span class="font-semibold">Total Harga:</span> Rp ${formatNumber(order.total_price)}</div>
                        <div class="flex justify-between"><span class="font-semibold">Status:</span> ${statusBadge[order.status] || order.status}</div>
                        <div class="flex justify-between"><span class="font-semibold">Total Dibayar:</span> Rp ${formatNumber(order.total_paid || 0)}</div>
                        <div class="flex justify-between"><span class="font-semibold">Sisa:</span> Rp ${formatNumber(order.remaining_payment || order.total_price)}</div>
                    </div>
                </div>
            `;

            // Riwayat pembayaran
            if (payments.length > 0) {
                html += `<h3 class="font-semibold text-lg mt-6 mb-2">Riwayat Pembayaran</h3>
                        <div class="space-y-3">`;
                payments.forEach(p => {
                    html += `<div class="border-l-4 border-pink-500 pl-3 py-2 bg-gray-50 rounded">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <span class="font-medium">${escapeHtml(p.type_label)}</span>
                                        <span class="text-xs text-gray-500 ml-2">${p.method.toUpperCase()}</span>
                                    </div>
                                    <span class="font-bold text-pink-600">Rp ${formatNumber(p.amount)}</span>
                                </div>
                                <div class="text-xs text-gray-500 mt-1">
                                    Tanggal: ${p.payment_date ? new Date(p.payment_date).toLocaleDateString('id-ID') : '-'}
                                </div>
                                ${p.proof ? `<div class="mt-1"><a href="${p.proof}" target="_blank" class="text-xs text-blue-500 hover:underline">Lihat Bukti</a></div>` : ''}
                                ${p.notes ? `<div class="text-xs text-gray-400 mt-1">Catatan: ${escapeHtml(p.notes)}</div>` : ''}
                            </div>`;
                });
                html += `</div>`;
            }

            // Fitting section
            html += `<div class="mt-6 pt-4 border-t">`;
            if (fitting) {
                html += `<h3 class="font-semibold text-lg mb-2">Data Fitting</h3>
                        <div class="bg-gray-100 p-3 rounded">
                            <div>Tanggal Fitting: ${new Date(fitting.fitting_date).toLocaleDateString('id-ID')}</div>
                            <div>Jumlah Pakaian: ${fitting.total_clothes}</div>
                            <div>Ukuran: ${escapeHtml(fitting.size)}</div>
                            <div>Warna: ${escapeHtml(fitting.color)}</div>
                            <div>Catatan: ${escapeHtml(fitting.notes || '-')}</div>
                        </div>`;
            } else {
                if (order.can_fitting) {
                    html += `
                        <button onclick="showFittingForm('${order.order_number}')" class="bg-pink-500 text-white px-4 py-2 rounded-full text-sm hover:bg-pink-600 transition">
                            Isi Data Fitting Baju
                        </button>
                        <p class="text-xs text-gray-500 mt-2">Syarat minimal 50% pembayaran sudah terpenuhi. Silakan isi data fitting.</p>
                    `;
                } else {
                    const percent = order.total_paid ? Math.round((order.total_paid / order.total_price) * 100) : 0;
                    html += `
                        <div class="text-gray-500 text-sm">
                            <i class="fas fa-info-circle mr-1"></i> 
                            Fitting baju dapat dilakukan setelah pembayaran mencapai minimal 50% dari total paket.
                            Saat ini total dibayar: <strong>Rp ${formatNumber(order.total_paid || 0)}</strong> (${percent}%)
                        </div>
                    `;
                }
            }
            html += `</div>`;

            // Tombol upload bukti (jika status belum lunas)
            if (order.status !== 'paid' && order.status !== 'completed' && order.status !== 'cancelled') {
                html += `
                    <div class="mt-4 pt-4 border-t">
                        <button onclick="showUploadForm('${order.order_number}')" class="bg-pink-500 text-white px-4 py-2 rounded-full text-sm hover:bg-pink-600 transition">
                            Upload Bukti Pembayaran
                        </button>
                    </div>
                `;
            }

            resultDiv.innerHTML = html;
            showToast('Data pesanan ditemukan', 'success');
        } catch (err) {
            console.error('Fetch error:', err);
            resultDiv.innerHTML = '<div class="text-red-500 text-center py-4">Terjadi kesalahan. Pastikan nomor pesanan benar atau coba lagi nanti.</div>';
            showToast('Gagal memuat data pesanan: ' + err.message, 'error');
        } finally {
            setButtonLoading(searchBtn, false);
        }
    });

    function showFittingForm(orderNumber) {
        const resultDiv = document.getElementById('trackingResult');
        const oldForm = document.getElementById('fittingFormContainer');
        if (oldForm) oldForm.remove();

        const formHtml = `
            <div id="fittingFormContainer" class="mt-4 p-4 bg-gray-100 rounded fade-enter">
                <h3 class="font-semibold mb-2">Form Data Fitting Baju</h3>
                <form id="fittingForm">
                    <input type="hidden" name="order_number" value="${orderNumber}">
                    <input type="hidden" name="_token" value="${csrfToken}">
                    <div class="mb-2">
                        <label class="block text-sm">Tanggal Fitting (rencana)</label>
                        <input type="date" name="fitting_date" class="w-full border rounded px-3 py-1" required>
                    </div>
                    <div class="mb-2">
                        <label class="block text-sm">Jumlah Pakaian</label>
                        <input type="number" name="total_clothes" class="w-full border rounded px-3 py-1" required>
                    </div>
                    <div class="mb-2">
                        <label class="block text-sm">Ukuran Baju</label>
                        <input type="text" name="size" placeholder="Contoh: XL, 42, dll" class="w-full border rounded px-3 py-1" required>
                    </div>
                    <div class="mb-2">
                        <label class="block text-sm">Pilihan Warna</label>
                        <input type="text" name="color" placeholder="Contoh: Putih, Gold" class="w-full border rounded px-3 py-1" required>
                    </div>
                    <div class="mb-2">
                        <label class="block text-sm">Catatan Tambahan</label>
                        <textarea name="notes" rows="2" class="w-full border rounded px-3 py-1"></textarea>
                    </div>
                    <button type="submit" class="bg-green-500 text-white px-4 py-1 rounded text-sm">Simpan Data Fitting</button>
                    <button type="button" onclick="document.getElementById('fittingFormContainer').remove()" class="ml-2 text-gray-500 text-sm">Batal</button>
                </form>
            </div>
        `;
        resultDiv.insertAdjacentHTML('beforeend', formHtml);

        document.getElementById('fittingForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerText;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<div class="loading-spinner"></div> Menyimpan...';

            const formData = new FormData(this);
            try {
                const res = await fetch('/store-fitting', {
                    method: 'POST',
                    body: formData
                });
                const data = await res.json();
                showToast(data.message, data.success ? 'success' : 'error');
                if (data.success) location.reload();
            } catch (err) {
                showToast('Gagal menyimpan data fitting.', 'error');
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        });
    }

    function showUploadForm(orderNumber) {
        const resultDiv = document.getElementById('trackingResult');
        const existing = document.getElementById('uploadFormContainer');
        if (existing) existing.remove();

        const uploadFormHtml = `
            <div id="uploadFormContainer" class="mt-4 p-4 bg-gray-100 rounded fade-enter">
                <h3 class="font-semibold mb-2">Upload Bukti Pembayaran</h3>
                <form id="uploadForm" enctype="multipart/form-data">
                    <input type="hidden" name="order_number" value="${orderNumber}">
                    <input type="hidden" name="_token" value="${csrfToken}">
                    <div class="mb-2">
                        <label class="block text-sm">Jumlah Pembayaran</label>
                        <input type="number" name="amount" class="w-full border rounded px-3 py-1" required>
                    </div>
                    <div class="mb-2">
                        <label class="block text-sm">Metode</label>
                        <select name="method" class="w-full border rounded px-3 py-1">
                            <option value="transfer">Transfer Bank</option>
                            <option value="qris">QRIS</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="block text-sm">Upload Bukti (foto/screenshot)</label>
                        <input type="file" name="proof" accept="image/*" required>
                    </div>
                    <button type="submit" class="bg-green-500 text-white px-4 py-1 rounded text-sm">Kirim Bukti</button>
                    <button type="button" onclick="document.getElementById('uploadFormContainer').remove()" class="ml-2 text-gray-500 text-sm">Batal</button>
                </form>
            </div>
        `;
        resultDiv.insertAdjacentHTML('beforeend', uploadFormHtml);

        document.getElementById('uploadForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerText;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<div class="loading-spinner"></div> Mengirim...';

            const formData = new FormData(this);
            try {
                const res = await fetch('/upload-payment', {
                    method: 'POST',
                    body: formData
                });
                const data = await res.json();
                showToast(data.message, 'success');
                setTimeout(() => location.reload(), 1500);
            } catch (err) {
                showToast('Gagal mengirim bukti. Coba lagi.', 'error');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        });
    }

    function formatNumber(num) {
        if (isNaN(num)) return '0';
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function escapeHtml(str) {
        if (!str) return '';
        return str.replace(/[&<>]/g, function(m) {
            if (m === '&') return '&amp;';
            if (m === '<') return '&lt;';
            if (m === '>') return '&gt;';
            return m;
        });
    }
</script>
@endpush