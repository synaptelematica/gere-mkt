<?php
$v->layout("theme/_theme_salespage03", ["title" => "Page"]);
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
                    <div class="sec_header_header row justify-content-center py-2">
                        <div class="sec_header_header-text text-center">
                            <h1><?= "{$mktpage->sec_header_title}"; ?></h1>
                            <h2><?= "{$mktpage->sec_header_subtitle}"; ?></h2>
                        </div>
                    </div>
                    <div class="sec_header_media01 row justify-content-center py-2">
                        <div class="sec_header_media01-img ratio ratio-16x9">
                            <?php if (str_contains("{$mktpage->sec_header_vid01}", 'mp4')) { ?>
                                <video controls>
                                    <source src="<?= "{$mktpage->sec_header_vid01}"; ?>" type="video/mp4">
                                </video>
                            <?php } else { ?>
                                <iframe src="<?= "{$mktpage->sec_header_vid01}"; ?>" title="YouTube video" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="sec_header_cta01 row justify-content-center py-2">
                        <a href="<?= str_contains("{$mktpage->sec_header_cta01link}", '?') ? "{$mktpage->sec_header_cta01link}" . '&' . $source  : "{$mktpage->sec_header_cta01link}" . '?' . $source; ?>" class="sec_header_cta01-btn btn text-center py-2"><?= "{$mktpage->sec_header_cta01txt}"; ?></a>
                    </div>
                    <div class="sec_header_media01 row justify-content-center py-2">
                        <div class="sec_header_media01-img">
                            <img class="img-fluid" src="<?= BASE['url'] . '/' . 'public/img/mkt/' . $mktpage->sec_header_img01  ?>" alt="<?= "{$mktpage->sec_header_title}"; ?>">
                        </div>
                    </div>
                    <div class="sec_header_cta02 row justify-content-center py-2">
                        <a href="<?= "{$mktpage->sec_header_cta02link}"; ?>" class="sec_header_cta02-btn btn btn-outline-success text-center py-2"><span class="pe-3"><i aria-hidden="true" class="fab fa-whatsapp"></i></span><?= "{$mktpage->sec_header_cta02txt}"; ?></a>
                        <!--                    <a href="<?= str_contains("{$mktpage->sec_header_cta02link}", '?') ? "{$mktpage->sec_header_cta02link}" . '&' . $source  : "{$mktpage->sec_header_cta02link}" . '?' . $source; ?>" class="sec_header_cta02-btn btn btn-outline-success text-center py-2"><span class="pe-3"><i aria-hidden="true" class="fab fa-whatsapp"></i></span><?= "{$mktpage->sec_header_cta02txt}"; ?></a> -->

                    </div>
                    <div class="sec_header_media01 row justify-content-center my-1">
                        <div class="sec_header_colpayments col-10 col-sm-3 justify-content-center">
                            <div class="row justify-content-center">
                                <div class="sec_header_icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 122.88 101.13">
                                        <defs>
                                            <style>
                                                .cls-1,
                                                .cls-2 {
                                                    fill: #f5fbef;
                                                }

                                                .cls-1 {
                                                    fill-rule: evenodd;
                                                }
                                            </style>
                                        </defs>
                                        <title>Payment_White</title>
                                        <g id="Layer_2" data-name="Layer 2">
                                            <g id="Layer_1-2" data-name="Layer 1">
                                                <path class="cls-1" d="M86.64,45a9.83,9.83,0,0,1,7.89,4,9.83,9.83,0,1,1,0,11.74A9.83,9.83,0,1,1,86.64,45ZM39.18,36.93c10.89,6.9,20.73,10.17,29.17,9.4.54,10.94-.6,20.24-3.22,28h51A2.87,2.87,0,0,0,119,71.46V34H3.91V71.46a2.87,2.87,0,0,0,2.85,2.85h6.89c-2.58-7.74-3.82-17.15-3.53-28.44a41.65,41.65,0,0,0,29.06-8.94ZM63.63,78.22c-4.86,11.21-13.22,18.72-24.34,22.91A40.16,40.16,0,0,1,15.12,78.22H6.76A6.78,6.78,0,0,1,0,71.47V6.76A6.76,6.76,0,0,1,6.76,0H116.13a6.76,6.76,0,0,1,6.75,6.75v64.7a6.78,6.78,0,0,1-6.75,6.76H63.63ZM39.2,42.91c9,5.74,17.23,8.45,24.24,7.81.48,9.64-.62,17.66-3.09,24.23l-.07.18c-.08.2-.15.4-.23.59l-.09.22-.22.54-.09.21-.24.54-.11.25-.21.45-.15.3C54.83,86.71,48.1,92.39,39.28,95.71,30.6,92.54,23.89,87,19.74,78.23l0-.06V78.1l0-.06-.21-.47,0-.06,0-.06,0-.06,0-.06,0-.06-.21-.48,0-.06,0-.06,0-.06-.3-.73,0-.06,0-.06c-.07-.19-.15-.37-.22-.56l0-.06,0-.06,0-.06,0-.06-.21-.57,0-.06C15.88,67.89,14.78,60,15,50.35A34.76,34.76,0,0,0,39.2,42.91ZM3.91,14.56H119V6.76a2.87,2.87,0,0,0-2.85-2.85H6.76A2.87,2.87,0,0,0,3.91,6.76v7.8Z"></path>
                                                <path class="cls-2" d="M24.62,67.34l5.17-.07.39.1a20.06,20.06,0,0,1,3,2.07A19.33,19.33,0,0,1,35,71.28,74.64,74.64,0,0,1,41,63a71.54,71.54,0,0,1,7.27-7.56l.5-.19h5.65l-1.14,1.26a120.26,120.26,0,0,0-9.54,12.05A117.83,117.83,0,0,0,36,81.42l-.71,1.37-.65-1.39a33.74,33.74,0,0,0-4.36-7.07,28.61,28.61,0,0,0-6.05-5.6l.41-1.39Z"></path>
                                            </g>
                                        </g>
                                    </svg>
                                </div>
                            </div>
                            <div class="sec_header_colpayments-text">
                                <h3>Pagamento seguro</h3>
                                <p>Ambiente seguro. Seus dados estão protegidos e sua compra é 100% segura</p>
                            </div>
                        </div>
                        <div class="sec_header_colpayments col-10 col-sm-3 justify-content-center">
                            <div class="row justify-content-center">
                                <div class="sec_header_icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 92.38 122.88">
                                        <defs>
                                            <style>
                                                .cls-1 {
                                                    fill: #f5fbef;
                                                    fill-rule: evenodd;
                                                }
                                            </style>
                                        </defs>
                                        <title>Warranty_White</title>
                                        <g id="Layer_2" data-name="Layer 2">
                                            <g id="Layer_1-2" data-name="Layer 1">
                                                <path class="cls-1" d="M3.39,113.07,15,111l5.73,10.25c4.15,5.15,6.79-3.31,8-6.26L39.78,94c-2.57-.89-5.66-3.47-8.85-6.35-6.35.13-12.26-1-16.62-6.52L1.5,105.85.38,108.23c-.87,3.08-.41,5.12,3,4.84ZM46.77,27l3.79,8.88,9.62.86a.78.78,0,0,1,.7.83.79.79,0,0,1-.26.52h0l-7.27,6.35,2.15,9.41a.78.78,0,0,1-1.18.82l-8.26-5-8.29,4.95a.77.77,0,0,1-1.05-.26.75.75,0,0,1-.09-.57h0l2.15-9.41-7.27-6.35A.78.78,0,0,1,31.43,37a.82.82,0,0,1,.54-.26l9.59-.86L45.35,27a.77.77,0,0,1,1-.41.72.72,0,0,1,.41.41ZM46.18,0a9.26,9.26,0,0,1,5.61,1.76C54,3.16,56.45,5.91,59.5,7.65c4.28,2.45,12.22-.93,16.29,5.11,2.37,3.52,2.48,6.28,2.66,9a15.87,15.87,0,0,0,3.72,9.64c5,6.59,6,11,3.45,15.56-1.75,3.11-5.44,4.85-6.29,6.82-1.82,4.2.19,7.37-2.3,12.27a13,13,0,0,1-7.93,6.78c-3,1-6-.43-8.39.58C56.5,75.19,53.39,79.3,50,80.34a12.9,12.9,0,0,1-7.73,0c-3.35-1-6.46-5.15-10.66-6.92-2.4-1-5.4.39-8.39-.58a13,13,0,0,1-7.94-6.78C12.83,61.16,14.84,58,13,53.79c-.86-2-4.55-3.71-6.3-6.82-2.57-4.58-1.53-9,3.46-15.56,3-4,3.53-6.7,3.72-9.64.17-2.73.28-5.49,2.65-9,4.07-6,12-2.66,16.3-5.11,3-1.74,5.51-4.49,7.71-5.88A9.3,9.3,0,0,1,46.18,0Zm-.12,16.93A24.15,24.15,0,1,1,21.91,41.09,24.15,24.15,0,0,1,46.06,16.93h0ZM89,113.07,77.41,111l-5.73,10.25c-4.16,5.15-6.8-3.31-8-6.26L52.57,94c2.57-.89,5.67-3.47,8.85-6.35,6.35.13,12.27-1,16.62-6.52l12.82,24.76L92,108.23C92.87,111.31,92.41,113.35,89,113.07Z"></path>
                                            </g>
                                        </g>
                                    </svg>
                                </div>
                            </div>
                            <div class="sec_header_colpayments-text">
                                <h3>7 dias de garantia </h3>
                                <p>Dentro desse período, você poderá pedir a devolução de 100% do seu dinheiro sem burocracia</p>
                            </div>
                        </div>
                    </div>
                <?php
            }

            if ($mktpage->sec_problem == 'sim') {
                ?>
                    <div id="sec_problem">
                        <div class="sec_problem_header row justify-content-center py-4">
                            <div class="sec_problem_header-text text-center">
                                <h1><?= "{$mktpage->sec_problem_title}"; ?></h1>
                                <h2><?= "{$mktpage->sec_problem_subtitle}"; ?></h2>
                            </div>
                        </div>
                        <div class="sec_problem_card row cards justify-content-center py-1">
                            <div class="sec_problem_card-text text-center">
                                <div class="card border-primary mb-3">
                                    <div class="card-header"><?= "{$mktpage->sec_problem_subtitle}"; ?></div>
                                    <div class="card-body text-primary">
                                        <p class="card-text"><?= "{$mktpage->sec_problem_text}"; ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="sec_problem_cta01 row justify-content-center py-3">
                            <a href="<?= str_contains("{$mktpage->sec_problem_cta01link}", '?') ? "{$mktpage->sec_problem_cta01link}" . '&' . $source  : "{$mktpage->sec_problem_cta01link}" . '?' . $source; ?>" class="sec_problem_cta01-btn btn text-center py-2"><?= "{$mktpage->sec_problem_cta01txt}"; ?></a>
                        </div>
                    </div>
                <?php
            }


            if ($mktpage->sec_solution == 'sim') {
                ?>
                    <div id="sec_solution">
                        <div class="sec_solution_header row justify-content-center py-4">
                            <div class="sec_solution_header-text text-center">
                                <h1><?= "{$mktpage->sec_solution_title}"; ?></h1>
                                <h2><?= "{$mktpage->sec_solution_subtitle}"; ?></h2>
                            </div>
                        </div>
                        <div class="sec_solution_card row cards justify-content-center py-1">
                            <div class="sec_solution_card-text text-center">
                                <div class="card border-primary">
                                    <div class="card-header">
                                        <?= "{$mktpage->sec_solution_subtitle}"; ?>
                                    </div>
                                    <div class="sec_resources_media01 row justify-content-center py-2">
                                        <div class="sec_resources_media01-img">
                                            <img class="img-fluid" src="<?= BASE['url'] . '/' . 'public/img/mkt/' . $mktpage->sec_solution_img01 ?>" alt="<?= "{$mktpage->sec_solution_title}"; ?>">
                                        </div>
                                    </div>
                                    <div class="card-body text-primary">
                                        <p class="card-text"><?= "{$mktpage->sec_solution_text}"; ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="sec_solution_cta01 row justify-content-center py-3">
                            <a href="<?= str_contains("{$mktpage->sec_solution_cta01link}", '?') ? "{$mktpage->sec_solution_cta01link}" . '&' . $source  : "{$mktpage->sec_solution_cta01link}" . '?' . $source; ?>" class="sec_solution_cta01-btn btn text-center py-2"><?= "{$mktpage->sec_solution_cta01txt}"; ?></a>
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
                            <div class="sec_resources_media01-img">
                                <img class="img-fluid" src="<?= BASE['url'] . '/' . 'public/img/mkt/' . $mktpage->sec_resources_img01  ?>" alt="<?= "{$mktpage->sec_resources_title}"; ?>">
                            </div>
                        </div>
                        <div class="sec_resources_cta01 row justify-content-center py-5">
                            <a href="<?= str_contains("{$mktpage->sec_resources_cta01link}", '?') ? "{$mktpage->sec_resources_cta01link}" . '&' . $source  : "{$mktpage->sec_resources_cta01link}" . '?' . $source; ?>" class="sec_resources_cta01-btn btn text-center py-2"><?= "{$mktpage->sec_resources_cta01txt}"; ?></a>
                        </div>

                        <div class="accordion sec_resources_accordion" id="sec_resources_items">
                            <?php
                            if ($mktpage->sec_resources_img02) { ?>
                                <div class="sec_resources_media01 row justify-content-center py-2">
                                    <div class="sec_resources_media01-img">
                                        <img class="img-fluid" src="<?= BASE['url'] . '/' . 'public/img/mkt/' . $mktpage->sec_resources_img02  ?>" alt="<?= "{$mktpage->sec_resources_title}"; ?>">
                                    </div>
                                </div>

                            <?php }
                            if ($mktpage->sec_resources_img03) { ?>
                                <div class="sec_resources_media01 row justify-content-center py-2">
                                    <div class="sec_resources_media01-img">
                                        <img class="img-fluid" src="<?= BASE['url'] . '/' . 'public/img/mkt/' . $mktpage->sec_resources_img03  ?>" alt="<?= "{$mktpage->sec_resources_title}"; ?>">
                                    </div>
                                </div>

                            <?php }
                            if ($mktpage->sec_resources_img04) { ?>
                                <div class="sec_resources_media01 row justify-content-center py-2">
                                    <div class="sec_resources_media01-img">
                                        <img class="img-fluid" src="<?= BASE['url'] . '/' . 'public/img/mkt/' . $mktpage->sec_resources_img04  ?>" alt="<?= "{$mktpage->sec_resources_title}"; ?>">
                                    </div>
                                </div>

                            <?php }
                            if ($mktpage->sec_resources_img05) { ?>
                                <div class="sec_resources_media01 row justify-content-center py-2">
                                    <div class="sec_resources_media01-img">
                                        <img class="img-fluid" src="<?= BASE['url'] . '/' . 'public/img/mkt/' . $mktpage->sec_resources_img05  ?>" alt="<?= "{$mktpage->sec_resources_title}"; ?>">
                                    </div>
                                </div>

                            <?php }
                            if ($mktpage->sec_resources_img06) { ?>
                                <div class="sec_resources_media01 row justify-content-center py-2">
                                    <div class="sec_resources_media01-img">
                                        <img class="img-fluid" src="<?= BASE['url'] . '/' . 'public/img/mkt/' . $mktpage->sec_resources_img06  ?>" alt="<?= "{$mktpage->sec_resources_title}"; ?>">
                                    </div>
                                </div>

                            <?php }
                            if ($mktpage->sec_resources_img07) { ?>
                                <div class="sec_resources_media01 row justify-content-center py-2">
                                    <div class="sec_resources_media01-img">
                                        <img class="img-fluid" src="<?= BASE['url'] . '/' . 'public/img/mkt/' . $mktpage->sec_resources_img07  ?>" alt="<?= "{$mktpage->sec_resources_title}"; ?>">
                                    </div>
                                </div>

                            <?php }
                            if ($mktpage->sec_resources_img08) { ?>
                                <div class="sec_resources_media01 row justify-content-center py-2">
                                    <div class="sec_resources_media01-img">
                                        <img class="img-fluid" src="<?= BASE['url'] . '/' . 'public/img/mkt/' . $mktpage->sec_resources_img08  ?>" alt="<?= "{$mktpage->sec_resources_title}"; ?>">
                                    </div>
                                </div>

                            <?php }
                            if ($mktpage->sec_resources_img09) { ?>
                                <div class="sec_resources_media01 row justify-content-center py-2">
                                    <div class="sec_resources_media01-img">
                                        <img class="img-fluid" src="<?= BASE['url'] . '/' . 'public/img/mkt/' . $mktpage->sec_resources_img09  ?>" alt="<?= "{$mktpage->sec_resources_title}"; ?>">
                                    </div>
                                </div>

                            <?php }
                            if ($mktpage->sec_resources_img10) { ?>
                                <div class="sec_resources_media01 row justify-content-center py-2">
                                    <div class="sec_resources_media01-img">
                                        <img class="img-fluid" src="<?= BASE['url'] . '/' . 'public/img/mkt/' . $mktpage->sec_resources_img10  ?>" alt="<?= "{$mktpage->sec_resources_title}"; ?>">
                                    </div>
                                </div>

                            <?php }
                            if ($mktpage->sec_resources_img11) { ?>
                                <div class="sec_resources_media01 row justify-content-center py-2">
                                    <div class="sec_resources_media01-img">
                                        <img class="img-fluid" src="<?= BASE['url'] . '/' . 'public/img/mkt/' . $mktpage->sec_resources_img11  ?>" alt="<?= "{$mktpage->sec_resources_title}"; ?>">
                                    </div>
                                </div>

                            <?php }
                            if ($mktpage->sec_resources_img12) { ?>
                                <div class="sec_resources_media01 row justify-content-center py-2">
                                    <div class="sec_resources_media01-img">
                                        <img class="img-fluid" src="<?= BASE['url'] . '/' . 'public/img/mkt/' . $mktpage->sec_resources_img12  ?>" alt="<?= "{$mktpage->sec_resources_title}"; ?>">
                                    </div>
                                </div>

                            <?php }
                            if ($mktpage->sec_resources_img13) { ?>
                                <div class="sec_resources_media01 row justify-content-center py-2">
                                    <div class="sec_resources_media01-img">
                                        <img class="img-fluid" src="<?= BASE['url'] . '/' . 'public/img/mkt/' . $mktpage->sec_resources_img13  ?>" alt="<?= "{$mktpage->sec_resources_title}"; ?>">
                                    </div>
                                </div>

                            <?php }
                            if ($mktpage->sec_resources_img14) { ?>
                                <div class="sec_resources_media01 row justify-content-center py-2">
                                    <div class="sec_resources_media01-img">
                                        <img class="img-fluid" src="<?= BASE['url'] . '/' . 'public/img/mkt/' . $mktpage->sec_resources_img14  ?>" alt="<?= "{$mktpage->sec_resources_title}"; ?>">
                                    </div>
                                </div>

                            <?php }
                            if ($mktpage->sec_resources_img15) { ?>
                                <div class="sec_resources_media01 row justify-content-center py-2">
                                    <div class="sec_resources_media01-img">
                                        <img class="img-fluid" src="<?= BASE['url'] . '/' . 'public/img/mkt/' . $mktpage->sec_resources_img15  ?>" alt="<?= "{$mktpage->sec_resources_title}"; ?>">
                                    </div>
                                </div>

                            <?php }
                            if ($mktpage->sec_resources_img16) { ?>
                                <div class="sec_resources_media01 row justify-content-center py-2">
                                    <div class="sec_resources_media01-img">
                                        <img class="img-fluid" src="<?= BASE['url'] . '/' . 'public/img/mkt/' . $mktpage->sec_resources_img16  ?>" alt="<?= "{$mktpage->sec_resources_title}"; ?>">
                                    </div>
                                </div>

                            <?php }
                            if ($mktpage->sec_resources_item01 == 'sim') {
                            ?>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sec_resources_item01" aria-expanded="false" aria-controls="sec_resources_item01">
                                            <?= "{$mktpage->sec_resources_item01title}"; ?>
                                        </button>
                                    </h2>
                                    <div id="sec_resources_item01" class="accordion-collapse collapse show" data-bs-parent="#sec_resources_items">
                                        <div class="accordion-body">
                                            <strong><?= "{$mktpage->sec_resources_item01subtitle}"; ?></strong> <?= "{$mktpage->sec_resources_item01text}"; ?>
                                        </div>
                                    </div>
                                    <div class="sec_resources_cta01 row justify-content-center py-5">
                                        <a href="<?= str_contains("{$mktpage->sec_resources_item01cta01link}", '?') ? "{$mktpage->sec_resources_item01cta01link}" . '&' . $source  : "{$mktpage->sec_resources_item01cta01link}" . '?' . $source; ?>" class="sec_resources_cta01-btn btn text-center py-2"><?= "{$mktpage->sec_resources_item01cta01txt}"; ?></a>
                                    </div>
                                </div>
                            <?php
                            }

                            if ($mktpage->sec_resources_item02 == 'sim') {
                            ?>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sec_resources_item02" aria-expanded="false" aria-controls="sec_resources_item02">
                                            <?= "{$mktpage->sec_resources_item02title}"; ?>
                                        </button>
                                    </h2>
                                    <div id="sec_resources_item02" class="accordion-collapse collapse show" data-bs-parent="#sec_resources_items">
                                        <div class="accordion-body">
                                            <strong><?= "{$mktpage->sec_resources_item02subtitle}"; ?></strong> <?= "{$mktpage->sec_resources_item02text}"; ?>
                                        </div>
                                    </div>
                                    <div class="sec_resources_cta01 row justify-content-center py-5">
                                        <a href="<?= str_contains("{$mktpage->sec_resources_item02cta01link}", '?') ? "{$mktpage->sec_resources_item02cta01link}" . '&' . $source  : "{$mktpage->sec_resources_item02cta01link}" . '?' . $source; ?>" class="sec_resources_cta01-btn btn text-center py-2"><?= "{$mktpage->sec_resources_item02cta01txt}"; ?></a>
                                    </div>
                                </div>
                            <?php
                            }

                            if ($mktpage->sec_resources_item03 == 'sim') {
                            ?>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sec_resources_item03" aria-expanded="false" aria-controls="sec_resources_item03">
                                            <?= "{$mktpage->sec_resources_item03title}"; ?>
                                        </button>
                                    </h2>
                                    <div id="sec_resources_item03" class="accordion-collapse collapse show" data-bs-parent="#sec_resources_items">
                                        <div class="accordion-body">
                                            <strong><?= "{$mktpage->sec_resources_item03subtitle}"; ?></strong> <?= "{$mktpage->sec_resources_item03text}"; ?>
                                        </div>
                                    </div>
                                    <div class="sec_resources_cta01 row justify-content-center py-5">
                                        <a href="<?= str_contains("{$mktpage->sec_resources_item03cta01link}", '?') ? "{$mktpage->sec_resources_item03cta01link}" . '&' . $source  : "{$mktpage->sec_resources_item03cta01link}" . '?' . $source; ?>" class="sec_resources_cta01-btn btn text-center py-2"><?= "{$mktpage->sec_resources_item03cta01txt}"; ?></a>
                                    </div>
                                </div>
                            <?php
                            }

                            if ($mktpage->sec_resources_item04 == 'sim') {
                            ?>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sec_resources_item04" aria-expanded="false" aria-controls="sec_resources_item04">
                                            <?= "{$mktpage->sec_resources_item04title}"; ?>
                                        </button>
                                    </h2>
                                    <div id="sec_resources_item04" class="accordion-collapse collapse show" data-bs-parent="#sec_resources_items">
                                        <div class="accordion-body">
                                            <strong><?= "{$mktpage->sec_resources_item04subtitle}"; ?></strong> <?= "{$mktpage->sec_resources_item04text}"; ?>
                                        </div>
                                    </div>
                                    <div class="sec_resources_cta01 row justify-content-center py-5">
                                        <a href="<?= str_contains("{$mktpage->sec_resources_item04cta01link}", '?') ? "{$mktpage->sec_resources_item04cta01link}" . '&' . $source  : "{$mktpage->sec_resources_item04cta01link}" . '?' . $source; ?>" class="sec_resources_cta01-btn btn text-center py-2"><?= "{$mktpage->sec_resources_item04cta01txt}"; ?></a>
                                    </div>
                                </div>

                            <?php
                            }

                            if ($mktpage->sec_resources_item05 == 'sim') {
                            ?>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sec_resources_item05" aria-expanded="false" aria-controls="sec_resources_item05">
                                            <?= "{$mktpage->sec_resources_item05title}"; ?>
                                        </button>
                                    </h2>
                                    <div id="sec_resources_item05" class="accordion-collapse collapse show" data-bs-parent="#sec_resources_items">
                                        <div class="accordion-body">
                                            <strong><?= "{$mktpage->sec_resources_item05subtitle}"; ?></strong> <?= "{$mktpage->sec_resources_item05text}"; ?>
                                        </div>
                                    </div>
                                    <div class="sec_resources_cta01 row justify-content-center py-5">
                                        <a href="<?= str_contains("{$mktpage->sec_resources_item05cta01link}", '?') ? "{$mktpage->sec_resources_item05cta01link}" . '&' . $source  : "{$mktpage->sec_resources_item05cta01link}" . '?' . $source; ?>" class="sec_resources_cta01-btn btn text-center py-2"><?= "{$mktpage->sec_resources_item05cta01txt}"; ?></a>
                                    </div>
                                </div>

                            <?php
                            }

                            if ($mktpage->sec_resources_item06 == 'sim') {
                            ?>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sec_resources_item06" aria-expanded="false" aria-controls="sec_resources_item06">
                                            <?= "{$mktpage->sec_resources_item06title}"; ?>
                                        </button>
                                    </h2>
                                    <div id="sec_resources_item06" class="accordion-collapse collapse show" data-bs-parent="#sec_resources_items">
                                        <div class="accordion-body">
                                            <strong><?= "{$mktpage->sec_resources_item06subtitle}"; ?></strong> <?= "{$mktpage->sec_resources_item06text}"; ?>
                                        </div>
                                    </div>
                                </div>

                            <?php
                            }

                            if ($mktpage->sec_resources_item07 == 'sim') {
                            ?>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sec_resources_item07" aria-expanded="false" aria-controls="sec_resources_item07">
                                            <?= "{$mktpage->sec_resources_item07title}"; ?>
                                        </button>
                                    </h2>
                                    <div id="sec_resources_item07" class="accordion-collapse collapse show" data-bs-parent="#sec_resources_items">
                                        <div class="accordion-body">
                                            <strong><?= "{$mktpage->sec_resources_item07subtitle}"; ?></strong> <?= "{$mktpage->sec_resources_item07text}"; ?>
                                        </div>
                                    </div>
                                </div>

                            <?php
                            }

                            if ($mktpage->sec_resources_item08 == 'sim') {
                            ?>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sec_resources_item08" aria-expanded="false" aria-controls="sec_resources_item08">
                                            <?= "{$mktpage->sec_resources_item08title}"; ?>
                                        </button>
                                    </h2>
                                    <div id="sec_resources_item08" class="accordion-collapse collapse show" data-bs-parent="#sec_resources_items">
                                        <div class="accordion-body">
                                            <strong><?= "{$mktpage->sec_resources_item08subtitle}"; ?></strong> <?= "{$mktpage->sec_resources_item08text}"; ?>
                                        </div>
                                    </div>
                                </div>

                            <?php
                            }

                            if ($mktpage->sec_resources_item09 == 'sim') {
                            ?>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sec_resources_item09" aria-expanded="false" aria-controls="sec_resources_item09">
                                            <?= "{$mktpage->sec_resources_item09title}"; ?>
                                        </button>
                                    </h2>
                                    <div id="sec_resources_item09" class="accordion-collapse collapse show" data-bs-parent="#sec_resources_items">
                                        <div class="accordion-body">
                                            <strong><?= "{$mktpage->sec_resources_item09subtitle}"; ?></strong> <?= "{$mktpage->sec_resources_item09text}"; ?>
                                        </div>
                                    </div>
                                </div>

                            <?php
                            }

                            if ($mktpage->sec_resources_item10 == 'sim') {
                            ?>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sec_resources_item10" aria-expanded="false" aria-controls="sec_resources_item10">
                                            <?= "{$mktpage->sec_resources_item10title}"; ?>
                                        </button>
                                    </h2>
                                    <div id="sec_resources_item10" class="accordion-collapse collapse show" data-bs-parent="#sec_resources_items">
                                        <div class="accordion-body">
                                            <strong><?= "{$mktpage->sec_resources_item10subtitle}"; ?></strong> <?= "{$mktpage->sec_resources_item10text}"; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>

                        </div>
                        <!--
                        <div class="sec_resources_cta01 row justify-content-center py-3">
                            <a href="<?= str_contains("{$mktpage->sec_resources_cta01link}", '?') ? "{$mktpage->sec_resources_cta01link}" . '&' . $source  : "{$mktpage->sec_resources_cta01link}" . '?' . $source; ?>" class="sec_resources_cta01-btn btn text-center py-2"><?= "{$mktpage->sec_resources_cta01txt}"; ?></a>
                        </div>
                            -->
                        <div class="sec_resources_cta02 row justify-content-center py-3">
                            <a href="<?= str_contains("{$mktpage->sec_resources_cta02link}", '?') ? "{$mktpage->sec_resources_cta02link}" . '&' . $source  : "{$mktpage->sec_resources_cta02link}" . '?' . $source; ?>" class="sec_resources_cta02-btn btn btn-outline-success text-center py-2"><?= "{$mktpage->sec_resources_cta02txt}"; ?></a>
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


                        <?php if ($mktpage->sec_testimonials_img01) { ?>
                            <div class="sec_testimonials_media01 row justify-content-center py-2">
                                <div class="sec_testimonials_media01-img">
                                    <img class="img-fluid" src="<?= BASE['url'] . '/' . 'public/img/mkt/' . $mktpage->sec_testimonials_img01 ?>" alt="<?= "{$mktpage->sec_testimonials_title}"; ?>">
                                </div>
                            </div>

                        <?php }
                        if ($mktpage->sec_testimonials_img02) { ?>
                            <div class="sec_testimonials_media01 row justify-content-center py-2">
                                <div class="sec_testimonials_media01-img">
                                    <img class="img-fluid" src="<?= BASE['url'] . '/' . 'public/img/mkt/' . $mktpage->sec_testimonials_img02 ?>" alt="<?= "{$mktpage->sec_testimonials_title}"; ?>">
                                </div>
                            </div>

                        <?php }
                        if ($mktpage->sec_testimonials_img03) { ?>
                            <div class="sec_testimonials_media01 row justify-content-center py-2">
                                <div class="sec_testimonials_media01-img">
                                    <img class="img-fluid" src="<?= BASE['url'] . '/' . 'public/img/mkt/' . $mktpage->sec_testimonials_img03 ?>" alt="<?= "{$mktpage->sec_testimonials_title}"; ?>">
                                </div>
                            </div>

                        <?php }
                        if ($mktpage->sec_testimonials_vid01) { ?>
                            <div class="sec_testimonials_media01 row justify-content-center py-2">
                                <div class="sec_testimonials_media01-img ratio ratio-16x9">
                                    <?php if (str_contains("{$mktpage->sec_testimonials_vid01}", 'mp4')) { ?>
                                        <video controls>
                                            <source src="<?= "{$mktpage->sec_testimonials_vid01}"; ?>" type="video/mp4">
                                        </video>
                                    <?php } else { ?>
                                        <iframe src="<?= "{$mktpage->sec_testimonials_vid01}"; ?>" title="YouTube video" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
                                    <?php } ?>
                                </div>
                            </div>

                        <?php }
                        if ($mktpage->sec_testimonials_vid02) { ?>
                            <div class="sec_testimonials_media01 row justify-content-center py-2">
                                <div class="sec_testimonials_media01-img ratio ratio-16x9">
                                    <?php if (str_contains("{$mktpage->sec_testimonials_vid02}", 'mp4')) { ?>
                                        <video controls>
                                            <source src="<?= "{$mktpage->sec_testimonials_vid02}"; ?>" type="video/mp4">
                                        </video>
                                    <?php } else { ?>
                                        <iframe src="<?= "{$mktpage->sec_testimonials_vid02}"; ?>" title="YouTube video" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
                                    <?php } ?>
                                </div>
                            </div>

                        <?php }
                        if ($mktpage->sec_testimonials_vid03) { ?>
                            <div class="sec_testimonials_media01 row justify-content-center py-2">
                                <div class="sec_testimonials_media01-img ratio ratio-16x9">
                                    <?php if (str_contains("{$mktpage->sec_testimonials_vid03}", 'mp4')) { ?>
                                        <video controls>
                                            <source src="<?= "{$mktpage->sec_testimonials_vid03}"; ?>" type="video/mp4">
                                        </video>
                                    <?php } else { ?>
                                        <iframe src="<?= "{$mktpage->sec_testimonials_vid03}"; ?>" title="YouTube video" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
                                    <?php } ?>
                                </div>
                            </div>
                        <?php } ?>

                        <div class="sec_testimonials_cta01 row justify-content-center py-3">
                            <a href="<?= str_contains("{$mktpage->sec_testimonials_cta01link}", '?') ? "{$mktpage->sec_testimonials_cta01link}" . '&' . $source  : "{$mktpage->sec_testimonials_cta01link}" . '?' . $source; ?>" class="sec_testimonials_cta01-btn btn text-center py-2"><?= "{$mktpage->sec_testimonials_cta01txt}"; ?></a>
                        </div>
                        <div class="sec_testimonials_cta02 row justify-content-center py-3">
                            <a href="<?= str_contains("{$mktpage->sec_testimonials_cta02link}", '?') ? "{$mktpage->sec_testimonials_cta02link}" . '&' . $source  : "{$mktpage->sec_testimonials_cta02link}" . '?' . $source; ?>" class="sec_testimonials_cta02-btn btn btn-outline-success text-center py-2"><?= "{$mktpage->sec_testimonials_cta02txt}"; ?></a>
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
                            <div class="sec_guarantees_media01-img">
                                <img class="img-fluid" src="<?= BASE['url'] . '/' . 'public/img/mkt/' . $mktpage->sec_guarantees_img01  ?>" alt="<?= "{$mktpage->sec_guarantees_title}"; ?>">
                            </div>
                        </div>
                        <div class="sec_guarantees_cta01 row justify-content-center py-3">
                            <a href="<?= str_contains("{$mktpage->sec_guarantees_cta01link}", '?') ? "{$mktpage->sec_guarantees_cta01link}" . '&' . $source  : "{$mktpage->sec_guarantees_cta01link}" . '?' . $source; ?>" class="sec_guarantees_cta01-btn btn text-center py-2"><?= "{$mktpage->sec_guarantees_cta01txt}"; ?></a>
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
                                    <input type="hidden" id="input-form-id" name="input-form-id" value="salespage03-leadmagnet  de <?= "{$mktpage->path}"; ?>">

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