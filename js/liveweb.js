/*
	Hecho por @ouch01 - 2014.
	- Cópialo y tendrás que lamerme el escroto hasta dejarme peinados los huevos.
*/

var liveWeb = {
	interval: 3000,
	last_reg: 0,

	posts: {
		last_id: 0,
		last_comment: 0,
		noobs: false,
		cat: false,
		country: false,

		getUpdated: function(check){
			if(!check) check = 'posts,comments,stats,lastonline,lastreg';
			var params = { last_id: this.last_id, last_comment: this.last_comment, 'check': check };
			if(this.cat) params.cat = this.cat;
			if(this.country) params.country = this.country;
			if(this.noobs) params.noobs = 1;
			check = check.split(',');
			if(liveWeb.last_reg) params.last_reg = liveWeb.last_reg;
			$.post(global_data.url + '/ajax/liveweb/posts', params, function(a){
				var html;
				if(check.indexOf('posts') !== -1 && a.last_id){
					html = '';
					var obj = $('#lastPosts');
					for(var k in a.posts){
						html += liveWeb.posts.parsePost(a.posts[k], true);
						if(obj.find('.list-element').length > 50) obj.find('.list-element:last').remove();
					}
					obj.prepend(html).children('.list-element:hidden').fadeIn('fast');
					liveWeb.posts.last_id = a.last_id;
				}
				if(check.indexOf('comments') !== -1 && a.last_comment){
					html = '';
					var obj = $('#lastCommentsBox');
					for(var k in a.comments){
						html += liveWeb.parseComment(a.comments[k], true);
						if(obj.find('.list-element').length > 14) obj.find('.list-element:last').remove();
					}
					obj.prepend(html).children('.list-element:hidden').fadeIn('fast');
					liveWeb.posts.last_comment = a.last_comment;
				}
				if(check.indexOf('stats') !== -1 && a.stats) liveWeb.setStats(a.stats);
				if(check.indexOf('lastonline') !== -1 && a.lastonline) liveWeb.showOnline(a.lastonline);
				if(check.indexOf('lastreg') !== -1 && a.last_reg){
					liveWeb.showRegistered(a.lastreg);
					liveWeb.last_reg = a.last_reg;
				}
			}, 'json');
		},

		parsePost: function(p, hidden){
			var mod = cdp ? '<input type="checkbox" class="custom-check ui-helper-hidden-accessible" data-pid="' + p.id + '" name="pmd_mod" /><span class="ui-checkbox"></span>' : '';
			return '<div class="list-element"' + (hidden ? ' style="display:none"' : '') + '>' + mod + '<i class="icon ' + p.cat + '" title="' + p.cat_name + '"></i><a href="' + global_data.url + '/posts/' + p.cat + '/' + p.id + '/' + p.url_title + '.html">' + p.title + '</a></div>';
		}
	},

	groups: {
		last_id: 0,
		last_answer: 0,
		cat: false,

		getUpdated: function(check){
			if(!check) check = 'topics,answers,stats';
			var params = { last_id: this.last_id, last_answer: this.last_answer, 'check': check };
			if(this.cat) params.cat = this.cat;
			check = check.split(',');
			$.post(global_data.url + '/ajax/liveweb/groups', params, function(a){
				var html;
				if(check.indexOf('topics') !== -1 && a.last_id){
					html = '';
					var obj = $('#main-col #left-col .box .list');
					for(var k in a.topics){
						html += liveWeb.groups.parseTopic(a.topics[k], true);
						if(obj.find('.list-element').length > 19) obj.find('.list-element:last').remove();
					}
					obj.prepend(html).children('.list-element:hidden').fadeIn('fast');
					liveWeb.groups.last_id = a.last_id;
				}
				if(check.indexOf('answers') !== -1 && a.last_answer){
					html = '';
					var obj = $('#lastCommentsBox-data');
					for(var k in a.answers){
						html += liveWeb.parseComment(a.answers[k], true);
						if(obj.find('.list-element').length > 14) obj.find('.list-element:last').remove();
					}
					obj.prepend(html).children('.list-element:hidden').fadeIn('fast');
					liveWeb.groups.last_answer = a.last_answer;
				}
				if(check.indexOf('stats') !== -1 && a.stats) liveWeb.setStats(a.stats);
			}, 'json');
		},

		parseTopic: function(t, hidden){
			return '<div class="list-element"' + (hidden ? ' style="display:none"' : '') + '><i class="icon ' + t.cat + '"></i><a title="' + t.cat_name + ' | ' + t.title + '" class="titletema" href="' + global_data.url + '/comunidades/' + t.urlname + '/' + t.id + '/' + t.url_title + '.html">' + t.title + '</a><p>En <a href="' + global_data.url + '/comunidades/' + t.urlname + '/">' + t.urlname + '</a> por <a href="' + global_data.url + '/' + t.nick + '/">' + t.nick + '</a></p></div>';
		}
	},

	mi: {
		last_id: 0,

		getUpdated: function(){ // this sucks, but...
			$.post(global_data.url + '/Pages/mi.php?sa=' + shout.current + '&t=' + shout.subcat, { from_id: this.last_id }, function(a){
				if(a && shout.current === 'reciente'){
					var nf = $('#newsfeed');
					$('#Feed-reload').show();
					nf.prepend(a);
					$('#muchomu').append('<span id="bubble-alert-newsfeed">' + (nf.children('.activity-element:hidden').length) + '</span>');
				}else if(a){
					$('#newsfeed').prepend(a);
					liveWeb.mi.showLast(false);
				}
			});
		},

		showLast: function(removeCount){
			$('#newsfeed').children('.activity-element:hidden').slideDown('fast');
			if(removeCount){
				$('#Feed-reload').hide();
				$('#muchomu span').remove();
			}
		}
	},

	parseComment: function(c, hidden){
		return '<div class="list-element overflow"' + (hidden ? ' style="display:none"' : '') + '><span class="subinfo"><a href="' + global_data.url + '/' + c.nick + '">' + c.nick + '</a></span> <a title="' + c.title + '" class="size10" href="' + global_data.url + '/' + c.link + '">' + c.title + '</a></div>';
	},

	setStats: function(s){
		var obj = $('#estadisticasBox .new-box.home_stats');
		for(var k in s){
			obj.find('strong[data-type=' + k + ']').html(s[k]);
		}
	},

	showOnline: function(o){
		if(!o.users.length){ $('#liveOnline').html('<div class="emptyData">No hay usuarios conectados</div>'); return; }
		var html = '';
		for(var k in o.users) html += '<a href="' + global_data.url + '/' + o.users[k].nick + '"><img width="47" height="47" onerror="error_avatar(this)" data-uid="' + o.users[k].id + '" class="hovercard" alt="Avatar de ' + o.users[k].nick + '" src="' + global_data.url + '/avatares/64/' + o.users[k].avatar + '" /></a>&nbsp;';
		if(o.more) html += '<div class="read-more clearfix"><span class="show-more">...y ' + o.more + ' m&aacute;s</span></div>';
		$('#liveOnline').html(html);
	},

	showRegistered: function(r){
		if(!r.length) return;
		var html = '', obj = $('.box.lastUsers .list');
		for(var k in r){
			html += '<div class="list-element" style="display:none"><a class="user-avatar" href="' + global_data.url + '/' + r[k].nick + '"><img width="48" height="38" onerror="error_avatar(this)" data-uid="' + r[k].id + '" class="hovercard" alt="Avatar de pollas" src="' + global_data.url + '/avatares/64/' + r[k].avatar + '" /></a><a class="user-nick" href="' + global_data.url + '/' + r[k].nick + '">' + r[k].nick + '</a><br /><h4>' + r[k].text + '</h4><a class="welcome" href="' + global_data.url + '/mi/' + r[k].nick + '/bienvenido">Dale la bienvenida</a></div>';
			obj.find('.list-element:last').remove();
		}
		obj.prepend(html).find('.list-element:hidden').fadeIn('fast');
	}
}