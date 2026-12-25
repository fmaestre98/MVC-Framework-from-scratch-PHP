<section>
    <h1><?= e($title ?? 'Home') ?></h1>
    <p><?= e($description ?? '') ?></p>
    <?php if (!empty($userId)): ?>
        <p>You are signed in.</p>
    <?php else: ?>
        <p>Sign in with the demo account <code>demo@example.com</code> / <code>password</code>.</p>
    <?php endif; ?>
</section>
