<?php if(!defined('account_define')) { header('Location: /index.php'); } ?>
<fieldset>
	<div class="alert-cuenta cuenta-8"></div>
	<?
	$shows = array('name' => 'Nombre', 'email' => 'E-Mail', 'birth' => 'Nacimiento', 'messenger' => 'Mensajero', 'meet' => 'Me gustar&iacute;a', 'love' => 'Estado Civil', 'children' => 'Hijos', 'live' => 'Vivo con', 'height' => 'Mi altura', 'weight' => 'Mi peso', 'hair_color' => 'Color de pelo', 'eyes_color' => 'Color de ojos', 'constitution' => 'Complexi&oacute;n', 'diet' => 'Mi dieta', 'tattos_piercings' => 'Tattos/Piercings', 'smoke' => 'Fumo', 'drink' => 'Tomo alcohol', 'studies' => 'Estudios', 'languages' => 'Idiomas', 'work' => 'Profesi&oacute;n', 'company' => 'Empresa', 'work_sector' => 'Sector', 'income' => 'Nivel de ingresos', 'work_interests' => 'Intereses Profesionales', 'work_skills' => 'Habilidades Profesionales', 'my_interests' => 'Mis intereses', 'my_hobbies' => 'Hobbies', 'favorite_music' => 'M&uacute;sica favorita', 'favorite_sports' => 'Deportes y equipos favoritos', 'favorite_books' => 'Libros favoritos', 'favorite_food' => 'Comida favorita', 'favorite_films' => 'Pel&iacute;culas favoritas', 'my_heros' => 'Mis h&eacute;roes');
	foreach($shows as $sh=>$wh){
	?>
		<div class="field clearfix">
			<label><?=$wh?></label>
			<div class="input-fake">
				<select class="cuenta-save-8" name="<?=$sh?>_mostrar">
					<option value="0"<?=($currentuser[$sh.'_show']=='0' ? ' selected' : '')?>>Nadie</option>
					<option value="0"<?=($currentuser[$sh.'_show']=='1' ? ' selected' : '')?>>Mis amigos</option>
					<option value="0"<?=($currentuser[$sh.'_show']=='2' ? ' selected' : '')?>>Usuarios registrados</option>
					<option value="0"<?=($currentuser[$sh.'_show']=='3' ? ' selected' : '')?>>Todos</option>
				</select>
			</div>
		</div>
	<? } ?>
	<!--<div class="field clearfix">
		<label>Facebook</label>
		<div class="input-fake">
			<a onclick="FB.signin('link')">Vincular</a>
		</div>
	</div>
	<div class="field clearfix">
		<label>Twitter</label>
		<div class="input-fake">
			<a onclick="twitter.link()">Vincular</a>
		</div>
	</div>
	<div class="field clearfix">
		<a id="desactivar_cuenta" class="ui-btn ui-button-negative ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" role="button"><span class="ui-button-text">Desactivar cuenta</span></a>
	</div>-->
</fieldset>
<div class="buttons">
	<input type="button" class="ui-button-positive fg-button ui-state-default ui-corner-all box-shadow-soft ui-button ui-widget ui-button-text-only" onclick="cuenta.save(8)" value="Guardar" role="button" aria-disabled="false" />
</div>
<div class="clearfix"></div>