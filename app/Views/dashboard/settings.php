<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>

<div class="filter-bar">
    <div class="card">
        <div class="card-header">
            <h2>Message Template</h2>
        </div>
        <div class="card-body">
            <form id="template-form">
                <div class="form-group">
                    <label class="form-label">Payout Message Template</label>
                    <textarea class="template-editor" id="template-text" name="template" placeholder="Enter the payout message template..." rows="10"></textarea>
                    <div class="placeholder-hint">
                        <span class="placeholder-tag">{{employee_name}}</span>
                        <span class="placeholder-tag">{{amount}}</span>
                        <span class="placeholder-tag">{{date}}</span>
                    </div>
                    <p class="mt-2" style="font-size: 0.875rem; color: var(--text-secondary);">
                        Default: <em>*Allied Tajar Payout Alert*\n\nAssalam-o-Alaikum {{employee_name}},\n\nAap ko Rs. {{amount}} ka payout receive hua hai.\n\nDate: {{date}}\n\nShukriya,\nAllied Tajar Team</em>
                    </p>
                </div>
                <button type="submit" class="btn btn-primary">Save Template</button>
            </form>

            <div style="margin-top: 1.5rem;">
                <button class="btn btn-secondary" onclick="loadCurrentTemplate()">Load Current Template</button>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    function loadCurrentTemplate() {
        fetch('/api/message-template')
            .then(function(r) { return r.json(); })
            .then(function(res) {
                if (res.template) {
                    var textarea = document.getElementById('template-text');
                    textarea.value = res.template;
                    showAlert('Template loaded successfully!', 'success');
                } else {
                    showAlert(res.error || 'No template found', 'warning');
                }
            })
            .catch(function() { showAlert('Network error', 'danger'); });
    }

    function saveTemplate() {
        var formData = new FormData(document.getElementById('template-form'));
        var template = formData.get('template');

        if (!template || template.trim().length === 0) {
            showAlert('Template is required', 'danger');
            return;
        }

        fetch('/api/message-template', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ template: template })
        })
        .then(function(r) { return r.json(); })
        .then(function(res) {
            if (res.success || res.status === 'updated') {
                showAlert('Template saved successfully!', 'success');
            } else {
                showAlert(res.error || 'Failed to save template', 'danger');
            }
        })
        .catch(function() { showAlert('Network error', 'danger'); });
    }

    var templateBtn = document.querySelector('#template-form + div .btn-secondary');
    if (templateBtn) {
        templateBtn.addEventListener('click', loadCurrentTemplate);
    }

    var saveBtn = document.querySelector('form#template-form button[type="submit"]');
    if (saveBtn) {
        saveBtn.addEventListener('click', function(e) {
            e.preventDefault();
            saveTemplate();
        });
    }
})();
</script>

<?= $this->endSection() ?>