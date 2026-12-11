<?php
require __DIR__ . '/lib/core.php';
require __DIR__ . '/lib/story_helper.php';

$c = content();
$hex = fn($k) => json_encode(preg_match('/^#[0-9a-f]{6}$/i', $c[$k] ?? '') ? $c[$k] : '#E00034');

$colors = [
  'red'    => ['solid' => 'bg-ymca-red'],
  'blue'   => ['solid' => 'bg-ymca-blue'],
  'orange' => ['solid' => 'bg-ymca-orange'],
  'green'  => ['solid' => 'bg-emerald-600'],
  'purple' => ['solid' => 'bg-purple-600'],
];

$catId = trim((string)($_GET['cat'] ?? ''));
$cat = null;
foreach ($c['categories'] as $x) {
  if ((string)($x['id'] ?? '') === $catId && $catId !== '') { $cat = $x; break; }
}
if (!$cat) http_response_code(404);

$labels = ymca_topic_options(array_column($c['categories'], 'label', 'id'));
$programs = $cat ? array_values(array_filter($c['programs'], fn($p) => in_array($catId, ymca_program_categories($p), true))) : [];
$stories  = $cat ? array_values(array_filter(ymca_all_posts($c), fn($s) => in_array($catId, $s['topics'], true))) : [];

$pageTitle = $cat ? $cat['label'] : 'Category not found';
$pageDesc  = $cat ? trim((string)($cat['desc'] ?? '')) : '';
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= e($pageTitle) ?> — <?= e($c['site_title']) ?></title>
  <meta name="description" content="<?= e($pageDesc !== '' ? $pageDesc : $pageTitle) ?>" />

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet" />

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'sans-serif'],
            display: ['Plus Jakarta Sans', 'sans-serif'],
          },
          colors: {
            ymca: {
              red: <?= $hex('color_red') ?>,
              crimson: <?= $hex('color_crimson') ?>,
              blue: <?= $hex('color_blue') ?>,
              cyan: <?= $hex('color_cyan') ?>,
              orange: <?= $hex('color_orange') ?>,
              purple: '#7B2CBF',
              navy: <?= $hex('color_navy') ?>,
              slate: '#131C31'
            }
          }
        }
      }
    };
  </script>

  <style>
    :root {
      --bg-primary: #F8FAFC;
      --bg-secondary: #FFFFFF;
      --text-primary: #0F172A;
      --border-color: rgba(15, 23, 42, 0.08);
      --glass-bg: rgba(255, 255, 255, 0.84);
      --card-shadow: 0 12px 32px -8px rgba(15, 23, 42, 0.07);
      --card-hover-shadow: 0 22px 44px -12px rgba(224, 0, 52, 0.14);
    }
    html.dark {
      --bg-primary: #090E1A;
      --bg-secondary: #111827;
      --text-primary: #F8FAFC;
      --border-color: rgba(255, 255, 255, 0.09);
      --glass-bg: rgba(17, 24, 39, 0.85);
      --card-shadow: 0 12px 32px -8px rgba(0, 0, 0, 0.45);
      --card-hover-shadow: 0 22px 44px -12px rgba(0, 137, 208, 0.22);
    }
    body {
      background-color: var(--bg-primary);
      color: var(--text-primary);
      transition: background-color 0.35s ease, color 0.35s ease;
      overflow-x: hidden;
    }
    .surface-card {
      background-color: var(--bg-secondary);
      border: 1px solid var(--border-color);
      box-shadow: var(--card-shadow);
      transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .surface-card:hover {
      transform: translateY(-6px);
      box-shadow: var(--card-hover-shadow);
    }
    .glass-nav {
      background: var(--glass-bg);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border-bottom: 1px solid var(--border-color);
    }
    .hero-mesh {
      background:
        radial-gradient(at 12% 18%, rgba(224, 0, 52, 0.15) 0px, transparent 52%),
        radial-gradient(at 88% 15%, rgba(0, 137, 208, 0.16) 0px, transparent 52%),
        radial-gradient(at 72% 85%, rgba(244, 121, 32, 0.13) 0px, transparent 52%);
    }
    html.dark .hero-mesh {
      background:
        radial-gradient(at 15% 20%, rgba(224, 0, 52, 0.24) 0px, transparent 55%),
        radial-gradient(at 85% 18%, rgba(0, 137, 208, 0.22) 0px, transparent 55%),
        radial-gradient(at 65% 85%, rgba(244, 121, 32, 0.15) 0px, transparent 55%);
    }
    ::-webkit-scrollbar { width: 9px; }
    ::-webkit-scrollbar-track { background: var(--bg-primary); }
    ::-webkit-scrollbar-thumb { background: #94A3B8; border-radius: 999px; }
  </style>

  <script>
    (function () {
      const savedTheme = localStorage.getItem('ymca-pamunugama-theme');
      const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
      if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
        document.documentElement.classList.add('dark');
      }
    })();
  </script>
</head>

<body class="antialiased selection:bg-ymca-red selection:text-white">

  <header class="sticky top-0 z-50 glass-nav">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-20">
        <a href="index.php#home" class="flex items-center gap-3 group focus:outline-none">
          <div class="w-11 h-11 rounded-xl bg-white dark:bg-slate-800 shadow-md flex items-center justify-center p-1.5 border border-slate-200/70 dark:border-slate-700">
<?php if (!empty($c['logo'])): ?>
            <img src="<?= url($c['logo']) ?>" alt="" class="w-full h-full object-contain" />
<?php else: ?>
            <svg viewBox="0 0 100 90" class="w-full h-full" aria-hidden="true">
              <polygon points="8,10 92,10 50,84" fill="none" stroke="#E00034" stroke-width="13" stroke-linejoin="round" />
              <rect x="14" y="18" width="72" height="14" rx="3" fill="#0F172A" />
              <text x="50" y="28" text-anchor="middle" fill="#FFFFFF" font-family="Plus Jakarta Sans, sans-serif" font-weight="800" font-size="10.5" letter-spacing="1.2">YMCA</text>
            </svg>
<?php endif; ?>
          </div>
          <span class="block font-display font-extrabold text-lg sm:text-xl tracking-tight text-slate-900 dark:text-white">
            <?= e($c['brand_name']) ?> <span class="text-ymca-red"><?= e($c['brand_accent']) ?></span>
          </span>
        </a>

        <nav class="hidden lg:flex items-center gap-7 text-sm font-semibold text-slate-700 dark:text-slate-200">
<?php foreach ($c['menu'] as $m): ?>
          <a href="index.php<?= e($m['url']) ?>" class="hover:text-ymca-red dark:hover:text-ymca-cyan transition"><?= e($m['label']) ?></a>
<?php endforeach; ?>
          <a href="blog.php" class="text-ymca-red dark:text-ymca-cyan font-bold transition">Blog</a>
        </nav>

        <button
          id="themeToggle"
          type="button"
          aria-label="Toggle Dark or Light Mode"
          class="p-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white/80 dark:bg-slate-800/80 text-slate-700 dark:text-amber-300 shadow-sm"
        >
          <svg class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5" /><path stroke-linecap="round" d="M12 1v2m0 18v2M4.22 4.22l1.42 1.42m12.72 12.72l1.42 1.42M1 12h2m18 0h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42" /></svg>
          <svg class="w-5 h-5 block dark:hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" /></svg>
        </button>
      </div>
    </div>
  </header>

<?php if (!$cat): ?>
  <section class="py-32 px-4 text-center">
    <h1 class="font-display font-extrabold text-3xl text-slate-900 dark:text-white">මේ category එක හමු වුණේ නැහැ.</h1>
    <a href="index.php#programs" class="inline-block mt-8 px-6 py-3 rounded-2xl bg-ymca-red text-white font-semibold">&larr; Programs වෙත යන්න</a>
  </section>
<?php else: ?>

  <!-- Category Hero -->
  <section class="hero-mesh py-14 lg:py-20 border-b border-slate-200/70 dark:border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <a href="index.php#programs" class="inline-flex items-center gap-2 text-sm font-semibold text-ymca-blue dark:text-ymca-cyan hover:underline">&larr; All Programs</a>
      <span class="block mt-6 text-ymca-red font-bold text-xs uppercase tracking-widest">Programs Category</span>
      <h1 class="font-display font-extrabold text-3xl sm:text-5xl tracking-tight text-slate-900 dark:text-white leading-tight mt-2">
        <?= e($cat['label']) ?>
      </h1>
<?php if ($pageDesc !== ''): ?>
      <p class="mt-5 max-w-3xl text-base sm:text-lg text-slate-600 dark:text-slate-300 leading-relaxed"><?= nl2br(e($pageDesc)) ?></p>
<?php endif; ?>
    </div>
  </section>

  <!-- Programs in this category -->
  <section class="py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-slate-900 dark:text-white mb-8">Programs</h2>
<?php if (!$programs): ?>
      <p class="text-slate-500 dark:text-slate-400">මේ category එකට තවම programs නැහැ.</p>
<?php else: ?>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
<?php foreach ($programs as $p):
  $col = $colors[$p['color'] ?? 'red'] ?? $colors['red']; ?>
        <article class="surface-card rounded-3xl overflow-hidden flex flex-col">
          <div class="h-48 relative overflow-hidden bg-slate-300 dark:bg-slate-700">
<?php if (!empty($p['image'])): ?>
            <img src="<?= url($p['image']) ?>" alt="<?= e($p['title']) ?>" class="w-full h-full object-cover" />
<?php endif; if (!empty($p['badge'])): ?>
            <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-xs font-bold <?= $col['solid'] ?> text-white"><?= e($p['badge']) ?></span>
<?php endif; ?>
          </div>
          <div class="p-6 flex-1 flex flex-col justify-between">
            <div>
              <h3 class="font-display font-bold text-lg text-slate-900 dark:text-white"><?= e($p['title']) ?></h3>
              <p class="text-sm text-slate-600 dark:text-slate-300 mt-2 leading-relaxed"><?= nl2br(e($p['text'] ?? '')) ?></p>
            </div>
            <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs font-semibold text-ymca-blue">
              <span><?= e($p['meta'] ?? '') ?></span>
<?php if (!empty($p['link_label'])): ?>
              <a href="<?= url($p['link_url'] ?? '#') ?>" class="hover:underline"><?= e($p['link_label']) ?></a>
<?php endif; ?>
            </div>
          </div>
        </article>
<?php endforeach; ?>
      </div>
<?php endif; ?>
    </div>
  </section>

  <!-- Blog stories in this category -->
  <section class="py-16 lg:py-20 bg-slate-100/80 dark:bg-slate-900/50 border-t border-slate-200/70 dark:border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between gap-4 mb-8">
        <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-slate-900 dark:text-white">Stories</h2>
        <a href="blog.php?topic=<?= urlencode($catId) ?>" class="text-sm font-semibold text-ymca-blue dark:text-ymca-cyan hover:underline">All in Blog &rarr;</a>
      </div>
<?php if (!$stories): ?>
      <p class="text-slate-500 dark:text-slate-400">මේ category එකට තවම stories නැහැ.</p>
<?php else: ?>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
<?php foreach ($stories as $s):
  $cover = $s['images'][0] ?? '';
  $ts = strtotime((string)$s['date']);
  $when = $ts ? date('F j, Y', $ts) : (string)$s['date']; ?>
        <article class="surface-card rounded-3xl overflow-hidden flex flex-col">
          <div class="h-48 relative bg-slate-200 dark:bg-slate-800">
<?php if ($cover !== ''): ?>
            <img src="<?= url($cover) ?>" alt="<?= e($s['title']) ?>" class="w-full h-full object-cover" />
<?php endif; ?>
            <span class="absolute bottom-3 left-3 bg-slate-900/85 text-white text-xs font-semibold px-3 py-1 rounded-lg"><?= e($when) ?></span>
          </div>
          <div class="p-6 flex-1 flex flex-col justify-between">
            <div>
              <div class="flex flex-wrap gap-1.5 mb-3">
<?php foreach (array_slice($s['topics'], 0, 3) as $tid): ?>
                <span class="text-[11px] font-semibold px-2.5 py-1 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300"><?= e($labels[$tid] ?? $tid) ?></span>
<?php endforeach; ?>
              </div>
              <h3 class="font-display font-bold text-lg text-slate-900 dark:text-white leading-snug"><?= e($s['title']) ?></h3>
              <p class="text-sm text-slate-600 dark:text-slate-300 mt-3 line-clamp-3"><?= e($s['summary']) ?></p>
            </div>
            <a href="story.php?slug=<?= urlencode((string)$s['slug']) ?>" class="mt-6 block text-center py-3 rounded-xl bg-ymca-red hover:bg-ymca-crimson text-white font-semibold text-sm transition">Read Full Story &rarr;</a>
          </div>
        </article>
<?php endforeach; ?>
      </div>
<?php endif; ?>
    </div>
  </section>
<?php endif; ?>

  <footer class="bg-slate-950 text-slate-300 pt-12 pb-10 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
      <p>&copy; <span id="yearNow"></span> <?= e($c['footer_name']) ?>, Sri Lanka. All rights reserved.</p>
      <p><?= e($c['footer_tagline']) ?></p>
    </div>
  </footer>

  <script>
    document.getElementById('yearNow').textContent = new Date().getFullYear();
    document.getElementById('themeToggle').addEventListener('click', () => {
      const isDark = document.documentElement.classList.toggle('dark');
      localStorage.setItem('ymca-pamunugama-theme', isDark ? 'dark' : 'light');
    });
  </script>
</body>
</html>