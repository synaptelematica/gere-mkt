<?php

/**
 * ***************************************************************************
 * Gere - Gerenciamento Integrado online
 * Copyright 2020-2020 - https://synap.com.br
 * ***************************************************************************
 */

namespace Code\Controllers;

use PDO;
use PDOException;
use Code\Pagination;
use Code\Models\Mktlink;
use Code\Models\Mktpage;
use Dompdf\Dompdf;


/**
 * ***************************************************************************
 * Controlle do Landing
 * ***************************************************************************
 */
class BlogController extends Controller
{

    /**
     * blogController constructor.
     * @param Router $router
     */
    public function __construct($router)
    {
        parent::__construct($router);
    }

    /**
     * *************************************************************************
     * Guide: Blog Pages
     * *************************************************************************
     */
    public function blog(array $data): void
    {
        $get = filter_input_array(INPUT_GET, FILTER_SANITIZE_STRIPPED);

        if (!isset($data['alias'])) {
            $data['alias'] = 'blog';
        }

        $data['alias'] = str_replace("-bydirect", "", $data['alias']);
        $data['alias'] = str_replace("-byaside", "", $data['alias']);
        $data['alias'] = str_replace("-byblog", "", $data['alias']);
        $data['alias'] = str_replace("-byguidepagecontent02", "", $data['alias']);
        $data['alias'] = str_replace("-byguidepageaside", "", $data['alias']);
        $data['alias'] = str_replace("-byguidelistroot", "", $data['alias']);
        $data['alias'] = str_replace("-byguidelistaside", "", $data['alias']);
        $data['alias'] = str_replace("-byguidelist", "", $data['alias']);
        $data['alias'] = str_replace("-byguidehome", "", $data['alias']);
        $data['alias'] = str_replace("-byguide", "", $data['alias']);
        $data['alias'] = str_replace("-bycgdni", "", $data['alias']);
        $data['alias'] = str_replace("-byfacegrp01", "", $data['alias']);
        $data['alias'] = str_replace("-byfacegrp02", "", $data['alias']);
        $data['alias'] = str_replace("-byfacegrp03", "", $data['alias']);
        $data['alias'] = str_replace("-byfacegrp04", "", $data['alias']);
        $data['alias'] = str_replace("-byfacegrp05", "", $data['alias']);

/*
        if (($data['alias'] == 'como-ganhar-dinheiro-na-internet') or ($data['alias'] == 'como-ganhar-dinheiro-na-internet.php')) {
            $head = $this->seo->optimize(
                '3 formas de Como Ganhar Dinheiro na Internet' . ' || blog nool',
                '3 Idéias Explicadas Passo a Passo de Como Ganhar Dinheiro na Internet',
                BASE['url'] . "/blog/como-ganhar-dinheiro-na-internet",
                routeImage("como-ganhar-dinheiro-na-internet")
            )->render();
        } else if (($data['alias'] == 'como-criar-gmail') or ($data['alias'] == 'como-criar-gmail.php')) {
            $head = $this->seo->optimize(
                'Criando uma conta no Gmail Passo a Passo' . ' || blog nool',
                'Como criar uma conta no Gmail detalhadamente',
                BASE['url'] . "/blog/como-criar-gmail",
                routeImage("como-criar-gmail")
            )->render();
        } else if (($data['alias'] == 'como-criar-conta-paypal') or ($data['alias'] == 'como-criar-conta-paypal.php')) {
            $head = $this->seo->optimize(
                'Criando uma conta no PayPal Passo a Passo' . ' || blog nool',
                'Como criar uma conta no PayPal detalhadamente',
                BASE['url'] . "/blog/como-criar-conta-paypal",
                routeImage("como-criar-conta-paypal")
            )->render();
        } else if (($data['alias'] == 'ysense-como-entrar-e-se-cadastrar') or ($data['alias'] == 'ysense-como-entrar-e-se-cadastrar.php')) {
            $head = $this->seo->optimize(
                '3 formas de como ganhar dinheiro no ySense.' . ' || blog nool',
                'Passo a passo como entrar no ySense e se cadastrar para responder pesquisas e realizar tarefas',
                BASE['url'] . "/blog/ysense-como-entrar-e-se-cadastrar",
                routeImage("ysense-como-entrar-e-se-cadastrar")
            )->render();
        } else if (($data['alias'] == 'rewardingways-como-entrar-e-se-cadastrar') or ($data['alias'] == 'rewardingways-como-entrar-e-se-cadastrar.php')) {
            $head = $this->seo->optimize(
                'RewardingWays: Como ganhar dinheiro na internet respondendo pesquisas remuneradas' . ' || blog nool',
                'Passo a passo como entrar no RewardingWays e se cadastrar para responder pesquisas e realizar tarefas',
                BASE['url'] . "/blog/rewardingways-como-entrar-e-se-cadastrar",
                routeImage("rewardingways-como-entrar-e-se-cadastrar")
            )->render();
        } else if (($data['alias'] == 'myiyo-como-entrar-e-se-cadastrar') or ($data['alias'] == 'myiyo-como-entrar-e-se-cadastrar.php')) {
            $head = $this->seo->optimize(
                'myiyo: Como ganhar dinheiro na internet respondendo pesquisas remuneradas' . ' || blog nool',
                'Passo a passo como entrar no myiyo e se cadastrar para responder pesquisas e realizar tarefas',
                BASE['url'] . "/blog/myiyo-como-entrar-e-se-cadastrar",
                routeImage("myiyo-como-entrar-e-se-cadastrar")
            )->render();
        } else if (($data['alias'] == 'como-abrir-conta-nubank') or ($data['alias'] == 'como-abrir-conta-nubank.php')) {
            $head = $this->seo->optimize(
                'Criando conta no Nubank Passo a Passo' . ' || blog nool',
                'Como criar uma conta no Nubank detalhadamente',
                BASE['url'] . "/blog/como-abrir-conta-nubank",
                routeImage("como-abrir-conta-nubank")
            )->render();
        } else if (($data['alias'] == 'z-link-01') or ($data['alias'] == 'z-link-01')) {
            $head = $this->seo->optimize(
                'Ofertas Especiais' . ' || blog nool',
                'Ofertas Especiais',
                BASE['url'] . "/blog/z-link-01",
                routeImage("z-link-01")
            )->render();
        } else if (($data['alias'] == 'pc-gamer-o-guia-definitivo') or ($data['alias'] == 'pc-gamer-o-guia-definitivo.php')) {
            $head = $this->seo->optimize(
                'PC Gamer Guia Definitivo' . ' || blog nool',
                'PC Gamer Guia Definitivo',
                BASE['url'] . "/blog/pc-gamer-o-guia-definitivo",
                routeImage("pc-gamer-o-guia-definitivo")
            )->render();
*/
         if (($data['alias'] == 'produtos-selecionados') or ($data['alias'] == 'produtos-selecionados.php')) {
            $mktlinks = (new MktLink())->find("enabled like :key","key=%sim%")->order("orderer DESC")->limit(100)->fetch(true);

            $head = $this->seo->optimize(
                'Produtos-Selecionados' . ' || blog gere mkt',
                'Produtos Selecionados',
                BASE['url'] . "/blog/produtos-selecionados",
            routeImage(BASE['favicon'])
            )->render();
            /*
        } else if (($data['alias'] == 'salespage01') or ($data['alias'] == 'salespage01.php')) {
            $mktpages = (new Mktpage())->find("title like :key","key=%Curso%")->order("id")->limit(1)->fetch(true);
            $head = $this->seo->optimize(
                'salespage01' . ' || geremkt',
                'salespage01',
                BASE['url'] . "/blog/salespage01",
            routeImage('public/img/rvio-logo-v2-255x255.png')
            )->render();*/
        } else { 
            $head = $this->seo->optimize(
                'Lista de Artigos || blog nool',
                "Guia de produtos e serviços",
                BASE['url'] . "/blog",
            routeImage(BASE['favicon'])
            )->render();
        }

        if (!isset($mktlinks)) {
            $mktlinks = '';
        }

        if (!isset($mktpages)) {
            $mktpages = '';
        }

        echo $this->view->render("blog/" . $data['alias'], [
            "head" => $head,
            "mktlinks" => $mktlinks,
            "mktpages" => $mktpages,
            "list" => true
        ]);
    }

    /**
     * *************************************************************************
     * Monta SearchString com array de dados recebido de apenas um campo
     * @param array $get
     * @param string $string
     * @return string
     * *************************************************************************
     */
    public function buildSearchStringUnified(array $get, string $string): string
    {
        $array = array(
            "searchPerson" => $string . (isset($get["searchPerson"]) ? $get["searchPerson"] : "") . $string
        );
        return http_build_query($array);
    }


    /**
     * *************************************************************************
     * Trade: Calculos
     * *************************************************************************
     */
    public function tarade(array $data): void
    {



        $get = filter_input_array(INPUT_GET, FILTER_SANITIZE_STRIPPED);


        $head = $this->seo->optimize(
            'L || blog nool',
            "Guia de produtos e serviços",
            BASE['url'] . "/blog",
            routeImage(BASE['favicon'])
        )->render();


        echo $this->view->render("blog/trade", [
            "head" => $head,
            "list" => true
        ]);
    }
}
