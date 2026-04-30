<?php $v->layout("theme/_tema", ["title" => "Page"]);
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
          <a href="<?= BASE['url'] . '/' . 'blog/produtos-selecionados-byblog' ?>"><i class="fa fa-hand-o-right" aria-hidden="true"></i>Produtos Selecionados</a>
        </li>
      </ul>
    </div>

  </div>
  <div class="blog-aside">
  </div>
</div>