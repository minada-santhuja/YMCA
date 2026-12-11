<?php
require __DIR__ . '/../lib/core.php';

function schema(): array { static $s; return $s ??= require __DIR__ . '/../lib/schema.php'; }

/* Turns raw input into safe data. Only fields listed in the schema are kept. */
function clean_value(string $type, $v, $options, array $all): string {
    $v = is_scalar($v) ? str_replace(["\0", "\r"], '', trim((string) $v)) : '';
    $v = substr($v, 0, 20000);
    switch ($type) {
        case 'check': return $v !== '' ? '1' : '';
        case 'color': return preg_match('/^#[0-9a-f]{6}$/i', $v) ? $v : '#E00034';
        case 'date':  return preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) ? $v : '';
        case 'url': case 'image': return ($v === '' || safe_url($v) !== '#' || $v === '#') ? $v : '';
        case 'select':
            if (is_array($options)) return isset($options[$v]) ? $v : (string) array_key_first($options);
    }
    return $v;
}

function clean_fields(array $fields, array $input, array $all): array {
    $out = [];
    foreach ($fields as [$key, , $type, $opt]) {
        if ($type !== 'list') { $out[$key] = clean_value($type, $input[$key] ?? '', $opt, $all); continue; }
        $rows = [];
        foreach (is_array($input[$key] ?? null) ? $input[$key] : [] as $row) {
            if (is_array($row)) {
                $clean = clean_fields($opt['fields'], $row, $all);
                // Blog stories: keep image = first photo for cards/OG tags
                if ($key === 'stories') {
                    $photos = [];
                    for ($i = 1; $i <= 5; $i++) {
                        $v = trim((string)($clean['photo_' . $i] ?? ''));
                        if ($v !== '') $photos[] = $v;
                    }
                    if (!$photos && !empty($clean['image'])) $photos[] = $clean['image'];
                    for ($i = 1; $i <= 5; $i++) $clean['photo_' . $i] = $photos[$i - 1] ?? '';
                    $clean['image'] = $photos[0] ?? '';
                }
                $rows[] = $clean;
            }
        }
        if ($key === 'layout') {   // the built-in sections can be reordered or hidden, never lost
            $base = array_column((require __DIR__ . '/../lib/defaults.php')['layout'], null, 'key');
            $fixed = [];
            foreach ($rows as $r) if (isset($base[$r['key']])) $fixed[$r['key']] = ['name' => $base[$r['key']]['name']] + $r;
            $rows = array_values($fixed + $base);
        }
        if ($key === 'categories' || $key === 'custom') {
            foreach ($rows as &$r) $r['id'] = trim(preg_replace('/[^a-z0-9\-]+/', '-', strtolower($r['id'])), '-');
            unset($r);
        }
        $out[$key] = $rows;
    }
    return $out;
}

/* Saves changes and keeps the previous version as a backup (last 30). */
function save_content(array $changes): void {
    with_lock(function () use ($changes) {
        $old = content();
        store_write('backup-' . date('Ymd-His') . '-' . bin2hex(random_bytes(2)), $old);
        store_write('content', array_replace($old, $changes));
        $b = glob(DATA . '/backup-*.php'); rsort($b);
        foreach (array_slice($b, 30) as $f) unlink($f);
    });
}

function restore_content(array $data): int {
    $changes = [];
    foreach (schema() as [, $fields]) {
        $present = array_values(array_filter($fields, fn($f) => array_key_exists($f[0], $data)));
        $changes += clean_fields($present, $data, $data);
    }
    if ($changes) save_content($changes);
    return count($changes);
}

function upload_image(array $f): string {
    if (($f['error'] ?? 1) !== UPLOAD_ERR_OK) throw new RuntimeException('Upload එක අසාර්ථකයි. File එක ලොකු වැඩි විය හැක.');
    if ($f['size'] > 5 * 1024 * 1024) throw new RuntimeException('Image එක 5MB ට වඩා කුඩා විය යුතුයි.');
    $info = @getimagesize($f['tmp_name']);
    $ext = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', IMAGETYPE_WEBP => 'webp'][$info[2] ?? 0] ?? null;
    if (!$ext) throw new RuntimeException('JPG, PNG, GIF හෝ WEBP image පමණයි.');
    $name = date('Ymd') . '-' . bin2hex(random_bytes(8)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], ROOT . "/uploads/$name")) throw new RuntimeException('uploads/ folder එකට write කළ නොහැක.');
    return "uploads/$name";
}

function csv_safe(string $v): string { return preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v; }

function render_field(array $field, $value, string $name, array $content): void {
    [$key, $label, $type, $opt] = $field;
    $n = e($name);
    if ($type === 'hidden') { echo "<input type='hidden' name='$n' value='" . e($value) . "'>"; return; }
    if ($type === 'check') {
        echo "<label class='check'><input type='checkbox' name='$n' value='1'" . ($value ? ' checked' : '') . "> " . e($label) . "</label>"; return;
    }
    echo "<label class='field'><span>" . e($label) . "</span>";
    if ($type === 'area') {
        $rows = $key === 'body' ? 10 : 3;
        echo "<textarea name='$n' rows='$rows'>\n" . e($value) . "</textarea>";
    } elseif ($type === 'select') {
        $options = $opt === 'categories' ? array_column($content['categories'], 'label', 'id') : $opt;
        echo "<select name='$n'>";
        foreach ($options as $k => $l) echo "<option value='" . e($k) . "'" . ((string) $k === (string) $value ? ' selected' : '') . ">" . e($l) . "</option>";
        echo "</select>";
    } elseif ($type === 'image') {
        $src = $value === '' ? '' : (preg_match('~^https?://~i', (string) $value) ? $value : '../' . $value);
        echo "<div class='image'><img class='preview' src='" . e($src) . "' alt=''" . ($src ? '' : ' hidden') . ">"
           . "<div><input type='text' class='image-url' name='$n' value='" . e($value) . "' placeholder='Image link හෝ upload කරන්න'>"
           . "<input type='file' class='uploader' accept='image/jpeg,image/png,image/gif,image/webp'></div></div>";
    } else {
        $t = in_array($type, ['color', 'date'], true) ? $type : 'text';
        echo "<input type='$t' name='$n' value='" . e($value) . "'>";
    }
    echo "</label>";
}

function render_row(array $spec, array $row, string $prefix, array $content): void {
    $fixed = !empty($spec['fixed']);
    $title = $row[$spec['title']] ?? '';
    echo "<div class='row'><div class='row-head'><button type='button' class='row-toggle'><b class='row-title'>" . e($title ?: 'අලුත් item එක') . "</b></button>"
       . "<span><button type='button' data-act='up' title='උඩට'>↑</button><button type='button' data-act='down' title='යටට'>↓</button>"
       . ($fixed ? '' : "<button type='button' data-act='del' class='danger' title='මකන්න'>✕</button>") . "</span></div>"
       . "<div class='row-body'" . ($fixed ? '' : ' hidden') . " data-title='" . e($spec['title']) . "'>";
    foreach ($spec['fields'] as $f) render_field($f, $row[$f[0]] ?? ($f[2] === 'check' && $f[0] === 'visible' && !$row ? '1' : ''), $prefix . '[' . $f[0] . ']', $content);
    echo "</div></div>";
}
