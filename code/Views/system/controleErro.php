<?php $v->layout("theme/_tema"); ?>

<div class="dashboard">
    <h1>Ooops, erro <?= $error; ?></h1>
    <p>Desculpe por isso, caso o problema persista, por favor entre em contato conosco.</p>
    <p><a class="btn btn-blue" href="<?= $router->route("controle.login"); ?>" title="<?= base("name"); ?>">VOLTAR!</a></p>
</div>
