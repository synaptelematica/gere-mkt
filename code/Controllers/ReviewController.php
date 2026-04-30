<?php

/**
 * ***************************************************************************
 * Geremkt - Gerenciamento de Marketing
 * Copyright 2025 - https://synap.com.br
 * ***************************************************************************
 */

namespace Code\Controllers;

use Code\Models\MktreviewItem;
use Code\Models\Mktpage;
use Code\Models\Mktreview;
/*
use PDO;
use PDOException;
use Code\Pagination;
use Dompdf\Dompdf;
*/

/**
 * ***************************************************************************
 * Review Controller
 * ***************************************************************************
 */
class ReviewController extends Controller
{

    /**
     * ReviewController constructor.
     * @param Router $router
     */
    public function __construct($router)
    {
        parent::__construct($router);
    }

    /**
     * *************************************************************************
     * Reviews Blogs subDomain menu -reviewslist
     * Reviews Blogs subDomain pagina -. $mktreviews["0"]->template
     * Reviews menu geral (raiz) -reviewslists
     * Review Pagina geral (raiz) - . $mktreviews["0"]->template
     * Reviews Blog Menu (subdiretorio) - reviewslist
     * Reviews Blog Pagina (subdiretorio) - . $mktreviews["0"]->template
     * *************************************************************************
     */

    /**
     * *************************************************************************
     * Reviews Blogs subDomain menu
     * *************************************************************************
     */
    public function reviewdomain(array $data): void
    {
        $mktpages = (new Mktpage())->find("domainkeys like :domainkey", "domainkey=" . "%" . BASE['domainkey'] . "%")->fetch(true);
        $mktreviews = (new Mktreview())->find("domainkeys like :domainkey", "domainkey=" . "%" . BASE['domainkey'] . "%")->fetch(true);

        $head = $this->seo->optimize(
            BASE['descricaoHead'],
            "Menu Blog Review",
            BASE['url'] . "",
            routeImage(BASE['favicon'])
        )->render();

        echo $this->view->render("review/reviewslist", [
            "head" => $head,
            "mktpages" => $mktpages,
            "mktreviews" => $mktreviews
        ]);
    }

    /**
     * *************************************************************************
     * Reviews Blogs subDomain pagina
     * *************************************************************************
     */
    public function reviewdomainpage(array $data): void
    {
        //        $mktreviews = (new Mktreview())->find("alias like :alias", "alias=" . $data['arg1'])->fetch(true);
        //        $mktreviewitems = (new MktreviewItem())->find("alias like :alias", "alias=" . $data['arg1'])->fetch(true);

        $mktreviews = (new Mktreview())->find("alias like :alias", "alias=" . $data['arg1'])->fetch(true);
        $mktreviewitems = (new MktreviewItem())->find("reviewkeys like :reviewkeys", "reviewkeys=" . "%" .  $data['arg1'] . "%")->fetch(true);



        $head = $this->seo->optimize(
            'rvio || ' . $mktreviews["0"]->name,
            $mktreviews["0"]->subhead,
            BASE['url'] . '/' . $mktreviews["0"]->path,
            routeImage('public/img/review/' . $mktreviews["0"]->shareimg)
        )->render();

        echo $this->view->render("review/" . $mktreviews["0"]->template, [
            "head" => $head,
            // "domain" => $domain,
            "mktreviews" => $mktreviews,
            "mktreviewitems" => $mktreviewitems

        ]);
    }

    /**
     * *************************************************************************
     * Reviews menu geral (raiz)
     * *************************************************************************
     */
    public function menureview(): void
    {
        // echo BASE['domain'];
        // exit;
        $mktpages = (new Mktpage())->find("domainkeys = :domainkey", "domainkey=" . "")->fetch(true);
        $mktreviews = (new Mktreview())->find("domainkeys = :domainkey", "domainkey=" . "")->fetch(true);

        $head = $this->seo->optimize(
            BASE['descricaoHead'],
            "Menu Review",
            BASE['url'] . "",
            routeImage(BASE['favicon'])
        )->render();

        echo $this->view->render("review/reviewslists", [
            "head" => $head,
            "mktpages" => $mktpages,
            "mktreviews" => $mktreviews
        ]);
    }

    /**
     * *************************************************************************
     * Review Pagina geral (raiz)
     * *************************************************************************
     */
    public function pagereview($data): void
    {
        $mktreviews = (new Mktreview())->find("alias like :alias", "alias=" . "%" .  $data['arg1'] . "%")->fetch(true);
        $mktreviewitems = (new MktreviewItem())->find("reviewkeys like :reviewkeys", "reviewkeys=" . "%" .  $data['arg2'] . "%")->fetch(true);

        $head = $this->seo->optimize(
            'rvio || ' . $mktreviews["0"]->name,
            $mktreviews["0"]->subhead,
            BASE['url'] . '/' . $mktreviews["0"]->path,
            routeImage('public/img/review/' . $mktreviews["0"]->shareimg)
        )->render();

        echo $this->view->render("review/" . $mktreviews["0"]->template, [
            "head" => $head,
            // "domain" => $domain,
            "mktreviews" => $mktreviews,
            "mktreviewitems" => $mktreviewitems

        ]);
    }

    /**
     * *************************************************************************
     * Reviews Blog Menu (subdiretorio)
     * *************************************************************************
     */
    public function menublogreview($data): void
    {
        //        $mktpages = (new Mktpage())->find("dirkeys like :dirkeys", "dirkeys=" . "%" .  $data['arg1'] . "%")->fetch(true);
        $mktreviews = (new Mktreview())->find("dirkeys like :dirkeys", "dirkeys=" . "%" .  $data['arg1'] . "%")->fetch(true);

        $head = $this->seo->optimize(
            BASE['descricaoHead'],
            "Menu Blog Review",
            BASE['url'] . "",
            routeImage(BASE['favicon'])
        )->render();

        echo $this->view->render("review/reviewslist", [
            "head" => $head,
            //      "mktpages" => $mktpages,
            "mktreviews" => $mktreviews
        ]);
    }

    /**
     * *************************************************************************
     * Reviews Blog Pagina (subdiretorio)
     * *************************************************************************
     */
    public function pageblogreview($data): void
    {
        $path = 'review/' . $data['arg1'] . '/' . $data['arg2'];
        //        $mktreviews = (new Mktreview())->find("alias like :alias", "alias=" . "%" .  $data['arg2'] . "%")->fetch(true);
        $mktreviews = (new Mktreview())->find("path like :path", "path=" . $path)->fetch(true);
        $mktreviewitems = (new MktreviewItem())->find("reviewkeys like :reviewkeys", "reviewkeys=" . "%" .  $data['arg2'] . "%")->fetch(true);

        $head = $this->seo->optimize(
            'rvio || ' . $mktreviews["0"]->name,
            $mktreviews["0"]->subhead,
            BASE['url'] . '/' . $mktreviews["0"]->path,
            routeImage('public/img/review/' . $mktreviews["0"]->shareimg)
        )->render();


        echo $this->view->render("review/" . $mktreviews["0"]->template, [
            "head" => $head,
            // "domain" => $domain,
            "mktreviews" => $mktreviews,
            "mktreviewitems" => $mktreviewitems

        ]);
    }

    /**
     * *************************************************************************
     * Reviews
     * *************************************************************************
     */
    /*
    public function review(array $data): void
    {
        // echo BASE['domain'];
        // exit;
        if (BASE['domainkey'] <> '') {
            if ((!isset($data['arg1'])) and (!isset($data['arg2']))) {
                $this->menureview();
            } else if ((isset($data['arg1'])) and (!isset($data['arg2']))) {
                if ($data['arg1'] <> 'pimentas') {
                    $this->pagereview($data);
                } else {
                    $this->menublogreview();
                }
                //        } else if ((isset($data['arg1'])) and (!isset($data['arg2']))) {
                //            $this->menublogreview();
            } else if ((isset($data['arg1'])) and (isset($data['arg2']))) {
                $this->pageblogreview($data);
            }
        } else {
            if ((!isset($data['arg1'])) and (!isset($data['arg2']))) {
                $this->menureview();
            } else if ((isset($data['arg1'])) and (!isset($data['arg2']))) {
                if ($data['arg1'] <> 'pimentas') {
                    $this->pagereview($data);
                } else {
                    $this->menublogreview();
                }
                //        } else if ((isset($data['arg1'])) and (!isset($data['arg2']))) {
                //            $this->menublogreview();
            } else if ((isset($data['arg1'])) and (isset($data['arg2']))) {
                $this->pageblogreview($data);
            }
        }

*/

    /*
        if (BASE['domain'] == 'geremkt.synap.com.br') {
            $domain = 'geremkt teste';
        } else {
            $domain = 'geremkt sei não';
        };
        */
    /*
        if (!isset($data['arg1'])) {
            echo 'nao tem arg1';
            echo '</br>';
        } else {
            echo $data['arg1'];
            echo '</br>';
        }

        if (!isset($data['arg2'])) {
            echo 'nao tem arg2';
            echo '</br>';
        } else {
            echo $data['arg2'];
            echo '</br>';
        }
      //  exit;
      */



    /*  
exit;

        $get = filter_input_array(INPUT_GET, FILTER_SANITIZE_STRIPPED);

        if (!isset($data['alias'])) {
            $data['alias'] = '%%';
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

        $mktreviews = (new Mktreview())->find("alias like :alias", "alias=" . $data['alias'])->fetch(true);
        $mktreviewitems = (new MktreviewItem())->find("alias like :alias", "alias=" . '%pimenta%')->fetch(true);

        $head = $this->seo->optimize(
            $mktreviews["0"]->name . ' || review geremkt',
            $mktreviews["0"]->subhead,
            BASE['url'] . "/review" . '/' . $mktreviews["0"]->alias,
            routeImage($mktreviews["0"]->favicon)
        )->render();


        echo $this->view->render("review/" . $mktreviews["0"]->template, [
            "head" => $head,
           // "domain" => $domain,
            "mktreviews" => $mktreviews,
            "mktreviewitems" => $mktreviewitems

        ]);

        
    }
*/
}
