<?php

/**
 * ***************************************************************************
 * Gere - Gerenciamento Integrado online
 * Copyright 2020-2024 - https://synap.com.br
 * ***************************************************************************
 */
/**
 * ***************************************************************************
 * Configuração de Constantes e variáveis de ambiente
 * ***************************************************************************
 */
/**
 * ***************************************************************************
 * Configuração da Constante BASE e de conexão DB  de acordo com a 
 * hospedagem => Local ou Synap ou Indexando;
 * ***************************************************************************
 */
date_default_timezone_set('America/Sao_Paulo');
setlocale(LC_CTYPE, 'pt_BR');
$servidor = filter_input(INPUT_SERVER, 'SERVER_NAME', FILTER_SANITIZE_STRING);
$raiz = filter_input(INPUT_SERVER, 'DOCUMENT_ROOT', FILTER_SANITIZE_STRING);
$desenvolvimento = array('localhost', '127.0.0.1', '192.168.0.254');

/**
 * ***************************************************************************
 * Dominio localhost: para desenvolvimento local
 * ***************************************************************************
 */
if (in_array($servidor, $desenvolvimento)) {
    define(
        "BASE",
        [
            "url" => "https://localhost/sites/gere-mkt",
            "dir" => "/sites/gere-mkt/",
            "imgdir" => "fotos/",
            "caminho" => $raiz . "/sites/gere-mkt/",
            "name" => "Gere Mkt",
            "descricao" => "Gere MKT - Gerenciamento de Marketing Digital",
            "descricaoHead" => "Gerenciamento de Marketing Digital",
            //            "domain" => "geremkt.synap.com.br",
            "domain" => "geremkt.synap.com.br",
            "domainkey" => "",
            "locale" => "pt-BR",
            "gtm" => "",
            "recaptchakey" => "",
            "recaptchasecret" => ""
        ]
    );

    require __DIR__ . "/Minify.php";

    define("DATA_LAYER_CONFIG", [
        "driver" => "mysql",
        "host" => "localhost",
        "port" => "3306",
        "dbname" => "gere-modelo",
        "username" => "root",
        "passwd" => "",
        "options" => [
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8",
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
            PDO::ATTR_CASE => PDO::CASE_NATURAL
        ]
    ]);
    define(
        "SOCIAL",
        [
            "facebook_page" => "rvio",
            "facebook_author" => "rvio",
            "facebook_appId" => "0000000000",
            "twitter_creator" => "@rvio",
            "twitter_site" => "@rvio"
        ]
    );
} else {
    if ($servidor == 'rvio.com.br') {
        /**
         * ***************************************************************************
         * Dominio rvio.com.br
         * ***************************************************************************
         */
        define(
            "BASE",
            [
                "url" => "https://" . $servidor,
                "dir" => "/",
                "imgdir" => "fotos/",
                "caminho" => $raiz,
                "name" => "rvio",
                "descricao" => "rvio",
                "descricaoHead" => "rvio",
                "domain" => "rvio.com.br",
                "domainkey" => "",
                //                "favicon" => "public/img/synap-icon-144x144.png",
                //                "favicon" => "public/img/nool-icon-144x144.png",
                "favicon" => "public/img/rvio-logo-v5-255x255.png",
                "locale" => "pt-BR",
                "recipientEmail" => "contato@rvio.com.br",
                "gtm" => "GTM-KJ7KTZFK",
                "recaptchakey" => "6LdbpdQqAAAAAJ0CiilPxldaTnNA4_V5j92D_aUj",
                "recaptchasecret" => "6LdbpdQqAAAAAAmc9GNT8CVJBOeaWWQEiG5etwiS"
            ]
        );
        define("DATA_LAYER_CONFIG", [
            "driver" => "mysql",
            "host" => "localhost",
            "port" => "3306",
            "dbname" => "mar70639_rvio-db",
            "username" => "mar70639_rvio",
            "passwd" => "Upperam1@#",
            "options" => [
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8",
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
                PDO::ATTR_CASE => PDO::CASE_NATURAL
            ]
        ]);
        define(
            "SOCIAL",
            [
                "facebook_page" => "rvio",
                "facebook_author" => "rvio",
                "facebook_appId" => "0000000000",
                "twitter_creator" => "@rvio",
                "twitter_site" => "@rvio"
            ]
        );
    } else if ($servidor == 'melhorescursos.rvio.com.br') {
        /**
         * ***************************************************************************
         * Dominio melhorescursos.rvio.com.br
         * ***************************************************************************
         */
        define(
            "BASE",
            [
                "url" => "https://" . $servidor,
                "dir" => "/",
                "imgdir" => "fotos/",
                "caminho" => $raiz,
                "name" => "rvio",
                "descricao" => "rvio Melhores Cursos",
                "descricaoHead" => "rvio Melhores Cursos",
                "domain" => "melhorescursos.rvio.com.br",
                "domainkey" => "melhorescursos",
                //                "favicon" => "public/img/synap-icon-144x144.png",
                //                "favicon" => "public/img/nool-icon-144x144.png",
                "favicon" => "public/img/rvio-logo-v5-255x255.png",
                "locale" => "pt-BR",
                "recipientEmail" => "melhorescursos@rvio.com.br",
                "gtm" => "GTM-K56X44CX",
                "recaptchakey" => "6LdbpdQqAAAAAJ0CiilPxldaTnNA4_V5j92D_aUj",
                "recaptchasecret" => "6LdbpdQqAAAAAAmc9GNT8CVJBOeaWWQEiG5etwiS"
            ]
        );
        define("DATA_LAYER_CONFIG", [
            "driver" => "mysql",
            "host" => "localhost",
            "port" => "3306",
            "dbname" => "mar70639_rvio-db",
            "username" => "mar70639_rvio",
            "passwd" => "Upperam1@#",
            "options" => [
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8",
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
                PDO::ATTR_CASE => PDO::CASE_NATURAL
            ]
        ]);
        define(
            "SOCIAL",
            [
                "facebook_page" => "rvio",
                "facebook_author" => "rvio",
                "facebook_appId" => "0000000000",
                "twitter_creator" => "@rvio",
                "twitter_site" => "@rvio"
            ]
        );
    } else if ($servidor == 'geremkt.synap.com.br') {
        /**
         * ***************************************************************************
         * Dominio geremkt.synap.com.br
         * ***************************************************************************
         */
        define(
            "BASE",
            [
                "url" => "https://" . $servidor,
                "dir" => "/",
                "imgdir" => "fotos/",
                "caminho" => $raiz,
                "name" => "gere mkt",
                "descricao" => "Gere MKT - Gerenciamento de Marketing Digital",
                "descricaoHead" => "Gerenciamento de Marketing Digital",
                "domain" => "geremkt.synap.com.br",
                "domainkey" => "",
                "favicon" => "public/img/synap-icon-144x144.png",
                //                "favicon" => "public/img/nool-icon-144x144.png",
                //                "favicon" => "public/img/rvio-logo-v5-255x255.png",
                "locale" => "pt-BR",
                "gtm" => "",
                "recaptchakey" => "6LdbpdQqAAAAAJ0CiilPxldaTnNA4_V5j92D_aUj",
                "recaptchasecret" => "6LdbpdQqAAAAAAmc9GNT8CVJBOeaWWQEiG5etwiS"
            ]
        );
        define("DATA_LAYER_CONFIG", [
            "driver" => "mysql",
            "host" => "localhost",
            "port" => "3306",
            "dbname" => "u542666347_geremkt",
            "username" => "u542666347_olecrgeremkt",
            "passwd" => "Upperam1@",
            "options" => [
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8",
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
                PDO::ATTR_CASE => PDO::CASE_NATURAL
            ]
        ]);
        define(
            "SOCIAL",
            [
                "facebook_page" => "rvio",
                "facebook_author" => "rvio",
                "facebook_appId" => "0000000000",
                "twitter_creator" => "@rvio",
                "twitter_site" => "@rvio"
            ]
        );
    } else if ($servidor == 'prime.rvio.com.br') {
        /**
         * ***************************************************************************
         * Dominio prime.rvio.com.br
         * ***************************************************************************
         */
        define(
            "BASE",
            [
                "url" => "https://" . $servidor,
                "dir" => "/",
                "imgdir" => "fotos/",
                "caminho" => $raiz,
                "name" => "gere mkt",
                "descricao" => "Gere MKT - Gerenciamento de Marketing Digital",
                "descricaoHead" => "Gerenciamento de Marketing Digital",
                "domain" => "prime.rvio.com.br",
                "domainkey" => "prime",
                //                "favicon" => "public/img/synap-icon-144x144.png",
                //                "favicon" => "public/img/nool-icon-144x144.png",
                "favicon" => "public/img/rvio-logo-v5-255x255.png",
                "locale" => "pt-BR",
                "gtm" => "",
                "recaptchakey" => "6LdbpdQqAAAAAJ0CiilPxldaTnNA4_V5j92D_aUj",
                "recaptchasecret" => "6LdbpdQqAAAAAAmc9GNT8CVJBOeaWWQEiG5etwiS"
            ]
        );
        define("DATA_LAYER_CONFIG", [
            "driver" => "mysql",
            "host" => "localhost",
            "port" => "3306",
            "dbname" => "rviocombr_db",
            "username" => "rviocombr_olecr",
            "passwd" => "Upperam1@#",
            "options" => [
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8",
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
                PDO::ATTR_CASE => PDO::CASE_NATURAL
            ]
        ]);
        define(
            "SOCIAL",
            [
                "facebook_page" => "rvio",
                "facebook_author" => "rvio",
                "facebook_appId" => "0000000000",
                "twitter_creator" => "@rvio",
                "twitter_site" => "@rvio"
            ]
        );
    } else {
        /**
         * ***************************************************************************
         * Dominio não configurado
         * ***************************************************************************
         */
        exit($servidor);
        define(
            "BASE",
            [
                "url" => "https://" . $servidor,
                "dir" => "/",
                "imgdir" => "fotos/",
                "caminho" => $raiz,
                "name" => "gere mkt",
                "descricao" => "Gere MKT - Gerenciamento de Marketing Digital",
                "descricaoHead" => "Gerenciamento de Marketing Digital",
                "domain" => "geremkt.synap.com.br",
                "domainkey" => "prime",
                //                "favicon" => "public/img/synap-icon-144x144.png",
                //                "favicon" => "public/img/nool-icon-144x144.png",
                "favicon" => "public/img/rvio-logo-v5-255x255.png",
                "locale" => "pt-BR",
                "gtm" => "",
                "recaptchakey" => "",
                "recaptchasecret" => ""
            ]
        );
        define("DATA_LAYER_CONFIG", [
            "driver" => "mysql",
            "host" => "localhost",
            "port" => "3306",
            "dbname" => "u542666347_gere_dev",
            "username" => "u542666347_olecr_dev",
            "passwd" => "Upperam1@",
            "options" => [
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8",
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
                PDO::ATTR_CASE => PDO::CASE_NATURAL
            ]
        ]);
        define(
            "SOCIAL",
            [
                "facebook_page" => "guianool",
                "facebook_author" => "guianool",
                "facebook_appId" => "0000000000",
                "twitter_creator" => "@synaptelematica",
                "twitter_site" => "@guianool"
            ]
        );
    }
}

/**
 * ***************************************************************************
 * Usuário Super olecr
 * ***************************************************************************
 */
define("SUPER", [
    "usuario" => "olecr",
    "senha" => "upper"
]);

/**
 * ***************************************************************************
 * Conexão mail 
 * ***************************************************************************
 */
define("MAIL", []);

/**
 * ***************************************************************************
 * Conexão Facebook 
 * ***************************************************************************
 */
define("FACEBOOK_LOGIN", []);

/**
 * ***************************************************************************
 * Conexão Google 
 * ***************************************************************************
 */
define("GOOGLE_LOGIN", []);

/**
 * ***************************************************************************
 * Ads URLs
 * ***************************************************************************
 */
define("AD_URL", [
    "blog-guia-pc-gamer-guidelistroot" => BASE['url'] . '/' . 'blog/pc-gamer-o-guia-definitivo-byguidelistroot#melhores-ofertas',
    "blog-guia-pc-gamer-guidelist" => BASE['url'] . '/' . 'blog/pc-gamer-o-guia-definitivo-byguidelist#melhores-ofertas',
    "blog-guia-pc-gamer-guidepage" => BASE['url'] . '/' . 'blog/pc-gamer-o-guia-definitivo-byguidepage#melhores-ofertas',
    "blog-guia-pc-gamer-guidehome" => BASE['url'] . '/' . 'blog/pc-gamer-o-guia-definitivo-byguidehome#melhores-ofertas',
    "blog-guia-pc-gamer-guide" => BASE['url'] . '/' . 'blog/pc-gamer-o-guia-definitivo-byguide#melhores-ofertas',
    "sale-guidelistroot" => 'https://cursos.nool.com.br/curso-completo-manutencao-e-conserto-de-celular-versao-5/byguidelistroot.html',
    "sale-guidelist" => 'https://cursos.nool.com.br/curso-completo-manutencao-e-conserto-de-celular-versao-5/byguidelist.html',
    "sale-guidepage" => 'https://cursos.nool.com.br/curso-completo-manutencao-e-conserto-de-celular-versao-5/byguidepage.html',
    //    "sale-guide" => 'https://cursos.nool.com.br/curso-completo-manutencao-e-conserto-de-celular-versao-5/byblog.html',
    "sale-guide" => 'https://criacaodesites.synap.com.br',
    "sale-blog" => 'https://cursos.nool.com.br/curso-completo-manutencao-e-conserto-de-celular-versao-5/byblog.html',
    "img-guidelist-300x250" => BASE['url'] . '/' . 'public/img/ads/sale-copy-300-250-6.png',
    "img-guidelist-300x100" => BASE['url'] . '/' . 'public/img/ads/sale-copy-300-100-6.png',
    "img-guidelist-970x250" => BASE['url'] . '/' . 'public/img/ads/sale-copy-970-250-6.png',
    "img-guidepage-300x250" => BASE['url'] . '/' . 'public/img/ads/sale-copy-300-250-6.png',
    "img-guidepage-300x100" => BASE['url'] . '/' . 'public/img/ads/sale-copy-300-100-6.png',
    "img-guidepage-970x250" => BASE['url'] . '/' . 'public/img/ads/sale-copy-970-250-6.png',
    "img-guide-300x250" => BASE['url'] . '/' . 'public/img/ads/sale-copy-300-250-7.png',
    "img-guide-300x100" => BASE['url'] . '/' . 'public/img/ads/sale-copy-300-100-7.png',
    "img-guide-970x250" => BASE['url'] . '/' . 'public/img/ads/sale-copy-970-250-7.png',
    "sale-psicologia" => 'https://psicologiaemcampinas.com.br/landing.php#noolpagespsico',
    "img-psicologia-300x250" => BASE['url'] . '/' . 'public/img/ads/psicologia-copy-300-250-5.png',
    "img-psicologia-300x100" => BASE['url'] . '/' . 'public/img/ads/psicologia-copy-300-100-3.png',
    "img-psicologia-970x250" => BASE['url'] . '/' . 'public/img/ads/psicologia-copy-970-250-3.png',
    "sale-criacaodesites" => 'https://synap.com.br',
    "img-criacaodesites-300x250" => BASE['url'] . '/' . 'public/img/ads/criacaodesites-copy-300-250-1.png',
    "img-criacaodesites-300x100" => BASE['url'] . '/' . 'public/img/ads/criacaodesites-copy-300-100-1.png',
    "img-criacaodesites-970x250" => BASE['url'] . '/' . 'public/img/ads/criacaodesites-copy-970-250-1.png',
    "sale-dicasdelivros" => 'https://psicologiaemcampinas.com.br/dicas-de-livros.php#noolpages',
    "img-dicasdelivros-300x250" => BASE['url'] . '/' . 'public/img/ads/dicasdelivros-copy-300-250.png',
    "img-dicasdelivros-300x100" => BASE['url'] . '/' . 'public/img/ads/dicasdelivros-copy-300-100.png',
    "img-dicasdelivros-970x250" => BASE['url'] . '/' . 'public/img/ads/dicasdelivros-copy-970-250.png'

    /*
    "sale-guidelistroot" => 'https://hotm.art/GxeUAk',
    "sale-guidelist" => 'https://hotm.art/4EE4t7D',
    "sale-guidepage" => 'https://hotm.art/qHlnpvi',
    "sale-guide" => 'https://hotm.art/xzefPCc3',
    "sale-blog" => 'https://hotm.art/UkmxtBd',
*/
    /* para imagem do pcgamer
        <a href="<?= BASE['url'] . '/' . 'blog/pc-gamer-o-guia-definitivo-byguidepageaside#melhores-ofertas' ?>">
    */
]);
