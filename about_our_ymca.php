<?php
require __DIR__ . '/lib/core.php';
$c = content();
$hex = fn($k) => json_encode(preg_match('/^#[0-9a-f]{6}$/i', $c[$k] ?? '') ? $c[$k] : '#E00034');
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>About Our YMCA — <?= e($c['site_title']) ?></title>
  <meta name="description" content="Discover YMCA of Pamunugama, its history, board members and staff." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: { extend: {
        fontFamily: { sans: ['Inter', 'sans-serif'], display: ['Plus Jakarta Sans', 'sans-serif'] },
        colors: { ymca: {
          red: <?= $hex('color_red') ?>, crimson: <?= $hex('color_crimson') ?>,
          blue: <?= $hex('color_blue') ?>, cyan: <?= $hex('color_cyan') ?>,
          orange: <?= $hex('color_orange') ?>, purple: '#7B2CBF',
          navy: <?= $hex('color_navy') ?>, slate: '#131C31'
        }}
      }}
    };
  </script>
  <style>
    :root {
      --bg-primary:#F8FAFC; --bg-secondary:#FFFFFF; --bg-tertiary:#F1F5F9;
      --text-primary:#0F172A; --text-secondary:#475569; --text-muted:#64748B;
      --border-color:rgba(15,23,42,.08); --glass-bg:rgba(255,255,255,.84);
      --card-shadow:0 12px 32px -8px rgba(15,23,42,.07);
      --card-hover-shadow:0 22px 44px -12px rgba(224,0,52,.14);
    }
    html.dark {
      --bg-primary:#090E1A; --bg-secondary:#111827; --bg-tertiary:#1E293B;
      --text-primary:#F8FAFC; --text-secondary:#CBD5E1; --text-muted:#94A3B8;
      --border-color:rgba(255,255,255,.09); --glass-bg:rgba(17,24,39,.85);
      --card-shadow:0 12px 32px -8px rgba(0,0,0,.45);
      --card-hover-shadow:0 22px 44px -12px rgba(0,137,208,.22);
    }
    body{background:var(--bg-primary);color:var(--text-primary);transition:background-color .35s ease,color .35s ease;overflow-x:hidden}
    .surface-card{background:var(--bg-secondary);border:1px solid var(--border-color);box-shadow:var(--card-shadow);transition:transform .35s cubic-bezier(.22,1,.36,1),box-shadow .35s ease}
    .surface-card:hover{transform:translateY(-5px);box-shadow:var(--card-hover-shadow)}
    .glass-nav{background:var(--glass-bg);backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);border-bottom:1px solid var(--border-color)}
    .hero-mesh{background:radial-gradient(at 12% 18%,rgba(224,0,52,.15) 0,transparent 52%),radial-gradient(at 88% 15%,rgba(0,137,208,.16) 0,transparent 52%),radial-gradient(at 72% 85%,rgba(244,121,32,.13) 0,transparent 52%)}
    html.dark .hero-mesh{background:radial-gradient(at 15% 20%,rgba(224,0,52,.24) 0,transparent 55%),radial-gradient(at 85% 18%,rgba(0,137,208,.22) 0,transparent 55%),radial-gradient(at 65% 85%,rgba(244,121,32,.15) 0,transparent 55%)}
    .history-copy{color:var(--text-secondary);line-height:1.9}
    .history-copy p{margin-top:1rem}
    .history-copy strong{color:var(--text-primary);font-weight:700}
    .timeline{position:relative}
    .timeline:before{content:"";position:absolute;left:19px;top:8px;bottom:8px;width:2px;background:linear-gradient(to bottom,#E00034,#0089D0,#F47920);opacity:.55}
    .timeline-item{position:relative;padding-left:58px}
    .timeline-dot{position:absolute;left:9px;top:7px;width:22px;height:22px;border-radius:50%;background:#E00034;border:5px solid var(--bg-primary);box-shadow:0 0 0 2px rgba(224,0,52,.25)}
    .history-img{width:100%;height:100%;object-fit:cover;transition:transform .7s ease}
    .image-wrap:hover .history-img{transform:scale(1.045)}
    .reveal{opacity:0;transform:translateY(22px);transition:opacity .7s ease,transform .7s ease}
    .reveal.visible{opacity:1;transform:translateY(0)}
    .anchor-offset{scroll-margin-top:110px}
    ::-webkit-scrollbar{width:9px}::-webkit-scrollbar-track{background:var(--bg-primary)}::-webkit-scrollbar-thumb{background:#94A3B8;border-radius:999px}::-webkit-scrollbar-thumb:hover{background:<?= e($c['color_red'] ?? '#E00034') ?>}
    @media(prefers-reduced-motion:reduce){*,*:before,*:after{scroll-behavior:auto!important;transition:none!important;animation:none!important}.reveal{opacity:1;transform:none}}
  </style>
  <script>
    (function(){const saved=localStorage.getItem('ymca-pamunugama-theme');const prefers=window.matchMedia('(prefers-color-scheme: dark)').matches;if(saved==='dark'||(!saved&&prefers))document.documentElement.classList.add('dark')})();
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

  <main class="min-h-[62vh]">
    <section class="hero-mesh relative overflow-hidden border-b border-slate-200/70 dark:border-slate-800">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 sm:py-28 lg:py-32">
        <div class="max-w-4xl mx-auto text-center">
          <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/85 dark:bg-slate-800/85 border border-slate-200/80 dark:border-slate-700 text-xs font-bold uppercase tracking-[.18em] text-ymca-red shadow-sm">
            <span class="w-2 h-2 rounded-full bg-ymca-blue"></span>
            YMCA of Pamunugama
          </span>
          <h1 class="mt-7 font-display font-extrabold text-4xl sm:text-5xl lg:text-6xl tracking-tight text-slate-900 dark:text-white leading-[1.12]">
            About Our YMCA <span class="text-transparent bg-clip-text bg-gradient-to-r from-ymca-red via-ymca-orange to-ymca-blue">Moment</span>
          </h1>
          <p class="mt-6 max-w-2xl mx-auto text-base sm:text-lg text-slate-600 dark:text-slate-300 leading-relaxed">
            Discover our story, the people who guide our work, and the community behind YMCA of Pamunugama.
          </p>

          <div class="mt-11 grid sm:grid-cols-2 gap-5 max-w-2xl mx-auto text-left">
            <a href="pamunugama_our_history.php" class="group surface-card rounded-2xl p-6 sm:p-7 flex items-center justify-between gap-5 focus:outline-none focus:ring-2 focus:ring-ymca-red focus:ring-offset-2 dark:focus:ring-offset-slate-950">
              <div>
                <span class="text-xs font-extrabold uppercase tracking-[.18em] text-ymca-red">Discover our journey</span>
                <h2 class="mt-2 font-display font-extrabold text-2xl text-slate-900 dark:text-white">History</h2>
                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Explore the story and milestones of the YMCA.</p>
              </div>
              <span class="shrink-0 w-12 h-12 rounded-xl bg-ymca-red/10 text-ymca-red flex items-center justify-center group-hover:bg-ymca-red group-hover:text-white transition-colors" aria-hidden="true">
                <svg class="w-6 h-6 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
              </span>
            </a>

            <a href="board.php" class="group surface-card rounded-2xl p-6 sm:p-7 flex items-center justify-between gap-5 focus:outline-none focus:ring-2 focus:ring-ymca-blue focus:ring-offset-2 dark:focus:ring-offset-slate-950">
              <div>
                <span class="text-xs font-extrabold uppercase tracking-[.18em] text-ymca-blue">Meet our people</span>
                <h2 class="mt-2 font-display font-extrabold text-2xl text-slate-900 dark:text-white">Board of Members &amp; Staff</h2>
                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Get to know the team serving our YMCA community.</p>
              </div>
              <span class="shrink-0 w-12 h-12 rounded-xl bg-ymca-blue/10 text-ymca-blue flex items-center justify-center group-hover:bg-ymca-blue group-hover:text-white transition-colors" aria-hidden="true">
                <svg class="w-6 h-6 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
              </span>
            </a>
          </div>
        </div>
      </div>
      <div class="pointer-events-none absolute -top-24 -left-24 w-72 h-72 rounded-full bg-ymca-red/10 blur-3xl"></div>
      <div class="pointer-events-none absolute -bottom-28 -right-20 w-80 h-80 rounded-full bg-ymca-blue/10 blur-3xl"></div>
    </section>
  </main>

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

    const themeToggle = document.getElementById('themeToggle');
    themeToggle?.addEventListener('click', () => {
      const isDark = document.documentElement.classList.toggle('dark');
      localStorage.setItem('ymca-pamunugama-theme', isDark ? 'dark' : 'light');
    });

    document.getElementById('mobileMenuBtn')?.addEventListener('click', () => {
      document.getElementById('mobileMenu')?.classList.toggle('hidden');
    });
  </script>
</body>
</html>
