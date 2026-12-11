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
  <title>Our History — <?= e($c['site_title']) ?></title>
  <meta name="description" content="Discover the history of the YMCA movement, from its founding in London in 1844 to its global mission today." />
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


  <!-- History Hero -->
  <section class="hero-mesh border-b border-slate-200/70 dark:border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
      <div class="grid lg:grid-cols-[1.05fr_.95fr] gap-10 items-center">
        <div class="max-w-3xl">
          <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/90 dark:bg-slate-800/90 border border-slate-200/80 dark:border-slate-700 text-xs font-bold uppercase tracking-widest text-ymca-red">
            <span class="w-2 h-2 rounded-full bg-ymca-blue"></span> Since 1844 · A Global Movement
          </span>
          <h1 class="mt-5 font-display font-extrabold text-4xl sm:text-5xl lg:text-6xl tracking-tight text-slate-900 dark:text-white leading-[1.12]">
            A History of <span class="text-transparent bg-clip-text bg-gradient-to-r from-ymca-red via-ymca-orange to-ymca-blue">Changing Lives</span>
          </h1>
          <p class="mt-6 text-base sm:text-lg text-slate-600 dark:text-slate-300 leading-relaxed">
            From a small gathering of twelve young men in London to a worldwide movement serving young people and communities. Explore the people, ideas and milestones that shaped the YMCA.
          </p>
          <div class="mt-8 flex flex-wrap gap-3">
            <a href="#beginning" class="px-5 py-3 rounded-xl bg-ymca-red hover:bg-ymca-crimson text-white font-semibold text-sm shadow-lg shadow-ymca-red/20 transition">Explore the history ↓</a>
            <a href="#timeline" class="px-5 py-3 rounded-xl bg-white/80 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white font-semibold text-sm hover:border-ymca-blue transition">View timeline</a>
          </div>
          <div class="mt-9 flex flex-wrap gap-6 text-sm">
            <div><strong class="block text-2xl font-display text-ymca-red">1844</strong><span class="text-slate-500 dark:text-slate-400">Founded in London</span></div>
            <div><strong class="block text-2xl font-display text-ymca-blue">180+</strong><span class="text-slate-500 dark:text-slate-400">Years of impact</span></div>
            <div><strong class="block text-2xl font-display text-ymca-orange">Global</strong><span class="text-slate-500 dark:text-slate-400">Across communities</span></div>
          </div>
        </div>
        <div class="relative">
          <div class="absolute -inset-4 bg-gradient-to-br from-ymca-red/20 via-ymca-blue/15 to-ymca-orange/20 blur-2xl rounded-[2rem]"></div>
          <div class="relative image-wrap overflow-hidden rounded-[2rem] border border-white/60 dark:border-slate-700 shadow-2xl aspect-[4/3]">
            <img class="history-img" src="https://www.ymca.int/wp-content/webp-express/webp-images/uploads/2023/07/001.-1844-The-YMCA-is-founded-in-London-by-George-Williams-1821-1905-1.jpg.webp" alt="YMCA 180 years anniversary" onerror="this.src='https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1200&q=85';this.onerror=null">
          </div>
          <div class="absolute -bottom-5 -left-3 sm:-left-7 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-xl px-5 py-4">
            <p class="text-xs uppercase tracking-widest font-bold text-slate-500 dark:text-slate-400">The movement began</p>
            <p class="font-display font-extrabold text-2xl text-ymca-red">6 June 1844</p>
            <p class="text-xs text-slate-500 dark:text-slate-400">St Paul's Churchyard, London</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Reading navigation -->
  <section class="py-5 border-b border-slate-200/70 dark:border-slate-800 bg-white/70 dark:bg-slate-950/40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap gap-2">
      <span class="text-xs font-bold uppercase tracking-wider text-slate-500 self-center mr-2">Jump to</span>
      <a href="#beginning" class="px-3 py-2 rounded-lg text-xs font-semibold bg-slate-100 dark:bg-slate-800 hover:text-ymca-red">1844 Origins</a>
      <a href="#global" class="px-3 py-2 rounded-lg text-xs font-semibold bg-slate-100 dark:bg-slate-800 hover:text-ymca-red">Global Movement</a>
      <a href="#sports" class="px-3 py-2 rounded-lg text-xs font-semibold bg-slate-100 dark:bg-slate-800 hover:text-ymca-red">Sports & Education</a>
      <a href="#principles" class="px-3 py-2 rounded-lg text-xs font-semibold bg-slate-100 dark:bg-slate-800 hover:text-ymca-red">Mission & Principles</a>
      <a href="#srilanka" class="px-3 py-2 rounded-lg text-xs font-semibold bg-slate-100 dark:bg-slate-800 hover:text-ymca-red">Sri Lanka</a>
      <a href="#today" class="px-3 py-2 rounded-lg text-xs font-semibold bg-slate-100 dark:bg-slate-800 hover:text-ymca-red">YMCA Today</a>
    </div>
  </section>

  <main>
    <!-- 1844 -->
    <section id="beginning" class="anchor-offset py-16 lg:py-24">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-10 lg:gap-16 items-center">
          <div class="reveal">
            <span class="text-ymca-red text-xs font-extrabold uppercase tracking-[.2em]">Chapter 01 · The Beginning</span>
            <h2 class="mt-3 font-display font-extrabold text-3xl sm:text-4xl text-slate-900 dark:text-white">London, 1844: <span class="text-ymca-red">A simple idea that changed the world</span></h2>
            <div class="history-copy mt-5 text-sm sm:text-base">
              <p>In the middle of the nineteenth century, the Industrial Revolution was transforming Britain. Young men left villages and families to find work in rapidly growing cities. Many faced long working hours, crowded living conditions, loneliness and pressures that made it difficult to maintain a healthy spiritual and social life.</p>
              <p>One of those young workers was <strong>George Williams</strong>, a drapery assistant in London. Concerned about the wellbeing of his fellow workers, he began gathering friends for prayer, Bible study and mutual encouragement.</p>
              <p>On <strong>6 June 1844</strong>, George Williams and eleven other young men formally established the Young Men's Christian Association in London. Their first meeting took place above a drapery business in St Paul's Churchyard. The original purpose was to help young men strengthen their faith and find positive fellowship amid the challenges of city life.</p>
              <p>What began with twelve people was not planned as a global institution. It grew because the need was real: young people needed friendship, guidance, opportunity and a place where they could develop in body, mind and spirit.</p>
            </div>
            <div class="mt-7 p-5 rounded-2xl bg-ymca-red/5 border-l-4 border-ymca-red">
              <p class="font-display font-bold text-slate-900 dark:text-white">“A movement that began with twelve young men grew into a worldwide community.”</p>
              <p class="text-xs text-slate-500 dark:text-slate-400 mt-2">The founding story of the YMCA</p>
            </div>
          </div>
          <div class="reveal space-y-4">
            <div class="image-wrap overflow-hidden rounded-3xl aspect-[4/3] shadow-xl">
              <img class="history-img" src="https://www.ymca.int/wp-content/webp-express/webp-images/uploads/2023/07/001.-1844-The-YMCA-is-founded-in-London-by-George-Williams-1821-1905-1.jpg.webp" alt="George Williams, founder of the YMCA" loading="lazy">
            </div>
            <div class="grid grid-cols-2 gap-4">
              <div class="surface-card rounded-2xl p-5"><p class="text-3xl font-display font-extrabold text-ymca-red">12</p><p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Founding members</p></div>
              <div class="surface-card rounded-2xl p-5"><p class="text-3xl font-display font-extrabold text-ymca-blue">1844</p><p class="text-xs text-slate-500 dark:text-slate-400 mt-1">London, England</p></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Expansion -->
    <section id="global" class="anchor-offset py-16 lg:py-24 bg-slate-100/70 dark:bg-slate-900/45 border-y border-slate-200/70 dark:border-slate-800">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center reveal">
          <span class="text-ymca-blue text-xs font-extrabold uppercase tracking-[.2em]">Chapter 02 · Beyond London</span>
          <h2 class="mt-3 font-display font-extrabold text-3xl sm:text-4xl text-slate-900 dark:text-white">From a local association to an international movement</h2>
          <p class="history-copy mt-4 text-sm sm:text-base">The idea travelled quickly. As industrial cities expanded and communication between countries increased, people recognised that the same challenges facing young workers in London were present in communities around the world.</p>
        </div>
        <div class="grid md:grid-cols-2 gap-7 mt-12">
          <article class="surface-card rounded-3xl overflow-hidden reveal">
            <div class="image-wrap h-56 overflow-hidden"><img class="history-img" src="https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?auto=format&fit=crop&w=1200&q=85" alt="Historic London cityscape" loading="lazy"></div>
            <div class="p-7">
              <span class="text-ymca-red text-xs font-bold uppercase tracking-widest">1845 onwards</span>
              <h3 class="font-display font-bold text-xl mt-2 text-slate-900 dark:text-white">The movement spreads across Britain</h3>
              <p class="history-copy text-sm mt-3">The YMCA idea soon reached other British cities, including Manchester and Leeds. Associations developed reading rooms, lectures, Bible classes, educational activities and places where young workers could meet and learn.</p>
            </div>
          </article>
          <article class="surface-card rounded-3xl overflow-hidden reveal">
            <div class="image-wrap h-56 overflow-hidden"><img class="history-img" src="https://images.unsplash.com/photo-1519501025264-65ba15a82390?auto=format&fit=crop&w=1200&q=85" alt="New York city skyline" loading="lazy"></div>
            <div class="p-7">
              <span class="text-ymca-blue text-xs font-bold uppercase tracking-widest">1851 onwards</span>
              <h3 class="font-display font-bold text-xl mt-2 text-slate-900 dark:text-white">Across the Atlantic and beyond</h3>
              <p class="history-copy text-sm mt-3">YMCA associations were established in North America, including Montreal in 1851 and Boston in 1851. The movement continued to spread through Europe and other regions, adapting its work to local needs while sharing a common purpose.</p>
            </div>
          </article>
        </div>
        <div class="mt-10 grid md:grid-cols-[.8fr_1.2fr] gap-8 items-center reveal">
          <div class="image-wrap overflow-hidden rounded-3xl aspect-[4/3]"><img class="history-img" src="https://www.ymca.int/wp-content/webp-express/webp-images/uploads/2023/07/006_1855-Paris-99-delegates-from-9-countries-all-under-25.-George-Williams-at-front-centre-Henri-Dunant-standing-3rd-from-left-scaled.jpg.webp" alt="Historical YMCA World Conference" loading="lazy"></div>
          <div>
            <span class="text-ymca-orange text-xs font-extrabold uppercase tracking-[.2em]">22 August 1855 · Paris, France</span>
            <h3 class="font-display font-extrabold text-2xl sm:text-3xl mt-3 text-slate-900 dark:text-white">The first World Conference and the Paris Basis</h3>
            <div class="history-copy text-sm sm:text-base">
              <p>In 1855, representatives of YMCA associations from different countries met in Paris for the first World Conference. The gathering brought together 99 delegates from nine countries and helped establish the World Alliance of YMCAs.</p>
              <p>The delegates adopted the <strong>Paris Basis</strong>, the foundational statement expressing the Christian identity and shared purpose of the movement. It provided a common point of unity while allowing associations to respond to the needs of their own communities.</p>
              <p>The World Alliance created a way for national movements to cooperate, learn from one another and express their shared identity internationally.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Sports -->
    <section id="sports" class="anchor-offset py-16 lg:py-24">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl reveal">
          <span class="text-ymca-red text-xs font-extrabold uppercase tracking-[.2em]">Chapter 03 · Body, Mind & Spirit</span>
          <h2 class="mt-3 font-display font-extrabold text-3xl sm:text-4xl text-slate-900 dark:text-white">A wider role: education, health and sport</h2>
          <p class="history-copy mt-4 text-sm sm:text-base">As YMCA associations developed, their work expanded beyond fellowship and Bible study. They responded to the whole person: physical health, education, character, leadership and community participation.</p>
        </div>
        <div class="grid md:grid-cols-2 gap-7 mt-10">
          <article class="surface-card rounded-3xl overflow-hidden reveal">
            <div class="image-wrap h-60 overflow-hidden"><img class="history-img" src="https://www.ymca.int/wp-content/webp-express/webp-images/uploads/2023/07/011_1891-Basketball-a-YMCA-invention.jpg.webp" alt="Basketball game" loading="lazy"></div>
            <div class="p-7">
              <span class="text-ymca-red text-xs font-bold uppercase tracking-widest">1891 · Basketball</span>
              <h3 class="font-display font-bold text-xl mt-2 text-slate-900 dark:text-white">A game created at a YMCA training school</h3>
              <p class="history-copy text-sm mt-3">In 1891, James Naismith, a physical education instructor at the International YMCA Training School in Springfield, Massachusetts, developed basketball. He was asked to create an indoor game that students could play during winter. The sport went on to become one of the world's most popular games.</p>
            </div>
          </article>
          <article class="surface-card rounded-3xl overflow-hidden reveal">
            <div class="image-wrap h-60 overflow-hidden"><img class="history-img" src="https://images.unsplash.com/photo-1612872087720-bb876e2e67d1?auto=format&fit=crop&w=1200&q=85" alt="Volleyball game" loading="lazy"></div>
            <div class="p-7">
              <span class="text-ymca-blue text-xs font-bold uppercase tracking-widest">1895 · Volleyball</span>
              <h3 class="font-display font-bold text-xl mt-2 text-slate-900 dark:text-white">Another sport born through YMCA innovation</h3>
              <p class="history-copy text-sm mt-3">In 1895, William G. Morgan, a YMCA physical education director in Holyoke, Massachusetts, created a game first called “Mintonette”. It later became known as volleyball. The game was designed as a less physically demanding alternative to basketball.</p>
            </div>
          </article>
        </div>
        <div class="mt-8 surface-card rounded-3xl p-7 sm:p-9 reveal">
          <h3 class="font-display font-bold text-xl text-slate-900 dark:text-white">The YMCA approach to holistic development</h3>
          <div class="grid sm:grid-cols-3 gap-6 mt-6">
            <div><div class="w-11 h-11 rounded-xl bg-ymca-red/10 text-ymca-red flex items-center justify-center font-extrabold text-xl">B</div><h4 class="font-bold mt-3">Body</h4><p class="history-copy text-sm mt-1">Sports, recreation, physical education and healthy living.</p></div>
            <div><div class="w-11 h-11 rounded-xl bg-ymca-blue/10 text-ymca-blue flex items-center justify-center font-extrabold text-xl">M</div><h4 class="font-bold mt-3">Mind</h4><p class="history-copy text-sm mt-1">Education, vocational skills, knowledge and leadership.</p></div>
            <div><div class="w-11 h-11 rounded-xl bg-ymca-orange/10 text-ymca-orange flex items-center justify-center font-extrabold text-xl">S</div><h4 class="font-bold mt-3">Spirit</h4><p class="history-copy text-sm mt-1">Values, purpose, faith, service and a sense of belonging.</p></div>
          </div>
        </div>
      </div>
    </section>

    <!-- Mission principles -->
    <section id="principles" class="anchor-offset py-16 lg:py-24 bg-slate-100/70 dark:bg-slate-900/45 border-y border-slate-200/70 dark:border-slate-800">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto reveal">
          <span class="text-ymca-blue text-xs font-extrabold uppercase tracking-[.2em]">Chapter 04 · A Mission for Every Generation</span>
          <h2 class="mt-3 font-display font-extrabold text-3xl sm:text-4xl text-slate-900 dark:text-white">The mission grows with the world</h2>
          <p class="history-copy mt-4 text-sm sm:text-base">Across its history, the YMCA has revisited how its founding purpose should be understood in changing social realities. Three major statements helped guide that journey.</p>
        </div>
        <div class="grid lg:grid-cols-3 gap-6 mt-12">
          <article class="surface-card rounded-3xl p-7 reveal">
            <span class="text-ymca-red text-xs font-extrabold tracking-widest">1855</span>
            <h3 class="font-display font-bold text-xl mt-2 text-slate-900 dark:text-white">Paris Basis</h3>
            <p class="history-copy text-sm mt-3">Adopted at the first World Conference, the Paris Basis expressed the Christian foundation of the YMCA and its desire to unite young men who sought to follow Jesus Christ in faith and life.</p>
          </article>
          <article class="surface-card rounded-3xl p-7 reveal">
            <span class="text-ymca-blue text-xs font-extrabold tracking-widest">1973</span>
            <h3 class="font-display font-bold text-xl mt-2 text-slate-900 dark:text-white">Kampala Principles</h3>
            <p class="history-copy text-sm mt-3">Adopted at the 6th World Council in Kampala, Uganda, these principles reaffirmed the YMCA's mission and highlighted equality, justice, love, understanding, creativity, leadership and the development of the whole person.</p>
          </article>
          <article class="surface-card rounded-3xl p-7 reveal">
            <span class="text-ymca-orange text-xs font-extrabold tracking-widest">1998</span>
            <h3 class="font-display font-bold text-xl mt-2 text-slate-900 dark:text-white">Challenge 21</h3>
            <p class="history-copy text-sm mt-3">Adopted at the 14th World Council in Frechen, Germany, Challenge 21 reaffirmed the YMCA as a worldwide Christian, ecumenical and voluntary movement, with special emphasis on the genuine involvement of young people and building a community of justice, love, peace and reconciliation.</p>
          </article>
        </div>
        <div class="mt-8 grid md:grid-cols-[1fr_1fr] gap-8 items-center reveal">
          <div class="image-wrap rounded-3xl overflow-hidden aspect-[4/3]"><img class="history-img" src="https://www.ymca.int/wp-content/webp-express/webp-images/uploads/2023/07/054-2022-The-20th-YMCA-World-Council-a-hybrid-event-in-Aarhus-Denmark-and-online.jpg.webp" alt="YMCA World Council gathering" loading="lazy"></div>
          <div>
            <span class="text-ymca-red text-xs font-extrabold uppercase tracking-[.2em]">2022 · Aarhus, Denmark</span>
            <h3 class="font-display font-extrabold text-2xl sm:text-3xl mt-3 text-slate-900 dark:text-white">YMCA Vision 2030</h3>
            <div class="history-copy text-sm sm:text-base">
              <p>After a period of consultation and co-creation across the global movement, YMCA Vision 2030 was adopted at the 20th World Council in July 2022. It gives the movement a shared framework for responding to the challenges and opportunities of the present century.</p>
              <p>Its vision is a world where every person lives in harmony with self, with society and with creation. Its mission is to empower young people and communities worldwide to build a just, sustainable, equitable and inclusive world where every person can thrive in body, mind and spirit.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Sri Lanka -->
    <section id="srilanka" class="anchor-offset py-16 lg:py-24">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-[.9fr_1.1fr] gap-10 items-center">
          <div class="reveal">
            <div class="image-wrap overflow-hidden rounded-3xl aspect-[4/3] shadow-xl">
              <img class="history-img" src="https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=1200&q=85" alt="Sri Lankan city and heritage" loading="lazy">
            </div>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-3">Sri Lanka – the local story is part of the worldwide YMCA movement.</p>
          </div>
          <div class="reveal">
            <span class="text-ymca-red text-xs font-extrabold uppercase tracking-[.2em]">Chapter 05 · Sri Lanka</span>
            <h2 class="mt-3 font-display font-extrabold text-3xl sm:text-4xl text-slate-900 dark:text-white">The YMCA story in Sri Lanka</h2>
            <div class="history-copy text-sm sm:text-base mt-5">
              <p>The YMCA movement also became part of Sri Lanka's community and voluntary sector. According to the World YMCA's country profile, the first YMCA association in Sri Lanka was formed in <strong>Colombo in 1882</strong>.</p>
              <p>Over time, the movement developed through local associations serving their own communities. Following Sri Lanka's political independence, the <strong>National Council of the YMCAs of Ceylon was formed on 30 June 1962</strong>. In the same year, the national movement became a full member of the World Alliance of YMCAs.</p>
              <p>Today, the Sri Lankan YMCA network continues work in areas including Christian discipleship, human resource development, membership growth, poverty alleviation, migrant worker programmes, and peace and reconciliation.</p>
              <p>Each local YMCA reflects the needs of its community while remaining connected to the wider movement's shared values and mission.</p>
            </div>
            <div class="mt-7 grid grid-cols-2 gap-4">
              <div class="surface-card rounded-2xl p-5"><p class="font-display font-extrabold text-3xl text-ymca-red">1882</p><p class="text-xs text-slate-500 dark:text-slate-400 mt-1">First association in Colombo</p></div>
              <div class="surface-card rounded-2xl p-5"><p class="font-display font-extrabold text-3xl text-ymca-blue">1962</p><p class="text-xs text-slate-500 dark:text-slate-400 mt-1">National Council established</p></div>
            </div>
          </div>
        </div>
        <div class="mt-12 surface-card rounded-3xl p-7 sm:p-9 reveal">
          <span class="text-ymca-orange text-xs font-extrabold uppercase tracking-[.2em]">A local movement · A global family</span>
          <h3 class="font-display font-extrabold text-2xl mt-3 text-slate-900 dark:text-white">YMCA of Pamunugama</h3>
          <p class="history-copy text-sm sm:text-base mt-3">As part of the wider YMCA family, YMCA of Pamunugama can carry this legacy forward by creating meaningful opportunities for young people, strengthening families and communities, encouraging volunteering, and supporting the development of body, mind and spirit. The local story belongs within the larger story of a movement that began in 1844 and continues to evolve.</p>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-4">This page does not assign a founding date or specific historical milestones to YMCA of Pamunugama. Add verified local archival details when they are available.</p>
        </div>
      </div>
    </section>

    <!-- Timeline -->
    <section id="timeline" class="anchor-offset py-16 lg:py-24 bg-slate-100/70 dark:bg-slate-900/45 border-y border-slate-200/70 dark:border-slate-800">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center reveal">
          <span class="text-ymca-blue text-xs font-extrabold uppercase tracking-[.2em]">The journey through time</span>
          <h2 class="mt-3 font-display font-extrabold text-3xl sm:text-4xl text-slate-900 dark:text-white">YMCA history timeline</h2>
          <p class="history-copy mt-4 text-sm">Key milestones from the founding of the movement to the present day.</p>
        </div>
        <div class="max-w-3xl mx-auto mt-12 timeline space-y-9">
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-red font-extrabold text-sm">1844</span><h3 class="font-display font-bold text-lg mt-1">The first YMCA is founded in London</h3><p class="history-copy text-sm">George Williams and eleven fellow young men establish the association on 6 June.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-blue font-extrabold text-sm">1851</span><h3 class="font-display font-bold text-lg mt-1">YMCA reaches North America</h3><p class="history-copy text-sm">Associations are established in Montreal and Boston, helping the movement expand internationally.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-orange font-extrabold text-sm">1855</span><h3 class="font-display font-bold text-lg mt-1">First World Conference in Paris</h3><p class="history-copy text-sm">The World Alliance is formed and the Paris Basis is adopted.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-red font-extrabold text-sm">1881</span><h3 class="font-display font-bold text-lg mt-1">The YMCA emblem is adopted</h3><p class="history-copy text-sm">The official emblem of the World YMCA is first adopted at the 9th International YMCA World Conference.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-blue font-extrabold text-sm">1882</span><h3 class="font-display font-bold text-lg mt-1">First YMCA association in Colombo</h3><p class="history-copy text-sm">The YMCA movement begins its recorded history in Sri Lanka.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-blue font-extrabold text-sm">1878</span><h3 class="font-display font-bold text-lg mt-1">International headquarters in Geneva</h3><p class="history-copy text-sm">A permanent headquarters and formal structure are established in Geneva, Switzerland, strengthening the international organisation.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-orange font-extrabold text-sm">1881</span><h3 class="font-display font-bold text-lg mt-1">The YMCA emblem is adopted</h3><p class="history-copy text-sm">The World YMCA's official emblem is adopted at the 9th International YMCA World Conference.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-orange font-extrabold text-sm">1891</span><h3 class="font-display font-bold text-lg mt-1">Basketball is invented</h3><p class="history-copy text-sm">James Naismith creates basketball at the YMCA training school in Springfield, USA.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-red font-extrabold text-sm">1895</span><h3 class="font-display font-bold text-lg mt-1">Volleyball is invented</h3><p class="history-copy text-sm">William G. Morgan develops the game at the YMCA in Holyoke, USA.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-blue font-extrabold text-sm">1929</span><h3 class="font-display font-bold text-lg mt-1">Recognition by the International Olympic Committee</h3><p class="history-copy text-sm">The World YMCA is recognised by the International Olympic Committee.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-orange font-extrabold text-sm">1937</span><h3 class="font-display font-bold text-lg mt-1">World Conference in Mysore, India</h3><p class="history-copy text-sm">The 21st YMCA World Conference is held in Mysore, the first World Conference outside Europe and North America.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-red font-extrabold text-sm">1946</span><h3 class="font-display font-bold text-lg mt-1">John R. Mott receives the Nobel Peace Prize</h3><p class="history-copy text-sm">YMCA leader John R. Mott is awarded the Nobel Peace Prize for his contribution to international cooperation and peace.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-blue font-extrabold text-sm">1955</span><h3 class="font-display font-bold text-lg mt-1">Centenary of the World YMCA</h3><p class="history-copy text-sm">The movement marks 100 years since the first World Conference in Paris. The World Conference becomes known as the World Council.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-orange font-extrabold text-sm">1973</span><h3 class="font-display font-bold text-lg mt-1">Kampala Principles</h3><p class="history-copy text-sm">The YMCA mission is reaffirmed and interpreted in light of contemporary realities.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-orange font-extrabold text-sm">1998</span><h3 class="font-display font-bold text-lg mt-1">Challenge 21 is adopted</h3><p class="history-copy text-sm">The movement renews its commitment to youth involvement, justice, peace and reconciliation.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-red font-extrabold text-sm">2005</span><h3 class="font-display font-bold text-lg mt-1">YMCA Sri Lanka supports tsunami response</h3><p class="history-copy text-sm">YMCA Sri Lanka plays a role in the humanitarian response following the Indian Ocean tsunami.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-blue font-extrabold text-sm">2018</span><h3 class="font-display font-bold text-lg mt-1">Historic global leadership appointments</h3><p class="history-copy text-sm">Patricia Pelton becomes the first woman President of the World YMCA, and Carlos Sanvee becomes its first African Secretary-General.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-orange font-extrabold text-sm">2019</span><h3 class="font-display font-bold text-lg mt-1">175 years of the YMCA movement</h3><p class="history-copy text-sm">The global movement marks its 175th anniversary and begins a period of consultation that helps shape Vision 2030.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-red font-extrabold text-sm">2020</span><h3 class="font-display font-bold text-lg mt-1">Responding to the COVID-19 pandemic</h3><p class="history-copy text-sm">YMCAs around the world adapt services and support communities through the pandemic, focusing on resilience, recovery and reimagining their work.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-red font-extrabold text-sm">2022</span><h3 class="font-display font-bold text-lg mt-1">YMCA Vision 2030 is adopted</h3><p class="history-copy text-sm">The global movement agrees on four strategic pillars for the future.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-blue font-extrabold text-sm">2024</span><h3 class="font-display font-bold text-lg mt-1">180 years of YMCA</h3><p class="history-copy text-sm">The movement celebrates 180 years since its founding in London.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-orange font-extrabold text-sm">2026</span><h3 class="font-display font-bold text-lg mt-1">21st YMCA World Council in Toronto</h3><p class="history-copy text-sm">The global movement gathers in Canada under the theme “Transform”, continuing its work towards Vision 2030.</p></div>
        </div>
      </div>
    </section>

    <!-- Today -->
    <section id="today" class="anchor-offset py-16 lg:py-24">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-10 items-center">
          <div class="reveal">
            <span class="text-ymca-red text-xs font-extrabold uppercase tracking-[.2em]">Chapter 06 · The YMCA Today</span>
            <h2 class="mt-3 font-display font-extrabold text-3xl sm:text-4xl text-slate-900 dark:text-white">A worldwide movement, still growing</h2>
            <div class="history-copy text-sm sm:text-base mt-5">
              <p>More than 180 years after its founding, the YMCA is a worldwide movement rooted in local communities. It brings together national and local associations, staff, volunteers, members and partners who work alongside young people.</p>
              <p>Its role is not limited to one programme or one age group. Across different countries and cultures, YMCAs respond to local realities through youth leadership, education, health and wellbeing, employment pathways, humanitarian support, environmental action and community-building.</p>
              <p>The movement's strength lies in connecting local action with a shared global purpose: helping young people and communities shape a better future.</p>
            </div>
          </div>
          <div class="reveal image-wrap rounded-3xl overflow-hidden aspect-[4/3] shadow-xl">
            <img class="history-img" src="https://www.ymca.int/wp-content/uploads/2026/11/world-council-2026-new-executive-committee-stage.webp" alt="YMCA World Council 2026" loading="lazy">
          </div>
        </div>
        <div class="mt-12 grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
          <div class="surface-card rounded-3xl p-6 reveal"><div class="w-11 h-11 rounded-xl bg-ymca-red/10 text-ymca-red flex items-center justify-center"><span class="font-extrabold">01</span></div><h3 class="font-display font-bold mt-4">Community Wellbeing</h3><p class="history-copy text-sm mt-2">Supporting healthier, connected and resilient communities.</p></div>
          <div class="surface-card rounded-3xl p-6 reveal"><div class="w-11 h-11 rounded-xl bg-ymca-blue/10 text-ymca-blue flex items-center justify-center"><span class="font-extrabold">02</span></div><h3 class="font-display font-bold mt-4">Meaningful Work</h3><p class="history-copy text-sm mt-2">Helping young people access skills, decent work and opportunity.</p></div>
          <div class="surface-card rounded-3xl p-6 reveal"><div class="w-11 h-11 rounded-xl bg-emerald-500/10 text-emerald-600 flex items-center justify-center"><span class="font-extrabold">03</span></div><h3 class="font-display font-bold mt-4">Sustainable Planet</h3><p class="history-copy text-sm mt-2">Mobilising young people to protect the environment and our shared future.</p></div>
          <div class="surface-card rounded-3xl p-6 reveal"><div class="w-11 h-11 rounded-xl bg-ymca-orange/10 text-ymca-orange flex items-center justify-center"><span class="font-extrabold">04</span></div><h3 class="font-display font-bold mt-4">Just World</h3><p class="history-copy text-sm mt-2">Promoting dignity, inclusion, equality, peace and social justice.</p></div>
        </div>
      </div>
    </section>

    <!-- Closing -->
    <section class="pb-16 lg:pb-24">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-ymca-red via-ymca-crimson to-ymca-blue p-8 sm:p-12 lg:p-16 text-white reveal">
          <div class="absolute -right-16 -top-20 w-72 h-72 rounded-full border-[35px] border-white/10"></div>
          <div class="absolute -right-5 -bottom-32 w-80 h-80 rounded-full border-[35px] border-white/10"></div>
          <div class="relative max-w-3xl">
            <span class="text-white/75 text-xs font-extrabold uppercase tracking-[.2em]">1844 → Today → Tomorrow</span>
            <h2 class="font-display font-extrabold text-3xl sm:text-4xl lg:text-5xl mt-4">The story continues with us.</h2>
            <p class="text-white/90 mt-5 leading-relaxed text-sm sm:text-base">The YMCA began with a simple belief: young people deserve support, opportunity and a community where they can flourish. Every generation is invited to carry that purpose forward.</p>
            <a href="index.php" class="inline-flex mt-8 px-6 py-3 rounded-xl bg-white text-ymca-red font-bold text-sm hover:bg-slate-100 transition">Discover YMCA of Pamunugama →</a>
          </div>
        </div>
      </div>
    </section>

    <!-- References -->
    <section class="pb-16">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="surface-card rounded-3xl p-6 sm:p-8">
          <h2 class="font-display font-bold text-xl text-slate-900 dark:text-white">Historical references & further reading</h2>
          <p class="history-copy text-sm mt-2">The historical overview on this page is based primarily on published World YMCA material. Explore the original sources for further details.</p>
          <ul class="mt-5 grid sm:grid-cols-2 gap-3 text-sm">
            <li><a class="text-ymca-red font-semibold hover:underline" href="https://www.ymca.int/who-we-are/the-worldwide-ymca-movement/the-ymca-history/" target="_blank" rel="noopener">World YMCA – A glance at the history ↗</a></li>
            <li><a class="text-ymca-red font-semibold hover:underline" href="https://www.ymca.int/who-we-are/the-worldwide-ymca-movement/the-ymca-history/mission/" target="_blank" rel="noopener">World YMCA – Mission ↗</a></li>
            <li><a class="text-ymca-red font-semibold hover:underline" href="https://www.ymca.int/countries/sri-lanka/" target="_blank" rel="noopener">World YMCA – Sri Lanka ↗</a></li>
            <li><a class="text-ymca-red font-semibold hover:underline" href="https://www.ymca.int/what-we-do/vision-2030/" target="_blank" rel="noopener">World YMCA – Vision 2030 ↗</a></li>
            <li><a class="text-ymca-red font-semibold hover:underline" href="https://www.ymca.int/who-we-are/the-worldwide-ymca-movement/the-world-council/" target="_blank" rel="noopener">World YMCA – World Council ↗</a></li>
            <li><a class="text-ymca-red font-semibold hover:underline" href="https://www.ymca.int/ymca-180-anniversary/" target="_blank" rel="noopener">World YMCA – 180th Anniversary ↗</a></li>
          </ul>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-5">Note: The photographs are loaded from external image hosts. If an image URL changes or is unavailable, replace it with a verified image from your YMCA media archive or the official World YMCA website.</p>
        </div>
      </div>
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
    document.getElementById('themeToggle').addEventListener('click', () => {
      const isDark = document.documentElement.classList.toggle('dark');
      localStorage.setItem('ymca-pamunugama-theme', isDark ? 'dark' : 'light');
    });
    document.getElementById('mobileMenuBtn').addEventListener('click', () => {
      document.getElementById('mobileMenu').classList.toggle('hidden');
    });
    const revealObserver = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));
  </script>
</body>
</html>
