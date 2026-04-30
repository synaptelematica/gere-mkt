<?php
$v->layout("theme/_theme_salespage01", ["title" => "Page"]);
if (!empty($mktpages)) :
  $counterMktpages = 0;
  foreach ($mktpages as $mktpage) :
    $counterMktpages = $counterMktpages + 1;
?>
    <div class="div-content container-fluid">
      <?php

      if ($mktpage->sec_header == 'sim') {
      ?>
        <div id="sec_header">
          <div class="sec_header_header row justify-content-center py-4">
            <div class="sec_header_header-text text-center">
              <h1><?= "{$mktpage->sec_header_title}"; ?></h1>
              <h2><?= "{$mktpage->sec_header_subtitle}"; ?></h2>
            </div>
          </div>
          <div class="sec_header_media01 row justify-content-center py-2">
            <div class="sec_header_media01-img ratio ratio-16x9">
              <iframe src="<?= "{$mktpage->sec_header_vid01}"; ?>" title="YouTube video" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
            </div>
          </div>
          <div class="sec_header_cta01 row justify-content-center py-5">
            <a href="<?= "{$mktpage->sec_header_cta01link}"; ?>" class="sec_header_cta01-btn btn text-center py-2"><?= "{$mktpage->sec_header_cta01txt}"; ?></a>
          </div>
        </div>
      <?php
      }

      if ($mktpage->sec_resources == 'sim') {
      ?>
        <div id="sec_resources">

          <div class="sec_resources_header row justify-content-center py-4">
            <div class="sec_resources_header-text text-center">
              <h1><?= "{$mktpage->sec_resources_title}"; ?></h1>
              <h2><?= "{$mktpage->sec_resources_subtitle}"; ?></h2>
            </div>
          </div>
          <div class="sec_resources_media01 row justify-content-center py-2">

            <div class="sec_resources_media01-img ratio ratio-16x9">
              <img class="img-fluid" src="<?= BASE['url'] . '/' . 'public/img/mkt/' . $mktpage->sec_resources_img01  ?>" alt="<?= "{$mktpage->sec_resources_title}"; ?>">
            </div>
          </div>
          <div class="sec_resources_cta01 row justify-content-center py-5">
            <a href="<?= "{$mktpage->sec_resources_cta01link}"; ?>" class="sec_resources_cta01-btn btn text-center py-2"><?= "{$mktpage->sec_resources_cta01txt}"; ?></a>
          </div>
          <?php

          if ($mktpage->sec_resources_item01 == 'sim') {
          ?>
            <div class="row cards justify-content-center py-1">
              <div class="card border-primary mb-3">
                <div class="card-header"><?= "{$mktpage->sec_resources_item01title}"; ?></div>
                <div class="card-body text-primary">
                  <h5 class="card-title"><?= "{$mktpage->sec_resources_item01subtitle}"; ?></h5>
                  <p class="card-text"><?= "{$mktpage->sec_resources_item01text}"; ?></p>
                </div>
              </div>
            </div>
          <?php
          }

          if ($mktpage->sec_resources_item02 == 'sim') {
          ?>
            <div class="row cards justify-content-center py-1">
              <div class="card border-primary mb-3">
                <div class="card-header"><?= "{$mktpage->sec_resources_item02title}"; ?></div>
                <div class="card-body text-primary">
                  <h5 class="card-title"><?= "{$mktpage->sec_resources_item02subtitle}"; ?></h5>
                  <p class="card-text"><?= "{$mktpage->sec_resources_item02text}"; ?></p>
                </div>
              </div>
            </div>
          <?php
          }

          if ($mktpage->sec_resources_item03 == 'sim') {
          ?>
            <div class="row cards justify-content-center py-1">
              <div class="card border-primary mb-3">
                <div class="card-header"><?= "{$mktpage->sec_resources_item03title}"; ?></div>
                <div class="card-body text-primary">
                  <h5 class="card-title"><?= "{$mktpage->sec_resources_item03subtitle}"; ?></h5>
                  <p class="card-text"><?= "{$mktpage->sec_resources_item03text}"; ?></p>
                </div>
              </div>
            </div>
          <?php
          }

          if ($mktpage->sec_resources_item04 == 'sim') {
          ?>
            <div class="row cards justify-content-center py-1">
              <div class="card border-primary mb-3">
                <div class="card-header"><?= "{$mktpage->sec_resources_item04title}"; ?></div>
                <div class="card-body text-primary">
                  <h5 class="card-title"><?= "{$mktpage->sec_resources_item04subtitle}"; ?></h5>
                  <p class="card-text"><?= "{$mktpage->sec_resources_item04text}"; ?></p>
                </div>
              </div>
            </div>
          <?php
          }

          if ($mktpage->sec_resources_item05 == 'sim') {
          ?>
            <div class="row cards justify-content-center py-1">
              <div class="card border-primary mb-3">
                <div class="card-header"><?= "{$mktpage->sec_resources_item05title}"; ?></div>
                <div class="card-body text-primary">
                  <h5 class="card-title"><?= "{$mktpage->sec_resources_item05subtitle}"; ?></h5>
                  <p class="card-text"><?= "{$mktpage->sec_resources_item05text}"; ?></p>
                </div>
              </div>
            </div>
          <?php
          }

          if ($mktpage->sec_resources_item06 == 'sim') {
          ?>
            <div class="row cards justify-content-center py-1">
              <div class="card border-primary mb-3">
                <div class="card-header"><?= "{$mktpage->sec_resources_item06title}"; ?></div>
                <div class="card-body text-primary">
                  <h5 class="card-title"><?= "{$mktpage->sec_resources_item06subtitle}"; ?></h5>
                  <p class="card-text"><?= "{$mktpage->sec_resources_item06text}"; ?></p>
                </div>
              </div>
            </div>
          <?php
          }

          if ($mktpage->sec_resources_item07 == 'sim') {
          ?>
            <div class="row cards justify-content-center py-1">
              <div class="card border-primary mb-3">
                <div class="card-header"><?= "{$mktpage->sec_resources_item07title}"; ?></div>
                <div class="card-body text-primary">
                  <h5 class="card-title"><?= "{$mktpage->sec_resources_item07subtitle}"; ?></h5>
                  <p class="card-text"><?= "{$mktpage->sec_resources_item07text}"; ?></p>
                </div>
              </div>
            </div>
          <?php
          }

          if ($mktpage->sec_resources_item08 == 'sim') {
          ?>
            <div class="row cards justify-content-center py-1">
              <div class="card border-primary mb-3">
                <div class="card-header"><?= "{$mktpage->sec_resources_item08title}"; ?></div>
                <div class="card-body text-primary">
                  <h5 class="card-title"><?= "{$mktpage->sec_resources_item08subtitle}"; ?></h5>
                  <p class="card-text"><?= "{$mktpage->sec_resources_item08text}"; ?></p>
                </div>
              </div>
            </div>
          <?php
          }

          if ($mktpage->sec_resources_item09 == 'sim') {
          ?>
            <div class="row cards justify-content-center py-1">
              <div class="card border-primary mb-3">
                <div class="card-header"><?= "{$mktpage->sec_resources_item09title}"; ?></div>
                <div class="card-body text-primary">
                  <h5 class="card-title"><?= "{$mktpage->sec_resources_item09subtitle}"; ?></h5>
                  <p class="card-text"><?= "{$mktpage->sec_resources_item09text}"; ?></p>
                </div>
              </div>
            </div>
          <?php
          }

          if ($mktpage->sec_resources_item10 == 'sim') {
          ?>
            <div class="row cards justify-content-center py-1">
              <div class="card border-primary mb-3">
                <div class="card-header"><?= "{$mktpage->sec_resources_item10title}"; ?></div>
                <div class="card-body text-primary">
                  <h5 class="card-title"><?= "{$mktpage->sec_resources_item10subtitle}"; ?></h5>
                  <p class="card-text"><?= "{$mktpage->sec_resources_item10text}"; ?></p>
                </div>
              </div>
            </div>
          <?php
          }
          ?>
          <div class="sec_resources_cta01 row justify-content-center py-3">
            <a href="<?= "{$mktpage->sec_resources_cta01link}"; ?>" class="sec_resources_cta01-btn btn text-center py-2"><?= "{$mktpage->sec_resources_cta01txt}"; ?></a>
          </div>
          <div class="sec_resources_cta02 row justify-content-center py-3">
            <a href="<?= "{$mktpage->sec_resources_cta02link}"; ?>" class="sec_resources_cta02-btn btn text-center py-2"><?= "{$mktpage->sec_resources_cta02txt}"; ?></a>
          </div>
        </div>
      <?php
      }

      if ($mktpage->sec_testimonials == 'sim') {
      ?>
        <div id="sec_testimonials">
          <div class="sec_testimonials_header row justify-content-center py-4">
            <div class="sec_testimonials_header-text text-center">
              <h1><?= "{$mktpage->sec_testimonials_title}"; ?></h1>
              <h2><?= "{$mktpage->sec_testimonials_subtitle}"; ?></h2>
            </div>
          </div>
          <div class="sec_testimonials_media01 row justify-content-center py-2">
            <div class="sec_testimonials_media01-img ratio ratio-16x9">
              <iframe src="<?= "{$mktpage->sec_testimonials_vid01}"; ?>" title="YouTube video" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
            </div>
          </div>
          <div class="sec_testimonials_media01 row justify-content-center py-2">
            <div class="sec_testimonials_media01-img ratio ratio-16x9">
              <iframe src="<?= "{$mktpage->sec_testimonials_vid02}"; ?>" title="YouTube video" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
            </div>
          </div>
          <div class="sec_testimonials_media01 row justify-content-center py-2">
            <div class="sec_testimonials_media01-img ratio ratio-16x9">
              <iframe src="<?= "{$mktpage->sec_testimonials_vid03}"; ?>" title="YouTube video" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
            </div>
          </div>
          <div class="sec_testimonials_cta01 row justify-content-center py-3">
            <a href="<?= "{$mktpage->sec_testimonials_cta01link}"; ?>" class="sec_testimonials_cta01-btn btn text-center py-2"><?= "{$mktpage->sec_testimonials_cta01txt}"; ?></a>
          </div>
          <div class="sec_testimonials_cta02 row justify-content-center py-3">
            <a href="<?= "{$mktpage->sec_testimonials_cta02link}"; ?>" class="sec_testimonials_cta02-btn btn text-center py-2"><?= "{$mktpage->sec_testimonials_cta02txt}"; ?></a>
          </div>
        </div>
      <?php
      }

      if ($mktpage->sec_guarantees == 'sim') {
      ?>
        <div id="sec_guarantees">
          <div class="sec_guarantees_header row justify-content-center py-4">
            <div class="sec_guarantees_header-text text-center">
              <h1><?= "{$mktpage->sec_guarantees_title}"; ?></h1>
              <h2><?= "{$mktpage->sec_guarantees_subtitle}"; ?></h2>
            </div>
          </div>
          <div class="sec_guarantees_media01 row justify-content-center py-2">
            <div class="sec_guarantees_media01-img ratio ratio-16x9">
              <img class="img-fluid" src="<?= BASE['url'] . '/' . 'public/img/mkt/' . $mktpage->sec_guarantees_img01  ?>" alt="<?= "{$mktpage->sec_guarantees_title}"; ?>">
            </div>
          </div>
          <div class="sec_guarantees_cta01 row justify-content-center py-3">
            <a href="<?= "{$mktpage->sec_guarantees_cta01link}"; ?>" class="sec_guarantees_cta01-btn btn text-center py-2"><?= "{$mktpage->sec_guarantees_cta01txt}"; ?></a>
          </div>
        </div>
      <?php
      }

      if ($mktpage->sec_leadmagnet == 'sim') {
      ?>
        <div id="sec_leadmagnet">
          <div class="sec_leadmagnet_header row justify-content-center py-4">
            <div class="sec_leadmagnet_header-text text-center">
              <h1><?= "{$mktpage->sec_leadmagnet_title}"; ?></h1>
              <h2><?= "{$mktpage->sec_leadmagnet_subtitle}"; ?></h2>
            </div>
          </div>

          <div class="sec_leadmagnet_form row justify-content-center py-3">
            <div class="sec_leadmagnet_form-text text-center">

              <div class="sec_leadmagnet_form-loading"><img src="<?= BASE['url'] . '/' . 'public/img/loading2.gif' ?>"> Aguarde...</div>
              <div class="mb-3 sec_leadmagnet_form-statusmsg" id="sec_leadmagnet_form-statusmsg"></div>

              <form id="contactForm" method="post" action="">
                <div id="name-group" class="mb-3">
                  <input type="text" class="form-control" name="name" value="" placeholder="Nome">
                </div>
                <div id="whatsapp-group" class="mb-3">
                  <input type="text" class="form-control" name="whatsapp" value="" placeholder="Whatsapp">
                </div>
                <div id="email-group" class="mb-3">
                  <input type="email" class="form-control" name="email" value="" placeholder="E-mail">
                </div>
                <div id="message-group" class="mb-3">
                  <textarea class="form-control" name="message" placeholder="Mensagem..."></textarea>
                </div>

                <input type="hidden" name="recaptcha_response" id="recaptchaResponse">

                <div class="mb-3">
                  <button type="submit" class="btn btn-outline-primary form-control"><?= "{$mktpage->sec_leadmagnet_cta01txt}"; ?></button>
                </div>

                <input type="hidden" id="input-recaptchakey" name="input-recaptchakey" value="<?= BASE['recaptchakey'] ?>">
                <input type="hidden" id="input-form-url" name="input-form-url" value="<?= BASE['url'] . '/' . 'send-contact'  ?>">
                <input type="hidden" id="input-form-id" name="input-form-id" value="salespage01-leadmagnet de <?= "{$mktpage->path}"; ?>">

                <div class="mb-3 sec_leadmagnet_grecaptcha">
                  <p> This site is protected by reCAPTCHA and the Google
                    <a href="https://policies.google.com/privacy">Privacy Policy</a> and
                    <a href="https://policies.google.com/terms">Terms of Service</a> apply.
                  </p>
                </div>

              </form>

            </div>
          </div>
          <!--
          <div class="sec_leadmagnet_cta01 row justify-content-center py-3">
            <a href="<?= "{$mktpage->sec_leadmagnet_cta01link}"; ?>" class="sec_leadmagnet_cta01-btn btn text-center py-2"><?= "{$mktpage->sec_leadmagnet_cta01txt}"; ?></a>
          </div>
      -->
        </div>
      <?php
      }

      if ($mktpage->sec_footer == 'sim') {
      ?>
        <div id="sec_footer">
          <div class="footer text-center py-3">
            <a href="<?= url("cookies-policies"); ?>">Políticas de Cookies</a>
            <a href="<?= url("privacy-policies"); ?>">| Políticas de Privacidade</a>
            <a href="<?= url("service-terms"); ?>">| Termos do Serviço</a>
          </div>
        </div>
      <?php
      }
      ?>

    </div>

<?php
  endforeach;
endif;
?>