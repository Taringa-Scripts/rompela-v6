/* Funciones de recuperacion Password */
var password_cambiar = {
	helper: {
		password: getlang('Ingresa tu clave actual'),
		new_password: getlang('Ingresa tu nueva clave'),
		re_new_password: getlang('Vuelve a ingresar tu nueva clave')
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
				location.href = getlang('/cuenta');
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

		if($(el).find('input[name="password"]').val() == $(el).find('input[name="new_password"]').val()){
			this.error(el, getlang('La contraseña actual es igual a la nueva'));
			return;
		}

		if($(el).find('input[name="new_password"]').val() != $(el).find('input[name="re_new_password"]').val()){
			this.error(el, getlang('Ambas contraseñas deben ser iguales'));
			return;
		}

		var self = this;

		//Envio datos del formulario
		$('.reg-ct,.reg-sb').css('opacity', 0.25);
		$.ajax({
			type: 'POST',
			url: global_data.url + '/ajax/change-password.php',
			dataType: 'json',
			data: $(el).find('input'),
			cache: false,
			success: function(data){
				var status = data['status'],
						data = data['data'];

				switch(status){
					case 0: //Error
						self.error(el, data);
						break;
					case 1: //Ok
						/*if(typeof Realtime !== 'undefined'){
							Realtime.replaceChannel(data['prevChannel'], data['newChannel']);
						}*/
						$(el).html(tmpl('template_password_cambiar_result', {'message': data }));
						$('#p').hide();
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

$('form[name="password_cambiar"] input').live('focus', function(){
	password_cambiar.help($(this).closest('form'), this.name);
}).live('blur', function(){
	password_cambiar.help($(this).closest('form'));
});
/* FIN - Funciones de recuperacion Password */