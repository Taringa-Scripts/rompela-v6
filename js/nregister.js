/* Funciones de registro */
function strToUpperFirst(value){
/* Modifica string, de cada palabra primer letra mayuscula y el resto minusculas
	value[string] = Texto a modificar
	return[string] = Texto modificado
*/
	value = value.toLowerCase();

	var strLen = value.length;
	if(strLen == 0)
		return '';

	for(var i=0; i<strLen; ++i){
		if(i == 0)
			value = value.substring(0,1).toUpperCase() + value.substring(1, strLen);
		else if(value.substring(i, i+1) == ' ' && i < (strLen - 1))
			value = value.substring(0, i+1) + value.substring(i+1, i+2).toUpperCase() + value.substring(i + 2, strLen);
	}

	return value;
}

var registro = {

	helper: {
		firstname: ('Solo letras y espacios'),
		lastname: ('Solo letras y espacios'),
		username: ('Entre 4 y 16 caracteres, sin espacios'),
		password: ('Escribe algo que no sea f&aacute;cil de descifrar'),
		email: ('Te enviaremos una confirmaci&oacute;n'),
		date: ('Ingresa tu fecha de nacimiento'),
		'g-recaptcha-response': ('Este es un filtro de seguridad para comprobar que no eres un robot')
	},
	errors: {
		'name_letters_spaces_only': ('Solo letras y espacios'),
		'username_incorrect_format': ('Solo caracteres alfanuméricos y guiones'),
		'username_not_numbers_only': ('Este campo debe contener al menos una letra'),
		'email_banned_host': ('Proveedor de email no permitido'),
		'email_incorrect_format': ('El formato es incorrecto'),
		'pass_equals_nick': ('Tu contraseña no puede ser igual a tu nombre de usuario'),
		'pass_not_secure': ('Este password no es seguro'),
		'between_6_20': ('Este campo debe tener entre 6 y 20 caracteres'),
		'between_4_16': ('Este campo debe tener entre 4 y 16 caracteres'),
		'between_2_30': ('Este campo debe tener entre 2 y 30 caracteres')
	},
	months: [ ('Enero'), ('Febrero'), ('Marzo'), ('Abril'), ('Mayo'), ('Junio'), ('Julio'), ('Agosto'), ('Septiembre'), ('Octubre'), ('Noviembre'), ('Diciembre') ],
	banned_passwords: ["111111","11111111","112233","121212","123123","123456","1234567","12345678","131313","232323","654321","666666","696969","777777","7777777","8675309","987654","aaaaaa","abc123","abc123","abcdef","abgrtyu","access","access14","action","albert","alexis","amanda","amateur","andrea","andrew","angela","angels","animal","anthony","apollo","apples","arsenal","arthur","asdfgh","asdfgh","ashley","asshole","august","austin","badboy","bailey","banana","barney","baseball","batman","beaver","beavis","bigcock","bigdaddy","bigdick","bigdog","bigtits","birdie","bitches","biteme","blazer","blonde","blondes","blowjob","blowme","bond007","bonnie","booboo","booger","boomer","boston","brandon","brandy","braves","brazil","bronco","broncos","bulldog","buster","butter","butthead","calvin","camaro","cameron","canada","captain","carlos","carter","casper","charles","charlie","cheese","chelsea","chester","chicago","chicken","cocacola","coffee","college","compaq","computer","cookie","cooper","corvette","cowboy","cowboys","crystal","cumming","cumshot","dakota","dallas","daniel","danielle","debbie","dennis","diablo","diamond","doctor","doggie","dolphin","dolphins","donald","dragon","dreams","driver","eagle1","eagles","edward","einstein","erotic","extreme","falcon","fender","ferrari","firebird","fishing","florida","flower","flyers","football","forever","freddy","freedom","fucked","fucker","fucking","fuckme","fuckyou","gandalf","gateway","gators","gemini","george","giants","ginger","golden","golfer","gordon","gregory","guitar","gunner","hammer","hannah","hardcore","harley","heather","helpme","hentai","hockey","hooters","horney","hotdog","hunter","hunting","iceman","iloveyou","internet","iwantu","jackie","jackson","jaguar","jasmine","jasper","jennifer","jeremy","jessica","johnny","johnson","jordan","joseph","joshua","junior","justin","killer","knight","ladies","lakers","lauren","leather","legend","letmein","letmein","little","london","lovers","maddog","madison","maggie","magnum","marine","marlboro","martin","marvin","master","matrix","matthew","maverick","maxwell","melissa","member","mercedes","merlin","michael","michelle","mickey","midnight","miller","mistress","monica","monkey","monkey","monster","morgan","mother","mountain","muffin","murphy","mustang","naked","nascar","nathan","naughty","ncc1701","newyork","nicholas","nicole","nipple","nipples","oliver","orange","packers","panther","panties","parker","password","password","password1","password12","password123","patrick","peaches","peanut","pepper","phantom","phoenix","player","please","pookie","porsche","prince","princess","private","purple","pussies","qazwsx","qwerty","qwertyui","rabbit","rachel","racing","raiders","rainbow","ranger","rangers","rebecca","redskins","redsox","redwings","richard","robert","rocket","rosebud","runner","rush2112","russia","samantha","sammy","samson","sandra","saturn","scooby","scooter","scorpio","scorpion","secret","sexsex","shadow","shannon","shaved","sierra","silver","skippy","slayer","smokey","snoopy","soccer","sophie","spanky","sparky","spider","squirt","srinivas","startrek","starwars","steelers","steven","sticky","stupid","success","suckit","summer","sunshine","superman","surfer","swimming","sydney","taylor","tennis","teresa","tester","testing","theman","thomas","thunder","thx1138","tiffany","tigers","tigger","tomcat","topgun","toyota","travis","trouble","trustno1","tucker","turtle","twitter","united","vagina","victor","victoria","viking","voodoo","voyager","walter","warrior","welcome","whatever","william","willie","wilson","winner","winston","winter","wizard","xavier","xxxxxx","xxxxxxxx","yamaha","yankee","yankees","yellow","zxcvbn","zxcvbnm","zzzzzz"],
	banned_email_hosts: ["0clickemail.com","10minutemail.com","bofthew.com","jnxjn.com","pjjkp.com","prtnx.com","tyldd.com","uggsrock.com","akapost.com","anon-mail.de","anonbox.net","anonymbox.com","antispam.de","antispam24.de","b2cmail.de","dodgit.com","dodgit.com","dontsendmespam.de","dotman.de","e4ward.com","eintagsmail.de","emailgo.de","emailias.com","getonemail.com","guerrillamailblock.com","hushmail.com","instant-mail.de","sinnlos-mail.de","wegwerf-email-adressen.de","wegwerf-emails.de","jetable.org","kasmail.com","mail4trash.com","maileimer.de","mailexpire.com","mailinator.com","bobmail.info","mailin8r.com","mailinator.com","mailinator.net","mailinator2.com","safetymail.info","slopsbox.com","sogetthis.com","spamherelots.com","thisisnotmyrealemail.com","tradermail.info","zippymail.info","mailshell.com","mailtrash.net","makemetheking.com","mbx.cc","mytrashmail.com","mytrashmail.com","thankyou2010.com","trash2009.com","trashymail.com","nervmich.net","nervtmich.net","wegwerfadresse.de","ohaaa.de","privy-mail.de","quickinbox.com","safetypost.de","schmeissweg.tk","schrott-email.de","secretemail.de","senseless-entertainment.com","shieldemail.com","sneakemail.com","sofort-mail.de","spam.la","spamavert.com","spambog.com","3d-painting.com","bio-muesli.info","bio-muesli.net","cust.in","discardmail.com","discardmail.de","great-host.in","imails.info","kulturbetrieb.info","nomail2me.com","nospamthanks.info","recode.me","sandelf.de","spambog.com","spambog.de","spambog.ru","teewars.org","thanksnospam.info","spambox.us","spamcero.com","spamex.com","spamfree24.org","spamfree24.com","spamfree24.de","spamfree24.info","spamfree24.org","spamgourmet.com","spaml.de","spammotel.com","spamobox.com","spamspot.com","spamtrail.com","spoofmail.de","giantmail.de","nevermail.de","spoofmail.de","tempail.com","tempemail.net","tempinbox.com","dingbone.com","fudgerub.com","lookugly.com","smellfear.com","tempinbox.com","tempomail.fr","temporarily.de","temporaryinbox.com","thismail.net","topranklist.de","trash-mail.com","trash-mail.de","trashdevil.com","trashdevil.de","trashmail.net","twinmail.de","wasteland.rfc822.org","wegwerf-email.net","wegwerfemail.com","wegwerfemail.de","wh4f.org","whyspam.me","yopmail.com","youmailr.com","zehnminuten.de"],
	fail_email: { 'hotmai.com' : 'hotmail.com' , 'homail.com' : 'hotmail.com' , 'hotmal.com' : 'hotmail.com' , 'hotmail.co' : 'hotmail.com' , 'hotmail.com.mx' : 'hotmail.com' , 'hotmial.com' : 'hotmail.com' , 'hotamil.com' : 'hotmail.com' , 'hotmaill.com' : 'hotmail.com' , 'hormail.com' : 'hotmail.com' , 'otmail.com' : 'hotmail.com' , 'gmaill.com' : 'gmail.com' , 'htomail.com' : 'hotmail.com' , 'hotail.com' : 'hotmail.com' , 'hotamail.com' : 'hotmail.com' , 'gotmail.com' : 'gmail.com' , 'hoymail.com' : 'hotmail.com' , 'homtail.com' : 'hotmail.com' , 'hotmeil.com' : 'hotmail.com' , 'hotmaiil.com' : 'hotmail.com' , 'hotmaol.com' : 'hotmail.com' , 'hotnail.com' : 'hotmail.com' , 'hptmail.com' : 'hotmail.com' , 'hotmaail.com' : 'hotmail.com' , 'hotmailo.com' : 'hotmail.com' , 'hotmail.com.com' : 'hotmail.com' , 'hotrmail.com' : 'hotmail.com' , 'hotmmail.com' : 'hotmail.com' , 'gmail.co' : 'gmail.com' , 'hotmail.com.uy' : 'hotmail.com' , 'hotmail.com.pe' : 'hotmail.com' , 'hootmail.com' : 'hotmail.com' , 'hotmaul.com' : 'hotmail.com' , 'lhotmail.com' : 'hotmail.com' , 'gemail.com' : 'gmail.com' , 'hoitmail.com' : 'hotmail.com' , 'hhotmail.com' : 'hotmail.com' , 'live.co' : 'live.com' , 'hottmail.com' : 'hotmail.com' , 'hotmai.com.ar' : 'hotmail.com' , 'gmail.cm' : 'gmail.com' , 'jotmail.com' : 'hotmail.com' , 'gimail.com' : 'gmail.com' , 'gmail.cl' : 'gmail.com' , 'hotmail.com.co' : 'hotmail.com' , 'yaho.es' : 'yahoo.com' , 'hotma.com' : 'hotmail.com' , 'hotamil.es' : 'hotmail.com' , 'gmail.com.com' : 'gmail.com' , 'htmail.es' : 'hotmail.com' , 'hortmail.com' : 'hotmail.com' , 'ohtmail.com' : 'hotmail.com' , 'homail.es' : 'hotmail.com' , 'yaho.com.ar' : 'yahoo.com' , 'hotmiail.com' : 'hotmail.com' , 'hotmasil.com' : 'hotmail.com' , 'holmail.com' : 'hotmail.com' , 'liveid.com' : 'live.com' , 'homtmail.com' : 'hotmail.com' , 'ghotmail.com' : 'gmail.com' , 'hotmauil.com' : 'hotmail.com' , 'hiotmail.com' : 'hotmail.com' , 'messenger.com' : 'hotmail.com' , 'hotmail.mx' : 'hotmail.com' , 'hotmailk.com' : 'hotmail.com' , 'hmail.com' : 'hotmail.com' , 'yaoo.es' : 'yahoo.com' , 'hotmeil.com.ar' : 'hotmail.com' , 'otmail.es' : 'hotmail.com' , 'msn.es' : 'hotmail.com' , 'hotmnail.com' : 'hotmail.com' , 'hotmaiul.com' : 'hotmail.com' , 'homail.com.ar' : 'hotmail.com' , 'yhaoo.com.ar' : 'yahoo.com' , 'yahoo.com.com' : 'yahoo.com' , 'yahho.es' : 'yahoo.com' , 'hotlive.com' : 'live.com' , 'gmeil.com' : 'gmail.com' , 'gmail.com.uy' : 'gmail.com' , 'msnl.com' : 'hotmail.com' , 'hotmaill.es' : 'hotmail.com' , 'hgotmail.com' : 'hotmail.com' , 'gmaiil.com' : 'gmail.com' , 'yohoo.es' : 'yahoo.com' , 'yaho.com.mx' : 'yahoo.com' , 'yagoo.com' : 'yahoo.com' , 'tahoo.com.ar' : 'hotmail.com' , 'live.con.mx' : 'live.com' , 'hotymail.com' : 'hotmail.com' , 'hotmal.com.ar' : 'hotmail.com' , 'hotmail.coml.com' : 'hotmail.com' , 'hotmaii.com' : 'hotmail.com' , 'holtmail.com' : 'hotmail.com' , '2hotmail.com' : 'hotmail.com' , 'ohotmail.com' : 'hotmail.com' , 'mshnet.com.ar' : 'hotmail.com' , 'livehotmail.com' : 'live.com' , 'jhotmail.com' : 'hotmail.com' , 'hpotmail.com' : 'hotmail.com' , 'hotmqil.com' : 'hotmail.com' , 'hotmqail.com' : 'hotmail.com' , 'hotmi.com' : 'hotmail.com' , 'hotmei.com' : 'hotmail.com' , 'hotmamail.com' : 'hotmail.com' , 'hotmait.com' : 'hotmail.com' , 'hotmailc.com' : 'hotmail.com' , 'g-mail.com' : 'gmail.com' , 'ahoo.com.ar' : 'yahoo.com' , 'yhoo.es' : 'yahoo.com' , 'yhaoo.es' : 'yahoo.com' , 'yahho.com.mx' : 'yahoo.com' , 'lve.com.mx' : 'live.com' , 'live.cm' : 'live.com' , 'hotmial.com.ar' : 'hotmail.com' , 'hotmeil.es' : 'hotmail.com' , 'hotmaoil.com' : 'hotmail.com' , 'hotmanil.com' : 'hotmail.com' , 'hotmaili.com' : 'hotmail.com' , 'hotmaial.com' : 'hotmail.com' , 'hotimail.com' : 'hotmail.com' , 'hootmail.com.ar' : 'hotmail.com' , 'ho9tmail.com' : 'hotmail.com' , 'ahotmail.com' : 'hotmail.com' , '1hotmail.com' : 'hotmail.com' , 'yahuu.com.ar' : 'yahoo.com' , 'yahooo.es' : 'yahoo.com' , 'YAHOO.COM.com' : 'yahoo.com' , 'yahoo.cm' : 'yahoo.com' , 'yahho.com.ar' : 'yahoo.com' , 'totmail.com' : 'hotmail.com' , 'tomail.com' : 'hotmail.com' , 'thotmail.com' : 'hotmail.com' , 'msn.com.com' : 'hotmail.com' , 'msn.cl' : 'hotmail.com' , 'live.com.uy' : 'live.com' , 'live.com.es' : 'live.com' , 'liv.com.ar' : 'live.com' , 'lie.com' : 'live.com' , 'kotmail.com' : 'hotmail.com' , 'kive.com' : 'live.com' , 'ihotmail.com' : 'hotmail.com' , 'hutmail.com' : 'hotmail.com' , 'htmail.com.ar' : 'hotmail.com' , 'hoytmail.com' : 'hotmail.com' , 'hotrmail.es' : 'hotmail.com' , 'hotmzil.com' : 'hotmail.com' , 'hotmtail.com' : 'hotmail.com' , 'hotmsail.com' : 'hotmail.com' , 'hotmmail.es' : 'hotmail.com' , 'hotmatmail.com' : 'hotmail.com' , 'hotmalil.com' : 'hotmail.com' , 'hotmail.com.net' : 'hotmail.com' , 'hotmail.com.gt' : 'hotmail.com' , 'hotmaiil.es' : 'hotmail.com' , 'hotgmail.com' : 'hotmail.com' , 'hotail.co' : 'hotmail.com' , 'hot5mail.com' : 'hotmail.com' , 'homai.com' : 'hotmail.com' , 'himail.com' : 'hotmail.com' , 'hhotmail.es' : 'hotmail.com' , 'hayoo.com' : 'yahoo.com' , 'haotmail.com' : 'hotmail.com' , 'gotmail.es' : 'hotmail.com' , 'gmaol.com' : 'gmail.com' , 'gmail.org' : 'gmail.com' , 'gmail.coml.com' : 'gmail.com' , 'gmail.com.co' : 'gmail.com' , 'ahoo.com.mx' : 'yahoo.com' , '12hotmail.com' : 'hotmail.com' , 'yhotmail.com' : 'hotmail.com' , 'yhoo.com.mx' : 'yahoo.com' , 'yhoo.com.ar' : 'yahoo.com' , 'ygmail.com' : 'gmail.com' , 'yahool.es' : 'yahoo.com' , 'yahoo.com.mxil.com' : 'yahoo.com' , 'yahoo.com.co' : 'yahoo.com' , 'msn.com.mx' : 'hotmail.com' , 'llive.com' : 'live.com' , 'live.net' : 'live.com' , 'live.com.net' : 'live.com' , 'jotmeil.com' : 'hotmail.com' , 'jotmail.com.ar' : 'hotmail.com' , 'jahoo.es' : 'yahoo.com' , 'htomail.com.ar' : 'hotmail.com' , 'hptmail.es' : 'hotmail.com' , 'hptmail.com.ar' : 'hotmail.com' , 'hotmkail.com' : 'hotmail.com' , 'hotmayl.com' : 'hotmail.com' , 'hotmali.es' : 'hotmail.com' , 'hotmain.com' : 'hotmail.com' , 'hotmaim.com' : 'hotmail.com' , 'hotmailo.es' : 'hotmail.com' , 'hotmailm.com' : 'hotmail.com' , 'hotmailil.com' : 'hotmail.com' , 'hotmaile.com' : 'hotmail.com' , 'hotmail.com.ve' : 'hotmail.com' , 'hotmaiel.com' : 'hotmail.com' , 'hotmai9l.com' : 'hotmail.com' , 'hotmaeil.com' : 'hotmail.com' , 'hotial.com' : 'hotmail.com' , 'hotemil.com' : 'hotmail.com' , 'hotamial.com' : 'hotmail.com' , 'hormail.com.ar' : 'hotmail.com' , 'hootmail.es' : 'hotmail.com' , 'homtil.com' : 'hotmail.com' , 'homal.com' : 'hotmail.com' , 'homail.co' : 'hotmail.com' , 'homail.cl' : 'hotmail.com' , 'hoitmail.com.ar' : 'hotmail.com' , 'hoail.com' : 'hotmail.com' , 'hemeil.com' : 'hotmail.com' , 'hayoo.es' : 'hotmail.com' , 'hatmail.es' : 'hotmail.com' , 'hamail.com' : 'hotmail.com' , 'h0tmail.com' : 'hotmail.com' , 'gmmail.com' : 'gmail.com' , 'gmasil.com' : 'gmail.com' , 'gmailo.com' : 'gmail.com' , 'botmail.com' : 'hotmail.com' , 'ayhoo.com.ar' : 'yahoo.com' , '9hotmail.com' : 'hotmail.com' , '2011hotmail.com' : 'hotmail.com' , 'zgmail.com' : 'gmail.com' , 'yyahoo.es' : 'yahoo.com' , 'yohoo.com.mx' : 'yahoo.com' , 'ymaill.com' : 'gmail.com' , 'ymail.es' : 'gmail.com' , 'yhaoo.com.es' : 'yahoo.com' , 'y.com.mx' : 'yahoo.com' , 'yayoo.com.mx' : 'yahoo.com' , 'yajoo.es' : 'yahoo.com' , 'yajoo.com.ar' : 'yahoo.com' , 'yahpp.com.mx' : 'yahoo.com' , 'yahopo.com.ar' : 'yahoo.com' , 'yahoooo.com' : 'yahoo.com' , 'yahooo.com.mx' : 'yahoo.com' , 'yahoo.ocm.mx' : 'yahoo.com' , 'yahoo.dom.mx' : 'yahoo.com' , 'yahoo.con.mx' : 'yahoo.com' , 'yahoo.comx.mx' : 'yahoo.com' , 'yahoo.com.cm' : 'yahoo.com' , 'yahoo.ar.com' : 'yahoo.com' , 'yahho.fr' : 'yahoo.com' , 'yahaoo.es' : 'yahoo.com' , 'yagoo.com.ar' : 'yahoo.com' , 'yaghoo.es' : 'yahoo.com' , 'yaaho.es' : 'yahoo.com' , 'yaaho.com.ar' : 'yahoo.com' , 'yaa.com' : 'yahoo.com' , 'windwslive.com' : 'hotmail.com' , 'vahoo.com' : 'yahoo.com' , 'uyahoo.es' : 'yahoo.com' },

	times: new Array(),

	valid_fields: new Array(),
	select_active: false,

	setTimeForce: [],
	set_time: function(name, force){
		if(typeof force === 'undefined')
			force = false;

		if(typeof this.times[name] !== 'undefined' && this.times[name] !== false)
			clearTimeout(this.times[name]);

		if(force){
			this.verify_input(name);
		}else{
			var self = this;
			this.times[name] = setTimeout(function(){
				self.verify_input(name);
				self.times[name] = false;
			}, 1000);
		}
	},

	is_date: function(name) {
		return ( $.inArray( name, ['day', 'month', 'year'] ) == -1 ) ? false : true ;
	},
	
	loading: function(status) {
		if( status ) {
			$('.reg-ct , .reg-sb').css('opacity',0.25);
			$('.reg-spinner').show();
		} else {
			$('.reg-spinner').hide();
			$('.reg-ct , .reg-sb').css('opacity',1);
		}
	},

	help: function(name){
		var obj = $('form[name="register"] *[name="' + name + '"]');
		if(this.is_date(name)){
			$('form[name="register"] #date_msg').addClass('gris');
			$(obj).next().find('p').html(this.helper[name]);
		}else{
			$(obj).removeClass('ui-state-incorrect ui-state-correct');
			$(obj).next().addClass('gris').show().find('p').html( this.helper[name] );
		}
		this.verify_form(name);	
	},

	valid: function(name){
		var obj = $('form[name="register"] *[name="' + name + '"]');
		if(this.is_date(name)){
			$('form[name="register"] #date_msg').removeClass('gris').hide().find('p').html('');
			$('#date_msg').removeClass('gris').hide();
		}else{
			$(obj).removeClass('ui-state-incorrect').addClass('ui-state-correct');
			$(obj).parent().removeClass('wrong').addClass('success');
			$(obj).next().removeClass('gris').hide();
		}
		this.verify_form(name);
	},

	clear: function(name, focus){
		if(typeof focus === 'undefined')
			focus = false;

		var obj = $('form[name="register"] *[name="' + name + '"]');
		$(obj).removeClass('ui-state-correct ui-state-incorrect');
		$(obj).parent().removeClass('wrong success');re
		if(this.is_date(name)){
			$('#date_msg').removeClass('gris').hide();
			$(obj).removeClass('ui-state-correct');
		}else{
			$(obj).next().hide().removeClass('gris').hide();
		}


		if(focus || $(obj).is(':focus')){
			this.help(name);
		}

		this.verify_form(name);
	},

	error: function(name, msg){
		var obj = $('form[name="register"] *[name="' + name + '"]');
		if(name == 'date'){
			$('form[name="register"] #date_msg').show().removeClass('gris').find('p').html(msg);
			$(obj).removeClass('ui-state-correct');
		}else{
			$(obj).removeClass('ui-state-correct').addClass('ui-state-incorrect');
			$(obj).parent().removeClass('success').addClass('wrong');
			$(obj).next().removeClass('gris').show().find('p').html(msg);
		}
		this.verify_form(name);
	},

	svr_side_msg: function(name, msg) {
		this.error(name, msg);
		return;

		if(this.is_date(name)){
			$('#date').focus();
		}else{
			$(obj).focus();
		}

		this.verify_form(name);
	},

	verify_form: function(name){
		var total = $('#step1 input[type=text], #step1 input[type=password], #step1 select').length - 2 ; // -2 for date selects
		var corrects = $('.ui-state-correct').length;
		if(corrects == total){
			$('#next').addClass('ui-button-positive');
			$('#next').unbind('click').bind('click', function(){
				$('#step1').hide();
				$('#step2').fadeIn('fast');
			});
		}else{
			$('#next').removeClass('ui-button-positive');
			$('#next').unbind('click').bind('click', function(){
				$('.form-input-text[value=], .ui-state-incorrect').filter(':first').focus();
				$('form[name="register"] .error').fadeOut('fast', function(){ $(this).fadeIn('fast'); });
			});
		}
	},

	verify_input_cache: {
		'username': {},
		'email': {}
	},
	verify_input: function(name){
		var value = $('form[name="register"] *[name="' + name + '"]').val();

		if(name == 'firstname' || name == 'lastname')
			value = value.replace(/^\s+/g, '');
		else
			value = value.replace(/^\s+/g, '').replace(/\s+$/g, '');

		switch(name){
			case 'firstname':
			case 'lastname':
				var reg = /^[\sa-zá-úñ]{2,30}$/i;

				//Primer letra en mayuscula
				value = strToUpperFirst(value);

				if(value.length == 0){
					this.clear(name);
				}else if(reg.test(value) === false){
					this.error(name, this.errors['name_letters_spaces_only']);
				}else if(value.length < 2 || value.length > 30){
					this.error(name, this.errors['between_2_30']);
				}else{
					this.valid(name);
				}
				break;

			case 'username': 
				var reglet = /([a-zA-Z]+)/g;
				var reg = /^[-_a-zA-Z0-9]{4,16}$/g;

				if(value.length == 0){
					this.clear(name);
				}else if(value.length < 4 || value.length > 16){
					this.error(name, this.errors['between_4_16']);
				}else if(reglet.test(value) === false){
					this.error(name, this.errors['username_not_numbers_only']);
				}else if(reg.test(value) === false){
					this.error(name, this.errors['username_incorrect_format']);
				}else{
					this.is_available(name);
				}
				break;

			case 'password':
				var reg = /^[^"']{6,20}$/g;

				if(value.length == 0){
					this.clear(name);
				}else if(value == $('input[name=username]').val()) {
					this.error(name, this.errors['pass_equals_nick']);
				}else if(value.length < 6 || value.length > 20){
					this.error(name, this.errors['between_6_20']);
				}else if($.inArray(value , this.banned_passwords) != -1){
					this.error(name, this.errors['pass_not_secure']);
				}else{
					this.valid(name);
				}
				break;

			case 'email':
				if (value == '') {
					this.clear(name);
				} else if ($.inArray(value.substr(value.indexOf('@')+1) , this.banned_email_hosts) != -1) {
					this.error(name, this.errors['email_banned_host']);
				} else {
					var parts = value.split('@');
					if (this.fail_email[parts[1]]) {
						var suggestedAddress = parts[0] + '@' + this.fail_email[parts[1]];
						mydialog.confirm('No habr&aacute;s querido decir <strong>' + suggestedAddress + '</strong>?', 'Atento', function(){
							$('form[name="register"] *[name="' + name + '"]').val(suggestedAddress);
						});
					}
					this.is_available(name);
				}
				break;

			case 'g-recaptcha-response':
				this.clear(name);
				break;
		}
	},

	verify_select: function(name){
		switch(name){
			case 'day':
			case 'month':
			case 'year':
				if($('form[name="register"] select[name="' + name + '"] option:selected').val() != '')
					this.validate_date();
				break;
		}
	},

	suggestUsernameCount: 0,
	suggestUsernameAnterior: '',
	/* suggestUsername: function(){
		if(this.suggestUsernameCount == 5)
			return;

		if($('form[name="register"] input[name="firstname"].ui-state-correct, form[name="register"] input[name="lastname"].ui-state-correct').length == 2){
			var firstname = $('form[name="register"] input[name="firstname"].ui-state-correct').val();
			var lastname = $('form[name="register"] input[name="lastname"].ui-state-correct').val();

			//Ya paso por aca y no cambio nada
			if(firstname + '|' + lastname == this.suggestUsernameAnterior || firstname == '' || lastname == '')
				return;
			this.suggestUsernameAnterior = firstname + '|' + lastname;

			this.suggestUsernameCount++;
			$.ajax({
				type: 'POST',
				url: '/registro/registro-check-form.php',
				dataType: 'json',
				data: 'suggest=1&firstname=' + encodeURIComponent(firstname) + '&lastname=' + encodeURIComponent(lastname),
				cache: false,
				success: function(data){
					switch(data['status']){
						case 0: //Error
							
						break;
						case 1: //Listado de sugerencias
							data = data['data'];
							if(data.length == 0){
								$('form[name="register"] .suggestUsername').hide();
							}else{
								var list = '';
								var separador = '';
								for(var i=0, s=data.length; i<s; ++i){
									list += separador + '<a href="">' + data[i] + '</a>';
									separador = ', ';
								}
								$('form[name="register"] .suggestUsername').show().children('#suggestUsername').html(list).children('a').click(function(){
									$('form[name="register"] input[name="username"]').val( $(this).html() );
									$('form[name="register"] input[name="email"]').focus();
									registro.valid('username');
									return false;
								});
							}
								
						break;
					}
				},
				error: function(){
					
				}
			});
		}
	}, */

	is_available_cache: {},
	is_available: function(name){
		var obj = $('form[name="register"] *[name="' + name + '"]');
		var value = $(obj).val();

		if(typeof this.is_available_cache[name] == 'undefined')
			this.is_available_cache[name] = {};

		if(typeof this.is_available_cache[name][value] !== 'undefined'){
			var data = this.is_available_cache[name][value];

			switch(data['status']){
				case 0: //Estaba en uso
					registro.error(name, data['data']);
					break;
				case 1: //No esta en uso
					registro.valid(name);
					break;
			}
			return;
		}

		var self = this;
		$.ajax({
			type: 'GET',
			url: global_data.url + '/ajax/register-check.php',
			dataType: 'json',
			data: name + '=' + encodeURIComponent($(obj).val()),
			cache: false,
			success: function(data){
				self.is_available_cache[name][value] = data;

				switch(data['status']){
					case 0: //Estaba en uso
						registro.error(name, data['data']);
						break;
					case 1: //No esta en uso
						registro.valid(name);
						break;
				}
			},
			error: function(){
				registro.error(name, 'Error');
			}
		});
	},

	validate_date: function(){
		var dia = $('#dia option:selected').val(),
			mes = $('#mes option:selected').val(),
			anio = $('#anio option:selected').val();
		if( dia !== '' && mes !== '' && anio !== '' ){
			var date = dia + ' ' + mes + ' ' + anio ;
			$.ajax({
				type: 'GET',
				url: global_data.url + '/ajax/register-check.php',
				dataType: 'json',
				data: 'date=' + encodeURIComponent(date),
				cache: false,
				success: function(data){
					switch(data['status']){
						case 0: //Estaba en uso
							registro.error('year', data['data']);
							break;
						case 1: //No esta en uso
							$('form[name="register"] select[name="year"]').addClass('ui-state-correct');
							registro.valid('year');
							break;
					}
				},
				error: function(){
					registro.error('year', 'Error');
				}
			});
		}
	},

	enviar: function(){
		$('.reg-ct,.reg-sb').css('opacity', 0.25);
		var params = $('form[name=register] textarea[name="g-recaptcha-response"], form[name=register] input[name], form[name=register] select[name]');

		$.ajax({
			type: 'POST',
			url: global_data.url + '/ajax/register.php',
			dataType: 'json',
			data: $.param(params),
			cache: false,
			success: function(data){
				switch(data['status']){
					case 0: //Error
						if(typeof data['data'] === 'string'){
							mydialog.alert(data['data'], 'OOPS!', function(){
								$(this).dialog('close');
							});
							return;
						}
						if(data['data'][0] == 'g-recaptcha-response'){
							$('form[name=register] .noCaptcha').hide();
							$('form[name=register] .captcha').show();
							grecaptcha.reset();
						}else{
							$('form[name=register] .captcha').hide();
							$('form[name=register] .noCaptcha').show();
						}

						registro.svr_side_msg(data['data'][0], data['data'][1]);
						break;

					case 1: //Exito
						$('.reg-toggle').toggle();
						$('.reg-success').find('strong').html( $('input[name=email]').val() );
						$('.reg-sb').html('');
						break;

					case 2: //Facebook
						location.href = data['data'];
						break;

					case 3: //Muestro captcha
						$('form[name=register] .noCaptcha').hide();
						$('form[name=register] .captcha').show();
						
						// Recargo captcha
						grecaptcha.reset();

						break;
				}
			},
			error: function(){
				registro.error('enviar', 'Error');
			},
			complete: function(){
				$('.reg-ct,.reg-sb').css('opacity', 1);
			}
		});
	},

	facebook: function(el){
	/* Facebook connect, pide login a facebook para completar campos de registro
		el[object] = Formulario
		return[void]
	*/
		var self = this;

		FB.login(function(r){
			if(r.status == 'connected'){
				if (r.authResponse && r.authResponse.accessToken) {
					fb_access_token = r.authResponse.accessToken;
					createCookie('fbat', fb_access_token, 1);
				}
				$.ajax({
					url: 'https://graph.facebook.com/me',
					dataType: 'jsonp',
					data: {'access_token': r.authResponse.accessToken},
					cache: false,
					success: function(r){
						//Elimino opcion de registro con Facebook
						$(el).find('.social-connect').remove();

						//Guardo facebook data
						var facebookData = r;

						//Intento login
						registro.loading(true);
						$.ajax({
							type: "post",
							url: "/registro/login-submit.php",
							dataType: "json",
							data: "connect=facebook&from=" + $("[name=from]").val(),
							success: function(r) {
								registro.loading(false);
								var status = parseInt(r.status), url = r.data;
								if (status == 1) {
									if (!url) {
										url = "/";
									}
									location.href = url;
								} else {
									//Completo nombre
									if (typeof facebookData.first_name != 'undefined') {
										$(el).find('input[name="firstname"]').val(facebookData.first_name).trigger('blur');
									}

									//Completo apellido
									if (typeof facebookData.last_name != 'undefined') {
										$(el).find('input[name="lastname"]').val(facebookData.last_name).trigger('blur');
									}

									//Completo email
									if (typeof facebookData.email != 'undefined') {
										$(el).find('input[name="email"]').val(facebookData.email).trigger('blur');
									}

									//Completo fecha de nacimiento
									if (typeof facebookData.birthday != 'undefined') {
										var birthday = facebookData.birthday.split('/');
										var dia = parseInt(birthday[1]);
										var mes = parseInt(birthday[0]);
										$(el).find('select[name="day"]').val(dia);
										$(el).find('select[name="month"]').val(mes);
										$(el).find('select[name="year"]').val(birthday[2]).trigger('blur');
									}

									//Completo nick
									if (typeof facebookData.link != 'undefined') {
										var username = facebookData.link.split('/')[3];
										if (isNaN(username) && username.substr(0, 11) != 'profile.php') {
											$(el).find('input[name="username"]').val(username).trigger('blur');
											$(el).find('input[name="password"]').focus();
										} else {
											$(el).find('input[name="username"]').focus();
										}
									}
								}
							}
						});

					}
				});
			}
		}, {scope: 'email,user_birthday,user_location,publish_stream,offline_access'});
	}

}

$(document).ready(function(){

	$('form[name="register"] input').keyup(function(){
		registro.set_time(this.name);
	}).focus(function(){
		registro.set_time(this.name, true);
		registro.clear(this.name, true);
	}).blur(function(){
		registro.set_time(this.name, true);
	});

	$('form[name="register"] input[name="firstname"], form[name="register"] input[name="lastname"]').blur(function(){
		$(this).val($(this).val().replace(/(?:\s|^)./g, function(a){ return a.toUpperCase() }));
		//registro.suggestUsername();
	});

	$('#submit').click(function(){
		registro.enviar();
	});

	$('form[name="register"] input[name!="suscribe"]').focus(function(){
		if($(this).is('.ui-state-correct, .ui-state-incorrect') === false){
			var input = this;
			$(this).next().addClass('gris').show().find('p').html(registro.helper[input.name]);
		}
	}).blur(function(){
		if($(this).is('.ui-state-correct, .ui-state-incorrect') === false){
			$(this).next().hide();
		}
	});

	$('form[name="register"] select').click(function(){
		if( registro.select_active === false ) {
			registro.select_active = true;
			$('#date_msg').addClass('gris').show().find('p').html(registro.helper.date);
		}
	});

	$('form[name="register"] select').live('change blur',function(){
		registro.verify_select(this.name);
		registro.select_active = false;
		$('#date_msg').removeClass('gris').hide();
	});
	
});
/* FIN - Funciones de registro */

/*
/* Funciones de login * /
var login = {
	helper: {
		nick: ('Ingresa tu nombre de usuario o el e-mail de tu cuenta'),
		pass: ('Ingresa tu contrase&ntilde;a')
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

	error: function(el, connect, message){
	/* Muestra mensaje de error
		el[object] = Formulario
		connect[mixed] = false -> Formulario interno
										 string -> Nombre del servicio utilizado (ej. facebook)
		message[string] = Mensaje de error a mostrar
		return[void]
	* /
		$(el).find('.error').hide();

		if(connect){
			$(el).find('.' + connect + '-connect .error').html(message).show();
		}
		else{
			$(el).children('.error').html(message).show();
		}
	},

	errorHide: function(el){
	/* Oculta mensaje de error (si es que hay)
		el[object] = Formulario
		return[void]
	* /
		$(el).find('.error').slideUp();
	},

	showSuspendido: function(el, data){
	/* Si la cuenta fue suspendida, muestro mensaje
		el[object] = Formulario
		data[array] = Datos devueltos por el ajax del login
		return[void]
	* /
		$(el).html(tmpl('template_login_suspendido', data));

		if(data['fecha_rehabilitacion'] == '')
			$(el).find('.fecha_rehabilitacion').remove();

		//Elimino opcion de login con Facebook
		$(el).find('.social-connect').remove();
	},

	showNoEsMayor: function(el, data){
		$(el).html(tmpl('template_login_no_es_mayor', data));
	},

	submit: function(el, connect){
	/* Logea al usuario
		el[object] = Formulario
		connect[mixed] = string -> Se esta haciendo un login mediante un servicio de coneccion (ej. facebook)
										 false -> Login normal
		return[void]
	* /
		if(typeof connect === 'undefined')
			connect = false;

		if(connect){
			$(el).find('input[name="connect"]').val(connect);
		}else{
			$(el).find('input[name="connect"]').val('');
			//Compruebo empty
			if($.trim($(el).find('input[name="nick"]').val()) == ''){
				$(el).find('input[name="nick"]').focus();
				return;
			}
			if($.trim($(el).find('input[name="pass"]').val()) == ''){
				$(el).find('input[name="pass"]').focus();
				return;
			}
		}

		var self = this;

		//Realizo login
		$('.reg-ct,.reg-sb').css('opacity', 0.25);
		$.ajax({
			type: 'POST',
			url: '/registro/login-submit.php',
			dataType: 'json',
			data: $(el).find('input'),
			cache: false,
			success: function(data){
				switch(data['status']){
					case 0: //Error
						self.error(el, connect, data['data']);
						break;
					case 1: //Exito, redirecciono
						location.href = data['data'];
						break;
					case 2: //Suspendido
						self.showSuspendido(el, data['data']);
						break;
					case 3: //Error (Facebook)
						self.error(el, connect, data['data']);
						break;
					case 4: // y no es mayor
						self.showNoEsMayor(el, data['data']);
						break;
				}
			},
			error: function(r){
				//No tiene conexion
				if(r.status == 404){
					self.error(el, connect, 'Es posible que tu conexion a internet se haya perdido');
				}else{
					self.error(el, connect, 'Hubo un error al procesar lo solicitado');
				}
			},
			complete: function(data){
				if(data['status'] != 1){
					$('.reg-ct,.reg-sb').css('opacity', 1);
				}
			}
		});
	},

	facebook: function(el){
	/* Facebook connect, pide login a facebook
		el[object] = Formulario
		return[void]
	* /
		var self = this;

		FB.login(function(r){
			if(r.status == 'connected'){
				if (r.authResponse && r.authResponse.accessToken) {
					createCookie('fbat', r.authResponse.accessToken, 1);
				}
				self.submit(el, 'facebook');
			}
		}, {scope: 'email,user_birthday,user_location,publish_stream,offline_access'});
	}
};

$('form[name="login"] input').live('focus', function(){
	login.help($(this).closest('form'), this.name);
}).live('blur', function(){
	login.help($(this).closest('form'));
});
/* FIN - Funciones de login */

/* Funciones de recuperacion */
var recuperar = {
	helper: {
		nick: ('Ingresa tu nombre de usuario o el e-mail de tu cuenta'),
		email: ('Ingresa el e-mail de tu cuenta'),
		'g-recaptcha-response': ('Este es un filtro de seguridad para comprobar que no eres un robot')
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
		$(el).find('input').each(function(i, input){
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
			url: '/registro/recuperar-submit.php',
			dataType: 'json',
			data: $(el).find('input'),
			cache: false,
			success: function(data){
				switch(data['status']){
					case 0: //Error
						self.error(el, data['data']);
						grecaptcha.reset();
						break;
					case 1: //Ok
						$(el).html(tmpl('template_recuperar_result', {'message': data['data']}));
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
/* FIN - Funciones de recuperacion */

/* Funciones de recuperacion Password */
var recuperar_password = {
	helper: {
		password: ('Ingresa tu nueva clave'),
		re_password: ('Vuelve a ingresar tu nueva clave')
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
				location.href = '/';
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
			url: '/registro/recuperar-password-submit.php',
			dataType: 'json',
			data: $(el).find('input'),
			cache: false,
			success: function(data){
				switch(data['status']){
					case 0: //Error
						self.error(el, data['data']);
						break;
					case 1: //Ok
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
/* FIN - Funciones de recuperacion Password */


/* Funciones de recuperacion Password */
var password_cambiar = {
	helper: {
		password: ('Ingresa tu clave actual'),
		new_password: ('Ingresa tu nueva clave'),
		re_new_password: ('Vuelve a ingresar tu nueva clave')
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
				location.href = (global_data.url + '/cuenta');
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
			this.error(el, ('La contraseña actual es igual a la nueva'));
			return;
		}

		if($(el).find('input[name="new_password"]').val() != $(el).find('input[name="re_new_password"]').val()){
			this.error(el, ('Ambas contraseñas deben ser iguales'));
			return;
		}

		var self = this;

		//Envio datos del formulario
		$('.reg-ct,.reg-sb').css('opacity', 0.25);
		$.ajax({
			type: 'POST',
			url: '/registro/password-cambiar-submit.php',
			dataType: 'json',
			data: $(el).find('input'),
			cache: false,
			success: function(data){
				switch(data['status']){
					case 0: //Error
						self.error(el, data['data']);
						break;
					case 1: //Ok
						$(el).html(tmpl('template_password_cambiar_result', {'message': data['data']}));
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