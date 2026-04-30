<?php

/**
 * ***************************************************************************
 * sitemap.php
 * Gerador sitemap.xml para geremkt.synap.com.br
 * ***************************************************************************
 */
include('code/Config.php');

/*
if (BASE["domainkey"] <> '') {
echo('1');
} else {
echo('2');
echo(DATA_LAYER_CONFIG["dbname"]);
}
exit;
*/

/**
 * ***************************************************************************
 * conexão com o banco de dados
 * Usuário com restrições para apenas consultas
 * ***************************************************************************
 */

setlocale(LC_CTYPE, 'pt_BR');
$servidor = filter_input(INPUT_SERVER, 'SERVER_NAME', FILTER_SANITIZE_STRING);

$connect = mysqli_connect("localhost", DATA_LAYER_CONFIG["username"], DATA_LAYER_CONFIG["passwd"], DATA_LAYER_CONFIG["dbname"]);
//$connect = mysqli_connect("localhost", "u542666347_olecrgeremkt", "Upperam1@", "u542666347_geremkt"); 

if (BASE["domainkey"] <> '') {
    $query = "SELECT * FROM mktpages Where domainkeys like '" . "%" . BASE['domainkey'] . "%'";
    $resultmktpages = mysqli_query($connect, $query);

    $query = "SELECT * FROM mktreviews Where domainkeys like '" . "%" . BASE['domainkey'] . "%'";
    $resultmktreviews = mysqli_query($connect, $query);
} else {
    $query = "SELECT * FROM mktpages Where domainkeys = '' ";
    $resultmktpages = mysqli_query($connect, $query);

    $query = "SELECT * FROM mktreviews Where domainkeys = '' ";
    $resultmktreviews = mysqli_query($connect, $query);
}




/**
 * ***************************************************************************
 * Definição das variáveis para montagem das URLs
 * ***************************************************************************
 */
$urlbase = BASE["url"];
// $urlbase = "https://geremkt.synap.com.br";

/**
 * ***************************************************************************
 * Header do XML
 * ***************************************************************************
 */
header("Content-Type: application/xml; charset=utf-8");
echo '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">' . PHP_EOL;
echo '<url>' . PHP_EOL;
echo '<loc>' . $urlbase . '</loc>' . PHP_EOL;
echo '<changefreq>daily</changefreq>' . PHP_EOL;
echo '<priority>1.0</priority>' . PHP_EOL;
echo '</url>' . PHP_EOL;

/**
 * ***************************************************************************
 * Paginas estáticas
 * ***************************************************************************
 */
echo '<url>' . PHP_EOL;
echo '<loc>' . $urlbase . '/contact</loc>' . PHP_EOL;
echo '<changefreq>daily</changefreq>' . PHP_EOL;
echo '<priority>1.0</priority>' . PHP_EOL;
echo '</url>' . PHP_EOL;

echo '<url>' . PHP_EOL;
echo '<loc>' . $urlbase . '/about-us</loc>' . PHP_EOL;
echo '<changefreq>daily</changefreq>' . PHP_EOL;
echo '<priority>1.0</priority>' . PHP_EOL;
echo '</url>' . PHP_EOL;

echo '<url>' . PHP_EOL;
echo '<loc>' . $urlbase . '/privacy-policies</loc>' . PHP_EOL;
echo '<changefreq>daily</changefreq>' . PHP_EOL;
echo '<priority>1.0</priority>' . PHP_EOL;
echo '</url>' . PHP_EOL;

echo '<url>' . PHP_EOL;
echo '<loc>' . $urlbase . '/cookies-policies</loc>' . PHP_EOL;
echo '<changefreq>daily</changefreq>' . PHP_EOL;
echo '<priority>1.0</priority>' . PHP_EOL;
echo '</url>' . PHP_EOL;

echo '<url>' . PHP_EOL;
echo '<loc>' . $urlbase . '/service-terms</loc>' . PHP_EOL;
echo '<changefreq>daily</changefreq>' . PHP_EOL;
echo '<priority>1.0</priority>' . PHP_EOL;
echo '</url>' . PHP_EOL;

/**
 * ***************************************************************************
 * Paginas dinâmicas de todos os registros de display do DB
 * ***************************************************************************
 */

if (BASE["domainkey"] <> '') {

} else {
    echo '<url>' . PHP_EOL;
    echo '<loc>' . $urlbase . '/blog/produtos-selecionados</loc>' . PHP_EOL;
    echo '<changefreq>daily</changefreq>' . PHP_EOL;
    echo '<priority>1.0</priority>' . PHP_EOL;
    echo '</url>' . PHP_EOL;
}

while ($row = mysqli_fetch_array($resultmktpages)) {
    echo '<url>' . PHP_EOL;
    echo '<loc>'
        . $urlbase
        . '/' . $row["path"]
        . '</loc>' . PHP_EOL;
    echo '<changefreq>daily</changefreq>' . PHP_EOL;
    echo '<priority>0.8</priority>' . PHP_EOL;
    echo '</url>' . PHP_EOL;
}

while ($row = mysqli_fetch_array($resultmktreviews)) {
    echo '<url>' . PHP_EOL;
    echo '<loc>'
        . $urlbase
        . '/' . $row["path"]
        . '</loc>' . PHP_EOL;
    echo '<changefreq>daily</changefreq>' . PHP_EOL;
    echo '<priority>0.8</priority>' . PHP_EOL;
    echo '</url>' . PHP_EOL;
}



echo '</urlset>' . PHP_EOL;
