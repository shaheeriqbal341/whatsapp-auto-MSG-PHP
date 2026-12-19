<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>

<div class="filter-bar">
    <div class="card">
        <div class="card-header">
            <h2>Logout</h2>
        </div>
        <div class="card-body">
            <p>Click the button below to log out of the system.</p>
            <form action="/api/logout" method="POST" style="display: inline-block;">
                <button type="submit" class="btn btn-danger">Logout</button>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>