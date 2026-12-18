<?php
//NOTAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA
//NOTAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA
//NOTAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA
//NOTAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA
//NOTAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA
//NOTAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA
// SI HAY $COMMENTS ENTONCES NO SE PUEDE COMENTAR!
if(!defined($config['define'])) { die; }
if(!isLogged()){
	header('Location: '.URL.'/registro-login?redirect='.urlencode($_SERVER['REQUEST_URI']));
	die;
}
unset($csticky, $ssticky, $private, $comments, $csticky, $cprivate, $ccomments, $postp);
if(isAllowedTo('stick')) { $csticky = true; }
if(isAllowedTo('superstick')) { $ssticky = true; }
if(isAllowedTo('patrocinadores')) { $postp = true; }
if($currentuser['rank'] != 0) { $cprivate = true; }
if($currentuser['rank'] != 0) { $ccomments = true; }
if($_GET['edit']) {
	if(!mysql_num_rows($q = mysql_query("SELECT * FROM `posts` WHERE id = '".mysql_clean($_GET['edit'])."'"))) {
		die(error('OOPS!', 'El post que intentas editar no existe', 'Ir a la p&aacute;gina principal', '/'));
	}
	$epost = mysql_fetch_assoc($q);
	if(!isAllowedTo('editposts') && $epost['author'] != $currentuser['id']) {
		die(error('OOPS!', 'No tienes permisos para editar este post', 'Ir a la p&aacute;gina principal', '/'));
	}
} elseif($_GET['draft']) {
  if(!mysql_num_rows($q = mysql_query("SELECT * FROM `drafts` WHERE id = '".mysql_clean($_GET['draft'])."' && section = '0'"))) {
    die(error('OOPS!', 'El borrador que intentas editar no existe', 'Ir a la p&aacute;gina principal', '/'));
  }
  $draft = mysql_fetch_assoc($q);
  if($draft['user'] != $currentuser['id']) {
    die(error('OOPS!', 'No puedes editar borradores de otros', 'Ir a la p&aacute;gina principal', '/'));
  }
}

if($_POST) {
    $title = trim($_POST['titulo']);
    $body = trim($_POST['cuerpo']);
	if(!$_POST['uid'] || $_POST['uid'] != $currentuser['id'] || !$title || !$body || !$_POST['categoria'] || !$_POST['tags'] || substr_count($_POST['tags'], ',') < 3) {
		die(error('Error', 'Ha ocurrido un error', 'Reintentar', '/agregar/'));
	}
	// parsear tags
	while(strpos(',,', $_POST['tags'])!==false){$_POST['tags'] = str_replace(',,',',', $_POST['tags']);}
	$tags = explode(',', trim($_POST['tags'], ','));
	$c = count($tags);
	$ut = array();
	for($i=0;$i<$c;$i++) {
		$tag = utf8_decode(trim($tags[$i]));
		if($tag == '' || in_array($tag, $ut)) { unset($tags[$i]); continue; }
		if(!preg_match('/^[a-z0-9 ]+$/i', strtr($tag, 'áéíóúñÁÉÍÓÚÑ', 'aeiounAEIOUN'))) { die(error('OOPS!', 'Las tag s&oacute;lo admiten n&uacute;meros, letras y espacios', 'Agregar post', '/agregar/')); break; }
		$ut[] = $tag;
	}
	$_POST['tags'] = implode(',', $tags);
    if(empty($title)) { die(error('OOPS!', 'Escribe un titulo', 'Volver', 'javascript:history.back();')); }
    if(empty($body)) { die(error('OOPS!', 'Escribe algo de contenido', 'Volver', 'javascript:history.back();')); }
    if(substr_count($_POST['tags'], ',') < 3) { die(error('OOPS!', 'Escribe al menos 4 tag diferentes', 'Volver', 'javascript:history.back();')); }
	if(!mysql_num_rows(mysql_query("SELECT * FROM `categories` WHERE id = '".mysql_clean($_POST['categoria'])."'"))) { die(error('OOPS!', '&iexcl;Categor&iacute;a no v&aacute;lida!', 'Volver', 'javascript:history.back();')); }
	if($_POST['categoria'] == '24' && !$postp) { die(error('OOPS!', 'No tienes permiso para postear en esta categor&iacute;a', 'Volver', 'javascript:history.back();')); }
	if(!$epost && mysql_num_rows(mysql_query("SELECT id FROM `posts` WHERE author = '".$currentuser['id']."' && time > '".(time()-180)."'"))) { die(error('Anti-Flood!', 'No pudes realizar tantas acciones en tan poco tiempo. Vuelve a intentarlo en unos instantes ', 'Volver', 'javascript:history.back();')); }
	if($csticky && $_POST['sticky']) { $sticky = true; }
	if($ssticky && $_POST['ssticky']) { $sstick = true; }
	if($cprivate && $_POST['private']) { $private = true; }
	if($ccomments && $_POST['comments']) { $comments = true; }
	if(!$_POST['sources_flag']){
		$sources = array();
		foreach($_POST['sources_url_id'] as $source){
			if($source && mysql_num_rows(mysql_query("SELECT id FROM url WHERE id = '".(int) $source."'"))){
				$sources[] = $source;
			}
		}
		if(count($sources) == 0){
			die(error('Error', 'Tienes que ingresar una fuente v&aacute;lida', 'Reintentar', 'javascript:history.go(-1)'));
		}
	}else{
		$sources = array();
	}
	$stext = (count($sources) ? implode(',', $sources) : '');
	$title = censor($title);
	if(!$_GET['edit']) {
		mysql_query("INSERT INTO `posts` (title, message, cat, tags, superstick, sticky, sticky_time, private, comments, author, sources, time) VALUES ('".mysql_clean($title)."','".mysql_clean($body)."','".mysql_clean($_POST['categoria'])."','".mysql_clean($_POST['tags'])."','".($sstick ? time() : '0')."','".($sticky ? '1' : '0')."','".($sticky ? time() : '0')."','".($private ? '1' : '0')."','".($comments ? '0' : '1')."','".$currentuser['id']."', '$stext', '".time()."')");
		$pid = mysql_insert_id();
        if($draft) {
          mysql_query("DELETE FROM `drafts` WHERE id = '".$draft['id']."'");
        }
        $p = mysql_fetch_assoc(mysql_query("SELECT id, title, cat FROM `posts` WHERE id = '".$pid."'"));
        $c = mysql_fetch_assoc(mysql_query("SELECT urlname FROM `categories` WHERE id = '".$p['cat']."'"));
        mysql_query("INSERT INTO `activity` (user, type, name, link, what, time) VALUES ('".$currentuser['id']."', '1', '".mysql_clean($p['title'])."', '/posts/".$c['urlname']."/".$pid."/".url($p['title']).".html', '".$pid."', '".time()."')") or die(mysql_error());
		if($_POST['notify']) {
            $q = mysql_query("SELECT user FROM `follows` WHERE what = '2' && who = '".$currentuser['id']."'") or die(mysql_error());
		    while($i = mysql_fetch_row($q)) {
			    mysql_query("INSERT INTO `notifications` (user, time, what, link, title, who, type) VALUES ('".$i[0]."', '".time()."', '".$pid."', '/posts/".$c['urlname']."/".$pid."/".url($p['title']).".html', '".$p['title']."', '".$currentuser['id']."', '3')") or die(mysql_error());
		    }
        }
	} else {
		$p = mysql_fetch_array(mysql_query("SELECT id, title, cat FROM `posts` WHERE id = '".$epost['id']."'"));
        $c = mysql_fetch_array(mysql_query("SELECT urlname FROM `categories` WHERE id = '".$p['cat']."'"));
	    mysql_query("UPDATE `posts` SET sources = '$stext', title = '".mysql_clean($title)."', message = '".mysql_clean($body)."', cat = '".mysql_clean($_POST['categoria'])."', tags = '".mysql_clean($_POST['tags'])."',superstick = '".($sstick ? time() : '0')."', sticky = '".($sticky ? '1' : '0')."', sticky_time = '".($sticky ? time() : 0)."', private = '".($private ? '1' : '0')."', comments = '".($comments ? '0' : '1')."' WHERE id = '".$epost['id']."'");
		if($currentuser['id'] != $epost['author']) {
			mysql_query("INSERT INTO `mod-history` (`post_id`, `post_title`, `post_author`, `mod`, `action_type`, `action_reason`, `time`) VALUES ('".$epost['id']."','".$epost['title']."','".$epost['author']."','".$currentuser['id']."','2','".(empty($_POST['reason']) ? '0' : mysql_clean($_POST['reason']))."','".time()."')") or die(mysql_error());
		}
	}
	die(error(($_GET['edit'] ? 'Hecho!' : 'YEAH!'), ($_GET['edit'] ? 'El post ha sido modificado satisfactoriamente!<br />IMPORTANTE: Los cambios ser&aacute;n aplicados en menos de 1 minuto.' : 'El post <strong>'.htmlspecialchars($p['title']).'</strong> fue agregado!'), 'Acceder al post', '/posts/'.$c['urlname'].'/'.$p['id'].'/'.url($p['title']).'.html'));} // POST
?>
<script type="text/javascript">

function countUpperCase(string) {
	var len = string.length, strip = string.replace(/([A-Z])+/g, '').length, strip2 = string.replace(/([a-zA-Z])+/g, '').length, percent = (len  - strip) / (len - strip2) * 100;
	return percent;
}

function showError(field, str) {
	var obj = $('span.errormsg[for=' + field + ']');
	obj.html(str).show();
	$.scrollTo(obj, 500);
}

function hideError(field) {
	var obj = $('span.errormsg[for=' + field + ']');
	obj.html('').hide();
}

function save_borrador(){
	var params = 'title=' + encodeURIComponent($('input[name="titulo"]').val()) + '&message=' + encodeURIComponent($('textarea[name="cuerpo"]').val()) + '&tags=' + encodeURIComponent($('textarea[name="tags"]').val()) + '&cat=' + encodeURIComponent($('select[name="categoria"]').val());
	params += $('input[name="private"]').is(':checked') ? '&private=1' : '';
	params += $('input[name="comments"]').is(':checked') ? '&comments=1' : '';
	params += $('input[name="sticky"]').is(':checked') ? '&sticky=1' : '';
	params += $('input[name="ssticky"]').is(':checked') ? '&ssticky=1' : '';
	$('div#borrador-guardado').html('Guardando...');
	borrador_setTimeout = setTimeout('borrador_save_enabled()', 60000);
	borrador_save_disabled();
	$.ajax({
		type: 'POST',
		url: global_data.url + '/ajax/save-draft.php',
		data: params + uid + ($('input[name="did"]').val() ? '&id=' + $('input[name="did"]').val() : ''),
		dataType: 'json',
		success: function(h){
			h.status = parseInt(h.status);
			switch(h.status){
				case 0: //Error
					clearTimeout(borrador_setTimeout);
					borrador_setTimeout = setTimeout('borrador_save_enabled()', 5000);
					borrador_ult_guardado = h.data;
					$('div#borrador-guardado').html(borrador_ult_guardado);
					break;
				case 1: //Creado
					$('input[name="did"]').val(h.data);
					var currentTime = new Date();
					borrador_ult_guardado = 'Guardado a las ' + currentTime.getHours() + ':' + currentTime.getMinutes() + ':' + currentTime.getSeconds() + ' hs.';
					$('div#borrador-guardado').html(borrador_ult_guardado);
			}
		},
		error: function(){
			mydialog.error_500('save_borrador()');
		}
	});
}

var borrador_setTimeout,
	borrador_ult_guardado = '',
	borrador_is_enabled = true;

function borrador_save_enabled() {
	if ($('input#borrador-save')) {
		$('input#borrador-save').removeClass('disabled').removeAttr('disabled');
	}
	borrador_is_enabled = true;
}
function borrador_save_disabled() {
	if($('input#borrador-save')) {
		$('input#borrador-save').addClass('disabled').attr('disabled', 'disabled');
	}
	borrador_is_enabled = false;
}

var xconfirm = true;
window.onbeforeunload = confirmleave;
function confirmleave(){
    if (xconfirm && ($('input[name=titulo]').val() || $('textarea[name=cuerpo]').val())) return "Este post no fue publicado y se perder&aacute;.";
}

jQuery(document).ready(function($){
	$('#resizable_post,#markItUp').resizable({
		handles: 's',
		minWidth:678,
		maxWidth:678,
		minHeight:200,
		maxHeight:1000,
		start: function(){
			$('.ui-resizable-s').css('border-top','solid 1000px transparent');
		},
		stop: function(e, ui){
			$('.ui-wrapper').height($(ui.element).height()).css({'overflow':'none','padding-bottom':'20px'});
			$('.ui-resizable').height($(ui.element).height());
			$('iframe.post').css('height','100%');
			$('#resizable_post').css('overflow','hidden !important');
			$('.ui-resizable-s').css({'border-top':'solid 7px transparent','margin-bottom':'13px'});
		}
	});
	if ($.browser.webkit) $('.ui-resizable-s').css('margin-bottom', '1px');
	$('#emoticons a').click(function(e){
		e.stopPropagation();
		$.markItUp({ replaceWith: ' ' + $(this).data('smile')  + ' ' });
		return false;
	});
	$('.required').bind('keyup change', function(){
		if ($.trim($(this).val())) hideError($(this).attr('name'));
	});
	$('input[name=titulo]').bind('keyup', function(){
		if ($(this).val().length >= 5 && countUpperCase($(this).val()) > 90) {
			showError('titulo', 'El t&iacute;tulo no debe estar en may&uacute;sculas');
		}else{
			hideError('titulo');
		}
	});
	$('input[name=continue]').bind('click', function(){
		var error = false, valid_sources = false;
		$('.required').each(function(){
			if (!$.trim($(this).val())){
				showError($(this).attr('name'), 'Este campo es obligatorio');
				$(this).parent('li').addClass('error');
				error = true;
				return false;
			}
		});
		if(error) return false;
		if($("input[name='sources_flag']").attr('checked')){
			valid_sources = true;
		}else{
			$('input[name="sources_url_id[]"]').each(function(){
				var url_val;
				url_val = $(this).attr('value');
				if($.trim(url_val)) {
					valid_sources = true;
				}
			});
		}
		if(!valid_sources){
			error = true;
			showError('fuente', 'Este campo es obligatorio');
			return false;
		}
		if(error) return false;
		if ($('textarea[name=cuerpo]').val().length > 63206) {
			showError('cuerpo', 'El post es demasiado largo. No debe exceder los 65000 caracteres.');
			return false;
		}
		var tags = $('textarea[name=tags]').val().split(',');
		if (tags.length < 4) {
			showError('tags', 'Tienes que ingresar por lo menos 4 tags separados por coma.');
			return false;
		}
		$('.dialog-preview').html('Cargando vista previa...');
		$('.dialog-preview').dialog({
			modal: true,
			resizable: false,
			draggable: false,
			title: 'Previsualizar',
			position: 'center',
			buttons: {}
		});
		$.ajax({
			type: 'post',
			url: global_data.url + '/ajax/preview.php',
			data: 'message=' + encodeURIComponent($('textarea[name=cuerpo]').val()),
			success: function(r) {
				$('.dialog-preview').dialog('close');
				$('.dialog-preview').html(r).dialog({
					modal: true,
					resizable: false,
					draggable: false,
					width: 710,
					position: 'center',
					title: 'Previsualizar',
					buttons: [
						{
							text: '<?=($epost ? 'Editar' : 'Agregar')?>',
							"class": 'ui-button-positive box-shadow-soft floatL',
							click: function(){
								xconfirm = false;
								document.forms.newpost.submit();
							}
						},
						{
							text: 'Cancelar',
							"class": 'ui-button-cancel floatR',
							click: function(){
								$(this).dialog('close');
							}
						}
					]
				});
			},
			error: function(r){
				if(r.status == 404){
					$('.dialog-preview').html('Parece que tu conexion a internet esta fallando, no se puede acceder al servidor');
				}else if(500){
					$('.dialog-preview').html('Hubo un error al procesar lo solicitado');
				}

				$('.dialog-preview').dialog({
					modal: true,
					resizable: false,
					draggable: false,
					width: 'auto',
					position: 'center',
					title: 'Error',
					buttons: [
						{
							text: 'Aceptar',
							"class": 'ui-button-positive box-shadow-soft floatL',
							click: function(){
								$(this).dialog('close');
							}
						}
					]
				});
			}
		});
	}
	);
	$('.ui-wrapper').css({'overflow':'none'});
	$('#resizable_post .ui-resizable-s').css({'margin-bottom':'1px'});	
});

function keypressIntro(e, callback){
	key = (document.all) ? e.keyCode : e.which;
	if (key == 13) {
		return callback();
	}
}
$(document).ready(function(){
	$('.add-source input[name="sources_url[]"]').live('blur', function(){
		Sources.addBlur($(this).parent());
	});
});

	var Sources = {
		max: 5,

		inicializar: function(){

			$('.add-sources .add-source input[name="sources_url[]"]').live('keypress', function(e){
				var code = (e.keyCode ? e.keyCode : e.which);
				if(code == 13){
					Sources.add($(this).parent());
				}
			});

			for(var i=0, s=sourcesData.length; i<s; ++i){
				$('.add-sources').append( tmpl('source_tmpl') );

				var source = $('.add-sources .add-source:last');

				$(source).children('.source_info').html('<img src="' + sourcesData[i]['favicon'] + '" /> <a class="textlimit" data-width="255px" href="' + sourcesData[i]['url'] + '" target="_blank">' + sourcesData[i]['title'] + '</a>').show();
				$(source).children('input[name="sources_url[]"]').remove();
				$(source).children('input[name="sources_url_id[]"]').val(sourcesData[i]['id']);
				$(source).children('.action-source.add').hide();
				$(source).children('.action-source.remove').show();
			}
			if(sourcesData.length < this.max)
				$('.add-sources').append( tmpl('source_tmpl') );
		},

		addBlur: function(source){
			//Obtengo URL y verifico que el campo no este vacio
			var url = $.trim($(source).children('input[name="sources_url[]"]').val());
			if(url == '' || url.split('.').length < 2)
				return false;

			this.add(source);
		},
		add: function(source){
		/* Agrego una fuente
			source[object] = Objeto html de la fuente a agregar
			return[void]
		*/
			//Compruebo la URL
			$(source).children('.action-source.add').hide();
			this.checkUrl(source);

			//Si no llego al limite, agrego un input mas
			if($('.add-sources .add-source').length < this.max)
				$('.add-sources').append( tmpl('source_tmpl') );
		},

		remove: function(source){
		/* Elimino un input de fuentes
			source[object] = Objeto html de la fuente a eliminar
			return[void]
		*/
			//Elimino la fuente
			$(source).remove();

			//Agrego un input mas
			if(!$('.add-sources .add-source .action-source.add:visible').length)
				$('.add-sources').append( tmpl('source_tmpl') );
		},

		checkUrl: function(source){
		/* Comprueba una fuente, la agrega al sistema y devuelve el titulo
			source[object] = Objeto html de la fuente a comprobar
			return[void]
		*/
			var url = $.trim($(source).children('input[name="sources_url[]"]').val());
			if(url == ''){
				$(source).children('.action-source.add').show();
				return false;
			}

			$(source).children('input[name="sources_url[]"]').hide();
			$(source).children('.source_info').html('Comprobando URL...').show();

			$.ajax({
				type: 'POST',
				url: global_data.url + '/ajax/source/data-add',
				data: $.param({ 'url': url }),
				dataType: 'json',
				success: function(data){
					switch(data['status']){
						case 0: //Error
							$(source).children('.source_info').html(data['data']);
							Sources.reset(source);
							if(!$(source).next().find('.text-inp').val()){
								$(source).next().remove();
							}
							break;
						case 1: //Guardado
							data = data['data'];
							$(source).children('.source_info').html('<img src="' + data['favicon'] + '" /> <a href="' + data['url'] + '" target="_blank">' + data['title'] + '</a>');
							$(source).children('input[name="sources_url_id[]"]').val(data['id']);
							$(source).children('input[name="sources_url[]"]').remove();
							$(source).children('.action-source.remove').show();
							break;
					}
				},
				error: function(){
					$(source).children('.source_info').html('Hubo un error al procesar lo solicitado');
					Sources.reset(source);
				}
			});
		},

		reset: function(source){
		/* Si devolvio un error, muestro el input con la URL y oculto el mensaje de error
			source[object] = Objeto html de la fuente a resetear
			return[void]
		*/
			if($(source).children('.source_info').html().substr(-3) != '...'){
				setTimeout(function(){
					Sources.reset(source);
					$(source).children('.source_info').append('.');
				}, 1000);
				return;
			}
			$(source).children('.source_info').hide();
			$(source).children('input[name="sources_url[]"]').show();
			$(source).children('.action-source.add').show();
		}
	};
	$(document).ready(function(){
		Sources.inicializar();
	});
	var sourcesData = <?
	if($epost && $epost['sources']){
		$data = array();
		$q = mysql_query("SELECT * FROM url WHERE id IN ({$epost['sources']})") or die(mysql_error());
		while($f = mysql_fetch_assoc($q)){
			$url = parse_url($f['url']); // url[host]
			$url = $url['host'];
			$data[] = array(
				'id' => $f['id'],
				'url' => $f['url'],
				'title' => $f['title'],
				'favicon' => 'http://www.google.com/s2/favicons?domain='.$url
			);
		}
		echo json_encode($data);
	}else{
		echo '[]';
	}
	?>;
</script>
<div id="main" class="clearfix">
	<form name="newpost" method="post">
	<input type="hidden" name="uid" value="<?=$currentuser['id']?>" />
	<div id="main-col">
		<div id="full-col">
			<div id="add-post" class="clearfix">
				<div style="display:none;" class="dialog-preview" title="Previsualizar"></div>
				<div class="form-add-post gris">
					<input type="hidden" name="did" value="<?=$draft['id']?>">
					<div class="item-add-post tit clearfix">
						<label>T&iacute;tulo</label>
						<span class="errormsg" for="titulo"></span>
						<input class="required text cuenta-save-1 ui-corner-all form-input-text box-shadow-soft" type="text" name="titulo" maxlength="60" tabindex="1" value="<?=htmlspecialchars($epost['title'].$draft['title'])?>" />
					</div>
					<div class="item-add-post clearfix">
						<label>Contenido del Post</label>
						<span class="errormsg" for="cuerpo"></span>
						<textarea maxlength="65000" id="markItUp" name="cuerpo" class="post required text cuenta-save-1 ui-corner-all form-input-text box-shadow-soft markItUpEditor ui-resizable" style="width: 678px !important; min-height: 200px !important; resize: vertical; display: block;max-height:500px" tabindex="2"><?=htmlspecialchars($epost['message'].$draft['content'])?></textarea>
						<div id="emoticons">
							<a data-smile=":)"><img src="<?=URL?>/img/smiles/smile.gif" /></a>
							<a data-smile=";)"><img src="<?=URL?>/img/smiles/wink.gif" /></a>
							<a data-smile=":roll:"><img src="<?=URL?>/img/smiles/roll.gif" /></a>
							<a data-smile=":P"><img src="<?=URL?>/img/smiles/tongue.gif" /></a>
							<a data-smile=":D"><img src="<?=URL?>/img/smiles/laughing.gif" /></a>
							<a data-smile=":("><img src="<?=URL?>/img/smiles/sad.gif" /></a>
							<a data-smile="X("><img src="<?=URL?>/img/smiles/angry.gif" /></a>
							<a data-smile=":cry:"><img src="<?=URL?>/img/smiles/cry.gif" /></a>
							<a data-smile=":twisted:"><img src="<?=URL?>/img/smiles/twisted.gif" /></a>
							<a data-smile=":|"><img src="<?=URL?>/img/smiles/huh.gif" /></a>
							<a data-smile=":?"><img src="<?=URL?>/img/smiles/s.gif" /></a>
							<a data-smile=":cool:"><img src="<?=URL?>/img/smiles/cool.gif" /></a>
							<a data-smile=":oops:"><img src="<?=URL?>/img/smiles/oops.gif" /></a>
							<a data-smile="^^"><img src="<?=URL?>/img/smiles/grn.gif" /></a>
							<a data-smile=":winky:"><img src="<?=URL?>/img/smiles/8.gif" /></a>
							<a data-smile=":F"><img src="<?=URL?>/img/smiles/drool.gif" /></a>
							<a class="floatR" onclick="window.open('<?=URL?>/emoticones.php', '', 'width=180px,height=500px,scrollbars,resizable')">M&aacute;s Emoticones</a>
						</div>
					</div>
					<hr />
					<div class="item-add-post corto fuente clearfix">
						<div class="clearfix">
							<label class="floatL short">Fuente</label>
							<span class="errormsg" for="fuente"></span>
						</div>
						<div class="add-sources">
							<div class="add-source clearfix">
								<span class="source_info"></span>
								<input name="sources_url[]" type="text" class="text-inp text cuenta-save-1 ui-corner-all form-input-text box-shadow-soft" placeholder="URL de la fuente" />
								<input name="sources_url_id[]" type="hidden" />
								<input type="button" value="Agregar" onclick="Sources.add($(this).parent()); return false;" class="action-source add mBtn btnGreen ui-button-positive fg-button ui-state-default ui-corner-all box-shadow-soft ui-button ui-widget ui-button-text-only" />
								<a class="action-source remove" style="display:none" href="" onclick="Sources.remove($(this).parent()); return false;">
									<img style="margin: 9px" src="<?=URL?>/img/borrar.png">
								</a>
							</div>
						</div>
					</div>
					<div class="item-add-post corto mg-lt clearfix">
						<input name="sources_flag" class="option" type="checkbox"<?=($epost && strpos($epost['sources'], ',') === false ? ' checked="checked"' : '')?> tabindex="5" />
						<p class="floatL" style="width:220px;">
							<strong>Contenido Propio</strong><br />
							La informaci&oacute;n del post es de mi autor&iacute;a, no utilic&eacute; contenido de terceros.
						</p>
					</div>
					<hr />
					<div class="clearfix">
						<div class="item-add-post corto clearfix">
							<label>Categor&iacute;a</label>
							<span class="errormsg" for="categoria"></span>
							<select name="categoria" class="agregar required" size="9" tabindex="4">
								<option style="color:#000;font-weight:bold;padding:3px 3px 3px 3px; background:none;" selected="selected" value="">Elegir una categor&iacute;a</option>
								<?php
								$q = mysql_query('SELECT id, name, urlname FROM categories ORDER BY name ASC');
								while($f = mysql_fetch_row($q)){
									echo '<option value="',$f[0],'" class="',$f[2],'"',($epost['cat'] == $f[0] || $draft['cat'] == $f[0] ? ' selected="selected"' : ''),' class="categoriaPost ',$f[2],'">',$f[1],'</option>';
								}
								?>
							</select>
						</div>
						<div class="item-add-post corto mg-lt clearfix">
							<label>Tags</label>
							<span class="errormsg" for="tags"></span>
							<textarea name="tags" class="ui-corner-all form-input-text box-shadow-soft tag"><?=htmlspecialchars($epost['tags'].$draft['tags'])?></textarea>
							<p style="font-size:11px; color:#999;">Una lista separada por comas, que describa el contenido. Ej: gol, ingleses, Mundial 86, f&uacute;tbol, Maradona, Argentina</p>
						</div>
					</div>
					<div class="item-add-post corto clearfix">
						<input class="bt-prev mBtn btnGreen ui-button-positive fg-button ui-state-default ui-corner-all box-shadow-soft ui-button ui-widget ui-button-text-only" type="button" value="Previsualizar" name="continue" role="button" aria-disabled="false">
						<input class="bt-guar mBtn btnOk fg-button ui-state-default ui-corner-all box-shadow-soft ui-button ui-widget ui-button-text-only" type="button" value="Guardar a Borradores" onclick="save_borrador()" role="button" aria-disabled="false">
						<div id="borrador-guardado" style="float: right; font-style: italic; margin: 7px 0 0"></div>
					</div>
					<?if(isset($_GET['edit']) && $epost['author'] != $currentuser['id']){?>
					<div class="item-add-post tit clearfix">
						<label>Motivo de la edici&oacute;n:</label>
						<input class="text cuenta-save-1 ui-corner-all form-input-text box-shadow-soft" type="text" name="reason" maxlength="60" tabindex="1" />
					</div>
					<?}?>
					<div class="betad clearfix"></div>
				</div>
			</div>
		</div>
	</div>
	<div id="sidebar">
		<div class="sidebar-add-post clearfix">
			<div class="clearfix">
				<p class="floatL" style="margin-top;margin-botom:0">
					<span class="stitle">
						<b>Consejos:</b> &nbsp;
						Para hacer un buen post es importante que tengas en cuenta algunos puntos.
					</span>
				</p>
			</div>
			<div class="consejos-view-more clearfix">
				<p style="margin-top:5px">Esto ayuda a mantener una mejor calidad de contenido y evitar que sea eliminado por los moderadores.</p>
				<div class="clearfix">		
					<div class="floatL clearfix">
						<strong>El T&iacute;tulo</strong>
						<ul>
							<li class="correct">Que sea descriptivo</li>
							<li>TODO EN MAY&Uacute;SCULA</li>
							<li>!!!!!!!Exagerados!!!!!!</li>
							<li>PARCIALMENTE en may&uacute;sculas!</li>
						</ul>
					</div>
					<div class="floatL clearfix">
						<strong class="floatL">Contenido</strong><br>
						<ul class="floatL" style="margin-right:10px">
							<li>Informaci&oacute;n personal o de un tercero.</li>
							<li>Fotos de personas menores de edad.</li>
							<li>Muertos, sangre, v&oacute;mitos, etc.</li>
							<li>Con contenido racista y/o peyorativo.</li>
						</ul>
						<ul class="floatL">
							<li>Poca calidad (una imagen, texto pobre).</li>
							<li>Chistes escritos, adivinanzas, trivias.</li>
							<li>Haciendo preguntas o cr&iacute;ticas.</li>
							<li>Insultos o malos modos.</li>
						</ul>
						<ul class="floatL">
							<li>Con intenci&oacute;n de armar pol&eacute;mica.</li>
							<li>Apolog&iacute;a de delito.</li>
							<li>Software spyware, malware, virus o troyanos.</li>
						</ul>
					</div>
				</div>
			</div>
		</div>	
		<div class="sidebar-add-post opciones clearfix">
			<label>Opciones</label>
			<?php if($currentuser['rank'] != '0'){ ?>
			<div class="option clearfix">  
				<input class="floatL option" type="checkbox" name="comments" tabindex="6"<?=($epost['comments'] == '0' || $draft['comments'] == '0' ? ' checked' : '')?> />
				<p style="float:left; width:200px;">
					<strong>Cerrar comentarios</strong><br />Si tu Post es polemico ser&iacute;a mejor que cierres los comentarios.
				</p>
			</div>
			<div class="option clearfix">
				<input class="floatL option" type="checkbox" name="private" tabindex="6"<?=($epost['private'] == '1' || $draft['private'] == '1' ? ' checked' : '')?> />
				<p style="float:left; width:200px;">
					<strong>S&oacute;lo usuarios registrados</strong><br />Tu post ser&aacute; visto s&oacute;lo por los usuarios que tengan cuenta en <?=$config['script_name']?>
				</p>
			</div>
			<?php if(!$epost && !$draft){?>
			<div class="option clearbeta">
				<input class="floatL option" type="checkbox" name="notify" checked />
				<p class="floatL" style="width:200px">
					<strong>Notificar a tus seguidores</strong><br />
					Tus seguidores recibir&aacute;n una notificaci&oacute;n de que has creado un post
				</p>
			</div>
			<?php }
			} if(isAllowedTo('stick')){ ?>
			<div class="option clearfix">
				<input class="floatL option"<?=((isset($draft['sticky'])  && $draft['sticky'] == '1') || (isset($epost['sticky'])  && $epost['sticky'] == '1') ? ' checked' : '')?> type="checkbox" name="sticky" />
				<p class="floatL" style="width:200px">
					<strong>Sticky</strong><br />Fijar post en la p&aacute;gina principal
				</p>
			</div>
			<?php
			}
			if(isAllowedTo('superstick')){ ?>
			<div class="option clearbeta">
				<input class="floatL option"<?=(($draft && $draft['superstick'] != '0') || ($epost && $epost['superstick']) != '0' ? ' checked' : '')?> type="checkbox" name="ssticky" />
				<p class="floatL" style="width:200px">
					<strong>Supersticky</strong><br />
					Resalta el post d&aacute;ndole un fondo amarillo
				</p>
			</div>
			<?php
			}
			?>
		</div>
	</div>
	</form>
</div>
<script type="text/javascript">
$(document).ready(function(){
	$('select[name=categoria]').change(function(){
		if ($(this).val() == 1){
			$(this).val('');
			mydialog.confirm('Esta categor&iacute;a es -exclusivamente- para contenido relacionado con <?=$config['script_name']?>', 'Atenci&oacute;n', function(){ $('select[name=categoria]').val(1); });
		}
	});
});
</script>
<script id="source_tmpl" type="text/html">
<div class="add-source clearfix">
	<span class="source_info"></span>
	<input name="sources_url[]" type="text" class="text-inp text cuenta-save-1 ui-corner-all form-input-text box-shadow-soft" placeholder="URL de la fuente" />
	<input name="sources_url_id[]" type="hidden" />

	<input type="button" value="Agregar" onclick="Sources.add($(this).parent()); return false;" class="action-source add mBtn btnGreen ui-button-positive fg-button ui-state-default ui-corner-all box-shadow-soft ui-button ui-widget ui-button-text-only" role="button" />

	<a class="action-source remove" style="display:none" href="" onclick="Sources.remove($(this).parent()); return false;">
		<img style="margin:4px 9px 9px" src="<?=URL?>/img/borrar.png" />
	</a>
</div>
</script>