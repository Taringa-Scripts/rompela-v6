<?php if(!defined('account_define')) { header('Location: /index.php'); } ?>
<script src="<?=IMG?>/colorpicker.js" type="text/javascript"></script>
<link rel="stylesheet" media="screen" type="text/css" href="<?=IMG?>/colorpicker.css">
<div class="alert-cuenta cuenta-10"></div>
<fieldset>
	<div class="field clearfix">
		<label for="background-image">Fondo del perfil</label>
		<div class="upload-image" style="display:<?=($currentuser['bgurl'] ? 'none' : 'block')?>">
			<input type="file" id="background-image" onchange="cuenta.design.change_profile_background()" name="file" />
			<span style="color:#999;font-size:11px">Tama&ntilde;o m&aacute;ximo 800k</span>
			<span id="debug"></span>
		</div>
		<div class="background-preview" style="display:<?=($currentuser['bgurl'] ? 'block' : 'none')?>">
			<img src="<?=$currentuser['bgurl']?>" id="background-preview" class="">
			<a onclick="cuenta.design.delete_profile_background()" id="background-remove">Quitar fondo</a>
		</div>
	</div>
	<div class="field clearfix">
		<label for="background-repeat">Repetir fondo</label>
		<input id="design-background-repeat" type="checkbox" autocomplete="off" class="custom-check"<?=($currentuser['bgrepeat'] ? ' checked' : '')?> />
	</div>
	<div class="field clearfix">
		<label for="background-color">Color de fondo</label>
		<div id="colorSelector" class="floatL">
			<div style="background:url('<?=IMG?>/colorpicker_select.png') repeat scroll center center <?=($currentuser['bgcolor'] ? ' #'.$currentuser['bgcolor'] : '')?>;width:30px;height:30px"></div>
			<input type="hidden" autocomplete="off" name="bgcolor" value="#<?=$currentuser['bgcolor']?>" />
		</div>
		<script type="text/javascript">
			$('#colorSelector').ColorPicker({
				color: '#<?=$currentuser['bgcolor']?>',
				onChange: function(hsb, hex, rgb){
					$('#colorSelector div').css('backgroundColor', '#' + hex);
					$('#colorSelector input').val('#' + hex);
				}
			});
		</script>
	</div>
</fieldset>
<div class="buttons">
	<input type="button" class="ui-button-positive ui-button" onclick="cuenta.design.save()" value="Guardar" />
</div>