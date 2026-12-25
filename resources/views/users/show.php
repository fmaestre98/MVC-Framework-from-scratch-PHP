<section>
    <h1><?= e($user['name'] ?? 'User') ?></h1>
    <p><?= e($user['email'] ?? '') ?></p>
    <p><a href="/users">Back to users</a></p>
</section>
