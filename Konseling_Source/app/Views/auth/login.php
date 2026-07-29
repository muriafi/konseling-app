<section class="auth-shell">
    <div class="auth-copy">
        <p class="eyebrow">Selamat datang</p>
        <h1>Masuk ke dashboard konseling.</h1>
        <p>Gunakan akun mahasiswa, admin, atau konselor sesuai role yang diberikan.</p>
    </div>
    <form class="card form" method="post" action="/login">
        <?= csrf_field() ?>
        <label>Username
            <input name="username" autocomplete="username" required>
        </label>
        <label>Password
            <input type="password" name="password" autocomplete="current-password" required>
        </label>
        <button class="button" type="submit">Masuk</button>
        <p class="muted">Belum punya akun? <a href="/register">Daftar sebagai mahasiswa</a>.</p>
    </form>
</section>
