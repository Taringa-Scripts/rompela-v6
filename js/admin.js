/* ADMIN */

var admin = {
	notes: {
		add: function(){
			var t = $('#body_comm');
			if(!$.trim(t.val())){ t.focus(); return false; }
			ajax('admin-notes', 'new', { id: t.val(), uid: global_data.uid }, {
				success: function(data){
					$(tmpl('new_note_tmpl', data)).insertAfter('#ann');
				}
			});
		}
	}
};

/*function admin_notes(action, id) {
	if(action != 'edit' && action != 'delete' && action != 'new' && action != 'edit2' && action != 'quote') { return false; }
	mdiv();
    $.ajax({
      type: 'POST',
      url: script_url + '/ajax/admin-notes.php',
      dataType: (action=='new'  ? 'json' : 'html'),
      data: 'sa=' + action + '&id=' + encodeURIComponent(id) + uid,
      success: function(t) {
        if(t.error||(typeof t=="string"&&t.charAt(0)=='0')) { mdiv('error', (t.error ? t.error : t.substring(1))); return false; }
        if(action == 'new') {
            $('<blockquote id="block_'+t.id+'" style="display:none;"><div class="cita">'+t.title+'<div class="box_rss"><img width="10" height="10" src="/images/citar.png" onclick="admin_notes(\'quote\', '+t.id+');" style="cursor:pointer;" title="Citar" alt="Citar" /> <img style="cursor:pointer;" src="/images/editar.png" onclick="admin_notes(\'edit\', '+t.id+');" alt="Editar" title="Editar" /> <img style="cursor:pointer;" src="/images/borrar.png" onclick="if(confirm(\'&iquest;Seguro que quieres borrar esta nota?\')){admin_notes(\'delete\', '+t.id+');}" alt="Borrar" title="Borrar" /></div></div><div class="citacuerpo" id="cita_cuerpo_'+t.id+'"><p>'+t.message+'</p></div></blockquote>').insertBefore($('#block_'+first_node));
            if(first_node == 'nn') { $('#block_nn').hide(); }
            $('<br />').insertBefore($('#block_'+first_node));
            first_node = t.id;
            $('#block_'+t.id).slideDown('normal');
            $('#markItUp').val('');
        } else if(action == 'delete') {
		    $('#block_'+id).slideUp('fast');
        } else if(action == 'edit') {
            $('#cita_cuerpo_'+id).html('<textarea name="message" class="agregar cuerpo" style="height:200px;width:100%;" id="edit_textarea_'+id+'">'+t+'</textarea><br /><input type="button" class="button" style="font-size:11px;" onclick="admin_notes(\'edit2\', \''+id+'\' + \':\' + document.getElementById(\'edit_textarea_'+id+'\').value);" value="Editar nota" />');
        } else if(action == 'edit2') {
            var spl = id.split(':');
           	$('#cita_cuerpo_'+spl[0]).html('<p>'+t+'</p>');
        } else {
            var m = $('#markItUp');
            m.val(m.val()+(empty(m.val())?'':"\n")+t+"\n");
            $.scrollTo(0, 500);
        }
      }
	});
}

var ra;
function admin_rank(form) {
	if(!ra || (ra != 'check' && ra != 'change')) { return false; }
    if(!form.st[0].checked && !form.st[1].checked || form.user.value == '') { return false; }
    mdiv();
    var st = (form.st[0].checked ? 'id' : 'nick');
    var fr = (ra == 'change' ? $(form.rank).val() : '');
    $.ajax({
      type: 'GET',
      url: script_url + '/ajax/admin-rank.php',
      data: 'sa=' + ra + '&user=' + form.user.value + '&st=' + st + '&rank=' + fr + uid,
	  success: function(t) {
	    if(t.substring(0, 1) == '0') {
            mdiv('error', t.substring(1));
            return false;
        }
        mdiv('ok', (ra == 'check' ? 'Usuario v&aacute;lido' : 'Rango actualizado'));
        if(ra == 'check') {
            var spl = t.split('SEP');
            $('#form_select').slideUp('normal', function(){$(this).html(spl[1]).delay(1000).slideDown('normal');});
            $('#user_data').html(spl[0]).show();
        }
        return false;
      }
	});
}

function admin_ban(ac, form) {
	if(!ra || (ra != 'check' && ra != 'ban') || !ac || (ac != '1' && ac != '2')) { return false; }
    if(!form.st[0].checked && !form.st[1].checked || form.user.value == '') { alert('Selecciona un usuario'); return false; }
    if(ra == 'ban'  && ac != '2' && form.reason.value == '') { alert('Pon una razon'); return false; }
    mdiv();
   	var st = (form.st[0].checked ? 'id' : 'nick');
    if(ra == 'check' || ac == '2') {
    	var end = 'permanent';
    } else {
    	var end = (!form.permanent.checked ? form.eday.value + '-' + form.emonth.value + '-' + form.eyear.value + '-' + form.ehour.value + '-' + form.eminutes.value : 'permanent');
    }
	if(ra == 'ban' && ac == '1') {
		var ballq = (form.alli.checked ? '1' : '');
		var block = (form.lock.checked ? '1' : '');
	}
    $.ajax({
      type: 'POST',
      url: script_url + '/ajax/admin-ban.php',
      data: 'sa=' + ra + '&user=' + form.user.value + '&st=' + st + '&ac=' + ac + '&end=' + end + '&ban=' + form.ban.value + '&reason=' + (ra == 'check' || ac == '2' ? '1' : form.reason.value) + '&all=' + ballq + '&lock=' + block + uid,
	  success: function(t) {
	    if(t.substring(0, 1) == '0') {alert('lets fok!');
            mdiv('error', t.substring(1));
            return false;
        }
        mdiv('ok', (ra == 'check' ? 'Usuario v&aacute;lido' : 'Usuario ' + (ac == '1' ? 'baneado' : 'desbaneado')));
        if(ra == 'check') {
            var spl = t.split('SEP');
            $('#form_select').slideUp('normal', function(){$(this).html(spl[1]).delay(1000).slideDown('normal');});
            $('#user_data').html(spl[0]).show();
        }
        return false;
      }
	});
}

function admin_complaints_action(sa, post) {
	if(!confirm('\xBFSeguro que quieres ' + (sa == 'accept' ? 'aceptar' : (sa == 'validate' ? 'validar' : 'rechazar')) + ' esta denuncia?')) { return false; }
	if(sa != 'accept' && sa != 'reject' && sa != 'validate') { return false; }
    var draft = (sa == 'accept' && confirm('\xBFQuieres enviar el post a borradores?') ? '1' : '0');
    $.ajax({
      type: 'GET',
      url: script_url + '/ajax/admin-complaints.php',
      data: 'sa=' + (sa == 'validate' ? 'accept&validate=1' : sa) + '&id=' + post + '&draft=' + draft + uid,
      success: function(t) {
        if(t.substring(0, 1) == '0') { alert(t.substring(1)); return false; }
        $('#post_d_' + post).slideUp('fast', function(){$(this).html('La denuncia ha sido ' + (sa == 'accept' ? 'aceptada' : (sa == 'validate' ? 'validada' : 'rechazada'))).slideDown('slow');});
      }
	});
}

function admin_complaints_show(link, post, n) {
    var s = $(link).attr('href') == '#s';
	if(n == 'all') {
    	if(s) {
        	$('.pc' + post).slideDown('normal');
            $('.link' + post).html('Ver 5 menos').attr('href', '#h');
        } else {
        	$('.pc' + post).slideUp('normal');
            $('.link' + post).html('Ver 5 m&aacute;s').attr('href', '#s');
        }
        $(link).html((s ? 'Ocultar todos' : 'Ver todos')).attr('href', (s ? '#h' : '#s'));
    } else {
        $(link).html((s ? 'Ver 5 menos' : 'Ver 5 m&aacute;s')).attr('href', (s ? '#h' : '#s'));
    	$('.pc' + post + '.nl' + n).slideToggle('normal');
    }
}

function admin_delete_complaint(post, c) {
    $.ajax({
      type: 'GET',
      url: script_url + '/ajax/admin-complaints.php',
      data: 'sa=delete&id=' + c + '&post=' + post + uid,
      success: function(t) {
        if(t.substring(0, 1) == '0') { alert(t.substring(1)); return false; }
        post_c_n[post] -= 1;
        if(post_c_n[post] == 0) {
            $('#post_d_' + post).slideUp('fast');
        } else {
            $('.cid' + c).slideUp('fast');
        }
      }
	});
}

/* words * /

function new_word(button, word, regex) {
    $(button).enablebutton(false);
    $.ajax({
      type: 'GET',
      url: script_url + '/ajax/admin-words.php',
      data: 'sa=new&word='+encodeURIComponent(word.val())+'&regex='+(regex.is(':checked') ? '1' : '0')+uid,
      success: function(t) {
        if(t.charAt(0) != '0') {
          $('#word_table').prepend('<tr><td width="540" class="word_'+t+'">'+word.val()+'</th><td width="80">'+(regex.is(':checked') ? 'S&iacute;' : 'No')+'</td><td width="80"><a href="#" onclick="edit_word('+t+',this);return false;">Editar</a><br /><a href="#" onclick="delete_word('+t+',$(this).parent().parent());return false;">Borrar</a></td></tr>');
          word.val('');
          regex.attr('checked', false);
          $(button).enablebutton();
        } else {
          alert(t.substring(1));
        }
      }
    });
}

function edit_word(id, link) {
    if($('#save_word_'+id).length > 0) {
      $.ajax({
        type: 'GET',
        url: script_url + '/ajax/admin-words.php',
        data: 'sa=edit&id='+id+'&word='+encodeURIComponent($('#save_word_'+id).val())+uid,
        success: function(t) {
          if(t == '1') {
            $('#save_word_'+id).parent().html($('#save_word_'+id).val());
            link.innerHTML = 'Editar';
          } else {
            alert(t);
          }
        }
      });
    } else {
      $(link).parent().parent().children('td[class]').html('<input type="text" id="save_word_'+id+'" value="'+$.trim($(link).parent().parent().children('td[class]').text())+'" />');
      link.innerHTML = 'Guardar';
    }
}

function delete_word(id, tr) {
  if(!confirm('Estas seguro?')) { return false; }
  $.ajax({
    type: 'GET',
    url: script_url + '/ajax/admin-words.php',
    data: 'sa=delete&id='+id+uid,
    success: function(t) {
      if(t == '1') {
        $(tr).slideUp('slow');
      } else {
        alert(t);
      }
    }
  });
}*/