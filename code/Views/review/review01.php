<!--
 <div class="div-content container-fluid">
   <div class="content-container row justify-content-center">
     <div class="sec-intro row py-1">
       <div class="sec-intro-header">
       </div>
     </div>
     <div class="sec-items row justify-content-center py-1">
       <div class="sec-items-card py-1">
       </div>
     </div>
     <div class="sec-items-article row py-1">
       <div class="sec-items-article-text">
       </div>
     </div>
     <div class="sec-items-details row justify-content-center py-4">
       <div class="sec-items-details-card py-1">
       </div>
     </div>
     <div class="sec-conclusion row justify-content-center py-4">
       <div class="sec-conclusion-article row py-2">
       </div>
       <div class="sec-conclusion-aboutus row py-2">
       </div>
     </div>
   </div>
 </div>
-->



<?php
$v->layout("theme/_theme_review01", ["title" => "Page"]);
if (!empty($mktreviews)) :
  $counterMktreviews = 0;
  foreach ($mktreviews as $mktreview) :
    $update = date('d/m/Y', strtotime($mktreview->updated_at));
    $counterMktreviews = $counterMktreviews + 1;
?>
    <div class="div-content container-fluid">

      <div class="content-container row justify-content-center">
        <?php
        if ($mktreview->id) {
          // if ($mktreview->sec_header == 'sim') {
        ?>
          <div class="sec-intro row py-1">
            <div class="sec-intro-header">
              <div class="sec_intro-header-text">
                <p class="sec-intro-head"><?= "{$mktreview->domain}"; ?></p>
                <p class="sec-intro-head"><?= "{$mktreview->head}"; ?></p>
                <p class="sec-intro-subhead"><?= "{$mktreview->subhead}"; ?></p>
                <p class="sec-intro-autor">Atualizado em <?= "{$update}"; ?>, por <?= "{$mktreview->autor}"; ?></p>
              </div>
            </div>
          </div>
          <div class="sec-items row justify-content-center py-1">
            <?php
            if (!empty($mktreviewitems)) :
              $counterMktreviewItems = 0;
              foreach ($mktreviewitems as $mktreviewitem) :
                $counterMktreviewItems = $counterMktreviewItems + 1;
            ?>
                <div class="sec-items-card py-1">
                  <div class="card">
                    <div class="card-header">
                      <div class="row">
                        <div class="card-item-body-content-img col-2">
                          <img class="card-item-body-content-img-i img-fluid" src="<?= BASE['url'] . '/' . 'public/img/review/' . $mktreviewitem->img1  ?>" alt="<?= "{$mktreviewitem->name}"; ?>">
                        </div>
                        <div class="col-8">
                          <h1 class="card-item-header-h1"><?= "{$mktreviewitem->name}"; ?></h1>
                        </div>
                        <div class="col-2">
                          <p class="card-item-header-position"><?= "{$counterMktreviewItems}"; ?></p>
                        </div>
                      </div>
                    </div>
                    <div class="card-body row">
                      <div class="card-item-body-content-txt col-md-9 py-1">
                        <h2><?= "{$mktreviewitem->model}"; ?></h2>
                        <?= "{$mktreviewitem->description}"; ?>
                      </div>
                      <div class="card-item-body-btn col-md-3 py-1">
                        <?php
                        if ($mktreviewitem->cta01txt) { ?>
                          <div class="row py-1">
                            <a href="<?= "{$mktreviewitem->cta01link}"; ?>" class="btn"><?= "{$mktreviewitem->cta01txt}"; ?></a>
                          </div>
                        <?php }
                        if ($mktreviewitem->cta02txt) { ?>
                          <div class="row py-1">
                            <a href="<?= "{$mktreviewitem->cta02link}"; ?>" class="btn"><?= "{$mktreviewitem->cta02txt}"; ?></a>
                          </div>
                        <?php }
                        if ($mktreviewitem->cta03txt) { ?>
                          <div class="row py-1">
                            <a href="<?= "{$mktreviewitem->cta03link}"; ?>" class="btn"><?= "{$mktreviewitem->cta03txt}"; ?></a>
                          </div>
                        <?php } ?>
                      </div>
                    </div>
                  </div>
                </div>
            <?php
              endforeach;
            endif;
            ?>
          </div>

          <?php if ($mktreview->introduction) { ?>
            <div class="sec-items-article row py-1">
              <div class="sec-items-article-text">
                <?= "{$mktreview->introduction}"; ?>
              </div>
            </div>
          <?php } ?>

          <div class="sec-items-details row justify-content-center py-4">
            <?php
            if (!empty($mktreviewitems)) :
              $counterMktreviewItems = 0;
              foreach ($mktreviewitems as $mktreviewitem) :
                $counterMktreviewItems = $counterMktreviewItems + 1;
            ?>
                <div id="<?= "{$mktreviewitem->alias}"; ?>" class="blog-anchor"></div>
                <div class="sec-items-details-card py-1">
                  <div class="card">
                    <div class="card-header">
                      <div class="row">
                        <div class="col-10">
                          <h1 class="card-item-details-header-h1"><?= "{$mktreviewitem->name}"; ?></h1>
                        </div>
                        <div class="col-2">
                          <p class="card-item-details-header-position"><?= "{$counterMktreviewItems}"; ?></p>
                        </div>
                      </div>
                    </div>
                    <div class="card-body row">
                      <div class="card-item-detail-body-content row py-1">
                        <div class="card-item-detail-body-content-img col-md-3">
                          <img class="card-item-detail-body-content-img-i img-fluid" src="<?= BASE['url'] . '/' . 'public/img/review/' . $mktreviewitem->img1  ?>" alt="<?= "{$mktreviewitem->name}"; ?>">
                        </div>
                        <div class="card-item-detail-body-content-txt col-md-9">
                          <h2><?= "{$mktreviewitem->model}"; ?></h2>
                          <div class="card-item-detail-body-content-txt-p"><?= "{$mktreviewitem->detail}"; ?></div>
                          <?php if ($mktreviewitem->content) { ?>
                            <div class="card-item-detail-body-content-txt col-md-9">
                              <h3>Resumo do Conteúdo</h3>
                              <div class="card-item-detail-body-content-txt-p"><?= "{$mktreviewitem->content}"; ?></div>
                            </div>
                          <?php } ?>
                          <?php if ($mktreviewitem->material) { ?>
                            <div class="card-item-detail-body-content-txt col-md-9">
                              <h3>Material de Apoio</h3>
                              <div class="card-item-detail-body-content-txt-p"><?= "{$mktreviewitem->material}"; ?></div>
                            </div>
                          <?php } ?>
                        </div>
                      </div>
                      <div class="card-item-detail-body-btn row justify-content-end py-1">
                        <?php
                        if ($mktreviewitem->cta01txt) { ?>
                          <div class="row justify-content-end py-1">
                            <a href="<?= "{$mktreviewitem->cta01link}"; ?>" class="btn"><?= "{$mktreviewitem->cta01txt}"; ?></a>
                          </div>
                        <?php }
                        if ($mktreviewitem->cta02txt) { ?>
                          <div class="row justify-content-end py-1">
                            <a href="<?= "{$mktreviewitem->cta02link}"; ?>" class="btn"><?= "{$mktreviewitem->cta02txt}"; ?></a>
                          </div>
                        <?php }
                        if ($mktreviewitem->cta03txt) { ?>
                          <div class="row justify-content-end py-1">
                            <a href="<?= "{$mktreviewitem->cta03link}"; ?>" class="btn"><?= "{$mktreviewitem->cta03txt}"; ?></a>
                          </div>
                        <?php } ?>
                      </div>
                    </div>
                  </div>
                </div>
            <?php
              endforeach;
            endif;
            ?>
          </div>

          <div class="sec-faq row justify-content-center py-4">
            <?php if ($mktreview->faq) { ?>
              <div class="sec-faq-article row py-2">
                <div class="sec-faq-article-text">
                  <?= "{$mktreview->faq}"; ?>
                </div>
              </div>
            <?php } ?>
          </div>

          <div class="sec-conclusion row justify-content-center py-4">
            <?php if ($mktreview->desativadotransition) { ?>
              <div class="sec-conclusion-article row py-2">
                <div class="sec-conclusion-article-text">
                  <?= "{$mktreview->transition}"; ?>
                </div>
              </div>
            <?php }

            if ($mktreview->article) { ?>
              <div class="sec-conclusion-article row py-2">
                <div class="sec-conclusion-article-text">
                  <?= "{$mktreview->article}"; ?>
                </div>
              </div>
            <?php }

            if ($mktreview->aboutus) { ?>
              <div class="sec-conclusion-aboutus row py-2">
                <div class="sec-conclusion-aboutus-text">
                  <p><?= "{$mktreview->aboutus}"; ?></p>
                </div>
              </div>
            <?php } ?>

          </div>
        <?php
        }
        ?>
      </div>

    </div>

<?php
  endforeach;
endif;
?>