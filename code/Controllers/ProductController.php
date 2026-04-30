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
class ProductController extends Controller
{

    /**
     * ProductController constructor.
     * @param Router $router
     */
    public function __construct($router)
    {
        parent::__construct($router);
    }

    /**
     * *************************************************************************
     * Product List
     * *************************************************************************
     */
    public function products($data): void
    {
        $mktlinks = (new MktLink())->find("enabled like :key", "key=%sim%")->order("orderer DESC")->limit(100)->fetch(true);

        $head = $this->seo->optimize(
            'rvio' . ' || Produtos Selecionados',
            'Lista',
            BASE['url'] . "/product",
            routeImage(BASE['favicon'])
        )->render();

        echo $this->view->render("product/products", [
            "head" => $head,
            "mktlinks" => $mktlinks,
            "list" => true
        ]);
    }

    /**
     * *************************************************************************
     * Product Page
     * *************************************************************************
     */
    public function product($data): void
    {
        $mktlink = (new MktLink())->find("alias like :alias", "alias=" . $data['alias'])->fetch(true);

        $head = $this->seo->optimize(
            'rvio' . ' || ' . $mktlink["0"]->title,
            '' . $mktlink["0"]->description,
            BASE['url'] . "/product/". $mktlink["0"]->alias,
            routeImage('public/img/blog/'. $mktlink["0"]->shareimg)
        )->render();

        echo $this->view->render("product/product", [
            "head" => $head,
            "mktlink" => $mktlink,
            "list" => true
        ]);
    }



  /**
     * *************************************************************************
     * Guide: Produtos selecionados antigo para consulta dos sulfixos de rastreamento
     * *************************************************************************
     */
    public function product2(array $data): void
    {
        $get = filter_input_array(INPUT_GET, FILTER_SANITIZE_STRIPPED);
/*
        if (!isset($data['alias'])) {
            $data['alias'] = 'product';
        }

        $data['alias'] = str_replace("-bydirect", "", $data['alias']);
        $data['alias'] = str_replace("-byaside", "", $data['alias']);
        $data['alias'] = str_replace("-byproduct", "", $data['alias']);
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

        
        if (($data['alias'] == 'como-ganhar-dinheiro-na-internet') or ($data['alias'] == 'como-ganhar-dinheiro-na-internet.php')) {
            $head = $this->seo->optimize(
                '3 formas de Como Ganhar Dinheiro na Internet' . ' || product nool',
                '3 Idéias Explicadas Passo a Passo de Como Ganhar Dinheiro na Internet',
                BASE['url'] . "/product/como-ganhar-dinheiro-na-internet",
                routeImage("como-ganhar-dinheiro-na-internet")
            )->render();
        } else if (($data['alias'] == 'como-criar-gmail') or ($data['alias'] == 'como-criar-gmail.php')) {
            $head = $this->seo->optimize(
                'Criando uma conta no Gmail Passo a Passo' . ' || product nool',
                'Como criar uma conta no Gmail detalhadamente',
                BASE['url'] . "/product/como-criar-gmail",
                routeImage("como-criar-gmail")
            )->render();
        } else if (($data['alias'] == 'como-criar-conta-paypal') or ($data['alias'] == 'como-criar-conta-paypal.php')) {
            $head = $this->seo->optimize(
                'Criando uma conta no PayPal Passo a Passo' . ' || product nool',
                'Como criar uma conta no PayPal detalhadamente',
                BASE['url'] . "/product/como-criar-conta-paypal",
                routeImage("como-criar-conta-paypal")
            )->render();
        } else if (($data['alias'] == 'ysense-como-entrar-e-se-cadastrar') or ($data['alias'] == 'ysense-como-entrar-e-se-cadastrar.php')) {
            $head = $this->seo->optimize(
                '3 formas de como ganhar dinheiro no ySense.' . ' || product nool',
                'Passo a passo como entrar no ySense e se cadastrar para responder pesquisas e realizar tarefas',
                BASE['url'] . "/product/ysense-como-entrar-e-se-cadastrar",
                routeImage("ysense-como-entrar-e-se-cadastrar")
            )->render();
        } else if (($data['alias'] == 'rewardingways-como-entrar-e-se-cadastrar') or ($data['alias'] == 'rewardingways-como-entrar-e-se-cadastrar.php')) {
            $head = $this->seo->optimize(
                'RewardingWays: Como ganhar dinheiro na internet respondendo pesquisas remuneradas' . ' || product nool',
                'Passo a passo como entrar no RewardingWays e se cadastrar para responder pesquisas e realizar tarefas',
                BASE['url'] . "/product/rewardingways-como-entrar-e-se-cadastrar",
                routeImage("rewardingways-como-entrar-e-se-cadastrar")
            )->render();
        } else if (($data['alias'] == 'myiyo-como-entrar-e-se-cadastrar') or ($data['alias'] == 'myiyo-como-entrar-e-se-cadastrar.php')) {
            $head = $this->seo->optimize(
                'myiyo: Como ganhar dinheiro na internet respondendo pesquisas remuneradas' . ' || product nool',
                'Passo a passo como entrar no myiyo e se cadastrar para responder pesquisas e realizar tarefas',
                BASE['url'] . "/product/myiyo-como-entrar-e-se-cadastrar",
                routeImage("myiyo-como-entrar-e-se-cadastrar")
            )->render();
        } else if (($data['alias'] == 'como-abrir-conta-nubank') or ($data['alias'] == 'como-abrir-conta-nubank.php')) {
            $head = $this->seo->optimize(
                'Criando conta no Nubank Passo a Passo' . ' || product nool',
                'Como criar uma conta no Nubank detalhadamente',
                BASE['url'] . "/product/como-abrir-conta-nubank",
                routeImage("como-abrir-conta-nubank")
            )->render();
        } else if (($data['alias'] == 'z-link-01') or ($data['alias'] == 'z-link-01')) {
            $head = $this->seo->optimize(
                'Ofertas Especiais' . ' || product nool',
                'Ofertas Especiais',
                BASE['url'] . "/product/z-link-01",
                routeImage("z-link-01")
            )->render();
        } else if (($data['alias'] == 'pc-gamer-o-guia-definitivo') or ($data['alias'] == 'pc-gamer-o-guia-definitivo.php')) {
            $head = $this->seo->optimize(
                'PC Gamer Guia Definitivo' . ' || product nool',
                'PC Gamer Guia Definitivo',
                BASE['url'] . "/product/pc-gamer-o-guia-definitivo",
                routeImage("pc-gamer-o-guia-definitivo")
            )->render();

        if (($data['alias'] == 'produtos-selecionados') or ($data['alias'] == 'produtos-selecionados.php')) {
            $mktlinks = (new MktLink())->find("enabled like :key", "key=%sim%")->order("orderer DESC")->limit(100)->fetch(true);

            $head = $this->seo->optimize(
                'Produtos-Selecionados' . ' || product gere mkt',
                'Produtos Selecionados',
                BASE['url'] . "/product/produtos-selecionados",
                routeImage('public/img/rvio-logo-v2-255x255.png')
            )->render();
        } else if (($data['alias'] == 'salespage01') or ($data['alias'] == 'salespage01.php')) {
            $mktpages = (new Mktpage())->find("title like :key", "key=%Curso%")->order("id")->limit(1)->fetch(true);
            $head = $this->seo->optimize(
                'salespage01' . ' || geremkt',
                'salespage01',
                BASE['url'] . "/product/salespage01",
                routeImage('public/img/rvio-logo-v2-255x255.png')
            )->render();
        } else {
            $head = $this->seo->optimize(
                'Lista de Artigos || product nool',
                "Guia de produtos e serviços",
                BASE['url'] . "/product",
                routeImage('public/img/rvio-logo-v2-255x255.png')
            )->render();
        }

        if (!isset($mktlinks)) {
            $mktlinks = '';
        }

        if (!isset($mktpages)) {
            $mktpages = '';
        }

        echo $this->view->render("product/" . $data['alias'], [
            "head" => $head,
            "mktlinks" => $mktlinks,
            "mktpages" => $mktpages,
            "list" => true
        ]);
        */
    }

}
