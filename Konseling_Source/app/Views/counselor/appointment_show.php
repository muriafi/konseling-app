<section class="narrow">
    <a class="back-link" href="/counselor/dashboard">Kembali ke dashboard</a>
    <div class="card">
        <p class="eyebrow">Detail Jadwal</p>
        <h1><?= e($appointment['client_name']) ?></h1>
        <p class="summary-line"><?= format_date($appointment['appointment_date']) ?>, <?= format_time($appointment['start_time']) ?>-<?= format_time($appointment['end_time']) ?></p>
        <dl class="details">
            <div><dt>NRP mahasiswa</dt><dd><?= e($appointment['client_nrp'] ?: '-') ?></dd></div>
            <div><dt>Username mahasiswa</dt><dd><?= e($appointment['client_username']) ?></dd></div>
            <div><dt>Riwayat mahasiswa</dt><dd><a href="/counseling-history?client_id=<?= (int) $appointment['client_id'] ?>">Lihat Riwayat Konseling</a></dd></div>
            <div><dt>Status</dt><dd><span class="badge <?= e($appointment['status']) ?>"><?= e($appointment['status']) ?></span></dd></div>
            <div><dt>Catatan pengajuan</dt><dd><?= e($appointment['request_note'] ?: '-') ?></dd></div>
        </dl>
    </div>

    <form class="card form" method="post" action="/counselor/appointments/note">
        <?= csrf_field() ?>
        <input type="hidden" name="appointment_id" value="<?= (int) $appointment['id'] ?>">
        <h2>Catatan Konseling</h2>
        <?php if (!$canWriteNote): ?>
            <div class="notice">Catatan baru dapat dimasukkan setelah waktu jadwal selesai.</div>
        <?php endif; ?>
        <label>Ringkasan
            <textarea name="summary" rows="7" <?= !$canWriteNote ? 'disabled' : '' ?> required><?= e($appointment['summary']) ?></textarea>
        </label>
        <label>Rekomendasi
            <textarea name="recommendation" rows="5" <?= !$canWriteNote ? 'disabled' : '' ?>><?= e($appointment['recommendation']) ?></textarea>
        </label>
        <button class="button" type="submit" <?= !$canWriteNote ? 'disabled' : '' ?>>Simpan catatan</button>
    </form>
</section>
