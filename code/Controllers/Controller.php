<?php

/**
 * ***************************************************************************
 * noolapi - API nool
 * Copyright 2021-2021 - https://synap.com.br
 * ***************************************************************************
 */

namespace Code\Controllers;

use League\Plates\Engine;
use CoffeeCode\Router\Router;
use CoffeeCode\Optimizer\Optimizer;
use Code\Models\Usuario;
use Code\Models\Tela;
use Code\Models\Acesso;
use Code\Models\Log;

/**
 * ***************************************************************************
 * Controlador Classe Abstrata para ser extendida pelos controlores
 * ***************************************************************************
 */
abstract class Controller {

    /** @var Engine */
    protected $view;

    /** @var Router */
    protected $router;

    /** @var Optimizer */
    protected $seo;

    /** @var array */
    protected $records;

    /**
     * Controller constructor.
     * @param Router $router
     */
    public function __construct($router) {
        $this->router = $router;

        $this->view = Engine::create(dirname(__DIR__, 1) . "/Views", "php");
        $this->view->addData(["router" => $this->router]);

        $this->seo = new Optimizer();
        $this->seo->openGraph(base("name"), base("locale"), "article")
                ->publisher(SOCIAL["facebook_page"], SOCIAL["facebook_author"])
                ->twitterCard(SOCIAL["twitter_creator"], SOCIAL["twitter_site"], base("url"))
                ->facebook(SOCIAL["facebook_appId"]);
    }

    /**
     * *************************************************************************
     * Monta resposta para chamada Ajax
     * @param string $param
     * @param array $values
     * @return string
     * *************************************************************************
     */
    public function ajaxResponse(string $param, array $values): string {
        return json_encode([$param => $values]);
    }

    /**
     * *************************************************************************
     * Verifica se usuário tem acesso a tela do controler atual
     * @param string $nomeTela
     * @return void
     * *************************************************************************
     */
    public function verificaAcesso($nomeTela): void {
        if (empty($_SESSION["user"])) {
            $this->router->redirect("controle.login");
        } else if ($_SESSION["user"] <> "super") {
            $usuario = (new Usuario())->findById($_SESSION["user"]);
            If ($usuario->nivel <> 'Admin' && !$this->verificaTela($usuario, $nomeTela)) {
                $this->router->redirect("controle.inicio");
            }
        }
    }

    /**
     * *************************************************************************
     * Verifica se tela do controler atual esta na lista de telas permitidas para o usuário logado
     * @param Usuario $usuario
     * @param string $nomeTela
     * @return bool
     * *************************************************************************
     */
    public function verificaTela(Usuario $usuario, string $nomeTela): bool {
        $acessos = (new Acesso())->find("usuario_id = :usuario", "usuario={$usuario->id}")->fetch(true);
        if (!empty($acessos)) {
            foreach ($acessos as $acesso) {
                $tela = (new Tela())->find("id = :tela", "tela={$acesso->tela_id}")->fetch();
                if ($tela->link == $nomeTela) {
                    return true;
                }
            }
        }
        return false;
    }

    /**
     * *************************************************************************
     * Preenche campos do Log com ação e usário recebido
     * @param string $acao
     * @param string $descricao
     * @return Log
     * *************************************************************************
     */
    public function fillLog(string $acao, string $descricao): Log {
        $log = new Log();
        $log->tipo = $acao;
        $log->usuario = $_SESSION["user"];
        $log->descricao = $descricao;
        return $log;
    }

    /**
     * *************************************************************************
     * Formata valores
     * @param string $get_valor
     * @return string
     * *************************************************************************
     */
    public static function formatavalor($get_valor) {
        $source = array('.', ',');
        $replace = array('', '.');
        $valor = str_replace($source, $replace, $get_valor); //remove os pontos e substitui a virgula pelo ponto
        return $valor; //retorna o valor formatado para gravar no banco
    }
}