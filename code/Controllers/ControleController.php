<?php

/**
 * ***************************************************************************
 * Gere - Gerenciamento Integrado online
 * Copyright 2020-2025 - https://synap.com.br
 * ***************************************************************************
 */

namespace Code\Controllers;

use Code\Models\Mktpage;
use Code\Models\Mktreview;


use Code\Pagination;
use Code\Models\Log;


/**
 * ***************************************************************************
 * Controlador de telas de ações especificas
 * ***************************************************************************
 */
class ControleController extends Controller
{

    /**
     * ControleController constructor.
     * @param Router $router
     */
    public function __construct($router)
    {
        parent::__construct($router);
    }

    /**
     * *************************************************************************
     * Mostra página inicial do sistema
     * *************************************************************************
     */
    public function inicio(): void
    {
        $mktpages = (new Mktpage())->find("domainkeys = :domainkey", "domainkey=" . "")->fetch(true);
        $mktreviews = (new Mktreview())->find("domainkeys = :domainkey", "domainkey=" . "")->fetch(true);

        //  $mktpages = (new Mktpage())->find("alias like :alias", "alias=" . "%%")->fetch(true);
        //  $mktreviews = (new Mktreview())->find("alias like :alias", "alias=" . "%%")->fetch(true);

        $head = $this->seo->optimize(
            BASE['descricaoHead'],
            BASE['descricao'],
            BASE['url'] . "",
            routeImage(BASE['favicon'])
        )->render();

        echo $this->view->render("review/reviewslist", [
            //          echo $this->view->render("system/controleInicio", [
            "head" => $head,
            "mktpages" => $mktpages,
            "mktreviews" => $mktreviews
        ]);
    }

    /**
     * *************************************************************************
     * Mostra página contato do sistema
     * *************************************************************************
     */
    public function contact(): void
    {
        $head = $this->seo->optimize(
            BASE['descricaoHead'],
            BASE['descricao'] . '- Contato',
            BASE['url'] . "/contact",
            routeImage(BASE['favicon'])
        )->render();

        echo $this->view->render("system/contact", [
            "head" => $head,
            "recaptcha" => true
        ]);
    }

    /**
     * *************************************************************************
     * envia contato do sistema com verificação do Google reCaptcha 
     * *************************************************************************
     */

    public function sendcontact(): void
    {
        // Inicialização de variáveis
        $errors = [];
        $data = [];
        $recipientEmail = BASE['recipientEmail'];

        // validação das inputs
        if (empty($_POST['name'])) {
            $errors['name'] = 'Nome é necessário';
        }

        if (empty($_POST['whatsapp'])) {
            $errors['whatsapp'] = 'Whatsapp é necessário';
        }

        if (empty($_POST['email'])) {
            $errors['email'] = 'E-mail é necessário';
        }

        if (!empty($errors)) {
            $data['inputstatus'] = false;
            $data['inputerrors'] = $errors;
        } else {
            $data['inputstatus'] = true;
        }

        // validação recaptcha
        if ($data['inputstatus']) {

            // Build POST request to get the reCAPTCHA v3 score from Google
            $recaptcha_url = 'https://www.google.com/recaptcha/api/siteverify';
            $recaptcha_secret = BASE['recaptchasecret'];
            $recaptcha_response = $_POST['recaptcha_response'];

            // Make and decode POST request
            $recaptcha = file_get_contents($recaptcha_url . '?secret=' . $recaptcha_secret . '&response=' . $recaptcha_response);
            $recaptcha = json_decode($recaptcha);

            // Take action based on the score returned
            if ($recaptcha->success == true && $recaptcha->score >= 0.5 && $recaptcha->action == 'contact') {
                // This is a human. Insert the message into database OR send a mail
                $data['recaptchastatus'] = "Success";
            } else {
                // Score less than 0.5 indicates suspicious activity. Return an error
                $data['recaptchastatus'] = "Fail";
            }
        }

        // envio do email
        if ($data['recaptchastatus'] == "Success") {
            // Send email notification to the site admin 
            $to = $recipientEmail;
            $subject = 'Contato GereMKT ' . BASE["domain"];
            $htmlContent = " 
                            <h4>Detalhes do Contato</h4> 
                            <p><b>Nome: </b>" . trim($_POST['name']) . "</p> 
                            <p><b>Whatsapp: </b>" . trim($_POST['whatsapp']) . "</p> 
                            <p><b>E-mail: </b>" . trim($_POST['email']) . "</p> 
                            <p><b>Mensagem: </b>" . trim($_POST['message']) . "</p> 
                            <p><b>Form Id: </b>" . trim($_POST['formid']) . "</p> 
                        ";

            // Always set content-type when sending HTML email 
            $headers = "MIME-Version: 1.0" . "\r\n";
            $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
            // Sender info header 
            $headers .= 'From:' . trim($_POST['name']) . ' <' . trim($_POST['email']) . '>' . "\r\n";

            // Send email 
            // @mail($to, $subject, $htmlContent, $headers);
            $success1 = mail($to, $subject, $htmlContent, $headers);
            if (!$success1) {
                //     $errorMessage = error_get_last()['message'];
                $data['emailerror'] = $recaptcha->score . '          Servidor respondeu com erro: ' . error_get_last()['message'];
            } else {
                $data['emailstatus'] = '<p>Obrigados pela mensagem <strong>' . trim($_POST['name']) . '</strong>!</p>
                                                <p> Em breve retornaremos o contato.</p>';

                // $data['emailstatus'] = $success1.$to. $subject. $htmlContent. $headers.BASE['recipientEmail'];
            }
        }
        // retorno
        echo json_encode($data);
    }

    /**
     * *************************************************************************
     * Mostra página Sobre Nós do sistema
     * *************************************************************************
     */
    public function aboutus(): void
    {
        $head = $this->seo->optimize(
            BASE['descricaoHead'],
            BASE['descricao'] . '- Sobre Nós',
            BASE['url'] . "/about-us",
            routeImage(BASE['favicon'])
        )->render();

        echo $this->view->render("system/aboutus", [
            "head" => $head
        ]);
    }


    /**
     * *************************************************************************
     * Mostra página Políticas de Cookies do sistema
     * *************************************************************************
     */
    public function cookiespolicies(): void
    {
        $head = $this->seo->optimize(
            BASE['descricaoHead'],
            BASE['descricao'] . '- Políticas de Cookies',
            BASE['url'] . "/cookies-policies",
            routeImage(BASE['favicon'])
        )->render();

        echo $this->view->render("system/cookiespolicies", [
            "head" => $head
        ]);
    }


    /**
     * *************************************************************************
     * Mostra página Políticas de Privacidade do sistema
     * *************************************************************************
     */
    public function privacypolicies(): void
    {
        $head = $this->seo->optimize(
            BASE['descricaoHead'],
            BASE['descricao'] . '- Políticas de Privacidade',
            BASE['url'] . "/privacy-policies",
            routeImage(BASE['favicon'])
        )->render();

        echo $this->view->render("system/privacypolicies", [
            "head" => $head
        ]);
    }

    /**
     * *************************************************************************
     * Mostra página contato do sistema
     * *************************************************************************
     */
    public function serviceterms(): void
    {
        $head = $this->seo->optimize(
            BASE['descricaoHead'],
            BASE['descricao'] . '- Termos do Serviço',
            BASE['url'] . "/service-terms",
            routeImage(BASE['favicon'])
        )->render();

        echo $this->view->render("system/serviceterms", [
            "head" => $head
        ]);
    }

    /**
     * *************************************************************************
     * Trata erro do roteador exibindo o erro verfificado
     * @param $data
     * *************************************************************************
     */
    public function erro($data): void
    {
        $error = filter_var($data["errcode"], FILTER_VALIDATE_INT);

        $head = $this->seo->optimize(
            base("name") . ' - "Oooops {$error}"',
            base("descricao"),
            $this->router->route("controle.erro", ["errcode" => $error]),
            routeImage(BASE['favicon'])
        )->render();
        echo $this->view->render("system/controleErro", [
            "head" => $head,
            "error" => $error
        ]);
    }
}
