<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>

<div class="filter-bar">
    <div class="card">
        <div class="card-header">
            <h2>QR Code</h2>
        </div>
        <div class="card-body">
            <div class="qr-container">
                <div id="qr-code" style="text-align: center; padding: 2rem;">
                    <?php if (!empty($qrData)): ?>
                        <img src="<?= esc($qrData) ?>" alt="WhatsApp QR Code" style="max-width: 200px; max-height: 200px;">
                        <p>Scan QR code to connect to WhatsApp</p>
                    <?php else: ?>
                        <p style="color: var(--text-secondary);">Loading QR code...</p>
                    <?php endif; ?>
                </div>
            </div>

            <div style="margin-top: 1.5rem;">
                <button class="btn btn-secondary" onclick="refreshQR()">Refresh QR Code</button>
                <p class="mt-2" style="font-size: 0.875rem; color: var(--text-muted);">
                    Node.js WhatsApp server must be running on port 5000
                </p>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    function refreshQR() {
        fetch('/api/qr-code')
            .then(function(r) { return r.json(); })
            .then(function(res) {
                var qrDiv = document.getElementById('qr-code');
                var statusDiv = document.getElementById('status-indicator');
                if (!statusDiv) {
                    statusDiv = document.createElement('div');
                    statusDiv.id = 'status-indicator';
                    statusDiv.className = 'status-indicator disconnected';
                    statusDiv.innerHTML = '<span></span>Disconnected';
                    qrDiv.parentNode.insertBefore(statusDiv, qrDiv);
                }

                if (res.status === 'connected' || res.status === 'ready') {
                    statusDiv.className = 'status-indicator connected';
                    statusDiv.innerHTML = '<span></span>Connected';
                    qrDiv.innerHTML = '<p>WhatsApp is connected! QR refreshed.</p>';
                } else if (res.qrCode) {
                    qrDiv.innerHTML = '<img src="data:image/png;base64,' + res.qrCode + '" alt="WhatsApp QR Code" style="max-width: 200px; max-height: 200px;">';
                    qrDiv.innerHTML += '<p>Scan QR code to connect to WhatsApp</p>';
                    statusDiv.className = 'status-indicator disconnected';
                    statusDiv.innerHTML = '<span></span>Disconnected';
                } else {
                    qrDiv.innerHTML = '<p>Failed to load QR code</p>';
                    statusDiv.className = 'status-indicator disconnected';
                    statusDiv.innerHTML = '<span></span>Disconnected';
                }
            })
            .catch(function() {
                var qrDiv = document.getElementById('qr-code');
                qrDiv.innerHTML = '<p>Server unreachable</p>';
                var statusDiv = document.getElementById('status-indicator');
                if (statusDiv) {
                    statusDiv.className = 'status-indicator disconnected';
                    statusDiv.innerHTML = '<span></span>Disconnected';
                }
            });
    }

    refreshQR();
    setInterval(refreshQR, 15000);
})();
</script>

<?= $this->endSection() ?>