<?php echo $header; ?><?php echo $column_left; ?>
<?php $e = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }; ?>
<div id="content">
  <div class="page-header">
    <div class="container-fluid">
      <div class="pull-right">
        <button type="submit" form="form-project-page" data-toggle="tooltip" title="Kaydet" class="btn btn-primary"><i class="fa fa-save"></i> Kaydet</button>
        <a href="<?php echo $cancel; ?>" data-toggle="tooltip" title="Listeye dön" class="btn btn-default"><i class="fa fa-reply"></i></a>
      </div>
      <h1>Proje Detay Sayfası</h1>
      <ul class="breadcrumb">
        <?php foreach ($breadcrumbs as $breadcrumb) { ?>
        <li><a href="<?php echo $breadcrumb['href']; ?>"><?php echo $e($breadcrumb['text']); ?></a></li>
        <?php } ?>
      </ul>
    </div>
  </div>
  <div class="container-fluid">
    <?php if ($error_warning) { ?>
    <div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> <?php echo $e($error_warning); ?></div>
    <?php } ?>

    <form action="<?php echo $action; ?>" method="post" enctype="multipart/form-data" id="form-project-page" class="form-horizontal">
    <div class="row">
      <div class="col-md-8">
        <div class="panel panel-default">
          <div class="panel-heading"><h3 class="panel-title"><i class="fa fa-pencil"></i> Sayfa içeriği</h3></div>
          <div class="panel-body">
            <div class="form-group">
              <label class="col-sm-3 control-label">Yayın durumu</label>
              <div class="col-sm-9">
                <label class="radio-inline"><input type="radio" name="status" value="1"<?php echo $status ? ' checked' : ''; ?>> Yayında</label>
                <label class="radio-inline"><input type="radio" name="status" value="0"<?php echo !$status ? ' checked' : ''; ?>> Taslak</label>
                <div class="help-block">"Yayında" seçseniz bile metin <?php echo (int)$min_content; ?> karakterden kısaysa sayfa açılmaz.</div>
              </div>
            </div>

            <div class="form-group">
              <label class="col-sm-3 control-label" for="input-content">Proje metni</label>
              <div class="col-sm-9">
                <textarea name="content" id="input-content" class="form-control summernote"><?php echo $e($content); ?></textarea>
                <div class="help-block">
                  Şu an <b id="egp-len"><?php echo (int)$content_length; ?></b> / <?php echo (int)$min_content; ?> karakter. Yalnızca gerçek bilgileri yazın, örneğin:
                  <ul style="margin:6px 0 0 16px;padding:0">
                    <li>Müşterinin ihtiyacı neydi? (sürekli konut, yazlık, şantiye ofisi…)</li>
                    <li>Arazi ve saha nasıldı? (eğim, yol, köy yolu, vinç erişimi…)</li>
                    <li>Hangi plan seçildi, neler değiştirildi? (oda düzeni, veranda, mutfak…)</li>
                    <li>Yalıtım, doğrama, çatı ve iç donanımda hangi tercihler yapıldı?</li>
                    <li>Sevkiyat ve montaj nasıl ilerledi, kaç günde teslim edildi?</li>
                  </ul>
                  Alt başlık için "Başlık 2" stilini kullanabilirsiniz. Fotoğrafları metne değil aşağıdaki galeriye ekleyin; metindeki görsel ve tablolar kaydederken temizlenir.
                </div>
              </div>
            </div>

            <div class="form-group">
              <label class="col-sm-3 control-label">Galeri</label>
              <div class="col-sm-9">
                <div class="row">
                  <?php foreach ($gallery_slots as $i => $slot) { ?>
                  <div class="col-xs-4 col-sm-3" style="margin-bottom:12px">
                    <div>
                      <a href="" id="thumb-gallery-<?php echo $i; ?>" data-toggle="image" class="img-thumbnail" style="display:block"><img src="<?php echo $slot['thumb']; ?>" alt="" data-placeholder="<?php echo $placeholder; ?>" style="max-width:100%"></a>
                      <input type="hidden" name="gallery[]" value="<?php echo $e($slot['image']); ?>" id="input-gallery-<?php echo $i; ?>">
                    </div>
                  </div>
                  <?php } ?>
                </div>
                <div class="help-block">Kartın kapak görseli otomatik olarak ilk fotoğraf olur; burada ek fotoğraflar seçin (en fazla <?php echo (int)$max_gallery; ?>). Görseli kaldırmak için kutuya tıklayıp "Temizle"ye basın.</div>
              </div>
            </div>
          </div>
        </div>

        <div class="panel panel-default">
          <div class="panel-heading"><h3 class="panel-title"><i class="fa fa-info-circle"></i> Proje bilgileri <small>(boş bırakılan alan sayfada görünmez)</small></h3></div>
          <div class="panel-body">
            <div class="form-group">
              <label class="col-sm-3 control-label" for="input-rooms">Oda planı</label>
              <div class="col-sm-9"><input type="text" name="rooms" id="input-rooms" value="<?php echo $e($rooms); ?>" class="form-control" placeholder="ör. 2+1"></div>
            </div>
            <div class="form-group">
              <label class="col-sm-3 control-label" for="input-usage">Kullanım</label>
              <div class="col-sm-9"><input type="text" name="usage_type" id="input-usage" value="<?php echo $e($usage_type); ?>" class="form-control" placeholder="ör. Sürekli konut, yazlık, şantiye ofisi"></div>
            </div>
            <div class="form-group">
              <label class="col-sm-3 control-label" for="input-system">Yapı sistemi</label>
              <div class="col-sm-9"><input type="text" name="build_system" id="input-system" value="<?php echo $e($build_system); ?>" class="form-control" placeholder="ör. Hafif çelik konstrüksiyon, sandviç panel cephe"></div>
            </div>
            <div class="form-group">
              <label class="col-sm-3 control-label" for="input-duration">Montaj süresi</label>
              <div class="col-sm-9"><input type="text" name="duration" id="input-duration" value="<?php echo $e($duration); ?>" class="form-control" placeholder="ör. 5 gün"></div>
            </div>
            <div class="form-group">
              <label class="col-sm-3 control-label" for="input-year">Teslim yılı</label>
              <div class="col-sm-9"><input type="text" name="year" id="input-year" value="<?php echo $e($year); ?>" class="form-control" placeholder="ör. 2025" maxlength="4"></div>
            </div>
            <div class="form-group<?php echo $error_product_link ? ' has-error' : ''; ?>">
              <label class="col-sm-3 control-label" for="input-product">Kullanılan model</label>
              <div class="col-sm-9">
                <input type="text" name="product_link" id="input-product" value="<?php echo $e($product_link); ?>" class="form-control" placeholder="Model sayfasının adresi, ör. /tek-katli-prefabrik-evler/74-m2-prefabrik-ev">
                <?php if ($error_product_link) { ?><div class="text-danger"><?php echo $e($error_product_link); ?></div><?php } ?>
              </div>
            </div>
          </div>
        </div>

        <div class="panel panel-default">
          <div class="panel-heading"><h3 class="panel-title"><i class="fa fa-search"></i> Google görünümü <small>(boş bırakılırsa otomatik)</small></h3></div>
          <div class="panel-body">
            <div class="form-group">
              <label class="col-sm-3 control-label" for="input-slug">Sayfa adresi</label>
              <div class="col-sm-9">
                <div class="input-group"><span class="input-group-addon">/projelerimiz/</span><input type="text" name="slug" id="input-slug" value="<?php echo $e($slug); ?>" class="form-control" placeholder="<?php echo $e($default_slug); ?>"></div>
                <div class="help-block">Yayına girdikten sonra adresi değiştirmeyin; eski adres 404 verir.</div>
              </div>
            </div>
            <div class="form-group">
              <label class="col-sm-3 control-label" for="input-h1">Sayfa başlığı (H1)</label>
              <div class="col-sm-9"><input type="text" name="h1" id="input-h1" value="<?php echo $e($h1); ?>" class="form-control" placeholder="<?php echo $e($default_h1); ?>"></div>
            </div>
            <div class="form-group">
              <label class="col-sm-3 control-label" for="input-meta-title">Google başlığı</label>
              <div class="col-sm-9"><input type="text" name="meta_title" id="input-meta-title" value="<?php echo $e($meta_title); ?>" class="form-control" placeholder="<?php echo $e(($h1 !== '' ? $h1 : $default_h1) . ' | Egeser Prefabrik'); ?>"></div>
            </div>
            <div class="form-group">
              <label class="col-sm-3 control-label" for="input-meta-description">Google açıklaması</label>
              <div class="col-sm-9">
                <textarea name="meta_description" id="input-meta-description" rows="3" class="form-control" placeholder="Boş bırakılırsa proje metninin ilk cümlelerinden oluşturulur."><?php echo $e($meta_description); ?></textarea>
                <div class="help-block">En fazla 155 karakter önerilir.</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="panel panel-default">
          <div class="panel-heading"><h3 class="panel-title"><i class="fa fa-th"></i> Referans kartı</h3></div>
          <div class="panel-body">
            <img src="<?php echo $card['thumb']; ?>" alt="" class="img-thumbnail" style="width:100%;margin-bottom:12px">
            <p style="font-size:15px"><b><?php echo $e($card['title']); ?></b></p>
            <table class="table table-condensed" style="margin-bottom:10px">
              <tr><td class="text-muted">Tip</td><td><?php echo $e($card['type']); ?></td></tr>
              <tr><td class="text-muted">Konum</td><td><?php echo $e($card['location']); ?></td></tr>
              <tr><td class="text-muted">Alan</td><td><?php echo $e($card['size']); ?></td></tr>
              <tr><td class="text-muted">Kart</td><td><?php echo $card['enabled'] ? '<span class="label label-success">Aktif</span>' : '<span class="label label-danger">Pasif</span>'; ?></td></tr>
            </table>
            <?php if ($card['description']) { ?><p class="text-muted" style="font-size:12px">Kısa açıklama (sayfada başlığın altında görünür): <?php echo $e($card['description']); ?></p><?php } ?>
            <p class="text-muted" style="font-size:12px">Başlık, görsel, konum ve alan bilgileri referans kartından gelir. Değiştirmek için: <a href="<?php echo $references_url; ?>">Egeser Referansları</a></p>
          </div>
        </div>
        <?php if ($slug !== '') { ?>
        <div class="panel panel-default">
          <div class="panel-body">
            <a href="<?php echo $e($catalog . 'projelerimiz/' . $slug); ?>" target="_blank" rel="noopener"><i class="fa fa-external-link"></i> <?php echo $e('/projelerimiz/' . $slug); ?></a>
            <div class="help-block" style="margin-bottom:0">Sayfa yalnızca yayın koşulları sağlandığında açılır; aksi hâlde 404 verir.</div>
          </div>
        </div>
        <?php } ?>
      </div>
    </div>
    </form>
  </div>
</div>
<script type="text/javascript" src="view/javascript/summernote/summernote.js"></script>
<link href="view/javascript/summernote/summernote.css" rel="stylesheet" />
<script type="text/javascript" src="view/javascript/summernote/opencart.js"></script>
<script type="text/javascript"><!--
(function () {
  function count(html) {
    var text = $('<div>').html(html || '').text().replace(/\s+/g, ' ').trim();
    $('#egp-len').text(text.length);
  }
  $('#input-content').on('summernote.change', function (we, contents) { count(contents); });
})();
//--></script>
<?php echo $footer; ?>
