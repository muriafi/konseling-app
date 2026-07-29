<section class="section-header">
    <div>
        <p class="eyebrow">Dashboard Admin</p>
        <h1>Pengajuan Jadwal</h1>
    </div>
    <div class="actions">
    </div>
</section>

<?php
    $monthStart = new DateTimeImmutable($calendarMonth . '-01');
    $previousMonth = $monthStart->modify('-1 month')->format('Y-m');
    $nextMonth = $monthStart->modify('+1 month')->format('Y-m');
    $daysInMonth = (int) $monthStart->format('t');
    $firstDayIndex = (int) $monthStart->format('N');
    $itemsByDate = [];
    foreach ($calendarAppointments as $appointment) {
        $itemsByDate[$appointment['appointment_date']][] = $appointment;
    }
?>
<section class="card calendar-card">
    <div class="calendar-head">
        <div>
            <p class="eyebrow">Kalender Semua Konselor</p>
            <h2><?= e(format_month_year_id($monthStart)) ?></h2>
        </div>
        <div class="actions">
            <a class="button ghost small" href="/admin/dashboard?month=<?= e($previousMonth) ?>">Sebelumnya</a>
            <a class="button ghost small" href="/admin/dashboard?month=<?= e($nextMonth) ?>">Berikutnya</a>
        </div>
    </div>
    <div class="calendar-grid">
        <?php foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $dayLabel): ?>
            <div class="calendar-weekday"><?= e($dayLabel) ?></div>
        <?php endforeach; ?>
        <?php for ($blank = 1; $blank < $firstDayIndex; $blank++): ?>
            <div class="calendar-day is-empty"></div>
        <?php endfor; ?>
        <?php for ($day = 1; $day <= $daysInMonth; $day++): ?>
            <?php $date = $monthStart->setDate((int) $monthStart->format('Y'), (int) $monthStart->format('m'), $day)->format('Y-m-d'); ?>
            <div class="calendar-day">
                <strong><?= $day ?></strong>
                <div class="calendar-items">
                    <?php foreach ($itemsByDate[$date] ?? [] as $item): ?>
                        <a href="/counseling-history?client_id=<?= (int) $item['client_id'] ?>" class="calendar-item <?= e($item['status']) ?>">
                            <span><?= format_time($item['start_time']) ?> <?= e($item['counselor_name']) ?></span>
                            <small><?= e($item['client_name']) ?> · <?= e($item['status']) ?></small>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endfor; ?>
    </div>
</section>

<section class="card">
    <h2>Menunggu Approval</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Mahasiswa</th>
                    <th>Konselor</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($pendingAppointments as $item): ?>
                <tr>
                    <td>
                        <strong><?= e($item['client_name']) ?></strong>
                        <?php if ($item['request_note']): ?><small><?= e($item['request_note']) ?></small><?php endif; ?>
                    </td>
                    <td><?= e($item['counselor_name']) ?></td>
                    <td><?= format_date($item['appointment_date']) ?></td>
                    <td><?= format_time($item['start_time']) ?>-<?= format_time($item['end_time']) ?></td>
                    <td class="action-cell">
                        <form method="post" action="/admin/appointments/approve">
                            <?= csrf_field() ?>
                            <input type="hidden" name="appointment_id" value="<?= (int) $item['id'] ?>">
                            <input name="admin_note" placeholder="Catatan opsional">
                            <button class="button small" type="submit">Setujui</button>
                        </form>
                        <form method="post" action="/admin/appointments/reject">
                            <?= csrf_field() ?>
                            <input type="hidden" name="appointment_id" value="<?= (int) $item['id'] ?>">
                            <input name="admin_note" placeholder="Alasan penolakan" required>
                            <button class="button small danger" type="submit">Tolak</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$pendingAppointments): ?>
                <tr><td colspan="5" class="empty">Tidak ada pengajuan baru.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
