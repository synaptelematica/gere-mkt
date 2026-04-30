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
use Code\Models\Mktshortener;
use Code\Models\Mktpage;
use Dompdf\Dompdf;
use CoffeeCode\DataLayer\Connect;
use Code\Models\Log;




/**
 * ***************************************************************************
 * Controlle do Landing
 * ***************************************************************************
 */
class ShController extends Controller
{

    /**
     * ShController constructor.
     * @param Router $router
     */
    public function __construct($router)
    {
        parent::__construct($router);
    }

    /**
     * *************************************************************************
     * Sh 
     * *************************************************************************
     */
    public function sh($data): void
    {
        if ($data['alias'] == 'loglist') {
            $connect = Connect::getInstance();
            $error = Connect::getError();
            if ($error) {
                echo $error->getMessage();
                exit;
            }

            $logs = (new Log())->find()->order("id DESC")->fetch(true);

            $head = $this->seo->optimize(
                'rvio' . ' || Logs',
                'Lista',
                BASE['url'] . "/log",
                routeImage(BASE['favicon'])
            )->render();

            echo $this->view->render("log/logs", [
                "head" => $head,
                "logs" => $logs,
                "list" => true
            ]);
        } else if ($data['alias'] == 'loglistbrazil') {
            $connect = Connect::getInstance();
            $error = Connect::getError();
            if ($error) {
                echo $error->getMessage();
                exit;
            }

            $logs = (new Log())->find("description like :argument", "argument=%Brazil%")->order("id DESC")->fetch(true);

            $head = $this->seo->optimize(
                'rvio' . ' || Logs',
                'Lista',
                BASE['url'] . "/log",
                routeImage(BASE['favicon'])
            )->render();

            echo $this->view->render("log/logs", [
                "head" => $head,
                "logs" => $logs,
                "list" => true
            ]);
        } else {
            $connect = Connect::getInstance();
            $error = Connect::getError();
            if ($error) {
                echo $error->getMessage();
                exit;
            }
            $params = array(
                "shortcut" => '%' . $data['alias'] . '%'
            );
            $mktshortener = $connect->prepare("SELECT * FROM mktshorteners"
                . " WHERE shortcut like :shortcut"
                . " ORDER BY shortcut");
            $mktshortener->execute($params);
            //     var_dump($mktshortener->fetchAll(PDO::FETCH_ASSOC)['0']['url']);
            //     exit;
            $mktshortener = $mktshortener->fetchAll(PDO::FETCH_ASSOC)['0'];

            if (isset($_SERVER['HTTP_REFERER'])) {
                $origem = $_SERVER['HTTP_REFERER'];
            } else {
                $origem = 'Direto';
            }

            // Recupera o endereço IP do usuário 
            $user_ip = $_SERVER['REMOTE_ADDR'];

            // Usa uma API de geolocalização para obter dados de localização 
            $api_url = 'https://api.ipgeolocation.io/ipgeo?apiKey=d20843af800f4cf4943a40918dc8adc8&ip=' . $user_ip;
            $location_data_json = file_get_contents($api_url);
            $location_data = json_decode($location_data_json, true);

            // Extrai informações relevantes 
            $country = $location_data['country_name'];
            $region = $location_data['state_prov'];
            $city = $location_data['city'];
            $latitude = $location_data['latitude'];
            $longitude = $location_data['longitude'];

            $log = self::filltheLog(9999, 'shortener from ' . $user_ip, $mktshortener['url'] . ' ' . $mktshortener['obs'] . ' || from ' . $city . ', ' . $country . ' - ' . $origem);

            if ($mktshortener) {
                header("Location:" . $mktshortener['url']);
            } else {
                header("Location:" . BASE['url']);
            }
        }
    }
    /**
     * *************************************************************************
     * Preenche campos do Log com ação e usário recebido
     * @param string $acao
     * @param string $descricao
     * @return Log
     * *************************************************************************
     */
    public static function filltheLog(int $logedUser, string $acao, string $descricao): Log
    {
        $log = new Log();
        $log->type = $acao;
        $log->user_id = $logedUser;
        $log->description = $descricao;
        $log->save();
        return $log;
    }
}

        /* ****************************************************** Select Método 1
        $connect = Connect::getInstance();
        $error = Connect::getError();
        if ($error) {
            echo $error->getMessage();
            exit;
        }
        $params = array(
            "shortcut" => '%' . $data['alias'] . '%'
        );
        $mktshortener = $connect->prepare("SELECT * FROM mktshorteners"
            . " WHERE shortcut like :shortcut"
            . " ORDER BY shortcut");
        $mktshortener->execute($params);
        //     var_dump($mktshortener->fetchAll(PDO::FETCH_ASSOC)['0']['url']);
        //     exit;
        $mktshortener = $mktshortener->fetchAll(PDO::FETCH_ASSOC)['0'];

        if ($mktshortener) {
            header("Location:" . $mktshortener['url']);
        } else {
            header("Location:" . BASE['url']);
        }
        **************************************************************  */


        /* ****************************************************** Select Método 2
        try {
            $pdo = new PDO('mysql:host=' . DATA_LAYER_CONFIG["host"] . ';dbname=' . DATA_LAYER_CONFIG["dbname"], DATA_LAYER_CONFIG["username"], DATA_LAYER_CONFIG["passwd"]);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $qString = $pdo->prepare('SELECT * FROM mktshorteners WHERE shortcut like :shortcut');
            $qString->execute(array(
                "shortcut" => '%' . $data['alias'] . '%'
            ));
        } catch (PDOException $e) {
            echo (
                $e->getMessage()
            );
            exit;
        }
        //     var_dump($mktshortener->fetchAll(PDO::FETCH_ASSOC)['0']['url']);
        //     exit;
        $mktshortener = $qString->fetchAll(PDO::FETCH_ASSOC)['0'];

        if ($mktshortener) {
            header("Location:" . $mktshortener['url']);
        } else {
            header("Location:" . BASE['url']);
        }
        **************************************************************  */


        /* ****************************************************** Select Método 3 (apresenta inconsistencia com erros sem explicacao)
        $mktshortener = (new Mktshortener())->find("shortcut like :alias", "alias=%" . $data['alias'] . "%")->fetch(true);
        if ($mktshortener["0"]->url) {
            // echo ($mktshortener["0"]->url);
            header("Location:" . $mktshortener["0"]->url);
        } else {
            echo ("alias=%" . $data['alias'] . "%");
        **************************************************************  */
