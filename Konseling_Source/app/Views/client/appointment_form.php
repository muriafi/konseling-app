<section class="section-header">
    <div>
        <p class="eyebrow">Jadwal Baru</p>
        <h1>Ajukan Waktu Konseling</h1>
    </div>
    <a class="button ghost" href="/client/dashboard">Kembali</a>
</section>

<section class="grid-two">
    <form class="card form" method="get" action="/client/appointments/create">
        <h2>Cek Slot</h2>
        <label>Tanggal
            <input type="date" name="date" value="<?= e($date) ?>" required>
        </label>
        <label>Jam mulai
            <select name="time" required>
                <?php for ($hour = 8; $hour <= 15; $hour++): ?>
                    <?php $slot = sprintf('%02d:00', $hour); ?>
                    <option value="<?= $slot ?>" <?= $time === $slot ? 'selected' : '' ?>><?= $slot ?></option>
                <?php endfor; ?>
            </select>
        </label>
        <button class="button" type="submit">Cari konselor</button>
        <p class="muted">Slot tersedia Senin-Jumat, pukul 08.00-16.00, durasi 1 jam.</p>
    </form>

    <form class="card form" method="post" action="/client/appointments">
        <?= csrf_field() ?>
        <h2>Submit Pengajuan</h2>
        <input type="hidden" name="appointment_date" value="<?= e($date) ?>">
        <input type="hidden" name="start_time" value="<?= e($time) ?>">
        <p class="summary-line"><?= format_date($date) ?>, <?= e($time) ?>-<?= e(date('H:i', strtotime($time . ' +1 hour'))) ?></p>
        <?php if (!$isValidSlot): ?>
            <div class="notice danger">Pilih hari kerja, jam penuh antara 08.00-15.00, dan waktu yang belum lewat.</div>
        <?php elseif (!$availableCounselors): ?>
            <div class="notice">Belum ada konselor tersedia pada slot ini.</div>
        <?php else: ?>
            <label>Konselor
                <select name="counselor_id" required>
                    <?php foreach ($availableCounselors as $counselor): ?>
                        <option value="<?= (int) $counselor['id'] ?>"><?= e($counselor['display_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Catatan pengajuan
                <textarea name="request_note" rows="4"></textarea>
            </label>
            <button class="button" type="submit">Kirim pengajuan</button>
        <?php endif; ?>
    </form>
</section>

