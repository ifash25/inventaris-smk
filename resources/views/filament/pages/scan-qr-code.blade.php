<x-filament-panels::page>
    <div class="max-w-xl mx-auto space-y-6">
        <div class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow text-center">
            <h2 class="text-lg font-bold mb-2 text-gray-900 dark:text-white">Arahkan Kamera ke QR Code Barang</h2>
            <p class="text-sm text-gray-500 mb-4">Sistem akan otomatis mencari detail barang berdasarkan kode yang terdeteksi.</p>

            <div id="reader" class="overflow-hidden rounded-lg border-2 border-amber-500"></div>

            <div id="scan-result" class="mt-4 p-4 rounded-lg hidden"></div>
        </div>
    </div>

    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script>
        function onScanSuccess(decodedText) {
            const resultDiv = document.getElementById('scan-result');
            resultDiv.classList.remove('hidden');
            resultDiv.className = 'mt-4 p-4 rounded-lg bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200';
            resultDiv.innerHTML = `<strong>Kode Terdeteksi:</strong> ${decodedText}<br><span class='text-xs'>Mencari data barang...</span>`;

            setTimeout(() => {
                const tenantId = window.location.pathname.split('/')[2];
                window.location.href = `/admin/${tenantId}/barangs?tableSearch=${encodeURIComponent(decodedText)}`;
            }, 800);
        }

        let html5QrcodeScanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: { width: 250, height: 250 } }, false);
        html5QrcodeScanner.render(onScanSuccess, () => {});
    </script>
</x-filament-panels::page>
