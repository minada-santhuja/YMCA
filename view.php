<?php $c = content(); $inbox = store_read('inbox'); $csrf = '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
$nav = ['home' => '🏁 Dashboard', 'inbox' => '📥 Contact & RSVP'] + array_map(fn($s) => $s[0], schema()) + ['backup' => '💾 Backup', 'account' => '🔐 Account']; ?>
<!DOCTYPE html>
<html lang="si"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex">
<title><?= e($nav[$page]) ?> · YMCA Admin</title><link rel="stylesheet" href="admin.css"></head><body>
<header class="top"><button type="button" id="menuBtn" aria-label="Menu">☰</button><div class="logo">▼ YMCA <span>Admin</span></div>
<a href="../index.php" target="_blank" rel="noopener">Website බලන්න ↗</a>
<form method="post"><?= $csrf ?><input type="hidden" name="action" value="logout"><button>Logout</button></form></header>
<div class="wrap">
<nav id="side"><?php foreach ($nav as $k => $label): ?><a href="?page=<?= e($k) ?>"<?= $k === $page ? ' class="on"' : '' ?>><?= e($label) ?></a><?php endforeach; ?></nav>
<main>
<h1><?= e($nav[$page]) ?></h1>
<?php if (!empty($_SESSION['flash'])): [$m, $bad] = $_SESSION['flash']; unset($_SESSION['flash']); ?><p class="flash<?= $bad ? ' bad' : '' ?>" role="status"><?= e($m) ?></p><?php endif; ?>

<?php if ($page === 'home'): ?>
<div class="stats">
<?php foreach ([['inbox', count(array_filter($inbox, fn($r) => in_array($r['type'], ['contact', 'membership'], true))), 'Contact messages'],
    ['inbox', count(array_filter($inbox, fn($r) => $r['type'] === 'rsvp')), 'Event RSVPs'],
    ['programs', count($c['programs']), 'Programs'], ['blog', count($c['stories']), 'Blog stories'], ['events', count($c['events']), 'Events']] as [$to, $num, $l]): ?>
<a class="card" href="?page=<?= $to ?>"><b><?= $num ?></b><span><?= e($l) ?></span></a>
<?php endforeach; ?></div>
<div class="card"><h2>අලුත්ම submissions</h2>
<?php if (!$inbox): ?><p>තවම submissions නැහැ. Website එකේ form එකක් පුරවපු ගමන් මෙතන පෙනෙයි.</p><?php endif; ?>
<?php foreach (array_slice($inbox, 0, 5) as $r): ?><p><b><?= e($r['name']) ?></b> · <?= e($r['phone']) ?> · <?= e($r['type'] === 'rsvp' ? ($r['event'] ?? '') : (($r['interest'] ?? '') ?: ($r['message'] ?? ''))) ?> <small><?= e($r['date']) ?></small></p><?php endforeach; ?></div>

<?php elseif ($page === 'inbox'): ?>
<div class="bar"><form method="post"><?= $csrf ?><input type="hidden" name="action" value="export"><button class="primary">⬇ Excel (CSV) download</button></form>
<input type="search" id="search" placeholder="නම, phone, event සොයන්න..."></div>
<?php if (!$inbox): ?><div class="card">තවම submissions නැහැ.</div><?php endif; ?>
<?php foreach ($inbox as $r): ?>
<div class="card entry"><div><span class="tag <?= e($r['type']) ?>"><?= $r['type'] === 'rsvp' ? 'RSVP' : ($r['type'] === 'contact' ? 'Contact' : 'Membership') ?></span> <small><?= e($r['date']) ?></small>
<h3><?= e($r['name']) ?></h3><p><a href="tel:<?= e($r['phone']) ?>"><?= e($r['phone']) ?></a></p>
<?php foreach (['event' => 'Event', 'email' => 'Email', 'village' => 'Village', 'interest' => 'Subject', 'message' => 'Message'] as $k => $l): if (!empty($r[$k])): ?><p><b><?= $l ?>:</b> <?= $k === 'email' ? '<a href="mailto:' . e($r[$k]) . '">' . e($r[$k]) . '</a>' : nl2br(e($r[$k])) ?></p><?php endif; endforeach; ?></div>
<form method="post" data-confirm="මේ entry එක මකන්නද?"><?= $csrf ?><input type="hidden" name="action" value="delete_entry"><input type="hidden" name="id" value="<?= e($r['id']) ?>"><button class="danger">මකන්න</button></form></div>
<?php endforeach; ?>

<?php elseif ($page === 'backup'): ?>
<div class="card"><h2>Backup download</h2><p>Website content එකේ copy එකක් computer එකට ගන්න. (Upload කළ photos <code>uploads/</code> folder එකෙන් වෙනම copy කරන්න.)</p>
<form method="post"><?= $csrf ?><input type="hidden" name="action" value="download"><button class="primary">⬇ Download</button></form></div>
<div class="card"><h2>Backup file එකකින් restore</h2><form method="post" enctype="multipart/form-data" data-confirm="දැනට තියෙන content එක මේ backup එකෙන් replace කරන්නද?"><?= $csrf ?><input type="hidden" name="action" value="restore_file"><input type="file" name="backup" accept=".json" required> <button>Restore</button></form></div>
<div class="card"><h2>Version history (අන්තිම save 30)</h2>
<?php $files = glob(DATA . '/backup-*.php'); rsort($files); if (!$files) echo '<p>තවම history නැහැ.</p>';
foreach ($files as $f): $n = basename($f, '.php'); $d = DateTime::createFromFormat('Ymd-His', substr($n, 7, 15)); ?>
<form method="post" class="version" data-confirm="මේ වෙලාවට කලින් තිබුණු version එකට යන්නද?"><?= $csrf ?><input type="hidden" name="action" value="restore_version"><input type="hidden" name="name" value="<?= e($n) ?>"><span><?= e($d ? $d->format('Y-m-d H:i:s') : $n) ?> ට කළ save එකට පෙර</span><button>Restore</button></form>
<?php endforeach; ?></div>

<?php elseif ($page === 'account'): ?>
<form method="post" class="card"><?= $csrf ?><input type="hidden" name="action" value="password">
<label class="field"><span>Username</span><input name="username" value="<?= e($auth['user']) ?>" required></label>
<label class="field"><span>දැනට තියෙන password</span><input type="password" name="current" required autocomplete="current-password"></label>
<label class="field"><span>අලුත් password (අකුරු 10+)</span><input type="password" name="password" required minlength="10" autocomplete="new-password"></label>
<label class="field"><span>අලුත් password නැවත</span><input type="password" name="password2" required minlength="10" autocomplete="new-password"></label>
<button class="primary">වෙනස් කරන්න</button></form>

<?php else: ?>
<form method="post" id="editor" action="?page=<?= e($page) ?>"><?= $csrf ?><input type="hidden" name="action" value="save">
<?php foreach (schema()[$page][1] as $field): [$key, $label, $type, $opt] = $field;
  if ($type !== 'list') { echo "<div class='card slim'>"; render_field($field, $c[$key] ?? '', "f[$key]", $c); echo '</div>'; continue; } ?>
<section class="list" data-next="<?= count($c[$key]) ?>"><h2><?= e($label) ?></h2><div class="rows">
<?php foreach (array_values($c[$key]) as $i => $row) render_row($opt, $row, "f[$key][$i]", $c); ?></div>
<?php if (empty($opt['fixed'])): ?><template><?php render_row($opt, [], "f[$key][__i__]", $c); ?></template><button type="button" data-act="add" class="add">+ අලුතින් එකතු කරන්න</button><?php endif; ?>
</section>
<?php endforeach; ?>
<input type="hidden" name="_end" value="1">
<div class="savebar"><span id="dirty" hidden>Save නොකළ වෙනස්කම් තියෙනවා</span><button class="primary">💾 Save කරන්න</button></div></form>
<?php endif; ?>
</main></div>
<script src="admin.js"></script></body></html>
