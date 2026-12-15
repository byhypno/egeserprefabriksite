<?php echo $header; ?>
<?php $e = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }; ?>
<style>
.eprj{--red:#ed1c24;--ink:#1d1917;--gold:#efa825;--soft:#f8f5f1;--line:#eaded4;color:#4d4a48;font-family:inherit;background:#fff}
.eprj *{box-sizing:border-box}.eprj a{text-decoration:none}.eprj-wrap{width:min(1240px,calc(100% - 40px));margin:0 auto}
.eprj-bc{display:flex;align-items:center;gap:9px;flex-wrap:wrap;padding:18px 0;color:#777;font-size:13px}.eprj-bc a{color:#777}.eprj-bc a:hover{color:var(--red)}.eprj-bc i{font-style:normal;color:#bbb}.eprj-bc span{color:#4d4a48}
.eprj-hero{display:grid;grid-template-columns:minmax(0,1.25fr) minmax(340px,.75fr);gap:28px;align-items:start}
.eprj-stage{position:relative;display:block;border-radius:24px;overflow:hidden;background:var(--soft);aspect-ratio:4/3}
.eprj-stage img{display:block;width:100%;height:100%;object-fit:cover}
.eprj-stage__count{position:absolute;right:14px;bottom:14px;padding:7px 12px;border-radius:999px;background:rgba(23,21,19,.78);color:#fff;font-size:12px;font-weight:800}
.eprj-thumbs{display:grid;grid-template-columns:repeat(6,1fr);gap:10px;margin-top:10px}
.eprj-thumbs button{padding:0;border:2px solid transparent;border-radius:12px;overflow:hidden;background:var(--soft);cursor:pointer;aspect-ratio:4/3}
.eprj-thumbs button[aria-current="true"]{border-color:var(--red)}
.eprj-thumbs button:focus-visible{outline:3px solid var(--gold);outline-offset:2px}
.eprj-thumbs img{display:block;width:100%;height:100%;object-fit:cover}
.eprj-info{padding:34px;border:1px solid var(--line);border-radius:24px;background:#fff}
.eprj-kicker{display:flex;align-items:center;gap:11px;color:var(--red);font-weight:800;font-size:13px}.eprj-kicker:before{content:"";width:30px;height:2px;background:var(--red)}
.eprj h1{margin:14px 0 14px;color:var(--ink);font-size:clamp(30px,3vw,44px);line-height:1.08;letter-spacing:-.035em}
.eprj-summary{margin:0 0 22px;color:#68625e;font-size:16px;line-height:1.7}
.eprj-facts{display:grid;grid-template-columns:1fr 1fr;margin:0 0 26px;border-top:1px solid var(--line)}
.eprj-facts div{padding:13px 0;border-bottom:1px solid var(--line)}.eprj-facts div:nth-child(odd){padding-right:14px}
.eprj-facts div.is-wide{grid-column:1/-1}
.eprj-facts dt{color:#8a827c;font-size:12px;font-weight:700}.eprj-facts dd{margin:3px 0 0;color:var(--ink);font-size:15px;font-weight:800}
.eprj-actions{display:flex;gap:10px;flex-wrap:wrap}
.eprj-btn{display:inline-flex;align-items:center;justify-content:center;min-height:50px;padding:0 20px;border-radius:12px;font-size:14px;font-weight:800;transition:background .2s,color .2s}
.eprj-btn--red{background:var(--red);color:#fff}.eprj-btn--red:hover{background:#cb151c;color:#fff}
.eprj-btn--line{border:1px solid var(--red);color:var(--red);background:#fff}.eprj-btn--line:hover{background:#fff4f4;color:#c8141b}
.eprj-btn:focus-visible{outline:3px solid var(--gold);outline-offset:2px}
.eprj-body{display:grid;grid-template-columns:minmax(0,1fr) 340px;gap:56px;padding:72px 0}
.eprj-content{max-width:720px;color:#46413e;font-size:17px;line-height:1.8}
.eprj-content>:first-child{margin-top:0}.eprj-content p{margin:0 0 18px}
.eprj-content h2{margin:38px 0 12px;color:var(--ink);font-size:27px;line-height:1.2;letter-spacing:-.02em}
.eprj-content h3{margin:28px 0 10px;color:var(--ink);font-size:21px}
.eprj-content ul,.eprj-content ol{margin:0 0 18px;padding-left:22px}.eprj-content li{margin-bottom:6px}
.eprj-content a{color:var(--red);text-decoration:underline;text-underline-offset:3px}
.eprj-content blockquote{margin:24px 0;padding:18px 22px;border-left:4px solid var(--gold);border-radius:10px;background:#fff8ea;color:#5a4a33}
.eprj-side{display:grid;gap:14px;align-self:start;position:sticky;top:110px}
.eprj-side__card{padding:26px;border-radius:20px;background:linear-gradient(145deg,#171513,#281b17);color:#fff}
.eprj-side__card h2{margin:0 0 10px;color:#fff;font-size:22px;line-height:1.25}.eprj-side__card p{margin:0 0 18px;color:#ddd5d1;font-size:14px;line-height:1.65}
.eprj-side__card .eprj-btn{width:100%;margin-top:8px}.eprj-side__card .eprj-btn--line{border-color:rgba(255,255,255,.6);color:#fff;background:transparent}.eprj-side__card .eprj-btn--line:hover{background:#fff;color:var(--ink)}
.eprj-side__links{display:grid;border:1px solid var(--line);border-radius:16px;overflow:hidden}
.eprj-side__links a{display:block;padding:15px 18px;border-bottom:1px solid var(--line);color:var(--ink);font-weight:800;font-size:14px}.eprj-side__links a:last-child{border-bottom:0}
.eprj-side__links a small{display:block;margin-bottom:2px;color:#8a827c;font-size:12px;font-weight:700}.eprj-side__links a:hover{background:var(--soft);color:var(--red)}
.eprj-related{padding:64px 0 72px;background:var(--soft)}
.eprj-related h2{margin:0 0 24px;font-weight:800;color:var(--ink);font-size:clamp(26px,2.6vw,36px);letter-spacing:-.03em}
.eprj-related__grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.eprj-related__grid>a{display:block;margin:0;border:1px solid var(--line);border-radius:18px;overflow:hidden;background:#fff;color:var(--ink)}
.eprj-related__grid>a:hover h3{color:var(--red)}
.eprj-related img{display:block;width:100%;aspect-ratio:4/3;object-fit:cover;background:#eee}
.eprj-related__grid>a>div{padding:16px 18px 18px}.eprj-related h3{margin:0 0 6px;color:var(--ink);font-size:17px;font-weight:800;line-height:1.3}.eprj-related p{margin:0;color:#8a827c;font-size:13px}
.eprj-related__all{display:inline-block;margin-top:22px;color:var(--red);font-weight:800;border:0;background:none}
.eprj-cta{display:flex;align-items:center;justify-content:space-between;gap:28px;margin:72px auto;padding:38px;border-radius:24px;background:linear-gradient(135deg,#171513,#281b17);color:#fff}
.eprj-cta h2{margin:0 0 8px;color:#fff;font-size:30px}.eprj-cta p{margin:0;color:#d8d2ce}.eprj-cta .eprj-actions{flex-shrink:0}
.eprj-cta .eprj-btn--line{border-color:#fff;color:#fff;background:transparent}.eprj-cta .eprj-btn--line:hover{background:#fff;color:var(--ink)}
.eprj-lb{position:fixed;inset:0;z-index:9999;display:none;align-items:center;justify-content:center;background:rgba(15,13,12,.92)}
.eprj-lb.is-open{display:flex}.eprj-lb img{max-width:calc(100% - 120px);max-height:calc(100% - 80px);object-fit:contain}
.eprj-lb button{position:absolute;display:grid;place-items:center;width:48px;height:48px;border:0;border-radius:50%;background:rgba(255,255,255,.12);color:#fff;font-size:24px;cursor:pointer}
.eprj-lb button:hover{background:rgba(255,255,255,.24)}.eprj-lb button:focus-visible{outline:3px solid var(--gold)}
.eprj-lb__close{top:18px;right:18px}.eprj-lb__prev{left:18px;top:50%;transform:translateY(-50%)}.eprj-lb__next{right:18px;top:50%;transform:translateY(-50%)}
@media(max-width:991px){.eprj-hero{grid-template-columns:1fr}.eprj-body{grid-template-columns:1fr;gap:34px;padding:54px 0}.eprj-side{position:static}.eprj-related__grid{grid-template-columns:1fr 1fr}.eprj-cta{flex-direction:column;align-items:flex-start}}
@media(max-width:620px){.eprj-wrap{width:calc(100% - 32px)}.eprj-bc{padding:14px 0;font-size:12px}.eprj-stage{border-radius:16px}.eprj-thumbs{display:flex;gap:8px;overflow-x:auto;scroll-snap-type:x mandatory;padding-bottom:4px}.eprj-thumbs button{flex:0 0 22%;scroll-snap-align:start}.eprj-info{padding:24px 20px;border-radius:18px}.eprj h1{font-size:29px}.eprj-content{font-size:16px}.eprj-content h2{font-size:23px}.eprj-related__grid{grid-template-columns:1fr}.eprj-cta{margin:54px auto 94px;padding:28px 22px}.eprj-cta h2{font-size:25px}.eprj-actions{width:100%}.eprj-btn{flex:1}.eprj-lb img{max-width:100%}.eprj-lb__prev,.eprj-lb__next{top:auto;bottom:18px;transform:none}}
@media(prefers-reduced-motion:reduce){.eprj *{transition:none!important}}
</style>

<main class="eprj">
  <div class="eprj-wrap">
    <nav class="eprj-bc" aria-label="Sayfa yolu">
      <?php foreach ($breadcrumbs as $index => $breadcrumb) { ?>
        <?php if ($index > 0) { ?><i>/</i><?php } ?>
        <?php if ($index + 1 < count($breadcrumbs)) { ?>
          <a href="<?php echo $e($breadcrumb['href']); ?>"><?php echo $e($breadcrumb['text']); ?></a>
        <?php } else { ?>
          <span aria-current="page"><?php echo $e($breadcrumb['text']); ?></span>
        <?php } ?>
      <?php } ?>
    </nav>

    <section class="eprj-hero">
      <div class="eprj-gallery">
        <a class="eprj-stage" id="eprj-stage" href="<?php echo $e($images[0]['large']); ?>" data-index="0" aria-label="Fotoğrafı büyük aç">
          <img id="eprj-stage-img" src="<?php echo $e($images[0]['main']); ?>" srcset="<?php echo $e($images[0]['main_720'] . ' 720w, ' . $images[0]['main'] . ' 1200w'); ?>" sizes="(max-width: 991px) calc(100vw - 32px), 760px" alt="<?php echo $e($images[0]['alt']); ?>" width="1200" height="900" fetchpriority="high" decoding="async">
          <?php if (count($images) > 1) { ?><span class="eprj-stage__count" id="eprj-count">1 / <?php echo count($images); ?></span><?php } ?>
        </a>
        <?php if (count($images) > 1) { ?>
        <div class="eprj-thumbs" role="list">
          <?php foreach ($images as $i => $image) { ?>
          <button type="button" role="listitem" data-index="<?php echo (int)$i; ?>" aria-label="Fotoğraf <?php echo $i + 1; ?>"<?php echo $i === 0 ? ' aria-current="true"' : ''; ?>>
            <img src="<?php echo $e($image['thumb']); ?>" alt="" width="240" height="180" loading="lazy" decoding="async">
          </button>
          <?php } ?>
        </div>
        <?php } ?>
      </div>

      <div class="eprj-info">
        <span class="eprj-kicker"><?php echo $e($eyebrow); ?></span>
        <h1><?php echo $e($h1); ?></h1>
        <?php if ($summary) { ?><p class="eprj-summary"><?php echo $e($summary); ?></p><?php } ?>
        <?php if ($facts) { ?>
        <dl class="eprj-facts">
          <?php foreach ($facts as $i => $fact) { ?>
          <div<?php echo !empty($fact['wide']) ? ' class="is-wide"' : ''; ?>><dt><?php echo $e($fact['label']); ?></dt><dd><?php echo $e($fact['value']); ?></dd></div>
          <?php } ?>
        </dl>
        <?php } ?>
        <div class="eprj-actions">
          <a class="eprj-btn eprj-btn--red" href="<?php echo $e($contact_url); ?>">Benzer proje için teklif al</a>
          <a class="eprj-btn eprj-btn--line" href="<?php echo $e($whatsapp_url); ?>" target="_blank" rel="noopener">WhatsApp</a>
        </div>
      </div>
    </section>

    <div class="eprj-body">
      <article class="eprj-content">
        <?php echo $content; ?>
      </article>

      <aside class="eprj-side">
        <div class="eprj-side__card">
          <h2>Benzer bir yapı mı düşünüyorsunuz?</h2>
          <p>Arsanızın konumunu, yaklaşık m² ihtiyacınızı ve kullanım amacınızı paylaşın; bu projeyi örnek alarak size özel kapsam hazırlayalım.</p>
          <a class="eprj-btn eprj-btn--red" href="<?php echo $e($contact_url); ?>">Teklif formunu doldur</a>
          <a class="eprj-btn eprj-btn--line" href="<?php echo $e($phone_href); ?>">Ara: <?php echo $e($telephone); ?></a>
        </div>
        <nav class="eprj-side__links" aria-label="İlgili sayfalar">
          <?php if ($product_link) { ?><a href="<?php echo $e($product_link); ?>"><small>Bu projede kullanılan model</small>Modeli ve kat planını incele</a><?php } ?>
          <?php if ($city_link) { ?><a href="<?php echo $e($city_link['href']); ?>"><small>Bölge</small><?php echo $e($city_link['text']); ?></a><?php } ?>
          <a href="<?php echo $e($projects_url); ?>"><small>Tüm referanslar</small>Projelerimiz</a>
        </nav>
      </aside>
    </div>
  </div>

  <?php if ($related) { ?>
  <section class="eprj-related" aria-labelledby="eprj-related-title">
    <div class="eprj-wrap">
      <h2 id="eprj-related-title">Diğer tamamlanan projeler</h2>
      <div class="eprj-related__grid">
        <?php foreach ($related as $other) { ?>
        <a href="<?php echo $e($other['href']); ?>">
          <?php if ($other['image']) { ?><img src="<?php echo $e($other['image']); ?>" alt="<?php echo $e($other['title']); ?>" width="480" height="360" loading="lazy" decoding="async"><?php } ?>
          <div><h3><?php echo $e($other['title']); ?></h3><p><?php echo $e(trim($other['location'] . ($other['size'] ? ' · ' . $other['size'] : ''), ' ·')); ?></p></div>
        </a>
        <?php } ?>
      </div>
      <a class="eprj-related__all" href="<?php echo $e($projects_url); ?>">Tüm projeleri gör</a>
    </div>
  </section>
  <?php } ?>

  <section class="eprj-wrap eprj-cta">
    <div><h2>Projenizi birlikte planlayalım.</h2><p>Kemalpaşa’daki üretim tesisimizde showroom görüşmesi için de randevu alabilirsiniz.</p></div>
    <div class="eprj-actions"><a class="eprj-btn eprj-btn--red" href="<?php echo $e($contact_url); ?>">Teklif al</a><a class="eprj-btn eprj-btn--line" href="<?php echo $e($phone_href); ?>">Hemen ara</a></div>
  </section>

  <div class="eprj-lb" id="eprj-lb" role="dialog" aria-modal="true" aria-label="Proje fotoğrafları" hidden>
    <img id="eprj-lb-img" src="" alt="">
    <button type="button" class="eprj-lb__close" data-lb="close" aria-label="Kapat">×</button>
    <?php if (count($images) > 1) { ?>
    <button type="button" class="eprj-lb__prev" data-lb="prev" aria-label="Önceki fotoğraf">‹</button>
    <button type="button" class="eprj-lb__next" data-lb="next" aria-label="Sonraki fotoğraf">›</button>
    <?php } ?>
  </div>

  <script>
  (function(){
    'use strict';
    var IMGS = <?php
      $js = array();
      foreach ($images as $image) { $js[] = array('m' => $image['main'], 's' => $image['main_720'] . ' 720w, ' . $image['main'] . ' 1200w', 'l' => $image['large'], 'a' => $image['alt']); }
      echo json_encode($js, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    ?>;
    var stage = document.getElementById('eprj-stage'), stageImg = document.getElementById('eprj-stage-img');
    var count = document.getElementById('eprj-count'), lb = document.getElementById('eprj-lb'), lbImg = document.getElementById('eprj-lb-img');
    var thumbs = document.querySelectorAll('.eprj-thumbs button'), current = 0, lastFocus = null;
    if (!stage || !IMGS.length) { return; }

    function show(i){
      current = (i + IMGS.length) % IMGS.length;
      var d = IMGS[current];
      stageImg.srcset = d.s; stageImg.src = d.m; stageImg.alt = d.a;
      stage.href = d.l;
      if (count) { count.textContent = (current + 1) + ' / ' + IMGS.length; }
      for (var t = 0; t < thumbs.length; t++) { thumbs[t].setAttribute('aria-current', t === current ? 'true' : 'false'); }
      if (lb.classList.contains('is-open')) { lbImg.src = d.l; lbImg.alt = d.a; }
    }
    function open(){
      lastFocus = document.activeElement;
      lbImg.src = IMGS[current].l; lbImg.alt = IMGS[current].a;
      lb.hidden = false; lb.classList.add('is-open'); document.body.style.overflow = 'hidden';
      lb.querySelector('[data-lb="close"]').focus();
    }
    function close(){
      lb.classList.remove('is-open'); lb.hidden = true; document.body.style.overflow = '';
      if (lastFocus) { lastFocus.focus(); }
    }
    for (var t = 0; t < thumbs.length; t++) {
      thumbs[t].addEventListener('click', function(){ show(parseInt(this.getAttribute('data-index'), 10) || 0); });
    }
    stage.addEventListener('click', function(ev){ ev.preventDefault(); open(); });
    lb.addEventListener('click', function(ev){
      var act = ev.target.getAttribute('data-lb');
      if (act === 'close' || ev.target === lb) { close(); }
      else if (act === 'prev') { show(current - 1); }
      else if (act === 'next') { show(current + 1); }
    });
    document.addEventListener('keydown', function(ev){
      if (!lb.classList.contains('is-open')) { return; }
      if (ev.key === 'Escape') { close(); }
      if (ev.key === 'ArrowLeft') { show(current - 1); }
      if (ev.key === 'ArrowRight') { show(current + 1); }
    });
  })();
  </script>

  <script type="application/ld+json"><?php echo json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG); ?></script>
  <script type="application/ld+json"><?php echo json_encode($breadcrumb_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG); ?></script>
</main>
<?php echo $footer; ?>
