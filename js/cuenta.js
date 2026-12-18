$(document).ready(function(){
	$('textarea.imagen-desc').live('focus', function(){if ($(this).html() == 'Descripcion de la foto') $(this).html('');});
	$('input[name=ciudad]').autocompleteold(global_data.url + '/ajax/locations.php', {
		minChars: 2,
		width: 298
	}).result(function(event, data, formatted){
		cuenta.ciudad_id = (data) ? data[1] : '';
		cuenta.ciudad_text = (data) ? data[0] : '';
	});
	cuenta.chgprovincia(true);
	if (typeof $.browser.msie != 'undefined' && $.browser.version == '6.0') $('li.local-file > div.mini-modal').html('<div class="dialog-m"></div><span>Esta funci&oacute;n no es compatible con su navegador</span>');
	$('#file-avatar').change(function(){ avatar.upload(); });
	$('#my-images-save').on('click', function (event) {
		event.preventDefault();
		MyImages.add();
	});
	$('.edit-image').live('click', function (event) {
		event.preventDefault();
		MyImages.edit(this);
	});
	$('.delete-image').live('click', function (event) {
		event.preventDefault();
		MyImages.del(this);
	});
});

function input_fake(x) {
	$('.input-hide-'+x).hide();
	$('.input-hidden-'+x).show().focus();
}

function empty(s){return !!$.trim(s)}
function getlang(s){return s}

var cuenta = {
	ciudad_id: '',
	ciudad_text: '',
	no_requerido: new Array(),

	alert: function (secc, title, body) {
		$('div.alert-cuenta.cuenta-'+secc).html('<h2>'+title+'</h2>');
		$('div.alert-cuenta.cuenta-'+secc).slideDown(100);
	},

	alert_close: function (secc) {
		$('div.alert-cuenta.cuenta-'+secc).html('');
		$('div.alert-cuenta.cuenta-'+secc).slideUp(100);
	},

	chgtab: function (obj) {
		// $('div.tabbed-d > div.floatL > ul.menu-tab > li.active').removeClass('active');
		$('div.tabbed-d ul.menu-tab > li.active').removeClass('active');
		$(obj).parent().addClass('active');
		var active = $(obj).html().toLowerCase().replace(' ', '-');
		$('div.content-tabs').hide();
		$('div.content-tabs.'+active).show();
	},
	setActiveTab: function (obj) {
		$('div.tabbed-d ul.menu-tab > li.active').removeClass('active');
		$(obj).parent().addClass('active');

		var activeTab = $(obj).attr('rel');
		$('div.content-tabs').hide();
		$('#'+activeTab).show();
	},

	chgsec: function (obj) {
		$('div.content-tabs.perfil > h3').removeClass('active');
		$('div.content-tabs.perfil > fieldset').hide();
		if ($(obj).next().css('display') == 'none') {
			$(obj).addClass('active');
			$(obj).next().slideDown(100).addClass('active');
		}
	},

	chgpais: function(){
		var pais = $('form[name=editarcuenta] select[name=pais]').val();
		var el_provincia = $('form[name=editarcuenta] select[name=provincia]');

		//No se selecciono ningun pais. Deshabilito provincia y ciudad
		if(!pais){
			$('form[name=editarcuenta] select[name=provincia], form[name=editarcuenta] input[name=ciudad]').addClass('disabled').attr('disabled', 'disabled').val('');
		}else{
			//Obtengo las provincias
			$(el_provincia).html('').append('<option value="" selected="selected">'+'Regi&oacute;n'+'</option>');
			$.ajax({
				type: 'GET',
				url: global_data.url + '/ajax/locations.php',
				data: 'type=provinces&country=' + pais,
				success: function(h){
					switch(h.charAt(0)){
						case '0': //Error
							break;
						case '1': //OK
							cuenta.no_requerido['provincia'] = false;
							$(el_provincia).append(h.substring(1)).removeAttr('disabled').val('').focus();
							break;
						case '2': //El pais no tiene provincias
							cuenta.no_requerido['provincia'] = true;
							//Autocomplete para las ciudades
							$('form[name=editarcuenta] input[name=ciudad]').setOptions({
								extraParams: {'type':'hasCities', 'country': pais}
							}).flushCache();
							$(el_provincia).addClass('disabled').attr('disabled', 'disabled').val('').focus();
							break;
					}
				},
				error: function(){

				}
			});
		}
	},

	chgprovincia: function(nofocus){
		if (typeof nofocus == 'undefined') var nofocus = false;
		var provincia = $('form[name=editarcuenta] select[name=provincia]').val();
		var el_pais = $('form[name=editarcuenta] select[name=pais]');
		var el_provincia = $('form[name=editarcuenta] select[name=provincia]');

		//No se selecciono ninguna provincia. Deshabilito ciudades
		if(provincia == ''){
			$('form[name=editarcuenta] input[name=ciudad]').addClass('disabled').attr('disabled', 'disabled').val('');
			
		}else{
			//Obtengo las ciudades
			$.ajax({
				type: 'GET',
				url: global_data.url + '/ajax/locations.php',
				data: 'type=hasCities&country=' + $(el_pais).val() + '&province=' + $(el_provincia).val(),
				success: function(h){
					switch(h.charAt(0)){
						case '0': //Error
							
							break;
						case '1': //OK
							cuenta.no_requerido['ciudad'] = false;

							//Autocomplete para las ciudades
							$('form[name=editarcuenta] input[name=ciudad]').setOptions({
								extraParams: {'type':'cities', 'country':$(el_pais).val(), 'province':$(el_provincia).val()}
							}).flushCache();

							//Habilito el campo ciudad
							$('form[name=editarcuenta] input[name=ciudad]').removeClass('disabled').removeAttr('disabled');
							if (!nofocus) $('form[name=editarcuenta] input[name=ciudad]').val('').focus();
							break;
						case '2': //El pais no tiene provincias
							cuenta.no_requerido['ciudad'] = true;
							$('form[name=editarcuenta] input[name=ciudad]').addClass('disabled').addAttr('disabled', 'disabled');
							if (!nofocus) $('form[name=editarcuenta] input[name=ciudad]').val('').focus();
							break;
					}
				},
				error: function(){

				}
			});
		}
	},

	error: function(obj, str){
		var container = $(obj).next();
		if($(container).hasClass('errorstr')){
			$(container).show();
			$(container).html(str);
		}
	},

	next: function (isprofile) {
		if (typeof isprofile == 'undefined') var isprofile = false;
		if (isprofile) $('div.content-tabs.perfil > h3.active').next().next().click();
		else $('div.tabbed-d > div.floatL > ul.menu-tab > li.active').next().children().click();
	},

	save: function (secc, next) {

		$('.ac_input, .cuenta-save-'+secc).removeClass('input-incorrect');

		if (typeof next == 'undefined') var next = false;
		params = Array();
		params.push('ajax=1');
		params.push('save='+secc);

		if(secc==1 && this.ciudad_id){
			if($('input[name=ciudad]').val().toLowerCase() != this.ciudad_text.toLowerCase()){
				this.ciudad_id = '';
				this.ciudad_text = '';
			}else
				params.push('ciudad='+this.ciudad_id);
		}

		redirect = secc == 9 ? true : false ;

		$('.cuenta-save-'+secc).each(function(){
			if (($(this).attr('type') != 'checkbox' && $(this).attr('type') != 'radio') || $(this).filter(':checked').length) {
				params.push($(this).attr('name')+'='+encodeURIComponent($(this).val()));
			}
		});

		$.ajax({
			type: 'post',
			url: global_data.url + '/ajax/account.php',
			data: params.join('&')+uid,
			dataType: 'json',
			success: function (r) {
				if (r.error) {
					if (r.field) $('input[name='+r.field+']').focus().addClass('input-incorrect');
					cuenta.alert(secc, r.error)
				}
				else {
					if (next) cuenta.next(secc > 1 && secc < 5);
					cuenta.alert(secc, 'Cambios aceptados');
					$('#porc-completado-label').html('Perfil completo al ' + r.porc + '%');
					$('#porc-completado-barra').css('width', r.porc + '%');
				}
				if(redirect) {
					window.location.href = global_data.url + '/login';
				} else {
					window.location.hash = 'alert';
				}
			}
		});
	},

	imagen: {

		add: function (obj) {
			var url = $(obj).prev().prev(), caption = $(obj).prev();
			$(url).removeClass('input-incorrect');
			$(caption).removeClass('input-incorrect');
			$.ajax({
				type: 'post', url: '/cuenta.php', data: 'ajax=1&save=7&action=add&url='+$(url).val()+'&caption='+$(caption).val()+uid, dataType: 'json',
				success: function (r) {
					if (r.error) {
						if (r.field) $(eval(r.field)).focus().addClass('input-incorrect');
						else {
							cuenta.alert(7, r.error);
							window.location.hash = 'alert';
						}
					}
					else if (typeof r.id != 'undefined') {
						$(obj).attr('onclick', '');
						$(obj).unbind('click').bind('click', function(){cuenta.imagen.del(this, r.id);});
						$(obj).removeClass('misfotos-add').addClass('misfotos-del').html('Eliminar');
						$(url).parent().prepend('<img src="'+$(url).val()+'" class="imagen-preview" />')
						$('<div class="field"><label>Imagen</label><div class="input-fake"><input value="http://" type="text" class="text" /><textarea style="margin-top:10px">Descripcion de la foto</textarea><a onclick="cuenta.imagen.add(this)" class="misfotos-add">Agregar</a></div></div>').appendTo('.content-tabs.mis-fotos > fieldset');
					}
				}
			});
		},

		del: function (obj, id) {
			var container = $(obj).parent().parent();
			$.ajax({
				type: 'post', url: '/cuenta.php', data: 'ajax=1&save=7&action=del&id='+id+'&'+uid, dataType: 'json',
				success: function (r) {$(container).slideUp(100, function(){$(container).remove();cuenta.alert_close(7);});}
			});
		}

	},

	design: {
		save: function(){
			var r = $('#design-background-repeat').is(":checked") ? 1 : 0, bc = $('#colorSelector input').val();
			if(!/^#([a-z0-9]+)$/ig.test(bc)){ mydialog.alert('Debes elegir un color.', 'Error'); return; }
			ajax('account-background', 'basic', { repeat: r, bgcolor: bc.substring(1) }, {
				success: function(data){
					$('body').css({
						'background': "url('" + data.data + "')",
						'background-repeat': (r ? '' : 'no-') + 'repeat',
						'background-color': bc //data.bgColor
					});
					cuenta.alert(10, 'Cambios aceptados');
				},
				error: function(e){ mydialog.alert(e.data, 'Error'); /*location.reload();*/ }
			});
		},
		delete_profile_background: function(){
			ajax('account-background', 'delete-bg', { url: '' },
				{
					success: function () {
						$('body').css('background-image', 'none');
						$('#background-preview').attr('src', '');
						$('.background-preview').hide();
						$('.upload-image').show();
					}
				}
			);
		},
		change_profile_background: function(){
			$('#debug').html('Subiendo...');
			$('#background-preview').addClass('loading');
			$.ajaxFileUpload({
				url: global_data.url + '/ajax/account-background.php',
				fileElementId: 'background-image',
				dataType: 'json',
				success: function(data){
					$('#debug').html('');
					if(parseInt(data.status) != 1){
						mydialog.alert('Ocurri&oacute; un error al subir la imagen<br />' + data.data);
						$('input[name=file]').val('');
						$('#background-preview').removeClass('loading');
						return false;
					}
					$('body').css('background-image', 'url(' + data.data + ')');
					$('#background-preview').attr('src', data.data).parent().show();
					$('.upload-image').hide();
				}
			});
			/* ClassName.upload(
				$('#background-image'),
				function (imgObj) {
					if (imgObj.no == 0) {
						ajax(
							'user',
							'background',
							{
								url: imgObj.error
							},
							{
								success: function () {
									
								},
								complete: function () {
									$('#debug').html('');
									$('#background-preview').removeClass('loading');
								}
							}
						);
					} else {
						
					}
				},
				{
					filename: 'bg'
				}
			); */
		}
	},
	
	desactivar: function( step ) {
		switch( step ) {
			case 1:
				mydialog.confirm(getlang('&#191;Quieres desactivar tu cuenta?'), getlang('Desactivar cuenta'),function(){cuenta.desactivar( ++step )});
				break;
			case 2:
				mydialog.confirm(getlang('&#191;Est&aacute;s seguro?'),getlang('Desactivar cuenta'),function(){cuenta.desactivar( ++step )});
				break;
			case 3:
				ajax(
					'user',
					'status',
					{}, // no se necesitan params
					{
						success: function (r) {
							mydialog.alert(
								r.data,
								'Cuenta desactivada',
								function(){
									window.location.href = '/';
								}
							);
						},
						error: function (r) {
							mydialog.alert(	r.data );
						}
					}
				);
				break;
		}
	}
}

var ncuenta = {
	alert: function (msg) {
		$('div.alert-cuenta').html('<h3>'+msg+'</h3>');
		$('div.alert-cuenta').slideDown(100);
		$('body').scrollTo(0);

	},
	save: function(section){
		var params = 'section='+section;
		
		//get inputs
		$('.account-'+section).each(function(){
			if (($(this).attr('type') != 'checkbox' && $(this).attr('type') != 'radio') || $(this).is(':checked')){
					params += '&'+$(this).attr('name')+'='+encodeURIComponent($(this).val());
			}
		});

		//get selects
		$('select .account-'+section+' option:selected').each(function(){
				params += '&'+$(this).parent().attr('name')+'='+encodeURIComponent($(this).val());
		});

		$.ajax({
			type: 'post', url: script_url + '/ajax/account-save.php', data: params,
			success: function (r) {
				var resp = jQuery.parseJSON(r);
				if (resp.error) {
					ncuenta.alert(resp.error);
				}
				else {
					ncuenta.alert('Cambios aceptados');
					//$('#porc-completado-label').html(lang['Perfil completo al'] + ' ' + r.porc + '%');
					//$('#porc-completado-barra').css('width', r.porc + '%');
				}
			}
		});
	},

	checkboxUncheck : function(){
		$(this).attr('checked', false);
	},

	chgsec: function (obj) {
		$('div.content-tabs.perfil > h3').removeClass('active');
		$('fieldset').hide();
		if ($(obj).next().css('display') == 'none') {
			$(obj).addClass('active');
			$(obj).next().slideDown(100).addClass('active');
		}
	},
	imagen: {

		add: function (obj) {
			var url = $('#new-url');
			var caption = $('#new-caption');
			$(url).removeClass('input-incorrect');
			$(caption).removeClass('input-incorrect');
			$.ajax({
				type: 'post', url: script_url + '/ajax/account-save.php', data: 'ajax=1&section=11&action=add&url='+$(url).val()+'&caption='+$(caption).val()+uid, dataType: 'json',
				success: function (r) {
					if (r.error) {
						if (r.field) $(eval(r.field)).focus().addClass('input-incorrect');
						else {
							cuenta.alert(7, r.error);
							window.location.hash = 'alert';
						}
					} else {
						$(obj).attr('onclick', '');
						$('<div class="floatL image-box"><a onclick="$(this).parent().hide()" class="misfotos-del">Eliminar</a><img src="'+$(url).val()+'" title="'+$(caption).val()+'"  class="account-image" /><br clear="all"><span>'+$(caption).val()+'</span></div>').appendTo('#all-photos');
					}
				}
			});
		},

		del: function (obj, id) {
			var container = $('#'+id);
			$.ajax({
				type: 'post', url: script_url + '/ajax/account-save.php', data: 'ajax=1&section=11&action=del&id='+id+'&'+uid, dataType: 'json',
				success: function (r) {$(container).slideUp(100, function(){$(container).remove();cuenta.alert_close(7);});}
			});
		},
		addBox: function(){
			$('#action-dialogs .add-dialog').dialog(nDialog_cfg, {width: 'auto'});
			$('.add-dialog').dialog( "option", "buttons", [
			{
				text: "Guardar",
				"class": 'ui-button-positive box-shadow-soft floatL',
				click: function() {
					ncuenta.imagen.add(this);
					$(this).dialog("close");
				}
			},
			{
				text: 'Cancelar',
				"class": 'ui-state-default floatR',
				click: function() {
					$(this).dialog('close');
				}
			}
		]);
		$('.add-dialog').dialog('open');
		}
	}
	
}//FIN CUENTA 2



var avatar = {

	uid: false,
	server: false,
	crop_coord: false,
	crc: false,
	current: false,
	success: false,

	edit: function (obj) {
		if ($(obj).html() == 'Editar') {
			$('.change-avatar').slideDown(100);
			$(obj).html('Cancelar');
		}
		else {
			$('div.sidebar-tabs > div.webcam-capture, div.mini-modal').hide();
			$('div.sidebar-tabs > img:first, div.avatar-big-cont').show();
			$('ul.change-avatar > li').removeClass('active');
			$('.change-avatar').slideUp(100);
			$(obj).html('Editar');
		}
	},
	chgtab: function (obj) {
		var container = $(obj).parent().parent();
		var close = container.hasClass('active');
		$('ul.change-avatar > li').removeClass('active');
		$('div.sidebar-tabs > div.webcam-capture, div.mini-modal').hide();
		$('div.sidebar-tabs > div.avatar-big-cont').show();
		if (!close) {
			container.addClass('active');
			if (container.hasClass('webcam-file')) {
				$('div.sidebar-tabs > div.avatar-big-cont').hide();
				$('div.sidebar-tabs > div.webcam-capture').show();
			}
			else $(obj).parent().next().show();
		}
	},
	upload: function () {
		$('div.avatar-loading').show();
		$.ajaxFileUpload({
			url: global_data.url + '/ajax/avatar-upload.php',
			// fileElementId: 'file-avatar',
			fileElementId: 'filename',
			dataType: 'json',
			success: this.uploadsuccess,
			data: {
				id: avatar.uid,
				crc: avatar.crc,
				s: avatar.server
			}
		});
		return false;
	},
	uploadsuccess: function (r) {
		$('div.avatar-loading').hide();
		if (r.error == 'success') {
			avatar.success = true;
			avatar.close();
		}
		else if (r.msg) avatar.crop(r.msg);
		else alert(r.error);
	},
	crop: function (img) {
		imagen = '<img id="new-avatar-image" class="avatar-crop" src="'+img+'?'+Math.random()+'" />';
		//$('.crop-dialog').html(imagen);
		$('#action-dialogs .crop-dialog').dialog(nDialog_cfg, {width: 'auto'});
		$('.crop-dialog').dialog( "option", "buttons", [
			{
				text: getlang('Guardar'),
				"class": 'ui-button-positive box-shadow-soft floatL',
				click: function() {
					avatar.save();
					$(this).dialog("close");
				}
			},
			{
				text: getlang('Cancelar'),
				"class": 'ui-state-default floatR',
				click: function() {
					avatar.close();
					$(this).dialog('close');
				}
			}
		]);
		$('.crop-dialog').html('<div class="avatar-loading"></div>').dialog('open');
		$('img.avatar-crop')
			.bind('load',
				function(){
					$('img.avatar-crop').Jcrop({
						aspectRatio: 1,
						sideHandles: false,
						setSelect: [ 0, 0, 50, 50 ],
						onChange: avatar.preview,
						onSelect: function(c) {
							avatar.crop_coord = c;
						}
					});
					$('.crop-dialog').dialog({position: 'center'});
			});
	},
	reload: function () {
		var img = this.current;
		// setTimeout(function(){
			$('.avatar-big')
				.attr('src', img + '?' + Math.random())
				.css({margin: 0, width: '120px', height: '120px'});
		// }, 250);
	},
	close: function () {
		//mydialog.close();
		$('a.edit').click();
		if (avatar.success) {
			avatar.success = false;
			$.ajax({
				url: global_data.url + '/ajax/avatar-upload.php',
				data: 'save=1',
				type: 'GET',
				success: function(r){
					avatar.current = r;
					avatar.reload();
				}
			});
		}else alert("Algo va mal");
	},
	preview: function (coords) {
		avatar.crop_coord = coords;
		var rx = 120 / coords.w;
		var ry = 120 / coords.h;
		$('.avatar-big').css({
			width: Math.round(rx * $('img.avatar-crop').attr('width')) + 'px',
			height: Math.round(ry * $('img.avatar-crop').attr('height')) + 'px',
			marginLeft: '-' + Math.round(rx * coords.x) + 'px',
			marginTop: '-' + Math.round(ry * coords.y) + 'px'
		});
	},

	save: function () {
		if(!this.crop_coord){
			alert('Debes seleccionar una parte de la foto');
		}else{
			$.getJSON(global_data.url + '/ajax/upload-avatar.php?save=true&id='+this.uid+'&s='+this.server+'&crc='+this.crc+'&coords='+this.crop_coord.x+','+this.crop_coord.y+','+this.crop_coord.x2+','+this.crop_coord.y2+'&callback=?');
		}
	},

	jsoncallback: function(r) {
		if (r.error == 'success') {
			avatar.success = true;
			avatar.close();
		}
		else alert(r.error);
	}

}





















var avatar2 = {

	uid: false,
	server: false,
	crop_coord: false,
	crc: false,
	current: false,
	success: false,

	upload: function () {
		$('div.avatar-loading').show();
		$.ajaxFileUpload({
			url: '/ajax/upload.php',
			fileElementId: 'file-avatar',
			dataType: 'json',
			success: this.uploadsuccess,
			data: {
				id: avatar.uid,
				crc: avatar.crc,
				s: avatar.server
			}
		});
		return false;
	},
	uploadsuccess: function (r) {
		if( lS.isSupported && localStorage.following !== null ) {
			localStorage.removeItem('following');
		}
		$('div.avatar-loading').hide();
		if (r.error == 'success') {
			avatar.success = true;
			avatar.close();
		}
		else if (r.msg) avatar.crop(r.msg);
		else alert(r.error);
	},
	crop: function (img) {
		imagen = '<img class="avatar-crop" src="'+img+'">';
		$('#action-dialogs .crop-dialog').dialog(nDialog_cfg, {width: 'auto'});
		$('.crop-dialog').dialog( "option", "buttons", [
			{
				text: getlang('Guardar'),
				"class": 'ui-button-positive box-shadow-soft floatL',
				click: function() {
					avatar.save();
					$(this).dialog("close");
				}
			},
			{
				text: getlang('Cancelar'),
				"class": 'ui-state-default floatR',
				click: function() {
					avatar.close();
					$(this).dialog('close');
				}
			}
		]);
		$('.crop-dialog').html('<div class="avatar-loading"></div>').dialog('open');
		//$('.crop-dialog').html(imagen);
		$('img.avatar-crop')
			.bind('load',
				function(){
					$('img.avatar-crop').Jcrop({
						aspectRatio: 1,
						sideHandles: false,
						setSelect: [ 0, 0, 50, 50 ],
						onChange: avatar.preview,
						onSelect: function(c) {
							avatar.crop_coord = c;
						}
					});
					$('.crop-dialog').dialog({position: 'center'});
			});
	},
	reload: function () {
		var img = this.current;
		setTimeout(function(){
			$('.avatar-big')
				.attr('src', img + '?' + Math.random())
				.css({margin: 0, width: '120px', height: '120px'});
		}, 250);
	},
	close: function () {
		//mydialog.close();
		$('a.edit').click();
		if (avatar.success) {
			avatar.success = false;
			$.ajax({
				url: '/cuenta.php', data: 'ajax=1&save=10&s='+avatar.server+uid, type: 'post',
				success: function(r){
					avatar.current = r;
					avatar.reload();
				}
			});
		}
	},
	preview: function (coords) {
		avatar.crop_coord = coords;
		var rx = 120 / coords.w;
		var ry = 120 / coords.h;
		$('.avatar-big').css({
			width: Math.round(rx * $('img.avatar-crop').attr('width')) + 'px',
			height: Math.round(ry * $('img.avatar-crop').attr('height')) + 'px',
			marginLeft: '-' + Math.round(rx * coords.x) + 'px',
			marginTop: '-' + Math.round(ry * coords.y) + 'px'
		});
	},

	save: function () {
		if (!this.crop_coord) alert('Debes seleccionar una parte de la foto');
		else $.getJSON('/ajax/upload.php?save=true&id='+this.uid+'&s='+this.server+'&crc='+this.crc+'&coords='+this.crop_coord.x+','+this.crop_coord.y+','+this.crop_coord.x2+','+this.crop_coord.y2+'&callback=?');
	},

	jsoncallback: function(r) {
		if (r.error == 'success') {
			avatar.success = true;
			avatar.close();
		}
		else alert(r.error);
	}

}

var MyImages = {
	add: function () {
		if($('.my-image').length >= 30) {
			return;
		}
		mydialog.confirm(
			tmpl('add_image_form', {}),
			'Agregar foto',
			function () {
				var url = $('#image-url-add').val() || false,
					caption = $('#image-description-add').val() || '';
				if(!url) return;
				$('.ui-dialog-content').html('<div class="large-spinner"></div>');
				$.ajax({
					type: 'post',
					url: global_data.url + '/ajax/account.php',
					dataType: 'json',
					data: {
						//ajax: 1,
						save: 7,
						action: 'add',
						url: url,
						caption: caption,
						uid: global_data.uid
					},
					success: function (response) {
						if(response.error) {
							mydialog.alert(response.error, 'Error');
							return;
						}
						$('.my-images-empty').hide();
						var image = {
							id: response.id,
							url: response.url,
							caption: response.caption
						}
						$(tmpl('image_item', image)).appendTo('.my-images').fadeIn(200);
						$('#image-url-add').val('');
						$('#image-description-add').val('');
					},
					complete: function () {
						$('.ui-dialog:visible').fadeOut(200, function () {
							$(this).remove()
						});
					}
				})
			}
		);
	},
	del: function (elem) {
		var container = $(elem).closest('[data-image]'),
			id = container.data('image');
		if(!container || !id) return;
		container.addClass('ui-state-disabled');
		$.ajax({
			type: 'post',
			url: global_data.url + '/ajax/account.php',
			dataType: 'json',
			data: {
				//ajax: 1,
				save: 7,
				action: 'del',
				id: id,
				uid: global_data.uid
			},
			success: function (response) {
				if(response.error) {
					mydialog.alert(response.error, 'Error');
					return;
				}
				container.fadeOut(200, function () {
					$(this).remove();
					if(!$('.my-image').length) {
						$('.my-images-empty').fadeIn(200);
					}
				});
			}
		})
	},
	edit: function (elem) {
		var container = $(elem).closest('[data-image]'),
			img = container.find('img')[0],
			id = container.data('image');
		if(!container || !id) return;
		var image = {
			url: img.src,
			caption: img.title
		};
		mydialog.confirm(
			tmpl('edit_image_form', image),
			'Editar foto',
			function () {
				var url = $('#image-url-edit').val() || false,
					caption = $('#image-description-edit').val() || '';
				if(!url) return;
				$('.ui-dialog-content').html('<div class="large-spinner"></div>');
				$.ajax({
					type: 'post',
					url: global_data.url + '/ajax/account.php',
					dataType: 'json',
					data: {
						//ajax: 1,
						save: 7,
						action: 'edit',
						id: id,
						url: url,
						caption: caption,
						uid: global_data.uid
					},
					success: function (response) {
						if(response.error) {
							mydialog.alert(response.error, 'Error');
							return;
						}
						img.src = url;
						img.title = caption;
						$('.ui-dialog:visible').fadeOut(200, function () {
							$(this).remove()
						});
					}
				})
			}
		)
	}
}