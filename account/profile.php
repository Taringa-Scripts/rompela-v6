<?php if(!defined('account_define')) { header('Location: /index.php'); } ?>
<h3 onclick="cuenta.chgsec(this)" class="active">1. M&aacute;s sobre mi</h3>
<fieldset>
	<div class="alert-cuenta cuenta-2"></div>
	<div class="field clearfix">
		<label for="sitio">Algo sobre ti</label>
		<textarea class="ui-corner-all form-input-text box-shadow-soft cuenta-save-2 sizeLimit" id="mensaje" name="mensaje" style="width:485px;height:64px"><?=htmlspecialchars($currentuser['personal_text'])?></textarea>
		<div class="clearfix floatR" style="margin:7px 15px 0px 0px">
			<span style="font-size:16px;color:#999;font-weight:normal" data-sizelimit="mensaje"></span>
		</div>
		<span></span>
	</div>
	<div class="field clearfix">
		<label for="sitio">Sitio web</label>
		<input style="width:230px" type="tex" class="ui-corner-all form-input-text box-shadow-soft cuenta-save-2" id="sitio" name="sitio" maxlength="60" value="<?=(empty($currentuser['website']) ? 'http://' : htmlspecialchars($currentuser['website']));?>" />
	</div>
	<div class="field clearfix">
		<label for="im">Mensajero</label>
		<select name="im_tipo" class="cuenta-save-2" style="padding:4px">
			<option value="msn"<?=($currentuser['messenger_type']=='msn' ? ' selected' : '');?>>MSN</option>
			<option value="gtalk"<?=($currentuser['messenger_type']=='gtalk' ? ' selected' : '');?>>GTalk</option>
			<option value="icq"<?=($currentuser['messenger_type']=='icq' ? ' selected' : '');?>>ICQ</option>
			<option value="aim"<?=($currentuser['messenger_type']=='aim' ? ' selected' : '');?>>AIM</option>
			<option value="twitter"<?=($currentuser['messenger_type']=='twitter' ? ' selected' : '');?>>Twitter</option>
		</select>
		<input type="text" class="ui-corner-all form-input-text box-shadow-soft cuenta-save-2" id="im" name="im" maxlength="64" value="<?=htmlspecialchars($currentuser['messenger']);?>" />
	</div>
	<div class="field clearfix">
		<label>Me gustar&iacute;a</label>
		<div class="input-fake">
			<ul class="fields">
				<li><input <?=($currentuser['make_friends'] == '1' ? 'checked ' : '');?>type="checkbox" class="cuenta-save-2" name="me_gustaria_amigos" />Hacer amigos</li>
				<li><input <?=($currentuser['meet_interests'] == '1' ? 'checked ' : '');?>type="checkbox" class="cuenta-save-2" name="me_gustaria_conocer_gente" />Conocer gente con mis intereses</li>
				<li><input <?=($currentuser['meet_business'] == '1' ? 'checked ' : '');?>type="checkbox" class="cuenta-save-2" name="me_gustaria_conocer_gente_negocios" />Conocer gente para negocios</li>
				<li><input <?=($currentuser['find_mate'] == '1' ? 'checked ' : '');?>type="checkbox" class="cuenta-save-2" name="me_gustaria_encontrar_pareja" />Encontrar pareja</li>
				<li><input <?=($currentuser['find_all'] == '1' ? 'checked ' : '');?>type="checkbox" class="cuenta-save-2" name="me_gustaria_de_todo" />De todo</li>
			</ul>
		</div>
	</div>
	<div class="field clearfix">
		<label for="estado">Estado Civil</label>
		<div class="input-fake">
			<select id="estado" name="estado" class="cuenta-save-2">
				<option <?=($currentuser['love_state'] == '0' ? 'selected ' : '');?>value="0">Sin Respuesta</option>
				<option <?=($currentuser['love_state'] == '1' ? 'selected ' : '');?>value="1">Soltero/a</option>
				<option <?=($currentuser['love_state'] == '2' ? 'selected ' : '');?>value="2">De novio/a</option>
				<option <?=($currentuser['love_state'] == '3' ? 'selected ' : '');?>value="3">Casado/a</option>
				<option <?=($currentuser['love_state'] == '4' ? 'selected ' : '');?>value="4">Divorciado/a</option>
				<option <?=($currentuser['love_state'] == '5' ? 'selected ' : '');?>value="5">Viudo/a</option>
				<option <?=($currentuser['love_state'] == '6' ? 'selected ' : '');?>value="6">En algo...</option>
			</select>
		</div>
	</div>
	<div class="field clearfix">
		<label for="hijos">Hijos</label>
		<div class="input-fake">
			<select id="hijos" name="hijos" class="cuenta-save-2">
				<option <?=($currentuser['children'] == '0' ? 'selected ' : '');?>value="0">Sin Respuesta</option>
				<option <?=($currentuser['children'] == '1' ? 'selected ' : '');?>value="1">No tengo</option>
				<option <?=($currentuser['children'] == '2' ? 'selected ' : '');?>value="2">Alg&uacute;n d&iacute;a</option>
				<option <?=($currentuser['children'] == '3' ? 'selected ' : '');?>value="3">No son lo m&iacute;o</option>
				<option <?=($currentuser['children'] == '4' ? 'selected ' : '');?>value="4">Tengo, vivo con ellos</option>
				<option <?=($currentuser['children'] == '5' ? 'selected ' : '');?>value="5">Tengo, no vivo con ellos</option>
			</select>
		</div>
	</div>
	<div class="field clearfix">
		<label for="vivo">Vivo con</label>
		<div class="input-fake">
			<select id="vivo" name="vivo" class="cuenta-save-2">
				<option <?=($currentuser['live_with'] == '0' ? 'selected ' : '');?>value="0">Sin Respuesta</option>
				<option <?=($currentuser['live_with'] == '1' ? 'selected ' : '');?>value="1">S&oacute;lo</option>
				<option <?=($currentuser['live_with'] == '2' ? 'selected ' : '');?>value="2">Con mis padres</option>
				<option <?=($currentuser['live_with'] == '3' ? 'selected ' : '');?>value="3">Con mi pareja</option>
				<option <?=($currentuser['live_with'] == '4' ? 'selected ' : '');?>value="4">Con amigos</option>
				<option <?=($currentuser['live_with'] == '5' ? 'selected ' : '');?>value="5">Otro</option>
			</select>
		</div>
	</div>
	<div class="buttons">
		<input type="button" class="ui-button-positive fg-button ui-state-default ui-corner-all box-shadow-soft ui-button ui-widget ui-button-text-only" onclick="cuenta.save(2, false)" value="Guardar" role="button" aria-disabled="false" />
		<input type="button" class="fg-button ui-state-default ui-corner-all box-shadow-soft ui-button ui-widget ui-button-text-only" onclick="cuenta.save(2, true)" value="Siguiente" role="button" aria-disabled="false" />
	</div>
</fieldset>
<h3 onclick="cuenta.chgsec(this)">2. C&oacute;mo soy</h3>
<fieldset style="display:none">
	<div class="alert-cuenta cuenta-3">
	</div>
	<div class="field clearfix">
		<label for="altura">Mi altura</label>
		<div class="input-fake">
			<input type="text" class="ui-corner-all form-input-text box-shadow-soft cuenta-save-3" id="altura" name="altura" maxlength="3" value="<?=htmlspecialchars($currentuser['height']);?>" /> cent&iacute;metros</div>
	</div>
	<div class="field clearfix">
		<label for="peso">Mi peso</label>
		<div class="input-fake">
			<input type="text" class="ui-corner-all form-input-text box-shadow-soft cuenta-save-3" id="peso" name="peso" maxlength="3" value="<?=htmlspecialchars($currentuser['weight']);?>" /> kilogramos</div>
	</div>
	<div class="field clearfix">
		<label for="pelo_color">Color de pelo</label>
		<div class="input-fake">
			<select id="pelo_color" name="pelo_color" class="cuenta-save-3">
				<option <?=($currentuser['hair_color'] == '0' ? 'selected ' : '');?>value="0">Sin Respuesta</option>
				<option <?=($currentuser['hair_color'] == '1' ? 'selected ' : '');?>value="1">Negro</option>
				<option <?=($currentuser['hair_color'] == '2' ? 'selected ' : '');?>value="2">Casta&ntilde;o oscuro</option>
				<option <?=($currentuser['hair_color'] == '3' ? 'selected ' : '');?>value="3">Casta&ntilde;o claro</option>
				<option <?=($currentuser['hair_color'] == '4' ? 'selected ' : '');?>value="4">Rubio</option>
				<option <?=($currentuser['hair_color'] == '5' ? 'selected ' : '');?>value="5">Pelirrojo</option>
				<option <?=($currentuser['hair_color'] == '6' ? 'selected ' : '');?>value="6">Gris</option>
				<option <?=($currentuser['hair_color'] == '7' ? 'selected ' : '');?>value="7">Canoso</option>
				<option <?=($currentuser['hair_color'] == '8' ? 'selected ' : '');?>value="8">Te&ntilde;ido</option>
				<option <?=($currentuser['hair_color'] == '9' ? 'selected ' : '');?>value="9">Rapado</option>
				<option <?=($currentuser['hair_color'] == '10' ? 'selected ' : '');?>value="10">Calvo</option>
			</select>
		</div>
	</div>
	<div class="field clearfix">
		<label for="ojos_color">Color de ojos</label>
		<div class="input-fake">
			<select id="ojos_color" name="ojos_color" class="cuenta-save-3">
				<option <?=($currentuser['eyes_color'] == '0' ? 'selected ' : '');?>value="0">Sin Respuesta</option>
				<option <?=($currentuser['eyes_color'] == '1' ? 'selected ' : '');?>value="1">Negros</option>
				<option <?=($currentuser['eyes_color'] == '2' ? 'selected ' : '');?>value="2">Marrones</option>
				<option <?=($currentuser['eyes_color'] == '3' ? 'selected ' : '');?>value="3">Celestes</option>
				<option <?=($currentuser['eyes_color'] == '4' ? 'selected ' : '');?>value="4">Verdes</option>
				<option <?=($currentuser['eyes_color'] == '5' ? 'selected ' : '');?>value="5">Grises</option>
			</select>
		</div>
	</div>
	<div class="field clearfix">
		<label for="fisico">Complexi&oacute;n</label>
		<div class="input-fake">
			<select id="fisico" name="fisico" class="cuenta-save-3">
				<option <?=($currentuser['constitution'] == '0' ? 'selected ' : '');?>value="0">Sin Respuesta</option>
				<option <?=($currentuser['constitution'] == '1' ? 'selected ' : '');?>value="1">Delgado/a</option>
				<option <?=($currentuser['constitution'] == '2' ? 'selected ' : '');?>value="2">Atl&eacute;tico</option>
				<option <?=($currentuser['constitution'] == '3' ? 'selected ' : '');?>value="3">Normal</option>
				<option <?=($currentuser['constitution'] == '4' ? 'selected ' : '');?>value="4">Algunos kilos de m&aacute;s</option>
				<option <?=($currentuser['constitution'] == '5' ? 'selected ' : '');?>value="5">Corpulento/a</option>
			</select>
		</div>
	</div>
	<div class="field clearfix">
		<label for="dieta">Mi dieta es</label>
		<div class="input-fake">
			<select id="dieta" name="dieta" class="cuenta-save-3">
				<option <?=($currentuser['diet'] == '0' ? 'selected ' : '');?>value="0">Sin Respuesta</option>
				<option <?=($currentuser['diet'] == '1' ? 'selected ' : '');?>value="1">Vegetariana</option>
				<option <?=($currentuser['diet'] == '2' ? 'selected ' : '');?>value="2">Lacto Vegetariana</option>
				<option <?=($currentuser['diet'] == '3' ? 'selected ' : '');?>value="3">Org&aacute;nica</option>
				<option <?=($currentuser['diet'] == '4' ? 'selected ' : '');?>value="4">De todo</option>
				<option <?=($currentuser['diet'] == '5' ? 'selected ' : '');?>value="5">Comida basura</option>
			</select>
		</div>
	</div>
	<div class="field clearfix">
		<label>Tengo</label>
		<div class="input-fake">
			<ul class="fields">
				<li><input <?=($currentuser['tattos'] == '1' ? 'checked ' : '');?>type="checkbox" class="cuenta-save-3" name="tengo_tatuajes" value="1" />Tatuajes</li>
				<li><input <?=($currentuser['piercings'] == '1' ? 'checked ' : '');?>type="checkbox" class="cuenta-save-3" name="tengo_piercings" value="1" />Piercings</li>
			</ul>
		</div>
	</div>
	<div class="field clearfix">
		<label for="fumo">Fumo</label>
		<div class="input-fake">
			<select id="fumo" name="fumo" class="cuenta-save-3">
				<option <?=($currentuser['smoke'] == '0' ? 'selected ' : '');?>value="0">Sin Respuesta</option>
				<option <?=($currentuser['smoke'] == '1' ? 'selected ' : '');?>value="1">No</option>
				<option <?=($currentuser['smoke'] == '2' ? 'selected ' : '');?>value="2">Casualmente</option>
				<option <?=($currentuser['smoke'] == '3' ? 'selected ' : '');?>value="3">Socialmente</option>
				<option <?=($currentuser['smoke'] == '4' ? 'selected ' : '');?>value="4">Regularmente</option>
				<option <?=($currentuser['smoke'] == '5' ? 'selected ' : '');?>value="5">Mucho</option>
			</select>
		</div>
	</div>
	<div class="field clearfix">
		<label for="tomo_alcohol">Tomo alcohol</label>
		<div class="input-fake">
			<select id="tomo_alcohol" name="tomo_alcohol" class="cuenta-save-3">
				<option <?=($currentuser['drink'] == '0' ? 'selected ' : '');?>value="0">Sin Respuesta</option>
				<option <?=($currentuser['drink'] == '1' ? 'selected ' : '');?>value="1">No</option>
				<option <?=($currentuser['drink'] == '2' ? 'selected ' : '');?>value="2">Casualmente</option>
				<option <?=($currentuser['drink'] == '3' ? 'selected ' : '');?>value="3">Socialmente</option>
				<option <?=($currentuser['drink'] == '4' ? 'selected ' : '');?>value="4">Regularmente</option>
				<option <?=($currentuser['drink'] == '5' ? 'selected ' : '');?>value="5">Mucho</option>
			</select>
		</div>
	</div>
	<div class="buttons">
		<input type="button" class="ui-button-positive fg-button ui-state-default ui-corner-all box-shadow-soft ui-button ui-widget ui-button-text-only" onclick="cuenta.save(3, false)" value="Guardar" role="button" aria-disabled="false" />
		<input type="button" class="fg-button ui-state-default ui-corner-all box-shadow-soft ui-button ui-widget ui-button-text-only" onclick="cuenta.save(3, true)" value="Siguiente" role="button" aria-disabled="false" />
	</div>
</fieldset>
<h3 onclick="cuenta.chgsec(this)">3. Formaci&oacute;n y trabajo</h3>
<fieldset style="display: none">
	<div class="alert-cuenta cuenta-4"></div>
	<div class="field clearfix">
		<label for="estudios">Estudios</label>
		<div class="input-fake">
			<select id="estudios" name="estudios" class="cuenta-save-4">
				<option <?=($currentuser['studies'] == '0' ?  'selected ' : '');?>value="0">Sin Respuesta</option>
				<option <?=($currentuser['studies'] == '1' ?  'selected ' : '');?>value="1">Sin Estudios</option>
				<option <?=($currentuser['studies'] == '2' ?  'selected ' : '');?>value="2">Primario completo</option>
				<option <?=($currentuser['studies'] == '3' ?  'selected ' : '');?>value="3">Secundario en curso</option>
				<option <?=($currentuser['studies'] == '4' ?  'selected ' : '');?>value="4">Secundario completo</option>
				<option <?=($currentuser['studies'] == '5' ?  'selected ' : '');?>value="5">Terciario en curso</option>
				<option <?=($currentuser['studies'] == '6' ?  'selected ' : '');?>value="6">Terciario completo</option>
				<option <?=($currentuser['studies'] == '7' ?  'selected ' : '');?>value="7">Universitario en curso</option>
				<option <?=($currentuser['studies'] == '8' ?  'selected ' : '');?>value="8">Universitario completo</option>
				<option <?=($currentuser['studies'] == '9' ?  'selected ' : '');?>value="9">Post-grado en curso</option>
				<option <?=($currentuser['studies'] == '10' ?  'selected ' : '');?>value="10">Post-grado completo</option>
			</select>
		</div>
	</div>
	<div class="field clearfix">
		<label>Idiomas</label>
		<div class="input-fake">
			<ul>
				<li>
					<span class="label-id">Castellano</span>
					<select name="idioma_castellano" class="cuenta-save-4">
						<option <?=($currentuser['language_spanish'] == '0' ? 'selected ' : '');?>value="0">Sin Respuesta</option>
						<option <?=($currentuser['language_spanish'] == '1' ? 'selected ' : '');?>value="1">Sin conocimiento</option>
						<option <?=($currentuser['language_spanish'] == '2' ? 'selected ' : '');?>value="2">B&aacute;sico</option>
						<option <?=($currentuser['language_spanish'] == '3' ? 'selected ' : '');?>value="3">Intermedio</option>
						<option <?=($currentuser['language_spanish'] == '4' ? 'selected ' : '');?>value="4">Fluido</option>
						<option <?=($currentuser['language_spanish'] == '5' ? 'selected ' : '');?>value="5">Nativo</option>
					</select>
				</li>
				<li>
					<span class="label-id">Ingl&eacute;s</span>
					<select name="idioma_ingles" class="cuenta-save-4">
						<option <?=($currentuser['language_english'] == '0' ? 'selected ' : '');?>value="0">Sin Respuesta</option>
						<option <?=($currentuser['language_english'] == '1' ? 'selected ' : '');?>value="1">Sin conocimiento</option>
						<option <?=($currentuser['language_english'] == '2' ? 'selected ' : '');?>value="2">B&aacute;sico</option>
						<option <?=($currentuser['language_english'] == '3' ? 'selected ' : '');?>value="3">Intermedio</option>
						<option <?=($currentuser['language_english'] == '4' ? 'selected ' : '');?>value="4">Fluido</option>
						<option <?=($currentuser['language_english'] == '5' ? 'selected ' : '');?>value="5">Nativo</option>
					</select>
				</li>
				<li>
					<span class="label-id">Portugu&eacute;s</span>
					<select name="idioma_portugues" class="cuenta-save-4">
						<option <?=($currentuser['language_portuguese'] == '0' ? 'selected ' : '');?>value="0">Sin Respuesta</option>
						<option <?=($currentuser['language_portuguese'] == '1' ? 'selected ' : '');?>value="1">Sin conocimiento</option>
						<option <?=($currentuser['language_portuguese'] == '2' ? 'selected ' : '');?>value="2">B&aacute;sico</option>
						<option <?=($currentuser['language_portuguese'] == '3' ? 'selected ' : '');?>value="3">Intermedio</option>
						<option <?=($currentuser['language_portuguese'] == '4' ? 'selected ' : '');?>value="4">Fluido</option>
						<option <?=($currentuser['language_portuguese'] == '5' ? 'selected ' : '');?>value="5">Nativo</option>
					</select>
				</li>
				<li>
					<span class="label-id">Franc&eacute;s</span>
					<select name="idioma_frances" class="cuenta-save-4">
						<option <?=($currentuser['language_french'] == '0' ? 'selected ' : '');?>value="0">Sin Respuesta</option>
						<option <?=($currentuser['language_french'] == '1' ? 'selected ' : '');?>value="1">Sin conocimiento</option>
						<option <?=($currentuser['language_french'] == '2' ? 'selected ' : '');?>value="2">B&aacute;sico</option>
						<option <?=($currentuser['language_french'] == '3' ? 'selected ' : '');?>value="3">Intermedio</option>
						<option <?=($currentuser['language_french'] == '4' ? 'selected ' : '');?>value="4">Fluido</option>
						<option <?=($currentuser['language_french'] == '5' ? 'selected ' : '');?>value="5">Nativo</option>
					</select>
				</li>
				<li>
					<span class="label-id">Italiano</span>
					<select name="idioma_italiano" class="cuenta-save-4">
						<option <?=($currentuser['language_italian'] == '0' ? 'selected ' : '');?>value="0">Sin Respuesta</option>
						<option <?=($currentuser['language_italian'] == '1' ? 'selected ' : '');?>value="1">Sin conocimiento</option>
						<option <?=($currentuser['language_italian'] == '2' ? 'selected ' : '');?>value="2">B&aacute;sico</option>
						<option <?=($currentuser['language_italian'] == '3' ? 'selected ' : '');?>value="3">Intermedio</option>
						<option <?=($currentuser['language_italian'] == '4' ? 'selected ' : '');?>value="4">Fluido</option>
						<option <?=($currentuser['language_italian'] == '5' ? 'selected ' : '');?>value="5">Nativo</option>
					</select>
				</li>
				<li>
					<span class="label-id">Alem&aacute;n</span>
					<select name="idioma_aleman" class="cuenta-save-4">
						<option <?=($currentuser['language_german'] == '0' ? 'selected ' : '');?>value="0">Sin Respuesta</option>
						<option <?=($currentuser['language_german'] == '1' ? 'selected ' : '');?>value="1">Sin conocimiento</option>
						<option <?=($currentuser['language_german'] == '2' ? 'selected ' : '');?>value="2">B&aacute;sico</option>
						<option <?=($currentuser['language_german'] == '3' ? 'selected ' : '');?>value="3">Intermedio</option>
						<option <?=($currentuser['language_german'] == '4' ? 'selected ' : '');?>value="4">Fluido</option>
						<option <?=($currentuser['language_german'] == '5' ? 'selected ' : '');?>value="5">Nativo</option>
					</select>
				</li>
				<li>
					<span class="label-id">Otro</span>
					<select name="idioma_otro" class="cuenta-save-4">
						<option <?=($currentuser['language_other'] == '0' ? 'selected ' : '');?>value="0">Sin Respuesta</option>
						<option <?=($currentuser['language_other'] == '1' ? 'selected ' : '');?>value="1">Sin conocimiento</option>
						<option <?=($currentuser['language_other'] == '2' ? 'selected ' : '');?>value="2">B&aacute;sico</option>
						<option <?=($currentuser['language_other'] == '3' ? 'selected ' : '');?>value="3">Intermedio</option>
						<option <?=($currentuser['language_other'] == '4' ? 'selected ' : '');?>value="4">Fluido</option>
						<option <?=($currentuser['language_other'] == '5' ? 'selected ' : '');?>value="5">Nativo</option>
					</select>
				</li>
			</ul>
		</div>
	</div> 
	<div class="field clearfix">
		<label for="profesion">Profesi&oacute;n</label>
		<input value="<?=htmlspecialchars($currentuser['work']);?>" id="profesion" name="profesion" maxlength="32" class="ui-corner-all form-input-text box-shadow-soft cuenta-save-4" />
	</div>
	<div class="field clearfix">
		<label for="empresa">Empresa</label>
		<input value="<?=htmlspecialchars($currentuser['company']);?>" id="empresa" name="empresa" maxlength="32" class="ui-corner-all form-input-text box-shadow-soft cuenta-save-4">
	</div>
	<div class="field clearfix">
		<label for="sector">Sector</label>
		<div class="input-fake">
			<select id="sector" name="sector" class="cuenta-save-4">
				<?=str_replace('<option value="'.$currentuser['work_sector'].'">', '<option selected value="'.$currentuser['work_sector'].'">', '<option value="0">Sin Respuesta</option>
				<option value="1">Abastecimiento</option>
				<option value="2">Administraci&oacute;n</option>
				<option value="3">Apoderado Aduanal</option>
				<option value="4">Asesor&iacute;a en Comercio Exterior</option>
				<option value="5">Asesor&iacute;a Legal Internacional</option>
				<option value="6">Asistente de Tr&aacute;fico</option>
				<option value="7">Auditor&iacute;a</option>
				<option value="8">Calidad</option>
				<option value="9">Call Center</option>
				<option value="10">Capacitaci&oacute;n Comercio Exterior</option>
				<option value="11">Comercial</option>
				<option value="12">Comercio Exterior</option>
				<option value="13">Compras</option>
				<option value="14">Compras Internacionales/Importaci&oacute;n</option>
				<option value="15">Comunicaci&oacute;n Social</option>
				<option value="16">Comunicaciones Externas</option>
				<option value="17">Comunicaciones Internas</option>
				<option value="18">Consultor&iacute;a</option>
				<option value="19">Consultor&iacute;as Comercio Exterior</option>
				<option value="20">Contabilidad</option>
				<option value="21">Control de Gesti&oacute;n</option>
				<option value="22">Creatividad</option>
				<option value="23">Dise&ntilde;o</option>
				<option value="24">Distribuci&oacute;n</option>
				<option value="25">E-commerce</option>
				<option value="26">Educaci&oacute;n</option>
				<option value="27">Finanzas</option>
				<option value="28">Finanzas Internacionales</option>
				<option value="29">Gerencia / Direcci&oacute;n General</option>
				<option value="30">Impuestos</option>
				<option value="31">Ingenier&iacute;a</option>
				<option value="32">Internet</option>
				<option value="33">Investigaci&oacute;n y Desarrollo</option>
				<option value="34">J&oacute;venes Profesionales</option>
				<option value="35">Legal</option>
				<option value="36">Log&iacute;stica</option>
				<option value="37">Mantenimiento</option>
				<option value="38">Marketing</option>
				<option value="39">Medio Ambiente</option>
				<option value="40">Mercadotecnia Internacional</option>
				<option value="41">Multimedia</option>
				<option value="42">Otra</option>
				<option value="43">Pasant&iacute;as</option>
				<option value="44">Periodismo</option>
				<option value="45">Planeamiento</option>
				<option value="46">Producci&oacute;n</option>
				<option value="47">Producci&oacute;n e Ingenier&iacute;a</option>
				<option value="48">Recursos Humanos</option>
				<option value="49">Relaciones Institucionales / P&uacute;blicas</option>
				<option value="50">Salud</option>
				<option value="51">Seguridad Industrial</option>
				<option value="52">Servicios</option>
				<option value="53">Soporte T&eacute;cnico</option>
				<option value="54">Tecnolog&iacute;a</option>
				<option value="55">Tecnolog&iacute;as de la Informaci&oacute;n</option>
				<option value="56">Telecomunicaciones</option>
				<option value="57">Telemarketing</option>
				<option value="58">Traducci&oacute;n</option>
				<option value="59">Transporte</option>
				<option value="60">Ventas</option>
				<option value="61">Ventas Internacionales/Exportaci&oacute;n</option>');?>
			</select>
		</div>
	</div>
	<div class="field clearfix">
		<label for="ingresos">Nivel de ingresos</label>
		<div class="input-fake">
			<select id="ingresos" name="ingresos" class="cuenta-save-4">
				<option <?=($currentuser['income'] == '0' ? 'selected ' : '');?>value="0">Sin Respuesta</option>
				<option <?=($currentuser['income'] == '1' ? 'selected ' : '');?>value="1">Sin ingresos</option>
				<option <?=($currentuser['income'] == '2' ? 'selected ' : '');?>value="2">Bajos</option>
				<option <?=($currentuser['income'] == '3' ? 'selected ' : '');?>value="3">Intermedios</option>
				<option <?=($currentuser['income'] == '4' ? 'selected ' : '');?>value="4">Altos</option>
			</select>
		</div>
	</div>
	<div class="field clearfix">
		<label for="intereses_profesionales">Intereses Profesionales</label>
		<div class="input-fake">
			<textarea id="intereses_profesionales" name="intereses_profesionales" class="ui-corner-all form-input-text box-shadow-soft cuenta-save-4"> ‪‫‬‭‮‮‮‮‮<?=$currentuser['work_interests'];?></textarea>
		</div>
	</div>
	<div class="field clearfix">
		<label for="habilidades_profesionales">Habilidades Profesionales</label>
		<div class="input-fake">
			<textarea id="habilidades_profesionales" name="habilidades_profesionales" class="ui-corner-all form-input-text box-shadow-soft cuenta-save-4"><?=$currentuser['work_skills'];?> ‪‫‬‭‮‮‮</textarea>
		</div>
	</div>
	<div class="buttons">
		<input type="button" class="ui-button-positive fg-button ui-state-default ui-corner-all box-shadow-soft ui-button ui-widget ui-button-text-only" onclick="cuenta.save(4, false)" value="Guardar" role="button" aria-disabled="false" />
		<input type="button" class="fg-button ui-state-default ui-corner-all box-shadow-soft ui-button ui-widget ui-button-text-only" onclick="cuenta.save(4, true)" value="Siguiente" role="button" aria-disabled="false" />
	</div>
</fieldset>
<h3 onclick="cuenta.chgsec(this)">4. Intereses y preferencias</h3>
<fieldset style="display: none">
	<div class="alert-cuenta cuenta-5">
	</div>
	<div class="field clearfix">
		<label for="mis_intereses">Mis intereses</label>
		<div class="input-fake">
			<textarea id="mis_intereses" name="mis_intereses" class="ui-corner-all form-input-text box-shadow-soft cuenta-save-5"><?=$currentuser['my_interests'];?></textarea>
		</div>
	</div>
	<div class="field clearfix">
		<label for="hobbies">Hobbies</label>
		<div class="input-fake">
			<textarea id="hobbies" name="hobbies" class="ui-corner-all form-input-text box-shadow-soft cuenta-save-5"><?=$currentuser['my_hobbies'];?></textarea>
		</div>
	</div>
	<div class="field clearfix">
		<label for="series_tv_favoritas">Series de TV favoritas:</label>
		<div class="input-fake">
			<textarea id="series_tv_favoritas" name="series_tv_favoritas" class="ui-corner-all form-input-text box-shadow-soft cuenta-save-5"><?=$currentuser['tv_shows'];?></textarea>
		</div>
	</div>
	<div class="field clearfix">
		<label for="musica_favorita">M&uacute;sica favorita</label>
		<div class="input-fake">
			<textarea id="musica_favorita" name="musica_favorita" class="ui-corner-all form-input-text box-shadow-soft cuenta-save-5"><?=$currentuser['favorite_music'];?></textarea>
		</div>
	</div>
	<div class="field clearfix">
		<label for="deportes_y_equipos_favoritos">Deportes y equipos favoritos</label>
		<div class="input-fake">
			<textarea id="deportes_y_equipos_favoritos" name="deportes_y_equipos_favoritos" class="ui-corner-all form-input-text box-shadow-soft cuenta-save-5"><?=$currentuser['favorite_sports'];?></textarea>
		</div>
	</div>
	<div class="field clearfix">
		<label for="libros_favoritos">Libros favoritos</label>
		<div class="input-fake">
			<textarea id="libros_favoritos" name="libros_favoritos" class="ui-corner-all form-input-text box-shadow-soft cuenta-save-5"><?=$currentuser['favorite_books'];?></textarea>
		</div>
	</div>
	<div class="field clearfix">
		<label for="peliculas_favoritas">Pel&iacute;culas favoritas</label>
		<div class="input-fake">
			<textarea id="peliculas_favoritas" name="peliculas_favoritas" class="ui-corner-all form-input-text box-shadow-soft cuenta-save-5"><?=$currentuser['favorite_films'];?></textarea>
		</div>
	</div>
	<div class="field clearfix">
		<label for="comida_favorita">Comida favorita</label>
		<div class="input-fake">
			<textarea id="comida_favorita" name="comida_favorita" class="ui-corner-all form-input-text box-shadow-soft cuenta-save-5"><?=$currentuser['favorite_food'];?></textarea>
		</div>
	</div> 
	 <div class="field clearfix">
		 <label for="mis_heroes_son">Mis h&eacute;roes son</label>
		 <div class="input-fake">
			 <textarea id="mis_heroes_son" name="mis_heroes_son" class="ui-corner-all form-input-text box-shadow-soft cuenta-save-5"><?=$currentuser['my_heros'];?></textarea>
		 </div>
	 </div>
	<div class="buttons">
		<input type="button" class="ui-button-positive fg-button ui-state-default ui-corner-all box-shadow-soft ui-button ui-widget ui-button-text-only" onclick="cuenta.save(5, false)" value="Guardar" role="button" aria-disabled="false" />
	</div>
</fieldset>
<div class="clearfix"></div>