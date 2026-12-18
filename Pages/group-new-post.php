<?php
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
// HAY QUE HACER $DRAFT PARA USAR LOS DATOS DEL BORRADOR, Y GET Y TODO ESO, OKIS?
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
// Comprobar si accede directamente
if(!defined($config['define'])) { header('Location: /index.php'); }
// 360 303 303
if(!$_GET['group'] || !mysql_num_rows($qgroup = mysql_query("SELECT * FROM `groups` WHERE urlname = '".mysql_clean($_GET['group'])."'"))) {
	include('groups.php');
	include('footer.php');
	die;
}

$group = mysql_fetch_assoc($qgroup);
$cat = mysql_fetch_array(mysql_query("SELECT urlname, name FROM `group_categories` WHERE id = '".$group['cat']."'"));
$subcat = mysql_fetch_array(mysql_query("SELECT urlname, name FROM `group_categories` WHERE id = '".$group['subcat']."'"));
$creator = mysql_fetch_array(mysql_query("SELECT nick FROM `users` WHERE id = '".$group['creator']."'"));
if(mysql_num_rows($q = mysql_query("SELECT * FROM `group_members` WHERE `group` = '".$group['id']."' AND user = '".$currentuser['id']."'"))) {
	$currentuser['group'] = mysql_fetch_array($q);
	$currentuser['isMember'] = true;
}

if(groupBan($group['id'])) {
  $gb = groupBan($group['id']);
  die(error('OOPS!', 'No puedes entrar a esta comunidad porque has sido baneado de la misma.<br /><br /><b>Raz&oacute;n:</b><br />'.htmlspecialchars($gb[2]).'<br /><b>Fin:</b><br />'.($gb[0] == '0' ? 'Permanente' : date('d/m/Y H:i:s', $gb[0])), 'Ir al &iacute;ndice de comunidades', '/comunidades/'));
}

if($_GET['post'] && !mysql_num_rows(mysql_query("SELECT * FROM `group_posts` WHERE id = '".mysql_clean($_GET['post'])."' && author = '".$currentuser['id']."'")) && !isAllowedTo('edit_post_groups') && $currentuser['group']['rank'] < 3) {
	include('groups.php');
	include('../footer.php');
	die;
} elseif($_GET['post']) {
    $post = mysql_fetch_array(mysql_query("SELECT * FROM `group_posts` WHERE id = '".mysql_clean($_GET['post'])."'"));
	if($post['author'] != $currentuser['id'] && !groupAllowedTo('edit_posts', $group['id']) && !isAllowedTo('edit_post_groups')) { die(error('OOPS!', 'No tienes permisos para crear un nuevo tema', '&Iacute;ndice de la comunidad', '/comunidades/'.htmlspecialchars($group['urlname']).'/')); }
    //if($post['author'] != $currentuser['id'] && $currentuser['group']['rank'] < 3 && !isAllowedTo('edit_post_groups')) { die(error('OOPS!', 'No tienes permisos para crear un nuevo tema', '&Iacute;ndice de la comunidad', '/comunidades/'.htmlspecialchars($group['urlname']).'/')); }

} elseif($_GET['draft']) {
    if(!mysql_num_rows($q=mysql_query("SELECT * FROM `drafts` WHERE id = '".mysql_clean($_GET['draft'])."' && section = '1' && user = '".$currentuser['id']."' && tags = '".$group['id']."'"))) { die(error('OOPS!', 'No existe ese borrador, no es tuyo o es de otra comunidad', '&Iacute;ndice de la comunidad', '/comunidades/'.htmlspecialchars($group['urlname']).'/')); }
    $draft = mysql_fetch_assoc($q);
} else {
    if(!$currentuser['isMember']) { die(error('OOPS!', 'Debes ser miembro de la comunidad para poder postear', '&Iacute;ndice de '.($group['private'] == '1' ? 'comunidades' : 'la comunidad'), ($group['private'] == '1' ? '/comunidades/' : '/comunidades/'.htmlspecialchars($group['urlname']).'/'))); }
}
$url = ($post ? '/comunidades/'.$group['urlname'].'/editar-tema/'.$post['id'] : ($draft ? '/comunidades/'.$group['urlname'].'/agregar/'.$draft['id'].'/' : '/comunidades/'.$group['urlname'].'/agregar/'));

if(groupAllowedTo('stick_posts', $group['id']) || isAllowedto('stick_post_groups')) { $cstick = true; }
//if($currentuser['group']['rank'] > 2 || isAllowedto('stick_post_groups')) { $cstick = true; }

if($_POST) {
    if(!$_POST['uid'] || $_POST['uid'] != $currentuser['id']) { die; }
    $title = trim($_POST['titulo']);
    $body = trim($_POST['cuerpo']);
	if(!$title || empty($title)) { die(error('OOPS!', 'No has escrito un t&iacute;tulo', 'Reintentar', $url)); }
	if(!$body || empty($body)) { die(error('OOPS!', 'No has escrito un mensaje', 'Reintentar', $url)); }

	//if(!$_POST['tags'] || empty($_POST['tags'])) { die(error('OOPS!', 'No has escrito tags', 'Reintentar', $url)); }

	//$tags = array_unique(explode(',', $_POST['tags']));

	//if(count($tags) < 4) { die(error('OOPS!', 'Debes escribir al menos 4 tags', 'Reintentar', $url)); }

	if(!$post && mysql_num_rows(mysql_query("SELECT id FROM `group_posts` WHERE author = '".$currentuser['id']."' && time > '".(time()-180)."'"))) { die(error('ANTI-FLOOD', 'Debes esperar al menos 3 minutos antes de publicar otro tema!', 'Ir a la p&aacute;gina principal', '/')); }
	// $options
	if($_POST['sticky'] && !$cstick && (($post && $post['sticky'] == '0') || !$post)) { unset($_POST['sticky']); }
	if(!$post) {
		mysql_query("INSERT INTO `group_posts` (title, message, author, `group`, cat, time, comments, sticky, follow) VALUES ('".mysql_clean($title)."', '".mysql_clean($body)."', '".$currentuser['id']."', '".$group['id']."', '".$group['cat']."', '".time()."', '".($_POST['comments'] ? '0' : '1')."', '".($_POST['sticky'] ? time() : '0')."', '".($_POST['follow'] ? '1' : '0')."')") or die(mysql_error());
        $pid = mysql_insert_id();
        mysql_query("UPDATE `group_members` SET activity = activity+5 WHERE user = '".$currentuser['id']."' && `group` = '".$group['id']."'");
        //mysql_query("INSERT INTO `group_posts` (title, message, tags, author, `group`, cat, time, comments, sticky) VALUES ('".mysql_clean($_POST['titulo'])."', '".mysql_clean($_POST['cuerpo'])."', '".mysql_clean(implode(',', $tags))."', '".$currentuser['id']."', '".$group['id']."', '".$group['cat']."', '".time()."', '".($_POST['comments'] ? '0' : '1')."', '".($_POST['sticky'] ? time() : '0')."')") or die(mysql_error());
        mysql_query("UPDATE `groups` SET posts = posts+1 WHERE id = '".$group['id']."'");
        if($draft) {
          mysql_query("DELETE FROM `drafts` WHERE id = '".$draft['id']."'");
        }
	} else {
		mysql_query("UPDATE `group_posts` SET title = '".mysql_clean($title)."', message = '".mysql_clean($body)."', comments = '".($_POST['comments'] ? '0' : '1')."', sticky = '".($_POST['sticky'] ? time() : '0')."', follow = '".($_POST['follow'] ? '1' : '0')."' WHERE id = '".$post['id']."'");
        if($currentuser['id'] != $post['author']) {
            mysql_query("INSERT INTO `groups_history` (`group`, type, what, `mod`, time, reason, link, title) VALUES('".$group['id']."', '7', '".$post['id']."', '".$currentuser['id']."', '".time()."', '".mysql_clean($_POST['reason'])."', '/comunidades/".$group['urlname']."/".$post['id']."/".url($post['title']).".html', '".mysql_clean($post['title'])."')");
        }
	}
    if(!$post) {
		mysql_query("INSERT INTO `activity` (user, type, name, link, what, time) VALUES ('".$currentuser['id']."', '4', '".mysql_clean($title)."', '/comunidades/".$group['urlname']."/".$pid."/".url($title).".html', '".$pid."', '".time()."')") or die(mysql_error());
		$post = array('id' => $pid, 'title' => htmlspecialchars($title), 'false' => true);
    }
	if($post['false'] && $_POST['follow']) {
		$notified = array();
		$q = mysql_query("SELECT user FROM `follows` WHERE what = '3' && who = '".$group['id']."' && user != '".$currentuser['id']."'") or die(mysql_error());
		while(list($id) = mysql_fetch_row($q)) {
			$notified[] = $id;
			mysql_query("INSERT INTO `notifications` (user, type, what, link, title, who, time) VALUES ('".$id."', '5', '".$post['id']."', '/comunidades/".$group['urlname']."/".$post['id']."/".url($post['title']).".html', '".$post['title']."', '".$currentuser['id']."', '".time()."')") or die(mysql_error());
		}
		$q = mysql_query("SELECT user FROM `follows` WHERE what = '2' && who = '".$currentuser['id']."'") or die(mysql_error());
		while(list($id) = mysql_fetch_row($q)) {
			if(in_array($id, $notified)) { continue; }
			mysql_query("INSERT INTO `notifications` (user, type, what, link, title, who, time) VALUES ('".$id."', '4', '".$post['id']."', '/comunidades/".$group['urlname']."/".$post['id']."/".url($post['title']).".html', '".$post['title']."', '".$currentuser['id']."', '".time()."')") or die(mysql_error());
		}
	}
	die(error('YEAH!', ($post['false'] === true ? 'El tema se ha publicado con &eacute;xito' : 'El tema se ha editado con &eacute;xito'), 'Ir al tema', URL.'/comunidades/'.$group['urlname'].'/'.$post['id'].'/'.url($post['title']).'.html'));
}
?>
<script type="text/javascript">

    function showError(obj, str) {
			if (obj.tagName.toLowerCase() == 'textarea') {
				obj = $(obj).parent().parent().parent();
			}
			$(obj).parent('div').find('span').addClass('error').html(str).show();
			//$.scrollTo($(obj).parent(), 500);
		}

    function hideError(obj) {
			if (obj.tagName.toLowerCase() == 'textarea') {
				obj = $(obj).parent().parent().parent();
			}
			$(obj).parent().find('span').removeClass('error').html('').hide();
    }

    jQuery(document).ready(function($){

			//print_editor();

			$('.required').bind(
				'keyup change',
				function(){
					if ($.trim($(this).val())) {
						hideError(this);
					}
				}
			);

		$('a[name=preview]').bind(
			'click',
			function(){

				var form = $('form[name=add_tema]'),
					form_dialog = $('.comunidad-dialog'),
					error = false;

				$('.required').each(function(){
					if (!$.trim($(this).val())) {
						showError(this, 'Este campo es obligatorio');
						$(this).parent('li').addClass('error');
						error = true;
						return false;
					}
				});
				if (error) {
					return false;
				}
				if ($('textarea[name=cuerpo]').val().length > 63206) {
					showError($('textarea[name=cuerpo]').get(0), 'El tema es demasiado largo. No debe exceder los 65000 caracteres.');
					return false;
				}
				/*if ($('textarea[name=cuerpo]').val().indexOf('imageshack.us') > 0) {
					showError($('textarea[name=cuerpo]').get(0), 'No se permiten imagenes de IMAGESHACK.');
					return false;
				}*/
				var tags = $('input[name=tags]').val().split(',');
				if (tags.length < 4) {
					showError($('input[name=tags]').get(0), 'Tenes que ingresar por lo menos 4 tags separados por coma.');
					return false;
				}

				form_dialog.dialog(nDialog_cfg);
				form_dialog.dialog({ width: 'auto' });
				form_dialog.dialog({ title: 'Previsualizar'});

				$.ajax({
					type: 'post',
					url: '<?=URL?>/ajax/preview.php',
					data: 'message=' + encodeURIComponent($('textarea[name=cuerpo]').val()),
					//data: 'titulo=' + encodeURIComponent($('input[name=titulo]').val()) + '&cuerpo=' + encodeURIComponent($('textarea[name=cuerpo]').val()),
					success: function(r) {
						form_dialog.html(r);
							//Boton
						form_dialog.dialog( "option", "buttons", [
							{
								text: 'Agregar tema',
								"class": 'ui-button-positive box-shadow-soft floatL',
								click: function() {
									form.submit();
								}
							},
							{
								text: 'Cerrar previsualización',
								"class": 'ui-button box-shadow-soft floatR',
								click: function() {
									$(this).dialog("close");
								}
							}
						]);
						form_dialog.dialog('open');
					}
				});
			}
		);
	});

function save_borrador(){
	/*var params = 'titulo=' + encodeURIComponent($('input[name="titulo"]').val()) + '&cuerpo=' + encodeURIComponent($('textarea[name="cuerpo"]').val()) + '&tags=' + encodeURIComponent($('input[name="tags"]').val()) + '&comunidad=' + encodeURIComponent($('input[name="comid"]').val());
	params += $('input[name="follow"]').is(':checked') ? '&follow=1' : '';
	params += $('input[name="cerrado"]').is(':checked') ? '&sin_comentarios=1' : '';*/

	var params = 'title=' + encodeURIComponent($('input[name="titulo"]').val()) + '&body=' + encodeURIComponent($('textarea[name="cuerpo"]').val()) + '&group=<?=$group['id'];?>';
		params += $('input[name="follow"]').is(':checked') ? '&follow=1' : '';
		params += $('input[name="sticky"]').is(':checked') ? '&sticky=1' : '';
		params += $('input[name="comments"]').is(':checked') ? '&comments=1' : '';

		$('div#borrador-guardado').html('Guardando...');
	borrador_setTimeout = setTimeout('borrador_save_enabled()', 60000);
	borrador_save_disabled();
	/*//Actualizo el borrador id
	if(!empty($('input[name="borrador_id"]').val())){
		$.ajax({
		type: 'POST',
		url: '/comunidades/borradores-guardar.php',
		data: params + '&borrador_id=' + encodeURIComponent($('input[name="borrador_id"]').val()),
			success: function(h){
				switch(h.charAt(0)){
					case '0': //Error
						clearTimeout(borrador_setTimeout);
						borrador_setTimeout = setTimeout('borrador_save_enabled()', 5000);
						borrador_ult_guardado = h.substring(3);
						$('div#borrador-guardado').html(borrador_ult_guardado);
						break;
					case '1': //Guardado
						var currentTime = new Date();
						borrador_ult_guardado = 'Guardado a las ' + currentTime.getHours() + ':' + currentTime.getMinutes() + ':' + currentTime.getSeconds() + ' hs.';
						$('div#borrador-guardado').html(borrador_ult_guardado);
				}
			},
			error: function(){
				mydialog.error_500('save_borrador()');
			}
		});
	}else{*/
		$.ajax({
			type: 'POST',
			url: '<?=URL?>/ajax/groups-save-draft.php',
			data: params + '&draft=' + $('input[name="borrador_id"]').val() + uid,
			//data: params,
			success: function(h){
				switch(h.charAt(0)){
					case '0': //Error
						clearTimeout(borrador_setTimeout);
						borrador_setTimeout = setTimeout('borrador_save_enabled()', 5000);
						borrador_ult_guardado = h.substring(1);
						$('div#borrador-guardado').html(borrador_ult_guardado);
						break;
					case '1': //Creado
						$('input[name="borrador_id"]').val(h.substring(1));
						var currentTime = new Date();
						borrador_ult_guardado = 'Guardado a las ' + currentTime.getHours() + ':' + currentTime.getMinutes() + ':' + currentTime.getSeconds() + ' hs.';
						$('div#borrador-guardado').html(borrador_ult_guardado);
				}
			},
			error: function(){
				mydialog.error_500('save_borrador()');
			}
		});
	//}
}
	var borrador_setTimeout;
	var borrador_ult_guardado = '';
	var borrador_is_enabled = true;
	function borrador_save_enabled(){
		if($('input#borrador-save'))
			$('input#borrador-save').removeClass('disabled').removeAttr('disabled');
		borrador_is_enabled = true;
	}
	function borrador_save_disabled(){
		if($('input#borrador-save'))
			$('input#borrador-save').addClass('disabled').attr('disabled', 'disabled');
		borrador_is_enabled = false;
	}
</script>
<div class="breadcrump clearfix">
<ul>
<li class="first"><a href="/comunidades/" title="Comunidades">Comunidades</a></li><li><a href="/comunidades/cat/<?=$cat['urlname'];?>/" title="<?=$cat['name'];?>"><?=$cat['name'];?></a></li><li><a href="/comunidades/<?=$group['urlname'];?>/"><?=htmlspecialchars($group['name']);?></a></li><li><?=($post ? 'Editar' : 'Nuevo');?> tema</li><li class="last"></li>
</ul>
</div>
<form name="add_tema" method="post" action="<?=URL.$url?>" >
	<div id="main-col">
		<div id="full-col">
			<div id="form-add-post" class="clearfix">
				<div class="form-add-post">
					<div id="mensaje-top">
					 <a target="_blank" href="/protocolo/">Importante: antes de crear un tema lee el protocolo.</a>
					</div>
				<div class="box_cuerpo">
					<div class="form-container clearfix" style="padding: 10px;">
							<input type="hidden" name="borrador_id" value="<?=$draft['id']?>" />
							<input type="hidden" name="uid" value="<?=$currentuser['id']?>" />

							<div class="item-add-post tit clearfix">
								<label for="uname">T&iacute;tulo</label>
								<span class="tema-errormsg" style="display: none"></span>
								<input class="c_input text-inp required ui-corner-all form-input-text box-shadow-soft" type="text" value="<?=htmlspecialchars($post['title'].$draft['title']);?>" name="titulo" tabindex="1" maxlength="60" />
							</div>

							<div class="item-add-post clearfix">
								<label for="uname">Cuerpo</label>
								<span class="tema-errormsg" style="display: none"></span>
								<textarea id="markItUp" name="cuerpo" style="width:658px;max-width:658px;resize:auto;" class="c_input_desc required ui-corner-all form-input-text box-shadow-soft markItUpEditor"  tabindex="8" datatype="text" dataname="Cuerpo"><?=htmlspecialchars($post['message'].$draft['content']);?></textarea>
							</div>
							<?php
							if($post && $post['author'] != $currentuser['id']){?>
							<div class="item-add-post clearfix">
								<label for="uname">Motivo de la edici&oacute;n</label>
								<input class="c_input text-inp required ui-corner-all form-input-text box-shadow-soft" type="text" name="reason" tabindex="1" maxlength="60" />
							</div>
							<?}?>
							<div class="data" style="display: none">
								<label for="uname">Tags</label>
								<span class="tema-errormsg" style="display: none"></span>
								<input class="c_input required" name="tags" type="text" value="a,b,c,d" tabindex="9" datatype="tags" dataname="Tags" />
								Una lista separada por comas, que describa el contenido. Ej: gol, ingleses, Mundial 86, futbol, Maradona, Argentina								<br />
								<div class="tagsuggest"></div><div class="clearBoth"></div><br />
								<b>Nota:</b> Cuanto mejor uses los Tags, otros usuarios podr&aacute;n encontrar tu Temas m&aacute;s f&aacute;cilmente.							</div>

							<div class="item-add-post corto clearfix">
								<a href="javascript:;" class="ui-btn cont ui-button-positive floatL" name="preview" >Continuar</a>
								<a href="javascript:;" class="ui-btn ui-state-default floatL" onclick="save_borrador()" >Guardar en borradores</a>
							</div>
							<div id="borrador-guardado" style="margin-left:2px;padding-left:2px;"></div>
					</div>
				</div>
			</div>
		</div>
	</div>
		<!-- ACTION DIALOGS -->
			<div id="action-dialogs" style="display:none;">
				<div class="comunidad-dialog" title="Previsualizar">
				</div>
			</div>
		<!-- END ACTION DIALOGS -->
	</div>

	<div id="sidebar">
		<div class="sidebar-add-post opciones clearfix">
			<label for="uname">Opciones</label>
				<div class="option clearfix">
					<input class="floatL option" type="checkbox" name="cerrado" id="check_cerrado" tabindex="11" />
					<p style="float:left; width:200px;">
						<strong for="check_cerrado">Cerrar respuestas</strong><br />
						Nadie podr&aacute; responder en este tema					</p>
				</div>
				<div class="option clearfix">
					<input class="floatL option" type="checkbox" checked name="follow" id="check_follow"<?=($post['follow']=='1'||$draft['notify']=='1' ? ' checked' : '');?> tabindex="11" />
					<p style="float:left; width:200px;">
						<strong for="check_follow">Recibir notificaciones de este tema</strong><br />
						Enviar notificaciones a tus seguidores de este tema					</p>
				</div>
				<?if($cstick){?>
				<div class="option clearfix">
					<input class="floatL option" type="checkbox"<?=(($post['sticky']&&$post['sticky']!='0')||$draft['stick']=='1' ? ' checked' : '');?> name="sticky" id="check_sticky"<?=($post['follow']=='1'||$draft['notify']=='1' ? ' checked' : '');?> tabindex="11" />
					<p style="float:left; width:200px;">
						<strong for="check_sticky">Sticky</strong><br />
						Fijar tema					</p>
				</div>
				<?}?>
			</div>
	</div>
</form>
<?
return;
?>
<script type="text/javascript">
    function showError(obj, str) {
            if (obj.tagName.toLowerCase() == 'textarea') {
		obj = $(obj).parent().parent().parent();
            }
            $(obj).parent().find('span').addClass('error').html(str).show();
            $.scrollTo($(obj).parent(), 500);
    }

    function hideError(obj) {
            if (obj.tagName.toLowerCase() == 'textarea') {
		obj = $(obj).parent().parent().parent();
            }
            $(obj).parent().find('span').removeClass('error').html('').hide();
    }

    jQuery(document).ready(function($){

	$('.required').bind(
		'keyup change',
		function(){
			if ($.trim($(this).val())) {
				hideError(this);
			}
		}
	);

	$('input[name=preview]').bind(
		'click',
		function(){

			var error = false;
			$('.required').each(function(){
				if (!$.trim($(this).val())) {
					showError(this, 'Este campo es obligatorio');
					$(this).parent('li').addClass('error');
					error = true;
					return false;
				}
			});

			if (error) {
				return false;
			}

			if ($('textarea[name=cuerpo]').val().length > 63206) {
				showError($('textarea[name=cuerpo]').get(0), 'El tema es demasiado largo. No debe exceder los 65000 caracteres.');
				return false;
			}

			mydialog.close_button = true;
			mydialog.show();
			mydialog.title('Previsualizaci&oacute;n');

			$.ajax({
				type: 'post',
				url: '/ajax/preview.php',
				data: 'message=' + encodeURIComponent($('textarea[name=cuerpo]').val()),
				success: function(r) {

					mydialog.body(r);
					mydialog.buttons(true, true, '<?=($post ? 'Guardar cambios' : 'Agregar tema');?>', 'postSave()', true, true, true, 'Cerrar previsualizaci&oacute;n', 'close', true, false);
					mydialog.center();

					$('#mydialog #buttons .mBtn.btnOk').removeClass('btnCancel').addClass('btnGreen');
                    $.scrollTo(0, 500)
				}
			});

		}

	);

    });


    function postSave() {
	//confirm = false;
	document.forms.add_tema.submit();
    }


    function save_borrador(){
        	var params = 'title=' + encodeURIComponent($('input[name="titulo"]').val()) + '&body=' + encodeURIComponent($('textarea[name="cuerpo"]').val()) + '&group=<?=$group['id'];?>';
		params += $('input[name="follow"]').is(':checked') ? '&follow=1' : '';
		params += $('input[name="sticky"]').is(':checked') ? '&sticky=1' : '';
		params += $('input[name="comments"]').is(':checked') ? '&comments=1' : '';
				$('div#borrador-guardado').html('Guardando...');

                    borrador_setTimeout = setTimeout('borrador_save_enabled()', 60000);
                    borrador_save_disabled();

                    //Actualizo el borrador id
                $.ajax({
				    type: 'POST',
				    url: '/ajax/groups-save-draft.php',
				    data: params + '&draft=' + $('input[name="borrador_id"]').val() + uid,
				    success: function(h){
					    if(h.charAt(0) == '0') {
							clearTimeout(borrador_setTimeout);
							borrador_setTimeout = setTimeout('borrador_save_enabled()', 5000);
							borrador_ult_guardado = h.substring(1);
							$('div#borrador-guardado').html(borrador_ult_guardado);
						} else {
                            $('input[name="borrador_id"]').val(h.substring(1));
							var currentTime = new Date();
							borrador_ult_guardado = 'Guardado a las ' + currentTime.getHours() + ':' + currentTime.getMinutes() + ':' + currentTime.getSeconds() + ' hs.';
							$('div#borrador-guardado').html(borrador_ult_guardado);
						}
				    }
			    });
		}

		var borrador_setTimeout;
		var borrador_ult_guardado = '';
		var borrador_is_enabled = true;
		function borrador_save_enabled(){
			if($('input#borrador-save'))
				$('input#borrador-save').removeClass('disabled').removeAttr('disabled');
			borrador_is_enabled = true;
		}
		function borrador_save_disabled(){
			if($('input#borrador-save'))
				$('input#borrador-save').addClass('disabled').attr('disabled', 'disabled');
			borrador_is_enabled = false;
		}
</script>
<div id="cuerpocontainer">
<div class="comunidades">
 
<div class="breadcrump">
<ul>
<li class="first"><a href="/comunidades/" title="Comunidades">Comunidades</a></li><li><a href="/comunidades/cat/<?=$cat['urlname'];?>/" title="<?=$cat['name'];?>"><?=$cat['name'];?></a></li><li><a href="/comunidades/<?=$group['urlname'];?>/"><?=htmlspecialchars($group['name']);?></a></li><li><?=($post ? 'Editar' : 'Nuevo');?> tema</li><li class="last"></li>
</ul>
</div>
 
	<div style="clear:both"></div>
 
 
<div id="izquierda">
<?php include('./Pages/groups-left.php');?>
</div>
<div id="centroDerecha">

	<div id="post_agregar" class="floatR">
	<div class="box_title">
		<div class="box_txt agregar_post">Agregar tema</div>
		<div class="box_rss"></div>
	</div>
	<div id="mensaje-top">
    <a target="_blank" href="/protocolo/">Importante: antes de crear un tema lee el protocolo.</a>
  </div>
	<div class="box_cuerpo">
		<div class="form-container">
			<form name="add_tema" method="post" action="<?=$url;?>">
                <input type="hidden" name="borrador_id" value="<?=$draft['id'];?>" />
                <input type="hidden" name="uid" value="<?=$currentuser['id'];?>" />
                <div class="data">
					<label for="uname">T&iacute;tulo</label>
                    <span class="errormsg" style="display: none"></span>
					<input class="c_input required" type="text" value="<?=htmlspecialchars($post['title'].$draft['title']);?>" name="titulo" tabindex="1" datatype="text" dataname="Titulo" />
				</div>
				<div class="data">
					<label for="uname">Cuerpo</label>
					<span class="errormsg" style="display: none"></span>
                    <textarea class="c_input_desc required" id="markItUp" name="cuerpo" tabindex="8" datatype="text" dataname="Cuerpo"><?=htmlspecialchars($post['message'].$draft['content']);?></textarea>
					<div id="emoticons" style="margin: 10px 0 0">
												<?php
						$emoticonos = array(':)' => 'sonrisa', ';)' => 'guino', ':roll:' => 'duda', ':P' => 'lengua', ':D' => 'alegre', ':(' => 'triste', 'X(' => 'odio', ':cry:' => 'llorando', ':twisted:' => 'endiablado', ':|' => 'serio', ':?' => 'duda2', ':cool:' => 'picaro', '^^' => 'sonrizota', ':oops:' => 'timido', '8|' => 'increible', ':F' => 'babas');
						foreach($emoticonos as $code => $name) {
							echo '<a href="#" smile="'.$code.'"><img src="',IMG,'/space.gif" align="absmiddle" class="emoticono '.$name.'" alt="'.$name.'" title="'.$name.'" style="margin-right:10px;" /></a>';
						}
					?>
                    <a id="meloc" href="#" smile="" style="display:none;"></a>
                                    <a style="float: right; margin: 5px 0 0" onclick="window.open('/emoticones.php', '', 'width=180px,height=500px,scrollbars,resizable')" class="emoticons-more">M&aacute;s Emoticones</a>
                    </div>
				


				<div class="data postLabel">
					<label for="uname">Opciones</label><br /><br />
                    <input type="checkbox" checked name="follow" id="check_follow"<?=($post['follow']=='1'||$draft['notify']=='1' ? ' checked' : '');?> /> <label for="check_follow">Recibir notificaciones de este tema</label><br />
                    <input type="checkbox" name="comments" id="check_cerrado" tabindex="11"<?=($post['comments']=='0'||$draft['comments']=='0' ? ' checked' : '');?> /> <label for="check_cerrado">No se permite responder</label><br />
					<? if($cstick) { ?><input type="checkbox" name="sticky" id="check_sticky" tabindex="12"<?=(($post['sticky']&&$post['sticky']!='0')||$draft['stick']=='1' ? ' checked' : '');?> /> <label for="check_sticky">Sticky</label><br /><? } ?>
                    <?php
                    if($post && $currentuser['id'] != $post['author']) {
                        echo '<br /><label>Raz&oacute;n de edici&oacute;n:<br /><input type="text" name="reason" maxlength="50" style="width:150px;" /></label>';
                    }
                    ?>
                </div>
                <br>
                                <div class="end-form clearbeta" style="text-align:center">
                                    <input class="mBtn btnOk floatL" type="button" value="Guardar a Borradores" onclick="save_borrador()" />
                                    <input class="mBtn btnGreen" style="width:auto; margin-left: 5px" type="button" value="Continuar &raquo;" name="preview" />
                                </div>
                                <br>
                                <div id="borrador-guardado" style="margin-left:2px;padding-left:2px;"></div>
			</form>
		</div>
	</div>
</div>
</div>

</div><div style="clear:both"></div>
</div>
</div> <!-- cuerpocontainer -->