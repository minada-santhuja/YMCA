<?php
require __DIR__ . '/lib/core.php';
require_once __DIR__ . '/lib/story_helper.php';
$c = content();
$hex = fn($k) => json_encode(preg_match('/^#[0-9a-f]{6}$/i', $c[$k]) ? $c[$k] : '#E00034');
// Full class names are written out so Tailwind can detect them
$colors = [
  'red'    => ['solid'=>'bg-ymca-red','soft'=>'bg-ymca-red/10 text-ymca-red','text'=>'text-ymca-red','hover'=>'hover:bg-ymca-red dark:hover:bg-ymca-red'],
  'blue'   => ['solid'=>'bg-ymca-blue','soft'=>'bg-ymca-blue/10 text-ymca-blue','text'=>'text-ymca-blue','hover'=>'hover:bg-ymca-blue dark:hover:bg-ymca-blue'],
  'orange' => ['solid'=>'bg-ymca-orange','soft'=>'bg-ymca-orange/10 text-ymca-orange','text'=>'text-ymca-orange','hover'=>'hover:bg-ymca-orange dark:hover:bg-ymca-orange'],
  'green'  => ['solid'=>'bg-emerald-600','soft'=>'bg-emerald-600/10 text-emerald-600','text'=>'text-emerald-600','hover'=>'hover:bg-emerald-600 dark:hover:bg-emerald-600'],
  'purple' => ['solid'=>'bg-purple-600','soft'=>'bg-purple-600/10 text-purple-600','text'=>'text-purple-600','hover'=>'hover:bg-purple-600 dark:hover:bg-purple-600'],
];
function story_meta(array $s): string {
  $ts = strtotime($s['date']);
  return implode(' • ', array_filter([$ts ? date('F j, Y', $ts) : '', $s['tag']]));
}
function custom_sections(array $c, string $after): void {
  foreach ($c['custom'] as $x) {
    if ($x['visible'] && $x['after'] === $after) include __DIR__ . '/lib/custom.php';
  }
}
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= e($c['site_title']) ?></title>
  <meta name="description" content="<?= e($c['description']) ?>" />

  <!-- Google Fonts: Plus Jakarta Sans & Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet" />

  <!-- Tailwind CSS CDN -->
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
    /* ==========================================================================
       CSS Custom Properties & Dual Theme Engine (Light / Dark Mode)
       ========================================================================== */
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

    /* Animated Gradient Mesh for Hero */
    .hero-mesh {
      background:
        radial-gradient(at 12% 18%, rgba(224, 0, 52, 0.16) 0px, transparent 52%),
        radial-gradient(at 88% 15%, rgba(0, 137, 208, 0.18) 0px, transparent 52%),
        radial-gradient(at 72% 85%, rgba(244, 121, 32, 0.14) 0px, transparent 52%);
      animation: meshShift 14s ease-in-out infinite alternate;
    }

    html.dark .hero-mesh {
      background:
        radial-gradient(at 15% 20%, rgba(224, 0, 52, 0.25) 0px, transparent 55%),
        radial-gradient(at 85% 18%, rgba(0, 137, 208, 0.24) 0px, transparent 55%),
        radial-gradient(at 65% 85%, rgba(244, 121, 32, 0.16) 0px, transparent 55%);
    }

    @keyframes meshShift {
      0% { background-position: 0% 0%; }
      100% { background-position: 100% 100%; }
    }

    /* Floating Animation */
    @keyframes floatSlow {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-10px); }
    }

    .animate-float {
      animation: floatSlow 5s ease-in-out infinite;
    }

    /* Scroll Reveal Classes */
    .reveal {
      opacity: 0;
      transform: translateY(28px);
      transition: opacity 0.75s cubic-bezier(0.22, 1, 0.36, 1),
                  transform 0.75s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .reveal.active {
      opacity: 1;
      transform: translateY(0);
    }

    /* Custom Scrollbar */
    ::-webkit-scrollbar {
      width: 9px;
    }
    ::-webkit-scrollbar-track {
      background: var(--bg-primary);
    }
    ::-webkit-scrollbar-thumb {
      background: #94A3B8;
      border-radius: 999px;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: <?= e($c['color_red']) ?>;
    }
  
    #heroSlideshow .hero-slide {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      opacity: 0;
      transition: opacity 0.9s ease-in-out;
      will-change: opacity;
      pointer-events: none;
    }
    #heroSlideshow .hero-slide.is-active {
      opacity: 0.92;
      z-index: 1;
    }
    #heroSlideshow .hero-dot {
      border: 0;
      padding: 0;
      cursor: pointer;
    }
</style>

  <!-- Prevent Flash of Unstyled Theme -->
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
<?php if ($c['ribbon_show']): ?>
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
        <!-- Brand Logo (Authentic YMCA Red Triangle + Typography) -->
        <a href="#home" class="flex items-center gap-3 group focus:outline-none">
          <div class="w-11 h-11 rounded-xl bg-white dark:bg-slate-800 shadow-md flex items-center justify-center p-1.5 border border-slate-200/70 dark:border-slate-700 group-hover:scale-105 transition-transform">
<?php
              $logoLight = trim((string)($c['logo_light'] ?? '')) ?: trim((string)($c['logo'] ?? ''));
              $logoDark  = trim((string)($c['logo_dark'] ?? '')) ?: $logoLight;
            ?>
<?php if ($logoLight !== '' || $logoDark !== ''): ?>
<?php if ($logoLight !== ''): ?>
            <img src="<?= url($logoLight) ?>" alt="" class="w-full h-full object-contain dark:hidden" />
<?php endif; ?>
<?php if ($logoDark !== ''): ?>
            <img src="<?= url($logoDark) ?>" alt="" class="w-full h-full object-contain hidden dark:block" />
<?php elseif ($logoLight === ''): ?>
<?php endif; ?>
<?php else: ?>
            <!-- Custom SVG YMCA Inverted Triangle Emblem -->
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

        <!-- Desktop Menu -->
        <nav class="hidden lg:flex items-center gap-7 text-sm font-semibold text-slate-700 dark:text-slate-200">
<?php foreach ($c['menu'] as $m): ?>
          <a href="<?= url($m['url']) ?>" class="hover:text-ymca-red dark:hover:text-ymca-cyan transition"><?= e($m['label']) ?></a>
<?php endforeach; ?>
        </nav>

        <!-- Actions: Theme Toggle + Join Button + Mobile Hamburger -->
        <div class="flex items-center gap-2.5 sm:gap-3">
          <!-- Dark / Light Mode Toggle Button -->
          <button
            id="themeToggle"
            type="button"
            aria-label="Toggle Dark or Light Mode"
            class="p-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white/80 dark:bg-slate-800/80 text-slate-700 dark:text-amber-300 hover:border-ymca-red dark:hover:border-ymca-cyan transition-all shadow-sm"
            title="Switch Light / Dark Theme"
          >
            <!-- Sun Icon (shown in dark mode) -->
            <svg id="sunIcon" class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <circle cx="12" cy="12" r="5" />
              <path stroke-linecap="round" d="M12 1v2m0 18v2M4.22 4.22l1.42 1.42m12.72 12.72l1.42 1.42M1 12h2m18 0h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42" />
            </svg>
            <!-- Moon Icon (shown in light mode) -->
            <svg id="moonIcon" class="w-5 h-5 block dark:hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" />
            </svg>
          </button>

          <!-- Primary CTA -->
          <a href="<?= url($c['cta_url']) ?>" class="hidden sm:inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-ymca-red hover:bg-ymca-crimson text-white font-semibold text-sm shadow-md shadow-ymca-red/25 hover:shadow-lg hover:shadow-ymca-red/35 transition-all">
            <span><?= e($c['cta_label']) ?></span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
            </svg>
          </a>

          <!-- Mobile Drawer Trigger -->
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

    <!-- Mobile Dropdown Drawer -->
    <div id="mobileMenu" class="hidden lg:hidden border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-6 py-5 space-y-3">
<?php foreach ($c['menu'] as $m): ?>
      <a href="<?= url($m['url']) ?>" class="block py-2 font-semibold text-slate-700 dark:text-slate-200 hover:text-ymca-red"><?= e($m['label']) ?></a>
<?php endforeach; ?>
      <a href="<?= url($c['cta_url']) ?>" class="block mt-3 text-center py-3 rounded-xl bg-ymca-red text-white font-semibold"><?= e($c['cta_mobile']) ?></a>
    </div>
  </header>
<?php foreach ($c['layout'] as $row): ?>
<?php if ($row['visible']): switch ($row['key']): case 'hero': ?>
  <section id="home" class="relative hero-mesh pt-12 pb-20 lg:pt-20 lg:pb-28 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

        <!-- Left Hero Copy -->
        <div class="lg:col-span-7 space-y-6 reveal">
          <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-white/90 dark:bg-slate-800/90 border border-slate-200/80 dark:border-slate-700 shadow-sm text-xs sm:text-sm font-semibold text-ymca-blue dark:text-ymca-cyan">
            <span class="w-2 h-2 rounded-full bg-ymca-red"></span>
            <span><?= e($c['hero_badge']) ?></span>
          </div>

          <h1 class="font-display font-extrabold text-4xl sm:text-5xl lg:text-6xl tracking-tight leading-[1.12] text-slate-900 dark:text-white">
            <?= e($c['hero_title']) ?> <br />
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-ymca-red via-ymca-orange to-ymca-blue">
              <?= e($c['hero_highlight']) ?>
            </span>
          </h1>

          <p class="text-base sm:text-lg text-slate-600 dark:text-slate-300 max-w-2xl leading-relaxed">
            <?= rich($c['hero_text']) ?>
          </p>

          <!-- Dual Hero CTAs -->
          <div class="flex flex-wrap items-center gap-4 pt-2">
            <a href="<?= url($c['hero_btn1_url']) ?>" class="px-7 py-3.5 rounded-2xl bg-ymca-red hover:bg-ymca-crimson text-white font-semibold shadow-lg shadow-ymca-red/25 hover:-translate-y-0.5 transition-all">
              <?= e($c['hero_btn1']) ?>
            </a>
            <a href="<?= url($c['hero_btn2_url']) ?>" class="px-7 py-3.5 rounded-2xl bg-white dark:bg-slate-800 text-slate-900 dark:text-white border border-slate-200 dark:border-slate-700 hover:border-ymca-blue font-semibold shadow-sm hover:-translate-y-0.5 transition-all flex items-center gap-2">
              <span><?= e($c['hero_btn2']) ?></span>
              <span class="text-ymca-blue font-bold">&rarr;</span>
            </a>
          </div>

          <!-- Vision 2030 Mini Tags -->
          <div class="pt-4 flex flex-wrap items-center gap-3 text-xs font-semibold text-slate-500 dark:text-slate-400">
<?php foreach (lines($c['hero_tags']) as $tag): ?>
            <span class="px-3 py-1 rounded-lg bg-slate-200/70 dark:bg-slate-800"><?= e($tag) ?></span>
<?php endforeach; ?>
          </div>
        </div>

        <!-- Right Hero Visual Card Stack -->
        <div class="lg:col-span-5 relative reveal">
<?php
          $heroSlides = [];
          foreach (['hero_image', 'hero_photo_2', 'hero_photo_3', 'hero_photo_4', 'hero_photo_5'] as $hk) {
            $hv = trim((string)($c[$hk] ?? ''));
            if ($hv !== '') $heroSlides[] = $hv;
          }
          if (!$heroSlides) $heroSlides[] = '';
          $heroSec = (int)($c['hero_slide_seconds'] ?? 4);
          if ($heroSec < 2) $heroSec = 2;
          if ($heroSec > 12) $heroSec = 12;
        ?>
          <div class="relative rounded-3xl overflow-hidden shadow-2xl border-4 border-white dark:border-slate-800 bg-slate-900" id="heroSlideshow" data-interval="<?= (int)$heroSec * 1000 ?>">
            <div class="relative w-full h-[380px] sm:h-[430px]">
<?php foreach ($heroSlides as $hi => $hsrc): ?>
              <img
                src="<?= $hsrc !== '' ? url($hsrc) : '' ?>"
                alt="<?= e($c['hero_img_title']) ?>"
                class="hero-slide<?= $hi === 0 ? ' is-active' : '' ?>"
                data-slide="<?= (int)$hi ?>"
                <?= $hsrc === '' ? 'hidden' : '' ?>
                loading="<?= $hi === 0 ? 'eager' : 'lazy' ?>"
              />
<?php endforeach; ?>
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/30 to-transparent pointer-events-none"></div>

            <!-- Bottom Overlay Info -->
            <div class="absolute bottom-5 left-5 right-5 text-white z-10">
              <span class="inline-block px-3 py-1 rounded-full bg-ymca-orange text-white text-xs font-bold mb-2">
                <?= e($c['hero_img_badge']) ?>
              </span>
              <h2 class="font-display font-bold text-xl leading-snug">
                <?= e($c['hero_img_title']) ?>
              </h2>
              <p class="text-xs text-slate-300 mt-1">
                <?= e($c['hero_img_text']) ?>
              </p>
<?php if (count($heroSlides) > 1): ?>
              <div class="mt-3 flex items-center gap-2" id="heroDots" aria-label="Slideshow controls">
<?php foreach ($heroSlides as $hi => $_): ?>
                <button type="button" class="hero-dot h-2 rounded-full transition-all <?= $hi === 0 ? 'w-6 bg-white' : 'w-2 bg-white/50' ?>" data-slide="<?= (int)$hi ?>" aria-label="Slide <?= (int)$hi + 1 ?>"></button>
<?php endforeach; ?>
              </div>
<?php endif; ?>
            </div>
          </div>

          <!-- Floating Glass Highlight Badge -->
<?php if ($c['float_show']): ?>
          <div class="hidden sm:flex items-center gap-3.5 p-4 rounded-2xl surface-card absolute -bottom-6 -left-6 max-w-xs animate-float">
            <div class="w-12 h-12 rounded-xl bg-ymca-blue/15 text-ymca-blue flex items-center justify-center shrink-0">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
              </svg>
            </div>
            <div>
              <p class="text-xs font-bold uppercase tracking-wider text-ymca-red"><?= e($c['float_label']) ?></p>
              <p class="text-sm font-bold text-slate-900 dark:text-white"><?= e($c['float_title']) ?></p>
              <p class="text-xs text-slate-500 dark:text-slate-400"><?= e($c['float_text']) ?></p>
            </div>
          </div>
<?php endif; ?>
        </div>

      </div>
    </div>
  </section>
<?php break; case 'about': ?>
  <section id="about" class="py-20 lg:py-24 px-6 sm:px-10 lg:px-16">
    <div class="max-w-6xl mx-auto">
      <div class="text-center max-w-4xl mx-auto mb-14 reveal">
        <span class="text-ymca-red font-bold text-xs uppercase tracking-widest"><?= e($c['about_eyebrow']) ?></span>
        <h2 class="font-display font-extrabold text-3xl sm:text-4xl mt-2 text-slate-900 dark:text-white">
          <?= e($c['about_title']) ?> <span class="text-ymca-blue"><?= e($c['about_highlight']) ?></span>
        </h2>

        <!-- Short intro -->
        <p class="mt-6 text-base sm:text-lg text-slate-600 dark:text-slate-300 max-w-2xl mx-auto leading-relaxed">
          <?= rich($c['about_text'] ?? '') ?>
        </p>

        <!-- Two About pages -->
        <div class="mt-10 grid sm:grid-cols-2 gap-5 max-w-2xl mx-auto text-left">
          <a href="<?= url($c['vision_btn1_url'] ?? 'history.php') ?>"
             class="group surface-card rounded-2xl p-6 sm:p-7 flex items-center justify-between gap-4 focus:outline-none focus:ring-2 focus:ring-ymca-red focus:ring-offset-2 dark:focus:ring-offset-slate-950">
            <div>
              <span class="text-xs font-extrabold uppercase tracking-[.18em] text-ymca-red">Discover our journey</span>
              <h3 class="mt-2 font-display font-extrabold text-xl sm:text-2xl text-slate-900 dark:text-white">
                <?= e($c['vision_btn1_label'] ?? 'About YMCA Moment') ?>
              </h3>
              <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Explore history and milestones of the movement.</p>
            </div>
            <span class="shrink-0 w-11 h-11 rounded-xl bg-ymca-red/10 text-ymca-red flex items-center justify-center group-hover:bg-ymca-red group-hover:text-white transition-colors" aria-hidden="true">
              <svg class="w-5 h-5 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
            </span>
          </a>

          <a href="<?= url($c['vision_btn2_url'] ?? 'about_our_ymca.php') ?>"
             class="group surface-card rounded-2xl p-6 sm:p-7 flex items-center justify-between gap-4 focus:outline-none focus:ring-2 focus:ring-ymca-blue focus:ring-offset-2 dark:focus:ring-offset-slate-950">
            <div>
              <span class="text-xs font-extrabold uppercase tracking-[.18em] text-ymca-blue">Local association</span>
              <h3 class="mt-2 font-display font-extrabold text-xl sm:text-2xl text-slate-900 dark:text-white">
                <?= e($c['vision_btn2_label'] ?? 'About Our YMCA Moment') ?>
              </h3>
              <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">History, board members and staff of Pamunugama YMCA.</p>
            </div>
            <span class="shrink-0 w-11 h-11 rounded-xl bg-ymca-blue/10 text-ymca-blue flex items-center justify-center group-hover:bg-ymca-blue group-hover:text-white transition-colors" aria-hidden="true">
              <svg class="w-5 h-5 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
            </span>
          </a>
        </div>

        <!-- 3. World YMCA Vision 2030 Section -->
        <div class="mt-12 pt-10 border-t border-slate-200/70 dark:border-slate-800 max-w-3xl mx-auto">
          <span class="inline-block px-3.5 py-1 rounded-full bg-ymca-blue/10 text-ymca-blue dark:text-ymca-cyan text-xs font-bold uppercase tracking-wider mb-3">
            <?= e($c['vision_eyebrow'] ?? 'World YMCA Vision 2030') ?>
          </span>
          <p class="text-slate-600 dark:text-slate-300 leading-relaxed text-sm sm:text-base">
            <?= rich($c['vision_text'] ?? 'Guided by <strong>World YMCA Vision 2030</strong>, the YMCA movement empowers young people and communities around the globe through four strategic pillars to create lasting, positive change.') ?>
          </p>
        </div>
      </div>

      <!-- World YMCA Vision 2030: 4 Pillars Grid -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Pillar 1: Community Wellbeing -->
        <div class="surface-card rounded-3xl p-6 reveal">
          <div class="w-12 h-12 rounded-2xl bg-ymca-red/10 text-ymca-red flex items-center justify-center mb-5">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
            </svg>
          </div>
          <h3 class="font-display font-bold text-lg text-slate-900 dark:text-white mb-2">Community Wellbeing</h3>
          <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
            Supporting physical, mental, and social health so young people and families thrive in safe, supportive, and resilient communities.
          </p>
        </div>

        <!-- Pillar 2: Meaningful Work -->
        <div class="surface-card rounded-3xl p-6 reveal" style="transition-delay: 80ms;">
          <div class="w-12 h-12 rounded-2xl bg-ymca-blue/10 text-ymca-blue flex items-center justify-center mb-5">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
          </div>
          <h3 class="font-display font-bold text-lg text-slate-900 dark:text-white mb-2">Meaningful Work</h3>
          <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
            Building skills, leadership, entrepreneurship, and opportunities that prepare youth for dignified and fulfilling livelihoods.
          </p>
        </div>

        <!-- Pillar 3: Sustainable Planet -->
        <div class="surface-card rounded-3xl p-6 reveal" style="transition-delay: 160ms;">
          <div class="w-12 h-12 rounded-2xl bg-emerald-600/10 text-emerald-600 flex items-center justify-center mb-5">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
          <h3 class="font-display font-bold text-lg text-slate-900 dark:text-white mb-2">Sustainable Planet</h3>
          <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
            Championing environmental stewardship, climate action, and coastal protection to care for our shared home for future generations.
          </p>
        </div>

        <!-- Pillar 4: Just World -->
        <div class="surface-card rounded-3xl p-6 reveal" style="transition-delay: 240ms;">
          <div class="w-12 h-12 rounded-2xl bg-ymca-orange/10 text-ymca-orange flex items-center justify-center mb-5">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
            </svg>
          </div>
          <h3 class="font-display font-bold text-lg text-slate-900 dark:text-white mb-2">Just World</h3>
          <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
            Promoting human rights, peace, equality, and inclusion so every young person can live with dignity and voice.
          </p>
        </div>
      </div>
    </div>
  </section>
<?php break; case 'programs': ?>
  <section id="programs" class="py-20 bg-slate-100/80 dark:bg-slate-900/50 border-y border-slate-200/70 dark:border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12 reveal">
        <div>
          <span class="text-ymca-blue font-bold text-xs uppercase tracking-widest"><?= e($c['programs_eyebrow'] ?: 'What We Do') ?></span>
          <h2 class="font-display font-extrabold text-3xl sm:text-4xl mt-2 text-slate-900 dark:text-white">
            <?= e($c['programs_title'] ?: 'Programs & Social Initiatives') ?>
          </h2>
        </div>

        <!-- Category Filter Pills (Vision 2030 pillars from dashboard) -->
        <div class="flex flex-wrap gap-2" id="programFilters">
          <button type="button" data-filter="all" class="filter-btn active px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-ymca-red text-white shadow-sm transition">
            <?= e($c['programs_all'] ?: 'All Initiatives') ?>
          </button>
<?php foreach ($c['categories'] as $cat): ?>
          <button type="button" data-filter="<?= e($cat['id']) ?>" class="filter-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:text-ymca-red transition">
            <?= e($cat['label']) ?>
          </button>
<?php endforeach; ?>
        </div>
      </div>

      <!-- Programs Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7" id="programsGrid">
<?php foreach ($c['programs'] as $p): $col = $colors[$p['color']] ?? $colors['red']; ?>
        <article class="program-card surface-card rounded-3xl overflow-hidden flex flex-col reveal" data-category="<?= e($p['category']) ?>">
          <div class="h-48 relative overflow-hidden bg-slate-300 dark:bg-slate-700">
<?php if ($p['image'] !== ''): ?>
            <img src="<?= url($p['image']) ?>" alt="<?= e($p['title']) ?>" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" />
<?php endif; if ($p['badge'] !== ''): ?>
            <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-xs font-bold <?= $col['solid'] ?> text-white"><?= e($p['badge']) ?></span>
<?php endif; ?>
          </div>
          <div class="p-6 flex-1 flex flex-col justify-between">
            <div>
              <h3 class="font-display font-bold text-lg text-slate-900 dark:text-white"><?= e($p['title']) ?></h3>
              <p class="text-sm text-slate-600 dark:text-slate-300 mt-2 leading-relaxed"><?= nl2br(e($p['text'])) ?></p>
            </div>
            <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs font-semibold text-ymca-blue">
              <span><?= e($p['meta']) ?></span>
<?php if ($p['link_label'] !== ''): ?>
              <a href="<?= url($p['link_url']) ?>" class="hover:underline"><?= e($p['link_label']) ?></a>
<?php endif; ?>
            </div>
          </div>
        </article>
<?php endforeach; ?>
      </div>
    </div>
  </section>
<?php break; case 'impact': ?>
  <section id="impact" class="py-16 bg-gradient-to-r from-ymca-navy via-[#132247] to-ymca-navy text-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 text-center">
<?php $cc = ['text-ymca-red','text-ymca-cyan','text-ymca-orange','text-emerald-400'];
foreach ($c['counters'] as $i => $n): ?>
        <div class="p-4 reveal" style="transition-delay: <?= (int)$i * 80 ?>ms;">
          <div class="font-display font-extrabold text-4xl sm:text-5xl <?= $cc[$i % 4] ?>">
            <span class="counter" data-target="<?= (int) preg_replace('/\D/', '', $n['number']) ?>">0</span><?= e($n['suffix']) ?>
          </div>
          <p class="text-sm sm:text-base font-semibold text-slate-200 mt-2"><?= e($n['label']) ?></p>
          <p class="text-xs text-slate-400 mt-1"><?= e($n['note']) ?></p>
        </div>
<?php endforeach; ?>
      </div>
    </div>
  </section>
<?php break; case 'blog':
  $latestStories = ymca_latest_posts($c, 3);
?>
  <section id="blog" class="py-20 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12 reveal">
        <div>
          <span class="text-ymca-red font-bold text-xs uppercase tracking-widest"><?= e($c['blog_eyebrow']) ?></span>
          <h2 class="font-display font-extrabold text-3xl sm:text-4xl mt-2 text-slate-900 dark:text-white">
            <?= e($c['blog_title']) ?>
          </h2>
          <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 mt-2 max-w-2xl">
            <?= rich($c['blog_text']) ?>
          </p>
        </div>

        <!-- External Blog & Facebook Quick Links -->
        <div class="flex flex-wrap items-center gap-3">
          <a href="<?= url($c['blog_url']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-ymca-orange/15 text-ymca-orange hover:bg-ymca-orange hover:text-white font-semibold text-xs sm:text-sm transition">
            <span>Official Blogspot</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
            </svg>
          </a>
          <a href="<?= url($c['facebook_url']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#1877F2]/15 text-[#1877F2] hover:bg-[#1877F2] hover:text-white font-semibold text-xs sm:text-sm transition">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
              <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" />
            </svg>
            <span>Facebook Community</span>
          </a>
        </div>
      </div>

      <!-- Latest 03 Blog Stories -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
<?php $hover = ['hover:bg-ymca-red','hover:bg-ymca-blue','hover:bg-ymca-orange']; $tc = ['text-ymca-red','text-ymca-blue','text-ymca-orange'];
foreach ($latestStories as $i => $s):
  $coverImg = $s['image'] ?? ($s['images'][0] ?? '');
  $storyHref = 'story.php?slug=' . urlencode((string)($s['slug'] ?? ''));
  $metaLabel = story_meta(['date' => $s['date'] ?? '', 'tag' => $s['pillar'] ?? ($s['tag'] ?? '')]);
?>
        <article class="surface-card rounded-3xl overflow-hidden flex flex-col reveal" style="transition-delay: <?= ($i % 3) * 100 ?>ms;">
          <div class="h-52 relative bg-slate-300 dark:bg-slate-700">
<?php if ($coverImg !== ''): ?>
            <img src="<?= url($coverImg) ?>" alt="<?= e($s['title']) ?>" class="w-full h-full object-cover" />
<?php endif; ?>
            <div class="absolute bottom-3 left-3 bg-slate-900/85 backdrop-blur-md text-white text-xs font-semibold px-3 py-1 rounded-lg"><?= e($metaLabel) ?></div>
          </div>
          <div class="p-6 flex-1 flex flex-col justify-between">
            <div>
<?php if (!empty($s['sinhala'])): ?>
              <p class="text-xs font-semibold <?= $tc[$i % 3] ?> mb-1"><?= e($s['sinhala']) ?></p>
<?php endif; ?>
              <h3 class="font-display font-bold text-xl text-slate-900 dark:text-white leading-snug"><?= e($s['title']) ?></h3>
              <p class="text-sm text-slate-600 dark:text-slate-300 mt-3 line-clamp-3"><?= e($s['summary']) ?></p>
            </div>
            <a href="<?= e($storyHref) ?>" class="mt-6 block text-center w-full py-3 rounded-xl bg-slate-100 dark:bg-slate-800 <?= $hover[$i % 3] ?> hover:text-white text-slate-900 dark:text-white font-semibold text-sm transition">Read Full Story &rarr;</a>
          </div>
        </article>
<?php endforeach; ?>
      </div>

      <!-- Read More Blogs Button -->
      <div class="mt-12 text-center reveal">
        <a href="blog.php" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-2xl bg-ymca-red hover:bg-ymca-crimson text-white font-semibold text-sm shadow-lg shadow-ymca-red/25 hover:-translate-y-0.5 transition-all">
          <span>Read More Blogs</span>
          <span>&rarr;</span>
        </a>
      </div>
    </div>
  </section>
<?php break; case 'events': ?>
  <section id="events" class="py-20 bg-slate-100/80 dark:bg-slate-900/50 border-t border-slate-200/70 dark:border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-2xl mx-auto mb-14 reveal">
        <span class="text-ymca-blue font-bold text-xs uppercase tracking-widest"><?= e($c['events_eyebrow']) ?></span>
        <h2 class="font-display font-extrabold text-3xl sm:text-4xl mt-2 text-slate-900 dark:text-white">
          <?= e($c['events_title']) ?>
        </h2>
      </div>

      <div class="space-y-5 max-w-4xl mx-auto">
<?php foreach ($c['events'] as $ev):
  $ts = strtotime($ev['date']) ?: null;
  if ($c['events_hide_past'] && $ts && $ev['date'] < date('Y-m-d')) continue;
  $col = $colors[$ev['color']] ?? $colors['red']; ?>
        <div class="surface-card rounded-2xl p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-5 reveal">
          <div class="flex items-center gap-5">
            <div class="w-16 h-16 rounded-2xl <?= $col['solid'] ?> text-white flex flex-col items-center justify-center shrink-0 shadow-md">
              <span class="text-xs font-bold uppercase"><?= $ts ? date('M', $ts) : '' ?></span>
              <span class="font-display font-extrabold text-2xl leading-none"><?= $ts ? date('d', $ts) : '--' ?></span>
            </div>
            <div>
              <span class="text-xs font-bold <?= $col['text'] ?> uppercase"><?= e($ev['type']) ?></span>
              <h3 class="font-display font-bold text-lg text-slate-900 dark:text-white"><?= e($ev['title']) ?></h3>
              <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-0.5"><?= e($ev['place']) ?></p>
            </div>
          </div>
<?php if ($ev['button'] !== ''): ?>
          <button type="button" data-event="<?= e($ev['title']) ?>" onclick="openRsvpModal(this.dataset.event)" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-slate-900 dark:bg-white text-white dark:text-slate-900 <?= $col['hover'] ?> dark:hover:text-white font-semibold text-sm transition shrink-0"><?= e($ev['button']) ?></button>
<?php endif; ?>
        </div>
<?php endforeach; ?>
      </div>
    </div>
  </section>
<?php break; case 'join': ?>
  <section id="join" class="py-20 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

        <!-- Left Info Column -->
        <div class="lg:col-span-5 space-y-6 reveal">
          <span class="text-ymca-red font-bold text-xs uppercase tracking-widest"><?= e($c['join_eyebrow']) ?></span>
          <h2 class="font-display font-extrabold text-3xl sm:text-4xl text-slate-900 dark:text-white">
            <?= e($c['join_title']) ?>
          </h2>
          <p class="text-slate-600 dark:text-slate-300 leading-relaxed">
            <?= nl2br(e($c['join_text'])) ?>
          </p>

          <div class="space-y-4 pt-2">
            <div class="flex items-start gap-4">
              <div class="w-11 h-11 rounded-xl bg-ymca-red/10 text-ymca-red flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
              </div>
              <div>
                <h4 class="font-bold text-slate-900 dark:text-white text-sm">Our Location</h4>
                <p class="text-sm text-slate-600 dark:text-slate-400"><?= nl2br(e($c['address'])) ?></p>
              </div>
            </div>

            <div class="flex items-start gap-4">
              <div class="w-11 h-11 rounded-xl bg-ymca-blue/10 text-ymca-blue flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
              </div>
              <div>
                <h4 class="font-bold text-slate-900 dark:text-white text-sm">Connect Online</h4>
                <p class="text-sm text-slate-600 dark:text-slate-400"><?= nl2br(e($c['online'])) ?></p>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Interactive Form -->
        <div class="lg:col-span-7 reveal">
          <div class="surface-card rounded-3xl p-8 sm:p-10">
            <h3 class="font-display font-bold text-2xl text-slate-900 dark:text-white mb-2"><?= e($c['form_title']) ?></h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 mb-6"><?= e($c['form_text']) ?></p>

            <form id="contactForm" class="space-y-5">
              <input type="hidden" name="type" value="contact" />
              <input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px" />
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                  <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">Full Name *</label>
                  <input name="name" maxlength="100" type="text" required placeholder="e.g., Kasun Perera" class="w-full px-4 py-3 rounded-xl bg-slate-50 dark:bg-slate-800/90 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-ymca-red transition" />
                </div>
                <div>
                  <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">Phone / WhatsApp *</label>
                  <input name="phone" maxlength="30" type="tel" required placeholder="+94 77 123 4567" class="w-full px-4 py-3 rounded-xl bg-slate-50 dark:bg-slate-800/90 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-ymca-red transition" />
                </div>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                  <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">Email</label>
                  <input name="email" maxlength="120" type="email" placeholder="you@example.com" class="w-full px-4 py-3 rounded-xl bg-slate-50 dark:bg-slate-800/90 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-ymca-red transition" />
                </div>
                <div>
                  <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">Subject</label>
                  <select name="interest" class="w-full px-4 py-3 rounded-xl bg-slate-50 dark:bg-slate-800/90 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-ymca-red transition">
<?php foreach (lines($c['interests']) as $opt): ?>
                    <option><?= e($opt) ?></option>
<?php endforeach; ?>
                  </select>
                </div>
              </div>

              <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">Message *</label>
                <textarea name="message" maxlength="1500" rows="4" required placeholder="Write your message here..." class="w-full px-4 py-3 rounded-xl bg-slate-50 dark:bg-slate-800/90 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-ymca-red transition"></textarea>
              </div>

              <button type="submit" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-ymca-red to-ymca-crimson hover:opacity-95 text-white font-bold shadow-lg shadow-ymca-red/25 transition-all">
                <?= e($c['form_button']) ?>
              </button>
            </form>

            <!-- Instant Confirmation Banner (Hidden by default) -->
            <div id="formSuccessBanner" class="hidden mt-5 p-4 rounded-2xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-700 dark:text-emerald-300 text-sm font-medium">
              <?= nl2br(e($c['form_success'])) ?>
            </div>
            <div id="formError" role="alert" class="hidden mt-5 p-4 rounded-2xl bg-red-500/15 border border-red-500/30 text-red-700 dark:text-red-300 text-sm font-medium"></div>
          </div>
        </div>

      </div>
    </div>
  </section>
<?php endswitch; endif; custom_sections($c, $row['key']); endforeach; ?>

  <footer class="bg-slate-950 text-slate-300 pt-16 pb-10 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-12 border-b border-slate-800">
        <!-- Col 1 -->
        <div class="space-y-4">
          <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-white p-1 flex items-center justify-center">
<?php
            $logoLight = trim((string)($c['logo_light'] ?? '')) ?: trim((string)($c['logo'] ?? ''));
            $logoDark  = trim((string)($c['logo_dark'] ?? '')) ?: $logoLight;
          ?>
<?php if ($logoLight !== '' || $logoDark !== ''): ?>
<?php if ($logoLight !== ''): ?><img src="<?= url($logoLight) ?>" alt="" class="w-full h-full object-contain dark:hidden" /><?php endif; ?>
<?php if ($logoDark !== ''): ?><img src="<?= url($logoDark) ?>" alt="" class="w-full h-full object-contain hidden dark:block" /><?php endif; ?>
<?php else: ?>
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

        <!-- Col 2 -->
        <div>
          <h4 class="font-display font-bold text-white text-sm uppercase tracking-wider mb-4">Quick Navigation</h4>
          <ul class="space-y-2.5 text-sm text-slate-400">
<?php foreach ($c['footer_nav'] as $l): ?>
            <li><a href="<?= url($l['url']) ?>" class="hover:text-white transition"><?= e($l['label']) ?></a></li>
<?php endforeach; ?>
          </ul>
        </div>

        <!-- Col 3 -->
        <div>
          <h4 class="font-display font-bold text-white text-sm uppercase tracking-wider mb-4">YMCA Network</h4>
          <ul class="space-y-2.5 text-sm text-slate-400">
<?php foreach ($c['footer_network'] as $l): ?>
            <li><a href="<?= url($l['url']) ?>"<?= str_starts_with($l['url'], '#') ? '' : ' target="_blank" rel="noopener noreferrer"' ?> class="hover:text-ymca-cyan transition"><?= e($l['label']) ?></a></li>
<?php endforeach; ?>
          </ul>
        </div>

        <!-- Col 4 -->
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

  <!-- ========================================================================
       11. INTERACTIVE ARTICLE READER & EVENT RSVP MODAL
       ======================================================================== -->
  <div id="modalBackdrop" class="fixed inset-0 z-50 hidden bg-slate-950/75 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto">
      <button onclick="closeModal()" aria-label="Close Modal" class="absolute top-5 right-5 w-9 h-9 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-ymca-red hover:text-white flex items-center justify-center font-bold transition">
        &times;
      </button>
      <div id="modalContent"></div>
    </div>
  </div>

  <!-- ========================================================================
       12. JAVASCRIPT: THEME ENGINE, ANIMATIONS, COUNTERS, FILTERS & MODALS
       ======================================================================== -->
  <script>
    // 1. Set Current Year in Footer
    document.getElementById('yearNow').textContent = new Date().getFullYear();

    // 2. Dark / Light Theme Toggle with LocalStorage Persistence
    const themeToggleBtn = document.getElementById('themeToggle');
    themeToggleBtn.addEventListener('click', () => {
      const htmlEl = document.documentElement;
      const isDark = htmlEl.classList.toggle('dark');
      localStorage.setItem('ymca-pamunugama-theme', isDark ? 'dark' : 'light');
    });

    // 3. Mobile Menu Toggle
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    mobileMenuBtn.addEventListener('click', () => {
      mobileMenu.classList.toggle('hidden');
    });
    mobileMenu.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => mobileMenu.classList.add('hidden'));
    });

    // 4. Scroll Reveal Animation via IntersectionObserver
    const revealElements = document.querySelectorAll('.reveal');
    const revealObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('active');
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });

    revealElements.forEach(el => revealObserver.observe(el));

    // 5. Animated Impact Counters
    const counters = document.querySelectorAll('.counter');
    let countersStarted = false;

    const counterObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting && !countersStarted) {
          countersStarted = true;
          counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            const duration = 1800;
            const stepTime = 20;
            const steps = duration / stepTime;
            const increment = target / steps;
            let current = 0;

            const timer = setInterval(() => {
              current += increment;
              if (current >= target) {
                counter.textContent = target.toLocaleString();
                clearInterval(timer);
              } else {
                counter.textContent = Math.floor(current).toLocaleString();
              }
            }, stepTime);
          });
        }
      });
    }, { threshold: 0.3 });

    const impactSection = document.getElementById('impact');
    if (impactSection) counterObserver.observe(impactSection);

    // 6. Program Category Filter Logic
    const filterBtns = document.querySelectorAll('.filter-btn');
    const programCards = document.querySelectorAll('.program-card');

    filterBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        // Reset button styles
        filterBtns.forEach(b => {
          b.classList.remove('bg-ymca-red', 'text-white', 'shadow-sm');
          b.classList.add('bg-white', 'dark:bg-slate-800', 'text-slate-700', 'dark:text-slate-300');
        });
        btn.classList.add('bg-ymca-red', 'text-white', 'shadow-sm');
        btn.classList.remove('bg-white', 'dark:bg-slate-800', 'text-slate-700', 'dark:text-slate-300');

        const filter = btn.getAttribute('data-filter');
        programCards.forEach(card => {
          const category = card.getAttribute('data-category');
          if (filter === 'all' || category === filter) {
            card.style.display = 'flex';
          } else {
            card.style.display = 'none';
          }
        });
      });
    });

    // 7. Blog Article Reader Modal Data & Handler
    // Story data comes from the server, already HTML-escaped
    const blogArticles = <?= json_encode(array_map(fn($s) => [
      'tag' => e(story_meta($s)), 'sinhala' => e($s['sinhala']), 'title' => e($s['title']), 'body' => paragraphs($s['body']),
    ], array_values($c['stories'])), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE) ?>;
    const blogUrl = <?= json_encode(e(safe_url($c['blog_url'])), JSON_HEX_TAG) ?>;

    const modalBackdrop = document.getElementById('modalBackdrop');
    const modalContent = document.getElementById('modalContent');

    function openArticleModal(index) {
      const article = blogArticles[index];
      modalContent.innerHTML = `
        <span class="inline-block px-3 py-1 rounded-full bg-ymca-red/10 text-ymca-red text-xs font-bold mb-3">${article.tag}</span>
        <p class="text-xs font-semibold text-ymca-blue mb-1">${article.sinhala}</p>
        <h3 class="font-display font-extrabold text-2xl text-slate-900 dark:text-white mb-4">${article.title}</h3>
        <div class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
          ${article.body}
        </div>
        <div class="mt-6 pt-4 border-t border-slate-200 dark:border-slate-800 flex justify-between items-center">
          <a href="${blogUrl}" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-ymca-blue hover:underline">Visit Official Blogspot &rarr;</a>
          <button onclick="closeModal()" class="px-5 py-2 rounded-xl bg-slate-900 dark:bg-white text-white dark:text-slate-900 text-xs font-bold">Close</button>
        </div>
      `;
      modalBackdrop.classList.remove('hidden');
    }

    function openRsvpModal(eventName) {
      modalContent.innerHTML = `
        <span class="inline-block px-3 py-1 rounded-full bg-ymca-blue/10 text-ymca-blue text-xs font-bold mb-2">Event Registration</span>
        <h3 class="font-display font-extrabold text-xl text-slate-900 dark:text-white mb-2"><span id="rsvpName"></span></h3>
        <p class="text-sm text-slate-600 dark:text-slate-300 mb-5">Reserve your spot with YMCA of Pamunugama. Admission is free and open to the community.</p>
        <form onsubmit="handleRsvpSubmit(event)" class="space-y-4">
          <input type="hidden" name="type" value="rsvp" />
          <input type="hidden" name="event" />
          <input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px" />
          <input type="text" name="name" maxlength="100" required placeholder="Your Full Name" class="w-full px-4 py-3 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm text-slate-900 dark:text-white" />
          <input type="tel" name="phone" maxlength="30" required placeholder="Contact Number / WhatsApp" class="w-full px-4 py-3 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm text-slate-900 dark:text-white" />
          <button type="submit" class="w-full py-3 rounded-xl bg-ymca-red text-white font-bold text-sm hover:bg-ymca-crimson transition">Confirm RSVP</button>
          <p class="form-msg text-sm text-red-600" role="alert"></p>
        </form>
      `;
      modalContent.querySelector('#rsvpName').textContent = eventName;
      modalContent.querySelector('[name="event"]').value = eventName;
      modalBackdrop.classList.remove('hidden');
    }

    // Sends a form to the backend; throws with a readable message if it was not saved
    async function sendForm(form) {
      const button = form.querySelector('[type="submit"]');
      button.disabled = true;
      try {
        const res = await fetch('submit.php', { method: 'POST', body: new FormData(form) });
        const data = await res.json().catch(() => null);
        if (!res.ok || !data || !data.ok) throw new Error((data && data.message) || 'Sorry, this could not be sent. Please try again.');
      } finally {
        button.disabled = false;
      }
    }

    async function handleRsvpSubmit(e) {
      e.preventDefault();
      const form = e.target;
      try { await sendForm(form); }
      catch (err) { form.querySelector('.form-msg').textContent = err.message; return; }
      modalContent.innerHTML = `
        <div class="text-center py-6 space-y-3">
          <div class="w-14 h-14 rounded-full bg-emerald-500/15 text-emerald-500 flex items-center justify-center mx-auto text-2xl font-bold">&#10003;</div>
          <h3 class="font-display font-bold text-xl text-slate-900 dark:text-white">RSVP Confirmed!</h3>
          <p class="text-sm text-slate-600 dark:text-slate-300">We look forward to seeing you at YMCA of Pamunugama, Seththappaduwa.</p>
          <button onclick="closeModal()" class="mt-4 px-6 py-2.5 rounded-xl bg-ymca-red text-white text-sm font-semibold">Done</button>
        </div>
      `;
    }

    function closeModal() {
      modalBackdrop.classList.add('hidden');
    }

    modalBackdrop.addEventListener('click', (e) => {
      if (e.target === modalBackdrop) closeModal();
    });

    // 8. Membership Form Submission Handler
    const membershipForm = document.getElementById('contactForm');
    const formSuccessBanner = document.getElementById('formSuccessBanner');

    if (membershipForm) membershipForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const errorBox = document.getElementById('formError');
      errorBox.classList.add('hidden');
      formSuccessBanner.classList.add('hidden');
      try {
        await sendForm(membershipForm);
        formSuccessBanner.classList.remove('hidden');
        membershipForm.reset();
      } catch (err) {
        errorBox.textContent = err.message;
        errorBox.classList.remove('hidden');
      }
    });
  
    // Hero image slideshow — one image at a time, auto every 3–4s
    (function () {
      const root = document.getElementById('heroSlideshow');
      if (!root) return;
      const slides = Array.from(root.querySelectorAll('.hero-slide')).filter(function (s) {
        return !s.hasAttribute('hidden') && s.getAttribute('src');
      });
      const dots = Array.from(root.querySelectorAll('.hero-dot'));
      if (slides.length < 2) return;

      let i = slides.findIndex(function (s) { return s.classList.contains('is-active'); });
      if (i < 0) i = 0;
      let timer = null;
      const interval = Math.max(3000, parseInt(root.getAttribute('data-interval') || '4000', 10) || 4000);

      function show(n) {
        i = ((n % slides.length) + slides.length) % slides.length;
        slides.forEach(function (s, idx) {
          if (idx === i) s.classList.add('is-active');
          else s.classList.remove('is-active');
        });
        dots.forEach(function (d, idx) {
          if (idx === i) {
            d.classList.add('w-6', 'bg-white');
            d.classList.remove('w-2', 'bg-white/50');
          } else {
            d.classList.add('w-2', 'bg-white/50');
            d.classList.remove('w-6', 'bg-white');
          }
        });
      }

      function start() {
        stop();
        timer = setInterval(function () { show(i + 1); }, interval);
      }
      function stop() {
        if (timer) { clearInterval(timer); timer = null; }
      }

      dots.forEach(function (d) {
        d.addEventListener('click', function () {
          show(parseInt(d.getAttribute('data-slide') || '0', 10) || 0);
          start();
        });
      });

      // pause when tab hidden
      document.addEventListener('visibilitychange', function () {
        if (document.hidden) stop(); else start();
      });

      show(i);
      start();
    })();
</script>
</body>
</html>
