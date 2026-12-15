<?php echo $header; ?>
<link rel="stylesheet" href="catalog/view/theme/egeser/stylesheet/egeser-contact-v1-1.css">
<style>
.ecs-card{display:grid;grid-template-columns:1.15fr .85fr;border:1px solid #eadfd5;border-radius:26px;overflow:hidden;background:#fff;margin-bottom:34px}
.ecs-main{padding:50px 54px 44px}
.ecs-mark{width:58px;height:58px;border-radius:50%;background:#fdeceb;display:flex;align-items:center;justify-content:center;margin-bottom:22px}
.ecs-mark svg{width:28px;height:28px;stroke:#ef1f28}
.ecs-main h1{font-size:46px;line-height:1.08;margin:0 0 16px;font-weight:500;letter-spacing:-.03em;color:#1d1d1d}
.ecs-ref{display:inline-flex;gap:8px;align-items:center;padding:7px 13px;border-radius:999px;background:#f7f3ef;border:1px solid #eadfd5;font-size:13px;color:#555;margin:6px 0 26px}
.ecs-ref strong{color:#1d1d1d}
.ecs-steps{list-style:none;margin:0 0 30px;padding:0;border-top:1px solid #eadfd5}
.ecs-steps li{display:grid;grid-template-columns:34px 1fr;gap:14px;padding:16px 0;border-bottom:1px solid #eadfd5}
.ecs-steps b{width:34px;height:34px;border-radius:50%;background:#181818;color:#fff;display:flex;align-items:center;justify-content:center;font-size:14px}
.ecs-steps h2{font-size:17px;margin:2px 0 4px;color:#1d1d1d}
.ecs-steps p{margin:0;color:#666;line-height:1.55}
.ecs-side{position:relative;min-height:420px;background:linear-gradient(135deg,#171717,#2b1b15)}
.ecs-side__photo{position:absolute;inset:0;background-size:cover;background-position:center}
.ecs-side__photo:after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,0) 35%,rgba(0,0,0,.55))}
.ecs-side__card{position:absolute;left:22px;right:22px;bottom:22px;background:#fff;border-radius:18px;padding:22px 22px 20px;box-shadow:0 14px 40px rgba(0,0,0,.18)}
.ecs-side__card h2{font-size:21px;margin:0 0 8px;color:#1d1d1d}
.ecs-side__card p{margin:0 0 12px;color:#5f5f5f;line-height:1.55}
.ecs-side__card a{color:#c82028;font-weight:800;text-decoration:none}
.ecs-side__card a:hover{text-decoration:underline}
.ecs-more{display:flex;gap:10px;flex-wrap:wrap}
@media(max-width:991px){.ecs-card{grid-template-columns:1fr}.ecs-side{min-height:340px}}
@media(max-width:767px){.ecs-main{padding:30px 22px}.ecs-main h1{font-size:34px}.ecs-more .egc-btn{flex:1 1 100%}}
</style>

<?php $ecs_img = defined('DIR_IMAGE') && is_file(DIR_IMAGE . 'catalog/egeser/hakkimizda/showroom.jpg') ? 'image/catalog/egeser/hakkimizda/showroom.jpg' : ''; ?>

<div class="egc">
  <div class="container">
    <ul class="breadcrumb egc-breadcrumb">
      <?php foreach ($breadcrumbs as $breadcrumb) { ?>
      <li><a href="<?php echo $breadcrumb['href']; ?>"><?php echo $breadcrumb['text']; ?></a></li>
      <?php } ?>
    </ul>

    <section class="ecs-card">
      <div class="ecs-main">
        <div class="ecs-mark" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
        </div>

        <h1><?php echo $first_name ? 'Teşekkürler ' . htmlspecialchars($first_name, ENT_QUOTES, 'UTF-8') . ', mesajınız alındı.' : 'Teşekkürler, mesajınız alındı.'; ?></h1>
        <p class="egc-lead">Talebiniz satış ekibimize ulaştı. En kısa sürede sizi arayarak projenizi konuşacağız.</p>

        <?php if ($lead_id) { ?>
        <div class="ecs-ref">Talep no <strong>#<?php echo (int)$lead_id; ?></strong><?php if ($request_type) { ?> · <?php echo htmlspecialchars($request_type, ENT_QUOTES, 'UTF-8'); ?><?php } ?></div>
        <?php } ?>

        <ol class="ecs-steps">
          <li><b>1</b><div><h2>Talebinizi inceliyoruz</h2><p>Mesajınızdaki yapı türü, ölçü ve uygulama yerine göre ön değerlendirme yapılır.</p></div></li>
          <li><b>2</b><div><h2>Sizi arıyoruz</h2><p>Eksik bilgileri birlikte tamamlar, ihtiyacınıza uygun modeli konuşuruz.</p></div></li>
          <li><b>3</b><div><h2>Teklif ve showroom</h2><p>Fiyat teklifinizi iletir, isterseniz Kemalpaşa showroom ziyaretinizi planlarız.</p></div></li>
        </ol>

        <div class="ecs-more">
          <a class="egc-btn egc-btn--ghost" href="/prefabrik-ev-modelleri">Prefabrik ev modellerini incele</a>
          <a class="egc-btn egc-btn--ghost" href="/">Ana sayfaya dön</a>
        </div>
      </div>

      <aside class="ecs-side">
        <?php if ($ecs_img) { ?>
        <div class="ecs-side__photo" style="background-image:url('<?php echo htmlspecialchars($ecs_img, ENT_QUOTES, 'UTF-8'); ?>')"></div>
        <?php } ?>
        <div class="ecs-side__card">
          <h2>Showroom'umuzu ziyaret edin</h2>
          <p>Kemalpaşa / İzmir'deki üretim alanımızda yapıları yerinde inceleyebilirsiniz.</p>
          <a href="https://www.google.com/maps?q=38.44988554328141,27.497831062110418" target="_blank" rel="noopener" data-eg-track="map_click" data-placement="contact-success">Yol tarifi al</a>
        </div>
      </aside>
    </section>

    <section class="egc-final">
      <div>
        <h2>Beklemek istemiyor musunuz?</h2>
        <p>Hemen arayın ya da WhatsApp'tan yazın, talebinizi hızlıca konuşalım.</p>
      </div>
      <div class="egc-final__actions">
        <a class="egc-btn egc-btn--primary" href="tel:05318866090">0531 886 60 90</a>
        <a class="egc-btn egc-btn--light" href="https://wa.me/<?php echo htmlspecialchars($egeser_whatsapp, ENT_QUOTES, 'UTF-8'); ?>?text=<?php echo rawurlencode($wa_text); ?>" target="_blank" rel="noopener">WhatsApp</a>
      </div>
    </section>
  </div>
</div>

<?php echo $footer; ?>
