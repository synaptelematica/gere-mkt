/* Tentando ocultar grecaptcha-badge se não for pagina de contato
document.addEventListener("DOMContentLoaded", (event) => {
  const elemento = document.querySelector("#input-recaptchakey");
  if (elemento) {
    console.log("Elemento encontrado!");
    const elemento2 = document.getElementsByClassName(".grecaptcha-badge");
    if (elemento2) {
      console.log("Elemento 2 encontrado!");
      console.log(elemento2);
      elemento2.visibility = 'hidden';
      // .setAttribute('style', 'visibility: visible');

      div.style.border
    } else {
      console.log("Elemento 2 nao encontrado!");
    }
  } else {
    console.log("Elemento não encontrado.");
  }
});
*/

$(function () {
  /**
   * *************************************************************************
   * Animação de carregamento do ajax
   * *************************************************************************
   */
  function load(action) {
    ajax_load_div = $(".ajax_load");

    if (action === "open") {
      ajax_load_div.fadeIn(200).css("display", "flex");
    }

    if (action === "close") {
      ajax_load_div.fadeOut(200);
    }
  }

  /**
   * *************************************************************************
   * Processamento do form de contato através do Ajax
   * *************************************************************************
   */
  $("#contactForm").submit(function (event) {
    event.preventDefault();

    $(".contact_form-loading").show();

    $(".form-group").removeClass("has-error");
    $(".contact_help-block").remove();

    grecaptcha.ready(function () {
      var recaptchakey = $('input[name="input-recaptchakey"]').val();
      var formUrl = $('input[name="input-form-url"]').val();

      grecaptcha
        .execute(recaptchakey, {
          action: "contact",
        })
        .then(function (token) {
          const recaptchaResponse =
            document.getElementById("recaptchaResponse");
          recaptchaResponse.value = token;

          const formData = {
            name: $('input[name="name"]').val(),
            whatsapp: $('input[name="whatsapp"]').val(),
            email: $('input[name="email"]').val(),
            message: $('textarea[name="message"]').val(),
            formid: $('input[name="input-form-id"]').val(),
            recaptcha_response: $('input[name="recaptcha_response"]').val(),
          };

          $.ajax({
            type: "POST",
            url: formUrl,
            data: formData,
            dataType: "json",
            encode: true,
          })
            .done(function (data) {
              $(".contact_form-loading").hide();
              if (!data.inputstatus) {
                if (data.inputerrors.name) {
                  $("#name-group").addClass("has-error");
                  $("#name-group").append(
                    '<div class="contact_help-block">' +
                      data.inputerrors.name +
                      "</div>"
                  );
                }

                if (data.inputerrors.whatsapp) {
                  $("#whatsapp-group").addClass("has-error");
                  $("#whatsapp-group").append(
                    '<div class="contact_help-block">' +
                      data.inputerrors.whatsapp +
                      "</div>"
                  );
                }

                if (data.inputerrors.email) {
                  $("#email-group").addClass("has-error");
                  $("#email-group").append(
                    '<div class="contact_help-block">' +
                      data.inputerrors.email +
                      "</div>"
                  );
                }
              } else {
                if (data.emailerror) {
                  $(".contact_form-loading").hide();
                  $("#contact_form-statusmsg").html(
                    '<div class="alert alert-danger">' +
                      data.emailerror +
                      "</div>"
                  );
                  setTimeout(function () {
                    $("#contact_form-statusmsg").html("");
                  }, 10000);
                } else {
                  $("#contactForm")[0].reset();
                  $("#contact_form-statusmsg").html(
                    '<div class="alert alert-success">' +
                      data.emailstatus +
                      "</div>"
                  );
                  setTimeout(function () {
                    $("#contact_form-statusmsg").html("");
                  }, 10000);
                  //   $("#contact_form-statusmsg").html('<div class="alert alert-success">' + data.inputstatus + ' - ' + data.recaptchastatus +  ' - ' + data.emailstatus + "</div>");
                }
              }
            })
            .fail(function (data) {
              $(".contact_form-loading").hide();
              $("#contact_form-statusmsg").html(
                '<div class="alert alert-danger">Servidor não respondeu! Tente novamente mais tarde.</div>'
              );
              setTimeout(function () {
                $("#contact_form-statusmsg").html("");
              }, 10000);
            });
        });
    });
  });
});
