<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>

<div class="filter-bar">
    <div class="card" style="flex: 1;">
        <div class="card-header">
            <h2>Transactions</h2>
        </div>
        <div class="card-body">
            <form id="filter-form" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: flex-end; margin-bottom: 1.5rem;">
                <div class="filter-group">
                    <label class="form-label">Search</label>
                    <input type="text" class="form-input" name="search" value="<?= esc($search) ?>" placeholder="Search employee or number">
                </div>
                <div class="filter-group">
                    <label class="form-label">From</label>
                    <input type="date" class="form-input" name="from" value="<?= esc($from) ?>">
                </div>
                <div class="filter-group">
                    <label class="form-label">To</label>
                    <input type="date" class="form-input" name="to" value="<?= esc($to) ?>">
                </div>
                <button type="submit" class="btn btn-secondary">Apply</button>
                <a href="<?= base_url('/transactions') ?>" class="btn btn-secondary">Clear</a>
            </form>

            <div class="table-container">
                <table id="transactions-table">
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