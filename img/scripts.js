// Scripts CP! V5
$.ajaxSetup({ cache: false });
var lS = window.localStorage !== "undefined";
lS.isSupported = !!lS;

$(document).ready(function () {
  follow_init(); // para el boton de seguir
  shout.init();
  $(".custom-check").checkBox();
  $("#header .navitem.useritem").hover(
    function () {
      if ($("#compose-box").hasClass("noHideForce")) return false;
      $(this).addClass("try-hover");
      setTimeout(function () {
        if ($(".navitem.useritem.try-hover").length) {
          $(".navitem").removeClass("active");
          $(".navpanel").hide();
          $(".navitem.useritem")
            .removeClass("try-hover")
            .addClass("hover")
            .children("ul")
            .show();
        }
      }, 100);
    },
    function () {
      $(this).removeClass("try-hover hover").children("ul").hide();
    }
  );
  $("div.time-tops-filter").hover(
    function () {
      $(this).children("ul.time-box").show();
    },
    function () {
      $(this).children("ul.time-box").hide();
    }
  );
  $(window).scroll(function () {
    if (window.pageYOffset >= 800) $("#scroll-up:not(:visible)").fadeIn();
    else $("#scroll-up:visible").fadeOut();
  });
  $("#scroll-up").click(function () {
    scrollTo(0, 0);
  });
  $(".searchq").bind("keyup", function () {
    var obj = this;
    $(".searchq").each(function () {
      if (this != obj) $(this).val($(obj).val());
    });
  });
  $("#paises-lista > li > a").click(function () {
    var country = $(this).data("country");
    if (country == "global") eraseCookie("country");
    else createCookie("country", country, 30);
    document.location.reload();
  });
  $(".post-revision")
    .attr("title", "En revisi&oacute;n por acumulaci&oacute;n de denuncias")
    .tipsy({ gravity: "w", opacity: 1 });
  $(".deleted-post")
    .attr("title", "Post borrado")
    .tipsy({ gravity: "w", opacity: 1 });
  if (isLogged) {
    $("body").click(function (e) {
      if (!$(e.target).closest(".nohide").length) {
        $(".navitem").not(".noHideForce").removeClass("active");
        $(".navpanel").not(".noHideForce").hide();
      }
    });
  } else {
    $(".require-login")
      .removeAttr("href")
      .removeAttr("onclick")
      .unbind("click")
      .bind("click", function () {
        var obj = this;
        $(".tooltip-anonimo").show().position({
          my: "left top",
          at: "left bottom",
          of: obj,
          offset: "-13 5",
          collision: "flip",
        });
        var className = ["at"],
          rel = $(obj).offset(),
          self = $(".tooltip-anonimo").offset();
        if (rel.top <= self.top - 5) className.push("bottom");
        else className.push("top");
        if (rel.left <= self.left + 14) className.push("right");
        else className.push("left");
        $(".tooltip-anonimo")
          .removeClass(
            "at-bottom-right at-bottom-left at-top-right at-top-left"
          )
          .addClass(className.join("-"));
        $(".tooltip-anonimo").data("rel", $(obj));
      });
  }
  $(".hovercard").tooltip({ offset: [0, 10], content: Hovercard.callback });
  $("div.tooltip-c div.view-more a").live("click", function () {
    $(this)
      .closest(".tooltip-c.compact")
      .hide()
      .next(".tooltip-c.extended")
      .show();
  });
  $(".hastipsy").tipsy({ gravity: "s", opacity: 1 });
  $(".hastipsy-e").tipsy({ gravity: "e", opacity: 1 });
  $(".hastipsy-w").tipsy({ gravity: "w", opacity: 1 });
  $("#markItUp").markItUp(mySettings);
  $("#body_comm").markItUp(mySettings_comm);
  $(".autogrow").autoResize();
  $("#emoticonsList a").click(function () {
    $.markItUp({
      replaceWith: " " + ($(this).data("smile") || $(this).attr("smile")) + " ",
    });
  });
  $("body").click(function () {
    $("#emoticonsList").hide();
  });
  /* expandOnClick para los shouts */
  $("#comments.in-shout .comment-content > img, .expandOnClick").live(
    "click",
    function () {
      var originalWidth = $(this).css("width");
      $(this).css({ maxWidth: "520px", maxHeight: "600px" });
      if (!$(this).hasClass("expandOnClick")) {
        $(this).css("cursor", "default");
      }
      if ($(this).css("width") != originalWidth) {
        return false;
      }
    }
  );

  // shout activity
  $(".action-activity").live("click", function () {
    var list = $(this).closest(".shout-footer").next(".list");
    if (list.is(":visible")) {
      list.hide();
    } else {
      if (!list.children(".list-element").length) {
        var parentObject = $(this).closest(".s-action-list");
        list.children(".emptyData").hide();
        getShoutActivity(list, parentObject.attr("data-id"), 1);
      } else {
        list.show();
      }
    }
  });

  // shout activity see more
  $(".activity-see-more").live("click", function (event) {
    event.preventDefault();
    var button = $(this),
      spinner = $(this).next(".activity-spinner"),
      list = button.parent(),
      page = +button.attr("page"),
      parentObject = list.prev().children(".s-action-list");
    button.hide();
    spinner.show();
    getShoutActivity(list, parentObject.attr("data-id"), page + 1);
    button.attr("page", page + 1);
  });

  // shout hide & unfollow
  $(".s-action-list .select-list li > a.feed-hide").click(function () {
    shout.hide(
      $(this).parents("ul.s-action-list").data("shout"),
      $(this).hasClass("feed-unfollow")
    );
  });

  // limit textarea
  $("input.sizeLimit, textarea.sizeLimit").sizeLimit({
    size: 255,
    sizeShow: 200,
  });

  // para los nicks largos ¬¬
  $(".textlimit").textlimit({ suffix: "..." });
});
//shouts
function getShoutActivity(list, shoutId, page) {
  var data = {
    id: shoutId,
    page: !page ? 1 : page,
  };
  list.css("paddingBottom", "30px").show().children(".activity-spinner").show();
  list.children(".activity-see-more").hide();
  ajax("shout", "activity", data, {
    success: function (shouts) {
      shouts = shouts.data;
      list.css("paddingBottom", "0").children(".activity-spinner").hide();
      var len = shouts.length;
      if (len > 0) {
        var html = "";
        for (i = 0; i < len; ++i) {
          html += tmpl("action_log_item", shouts[i]);
        }
        list.append(html).show();
        if (len == 50) {
          list.css("paddingBottom", "30px");
          list.children(".activity-see-more").show();
        } else {
          list.css("paddingBottom", "0px");
          list.children(".activity-spinner").hide();
        }
      } else {
        list.css("paddingBottom", "0px");
        list.children(".activity-see-more").hide();
        list.children(".emptyData").show();
      }
    },
    error: function (data) {
      mydialog.alert(data, "Error");
    },
  });
}
// funciones
function update_last_comments(cat, group) {
  $("#lastCommentsBox" + (group ? "-data" : "")).css("opacity", 0.4);
  $.get(
    global_data.url + "/ajax/" + (group ? "group-" : "") + "lastcomments.php",
    "gc=" + cat + "&group=" + (group && group !== true ? group : ""),
    function (t) {
      $("#lastCommentsBox" + (group ? "-data" : ""))
        .html(t)
        .css("opacity", 1);
    }
  );
}

/* ajax */
function ajax(object, action, data, callback) {
  callback = $.extend(
    {
      success: function () {},
      error: function () {},
      complete: function () {},
    },
    callback || {}
  );
  data.key = global_data.user_key;
  $.ajax({
    type: "post",
    url: global_data.url + "/ajax/" + object + "/" + action,
    data: data,
    dataType: "json",
    success: function (r) {
      r.status = parseInt(r.status);
      if (r.status == 1) {
        callback.success(r);
      } else {
        callback.error(r);
      }
    },
    error: callback.error,
    complete: callback.complete,
  });
}

// compatibilidad
function addEm(code) {
  $.markItUp({ replaceWith: " :" + code + ": " });
}

function nTopsTabs(parent, tab, callerid) {
  if ($("#" + tab).css("display") == "block") return;
  $("#" + parent + " > div > div.time-tops-filter > span").html(
    $("#" + callerid).html()
  );
  $("#" + parent + "-filter > li > a.active").removeClass("active");
  $("#" + parent + "-filter > li > a." + tab).addClass("active");
  $("#" + parent + "-filter").hide();
  $("#" + parent + " > div.list:visible").hide();
  $("#" + tab).show();
}
function nviewmore_authorprofile(showmore) {
  if (showmore) {
    $("#post-author-box > .author > .view-more-content").show();
    $("#post-author-box > .read-more > .show-more").hide();
    $("#post-author-box > .read-more > .show-less").show();
  } else {
    $("#post-author-box > .author > .view-more-content").hide();
    $("#post-author-box > .read-more > .show-more").show();
    $("#post-author-box > .read-more > .show-less").hide();
  }
}

function follow_init() {
  var what = { post: 1, user: 2, group: 3, group_post: 4, shout: 5 };
  $("a.btn.g.not-following").click(function () {
    $(this).hide().next().show();
    var act = $(this).attr("obj"),
      who = $(this).attr("objid");
    if (!(act in what)) {
      return false;
    }
    // &follow=(1|2) -> 1: seguir, 2: dejar de seguir
    $.get(
      global_data.url + "/ajax/follow.php",
      "what=" + what[act] + "&who=" + who + "&follow=1" + uid,
      function (a) {
        if (a != "1") {
          mydialog.alert(a, "Error");
        }
      }
    );
  });
  $("a.btn.v.following").bind("mouseenter", function () {
    $(this).hide().siblings("a.btn.r").show();
  });
  $("a.btn.r.unfollowing")
    .click(function () {
      $("a.btn", $(this).parent()).hide();
      $(this).siblings("a.btn.g").show();
      var act = $(this).attr("obj"),
        who = $(this).attr("objid");
      if (!(act in what)) {
        return false;
      }
      $.get(
        global_data.url + "/ajax/follow.php",
        "what=" + what[act] + "&who=" + who + "&follow=2" + uid,
        function (a) {
          if (a != "1") {
            mydialog.alert(a, "Error");
          }
        }
      );
    })
    .bind("mouseout", function () {
      if ($(this).is(":visible")) $(this).hide().siblings("a.btn.v").show();
    });
  $(".follow-shout .follow-button-text")
    .click(function () {
      if ($(this).hasClass("just-clicked")) {
        return false;
      }
      $(this)
        .hide()
        .siblings()
        .hide()
        .end()
        .siblings(".following-button-text")
        .show();
      $.get(
        global_data.url + "/ajax/follow.php",
        "what=5&who=" +
          $(this).parents("a.follow-shout").data("id") +
          "&follow=1" +
          uid,
        function (a) {
          if (a != "1") {
            mydialog.alert(a, "Error", location.reload);
            return false;
          }
        }
      );
    })
    .siblings(".following-button-text")
    .bind("mouseenter", function () {
      $(this).hide().siblings(".unfollow-button-text").show();
    })
    .siblings(".unfollow-button-text")
    .bind("mouseout", function () {
      if ($(this).is(":visible"))
        $(this).hide().siblings(".following-button-text").show();
    })
    .click(function () {
      $("span", $(this).parent()).hide();
      $(this).hide().siblings(".follow-button-text").show();
      $.get(
        global_data.url + "/ajax/follow.php",
        "what=5&who=" +
          $(this).parents("a.follow-shout").data("id") +
          "&follow=2" +
          uid,
        function (a) {
          if (a != "1") {
            mydialog.alert(a, "Error", location.reload);
            return false;
          }
        }
      );
    });
}

function buser(id, desblock, step) {
  if (!desblock && !step) {
    $("<div />")
      .html("&iquest;Seguro que deseas bloquear a este usuario?")
      .attr("id", "buser-result")
      .dialog(nDialog_cfg, {
        title: "Bloquear usuario",
        buttons: [
          {
            text: "SI",
            class: "ui-button-negative floatL",
            click: function () {
              buser(id, false, 2);
              $(this).dialog("close");
            },
          },
          {
            text: "NO",
            class: "ui-state-default floatR",
            click: function () {
              $(this).dialog("close");
            },
          },
        ],
      });
    return;
  }
  $.get(
    global_data.url + "/ajax/buser.php",
    "sa=" + (desblock ? "2" : "1") + "&id=" + id + uid,
    function (a) {
      if (a != "1") {
        mydialog.alert(a, "Error");
        return;
      }
    }
  );
}

function profile_filter(t, i) {
  var n = i ? profile_last_act : "";
  $.ajax({
    type: "GET",
    url: global_data.url + "/Pages/profile_activity.php",
    data:
      "type=" +
      t +
      "&id=" +
      n +
      "&user=" +
      profile_current_user +
      "&a=1&head=" +
      (i ? profile_act_date : 0),
    success: function (t) {
      $("#last-activity-view-more").remove();
      $("#last-activity-container").html(
        n == "" ? t : $("#last-activity-container").html() + t
      );
    },
  });
}

function profile_delete_act(act, el) {
  $.get(
    global_data.url + "/ajax/delete-act.php",
    "act=" + act + uid,
    function (a) {
      if (a != "1") {
        mydialog.alert(a, "Error");
        return false;
      }
      $(el)
        .parent()
        .parent()
        .fadeOut("normal", function () {
          if (!$(this).siblings("div").length) {
            var datesep = $(this).parent();
            $(this).remove();
            $($(this).parent())
              .delay(700)
              .fadeOut("slow", function () {
                $(this).remove();
              });
          } else {
            $(this).remove();
          }
        });
    }
  );
}

function error_avatar(obj) {
  obj.src = global_data.url + "/img/avatar.gif";
}

/* funciones de posts */
function vote_post(p, g) {
  if (
    (!g && !global_data.postid) ||
    (g && !global_data.pid) ||
    (!g && $(".post-points").hasClass("ui-state-disabled")) ||
    (g && $(".vote-group-post").hasClass("ui-state-disabled"))
  ) {
    return;
  }
  $(".post-points").addClass("ui-state-disabled");
  $.get(
    global_data.url + "/ajax/" + (g ? "groups-" : "") + "vote.php",
    "id=" +
      (g ? global_data.pid : global_data.postid) +
      "&" +
      (g ? "a" : "p") +
      "=" +
      p +
      uid,
    function (a) {
      if (!g) {
        var cw = $("#point-bar").width();
        $("#point-bar").css("width", cw);
        $("#point-bar > ul").hide();
        if ($(".masdiez").length) {
          $(".masdiez").remove();
        }
        if (a.substring(0, 2) == "ER") {
          $(".post-points").removeClass("ui-state-disabled");
          $("#points-text").addClass("error").html(a.substring(3)).show();
          return;
        }
        $(".post-points").removeClass("ui-state-disabled");
        $("#points-text").addClass("success").html(a.substring(3)).show();
        $("#post-data-stats .total-points span.tp").html(
          number_format(
            parseInt(
              $("#post-data-stats .total-points span.tp")
                .text()
                .replace(/\./g, "")
            ) + p,
            0,
            ",",
            "."
          )
        );
      } else {
        if (a != "1") {
          mydialog.alert(a, "Error");
          return;
        }
        $(".vote-group-post").addClass("ui-state-disabled");
        $(
          '.vote-group-post[data-amount="' + (p == 1 ? "1" : "-1") + '"]'
        ).addClass("ui-button-" + (p == 1 ? "positive" : "negative"));
        var obj = $(".votes-count").children("span"),
          n = parseInt(obj.text()) + (p == 1 ? 1 : -1);
        obj
          .removeClass("positive negative")
          .addClass(n >= 0 ? "positive" : "negative")
          .html(n);
      }
    }
  );
}
function add_favorite(obj, g) {
  if (!global_data.postid) {
    return;
  }
  if (obj.hasClass("ui-state-disabled")) {
    return;
  }
  obj.addClass("ui-button-positive ui-state-disabled");
  $("#pfavs").html(parseInt($("#pfavs").data("val")) + 1);
  $.get(
    global_data.url + "/ajax/" + (g ? "group-" : "") + "addfavorites.php",
    "id=" + global_data.postid + uid,
    function (a) {
      if (a != "1") {
        mydialog.alert(a, "Error");
      }
    }
  );
}

function recommend_post(id, s, t) {
  if (!t) {
    var t = 1;
  }
  if (!s) {
    mydialog.confirm(
      "&iquest;Quieres recomendar est" +
        (t == 1 ? "e post" : t == 2 ? "e tema" : "a comunidad") +
        " a tus seguidores?",
      "Recomendar " + (t == 1 ? "post" : t == 2 ? "tema" : "comunidad"),
      function () {
        recommend_post(id, true, t);
      }
    );
    return false;
  }
  $.get(
    global_data.url +
      "/ajax/recommend" +
      (t == 2 ? "_group_post" : t == 3 ? "_group" : "") +
      ".php",
    "p=" + id + uid,
    function (a) {
      if (t != "1") {
        mydialog.alert(a, "Error");
        return false;
      }
      $("li.t-big .number-share-t").html(
        number_format(
          parseInt($("li.t-big .number-share-t").html()) + 1,
          ".",
          ".",
          "."
        )
      );
    }
  );
}

function flag_post(id, step) {
  if (step) {
    $(".flagPost-dialog").dialog("close");
    var data = $("#flag-post-form").serialize();
    $.get(
      global_data.url + "/ajax/flag-post.php",
      data + "&submit=1",
      function (a) {
        mydialog.alert(
          a == "1" ? "Post denunciado correctamente. Gracias! :)" : a,
          a == "1" ? "Denunciar post" : "Ops!",
          function () {
            document.location.reload();
          }
        );
      }
    );
    return;
  }
  $.ajax({
    type: "GET",
    url: global_data.url + "/ajax/flag-post.php",
    data: "id=" + id,
    success: function (h) {
      $("#action-dialogs .flagPost-dialog").html(h);
      nDialog_cfg.width = 450;
      $("#action-dialogs .flagPost-dialog").dialog(nDialog_cfg);
      $(".flagPost-dialog").dialog("option", "buttons", [
        {
          text: "Aceptar",
          class: "ui-button-positive box-shadow-soft floatL",
          click: function () {
            $("#flag-post-form").submit();
            $(this).dialog("close");
          },
        },
        {
          text: "Cancelar",
          class: "ui-button-cancel floatR",
          click: function () {
            $(this).dialog("close");
          },
        },
      ]);
      $(".flagPost-dialog").dialog("open");
    },
  });
}

// vars
var mydialog = {
  // back compability
  error_500: function (fn) {
    var buttons = {};
    buttons["Reintentar"] = function () {
      $(this).dialog("close").remove();
      return eval(fn);
    };
    buttons["Cancelar"] = function () {
      $(this).dialog("close").remove();
    };
    $(
      "<div><p>Ocurri&oacute; un error al procesar lo solicitado</p></div>"
    ).dialog({
      modal: true,
      resizable: false,
      title: "Ops",
      buttons: buttons,
    });
  },
  alert: function (str, title, callback) {
    if (typeof title == "undefined") title = "Oops!";
    if (typeof callback == "undefined") callback = function () {};
    var buttons = {};
    buttons["Aceptar"] = function () {
      $(this).dialog("close").remove();
      callback();
    };
    $("<div><p>" + str + "</p></div>").dialog({
      modal: true,
      resizable: false,
      title: title,
      buttons: buttons,
    });
  },
  confirm: function (str, title, callback, callbackCancel) {
    $("<div><p>" + str + "</p></div>").dialog({
      modal: true,
      resizable: false,
      title: title,
      buttons: [
        {
          text: "Aceptar",
          class: "ui-button-positive floatL",
          click: function () {
            callback();
            $(this).dialog("close").remove();
          },
        },
        {
          text: "Cancelar",
          class: "ui-button-negative floatR",
          click: function () {
            $(this).dialog("close").remove();
          },
        },
      ],
    });
  },
};
/* Funciones de login */
var login = {
  helper: {
    nick: "Ingresa tu nombre de usuario o el e-mail de tu cuenta",
    pass: "Ingresa tu contrase&ntilde;a",
  },
  help: function (el, name) {
    if (typeof name === "undefined") name = false;

    //Oculto cualquier otro que pueda ser visible
    $(el).find(".helper").hide();

    if (name) {
      var input = $(el).find('input[name="' + name + '"]');
      $(input).removeClass("ui-state-incorrect ui-state-correct");
      $(input)
        .next(".helper")
        .addClass("gris")
        .show()
        .find("p")
        .html(this.helper[name]);
    }
  },

  error: function (el, connect, message) {
    /* Muestra mensaje de error
            el[object] = Formulario
            connect[mixed] = false -> Formulario interno
                                             string -> Nombre del servicio utilizado (ej. facebook)
            message[string] = Mensaje de error a mostrar
            return[void]
        */
    $(el).find(".error").hide();

    if (connect) {
      $(el)
        .find("." + connect + "-connect .error")
        .html(message)
        .show();
    } else {
      $(el).children(".error").html(message).show();
    }
  },

  errorHide: function (el) {
    /* Oculta mensaje de error (si es que hay)
            el[object] = Formulario
            return[void]
        */
    $(el).find(".error").slideUp();
  },

  showSuspendido: function (el, data) {
    /* Si la cuenta fue suspendida, muestro mensaje
            el[object] = Formulario
            data[array] = Datos devueltos por el ajax del login
            return[void]
        */
    $(el).html(tmpl("template_login_suspendido", data));

    if (data["fecha_rehabilitacion"] == "")
      $(el).find(".fecha_rehabilitacion").remove();

    //Elimino opcion de login con Facebook
    $(el).find(".social-connect").remove();
  },

  showNoEsMayor: function (el, data) {
    $(el).html(tmpl("template_login_no_es_mayor", data));
  },

  submit: function (el, connect) {
    /* Logea al usuario
            el[object] = Formulario
            connect[mixed] = string -> Se esta haciendo un login mediante un servicio de coneccion (ej. facebook)
                                             false -> Login normal
            return[void]
        */
    if (typeof connect === "undefined") connect = false;

    if (connect) {
      $(el).find('input[name="connect"]').val(connect);
    } else {
      //Compruebo empty
      if ($.trim($(el).find('input[name="nick"]').val()) == "") {
        $(el).find('input[name="nick"]').focus();
        return;
      }
      if ($.trim($(el).find('input[name="pass"]').val()) == "") {
        $(el).find('input[name="pass"]').focus();
        return;
      }
    }

    var self = this;

    //Realizo login
    $(".reg-ct,.reg-sb").css("opacity", 0.25);
    $.ajax({
      type: "GET",
      url: global_data.url + "/ajax/login.php",
      dataType: "json",
      data: $(el).find("input"),
      cache: false,
      success: function (data) {
        switch (parseInt(data["status"])) {
          case 0: //Error
            self.error(el, connect, data["data"]);
            break;
          case 1: //Exito, redirecciono
            /* var h = decodeURIComponent(location.search.split('redirect=')[1]);
                        if(h.indexOf('&') !== -1){
                            h = h.split('&')[0];
                        } */
            location.href = data.data;
            break;
          case 2: //Suspendido
            self.showSuspendido(el, data["data"]);
            break;
          default:
            console.log(data);
            break;
          /* case 3: //Error (Facebook)
                        self.error(el, connect, data['data']);
                        break;
                    case 4: // y no es mayor
                        self.showNoEsMayor(el, data['data']);
                        break; */
        }
      },
      error: function (r) {
        //No tiene conexion
        if (r.status == 404) {
          self.error(
            el,
            connect,
            "Es posible que tu conexion a internet se haya perdido"
          );
        } else {
          self.error(el, connect, "Hubo un error al procesar lo solicitado");
        }
      },
      complete: function (data) {
        if (data["status"] != 1) {
          $(".reg-ct,.reg-sb").css("opacity", 1);
        }
      },
    });
  },
};
$('form[name="login"] input')
  .live("focus", function () {
    login.help($(this).closest("form"), this.name);
  })
  .live("blur", function () {
    login.help($(this).closest("form"));
  });
/* FIN - LOGIN */

var comment = {
  current_page: 1,
  total_pages: 1,
  init: function () {
    $(".hastipsy").tipsy({ gravity: "s" });
    $(".comment-actions ul li a").click(function () {
      var cid = parseInt($(this).parents("ul").data("comment")),
        is_gpc = $(this).parents(".comment").hasClass("answer");
      if ($(this).hasClass("like") || $(this).hasClass("dislike")) {
        comment.vote(
          $(this).hasClass("like") ? 1 : -1,
          cid,
          $(this),
          is_gpc ? "topic" : "post"
        );
      } else if ($(this).hasClass("quote")) {
        comment.quote(
          cid,
          $(this).parents(".comment").hasClass("shout")
            ? "div_shout_reply"
            : false
        );
      } else if ($(this).hasClass("delete")) {
        comment["delete"](cid, is_gpc);
      } else if ($(this).hasClass("desblock") || $(this).hasClass("block")) {
        buser($(this).data("uid"), $(this).hasClass("desblock"));
        var des = $(this).hasClass("desblock");
        $(
          '.comment-actions li[data-type="' + (des ? "" : "des") + 'block"]'
        ).show();
        $(
          '.comment-actions li[data-type="' + (des ? "des" : "") + 'block"]'
        ).hide();
      }
    });
  },
  add: function () {
    var t = $("#body_comm");
    if (!$.trim(t.val())) {
      t.focus();
      return false;
    }
    $.post(
      global_data.url + "/ajax/add-comment.php",
      "id=" +
        global_data.postid +
        "&message=" +
        encodeURIComponent(t.val()) +
        uid,
      function (a) {
        if (a.charAt(0) != "1") {
          $("#errors")
            .html(a.substring(1))
            .dialog(nDialog_cfg, {
              title: "Error",
              buttons: {
                Ok: function () {
                  $(this).dialog("close");
                },
              },
            });
          return;
        }
        var c = a.substring(1);
        $(c).insertBefore("#nc").slideDown("fast");
        comment.init();
        $("#body_comm").val("");
      }
    );
  },
  vote: function (amount, id, e, type) {
    if (amount !== 1 && amount !== -1) {
      alert(":/");
      return false;
    }
    if (
      !$("div#div_cmnt_" + id).length ||
      e.hasClass("ui-state-disabled") ||
      e.children("i.icon").hasClass("hover")
    ) {
      return false;
    }
    var obj = $(
      "#div_cmnt_" +
        id +
        " .comment-text .comment-author .comment-votes-extra-container"
    );
    var pv = obj.attr("data-positive-votes"),
      nv = obj.attr("data-negative-votes"),
      tv = pv - nv;
    if (amount == 1) {
      pv++;
      tv++;
    } else {
      nv++;
      tv--;
    }
    obj
      .removeClass("positivo negativo")
      .addClass(tv >= 0 ? "positivo" : "negativo");
    e.children("i")
      .addClass("hover")
      .parents("li")
      [amount == 1 ? "next" : "prev"]()
      .children("a")
      .addClass("ui-state-disabled")
      .prop("disabled", true);
    obj
      .text((tv >= 0 ? "+" : "") + tv)
      .attr("data-positive-votes", pv)
      .attr("data-negative-votes", nv)
      .attr("data-total-votes", tv)
      .attr("title", "+" + pv + " / -" + nv)
      .show();
    $.get(
      global_data.url + "/ajax/comment-vote.php",
      "id=" + id + "&a=" + amount + "&type=" + type + uid
    );
  },
  quote: function (id, divId) {
    $("#body_comm")
      .val(
        $("#body_comm").val() +
          ($("#body_comm").val() ? "\n" : "") +
          "[quote=" +
          $(
            "#" +
              (divId || "div_cmnt_") +
              id +
              " .comment-text .comment-author a.hovercard"
          ).text() +
          "]" +
          $("#" + (divId || "div_cmnt_") + id + " .quote-comment").html() +
          "[/quote]"
      )
      .focus();
  },
  delete: function (id, g) {
    $.get(
      global_data.url + "/ajax/" + (g ? "group-" : "") + "delete-comment.php",
      "id=" + id + uid,
      function (a) {
        if (a != "1") {
          $("<div />").html(a).dialog(nDialog_cfg, { title: "Error" });
          return;
        }
        $("div#div_cmnt_" + id).slideUp("fast", function () {
          $(this).remove();
        });
      }
    ).error(function () {
      alert("Hubo un error al intentar procesar lo solicitado");
    });
  },
};
// respuestas
var answer = {
  add: function () {
    var t = $("#body_comm");
    if (
      !$.trim(t.val()) ||
      t.val().toLowerCase() == "escribir una respuesta..." ||
      !global_data.pid
    ) {
      t.focus();
      return false;
    }
    $.post(
      global_data.url + "/ajax/group-add-comment.php",
      "id=" +
        global_data.pid +
        "&message=" +
        encodeURIComponent(t.val()) +
        "&group=" +
        global_data.gid +
        "&i=" +
        (last_i + 1) +
        uid,
      function (a) {
        if (a.charAt(0) == "0") {
          $("#myComment-text-box .error").html(a.substring(1));
          return false;
        }
        last_i++;
        $(a.substring(1)).insertBefore("#nc").slideDown();
        t.val("");
        comment.init();
      }
    );
  },
  delete: function (id) {},
};

// Nuevos comentarios

var newComments = {
  init: function (what) {
    $("#main")
      .on("click", "div.new-comment .comm-actions a.action", function () {
        var action = $(this).data("action");
        newComments[action]($(this).closest(".new-comment"), what);
      })
      .on(
        "click",
        "div.new-comment .comm-actions .comm-vote a.vote",
        function () {
          newComments.vote(
            $(this).closest(".new-comment"),
            $(this).hasClass("neg"),
            what
          );
        }
      );
  },

  quote: function (obj) {
    var quote =
        "[quote=" +
        obj.find(".comm-title a.nick").html().substring(1) +
        "]" +
        obj.find(".quote-comment").html() +
        "[/quote]",
      textarea = $("#body_comm");
    textarea.val(textarea.val() + (textarea.val() ? "\n" : "") + quote);
  },

  delete: function (obj, type) {
    var id = obj.data("cid");
    if (type === "shout") {
      ajax(
        "shout",
        "delete-reply",
        { id: id },
        {
          success: function () {
            $(".new-comment[data-cid=" + id + "]").slideUp("fast", function () {
              $(this).remove();
            });
          },
          error: function (data) {
            mydialog.alert(data.data, "Error");
          },
        }
      );
    } else {
      $.get(
        global_data.url +
          "/ajax/" +
          (type === "topic" ? "group-" : "") +
          "delete-comment.php",
        "id=" + id + uid,
        function (a) {
          if (a != "1") {
            mydialog.alert(a, "Error");
            return;
          }
          $(".new-comment[data-cid=" + id + "]").slideUp("fast", function () {
            $(this).remove();
          });
        }
      );
    }
  },

  vote: function (obj, neg, type) {
    var id = obj.data("cid"),
      num = obj.find(".cont .comm-title span.votes"),
      data = num.data(),
      tv = parseInt(num.html()),
      amount;
    data.totalVotes++;
    if (neg) {
      data.negativeVotes++;
      tv--;
      amount = "-1";
    } else {
      data.positiveVotes++;
      tv++;
      amount = "1";
    }
    num
      .html((tv > 0 ? "+" : "") + tv)
      .removeClass("pos neg hide")
      .addClass(tv < 0 ? "neg" : "pos")
      .attr("title", "+" + data.positiveVotes + " / -" + data.negativeVotes);
    $.get(
      global_data.url + "/ajax/comment-vote.php",
      "id=" + id + "&a=" + amount + "&type=" + type + uid,
      function (a) {
        if (a !== "1") mydialog.alert(a, "Error");
      }
    );
  },
};

// shouts
var shout = {
  lastId: 0,
  fetchOffset: 100,
  fetchLock: false,
  last: false,
  current: "",
  subcat: "",
  loadingScript: false /* wait */,
  init: function () {
    $(
      ".shout-footer .s-action-list > div.button-action-s:not(.noClickForce)"
    ).live("click", function () {
      var obj = $(this).children("i.icon");
      shout.act(
        $(this),
        obj.hasClass("favorite")
          ? "fav"
          : obj.hasClass("s-like")
          ? "like"
          : "respam"
      );
      return false;
    });
    $(
      "#comments #comments-content.content-safe .comment.shout .comment-actions ul li a"
    ).click(function () {
      var id = parseInt($(this).parents(".comment-actions").data("shout"));
      if ($(this).hasClass("like") || $(this).hasClass("dislike")) {
        shout.reply.vote($(this).hasClass("like") ? 1 : -1, $(this));
      } else if ($(this).hasClass("quote")) {
        comment.quote(id, "div_shout_reply_");
      } else if ($(this).hasClass("delete")) {
        shout.reply["delete"](id, $(this).parents(".comment.shout"));
      }
    });
    $(".hastipsy").tipsy({ gravity: "s", opacity: 1 });
  },
  act: function (el, type) {
    // el = $(el);
    if (el.hasClass("noclick") || !isLogged) {
      return false;
    }
    el.toggleClass("sum")
      .addClass("noclick")
      .toggleClass("ui-state-disabled")
      .children("i")
      .toggleClass(
        (type == "like" ? "s-like" : type == "fav" ? "favorite" : "respam") +
          "-color"
      );
    var obj = el.children(".action-number").children("span"),
      count = parseInt(obj.html());
    if (el.hasClass("sum")) {
      count++;
    } else {
      count--;
    }
    obj.html(count);
    ajax("shout", type, "id=" + $(el).parents(".s-action-list").data("id"), {
      success: function () {
        $(el).removeClass("noclick");
      },
    });
  },
  mod: function (t, o, step, op) {
    var mt = function () {
      if (!op) {
        op = o.parents(".activity-element");
      }
      op.css("opacity", 0.25);
    };
    var gb = function () {
      if (!op) {
        op = o.parents(".activity-element");
      }
      op.css("opacity", 1);
    };
    switch (t) {
      case "reactivate":
        mt();
        ajax(
          "shout",
          "mod",
          { act: "reactivate", id: o.parent().data("id") },
          {
            success: function (data) {
              gb();
              if (parseInt(data.status) == 1) location.reload();
              else mydialog.alert(data.data, "Error");
            },
          }
        );
        break;
      case "delete":
      case "delete-def":
        if (!step) {
          mydialog.confirm(
            "&iquest;Seguro que deseas borrar este shout" +
              (t == "delete-def" ? " definitivamente" : "") +
              "?" +
              (t == "delete-def"
                ? "<br />Esta acci&oacute;n no puede ser revertida!"
                : ""),
            "Borrar shout",
            function () {
              shout.mod(t, o, 2);
            }
          );
          return;
        }
        mt();
        ajax(
          "shout",
          "mod",
          { act: t, id: o.parent().data("id") },
          {
            success: function (data) {
              if (parseInt(data.status) == 1) {
                location.reload();
              } else {
                mydialog.alert(data.data, "Error");
              }
            },
            complete: function () {
              gb();
            },
          }
        );
        break;
      default:
        mydialog.alert("Acci&oacute;n incorrecta", "Error");
        break;
    }
  },
  follow: function (id, unfollow) {
    // var obj = $('#follow-shout-' + id);
    // obj.children('span').filter((unfollow ? 'follow-button-text' : 'following-button-text')).show().siblings('span').hide();
    // $.get();
  },
  fetchMore: function () {
    if (this.fetchLock || this.last) return false;
    this.fetchLock = true;
    $("#loading-feed").show();
    $.post(
      global_data.url +
        "/Pages/mi.php?sa=" +
        encodeURIComponent(this.current) +
        "&t=" +
        encodeURIComponent(this.subcat),
      { lastId: this.lastId },
      function (a) {
        $(".hastipsy").tipsy({ gravity: "s", opacity: 1 });
        shout.fetchLock = false;
        $("#loading-feed").hide();
        if (a) {
          $("#newsfeed").append(a);
        } else {
          shout.last = true;
        }
      }
    );
  },
  reply: {
    add: function (t, rc) {
      if (!global_data.shoutid || !isLogged) {
        return false;
      }
      if (!t || !$.trim(t.val())) {
        t.focus();
        return false;
      }
      var e = $("#myComment-text-box");
      e.children(".loading-icon").show();
      $.ajax({
        type: "POST",
        url: global_data.url + "/ajax/shout/comment",
        data: {
          id: global_data.shoutid,
          body: t.val(),
          recaptcha_response_field: $("#recaptcha_response_field").val(),
          recaptcha_challenge_field: $("#recaptcha_challenge_field").val(),
        },
        success: function (a) {
          e.children(".loading-icon").hide();
          var r = parseInt(a.charAt(0)); // sin esto no va
          if (r == 0) {
            e.children(".error-text").html(a.substring(1));
          } else if (r == 1) {
            $("#comments-content").append(a.substring(1));
            $("#comments-content .comment.shout.new")
              .slideDown()
              .removeClass("new");
            if ($(".comments-empty").length) {
              $(".comments-empty").slideUp();
            }
            t.val("");
            shout.init();
            if (rc) {
              $("#myComment-text-box")
                .slideDown()
                .siblings(".recaptcha")
                .slideUp();
            }
          } else {
            $("#myComment-text-box")
              .slideUp()
              .siblings(".recaptcha")
              .slideDown();
            $.getScript(
              "https://www.google.com/recaptcha/api/js/recaptcha_ajax.js",
              function () {
                Recaptcha.create(
                  a.substring(1),
                  document.getElementById("recaptcha"),
                  {
                    lang: "es",
                    tabindex: 2,
                    theme: "custom",
                    custom_theme_widget: "recaptcha",
                    callback: Recaptcha.focus_response_field,
                  }
                );
              }
            );
          }
        },
        error: function () {
          e.children(".error-text").html(
            "Hubo un error al intentar procesar lo solicitado"
          );
        },
      });
    },
    vote: function (amount, o) {
      /* type, object[this] */
      if (
        o.hasClass("ui-state-disabled") ||
        o.children("i.icon").hasClass("hover")
      )
        return;
      var id = o.closest(".comment-actions").data("shout");
      var obj = $(
        "#div_shout_reply_" +
          id +
          " .comment-text .comment-author .comment-votes-extra-container"
      );
      var pv = obj.attr("data-positive-votes"),
        nv = obj.attr("data-negative-votes"),
        tv = pv - nv;
      if (amount == 1) {
        pv++;
        tv++;
      } else {
        nv++;
        tv--;
      }
      obj
        .removeClass("positivo negativo")
        .addClass(tv >= 0 ? "positivo" : "negativo");
      o.children("i")
        .addClass("hover")
        .parents("li")
        [amount == 1 ? "next" : "prev"]()
        .children("a")
        .addClass("ui-state-disabled")
        .prop("disabled", true);
      obj
        .text((tv >= 0 ? "+" : "") + tv)
        .attr("data-positive-votes", pv)
        .attr("data-negative-votes", nv)
        .attr("data-total-votes", tv)
        .attr("title", "+" + pv + " / -" + nv)
        .show();
      $.get(
        global_data.url + "/ajax/comment-vote.php",
        "id=" + id + "&a=" + amount + "&type=shout" + uid
      );
    },
    delete: function (id, o) {
      /* id, object[this] */
      if (!isLogged) {
        return false;
      }
      o.css("opacity", 0.25);
      ajax(
        "shout",
        "delete-reply",
        { id: id },
        {
          success: function () {
            o.slideUp("fast");
          },
          complete: function () {
            o.css("opacity", 1);
          },
          error: function (data) {
            mydialog.alert(data.data, "Error");
          },
        }
      );
    },
  },
  toggleCompose: function (url) {
    /* Abre/Cierra box de creacion de shout rapido
            url[string] = URL del script mi.js
            return[void]
        */
    if ($("#compose-box").hasClass("noHideForce")) return false;

    $(".navitem").removeClass("active");
    $(".navpanel").hide();

    $("#compose-navitem").toggleClass("active");
    $("#compose-box").toggle();

    if (typeof url !== "undefined") this.loadScript(url);
  },
  loadScript: function (url) {
    /* Carga script mi.js y lo inicializa
            url[string]
            return[void]
        */
    if (this.loadingScript) return;

    if (typeof mi === "undefined") {
      this.loadingScript = true;
      $.ajax({
        url: url,
        cache: true,
        dataType: "script",
        crossDomain: true,
        success: function () {
          //Solo cargo Uploadify cuando se utiliza el host que ya acordamos
          // if($('.my-shout-attach-image').length)
          // mi.initUploadfy();
        },
        complete: function () {
          this.loadingScript = false;
        },
      });
    } else {
      //Solo cargo Uploadify cuando se utiliza el host que ya acordamos
      // if($('.my-shout-attach-image').length)
      // mi.initUploadfy();
    }
  },
  hide: function (id, unfollow) {
    var obj = $("#div_shout_" + id);
    if (!obj.length) return false;
    obj.fadeOut("fast");
    ajax(
      "shout",
      "hide",
      { id: id, unfollow: unfollow ? "1" : "0" },
      {
        error: function (data) {
          obj.fadeIn("fast");
          mydialog.alert(data.data, "Error");
        },
      }
    );
  },
};

var notis = {
  is_show: false,
  cache: false,
  print: function (a) {
    $("#notifications-box").show();
    $("#notifications-list").html(a);
    $("#notifications-list a[title]").tipsy({ gravity: "s" });
  },
  show: function () {
    if (this.is_show) {
      this.hide();
      return false;
    }
    pm.hide();
    $("#notifications-navitem").addClass("active").children(".bubble").remove();
    if (this.cache) {
      this.print(this.cache);
      return;
    }
    $("#notifications-navitem")
      .children("i.icon.notifications")
      .addClass("loading-icon");
    $.get(global_data.url + "/ajax/notifications.php", function (a) {
      $("#notifications-navitem")
        .children("i.icon.notifications")
        .removeClass("loading-icon");
      notis.print(a);
      notis.cache = a;
    });
  },
  hide: function () {
    $("#notifications-navitem").removeClass("active");
    $("#notifications-box").hide();
  },
};

// Favoritos
var favs = {
  done: false,
  show: function () {
    if ($("#favorites-box:visible").length) {
      $("#favorites-box").hide();
    } else {
      $(".navitem").removeClass("active");
      $(".navpanel").hide();
      $("#favorites-navitem").addClass("active");
      $("#favorites-box").show();
    }
  },
  open: function () {
    if ($("#compose-box").hasClass("noHideForce")) return false;
    $(".navitem").removeClass("active");
    if (this.done) {
      // ya tenemos la data, mostrar o ocultar // U ocultar, no "o ocultar", escribe bien en los comentarios al menos, pichoncito o quien seas ._.
      this.show();
    } else {
      $("#favorites-navitem").children("i").addClass("loading-icon");
      var self = this;
      ajax(
        "favorites",
        "last",
        {},
        {
          success: function (r) {
            $("#favorites-navitem").children("i").removeClass("loading-icon");
            $("#favorites-list").html(
              r.data /*tmpl("lastfavorites_tmpl", {data: r.data})*/
            );
            self.done = true;
            self.show();
          },
        }
      );
    }
  },
};

/* Mensajes */
var pm = {
  cache: {},
  retry: Array(),

  ajax: function (param, cb, obj) {
    if (obj && obj.hasClass("loading-icon")) {
      return;
    }
    pm.retry.push(param);
    pm.retry.push(cb);
    ajax("pm", "last", param.join("&"), {
      success: function (r) {
        if (r.status == 1) {
          if (obj) {
            obj.removeClass("loading-icon");
          }
          cb(r.data);
        } else {
          obj.removeClass("loading-icon");
          cb(r.data);
        }
      },
    });
  },
  last: function () {
    if ($("#compose-box").hasClass("noHideForce")) return false;

    var c = parseInt($("#mensajes-navitem > .bubble > a > span").html());
    if ($("#mensajes-box").css("display") != "none") {
      $("#mensajes-box").hide();
      $("#mensajes-navitem").removeClass("active");
    } else {
      if (
        ($("#mensajes-box").css("display") == "none" && c > 0) ||
        typeof pm.cache.last == "undefined"
      ) {
        $("#mensajes-navitem").children("i").addClass("loading-icon");
        $(".navitem").removeClass("active");
        $("#mensajes-navitem").addClass("active");
        pm.ajax(
          Array("action=last"),
          function (data) {
            pm.cache.last = data;
            $("#mensajes-navitem").children(".bubble").remove();
            pm.show();
          },
          $("#mensajes-navitem")
        );
      } else {
        pm.show();
      }
    }
  },
  show: function () {
    if (typeof pm.cache.last != "undefined") {
      $(".navitem").removeClass("active");
      $(".navpanel").hide();
      $("#mensajes-navitem")
        .addClass("active")
        .children("i")
        .removeClass("loading-icon");
      $("#mensajes-list").html(
        tmpl("lastmessages_tmpl", { data: pm.cache.last })
      );
      $("#mensajes-box").show().find("a[title]").tipsy({ gravity: "s" });
    }
  },
  hide: function () {
    $(".navitem").removeClass("active");
    $(".navpanel, #mensajes-list, #mensajes-box").hide();
  },
};
/* Fin mensajes */

var mod = {
  onlyDialog: false,
  ajax: function (params, obj, callback, push, noErrorForce) {
    if (typeof push == "undefined") {
      push = true;
    }
    obj.addClass("ui-state-disabled");
    $.get(
      global_data.url + "/ajax/action-post.php",
      "_=" +
        Math.ceil(Math.random()) +
        "&id=" +
        global_data.postid +
        uid +
        (params ? "&" + params : ""),
      function (a) {
        obj.removeClass("ui-state-disabled");
        if (a != "1" && !noErrorForce) {
          var c = nDialog_cfg;
          c.title = "Error";
          c.resizable = false;
          c.maxHeight = 400;
          $("#mod-alert").html(a).dialog(c).css("max-height", "300px");
          return false;
        }
        if (push) obj.toggleClass("push");
        if (typeof callback == "function") {
          callback(a);
        }
      }
    );
  },
  action_post: function (type, obj, step) {
    if ($(obj).parent("li").hasClass("blockmod")) {
      return false;
    }
    var id = global_data.postid,
      parent = $(obj).parents(".check");
    switch (type) {
      case "stick":
        this.ajax(
          "sa=stick&ft=" + (parent.hasClass("push") ? "1" : "2") + "&end=0",
          parent
        );
        break;
      case "comments":
      case "buries":
        this.ajax(
          "sa=" +
            type +
            "&" +
            type +
            "=" +
            (parent.hasClass("push") ? "1" : "0"),
          parent
        );
        break;
      case "mod-history":
        this.ajax(
          "sa=mod-history",
          parent,
          function (a) {
            var c = nDialog_cfg;
            c.title = "Historial de moderaci&oacute;n";
            c.width = "auto";
            c.maxHeight = 300;
            $("#mod-alert").html(a).dialog(c).css("max-height", "300px");
          },
          false,
          true
        );
        break;
      case "cat":
        this.ajax("sa=cat&cid=" + $(obj).val(), $(obj).parent());
        break;
      case "delete":
        if (!step) {
          $("#mod-alert")
            .html("&iquest;Seguro que quieres borrar este post?")
            .dialog(nDialog_cfg, {
              title: "Borrar post",
              draggable: true,
              buttons: [
                {
                  text: "SI",
                  class: "ui-button-negative floatL",
                  click: function () {
                    mod.action_post("delete", obj, 2);
                  },
                },
                {
                  text: "NO",
                  class: "ui-state-default floatR",
                  click: function () {
                    $(this).dialog("close");
                  },
                },
              ],
            });
          return;
        } else if (step == 2) {
          $("#mod-alert")
            .html($("#delete-post").html())
            .dialog(nDialog_cfg, {
              title: "Borrar post",
              width: cdp && global_data.uid != global_data.pauthor ? 500 : 300,
              buttons: [
                {
                  text: "Borrar post",
                  class: "ui-button-negative floatL",
                  click: function () {
                    mod.action_post("delete", obj, 3);
                  },
                },
                {
                  text: "Cancelar",
                  class: "ui-state-default floatR",
                  click: function () {
                    $(this).dialog("close");
                  },
                },
              ],
            });
          return;
        }
        this.ajax(
          "sa=delete&def=" +
            ($("#mod-alert input[name=def]").is(":checked") ? "1" : "0") +
            "&draft=" +
            ($('#mod-alert input[name="to_drafts"]').is(":checked")
              ? "1"
              : "0") +
            "&r=" +
            encodeURIComponent($("#mod-alert input[name=reason]").val()),
          $(obj).parent(),
          function (a) {
            if (a != "1") {
              $("#mod-alert").html(a).dialog(nDialog_cfg);
              return false;
            }
            if (obj) $(obj).parent().hide().next().show();
            if (cdp && global_data.uid != global_data.pauthor) {
              $(".warningData.warning-deleted").slideDown();
              $("#mod-alert")
                .html("Post borrado")
                .dialog(nDialog_cfg, {
                  width: 300,
                  buttons: {
                    Ok: function () {
                      $(this).dialog("close");
                    },
                  },
                });
            } else document.location.reload();
          }
        );
        break;
      case "reactivate":
        this.ajax("sa=reactivate", $(obj).parent(), function (a) {
          if (a != "1") {
            $("#mod-alert").html(a).dialog(nDialog_cfg);
            return false;
          }
          $(obj).parent().hide().prev().show();
          $(".warningData.warning-deleted").slideUp();
        });
        break;
    }
  },

  // hecho por ouch01
  massive: function (type, conf) {
    if (type == "delete" && !conf) {
      mydialog.confirm(
        '<strong>Ingresa un motivo de eliminación de los posts:</strong><br /><br /><input type="text" name="dreason" class="ui-corner-all form-input-text box-shadow-soft" required />',
        "Un paso más",
        function () {
          mod.massive("delete", true);
        }
      );
      return;
    }
    var ids = [];
    $("#left-col .box .list .list-element input[type=checkbox]:checked").each(
      function () {
        ids.push($(this).data("pid"));
      }
    );
    var l = ids.length - 1,
      reason =
        type == "delete" && $.trim($("input[name=dreason]").val())
          ? $("input[name=dreason]").val()
          : "";
    if (type == "delete" && !reason) {
      mydialog.alert("Debes ingresar una razón de borrado", "Error");
      return;
    }
    for (var k in ids) {
      $.get(
        global_data.url + "/ajax/action-post.php",
        { sa: type, id: ids[k], r: reason, uid: global_data.uid },
        function (a) {
          if (a != "1") {
            mydialog.alert(a, "Error");
            return false;
          }
          if (k == l) location.reload();
        }
      );
    }
  },
};

var Hovercard = {
  cache: {},
  lock: {},
  callback: function (obj) {
    var uid = $(obj).data("uid"),
      template;
    if (!Hovercard.cache[uid]) {
      template = "";
      if (!Hovercard.lock[uid]) {
        Hovercard.lock[uid] = true;
        $.ajax({
          type: "GET",
          url: global_data.url + "/ajax/hovercard.php",
          data: "id=" + uid,
          dataType: "json",
          success: function (r) {
            if (r.status == 1) {
              template = tmpl("hovercard", r.data);
              $(".hovercard-" + uid).html(template);
              $(".ui-btn").button();
              Hovercard.cache[uid] = template;
              follow_init();
            }
          },
        });
      }
    } else {
      template = Hovercard.cache[uid];
    }
    return (
      '<div class="hovercard-' +
      uid +
      ' tooltip-hovercard">' +
      template +
      "</div>"
    );
  },
};

/* comunidades -few */
var groups = {
  new: {
    togglePermissions: function (obj) {
      obj.siblings(".perms").slideToggle();
      var url = global_data.url + "/img/ngr";
      url += (obj.hasClass("open") ? "s" : "n") + ".gif";
      obj.children("img").attr("src", url);
      obj.toggleClass("open");
    },
    getSubCats: function (id) {
      if (id == -1) {
        $("select[name=subcategoria]")
          .attr("disabled", true)
          .html('<option value="-1">Elegir una subcategor&iacute;a</option>');
        return;
      }
      $.get(
        global_data.url + "/ajax/new-group.php",
        "sa=subcat&id=" + id,
        function (a) {
          if (a.charAt(0) != "1") {
            alert(a);
            return;
          }
          $("select[name=subcategoria]")
            .attr("disabled", false)
            .html(
              '<option value="-1">Elegir una subcategor&iacute;a</option>' +
                a.substring(1)
            );
        }
      );
    },
    checkSn: function (val) {
      val = $.trim(val);
      var error = false;
      if (val.length < 5 || val.length > 32)
        error = "El nombre debe tener entre 5 y 32 caracteres";
      else if (!/^[a-z0-9]+$/gi.test(val))
        error = "El nombre solo admite letras y n&uacute;meros";
      else if (
        $.inArray(val, [
          "crear",
          "cat",
          "buscador",
          "dir",
          "mod-history",
          "mis-comunidades",
        ]) !== -1
      )
        error = "No puedes usar este nombre";
      if (error) {
        $("#shortname").css("color", "red").show().html(error);
        $("input[name=shortname]").focus();
        error = false;
        return;
      }
      $.get(
        global_data.url + "/ajax/new-group.php",
        "sa=check&name=" + val,
        function (a) {
          if (a != "1") {
            $("#shortname").css("color", "red").show().html(a);
            $("input[name=shortname]").focus();
            error = false;
            return;
          }
          $("#shortname")
            .css("color", "green")
            .show()
            .html("Nombre disponible");
        }
      );
    },
  },

  // Unirse a la comunidad
  join: function (id, leave, step) {
    if (!step) {
      mydialog.confirm(
        "&iquest;Seguro que quieres " +
          (leave ? "dejar" : "unirte a") +
          " esta comunidad?<br />" +
          (!leave
            ? "Tu rango ser&aacute;: <strong>" + g_defaultRank + "</strong>"
            : ""),
        (leave ? "Dejar" : "Unirme") + " a la comunidad",
        function () {
          groups.join(id, !!leave, true);
        }
      );
      return;
    }
    $.ajax({
      type: "GET",
      url: global_data.url + "/ajax/groups-ee.php",
      data: "sa=" + (leave ? "leave" : "participate") + "&id=" + id + uid,
      success: function (t) {
        if (t == "1") {
          mydialog.alert(
            (leave ? "Has abandonado" : "Te has unido a") + " esta comunidad.",
            (leave ? "Dejar" : "Unirme") + " a la comunidad",
            function () {
              document.location.reload();
            }
          );
        } else {
          mydialog.alert(
            "Error: " + t,
            (leave ? "Dejar" : "Unirme") + " a la comunidad"
          );
        }
      },
    });
  },

  /* -- Miembros de la comunidad --
        Basado en el js de westwest
    */
  members: {
    list: function (section, group, page) {
      section = section || groups.members.section;
      $.ajax({
        type: "GET",
        url: global_data.url + "/ajax/groups-members-list.php",
        data: "s=" + section + "&group=" + group + "&p=" + page,
        success: function (r) {
          $(".filterBy .floatR .here").removeClass("here");
          $("#gml" + (isNaN(parseInt(section)) ? "1" : section)).addClass(
            "here"
          );
          groups.members.current = section;
          $("#showResult").html(r);
        },
      });
    },
    admin_open: function (user, group) {
      $.ajax({
        type: "GET",
        url: global_data.url + "/ajax/groups-admin-user.php",
        data: "user=" + user + "&group=" + group,
        success: function (a) {
          if (a.charAt(0) != "1") {
            mydialog.alert("Error", a);
            return;
          }
          $(".adminuser-dialog")
            .html(a.substring(1))
            .dialog(nDialog_cfg, {
              title: "Administrar usuario",
              width: 450,
              buttons: [
                {
                  text: "Aceptar",
                  class: "ui-button-positive floatL",
                  click: function () {
                    $("#gauf").submit();
                  },
                },
                {
                  text: "Cancelar",
                  class: "ui-state-default floatR",
                  click: function () {
                    $(this).dialog("close");
                  },
                },
              ],
            });
        },
      });
    },
    admin_check: function (z) {
      var s = $("#r_suspender"),
        h = $("#r_rehabilitar"),
        r = $("#r_rango"),
        d = $("#r_suspender_dias1").is(":checked"),
        i = $("#r_suspender_dias2").is(":checked"),
        c = $("#t_causa").val(),
        w = $("#t_suspender").val(),
        current_rank = $("#s_rango").data("current");
      if (
        (!s.is(":checked") && !h.is(":checked") && !r.is(":checked")) ||
        (s.is(":checked") && r.is(":checked"))
      )
        return false;
      var e = s.is(":checked") ? s : h.is(":checked") ? h : r,
        t = true;
      if (e.attr("id") == "r_suspender") {
        if (
          c == "" ||
          (!d && !i) ||
          (i && (w == "" || w.search(/^[0-9]+$/) == -1))
        )
          t = false;
      } else if (e.attr("id") == "r_rehabilitar") {
        if (c == "") t = false;
      } else {
        if (current_rank == $("#s_rango").val()) t = false;
      }
      if (z) return t;
    },
    admin_submit: function () {
      var f = document.getElementById("gauf");
      if (!this.admin_check(true)) return;
      if (f.r_admin_user[0].id == "r_suspender") {
        var sus = f.r_suspender_dias[0].checked;
      } else {
        var sus = false;
      }
      $.ajax({
        type: "GET",
        url: global_data.url + "/ajax/groups-admin-user.php",
        data:
          "send=1&user=" +
          f.user.value +
          "&group=" +
          f.group.value +
          "&action=" +
          (f.r_admin_user[0].checked
            ? f.r_admin_user[0].id == "r_suspender"
              ? "1"
              : "3"
            : "2") +
          "&rank=" +
          f.s_rango.options[f.s_rango.selectedIndex].value +
          "&permanent=" +
          (sus ? "1" : "0") +
          "&days=" +
          f.i_suspender_dias.value +
          "&reason=" +
          f.causa.value +
          uid,
        success: function (t) {
          $(".adminuser-dialog").dialog("close");
          if (t == "1") {
            var msg;
            if (f.r_admin_user[0].checked) {
              if (f.r_admin_user[0].id == "r_suspender") {
                msg = "Usuario suspendido con &eacute;xito";
              } else {
                msg = "Usuario rehabilitado con &eacute;xito";
              }
            } else {
              msg = "Usuario cambiado de rango con &eacute;xito";
            }
            mydialog.alert(msg, "&Eacute;xito");
          } else {
            mydialog.alert(t, "Error");
          }
        },
      });
    },
  },

  delete: function (id, conf) {
    if (!conf) {
      mydialog.confirm(
        '¿Seguro que eliminar esta comunidad? <strong>Esta acción es irreversible, dejarás a sus miembros huérfanos de su comunidad y sus temas.</strong><br /><br /><strong>Motivo de la eliminación:</strong> <input type="text" class="c_input text-inp ui-corner-all form-input-text box-shadow-soft" name="del_reason" />',
        "Confirmación",
        function () {
          groups.delete(id, true);
        }
      );
      return;
    }
    $.get(
      global_data.url + "/ajax/delete-group.php",
      "id=" + id + uid + "&r=" + $.trim($("input[name=del_reason]").val()),
      function (a) {
        if (a != "1") {
          mydialog.alert(a, "Error");
          return;
        }
        mydialog.alert(
          "La comunidad fue eliminada correctamente. <strong>Que Dios la guarde en su gloria.</strong>",
          "Hecho",
          function () {
            document.location.reload();
          }
        );
      }
    );
  },

  // Moderación temas
  mod: {
    delete: function (id, step, def) {
      if (!step)
        mydialog.confirm(
          "¿Seguro que quieres borrar este tema?" +
            (def ? " <strong>Esta acción no puede revertirse.</strong>" : ""),
          "Confirmación",
          function () {
            groups.mod.delete(id, 1, !!def);
          }
        );
      else if (step === 1)
        mydialog.confirm(
          "Te pregunto de nuevo:<br />¿Seguro que quieres borrar este tema?" +
            (isMod
              ? '<br /><br /><strong>Motivo de eliminación:</strong> <input type="text" class="c_input text-inp ui-corner-all form-input-text box-shadow-soft" name="del_reason" />'
              : ""),
          "Confirmación",
          function () {
            groups.mod.delete(id, true, !!def);
          }
        );
      if (step !== true) return;
      $.get(
        global_data.url + "/ajax/group-action-post.php",
        "id=" +
          id +
          "&sa=d" +
          (!def ? "elete" : "") +
          uid +
          "&r=" +
          $.trim($("input[name=del_reason]").val()),
        function (a) {
          if (a != "1") {
            mydialog.alert(a, "Error");
            return;
          }
          mydialog.alert(
            "El tema fue eliminado correctamente",
            "Hecho",
            function () {
              document.location.reload();
            }
          );
        }
      );
    },

    react: function (id, conf) {
      if (!conf) {
        mydialog.confirm(
          '¿Seguro que quieres reactivar este tema?<br /><br /><strong>Motivo de la reactivación:</strong> <input type="text" class="c_input text-inp ui-corner-all form-input-text box-shadow-soft" name="react_reason" />',
          "Confirmación",
          function () {
            groups.mod.react(id, true);
          }
        );
        return;
      }
      $.get(
        global_data.url + "/ajax/group-action-post.php",
        "id=" +
          id +
          "&sa=r" +
          uid +
          "&r=" +
          $.trim($("input[name=react_reason]").val()),
        function (a) {
          if (a != "1") {
            mydialog.alert(a, "Error");
            return;
          }
          mydialog.alert(
            "El tema fue reactivado correctamente",
            "Hecho",
            function () {
              document.location.reload();
            }
          );
        }
      );
    },

    stick: function (id, unstick, conf) {
      if (!conf) {
        mydialog.confirm(
          "¿Seguro que quieres " + (unstick ? "des" : "") + "fijar este tema?",
          "Confirmación",
          function () {
            groups.mod.stick(id, !!unstick, true);
          }
        );
        return;
      }
      $.get(
        global_data.url + "/ajax/group-action-post.php",
        "id=" + id + "&sa=stick&ft=" + (unstick ? "2" : "1") + uid,
        function (a) {
          if (a != "1") {
            mydialog.alert(a, "Error");
            return;
          }
          mydialog.alert(
            "El tema fue " + (unstick ? "des" : "") + "fijado correctamente",
            "Hecho",
            function () {
              document.location.reload();
            }
          );
        }
      );
    },
  },
};

var nDialog_cfg = {
  autoOpen: true,
  width: 300,
  modal: true,
  resizable: false,
  draggable: true,
  buttons: [
    {
      text: "Aceptar",
      click: function () {
        $(this).dialog("close");
      },
    },
  ],
};

// plugins
function getlang(a) {
  return a;
}
// tipsy
(function ($) {
  $.fn.tipsy = function (options) {
    options = $.extend({}, $.fn.tipsy.defaults, options);
    return this.each(function () {
      var opts = $.fn.tipsy.elementOptions(this, options);
      $(this).hover(
        function () {
          $.data(this, "cancel.tipsy", true);
          var tip = $.data(this, "active.tipsy");
          if (!tip) {
            tip = $('<div class="tipsy"><div class="tipsy-inner"/></div>');
            tip.css({ position: "absolute", zIndex: 100000 });
            $.data(this, "active.tipsy", tip);
          }
          if (
            $(this).attr("title") ||
            typeof $(this).attr("original-title") != "string"
          ) {
            $(this)
              .attr("original-title", $(this).attr("title") || "")
              .removeAttr("title");
          }
          var title;
          if (typeof opts.title == "string") {
            title = $(this).attr(
              opts.title == "title" ? "original-title" : opts.title
            );
          } else if (typeof opts.title == "function") {
            title = opts.title.call(this);
          }
          tip
            .find(".tipsy-inner")
            [opts.html ? "html" : "text"](title || opts.fallback);
          var pos = $.extend({}, $(this).offset(), {
            width: this.offsetWidth,
            height: this.offsetHeight,
          });
          tip.get(0).className = "tipsy";
          tip
            .remove()
            .css({ top: 0, left: 0, visibility: "hidden", display: "block" })
            .appendTo(document.body);
          var actualWidth = tip[0].offsetWidth,
            actualHeight = tip[0].offsetHeight;
          var gravity =
            typeof opts.gravity == "function"
              ? opts.gravity.call(this)
              : opts.gravity;
          switch (gravity.charAt(0)) {
            case "n":
              tip
                .css({
                  top: pos.top + pos.height,
                  left: pos.left + pos.width / 2 - actualWidth / 2,
                })
                .addClass("tipsy-north");
              break;
            case "s":
              tip
                .css({
                  top: pos.top - actualHeight,
                  left: pos.left + pos.width / 2 - actualWidth / 2,
                })
                .addClass("tipsy-south");
              break;
            case "e":
              tip
                .css({
                  top: pos.top + pos.height / 2 - actualHeight / 2,
                  left: pos.left - actualWidth,
                })
                .addClass("tipsy-east");
              break;
            case "w":
              tip
                .css({
                  top: pos.top + pos.height / 2 - actualHeight / 2,
                  left: pos.left + pos.width,
                })
                .addClass("tipsy-west");
              break;
          }
          if (opts.fade) {
            tip
              .css({ opacity: 0, display: "block", visibility: "visible" })
              .animate({ opacity: 0.8 });
          } else {
            tip.css({ visibility: "visible" });
          }
        },
        function () {
          $.data(this, "cancel.tipsy", false);
          var self = this;
          setTimeout(function () {
            if ($.data(this, "cancel.tipsy")) return;
            var tip = $.data(self, "active.tipsy");
            if (opts.fade) {
              tip.stop().fadeOut(function () {
                $(this).remove();
              });
            } else {
              tip.remove();
            }
          }, 100);
        }
      );
    });
  };
  $.fn.tipsy.elementOptions = function (ele, options) {
    return $.metadata ? $.extend({}, options, $(ele).metadata()) : options;
  };
  $.fn.tipsy.defaults = {
    fade: false,
    fallback: "",
    gravity: "n",
    html: false,
    title: "title",
  };
  $.fn.tipsy.autoNS = function () {
    return $(this).offset().top >
      $(document).scrollTop() + $(window).height() / 2
      ? "s"
      : "n";
  };
  $.fn.tipsy.autoWE = function () {
    return $(this).offset().left >
      $(document).scrollLeft() + $(window).width() / 2
      ? "e"
      : "w";
  };
})(jQuery);
// markitup
eval(
  (function (p, a, c, k, e, d) {
    e = function (c) {
      return (
        (c < a ? "" : e(parseInt(c / a))) +
        ((c = c % a) > 35 ? String.fromCharCode(c + 29) : c.toString(36))
      );
    };
    if (!"".replace(/^/, String)) {
      while (c--) {
        d[e(c)] = k[c] || e(c);
      }
      k = [
        function (e) {
          return d[e];
        },
      ];
      e = function () {
        return "\\w+";
      };
      c = 1;
    }
    while (c--) {
      if (k[c]) {
        p = p.replace(new RegExp("\\b" + e(c) + "\\b", "g"), k[c]);
      }
    }
    return p;
  })(
    "(3($){$.2N.Z=3(X,28){p 6,u,A,I;u=A=I=d;6={D:'',1d:'',12:'',1x:'',1Y:l,2L:'2M',1r:'~/3g/1H.27',1m:'',2z:'K',1B:l,1G:'',1Z:'',23:{},26:{},25:{},1J:{},1n:[{}]};$.11(6,X,28);2(!6.12){$('3h').1h(3(a,2l){1X=$(2l).1e(0).3i.1K(/(.*)3j\\.3f(\\.3e)?\\.3a$/);2(1X!==2p){6.12=1X[1]}})}7 L.1h(3(){p $$,c,18,16,o,F,Q,V,1g,1s,v,2B,O,1a;$$=$(L);c=L;18=[];1a=d;16=o=0;F=-1;6.1m=1j(6.1m);6.1r=1j(6.1r);3 1j(K,2i){2(2i){7 K.T(/(\"|')~\\//g,\"$1\"+6.12)}7 K.T(/^~\\//,6.12)}3 2D(){D='';1d='';2(6.D){D='D=\"'+6.D+'\"'}f 2($$.1E(\"D\")){D='D=\"Z'+($$.1E(\"D\").1o(0,1).3d())+($$.1E(\"D\").1o(1))+'\"'}2(6.1d){1d='R=\"'+6.1d+'\"'}$$.1I('<w '+1d+'></w>');$$.1I('<w '+D+' R=\"Z\"></w>');$$.1I('<w R=\"3k\"></w>');$$.2b(\"2R\");1g=$('<w R=\"3l\"></w>').2K($$);$(1P(6.1n)).24(1g);1s=$('<w R=\"3s\"></w>').1O($$);2(6.1B===l&&$.Y.3t!==l){1B=$('<w R=\"3u\"></w>').1O($$).1c(\"1R\",3(e){p h=$$.2j(),y=e.2k,1C,1q;1C=3(e){$$.2d(\"2j\",3r.3q(20,e.2k+h-y)+\"3m\");7 d};1q=3(e){$(\"27\").1N(\"2h\",1C).1N(\"2g\",1q);7 d};$(\"27\").1c(\"2h\",1C).1c(\"2g\",1q)});1s.2r(1B)}$$.2H(1V).3v(1V);$$.1c(\"21\",3(e,X){2(X.1y!==d){1e()}2(c===$.Z.2c){14(X)}});$$.15(3(){$.Z.2c=L})}3 1P(1n){p C=$('<C></C>'),i=0;$('B:2u > C',C).2d('30','k');$.1h(1n,3(){p q=L,t='',1D,B,j;1D=(q.17)?(q.1Q||'')+' [32+'+q.17+']':(q.1Q||'');17=(q.17)?'2I=\"'+q.17+'\"':'';2(q.2e){B=$('<B R=\"36\">'+(q.2e||'')+'</B>').24(C)}f{i++;2w(j=18.8-1;j>=0;j--){t+=18[j]+\"-\"}B=$('<B R=\"2f 2f'+t+(i)+' '+(q.34||'')+'\"><a 37=\"\" '+17+' 1D=\"'+1D+'\">'+(q.1Q||'')+'</a></B>').1c(\"38\",3(){7 d}).2v(3(){7 d}).1c(\"2Z\",3(){$$.15()}).1R(3(){2(q.2t){3n(q.2t)()}2J(3(){14(q)},1);7 d}).2u(3(){$('> C',L).3U();$(J).3w('2v',3(){$('C C',1g).2s()})},3(){$('> C',L).2s()}).24(C);2(q.2n){18.3R(i);$(B).2b('3O').2r(1P(q.2n))}}});18.3Q();7 C}3 2q(4){2(4){4=4.3X();4=4.T(/\\(\\!\\(([\\s\\S]*?)\\)\\!\\)/g,3(x,a){p b=a.1M('|!|');2(I===l){7(b[1]!==2o)?b[1]:b[0]}f{7(b[1]===2o)?\"\":b[0]}});4=4.T(/\\[\\!\\[([\\s\\S]*?)\\]\\!\\]/g,3(x,a){p b=a.1M(':!:');2(1a===l){7 d}P=3Y(b[0],(b[1])?b[1]:'');2(P===2p){1a=l}7 P});7 4}7\"\"}3 H(1i){2($.3M(1i)){1i=1i(V)}7 2q(1i)}3 1k(4){p E=H(Q.E);p 19=H(Q.19);p U=H(Q.U);p M=H(Q.M);2(U!==\"\"){k=E+U+M}f 2(m===''&&19!==''){k=E+19+M}f{4=4||m;2(4.1K(/ $/)){k=E+4.T(/ $/,'')+M+' '}f{k=E+4+M}}7{k:k,E:E,U:U,19:19,M:M}}3 14(q){p z,j,n,i;V=Q=q;1e();$.11(V,{1u:\"\",12:6.12,c:c,m:(m||''),o:o,u:u,A:A,I:I});H(6.1G);H(Q.1G);2(u===l&&A===l){H(Q.3B)}$.11(V,{1u:1});2(u===l&&A===l){W=m.1M(/\\r?\\n/);2w(j=0,n=W.8,i=0;i<n;i++){2($.3K(W[i])!==''){$.11(V,{1u:++j,m:W[i]});W[i]=1k(W[i]).k}f{W[i]=\"\"}}4={k:W.3I('\\n')};G=o;z=4.k.8+(($.Y.1F)?n-1:0)}f 2(u===l){4=1k(m);G=o+4.E.8;z=4.k.8-4.E.8-4.M.8;z=z-(4.k.1K(/ $/)?1:0);z-=1v(4.k)}f 2(A===l){4=1k(m);G=o;z=4.k.8;z-=1v(4.k)}f{4=1k(m);G=o+4.k.8;z=0;G-=1v(4.k)}2((m===''&&4.U==='')){F+=1T(4.k);G=o+4.E.8;z=4.k.8-4.E.8-4.M.8;F=$$.1f().1l(o,$$.1f().8).8;F-=1T($$.1f().1l(0,o))}$.11(V,{o:o,16:16});2(4.k!==m&&1a===d){2a(4.k);1L(G,z)}f{F=-1}1e();$.11(V,{1u:'',m:m});2(u===l&&A===l){H(Q.3L)}H(Q.1Z);H(6.1Z);2(v&&6.1Y){22()}A=I=u=1a=d}3 1T(4){2($.Y.1F){7 4.8-4.T(/\\n*/g,'').8}7 0}3 1v(4){2($.Y.2U){7 4.8-4.T(/\\r/g,'').8}7 0}3 2a(k){2(J.m){p 29=J.m.2x();29.1b=k}f{c.P=c.P.1l(0,o)+k+c.P.1l(o+m.8,c.P.8)}}3 1L(G,z){2(c.2m){2($.Y.1F&&$.Y.40>=9.5&&z==0){7 d}N=c.2m();N.3S(l);N.41('2Q',G);N.3Z('2Q',z);N.3V()}f 2(c.2P){c.2P(G,G+z)}c.1w=16;c.15()}3 1e(){c.15();16=c.1w;2(J.m){m=J.m;2($.Y.2U){p N=m.2x();p 1p=N.3y();1p.3z(c);1p.3E('3F',N);p s=1p.1b.8-N.1b.8;o=s-(c.P.1o(0,s).8-c.P.1o(0,s).T(/\\r/g,'').8);m=N.1b}f{o=c.2O}}f{o=c.2O;m=c.P.1l(o,c.3H)}7 m}3 1H(){2(!v||v.3G){2(6.1x){v=2y.2W('','1H',6.1x);$(2y).3J(3(){v.1U()})}f{O=$('<2G R=\"3x\"></2G>');2(6.2L=='2M'){O.1O(1s)}f{O.2K(1g)}v=O[O.8-1].3D||3C[O.8-1]}}f 2(I===l){2(O){O.3N()}f{v.1U()}v=O=d}2(!6.1Y){22()}2(6.1x){v.15()}}3 22(){2E()}3 2E(){p 42;2(6.1m!==''){$.2C({2F:'3W',2X:'1b',2V:d,2Y:6.1m,K:6.2z+'='+3P($$.1f()),2T:3(K){1S(1j(K,1))}})}f{2(!2B){$.2C({2Y:6.1r,2X:'1b',2V:d,2T:3(K){1S(1j(K,1).T(/<!-- 3T -->/g,$$.1f()))}})}}7 d}3 1S(K){2(v.J){31{1W=v.J.2A.1w}33(e){1W=0}v.J.2W();v.J.35(K);v.J.1U();v.J.2A.1w=1W}}3 1V(e){A=e.A;I=e.I;u=(!(e.I&&e.u))?e.u:d;2(e.2F==='2H'){2(u===l){B=$(\"a[2I=\"+3p.3o(e.1z)+\"]\",1g).1A('B');2(B.8!==0){u=d;2J(3(){B.39('1R')},1);7 d}}2(e.1z===13||e.1z===10){2(u===l){u=d;14(6.25);7 6.25.1t}f 2(A===l){A=d;14(6.26);7 6.26.1t}f{14(6.23);7 6.23.1t}}2(e.1z===9){2(A==l||u==l||I==l){7 d}2(F!==-1){1e();F=$$.1f().8-F;1L(F,0);F=-1;7 d}f{14(6.1J);7 6.1J.1t}}}}2D()})};$.2N.3c=3(){7 L.1h(3(){p $$=$(L).1N().3b('2R');$$.1A('w').1A('w.Z').1A('w').U($$)})};$.Z=3(X){p 6={1y:d};$.11(6,X);2(6.1y){7 $(6.1y).1h(3(){$(L).15();$(L).2S('21',[6])})}f{$('c').2S('21',[6])}}})(3A);",
    62,
    251,
    "||if|function|string||options|return|length||||textarea|false||else|||||block|true|selection||caretPosition|var|button||||ctrlKey|previewWindow|div|||len|shiftKey|li|ul|id|openWith|caretOffset|start|prepare|altKey|document|data|this|closeWith|range|iFrame|value|clicked|class||replace|replaceWith|hash|lines|settings|browser|markItUp||extend|root||markup|focus|scrollPosition|key|levels|placeHolder|abort|text|bind|nameSpace|get|val|header|each|action|localize|build|substring|previewParserPath|markupSet|substr|stored_range|mouseUp|previewTemplatePath|footer|keepDefault|line|fixIeBug|scrollTop|previewInWindow|target|keyCode|parent|resizeHandle|mouseMove|title|attr|opera|beforeInsert|preview|wrap|onTab|match|set|split|unbind|insertAfter|dropMenus|name|mousedown|writeInPreview|fixOperaBug|close|keyPressed|sp|miuScript|previewAutoRefresh|afterInsert||insertion|refreshPreview|onEnter|appendTo|onCtrlEnter|onShiftEnter|html|extraSettings|newSelection|insert|addClass|focused|css|separator|markItUpButton|mouseup|mousemove|inText|height|clientY|tag|createTextRange|dropMenu|undefined|null|magicMarkups|append|hide|call|hover|click|for|createRange|window|previewParserVar|documentElement|template|ajax|init|renderPreview|type|iframe|keydown|accesskey|setTimeout|insertBefore|previewPosition|after|fn|selectionStart|setSelectionRange|character|markItUpEditor|trigger|success|msie|global|open|dataType|url|focusin|display|try|Ctrl|catch|className|write|markItUpSeparator|href|contextmenu|triggerHandler|js|removeClass|markItUpRemove|toUpperCase|pack|markitup|templates|script|src|jquery|markItUpContainer|markItUpHeader|px|eval|fromCharCode|String|max|Math|markItUpFooter|safari|markItUpResizeHandle|keyup|one|markItUpPreviewFrame|duplicate|moveToElementText|jQuery|beforeMultiInsert|frame|contentWindow|setEndPoint|EndToEnd|closed|selectionEnd|join|unload|trim|afterMultiInsert|isFunction|remove|markItUpDropMenu|encodeURIComponent|pop|push|collapse|content|show|select|POST|toString|prompt|moveEnd|version|moveStart|phtml".split(
      "|"
    ),
    0,
    {}
  )
);

var mySettings = {
  markupSet: [
    { name: "Negrita", key: "B", openWith: "[b]", closeWith: "[/b]" },
    { name: "Cursiva", key: "I", openWith: "[i]", closeWith: "[/i]" },
    { name: "Subrayado", key: "U", openWith: "[u]", closeWith: "[/u]" },
    { separator: "-" },
    {
      name: "Alinear a la izquierda",
      openWith: "[align=left]",
      closeWith: "[/align]",
    },
    {
      name: "Alinear al centro",
      openWith: "[align=center]",
      closeWith: "[/align]",
    },
    {
      name: "Alinear a la derecha",
      openWith: "[align=right]",
      closeWith: "[/align]",
    },
    { separator: "-" },
    {
      name: "Color",
      dropMenu: [
        {
          name: "Rojo oscuro",
          openWith: "[color=darkred]",
          closeWith: "[/color]",
        },
        { name: "Rojo", openWith: "[color=red]", closeWith: "[/color]" },
        { name: "Naranja", openWith: "[color=orange]", closeWith: "[/color]" },
        { name: "Marron", openWith: "[color=brown]", closeWith: "[/color]" },
        { name: "Amarillo", openWith: "[color=yellow]", closeWith: "[/color]" },
        { name: "Verde", openWith: "[color=green]", closeWith: "[/color]" },
        { name: "Oliva", openWith: "[color=olive]", closeWith: "[/color]" },
        { name: "Cyan", openWith: "[color=cyan]", closeWith: "[/color]" },
        { name: "Azul", openWith: "[color=blue]", closeWith: "[/color]" },
        {
          name: "Azul oscuro",
          openWith: "[color=darkblue]",
          closeWith: "[/color]",
        },
        {
          name: "&Iacute;ndigo",
          openWith: "[color=indigo]",
          closeWith: "[/color]",
        },
        { name: "Violeta", openWith: "[color=violet]", closeWith: "[/color]" },
        { name: "Negro", openWith: "[color=black]", closeWith: "[/color]" },
      ],
    },
    {
      name: "Fuente",
      dropMenu: [
        { name: "Peque&ntilde;a", openWith: "[size=9]", closeWith: "[/size]" },
        { name: "Normal", openWith: "[size=12]", closeWith: "[/size]" },
        { name: "Grande", openWith: "[size=18]", closeWith: "[/size]" },
        { name: "Enorme", openWith: "[size=24]", closeWith: "[/size]" },
      ],
    },
    {
      name: "Fuente",
      dropMenu: [
        { name: "Arial", openWith: "[font=Arial]", closeWith: "[/font]" },
        {
          name: "Courier New",
          openWith: "[font=Courier New]",
          closeWith: "[/font]",
        },
        { name: "Georgia", openWith: "[font=Georgia]", closeWith: "[/font]" },
        {
          name: "Times New Roman",
          openWith: "[font=Times New Roman]",
          closeWith: "[/font]",
        },
        { name: "Verdana", openWith: "[font=Verdana]", closeWith: "[/font]" },
        {
          name: "Trebuchet MS",
          openWith: "[font=Trebuchet MS]",
          closeWith: "[/font]",
        },
        {
          name: "Lucida Sans",
          openWith: "[font=Lucida Sans]",
          closeWith: "[/font]",
        },
        {
          name: "Comic Sans",
          openWith: "[font=Comic Sans]",
          closeWith: "[/font]",
        },
      ],
    },
    { separator: "-" },
    {
      name: "Insertar video de YouTube",
      beforeInsert: function (h) {
        markit_yt(h);
      },
    },
    {
      name: "Insertar archivo SWF",
      beforeInsert: function (h) {
        markit_swf(h);
      },
    },
    {
      name: "Insertar Imagen",
      beforeInsert: function (h) {
        markit_img(h);
      },
    },
    {
      name: "Insertar Link",
      beforeInsert: function (h) {
        markit_url(h);
      },
    },
    {
      name: "Citar",
      beforeInsert: function (h) {
        markit_quote(h);
      },
    },
  ],
};

var mySettings_comm = {
  markupSet: [
    { name: "Negrita", key: "B", openWith: "[b]", closeWith: "[/b]" },
    { name: "Cursiva", key: "I", openWith: "[i]", closeWith: "[/i]" },
    { name: "Subrayado", key: "U", openWith: "[u]", closeWith: "[/u]" },
    {
      name: "Insertar video de YouTube",
      beforeInsert: function (h) {
        markit_yt(h);
      },
    },
    {
      name: "Insertar Imagen",
      beforeInsert: function (h) {
        markit_img(h);
      },
    },
    /*{name:'Insertar link', beforeInsert:function(h){markit_url(h);}},{name:'Citar',beforeInsert:function(h){markit_quote(h)}},*/ {
      name: "Insertar emoticon",
      beforeInsert: function () {
        $("#emoticonsList").toggle();
      },
    },
  ],
};
function markit_yt(h) {
  var msg = prompt(
    "Ingrese el ID del video de YouTube:\nPor ejemplo: CACqDFLQIXI",
    "Ingrese solo el ID de YouTube"
  );
  if (msg != null) {
    h.replaceWith =
      "[swf=https://www.youtube.com/v/" +
      msg +
      "]\nlink: [url]https://www.youtube.com/watch?v=" +
      msg +
      "[/url]\n";
    h.openWith = "";
    h.closeWith = "";
  } else {
    h.replaceWith = "";
    h.openWith = "";
    h.closeWith = "";
  }
}
function markit_gv(h) {
  var msg = prompt(
    "Ingrese el ID del video de Google:\nPor ejemplo: -5331378923498461236",
    "Ingrese solo el ID de Google Video"
  );
  if (msg != null) {
    h.replaceWith =
      "[swf=https://video.google.com/googleplayer.swf?docId=" +
      msg +
      "]\nlink: [url]https://video.google.com/videoplay?docid=" +
      msg +
      "[/url]\n";
    h.openWith = "";
    h.closeWith = "";
  } else {
    h.replaceWith = "";
    h.openWith = "";
    h.closeWith = "";
  }
}
function markit_swf(h) {
  if (h.selection && h.selection.substring(0, 7) == "https://") {
    h.replaceWith =
      "[swf=" + h.selection + "]\nlink: [url]" + h.selection + "[/url]\n";
    h.openWith = "";
    h.closeWith = "";
  } else {
    var msg = prompt("Ingrese la URL del archivo SWF", "https://");
    if (msg != null) {
      h.replaceWith = "[swf=" + msg + "]\nlink: [url]" + msg + "[/url]\n";
      h.openWith = "";
      h.closeWith = "";
    } else {
      h.replaceWith = "";
      h.openWith = "";
      h.closeWith = "";
    }
  }
}

function uploadImgDialogPreview(maxImgUpload, e) {
  const files = e.target.files;

  $("#preview-container").empty();

  // Verificamos que sean maximo maxImgUpload si no, alerta
  if (files.length > maxImgUpload) {
    alert("Máximo " + maxImgUpload + " imágenes");
    e.target.value = "";
    return;
  }

  // Verificamos que sean imagenes
  for (let i = 0; i < files.length; i++) {
    if (!files[i].type.startsWith("image/")) {
      alert("Solo se permiten imágenes");
      e.target.value = "";
      return;
    }
  }

  // Mostrar las imágenes seleccionadas
  for (let i = 0; i < files.length; i++) {
    if (files[i].type.startsWith("image/")) {
      const reader = new FileReader();
      reader.onload = function (e) {
        $("#preview-container").append(
          '<img src="' +
            e.target.result +
            '" style="' +
            (maxImgUpload > 1
              ? "max-width: 100px; max-height: 100px; margin: 5px;"
              : "max-width: 300px; max-height: 300px; margin: 5px;") +
            '"/>'
        );
      };
      reader.readAsDataURL(files[i]);
    }
  }
}

var uploadImgDialog_isUploading = false;

function uploadImgDialog(maxImgUpload, cbEachImg) {
  // Crear el diálogo de subida
  let thisDialog = $(
    '<div id="upload-dialog" title="' +
      (maxImgUpload > 1 ? "Subir imágenes" : "Subir imagen") +
      '">\
        <form id="upload-form" enctype="multipart/form-data">\
            <div id="upload-progress">Por favor, ' +
      (maxImgUpload > 1
        ? "selecciona hasta " + maxImgUpload + " imágenes"
        : "selecciona una imagen") +
      '</div>\
            <br>\
            <input type="file" name="images[]" id="image-input" ' +
      (maxImgUpload > 1 ? "multiple" : "") +
      ' onchange="return uploadImgDialogPreview(' +
      maxImgUpload +
      ', event)" accept=".jpg,.jpeg,.png,.gif">\
            <br>\
            <div id="preview-container"></div>\
        </form>\
    </div>'
  ).dialog({
    title: maxImgUpload > 1 ? "Subir imágenes" : "Subir imagen",
    height: 400,
    width: 500,
    modal: true,
    resizable: false,
    closeOnEscape: false,
    beforeClose: function () {
      if (uploadImgDialog_isUploading) {
        alert("No puedes cerrar la ventana mientras se suben las imágenes");
        return false;
      }
    },
    close: function (ev, ui) {
      uploadImgDialog_isUploading = false;
      $(this).remove();
    },
    buttons: [
      {
        text: "Subir",
        class: "floatR",
        click: function () {
          if (uploadImgDialog_isUploading) {
            alert("Ya se está subiendo una imagen");
            return;
          }

          const files = $("#image-input")[0].files;
          if (files.length === 0) {
            alert("Selecciona al menos una imagen");
            return;
          }

          // Crear FormData y agregar archivos
          const formData = new FormData();
          for (let i = 0; i < files.length; i++) {
            formData.append("images[]", files[i]);
          }

          // Vamos a cargar!!
          $("#upload-progress").html(
            '<img src="' +
              global_data.url +
              '/img/ajax-loader.gif"/> Subiendo imágenes, por favor espere...'
          );
          uploadImgDialog_isUploading = true;
          $("#image-input").remove();

          // Deshabilitamos botones
          $(this).dialog("option", "buttons", []);

          // Subir archivos via AJAX
          $.ajax({
            url: global_data.url + "/ajax/upload.php",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) {
              try {
                const data = response;
                // Insertar las URLs de las imágenes en el editor
                if (data.urls && data.urls.length > 0) {
                  data.urls.forEach(cbEachImg);
                }
                if (data.errors && data.errors.length > 0) {
                  alert(
                    "Error al subir las siguientes imágenes:\n" +
                      data.errors.join("\n")
                  );
                }
              } catch (e) {
                console.error(e);
                alert("Error al procesar la respuesta del servidor");
              }
            },
            error: function () {
              alert("Error al subir las imágenes");
            },
            complete: function () {
              uploadImgDialog_isUploading = false;
              $(thisDialog).dialog("close");
            },
          });
        },
      },
      {
        text: "Cancelar",
        class: "floatL",
        click: function () {
          $(this).dialog("close");
        },
      },
    ],
  });
}

function imgInsertDialog(cbPrompt, cbEachImg, maxImgUpload = 5, defaultUrlPrompt = "https://") {
  // Preguntamos si quiere subir una imagen local o desde el PC
  $(
    "<div>¿Desea insertar una imagen desde una URL o desde su PC?</div>"
  ).dialog({
    title: "Insertar imagen",
    modal: true,
    resizable: false,
    close: function (ev, ui) {
      $(this).remove();
    },
    buttons: [
      {
        text: "Usar URL",
        class: "floatL",
        click: function () {
          var url = prompt("Ingrese la URL de la imagen", defaultUrlPrompt);
          if (url != null) {
            cbPrompt(url);
          }
          $(this).dialog("close");
        },
      },
      {
        text: "Subir desde PC",
        class: "floatR",
        click: function () {
          $(this).dialog("close");
          uploadImgDialog(maxImgUpload, cbEachImg);
        },
      },
    ],
  });
}

function markit_img(h) {
  if (
    h.selection &&
    (h.selection.substring(0, 7) == "http://" ||
      h.selection.substring(0, 8) == "https://")
  ) {
    h.replaceWith = "";
    h.openWith = "[img=";
    h.closeWith = "]";
  } else {
    h.replaceWith = "";
    h.openWith = "";
    h.closeWith = "";
    imgInsertDialog(
      (url) => {
        $.markItUp({ replaceWith: "[img]" + url + "[/img]" });
      },
      (url) => {
        $.markItUp({ replaceWith: "[img]" + url + "[/img]\n" });
      }
    );
  }
}

$('.comus-imgfield').live('click', function (e) {
  e.preventDefault();
  imgInsertDialog(
    (url) => {
      $(this).val(url);
    },
    (url) => {
      $(this).val(url);
    },
    1,
    $(this).val() || "https://" // Default URL
  );
});

function markit_url(h) {
  if (!h.selection) {
    var msg = prompt("Ingrese la URL que desea postear", "https://");
    if (msg != null) {
      h.replaceWith = "[url]" + msg + "[/url]";
      h.openWith = "";
      h.closeWith = "";
    } else {
      h.replaceWith = "";
      h.openWith = "";
      h.closeWith = "";
    }
  } else if (
    h.selection.substring(0, 7) == "https://" ||
    h.selection.substring(0, 8) == "https://" ||
    h.selection.substring(0, 6) == "ftp://"
  ) {
    h.replaceWith = "";
    h.openWith = "[url]";
    h.closeWith = "[/url]";
  } else {
    var msg = prompt("Ingrese la URL que desea postear", "https://");
    if (msg != null) {
      h.replaceWith = "";
      h.openWith = "[url=" + msg + "]";
      h.closeWith = "[/url]";
    } else {
      h.replaceWith = "";
      h.openWith = "";
      h.closeWith = "";
    }
  }
}
function markit_quote(h) {
  if (!h.selection) {
    var msg = prompt("Ingrese el texto a citar", "");
    if (msg != null) {
      h.replaceWith = "[quote]" + msg + "[/quote]";
      h.openWith = "";
      h.closeWith = "";
    } else {
      h.replaceWith = "";
      h.openWith = "";
      h.closeWith = "";
    }
  } else {
    h.replaceWith = "";
    h.openWith = "[quote]";
    h.closeWith = "[/quote]";
  }
}
// autoresize
(function (a) {
  function e(b, c) {
    if (b.data("AutoResizer")) {
      b.data("AutoResizer").destroy();
    }
    c = this.config = a.extend(true, {}, d.defaults, c);
    this.el = b;
    this.nodeName = b[0].nodeName.toLowerCase();
    this.originalHeight = b.height();
    this.previousScrollTop = null;
    this.value = b.val();
    if (c.maxWidth === "original") c.maxWidth = b.width();
    if (c.minWidth === "original") c.minWidth = b.width();
    if (c.maxHeight === "original") c.maxHeight = b.height();
    if (c.minHeight === "original") c.minHeight = b.height();
    if (this.nodeName === "textarea") {
      b.css({ resize: "none", overflowY: "hidden" });
    }
    b.data("AutoResizer", this);
    c.animate.complete = (function (a) {
      return function () {
        c.onAfterResize.call(b);
        return a.apply(this, arguments);
      };
    })(c.animate.complete);
    this.bind();
  }
  function d(b) {
    this.filter(d.resizableFilterSelector).each(function () {
      new e(a(this), b);
    });
    return this;
  }
  var b = "ar" + +new Date(),
    c = (d.defaults = {
      onResize: function () {},
      onBeforeResize: function () {
        return 123;
      },
      onAfterResize: function () {
        return 555;
      },
      animate: { duration: 200, complete: function () {} },
      extraSpace: 50,
      minHeight: "original",
      maxHeight: 500,
      minWidth: "original",
      maxWidth: 500,
    });
  d.cloneCSSProperties = [
    "lineHeight",
    "textDecoration",
    "letterSpacing",
    "fontSize",
    "fontFamily",
    "fontStyle",
    "fontWeight",
    "textTransform",
    "textAlign",
    "direction",
    "wordSpacing",
    "fontSizeAdjust",
    "paddingTop",
    "paddingLeft",
    "paddingBottom",
    "paddingRight",
    "width",
  ];
  d.cloneCSSValues = {
    position: "absolute",
    top: -9999,
    left: -9999,
    opacity: 0,
    overflow: "hidden",
  };
  d.resizableFilterSelector = [
    "textarea:not(textarea." + b + ")",
    "input:not(input[type])",
    "input[type=text]",
    "input[type=password]",
    "input[type=email]",
    "input[type=url]",
  ].join(",");
  d.AutoResizer = e;
  a.fn.autoResize = d;
  e.prototype = {
    bind: function () {
      var b = a.proxy(function () {
        this.check();
        return true;
      }, this);
      this.unbind();
      this.el
        .bind("keyup.autoResize", b)
        .bind("change.autoResize", b)
        .bind("paste.autoResize", function () {
          setTimeout(function () {
            b();
          }, 0);
        });
      if (!this.el.is(":hidden")) {
        this.check(null, true);
      }
    },
    unbind: function () {
      this.el.unbind(".autoResize");
    },
    createClone: function () {
      var c = this.el,
        e = this.nodeName === "textarea" ? c.clone() : a("<span/>");
      this.clone = e;
      a.each(d.cloneCSSProperties, function (a, b) {
        e[0].style[b] = c.css(b);
      });
      e.removeAttr("name")
        .removeAttr("id")
        .addClass(b)
        .attr("tabIndex", -1)
        .css(d.cloneCSSValues);
      if (this.nodeName === "textarea") {
        e.height("auto");
      } else {
        e.width("auto").css({ whiteSpace: "nowrap" });
      }
    },
    check: function (a, b) {
      if (!this.clone) {
        this.createClone();
        this.injectClone();
      }
      var c = this.config,
        d = this.clone,
        e = this.el,
        f = e.val();
      if (f === this.prevValue) {
        return true;
      }
      this.prevValue = f;
      if (this.nodeName === "input") {
        d.text(f);
        var g = d.width(),
          h = g + c.extraSpace >= c.minWidth ? g + c.extraSpace : c.minWidth,
          i = e.width();
        h = Math.min(h, c.maxWidth);
        if (
          (h < i && h >= c.minWidth) ||
          (h >= c.minWidth && h <= c.maxWidth)
        ) {
          c.onBeforeResize.call(e);
          c.onResize.call(e);
          e.scrollLeft(0);
          if (c.animate && !b) {
            e.stop(1, 1).animate({ width: h }, c.animate);
          } else {
            e.width(h);
            c.onAfterResize.call(e);
          }
        }
        return;
      }
      d.width(e.width()).height(0).val(f).scrollTop(1e4);
      var j = d[0].scrollTop;
      if (this.previousScrollTop === j) {
        return;
      }
      this.previousScrollTop = j;
      if (j + c.extraSpace >= c.maxHeight) {
        e.css("overflowY", "");
        j = c.maxHeight;
        b = true;
      } else if (j <= c.minHeight) {
        j = c.minHeight;
      } else {
        e.css("overflowY", "hidden");
        j += c.extraSpace;
      }
      c.onBeforeResize.call(e);
      c.onResize.call(e);
      if (c.animate && !b) {
        e.stop(1, 1).animate({ height: j }, c.animate);
      } else {
        e.height(j);
        c.onAfterResize.call(e);
      }
    },
    destroy: function () {
      this.unbind();
      this.el.removeData("AutoResizer");
      this.clone.remove();
      delete this.el;
      delete this.clone;
    },
    injectClone: function () {
      (
        d.cloneContainer ||
        (d.cloneContainer = a("<arclones/>").appendTo("body"))
      ).append(this.clone);
    },
  };
})(jQuery);
// autocomplete[old]
/* Autocomplete 1.1 */
(function ($) {
  $.fn.extend({
    autocompleteold: function (urlOrData, options) {
      var isUrl = typeof urlOrData == "string";
      options = $.extend(
        {},
        $.Autocompleter.defaults,
        {
          url: isUrl ? urlOrData : null,
          data: isUrl ? null : urlOrData,
          delay: isUrl ? $.Autocompleter.defaults.delay : 10,
          max: options && !options.scroll ? 10 : 150,
        },
        options
      );
      options.highlight =
        options.highlight ||
        function (value) {
          return value;
        };
      options.formatMatch = options.formatMatch || options.formatItem;
      return this.each(function () {
        new $.Autocompleter(this, options);
      });
    },
    result: function (handler) {
      return this.bind("result", handler);
    },
    search: function (handler) {
      return this.trigger("search", [handler]);
    },
    flushCache: function () {
      return this.trigger("flushCache");
    },
    setOptions: function (options) {
      return this.trigger("setOptions", [options]);
    },
    unautocomplete: function () {
      return this.trigger("unautocomplete");
    },
  });
  $.Autocompleter = function (input, options) {
    var KEY = {
      UP: 38,
      DOWN: 40,
      DEL: 46,
      TAB: 9,
      RETURN: 13,
      ESC: 27,
      COMMA: 188,
      PAGEUP: 33,
      PAGEDOWN: 34,
      BACKSPACE: 8,
    };
    var $input = $(input)
      .attr("autocomplete", "off")
      .addClass(options.inputClass);
    var timeout;
    var previousValue = "";
    var cache = $.Autocompleter.Cache(options);
    var hasFocus = 0;
    var lastKeyPressCode;
    var config = { mouseDownOnSelect: false };
    var select = $.Autocompleter.Select(options, input, selectCurrent, config);
    var blockSubmit;
    $.browser.opera &&
      $(input.form).bind("submit.autocomplete", function () {
        if (blockSubmit) {
          blockSubmit = false;
          return false;
        }
      });
    $input
      .bind(
        ($.browser.opera ? "keypress" : "keydown") + ".autocomplete",
        function (event) {
          hasFocus = 1;
          lastKeyPressCode = event.keyCode;
          switch (event.keyCode) {
            case KEY.UP:
              event.preventDefault();
              if (select.visible()) {
                select.prev();
              } else {
                onChange(0, true);
              }
              break;
            case KEY.DOWN:
              event.preventDefault();
              if (select.visible()) {
                select.next();
              } else {
                onChange(0, true);
              }
              break;
            case KEY.PAGEUP:
              event.preventDefault();
              if (select.visible()) {
                select.pageUp();
              } else {
                onChange(0, true);
              }
              break;
            case KEY.PAGEDOWN:
              event.preventDefault();
              if (select.visible()) {
                select.pageDown();
              } else {
                onChange(0, true);
              }
              break;
            case options.multiple &&
              $.trim(options.multipleSeparator) == "," &&
              KEY.COMMA:
            case KEY.TAB:
            case KEY.RETURN:
              if (selectCurrent()) {
                event.preventDefault();
                blockSubmit = true;
                return false;
              }
              break;
            case KEY.ESC:
              select.hide();
              break;
            default:
              clearTimeout(timeout);
              timeout = setTimeout(onChange, options.delay);
              break;
          }
        }
      )
      .focus(function () {
        hasFocus++;
      })
      .blur(function () {
        hasFocus = 0;
        if (!config.mouseDownOnSelect) {
          hideResults();
        }
      })
      .click(function () {
        if (hasFocus++ > 1 && !select.visible()) {
          onChange(0, true);
        }
      })
      .bind("search", function () {
        var fn = arguments.length > 1 ? arguments[1] : null;
        function findValueCallback(q, data) {
          var result;
          if (data && data.length) {
            for (var i = 0; i < data.length; i++) {
              if (data[i].result.toLowerCase() == q.toLowerCase()) {
                result = data[i];
                break;
              }
            }
          }
          if (typeof fn == "function") fn(result);
          else $input.trigger("result", result && [result.data, result.value]);
        }
        $.each(trimWords($input.val()), function (i, value) {
          request(value, findValueCallback, findValueCallback);
        });
      })
      .bind("flushCache", function () {
        cache.flush();
      })
      .bind("setOptions", function () {
        $.extend(options, arguments[1]);
        if ("data" in arguments[1]) cache.populate();
      })
      .bind("unautocomplete", function () {
        select.unbind();
        $input.unbind();
        $(input.form).unbind(".autocomplete");
      });
    function selectCurrent() {
      var selected = select.selected();
      if (!selected) return false;
      var v = selected.result;
      previousValue = v;
      if (options.multiple) {
        var words = trimWords($input.val());
        if (words.length > 1) {
          var seperator = options.multipleSeparator.length;
          var cursorAt = $(input).selection().start;
          var wordAt,
            progress = 0;
          $.each(words, function (i, word) {
            progress += word.length;
            if (cursorAt <= progress) {
              wordAt = i;
              return false;
            }
            progress += seperator;
          });
          words[wordAt] = v;
          v = words.join(options.multipleSeparator);
        }
        v += options.multipleSeparator;
      }
      $input.val(v);
      hideResultsNow();
      $input.trigger("result", [selected.data, selected.value]);
      return true;
    }
    function onChange(crap, skipPrevCheck) {
      if (lastKeyPressCode == KEY.DEL) {
        select.hide();
        return;
      }
      var currentValue = $input.val();
      if (!skipPrevCheck && currentValue == previousValue) return;
      previousValue = currentValue;
      currentValue = lastWord(currentValue);
      if (currentValue.length >= options.minChars) {
        $input.addClass(options.loadingClass);
        if (!options.matchCase) currentValue = currentValue.toLowerCase();
        request(currentValue, receiveData, hideResultsNow);
      } else {
        stopLoading();
        select.hide();
      }
    }
    function trimWords(value) {
      if (!value) return [""];
      if (!options.multiple) return [$.trim(value)];
      return $.map(value.split(options.multipleSeparator), function (word) {
        return $.trim(value).length ? $.trim(word) : null;
      });
    }
    function lastWord(value) {
      if (!options.multiple) return value;
      var words = trimWords(value);
      if (words.length == 1) return words[0];
      var cursorAt = $(input).selection().start;
      if (cursorAt == value.length) {
        words = trimWords(value);
      } else {
        words = trimWords(value.replace(value.substring(cursorAt), ""));
      }
      return words[words.length - 1];
    }
    function autoFill(q, sValue) {
      if (
        options.autoFill &&
        lastWord($input.val()).toLowerCase() == q.toLowerCase() &&
        lastKeyPressCode != KEY.BACKSPACE
      ) {
        $input.val(
          $input.val() + sValue.substring(lastWord(previousValue).length)
        );
        $(input).selection(
          previousValue.length,
          previousValue.length + sValue.length
        );
      }
    }
    function hideResults() {
      clearTimeout(timeout);
      timeout = setTimeout(hideResultsNow, 200);
    }
    function hideResultsNow() {
      var wasVisible = select.visible();
      select.hide();
      clearTimeout(timeout);
      stopLoading();
      if (options.mustMatch) {
        $input.search(function (result) {
          if (!result) {
            if (options.multiple) {
              var words = trimWords($input.val()).slice(0, -1);
              $input.val(
                words.join(options.multipleSeparator) +
                  (words.length ? options.multipleSeparator : "")
              );
            } else {
              $input.val("");
              $input.trigger("result", null);
            }
          }
        });
      }
    }
    function receiveData(q, data) {
      if (data && data.length && hasFocus) {
        stopLoading();
        select.display(data, q);
        autoFill(q, data[0].value);
        select.show();
      } else {
        hideResultsNow();
      }
    }
    function request(term, success, failure) {
      if (!options.matchCase) term = term.toLowerCase();
      var data = cache.load(term);
      if (data && data.length) {
        success(term, data);
      } else if (typeof options.url == "string" && options.url.length > 0) {
        var extraParams = { timestamp: +new Date() };
        $.each(options.extraParams, function (key, param) {
          extraParams[key] = typeof param == "function" ? param() : param;
        });
        $.ajax({
          mode: "abort",
          port: "autocomplete" + input.name,
          dataType: options.dataType,
          url: options.url,
          data: $.extend(
            { q: lastWord(term), limit: options.max },
            extraParams
          ),
          success: function (data) {
            var parsed = (options.parse && options.parse(data)) || parse(data);
            cache.add(term, parsed);
            success(term, parsed);
          },
        });
      } else {
        select.emptyList();
        failure(term);
      }
    }
    function parse(data) {
      var parsed = [];
      var rows = data.split("\n");
      for (var i = 0; i < rows.length; i++) {
        var row = $.trim(rows[i]);
        if (row) {
          row = row.split("|");
          parsed[parsed.length] = {
            data: row,
            value: row[0],
            result:
              (options.formatResult && options.formatResult(row, row[0])) ||
              row[0],
          };
        }
      }
      return parsed;
    }
    function stopLoading() {
      $input.removeClass(options.loadingClass);
    }
  };
  $.Autocompleter.defaults = {
    inputClass: "ac_input",
    resultsClass: "ac_results",
    loadingClass: "ac_loading",
    minChars: 1,
    delay: 400,
    matchCase: false,
    matchSubset: true,
    matchContains: false,
    cacheLength: 10,
    max: 100,
    mustMatch: false,
    extraParams: {},
    selectFirst: true,
    formatItem: function (row) {
      return row[0];
    },
    formatMatch: null,
    autoFill: false,
    width: 0,
    multiple: false,
    multipleSeparator: ", ",
    highlight: function (value, term) {
      return value.replace(
        new RegExp(
          "(?![^&;]+;)(?!<[^<>]*)(" +
            term.replace(/([\^\$\(\)\[\]\{\}\*\.\+\?\|\\])/gi, "\\$1") +
            ")(?![^<>]*>)(?![^&;]+;)",
          "gi"
        ),
        "<strong>$1</strong>"
      );
    },
    scroll: true,
    scrollHeight: 180,
  };
  $.Autocompleter.Cache = function (options) {
    var data = {};
    var length = 0;
    function matchSubset(s, sub) {
      if (!options.matchCase) s = s.toLowerCase();
      var i = s.indexOf(sub);
      if (options.matchContains == "word") {
        i = s.toLowerCase().search("\\b" + sub.toLowerCase());
      }
      if (i == -1) return false;
      return i == 0 || options.matchContains;
    }
    function add(q, value) {
      if (length > options.cacheLength) {
        flush();
      }
      if (!data[q]) {
        length++;
      }
      data[q] = value;
    }
    function populate() {
      if (!options.data) return false;
      var stMatchSets = {},
        nullData = 0;
      if (!options.url) options.cacheLength = 1;
      stMatchSets[""] = [];
      for (var i = 0, ol = options.data.length; i < ol; i++) {
        var rawValue = options.data[i];
        rawValue = typeof rawValue == "string" ? [rawValue] : rawValue;
        var value = options.formatMatch(rawValue, i + 1, options.data.length);
        if (value === false) continue;
        var firstChar = value.charAt(0).toLowerCase();
        if (!stMatchSets[firstChar]) stMatchSets[firstChar] = [];
        var row = {
          value: value,
          data: rawValue,
          result:
            (options.formatResult && options.formatResult(rawValue)) || value,
        };
        stMatchSets[firstChar].push(row);
        if (nullData++ < options.max) {
          stMatchSets[""].push(row);
        }
      }
      $.each(stMatchSets, function (i, value) {
        options.cacheLength++;
        add(i, value);
      });
    }
    setTimeout(populate, 25);
    function flush() {
      data = {};
      length = 0;
    }
    return {
      flush: flush,
      add: add,
      populate: populate,
      load: function (q) {
        if (!options.cacheLength || !length) return null;
        if (!options.url && options.matchContains) {
          var csub = [];
          for (var k in data) {
            if (k.length > 0) {
              var c = data[k];
              $.each(c, function (i, x) {
                if (matchSubset(x.value, q)) {
                  csub.push(x);
                }
              });
            }
          }
          return csub;
        } else if (data[q]) {
          return data[q];
        } else if (options.matchSubset) {
          for (var i = q.length - 1; i >= options.minChars; i--) {
            var c = data[q.substr(0, i)];
            if (c) {
              var csub = [];
              $.each(c, function (i, x) {
                if (matchSubset(x.value, q)) {
                  csub[csub.length] = x;
                }
              });
              return csub;
            }
          }
        }
        return null;
      },
    };
  };
  $.Autocompleter.Select = function (options, input, select, config) {
    var CLASSES = { ACTIVE: "ac_over" };
    var listItems,
      active = -1,
      data,
      term = "",
      needsInit = true,
      element,
      list;
    function init() {
      if (!needsInit) return;
      element = $("<div/>")
        .hide()
        .addClass(options.resultsClass)
        .css("position", "absolute")
        .appendTo(document.body);
      list = $("<ul/>")
        .appendTo(element)
        .mouseover(function (event) {
          if (
            target(event).nodeName &&
            target(event).nodeName.toUpperCase() == "LI"
          ) {
            active = $("li", list)
              .removeClass(CLASSES.ACTIVE)
              .index(target(event));
            $(target(event)).addClass(CLASSES.ACTIVE);
          }
        })
        .click(function (event) {
          $(target(event)).addClass(CLASSES.ACTIVE);
          select();
          input.focus();
          return false;
        })
        .mousedown(function () {
          config.mouseDownOnSelect = true;
        })
        .mouseup(function () {
          config.mouseDownOnSelect = false;
        });
      if (options.width > 0) element.css("width", options.width);
      needsInit = false;
    }
    function target(event) {
      var element = event.target;
      while (element && element.tagName != "LI") element = element.parentNode;
      if (!element) return [];
      return element;
    }
    function moveSelect(step) {
      listItems.slice(active, active + 1).removeClass(CLASSES.ACTIVE);
      movePosition(step);
      var activeItem = listItems
        .slice(active, active + 1)
        .addClass(CLASSES.ACTIVE);
      if (options.scroll) {
        var offset = 0;
        listItems.slice(0, active).each(function () {
          offset += this.offsetHeight;
        });
        if (
          offset + activeItem[0].offsetHeight - list.scrollTop() >
          list[0].clientHeight
        ) {
          list.scrollTop(
            offset + activeItem[0].offsetHeight - list.innerHeight()
          );
        } else if (offset < list.scrollTop()) {
          list.scrollTop(offset);
        }
      }
    }
    function movePosition(step) {
      active += step;
      if (active < 0) {
        active = listItems.size() - 1;
      } else if (active >= listItems.size()) {
        active = 0;
      }
    }
    function limitNumberOfItems(available) {
      return options.max && options.max < available ? options.max : available;
    }
    function fillList() {
      list.empty();
      var max = limitNumberOfItems(data.length);
      for (var i = 0; i < max; i++) {
        if (!data[i]) continue;
        var formatted = options.formatItem(
          data[i].data,
          i + 1,
          max,
          data[i].value,
          term
        );
        if (formatted === false) continue;
        var li = $("<li/>")
          .html(options.highlight(formatted, term))
          .addClass(i % 2 == 0 ? "ac_even" : "ac_odd")
          .appendTo(list)[0];
        $.data(li, "ac_data", data[i]);
      }
      listItems = list.find("li");
      if (options.selectFirst) {
        listItems.slice(0, 1).addClass(CLASSES.ACTIVE);
        active = 0;
      }
      if ($.fn.bgiframe) list.bgiframe();
    }
    return {
      display: function (d, q) {
        init();
        data = d;
        term = q;
        fillList();
      },
      next: function () {
        moveSelect(1);
      },
      prev: function () {
        moveSelect(-1);
      },
      pageUp: function () {
        if (active != 0 && active - 8 < 0) {
          moveSelect(-active);
        } else {
          moveSelect(-8);
        }
      },
      pageDown: function () {
        if (active != listItems.size() - 1 && active + 8 > listItems.size()) {
          moveSelect(listItems.size() - 1 - active);
        } else {
          moveSelect(8);
        }
      },
      hide: function () {
        element && element.hide();
        listItems && listItems.removeClass(CLASSES.ACTIVE);
        active = -1;
      },
      visible: function () {
        return element && element.is(":visible");
      },
      current: function () {
        return (
          this.visible() &&
          (listItems.filter("." + CLASSES.ACTIVE)[0] ||
            (options.selectFirst && listItems[0]))
        );
      },
      show: function () {
        var offset = $(input).offset();
        element
          .css({
            width:
              typeof options.width == "string" || options.width > 0
                ? options.width
                : $(input).width(),
            top: offset.top + input.offsetHeight,
            left: offset.left,
          })
          .show();
        if (options.scroll) {
          list.scrollTop(0);
          list.css({ maxHeight: options.scrollHeight, overflow: "auto" });
          if (
            $.browser.msie &&
            typeof document.body.style.maxHeight === "undefined"
          ) {
            var listHeight = 0;
            listItems.each(function () {
              listHeight += this.offsetHeight;
            });
            var scrollbarsVisible = listHeight > options.scrollHeight;
            list.css(
              "height",
              scrollbarsVisible ? options.scrollHeight : listHeight
            );
            if (!scrollbarsVisible) {
              listItems.width(
                list.width() -
                  parseInt(listItems.css("padding-left")) -
                  parseInt(listItems.css("padding-right"))
              );
            }
          }
        }
      },
      selected: function () {
        var selected =
          listItems &&
          listItems.filter("." + CLASSES.ACTIVE).removeClass(CLASSES.ACTIVE);
        return selected && selected.length && $.data(selected[0], "ac_data");
      },
      emptyList: function () {
        list && list.empty();
      },
      unbind: function () {
        element && element.remove();
      },
    };
  };
  $.fn.selection = function (start, end) {
    if (start !== undefined) {
      return this.each(function () {
        if (this.createTextRange) {
          var selRange = this.createTextRange();
          if (end === undefined || start == end) {
            selRange.move("character", start);
            selRange.select();
          } else {
            selRange.collapse(true);
            selRange.moveStart("character", start);
            selRange.moveEnd("character", end);
            selRange.select();
          }
        } else if (this.setSelectionRange) {
          this.setSelectionRange(start, end);
        } else if (this.selectionStart) {
          this.selectionStart = start;
          this.selectionEnd = end;
        }
      });
    }
    var field = this[0];
    if (field.createTextRange) {
      var range = document.selection.createRange(),
        orig = field.value,
        teststring = "<->",
        textLength = range.text.length;
      range.text = teststring;
      var caretAt = field.value.indexOf(teststring);
      field.value = orig;
      this.selection(caretAt, caretAt + textLength);
      return { start: caretAt, end: caretAt + textLength };
    } else if (field.selectionStart !== undefined) {
      return { start: field.selectionStart, end: field.selectionEnd };
    }
  };
})(jQuery);
// lazy
(function (a, b) {
  ($window = a(b)),
    (a.fn.lazyload = function (c) {
      function f() {
        var b = 0;
        d.each(function () {
          var c = a(this);
          if (e.skip_invisible && !c.is(":visible")) return;
          if (!a.abovethetop(this, e) && !a.leftofbegin(this, e))
            if (!a.belowthefold(this, e) && !a.rightoffold(this, e))
              c.trigger("appear");
            else if (++b > e.failure_limit) return !1;
        });
      }
      var d = this,
        e = {
          threshold: 0,
          failure_limit: 0,
          event: "scroll",
          effect: "show",
          container: b,
          data_attribute: "original",
          skip_invisible: !0,
          appear: null,
          load: null,
        };
      return (
        c &&
          (undefined !== c.failurelimit &&
            ((c.failure_limit = c.failurelimit), delete c.failurelimit),
          undefined !== c.effectspeed &&
            ((c.effect_speed = c.effectspeed), delete c.effectspeed),
          a.extend(e, c)),
        ($container =
          e.container === undefined || e.container === b
            ? $window
            : a(e.container)),
        0 === e.event.indexOf("scroll") &&
          $container.bind(e.event, function (a) {
            return f();
          }),
        this.each(function () {
          var b = this,
            c = a(b);
          (b.loaded = !1),
            c.one("appear", function () {
              if (!this.loaded) {
                if (e.appear) {
                  var f = d.length;
                  e.appear.call(b, f, e);
                }
                a("<img />")
                  .bind("load", function () {
                    c
                      .hide()
                      .attr("src", c.data(e.data_attribute))
                      [e.effect](e.effect_speed),
                      (b.loaded = !0);
                    var f = a.grep(d, function (a) {
                      return !a.loaded;
                    });
                    d = a(f);
                    if (e.load) {
                      var g = d.length;
                      e.load.call(b, g, e);
                    }
                  })
                  .attr("src", c.data(e.data_attribute));
              }
            }),
            0 !== e.event.indexOf("scroll") &&
              c.bind(e.event, function (a) {
                b.loaded || c.trigger("appear");
              });
        }),
        $window.bind("resize", function (a) {
          f();
        }),
        f(),
        this
      );
    }),
    (a.belowthefold = function (c, d) {
      var e;
      return (
        d.container === undefined || d.container === b
          ? (e = $window.height() + $window.scrollTop())
          : (e = $container.offset().top + $container.height()),
        e <= a(c).offset().top - d.threshold
      );
    }),
    (a.rightoffold = function (c, d) {
      var e;
      return (
        d.container === undefined || d.container === b
          ? (e = $window.width() + $window.scrollLeft())
          : (e = $container.offset().left + $container.width()),
        e <= a(c).offset().left - d.threshold
      );
    }),
    (a.abovethetop = function (c, d) {
      var e;
      return (
        d.container === undefined || d.container === b
          ? (e = $window.scrollTop())
          : (e = $container.offset().top),
        e >= a(c).offset().top + d.threshold + a(c).height()
      );
    }),
    (a.leftofbegin = function (c, d) {
      var e;
      return (
        d.container === undefined || d.container === b
          ? (e = $window.scrollLeft())
          : (e = $container.offset().left),
        e >= a(c).offset().left + d.threshold + a(c).width()
      );
    }),
    (a.inviewport = function (b, c) {
      return (
        !a.rightofscreen(b, c) &&
        !a.leftofscreen(b, c) &&
        !a.belowthefold(b, c) &&
        !a.abovethetop(b, c)
      );
    }),
    a.extend(a.expr[":"], {
      "below-the-fold": function (c) {
        return a.belowthefold(c, { threshold: 0, container: b });
      },
      "above-the-top": function (c) {
        return !a.belowthefold(c, { threshold: 0, container: b });
      },
      "right-of-screen": function (c) {
        return a.rightoffold(c, { threshold: 0, container: b });
      },
      "left-of-screen": function (c) {
        return !a.rightoffold(c, { threshold: 0, container: b });
      },
      "in-viewport": function (c) {
        return !a.inviewport(c, { threshold: 0, container: b });
      },
      "above-the-fold": function (c) {
        return !a.belowthefold(c, { threshold: 0, container: b });
      },
      "right-of-fold": function (c) {
        return a.rightoffold(c, { threshold: 0, container: b });
      },
      "left-of-fold": function (c) {
        return !a.rightoffold(c, { threshold: 0, container: b });
      },
    });
})(jQuery, window);
// cookies
function createCookie(name, value, days) {
  if (days) {
    var date = new Date();
    date.setTime(date.getTime() + days * 24 * 60 * 60 * 1000);
    var expires = "; expires=" + date.toGMTString();
  } else {
    var expires = "";
  }
  var domain = document.domain.split(".");
  domain = domain.slice(domain.length - 2).join(".");
  document.cookie =
    name + "=" + value + expires + "; path=/; domain=." + domain;
}
function readCookie(name) {
  var nameEQ = name + "=";
  var ca = document.cookie.split(";");
  for (var i = 0, s = ca.length; i < s; ++i) {
    var c = ca[i];
    while (c.charAt(0) == " ") {
      c = c.substring(1, c.length);
    }
    if (c.indexOf(nameEQ) == 0) {
      return c.substring(nameEQ.length, c.length);
    }
  }
  return null;
}
function eraseCookie(name) {
  createCookie(name, "", -1);
}
// numeros
function number_format(a, b, e, f) {
  a = a;
  b = b;
  var c = function (i, g) {
    g = Math.pow(10, g);
    return (Math.round(i * g) / g).toString();
  };
  a = !isFinite(+a) ? 0 : +a;
  b = !isFinite(+b) ? 0 : Math.abs(b);
  f = typeof f === "undefined" ? "," : f;
  e = typeof e === "undefined" ? "." : e;
  var d = b > 0 ? c(a, b) : c(Math.round(a), b);
  c = c(Math.abs(a), b);
  var h;
  if (c >= 1e3) {
    c = c.split(/\D/);
    h = c[0].length % 3 || 3;
    c[0] =
      d.slice(0, h + (a < 0)) + c[0].slice(h).replace(/(\d{3})/g, f + "$1");
    d = c.join(e);
  } else d = d.replace(".", e);
  a = d.indexOf(e);
  if (b >= 1 && a !== -1 && d.length - a - 1 < b)
    d += new Array(b - (d.length - a - 1)).join(0) + "0";
  else if (b >= 1 && a === -1) d += e + new Array(b).join(0) + "0";
  return d;
}
/* jquery tooltip beta */
(function ($) {
  $.fn.tooltip = function (opts) {
    opts = $.extend(
      {
        className: "tooltip",
        content: "title",
        mousein: function () {},
        mouseout: function () {},
        align: "center",
        offset: [0, 0],
        inDelay: 100,
        outDelay: 100,
      },
      opts || {}
    );

    var mouseOutCallback = function (obj) {
      var tooltip = $.data(obj, "tooltip");
      if (tooltip && !$.data(tooltip[0], "hover")) {
        opts.mouseout(obj);
        tooltip.hide();
      }
    };
    this.live("mouseenter", function () {
      var obj = this;
      setTimeout(function () {
        if (!$.data(obj, "tooltip")) {
          var title;
          if (
            typeof opts.content == "string" &&
            $(obj).attr(opts.content) != "undefined" &&
            $(obj).attr(opts.content) != ""
          ) {
            title = $(obj).attr(opts.content);
          } else if (typeof opts.content == "function") {
            title = opts.content(obj);
          }
          var tooltip = $(
            '<div class="' + opts.className + '">' + title + "</div>"
          ).appendTo(document.body);
          $.data(obj, "tooltip", tooltip);
          tooltip.hover(
            function () {
              $.data(this, "hover", true);
            },
            function () {
              $.removeData(this, "hover");
              setTimeout(function () {
                mouseOutCallback(obj);
              }, opts.outDelay);
            }
          );
        } else {
          var tooltip = $.data(obj, "tooltip").show();
        }
        tooltip.css({
          display: "block",
          position: "absolute",
          zIndex: 99999,
        });
        var pos = $.extend({}, $(obj).offset(), {
          width: obj.offsetWidth,
          height: obj.offsetHeight,
        });
        if (opts.align == "left") {
          left = pos.left;
        } else if (opts.align == "center") {
          left = pos.left + pos.width / 2 - tooltip[0].offsetWidth / 2;
        } else if (opts.align == "right") {
          left = pos.left + pos.width - tooltip[0].offsetWidth;
        }
        left += opts.offset[0];
        tooltip.css({
          bottom: $("body").height() - pos.top + opts.offset[1],
          left: left,
        });
        opts.mousein(obj);
      }, opts.inDelay);
    }).live("mouseleave", function () {
      var obj = this;
      setTimeout(function () {
        mouseOutCallback(obj);
      }, opts.outDelay);
    });
  };
})(jQuery);
// Simple JavaScript Templating John Resig https://ejohn.org/ MIT License
(function () {
  var cache = {};
  this.tmpl = function tmpl(str, data) {
    // Figure out if we're getting a template, or if we need to
    // load the template - and be sure to cache the result.
    var fn = !/\W/.test(str)
      ? (cache[str] =
          cache[str] || tmpl(document.getElementById(str).innerHTML))
      : // Generate a reusable function that will serve as a template
        // generator (and which will be cached).
        new Function(
          "obj",
          "var p=[],print=function(){p.push.apply(p,arguments);};" +
            // Introduce the data as local variables using with(){}
            "with(obj){p.push('" +
            // Convert the template into pure JavaScript
            str
              .replace(/[\r\t\n]/g, " ")
              .split("<%")
              .join("\t")
              .replace(/((^|%>)[^\t]*)'/g, "$1\r")
              .replace(/\t=(.*?)%>/g, "',$1,'")
              .split("\t")
              .join("');")
              .split("%>")
              .join("p.push('")
              .split("\r")
              .join("\\'") +
            "');}return p.join('');"
        );
    return data ? fn(data) : fn;
  };
})();
/* scrollTo 1.4.2 by Ariel Flesler */
(function (d) {
  var k = (d.scrollTo = function (a, i, e) {
    d(window).scrollTo(a, i, e);
  });
  k.defaults = { axis: "xy", duration: parseFloat(d.fn.jquery) >= 1.3 ? 0 : 1 };
  k.window = function (a) {
    return d(window)._scrollable();
  };
  d.fn._scrollable = function () {
    return this.map(function () {
      var a = this,
        i =
          !a.nodeName ||
          d.inArray(a.nodeName.toLowerCase(), [
            "iframe",
            "#document",
            "html",
            "body",
          ]) != -1;
      if (!i) return a;
      var e = (a.contentWindow || a).document || a.ownerDocument || a;
      return d.browser.safari || e.compatMode == "BackCompat"
        ? e.body
        : e.documentElement;
    });
  };
  d.fn.scrollTo = function (n, j, b) {
    if (typeof j == "object") {
      b = j;
      j = 0;
    }
    if (typeof b == "function") b = { onAfter: b };
    if (n == "max") n = 9e9;
    b = d.extend({}, k.defaults, b);
    j = j || b.speed || b.duration;
    b.queue = b.queue && b.axis.length > 1;
    if (b.queue) j /= 2;
    b.offset = p(b.offset);
    b.over = p(b.over);
    return this._scrollable()
      .each(function () {
        var q = this,
          r = d(q),
          f = n,
          s,
          g = {},
          u = r.is("html,body");
        switch (typeof f) {
          case "number":
          case "string":
            if (/^([+-]=)?\d+(\.\d+)?(px|%)?$/.test(f)) {
              f = p(f);
              break;
            }
            f = d(f, this);
          case "object":
            if (f.is || f.style) s = (f = d(f)).offset();
        }
        d.each(b.axis.split(""), function (a, i) {
          var e = i == "x" ? "Left" : "Top",
            h = e.toLowerCase(),
            c = "scroll" + e,
            l = q[c],
            m = k.max(q, i);
          if (s) {
            g[c] = s[h] + (u ? 0 : l - r.offset()[h]);
            if (b.margin) {
              g[c] -= parseInt(f.css("margin" + e)) || 0;
              g[c] -= parseInt(f.css("border" + e + "Width")) || 0;
            }
            g[c] += b.offset[h] || 0;
            if (b.over[h])
              g[c] += f[i == "x" ? "width" : "height"]() * b.over[h];
          } else {
            var o = f[h];
            g[c] =
              o.slice && o.slice(-1) == "%" ? (parseFloat(o) / 100) * m : o;
          }
          if (/^\d+$/.test(g[c])) g[c] = g[c] <= 0 ? 0 : Math.min(g[c], m);
          if (!a && b.queue) {
            if (l != g[c]) t(b.onAfterFirst);
            delete g[c];
          }
        });
        t(b.onAfter);
        function t(a) {
          r.animate(
            g,
            j,
            b.easing,
            a &&
              function () {
                a.call(this, n, b);
              }
          );
        }
      })
      .end();
  };
  k.max = function (a, i) {
    var e = i == "x" ? "Width" : "Height",
      h = "scroll" + e;
    if (!d(a).is("html,body")) return a[h] - d(a)[e.toLowerCase()]();
    var c = "client" + e,
      l = a.ownerDocument.documentElement,
      m = a.ownerDocument.body;
    return Math.max(l[h], m[h]) - Math.min(l[c], m[c]);
  };
  function p(a) {
    return typeof a == "object" ? a : { top: a, left: a };
  }
})(jQuery);
/** elem scroll **/
(function ($) {
  $.elemScroll = function (selector, direction) {
    var at = $(selector + ":in-viewport:first"),
      to;
    if (at) {
      to = at[direction == "n" ? "next" : "prev"](":visible");
    }
    if (!to.length) {
      to = $(selector + ":visible:first");
      if (!to.length)
        to = $(selector + ":visible:" + (direction == "n" ? "first" : "last"));
    }
    if (to) $.scrollTo(to.offset().top, 0);
  };
})(jQuery);
/* Jcrop v.0.9.8 by Kelly Hallman */
(function ($) {
  $.Jcrop = function (obj, opt) {
    var obj = obj,
      opt = opt;
    if (typeof obj !== "object") obj = $(obj)[0];
    if (typeof opt !== "object") opt = {};
    if (!("trackDocument" in opt)) {
      opt.trackDocument = $.browser.msie ? false : true;
      if ($.browser.msie && $.browser.version.split(".")[0] == "8")
        opt.trackDocument = true;
    }
    if (!("keySupport" in opt)) opt.keySupport = $.browser.msie ? false : true;
    var defaults = {
      trackDocument: false,
      baseClass: "jcrop",
      addClass: null,
      bgColor: "black",
      bgOpacity: 0.6,
      borderOpacity: 0.4,
      handleOpacity: 0.5,
      handlePad: 5,
      handleSize: 9,
      handleOffset: 5,
      edgeMargin: 14,
      aspectRatio: 0,
      keySupport: true,
      cornerHandles: true,
      sideHandles: true,
      drawBorders: true,
      dragEdges: true,
      boxWidth: 0,
      boxHeight: 0,
      boundary: 8,
      animationDelay: 20,
      swingSpeed: 3,
      allowSelect: true,
      allowMove: true,
      allowResize: true,
      minSelect: [0, 0],
      maxSize: [0, 0],
      minSize: [0, 0],
      onChange: function () {},
      onSelect: function () {},
    };
    var options = defaults;
    setOptions(opt);
    var $origimg = $(obj);
    var $img = $origimg.clone().removeAttr("id").css({ position: "absolute" });
    $img.width($origimg.width());
    $img.height($origimg.height());
    $origimg.after($img).hide();
    presize($img, options.boxWidth, options.boxHeight);
    var boundx = $img.width(),
      boundy = $img.height(),
      $div = $("<div />")
        .width(boundx)
        .height(boundy)
        .addClass(cssClass("holder"))
        .css({ position: "relative", backgroundColor: options.bgColor })
        .insertAfter($origimg)
        .append($img);
    if (options.addClass) $div.addClass(options.addClass);
    var $img2 = $("<img />")
      .attr("src", $img.attr("src"))
      .css("position", "absolute")
      .width(boundx)
      .height(boundy);
    var $img_holder = $("<div />")
      .width(pct(100))
      .height(pct(100))
      .css({ zIndex: 310, position: "absolute", overflow: "hidden" })
      .append($img2);
    var $hdl_holder = $("<div />")
      .width(pct(100))
      .height(pct(100))
      .css("zIndex", 320);
    var $sel = $("<div />")
      .css({ position: "absolute", zIndex: 300 })
      .insertBefore($img)
      .append($img_holder, $hdl_holder);
    var bound = options.boundary;
    var $trk = newTracker()
      .width(boundx + bound * 2)
      .height(boundy + bound * 2)
      .css({
        position: "absolute",
        top: px(-bound),
        left: px(-bound),
        zIndex: 290,
      })
      .mousedown(newSelection);
    var xlimit, ylimit, xmin, ymin;
    var xscale,
      yscale,
      enabled = true;
    var docOffset = getPos($img),
      btndown,
      lastcurs,
      dimmed,
      animating,
      shift_down;
    var Coords = (function () {
      var x1 = 0,
        y1 = 0,
        x2 = 0,
        y2 = 0,
        ox,
        oy;
      function setPressed(pos) {
        var pos = rebound(pos);
        x2 = x1 = pos[0];
        y2 = y1 = pos[1];
      }
      function setCurrent(pos) {
        var pos = rebound(pos);
        ox = pos[0] - x2;
        oy = pos[1] - y2;
        x2 = pos[0];
        y2 = pos[1];
      }
      function getOffset() {
        return [ox, oy];
      }
      function moveOffset(offset) {
        var ox = offset[0],
          oy = offset[1];
        if (0 > x1 + ox) ox -= ox + x1;
        if (0 > y1 + oy) oy -= oy + y1;
        if (boundy < y2 + oy) oy += boundy - (y2 + oy);
        if (boundx < x2 + ox) ox += boundx - (x2 + ox);
        x1 += ox;
        x2 += ox;
        y1 += oy;
        y2 += oy;
      }
      function getCorner(ord) {
        var c = getFixed();
        switch (ord) {
          case "ne":
            return [c.x2, c.y];
          case "nw":
            return [c.x, c.y];
          case "se":
            return [c.x2, c.y2];
          case "sw":
            return [c.x, c.y2];
        }
      }
      function getFixed() {
        if (!options.aspectRatio) return getRect();
        var aspect = options.aspectRatio,
          min_x = options.minSize[0] / xscale,
          min_y = options.minSize[1] / yscale,
          max_x = options.maxSize[0] / xscale,
          max_y = options.maxSize[1] / yscale,
          rw = x2 - x1,
          rh = y2 - y1,
          rwa = Math.abs(rw),
          rha = Math.abs(rh),
          real_ratio = rwa / rha,
          xx,
          yy;
        if (max_x == 0) {
          max_x = boundx * 10;
        }
        if (max_y == 0) {
          max_y = boundy * 10;
        }
        if (real_ratio < aspect) {
          yy = y2;
          w = rha * aspect;
          xx = rw < 0 ? x1 - w : w + x1;
          if (xx < 0) {
            xx = 0;
            h = Math.abs((xx - x1) / aspect);
            yy = rh < 0 ? y1 - h : h + y1;
          } else if (xx > boundx) {
            xx = boundx;
            h = Math.abs((xx - x1) / aspect);
            yy = rh < 0 ? y1 - h : h + y1;
          }
        } else {
          xx = x2;
          h = rwa / aspect;
          yy = rh < 0 ? y1 - h : y1 + h;
          if (yy < 0) {
            yy = 0;
            w = Math.abs((yy - y1) * aspect);
            xx = rw < 0 ? x1 - w : w + x1;
          } else if (yy > boundy) {
            yy = boundy;
            w = Math.abs(yy - y1) * aspect;
            xx = rw < 0 ? x1 - w : w + x1;
          }
        }
        if (xx > x1) {
          if (xx - x1 < min_x) {
            xx = x1 + min_x;
          } else if (xx - x1 > max_x) {
            xx = x1 + max_x;
          }
          if (yy > y1) {
            yy = y1 + (xx - x1) / aspect;
          } else {
            yy = y1 - (xx - x1) / aspect;
          }
        } else if (xx < x1) {
          if (x1 - xx < min_x) {
            xx = x1 - min_x;
          } else if (x1 - xx > max_x) {
            xx = x1 - max_x;
          }
          if (yy > y1) {
            yy = y1 + (x1 - xx) / aspect;
          } else {
            yy = y1 - (x1 - xx) / aspect;
          }
        }
        if (xx < 0) {
          x1 -= xx;
          xx = 0;
        } else if (xx > boundx) {
          x1 -= xx - boundx;
          xx = boundx;
        }
        if (yy < 0) {
          y1 -= yy;
          yy = 0;
        } else if (yy > boundy) {
          y1 -= yy - boundy;
          yy = boundy;
        }
        return (last = makeObj(flipCoords(x1, y1, xx, yy)));
      }
      function rebound(p) {
        if (p[0] < 0) p[0] = 0;
        if (p[1] < 0) p[1] = 0;
        if (p[0] > boundx) p[0] = boundx;
        if (p[1] > boundy) p[1] = boundy;
        return [p[0], p[1]];
      }
      function flipCoords(x1, y1, x2, y2) {
        var xa = x1,
          xb = x2,
          ya = y1,
          yb = y2;
        if (x2 < x1) {
          xa = x2;
          xb = x1;
        }
        if (y2 < y1) {
          ya = y2;
          yb = y1;
        }
        return [Math.round(xa), Math.round(ya), Math.round(xb), Math.round(yb)];
      }
      function getRect() {
        var xsize = x2 - x1;
        var ysize = y2 - y1;
        if (xlimit && Math.abs(xsize) > xlimit)
          x2 = xsize > 0 ? x1 + xlimit : x1 - xlimit;
        if (ylimit && Math.abs(ysize) > ylimit)
          y2 = ysize > 0 ? y1 + ylimit : y1 - ylimit;
        if (ymin && Math.abs(ysize) < ymin)
          y2 = ysize > 0 ? y1 + ymin : y1 - ymin;
        if (xmin && Math.abs(xsize) < xmin)
          x2 = xsize > 0 ? x1 + xmin : x1 - xmin;
        if (x1 < 0) {
          x2 -= x1;
          x1 -= x1;
        }
        if (y1 < 0) {
          y2 -= y1;
          y1 -= y1;
        }
        if (x2 < 0) {
          x1 -= x2;
          x2 -= x2;
        }
        if (y2 < 0) {
          y1 -= y2;
          y2 -= y2;
        }
        if (x2 > boundx) {
          var delta = x2 - boundx;
          x1 -= delta;
          x2 -= delta;
        }
        if (y2 > boundy) {
          var delta = y2 - boundy;
          y1 -= delta;
          y2 -= delta;
        }
        if (x1 > boundx) {
          var delta = x1 - boundy;
          y2 -= delta;
          y1 -= delta;
        }
        if (y1 > boundy) {
          var delta = y1 - boundy;
          y2 -= delta;
          y1 -= delta;
        }
        return makeObj(flipCoords(x1, y1, x2, y2));
      }
      function makeObj(a) {
        return {
          x: a[0],
          y: a[1],
          x2: a[2],
          y2: a[3],
          w: a[2] - a[0],
          h: a[3] - a[1],
        };
      }
      return {
        flipCoords: flipCoords,
        setPressed: setPressed,
        setCurrent: setCurrent,
        getOffset: getOffset,
        moveOffset: moveOffset,
        getCorner: getCorner,
        getFixed: getFixed,
      };
    })();
    var Selection = (function () {
      var start,
        end,
        dragmode,
        awake,
        hdep = 370;
      var borders = {};
      var handle = {};
      var seehandles = false;
      var hhs = options.handleOffset;
      if (options.drawBorders) {
        borders = {
          top: insertBorder("hline").css(
            "top",
            $.browser.msie ? px(-1) : px(0)
          ),
          bottom: insertBorder("hline"),
          left: insertBorder("vline"),
          right: insertBorder("vline"),
        };
      }
      if (options.dragEdges) {
        handle.t = insertDragbar("n");
        handle.b = insertDragbar("s");
        handle.r = insertDragbar("e");
        handle.l = insertDragbar("w");
      }
      options.sideHandles && createHandles(["n", "s", "e", "w"]);
      options.cornerHandles && createHandles(["sw", "nw", "ne", "se"]);
      function insertBorder(type) {
        var jq = $("<div />")
          .css({ position: "absolute", opacity: options.borderOpacity })
          .addClass(cssClass(type));
        $img_holder.append(jq);
        return jq;
      }
      function dragDiv(ord, zi) {
        var jq = $("<div />")
          .mousedown(createDragger(ord))
          .css({ cursor: ord + "-resize", position: "absolute", zIndex: zi });
        $hdl_holder.append(jq);
        return jq;
      }
      function insertHandle(ord) {
        return dragDiv(ord, hdep++)
          .css({
            top: px(-hhs + 1),
            left: px(-hhs + 1),
            opacity: options.handleOpacity,
          })
          .addClass(cssClass("handle"));
      }
      function insertDragbar(ord) {
        var s = options.handleSize,
          o = hhs,
          h = s,
          w = s,
          t = o,
          l = o;
        switch (ord) {
          case "n":
          case "s":
            w = pct(100);
            break;
          case "e":
          case "w":
            h = pct(100);
            break;
        }
        return dragDiv(ord, hdep++)
          .width(w)
          .height(h)
          .css({ top: px(-t + 1), left: px(-l + 1) });
      }
      function createHandles(li) {
        for (i in li) handle[li[i]] = insertHandle(li[i]);
      }
      function moveHandles(c) {
        var midvert = Math.round(c.h / 2 - hhs),
          midhoriz = Math.round(c.w / 2 - hhs),
          north = (west = -hhs + 1),
          east = c.w - hhs,
          south = c.h - hhs,
          x,
          y;
        "e" in handle &&
          handle.e.css({ top: px(midvert), left: px(east) }) &&
          handle.w.css({ top: px(midvert) }) &&
          handle.s.css({ top: px(south), left: px(midhoriz) }) &&
          handle.n.css({ left: px(midhoriz) });
        "ne" in handle &&
          handle.ne.css({ left: px(east) }) &&
          handle.se.css({ top: px(south), left: px(east) }) &&
          handle.sw.css({ top: px(south) });
        "b" in handle &&
          handle.b.css({ top: px(south) }) &&
          handle.r.css({ left: px(east) });
      }
      function moveto(x, y) {
        $img2.css({ top: px(-y), left: px(-x) });
        $sel.css({ top: px(y), left: px(x) });
      }
      function resize(w, h) {
        $sel.width(w).height(h);
      }
      function refresh() {
        var c = Coords.getFixed();
        Coords.setPressed([c.x, c.y]);
        Coords.setCurrent([c.x2, c.y2]);
        updateVisible();
      }
      function updateVisible() {
        if (awake) return update();
      }
      function update() {
        var c = Coords.getFixed();
        resize(c.w, c.h);
        moveto(c.x, c.y);
        options.drawBorders &&
          borders["right"].css({ left: px(c.w - 1) }) &&
          borders["bottom"].css({ top: px(c.h - 1) });
        seehandles && moveHandles(c);
        awake || show();
        options.onChange(unscale(c));
      }
      function show() {
        $sel.show();
        $img.css("opacity", options.bgOpacity);
        awake = true;
      }
      function release() {
        disableHandles();
        $sel.hide();
        $img.css("opacity", 1);
        awake = false;
      }
      function showHandles() {
        if (seehandles) {
          moveHandles(Coords.getFixed());
          $hdl_holder.show();
        }
      }
      function enableHandles() {
        seehandles = true;
        if (options.allowResize) {
          moveHandles(Coords.getFixed());
          $hdl_holder.show();
          return true;
        }
      }
      function disableHandles() {
        seehandles = false;
        $hdl_holder.hide();
      }
      function animMode(v) {
        (animating = v) ? disableHandles() : enableHandles();
      }
      function done() {
        animMode(false);
        refresh();
      }
      var $track = newTracker()
        .mousedown(createDragger("move"))
        .css({ cursor: "move", position: "absolute", zIndex: 360 });
      $img_holder.append($track);
      disableHandles();
      return {
        updateVisible: updateVisible,
        update: update,
        release: release,
        refresh: refresh,
        setCursor: function (cursor) {
          $track.css("cursor", cursor);
        },
        enableHandles: enableHandles,
        enableOnly: function () {
          seehandles = true;
        },
        showHandles: showHandles,
        disableHandles: disableHandles,
        animMode: animMode,
        done: done,
      };
    })();
    var Tracker = (function () {
      var onMove = function () {},
        onDone = function () {},
        trackDoc = options.trackDocument;
      if (!trackDoc) {
        $trk.mousemove(trackMove).mouseup(trackUp).mouseout(trackUp);
      }
      function toFront() {
        $trk.css({ zIndex: 450 });
        if (trackDoc) {
          $(document).mousemove(trackMove).mouseup(trackUp);
        }
      }
      function toBack() {
        $trk.css({ zIndex: 290 });
        if (trackDoc) {
          $(document).unbind("mousemove", trackMove).unbind("mouseup", trackUp);
        }
      }
      function trackMove(e) {
        onMove(mouseAbs(e));
      }
      function trackUp(e) {
        e.preventDefault();
        e.stopPropagation();
        if (btndown) {
          btndown = false;
          onDone(mouseAbs(e));
          options.onSelect(unscale(Coords.getFixed()));
          toBack();
          onMove = function () {};
          onDone = function () {};
        }
        return false;
      }
      function activateHandlers(move, done) {
        btndown = true;
        onMove = move;
        onDone = done;
        toFront();
        return false;
      }
      function setCursor(t) {
        $trk.css("cursor", t);
      }
      $img.before($trk);
      return { activateHandlers: activateHandlers, setCursor: setCursor };
    })();
    var KeyManager = (function () {
      var $keymgr = $('<input type="radio" />')
          .css({ position: "absolute", left: "-30px" })
          .keypress(parseKey)
          .blur(onBlur),
        $keywrap = $("<div />")
          .css({ position: "absolute", overflow: "hidden" })
          .append($keymgr);
      function watchKeys() {
        if (options.keySupport) {
          $keymgr.show();
          $keymgr.focus();
        }
      }
      function onBlur(e) {
        $keymgr.hide();
      }
      function doNudge(e, x, y) {
        if (options.allowMove) {
          Coords.moveOffset([x, y]);
          Selection.updateVisible();
        }
        e.preventDefault();
        e.stopPropagation();
      }
      function parseKey(e) {
        if (e.ctrlKey) return true;
        shift_down = e.shiftKey ? true : false;
        var nudge = shift_down ? 10 : 1;
        switch (e.keyCode) {
          case 37:
            doNudge(e, -nudge, 0);
            break;
          case 39:
            doNudge(e, nudge, 0);
            break;
          case 38:
            doNudge(e, 0, -nudge);
            break;
          case 40:
            doNudge(e, 0, nudge);
            break;
          case 27:
            Selection.release();
            break;
          case 9:
            return true;
        }
        return nothing(e);
      }
      if (options.keySupport) $keywrap.insertBefore($img);
      return { watchKeys: watchKeys };
    })();
    function px(n) {
      return "" + parseInt(n) + "px";
    }
    function pct(n) {
      return "" + parseInt(n) + "%";
    }
    function cssClass(cl) {
      return options.baseClass + "-" + cl;
    }
    function getPos(obj) {
      var pos = $(obj).offset();
      return [pos.left, pos.top];
    }
    function mouseAbs(e) {
      return [e.pageX - docOffset[0], e.pageY - docOffset[1]];
    }
    function myCursor(type) {
      if (type != lastcurs) {
        Tracker.setCursor(type);
        lastcurs = type;
      }
    }
    function startDragMode(mode, pos) {
      docOffset = getPos($img);
      Tracker.setCursor(mode == "move" ? mode : mode + "-resize");
      if (mode == "move")
        return Tracker.activateHandlers(createMover(pos), doneSelect);
      var fc = Coords.getFixed();
      var opp = oppLockCorner(mode);
      var opc = Coords.getCorner(oppLockCorner(opp));
      Coords.setPressed(Coords.getCorner(opp));
      Coords.setCurrent(opc);
      Tracker.activateHandlers(dragmodeHandler(mode, fc), doneSelect);
    }
    function dragmodeHandler(mode, f) {
      return function (pos) {
        if (!options.aspectRatio)
          switch (mode) {
            case "e":
              pos[1] = f.y2;
              break;
            case "w":
              pos[1] = f.y2;
              break;
            case "n":
              pos[0] = f.x2;
              break;
            case "s":
              pos[0] = f.x2;
              break;
          }
        else
          switch (mode) {
            case "e":
              pos[1] = f.y + 1;
              break;
            case "w":
              pos[1] = f.y + 1;
              break;
            case "n":
              pos[0] = f.x + 1;
              break;
            case "s":
              pos[0] = f.x + 1;
              break;
          }
        Coords.setCurrent(pos);
        Selection.update();
      };
    }
    function createMover(pos) {
      var lloc = pos;
      KeyManager.watchKeys();
      return function (pos) {
        Coords.moveOffset([pos[0] - lloc[0], pos[1] - lloc[1]]);
        lloc = pos;
        Selection.update();
      };
    }
    function oppLockCorner(ord) {
      switch (ord) {
        case "n":
          return "sw";
        case "s":
          return "nw";
        case "e":
          return "nw";
        case "w":
          return "ne";
        case "ne":
          return "sw";
        case "nw":
          return "se";
        case "se":
          return "nw";
        case "sw":
          return "ne";
      }
    }
    function createDragger(ord) {
      return function (e) {
        if (options.disabled) return false;
        if (ord == "move" && !options.allowMove) return false;
        btndown = true;
        startDragMode(ord, mouseAbs(e));
        e.stopPropagation();
        e.preventDefault();
        return false;
      };
    }
    function presize($obj, w, h) {
      var nw = $obj.width(),
        nh = $obj.height();
      if (nw > w && w > 0) {
        nw = w;
        nh = (w / $obj.width()) * $obj.height();
      }
      if (nh > h && h > 0) {
        nh = h;
        nw = (h / $obj.height()) * $obj.width();
      }
      xscale = $obj.width() / nw;
      yscale = $obj.height() / nh;
      $obj.width(nw).height(nh);
    }
    function unscale(c) {
      return {
        x: parseInt(c.x * xscale),
        y: parseInt(c.y * yscale),
        x2: parseInt(c.x2 * xscale),
        y2: parseInt(c.y2 * yscale),
        w: parseInt(c.w * xscale),
        h: parseInt(c.h * yscale),
      };
    }
    function doneSelect(pos) {
      var c = Coords.getFixed();
      if (c.w > options.minSelect[0] && c.h > options.minSelect[1]) {
        Selection.enableHandles();
        Selection.done();
      } else {
        Selection.release();
      }
      Tracker.setCursor(options.allowSelect ? "crosshair" : "default");
    }
    function newSelection(e) {
      if (options.disabled) return false;
      if (!options.allowSelect) return false;
      btndown = true;
      docOffset = getPos($img);
      Selection.disableHandles();
      myCursor("crosshair");
      var pos = mouseAbs(e);
      Coords.setPressed(pos);
      Tracker.activateHandlers(selectDrag, doneSelect);
      KeyManager.watchKeys();
      Selection.update();
      e.stopPropagation();
      e.preventDefault();
      return false;
    }
    function selectDrag(pos) {
      Coords.setCurrent(pos);
      Selection.update();
    }
    function newTracker() {
      var trk = $("<div></div>").addClass(cssClass("tracker"));
      $.browser.msie && trk.css({ opacity: 0, backgroundColor: "white" });
      return trk;
    }
    function animateTo(a) {
      var x1 = a[0] / xscale,
        y1 = a[1] / yscale,
        x2 = a[2] / xscale,
        y2 = a[3] / yscale;
      if (animating) return;
      var animto = Coords.flipCoords(x1, y1, x2, y2);
      var c = Coords.getFixed();
      var animat = (initcr = [c.x, c.y, c.x2, c.y2]);
      var interv = options.animationDelay;
      var x = animat[0];
      var y = animat[1];
      var x2 = animat[2];
      var y2 = animat[3];
      var ix1 = animto[0] - initcr[0];
      var iy1 = animto[1] - initcr[1];
      var ix2 = animto[2] - initcr[2];
      var iy2 = animto[3] - initcr[3];
      var pcent = 0;
      var velocity = options.swingSpeed;
      Selection.animMode(true);
      var animator = (function () {
        return function () {
          pcent += (100 - pcent) / velocity;
          animat[0] = x + (pcent / 100) * ix1;
          animat[1] = y + (pcent / 100) * iy1;
          animat[2] = x2 + (pcent / 100) * ix2;
          animat[3] = y2 + (pcent / 100) * iy2;
          if (pcent < 100) animateStart();
          else Selection.done();
          if (pcent >= 99.8) pcent = 100;
          setSelectRaw(animat);
        };
      })();
      function animateStart() {
        window.setTimeout(animator, interv);
      }
      animateStart();
    }
    function setSelect(rect) {
      setSelectRaw([
        rect[0] / xscale,
        rect[1] / yscale,
        rect[2] / xscale,
        rect[3] / yscale,
      ]);
    }
    function setSelectRaw(l) {
      Coords.setPressed([l[0], l[1]]);
      Coords.setCurrent([l[2], l[3]]);
      Selection.update();
    }
    function setOptions(opt) {
      if (typeof opt != "object") opt = {};
      options = $.extend(options, opt);
      if (typeof options.onChange !== "function")
        options.onChange = function () {};
      if (typeof options.onSelect !== "function")
        options.onSelect = function () {};
    }
    function tellSelect() {
      return unscale(Coords.getFixed());
    }
    function tellScaled() {
      return Coords.getFixed();
    }
    function setOptionsNew(opt) {
      setOptions(opt);
      interfaceUpdate();
    }
    function disableCrop() {
      options.disabled = true;
      Selection.disableHandles();
      Selection.setCursor("default");
      Tracker.setCursor("default");
    }
    function enableCrop() {
      options.disabled = false;
      interfaceUpdate();
    }
    function cancelCrop() {
      Selection.done();
      Tracker.activateHandlers(null, null);
    }
    function destroy() {
      $div.remove();
      $origimg.show();
    }
    function interfaceUpdate(alt) {
      options.allowResize
        ? alt
          ? Selection.enableOnly()
          : Selection.enableHandles()
        : Selection.disableHandles();
      Tracker.setCursor(options.allowSelect ? "crosshair" : "default");
      Selection.setCursor(options.allowMove ? "move" : "default");
      $div.css("backgroundColor", options.bgColor);
      if ("setSelect" in options) {
        setSelect(opt.setSelect);
        Selection.done();
        delete options.setSelect;
      }
      if ("trueSize" in options) {
        xscale = options.trueSize[0] / boundx;
        yscale = options.trueSize[1] / boundy;
      }
      xlimit = options.maxSize[0] || 0;
      ylimit = options.maxSize[1] || 0;
      xmin = options.minSize[0] || 0;
      ymin = options.minSize[1] || 0;
      if ("outerImage" in options) {
        $img.attr("src", options.outerImage);
        delete options.outerImage;
      }
      Selection.refresh();
    }
    $hdl_holder.hide();
    interfaceUpdate(true);
    var api = {
      animateTo: animateTo,
      setSelect: setSelect,
      setOptions: setOptionsNew,
      tellSelect: tellSelect,
      tellScaled: tellScaled,
      disable: disableCrop,
      enable: enableCrop,
      cancel: cancelCrop,
      focus: KeyManager.watchKeys,
      getBounds: function () {
        return [boundx * xscale, boundy * yscale];
      },
      getWidgetSize: function () {
        return [boundx, boundy];
      },
      release: Selection.release,
      destroy: destroy,
    };
    $origimg.data("Jcrop", api);
    return api;
  };
  $.fn.Jcrop = function (options) {
    function attachWhenDone(from) {
      var loadsrc = options.useImg || from.src;
      var img = new Image();
      img.onload = function () {
        $.Jcrop(from, options);
      };
      img.src = loadsrc;
    }
    if (typeof options !== "object") options = {};
    this.each(function () {
      if ($(this).data("Jcrop")) {
        if (options == "api") return $(this).data("Jcrop");
        else $(this).data("Jcrop").setOptions(options);
      } else attachWhenDone(this);
    });
    return this;
  };
})(jQuery);

/* Uploadify v2.1.4 */
//if(jQuery){(function(a){a.extend(a.fn,{uploadify:function(b){a(this).each(function(){var f=a.extend({id:a(this).attr("id"),uploader:"uploadify.swf",script:"uploadify.php",expressInstall:null,folder:"",height:30,width:120,cancelImg:"cancel.png",wmode:"opaque",scriptAccess:"sameDomain",fileDataName:"Filedata",method:"POST",queueSizeLimit:999,simUploadLimit:1,queueID:false,displayData:"percentage",removeCompleted:true,onInit:function(){},onSelect:function(){},onSelectOnce:function(){},onQueueFull:function(){},onCheck:function(){},onCancel:function(){},onClearQueue:function(){},onError:function(){},onProgress:function(){},onComplete:function(){},onAllComplete:function(){}},b);a(this).data("settings",f);var e=location.pathname;e=e.split("/");e.pop();e=e.join("/")+"/";var g={};g.uploadifyID=f.id;g.pagepath=e;if(f.buttonImg){g.buttonImg=escape(f.buttonImg)}if(f.buttonText){g.buttonText=escape(f.buttonText)}if(f.rollover){g.rollover=true}g.script=f.script;g.folder=escape(f.folder);if(f.scriptData){var h="";for(var d in f.scriptData){h+="&"+d+"="+f.scriptData[d]}g.scriptData=escape(h.substr(1))}g.width=f.width;g.height=f.height;g.wmode=f.wmode;g.method=f.method;g.queueSizeLimit=f.queueSizeLimit;g.simUploadLimit=f.simUploadLimit;if(f.hideButton){g.hideButton=true}if(f.fileDesc){g.fileDesc=f.fileDesc}if(f.fileExt){g.fileExt=f.fileExt}if(f.multi){g.multi=true}if(f.auto){g.auto=true}if(f.sizeLimit){g.sizeLimit=f.sizeLimit}if(f.checkScript){g.checkScript=f.checkScript}if(f.fileDataName){g.fileDataName=f.fileDataName}if(f.queueID){g.queueID=f.queueID}if(f.onInit()!==false){a(this).css("display","none");a(this).after('<div id="'+a(this).attr("id")+'Uploader"></div>');swfobject.embedSWF(f.uploader,f.id+"Uploader",f.width,f.height,"9.0.24",f.expressInstall,g,{quality:"high",wmode:f.wmode,allowScriptAccess:f.scriptAccess},{},function(i){if(typeof(f.onSWFReady)=="function"&&i.success){f.onSWFReady()}});if(f.queueID==false){a("#"+a(this).attr("id")+"Uploader").after('<div id="'+a(this).attr("id")+'Queue" class="uploadifyQueue"></div>')}else{a("#"+f.queueID).addClass("uploadifyQueue")}}if(typeof(f.onOpen)=="function"){a(this).bind("uploadifyOpen",f.onOpen)}a(this).bind("uploadifySelect",{action:f.onSelect,queueID:f.queueID},function(k,i,j){if(k.data.action(k,i,j)!==false){var l=Math.round(j.size/1024*100)*0.01;var m="KB";if(l>1000){l=Math.round(l*0.001*100)*0.01;m="MB"}var n=l.toString().split(".");if(n.length>1){l=n[0]+"."+n[1].substr(0,2)}else{l=n[0]}if(j.name.length>20){fileName=j.name.substr(0,20)+"..."}else{fileName=j.name}queue="#"+a(this).attr("id")+"Queue";if(k.data.queueID){queue="#"+k.data.queueID}a(queue).append('<div id="'+a(this).attr("id")+i+'" class="uploadifyQueueItem"><div class="cancel"><a href="javascript:jQuery(\'#'+a(this).attr("id")+"').uploadifyCancel('"+i+'\')"><img src="'+f.cancelImg+'" border="0" /></a></div><span class="fileName">'+fileName+" ("+l+m+')</span><span class="percentage"></span><div class="uploadifyProgress"><div id="'+a(this).attr("id")+i+'ProgressBar" class="uploadifyProgressBar"><!--Progress Bar--></div></div></div>')}});a(this).bind("uploadifySelectOnce",{action:f.onSelectOnce},function(i,j){i.data.action(i,j);if(f.auto){if(f.checkScript){a(this).uploadifyUpload(null,false)}else{a(this).uploadifyUpload(null,true)}}});a(this).bind("uploadifyQueueFull",{action:f.onQueueFull},function(i,j){if(i.data.action(i,j)!==false){alert("The queue is full.  The max size is "+j+".")}});a(this).bind("uploadifyCheckExist",{action:f.onCheck},function(n,m,l,k,p){var j=new Object();j=l;j.folder=(k.substr(0,1)=="/")?k:e+k;if(p){for(var i in l){var o=i}}a.post(m,j,function(s){for(var q in s){if(n.data.action(n,s,q)!==false){var r=confirm("Do you want to replace the file "+s[q]+"?");if(!r){document.getElementById(a(n.target).attr("id")+"Uploader").cancelFileUpload(q,true,true)}}}if(p){document.getElementById(a(n.target).attr("id")+"Uploader").startFileUpload(o,true)}else{document.getElementById(a(n.target).attr("id")+"Uploader").startFileUpload(null,true)}},"json")});a(this).bind("uploadifyCancel",{action:f.onCancel},function(n,j,m,o,i,l){if(n.data.action(n,j,m,o,l)!==false){if(i){var k=(l==true)?0:250;a("#"+a(this).attr("id")+j).fadeOut(k,function(){a(this).remove()})}}});a(this).bind("uploadifyClearQueue",{action:f.onClearQueue},function(k,j){var i=(f.queueID)?f.queueID:a(this).attr("id")+"Queue";if(j){a("#"+i).find(".uploadifyQueueItem").remove()}if(k.data.action(k,j)!==false){a("#"+i).find(".uploadifyQueueItem").each(function(){var l=a(".uploadifyQueueItem").index(this);a(this).delay(l*100).fadeOut(250,function(){a(this).remove()})})}});var c=[];a(this).bind("uploadifyError",{action:f.onError},function(m,i,l,k){if(m.data.action(m,i,l,k)!==false){var j=new Array(i,l,k);c.push(j);a("#"+a(this).attr("id")+i).find(".percentage").text(" - "+k.type+" Error");a("#"+a(this).attr("id")+i).find(".uploadifyProgress").hide();a("#"+a(this).attr("id")+i).addClass("uploadifyError")}});if(typeof(f.onUpload)=="function"){a(this).bind("uploadifyUpload",f.onUpload)}a(this).bind("uploadifyProgress",{action:f.onProgress,toDisplay:f.displayData},function(k,i,j,l){if(k.data.action(k,i,j,l)!==false){a("#"+a(this).attr("id")+i+"ProgressBar").animate({width:l.percentage+"%"},250,function(){if(l.percentage==100){a(this).closest(".uploadifyProgress").fadeOut(250,function(){a(this).remove()})}});if(k.data.toDisplay=="percentage"){displayData=" - "+l.percentage+"%"}if(k.data.toDisplay=="speed"){displayData=" - "+l.speed+"KB/s"}if(k.data.toDisplay==null){displayData=" "}a("#"+a(this).attr("id")+i).find(".percentage").text(displayData)}});a(this).bind("uploadifyComplete",{action:f.onComplete},function(l,i,k,j,m){if(l.data.action(l,i,k,unescape(j),m)!==false){a("#"+a(this).attr("id")+i).find(".percentage").text(" - Completed");if(f.removeCompleted){a("#"+a(l.target).attr("id")+i).fadeOut(250,function(){a(this).remove()})}a("#"+a(l.target).attr("id")+i).addClass("completed")}});if(typeof(f.onAllComplete)=="function"){a(this).bind("uploadifyAllComplete",{action:f.onAllComplete},function(i,j){if(i.data.action(i,j)!==false){c=[]}})}})},uploadifySettings:function(f,j,c){var g=false;a(this).each(function(){if(f=="scriptData"&&j!=null){if(c){var i=j}else{var i=a.extend(a(this).data("settings").scriptData,j)}var l="";for(var k in i){l+="&"+k+"="+i[k]}j=escape(l.substr(1))}g=document.getElementById(a(this).attr("id")+"Uploader").updateSettings(f,j)});if(j==null){if(f=="scriptData"){var b=unescape(g).split("&");var e=new Object();for(var d=0;d<b.length;d++){var h=b[d].split("=");e[h[0]]=h[1]}g=e}}return g},uploadifyUpload:function(b,c){a(this).each(function(){if(!c){c=false}document.getElementById(a(this).attr("id")+"Uploader").startFileUpload(b,c)})},uploadifyCancel:function(b){a(this).each(function(){document.getElementById(a(this).attr("id")+"Uploader").cancelFileUpload(b,true,true,false)})},uploadifyClearQueue:function(){a(this).each(function(){document.getElementById(a(this).attr("id")+"Uploader").clearFileUploadQueue(false)})}})})(jQuery)};
/**
 * @author alexander.farkas
 * @version 1.4.1
 */
(function ($) {
  var baseClasses = /ui-checkbox|ui-radio/;
  $.widget("ui.checkBox", {
    options: {
      hideInput: true,
      addVisualElement: true,
      addLabel: true,
      _delegated: false,
    },
    _create: function () {
      var that = this,
        opts = this.options;
      if (!this.element.is(":radio,:checkbox")) {
        if ($.nodeName(this.element[0], "input")) {
          return false;
        }
        this._addDelegate();
        this.updateContainer();
        return false;
      }
      this.labels = $([]);

      this.checkedStatus = false;
      this.disabledStatus = false;
      this.hoverStatus = false;

      this.radio = this.element.is(":radio");

      this.visualElement = $([]);
      if (opts.hideInput) {
        this.element.addClass("ui-helper-hidden-accessible");
        if (opts.addVisualElement) {
          this.visualElement = $("<span />").addClass(
            this.radio ? "ui-radio" : "ui-checkbox"
          );
          this.element.after(this.visualElement[0]);
        }
      }

      if (opts.addLabel) {
        this.labels = $("label[for=" + this.element.attr("id") + "]").addClass(
          this.radio ? "ui-radio" : "ui-checkbox"
        );
      }
      if (!opts._delegated) {
        this._addEvents();
      }
      this.initialized = true;
      this.reflectUI({ type: "initialReflect" });
      return undefined;
    },
    updateContainer: function () {
      if (
        !this.element.is(":radio,:checkbox") &&
        !$.nodeName(this.element[0], "input")
      ) {
        $("input", this.element[0])
          .filter(function () {
            return !$.data(this, "checkBox");
          })
          .checkBox($.extend({}, this.options, { _delegated: true }));
      }
    },
    _addDelegate: function () {
      var opts = this.options,
        toggleHover = function (e, that) {
          if (!that) {
            return;
          }
          that.hover = !!(
            e.type == "focus" ||
            e.type == "mouseenter" ||
            e.type == "focusin" ||
            e.type == "mouseover"
          );
          that._changeStateClassChain.call(that);
          return undefined;
        };
      this.element
        .bind("click", function (e) {
          if (!$.nodeName(e.target, "input")) {
            return;
          }
          var inst = ($.data(e.target) || {}).checkBox;
          if (!inst) {
            return;
          }
          inst.reflectUI.call(inst, e.target, e);
        })
        .bind("focusin.checkBox focusout.checkBox", function (e) {
          if (!$.nodeName(e.target, "input")) {
            return;
          }
          var inst = ($.data(e.target) || {}).checkBox;
          toggleHover(e, inst);
        });

      if (opts.hideInput) {
        this.element.bind("usermode", function (e) {
          if (!e.enabled) {
            return;
          }
          $("input", this).each(function () {
            var inst = ($.data(this) || {}).checkBox;
            inst && inst.destroy.call(inst, true);
          });
        });
      }

      if (opts.addVisualElement) {
        this.element
          .bind("mouseover.checkBox mouseout.checkBox", function (e) {
            if (!$.nodeName(e.target, "span")) {
              return;
            }
            var inst = ($.data($(e.target).prev()[0]) || {}).checkBox;
            toggleHover(e, inst);
          })
          .bind("click.checkBox", function (e) {
            if (
              !$.nodeName(e.target, "span") ||
              !baseClasses.test(e.target.className || "")
            ) {
              return;
            }
            $(e.target).prev()[0].click();
            return false;
          });
      }
      if (opts.addLabel) {
        this.element.delegate(
          "label.ui-radio, label.ui-checkbox",
          "mouseenter.checkBox mouseleave.checkBox",
          function (e) {
            var inst = (
              $.data(document.getElementById($(this).attr("for"))) || {}
            ).checkBox;
            toggleHover(e, inst);
          }
        );
      }
    },
    _addEvents: function () {
      var that = this,
        opts = this.options,
        toggleHover = function (e) {
          if (that.disabledStatus) {
            return false;
          }
          that.hover = e.type == "focus" || e.type == "mouseenter";
          that._changeStateClassChain();
          return undefined;
        };
      this.element
        .bind("click.checkBox", $.proxy(this, "reflectUI"))
        .bind("focus.checkBox blur.checkBox", toggleHover);
      if (opts.hideInput) {
        this.element.bind("usermode", function (e) {
          e.enabled && that.destroy.call(that, true);
        });
      }
      if (opts.addVisualElement) {
        this.visualElement
          .bind("mouseenter.checkBox mouseleave.checkBox", toggleHover)
          .bind("click.checkBox", function (e) {
            that.element[0].click();
            return false;
          });
      }
      if (opts.addLabel) {
        this.labels.bind(
          "mouseenter.checkBox mouseleave.checkBox",
          toggleHover
        );
      }
    },
    _changeStateClassChain: function () {
      var allElements = this.labels.add(this.visualElement),
        stateClass = "",
        baseClass = "ui-" + (this.radio ? "radio" : "checkbox");
      if (this.checkedStatus) {
        stateClass += "-checked";
        allElements.addClass(baseClass + "-checked");
      } else {
        allElements.removeClass(baseClass + "-checked");
      }

      if (this.disabledStatus) {
        stateClass += "-disabled";
        allElements.addClass(baseClass + "-disabled");
      } else {
        allElements.removeClass(baseClass + "-disabled");
      }
      if (this.hover) {
        stateClass += "-hover";
        allElements.addClass(baseClass + "-hover");
      } else {
        allElements.removeClass(baseClass + "-hover");
      }

      baseClass += "-state";
      if (stateClass) {
        stateClass = baseClass + stateClass;
      }

      function switchStateClass() {
        var classes = this.className.split(" "),
          found = false;
        $.each(classes, function (i, classN) {
          if (classN.indexOf(baseClass) === 0) {
            found = true;
            classes[i] = stateClass;
            return false;
          }
          return undefined;
        });
        if (!found) {
          classes.push(stateClass);
        }
        this.className = classes.join(" ");
      }

      this.labels.each(switchStateClass);
      this.visualElement.each(switchStateClass);
    },
    destroy: function (onlyCss) {
      this.element.removeClass("ui-helper-hidden-accessible");
      this.visualElement.addClass("ui-helper-hidden");
      if (!onlyCss) {
        var o = this.options;
        this.element.unbind(".checkBox");
        this.visualElement.remove();
        this.labels
          .unbind(".checkBox")
          .removeClass("ui-state-hover ui-state-checked ui-state-disabled");
      }
    },

    disable: function () {
      this.element[0].disabled = true;
      this.reflectUI({ type: "manuallyDisabled" });
    },

    enable: function () {
      this.element[0].disabled = false;
      this.reflectUI({ type: "manuallyenabled" });
    },

    toggle: function (e) {
      this.changeCheckStatus(this.element.is(":checked") ? false : true, e);
    },

    changeCheckStatus: function (status, e) {
      if (e && e.type == "click" && this.element[0].disabled) {
        return false;
      }
      this.element.attr({ checked: status });
      this.reflectUI(
        e || {
          type: "changeCheckStatus",
        }
      );
      return undefined;
    },

    propagate: function (n, e, _noGroupReflect) {
      if (!e || e.type != "initialReflect") {
        if (this.radio && !_noGroupReflect) {
          //dynamic
          $(document.getElementsByName(this.element.attr("name"))).checkBox(
            "reflectUI",
            e,
            true
          );
        }
        return this._trigger(n, e, {
          options: this.options,
          checked: this.checkedStatus,
          labels: this.labels,
          disabled: this.disabledStatus,
        });
      }
      return undefined;
    },

    reflectUI: function (e) {
      var oldChecked = this.checkedStatus,
        oldDisabledStatus = this.disabledStatus;
      this.disabledStatus = this.element.is(":disabled");
      this.checkedStatus = this.element.is(":checked");

      if (
        this.disabledStatus != oldDisabledStatus ||
        this.checkedStatus !== oldChecked
      ) {
        this._changeStateClassChain();

        this.disabledStatus != oldDisabledStatus &&
          this.propagate("disabledChange", e);

        this.checkedStatus !== oldChecked && this.propagate("change", e);
      }
    },
  });
})(jQuery);
/*
 * jQuery UI Autocomplete HTML Extension
 *
 * Copyright 2010, Scott González (https://scottgonzalez.com)
 * Dual licensed under the MIT or GPL Version 2 licenses.
 *
 * https://github.com/scottgonzalez/jquery-ui-extensions
 */
(function ($) {
  var proto = $.ui.autocomplete.prototype,
    initSource = proto._initSource;
  function filter(array, term) {
    var matcher = new RegExp($.ui.autocomplete.escapeRegex(term), "i");
    return $.grep(array, function (value) {
      return matcher.test(
        $("<div>")
          .html(value.label || value.value || value)
          .text()
      );
    });
  }
  $.extend(proto, {
    _initSource: function () {
      if (this.options.html && $.isArray(this.options.source)) {
        this.source = function (request, response) {
          response(filter(this.options.source, request.term));
        };
      } else {
        initSource.call(this);
      }
    },
    _renderItem: function (ul, item) {
      return $("<li></li>")
        .data("item.autocomplete", item)
        .append($("<a></a>")[this.options.html ? "html" : "text"](item.label))
        .appendTo(ul);
    },
  });
})(jQuery);
// Ajax upload
jQuery.extend({
  handleError: function () {},

  createUploadIframe: function (id, uri) {
    //create frame
    var frameId = "jUploadFrame" + id;
    var iframeHtml =
      '<iframe id="' +
      frameId +
      '" name="' +
      frameId +
      '" style="position:absolute; top:-9999px; left:-9999px"';
    if (window.ActiveXObject) {
      if (typeof uri == "boolean") {
        iframeHtml += ' src="' + "javascript:false" + '"';
      } else if (typeof uri == "string") {
        iframeHtml += ' src="' + uri + '"';
      }
    }
    iframeHtml += " />";
    jQuery(iframeHtml).appendTo(document.body);

    return jQuery("#" + frameId).get(0);
  },
  createUploadForm: function (id, fileElementId, data) {
    //create form
    var formId = "jUploadForm" + id;
    var fileId = "jUploadFile" + id;
    var form = jQuery(
      '<form  action="" method="POST" name="' +
        formId +
        '" id="' +
        formId +
        '" enctype="multipart/form-data"></form>'
    );
    if (data) {
      for (var i in data) {
        jQuery(
          '<input type="hidden" name="' + i + '" value="' + data[i] + '" />'
        ).appendTo(form);
      }
    }
    var oldElement = jQuery("#" + fileElementId);
    var newElement = jQuery(oldElement).clone();
    jQuery(oldElement).attr("id", fileId);
    jQuery(oldElement).before(newElement);
    jQuery(oldElement).appendTo(form);

    //set attributes
    jQuery(form).css("position", "absolute");
    jQuery(form).css("top", "-1200px");
    jQuery(form).css("left", "-1200px");
    jQuery(form).appendTo("body");
    return form;
  },

  ajaxFileUpload: function (s) {
    // TODO introduce global settings, allowing the client to modify them for all requests, not only timeout
    s = jQuery.extend({}, jQuery.ajaxSettings, s);
    var id = new Date().getTime();
    var form = jQuery.createUploadForm(
      id,
      s.fileElementId,
      typeof s.data == "undefined" ? false : s.data
    );
    var io = jQuery.createUploadIframe(id, s.secureuri);
    var frameId = "jUploadFrame" + id;
    var formId = "jUploadForm" + id;
    // Watch for a new set of requests
    if (s.global && !jQuery.active++) {
      jQuery.event.trigger("ajaxStart");
    }
    var requestDone = false;
    // Create the request object
    var xml = {};
    if (s.global) jQuery.event.trigger("ajaxSend", [xml, s]);
    // Wait for a response to come back
    var uploadCallback = function (isTimeout) {
      var io = document.getElementById(frameId);
      try {
        if (io.contentWindow) {
          xml.responseText = io.contentWindow.document.body
            ? io.contentWindow.document.body.innerHTML
            : null;
          xml.responseXML = io.contentWindow.document.XMLDocument
            ? io.contentWindow.document.XMLDocument
            : io.contentWindow.document;
        } else if (io.contentDocument) {
          xml.responseText = io.contentDocument.document.body
            ? io.contentDocument.document.body.innerHTML
            : null;
          xml.responseXML = io.contentDocument.document.XMLDocument
            ? io.contentDocument.document.XMLDocument
            : io.contentDocument.document;
        }
      } catch (e) {
        jQuery.handleError(s, xml, null, e);
      }
      if (xml || isTimeout == "timeout") {
        requestDone = true;
        var status;
        status = isTimeout != "timeout" ? "success" : "error";
        // Make sure that the request was successful or notmodified
        if (status != "error") {
          // process the data (runs the xml through httpData regardless of callback)
          var data = jQuery.uploadHttpData(xml, s.dataType);
          // If a local callback was specified, fire it and pass it the data
          if (s.success) s.success(data, status);

          // Fire the global callback
          if (s.global) jQuery.event.trigger("ajaxSuccess", [xml, s]);
        }

        // The request was completed
        if (s.global) jQuery.event.trigger("ajaxComplete", [xml, s]);

        // Handle the global AJAX counter
        if (s.global && !--jQuery.active) jQuery.event.trigger("ajaxStop");

        // Process result
        if (s.complete) s.complete(xml, status);

        jQuery(io).unbind();

        setTimeout(function () {
          try {
            jQuery(io).remove();
            jQuery(form).remove();
          } catch (e) {
            jQuery.handleError(s, xml, null, e);
          }
        }, 100);

        xml = null;
      }
    };
    // Timeout checker
    if (s.timeout > 0) {
      setTimeout(function () {
        // Check to see if the request is still happening
        if (!requestDone) uploadCallback("timeout");
      }, s.timeout);
    }
    try {
      var form = jQuery("#" + formId);
      jQuery(form).attr("action", s.url);
      jQuery(form).attr("method", "POST");
      jQuery(form).attr("target", frameId);
      if (form.encoding) {
        jQuery(form).attr("encoding", "multipart/form-data");
      } else {
        jQuery(form).attr("enctype", "multipart/form-data");
      }
      jQuery(form).submit();
    } catch (e) {
      jQuery.handleError(s, xml, null, e);
    }

    jQuery("#" + frameId).load(uploadCallback);
    return { abort: function () {} };
  },

  uploadHttpData: function (r, type) {
    var data = !type;
    data = type == "xml" || data ? r.responseXML : r.responseText;
    // If the type is "script", eval it in global context
    if (type == "script") jQuery.globalEval(data);
    // Get the JavaScript object, if JSON is used.
    if (type == "json") eval("data = " + data);
    // evaluate scripts within html
    if (type == "html") jQuery("<div>").html(data).evalScripts();

    return data;
  },
});
/* sizeLimit 1.1 (by marco-, RodolfoGS) */
(function ($) {
  $.fn.sizeLimit = function (opts) {
    opts = $.extend({ size: 255, sizeShow: 250 }, opts || {});
    return this.each(function () {
      var size = 0,
        limitSize = false,
        limitShow = false,
        id = $(this).attr("id"),
        counter = $("span[data-sizelimit=" + id + "]"),
        button = $(
          "a[data-sizelimit=" + id + "],button[data-sizelimit=" + id + "]"
        );
      $(this).bind("keypress keydown keyup focus blur", function () {
        var newSize = $(this).val().length;
        if (newSize === size) return;
        size = newSize;
        var limit = size > opts.size;
        if (limit !== limitSize) {
          limitSize = limit;
          if (limit) {
            $(counter).addClass("negative").removeClass("positive");
            button.button("disable");
          } else {
            $(counter).addClass("positive").removeClass("negative");
            button.button("enable");
          }
        }
        var limit = size > opts.sizeShow;
        if (limit !== limitShow) {
          limitShow = limit;
          if (limit) $(counter).show().addClass("positive");
          else $(counter).hide();
        }
        if (limitShow) $(counter).html(opts.size - size);
      });
    });
  };
})(jQuery);
/* Textlimit 1.1 (by RodolfoGS) */
(function ($) {
  $.fn.textlimit = function (opts) {
    opts = $.extend({ suffix: "" }, opts || {});
    return this.each(function () {
      var width = parseInt($(this).data("width"));
      if (
        $(this).css("max-width") != "none" &&
        parseInt($(this).css("max-width")) == width
      )
        width--;
      var textOriginal = (text = $.trim($(this).html()));
      while ($(this).width() > width && text.length > 1) {
        text = text.substr(0, text.length - 1);
        $(this).html(text + opts.suffix);
      }
      if (!text.length) $(this).html(textOriginal);
    });
  };
})(jQuery);
