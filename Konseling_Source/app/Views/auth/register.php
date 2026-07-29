<section class="auth-shell">
    <div class="auth-copy">
        <p class="eyebrow">Akun mahasiswa</p>
        <h1>Daftar cepat dengan data sederhana.</h1>
        <p>Cukup isi nama, NRP, username, dan password. Setelah masuk, Anda bisa mengajukan jadwal konseling.</p>
    </div>
    <form class="card form" method="post" action="/register">
        <?= csrf_field() ?>
        <label>Nama
            <input name="name" autocomplete="name" placeholder="Nama Mahasiswa" required>
        </label>
        <label>NRP
            <input name="nrp" inputmode="numeric" pattern="\d{8}" maxlength="8" placeholder="NRP" required>
        </label>
        <label>Username
            <input name="username" autocomplete="username" placeholder="Username Login" required>
        </label>
        <label>Password
            <input type="password" name="password" autocomplete="new-password" placeholder="Password Login" minlength="6" required>
        </label>
        <button class="button" type="submit">Buat akun</button>
        <p class="muted">Sudah punya akun? <a href="/login">Masuk</a>.</p>
    </form>
</section>
