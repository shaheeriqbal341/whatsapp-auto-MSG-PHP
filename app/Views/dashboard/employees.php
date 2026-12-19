<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('view-actions') ?>
    <button class="btn btn-primary" onclick="openModal('add-employee-modal')">
        <span>+</span> Add New Employee
    </button>
    <button class="btn btn-secondary" onclick="openModal('report-modal')">
        <span>📋</span> Report
    </button>
    <button class="btn btn-secondary" onclick="openModal('settings-modal')">
        <span>⚙️</span> Settings
    </button>
<?= $this->endSection() ?>

<?= $this->section('header') ?>
<div class="page-header">
    <h1>Employee Payout Management</h1>
    <p>Manage your employee payouts efficiently and send automated WhatsApp notifications with a single click.</p>
</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-body" style="padding: 0;">
        <div class="table-container">
            <table id="employees-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">SR. NO</th>
                        <th>NAME</th>
                        <th>ROLE</th>
                        <th>WHATSAPP NUMBER</th>
                        <th style="width: 280px;">AMOUNT (RS.) & ACTION</th>
                        <th style="width: 120px; text-align: center;">MANAGE</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($employees)): ?>
                        <?php $i = 1; foreach ($employees as $emp): ?>
                            <tr data-id="<?= esc($emp['id']) ?>">
                                <td><?= $i++ ?></td>
                                <td><?= esc($emp['name']) ?></td>
                                <td><?= esc($emp['role']) ?></td>
                                <td><?= esc($emp['whatsapp_number']) ?></td>
                                <td>
                                    <div class="btn-group" style="width: 100%;">
                                        <input type="number" class="form-input form-input-sm" style="flex: 1; padding: 0.375rem 0.75rem;" placeholder="Amount (RS.)">
                                        <button class="btn btn-primary btn-sm" onclick="sendPayout(<?= esc($emp['id']) ?>, this)">Send</button>
                                    </div>
                                </td>
                                <td style="text-align: center;">
                                    <button class="btn btn-primary btn-sm" style="padding: 0; width: 32px; height: 32px; min-width: 32px; display: inline-flex; align-items: center; justify-content: center;" onclick="editEmployee(<?= esc($emp['id']) ?>, '<?= esc($emp['name']) ?>', '<?= esc($emp['role']) ?>', '<?= esc($emp['whatsapp_number']) ?>')">
                                        <span>✏️</span>
                                    </button>
                                    <button class="btn btn-danger btn-sm" style="padding: 0; width: 32px; height: 32px; min-width: 32px; display: inline-flex; align-items: center; justify-content: center;" onclick="deleteEmployee(<?= esc($emp['id']) ?>, '<?= esc($emp['name']) ?>')">
                                        <span>🗑️</span>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                            <tr>
                                <td colspan="6" class="empty-state">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                    </svg>
                                    <p>No employees found</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Settings Section -->
<div class="modal-overlay" id="settings-modal">
    <div class="modal" style="max-width: 700px;">
        <div class="modal-header">
            <h3>WhatsApp Message Template</h3>
            <button class="modal-close" onclick="closeModal('settings-modal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label class="form-label">Message Template</label>
                <p style="font-size: 0.8125rem; color: var(--text-secondary); margin-bottom: 0.75rem;">
                    Use placeholders: <code style="background: var(--bg-tertiary); padding: 0.125rem 0.375rem; border-radius: var(--radius-sm);">{name}</code> for employee name, <code style="background: var(--bg-tertiary); padding: 0.125rem 0.375rem; border-radius: var(--radius-sm);">{amount}</code> for amount, <code style="background: var(--bg-tertiary); padding: 0.125rem 0.375rem; border-radius: var(--radius-sm);">{date}</code> for current date
                </p>
                <textarea class="form-input" id="message-template" name="template" rows="8" style="font-family: 'Monospace', monospace; resize: vertical;"></textarea>
            </div>

            <hr style="border-color: var(--border-color); margin: 1.5rem 0;">

            <div class="form-group">
                <label class="form-label" for="theme-select">Theme</label>
                <select class="form-select" id="theme-select" onchange="applyTheme(this.value)">
                    <option value="dark">Dark</option>
                    <option value="light">Light</option>
                    <option value="auto">System Default</option>
                </select>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="resetTemplate()">Reset to Default</button>
            <button type="button" class="btn btn-primary" onclick="saveTemplate()">Save Template</button>
        </div>
    </div>
</div>

<!-- Report Section -->
<div class="modal-overlay" id="report-modal">
    <div class="modal" style="max-width: 800px;">
        <div class="modal-header">
            <h3>Payout Report</h3>
            <button class="modal-close" onclick="closeModal('report-modal')">&times;</button>
        </div>
        <div class="modal-body">
            <form id="employee-report-filter-form" style="display: flex; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 1rem; align-items: flex-end;">
                <div style="flex: 1; min-width: 150px;">
                    <label class="form-label" style="font-size: 0.75rem;">Search</label>
                    <input type="text" class="form-input" name="search" placeholder="Search" style="font-size: 0.8rem;">
                </div>
                <div style="min-width: 120px;">
                    <label class="form-label" style="font-size: 0.75rem;">Employee</label>
                    <select class="form-select" name="employee_id" style="font-size: 0.8rem;">
                        <option value="">All</option>
                    </select>
                </div>
                <div style="min-width: 120px;">
                    <label class="form-label" style="font-size: 0.75rem;">From</label>
                    <input type="date" class="form-input" name="from" style="font-size: 0.8rem;">
                </div>
                <div style="min-width: 120px;">
                    <label class="form-label" style="font-size: 0.75rem;">To</label>
                    <input type="date" class="form-input" name="to" style="font-size: 0.8rem;">
                </div>
                <button type="submit" class="btn btn-secondary" style="font-size: 0.75rem; padding: 0.25rem 0.5rem;">Apply</button>
            </form>

            <div class="stats-grid" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.5rem; margin-bottom: 1rem;">
                <div class="card" style="padding: 0.5rem; border-left: 3px solid var(--accent-primary);">
                    <div style="font-size: 0.75rem; color: var(--text-secondary);">Total</div>
                    <div style="font-size: 1.25rem; font-weight: 700;" id="emp-stat-total">0</div>
                </div>
                <div class="card" style="padding: 0.5rem; border-left: 3px solid var(--gold-primary);">
                    <div style="font-size: 0.75rem; color: var(--text-secondary);">Amount</div>
                    <div style="font-size: 1.25rem; font-weight: 700;" id="emp-stat-amount">Rs. 0</div>
                </div>
            </div>

            <div class="table-container">
                <table id="employee-report-table" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Employee</th>
                            <th>WhatsApp</th>
                            <th style="text-align: right;">Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Transactions -->
                    </tbody>
                </table>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeModal('report-modal')">Close</button>
        </div>
    </div>
</div>

<!-- Add Employee Modal -->
<div class="modal-overlay" id="add-employee-modal">
    <div class="modal">
        <div class="modal-header">
            <h3>Add Employee</h3>
            <button class="modal-close" onclick="closeModal('add-employee-modal')">&times;</button>
        </div>
        <form id="add-employee-form">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label" for="add-name">Name *</label>
                    <input type="text" class="form-input" id="add-name" name="name" required placeholder="Enter employee name">
                </div>
                <div class="form-group">
                    <label class="form-label" for="add-role">Role</label>
                    <select class="form-select" id="add-role" name="role">
                        <option value="Employee">Employee</option>
                        <option value="Manager">Manager</option>
                        <option value="Accountant">Accountant</option>
                        <option value="Sales Executive">Sales Executive</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="add-whatsapp">WhatsApp Number *</label>
                    <input type="text" class="form-input" id="add-whatsapp" name="whatsapp_number" required placeholder="e.g., 3001234567">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('add-employee-modal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Add Employee</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Employee Modal -->
<div class="modal-overlay" id="edit-employee-modal">
    <div class="modal">
        <div class="modal-header">
            <h3>Edit Employee</h3>
            <button class="modal-close" onclick="closeModal('edit-employee-modal')">&times;</button>
        </div>
        <form id="edit-employee-form">
            <input type="hidden" id="edit-id" name="id">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label" for="edit-name">Name *</label>
                    <input type="text" class="form-input" id="edit-name" name="name" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="edit-role">Role</label>
                    <select class="form-select" id="edit-role" name="role">
                        <option value="Employee">Employee</option>
                        <option value="Manager">Manager</option>
                        <option value="Accountant">Accountant</option>
                        <option value="Sales Executive">Sales Executive</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="edit-whatsapp">WhatsApp Number *</label>
                    <input type="text" class="form-input" id="edit-whatsapp" name="whatsapp_number" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('edit-employee-modal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
(function() {
    // Add Employee
    var addForm = document.getElementById('add-employee-form');
    if (addForm) {
        addForm.addEventListener('submit', function(e) {
            e.preventDefault();
            var formData = new FormData(addForm);
            var data = {};
            formData.forEach(function(value, key) {
                data[key] = value;
            });
            var submitBtn = addForm.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner"></span> Adding...';

            fetch('/api/employees', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                if (res.success) {
                    showAlert('Employee added successfully!', 'success');
                    closeModal('add-employee-modal');
                    addForm.reset();
                    setTimeout(function() { location.reload(); }, 800);
                } else {
                    showAlert(res.error || 'Failed to add employee', 'danger');
                }
            })
            .catch(function() { showAlert('Network error', 'danger'); })
            .finally(function() {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Add Employee';
            });
        });
    }

    // Edit Employee
    var editForm = document.getElementById('edit-employee-form');
    if (editForm) {
        editForm.addEventListener('submit', function(e) {
            e.preventDefault();
            var formData = new FormData(editForm);
            var data = {};
            formData.forEach(function(value, key) {
                data[key] = value;
            });
            var id = data.id;
            var submitBtn = editForm.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner"></span> Saving...';

            fetch('/api/employees/' + id, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                if (res.success) {
                    showAlert('Employee updated successfully!', 'success');
                    closeModal('edit-employee-modal');
                    setTimeout(function() { location.reload(); }, 800);
                } else {
                    showAlert(res.error || 'Failed to update employee', 'danger');
                }
            })
            .catch(function() { showAlert('Network error', 'danger'); })
            .finally(function() {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Save Changes';
            });
        });
    }

    window.editEmployee = function(id, name, role, whatsapp) {
        document.getElementById('edit-id').value = id;
        document.getElementById('edit-name').value = name;
        document.getElementById('edit-role').value = role;
        document.getElementById('edit-whatsapp').value = whatsapp;
        openModal('edit-employee-modal');
    };

    window.deleteEmployee = function(id, name) {
        if (!confirm('Delete employee "' + name + '"? This will also delete their transactions.')) return;

        fetch('/api/employees/' + id, { method: 'DELETE' })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                if (res.success) {
                    showAlert('Employee deleted successfully!', 'success');
                    setTimeout(function() { location.reload(); }, 800);
                } else {
                    showAlert(res.error || 'Failed to delete employee', 'danger');
                }
            })
            .catch(function() { showAlert('Network error', 'danger'); });
    };

    window.sendPayout = function(id, btn) {
        var row = btn.closest('tr');
        var input = row.querySelector('input[type="number"]');
        var amount = input.value;

        if (!amount || amount <= 0) {
            showAlert('Please enter a valid amount', 'danger');
            return;
        }

        btn.disabled = true;
        btn.innerHTML = '<span class="spinner" style="width:12px; height:12px; border-width:2px;"></span>';

        fetch('/api/send-payout', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ employeeId: id, amount: amount })
        })
        .then(function(r) { return r.json(); })
        .then(function(res) {
            if (res.success) {
                showAlert('Payout sent successfully!', 'success');
                input.value = '';
            } else {
                showAlert(res.error || 'Failed to send payout', 'danger');
            }
        })
        .catch(function() { showAlert('Network error', 'danger'); })
        .finally(function() {
            btn.disabled = false;
            btn.textContent = 'Send';
        });
    };
})();

function toggleReportSection() {
    var section = document.getElementById('report-section');
    if (!section) return;

    if (section.style.display === 'none' || section.style.display === '') {
        section.style.display = 'block';
        loadEmployeeReportStats();
        loadEmployeeTransactions();
    } else {
        section.style.display = 'none';
    }
}

function loadEmployeeReportStats() {
    fetch('/api/report/summary')
        .then(function(r) { return r.json(); })
        .then(function(res) {
            if (res.success && res.data) {
                var d = res.data;
                document.getElementById('emp-stat-total').textContent = d.total_transactions ?? 0;
                document.getElementById('emp-stat-amount').textContent = 'Rs. ' + numberFormat(d.total_amount ?? 0);
            }
        })
        .catch(function() {
            console.error('Failed to load report stats');
            document.getElementById('emp-stat-total').textContent = 0;
            document.getElementById('emp-stat-amount').textContent = 'Rs. 0';
        });
}

function loadEmployeeTransactions() {
    var form = document.getElementById('employee-report-filter-form');
    var params = new URLSearchParams();
    if (form) {
        var formData = new FormData(form);
        formData.forEach(function(value, key) {
            if (value) params.append(key, value);
        });
    }
    fetch('/api/report/summary?' + params.toString())
        .then(function(r) { return r.json(); })
        .then(function(res) {
            if (res.success && res.data) {
                var transactions = res.data.transactions || [];
                var tbody = document.querySelector('#employee-report-table tbody');
                if (!tbody) return;

                tbody.innerHTML = '';
                if (transactions.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="6" class="empty-state"><p>No transactions found</p></td></tr>';
                    return;
                }

                transactions.forEach(function(txn) {
                    var row = document.createElement('tr');
                    var status = txn.status || 'sent';
                    var statusClass = status === 'sent' ? 'badge-success' : (status === 'failed' ? 'badge-danger' : 'badge-warning');
                    row.innerHTML = '<td>' + (txn.sent_at ? txn.sent_at : '-') + '</td>' +
                                    '<td>' + (txn.employee_name ? txn.employee_name : '-') + '</td>' +
                                    '<td>' + (txn.whatsapp_number ? txn.whatsapp_number : '-') + '</td>' +
                                    '<td style="text-align: right;">Rs. ' + numberFormat(txn.amount ?? 0) + '</td>' +
                                    '<td><span class="badge ' + statusClass + '">' + status + '</span></td>' +
                                    '<td>' + (txn.message ? txn.message : '-') + '</td>';
                    tbody.appendChild(row);
                });
            }
        })
        .catch(function() {
            console.error('Failed to load transactions');
            var tbody = document.querySelector('#employee-report-table tbody');
            if (tbody) tbody.innerHTML = '<tr><td colspan="6" class="empty-state"><p>Error loading data</p></td></tr>';
        });
}

// Clear report filters
window.clearReportFilters = function() {
    var form = document.getElementById('employee-report-filter-form');
    if (form) {
        form.reset();
        loadEmployeeTransactions();
    }
};

// Format numbers with commas
function numberFormat(num) {
    if (num === undefined || num === null) return '0';
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
}

// Populate employee dropdown in report filter
function populateEmployeeFilter() {
    fetch('/api/employees')
        .then(function(r) { return r.json(); })
        .then(function(employees) {
            var select = document.querySelector('#employee-report-filter-form select[name="employee_id"]');
            if (!select) return;

            select.innerHTML = '<option value="">All Employees</option>';
            employees.forEach(function(emp) {
                var option = document.createElement('option');
                option.value = emp.id;
                option.textContent = emp.name + ' (' + emp.whatsapp_number + ')';
                select.appendChild(option);
            });
        })
        .catch(function() {
            console.error('Failed to load employees for filter');
        });
}

// Initial load
document.addEventListener('DOMContentLoaded', function() {
    populateEmployeeFilter();

    // Report filter form submit
    var filterForm = document.getElementById('employee-report-filter-form');
    if (filterForm) {
        filterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            loadEmployeeTransactions();
        });
    }

    // Load saved settings
    loadSettings();
});

// Settings functions
function applyTheme(theme) {
    var body = document.body;
    var nextTheme = theme;

    if (theme === 'auto') {
        // Check system preference
        nextTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }

    body.className = nextTheme;
    document.cookie = 'theme=' + nextTheme + '; path=/; max-age=31536000';

    var lightIcon = document.querySelector('.theme-icon.light');
    var darkIcon = document.querySelector('.theme-icon.dark');
    if (lightIcon && darkIcon) {
        if (body.className === 'dark') {
            lightIcon.style.display = 'inline';
            darkIcon.style.display = 'none';
        } else {
            lightIcon.style.display = 'none';
            darkIcon.style.display = 'inline';
        }
    }

    // Update select dropdown
    var select = document.getElementById('theme-select');
    if (select) select.value = theme;
}

function saveSettings() {
    var settings = {
        notify_payout_success: document.getElementById('notify-payout-success').checked,
        notify_payout_failed: document.getElementById('notify-payout-failed').checked,
        notify_whatsapp_disconnect: document.getElementById('notify-whatsapp-disconnect').checked,
        notify_daily_summary: document.getElementById('notify-daily-summary').checked,
        theme: document.getElementById('theme-select').value,
        auto_reconnect: document.getElementById('auto-reconnect').checked,
        reconnect_interval: document.getElementById('reconnect-interval').value
    };

    // Save to localStorage
    localStorage.setItem('user_settings', JSON.stringify(settings));

    // Apply theme immediately
    applyTheme(settings.theme);

    showAlert('Settings saved successfully!', 'success');
}

function resetSettings() {
    // Reset form to defaults
    document.getElementById('notify-payout-success').checked = true;
    document.getElementById('notify-payout-failed').checked = true;
    document.getElementById('notify-whatsapp-disconnect').checked = true;
    document.getElementById('notify-daily-summary').checked = false;
    document.getElementById('theme-select').value = 'dark';
    document.getElementById('auto-reconnect').checked = true;
    document.getElementById('reconnect-interval').value = '30';

    // Save defaults
    saveSettings();
    showAlert('Settings reset to defaults!', 'success');
}

function loadSettings() {
    var saved = localStorage.getItem('user_settings');
    if (!saved) return;

    try {
        var settings = JSON.parse(saved);

        if (settings.notify_payout_success !== undefined) document.getElementById('notify-payout-success').checked = settings.notify_payout_success;
        if (settings.notify_payout_failed !== undefined) document.getElementById('notify-payout-failed').checked = settings.notify_payout_failed;
        if (settings.notify_whatsapp_disconnect !== undefined) document.getElementById('notify-whatsapp-disconnect').checked = settings.notify_whatsapp_disconnect;
        if (settings.notify_daily_summary !== undefined) document.getElementById('notify-daily-summary').checked = settings.notify_daily_summary;
        if (settings.theme) {
            document.getElementById('theme-select').value = settings.theme;
            applyTheme(settings.theme);
        }
        if (settings.auto_reconnect !== undefined) document.getElementById('auto-reconnect').checked = settings.auto_reconnect;
        if (settings.reconnect_interval) document.getElementById('reconnect-interval').value = settings.reconnect_interval;
    } catch (e) {
        console.error('Failed to load settings:', e);
    }
}
</script>

<?= $this->endSection() ?>