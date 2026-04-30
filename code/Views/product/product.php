<?php $v->layout("theme/_tema", ["title" => "Page"]);
?>
<div class="blog">
  <div class="blog-left-side">
  </div>
  <div class="blog-content">

    <?php
    if (!empty($mktlink)) :
      $counterMktlinks = 0;
      foreach ($mktlink as $mktlink) :
        $counterMktlinks = $counterMktlinks + 1;
    ?>
        <div class="blog-product-title">
          <h2><b><?= "{$counterMktlinks}"; ?></b>. <?= "{$mktlink->title}"; ?></h2>
        </div>
        <!-- <div id="<?= "{$mktlink->alias}"; ?>" class="blog-anchor"></div> -->
        <div class="blog-product">
          <div class="blog-product-img">
            <div class="blog-steptostep-img">
              <img src="<?= BASE['url'] . '/' . 'public/img/blog/' . $mktlink->img  ?>" alt="<?= "{$mktlink->title}"; ?>">
            </div>
          </div>
          <div class="blog-product-text-display">
            <div class="blog-product-text-display-div-description">
              <div class="blog-product-text-display-card-midle-row">
                <div class="blog-product-text-display-card-midle-row-text">
                  <h4><?= "{$mktlink->title}"; ?></h4>
                </div>
                <div class="blog-product-text-display-card-midle-row-icon">
                  <div class="blog-product-text-display-share-btn-desk">
                    <a target="_blank" href="<?= 'https://web.whatsapp.com/send?text=https://' . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"] ?>">
                      <img src="<?= BASE['url'] . '/' . 'public/img/whatsapp-icon.png' ?>" alt="<?= "{$mktlink->title}"; ?>">
                    </a>
                  </div>
                  <div class="blog-product-text-display-share-btn-mob">
                    <a target="_blank" href="<?= 'https://api.whatsapp.com/send?text=https://' . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"] ?>">
                      <img src="<?= BASE['url'] . '/' . 'public/img/whatsapp-icon.png' ?>" alt="<?= "{$mktlink->title}"; ?>">
                    </a>
                  </div>
                </div>
              </div>
              <div>
                <p><?= "{$mktlink->text}"; ?></p>
              </div>
            </div>
            <div class="blog-product-text-display-div-buy">
              <div class="blog-product-text-display-buy-text">
                <p class="blog-product-text-display-buy-text-price"><span>R$</span> <?= "{$mktlink->value}"; ?></p>
                <p class="blog-product-text-display-buy-text-updated">Atualizado em <?= "{$mktlink->date}"; ?></p>
              </div>
              <div class="blog-product-text-display-buy-btn">
                <a target="_blank" href="<?= "{$mktlink->link}"; ?>"><i class="fa fa-shopping-cart"></i><?= "{$mktlink->linktext}"; ?></a>
              </div>
            </div>
          </div>
        </div>

    <?php
      endforeach;
    endif;
    ?>
  </div>
</div>