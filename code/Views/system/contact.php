<?php $v->layout("theme/_tema", ["title" => "Page"]);
?>

<div class="contact-content">
  <div class="contact-title">
    <h3>
      Envie sua mensagem
    </h3>
  </div>
  <div class="contact_form-loading"><img src="<?= BASE['url'] . '/' . 'public/img/loading2.gif' ?>"> Aguarde...</div>
  <div class="mb-3 contact_form-statusmsg" id="contact_form-statusmsg"></div>

  <div class="content-contact-form">

    <form id="contactForm" method="post" action="">
      <div id="name-group" class="mb-3">
        <input type="text" class="form-control" name="name" value="" placeholder="Nome">
      </div>
      <div id="whatsapp-group" class="mb-3">
        <input type="text" class="form-control" name="whatsapp" value="" placeholder="Whatsapp">
      </div>
      <div id="email-group" class="mb-3">
        <input type="email" class="form-control" name="email" value="" placeholder="E-mail">
      </div>
      <div id="message-group" class="mb-3">
        <textarea rows="5" class="form-control" name="message" placeholder="Mensagem..."></textarea>
      </div>

      <input type="hidden" name="recaptcha_response" id="recaptchaResponse">

      <div class="mb-3">
        <button type="submit" class="btn btn-outline-primary form-control">Enviar a mensagem</button>
      </div>

      <input type="hidden" id="input-recaptchakey" name="input-recaptchakey" value="<?= BASE['recaptchakey'] ?>">
      <input type="hidden" id="input-form-url" name="input-form-url" value="<?= BASE['url'] . '/' . 'send-contact'  ?>">
      <input type="hidden" id="input-form-id" name="input-form-id" value="contact-page">

      <div class="mb-3 contact_grecaptcha">
        <p> This site is protected by reCAPTCHA and the Google
          <a href="https://policies.google.com/privacy">Privacy Policy</a> and
          <a href="https://policies.google.com/terms">Terms of Service</a> apply.
        </p>
      </div>

    </form>
  </div>
</div>

<div class="contact-aside">
  <div class="contact-title">
    <h3>
      Fale com a gente
    </h3>
  </div>

  <div class="contact-aside-content">
    <ul class="list-contacts">
      <li>
        <a href="mailto:<?= BASE['recipientEmail']  ?>" aria-label="Mail"><i class="fa fa-envelope-o"></i><?= BASE['recipientEmail']  ?></a>
      </li>
      <!--
            <li>
                <a href="https://api.whatsapp.com/send?phone=551933838413&text=Olá! " aria-label="Whatsapp"><i class="fa fa-whatsapp"></i>19 3383-8413</a>
            </li>
-->
    </ul>

    <img src="<?= BASE['url'] . '/' . 'public/img/business-card.jpg' ?>" />
  </div>
</div>