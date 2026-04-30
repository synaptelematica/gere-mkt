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
   * Processamento do form através do Ajax
   * *************************************************************************
   */
  $("#contactForm").submit(function (event) {
    event.preventDefault();

    $(".sec_leadmagnet_form-loading").show();

    $(".form-group").removeClass("has-error");
    $(".help-block").remove();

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
              $(".sec_leadmagnet_form-loading").hide();
              if (!data.inputstatus) {
                if (data.inputerrors.name) {
                  $("#name-group").addClass("has-error");
                  $("#name-group").append(
                    '<div class="help-block">' +
                      data.inputerrors.name +
                      "</div>"
                  );
                }

                if (data.inputerrors.whatsapp) {
                  $("#whatsapp-group").addClass("has-error");
                  $("#whatsapp-group").append(
                    '<div class="help-block">' +
                      data.inputerrors.whatsapp +
                      "</div>"
                  );
                }

                if (data.inputerrors.email) {
                  $("#email-group").addClass("has-error");
                  $("#email-group").append(
                    '<div class="help-block">' +
                      data.inputerrors.email +
                      "</div>"
                  );
                }
              } else {
                if (data.emailerror){
                   $(".sec_leadmagnet_form-loading").hide();
                   $("#sec_leadmagnet_form-statusmsg").html(
                      '<div class="alert alert-danger">' + data.emailerror +'</div>'
                     );
                   setTimeout(function () {
                     $("#sec_leadmagnet_form-statusmsg").html("");
                     }, 10000);
                } else {
                     $("#contactForm")[0].reset();
                     $("#sec_leadmagnet_form-statusmsg").html(
                       '<div class="alert alert-success">' +
                        data.emailstatus +
                       "</div>"
                       );
                     setTimeout(function () {
                       $("#sec_leadmagnet_form-statusmsg").html("");
                       }, 10000);
                //   $("#sec_leadmagnet_form-statusmsg").html('<div class="alert alert-success">' + data.inputstatus + ' - ' + data.recaptchastatus +  ' - ' + data.emailstatus + "</div>");
                }

              }
            })
            .fail(function (data) {
              $(".sec_leadmagnet_form-loading").hide();
              $("#sec_leadmagnet_form-statusmsg").html(
                '<div class="alert alert-danger">Servidor não respondeu! Tente novamente mais tarde.</div>'
              );
              setTimeout(function () {
                  $("#sec_leadmagnet_form-statusmsg").html("");
                }, 10000);
            });
        });
    });
  });
});
