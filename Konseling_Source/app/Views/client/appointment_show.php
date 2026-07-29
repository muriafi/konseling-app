<section class="narrow">
    <a class="back-link" href="/client/dashboard">Kembali ke dashboard</a>
    <div class="card">
        <p class="eyebrow">Hasil Konseling</p>
        <h1><?= format_date($appointment['appointment_date']) ?>, <?= format_time($appointment['start_time']) ?></h1>
        <p class="muted">Konselor: <?= e($appointment['counselor_name']) ?></p>
        <?php if ($appointment['status'] === 'completed' && (int) $appointment['visible_to_client'] === 1): ?>
            <h2>Catatan</h2>
            <p><?= nl2br(e($appointment['summary'])) ?></p>
            <?php if ($appointment['recommendation']): ?>
                <h2>Rekomendasi</h2>
                <p><?= nl2br(e($appointment['recommendation'])) ?></p>
            <?php endif; ?>
        <?php else: ?>
            <div class="notice">Catatan belum tersedia untuk ditampilkan.</div>
        <?php endif; ?>
    </div>
</section>

