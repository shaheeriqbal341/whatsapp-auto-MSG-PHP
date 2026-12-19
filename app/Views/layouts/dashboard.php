<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Allied Tajar Dashboard</title>
    <link rel="stylesheet" href="<?= base_url('/css/dashboard.css') ?>">
</head>
<?php $request = service('request'); ?>
<body class="<?= $request->getCookie('theme') ?? 'light' ?>">
    <nav class="navbar">
        <div class="logo">
            <a href="<?= base_url('/') ?>">
                <img src="https://www.alliedtajar.com/assets/images/logo/logo1.png" alt="Allied Tajar" style="height: 40px; vertical-align: middle;">
            </a>
        </div>

        <div class="navbar-actions">
            <div class="theme-toggle">
                <button id="theme-toggle">
                    <span class="theme-icon light">🌙</span>
                    <span class="theme-icon dark">☀️</span>
                </button>
            </div>

            <div id="whatsapp-status" class="status-indicator disconnected">
                <span>WhatsApp Disconnected</span>
            </div>

            <button class="btn btn-gold btn-sm" onclick="openModal('qr-modal')">
                <span>📱</span> Scan QR
            </button>

            <!-- Context-dependent buttons could be injected here or managed by specific views -->
            <div id="view-actions" class="btn-group">
                <?= $this->renderSection('view-actions') ?>
            </div>
        </div>
    </nav>

    <div class="container">
        <?= $this->renderSection('header') ?>
        <?= $this->renderSection('content') ?>
    </div>

    <!-- QR Scan Modal -->
    <div class="modal-overlay" id="qr-modal">
        <div class="modal">
            <div class="modal-header">
                <h3>Scan WhatsApp QR Code</h3>
                <button class="modal-close" onclick="closeModal('qr-modal')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="qr-container">
                    <div id="qr-placeholder" class="loading">
                        <span class="spinner"></span>
                        <p>Generating QR Code...</p>
                    </div>
                    <img id="qr-image" style="display: none; width: 250px; height: 250px;">
                    <p style="margin-top: 1rem;">Open WhatsApp on your phone and scan this code to connect.</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('qr-modal')">Close</button>
            </div>
        </div>
    </div>

    <script src="<?= base_url('/js/dashboard.js') ?>"></script>
</body>
</html>