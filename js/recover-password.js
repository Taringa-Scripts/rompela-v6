var recuperar = {
	helper: {
		nick: getlang('Ingresa tu nombre de usuario o el e-mail de tu cuenta'),
		email: getlang('Ingresa el e-mail de tu cuenta'),
		'g-recaptcha-response': getlang('Este es un filtro de seguridad para comprobar que no eres un robot')
	},
	help: function(el, name){
		if(typeof name === 'undefined')
			name = false;

		//Oculto cualquier otro que pueda ser visible
		$(el).find('.helper').hide();

		if(name){
			var input = $(el).find('input[name="' + name + '"]');
			$(input).removeClass('ui-state-incorrect ui-state-correct');
			$(input).next('.helper').addClass('gris').show().find('p').html(this.helper[name]);
		}
	},

	error: function(el, message){
	/* Muestra mensaje de error
		el[object] = Formulario
		message[string] = Mensaje de error a mostrar
		return[void]
	*/
		$(el).children('.error').html(message).show();
	},

	submit: function(el){
	/* Envia el formulario de recuperacion
		el[object] = Formulario
		return[void]
	*/
		//Compruebo que todos los input esten completos
		var ok = true;
		$(el).find('input, textarea').each(function(i, input){
			if(typeof $(input).attr('required') !== 'undefined' && !$.trim($(input).attr('name'))){
				$(input).attr('name').focus();
				ok = false;
				return;
			}
		});
		if(!ok)
			return;

		var self = this;

		//Envio datos del formulario
		$('.reg-ct,.reg-sb').css('opacity', 0.25);
		$.ajax({
			type: 'POST',
			url: global_data.url + '/ajax/recoverpassword.php',
			dataType: 'json',
			data: $(el).find('input, textarea'),
			cache: false,
			success: function(data){
				switch(data['status']){
					case 0: //Error
						self.error(el, data['data']);
						grecaptcha.reset();
						break;
					case 1: //Ok
						$(el).html(tmpl('template_recuperar_result', {'message': data['data']}));
						$('#p').hide();
						break;
					case 2: //Codigo de imagen incorrecto
						self.error(el, data['data']);
						grecaptcha.reset();
						break;
				}
			},
			error: function(r){
				//No tiene conexion
				if(r.status == 404){
					self.error(el, 'Es posible que tu conexion a internet se haya perdido');
				}else{
					self.error(el, 'Hubo un error al procesar lo solicitado');
					grecaptcha.reset();
				}
			},
			complete: function(){
				$('.reg-ct,.reg-sb').css('opacity', 1);
			}
		});

	}
};

$('form[name="recuperar"] input').live('focus', function(){
	recuperar.help($(this).closest('form'), this.name);
}).live('blur', function(){
	recuperar.help($(this).closest('form'));
});

var recuperar_password = {
	helper: {
		password: getlang('Ingresa tu nueva clave'),
		re_password: getlang('Vuelve a ingresar tu nueva clave')
	},
	help: function(el, name){
		if(typeof name === 'undefined')
			name = false;

		//Oculto cualquier otro que pueda ser visible
		$(el).find('.helper').hide();

		if(name){
			var input = $(el).find('input[name="' + name + '"]');
			$(input).removeClass('ui-state-incorrect ui-state-correct');
			$(input).next('.helper').addClass('gris').show().find('p').html(this.helper[name]);
		}
	},

	error: function(el, message){
	/* Muestra mensaje de error
		el[object] = Formulario
		message[string] = Mensaje de error a mostrar
		return[void]
	*/
		$(el).children('.error').html(message).show();
	},

	timer: function(el){
	/* Timer de cuenta regresiva para redireccionar a la home
		el[object] = Formulario
		return[void]
	*/
		var self = this;
		var span = $(el).find('span');

		setTimeout(function(){
			var val = parseInt($(span).html());
			val--;

			$(span).html(val);

			if(val == 0){
				location.href = global_data.url;
			}else{
				self.timer(el);
			}
		}, 1000);
	},

	submit: function(el){
	/* Envia el formulario de recuperacion de password
		el[object] = Formulario
		return[void]
	*/
		//Compruebo que todos los input esten completos
		var ok = true;
		$(el).find('input').each(function(i, input){
			if(typeof $(input).attr('required') !== 'undefined' && !$.trim($(input).attr('name'))){
				$(input).attr('name').focus();
				ok = false;
				return;
			}
		});
		if(!ok)
			return;

		if($(el).find('input[name="password"]').val() != $(el).find('input[name="re_password"]').val()){
			this.error(el, 'Ambas contraseñas deben ser iguales');
			return;
		}

		var self = this;

		//Envio datos del formulario
		$('.reg-ct,.reg-sb').css('opacity', 0.25);
		$.ajax({
			type: 'POST',
			url: global_data.url + '/ajax/recoverpassword.php',
			dataType: 'json',
			data: $(el).find('input'),
			cache: false,
			success: function(data){
				switch(parseInt(data['status'])){
					case 0: //Error
						self.error(el, data);
						break;
					case 1: //Ok
						/*if(typeof Realtime !== 'undefined'){
							Realtime.replaceChannel(data['prevChannel'], data['newChannel']);
						}*/
						$(el).html(tmpl('template_recuperar_result', {'message': data['data']}));
						self.timer(el);
						break;
				}
			},
			error: function(r){
				//No tiene conexion
				if(r.status == 404){
					self.error(el, 'Es posible que tu conexion a internet se haya perdido');
				}else{
					self.error(el, 'Hubo un error al procesar lo solicitado');
				}
			},
			complete: function(){
				$('.reg-ct,.reg-sb').css('opacity', 1);
			}
		});
	}
};

$('form[name="recuperar_password"] input').live('focus', function(){
	recuperar_password.help($(this).closest('form'), this.name);
}).live('blur', function(){
	recuperar_password.help($(this).closest('form'));
});