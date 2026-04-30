<?php
$v->layout("theme/_theme_reviewslist", ["title" => "Page"]);
?>
<div class="content-container row justify-content-center">
    <div class="reviewslist-left-side">
    </div>
    <div class="reviewslist-content">
        <div class="reviewslist-title">
            <h1>
                Reviews
            </h1>
        </div>
        <div class="reviewslist-index">
            <ul class="reviewslist-index-list">
                <?php if (BASE["domainkey"] == '') { ?>
                <li>
                    <a href="<?= BASE['url'] . '/' . 'product' ?>"><i class="fa fa-hand-o-right" aria-hidden="true"></i>Produtos</a>
                </li>
                <!--
                <li>
                    <a href="<?= BASE['url'] . '/' . 'blog/produtos-selecionados' ?>"><i class="fa fa-hand-o-right" aria-hidden="true"></i>Produtos Selecionados</a>
                </li>
-->
                <?php } ?>
                <?php
                if (!empty($mktreviews)) :
                    $counterMktreviews = 0;
                    foreach ($mktreviews as $mktreview) :
                        $counterMktreviews = $counterMktreviews + 1;
                ?>
                        <li>
                            <a href="<?= BASE['url'] . '/' . $mktreview->path ?>"><i class="fa fa-hand-o-right" aria-hidden="true"></i><?= "{$mktreview->name}"; ?></a>
                        </li>
                    <?php
                    endforeach;
                endif;

                if (!empty($mktpages)) :
                    $counterMktpages = 0;
                    foreach ($mktpages as $mktpage) :
                        $counterMktpages = $counterMktpages + 1;
                    ?>
                        <li>
                            <a href="<?= BASE['url'] . '/' . $mktpage->path ?>"><i class="fa fa-hand-o-right" aria-hidden="true"></i><?= "{$mktpage->name}"; ?></a>
                        </li>
                <?php
                    endforeach;
                endif;
                ?>
            </ul>
        </div>
    </div>
    <div class="reviewslist-aside">
        <?php //$v->insert("theme/aside-blog", []);
        ?>
    </div>
</div>