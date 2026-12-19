// Theme persistence
(function () {
    var themeToggle = document.getElementById('theme-toggle');
    var body = document.body;
    var storedTheme = document.cookie.replace(/(?:(?:^|.*;\s*)theme\s*\=\s*([^;]*).*$)|^.*$/, '$1');

    function setTheme(theme) {
        body.className = theme;
        if (theme === 'light') {
            document.cookie = 'theme=light; path=/; max-age=31536000';
        } else {
            document.cookie = 'theme=dark; path=/; max-age=31536000';
        }
        updateIcons();
    }

    function updateIcons() {
        var lightIcon = document.querySelector('.theme-icon.light');
        var darkIcon = document.querySelector('.theme-icon.dark');
        if (!lightIcon || !darkIcon) return;
        if (body.className === 'dark') {
            lightIcon.style.display = 'inline';
            darkIcon.style.display = 'none';
        } else {
            lightIcon.style.display = 'none';
            darkIcon.style.display = 'inline';
        }
    }

    if (themeToggle) {
        themeToggle.addEventListener('click', function () {
            var next = body.className === 'dark' ? 'light' : 'dark';
            setTheme(next);
        });
    }

    // Initialize theme from cookie or default to dark
    if (storedTheme && (storedTheme === 'light' || storedTheme === 'dark')) {
        setTheme(storedTheme);
    } else {
        // Default to dark theme
        body.className = 'dark';
        updateIcons();
    }
})();

// WhatsApp status and QR button management
(function () {
    var qrBtn = document.querySelector('button[onclick="openModal(\'qr-modal\')"]');
    var statusEl = document.getElementById('whatsapp-status');
    var statusText = statusEl ? statusEl.querySelector('span') : null;

    function updateWhatsAppUI(connected) {
        // Update status indicator
        if (statusEl && statusText) {
            if (connected) {
                statusEl.className = 'status-indicator connected';
                statusText.textContent = 'WhatsApp Connected';
            } else {
                statusEl.className = 'status-indicator disconnected';
                statusText.textContent = 'WhatsApp Disconnected';
            }
        }

        // Update QR/Logout button
        if (qrBtn) {
            if (connected) {
                qrBtn.innerHTML = '<span>🚪</span> Logout';
                qrBtn.onclick = function() { logoutWhatsApp(); };
            } else {
                qrBtn.innerHTML = '<span>📱</span> Scan QR';
                qrBtn.onclick = function() { openModal('qr-modal'); };
            }
        }
    }

    function checkWhatsAppStatus() {
        fetch('/api/whatsapp-status')
            .then(function(r) { return r.json(); })
            .then(function(res) {
                updateWhatsAppUI(res.connected === true);
            })
            .catch(function() {
                updateWhatsAppUI(false);
            });
    }

    window.logoutWhatsApp = function() {
        fetch('/api/logout', { method: 'POST' })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                if (res.success) {
                    showAlert('Logged out successfully. Scan QR to reconnect.', 'success');
                    updateWhatsAppUI(false);
                    // Refresh QR code in modal if open
                    var qrModal = document.getElementById('qr-modal');
                    if (qrModal && qrModal.classList.contains('active')) {
                        refreshQR();
                    }
                } else {
                    showAlert(res.error || 'Failed to logout', 'danger');
                }
            })
            .catch(function() { showAlert('Network error', 'danger'); });
    };

    // Initial check and periodic updates
    checkWhatsAppStatus();
    setInterval(checkWhatsAppStatus, 10000); // Check every 10 seconds
})();

// Navbar mobile toggle
(function () {
    var toggleBtn = document.getElementById('theme-toggle');
    var menu = document.getElementById('navbar-menu');
    var mobileToggle = document.createElement('button');
    mobileToggle.type = 'button';
    mobileToggle.className = 'btn-mobile-toggle';
    mobileToggle.innerHTML = '<span class="hamburger"></span>';
    mobileToggle.style.display = 'none';

    var navbar = document.querySelector('.navbar');
    var logo = document.querySelector('.logo');

    if (window.innerWidth <= 768 && navbar && logo) {
        mobileToggle.style.display = 'inline-flex';
        navbar.insertBefore(mobileToggle, logo.nextSibling);

        mobileToggle.addEventListener('click', function () {
            menu.classList.toggle('active');
        });
    }
})();

// Generic helpers
function showAlert(message, type) {
    var container = document.querySelector('.container');
    if (!container) return;
    var alert = document.createElement('div');
    alert.className = 'alert alert-' + type;
    alert.innerHTML =
        '<span>' + escapeHtml(message) + '</span>' +
        '<button class="alert-dismiss" onclick="this.parentElement.remove()">&times;</button>';
    container.insertBefore(alert, container.firstChild);
    setTimeout(function () { alert.remove(); }, 5000);
}

function escapeHtml(text) {
    var div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function openModal(id) {
    var el = document.getElementById(id);
    if (el) {
        el.classList.add('active');
        if (id === 'qr-modal') {
            refreshQR();
        } else if (id === 'report-modal') {
            loadEmployeeReportStats();
            loadEmployeeTransactions();
        } else if (id === 'settings-modal') {
            loadMessageTemplate();
        }
    }
}

function refreshQR() {
    var img = document.getElementById('qr-image');
    var placeholder = document.getElementById('qr-placeholder');
    if (!img || !placeholder) return;

    img.style.display = 'none';
    placeholder.style.display = 'flex';

    fetch('/api/qr-code')
        .then(function(r) { return r.json(); })
        .then(function(res) {
            if (res.qrCode) {
                img.src = res.qrCode;
                img.style.display = 'block';
                placeholder.style.display = 'none';
            } else if (res.connected) {
                placeholder.innerHTML = '<span class="badge badge-success">Connected</span>';
            } else {
                placeholder.innerHTML = '<p>Error generating QR</p>';
            }
        })
        .catch(function() {
            placeholder.innerHTML = '<p>Connection Error</p>';
        });
}

function closeModal(id) {
    var el = document.getElementById(id);
    if (el) el.classList.remove('active');
}

document.querySelectorAll('.modal-overlay').forEach(function (overlay) {
    overlay.addEventListener('click', function (e) {
        if (e.target === overlay) {
            overlay.classList.remove('active');
        }
    });
});

// Load report data when modal opens
window.loadReportData = function() {
    loadEmployeeReportStats();
    loadEmployeeTransactions();
};

// Load employee report stats
function loadEmployeeReportStats() {
    fetch('/api/report/summary')
        .then(function(r) { return r.json(); })
        .then(function(res) {
            if (res.success && res.data) {
                var d = res.data;
                document.getElementById('emp-stat-total').textContent = d.total_transactions || 0;
                document.getElementById('emp-stat-amount').textContent = 'Rs. ' + numberFormat(d.total_amount || 0);
            }
        })
        .catch(function() {
            document.getElementById('emp-stat-total').textContent = 0;
            document.getElementById('emp-stat-amount').textContent = 'Rs. 0';
        });
}

// Load employee transactions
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
                    tbody.innerHTML = '<tr><td colspan="5" style="text-align: center; color: var(--text-muted);">No transactions found</td></tr>';
                    return;
                }

                transactions.forEach(function(txn) {
                    var row = document.createElement('tr');
                    var status = txn.status || 'sent';
                    var statusClass = status === 'sent' ? 'badge-success' : (status === 'failed' ? 'badge-danger' : 'badge-warning');
                    row.innerHTML = '<td>' + (txn.sent_at ? txn.sent_at : '-') + '</td>' +
                                    '<td>' + (txn.employee_name ? txn.employee_name : '-') + '</td>' +
                                    '<td>' + (txn.whatsapp_number ? txn.whatsapp_number : '-') + '</td>' +
                                    '<td style="text-align: right;">Rs. ' + numberFormat(txn.amount || 0) + '</td>' +
                                    '<td><span class="badge ' + statusClass + '">' + status + '</span></td>';
                    tbody.appendChild(row);
                });
            }
        })
        .catch(function() {
            var tbody = document.querySelector('#employee-report-table tbody');
            if (tbody) tbody.innerHTML = '<tr><td colspan="5" style="text-align: center; color: var(--text-muted);">Error loading data</td></tr>';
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

            select.innerHTML = '<option value="">All</option>';
            employees.forEach(function(emp) {
                var option = document.createElement('option');
                option.value = emp.id;
                option.textContent = emp.name + ' (' + emp.whatsapp_number + ')';
                select.appendChild(option);
            });
        })
        .catch(function() {
            console.error('Failed to load employees');
        });
}

// Settings functions
window.applyTheme = function(theme) {
    var body = document.body;
    var nextTheme = theme;

    if (theme === 'auto') {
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

    var select = document.getElementById('theme-select');
    if (select) select.value = theme;
};

// Load message template when settings modal opens
window.loadMessageTemplate = function() {
    fetch('/api/message-template')
        .then(function(r) { return r.json(); })
        .then(function(res) {
            if (res.success && res.template) {
                document.getElementById('message-template').value = res.template;
            } else if (res.template) {
                document.getElementById('message-template').value = res.template;
            }
        })
        .catch(function() {
            console.error('Failed to load message template');
        });
};

window.saveTemplate = function() {
    var template = document.getElementById('message-template').value;
    if (!template.trim()) {
        showAlert('Template cannot be empty', 'danger');
        return;
    }

    fetch('/api/message-template', {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ template: template })
    })
    .then(function(r) { return r.json(); })
    .then(function(res) {
        if (res.success) {
            showAlert('Template saved successfully!', 'success');
        } else {
            showAlert(res.error || 'Failed to save template', 'danger');
        }
    })
    .catch(function() {
        showAlert('Network error', 'danger');
    });
};

window.resetTemplate = function() {
    var defaultTemplate = "*Allied Tajar Payout Alert*\n\n"
        + "Assalam-o-Alaikum {name},\n\n"
        + "Aap ko Rs. {amount} ka payout receive hua hai.\n\n"
        + "Date: {date}\n\n"
        + "Shukriya,\nAllied Tajar Team";

    document.getElementById('message-template').value = defaultTemplate;
    saveTemplate();
};