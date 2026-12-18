<?php if(!defined('account_define')) { header('Location: /index.php'); } ?>
<div class="alert-cuenta cuenta-1"></div>
<fieldset>
	<div class="field clearfix">
		<label for="nombre">Nombre:</label>
		<input type="text" class="text cuenta-save-1 ui-corner-all form-input-text box-shadow-soft" id="nombre" name="nombre" maxlength="32" value="<? $e = explode(' ', htmlspecialchars($currentuser['name'])); echo $e[0]; ?>" />
	</div>
	<div class="field clearfix">
		<label for="apellido">Apellido:</label>
		<input type="text" class="text cuenta-save-1 ui-corner-all form-input-text box-shadow-soft" id="apellido" name="apellido" maxlength="32" value="<?=$e[1]?>" />
	</div>
	<div class="field clearfix">
		<label for="email">E-Mail:</label>
		<div class="input-fake input-hide-email">
			<?=$currentuser['email']?> (<a onclick="input_fake('email')">Cambiar</a>)
		</div>
		<input type="text" class="text cuenta-save-1 input-hidden-email" id="email" name="email" maxlength="35" value="<?=$currentuser['email']?>" style="display:none" />
	</div>
	<div class="field clearfix">
		<label for="pais">Pa&iacute;s:</label>
		<select id="pais" name="pais" class="cuenta-save-1" onchange="cuenta.chgpais()">
			<option value="">Pa&iacute;s</option>
			<option value="" disabled="disabled"> ------------ </option>
			<?php
			$query = mysql_query("SELECT id, name FROM `countries` ORDER BY name ASC");
			while($co = mysql_fetch_assoc($query)) {
				echo '<option'.($currentuser['country'] == $co['id'] ? ' selected' : '').' value="'.$co['id'].'">'.$co['name'].'</option>';
			}
			?>
		</select>
	</div>
	<div class="field clearfix">
		<label for="provincia">Regi&oacute;n:</label>
		<select id="provincia" name="provincia" class="cuenta-save-1" onchange="cuenta.chgprovincia()">
			<option value="">Regi&oacute;n</option>
			<?php
			$query = mysql_query("SELECT id, name FROM `provinces` WHERE country = '".$currentuser['country']."'");
			while($pr = mysql_fetch_assoc($query)) {
				echo '<option'.($currentuser['province'] == $pr['id'] ? ' selected' : '').' value="'.$pr['id'].'">'.$pr['name'].'</option>';
			}
			?>
		</select>
	</div>
	<div class="field clearfix">
		<label for="ciudad">Ciudad:</label>
		<input type="text" class="ui-corner-all form-input-text box-shadow-soft ac_input" id="ciudad" name="ciudad" value="<?=$currentuser['city_text']?>" autocomplete="off" />
	</div>
	<div class="field clearfix">
		<label>Sexo</label>
		<ul class="fields">
			<li>
				<input type="radio" class="radio cuenta-save-1" name="sexo" value="m"<?=($currentuser['gender'] == 1 ? ' checked' : '');?> />Masculino
			</li>
			<li>
				<input type="radio" class="radio cuenta-save-1" name="sexo" value="f"<?=($currentuser['gender'] != 1 ? ' checked' : '');?> />Femenino
			</li>
		</ul>
	</div>
	<div class="field clearfix">
		<label>Nacimiento:</label>
		<select name="dia" class="cuenta-save-1">
			<option value="0">D&iacute;a</option>
			<?php
			for($i=1;$i<32;$i++) {
				echo '<option'.($currentuser['birth_day']==$i ? ' selected' : '').' value="'.$i.'">'.$i.'</option>';
			}
			?>
		</select>
		<select name="mes" class="cuenta-save-1">
			<option value="0">Mes</option>
			<?php
			$m = array(1=>'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre');
			foreach($m as $n=>$m) {
				echo '<option'.($currentuser['birth_month']==$n ? ' selected' : '').' value="'.$n.'">'.$m.'</option>';
			}
			?>
		</select>
		<select name="ano" class="cuenta-save-1">
			<option value="0">A&ntilde;o</option>
			<?php
			for($i=date('Y');$i>=(date('Y')-100);$i--) {
				echo '<option'.($currentuser['birth_year']==$i ? ' selected' : '').' value="'.$i.'">'.$i.'</option>';
			}
			?>
		</select>
	</div>
</fieldset>
<div class="buttons">
	<input type="button" class="ui-button-positive fg-button ui-state-default ui-corner-all box-shadow-soft ui-button ui-widget ui-button-text-only" onclick="cuenta.save(1)" value="Guardar" role="button" aria-disabled="false" />
</div>
<div class="clearfix"></div>