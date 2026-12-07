
(function(){
 function openAuth(){var m=document.getElementById('login');if(!m)return;m.classList.add('cmft-auth-open');m.setAttribute('aria-hidden','false');document.body.style.overflow='hidden';}
 function closeAuth(){var m=document.getElementById('login');if(!m)return;m.classList.remove('cmft-auth-open');m.setAttribute('aria-hidden','true');document.body.style.overflow='';}
 document.addEventListener('click',function(e){
  var trigger=e.target.closest('[data-target="#login"],a[href="#login"],a[href$="#login"]');
  if(trigger){e.preventDefault();openAuth();return;}
  var close=e.target.closest('#login .close,[data-dismiss="modal"]');
  if(close){e.preventDefault();closeAuth();return;}
  if(e.target.id==='login')closeAuth();
 });
 document.addEventListener('keydown',function(e){if(e.key==='Escape')closeAuth();});
 document.addEventListener('DOMContentLoaded',function(){
  var m=document.getElementById('login');if(!m)return;
  m.classList.remove('fade');m.setAttribute('aria-hidden','true');
  var tabs=m.querySelectorAll('.nav-link-login');
  tabs.forEach(function(tab){tab.addEventListener('click',function(e){e.preventDefault();tabs.forEach(t=>t.classList.remove('active'));tab.classList.add('active');var target=tab.getAttribute('href');m.querySelectorAll('.tab-pane').forEach(p=>p.classList.toggle('active','#'+p.id===target));});});
 });
})();

