var lS = localStorage !== 'undefined';
function getlang(s){return s;} // fix ._.
var mi = {
	initUploadfy: function(){
		$('.shout-box .uploadfy:visible').uploadify({
			'uploader': global_data.url + '/uploadify/uploadify.swf',
			'script': '',
			'buttonImg': '',
			'expressInstall': null,
			'cancelImg': '',
			'folder': '',
			'auto': true,
			'scriptAccess': 'always',
			'fileDesc': 'Imagenes soportadas (*.gif;*.jpeg;*.jpg;*.png)',
			'fileExt': '*.gif;*.jpeg;*.jpg;*.png',
			'sizeLimit': 10485760,
			'fileDataName': 'file',
			'simUploadLimit': 1,
			'wmode': 'transparent',

			'onAllComplete': function(){},
			'onCancel': function(){},
			'onCheck': function(){},
			'onClearQueue': function(){},
			'onComplete': function(event, ID, fileObj, response, data){

				console.log(response, data);

				var el = $(event.target).closest('.shout-box');

				$(el).data('inUpload', false);

				if($(el).data('in') == 'menu')
					$('#compose-navitem, #compose-box').removeClass('noHideForce');

				$(el).find('.my-shout-attach-options').hide();

				response = $.parseJSON(response);

				switch(response['no']){
					case 0: //OK
						$(el).data('inPreview', true);
						var data = {
							'url': response['error']
						};
						$(el).find('.my-shout-attach').html( tmpl('template_attach_image_preview', data) );
						$(el).children('.my-shout-content-mi').children('.my-shout-attach').addClass('loading-i');

						$(el).data('attach-data', {
							'type': 'image',
							'url': data['url']
						});
						$(el).children('.my-shout-content-mi').children('.my-shout-attach').removeClass('loading-i');
						break;

					case 6:
						mi.attach.showError(el, getlang('El archivo es demasiado pesado'));
						break;

					case 7:
						mi.attach.showError(el, getlang('La extension del archivo no es valida'));
						break;

					default:
						mi.attach.showError(el, getlang('La imagen no pudo ser enviada'));
				}
			},
			'onError': function(event, ID, fileObj, errorObj){
				var el = $(event.target).closest('.shout-box');

				if($(el).data('in') == 'menu')
					$('#compose-navitem, #compose-box').removeClass('noHideForce');

				$(el).find('.my-shout-attach-options').hide();

				$(el).data('inUpload', false);
				mi.attach.showError(el, getlang('Hubo un error al subir la imagen'));
			},
			'onInit': function(){},
			'onOpen': function(){},
			'onProgress': function(event, ID, fileObj, data){
				var el = $(event.target).closest('.shout-box');
				mi.attach.progressBar(el, data['percentage']);
			},
			'onQueueFull': function(){},
			'onSelect': function(event, ID, fileObj){
				var el = $(event.target).closest('.shout-box');

				if($(el).data('in') == 'menu')
					$('#compose-navitem, #compose-box').addClass('noHideForce');

				if($(el).find('.my-shout-attach-image').is(':visible'))
					$('body').click();

				var actual = (typeof $(el).data('actual') === 'undefined') ? false : $(el).data('actual');
				var inUpload = (typeof $(el).data('inUpload') !== 'undefined' && $(el).data('inUpload'));
				var inPreview = (typeof $(el).data('inPreview') !== 'undefined' && $(el).data('inPreview'));
				var inSubmit = (typeof $(el).data('inSubmit') !== 'undefined' && $(el).data('inSubmit'));

				//Si esta haciendo un upload o ya hay una previsualizacion, no dejo cambiarlo
				if(inSubmit || inUpload || inPreview)
					return false;

				//Agrego clase indicando que tiene un attach
				$(el).addClass('with-attach');

				//Agrego clase dependiendo del tipo de attach
				if(actual)
					$(el).find('.my-shout-attach').removeClass('attach-' + actual);
				if(actual == 'link')
					$(el).find('.my-shout-attach').removeClass('link-shout-content');
				$(el).find('.my-shout-attach').addClass('attach-image');

				//Agrego clase hover a la opcion de imagen
				$(el).find('.my-shout-attach-options a[data-type="image"]').addClass('hover');

				//Genero data del type actual
				$(el).data('actual', 'image');
				$(el).data('imageId', ID);

				$(el).data('inUpload', true);

				$(el).find('.my-shout-attach').html( tmpl('template_attach_progress') ).show();
				mi.attach.progressBar(el, 0);
				return false;
			},
			'onSelectOnce': function(){},
			'onSWFReady': function(){}
		});
	},

	submit: function(el){

	/* Hace el submit del shout
		el[object]
		return[void]
	*/
		var inUpload = (typeof $(el).data('inUpload') !== 'undefined' && $(el).data('inUpload'));
		var inSubmit = (typeof $(el).data('inSubmit') !== 'undefined' && $(el).data('inSubmit'));

		//Si esta haciendo un upload o ya hay una previsualizacion, no dejo cambiarlo
		if(inUpload || inSubmit)
			return;

		var params = {
			'body': $.trim($(el).find('.body').val()),
			'privacy': $(el).find('.privacy-shout').data('privacy')
		};

		//El body pasa los 255 chars
		if(params['body'].length > 255){
			return;
		}

		//Obtengo los datos dependiendo del tipo de attach
		var attachData = (typeof $(el).data('attach-data') !== 'undefined') ? $(el).data('attach-data') : false;
		if(!attachData){
			params['attachment_type'] = 0;
			params['attachment'] = '';
			var template = 'feed_shout_text';
		}else{
			switch(attachData['type']){
				case 'image':
					params['attachment_type'] = 1;
					params['attachment'] = attachData['url'];
					var template = 'feed_shout_image';
					break;
				case 'video':
					params['attachment_type'] = 2;
					params['attachment'] = attachData['url'];
					var template = 'feed_shout_video';
					break;
				case 'link':
					params['attachment_type'] = 3;
					params['attachment'] = attachData['id'];
					var template = 'feed_shout_link';
					break;
			}
		}

		var shoutFrom = $(el).data('in');

		switch(shoutFrom) {
			case 'wall':
				params['wall'] = $(el).data('wall');
				var ajaxUrl = global_data.url + '/ajax/wall/add-post';
				break;
			default:
				var ajaxUrl = global_data.url + '/ajax/shout/submit';
				break;
		}

		//No hay nada
		if(!params['body'] && params['attachment_type'] == 0)
			return;

		//Deshabilito botones
		$(el).data('inSubmit', true);
		$(el).find('.my-shout-add').addClass('ui-state-disabled');

		var element = el;
		var self = this;



		//Envio shout
		$.ajax({
			type: 'POST',
			url: ajaxUrl,
			data: $.param(params),
			success: function(data){

				$(element).data('inSubmit', false);
				$(element).find('.my-shout-add').removeClass('ui-state-disabled');

				switch(shoutFrom) {
					case 'wall':
						//Imprimo template con el shout
						$(data).prependTo('#last-activity-container').hide().slideDown('fast');
						//Limpio form
						mi.reset(element);
						$.scrollTo($('#last-activity-container'));
						break;
					case 'menu':
						$(element).hide();
						$('#compose-box .shout-box-submit').show();
						setTimeout(function(){
							$('#compose-box').fadeOut('fast', function(){
								$('#compose-navitem').removeClass('active');
								$('#compose-box .shout-box-submit').hide();
								$(element).show();

								//Limpio form
								mi.reset(element);
							});
						}, 3000);
						break;

					default:
						//Imprimo template con el shout
						$(data).prependTo('#shouts, #newsfeed, #last-activity-container, #Feed-list').hide().slideDown('fast');
						//Limpio form
						mi.reset(element);
						$.scrollTo($('#shouts, #newsfeed, #last-activity-container, #Feed-list'));
						break;
				}

				$('.ui-mention-highlighter').html('');

			},
			error: function(){
				$(element).data('inSubmit', false);
				$(element).find('.my-shout-add').removeClass('ui-state-disabled');
			}
		});
	},

	reset: function(el){
	/* Resetea el objeto despues de enviar el shout
		el[object]
		return[void]
	*/
		this.attach.remove(el);

		$(el).find('.body').val('');
	},

	undo: function (id) {
	/* Deshace un shout
		id[string]
		return[void]
	*/
		var el = $('.shout-box[data-in="mi"]');
		ajax('shout', 'undo', {id: id}, {
			success: function (r) {
				$(el).find('.body').val(r.data.body);
				mi.attach.input(el, r.data.attach.type)
				$(el).find('.my-shout-attach-options').hide();
				mi.attach.show(el, {data: r.data.attach});
			}
		});
	},

	attach: {
		input: function(el, type){
		/* Muestro input para el ingreso del attach (solo usado para video y link)
			el[object]
			type[string] = Tipo de attach
			return[void]
		*/
			var actual = (typeof $(el).data('actual') === 'undefined') ? false : $(el).data('actual');
			var inUpload = (typeof $(el).data('inUpload') !== 'undefined' && $(el).data('inUpload'));
			var inPreview = (typeof $(el).data('inPreview') !== 'undefined' && $(el).data('inPreview'));
			var inSubmit = (typeof $(el).data('inSubmit') !== 'undefined' && $(el).data('inSubmit'));

			//Si esta haciendo un upload o ya hay una previsualizacion, no dejo cambiarlo
			if(inSubmit || inUpload || inPreview)
				return;

			//Agrego clase indicando que tiene un attach
			$(el).addClass('with-attach');

			//Agrego clase dependiendo del tipo de attach
			if(actual)
				$(el).find('.my-shout-attach').removeClass('attach-' + actual);
			if(actual == 'link')
				$(el).find('.my-shout-attach').removeClass('link-shout-content');
			$(el).find('.my-shout-attach').addClass('attach-' + type);

			//Agrego clase disabled a las demas opciones
			$(el).find('.my-shout-attach-options a').removeClass('hover');
			$(el).find('.my-shout-attach-options a[data-type="' + type + '"]').addClass('hover');

			//Genero data del type actual
			$(el).data('actual', type);

			//Pido URL del video o del link
			$(el).find('.my-shout-attach').html( tmpl('template_attach_' + type + '_input') ).show();
			$(el).find('.my-shout-attach form').bind('submit', function(){mi.attach.submitUrl(el, type);return false;});
			$(el).find('.my-shout-attach form input[name="url"]').bind('blur', function(){mi.attach.submitUrl(el, type);return false;});
		},

		remove: function(el){
		/* Elimino el attach
			el[object]
			return[void]
		*/
			var actual = (typeof $(el).data('actual') === 'undefined') ? false : $(el).data('actual');
			var inSubmit = (typeof $(el).data('inSubmit') !== 'undefined' && $(el).data('inSubmit'));

			if(inSubmit)
				return;

			//Agrego clase dependiendo del tipo de attach
			if(actual)
				$(el).find('.my-shout-attach').removeClass('attach-' + actual);
			if(actual == 'link')
				$(el).find('.my-shout-attach').removeClass('link-shout-content');

			$(el).data('actual', false);
			$(el).data('inUpload', false);
			$(el).data('inPreview', false);
			$(el).removeClass('with-attach');
			$(el).find('.my-shout-attach').html('').hide();
			$(el).find('.my-shout-attach-options a').removeClass('hover');
			$(el).find('.my-shout-attach-options').show();

			$(el).data('attach-data', false);
		},

		cancel: function(el){
		/* Cancelo el upload del attach
			el[object]
		*/
			//Cancelo upload image, si es que estaba haciendolo
			if($(el).data('actual') == 'image'){
				var id = $(el).data('imageId');
				$(el).find('.my-shout-attach-options .uploadfy').uploadifyCancel(id);
			}

			clearInterval(this.submitUrlProgressBarTimer);

			//Elimino todo attach
			this.remove(el);
		},

		submitUrlProgressBarTimer: false,
		submitUrlProgressBar: function(el){
			$(el).find('.my-shout-attach').html( tmpl('template_attach_progress') ).show();
			this.progressBar(el, 0);
			var perc = 0;

			this.submitUrlProgressBarTimer = setInterval(function(){
				perc++;
				mi.attach.progressBar(el, perc);
				if(perc == 100)
					perc = 0;
			}, 10);
		},
		submitUrl: function(el, type){
		/* Envio el attach de un video o de un link
			el[object]
			type[string] = Tipo de attach
			return[void]
		*/
			var inUpload = (typeof $(el).data('inUpload') !== 'undefined' && $(el).data('inUpload'));

			if(inUpload)
				return false;

			//Obtengo URL y verifico que el campo no este vacio
			var url_el = $(el).find('.my-shout-attach input[name="url"]');
			var url = $.trim($(url_el).val());
			/*if(url == '' || url.split('.').length < 2)
				return false;*/

			//Genero parametros a enviar
			var params = {
				'url': url
			};
			if(type == 'image')
				params['isImage'] = 1;
			else if(type == 'video')
				params['isVideo'] = 1;

			var inUpload = Math.floor(Math.random()*99999);
			$(el).data('inUpload', inUpload);

			this.submitUrlProgressBar(el);

			//Envio url
			$.ajax({
				type: 'POST',
				url: global_data.url + '/ajax/shout/attach',
				data: $.param(params),
				dataType: 'json',
				success: function(data){
					if($(el).data('inUpload') !== inUpload)
						return;
					$(el).data('inUpload', false);

					clearInterval(mi.attach.submitUrlProgressBarTimer);

					switch(data['status']){
						case 0: //Error
							mi.attach.showError(el, data['data']);
							break;

						case 1: //OK
							mi.attach.show(el, data);
					}

					$(el).find('.my-shout-attach-options').hide();

					if( data['type'] !== 'image' )
						$(el).find('.attach-'+data['type']).show();

				},
				error: function(){
					if($(el).data('inUpload') !== inUpload)
						return;
					$(el).data('inUpload', false);
					$(el).find('.my-shout-attach-options').hide();

					clearInterval(mi.attach.submitUrlProgressBarTimer);

					mi.attach.showError(el, 'El servidor no responde');
				}
			});
		},

		show: function (el, data) {
			data = data['data'];
			html = tmpl('template_attach_' + data['type'] + '_preview', data);
			$(el).data('inPreview', true);
			$(el).find('.my-shout-attach').html(html);

			switch(data['type']){
				case 'image':
				case 'video':
					$(el).data('attach-data', {
						'type': data['type'],
						'url': data['url']
					});
					break;

				case 'link':
					$(el).data('attach-data', {
						'type': data['type'],
						'id': data['id']
					});
					$('#compose-box').find('.modal-wrapper').addClass('p-link');
					break;
			}
		},

		progressBar: function(el, percentage){
		/* Modifica la progressBar a una velocidad determinada (en milisegundos)
			el[object]
			percentage[integer] = Nivel de porcentaje a representar
			return[void]
		*/
			$(el).find('.my-shout-attach-progressBar').progressbar({'value': percentage});
		},

		showError: function(el, message){
		/* Muestra un error
			el[object]
			message[string] = Mensaje del error
		*/
			var data = {
				'message': message
			};
			$(el).find('.my-shout-attach').html( tmpl('template_attach_error', data) );
		}
	}
};


/* VOTE WALL POST */
$('.wall-action-vote.pointer').live('click', function(){

	if ( $(this).hasClass('ui-state-disabled') || !isLogged ) {
		return false;
	}

	var object = $(this),
		parent = object.closest('div.w-action-list'),
		nlabel = object.find('div.action-number span'),
		id = parent.attr('data-id'),
		wallId = parent.attr('data-wall');

	object.addClass('done ui-state-disabled');
	object.find('i').addClass('s-like-color');
	nlabel.html(parseInt(nlabel.html()) + 1);

	ajax(
		'wall',
		'vote-post',
		{
			id: id,
			wallId: wallId,
			score: 1
		},
		{
		}
	);
});

/* WALLPOST ACTIVITY */
function getWallPostActivity(list, objId, wall, page) {
	var data = {
		id: objId,
		wall: wall,
		page: !page ? 1 : page
	};
	list.css('paddingBottom','30px').show().children('.activity-spinner').css('display', 'block');
	$.ajax({
		url: global_data.url + '/ajax/wall/activity-get',
		type: 'post',
		data: data,
		dataType: 'json',
		success: function(actions) {
			list.css('paddingBottom', '0px');
			list.children('.activity-spinner').hide();
			var len = actions.length;
			if(len > 0) {
				var html = '';
				for(i=0; i<len; ++i) {
					html += tmpl('action_log_item', actions[i]);
				}
				list.append(html).show();
				if(len == 50) {
					list.css('paddingBottom', '30px');
					list.children('.activity-see-more').css('display','block');
				} else {
					list.css('paddingBottom', '0px');
					list.children('.activity-spinner').hide();
				}
			} else {
				list.css('paddingBottom', '0px');
				list.children('.activity-see-more').hide();
				list.children('.emptyData').show();
			}
		}
	});
}

// wallpost activity
$(".w-action-activity").live("click", function(){
		var list = $(this).closest(".shout-footer").next(".list");
	if (list.is(":visible")) {
		list.hide();
	} else {
		if (!list.children('.list-element').length) {
			var parentObject = $(this).closest(".w-action-list");
			list.children('.emptyData').hide();
			getWallPostActivity(list, parentObject.attr("data-id"), parentObject.attr("data-wall"), 1);
		} else {
			list.show();
		}
	}
});

// wall activity see more
$('.w-activity-see-more').live('click', function(event){
	event.preventDefault();
	var button = $(this),
		spinner = $(this).next('.activity-spinner'),
		list = button.parent(),
		page = +button.attr('page'),
		parentObject = list.prev().children('.w-action-list');
	button.hide();
	spinner.show();
	getWallPostActivity(list, parentObject.attr("data-id"), parentObject.attr("data-owner"), page+1);
	button.attr('page', page+1)
})


var wall = {

	deleteObject: function(objType, objId, wallId, owner, refresh){
		$('#deleteWallObject-dialog').dialog({
			width: 300,
			resizable: false,
			modal: true,
			buttons: [
				{
					text: 'Aceptar',
					"class": 'ui-button-positive box-shadow-soft floatL',
					click: function() {
						ajax(
							'wall',
							'post-delete',
							{
								objType: objType,
								id: objId,
								wallId: wallId,
								owner: owner
							},
							{
							success: function (r) {
								if(r.status == 1){
									$('#deleteWallObject-dialog').dialog('close');
									mydialog.alert(
										'Mensaje borrado',
										'Hecho',
										function() {
											if(refresh){
												history.back();
											}else{
												$('#wPost'+objId).fadeOut('slow');
											}

										}
									);
								}
							}
							}
						);
					}
				},
				{
					text: 'Cancelar',
					"class": 'ui-button-cancel floatR',
					click: function() {
						$(this).dialog('close');
					}
				}
			]
		});
	},

	// shit made by ouch01
	reply: function(id, txtobj){
		txtobj = $(txtobj);
		var reply = $.trim(txtobj.val());
		if(!reply){ txtobj.focus(); return; }
		$.post(global_data.url + '/ajax/wall/add-reply', { 'id': id, body: reply }, function(a){
			if(a.charAt(0) != '1'){ mydialog.alert(a, 'Error'); return; }
			$('#comments-content').append(a.substring(1)).find('.comment-replies-container.hide:last').slideDown('fast');
			txtobj.val('');
			$('#comments-title h2').html((++replies) + ' comentario' + (replies == 1 ? '' : 's'));
			$('.comments-empty').slideUp('fast', function(){ $(this).remove(); });
		});
	},

	delReply: function(id){
		mydialog.confirm('¿Seguro que quieres borrar el comentario?', 'Confirmación', function(){
			$.post(global_data.url + '/ajax/wall/delete-reply', 'id=' + id, function(a){
				if(!a.status){ mydialog.alert(a.data, 'Error'); return; }
				$('#div_cmnt_' + id).parent().slideUp('fast');
			}, 'json');
		});
	}
}

/* Mi Init */
//Add input attach
$('.my-shout-attach-options a').live('click', function(){
	var type = $(this).data('type');

	if(type == 'image' && $('.my-shout-attach-image').length){
		return false;
	}

	mi.attach.input($(this).closest('.shout-box'), type);
});

//Remove attach
$('.my-shout-attach .remove-attach').live('click', function(){
	mi.attach.remove($(this).closest('.shout-box'));
});

//Cancel upload attach
$('.my-shout-attach .cancel-attach').live('click', function(){
	mi.attach.cancel($(this).closest('.shout-box'));
});

//Privacy options list
$('.privacy-shout .privacy').live('click', function(event){
	var el_list = $(this).parent().next();

	if($(el_list).is(':visible')){
		$('body').click();
		return;
	}

	$(el_list).show().position({
		my: 'right top',
		at: 'left top',
		of: this,
		offset: '0',
		collision: 'none'
	});
});
$('.privacy-shout + ul li a').live('click', function(){
	$(this).closest('ul').find('li').removeClass('selected');
	$(this).closest('li').addClass('selected');
	$(this).closest('ul').prev().data('privacy', $(this).data('value'));
});
$('body').click(function(event){
	if(!$(event.target).is('.privacy-shout .privacy'))
		$('.privacy-shout').next().hide();
});

//Show list input image
$('.my-shout-attach-options .image a[data-type="image"]').live('click', function(event){
	var el = $(this).closest('.shout-box');
	var el_list = $(el).find('.my-shout-attach-image');

	if(!el_list.length){
		return;
	}else if($(el_list).is(':visible')){
		$('body').click();
		return;
	}

	$(el).find('.my-shout-attach-options a[data-type="image"]').addClass('hover');

	$(el_list).show().position({
		my: 'center top',
		at: 'center bottom',
		of: this,
		offset: '0 8',
		collision: 'none'
	});

	$(el_list).find('.tail.up').position({
		my: 'center bottom',
		at: 'center top',
		of: el_list,
		offset: '0 1',
		collision: 'none'
	});

	var width = $(el_list).find('a[data-method="upload"]').parent().innerWidth();
	var height = $(el_list).find('a[data-method="upload"]').parent().innerHeight();

	$(el).find('object').attr({
		'width': width,
		'height': height
	}).position({
		my: 'center center',
		at: 'center center',
		of: $(el_list).find('a[data-method="upload"]'),
		offset: '0',
		collision: 'none'
	});
});
//Hide list input image
$('body').click(function(event){
	if(!$(event.target).is('.my-shout-attach-options .image a[data-type="image"]')){
		$('.shout-box object').css('top', '-1000px');
		$('.my-shout-attach-image.select-list').hide();
		$('.my-shout-attach-options a[data-type="image"]').removeClass('hover');
	}
});

//Hover object uploader flash
$('.shout-box object').live({
	mouseenter: function(){
		var el = $(this).closest('.shout-box');
		$(el).find('a[data-method="upload"]').parent().addClass('hover');
	},
	mouseleave: function(){
		var el = $(this).closest('.shout-box');
		$(el).find('a[data-method="upload"]').parent().removeClass('hover');
	}
});

//Show input url
$('.my-shout-attach-image a').live('click', function(){
	mi.attach.input($(this).closest('.shout-box'), 'image');
	if($(this).data('method') == 'upload') {
	    uploadImgDialog(1, (url) => {
    	    $('.add-url form input[type="text"]').val(url);
    	    $('.add-url form').closest('form').submit();
	    });
		return false;
	}
});

//Submit shout
$('.my-shout-add').live('click', function(event){
	event.preventDefault();
	mi.submit($(this).closest('.shout-box'));
});
/* FIN - Mi Init */



//Select list
$('.s-action-list i.select-list').live('click', function(event){
	var el_list = $(this).next();

	if($(el_list).is(':visible')){
		$('body').click();
		return;
	}

	$(el_list).css('position', 'relative').show().position({
		my: 'right top',
		at: 'left top',
		of: this,
		offset: '3 5',
		collision: 'none'
	}).css('position', 'absolute');
});
$('body').click(function(event){
	if(!$(event.target).is('.s-action-list i.select-list'))
		$('.s-action-list i.select-list + .select-list').hide();
});

$(window).keyup(function(e){
	if ($.inArray(e.target.tagName.toLowerCase(), [ 'input', 'textarea', 'select' ]) == -1) {
		if (!e.ctrlKey && !e.altKey) {
			switch (e.which) {
				case 80: // p
					$.elemScroll('div.activity-element', 'p');
					break;
				case 78: // n
					$.elemScroll('div.activity-element', 'n');
					break;
				case 67: // c
					$('#my-shout-body-mi').focus();
					break;
				case 83: // s
					$('form[name=search-mi] input').focus();
					break;
			}
		}
	}
});

if( lS.isSupported ) {

	var nav = {

		suggesting: false,
		current: -1,
		hover: false,

		go: function (y) {

			nav.items = $('ul.mentionsuggest li');

			if( y === 'up' && nav.current != -1 ) {
				if( nav.current === 0 ) {
					$('ul.mentionsuggest').hide();
					nav.suggesting = false;
				}
				nav.current--;
			} else if( y === 'down' ) {
				if( nav.current === nav.items.length ) {
					nav.current = 0 ;
				} else {
					nav.current++;
				}
			} else {
				nav.current = nav.items.length -1;
			}
			nav.items.removeClass('active').eq(nav.current).addClass('active');
		}

	}

	$('ul.mentionsuggest li').hover(
		function () {
			nav.hover = true;
			$('.mentionsuggest li').removeClass('active');
			$(this).addClass('active');
		},
		function () {
			nav.hover = false;
			$('.mentionsuggest li').removeClass('active');
		}
	);
	lS.get( parseInt(global_data.user) , 'user' , 'following' , 1 , function (followingList) {
		var nickList = [];
		for (i = 0, c = followingList.length; i < c; ++i) {
			nickList.push(followingList[i].substr(0, followingList[i].indexOf('|')));
		}
		$('#my-shout-body-mi').mention({
			key: '@',
			minlength: 1,
			list: followingList,
			nicks: nickList,
			callback: function (list) {
				var mentionParent = $(this).parent().next(),
					mentionSuggest = mentionParent.find('.mentionsuggest');
				mentionSuggest.html('');
				if (list.length) {
					var obj = this,
						user;
					for (var i = 0, c = list.length; i < c; ++i) {
						user = list[i].split('|');
						$('<li><a></a><img src="' + unescape(user[1]) + '"/><span class="nick">' + user[0] + '</span><span class="name">' + user[2] + '</span></li>')
							.appendTo(mentionSuggest)
							.children('a')
							.attr('data-nick', user[0])
							.bind( 'click' , function () {
								$(obj).focus();
								var caret = $.getCaret(obj),
									val = $(obj).val(),
									nick = $(this).attr('data-nick'),
									pre = val.substr(0, caret),
									post = val.substr(caret),
									pre = pre.replace(
										/(^|\s)@([-_a-z0-9]*)$/i,
										function (match, $1, $2) {
											return $1 + '@' + nick + ' ';
										}
									);
								$(obj).val(pre+post).trigger('keyup');
							});
					}
					$(mentionSuggest).show();
					nav.suggesting = true;
				} else {
					$(mentionSuggest).hide();
					nav.suggesting = false;
					nav.current = -1;
				}
			}
		})
	});
}
$(document).ready(function(){
	if(isLogged)
		// highlight shouts that mention me
		$('p a[data-uid="' + global_data.uid + '"]').parents('.activity-element').addClass('mention');
});