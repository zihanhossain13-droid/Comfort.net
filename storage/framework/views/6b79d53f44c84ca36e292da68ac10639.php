<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><title><?php echo e(strtoupper($product->name)); ?> | comfort.com</title><!-- PRODUCTION2004-TEST --><meta name="csrf-token" content="<?php echo e(csrf_token()); ?>"/><script>window.cmftAppBasePath=<?php echo json_encode(rtrim(parse_url(url('/'), PHP_URL_PATH) ?: '', '/')); ?>;window.cmftAppUrl=function(path){return window.cmftAppBasePath+'/'+String(path).replace(/^\/+/, '');};</script><link href="../images/favicon.png" rel="icon" type="image/png"/><link href="<?php echo e(asset('frontend/assets/vendor/bootstrap/css/bootstrap.min.css')); ?>" rel="stylesheet"/><link href="<?php echo e(asset('frontend/assets/vendor/select2/css/select2-bootstrap.css')); ?>" rel="stylesheet"/><link href="<?php echo e(asset('frontend/assets/vendor/icofont/icofont.min.css')); ?>" rel="stylesheet"/><link href="<?php echo e(asset('frontend/assets/css/style.css')); ?>" rel="stylesheet"/><link href="<?php echo e(asset('frontend/assets/css/demo6b00.css')); ?>" rel="stylesheet"/><link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet"/><style>*{box-sizing:border-box}html,body{width:100%;min-height:100%}body{  margin:0;  background:#f1f4f8;  color:#222;  font-family:Arial,Helvetica,sans-serif;  font-size:13px;}a{text-decoration:none!important}.container{max-width:1180px;width:calc(100% - 40px);margin:0 auto}/* ================= HEADER ================= */.topbar{  min-height:64px;  background:#fff;  border-bottom:1px solid #ddd;  position:relative;  z-index:1000;}.nav-wrap{  min-height:64px;  background:#fff;  display:flex;  align-items:center;  position:relative;}.logo{  width:155px;  height:auto;  display:block;  flex-shrink:0;}.nav-list{  display:flex;  align-items:center;  gap:0;  margin:0 0 0 20px;  padding:0;  list-style:none;  height:64px;}.nav-list>li{  position:static;  white-space:nowrap;}.nav-link{  color:#343a40!important;  font-size:13px;  font-weight:500;  text-transform:uppercase;  padding:24px 0!important;  margin:0 0 0 20px;  display:block;}.nav-link:hover{color:#2a0845!important}.search-box{  margin-left:auto;  width:225px;  height:36px;  border-radius:20px;  background:#f5f5f5;  border:1px solid #e1e1e1;  display:flex;  align-items:center;  padding:0 8px 0 14px;  color:#999;  font-size:11px;  flex-shrink:0;}.search-box i{  margin-left:auto;  width:24px;  height:24px;  border-radius:50%;  background:#6d35b5;  color:#fff;  text-align:center;  line-height:24px;  font-size:11px;}.breadcrumb-bar{  min-height:36px;  background:#fff;  padding:11px 0;  color:#6d35b5;  font-size:11px;  border-bottom:1px solid #e4e7eb;  margin-top:64px;  margin-top:64px;}/* ================= PRODUCT TITLE ================= */.detail-title{  margin:18px 0 15px;  background:linear-gradient(90deg,#3b075b,#51178a);  color:#fff;  padding:12px 17px;  font-weight:700;  text-transform:uppercase;  font-size:14px;  line-height:1.2;  border-radius:2px;}.detail-title small{  display:block;  font-size:11px;  margin-top:4px;  font-weight:500;}/* ================= PRODUCT ================= */.product-card{  background:#fff;  border:1px solid #dce1e7;  padding:16px;  margin-bottom:20px;  box-shadow:0 1px 3px rgba(0,0,0,.03);}.product-grid{  display:grid;  grid-template-columns:minmax(0,46%) minmax(0,54%);  min-height:410px;}.gallery{  padding:0 18px 0 0;  position:relative;  min-width:0;}.main-image{  height:350px;  background:#f2eeee;  display:flex;  align-items:center;  justify-content:center;  overflow:hidden;  position:relative;  border:1px solid #eee;}.main-image img{  width:100%;  height:100%;  object-fit:contain;}.eye{  position:absolute;  right:12px;  top:12px;  color:#fff;  background:rgba(80,60,90,.38);  width:30px;  height:30px;  border-radius:50%;  display:flex;  align-items:center;  justify-content:center;  font-size:13px;}.arrow{  position:absolute;  top:50%;  transform:translateY(-50%);  width:30px;  height:30px;  border-radius:50%;  border:0;  background:rgba(100,75,115,.48);  color:#fff;  display:flex;  align-items:center;  justify-content:center;  font-size:12px;  cursor:pointer;  z-index:2;}.arrow:hover{background:#4b1374}.arrow.left{left:10px}.arrow.right{right:10px}.thumbs{  min-height:72px;  margin-top:8px;  display:flex;  gap:7px;  align-items:center;}.thumb{  width:68px;  height:64px;  background:#fff;  border:1px solid #ddd;  display:flex;  align-items:center;  justify-content:center;  cursor:pointer;  padding:2px;}.thumb:hover{border-color:#7b3e9e}.thumb.active{border:2px solid #4b1374}.thumb img{  width:100%;  height:100%;  object-fit:contain;}
.variant-thumbs{
  display:flex;
  gap:7px;
  align-items:center;
  flex-wrap:wrap;
  margin-top:8px;
}
.variant-thumb{
  width:58px;
  height:58px;
  background:#fff;
  border:1px solid #ddd;
  display:flex;
  align-items:center;
  justify-content:center;
  padding:2px;
  cursor:pointer;
  overflow:hidden;
}
.variant-thumb:hover{
  border-color:#7b3e9e;
}
.variant-thumb.active{
  border:2px solid #4b1374;
}
.variant-thumb img{
  width:100%;
  height:100%;
  object-fit:contain;
}.info{  padding:4px 5px 0 18px;  min-width:0;}.product-name{  font-size:25px;  color:#222;  margin:0 0 8px;  font-weight:400;  line-height:1.2;}.meta{  font-size:12px;  color:#555;  margin-bottom:10px;}.meta b{color:#555}.tag{  display:inline-block;  background:#13a4bd;  color:#fff;  padding:5px 8px;  font-size:10px;  margin-left:4px;  border-radius:2px;}.divider{  height:1px;  background:#ddd;  margin:11px 0;}.info h6{  font-size:13px;  margin:11px 0 7px;  color:#333;  font-weight:700;}.size-row{  display:flex;  gap:6px;  flex-wrap:wrap;}.size{  background:#16a7bd;  color:#fff;  border:0;  padding:7px 12px;  font-size:10px;  border-radius:2px;}.desc-grid{  display:grid;  grid-template-columns:1fr 1.2fr;  gap:22px;  font-size:11px;  line-height:1.65;  color:#444;}.desc-grid strong{  font-weight:600;  color:#555;}.use{  font-size:10px;  line-height:1.65;  color:#555;}.action-row{  display:flex;  justify-content:flex-start;  gap:10px;  margin-top:15px;}.action{  border:1px solid #3e0b63;  background:#fff;  color:#3e0b63;  padding:9px 17px;  font-size:10px;  font-weight:700;  border-radius:2px;}.action:hover{  background:#3e0b63;  color:#fff;}/* ================= RELATED ================= */.related{  background:#fff;  border-top:1px solid #d8dde4;  border-bottom:1px solid #d8dde4;  padding:28px 0 25px;}.related-head{  display:flex;  justify-content:space-between;  align-items:center;  margin-bottom:17px;}.related-head h5{  margin:0;  color:#4b1374;  font-size:15px;  font-weight:500;}.related-head a{  font-size:11px;  color:#7b3e9e;}.related-grid{  display:grid;  grid-template-columns:repeat(4,minmax(0,1fr));  gap:14px;}.related-card{  border:1px solid #e5e7eb;  background:#f5f7fa;  padding:7px;  text-align:center;  min-height:235px;}.related-image{  height:165px;  display:flex;  align-items:center;  justify-content:center;  background:#f0f3f7;  overflow:hidden;}.related-image img{  width:100%;  height:100%;  object-fit:contain;}.related-title{  min-height:43px;  font-size:10px;  color:#4b1374;  display:flex;  align-items:center;  justify-content:center;  line-height:1.3;  text-transform:uppercase;  padding:5px 3px;}.explore{  height:30px;  border:1px solid #4b1374;  color:#4b1374;  font-size:9px;  background:#fff;  width:100%;  cursor:pointer;}.explore:hover{  background:#4b1374;  color:#fff;}/* ================= FOOTER ================= */.footer{  background:#e9eef4;  border-top:1px solid #cfd6df;  margin-top:0;  padding:25px 0 0;}.footer-grid{  display:grid;  grid-template-columns:1.3fr 1fr 1.15fr .75fr 1fr;  gap:28px;}.footer h6{  font-size:11px;  text-transform:uppercase;  color:#3f2a4c;  margin:0 0 10px;  font-weight:700;}.footer p,.footer li,.footer a{  font-size:10px;  color:#555;  line-height:1.65;}.footer ul{  list-style:none;  padding:0;  margin:0;}.footer-brand{  font-size:16px;  font-weight:800;  color:#111;  margin-bottom:4px;}.footer-logo{  width:100px;  margin-bottom:6px;}.social i{  font-size:11px;  margin-right:10px;  color:#5c277d;}.copyright{  border-top:1px solid #d4dae2;  margin-top:20px;  padding:9px 0;  color:#555;  font-size:9px;}/* ================= LAPTOP / SMALL DESKTOP ================= */@media (max-width:1200px){  .container{max-width:1080px;width:calc(100% - 32px)}  .logo{width:140px}  .nav-list{gap:17px;margin-left:24px}  .nav-link{font-size:11px}  .search-box{width:195px}  .product-grid{grid-template-columns:minmax(0,47%) minmax(0,53%)}}/* 13-14 inch laptop widths */@media (max-width:1100px){  .container{width:calc(100% - 28px)}  .logo{width:125px}  .nav-list{gap:13px;margin-left:20px}  .nav-link{font-size:10px}  .search-box{width:175px;font-size:10px}  .main-image{height:320px}  .product-grid{min-height:380px}  .product-name{font-size:22px}  .desc-grid{font-size:10px;gap:14px}}/* Tablet */@media (max-width:900px){  .topbar,.nav-wrap{min-height:58px}  .logo{width:120px}  .nav-list{gap:10px;margin-left:16px}  .nav-link{font-size:9px;padding:21px 0}  .search-box{width:150px;height:32px;font-size:9px}  .dropdown{top:52px}  .product-grid{grid-template-columns:1fr}  .gallery{padding:0 0 18px}  .main-image{height:420px}  .info{padding:0}  .related-grid{grid-template-columns:repeat(2,minmax(0,1fr))}  .footer-grid{grid-template-columns:repeat(3,minmax(0,1fr))}}/* Mobile */@media (max-width:650px){  .container{width:calc(100% - 20px)}  .topbar,.nav-wrap{min-height:55px}  .logo{width:105px}  .nav-list{display:none}  .search-box{width:180px;height:32px}  .breadcrumb-bar{font-size:9px}  .detail-title{margin:12px 0 10px;font-size:12px}  .detail-title small{font-size:9px}  .product-card{padding:10px}  .main-image{height:300px}  .thumb{width:58px;height:55px}  .product-name{font-size:20px}  .desc-grid{grid-template-columns:1fr;gap:4px}  .related{padding:20px 0}  .related-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}  .related-card{min-height:190px}  .related-image{height:125px}  .footer-grid{grid-template-columns:1fr 1fr;gap:18px}}/* Very small mobile */@media (max-width:400px){  .search-box{width:145px;font-size:8px}  .related-grid{grid-template-columns:1fr}  .footer-grid{grid-template-columns:1fr}}</style><style id="cmft-twitter-auth-style">#login.login-modal-main{display:none;position:fixed;inset:0;z-index:99999;background:rgba(91,112,131,.55);align-items:center;justify-content:center;padding:18px;}#login.login-modal-main.cmft-auth-open{display:flex!important;}#login .login-content{width:min(100%,600px);max-height:92vh;overflow:auto;background:#fff;border-radius:18px;border:0;box-shadow:0 10px 40px rgba(0,0,0,.25);position:relative;}#login .login-modal{display:block!important;padding:0!important;}#login .login-modal-left{display:none!important;}#login .login-modal-right{width:100%!important;padding:38px 42px!important;}#login .close{position:absolute;right:18px;top:12px;z-index:2;font-size:28px;opacity:.7;}#login .nav-tabs-login{position:static!important;float:none!important;display:flex;gap:8px;border-bottom:1px solid #e6ecf0;margin:0 0 25px!important;padding:0;}#login .nav-link-login{flex:1;text-align:center;padding:12px 8px;border:0!important;border-radius:999px;color:#536471;font-weight:700;text-decoration:none;}#login .nav-link-login.active{background:#1d9bf0!important;color:#fff!important;}#login .tab-content .tab-pane{display:none;}#login .tab-content .tab-pane.active{display:block;}#login input{border:1px solid #cfd9de;border-radius:8px;padding:12px 14px;height:auto;}#login .btn-primary,#login button[type=submit]{background:#1d9bf0;border:0;border-radius:999px;font-weight:700;padding:11px 20px;}@media(max-width:480px){#login .login-modal-right{padding:32px 22px!important;}}</style><style id="cmft-auth-layout-fix">#login.login-modal-main{display:none!important;position:fixed;inset:0;z-index:999999;background:rgba(15,23,42,.58);align-items:center;justify-content:center;padding:16px;overflow-y:auto}#login.login-modal-main.cmft-auth-open{display:flex!important}#login .modal-dialog{width:100%;max-width:560px;margin:0!important}#login .login-content{width:100%;max-height:calc(100vh - 32px);overflow:auto;border:0;border-radius:22px;background:#fff;box-shadow:0 20px 70px rgba(0,0,0,.28)}#login .modal-body{padding:0!important} #login .login-modal{display:block!important}#login .login-modal-left,#login .login-modal> .row> .col-lg-6:first-child{display:none!important}#login .login-modal> .row> .col-lg-6:last-child{width:100%;max-width:100%;flex:0 0 100%}#login .login-modal-right{width:100%!important;padding:38px 42px!important}#login .close-top-right{top:12px;right:16px;z-index:5;border:0;background:transparent;font-size:28px}#login .nav-tabs-login{position:static!important;display:flex;gap:8px;border:0!important;margin:0 0 24px!important;padding:0!important}#login .nav-tabs-login li{flex:1} #login .nav-link-login{display:block;width:100%;text-align:center;padding:11px 8px;border-radius:999px!important;color:#536471;font-weight:700}#login .nav-link-login.active{background:#1d9bf0!important;color:#fff!important}#login .tab-content .tab-pane{display:none} #login .tab-content .tab-pane.active{display:block}#login input{width:100%;box-sizing:border-box;border:1px solid #cfd9de;border-radius:10px;padding:12px 14px;height:auto}#login button[type=submit]{background:#1d9bf0;border:0;border-radius:999px;font-weight:700;padding:12px 20px}#login .cmft-auth-error{display:none;color:#b42318;background:#fff1f0;border-radius:8px;padding:10px;margin-bottom:12px;font-size:13px}@media(max-width:480px){#login .login-modal-right{padding:34px 22px!important}#login .login-content{border-radius:16px}}</style>


<style id="product-detail-reference-layout">
body{background:#f3f4f7;color:#292632;font-family:Arial,Helvetica,sans-serif}
.breadcrumb-bar{margin-top:64px;background:transparent;border:0;color:#62558a;padding:15px 0 4px}
.breadcrumb-bar a{color:#65519a}
.detail-title{margin:12px 0 15px;padding:13px 18px;background:linear-gradient(100deg,#482071,#8056ca);font-size:19px;letter-spacing:.3px;border-radius:3px}
.detail-title small{display:none}
.product-card{padding:17px;border:1px solid #d5c7e7;border-radius:4px;box-shadow:0 3px 12px rgba(59,30,92,.06)}
.product-grid{grid-template-columns:minmax(0,46%) minmax(0,54%);min-height:0}
.gallery{padding-right:19px}
.main-image{height:380px;background:#f5f5f7;border-color:#eceaf0;border-radius:3px}
.info{padding:4px 7px 0 18px}
.product-name{font-size:25px;font-weight:600;color:#292532;margin-bottom:13px}
.meta{display:flex;align-items:center;flex-wrap:wrap;gap:7px;margin-bottom:15px}
.meta b{font-weight:600;color:#514960}
.tag{margin-left:0;background:#efebf7;color:#563485;border:1px solid #e1d5f0;padding:5px 10px;border-radius:16px;font-size:11px}
.meta .tag:last-child{background:#f1f0f3;color:#59545f;border-color:#e5e2e9}
.info h6{font-size:14px;margin:12px 0 8px;color:#40374b}
.divider{background:#eeeaf2;margin:13px 0}
.size{background:#7650b5;padding:7px 13px;border-radius:3px;font-size:11px}
.desc-grid{grid-template-columns:1fr 1fr;gap:20px;font-size:12px;line-height:1.7}
.desc-grid>div{min-width:0}
.desc-grid>div:first-child,.desc-grid>div:nth-child(2){padding:12px;background:#faf9fc;border:1px solid #eeeaf3;border-radius:3px}
.desc-grid strong{display:inline-block;margin-bottom:4px;color:#4b3b60;font-size:12px}
.use{font-size:12px;line-height:1.7;padding:2px 1px}
.action-row{justify-content:space-between;gap:12px;margin-top:18px}
.action{display:inline-flex;align-items:center;justify-content:center;gap:7px;min-height:40px;padding:10px 18px;border-color:#7045ac;color:#644092;font-size:12px;border-radius:4px}
.action:hover{background:#7045ac;color:#fff}
.cmft-add-to-cart{display:none}
.related{background:transparent;border:0;padding:21px 0 30px}
.related-head h5{font-size:18px;font-weight:600;color:#44305a}
.related-card{background:#fff;border-color:#e6e0ec;border-radius:4px;padding:9px}
.related-image{background:#faf9fc;border-radius:3px}
.related-title{font-size:11px;font-weight:600}
@media(max-width:767px){
  .breadcrumb-bar{margin-top:64px}
  .detail-title{font-size:16px}
  .product-card{padding:12px}
  .product-grid{grid-template-columns:1fr;gap:17px}
  .gallery{padding:0}
  .main-image{height:min(82vw,380px)}
  .info{padding:0}
  .desc-grid{grid-template-columns:1fr;gap:10px}
  .action-row{justify-content:flex-start;flex-wrap:wrap}
  .action{flex:1 1 140px}
  .related-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
}
</style><style id="product-detail-gallery-autoscroll">
.thumbs{display:block;width:100%;overflow:hidden}
.thumb-track{display:flex;width:max-content;animation:product-thumbs-rtl 28s linear infinite}
.thumbs:hover .thumb-track,.thumbs:focus-within .thumb-track{animation-play-state:paused}
.thumb-group{display:flex;flex:0 0 auto;gap:7px;align-items:center;padding:0 3px}
.thumb{flex:0 0 68px}
@keyframes product-thumbs-rtl{from{transform:translateX(0)}to{transform:translateX(-50%)}}
@media(prefers-reduced-motion:reduce){.thumb-track{animation:none}.thumb-group[aria-hidden="true"]{display:none}.thumbs{overflow-x:auto}}
</style><style id="product-detail-index-navbar-container-fix">
#navbarTop > .container,
#navbarTop .container {
  max-width: 1320px !important;
  width: 100% !important;
  padding-left: 8px !important;
  padding-right: 8px !important;
}
</style></head><body><div class="breadcrumb-bar"><div class="container"><a href="<?php echo e(url('/')); ?>">Home</a> &gt; <a href="<?php echo e(url('/product/all-products.html')); ?>">Products</a><?php if($product->category && strtolower($categoryName) !== 'products'): ?> &gt; <a href="<?php echo e($categoryLink); ?>"><?php echo e($categoryName); ?></a><?php endif; ?> &gt; <?php echo e($product->name); ?></div></div><main class="container"><div class="detail-title">PRODUCT DETAILS:<small>-- <?php echo e($product->name); ?> --</small></div><section class="product-card"><div class="product-grid"><div class="gallery"><div class="main-image"><?php if(count($images) > 1): ?><button aria-label="Previous image" class="arrow left" onclick="prevImage()"><i class="fas fa-chevron-left"></i></button><?php endif; ?><img alt="<?php echo e($product->name); ?>" id="mainProductImage" src="<?php echo e($images[0]); ?>" onerror="this.onerror=null;this.src='<?php echo e(asset('images/logo.jpg')); ?>'"/><?php if(count($images) > 1): ?><button aria-label="Next image" class="arrow right" onclick="nextImage()"><i class="fas fa-chevron-right"></i></button><?php endif; ?><span class="eye"><i class="far fa-eye"></i></span></div><?php if(count($images) > 1): ?>
<div class="thumbs" aria-label="Product images">
    <div class="thumb-track">
        <?php for($copy = 0; $copy < 2; $copy++): ?>
            <div class="thumb-group" <?php if($copy > 0): ?> aria-hidden="true" <?php endif; ?>>
                <?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button type="button"
                            class="thumb <?php echo e($i === 0 ? 'active' : ''); ?>"
                            data-image-index="<?php echo e($i); ?>"
                            onclick="showImage(<?php echo e($i); ?>)"
                            aria-label="Show product image <?php echo e($i + 1); ?>"
                            <?php if($copy > 0): ?> tabindex="-1" <?php endif; ?>>
                        <img alt="" src="<?php echo e($img); ?>"/>
                    </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endfor; ?>
    </div>
</div>
<?php endif; ?>
<?php if($variantProducts->count() > 1): ?>
<div class="variant-thumbs">
    <?php $__currentLoopData = $variantProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $variant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(url('/product/' . $variant->slug . '.html')); ?>"
           class="variant-thumb <?php echo e($variant->id == $product->id ? 'active' : ''); ?>"
           aria-label="<?php echo e($variant->name); ?>">
            <img src="<?php echo e($variant->variant_image_url); ?>" alt="">
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php endif; ?>
 </div><div class="info"><h1 class="product-name"><?php echo e($product->name); ?></h1><div class="meta"><?php if($product->brand): ?><span class="tag"><?php echo e($product->brand->name); ?></span><?php endif; ?><span class="tag"><?php echo e($categoryName); ?></span></div><?php if(count($sizeList)): ?><div class="divider"></div><h6>Product Size:</h6><div class="size-row"><?php $__currentLoopData = $sizeList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sz): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span class="size"><?php echo e($sz); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div><?php endif; ?><div class="divider"></div>
<div class="desc-grid">
    <div>
        <?php if(filled($product->description)): ?>
            <strong>Description:</strong><br/>
            <?php echo nl2br(e($product->description)); ?>

        <?php else: ?>
            <strong>Description:</strong><br/>No description available.
        <?php endif; ?>
    </div>
    <?php if(count($benefitList)): ?>
        <div>
            <strong>Benefits:</strong><br/>
            <?php $__currentLoopData = $benefitList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bn): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo e($bn); ?><br/>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
 </div><?php echo filled($product->use_to) ? '<div class="use"><br/><strong>Use to:</strong><br/>' . e($product->use_to) . '</div>' : ''; ?><div class="divider"></div><div class="action-row"><a class="action" href="../pages/contact-us.html"><i class="fas fa-map-marker-alt"></i> Find Our Shop</a><a class="action cmft-buy-now" data-product-slug="<?php echo e($product->slug); ?>" href="#"><i class="fas fa-shopping-cart"></i> Buy Now</a><a class="action cmft-add-to-cart" data-product-slug="<?php echo e($product->slug); ?>" href="#"><i class="fas fa-plus"></i> Add to Cart</a></div></div></div></section></main><?php if($related->count()): ?><section class="related"><div class="container"><div class="related-head"><h5>You Might Also Like Related Items</h5><a href="product-search.html">View All Items</a></div><div class="related-grid"><?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><article class="related-card"><div class="related-image"><img alt="<?php echo e($r->name); ?>" src="<?php echo e(preg_match('#^(https?:)?//#', (string) $r->image) ? $r->image : asset(ltrim($r->image ?: 'images/logo.jpg', '/'))); ?>" onerror="this.onerror=null;this.src='<?php echo e(asset('images/logo.jpg')); ?>'"/></div><div class="related-title"><?php echo e($r->name); ?></div><button class="explore" onclick="location.href='<?php echo e(url('/product/' . $r->slug . '.html')); ?>'">Explore</button></article><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div></div></section><?php endif; ?><script>const images = <?php echo json_encode($images, 15, 512) ?>;let current = 0;function showImage(i){  current = i;  document.getElementById('mainProductImage').src = images[i];  document.querySelectorAll('.thumb').forEach((x,n)=>{    x.classList.toggle('active',n===i);  });}function nextImage(){  showImage((current+1)%images.length);}function prevImage(){  showImage((current-1+images.length)%images.length);}</script><script id="cmft-twitter-auth-script">(function(){ function openAuth(){var m=document.getElementById('login');if(!m)return;m.classList.add('cmft-auth-open');m.setAttribute('aria-hidden','false');document.body.style.overflow='hidden';} function closeAuth(){var m=document.getElementById('login');if(!m)return;m.classList.remove('cmft-auth-open');m.setAttribute('aria-hidden','true');document.body.style.overflow='';} document.addEventListener('click',function(e){  var trigger=e.target.closest('[data-target="#login"],a[href="#login"],a[href$="#login"]');  if(trigger){e.preventDefault();openAuth();return;}  var close=e.target.closest('#login .close,[data-dismiss="modal"]');  if(close){e.preventDefault();closeAuth();return;}  if(e.target.id==='login')closeAuth(); }); document.addEventListener('keydown',function(e){if(e.key==='Escape')closeAuth();}); document.addEventListener('DOMContentLoaded',function(){  var m=document.getElementById('login');if(!m)return;  m.classList.remove('fade');m.setAttribute('aria-hidden','true');  var tabs=m.querySelectorAll('.nav-link-login');  tabs.forEach(function(tab){tab.addEventListener('click',function(e){e.preventDefault();tabs.forEach(t=>t.classList.remove('active'));tab.classList.add('active');var target=tab.getAttribute('href');m.querySelectorAll('.tab-pane').forEach(p=>p.classList.toggle('active','#'+p.id===target));});}); });})();</script><script id="cmft-auth-runtime">(function(){const modal=document.getElementById('login'); if(!modal||modal.dataset.cmftReady==='1')return;modal.dataset.cmftReady='1';const $=(s)=>modal.querySelector(s);const loginPane=modal.querySelector('#login-form'), registerPane=modal.querySelector('#register');function show(open){modal.classList.toggle('cmft-auth-open',open);document.body.style.overflow=open?'hidden':'';}document.addEventListener('click',function(e){ const trigger=e.target.closest('[data-toggle="modal"][data-target="#login"],a[href="#login"],[href="#login"]'); if(trigger){e.preventDefault();show(true);} if(e.target.closest('#login .close,[data-dismiss="modal"]')){e.preventDefault();show(false);} if(e.target===modal)show(false); const tab=e.target.closest('#login .nav-link-login'); if(tab){e.preventDefault();modal.querySelectorAll('.nav-link-login').forEach(x=>x.classList.remove('active'));tab.classList.add('active');const id=tab.getAttribute('href');modal.querySelectorAll('.tab-pane').forEach(x=>x.classList.toggle('active','#'+x.id===id));}});document.addEventListener('keydown',e=>{if(e.key==='Escape')show(false)});function error(pane,msg){let box=pane.querySelector('.cmft-auth-error');if(!box){box=document.createElement('div');box.className='cmft-auth-error';pane.prepend(box)}box.textContent=msg;box.style.display='block'}function field(pane,type){return [...pane.querySelectorAll('input')].find(x=>x.type===type||x.name===type)}function ensureNames(){ const lp=loginPane,rp=registerPane; let li=lp.querySelectorAll('input'); if(li[0])li[0].name='email'; if(li[1])li[1].name='password'; let ri=rp.querySelectorAll('input'); if(ri[0])ri[0].name='email'; if(ri[1])ri[1].name='password'; if(ri[2])ri[2].name='password_confirmation'; if(ri[0]){let f=document.createElement('input');f.type='text';f.name='name';f.placeholder='Full name';f.className=ri[0].className;f.style.marginBottom='12px';ri[0].parentNode.parentNode.insertBefore(f,ri[0].parentNode)}}ensureNames();async function send(url,data,pane,button){try{button.disabled=true;let r=await fetch(url,{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]')?.content||''},credentials:'same-origin',body:JSON.stringify(data)});let j=await r.json();if(!r.ok)throw new Error(j.message||'Request failed');show(false);location.reload()}catch(err){error(pane,err.message)}finally{button.disabled=false}}const forms=modal.querySelectorAll('form'); if(forms[0])forms[0].addEventListener('submit',e=>{e.preventDefault();let p=loginPane,b=e.submitter;send((window.location.pathname.startsWith('/cmftcomplete')?'/cmftcomplete':'')+'/auth/login',{email:field(p,'email')?.value,password:field(p,'password')?.value,remember:!!p.querySelector('#customCheck1:checked')},p,b)});if(forms[0]){const reg=registerPane;reg.closest('form').addEventListener('submit',e=>{if(!reg.classList.contains('active'))return;e.preventDefault();let b=e.submitter;send((window.location.pathname.startsWith('/cmftcomplete')?'/cmftcomplete':'')+'/auth/register',{name:reg.querySelector('[name=name]')?.value,email:field(reg,'email')?.value,password:field(reg,'password')?.value,password_confirmation:reg.querySelector('[name=password_confirmation]')?.value},reg,b)})}})();</script><script src="../frontend/assets/js/ecommerce-integration.js"></script><script src="../scripts/purchase-flow.js"></script>

<script src="<?php echo e(asset('frontend/assets/vendor/jquery/jquery.min.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('frontend/assets/vendor/bootstrap/js/bootstrap.bundle.min.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('frontend/assets/vendor/owl-carousel/owl.carousel.js')); ?>"></script>
<script src="<?php echo e(asset('frontend/assets/js/custom.js')); ?>?v=20261008-mega-product-fix-3"></script>
<script src="<?php echo e(asset('frontend/assets/js/common-footer.js')); ?>"></script>
<script>
    (function () {
        var mainImage = document.getElementById('mainProductImage');
        var thumbs = document.querySelector('.thumbs');
        var currentImageIndex = 0;

        window.showImage = function (index) {
            if (!mainImage || !images[index]) return;
            currentImageIndex = index;
            mainImage.src = images[index];
            document.querySelectorAll('.thumb[data-image-index]').forEach(function (thumb) {
                thumb.classList.toggle('active', Number(thumb.dataset.imageIndex) === index);
            });
        };

        window.nextImage = function () {
            window.showImage((currentImageIndex + 1) % images.length);
        };

        window.prevImage = function () {
            window.showImage((currentImageIndex - 1 + images.length) % images.length);
        };

        if (!thumbs) return;

        var groups = thumbs.querySelectorAll('.thumb-group');
        var source = groups[0];
        var duplicateGroup = groups[1];
        var originals = Array.from(source.querySelectorAll('.thumb'));

        function sizeThumbTrack() {
            var index = 0;
            while (source.scrollWidth < thumbs.clientWidth + originals[0].offsetWidth) {
                source.appendChild(originals[index % originals.length].cloneNode(true));
                index++;
            }

            duplicateGroup.replaceChildren.apply(
                duplicateGroup,
                Array.from(source.children).map(function (thumb) {
                    var duplicate = thumb.cloneNode(true);
                    duplicate.tabIndex = -1;
                    return duplicate;
                })
            );

            var groupWidth = Math.max(thumbs.clientWidth, source.scrollWidth);
            groups.forEach(function (group) {
                group.style.width = groupWidth + 'px';
            });
        }

        sizeThumbTrack();
        window.addEventListener('resize', sizeThumbTrack);
    })();
</script>
</body></html>




















<?php /**PATH /home/comfortfoam/newcomfort/resources/views/product-detail.blade.php ENDPATH**/ ?>