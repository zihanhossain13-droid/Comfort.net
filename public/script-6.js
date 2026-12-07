
(function(){
const modal=document.getElementById('login'); if(!modal||modal.dataset.cmftReady==='1')return;
modal.dataset.cmftReady='1';
const $=(s)=>modal.querySelector(s);
const loginPane=modal.querySelector('#login-form'), registerPane=modal.querySelector('#register');
function show(open){modal.classList.toggle('cmft-auth-open',open);document.body.style.overflow=open?'hidden':'';}
document.addEventListener('click',function(e){
 const trigger=e.target.closest('[data-toggle="modal"][data-target="#login"],a[href="#login"],[href="#login"]');
 if(trigger){e.preventDefault();show(true);}
 if(e.target.closest('#login .close,[data-dismiss="modal"]')){e.preventDefault();show(false);}
 if(e.target===modal)show(false);
 const tab=e.target.closest('#login .nav-link-login'); if(tab){e.preventDefault();modal.querySelectorAll('.nav-link-login').forEach(x=>x.classList.remove('active'));tab.classList.add('active');const id=tab.getAttribute('href');modal.querySelectorAll('.tab-pane').forEach(x=>x.classList.toggle('active','#'+x.id===id));}
});
document.addEventListener('keydown',e=>{if(e.key==='Escape')show(false)});
function error(pane,msg){let box=pane.querySelector('.cmft-auth-error');if(!box){box=document.createElement('div');box.className='cmft-auth-error';pane.prepend(box)}box.textContent=msg;box.style.display='block'}
function field(pane,type){return [...pane.querySelectorAll('input')].find(x=>x.type===type||x.name===type)}
function ensureNames(){
 const lp=loginPane,rp=registerPane;
 let li=lp.querySelectorAll('input'); if(li[0])li[0].name='email'; if(li[1])li[1].name='password';
 let ri=rp.querySelectorAll('input'); if(ri[0])ri[0].name='email'; if(ri[1])ri[1].name='password'; if(ri[2])ri[2].name='password_confirmation';
 if(ri[0]){let f=document.createElement('input');f.type='text';f.name='name';f.placeholder='Full name';f.className=ri[0].className;f.style.marginBottom='12px';ri[0].parentNode.parentNode.insertBefore(f,ri[0].parentNode)}
}
ensureNames();
async function send(url,data,pane,button){try{button.disabled=true;let r=await fetch(url,{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]')?.content||''},credentials:'same-origin',body:JSON.stringify(data)});let j=await r.json();if(!r.ok)throw new Error(j.message||'Request failed');show(false);location.reload()}catch(err){error(pane,err.message)}finally{button.disabled=false}}
const forms=modal.querySelectorAll('form'); if(forms[0])forms[0].addEventListener('submit',e=>{e.preventDefault();let p=loginPane,b=e.submitter;send('/auth/login',{email:field(p,'email')?.value,password:field(p,'password')?.value,remember:!!p.querySelector('#customCheck1:checked')},p,b)});
if(forms[0]){const reg=registerPane;reg.closest('form').addEventListener('submit',e=>{if(!reg.classList.contains('active'))return;e.preventDefault();let b=e.submitter;send('/auth/register',{name:reg.querySelector('[name=name]')?.value,email:field(reg,'email')?.value,password:field(reg,'password')?.value,password_confirmation:reg.querySelector('[name=password_confirmation]')?.value},reg,b)})}
})();

