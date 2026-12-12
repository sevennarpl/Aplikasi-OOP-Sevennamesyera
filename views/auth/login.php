
<section class="login-page">
    <div class="login-container">

        <div class="login-information">
            <div class="login-brand">
                <div class="brand-logo">OS</div>
                <strong>OSIS SMART</strong>
            </div>

            <h1>Selamat Datang!</h1>
            <p>
                Silakan login untuk mengakses sistem pengelolaan
                kegiatan OSIS.
            </p>

            <div class="login-decoration">
                <span>AGENDA</span>
                <span>DOKUMENTASI</span>
                <span>LAPORAN</span>
            </div>
        </div>

        <div class="login-form-container">
            <h2>Login Akun</h2>
            <p>Masukkan username dan password Anda.</p>

            <?php if ($message = getNotice()): ?>
                <div class="alert alert-<?= h($message['type']) ?>">
                    <?= h($message['message']) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= linkTo('login') ?>">
                <input type="hidden" name="_token" value="<?= Auth::token() ?>">

                <div class="form-group">
                    <label>Username</label>
                    <input
                        type="text"
                        name="username"
                        placeholder="Masukkan username"
                        required
                        autocomplete="username">
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                        autocomplete="current-password">
                </div>

                <button type="submit" class="btn-primary btn-login">
                    Login Sekarang
                </button>
            </form>

            <a href="<?= linkTo('home') ?>" class="back-home">
                ← Kembali ke Beranda
            </a>
        </div>

    </div>
</section>
