<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>

<div class="filter-bar">
    <div class="card" style="flex: 1;">
        <div class="card-header">
            <h2>Send Payout</h2>
        </div>
        <div class="card-body">
            <form id="payout-form" style="margin-bottom: 1.5rem;">
                <div class="form-group">
                    <label class="form-label" for="payout-employee">Employee *</label>
                    <select class="form-select" id="payout-employee" name="employeeId" required>
                        <option value="">Select Employee</option>
                        <?php foreach ($employees as $emp): ?>
                            <option value="<?= esc($emp['id']) ?>" <?= ($emp['id'] == $selectedEmployeeId) ? 'selected' : '' ?>>
                                <?= esc($emp['name']) ?> (<?= esc($emp['whatsapp_number']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="payout-amount">Amount *</label>
                    <input type="number" class="form-input" id="payout-amount" name="amount" min="1" required placeholder="Enter amount">
                </div>
                <button type="submit" class="btn btn-primary">Send Payout</button>
            </form>

            <div class="payout-summary" id="payout-summary" style="display: none;">
                <h4>Payout Details</h4>
                <div class="amount" id="payout-amount-display">Rs. 0</div>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    // Payout form
    var payoutForm = document.getElementById('payout-form');
    if (payoutForm) {
        payoutForm.addEventListener('submit', function(e) {
            e.preventDefault();
            var formData = new FormData(payoutForm);
            var data = {};
            formData.forEach(function(value, key) {
                data[key] = value;
            });

            fetch('/api/send-payout', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                if (res.success) {
                    showAlert('Payout sent successfully!', 'success');
                    document.getElementById('payout-amount').value = '';
                    document.getElementById('payout-summary').style.display = 'none';
                    setTimeout(function() { location.reload(); }, 800);
                } else {
                    showAlert(res.error || 'Failed to send payout', 'danger');
                }
            })
            .catch(function() { showAlert('Network error', 'danger'); });
        });
    }

    // Amount display
    var amountInput = document.getElementById('payout-amount');
    var amountDisplay = document.getElementById('payout-amount-display');
    if (amountInput && amountDisplay) {
        amountInput.addEventListener('input', function() {
            amountDisplay.textContent = 'Rs. ' + number_format(this.value, 0);
        });
    }
})();