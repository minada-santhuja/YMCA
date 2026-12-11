<?php
require __DIR__ . '/lib/core.php';
require __DIR__ . '/lib/story_helper.php';

$c = content();
$hex = fn($k) => json_encode(preg_match('/^#[0-9a-f]{6}$/i', $c[$k] ?? '') ? $c[$k] : '#E00034');

$allPosts = ymca_all_posts($c);

$requestedSlug = ymca_normalize_slug((string)($_GET['slug'] ?? ''), 0);
$currentPost = $allPosts[0] ?? null;
foreach ($allPosts as $p) {
  if ($p['slug'] === $requestedSlug) {
    $currentPost = $p;
    break;
  }
}

$photos = array_slice($currentPost['images'] ?? [], 0, 5);
$relatedPosts = array_values(array_filter(
  $allPosts,
  fn($p) => ($p['slug'] ?? '') !== ($currentPost['slug'] ?? '')
));
$relatedPosts = array_slice($relatedPosts, 0, 3);

$ts = strtotime((string)($currentPost['date'] ?? ''));
$dateText = $ts ? date('F j, Y', $ts) : (string)($currentPost['date'] ?? '');
$bodyParagraphs = preg_split('/\r?\n\r?\n/', trim((string)($currentPost['body'] ?? $currentPost['summary'] ?? '')));

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$baseDir = rtrim(str_replace('\\', '/', dirname($_SERVER['PHP_SELF'] ?? '/story.php')), '/');
$currentSlug = (string)($currentPost['slug'] ?? '');
$shareUrl = $scheme . '://' . $host . ($baseDir ? $baseDir . '/' : '/') . 'story.php?slug=' . urlencode($currentSlug);
$shareTitle = (string)($currentPost['title'] ?? 'YMCA Story');
$shareText = $shareTitle . ' — ' . ($c['brand_name'] ?? 'YMCA') . ' ' . ($c['brand_accent'] ?? '');
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= e($shareTitle) ?> — <?= e($c['site_title']) ?></title>
  <meta name="description" content="<?= e($currentPost['summary'] ?? '') ?>" />
  <meta property="og:title" content="<?= e($shareTitle) ?>" />
  <meta property="og:description" content="<?= e($currentPost['summary'] ?? '') ?>" />
  <meta property="og:url" content="<?= e($shareUrl) ?>" />
<?php if (!empty($photos[0])): ?>
  <meta property="og:image" content="<?= e(url($photos[0])) ?>" />
<?php endif; ?>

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
    }

    html.dark {
      --bg-primary: #090E1A;
      --bg-secondary: #111827;
      --text-primary: #F8FAFC;
      --border-color: rgba(255, 255, 255, 0.09);
      --glass-bg: rgba(17, 24, 39, 0.85);
      --card-shadow: 0 12px 32px -8px rgba(0, 0, 0, 0.45);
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
    }

    .glass-nav {
      background: var(--glass-bg);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border-bottom: 1px solid var(--border-color);
    }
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
          >
            <svg class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <circle cx="12" cy="12" r="5" />
              <path stroke-linecap="round" d="M12 1v2m0 18v2M4.22 4.22l1.42 1.42m12.72 12.72l1.42 1.42M1 12h2m18 0h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42" />
            </svg>
            <svg class="w-5 h-5 block dark:hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" />
            </svg>
          </button>

          <a href="blog.php" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-ymca-red hover:bg-ymca-crimson text-white font-semibold text-xs sm:text-sm shadow-md shadow-ymca-red/25 transition-all">
            <span>All Stories</span>
          </a>
        </div>
      </div>
    </div>
  </header>

  <article class="py-12 lg:py-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="mb-6">
        <a href="blog.php" class="inline-flex items-center gap-2 text-sm font-semibold text-ymca-blue dark:text-ymca-cyan hover:underline">
          <span>&larr; Back to All Blog Stories</span>
        </a>
      </div>

      <div class="surface-card rounded-3xl overflow-hidden">
<?php if (!empty($photos)): ?>
        <div class="p-4 sm:p-6 pb-0 space-y-3">
          <div class="h-64 sm:h-[420px] w-full rounded-2xl overflow-hidden bg-slate-200 dark:bg-slate-800 relative">
            <img
              id="mainStoryPhoto"
              src="<?= url($photos[0]) ?>"
              alt="<?= e($shareTitle) ?>"
              class="w-full h-full object-cover transition-all duration-300"
            />
            <span id="photoCounter" class="absolute bottom-3 right-3 px-3 py-1 rounded-lg bg-slate-950/75 text-white text-xs font-bold backdrop-blur-sm">
              Photo 1 / <?= count($photos) ?> (Max 5)
            </span>
          </div>

<?php if (count($photos) > 1): ?>
          <div class="grid grid-cols-5 gap-2.5">
<?php foreach ($photos as $pIdx => $photoUrl): ?>
            <button
              type="button"
              onclick="selectStoryPhoto(<?= (int)$pIdx ?>)"
              class="story-thumb h-16 sm:h-20 rounded-xl overflow-hidden border-2 transition <?= $pIdx === 0 ? 'border-ymca-red ring-2 ring-ymca-red/30' : 'border-transparent opacity-75 hover:opacity-100' ?>"
              aria-label="View Photo <?= (int)($pIdx + 1) ?>"
            >
              <img src="<?= url($photoUrl) ?>" alt="Photo <?= (int)($pIdx + 1) ?>" class="w-full h-full object-cover" />
            </button>
<?php endforeach; ?>
          </div>
<?php endif; ?>
        </div>
<?php endif; ?>

        <div class="p-6 sm:p-10 space-y-6">
          <div class="flex flex-wrap items-center gap-3 text-xs font-bold">
            <span class="px-3.5 py-1 rounded-full bg-ymca-red/10 text-ymca-red">
              <?= e($currentPost['pillar'] ?? 'Community Wellbeing') ?>
            </span>
            <span class="text-slate-500 dark:text-slate-400 font-semibold"><?= e($dateText) ?></span>
            <span class="text-slate-400">&bull;</span>
            <span class="text-slate-500 dark:text-slate-400 font-semibold"><?= e($currentPost['read_time'] ?? '4 min read') ?></span>
          </div>

<?php if (!empty($currentPost['sinhala'])): ?>
          <p class="text-sm font-semibold text-ymca-blue dark:text-ymca-cyan">
            <?= e($currentPost['sinhala']) ?>
          </p>
<?php endif; ?>

          <h1 class="font-display font-extrabold text-2xl sm:text-4xl text-slate-900 dark:text-white leading-tight">
            <?= e($shareTitle) ?>
          </h1>

          <p class="text-xs sm:text-sm font-semibold text-slate-500 dark:text-slate-400">
            By <?= e($currentPost['author'] ?? 'Pamunugama YMCA') ?>
          </p>

          <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/70 border border-slate-200/80 dark:border-slate-700/80 flex flex-wrap items-center justify-between gap-3">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300">
              Share This Story
            </span>
            <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
              <button
                type="button"
                id="nativeShareBtn"
                class="px-3.5 py-2 rounded-xl bg-ymca-red hover:bg-ymca-crimson text-white transition"
              >
                Share
              </button>
              <a
                href="https://wa.me/?text=<?= urlencode($shareText . ' ' . $shareUrl) ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white transition"
              >
                WhatsApp
              </a>
              <a
                href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($shareUrl) ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="px-3.5 py-2 rounded-xl bg-[#1877F2] hover:opacity-90 text-white transition"
              >
                Facebook
              </a>
              <a
                href="https://t.me/share/url?url=<?= urlencode($shareUrl) ?>&text=<?= urlencode($shareTitle) ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="px-3.5 py-2 rounded-xl bg-ymca-blue hover:opacity-90 text-white transition"
              >
                Telegram
              </a>
              <button
                type="button"
                id="copyLinkBtn"
                class="px-3.5 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white hover:border-ymca-blue transition"
              >
                Copy Link
              </button>
            </div>
          </div>

          <hr class="border-slate-200 dark:border-slate-800" />

          <div class="space-y-4 text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed">
<?php foreach ($bodyParagraphs as $para): ?>
            <p><?= nl2br(e($para)) ?></p>
<?php endforeach; ?>
          </div>

          <div class="pt-6 border-t border-slate-200 dark:border-slate-800 flex flex-wrap items-center justify-between gap-4">
            <a href="blog.php" class="px-5 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-900 dark:text-white text-xs sm:text-sm font-bold transition">
              &larr; Browse More Stories
            </a>
            <a href="index.php#join" class="px-5 py-2.5 rounded-xl bg-ymca-red hover:bg-ymca-crimson text-white text-xs sm:text-sm font-bold transition">
              Join YMCA of Pamunugama &rarr;
            </a>
          </div>
        </div>
      </div>

      <div class="mt-14">
        <h2 class="font-display font-extrabold text-2xl text-slate-900 dark:text-white mb-6">More Stories from Our Movement</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
<?php foreach ($relatedPosts as $rel): ?>
          <div class="surface-card rounded-2xl p-5 flex flex-col justify-between">
            <div>
              <span class="inline-block px-2.5 py-0.5 rounded-full bg-ymca-blue/10 text-ymca-blue dark:text-ymca-cyan text-[11px] font-bold mb-2">
                <?= e($rel['pillar'] ?? '') ?>
              </span>
              <h3 class="font-display font-bold text-base text-slate-900 dark:text-white leading-snug">
                <?= e($rel['title'] ?? '') ?>
              </h3>
            </div>
            <a href="story.php?slug=<?= urlencode($rel['slug'] ?? '') ?>" class="mt-4 text-xs font-bold text-ymca-red hover:underline">
              Read Full Story &rarr;
            </a>
          </div>
<?php endforeach; ?>
        </div>
      </div>
    </div>
  </article>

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

    const storyPhotos = <?= json_encode(array_map(fn($u) => url($u), $photos), JSON_HEX_TAG) ?>;
    function selectStoryPhoto(idx) {
      if (!storyPhotos[idx]) return;
      const mainImg = document.getElementById('mainStoryPhoto');
      const counter = document.getElementById('photoCounter');
      const thumbs = document.querySelectorAll('.story-thumb');
      if (mainImg) mainImg.src = storyPhotos[idx];
      if (counter) counter.textContent = `Photo ${idx + 1} / ${storyPhotos.length} (Max 5)`;
      thumbs.forEach((el, i) => {
        const active = i === idx;
        el.classList.toggle('border-ymca-red', active);
        el.classList.toggle('ring-2', active);
        el.classList.toggle('ring-ymca-red/30', active);
        el.classList.toggle('opacity-75', !active);
        el.classList.toggle('border-transparent', !active);
      });
    }

    const shareData = {
      title: <?= json_encode($shareTitle, JSON_HEX_TAG) ?>,
      text: <?= json_encode($shareText, JSON_HEX_TAG) ?>,
      url: <?= json_encode($shareUrl, JSON_HEX_TAG) ?>,
    };

    const copyBtn = document.getElementById('copyLinkBtn');
    if (copyBtn) {
      copyBtn.addEventListener('click', async () => {
        try {
          await navigator.clipboard.writeText(shareData.url);
          copyBtn.textContent = 'Copied!';
          setTimeout(() => { copyBtn.textContent = 'Copy Link'; }, 2000);
        } catch (e) {
          prompt('Copy this story link:', shareData.url);
        }
      });
    }

    const nativeShareBtn = document.getElementById('nativeShareBtn');
    if (nativeShareBtn) {
      nativeShareBtn.addEventListener('click', async () => {
        if (navigator.share) {
          try {
            await navigator.share(shareData);
            return;
          } catch (e) {}
        }
        window.open('https://wa.me/?text=' + encodeURIComponent(shareData.text + ' ' + shareData.url), '_blank', 'noopener,noreferrer');
      });
    }
  </script>
</body>
</html>