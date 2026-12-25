<section>
    <h1><?= e($title ?? 'Login') ?></h1>
    <form method="post" action="/login" class="stack">
        <?= csrf_field() ?>
        <label>
            Email
            <input type="email" name="email" value="<?= e(old('email', 'demo@example.com')) ?>">
            <?php if ($message = error('email')): ?><span class="error"><?= e($message) ?></span><?php endif; ?>
        </label>
        <label>
            Password
            <input type="password" name="password">
            <?php if ($message = error('password')): ?><span class="error"><?= e($message) ?></span><?php endif; ?>
        </label>
        <button type="submit">Login</button>
    </form>
</section>
