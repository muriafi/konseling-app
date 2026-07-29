<section class="section-header">
    <div>
        <p class="eyebrow">Riwayat Konseling</p>
        <h1><?= e($client['name']) ?></h1>
        <p class="muted">NRP <?= e($client['nrp'] ?: '-') ?> · @<?= e($client['username']) ?></p>
    </div>
    <a class="button ghost" href="<?= e($backUrl) ?>">Kembali</a>
</section>

<section class="card">
    <h2>Riwayat Sesi</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Konselor</th>
                    <th>Status</th>
                    <th>Catatan Hasil Konseling</th>
                    <?php if ($viewerRole === 'admin'): ?>
                        <th>Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($appointments as $item): ?>
                <tr>
                    <td><?= format_date($item['appointment_date']) ?></td>
                    <td><?= format_time($item['start_time']) ?>-<?= format_time($item['end_time']) ?></td>
                    <td><?= e($item['counselor_name']) ?></td>
                    <td><span class="badge <?= e($item['status']) ?>"><?= e($item['status']) ?></span></td>
                    <td class="note-cell">
                        <?php if ($item['summary']): ?>
                            <strong>Ringkasan</strong>
                            <p><?= nl2br(e($item['summary'])) ?></p>
                            <?php if ($item['recommendation']): ?>
                                <strong>Rekomendasi</strong>
                                <p><?= nl2br(e($item['recommendation'])) ?></p>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="muted">Belum ada catatan.</span>
                        <?php endif; ?>
                    </td>
                    <?php if ($viewerRole === 'admin'): ?>
                        <td class="action-cell compact">
                            <?php if ($item['status'] === 'active'): ?>
                                <form method="post" action="/admin/appointments/cancel">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="appointment_id" value="<?= (int) $item['id'] ?>">
                                    <input type="hidden" name="client_id" value="<?= (int) $client['id'] ?>">
                                    <input name="admin_note" placeholder="Alasan opsional">
                                    <button class="button small danger" type="submit">Batalkan</button>
                                </form>
                            <?php else: ?>
                                <span class="muted">-</span>
                            <?php endif; ?>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            <?php if (!$appointments): ?>
                <tr><td colspan="<?= $viewerRole === 'admin' ? 6 : 5 ?>" class="empty">Belum ada riwayat konseling.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
