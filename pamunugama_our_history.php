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
  <meta name="description" content="Discover the history of YMCA of Pamunugama, from its beginnings in 1974 to its continuing community service." />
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


  <!-- Pamunugama YMCA History Hero -->
  <section class="hero-mesh border-b border-slate-200/70 dark:border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
      <div class="grid lg:grid-cols-[1.05fr_.95fr] gap-10 items-center">
        <div class="max-w-3xl reveal">
          <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/90 dark:bg-slate-800/90 border border-slate-200/80 dark:border-slate-700 text-xs font-bold uppercase tracking-widest text-ymca-red">
            <span class="w-2 h-2 rounded-full bg-ymca-blue"></span> YMCA of Pamunugama · Since 1974
          </span>
          <h1 class="mt-5 font-display font-extrabold text-4xl sm:text-5xl lg:text-6xl tracking-tight text-slate-900 dark:text-white leading-[1.12]">
            Our <span class="text-transparent bg-clip-text bg-gradient-to-r from-ymca-red via-ymca-orange to-ymca-blue">History</span>
          </h1>
          <p class="mt-6 text-base sm:text-lg text-slate-600 dark:text-slate-300 leading-relaxed">
            A journey of faith, brotherhood, service and community development. From twelve young people gathered beneath a mango tree to more than five decades of standing alongside the people of Pamunugama.
          </p>
          <div class="mt-8 flex flex-wrap gap-3">
            <a href="#story" class="px-5 py-3 rounded-xl bg-ymca-red hover:bg-ymca-crimson text-white font-semibold text-sm shadow-lg shadow-ymca-red/20 transition">Explore our story ↓</a>
            <a href="#timeline" class="px-5 py-3 rounded-xl bg-white/80 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white font-semibold text-sm hover:border-ymca-blue transition">View timeline</a>
            <a href="#pioneers" class="px-5 py-3 rounded-xl bg-ymca-blue hover:opacity-90 text-white font-semibold text-sm shadow-lg shadow-ymca-blue/20 transition">Meet our pioneering members ↓</a>
          </div>
          <div class="mt-9 flex flex-wrap gap-6 text-sm">
            <div><strong class="block text-2xl font-display text-ymca-red">1974</strong><span class="text-slate-500 dark:text-slate-400">The first gathering</span></div>
            <div><strong class="block text-2xl font-display text-ymca-blue">50+</strong><span class="text-slate-500 dark:text-slate-400">Years of service</span></div>
            <div><strong class="block text-2xl font-display text-ymca-orange">One family</strong><span class="text-slate-500 dark:text-slate-400">A community movement</span></div>
          </div>
        </div>
        <div class="reveal">
          <div class="relative image-wrap overflow-hidden rounded-[2rem] border border-white/60 dark:border-slate-700 shadow-2xl aspect-[4/3] bg-slate-200 dark:bg-slate-800">
            <img class="history-img" src="history/1.jpg" alt="Early members and beginnings of YMCA of Pamunugama" onerror="this.style.display='none';this.parentElement.classList.add('flex','items-center','justify-center');this.parentElement.insertAdjacentHTML('beforeend','<span class=&quot;p-8 text-center text-slate-500 dark:text-slate-300 font-semibold&quot;>Add an archival photograph of the early Sanasuma members here</span>')">
          </div>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-3">The YMCA office in the 80s.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="py-5 border-b border-slate-200/70 dark:border-slate-800 bg-white/70 dark:bg-slate-950/40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap gap-2 items-center">
      <span class="text-xs font-bold uppercase tracking-wider text-slate-500 self-center mr-2">Explore</span>
      <a href="#story" class="px-3 py-2 rounded-lg text-xs font-semibold bg-slate-100 dark:bg-slate-800 hover:text-ymca-red">Our Story</a>
      <a href="#timeline" class="px-3 py-2 rounded-lg text-xs font-semibold bg-slate-100 dark:bg-slate-800 hover:text-ymca-red">Timeline</a>
      <a href="#pioneers" class="px-3 py-2 rounded-lg text-xs font-semibold bg-slate-100 dark:bg-slate-800 hover:text-ymca-red">Pioneering Members</a>
      <a href="#legacy" class="px-3 py-2 rounded-lg text-xs font-semibold bg-slate-100 dark:bg-slate-800 hover:text-ymca-red">Our Legacy</a>
    </div>
  </section>

  <main id="story">
    <section class="py-16 lg:py-24">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center reveal">
          <span class="text-ymca-red text-xs font-extrabold uppercase tracking-[.2em]">Chapter 01 · The beginning</span>
          <h2 class="mt-3 font-display font-extrabold text-3xl sm:text-4xl text-slate-900 dark:text-white">Beneath a mango tree, a vision was born</h2>
          <p class="history-copy mt-4 text-sm sm:text-base">The story of YMCA of Pamunugama began with a simple question: what could a small group of young people do to make life better for their community?</p>
        </div>
        <div class="grid lg:grid-cols-2 gap-10 lg:gap-16 items-center mt-12">
          <div class="reveal">
            <div class="history-copy text-sm sm:text-base">
              <p>On the evening of <strong>23 June 1974</strong>, approximately twelve young people gathered beneath a mango tree in the garden of the home of the Beni, Hilary and Joe brothers. Their purpose was to explore ways of bringing positive change to the lives of people in their neighbourhood.</p>
              <p>In a country still feeling the effects of the youth uprising of 1971 and facing difficult economic conditions, young people were searching for direction, hope and meaningful ways to contribute. <strong>Turin Perera, affectionately known as Uncle Turin</strong>, was the only older person among the group. He encouraged the young people and proposed the name <strong>“Sanasuma”</strong>.</p>
              <p>The name reflected the group's aspirations: to unite, create a new era, direct minds towards the right path and remove selfishness. These values later became closely connected with the objectives of the YMCA.</p>
              <p>What began as a small gathering gradually became a fellowship of more than 200 young people. Sanasuma was remembered not simply as a youth group, but as one family.</p>
            </div>
            <div class="mt-7 p-5 rounded-2xl bg-ymca-red/5 border-l-4 border-ymca-red">
              <p class="font-display font-bold text-slate-900 dark:text-white">“A small gathering. A shared purpose. A legacy that continues.”</p>
              <p class="text-xs text-slate-500 dark:text-slate-400 mt-2">The beginnings of YMCA of Pamunugama · 23 June 1974</p>
            </div>
          </div>
          <div class="reveal space-y-4">
            <div class="image-wrap overflow-hidden rounded-3xl aspect-[4/3] shadow-xl bg-slate-200 dark:bg-slate-800">
              <img class="history-img" src="history/2.jpg" alt="The first Sanasuma gathering in 1974" loading="lazy" onerror="this.style.display='none';this.parentElement.classList.add('flex','items-center','justify-center');this.parentElement.insertAdjacentHTML('beforeend','<span class=&quot;p-6 text-center text-slate-500 dark:text-slate-300&quot;>Photo 01 · First gathering / mango tree — add archival image</span>')">
            </div>
            <p class="text-sm history-copy"> A scene from the very first children's camp</p>
            <div class="grid grid-cols-2 gap-4">
              <div class="surface-card rounded-2xl p-5"><p class="text-3xl font-display font-extrabold text-ymca-red">12</p><p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Approximate founding group</p></div>
              <div class="surface-card rounded-2xl p-5"><p class="text-3xl font-display font-extrabold text-ymca-blue">1974</p><p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Sanasuma begins</p></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="py-16 lg:py-24 bg-slate-100/70 dark:bg-slate-900/45 border-y border-slate-200/70 dark:border-slate-800">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-[.9fr_1.1fr] gap-10 items-center">
          <div class="reveal image-wrap rounded-3xl overflow-hidden aspect-[4/3] bg-slate-200 dark:bg-slate-800">
            <img class="history-img" src="history/3.jpg" alt="Early Sanasuma community service activities" loading="lazy" onerror="this.style.display='none';this.parentElement.classList.add('flex','items-center','justify-center');this.parentElement.insertAdjacentHTML('beforeend','<span class=&quot;p-6 text-center text-slate-500 dark:text-slate-300&quot;>Photo 02 · Early community service — add archival image</span>')">
          </div>
          <div class="reveal">
            <span class="text-ymca-blue text-xs font-extrabold uppercase tracking-[.2em]">Chapter 02 · Service and fellowship</span>
            <h2 class="mt-3 font-display font-extrabold text-3xl sm:text-4xl text-slate-900 dark:text-white">A movement rooted in the village</h2>
            <div class="history-copy text-sm sm:text-base mt-5">
              <p>In its early years, Sanasuma took on practical work that made a difference in everyday village life. Members repaired roads, cleaned wells, built bus shelters and helped families repair their homes and roofs.</p>
              <p>Prayer meetings, including Holy Hour devotions, were held in members' homes. Some villagers affectionately called the group the <strong>“Holy Hour Society.”</strong> Volleyball matches on holiday afternoons and an elle team brought members together through sport and friendship. The present YMCA Centre stands across the road from the place where the young people first played volleyball.</p>
              <p>As more young women wished to participate, the group formed the <strong>Sanasuma Women's Association</strong>. The organisation also became a voice for community needs such as public transport, fair prices for essential goods, rural dispensary services, postal facilities and education.</p>
              <p>The group's strength was its unity: members supported one another and stood together whenever the wider community faced difficulties.</p>
            </div>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-4">Image description: The launch of a coir rope-twisting project for women in Kepungoda.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="py-16 lg:py-24">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-10 items-center">
          <div class="reveal">
            <span class="text-ymca-orange text-xs font-extrabold uppercase tracking-[.2em]">Chapter 03 · The 1970s</span>
            <h2 class="mt-3 font-display font-extrabold text-3xl sm:text-4xl text-slate-900 dark:text-white">Standing with families and the fishing community</h2>
            <div class="history-copy text-sm sm:text-base mt-5">
              <p>During the 1970s, local fishermen faced challenges as tourism increased demand for prawns while traders did not always offer fair prices. Sanasuma raised the issue with the Department of Fisheries, seeking a fairer situation for fishing families.</p>
              <p>Members also supported the development of the <strong>Marian Shrine at Seththappaduwa</strong>. A statue of Our Lady, Queen of Peace, had been installed there in 1961 under the guidance of Father Hugo. Around 1975, Sanasuma helped develop the location as a shrine and organised its first festive Holy Mass, inviting Father Hugo to celebrate.</p>
              <p>Another important effort was establishing a rural bank so local families could save money and access loans. Despite opposition, Anthony offered his home for the initiative. Alfred Hapuarachchi, Shelton Bambaranda and Father Iddamalgoda were among those who supported the effort.</p>
              <p>When the rural bank was later closed and Kapungoda School faced the risk of closure because of teacher shortages, Sanasuma campaigned for both. The organisation and YMCA eventually helped keep the school operating by recruiting voluntary teachers and providing allowances.</p>
            </div>
          </div>
          <div class="reveal space-y-4">
            <div class="image-wrap overflow-hidden rounded-3xl aspect-[4/3] bg-slate-200 dark:bg-slate-800">
              <img class="history-img" src="history/4.jpg" alt="Our Lady Queen of Peace Marian Shrine at Seththappaduwa" loading="lazy" onerror="this.style.display='none';this.parentElement.classList.add('flex','items-center','justify-center');this.parentElement.insertAdjacentHTML('beforeend','<span class=&quot;p-6 text-center text-slate-500 dark:text-slate-300&quot;>Photo 03 · Marian Shrine at Seththappaduwa — add archival image</span>')">
            </div>
            <p class="text-sm history-copy"> A fisheries project held under the sponsorship of the YMCA and the Canadian High Commission.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="py-16 lg:py-24 bg-slate-100/70 dark:bg-slate-900/45 border-y border-slate-200/70 dark:border-slate-800">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center reveal">
          <span class="text-ymca-red text-xs font-extrabold uppercase tracking-[.2em]">Chapter 04 · Education and care</span>
          <h2 class="mt-3 font-display font-extrabold text-3xl sm:text-4xl text-slate-900 dark:text-white">Protecting education, caring for people</h2>
          <p class="history-copy mt-4 text-sm sm:text-base">When the community faced difficult challenges, the organisation found new ways to support children, families and those in need.</p>
        </div>
        <div class="grid lg:grid-cols-2 gap-8 mt-12">
          <article class="surface-card rounded-3xl overflow-hidden reveal">
            <div class="image-wrap h-64 overflow-hidden bg-slate-200 dark:bg-slate-800"><img class="history-img" src="history/5.jpg" alt="Kapungoda School and YMCA Afternoon School" loading="lazy" onerror="this.style.display='none';this.parentElement.classList.add('flex','items-center','justify-center');this.parentElement.insertAdjacentHTML('beforeend','<span class=&quot;p-6 text-center text-slate-500 dark:text-slate-300&quot;>Photo 04 · Kapungoda School / Afternoon School — add archival image</span>')"></div>
            <div class="p-7">
              <span class="text-ymca-blue text-xs font-bold uppercase tracking-widest">Education</span>
              <h3 class="font-display font-bold text-xl mt-2 text-slate-900 dark:text-white">Keeping learning within reach</h3>
              <p class="history-copy text-sm mt-3">The school crisis inspired the short drama <strong>Haramitiya</strong>, followed by productions including Kurusiya, Helayiya, Piya Puthu, Ekama Leyaki, Eka Minisek and Mawathe Minissu. These works brought social issues to public attention, and some received recognition from the National Youth Services Council. Members also helped provide desks and benches for Kapungoda School. Later, Mr. Sam Perera helped establish the YMCA Afternoon School and served as its voluntary principal.</p>
            </div>
          </article>
          <article class="surface-card rounded-3xl overflow-hidden reveal">
            <div class="image-wrap h-64 overflow-hidden bg-slate-200 dark:bg-slate-800"><img class="history-img" src="history/6.jpg" alt="YMCA welfare and children's programmes" loading="lazy" onerror="this.style.display='none';this.parentElement.classList.add('flex','items-center','justify-center');this.parentElement.insertAdjacentHTML('beforeend','<span class=&quot;p-6 text-center text-slate-500 dark:text-slate-300&quot;>Photo 05 · Welfare / children's programmes — add archival image</span>')"></div>
            <div class="p-7">
              <span class="text-ymca-red text-xs font-bold uppercase tracking-widest">Welfare and children</span>
              <h3 class="font-display font-bold text-xl mt-2 text-slate-900 dark:text-white">A helping hand through every season</h3>
              <p class="history-copy text-sm mt-3">The Funeral Aid Service, introduced in the mid-1970s, grew into today's YMCA Welfare Service and supports more than 200 connected families. Children's work included religious education, a mobile library, a preschool, breakfast and school supplies, Christmas carol visits, Stations of the Cross, and creative competitions. The preschool was supported by teacher Mrs. Rita Fernando, with Ms. Geethani Nonis serving for many years.</p>
            </div>
          </article>
        </div>
      </div>
    </section>

    <section class="py-16 lg:py-24">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-[1.05fr_.95fr] gap-10 items-center">
          <div class="reveal">
            <span class="text-ymca-blue text-xs font-extrabold uppercase tracking-[.2em]">Chapter 05 · Becoming YMCA</span>
            <h2 class="mt-3 font-display font-extrabold text-3xl sm:text-4xl text-slate-900 dark:text-white">From Sanasuma to YMCA of Pamunugama</h2>
            <div class="history-copy text-sm sm:text-base mt-5">
              <p>As the group grew, members recognised the value of connecting with organisations beyond their village. In <strong>1978</strong>, the Sanasuma Youth Society began its transformation into YMCA of Pamunugama, working in association with the National Council of YMCAs of Sri Lanka.</p>
              <p><strong>Mr. Grantham Fernando</strong>, then Development Secretary of the National Council, played an important role in supporting this transition. The association became officially affiliated with the National Council in <strong>1981</strong>.</p>
              <p>The organisation also established the Youth Fellowship (Yowun Hawula), creating opportunities for young people to take on leadership. In 1980, Aruna Shantha became President, Ranjani Fernando Secretary and Quintus Perera Assistant Secretary. The fellowship organised sports, cultural events, children's programmes and youth camps.</p>
              <p>In 1984, members marked the tenth anniversary with activities including a marathon and a book exhibition.</p>
            </div>
          </div>
          <div class="reveal image-wrap overflow-hidden rounded-3xl aspect-[4/3] bg-slate-200 dark:bg-slate-800">
            <img class="history-img" src="history/7.jpg" alt="YMCA of Pamunugama youth fellowship in the 1980s" loading="lazy" onerror="this.style.display='none';this.parentElement.classList.add('flex','items-center','justify-center');this.parentElement.insertAdjacentHTML('beforeend','<span class=&quot;p-6 text-center text-slate-500 dark:text-slate-300&quot;>Photo 06 · Youth Fellowship — add archival image</span>')">
          </div>
        </div>
      </div>
    </section>

    <section class="py-16 lg:py-24 bg-slate-100/70 dark:bg-slate-900/45 border-y border-slate-200/70 dark:border-slate-800">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-10 items-center">
          <div class="reveal image-wrap overflow-hidden rounded-3xl aspect-[4/3] bg-slate-200 dark:bg-slate-800">
            <img class="history-img" src="history/8.jpg" alt="Construction and development of YMCA Centre Pamunugama" loading="lazy" onerror="this.style.display='none';this.parentElement.classList.add('flex','items-center','justify-center');this.parentElement.insertAdjacentHTML('beforeend','<span class=&quot;p-6 text-center text-slate-500 dark:text-slate-300&quot;>Photo · YMCA Centre construction — add archival image</span>')">
          </div>
          <div class="reveal">
            <span class="text-ymca-orange text-xs font-extrabold uppercase tracking-[.2em]">Chapter 06 · A home for the movement</span>
            <h2 class="mt-3 font-display font-extrabold text-3xl sm:text-4xl text-slate-900 dark:text-white">Building the YMCA Centre</h2>
            <div class="history-copy text-sm sm:text-base mt-5">
              <p>During this period, the organisation secured the land for the present YMCA Centre with the assistance of Mr. Grantham Fernando. Initial construction work began, and by the early 1990s the main centre had been completed.</p>
              <p>The project received support from Vancouver YMCA in Canada, the YMCA National Council of Norway and Geneva Global. Mr. Boyd Perera, former General Secretary of the National Council, also played an important role. The two-storey building on the right side of the premises was constructed after 2000.</p>
              <p>The Centre became the principal place for YMCA activities and programmes — a home for fellowship, learning, service and community life.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="py-16 lg:py-24">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center reveal">
          <span class="text-ymca-red text-xs font-extrabold uppercase tracking-[.2em]">Chapter 07 · Resilience and compassion</span>
          <h2 class="mt-3 font-display font-extrabold text-3xl sm:text-4xl text-slate-900 dark:text-white">Serving through difficult times</h2>
        </div>
        <div class="max-w-4xl mx-auto mt-10 history-copy text-sm sm:text-base reveal">
          <p>During the 1980s and 1990s, conflict and displacement brought hardship to communities across Sri Lanka. YMCA of Pamunugama supported displaced families and children from places including Nayaru, Kokkilai, Trincomalee, Pitipana, Battalangunduwa, Mohoththuwara and Mannar. Assistance included children's programmes, livelihood equipment, fishing boats, school materials and help for families to rebuild their income. Support was offered across ethnic and religious communities.</p>
          <p>Through Shrama Hawula and Dheewara Hawula, hundreds of fishermen received traditional fishing craft, including theppams, fishing nets and other equipment to regain economic independence. Home gardening, animal rearing, house construction support and a coir-rope-making project in Kapungoda also helped families improve nutrition and earn income.</p>
          <p>YMCA also spoke against violence. Following the anti-Tamil violence of July 1983, the organisation issued a statement expressing solidarity with the Tamil community. The history records the loss of young members and the discovery of a mass grave at <strong>Seththappaduwa</strong>. Despite fear and turmoil, YMCA continued to uphold peace, humanity and social responsibility.</p>
          <p>After the 2004 Indian Ocean tsunami, YMCA supported affected families in Palliyawatta through house repairs and reconstruction, emergency household items, preschool support, livelihood initiatives and educational assistance. Later youth development work reached rural communities including Gomarankadawala, Horowpothana and Alagollawa.</p>
        </div>
      </div>
    </section>

    <section class="py-16 lg:py-24 bg-slate-100/70 dark:bg-slate-900/45 border-y border-slate-200/70 dark:border-slate-800">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-10 items-center">
          <div class="reveal">
            <span class="text-ymca-blue text-xs font-extrabold uppercase tracking-[.2em]">Chapter 08 · Wider connections</span>
            <h2 class="mt-3 font-display font-extrabold text-3xl sm:text-4xl text-slate-900 dark:text-white">Friendships beyond borders</h2>
            <div class="history-copy text-sm sm:text-base mt-5">
              <p>International partnerships helped the organisation widen opportunities for young people. YMCA of Norway supported Scout exchanges and participation in jamborees. These experiences inspired the first YMCA Scout Group in Sri Lanka, with <strong>Mr. Roger Peiris</strong> becoming the country's first YMCA Scout and the movement's first Scout Group Leader.</p>
              <p>Exchange relationships included Asker YMCA and Brønnøysund YMCA in Norway. Munich YMCA in Germany supported vegetable growing, daily meals for children and spiritual programmes. Brønnøysund YMCA also supported the establishment of Ma Kalosa School for children with disabilities.</p>
              <p>These relationships built friendships across countries while supporting practical local needs.</p>
              <p>In more recent years, YMCA continued community support through microcredit, COVID-19 health assistance and food support for children during the economic crisis. The organisation's vegetable farm helped provide food when resources allowed. The history also remembers the loss of dedicated leaders Beni Fernando and Randy Rajarathnam during the pandemic.</p>
            </div>
          </div>
          <div class="reveal image-wrap overflow-hidden rounded-3xl aspect-[4/3] bg-slate-200 dark:bg-slate-800">
            <img class="history-img" src="history/9.jpg" alt="YMCA international partnerships and community programmes" loading="lazy" onerror="this.style.display='none';this.parentElement.classList.add('flex','items-center','justify-center');this.parentElement.insertAdjacentHTML('beforeend','<span class=&quot;p-6 text-center text-slate-500 dark:text-slate-300&quot;>Photo · International exchange / community programme — add archival image</span>')">
          </div>
        </div>
      </div>
    </section>

    <section id="timeline" class="anchor-offset py-16 lg:py-24">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center reveal">
          <span class="text-ymca-blue text-xs font-extrabold uppercase tracking-[.2em]">The journey through time</span>
          <h2 class="mt-3 font-display font-extrabold text-3xl sm:text-4xl text-slate-900 dark:text-white">Our History Timeline</h2>
          <p class="history-copy mt-4 text-sm sm:text-base">Explore the key moments that shaped YMCA of Pamunugama, from its first gathering to its continuing community work.</p>
        </div>
        <div class="max-w-3xl mx-auto mt-12 timeline space-y-9">
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-red font-extrabold text-sm">23 June 1974</span><h3 class="font-display font-bold text-lg mt-1">The first gathering beneath the mango tree</h3><p class="history-copy text-sm">Approximately twelve young people meet and begin what becomes the Sanasuma youth movement.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-blue font-extrabold text-sm">1974 onwards</span><h3 class="font-display font-bold text-lg mt-1">Sanasuma grows through service</h3><p class="history-copy text-sm">Members undertake village improvements, prayer gatherings, sports and community advocacy. The movement grows to more than 200 young people.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-orange font-extrabold text-sm">Around 1975</span><h3 class="font-display font-bold text-lg mt-1">Marian Shrine at Seththappaduwa</h3><p class="history-copy text-sm">Sanasuma helps develop the shrine and organises its first festive Holy Mass.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-red font-extrabold text-sm">Mid-1970s</span><h3 class="font-display font-bold text-lg mt-1">Welfare and community initiatives begin</h3><p class="history-copy text-sm">The Funeral Aid Service begins, alongside efforts to establish a rural bank and protect local education.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-blue font-extrabold text-sm">1978</span><h3 class="font-display font-bold text-lg mt-1">Transition towards YMCA of Pamunugama</h3><p class="history-copy text-sm">Sanasuma begins its transformation in association with the National Council of YMCAs of Sri Lanka.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-orange font-extrabold text-sm">1980</span><h3 class="font-display font-bold text-lg mt-1">Youth Fellowship leadership</h3><p class="history-copy text-sm">Aruna Shantha, Ranjani Fernando and Quintus Perera take key leadership roles in the Youth Fellowship.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-red font-extrabold text-sm">1981</span><h3 class="font-display font-bold text-lg mt-1">Official affiliation with the National Council</h3><p class="history-copy text-sm">YMCA of Pamunugama becomes affiliated with the National Council of YMCAs of Sri Lanka.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-blue font-extrabold text-sm">1984</span><h3 class="font-display font-bold text-lg mt-1">Tenth anniversary</h3><p class="history-copy text-sm">Youth and senior members organise a marathon, book exhibition and anniversary activities.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-orange font-extrabold text-sm">Early 1990s</span><h3 class="font-display font-bold text-lg mt-1">The main YMCA Centre is completed</h3><p class="history-copy text-sm">With local and international support, the Centre becomes the home of the organisation's activities.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-red font-extrabold text-sm">After 2000</span><h3 class="font-display font-bold text-lg mt-1">Further development of the Centre</h3><p class="history-copy text-sm">The two-storey building on the right side of the premises is constructed.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-blue font-extrabold text-sm">December 2004</span><h3 class="font-display font-bold text-lg mt-1">Tsunami relief and recovery</h3><p class="history-copy text-sm">YMCA supports families affected in Palliyawatta through housing, education, emergency relief and livelihood assistance.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-orange font-extrabold text-sm">2020 onwards</span><h3 class="font-display font-bold text-lg mt-1">COVID-19 and economic-crisis support</h3><p class="history-copy text-sm">The organisation supports community health needs and helps provide meals for children during difficult times.</p></div>
          <div class="timeline-item reveal"><span class="timeline-dot"></span><span class="text-ymca-red font-extrabold text-sm">Today</span><h3 class="font-display font-bold text-lg mt-1">A legacy carried forward</h3><p class="history-copy text-sm">Generations continue the work of youth development, education, welfare, fellowship and community service.</p></div>
        </div>
      </div>
    </section>

    <section id="pioneers" class="anchor-offset py-16 lg:py-24 bg-slate-100/70 dark:bg-slate-900/45 border-y border-slate-200/70 dark:border-slate-800">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center reveal">
          <span class="text-ymca-red text-xs font-extrabold uppercase tracking-[.2em]">With gratitude and respect</span>
          <h2 class="mt-3 font-display font-extrabold text-3xl sm:text-4xl text-slate-900 dark:text-white">The pioneering members behind the continuity of our Movement</h2>
          <p class="history-copy mt-4 text-sm sm:text-base">Every chapter of our story was made possible by people who gave their time, strength, ideas and care. This gallery is dedicated to the pioneers and members whose commitment helped shape YMCA of Pamunugama.</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-12">
          <article class="surface-card rounded-3xl overflow-hidden reveal">
            <div class="aspect-[4/5] bg-slate-200 dark:bg-slate-800 flex items-center justify-center"><img src="images/members/member-01.jpg" alt="Pioneering member 1" class="w-full h-full object-cover" onerror="this.style.display='none';this.parentElement.innerHTML='<span class=&quot;text-sm text-slate-500 p-5 text-center&quot;>Member photograph 01</span>'"></div>
            <div class="p-5"><h3 class="font-display font-bold text-lg text-slate-900 dark:text-white">[Member Name]</h3><p class="history-copy text-sm mt-2">Add a short note about this member's contribution, role or memorable service to YMCA of Pamunugama.</p></div>
          </article>
          <article class="surface-card rounded-3xl overflow-hidden reveal">
            <div class="aspect-[4/5] bg-slate-200 dark:bg-slate-800 flex items-center justify-center"><img src="images/members/member-02.jpg" alt="Pioneering member 2" class="w-full h-full object-cover" onerror="this.style.display='none';this.parentElement.innerHTML='<span class=&quot;text-sm text-slate-500 p-5 text-center&quot;>Member photograph 02</span>'"></div>
            <div class="p-5"><h3 class="font-display font-bold text-lg text-slate-900 dark:text-white">[Member Name]</h3><p class="history-copy text-sm mt-2">Add a short note about this member's contribution, role or memorable service to YMCA of Pamunugama.</p></div>
          </article>
          <article class="surface-card rounded-3xl overflow-hidden reveal">
            <div class="aspect-[4/5] bg-slate-200 dark:bg-slate-800 flex items-center justify-center"><img src="images/members/member-03.jpg" alt="Pioneering member 3" class="w-full h-full object-cover" onerror="this.style.display='none';this.parentElement.innerHTML='<span class=&quot;text-sm text-slate-500 p-5 text-center&quot;>Member photograph 03</span>'"></div>
            <div class="p-5"><h3 class="font-display font-bold text-lg text-slate-900 dark:text-white">[Member Name]</h3><p class="history-copy text-sm mt-2">Add a short note about this member's contribution, role or memorable service to YMCA of Pamunugama.</p></div>
          </article>
          <article class="surface-card rounded-3xl overflow-hidden reveal">
            <div class="aspect-[4/5] bg-slate-200 dark:bg-slate-800 flex items-center justify-center"><img src="images/members/member-04.jpg" alt="Pioneering member 4" class="w-full h-full object-cover" onerror="this.style.display='none';this.parentElement.innerHTML='<span class=&quot;text-sm text-slate-500 p-5 text-center&quot;>Member photograph 04</span>'"></div>
            <div class="p-5"><h3 class="font-display font-bold text-lg text-slate-900 dark:text-white">[Member Name]</h3><p class="history-copy text-sm mt-2">Add a short note about this member's contribution, role or memorable service to YMCA of Pamunugama.</p></div>
          </article>
          <article class="surface-card rounded-3xl overflow-hidden reveal">
            <div class="aspect-[4/5] bg-slate-200 dark:bg-slate-800 flex items-center justify-center"><img src="images/members/member-05.jpg" alt="Pioneering member 5" class="w-full h-full object-cover" onerror="this.style.display='none';this.parentElement.innerHTML='<span class=&quot;text-sm text-slate-500 p-5 text-center&quot;>Member photograph 05</span>'"></div>
            <div class="p-5"><h3 class="font-display font-bold text-lg text-slate-900 dark:text-white">[Member Name]</h3><p class="history-copy text-sm mt-2">Add a short note about this member's contribution, role or memorable service to YMCA of Pamunugama.</p></div>
          </article>
          <article class="surface-card rounded-3xl overflow-hidden reveal">
            <div class="aspect-[4/5] bg-slate-200 dark:bg-slate-800 flex items-center justify-center"><img src="images/members/member-06.jpg" alt="Pioneering member 6" class="w-full h-full object-cover" onerror="this.style.display='none';this.parentElement.innerHTML='<span class=&quot;text-sm text-slate-500 p-5 text-center&quot;>Member photograph 06</span>'"></div>
            <div class="p-5"><h3 class="font-display font-bold text-lg text-slate-900 dark:text-white">[Member Name]</h3><p class="history-copy text-sm mt-2">Add a short note about this member's contribution, role or memorable service to YMCA of Pamunugama.</p></div>
          </article>
          <article class="surface-card rounded-3xl overflow-hidden reveal">
            <div class="aspect-[4/5] bg-slate-200 dark:bg-slate-800 flex items-center justify-center"><img src="images/members/member-07.jpg" alt="Pioneering member 7" class="w-full h-full object-cover" onerror="this.style.display='none';this.parentElement.innerHTML='<span class=&quot;text-sm text-slate-500 p-5 text-center&quot;>Member photograph 07</span>'"></div>
            <div class="p-5"><h3 class="font-display font-bold text-lg text-slate-900 dark:text-white">[Member Name]</h3><p class="history-copy text-sm mt-2">Add a short note about this member's contribution, role or memorable service to YMCA of Pamunugama.</p></div>
          </article>
          <article class="surface-card rounded-3xl overflow-hidden reveal">
            <div class="aspect-[4/5] bg-slate-200 dark:bg-slate-800 flex items-center justify-center"><img src="images/members/member-08.jpg" alt="Pioneering member 8" class="w-full h-full object-cover" onerror="this.style.display='none';this.parentElement.innerHTML='<span class=&quot;text-sm text-slate-500 p-5 text-center&quot;>Member photograph 08</span>'"></div>
            <div class="p-5"><h3 class="font-display font-bold text-lg text-slate-900 dark:text-white">[Member Name]</h3><p class="history-copy text-sm mt-2">Add a short note about this member's contribution, role or memorable service to YMCA of Pamunugama.</p></div>
          </article>
        </div>
        <p class="text-xs text-slate-500 dark:text-slate-400 text-center mt-7">Replace each sample image, member name and description with approved photographs and verified biographical details.</p>
      </div>
    </section>

    <section id="legacy" class="anchor-offset py-16 lg:py-24">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto text-center reveal">
          <span class="text-ymca-orange text-xs font-extrabold uppercase tracking-[.2em]">Chapter 09 · Fifty years and beyond</span>
          <h2 class="mt-3 font-display font-extrabold text-3xl sm:text-4xl text-slate-900 dark:text-white">A legacy of faith, fellowship and service</h2>
          <div class="history-copy text-sm sm:text-base mt-5 text-left">
            <p>For more than five decades, YMCA of Pamunugama has been shaped by generations of young people, volunteers, leaders and community members. What began with approximately twelve people beneath a mango tree on 23 June 1974 grew into an organisation committed to community service, youth empowerment, education, welfare, humanitarian assistance and international cooperation.</p>
            <p>Its achievements were made possible by countless people who offered their time, energy, resources and care. The present generation remembers with love and respect those who dedicated their lives to building the organisation and are no longer with us. Their contribution remains an inspiration for those who continue the journey.</p>
            <p><strong>The story of YMCA of Pamunugama is not merely the story of an organisation. It is the story of a community that chose unity over division, service over selfishness and hope over adversity.</strong></p>
            <p>As the movement moves forward, it remains committed to creating opportunities for young people, supporting vulnerable families, strengthening communities and building a better future for all.</p>
          </div>
          <div class="mt-8 p-6 rounded-2xl bg-ymca-red/5 border border-ymca-red/15">
            <p class="font-display font-extrabold text-xl sm:text-2xl text-slate-900 dark:text-white">From 1974 to the present — a legacy that continues.</p>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">Historical source: Jerry Shelton Peiris, Advisor and Pioneer Member, YMCA of Pamunugama. Originally published in the 53rd Special Edition of <em>Nihanda</em>.</p>
          </div>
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
