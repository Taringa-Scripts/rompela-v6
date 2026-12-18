var mygroups = {

    groups: new Array(),
    order: new Array(5),

    current_order: 1,
    current_page: 1,

    show: function(d,s) {
      if(s&&empty($.trim(d))) {
        var ord = this.current_order;
        var pag = 1;
        var gro = this.groups;
      } else if(!d) {
        var ord = this.current_order;
        var pag = this.current_page;
        var gro = this.current_groups;
      } else if(typeof d == 'string') {
        if(s) {
          var ord = this.current_order;
          var pag = 1;
          this.current_page = 1;
          var gro = new Array();
          var a = 0;
          for(i=0;i<this.groups.length;i++) {
            if(this.groups[i].name.toLowerCase().indexOf(d.toLowerCase()) != -1) {
                gro[i] = this.groups[i];
                ++a;
            }
          }
          var gl = a;
          this.current_groups = gro;
        } else {
            var ord = parseInt(d);
            this.current_order = ord;
            var pag = this.current_page;
            var gro = this.current_groups;
            $('.filterBy > ul > li.here').removeClass('here');
            $('.filterBy > ul > li').eq((ord+1)).addClass('here');
        }
      } else {
        var pag = d;
        this.current_page = d;
        var ord = this.current_order;
        var gro = this.current_groups;
      }
      if(!gl) { var gl = gro.length; }
      this.tp = Math.ceil(gl/10);
      var st = ((pag-1)*10);
      var end = Math.min((st+10), gl);
      $('#dstde').html((st+1)+' - '+end);
      $('#tgr').html(gl);
          // aki hay k mirar lo del orden... un if o algo
      var arr = this.order[ord];
      var html = '<ul>';
      var f = (s ? this.groups.length : end);
      if(s){var c = 0;var m = end-st;}// revisar esto para k no pase
      for(i=st;i<f;i++) {
        //alert(arr[i]);
        if(typeof gro[arr[i]] == 'undefined') { continue; }
        var o = gro[arr[i]];
        //if(typeof o != 'object') { alert(typeof o +' => '+arr[i]); continue; }
        //alert(typeof o);
        html += '<li class="resultBox"><h4><a href="/comunidades/'+o.url+'/">'+o.name+'</a></h4><div class="floatL avatarBox"><a href="/comunidades/'+o.url+'/"><img src="'+o.avatar+'" alt="'+o.url+'" width="75" height="75" onerror="error_avatar(this);" /></a></div><div class="floatL infoBox"><ul><li>Categor&iacute;a: <strong>'+o.cat+'</strong></li><li title="'+o.fdesc+'">'+o.desc+'</li><li>Miembros: <strong>'+o.members+'</strong> - Temas: <strong>'+o.posts+'</strong></li><li>Mi rango: <strong>'+o.rank+'</strong></li></ul></div></li>';
	    if(i%2==0&&i!=10) { html+='<br />'; }
        if(s) {
          ++c;
          if(c == m) { break; }
        }
      }
      html += '</ul><div class="paginadorBuscador" style="float:left;width:700px;">';
      if(pag > 1) { html += '<div class="before floatL"><a href="#" onclick="mygroups.show('+(pag-1)+');return false;"><b>&laquo; Anterior</b></a></div>'; }
      html += '<div class="pagesCant"><ul style="margin:0 auto;">';
      var endI = (pag < 5 ? pag : 5);
      for(i=1;i<endI;i++) {
	    html += '<li class="numbers"><a href="#" onclick="mygroups.show('+i+');return false;">'+i+'</a></li>';
      }
      html += '<li class="numbers"><a class="here" href="#" onclick="return false;">'+pag+'</a></li>';
      endI = ((pag+5) < this.tp ? pag+4 : this.tp);
      for(i=(pag+1);i<=endI;i++) {
	    html += '<li class="numbers"><a href="#" onclick="mygroups.show('+i+');return false;">'+i+'</a></li>';
      }
      html += '<div class="clearBoth"></div></ul></div>';
      if(pag < this.tp) { html += '<div class="next floatR"><a href="#" onclick="mygroups.show('+(pag+1)+');return false;"><b>Siguiente &raquo;</b></a></div>'; }
      html += '</div>';

      $('#showResult').html(html);
    }
}