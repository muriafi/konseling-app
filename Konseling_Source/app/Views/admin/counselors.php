<section class="section-header">
    <div>
        <p class="eyebrow">Admin</p>
        <h1>Master Konselor</h1>
    </div>
    <a class="button ghost" href="/admin/dashboard">Dashboard</a>
</section>

<?php if ($formMode === 'create'): ?>
<section class="card">
    <form class="form" method="post" action="/admin/counselors">
        <?= csrf_field() ?>
        <h2>Tambah Konselor</h2>
        <label>Nama
            <input name="name" required>
        </label>
        <label>Username
            <input name="username" required>
        </label>
        <label>Password awal
            <input type="password" name="password" minlength="6" required>
        </label>
        <label>Spesialisasi
            <input name="specialization">
        </label>
        <label>Bio
            <textarea name="bio" rows="4"></textarea>
        </label>
        <div class="actions">
            <button class="button" type="submit">Simpan konselor</button>
            <a class="button ghost" href="/admin/counselors">Batal</a>
        </div>
    </form>
</section>
<?php elseif ($formMode === 'edit' && $editingCounselor): ?>
<section class="card">
    <form class="form" method="post" action="/admin/counselors/update">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int) $editingCounselor['id'] ?>">
        <h2>Edit Konselor</h2>
        <label>Nama tampil
            <input name="display_name" value="<?= e($editingCounselor['display_name']) ?>" required>
        </label>
        <label>Spesialisasi
            <input name="specialization" value="<?= e($editingCounselor['specialization']) ?>">
        </label>
        <label>Bio
            <textarea name="bio" rows="4"><?= e($editingCounselor['bio']) ?></textarea>
        </label>
        <label class="checkbox">
            <input type="checkbox" name="is_active" <?= $editingCounselor['is_active'] ? 'checked' : '' ?>>
            Aktif
        </label>
        <div class="actions">
            <button class="button" type="submit">Perbarui konselor</button>
            <a class="button ghost" href="/admin/counselors">Batal</a>
        </div>
    </form>
</section>
<?php endif; ?>

<section class="card">
    <div class="table-head">
        <h2>Daftar Konselor</h2>
        <a class="button small" href="/admin/counselors?form=create">Tambah Konselor</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Spesialisasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($counselors as $counselor): ?>
                <tr>
                    <td>
                        <strong><?= e($counselor['display_name']) ?></strong>
                        <?php if (!empty($counselor['bio'])): ?>
                            <small><?= e($counselor['bio']) ?></small>
                        <?php endif; ?>
                    </td>
                    <td><?= e($counselor['username']) ?></td>
                    <td><?= e($counselor['specialization'] ?: '-') ?></td>
                    <td><?= $counselor['is_active'] ? 'Aktif' : 'Nonaktif' ?></td>
                    <td>
                        <a class="button small ghost" href="/admin/counselors?form=edit&id=<?= (int) $counselor['id'] ?>">Edit</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$counselors): ?>
                <tr><td colspan="5" class="empty">Belum ada konselor.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
