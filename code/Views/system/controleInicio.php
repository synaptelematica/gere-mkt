<?php
$v->layout("theme/_tema", ["title" => "Page"]);
?>
<div class="blog">
    <div class="blog-left-side">
    </div>
    <div class="blog-content">
        <div class="blog-title">
            <h1>
                Lista de Artigos
            </h1>
        </div>


        <div class="blog-index">
            <ul class="blog-index-list">
                <li>
                    <a href="<?= BASE['url'] . '/' . 'product' ?>"><i class="fa fa-hand-o-right" aria-hidden="true"></i>Produtos</a>
                </li>
                <li>
                    <a href="<?= BASE['url'] . '/' . 'blog/produtos-selecionados-byblog' ?>"><i class="fa fa-hand-o-right" aria-hidden="true"></i>Produtos Selecionados</a>
                </li>
                <?php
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
                ?>
            </ul>
        </div>

        <!-- Usado para testes de upload em conjunto com a API
        <div class="blog-title">
            <form id="form">
                <input type="text" name="firstname" value="">
                <input type="text" name="finalname" value="">
                <input type="file" name="file">
                <button type="submit" name="button">Cadastrar</button>
            </form>
        </div>
-->
    </div>
    <!--
    <div class="blog-aside">
        <?php $v->insert("theme/aside-blog", []);
        ?>
    </div>
            -->
</div>