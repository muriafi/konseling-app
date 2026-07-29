<section class="section-header">
    <div>
        <p class="eyebrow">Admin</p>
        <h1>Setup Hari Libur</h1>
    </div>
    <a class="button ghost" href="/admin/dashboard">Dashboard</a>
</section>

<section class="grid-two">
    <form class="card form" method="post" action="/admin/holidays">
        <?= csrf_field() ?>
        <h2>Tambah Hari Libur</h2>
        <label>Tanggal
            <input type="date" name="holiday_date" required>
        </label>
        <label>Scope
            <select name="counselor_id">
                <option value="">Semua konselor</option>
                <?php foreach ($counselors as $counselor): ?>
                    <option value="<?= (int) $counselor['id'] ?>"><?= e($counselor['display_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Judul
            <input name="title" required>
        </label>
        <label>Deskripsi
            <textarea name="description" rows="4"></textarea>
        </label>
        <button class="button" type="submit">Simpan hari libur</button>
    </form>

    <div class="card">
        <h2>Daftar Hari Libur</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Tanggal</th><th>Scope</th><th>Judul</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($holidays as $holiday): ?>
                    <tr>
                        <td><?= format_date($holiday['holiday_date']) ?></td>
                        <td><?= e($holiday['counselor_name'] ?: 'Semua') ?></td>
                        <td><?= e($holiday['title']) ?></td>
                        <td>
                            <form method="post" action="/admin/holidays/delete">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int) $holiday['id'] ?>">
                                <button class="link-button danger-text" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$holidays): ?>
                    <tr><td colspan="4" class="empty">Belum ada hari libur.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

