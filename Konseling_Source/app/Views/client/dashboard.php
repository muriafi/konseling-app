<section class="section-header">
    <div>
        <p class="eyebrow">Dashboard Mahasiswa</p>
        <h1>Halo, <?= e($user['name']) ?></h1>
    </div>
    <?php if (!$openAppointment): ?>
        <a class="button" href="/client/appointments/create">Ajukan jadwal</a>
    <?php endif; ?>
</section>

<?php if ($openAppointment): ?>
    <div class="notice">Anda masih memiliki jadwal berstatus <strong><?= e($openAppointment['status']) ?></strong>. Pengajuan baru dapat dibuat setelah jadwal ini selesai, ditolak, atau dibatalkan.</div>
<?php endif; ?>

<section class="card">
    <h2>Riwayat Jadwal</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Konselor</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($appointments as $item): ?>
                <tr>
                    <td><?= format_date($item['appointment_date']) ?></td>
                    <td><?= format_time($item['start_time']) ?>-<?= format_time($item['end_time']) ?></td>
                    <td><?= e($item['counselor_name']) ?></td>
                    <td><span class="badge <?= e($item['status']) ?>"><?= e($item['status']) ?></span></td>
                    <td>
                        <?php if ($item['status'] === 'completed'): ?>
                            <a href="/client/appointments/show?id=<?= (int) $item['id'] ?>">Lihat hasil</a>
                        <?php else: ?>
                            <span class="muted">-</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$appointments): ?>
                <tr><td colspan="5" class="empty">Belum ada jadwal.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
