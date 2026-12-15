<?php echo $header; ?><?php echo $column_left; ?>
<?php $e = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }; ?>
<div id="content">
  <div class="page-header">
    <div class="container-fluid">
      <div class="pull-right">
        <a href="<?php echo $references_url; ?>" class="btn btn-default"><i class="fa fa-th"></i> Referans kartlarını düzenle</a>
      </div>
      <h1>Proje Detay Sayfaları</h1>
      <ul class="breadcrumb">
        <?php foreach ($breadcrumbs as $breadcrumb) { ?>
        <li><a href="<?php echo $breadcrumb['href']; ?>"><?php echo $breadcrumb['text']; ?></a></li>
        <?php } ?>
      </ul>
    </div>
  </div>
  <div class="container-fluid">
    <?php if ($table_missing) { ?>
    <div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> Veritabanı tablosu yok. Önce phpMyAdmin'de <b>47_PROJE_SAYFALARI.sql</b> dosyasını çalıştırın.</div>
    <?php } ?>
    <?php if ($success) { ?>
    <div class="alert alert-success"><i class="fa fa-check-circle"></i> <?php echo $e($success); ?>
      <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
    <?php } ?>

    <div class="alert alert-info">
      <p><b>Nasıl çalışır?</b> Her referans kartı için <code>/projelerimiz/...</code> adresinde ayrı bir sayfa açılabilir. Sayfa şu üç koşul sağlanınca yayına girer:</p>
      <ol style="margin:8px 0 0 18px;padding:0">
        <li>"Yayında" seçili olmalı.</li>
        <li>Proje metni en az <?php echo (int)$min_content; ?> karakter olmalı. Kısa sayfalar Google'da zayıf içerik sayılır.</li>
        <li>Kart aktif olmalı ve görseli bulunmalı.</li>
      </ol>
      <p style="margin:8px 0 0">Yayına giren sayfa kendiliğinden projeler listesine, ana sayfa şeridine, bölge sayfasına ve site haritasına bağlanır.</p>
    </div>

    <div class="panel panel-default">
      <div class="panel-heading">
        <h3 class="panel-title"><i class="fa fa-list"></i> <?php echo count($projects); ?> proje kartı, <?php echo (int)$count_live; ?> sayfa yayında</h3>
      </div>
      <div class="panel-body">
        <div class="table-responsive">
          <table class="table table-bordered table-hover">
            <thead>
              <tr>
                <td class="text-center" style="width:40px">#</td>
                <td class="text-center" style="width:100px">Görsel</td>
                <td>Proje</td>
                <td style="width:140px">Metin</td>
                <td class="text-center" style="width:80px">Fotoğraf</td>
                <td style="width:260px">Durum</td>
                <td class="text-right" style="width:90px"></td>
              </tr>
            </thead>
            <tbody>
              <?php if ($projects) { ?>
              <?php foreach ($projects as $project) { ?>
              <tr>
                <td class="text-center"><?php echo (int)$project['position']; ?></td>
                <td class="text-center"><img src="<?php echo $project['thumb']; ?>" alt="" class="img-thumbnail"></td>
                <td>
                  <b><?php echo $e($project['title']); ?></b><br>
                  <span class="text-muted"><?php echo $e($project['location']); ?><?php echo $project['size'] ? ' · ' . $e($project['size']) : ''; ?></span>
                </td>
                <td>
                  <?php $pct = min(100, (int)round($project['content_length'] * 100 / $min_content)); ?>
                  <div class="progress" style="margin:0 0 4px;height:8px"><div class="progress-bar <?php echo $pct >= 100 ? 'progress-bar-success' : 'progress-bar-warning'; ?>" style="width:<?php echo $pct; ?>%"></div></div>
                  <small class="text-muted"><?php echo (int)$project['content_length']; ?> / <?php echo (int)$min_content; ?> karakter</small>
                </td>
                <td class="text-center"><?php echo (int)$project['photo_count']; ?></td>
                <td>
                  <?php if ($project['live']) { ?>
                  <span class="label label-success">Yayında</span>
                  <a href="<?php echo $e($project['url']); ?>" target="_blank" rel="noopener" style="margin-left:6px">Sayfayı aç <i class="fa fa-external-link"></i></a>
                  <?php } elseif (!$project['has_page']) { ?>
                  <span class="label label-default">Sayfa yok</span>
                  <?php } else { ?>
                  <span class="label label-warning"><?php echo $project['status'] ? 'Yayına hazır değil' : 'Taslak'; ?></span>
                  <div class="text-muted" style="margin-top:4px;font-size:12px"><?php echo $e(implode(' · ', $project['problems'])); ?></div>
                  <?php } ?>
                </td>
                <td class="text-right"><a href="<?php echo $project['edit']; ?>" class="btn btn-primary"><i class="fa fa-pencil"></i> <?php echo $project['has_page'] ? 'Düzenle' : 'Oluştur'; ?></a></td>
              </tr>
              <?php } ?>
              <?php } else { ?>
              <tr><td class="text-center" colspan="7">Henüz referans kartı yok. Önce <a href="<?php echo $references_url; ?>">Egeser Referansları</a> modülüne proje ekleyin.</td></tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<?php echo $footer; ?>
