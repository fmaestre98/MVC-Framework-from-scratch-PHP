<section>
    <h1><?= e($title ?? 'Create user') ?></h1>
    <form method="post" action="/users" class="stack">
        <?= csrf_field() ?>
        <label>
            Name
            <input type="text" name="name" value="<?= e(old('name')) ?>">
            <?php if ($message = error('name')): ?><span class="error"><?= e($message) ?></span><?php endif; ?>
        </label>
        <label>
            Email
            <input type="email" name="email" value="<?= e(old('email')) ?>">
            <?php if ($message = error('email')): ?><span class="error"><?= e($message) ?></span><?php endif; ?>
        </label>
        <label>
            Password
            <input type="password" name="password">
            <?php if ($message = error('password')): ?><span class="error"><?= e($message) ?></span><?php endif; ?>
        </label>
        <button type="submit">Save</button>
    </form>
</section>
