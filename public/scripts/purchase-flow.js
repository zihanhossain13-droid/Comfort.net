(function(){
  'use strict';
  const BASE=typeof window.cmftAppBasePath==='string'
    ? window.cmftAppBasePath
    : (window.location.pathname.startsWith('/cmftcomplete')?'/cmftcomplete':'');
  window.CMFT_BASE = BASE;
  const API=BASE+'/api';

  const GUEST_CART_KEY='cart';
  function readGuestCart(){try{const a=JSON.parse(localStorage.getItem(GUEST_CART_KEY)||'[]');return Array.isArray(a)?a:[]}catch(e){return[]}}
  function cartChanged(){try{window.dispatchEvent(new Event('cmft:cart-changed'))}catch(e){}}
  function writeGuestCart(a){try{localStorage.setItem(GUEST_CART_KEY,JSON.stringify(a));cartChanged()}catch(e){toast('Could not save your cart in this browser.')}}

  // ---- Admin-managed site content ---------------------------------------------------
  // Everything below comes from the admin dashboard through /api/site/content and
  // /api/products. It is applied before jQuery's "ready" event (jQuery.holdReady) so the
  // carousels / menus initialise once with the final markup. If the API is unavailable
  // the static HTML that ships with each page simply stays as it is.
  (function(){
    var $=window.jQuery;
    if(!$) return;
    var $$=function(sel,ctx){ return Array.prototype.slice.call((ctx||document).querySelectorAll(sel)); };

    var released=false, timer=null;
    function release(){ if(!released){ released=true; clearTimeout(timer); $.holdReady(false); } }
    $.holdReady(true);
    var hideVid=document.createElement('style'); hideVid.id='cmft-video-hide'; hideVid.textContent='#cmft-promotional-videos{display:none}'; document.head.appendChild(hideVid);
    function showVid(){ var h=document.getElementById('cmft-video-hide'); if(h) h.remove(); }
    timer=setTimeout(release,2500);

    var root=/\/(pages|product|brand)\/[^\/]*$/.test(location.pathname) ? '../' : '';
    function esc(v){ return String(v==null?'':v).replace(/&/g,'&amp;').replace(/"/g,'&quot;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }
    function url(p){ if(!p) return ''; return /^(https?:)?\/\//.test(p)||/^(\/|#|tel:|mailto:)/.test(p) ? p : root+p.replace(/^\.?\//,''); }
    function setText(el,t){ if(el && t!=null) el.textContent=t; }
    function setLinkText(a,t){
      var nodes=Array.prototype.filter.call(a.childNodes,function(n){ return n.nodeType===3 && n.textContent.trim(); });
      if(nodes.length) nodes[nodes.length-1].textContent=' '+t; else a.appendChild(document.createTextNode(' '+t));
    }

    // ---------- navbar mega menus ----------
    var KEYS={'FOAM':'foam','MATTRESS':'mattress','PILLOW & CUSHIONS':'pillow','DUVETS & QUILTS':'duvet'};
    function applyMenus(menus){
      if(!menus) return;
      $$('.mega-drop-main').forEach(function(li){
        var h=li.querySelector('.mega-title');
        var key=h && KEYS[h.textContent.replace(/\s+/g,' ').trim().toUpperCase()];
        var row=li.querySelector('.mega-list > .row');
        if(!key || !row || !Array.isArray(menus[key]) || !menus[key].length) return;
        row.innerHTML=menus[key].slice(0, 6).map(function(i){
          return '<div class="col-lg-2 col-md-2 mb-3"><div class="card bg-white rounded shadow-sm p-2">'+
            '<img alt="" class="img-fluid bg-light" src="'+esc(url(i.image))+'"/>'+
            '<div class="card-body p-0 card-body-content">'+
            '<h6 class="card-title text-center mt-3 mb-2" style="font-size: 12px; min-height: 30px;"><strong>'+esc(i.title)+'</strong></h6>'+
            '<div class="d-flex justify-content-end align-items-center">'+
            '<p class="mb-0 text-dark mr-3 d-none">'+(i.price!=null?'৳'+Number(i.price).toFixed(2):'')+'</p>'+
            '<a class="btn btn-sm btn-outline-primary" href="'+esc(url(i.link)||'#')+'">Explore</a>'+
            '</div></div></div></div>';
        }).join('');
        if(window.cmftInitHeroCarousel) window.cmftInitHeroCarousel();
      });
    }

    // ---------- shared hero renderer ----------
    function setHeroSlides(slides){
      if(typeof window.cmftSetHeroSlides==='function') window.cmftSetHeroSlides(slides);
      else window.__cmftPendingHeroSlides=slides;
    }

    // ---------- settings (texts, phone, logo ...) ----------
    var DEFAULT_PHONE_RE=/\+88[\s-]?01613[\s-]?615646|\+?8801613615646|01613[\s-]?615646/g;
    function replacePhoneEverywhere(display){
      var w=document.createTreeWalker(document.body,NodeFilter.SHOW_TEXT,null,false), n, list=[];
      while((n=w.nextNode())){ var pn=n.parentNode && n.parentNode.nodeName; if(pn==='SCRIPT'||pn==='STYLE') continue; if(DEFAULT_PHONE_RE.test(n.nodeValue)) list.push(n); DEFAULT_PHONE_RE.lastIndex=0; }
      list.forEach(function(t){ t.nodeValue=t.nodeValue.replace(DEFAULT_PHONE_RE,display); });
      $$('[placeholder]').forEach(function(e){ var v=e.getAttribute('placeholder'); if(DEFAULT_PHONE_RE.test(v)) e.setAttribute('placeholder',v.replace(DEFAULT_PHONE_RE,display)); DEFAULT_PHONE_RE.lastIndex=0; });
    }
    function applySettings(st){
      if(!st) return;
      if(st.whatsapp||st.phone) window.CMFT_WHATSAPP=st.whatsapp||st.phone;
      if(st.phone) window.CMFT_PHONE=st.phone;
      if(st.logo) $$('.navbar-brand img').forEach(function(i){ i.setAttribute('src',url(st.logo)); });
      if(st.phone){
        var tel=st.phone.replace(/[^\d+]/g,'');
        $$('a[href^="tel:"]').forEach(function(a){ a.setAttribute('href','tel:'+tel); });
      }
      if(st.phone_display) replacePhoneEverywhere(st.phone_display);
      if(st.float_facebook) $$('.facebook-web').forEach(function(a){ a.setAttribute('href',st.float_facebook); });

      // homepage headings / banner
      setText(document.querySelector('#category-items .section-heading h4'),st.home_categories_heading);
      setText(document.querySelector('.feature-area .section-heading h4'),st.home_features_heading);
      setText(document.querySelector('.trends .section-heading h4'),st.home_popular_heading);
      setText(document.querySelector('.media-product .section-heading h4'),st.home_videos_heading);
      var all=$$('section.product-list')[4];
      if(all){
        setText(all.querySelector('.section-heading h4'),st.home_all_heading);
        var ab=all.querySelector('.all-brands img'); if(ab && st.home_all_banner) ab.setAttribute('src',url(st.home_all_banner));
      }
      // footer
      var f=document.querySelector('footer.bg-light');
      if(f){
        var c3=f.querySelectorAll('.col-md-3');
        if(c3[0]){
          setText(c3[0].querySelector('p'),st.footer_call_text);
          var pa=c3[0].querySelector('a');
          if(pa && st.phone){ pa.setAttribute('href','tel:'+st.phone.replace(/[^\d+]/g,'')); pa.textContent=st.phone_display||st.phone; }
        }
        var t=f.querySelectorAll('.col-md-6 .col-4 h6');
        setText(t[0],st.footer_about_title); setText(t[1],st.footer_service_title); setText(t[2],st.footer_help_title);
        if(c3[1]) setText(c3[1].querySelector(':scope > h6'),st.footer_touch_title);
        setText(f.querySelector('.social-icon-foam h6'),st.social_comfort_title);
        setText(f.querySelector('.social-icon-sleeptime h6'),st.social_sleeptime_title);
      }
      var cp=document.querySelector('.copyright p');
      if(cp){
        var a=cp.querySelector('a'); setText(a,st.copyright_name);
        if(a && a.nextSibling && a.nextSibling.nodeType===3 && st.copyright_suffix!=null) a.nextSibling.nodeValue=' '+st.copyright_suffix+'\n          ';
      }
    }

    // ---------- Contact page: everything comes from the admin ("Header & Contact") ----------
    function applyContactPage(st,L){
      var room=document.getElementById('showroom');
      var info=document.querySelector('.mobile-info');
      if(!room && !info) return;
      st=st||{}; L=L||{};
      var tel=(st.phone||'').replace(/[^\d+]/g,'');
      var shown=st.phone_display||st.phone||'';

      // company box
      var ttl=document.querySelector('#cmft-contact-company h6.btn-primary')||document.querySelector('h6.btn-primary');
      if(ttl){ ttl.textContent=st.contact_title||''; ttl.style.display=st.contact_title?'':'none'; }
      var pa=info && info.querySelector('a');
      if(pa && shown){ pa.textContent=shown; pa.setAttribute('href',tel?'tel:'+tel:'#'); }
      if(info) info.style.display=shown?'':'none';

      var hrs=document.querySelector('.support-hour h6');
      var supp=document.querySelector('.support-info');
      if(hrs){
        if(st.contact_hours){ hrs.textContent='Contact Hour: '+st.contact_hours; if(supp) supp.style.display=''; }
        else if(supp){ supp.style.display='none'; }
      }

      var em=document.querySelector('.email-info');
      if(em){
        var ea=em.querySelector('a');
        if(st.contact_email){ if(ea){ ea.textContent=st.contact_email; ea.setAttribute('href','mailto:'+st.contact_email); } em.style.display=''; }
        else em.style.display='none';
      }

      var CLS={facebook:['btn-facebook','fa-facebook-f'],instagram:['btn-instagram','fa-instagram'],youtube:['btn-youtube','fa-youtube'],twitter:['btn-twitter','fa-twitter'],linkedin:['btn-twitter','fa-linkedin-in']};
      function social(boxSel,rows,label){
        var box=document.querySelector(boxSel); if(!box) return;
        var links=(rows||[]).filter(function(i){ return i && i.link && i.link!=='#'; });
        if(!links.length){ box.style.display='none'; return; }
        box.style.display='';
        setText(box.querySelector('h6'),label);
        var ic=box.querySelector('.footer-social');
        if(ic) ic.innerHTML=links.map(function(i){ var c=CLS[i.title]||CLS.facebook; return '<a class="'+c[0]+' m-1" href="'+esc(i.link)+'" target="_blank" rel="noopener"><i class="fab '+c[1]+'"></i></a>'; }).join('');
      }
      social('.social-icon-foam',L.social_comfort,st.social_comfort_title);
      social('.social-icon-sleeptime',L.social_sleeptime,st.social_sleeptime_title);
      var sg=document.querySelector('.social-info');
      if(sg) sg.style.display=(function(){ var a=document.querySelector('.social-icon-foam'),b=document.querySelector('.social-icon-sleeptime'); return ((a&&a.style.display!=='none')||(b&&b.style.display!=='none'))?'':'none'; })();

      var co=document.getElementById('cmft-contact-company');
      if(co){
        var anyInfo=[info,supp,em,sg].some(function(e){ return e && e.style.display!=='none'; });
        co.style.display=anyInfo?'':'none';
      }

      // showrooms
      if(room){
        var rows=(L.showrooms||[]).filter(function(i){ return i && (i.title||i.text); });
        if(!rows.length){ room.style.display='none'; return; }
        room.style.display='';
        setText(room.querySelector('h3'),st.contact_showroom_title);
        setText(room.querySelector('.branch-para'),st.contact_showroom_text);
        Array.prototype.slice.call(room.children).forEach(function(c){ if(c.className.indexOf('col-lg-2')>-1||c.className.indexOf('col-lg-4')>-1) c.remove(); });
        rows.forEach(function(i){
          var ph=(i.link||'').trim(), pt=ph.replace(/[^\d+]/g,'');
          var q=encodeURIComponent((i.text||i.title||'').replace(/\s+/g,' ').trim());
          // optional Google Maps link from the admin: an iframe code / embed link is shown as the map,
          // a normal share link adds an "Open in Google Maps" button
          var gm=String(i.image||'').trim(), embed='', open='';
          var m=gm.match(/src=["']([^"']+)["']/i); if(m) gm=m[1];
          if(/^https?:\/\//i.test(gm)){
            if(/\/maps\/embed|output=embed|[?&]pb=/i.test(gm)) embed=gm; else open=gm;
          }
          var mapSrc=embed||(q?'https://www.google.com/maps?q='+q+'&output=embed':'');
          var h='<div class="col-lg-2 col-md-4 mb-2"><div class="p-4 h-100 bg-white rounded overflow-hidden position-relative shadow-sm">'+
            '<h6 class="mt-0 mb-2 text-dark font-bold">'+esc(i.title||'')+'</h6><hr/>'+
            (i.text?'<h6 class="text-dark"><i class="icofont-location-pin pr-1"></i> Address :</h6><p class="pl-4">'+esc(i.text)+'</p>':'')+
            (ph?'<h6 class="text-dark"><i class="icofont-mobile-phone pr-1"></i> Mobile :</h6><p class="pl-4"><a href="tel:'+esc(pt)+'" style="text-decoration: underline !important;">'+esc(ph)+'</a></p>':'')+
            (open?'<a class="btn btn-sm btn-outline-primary" href="'+esc(open)+'" target="_blank" rel="noopener"><i class="icofont-location-pin"></i> Open in Google Maps</a>':'')+
            '</div></div>'+
            '<div class="col-lg-4 col-md-8 mb-2"><div class="h-100 p-4 bg-white rounded overflow-hidden position-relative shadow-sm">'+
            (mapSrc?'<iframe allowfullscreen="" height="250" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="'+esc(mapSrc)+'" style="border:0;" width="100%"></iframe>':'')+
            '</div></div>';
          room.insertAdjacentHTML('beforeend',h);
        });
      }
    }

    // ---------- repeatable blocks ----------
    // Popular products slider: also used when the API answers after the 2.5s hold timeout.
    function fillPopular(L){
      var sw=document.querySelector('.mySwiper');
      if(sw && L.popular && L.popular.length){
        ['swiper-initialized','swiper-horizontal','swiper-watch-progress','swiper-3d','swiper-coverflow'].forEach(function(c){ sw.classList.remove(c); });
        var wr=sw.querySelector('.swiper-wrapper'); wr.removeAttribute('style'); wr.removeAttribute('id'); wr.removeAttribute('aria-live');
        wr.innerHTML=L.popular.map(function(i){
          return '<div class="swiper-slide"><a href="'+esc(url(i.link)||'#')+'"><img alt="'+esc(i.title)+'" class="img-fluid" src="'+esc(url(i.image))+'"/><h4>'+esc(i.title)+'</h4></a></div>';
        }).join('');
      }
      if(typeof window.cmftInitCommonSwipers==='function') setTimeout(window.cmftInitCommonSwipers,0);
    }
    function applyLists(L){
      if(!L) return;
      // footer
      var f=document.querySelector('footer.bg-light');
      if(f){
        var uls=f.querySelectorAll('.col-md-6 .col-4 ul');
        [['footer_about',0],['footer_service',1],['footer_help',2]].forEach(function(p){
          if(L[p[0]] && uls[p[1]]) uls[p[1]].innerHTML=L[p[0]].map(function(i){ return '<li><a href="'+esc(url(i.link)||'#')+'">'+esc(i.title)+'</a></li>'; }).join('');
        });
        var CLS={facebook:['btn-facebook','fa-facebook-f'],instagram:['btn-instagram','fa-instagram'],youtube:['btn-youtube','fa-youtube'],twitter:['btn-twitter','fa-twitter'],linkedin:['btn-twitter','fa-linkedin-in']};
        [['social_comfort','.social-icon-foam .footer-social'],['social_sleeptime','.social-icon-sleeptime .footer-social']].forEach(function(p){
          var box=f.querySelector(p[1]);
          if(box && L[p[0]]) box.innerHTML=L[p[0]].map(function(i){ var c=CLS[i.title]||CLS.facebook; return '<a class="'+c[0]+' m-1" href="'+esc(i.link||'#')+'" target="_blank"><i class="fab '+c[1]+'"></i></a>'; }).join('');
        });
      }
      // homepage: categories are rendered from the database by index.html (/active-categories),
      // so the admin content list must not overwrite them here.
      // homepage: features
      var fe=document.querySelector('.feature-item-box-wrap');
      if(fe && L.features && L.features.length) fe.innerHTML=L.features.map(function(i){
        return '<div class="col-2 col-md-2 col-lg-2"><div class="feature-item feature-item-8 d-flex justify-content-center"><div class="feature-icon text-center">'+
          '<img alt="'+esc(i.title)+'" class="img-fluid" src="'+esc(url(i.image))+'"/><h6>'+esc(i.title)+'</h6></div>'+
          '<div class="feature-info p-1"><p>'+esc(i.text)+'</p></div></div></div>';
      }).join('');
      // homepage: popular products 3D slider (Swiper is initialised later, on ready)
      fillPopular(L);
      // homepage: promotional videos
      var vr=document.querySelector('.media-product .container > .row');
      if(vr && Array.isArray(L.videos)){
        // only videos that are really set up in the admin (thumbnail + link) are shown
        var okVideos=L.videos.filter(function(i){ return i && i.image && i.link && i.link!=='#'; });
        var vsec=document.getElementById('cmft-promotional-videos');
        vr.innerHTML=okVideos.map(function(i){
          return '<div class="col-6 col-md-6 col-lg-3 media-video"><img alt="'+esc(i.title)+'" class="img-thumbnail video-img-responsive" decoding="async" height="450" loading="eager" src="'+esc(url(i.image))+'" style="height: auto;" width="600"/>'+
            '<a class="video popup-youtube" data-gallery="youtubevideos" data-title="'+esc(i.title)+'" data-toggle="lightbox" data-width="1024" href="'+esc(url(i.link)||'#')+'"><i class="fas fa-play youtube-play"></i></a></div>';
        }).join('');
        // a video whose thumbnail file is missing is removed; no videos left = no section
        function syncVid(){ if(vsec) vsec.style.display=vr.children.length?'':'none'; }
        $$('img',vr).forEach(function(im){ im.addEventListener('error',function(){ var c=im.closest('.media-video'); if(c) c.remove(); syncVid(); }); });
        syncVid(); showVid();
      }
      // "All Social Media Videos" page: thumbnails + YouTube links from the admin
      var avRow=document.getElementById('all-videos-row');
      if(avRow){
        var hasDedicatedVideos=Array.isArray(L.all_videos) && L.all_videos.length>0;
        var allVideos=hasDedicatedVideos
          ? L.all_videos
          : (Array.isArray(L.videos) ? L.videos : []);
        var usableFallbackVideos=allVideos.filter(function(i){ return i.image && i.link && i.link!=='#'; });
        if(hasDedicatedVideos || !allVideos.length || usableFallbackVideos.length){
          var videosToRender=hasDedicatedVideos ? allVideos : usableFallbackVideos;
          avRow.innerHTML=videosToRender.map(function(i){
            return '<div class="col-12 col-md-6 col-lg-4 media-video"><img alt="'+esc(i.title)+'" class="img-thumbnail video-img-responsive" src="'+esc(url(i.image))+'"/>'+
              '<a class="video popup-youtube" data-gallery="youtubevideos" data-title="'+esc(i.title)+'" data-toggle="lightbox" data-width="1024" href="'+esc(url(i.link)||'#')+'"><i class="fas fa-play youtube-play"></i></a></div>';
          }).join('');
          if(!videosToRender.length) avRow.innerHTML='<div class="col-12"><p class="text-muted">No videos found.</p></div>';
          setText(document.getElementById('all-videos-count'),videosToRender.length);
        }
      }
      // homepage: brand banners + headings
      var secs=$$('section.product-list');
      (L.brand_sections||[]).forEach(function(b,idx){
        var sec=secs[idx]; if(!sec) return;
        var im=sec.querySelector('.foam-mattress-aram-banner img'); if(im && b.image) im.setAttribute('src',url(b.image));
        setText(sec.querySelector('.section-heading h4'),b.title);
      });
    }

    // ---------- product grids (from the products table) ----------
    function card(p){
      var link='product/'+p.slug+'.html', img=p.image||'images/logo.jpg';
      return '<div class="col-6 col-md-3 mb-4"><div class="item h-100"><div class="card list-item bg-white rounded overflow-hidden shadow-sm h-100">'+
        '<a class="img-hover-zoom-n-brightness d-block overflow-hidden" href="'+esc(url(link))+'" style="aspect-ratio:4/3;"><img alt="'+esc(p.name)+'" class="card-img-top w-100 h-100" decoding="async" fetchpriority="high" loading="eager" src="'+esc(url(img))+'" style="object-fit:cover;"/>'+
        '<span class="one"></span><span class="two"></span><span class="three"></span><span class="four"></span></a>'+
        '<div class="card-body p-3 d-flex flex-column justify-content-between"><div class="card-body-title">'+
        '<a href="'+esc(url(link))+'"><h6 class="card-title">'+esc(p.name)+'</h6></a>'+
        '<div class="cmft-product-price">৳ '+Number(p.price||0).toLocaleString("en-BD",{maximumFractionDigits:2})+'</div></div>'+
        '<div class="card-body-link w-100">'+
        '<div class="cmft-btn-group">'+
        '<a class="cmft-btn-explore" href="'+esc(url(link))+'"><i class="fas fa-eye"></i> Explore</a>'+
        '<a class="cmft-btn-buynow cmft-buy-now" data-product-slug="'+esc(p.slug)+'" href="#"><i class="fas fa-bolt"></i> Buy Now</a>'+
        '</div>'+
        '<a class="cmft-btn-cart cmft-add-to-cart" data-product-slug="'+esc(p.slug)+'" href="#"><i class="fas fa-shopping-cart"></i> Add to Cart</a></div></div></div></div></div>';
    }
    function applyProducts(d){
      var secs=$$('section.product-list');
      var picks=(d.lists&&d.lists.brand_products)||[];
      if(secs.length<5 || !picks.length) return Promise.resolve();
      var slugs=picks.map(function(i){ return i.link; }).filter(Boolean);
      return fetch(API+'/products?per_page=200&slugs='+encodeURIComponent(slugs.join(',')),{headers:{'Accept':'application/json'}})
        .then(function(r){ return r.ok ? r.json() : null; })
        .then(function(j){
          var rows=j && (j.data||j); if(!rows || released) return;
          var map={}; rows.forEach(function(p){ map[p.slug]=p; });
          var keys=((d.lists.brand_sections)||[]).map(function(b){ return b.link; }); keys[4]='all';
          keys.forEach(function(key,idx){
            var sec=secs[idx], grid=sec && sec.querySelector('.section-heading + .row');
            if(!grid) return;
            var html=picks.filter(function(i){ return i.text===key && map[i.link]; }).map(function(i){ return card(map[i.link]); }).join('');
            if(html) grid.innerHTML=html;
          });
        }).catch(function(){});
    }

    fetch(API+'/site/content',{headers:{'Accept':'application/json'}})
      .then(function(r){ return r.ok ? r.json() : null; })
      .then(function(d){
        if(!d) {
          setHeroSlides([]);
          return;
        }
        setHeroSlides(d.hero);
        if(released){ fillPopular(d.lists||{}); applyContactPage(d.settings,d.lists); return; }
        applySettings(d.settings); applyLists(d.lists); applyContactPage(d.settings,d.lists);
        return applyProducts(d);
      })
    .catch(function(error){
      setHeroSlides([]);
      console.error('Store content could not be loaded:', error);
    })
      .then(release);
  })();

 const request = async (path, opts = {}) => {
    const r = await fetch(API + path, {
        credentials: 'same-origin',
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            ...(opts.headers || {})
        },
        ...opts
    });

    let d = {};
    try {
        d = await r.json();
    } catch (e) {}

    // Guest user à¦¹à¦²à§‡ 401 error à¦¨à¦¾ à¦›à§à§œà§‡ null return à¦•à¦°à¦¬à§‡
    if (r.status === 401 && path === '/auth/me') {
        return null;
    }

    if (!r.ok) {
        const err = new Error(
            d.message ||
            Object.values(d.errors || {}).flat().join(' ') ||
            ('Request failed: ' + r.status)
        );

        err.status = r.status;
        throw err;
    }

    return d;
};
  function toast(msg){
    if(window.toastr&&toastr.info){toastr.info(msg);return}
    const n=document.createElement('div');
    n.textContent=msg;
    n.style='position:fixed;right:20px;bottom:20px;background:#111;color:#fff;padding:12px 16px;border-radius:8px;z-index:99999';
    document.body.appendChild(n);
    setTimeout(()=>n.remove(),2600);
  }

  function openLoginModal(){
    const m=document.getElementById('login');
    if(m){ m.classList.add('cmft-auth-open'); m.setAttribute('aria-hidden','false'); document.body.style.overflow='hidden'; }
  }

  window.CMFTShop={
    register:(data)=>request('/auth/register',{method:'POST',body:JSON.stringify(data)}),
    login:(data)=>request('/auth/login',{method:'POST',body:JSON.stringify(data)}),
    logout:()=>request('/auth/logout',{method:'POST'}),
    me:()=>request('/auth/me'),
    products:()=>request('/products?per_page=100'),
    cart:()=>request('/cart'),
    addToCart:(product_id,quantity=1)=>request('/cart',{method:'POST',body:JSON.stringify({product_id,quantity})}).then(r=>{cartChanged();return r;}),
    updateCart:(id,quantity)=>request('/cart/'+id,{method:'PATCH',body:JSON.stringify({quantity})}).then(r=>{cartChanged();return r;}),
    removeCart:(id)=>request('/cart/'+id,{method:'DELETE'}).then(r=>{cartChanged();return r;}),
    checkout:(data)=>request('/orders',{method:'POST',body:JSON.stringify(data)}),
    orders:()=>request('/my-orders'),
    profile:(data)=>request('/profile',{method:'PUT',body:JSON.stringify(data)})
  };

  // Static mapping for instant zero-latency slug-to-ID lookups
  const STATIC_SLUGS = {
    "travel-bed": 1,
    "folding-foam-mattress": 2,
    "comfort-foam-sofa-foam-set-gold-plus": 3,
    "comfort-sofa-foam-set-comfort-hd": 4,
    "comfort-sofa-foam-set-rubber-gold": 5,
    "comfort-sofa-foam-set-3d-gold": 6,
    "comfort-sofa-foam-set-comfort2026": 7,
    "comfort-sofa-foam-set-super": 8,
    "elegance-euro-top-mattress": 9,
    "spring-fairy-spring-mattress-regular": 10,
    "spring-fairy-spring-mattress-exclusive": 11,
    "ortho-care-hard-cotton-felt-mattress": 12,
    "ortho-solid-hard-rebonded-foam-mattress": 13,
    "standard-rebonded-foam-mattress": 14,
    "ortho-gold-mattress": 15,
    "dream-plus-memory-foam-mattress": 16,
    "aerolatex-soft-latex-layer-mattress": 17,
    "ortho-plus-economy-felt-mattress": 18,
    "aram-flexi-economy-regular-mattress": 19,
    "aram-relax-mattress": 20,
    "aram-relax-head-pillow-with-cover": 21,
    "aram-side-pillow-bolster": 22,
    "aram-organic-cotton-head-pillow": 23,
    "aram-fiber-head-pillow": 24,
    "aram-fiber-cushion": 25,
    "neck-pillow-regular": 26,
    "fiber-head-pillow": 27,
    "side-pillow-bolster": 28,
    "heart-shape-valentine-pillow": 29,
    "executive-head-pillow": 30,
    "neck-pillow-large": 31
  };

  let userAuthChecked = false;
  let currentUser = null;

  // ---- product catalog cache, used to resolve the "Add to Cart" buttons'
  // data-product-slug to a real database id ----
  let productsBySlug=null;
  async function loadProducts(){
    if(productsBySlug) return productsBySlug;
    try {
      const cached = sessionStorage.getItem('cmft_catalog_cache');
      if(cached){
        productsBySlug = JSON.parse(cached);
        return productsBySlug;
      }
    } catch(e){}

    productsBySlug={};
    try{
      const res=await CMFTShop.products();
      const list=res.data||res;
      list.forEach(p=>{ productsBySlug[p.slug]=p; });
      try { sessionStorage.setItem('cmft_catalog_cache', JSON.stringify(productsBySlug)); } catch(e){}
    }catch(e){ /* catalog fetch failed */ }
    return productsBySlug;
  }

  // ---- cart sidebar rendering: replaces the static demo markup with the
  // logged-in user's real cart every time it changes ----
  const money=(n)=>'৳'+Number(n||0).toFixed(2);

  function cartItemHtml(item){ 
    const p = item.product || {}; 
 
    const name = String( 
      p.name || ('Product #' + item.product_id) 
    ); 
 
    const price = Number(p.price || 0); 
 
    const quantity = Math.max( 
      1, 
      Number(item.quantity || 1) 
    ); 
 
    const imagePath = String( 
      p.image || 'images/1-0000-layer-8_500x500.webp' 
    ).replace(/^\/+/, ''); 
 
    const imageUrl = (BASE || '') + '/' + imagePath; 
 
    const slug = String(p.slug || ''); 
 
    const productUrl = slug 
      ? (BASE || '') + '/product/' + encodeURIComponent(slug) + '.html' 
      : '#'; 
 
    return `<div class="cart-list-product" data-cart-item-id="${item.id||''}" data-product-id="${item.product_id}"> 
<a class="float-right remove-cart" href="#"> 
<i class="icofont icofont-close-circled"></i> 
</a> 
 
<img 
  alt="${name}" 
  class="img-fluid" 
  src="${imageUrl}" 
  onerror="this.onerror=null;this.src='${(BASE || '')}/images/1-0000-layer-8_500x500.webp';" 
/> 
 
<h5> 
  <a href="${productUrl}">${name}</a> 
</h5> 
 
<p class="f-14 mb-0 text-dark float-right"> 
  ${money(price)} 
</p> 
 
<span class="count-number float-left"> 
<button class="btn btn-outline-secondary btn-sm left dec"> 
  <i class="icofont-minus"></i> 
</button> 
 
<input 
  class="count-number-input" 
  readonly="" 
  type="text" 
  value="${quantity}" 
/> 
 
<button class="btn btn-outline-secondary btn-sm right inc"> 
  <i class="icofont-plus"></i> 
</button> 
</span> 
 
</div>`; 
  } 
 
  function setCartCount (n){
    document.querySelectorAll('.cart-badge strong, .cart-nav strong').forEach(el=>el.textContent=n);
    try{window.dispatchEvent(new CustomEvent('cmft:cart-count',{detail:{count:n}}));}catch(e){}
    const header=document.querySelector('.cart-sidebar-header .text-info');
    if(header) header.textContent=`(${n} item${n===1?'':'s'})`;
  }

  async function renderCart() {
    const body = document.querySelector('.cart-sidebar-body');
    const footer = document.querySelector('.cart-sidebar-footer');

    if (!body) return;

    // Login à¦¨à¦¾ à¦¥à¦¾à¦•à¦²à§‡ Cart API call à¦•à¦°à¦¬à§‡ à¦¨à¦¾
    if (!currentUser || !currentUser.id) {
        const products=await loadProducts(), byId={};
        Object.keys(products).forEach(k=>byId[products[k].id]=products[k]);
        const guestItems=readGuestCart().map(i=>Object.assign({},i,{product:i.product||byId[i.product_id]})).filter(i=>i.product);
        if(footer) footer.style.display='';
        if(!guestItems.length){body.innerHTML='<p class="p-3 mb-0">Your cart is empty.</p>';setCartCount(0);const t=footer&&footer.querySelector('button strong');if(t)t.textContent=money(0);return;}
        body.innerHTML=guestItems.map(cartItemHtml).join('');
        const qty=guestItems.reduce((s,i)=>s+Number(i.quantity||1),0), total=guestItems.reduce((s,i)=>s+Number(i.product.price||0)*Number(i.quantity||1),0);
        setCartCount(qty);const t=footer&&footer.querySelector('button strong');if(t)t.textContent=money(total);const sub=footer&&footer.querySelector('.cart-store-details p strong');if(sub)sub.textContent=money(total);
        return;
    }

    let items = [];

    try {
        items = await CMFTShop.cart();
    } catch (e) {
        body.innerHTML =
            '<p class="p-3 mb-0">Please log in to see your cart.</p>';

        if (footer) {
            footer.style.display = 'none';
        }

        setCartCount(0);
        return;
    }
    if(footer){
      footer.style.display='';
      const savingsLine=footer.querySelector('.cart-store-details h6');
      if(savingsLine) savingsLine.style.display='none';
      const deliveryLine=footer.querySelectorAll('.cart-store-details p')[1];
      if(deliveryLine) deliveryLine.style.display='none';
    }
    if(!items.length){
      body.innerHTML='<p class="p-3 mb-0">Your cart is empty.</p>';
      setCartCount(0);
      const totalStrong=footer && footer.querySelector('button strong');
      if(totalStrong) totalStrong.textContent=money(0);
      const subtotalEl=footer && footer.querySelector('.cart-store-details p strong');
      if(subtotalEl) subtotalEl.textContent=money(0);
      return;
    }
    body.innerHTML=items.map(cartItemHtml).join('');
    const totalQty=items.reduce((s,i)=>s+i.quantity,0);
    const subtotal=items.reduce((s,i)=>s+Number((i.product&&i.product.price)||0)*i.quantity,0);
    setCartCount(totalQty);
    if(footer){
      const subtotalEl=footer.querySelector('.cart-store-details p strong');
      if(subtotalEl) subtotalEl.textContent=money(subtotal);
      const totalStrong=footer.querySelector('button strong');
      if(totalStrong) totalStrong.textContent=money(subtotal);
    }
  }

  async function handleAddToCart(id, btn){
    if(!userAuthChecked){currentUser=await CMFTShop.me().catch(()=>null);userAuthChecked=true;}

    // The same product can only be added to the cart once.
    let alreadyInCart=false;
    try{
      if(currentUser&&currentUser.id){
        const rows=await CMFTShop.cart();
        alreadyInCart=Array.isArray(rows)&&rows.some(r=>Number(r.product_id)===Number(id));
      }else{
        alreadyInCart=readGuestCart().some(i=>Number(i.product_id)===Number(id));
      }
    }catch(e){}
    if(alreadyInCart){
      toast('This product is already in your cart.');
      if(btn){
        const html=btn.innerHTML;
        btn.innerHTML='<i class="icofont-check-circled"></i> Already in cart';
        btn.style.pointerEvents='none';
        setTimeout(()=>{btn.innerHTML=html;btn.style.pointerEvents='';},1200);
      }
      return;
    }

    // Instant optimistic UI feedback
    let originalHtml = '';
    if(btn){
      originalHtml = btn.innerHTML;
      btn.innerHTML = '<i class="icofont-check-circled"></i> Added!';
      btn.style.pointerEvents = 'none';
    }

    // Optimistically increment badge
    const badges = document.querySelectorAll('.cart-badge strong, .cart-nav strong');
    badges.forEach(el => {
      const current = parseInt(el.textContent, 10) || 0;
      el.textContent = current + 1;
    });

    if(!currentUser || !currentUser.id){
      try{
        const products=await loadProducts(), product=Object.keys(products).map(k=>products[k]).find(p=>Number(p.id)===Number(id));
        if(!product) throw new Error('This product could not be found.');
        const items=readGuestCart(), existing=items.find(i=>Number(i.product_id)===Number(id));
        if(existing) existing.quantity=Number(existing.quantity||1)+1; else items.push({product_id:Number(id),quantity:1,product});
        writeGuestCart(items);toast('Added to cart');renderCart();
      }catch(err){toast(err.message||'Could not add to cart.');}
      if(btn)setTimeout(()=>{btn.innerHTML=originalHtml;btn.style.pointerEvents='';},1200);
      return;
    }
    try {
      await CMFTShop.addToCart(id, 1);
      toast('Added to cart');
      renderCart();
    } catch(err){
      if(err.status === 401){
        userAuthChecked = true;
        currentUser = null;
        toast('Please log in to add items to your cart.');
        openLoginModal();
      } else {
        toast(err.message || 'Could not add to cart.');
      }
      renderCart();
    } finally {
      if(btn){
        setTimeout(() => {
          btn.innerHTML = originalHtml;
          btn.style.pointerEvents = '';
        }, 1200);
      }
    }
  }

  async function addToCartBySlug(slug, btn){
    const id = STATIC_SLUGS[slug] || (await loadProducts())[slug]?.id;
    if(!id){ toast('This product could not be found.'); return; }
    return handleAddToCart(id, btn);
  }

  document.addEventListener('click', async e=>{
    // Buy Now button handling
    const buyBtn=e.target.closest('.cmft-buy-now');
    if(buyBtn){
      e.preventDefault();

      const slug=buyBtn.dataset.productSlug;
      let pid=Number(buyBtn.dataset.productId);
      if(!pid && slug){
        const prods=await loadProducts();
        pid=STATIC_SLUGS[slug] || prods[slug]?.id;
      }
      if(pid){
        try {
          await handleAddToCart(pid, buyBtn);
        } catch(err) {}
      }
      window.location.href = (BASE || '') + '/checkout';
      return;
    }

    // Add to Cart buttons on product cards
    const cartBtn=e.target.closest('.cmft-add-to-cart');
    if(cartBtn){
      e.preventDefault();
      const pid=Number(cartBtn.dataset.productId);
      if(pid){
        return handleAddToCart(pid, cartBtn);
      }
      if(cartBtn.dataset.productSlug){
        return addToCartBySlug(cartBtn.dataset.productSlug, cartBtn);
      }
    }


    // Legacy opt-in: any element marked up with a real numeric product id
    const idBtn=e.target.closest('[data-add-to-cart]');
    if(idBtn){
      e.preventDefault();
      const id=Number(idBtn.dataset.productId||idBtn.getAttribute('data-add-to-cart'));
      if(!id){ toast('Product ID missing.'); return; }
      try{ for(let n=0;n<Number(idBtn.dataset.quantity||1);n++) await handleAddToCart(id,null); }
      catch(err){ if(err.status===401){ toast('Please log in first.'); openLoginModal(); } else toast(err.message); }
      return;
    }

    // Cart sidebar: remove item
    const removeBtn=e.target.closest('.cart-list-product .remove-cart');
    if(removeBtn){
      e.preventDefault();
      const row=removeBtn.closest('.cart-list-product');
      const id=row&&row.dataset.cartItemId;
      if(!currentUser || !currentUser.id){const pid=Number(row&&row.dataset.productId);writeGuestCart(readGuestCart().filter(i=>Number(i.product_id)!==pid));renderCart();return;}
      if(!id) return;
      try{ await CMFTShop.removeCart(id); renderCart(); }catch(err){ toast(err.message); }
      return;
    }

    // Cart sidebar: quantity +/-
    const stepBtn=e.target.closest('.cart-list-product .inc, .cart-list-product .dec');
    if(stepBtn){
      e.preventDefault();
      const row=stepBtn.closest('.cart-list-product');
      const id=row&&row.dataset.cartItemId;
      const input=row&&row.querySelector('.count-number-input');
      if(!input) return;
      let qty=parseInt(input.value,10)||1;
      qty=stepBtn.classList.contains('inc')?qty+1:Math.max(1,qty-1);
      if(!currentUser || !currentUser.id){const pid=Number(row&&row.dataset.productId),items=readGuestCart(),item=items.find(i=>Number(i.product_id)===pid);if(item){item.quantity=qty;writeGuestCart(items);renderCart();}return;}
      if(!id)return;
      try{ await CMFTShop.updateCart(id, qty); renderCart(); }catch(err){ toast(err.message); }
      return;
    }

    // Proceed to Checkout: navigate to /checkout
    const checkoutBtn=e.target.closest('.cart-sidebar-footer .btn-primary');
    if(checkoutBtn){
      e.preventDefault();
      if(!userAuthChecked){currentUser=await CMFTShop.me().catch(()=>null);userAuthChecked=true;}
      window.location.href = (BASE || '') + '/checkout';
      return;
    }

    // User navbar logout action
    const logoutBtn=e.target.closest('.cmft-logout-action');
    if(logoutBtn){
      e.preventDefault();
      try{
        await CMFTShop.logout();
        window.location.reload();
      } catch(err){
        window.location.reload();
      }
      return;
    }
  });

  async function updateAuthNav(){
    const navs = document.querySelectorAll('.profile-nav-right');
    if(!navs.length) return;
    navs.forEach(nav => nav.classList.remove('d-none'));

    let user = null;
    try {
      user = await CMFTShop.me();
    } catch(e){}

    userAuthChecked = true;
    currentUser = user;
    window.__CMFT_USER = user;
   
navs.forEach(nav => {
    nav.classList.toggle('cmft-user-in', !!(user && user.id));

    const userItem = nav.querySelector('li.cmft-account-nav-item') ||
                     nav.querySelector('li:first-child');

    if (!userItem) return;

    if (user && user.id) {
        const b = BASE || '';
        const isAdmin = !!user.is_admin;

        const adminLink = isAdmin
            ? `<a class="dropdown-item" href="${b}/admin" target="_blank">
                 <i class="icofont-dashboard"></i> Admin Panel
               </a>`
            : '';

        // Admin-এর ক্ষেত্রে শুধু navbar-এ নাম লুকাবে
        userItem.innerHTML = `
            <div class="dropdown">
                <a class="nav-link dropdown-toggle ml-0 ${isAdmin ? 'cmft-admin-account-link' : ''}"
                   href="#"
                   id="cmftUserMenu"
                   data-toggle="dropdown"
                   aria-haspopup="true"
                   aria-expanded="false">
                    <i class="icofont-ui-user"></i>
                    ${isAdmin ? '' : (user.name || 'Account')}
                </a>

                <div class="dropdown-menu dropdown-menu-right shadow-sm border-0"
                     aria-labelledby="cmftUserMenu"
                     style="min-width:180px;z-index:99999;">

                    <a class="dropdown-item" href="${b}/account">
                        <i class="icofont-user-alt-3"></i> My Account
                    </a>

                    <a class="dropdown-item" href="${b}/orders">
                        <i class="icofont-package"></i> My Orders
                    </a>

                    <a class="dropdown-item" href="${b}/profile">
                        <i class="icofont-ui-settings"></i> Profile Settings
                    </a>

                    ${adminLink}

                    <div class="dropdown-divider"></div>

                    <a class="dropdown-item cmft-logout-action" href="#">
                        <i class="icofont-logout"></i> Logout
                    </a>
                </div>
            </div>
        `;
    } else {
        userItem.innerHTML = `
            <a class="nav-link ml-0" data-target="#login" data-toggle="modal" href="#">
                <i class="icofont-ui-user"></i> Login/Sign Up
            </a>
            <a class="nav-link ml-0" href="${BASE || ''}/?cart=1">
                <i class="icofont-cart"></i> Cart
                <span class="badge badge-light cart-nav"><strong>0</strong></span>
            </a>
        `;
    }
});

  }

  // Instant hover prefetching: when user hovers over any product link,
  // the page is fetched in the background so clicking it opens in 0ms!
  document.addEventListener('mouseover', function(e){
    const link = e.target.closest('a[href*=".html"]');
    if(link && !link.dataset.prefetched){
      link.dataset.prefetched = '1';
      const href = link.getAttribute('href');
      if(href && !href.startsWith('#') && !href.startsWith('http') && !href.startsWith('mailto') && !href.startsWith('tel')){
        const pre = document.createElement('link');
        pre.rel = 'prefetch';
        pre.href = href;
        document.head.appendChild(pre);
      }
    }
  }, { passive: true });

  document.querySelectorAll('form[data-checkout-form]').forEach(f=>f.addEventListener('submit',async e=>{
    e.preventDefault();
    try{
      const items=JSON.parse(f.dataset.items||'[]');
      const data=Object.fromEntries(new FormData(f));
      data.items=items;
      const o=await CMFTShop.checkout(data);
      toast('Order #'+o.id+' placed successfully');
      f.reset();
      renderCart();
    }catch(err){ toast(err.message); }
  }));

  // Fix product page images & inject Buy Now buttons next to Explore buttons
  function fixImagesAndInjectBuyButtons(){
    const root = /\/(pages|product|brand)\/[^\/]*$/.test(location.pathname) ? '../' : '';
    // 1. Fix product detail page image src & fslightbox from ref attribute
    document.querySelectorAll('img[ref], .shop-detail-slider img').forEach(img => {
      const ref = img.getAttribute('ref');
      if(ref){
        let resolvedRef = ref;
        if(root && !ref.startsWith('http') && !ref.startsWith('../')) {
          resolvedRef = '../' + ref.replace(/^\//, '');
        }
        img.src = resolvedRef;
        const container = img.closest('.item, .shop-detail-slider');
        if(container){
          const a = container.querySelector('a[data-fslightbox]');
          if(a) a.href = resolvedRef;
        }
      }
    });

    document.querySelectorAll('a[data-fslightbox]').forEach(a => {
      if(a.href && a.href.includes('aram-comforter-0001s-0000')){
        const img = a.closest('.item, .shop-detail-slider')?.querySelector('img');
        if(img && img.src && !img.src.includes('aram-comforter-0001s-0000')){
          a.href = img.src;
        }
      }
    });

    // 2. Fix external Daraz Buy Now buttons
    document.querySelectorAll('a[href*="daraz.com.bd"]').forEach(a => {
      a.href = (BASE || '') + '/checkout';
      a.target = '_self';
      a.classList.add('cmft-buy-now');
    });

    // 3. Clean and format buttons inside card containers
    document.querySelectorAll('.card-body-link').forEach(container => {
      const cardEl = container.closest('.card, .list-item, .item');
      let slug = '';
      if(cardEl){
        const addCart = cardEl.querySelector('.cmft-add-to-cart');
        if(addCart && addCart.dataset.productSlug) slug = addCart.dataset.productSlug;
        else {
          const link = cardEl.querySelector('a[href*=".html"]');
          if(link){
            const parts = link.getAttribute('href').split('/');
            slug = parts[parts.length - 1].replace('.html', '');
          }
        }
      }

      const exploreBtn = container.querySelector('a[href*="product/"], a[href*="pages/"], .btn-outline-primary, .explore');
      const linkHref = exploreBtn ? exploreBtn.getAttribute('href') : '#';

      container.innerHTML = `
        <div class="cmft-btn-group">
          <a class="cmft-btn-explore" href="${linkHref}"><i class="fas fa-eye"></i> Explore</a>
          <a class="cmft-btn-buynow cmft-buy-now" data-product-slug="${slug}" href="#"><i class="fas fa-bolt"></i> Buy Now</a>
        </div>
        <a class="cmft-btn-cart cmft-add-to-cart" data-product-slug="${slug}" href="#"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
      `;
    });
  }

 document.addEventListener('DOMContentLoaded', async () => {
    await updateAuthNav();

    // A guest was redirected here from a login-only page (e.g. /checkout).
    // Show the login option right away instead of leaving them guessing why
    // they landed back on the homepage.
    if(!currentUser && /(^|[?&])login=1(&|$)/.test(window.location.search)){
      toast('Please log in to continue with your order.');
      openLoginModal();
    }

    await renderCart();

    // Arrived here via a "Cart" link (e.g. from the account/profile menu):
    // open the cart drawer straight away instead of making the user hunt
    // for the navbar icon.
    if(/(^|[?&])cart=1(&|$)/.test(window.location.search)){
      document.body.classList.add('toggled');
    }

    // Load products
    await loadProducts();

    // Fix images and inject Buy Now buttons
    fixImagesAndInjectBuyButtons();
    setTimeout(fixImagesAndInjectBuyButtons, 800);
});
})();


/* ---------------------------------------------------------------------------
 * Header "Contact" + "Call Now": ask permission before opening the dialpad.
 *  - header/nav "Contact" links, the header phone number and every tel: link
 *    (Call Now buttons) open a confirmation box instead of navigating/calling.
 *  - "Allow & Call" -> opens the phone dialpad (tel:) with the shop number.
 *  - "Not now" / Esc / click outside -> nothing happens.
 * The number comes from the admin "Phone number" setting (window.CMFT_PHONE).
 * ------------------------------------------------------------------------- */
(function(){
  'use strict';
  var FALLBACK_PHONE = '+8801613615646';
  var overlay = null;

  function shopPhone(){ return String(window.CMFT_PHONE || FALLBACK_PHONE).replace(/[^\d+]/g, ''); }
  function prettyPhone(n){ return n.replace(/^(\+88)(\d{2})(\d{4})(\d{5})$/, '$1 $2$3$4') || n; }

  function injectStyles(){
    if(document.getElementById('cmft-call-css')) return;
    var st = document.createElement('style');
    st.id = 'cmft-call-css';
    st.textContent =
      '#cmft-call-overlay{position:fixed;inset:0;z-index:2147483000;display:flex;align-items:center;justify-content:center;background:rgba(15,23,42,.55);padding:16px;font-family:Arial,Helvetica,sans-serif}'+
      '#cmft-call-box{background:#fff;border-radius:16px;max-width:360px;width:100%;padding:26px 22px 20px;text-align:center;box-shadow:0 20px 60px rgba(0,0,0,.35);animation:cmftCallIn .18s ease-out}'+
      '@keyframes cmftCallIn{from{transform:scale(.94);opacity:0}to{transform:scale(1);opacity:1}}'+
      '#cmft-call-box .cmft-call-ico{width:56px;height:56px;margin:0 auto 12px;border-radius:50%;background:#4904ca;color:#fff;display:flex;align-items:center;justify-content:center;font-size:24px}'+
      '#cmft-call-box h4{margin:0 0 6px;font-size:19px;color:#1f1f1f}'+
      '#cmft-call-box p{margin:0 0 18px;font-size:14px;color:#555;line-height:1.5}'+
      '#cmft-call-box .cmft-call-num{display:block;margin-top:4px;font-size:18px;font-weight:700;color:#4904ca;letter-spacing:.3px}'+
      '#cmft-call-box .cmft-call-actions{display:flex;gap:10px}'+
      '#cmft-call-box button{flex:1;border:0;border-radius:999px;padding:11px 14px;font-size:14px;font-weight:700;cursor:pointer}'+
      '#cmft-call-ok{background:#4904ca;color:#fff}#cmft-call-ok:hover{background:#26006e}'+
      '#cmft-call-no{background:#eef0f4;color:#333}#cmft-call-no:hover{background:#e0e3ea}'+
      '#cmft-call-box .cmft-call-alt{display:block;margin-top:14px;font-size:13px;color:#4904ca;text-decoration:underline}';
    document.head.appendChild(st);
  }

  function close(){
    if(overlay){ overlay.remove(); overlay = null; }
    document.removeEventListener('keydown', onKey, true);
  }
  function onKey(e){ if(e.key === 'Escape'){ e.preventDefault(); close(); } }

  function ask(number, contactUrl){
    injectStyles();
    close();
    overlay = document.createElement('div');
    overlay.id = 'cmft-call-overlay';
    overlay.setAttribute('role', 'dialog');
    overlay.setAttribute('aria-modal', 'true');
    overlay.innerHTML =
      '<div id="cmft-call-box">'+
        '<div class="cmft-call-ico"><i class="fas fa-phone fa-flip-horizontal"></i></div>'+
        '<h4>Call Comfort?</h4>'+
        '<p>Allow this site to open your phone\u2019s dialpad to call<span class="cmft-call-num"></span></p>'+
        '<div class="cmft-call-actions">'+
          '<button type="button" id="cmft-call-no">Not now</button>'+
          '<button type="button" id="cmft-call-ok">Allow &amp; Call</button>'+
        '</div>'+
        (contactUrl ? '<a class="cmft-call-alt" href="'+contactUrl+'">Open the Contact page instead</a>' : '')+
      '</div>';
    overlay.querySelector('.cmft-call-num').textContent = prettyPhone(number);
    document.body.appendChild(overlay);

    overlay.addEventListener('click', function(e){ if(e.target === overlay) close(); });
    overlay.querySelector('#cmft-call-no').addEventListener('click', close);
    overlay.querySelector('#cmft-call-ok').addEventListener('click', function(){
      close();
      window.location.href = 'tel:' + number;   // user allowed -> open the dialpad
    });
    document.addEventListener('keydown', onKey, true);
    overlay.querySelector('#cmft-call-ok').focus();
  }

  // Capture phase so it runs before any other click handler on the page.
  document.addEventListener('click', function(e){
    var a = e.target.closest && e.target.closest('a');
    if(!a || a.closest('#cmft-call-overlay')) return;

    var href = a.getAttribute('href') || '';
    var number = null, contactUrl = null;

    if(/^tel:/i.test(href)){
      number = href.replace(/^tel:/i, '').replace(/[^\d+]/g, '') || shopPhone();       // Call Now buttons
    } else if(/contact-us\.html(\?|#|$)/.test(href) && !a.closest('footer, .footer, .footer-fix-nav, .contact-page, #navbarTop, #main-nav') && !a.classList.contains('contact-page')){
      number = shopPhone();                                                            // header / nav "Contact"
      contactUrl = href;
    } else if(a.closest('.header-top') && a.querySelector('.icofont-iphone')){
      number = shopPhone();                                                            // header phone number
    }

    if(!number) return;
    e.preventDefault();
    e.stopPropagation();
    ask(number, contactUrl);
  }, true);
})();