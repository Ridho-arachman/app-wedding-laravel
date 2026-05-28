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
                    <button type="submit" class="bg-pink-500 text-white px-6 py-2 rounded-full">Cari</button>
                </form>
            </div>

            <!-- Hasil tracking -->
            <div id="trackingResult" class="hidden bg-white rounded-lg shadow p-6"></div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // CSRF token dari meta tag (pastikan layout app.blade.php memiliki meta csrf-token)
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

    document.getElementById('trackingForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const orderNumber = document.getElementById('orderNumber').value.trim();
        if (!orderNumber) return;

        const resultDiv = document.getElementById('trackingResult');
        resultDiv.innerHTML = '<div class="text-center py-4">Memuat...</div>';
        resultDiv.classList.remove('hidden');

        try {
            // Perbaiki URL: gunakan /tracking/{orderNumber} (tanpa /api)
            const res = await fetch(`/tracking/${orderNumber}`);
            const data = await res.json();

            if (!data.order) {
                resultDiv.innerHTML = '<div class="text-red-500 text-center">Pesanan tidak ditemukan</div>';
                return;
            }

            const order = data.order;
            const payments = data.payments || [];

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
                <h2 class="font-bold text-xl mb-4">Detail Pesanan: ${order.order_number}</h2>
                <div class="space-y-3">
                    <div class="flex justify-between"><span class="font-semibold">Nama:</span> ${order.customer_name}</div>
                    <div class="flex justify-between"><span class="font-semibold">Tanggal Acara:</span> ${new Date(order.event_date).toLocaleDateString('id-ID')}</div>
                    <div class="flex justify-between"><span class="font-semibold">Paket:</span> ${order.package_name || order.package_code}</div>
                    <div class="flex justify-between"><span class="font-semibold">Total Harga:</span> Rp ${formatNumber(order.total_price)}</div>
                    <div class="flex justify-between"><span class="font-semibold">Status:</span> ${statusBadge[order.status] || order.status}</div>
                    <div class="flex justify-between"><span class="font-semibold">Total Dibayar:</span> Rp ${formatNumber(order.total_paid || 0)}</div>
                    <div class="flex justify-between"><span class="font-semibold">Sisa:</span> Rp ${formatNumber(order.remaining_payment || order.total_price)}</div>
                </div>
            `;

            // Riwayat pembayaran
            if (payments.length > 0) {
                html += `<h3 class="font-semibold text-lg mt-6 mb-2">Riwayat Pembayaran</h3>
                        <div class="space-y-2">`;
                payments.forEach(p => {
                    html += `<div class="border-l-4 border-pink-500 pl-3 py-1">
                                <div class="flex justify-between text-sm">
                                    <span>${p.type === 'dp' ? 'DP' : p.type === 'installment' ? 'Cicilan' : 'Pelunasan'}</span>
                                    <span>Rp ${formatNumber(p.amount)}</span>
                                </div>
                                <div class="text-xs text-gray-500">${new Date(p.payment_date).toLocaleDateString('id-ID')} - ${p.method}</div>
                            </div>`;
                });
                html += `</div>`;
            }

            // Tombol upload bukti (jika status belum lunas)
            if (order.status !== 'paid' && order.status !== 'completed' && order.status !== 'cancelled') {
                html += `
                    <div class="mt-6 pt-4 border-t">
                        <button onclick="showUploadForm('${order.order_number}')" class="bg-pink-500 text-white px-4 py-2 rounded-full text-sm">Upload Bukti Pembayaran</button>
                    </div>
                `;
            }

            resultDiv.innerHTML = html;
        } catch (err) {
            console.error(err);
            resultDiv.innerHTML = '<div class="text-red-500 text-center">Terjadi kesalahan. Pastikan nomor pesanan benar atau coba lagi nanti.</div>';
        }
    });

    function showUploadForm(orderNumber) {
        const resultDiv = document.getElementById('trackingResult');
        // Buat form upload di bawah hasil
        const uploadFormHtml = `
            <div id="uploadFormContainer" class="mt-4 p-4 bg-gray-100 rounded">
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
        // Hapus container lama jika ada
        const existing = document.getElementById('uploadFormContainer');
        if (existing) existing.remove();
        resultDiv.insertAdjacentHTML('beforeend', uploadFormHtml);

        document.getElementById('uploadForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            try {
                const res = await fetch('/upload-payment', {  // Route tanpa /api
                    method: 'POST',
                    body: formData
                });
                const data = await res.json();
                alert(data.message);
                // Refresh halaman atau reload tracking
                location.reload();
            } catch (err) {
                alert('Gagal mengirim bukti. Coba lagi.');
            }
        });
    }

    function formatNumber(num) {
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }
</script>
@endpush