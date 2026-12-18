<?php if(!defined('account_define')) { header('Location: /index.php'); } ?>
<fieldset>
	<div class="alert-cuenta cuenta-6"></div>
	<div class="field clearfix">
		<div class="input-fake">
			<ul class="fields" style="width:720px">
				<li><input type="checkbox"<?=($currentuser['show_status']=='1' ? ' checked' : '');?> name="mostrar_estado" class="cuenta-save-6" /> Mostrar mi estado cuando navego el sitio</li>
				<li><input type="checkbox"<?=($currentuser['show_search']=='1' ? ' checked' : '');?> name="participar_busquedas" class="cuenta-save-6" /> Permitir que los usuarios encuentren mi perfil en las busquedas de usuarios</li>
				<li><input type="checkbox"<?=($currentuser['newsletter']=='1' ? ' checked' : '');?> name="recibir_boletin" class="cuenta-save-6" /> Recibir el boletín semanal de novedades de <?=$config['script_name']?> por e-mail</li>
			</ul>
		</div>
	</div>
	<div class="field clearfix">
		<label>Pueden escribir y comentar en mi perfil:</label>
		<div class="input-fake">
			<select style="display:inline" name="wall_privacy" class="cuenta-save-8">
				<option value="2"<?=($currentuser['wall_privacy'] == '2' ? ' selected' : '')?>>Nadie</option>
				<option value="1"<?=($currentuser['wall_privacy'] == '1' ? ' selected' : '')?>>Usuarios que sigo</option>
				<option value="0"<?=($currentuser['wall_privacy'] == '0' ? ' selected' : '')?>>Todos</option>
			</select>
		</div>
	</div>
</fieldset>
<div class="buttons">
	<input type="button" class="ui-button-positive fg-button ui-state-default ui-corner-all box-shadow-soft ui-button ui-widget ui-button-text-only" onclick="cuenta.save(6, false)" value="Guardar" role="button" aria-disabled="false" />
</div>
<div class="clearfix"></div>