<section class="section-header">
    <div>
        <p class="eyebrow">Akun Saya</p>
        <h1>Profile</h1>
    </div>
    <a class="button ghost" href="/<?= e($_SESSION['user']['role']) ?>/dashboard">Dashboard</a>
</section>

<section class="profile-shell">
    <form class="card form" method="post" action="/profile">
        <?= csrf_field() ?>
        <h2>Ubah Data Akun</h2>
        <label>Nama
            <input name="name" value="<?= e($user['name'] ?? '') ?>" required>
        </label>
        <label>Nomor Telepon
            <input name="phone" value="<?= e($user['phone'] ?? '') ?>" inputmode="tel" autocomplete="tel" placeholder="Contoh: 081234567890">
        </label>
        <label>Username
            <input value="<?= e($user['username'] ?? '') ?>" disabled>
        </label>
        <label>Password baru
            <input type="password" name="password" minlength="6" autocomplete="new-password">
        </label>
        <label>Konfirmasi password baru
            <input type="password" name="password_confirmation" minlength="6" autocomplete="new-password">
        </label>
        <button class="button" type="submit">Simpan perubahan</button>
        <p class="muted">Kosongkan password baru jika hanya ingin mengubah nama atau nomor telepon.</p>
    </form>

    <aside class="profile-note">
        <span class="panel-label">Keamanan akun</span>
        <strong>Gunakan password yang mudah diingat namun tidak mudah ditebak.</strong>
        <p>Password tidak ditampilkan kembali dan disimpan dalam bentuk hash.</p>
    </aside>
</section>
