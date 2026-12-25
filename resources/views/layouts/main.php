<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e($title ?? 'MVC Framework') ?></title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="/">MVC Framework</a>
        <nav>
            <a href="/">Home</a>
            <a href="/about">About</a>
            <a href="/users">Users</a>
            <?php if (\Lib\Session::get('user_id')): ?>
                <a href="/users/create">New user</a>
                <form class="inline-form" method="post" action="/logout">
                    <?= csrf_field() ?>
                    <button type="submit">Logout</button>
                </form>
            <?php else: ?>
                <a href="/login">Login</a>
            <?php endif; ?>
        </nav>
    </header>
    <main class="container">
        <?php if ($status = \Lib\Session::getFlash('status')): ?>
            <p class="flash"><?= e($status) ?></p>
        <?php endif; ?>
        <?= $content ?>
    </main>
</body>
</html>
