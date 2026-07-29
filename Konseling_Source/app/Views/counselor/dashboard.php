<section class="section-header">
    <div>
        <p class="eyebrow">Dashboard Konselor</p>
        <h1><?= e($counselor['display_name']) ?></h1>
    </div>
</section>

<section class="dashboard-grid">
    <?php
        $groups = [
            'Hari Ini' => $todayAppointments,
            'Sudah Lewat' => $pastAppointments,
            'Akan Datang' => $futureAppointments,
        ];
    ?>
    <?php foreach ($groups as $label => $items): ?>
        <div class="card">
            <h2><?= e($label) ?></h2>
            <div class="stack">
                <?php foreach ($items as $item): ?>
                    <a class="schedule-item" href="/counselor/appointments/show?id=<?= (int) $item['id'] ?>">
                        <span>
                            <strong><?= e($item['client_name']) ?></strong>
                            <small><?= format_date($item['appointment_date']) ?>, <?= format_time($item['start_time']) ?>-<?= format_time($item['end_time']) ?></small>
                        </span>
                        <span class="badge <?= e($item['status']) ?>"><?= e($item['status']) ?></span>
                    </a>
                <?php endforeach; ?>
                <?php if (!$items): ?>
                    <p class="empty">Tidak ada jadwal.</p>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</section>

