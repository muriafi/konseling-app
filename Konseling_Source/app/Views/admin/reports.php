<section class="section-header">
    <div>
        <p class="eyebrow">Admin</p>
        <h1>Jadwal Konseling</h1>
    </div>
    <div class="actions">
        <a class="button ghost" href="/admin/reports/export/pdf">Export PDF</a>
        <a class="button ghost" href="/admin/reports/export/excel">Export Excel</a>
        <a class="button ghost" href="/admin/dashboard">Dashboard</a>
    </div>
</section>

<section class="report-grid">
    <article class="card report-card">
        <span>Jumlah pendaftar</span>
        <strong><?= (int) $summary['registered'] ?></strong>
    </article>
    <article class="card report-card">
        <span>Pending</span>
        <strong><?= (int) $summary['pending'] ?></strong>
    </article>
    <article class="card report-card">
        <span>Tertangani</span>
        <strong><?= (int) $summary['completed'] ?></strong>
    </article>
    <article class="card report-card">
        <span>Batal</span>
        <strong><?= (int) $summary['cancelled'] ?></strong>
    </article>
</section>

<?php if ($formMode === 'create' || ($formMode === 'edit' && $editingAppointment)): ?>
<?php
    $isEdit = $formMode === 'edit';
    $formAction = $isEdit ? '/admin/reports/update' : '/admin/reports';
    $selectedClientId = $isEdit ? (int) $editingAppointment['client_id'] : 0;
    $selectedCounselorId = $isEdit ? (int) $editingAppointment['counselor_id'] : 0;
    $selectedDate = $isEdit ? $editingAppointment['appointment_date'] : date('Y-m-d');
    $selectedTime = $isEdit ? substr($editingAppointment['start_time'], 0, 5) : '08:00';
    $selectedStatus = $isEdit ? $editingAppointment['status'] : 'active';
?>
<section class="card">
    <form class="form" method="post" action="<?= e($formAction) ?>">
        <?= csrf_field() ?>
        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= (int) $editingAppointment['id'] ?>">
        <?php endif; ?>
        <h2><?= $isEdit ? 'Edit Jadwal' : 'Tambah Jadwal' ?></h2>
        <label>Tanggal
            <input type="date" name="appointment_date" value="<?= e($selectedDate) ?>" required>
        </label>
        <label>Jam mulai
            <select name="start_time" required>
                <?php for ($hour = 8; $hour <= 15; $hour++): ?>
                    <?php $slot = sprintf('%02d:00', $hour); ?>
                    <option value="<?= $slot ?>" <?= $selectedTime === $slot ? 'selected' : '' ?>><?= $slot ?></option>
                <?php endfor; ?>
            </select>
        </label>
        <label>Mahasiswa
            <select name="client_id" required>
                <option value="">Pilih mahasiswa</option>
                <?php foreach ($clients as $client): ?>
                    <option value="<?= (int) $client['id'] ?>" <?= $selectedClientId === (int) $client['id'] ? 'selected' : '' ?>>
                        <?= e($client['name']) ?> (<?= e($client['nrp'] ?: $client['username']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Konselor
            <select name="counselor_id" required>
                <option value="">Pilih konselor</option>
                <?php foreach ($counselors as $counselor): ?>
                    <option value="<?= (int) $counselor['id'] ?>" <?= $selectedCounselorId === (int) $counselor['id'] ? 'selected' : '' ?>>
                        <?= e($counselor['display_name']) ?><?= $counselor['is_active'] ? '' : ' (Nonaktif)' ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Status
            <select name="status" required>
                <?php foreach ($statuses as $status): ?>
                    <option value="<?= e($status) ?>" <?= $selectedStatus === $status ? 'selected' : '' ?>><?= e($status) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <div class="actions">
            <button class="button" type="submit"><?= $isEdit ? 'Perbarui jadwal' : 'Simpan jadwal' ?></button>
            <a class="button ghost" href="/admin/reports">Batal</a>
        </div>
    </form>
</section>
<?php endif; ?>

<section class="card">
    <div class="table-head">
        <h2>Jadwal Konseling</h2>
        <a class="button small" href="/admin/reports?form=create">Tambah Jadwal Konseling</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>NRP</th>
                    <th>Nama Mahasiswa</th>
                    <th>Nama Konselor</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($appointments as $appointment): ?>
                <tr>
                    <td>
                        <?= format_date($appointment['appointment_date']) ?>
                        <small><?= format_time($appointment['start_time']) ?>-<?= format_time($appointment['end_time']) ?></small>
                    </td>
                    <td><?= e($appointment['client_nrp'] ?: '-') ?></td>
                    <td><?= e($appointment['client_name']) ?></td>
                    <td><?= e($appointment['counselor_name']) ?></td>
                    <td><span class="badge <?= e($appointment['status']) ?>"><?= e($appointment['status']) ?></span></td>
                    <td>
                        <a class="button small ghost" href="/admin/reports?form=edit&id=<?= (int) $appointment['id'] ?>">Edit</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$appointments): ?>
                <tr><td colspan="6" class="empty">Belum ada jadwal tercatat.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
