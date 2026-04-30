<?php

/**
 * ***************************************************************************
 * Geremkt - Gerenciamento de Marketing
 * Copyright 2025 - https://synap.com.br
 * ***************************************************************************
 */

namespace Code\Controllers;

use Code\Models\Mktpage;
/*
use PDO;
use PDOException;
use Code\Pagination;
use Dompdf\Dompdf;
*/

/**
 * ***************************************************************************
 * Salespage Controller
 * ***************************************************************************
 */
class SalespageController extends Controller
{

    /**
     * SalespageController constructor.
     * @param Router $router
     */
    public function __construct($router)
    {
        parent::__construct($router);
    }

    /**
     * *************************************************************************
     * Salespages
     * *************************************************************************
     */
    public function salespage(array $data): void
    {
        $get = filter_input_array(INPUT_GET, FILTER_SANITIZE_STRIPPED);

        if (!isset($data['alias'])) {
            $data['alias'] = 'salespage';
        }

        $source = isset($_GET['utm_source']) ? 'utm_source='.$_GET['utm_source'] : 'utm_source='.'direto';

        /*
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
*/
        $mktpages = (new Mktpage())->find("alias like :alias", "alias=" . $data['alias'])->fetch(true);

        $head = $this->seo->optimize(
            'rvio || ' . $mktpages["0"]->name,
            $mktpages["0"]->description,
            BASE['url'] . "/salespage" . '/' . $mktpages["0"]->alias,
            routeImage($mktpages["0"]->shareimg)
        )->render();


        echo $this->view->render("salespage/" . $mktpages["0"]->template, [
            "head" => $head,
            "source" => $source,
            "mktpages" => $mktpages
        ]);
    }
}
