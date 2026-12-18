/* Scripts mensajes CP! V5 */
var nmsj = {
	selectedIds: [],
	sent: false,
	select: function(obj){
		switch (parseInt(obj.val())) {
			case 1: // all
				$('#m-folder-messages input[type=checkbox]').checkBox('changeCheckStatus', true);
				break;
			case 2: // none
				$('#m-folder-messages input[type=checkbox]').checkBox('changeCheckStatus', false);
				break;
			case 3: // readed
				$('#m-folder-messages input[type=checkbox]').checkBox('changeCheckStatus', false);
				$('#m-folder-messages input[type=checkbox].m-readed').checkBox('changeCheckStatus', true);
				break;
			case 4: // not readed
				$('#m-folder-messages input[type=checkbox]').checkBox('changeCheckStatus', false);
				$('#m-folder-messages input[type=checkbox].m-unreaded').checkBox('changeCheckStatus', true);
		}
		obj.val(0);
	},
	actionsChange: function (obj) {
		switch (parseInt(obj.val())) {
			case 1:
			case 2:
				this.readed(obj);
				break;
			case 3:
				this.toTrash(obj);
		}
		obj.val(0);
	},
	getSelectedIds: function(obj){
		checkTargetId = obj.attr('rel');
		$('#' + checkTargetId + ' input:checkbox').each( function(){
			if( $(this).is(':checked') ){
				nmsj.selectedIds.push($(this).data('id'));
			}
		});
	},
	readed: function(obj){
		if(obj.val() == 0){
			return false;
		}
		this.getSelectedIds(obj);
		if(this.selectedIds.length < 1){
			return false;
		}
		var readed = obj.val();
		ajax('pm', (readed == 2 ? 'un' : '') + 'readed', { ids: this.selectedIds.join(',') }, {
			success: function(){
				nmsj.markAsReadedMsjids(readed);
			}
		});
		obj.val(0);
		return true;
	},
	createFolder: function (obj) {
		obj.attr('rel'); //new_folder_name
		var checkTargetId = obj.attr('rel');
		var folder_name_text = $('#' + checkTargetId).val();
		ajax('pm', 'new-dir', { folder_name: folder_name_text }, {
			success: function(data){
				if(parseInt(data.status) == 1){
					location.reload();
					return;
				}
				$('#create_folder_div .errormsg').html(data.data).show();
			}
		});
	},
	renameFolder: function(obj){
		var val = obj.val(), error = function(t, hide){ obj.siblings('.errormsg').html(t)[(hide ? 'hide' : 'show')](); };
		if(!val){
			error('No puedes dejar el nombre vac&iacute;o');
			return;
		}else if(!/^[a-z0-9]+$/i.test(val)){
			error('El nombre s&oacute;lo puede contener n&uacute;meros y letras');
			return;
		}else if(val == obj.data('current')){
			error('Tienes que escribir un nombre distinto al actual');
			return;
		}
		obj.parent().css('opacity', 0.25);
		ajax('pm', 'rename-dir', { folder: obj.data('current'), folder_name: val }, {
			success: function(){
				obj.parent().siblings('.folder-name').html(val).attr('href', global_data.url + '/mensajes/carpetas-personales/' + val + '/');
				obj.val('').data('current', val).parent().hide();
				error('', true);
			},
			complete: function(){
				obj.parent().css('opacity', 1);
			},
			error: function(data){
				error(data.data);
			}
		});
	},
	deleteFolder: function(obj){
		mydialog.confirm('&iquest;Realmente deseas eliminar la carpeta?<br />Si borras la carpeta todos los mensajes que esta contenga ser&aacute;n enviados a la carpeta de Mensajes Recibidos', 'Borrar carpeta', function(){
			ajax('pm', 'delete-dir', { folder: obj.data('dir') }, {
				success: function(){ location.href = global_data.url + '/mensajes/'; },
				error: function(data){ mydialog.alert(data.data, 'Error'); }
			});
		});
	},
	'delete': function(obj, single){
		var self = this;
		mydialog.confirm('&iquest;Est&aacute;s seguro?', 'Borrar mensaje' + (single ? '' : 's'), function(){
			if(!single) self.getSelectedIds(obj);
			else self.selectedIds = [obj.data('pm')];
			ajax('pm', 'delete', { ids: self.selectedIds.join(',') }, {
				success: function(){ location.href = global_data.url + '/mensajes/'; },
				error: function(data){ mydialog.alert(data.data, 'Error'); }
			});
		});
		/* after some more code */
		this.selectedIds = [];
	},
	toFolder: function (obj) {
		if(obj.val() == 0){
			return false;
		}
		this.getSelectedIds(obj);
		var folderid = obj.val();
		if(this.selectedIds.length < 1){
			return false;
		}
		var self = this;
		ajax('pm', 'move', { folder: folderid, ids: this.selectedIds.join(',') }, {
			success: function(){ self.fadeMsjIds(); },
			error: function(data){ mydialog.alert(data.data, 'Error'); }
		});
		obj.val(0);
		return true;
	},
	/* send */
	send: function(){
		if(this.sent) return 0;
		var textarea = $('#nbody_fastreply');
		var text = textarea.val();

		if(text == '' || text == textarea.attr('placeholder')){
			textarea.focus();
			return;
		}

		var msgSubject = $('#new-message-subject').val();
		var msgTo = $('#new-message-to').val();
		var captcha = '';
		var recaptcha = '';
		if($('#recaptcha_response_field').length){
			captcha = $('#recaptcha_response_field').val();
			recaptcha = $('#recaptcha_challenge_field').val();
		}
		$('#mynewMessage-text-box .error .loading-icon').show();
		$('#full-col > .box').css('opacity', 0.25);
		this.sent = true;
		var self = this;
		ajax('pm', 'compose', {
			to: msgTo,
			subject: msgSubject,
			body: text,
			recaptcha_response_field: captcha,
			recaptcha_challenge_field: recaptcha
		}, {
			success: function(a){
				location.href = global_data.url + '/mensajes/#new-message-success';
			},
			error: function(data){
				$('#mynewMessage-text-box .error .text').html(data.data);
			},
			complete: function(){
				self.sent = false; /* flood */
				$('#mynewMessage-text-box .error .loading-icon').hide();
				$('#full-col > .box').css('opacity', 1);
			}
		});
	},
	reply: function(){
		var t = $('#nbody_fastreply'), v = $.trim(t.val());
		if(!v){ t.focus(); return false; }
		$('.myFastreply').css('opacity', 0.25);
		ajax('pm', 'reply', { id: global_data.replyid, body: v }, {
			success: function(){ location.href = global_data.url + '/mensajes/#new-message-success'; },
			complete: function(){ $('.myFastreply').css('opacity', 1); },
			error: function(data){ mydialog.alert(data.data, 'Error'); }
		});
	},
	/* more */
	markAsReadedMsjids: function (readed) {
		$.each(nmsj.selectedIds, function(){
			$('#pm_' + this).attr({checked:false}).checkBox('reflectUI');
			if(readed == 1){
				$('#pm_' + this).parent().parent().addClass('open');
			}else{
				$('#pm_' + this).parent().parent().removeClass('open');
			}
		});
		this.selectedIds = Array();
	},
	fadeMsjIds: function(){
		$.each(this.selectedIds, function(){
			$('#pm_' + this).attr({checked:false, disabled:true}).checkBox('reflectUI');
			$('#pm_' + this).parent().parent().fadeTo('slow', 0.4, function(){
				//animation add button
			});
		});
		this.selectedIds = Array();
	}
};
$(document).ready(function(){
	// Checkbox selectors
	var checkTargetId;
	$('div.checkbox-selectors a.selectAll').click( function() {
		checkTargetId = $(this).attr('rel');
		$('#' + checkTargetId + ' input:checkbox').each(function(){
			$(this).checkBox('changeCheckStatus', true);
		});
		return false;
	});
	$('div.checkbox-selectors a.selectNone').click( function() {
		checkTargetId = $(this).attr('rel');
		$('#' + checkTargetId + ' input:checkbox').each(function(){
			$(this).checkBox('changeCheckStatus', false);
		});
		return false;
	});
	$('div.checkbox-selectors a.selectInvert').click( function() {
		checkTargetId = $(this).attr('rel');
		$('#' + checkTargetId + ' input:checkbox').each(function(){
			$(this).checkBox('toggle');
		});
		return false;
	});
	$('div.checkbox-selectors a.selectRead').click( function() {
		checkTargetId = $(this).attr('rel');
		$('#' + checkTargetId + ' input:checkbox').each(function(){
			if( $(this).hasClass('m-readed') ){
				$(this).checkBox('changeCheckStatus', true);
			}else{
				$(this).checkBox('changeCheckStatus', false);
			}
		});
		return false;
	});
	$('div.checkbox-selectors a.selectUnread').click( function() {
		checkTargetId = $(this).attr('rel');
		$('#' + checkTargetId + ' input:checkbox').each(function(){
			if( $(this).hasClass('m-readed') ){
				$(this).checkBox('changeCheckStatus', false);
			}else{
				$(this).checkBox('changeCheckStatus', true);
			}
		});
		return false;
	});

	/*
	 *	message div selector go to message
	 */
	$('#m-folder-messages .subject-message').click( function(){
		var msgIdLink = $(this).children('a.message-link').attr('href');
		location.href= msgIdLink;
	});



	//Botones fastreply
	var nmySettings_fastreply = {
		nameSpace: 'nmarkitfastreply',
		resizeHandle: true,
		markupSet: [
			{name:'Negrita', key:'B', openWith:'[b]', closeWith:'[/b]'},
			{name:'Cursiva', key:'I', openWith:'[i]', closeWith:'[/i]'},
			{name:'Subrayado', key:'U', openWith:'[u]', closeWith:'[/u]'},
			{name:'Insertar video de YouTube', beforeInsert:function(h){markit_yt(h);}},
			{name:'Insertar Imagen', beforeInsert:function(h){markit_img(h);}},
			{name:'Insertar Link', beforeInsert:function(h){markit_url(h);}},
			{name:'Citar', beforeInsert:function(h){markit_quote(h);}},
			{name:'Insertar Emoticon', beforeInsert:function(h){$('#emoticonsList').show();}}
		]
	};

	$('#mynewMessage-text-box textarea').click( function(){
		$('#mynewMessage-text-box textarea').focus();
	});

	$('#myFastreply-text-box textarea').focus(function(event){
		$(this).unbind('focus');
		event.stopPropagation();
		if($('#markItUpNbody_fastreply').size()){
			$('#markItUpNbody_fastreply > div.markItUpContainer > div.markItUpHeader').show();
			$('#myFastreply-text-box').addClass('fastreply-focus');
		}else{
			$('#nbody_fastreply').markItUp(nmySettings_fastreply);
			$('#myFastreply-text-box').addClass('fastreply-active');
			$('#markItUpNbody_fastreply > div.markItUpContainer > div.markItUpHeader').show();
			$('#myFastreply-text-box').addClass('fastreply-focus');
		}
		setTimeout(function(){
			$('#myFastreply-text-box textarea').focus();
		}, 100)
	});

	// mark it up
	$('#nbody_fastreply').markItUp(nmySettings_fastreply);
	$('#mynewMessage-text-box').addClass('fastreply-active');
	$('#markItUpNbody_fastreply > div.markItUpContainer > div.markItUpHeader').show();
	$('#mynewMessage-text-box').addClass('fastreply-focus');

	// infobox
	if(location.href.match('#new-message-success')){
		$('.new-message-success').show();
	}
});