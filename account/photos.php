<?php
if(!defined('account_define')) { header('Location: /index.php'); }
$q = mysql_query("SELECT * FROM `photos` WHERE user = '{$currentuser['id']}' ORDER BY time ASC");
?>
<fieldset id="my-images">
	<div class="alert-cuenta cuenta-7"></div>
	<div class="my-images clearfix">
		<div style="display:<?=(mysql_num_rows($q) ? 'none' : 'block')?>" class="my-images-empty clearfix">No tienes fotos subidas aún</div>
		<?php
		while($f = mysql_fetch_assoc($q)){?>
		<div data-image="<?=$f['id']?>" id="<?=$f['id']?>" class="my-image">
			<img title="<?=htmlspecialchars($f['desc'])?>" src="<?=htmlspecialchars($f['url'])?>">
			<div title="Editar foto" class="edit-image"></div>
			<div title="Eliminar foto" class="delete-image"></div>
		</div>
		<?}?>
	</div>
	<a style="display:block;margin-top: 10px" class="btn v" id="my-images-save"><i class="icon imagenes"></i>Agregar foto</a>
	<script id="image_item" type="text/html">
		<div class="my-image" id="image-<%=id%>" data-image="<%=id%>" style="display:none">
			<img src="<%=url%>" title="<%=caption%>">
			<div class="edit-image" title="Editar foto"></div>
			<div class="delete-image" title="Eliminar foto"></div>
		</div>
	</script>

	<script id="edit_image_form" type="text/html">
		<label for="image-url-edit">URL de la foto</label>
		<input value="<%=url%>" id="image-url-edit"type="text" autocomplete="off" class="ui-corner-all form-input-text box-shadow-soft">

		<label for="image-description-edit">Descripci&oacute;n</label>
		<textarea id="image-description-edit" autocomplete="off" class="ui-corner-all form-input-text box-shadow-soft ubertext-me"><%=caption%></textarea>
	</script>

	<script id="add_image_form" type="text/html">
		<label for="image-url-add">URL de la foto</label>
		<input id="image-url-add"type="text" autocomplete="off" class="ui-corner-all form-input-text box-shadow-soft">

		<label for="image-description-add">Descripci&oacute;n</label>
		<textarea id="image-description-add" autocomplete="off" class="ui-corner-all form-input-text box-shadow-soft ubertext-me"></textarea>
	</script>
</fieldset>