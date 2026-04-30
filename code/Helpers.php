<?php

/**
 * ***************************************************************************
 * Gere - Gerenciamento Integrado online
 * Copyright 2020-2020 - https://synap.com.br
 * ***************************************************************************
 */
/**
 * ***************************************************************************
 * Funções auxiliares
 * ***************************************************************************
 */

/**
 * ***************************************************************************
 * Retorna a url recebida acrescida na url base do sistema
 * @param string|null $uri
 * @return string
 * ***************************************************************************
 */
function url(string $uri = null): string {
    if ($uri) {
        return BASE["url"] . "/{$uri}";
    }
    return BASE["url"];
}

/**
 * ***************************************************************************
 * Retorna o parametro recebido, extraido da constante BASE da config do sistema
 * Caso não exista, retorna a url base do sistema
 * @param string|null $param
 * @return string
 * ***************************************************************************
 */
function base(string $param = null): string {
    if ($param && !empty(BASE[$param])) {
        return BASE[$param];
    }
    return BASE["url"];
}

/**
 * ***************************************************************************
 * Retorna o link para uma imagem gerada no placeholder.com, de acordo com o parametro recebido
 * @param string $imageUrl
 * @return string
 * ***************************************************************************
 */
function routeImage(string $imageUrl): string {
//    echo BASE['url'] . '/' . $imageUrl;
//    exit;
    return BASE['url'] . '/' . $imageUrl;

//    return BASE['url'] . '/' . 'public/img/nool-icon-144x144.png';
    
    //return "https://via.placeholder.com/1200x628/0984e3/ffffff?text={$imageUrl}";
}

/**
 * ***************************************************************************
 * Imprimir no console para Debugar
 *    Usage:
 *    $myvar = array(1,2,3);
 *    console_log( $myvar )
 */
function console_log($data) {
    echo '<script>';
    echo 'console.log(' . json_encode($data) . ')';
    echo '</script>';
}

function debug_to_console($data) {
    $output = $data;
    if (is_array($output))
        $output = implode(',', $output);

    echo "<script>console.log('Debug Objects: " . $output . "' );</script>";
}

//////////////////////////////////////////////////////////////////////////////// OBSOLETO OU A VERIFICAR
/* verificar tipagem do retorno... era string mas da erro quando retorna null
 * 
 */
//function flash(string $type = null, string $message = null) {
//    if ($type && $message) {
//        $_SESSION["flash"] = [
//            "type" => $type,
//            "message" => $message
//        ];
//        return null;
//    }
//
//    if (!empty($_SESSION["flash"]) && $flash = $_SESSION["flash"]) {
//        unset($_SESSION["flash"]);
//        return "<div class=\"message{$flash["type"]}\">{$flash["message"]}</div>";
//    }
//    
//    return null;
//}


/**
 * VERIFICAR SE VAI SER UTILIZADA
 * @param $path
 * @return string
 */
//function asset($path): string {
//    return BASE["url"] . "/theme/assets{$path}";
//}


/**
 * VERIFICAR SE VAI SER UTILIZADA
 * @param string $message
 * @param string $type
 * @return string
 */
//function message(string $message, string $type): string {
//    return "<div class=\"message {$type}\">{$message}</div>";
//}


