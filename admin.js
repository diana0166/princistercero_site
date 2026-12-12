(function(){
  var $=function(s,c){return (c||document).querySelector(s)},$$=function(s,c){return [].slice.call((c||document).querySelectorAll(s))};

  // mobile sidebar
  var mb=$('.menu-btn'),sc=$('.scrim');
  if(mb)mb.addEventListener('click',function(){document.body.classList.toggle('nav-open')});
  if(sc)sc.addEventListener('click',function(){document.body.classList.remove('nav-open')});

  // ripple on buttons
  document.addEventListener('click',function(e){
    var b=e.target.closest('.btn');if(!b)return;
    var r=b.getBoundingClientRect(),s=Math.max(r.width,r.height),d=document.createElement('span');
    d.className='ripple';d.style.cssText='width:'+s+'px;height:'+s+'px;left:'+(e.clientX-r.left-s/2)+'px;top:'+(e.clientY-r.top-s/2)+'px';
    b.appendChild(d);setTimeout(function(){d.remove()},600);
  });

  // dismissible, auto-hiding alerts
  $$('.alert').forEach(function(a){
    var x=document.createElement('button');x.type='button';x.className='x';x.innerHTML='&times;';x.setAttribute('aria-label','Dismiss');
    a.appendChild(x);
    var close=function(){a.classList.add('hide');setTimeout(function(){a.remove()},400)};
    x.addEventListener('click',close);
    if(a.classList.contains('success'))setTimeout(close,5000);
  });

  // scroll reveal
  var rv=$$('.rv');
  if('IntersectionObserver' in window){
    var io=new IntersectionObserver(function(en){en.forEach(function(e){if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target)}})},{threshold:.12});
    rv.forEach(function(el,i){el.style.setProperty('--d',(i%6)*0.07+'s');io.observe(el)});
  }else rv.forEach(function(el){el.classList.add('in')});

  // count-up numbers
  $$('[data-count]').forEach(function(el){
    var n=parseInt(el.getAttribute('data-count'),10)||0,t0=null;
    function step(t){if(!t0)t0=t;var p=Math.min((t-t0)/900,1);el.textContent=Math.round(n*(1-Math.pow(1-p,3)));if(p<1)requestAnimationFrame(step)}
    requestAnimationFrame(step);
  });

  // adaptive table labels, row animation, animated bars
  $$('table').forEach(function(t){
    var heads=$$('th',t).map(function(h){return h.textContent.trim()});
    $$('tr',t).forEach(function(tr,i){
      if(i===0)return;
      tr.classList.add('row-in');tr.style.animationDelay=(i*0.05)+'s';
      $$('td',tr).forEach(function(td,j){td.setAttribute('data-label',heads[j]||'')});
    });
  });
  setTimeout(function(){$$('.bar i[data-w]').forEach(function(b){b.style.width=b.getAttribute('data-w')+'%'})},250);

  // live table search
  $$('.table-wrap').forEach(function(w){
    var t=$('table',w);if(!t||$$('tr',t).length<3)return;
    var box=document.createElement('div');box.className='table-tools';
    box.innerHTML='<input class="search" type="search" placeholder="Search records..." aria-label="Search records">';
    w.parentNode.insertBefore(box,w);
    $('.search',box).addEventListener('input',function(){
      var q=this.value.toLowerCase();
      $$('tr',t).forEach(function(tr,i){if(i===0)return;tr.style.display=tr.textContent.toLowerCase().indexOf(q)>-1?'':'none'});
    });
  });

  // custom delete confirmation modal
  var bg=document.createElement('div');bg.className='modal-bg';
  bg.innerHTML='<div class="modal" role="dialog" aria-modal="true"><div class="m-ico"><svg class="ico" viewBox="0 0 24 24"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14M10 11v5M14 11v5"/></svg></div><h3>Confirm deletion</h3><p></p><div class="actions"><button type="button" class="btn soft" data-no>Cancel</button><button type="button" class="btn danger" data-yes>Yes, delete</button></div></div>';
  document.body.appendChild(bg);
  var pending=null;
  function closeM(){bg.classList.remove('open');pending=null}
  document.addEventListener('submit',function(e){
    var f=e.target;if(!f.hasAttribute('data-confirm'))return;
    e.preventDefault();pending=f;$('p',bg).textContent=f.getAttribute('data-confirm')+' This action cannot be undone.';bg.classList.add('open');
  });
  $('[data-no]',bg).addEventListener('click',closeM);
  $('[data-yes]',bg).addEventListener('click',function(){var f=pending;closeM();if(f){f.removeAttribute('data-confirm');f.submit()}});
  bg.addEventListener('click',function(e){if(e.target===bg)closeM()});
  document.addEventListener('keydown',function(e){if(e.key==='Escape')closeM()});

  // password toggle + login feedback
  $$('.pw-toggle').forEach(function(b){b.addEventListener('click',function(){var i=$('input',b.parentNode);i.type=i.type==='password'?'text':'password';b.setAttribute('aria-pressed',i.type==='text')})});
  var lf=$('.login-card');
  if(lf){
    if($('.alert.error',lf))lf.classList.add('shake');
    lf.addEventListener('submit',function(){var s=$('button[type=submit]',lf);if(s){s.disabled=true;s.textContent='Signing in…'}});
  }

  // profile completeness ring
  $$('.m-fg').forEach(function(c){var pct=+c.getAttribute('data-pct')||0;setTimeout(function(){c.style.strokeDashoffset=213.6*(1-pct/100)},120)});

  // photo picker: live preview + drag and drop
  var pin=$('#photoInput'),pimg=$('#photoPreview'),pdrop=$('#photoDrop'),pname=$('#photoName');
  function showFile(f){
    if(!f)return;
    if(!/^image\/(jpeg|png|webp)$/.test(f.type)){pname.textContent='Please choose a JPG, PNG or WebP image.';return}
    if(f.size>4*1024*1024){pname.textContent='That file is over 4 MB. Please choose a smaller one.';return}
    var rd=new FileReader();rd.onload=function(){pimg.src=rd.result;pdrop.classList.remove('swap');void pdrop.offsetWidth;pdrop.classList.add('swap')};rd.readAsDataURL(f);
    pname.textContent='Selected: '+f.name+' ('+Math.round(f.size/1024)+' KB). Click Save changes to apply.';
    var rm=$('#removePhoto');if(rm)rm.checked=false;
  }
  if(pin){
    pin.addEventListener('change',function(){showFile(pin.files[0])});
    ['dragenter','dragover'].forEach(function(t){pdrop.addEventListener(t,function(e){e.preventDefault();pdrop.classList.add('drag')})});
    ['dragleave','drop'].forEach(function(t){pdrop.addEventListener(t,function(e){e.preventDefault();pdrop.classList.remove('drag')})});
    pdrop.addEventListener('drop',function(e){var f=e.dataTransfer.files[0];if(f){var dt=new DataTransfer();dt.items.add(f);pin.files=dt.files;showFile(f)}});
  }

  // saving state on forms
  $$('form.form-card, .form-card form').forEach(function(f){f.addEventListener('submit',function(){var s=$('button:not([type=button])',f);if(s&&!f.hasAttribute('data-confirm'))setTimeout(function(){s.disabled=true;s.textContent='Saving…'},0)})});
})();
