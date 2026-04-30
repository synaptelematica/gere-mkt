<?php
/* desativado pra evitar multiplos coors allow error pelo fato de estar configurado no .htaccess tambem
header('Access-Control-Allow-Origin: *');
*/
header('Access-Control-Allow-Methods: GET, POST, PATCH, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Origin, Content-Type, X-Auth-Token');

/**
 * ***************************************************************************
 * noolapi - API nool
 * Copyright 2021-2021 - https://synap.com.br
 * ********************************************************
 */
/**
 * ***************************************************************************
 * Arquivo index que faz o roteamento de acordo com a url
 * ***************************************************************************
 */
ob_start();

session_start();

use CoffeeCode\Router\Router;

require __DIR__ . "/vendor/autoload.php";

$router = new Router(BASE["url"]);
$router->namespace("Code\Controllers");

/**
 * ***************************************************************************
 * Definição das rotas do controle principal e API
 * ínicio, login, entrar, sair, monolog, log, API
 * ***************************************************************************
 */
$router->group(null);
if (BASE["domainkey"] <> '') {
    $router->get("/", "ReviewController:reviewdomain", "review.reviewdomain");
    $router->get("/{arg1}", "ReviewController:reviewdomainpage", "review.reviewdomainpage");
    $router->get("/contact", "ControleController:contact", "controle.contact");
} else {
    $router->get("/", "ControleController:inicio", "controle.inicio");
}
$router->get("/contact", "ControleController:contact", "controle.contact");
$router->get("/send-contact", "ControleController:sendcontact", "controle.sendcontact");
$router->post("/send-contact", "ControleController:sendcontact", "controle.sendcontact");
$router->get("/about-us", "ControleController:aboutus", "controle.aboutus");
$router->get("/cookies-policies", "ControleController:cookiespolicies", "controle.cookiespolicies");
$router->get("/privacy-policies", "ControleController:privacypolicies", "controle.privacypolicies");
$router->get("/service-terms", "ControleController:serviceterms", "controle.serviceterms");
//$router->get("/contact-ask-update", "ControleController:contactaskupdate", "controle.contactaskupdate");
//$router->get("/contact-ask-include", "ControleController:contactaskinclude", "controle.contactaskinclude");
//$router->post("/send-contact-ask-update", "ControleController:sendcontactaskupdate", "controle.sendcontactaskupdate");
//$router->post("/send-contact-ask-include", "ControleController:sendcontactaskinclude", "controle.sendcontactaskinclude");

$router->get("/login", "ControleController:login", "controle.login");
$router->get("/sair", "ControleController:sair", "controle.sair");
$router->post("/entrar", "ControleController:entrar", "controle.entrar");
$router->get("/monolog", "ControleController:monolog", "controle.monolog");
$router->post("/graphql", "ApiController:graphql", "api.graphql");
$router->get("/graphql", "ApiController:graphql", "api.graphql");
$router->patch("/graphql", "ApiController:graphql", "api.graphql");
$router->put("/graphql", "ApiController:graphql", "api.graphql");
$router->delete("/graphql", "ApiController:graphql", "api.graphql");
// $router->options("/graphql", "ApiController:graphql", "api.graphql");
//if (BASE['url'] == "https://localhost/noolapi") {
//    $router->options("/graphql", "ApiController:graphql", "api.graphql");
//}

/**
 * ***************************************************************************
 * Definição das rotas do controle de Landings
 * Listar
 * ***************************************************************************
 */
$router->group(null);
$router->group("landing");
$router->get("/", "LandingController:landing", "landing.landing");
$router->get("/{alias}", "LandingController:landing", "landing.landing");

/**
 * ***************************************************************************
 * Definição das rotas do controle de Blogs
 * Listar
 * ***************************************************************************
 */
$router->group(null);
$router->group("blog");
$router->get("/", "BlogController:blog", "blog.blog");
$router->get("/{alias}", "BlogController:blog", "blog.blog");

/**
 * ***************************************************************************
 * Definição das rotas do controle de Produtos
 * Listar
 * ***************************************************************************
 */
$router->group(null);
$router->group("product");
$router->get("/", "ProductController:products", "product.products");
$router->get("/{alias}", "ProductController:product", "product.product");

/**
 * ***************************************************************************
 * Definição das rotas do controle de Salespages
 * Listar
 * ***************************************************************************
 */
$router->group(null);
$router->group("salespage");
$router->get("/", "SalespageController:salespage", "salespage.salespage");
$router->get("/{alias}", "SalespageController:salespage", "salespage.salespage");


/**
 * ***************************************************************************
 * Definição das rotas do controle de Reviews
 * Listar
 * ***************************************************************************
 */
$router->group(null);
$router->group("review");
$router->get("/", "ReviewController:menureview", "review.menureview");
$router->get("/{arg1}", "ReviewController:pagereview", "review.pagereview");
$router->get("/{arg1}\/", "ReviewController:menublogreview", "review.menublogreview");
$router->get("/{arg1}/{arg2}", "ReviewController:pageblogreview", "review.pageblogreview");


/**
 * ***************************************************************************
 * Definição das rotas do controle do encurtador
 * ***************************************************************************
 */
$router->group(null);
$router->group("sh");
$router->get("/", "ShController:sh", "sh.sh");
$router->get("/{alias}", "ShController:sh", "sh.sh");


/**
 * ***************************************************************************
 * Definição da rota de Erro
 * Exibir erro quando não encontra pagina
 * ***************************************************************************
 */
$router->group(null);
$router->group("ops");
$router->get("/{errcode}", "ControleController:erro", "controle.erro");

/**
 * ***************************************************************************
 * Processamento do Router
 * ***************************************************************************
 */
/*
echo 'teste3<br>';
echo '<pre>';
var_dump($router);
echo '<pre>';
*/
$router->dispatch();

/**
 * ***************************************************************************
 * Processamento de erros
 * Quando o Router não encontrar a rota, trata o erro chamando a rota ops para 
 * exibir
 * ***************************************************************************
 */
if ($router->error()) {
    $router->redirect("controle.erro", ["errcode" => $router->error()]);
        var_dump($router->error());
}

ob_end_flush();
