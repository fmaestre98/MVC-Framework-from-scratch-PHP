<section>
    <h1><?= e($title ?? 'Users') ?></h1>
    <?php if (($users ?? []) === []): ?>
        <p>No users yet.</p>
    <?php else: ?>
        <ul class="user-list">
            <?php foreach ($users as $user): ?>
                <li>
                    <a href="/users/<?= e($user['id']) ?>"><?= e($user['name']) ?></a>
                    <span><?= e($user['email']) ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
