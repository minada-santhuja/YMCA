<!DOCTYPE html>
<html lang="si"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex">
<title>YMCA Admin Login</title><link rel="stylesheet" href="admin.css"></head>
<body class="login"><form method="post" class="card">
<div class="logo">▼ YMCA <span>Admin</span></div>
<?php if (!empty($_SESSION['flash'])): ?><p class="flash"><?= e($_SESSION['flash'][0]) ?></p><?php unset($_SESSION['flash']); endif; ?>
<?php if ($error): ?><p class="flash bad"><?= e($error) ?></p><?php endif; ?>
<input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
<?php if (!$auth): ?>
<p>පළමු වතාවට admin account එක හදන්න. Server එකේ <code>data/setup-code.php</code> file එක open කරලා තියෙන code එක මෙතන දාන්න.</p>
<input type="hidden" name="action" value="setup">
<label class="field"><span>Setup code</span><input name="code" required autocomplete="off"></label>
<label class="field"><span>Username</span><input name="username" value="admin" required></label>
<label class="field"><span>Password (අකුරු 10+)</span><input type="password" name="password" required minlength="10" autocomplete="new-password"></label>
<label class="field"><span>Password නැවත</span><input type="password" name="password2" required minlength="10" autocomplete="new-password"></label>
<button class="primary">Account එක හදන්න</button>
<?php else: ?>
<input type="hidden" name="action" value="login">
<label class="field"><span>Username</span><input name="username" required autocomplete="username"></label>
<label class="field"><span>Password</span><input type="password" name="password" required autocomplete="current-password"></label>
<button class="primary">Login</button>
<?php endif; ?>
</form></body></html>
