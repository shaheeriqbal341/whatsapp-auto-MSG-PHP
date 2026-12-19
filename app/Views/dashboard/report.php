<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('view-actions') ?>
<button class="btn btn-gold" onclick="exportReport('csv')">
    <span>📥</span> Export CSV
</button>
<button class="btn btn-gold" onclick="exportReport('pdf')">
    <span>📄</span> Export PDF
</button>
<?= $this->endSection() ?>

<?= $this->section('header') ?>
<div class="page-header">
    <h1>Payout Report</h1>
    <p>View and export transaction reports with filtering and summary statistics.</p>
</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Summary Cards -->
<div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
    <div class="card stat-card" style="border-left: 4px solid var(--accent);">
        <div class="card-body">
            <div class="stat-label">Total Transactions</div>
            <div class="stat-value" id="stat-total-transactions">0</div>
        </div>
    </div>
    <div class="card stat-card" style="border-left: 4px solid var(--gold);">
        <div class="card-body">
            <div class="stat-label">Total Amount (Rs.)</div>
            <div class="stat-value" id="stat-total-amount">0</div>
        </div>
    </div>
    <div class="card stat-card" style="border-left: 4px solid #3b82f6;">
        <div class="card-body">
            <div class="stat-label">This Month</div>
            <div class="stat-value" id="stat-this-month">0</div>
        </div>
    </div>
    <div class="card stat-card" style="border-left: 4px solid #8b5cf6;">
        <div class="card-body">
            <div class="stat-label">This Month Amount</div>
            <div class="stat-value" id="stat-this-month-amount">0</div>
        </div>
    </div>
    <div class="card stat-card" style="border-left: 4px solid #f59e0b;">
        <div class="card-body">
            <div class="stat-label">Unique Employees</div>
            <div class="stat-value" id="stat-unique-employees">0</div>
        </div>
    </div>
    <div class="card stat-card" style="border-left: 4px solid #ec4899;">
        <div class="card-body">
            <div class="stat-label">Avg. Transaction</div>
            <div class="stat-value" id="stat-avg-transaction">0</div>
        </div>
    </div>
</div>

<!-- Filter Bar -->
<div class="filter-bar">
    <div class="card" style="flex: 1;">
        <div class="card-header">
            <h2>Filters</h2>
        </div>
        <div class="card-body">
            <form id="report-filter-form" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: flex-end; margin-bottom: 1.5rem;">
                <div class="filter-group" style="flex: 1; min-width: 200px;">
                    <label class="form-label">Search</label>
                    <input type="text" class="form-input" name="search" value="<?= esc($search ?? '') ?>" placeholder="Search employee or number">
                </div>
                <div class="filter-group" style="min-width: 150px;">
                    <label class="form-label">Employee</label>
                    <select class="form-select" name="employee_id">
                        <option value="">All Employees</option>
                        <?php if (!empty($employees)): ?>
                            <?php foreach ($employees as $emp): ?>
                                <option value="<?= esc($emp['id']) ?>" <?= (isset($employee_id) && $employee_id == $emp['id']) ? 'selected' : '' ?>>
                                    <?= esc($emp['name']) ?> (<?= esc($emp['whatsapp_number']) ?>)
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="filter-group" style="min-width: 150px;">
                    <label class="form-label">From</label>
                    <input type="date" class="form-input" name="from" value="<?= esc($from ?? '') ?>">
                </div>
                <div class="filter-group" style="min-width: 150px;">
                    <label class="form-label">To</label>
                    <input type="date" class="form-input" name="to" value="<?= esc($to ?? '') ?>">
                </div>
                <button type="submit" class="btn btn-secondary">Apply Filters</button>
                <a href="<?= base_url('/report') ?>" class="btn btn-secondary">Clear</a>
            </form>

            <div class="table-container">
                <table id="report-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Employee</th>
                            <th>WhatsApp</th>
                            <th>Amount</th>
                            <th>Message</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($transactions)): ?>
                            <?php foreach ($transactions as $txn): ?>
                                <tr>
                                    <td><?= esc($txn['sent_at'] ?? '-') ?></td>
                                    <td><?= esc($txn['employee_name'] ?? '-') ?></td>
                                    <td><?= esc($txn['whatsapp_number'] ?? '-') ?></td>
                                    <td><strong>Rs. <?= number_format($txn['amount'], 0) ?></strong></td>
                                    <td><?= esc($txn['message'] ?? '-') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="empty-state">
                                    <p>No transactions found</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<script>
(function() {
    // Load summary stats on page load
    loadSummaryStats();

    // Handle filter form submission
    var filterForm = document.getElementById('report-filter-form');
    if (filterForm) {
        filterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            var formData = new FormData(filterForm);
            var params = new URLSearchParams();
            formData.forEach(function(value, key) {
                if (value) params.append(key, value);
            });
            window.location.href = '/report?' + params.toString();
        });
    }

    function loadSummaryStats() {
        var params = new URLSearchParams(window.location.search);
        fetch('/api/report/summary?' + params.toString())
            .then(function(r) { return r.json(); })
            .then(function(res) {
                if (res.success && res.data) {
                    var d = res.data;
                    document.getElementById('stat-total-transactions').textContent = d.total_transactions ?? 0;
                    document.getElementById('stat-total-amount').textContent = 'Rs. ' + numberFormat(d.total_amount ?? 0);
                    document.getElementById('stat-this-month').textContent = d.this_month_transactions ?? 0;
                    document.getElementById('stat-this-month-amount').textContent = 'Rs. ' + numberFormat(d.this_month_amount ?? 0);
                    document.getElementById('stat-unique-employees').textContent = d.unique_employees ?? 0;
                    document.getElementById('stat-avg-transaction').textContent = 'Rs. ' + numberFormat(d.avg_transaction ?? 0);
                }
            })
            .catch(function() {
                console.error('Failed to load summary stats');
            });
    }

    function numberFormat(num) {
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    }

    window.exportReport = function(format) {
        var params = new URLSearchParams(window.location.search);
        params.append('format', format);

        var url = '/api/report/export?' + params.toString();

        // Create a temporary link to trigger download
        var a = document.createElement('a');
        a.href = url;
        a.style.display = 'none';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);

        showAlert('Exporting ' + format.toUpperCase() + '...', 'success');
    };
})();
</script>