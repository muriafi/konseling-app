<section class="section-header">
    <div>
        <p class="eyebrow">Admin</p>
        <h1>Data Mahasiswa</h1>
    </div>
    <a class="button ghost" href="/admin/dashboard">Dashboard</a>
</section>

<?php if ($formMode === 'create'): ?>
<section class="card">
    <form class="form" method="post" action="/admin/clients">
        <?= csrf_field() ?>
        <h2>Tambah Mahasiswa</h2>
        <label>Nama
            <input name="name" placeholder="Nama Mahasiswa" required>
        </label>
        <label>NRP
            <input name="nrp" inputmode="numeric" pattern="\d{8}" maxlength="8" placeholder="NRP" required>
        </label>
        <label>Username
            <input name="username" placeholder="Username Login" required>
        </label>
        <label>Nomor telepon
            <input name="phone" placeholder="Nomor Telepon">
        </label>
        <label>Password awal
            <input type="password" name="password" placeholder="Password Login" minlength="6" required>
        </label>
        <div class="actions">
            <button class="button" type="submit">Simpan Mahasiswa</button>
            <a class="button ghost" href="/admin/clients">Batal</a>
        </div>
    </form>
</section>
<?php elseif ($formMode === 'edit' && $editingClient): ?>
<section class="card">
    <form class="form" method="post" action="/admin/clients/update">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int) $editingClient['id'] ?>">
        <h2>Edit Mahasiswa</h2>
        <label>Nama
            <input name="name" placeholder="Nama Mahasiswa" value="<?= e($editingClient['name']) ?>" required>
        </label>
        <label>NRP
            <input name="nrp" inputmode="numeric" pattern="\d{8}" maxlength="8" placeholder="NRP" value="<?= e($editingClient['nrp']) ?>" required>
        </label>
        <label>Username
            <input name="username" placeholder="Username Login" value="<?= e($editingClient['username']) ?>" required>
        </label>
        <label>Nomor telepon
            <input name="phone" placeholder="Nomor Telepon" value="<?= e($editingClient['phone']) ?>">
        </label>
        <label>Password baru
            <input type="password" name="password" minlength="6" placeholder="Kosongkan jika tidak ingin mengubah password">
        </label>
        <label class="checkbox">
            <input type="checkbox" name="is_active" <?= $editingClient['is_active'] ? 'checked' : '' ?>>
            Aktif
        </label>
        <div class="actions">
            <button class="button" type="submit">Perbarui mahasiswa</button>
            <a class="button ghost" href="/admin/clients">Batal</a>
        </div>
    </form>
</section>
<?php endif; ?>

<section class="card">
    <div class="table-head">
        <h2>Semua Mahasiswa</h2>
        <a class="button small" href="/admin/clients?form=create">Tambah Mahasiswa</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>NRP</th>
                    <th>Username</th>
                    <th>Nomor Telepon</th>
                    <th>Total Jadwal</th>
                    <th>Jadwal Terakhir</th>
                    <th>Status Akun</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($clients as $client): ?>
                <tr>
                    <td>
                        <a href="/counseling-history?client_id=<?= (int) $client['id'] ?>">
                            <strong><?= e($client['name']) ?></strong>
                        </a>
                    </td>
                    <td><?= e($client['nrp'] ?: '-') ?></td>
                    <td><?= e($client['username']) ?></td>
                    <td><?= e($client['phone'] ?: '-') ?></td>
                    <td><?= (int) $client['appointment_count'] ?></td>
                    <td><?= $client['last_appointment_date'] ? format_date($client['last_appointment_date']) : '-' ?></td>
                    <td><?= $client['is_active'] ? 'Aktif' : 'Nonaktif' ?></td>
                    <td>
                        <a class="button small ghost" href="/admin/clients?form=edit&id=<?= (int) $client['id'] ?>">Edit</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$clients): ?>
                <tr><td colspan="8" class="empty">Belum ada mahasiswa.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
