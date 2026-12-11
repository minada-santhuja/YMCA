<?php
require __DIR__ . '/lib/core.php';
require __DIR__ . '/lib/story_helper.php';

$c = content();
$hex = fn($k) => json_encode(preg_match('/^#[0-9a-f]{6}$/i', $c[$k] ?? '') ? $c[$k] : '#E00034');

$allPosts = ymca_all_posts($c);

$pillars = [
  'Community Wellbeing',
  'Meaningful Work',
  'Sustainable Planet',
  'Just World',
];

$pillarStyles = [
  'Community Wellbeing' => [
    'badge' => 'bg-ymca-red/15 text-ymca-red',
    'btn'   => 'bg-ymca-red hover:bg-ymca-crimson text-white',
    'dot'   => 'bg-ymca-red',
  ],
  'Meaningful Work' => [
    'badge' => 'bg-ymca-blue/15 text-ymca-blue dark:text-ymca-cyan',
    'btn'   => 'bg-ymca-blue hover:opacity-90 text-white',
    'dot'   => 'bg-ymca-blue',
  ],
  'Sustainable Planet' => [
    'badge' => 'bg-emerald-600/15 text-emerald-700 dark:text-emerald-400',
    'btn'   => 'bg-emerald-600 hover:bg-emerald-700 text-white',
    'dot'   => 'bg-emerald-600',
  ],
  'Just World' => [
    'badge' => 'bg-ymca-orange/15 text-ymca-orange',
    'btn'   => 'bg-ymca-orange hover:opacity-90 text-white',
    'dot'   => 'bg-ymca-orange',
  ],
];

$yearsSet = [];
$monthsSet = [];
foreach ($allPosts as $post) {
  $ts = strtotime((string)$post['date']);
  if ($ts) {
    $y = date('Y', $ts);
    $m = date('m', $ts);
    $yearsSet[$y] = true;
    $monthsSet[$m] = date('F', $ts);
  }
}
krsort($yearsSet);
ksort($monthsSet);
$years = array_keys($yearsSet);

$selectedPillar = trim((string)($_GET['pillar'] ?? 'all'));
$selectedYear   = trim((string)($_GET['year'] ?? 'all'));
$selectedMonth  = trim((string)($_GET['month'] ?? 'all'));

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$baseDir = rtrim(str_replace('\\', '/', dirname($_SERVER['PHP_SELF'] ?? '/blog.php')), '/');
$storyBaseUrl = $scheme . '://' . $host . ($baseDir ? $baseDir . '/' : '/') . 'story.php?slug=';
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Blog &amp; Stories — <?= e($c['site_title']) ?></title>
  <meta name="description" content="Explore stories and updates from <?= e($c['brand_name']) ?> <?= e($c['brand_accent']) ?> across World YMCA Vision 2030 pillars." />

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
      --bg-tertiary: #F1F5F9;
      --text-primary: #0F172A;
      --text-secondary: #475569;
      --text-muted: #64748B;
      --border-color: rgba(15, 23, 42, 0.08);
      --glass-bg: rgba(255, 255, 255, 0.84);
      --card-shadow: 0 12px 32px -8px rgba(15, 23, 42, 0.07);
      --card-hover-shadow: 0 22px 44px -12px rgba(224, 0, 52, 0.14);
    }

    html.dark {
      --bg-primary: #090E1A;
      --bg-secondary: #111827;
      --bg-tertiary: #1E293B;
      --text-primary: #F8FAFC;
      --text-secondary: #CBD5E1;
      --text-muted: #94A3B8;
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
      transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1),
                  box-shadow 0.35s cubic-bezier(0.22, 1, 0.36, 1),
                  background-color 0.35s ease,
                  border-color 0.35s ease;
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
    ::-webkit-scrollbar-thumb:hover { background: <?= e($c['color_red'] ?? '#E00034') ?>; }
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
<?php if (!empty($c['ribbon_show'])): ?>
  <div class="bg-gradient-to-r from-ymca-red via-ymca-crimson to-ymca-blue text-white text-xs sm:text-sm py-2 px-4">
    <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 text-center sm:text-left">
      <div class="flex items-center justify-center sm:justify-start gap-2 font-medium">
        <span class="inline-flex h-2 w-2 rounded-full bg-amber-300 animate-ping"></span>
        <span><strong><?= e($c['ribbon_label']) ?></strong> <?= e($c['ribbon_text']) ?></span>
      </div>
      <div class="flex items-center gap-4 text-white/90 text-xs">
        <span><?= e($c['ribbon_right']) ?></span>
        <a href="<?= url($c['ribbon_link']) ?>" class="underline font-semibold hover:text-amber-200 transition"><?= e($c['ribbon_link_label']) ?></a>
      </div>
    </div>
  </div>
<?php endif; ?>

  <header class="sticky top-0 z-50 glass-nav transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-20">
        <a href="index.php#home" class="flex items-center gap-3 group focus:outline-none">
          <div class="w-11 h-11 rounded-xl bg-white dark:bg-slate-800 shadow-md flex items-center justify-center p-1.5 border border-slate-200/70 dark:border-slate-700 group-hover:scale-105 transition-transform">
<?php if (!empty($c['logo'])): ?>
            <img src="<?= url($c['logo']) ?>" alt="" class="w-full h-full object-contain" />
<?php else: ?>
            <svg viewBox="0 0 100 90" class="w-full h-full" aria-hidden="true">
              <polygon points="8,10 92,10 50,84" fill="none" stroke="#E00034" stroke-width="13" stroke-linejoin="round" />
              <polygon points="26,22 74,22 50,64" fill="#0089D0" opacity="0.18" />
              <rect x="14" y="18" width="72" height="14" rx="3" fill="#0F172A" />
              <text x="50" y="28" text-anchor="middle" fill="#FFFFFF" font-family="Plus Jakarta Sans, sans-serif" font-weight="800" font-size="10.5" letter-spacing="1.2">YMCA</text>
            </svg>
<?php endif; ?>
          </div>
          <div>
            <span class="block font-display font-extrabold text-lg sm:text-xl tracking-tight leading-none text-slate-900 dark:text-white">
              <?= e($c['brand_name']) ?> <span class="text-ymca-red"><?= e($c['brand_accent']) ?></span>
            </span>
            <span class="block text-[11px] font-medium text-slate-500 dark:text-slate-400 tracking-wide mt-0.5">
              <?= e($c['brand_sub']) ?>
            </span>
          </div>
        </a>

        <nav class="hidden lg:flex items-center gap-7 text-sm font-semibold text-slate-700 dark:text-slate-200">
<?php foreach ($c['menu'] as $m): ?>
          <a href="<?= url($m['url']) ?>" class="hover:text-ymca-red dark:hover:text-ymca-cyan transition"><?= e($m['label']) ?></a>
<?php endforeach; ?>
          <a href="blog.php" class="text-ymca-red dark:text-ymca-cyan font-bold transition">Blog</a>
        </nav>

        <div class="flex items-center gap-2.5 sm:gap-3">
          <button
            id="themeToggle"
            type="button"
            aria-label="Toggle Dark or Light Mode"
            class="p-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white/80 dark:bg-slate-800/80 text-slate-700 dark:text-amber-300 hover:border-ymca-red dark:hover:border-ymca-cyan transition-all shadow-sm"
            title="Switch Light / Dark Theme"
          >
            <svg id="sunIcon" class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <circle cx="12" cy="12" r="5" />
              <path stroke-linecap="round" d="M12 1v2m0 18v2M4.22 4.22l1.42 1.42m12.72 12.72l1.42 1.42M1 12h2m18 0h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42" />
            </svg>
            <svg id="moonIcon" class="w-5 h-5 block dark:hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" />
            </svg>
          </button>

          <a href="<?= url($c['cta_url']) ?>" class="hidden sm:inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-ymca-red hover:bg-ymca-crimson text-white font-semibold text-sm shadow-md shadow-ymca-red/25 hover:shadow-lg hover:shadow-ymca-red/35 transition-all">
            <span><?= e($c['cta_label']) ?></span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
            </svg>
          </a>

          <button
            id="mobileMenuBtn"
            type="button"
            aria-label="Open Navigation Menu"
            class="lg:hidden p-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
          >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>
        </div>
      </div>
    </div>

    <div id="mobileMenu" class="hidden lg:hidden border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-6 py-5 space-y-3">
<?php foreach ($c['menu'] as $m): ?>
      <a href="<?= url($m['url']) ?>" class="block py-2 font-semibold text-slate-700 dark:text-slate-200 hover:text-ymca-red"><?= e($m['label']) ?></a>
<?php endforeach; ?>
      <a href="blog.php" class="block py-2 font-bold text-ymca-red dark:text-ymca-cyan">Blog</a>
      <a href="<?= url($c['cta_url']) ?>" class="block mt-3 text-center py-3 rounded-xl bg-ymca-red text-white font-semibold"><?= e($c['cta_mobile']) ?></a>
    </div>
  </header>

  <!-- Blog Hero Header -->
  <section class="hero-mesh py-14 lg:py-20 border-b border-slate-200/70 dark:border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
        <div class="max-w-3xl space-y-4">
          <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/90 dark:bg-slate-800/90 border border-slate-200/80 dark:border-slate-700 text-xs font-bold uppercase tracking-widest text-ymca-red">
            <span class="w-2 h-2 rounded-full bg-ymca-blue"></span>
            Community Journal &bull; Vision 2030 Stories
          </span>
          <h1 class="font-display font-extrabold text-3xl sm:text-5xl tracking-tight text-slate-900 dark:text-white leading-tight">
            Stories, Reflections &amp; <span class="text-transparent bg-clip-text bg-gradient-to-r from-ymca-red via-ymca-orange to-ymca-blue">Community Impact</span>
          </h1>
          <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
            Read articles and field stories from <?= e($c['brand_name']) ?> <?= e($c['brand_accent']) ?> across our four strategic pillars—filter by <strong>Vision 2030 Pillar</strong>, <strong>Year</strong>, or <strong>Month</strong>.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
          <a href="index.php" class="px-5 py-2.5 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white font-semibold text-xs sm:text-sm hover:border-ymca-blue transition">
            &larr; Back to Home
          </a>
          <a href="<?= url($c['blog_url']) ?>" target="_blank" rel="noopener noreferrer" class="px-5 py-2.5 rounded-xl bg-ymca-orange/15 text-ymca-orange hover:bg-ymca-orange hover:text-white font-semibold text-xs sm:text-sm transition">
            Official Blogspot &rarr;
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Filter Bar + Blog Cards Grid -->
  <section class="py-14 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

      <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-3xl p-6 sm:p-7 shadow-sm space-y-6">
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-3">
            Filter by Vision 2030 Pillar
          </label>
          <div class="flex flex-wrap gap-2.5" id="pillarFilterBar">
            <button
              type="button"
              data-pillar="all"
              class="pillar-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition bg-slate-900 dark:bg-white text-white dark:text-slate-900 shadow-sm"
            >
              All Pillars (<?= count($allPosts) ?>)
            </button>
<?php foreach ($pillars as $pil):
  $st = $pillarStyles[$pil]; ?>
            <button
              type="button"
              data-pillar="<?= e($pil) ?>"
              class="pillar-btn inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-200 dark:hover:bg-slate-700"
            >
              <span class="w-2 h-2 rounded-full <?= $st['dot'] ?>"></span>
              <span><?= e($pil) ?></span>
            </button>
<?php endforeach; ?>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4 border-t border-slate-100 dark:border-slate-800 items-end">
          <div>
            <label for="yearFilter" class="block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">
              Year
            </label>
            <select
              id="yearFilter"
              class="w-full px-4 py-3 rounded-xl bg-slate-50 dark:bg-slate-800/90 border border-slate-200 dark:border-slate-700 text-sm font-semibold text-slate-900 dark:text-white focus:outline-none focus:border-ymca-blue transition"
            >
              <option value="all">All Years</option>
<?php foreach ($years as $yr): ?>
              <option value="<?= e($yr) ?>" <?= $selectedYear === $yr ? 'selected' : '' ?>><?= e($yr) ?></option>
<?php endforeach; ?>
            </select>
          </div>

          <div>
            <label for="monthFilter" class="block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">
              Month
            </label>
            <select
              id="monthFilter"
              class="w-full px-4 py-3 rounded-xl bg-slate-50 dark:bg-slate-800/90 border border-slate-200 dark:border-slate-700 text-sm font-semibold text-slate-900 dark:text-white focus:outline-none focus:border-ymca-blue transition"
            >
              <option value="all">All Months</option>
<?php foreach ($monthsSet as $mNum => $mName): ?>
              <option value="<?= e($mNum) ?>" <?= $selectedMonth === $mNum ? 'selected' : '' ?>><?= e($mName) ?></option>
<?php endforeach; ?>
            </select>
          </div>

          <div class="flex items-center justify-between sm:justify-end gap-3">
            <span id="resultCount" class="text-xs sm:text-sm font-semibold text-slate-500 dark:text-slate-400">
              Showing <?= count($allPosts) ?> stories
            </span>
            <button
              type="button"
              id="resetFiltersBtn"
              class="px-4 py-3 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-ymca-red hover:text-white text-slate-700 dark:text-slate-200 text-xs sm:text-sm font-bold transition"
            >
              Reset
            </button>
          </div>
        </div>
      </div>

      <div id="blogGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
<?php foreach ($allPosts as $idx => $post):
  $slug = (string)($post['slug'] ?? ('story-' . ($idx + 1)));
  $storyLink = 'story.php?slug=' . urlencode($slug);
  $fullStoryUrl = $storyBaseUrl . urlencode($slug);
  $ts = strtotime((string)$post['date']);
  $yr = $ts ? date('Y', $ts) : '';
  $mo = $ts ? date('m', $ts) : '';
  $dateFormatted = $ts ? date('F j, Y', $ts) : (string)$post['date'];
  $pillar = (string)($post['pillar'] ?? 'Community Wellbeing');
  $st = $pillarStyles[$pillar] ?? $pillarStyles['Community Wellbeing'];
  $photoCount = count($post['images'] ?? []);
  $coverImg = $post['images'][0] ?? '';
?>
        <article
          class="blog-card surface-card rounded-3xl overflow-hidden flex flex-col justify-between"
          data-pillar="<?= e($pillar) ?>"
          data-year="<?= e($yr) ?>"
          data-month="<?= e($mo) ?>"
        >
          <div>
            <div class="h-52 relative overflow-hidden bg-slate-200 dark:bg-slate-800">
<?php if ($coverImg !== ''): ?>
              <img
                src="<?= url($coverImg) ?>"
                alt="<?= e($post['title']) ?>"
                class="w-full h-full object-cover hover:scale-105 transition-transform duration-500"
              />
<?php endif; ?>
              <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-xs font-bold backdrop-blur-md bg-white/95 dark:bg-slate-900/90 text-slate-900 dark:text-white shadow-sm">
                <?= e($pillar) ?>
              </span>
<?php if ($photoCount > 0): ?>
              <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[11px] font-bold backdrop-blur-md bg-slate-950/75 text-white">
                <?= (int)$photoCount ?>/5 Photos
              </span>
<?php endif; ?>
              <span class="absolute bottom-3 left-3 bg-slate-900/85 backdrop-blur-md text-white text-xs font-semibold px-3 py-1 rounded-lg">
                <?= e($dateFormatted) ?>
              </span>
            </div>

            <div class="p-6">
              <div class="flex items-center justify-between text-xs text-slate-500 dark:text-slate-400 font-medium mb-2">
                <span><?= e($post['author'] ?? 'Pamunugama YMCA') ?></span>
                <span><?= e($post['read_time'] ?? '4 min read') ?></span>
              </div>

<?php if (!empty($post['sinhala'])): ?>
              <p class="text-xs font-semibold text-ymca-blue dark:text-ymca-cyan mb-1"><?= e($post['sinhala']) ?></p>
<?php endif; ?>

              <h2 class="font-display font-bold text-xl text-slate-900 dark:text-white leading-snug">
                <?= e($post['title']) ?>
              </h2>

              <p class="text-sm text-slate-600 dark:text-slate-300 mt-3 leading-relaxed line-clamp-3">
                <?= e($post['summary']) ?>
              </p>
            </div>
          </div>

          <div class="px-6 pb-6 pt-2 flex items-center gap-2">
            <a
              href="<?= e($storyLink) ?>"
              class="flex-1 text-center py-3 rounded-xl font-semibold text-sm transition shadow-sm <?= $st['btn'] ?>"
            >
              Read Full Story &rarr;
            </a>
            <button
              type="button"
              onclick="shareCardStory(<?= json_encode($post['title'], JSON_HEX_TAG) ?>, <?= json_encode($fullStoryUrl, JSON_HEX_TAG) ?>, this)"
              class="px-3.5 py-3 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-bold transition"
              title="Share this story"
            >
              Share
            </button>
          </div>
        </article>
<?php endforeach; ?>
      </div>

      <div id="noPostsMessage" class="hidden text-center py-16 px-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
        <p class="font-display font-bold text-xl text-slate-900 dark:text-white">No stories match your selected filters</p>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">Try selecting another Vision 2030 pillar, year, or month.</p>
        <button
          type="button"
          id="emptyResetBtn"
          class="mt-5 px-5 py-2.5 rounded-xl bg-ymca-red text-white text-xs sm:text-sm font-bold hover:bg-ymca-crimson transition"
        >
          Show All Stories
        </button>
      </div>

    </div>
  </section>

  <footer class="bg-slate-950 text-slate-300 pt-16 pb-10 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-12 border-b border-slate-800">
        <div class="space-y-4">
          <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-white p-1 flex items-center justify-center">
<?php if (!empty($c['logo'])): ?><img src="<?= url($c['logo']) ?>" alt="" class="w-full h-full object-contain" /><?php else: ?>
              <svg viewBox="0 0 100 90" class="w-full h-full">
                <polygon points="8,10 92,10 50,84" fill="none" stroke="#E00034" stroke-width="14" stroke-linejoin="round" />
              </svg>
<?php endif; ?>
            </div>
            <span class="font-display font-extrabold text-lg text-white"><?= e($c['footer_name']) ?></span>
          </div>
          <p class="text-xs text-slate-400 leading-relaxed">
            <?= nl2br(e($c['footer_text'])) ?>
          </p>
        </div>

        <div>
          <h4 class="font-display font-bold text-white text-sm uppercase tracking-wider mb-4">Quick Navigation</h4>
          <ul class="space-y-2.5 text-sm text-slate-400">
<?php foreach ($c['footer_nav'] as $l): ?>
            <li><a href="<?= url($l['url']) ?>" class="hover:text-white transition"><?= e($l['label']) ?></a></li>
<?php endforeach; ?>
            <li><a href="blog.php" class="hover:text-white transition">Blog &amp; Stories</a></li>
          </ul>
        </div>

        <div>
          <h4 class="font-display font-bold text-white text-sm uppercase tracking-wider mb-4">YMCA Network</h4>
          <ul class="space-y-2.5 text-sm text-slate-400">
<?php foreach ($c['footer_network'] as $l): ?>
            <li><a href="<?= url($l['url']) ?>"<?= str_starts_with($l['url'], '#') ? '' : ' target="_blank" rel="noopener noreferrer"' ?> class="hover:text-ymca-cyan transition"><?= e($l['label']) ?></a></li>
<?php endforeach; ?>
          </ul>
        </div>

        <div>
          <h4 class="font-display font-bold text-white text-sm uppercase tracking-wider mb-4">Stay Connected</h4>
          <p class="text-xs text-slate-400 mb-3"><?= e($c['social_text']) ?></p>
          <div class="flex items-center gap-3">
            <a href="<?= url($c['facebook_url']) ?>" target="_blank" rel="noopener noreferrer" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-[#1877F2] text-white text-xs font-semibold transition">
              Facebook Page
            </a>
            <a href="<?= url($c['blog_url']) ?>" target="_blank" rel="noopener noreferrer" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-ymca-orange text-white text-xs font-semibold transition">
              Read Blog
            </a>
          </div>
        </div>
      </div>

      <div class="pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-4">
        <p>&copy; <span id="yearNow"></span> <?= e($c['footer_name']) ?>, Sri Lanka. All rights reserved.</p>
        <p><?= e($c['footer_tagline']) ?></p>
      </div>
    </div>
  </footer>

  <script>
    document.getElementById('yearNow').textContent = new Date().getFullYear();

    document.getElementById('themeToggle').addEventListener('click', () => {
      const isDark = document.documentElement.classList.toggle('dark');
      localStorage.setItem('ymca-pamunugama-theme', isDark ? 'dark' : 'light');
    });

    document.getElementById('mobileMenuBtn').addEventListener('click', () => {
      document.getElementById('mobileMenu').classList.toggle('hidden');
    });

    async function shareCardStory(title, url, btnEl) {
      if (navigator.share) {
        try {
          await navigator.share({ title, text: title, url });
          return;
        } catch (e) {}
      }
      try {
        await navigator.clipboard.writeText(url);
        const orig = btnEl.textContent;
        btnEl.textContent = 'Copied';
        setTimeout(() => { btnEl.textContent = orig; }, 1800);
      } catch (e) {
        window.open('https://wa.me/?text=' + encodeURIComponent(title + ' ' + url), '_blank', 'noopener,noreferrer');
      }
    }

    let activePillar = <?= json_encode($selectedPillar, JSON_HEX_TAG) ?>;
    const yearFilter = document.getElementById('yearFilter');
    const monthFilter = document.getElementById('monthFilter');
    const pillarBtns = document.querySelectorAll('.pillar-btn');
    const blogCards = document.querySelectorAll('.blog-card');
    const resultCount = document.getElementById('resultCount');
    const noPostsMessage = document.getElementById('noPostsMessage');

    function stylePillarButtons() {
      pillarBtns.forEach(btn => {
        const isActive = btn.getAttribute('data-pillar') === activePillar;
        btn.classList.toggle('bg-slate-900', isActive);
        btn.classList.toggle('dark:bg-white', isActive);
        btn.classList.toggle('text-white', isActive);
        btn.classList.toggle('dark:text-slate-900', isActive);
        btn.classList.toggle('shadow-sm', isActive);

        btn.classList.toggle('bg-slate-100', !isActive);
        btn.classList.toggle('dark:bg-slate-800', !isActive);
        btn.classList.toggle('text-slate-700', !isActive);
        btn.classList.toggle('dark:text-slate-200', !isActive);
      });
    }

    function applyFilters() {
      const selectedYear = yearFilter.value;
      const selectedMonth = monthFilter.value;
      let visibleCount = 0;

      blogCards.forEach(card => {
        const cardPillar = card.getAttribute('data-pillar');
        const cardYear = card.getAttribute('data-year');
        const cardMonth = card.getAttribute('data-month');

        const matchesPillar = (activePillar === 'all') || (cardPillar === activePillar);
        const matchesYear = (selectedYear === 'all') || (cardYear === selectedYear);
        const matchesMonth = (selectedMonth === 'all') || (cardMonth === selectedMonth);

        if (matchesPillar && matchesYear && matchesMonth) {
          card.style.display = 'flex';
          visibleCount++;
        } else {
          card.style.display = 'none';
        }
      });

      resultCount.textContent = `Showing ${visibleCount} ${visibleCount === 1 ? 'story' : 'stories'}`;
      noPostsMessage.classList.toggle('hidden', visibleCount > 0);
      stylePillarButtons();
    }

    pillarBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        activePillar = btn.getAttribute('data-pillar');
        applyFilters();
      });
    });

    yearFilter.addEventListener('change', applyFilters);
    monthFilter.addEventListener('change', applyFilters);

    function resetAllFilters() {
      activePillar = 'all';
      yearFilter.value = 'all';
      monthFilter.value = 'all';
      applyFilters();
    }

    document.getElementById('resetFiltersBtn').addEventListener('click', resetAllFilters);
    document.getElementById('emptyResetBtn').addEventListener('click', resetAllFilters);

    applyFilters();
  </script>
</body>
</html>