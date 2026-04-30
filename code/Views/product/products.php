<?php $v->layout("theme/_tema", ["title" => "Page"]);
?>
<div class="blog">
  <div class="blog-left-side">
  </div>
  <div class="blog-content">

    <div class="blog-product-title">
      <h2>Produtos Selecionados</h2>
    </div>

    <?php
    if (!empty($mktlinks)) :
      $counterMktlinks = 0;
      foreach ($mktlinks as $mktlink) :
        $counterMktlinks = $counterMktlinks + 1;
    ?>
        <div id="<?= "{$mktlink->alias}"; ?>" class="blog-anchor"></div>
        <div class="blog-product">
          <div class="blog-product-img">
            <div class="blog-steptostep-img">
              <a target="_blank" href="<?= BASE['url'] . '/product/' . $mktlink->alias ?>">
              <img src="<?= BASE['url'] . '/' . 'public/img/blog/' . $mktlink->img  ?>" alt="<?= "{$mktlink->title}"; ?>">
              </a>
            </div>
          </div>
          <div class="blog-product-text-display">
            <div class="blog-product-text-display-div-description">
              <div class="blog-product-text-display-card-midle-row">
                <div class="blog-product-text-display-card-midle-row-text">
                  <h4><b><?= "{$counterMktlinks}"; ?></b>. <?= "{$mktlink->title}"; ?></h4>
                </div>
                <div class="blog-product-text-display-card-midle-row-icon">
                  <div class="blog-product-text-display-share-btn-desk">
                    <a target="_blank" href="<?= 'https://web.whatsapp.com/send?text=https://' . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"] . '%23' .  $mktlink->alias ?>">
                      <img src="<?= BASE['url'] . '/' . 'public/img/whatsapp-icon.png' ?>" alt="<?= "{$mktlink->title}"; ?>">
                    </a>
                  </div>
                  <div class="blog-product-text-display-share-btn-mob">
                    <a target="_blank" href="<?= 'https://api.whatsapp.com/send?text=https://' . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"] . '%23' .  $mktlink->alias ?>">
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
                <a target="_blank" href="<?= "{$mktlink->link}"; ?>"><i class="fa fa-shopping-cart"></i>Mais Detalhes</a>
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