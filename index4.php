<?php
$baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
?>
<!doctype html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1,user-scalable=no">
<title>My 50 States Photo Map / Editor</title>

<!-- 先尝试本地 fabric.min.js；失败则降级 CDN -->
<script>
(function(){
  function loadCDN(){
    var s=document.createElement('script');
    s.src='https://cdn.jsdelivr.net/npm/fabric@5.3.0/dist/fabric.min.js';
    s.onload=function(){ console.log('[fabric] loaded from CDN'); };
    s.onerror=function(){ alert('Fabric 加载失败：本地和 CDN 都失败，请检查网络/路径'); };
    document.head.appendChild(s);
  }
  var local=document.createElement('script');
  local.src='fabric.min.js?t='+Date.now();
  local.onload=function(){ console.log('[fabric] loaded local'); };
  local.onerror=function(){ console.warn('[fabric] local load failed, fallback CDN'); loadCDN(); };
  document.head.appendChild(local);
})();
</script>

<style>
  :root{
    --bg:#ffffff;
    --line:#e6e6e6;
    --panel:#4b4b4b;
    --panel2:#3f3f3f;
    --green:#78b82a;
    --green2:#6aa623;
  }
  *{box-sizing:border-box}
  body{margin:0;font-family:system-ui,-apple-system,"Segoe UI",Roboto,"PingFang SC","Microsoft YaHei"; background:#f2f2f2;}

  .topbar{
    height:56px; background:#fff; border-bottom:1px solid var(--line);
    display:flex; align-items:center; justify-content:space-between;
    padding:0 14px;
  }
  .topbar .title{
    font-size:13px;color:#666;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
    max-width:65vw;
  }
  .topbar .btn-download{
    display:inline-flex; align-items:center; gap:8px;
    background:var(--green); color:#fff; border:0;
    padding:10px 14px; border-radius:3px; cursor:pointer;
    font-weight:800; box-shadow:0 1px 0 rgba(0,0,0,.08);
  }
  .topbar .btn-download:hover{background:var(--green2)}
  .caret{display:inline-block; width:0; height:0; border-left:5px solid transparent; border-right:5px solid transparent; border-top:6px solid rgba(255,255,255,.9);}

  .wrap{display:flex; height:calc(100vh - 56px);}

  .leftwrap{
    width:240px;
    display:flex;
    background:var(--panel);
    border-right:1px solid rgba(255,255,255,.08);
  }

  .colA{
    width:120px;
    background:var(--panel2);
    display:flex;
    flex-direction:column;
    border-right:1px solid rgba(255,255,255,.08);
  }
  .addBox{
    height:86px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-bottom:1px solid rgba(255,255,255,.08);
  }
  .addBtn{
    width:86px;height:86px;
    background:#6a6a6a;
    border:2px dashed rgba(255,255,255,.35);
    border-radius:4px;
    display:flex;flex-direction:column;
    align-items:center;justify-content:center;
    cursor:pointer;
  }
  .addBtn:hover{background:#737373}
  .addBtn .txt{margin-top:8px;font-size:12px;font-weight:900;color:#fff;letter-spacing:.5px}

  .thumbs{ flex:1; overflow:auto; padding:10px 8px; }
  .thumb{
    width:100%;
    background:rgba(0,0,0,.15);
    border:2px solid transparent;
    border-radius:4px;
    margin:10px 0;
    overflow:hidden;
    cursor:pointer;
  }
  .thumb img{display:block;width:100%;height:68px;object-fit:cover;background:#222;}
  .thumb.active{border-color:#8dd24a; box-shadow:0 0 0 1px rgba(141,210,74,.2), 0 8px 18px rgba(0,0,0,.22);}
  .thumb .mini{padding:6px 6px;font-size:11px;color:#ddd;background:rgba(0,0,0,.18);}

  .colB{
    width:120px;
    background:var(--panel);
    display:flex;
    flex-direction:column;
    padding-top:6px;
  }
  .tool-btn{
    height:64px;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    color:#ddd; cursor:pointer;
    border-bottom:1px solid rgba(255,255,255,.06);
    position:relative;
    user-select:none;
  }
  .tool-btn:hover{background:rgba(0,0,0,.15);}
  .tool-btn.disabled{opacity:.35;cursor:not-allowed;}
  .tool-btn.disabled:hover{background:transparent;}
  .tool-btn .ico{width:22px;height:22px;margin-bottom:6px;opacity:.95;}
  .tool-btn .txt{font-size:11px;color:#eaeaea}
  .tip{
    position:absolute; left:126px; top:50%; transform:translateY(-50%);
    background:#5b5b5b; color:#fff; font-size:12px;
    padding:8px 10px; border-radius:3px;
    white-space:nowrap;
    opacity:0; pointer-events:none;
    box-shadow:0 8px 20px rgba(0,0,0,.25);
    z-index:50;
  }
  .tool-btn:hover .tip{opacity:1;}

  .stage{ flex:1; background:#fff; position:relative; overflow:hidden; }

  .close-x{
    position:absolute; right:18px; top:18px;
    width:36px; height:30px;
    border:1px solid #cfcfcf; background:#fff;
    border-radius:2px; cursor:pointer;
    display:flex; align-items:center; justify-content:center;
    z-index:20;
  }
  .close-x:hover{background:#f6f6f6}
  .close-x:after{content:"×"; font-size:18px; color:#333; line-height:1;}

  .board{
    position:absolute;
    left:50%; top:50%;
    transform:translate(-50%,-50%);
    width:min(1100px, calc(100% - 40px));
    height:min(650px, calc(100% - 40px));
    background:var(--bg);
  }
  canvas{
    position:absolute; inset:0;
    z-index:1;
    background:transparent;
    touch-action:none;
  }

  .zoom{
    position:absolute; right:18px; bottom:18px;
    display:flex; flex-direction:column;
    z-index:30;
  }
  .zbtn{
    width:34px; height:34px;
    border:1px solid #cfcfcf;
    background:#fff;
    cursor:pointer;
    display:flex; align-items:center; justify-content:center;
    font-size:18px; color:#333;
  }
  .zbtn + .zbtn{border-top:0;}
  .zbtn:hover{background:#f7f7f7}

  .mask{
    position:fixed; inset:0;
    background:rgba(0,0,0,.35);
    display:none; align-items:center; justify-content:center;
    z-index:100;
    padding:14px;
  }
  .modal{
    width:520px; max-width:96vw;
    background:#fff; border-radius:4px;
    box-shadow:0 18px 50px rgba(0,0,0,.35);
    overflow:hidden;
  }
  .modal-hd{
    padding:14px 16px; border-bottom:1px solid #eee;
    display:flex; align-items:center; justify-content:space-between;
    font-weight:900; color:#333;
  }
  .modal-bd{padding:14px 16px;}
  .kv{display:grid; grid-template-columns:140px 1fr; gap:8px 10px; font-size:13px;}
  .kv .k{color:#666;}
  .kv .v{color:#111; font-weight:700; word-break:break-all;}
  .xbtn{cursor:pointer; border:0; background:#f2f2f2; border-radius:3px; padding:6px 10px;}

  @media (max-width: 768px){
    .wrap{flex-direction:column;height:calc(100vh - 56px);}
    .stage{flex:1; min-height:0;}

    .leftwrap{
      width:100%;
      height:120px;
      position:sticky;
      bottom:0;
      z-index:60;
      border-right:0;
      border-top:1px solid rgba(255,255,255,.12);
    }

    .colA{width:120px;}
    .thumbs{
      padding:8px;
      display:flex; gap:8px;
      overflow-x:auto; overflow-y:hidden;
    }
    .thumb{width:74px; margin:0; flex:0 0 auto;}
    .thumb img{height:54px;}
    .thumb .mini{display:none;}

    .colB{
      width:auto; flex:1;
      flex-direction:row;
      align-items:stretch;
      padding-top:0;
      overflow-x:auto;
    }
    .tool-btn{
      width:70px; min-width:70px; height:120px;
      border-bottom:0;
      border-left:1px solid rgba(255,255,255,.06);
    }
    .tool-btn .tip{display:none;}

    .zoom{right:12px; bottom:140px;}
    .board{
      width:calc(100% - 20px);
      height:calc(100% - 20px);
    }
  }
  /* ===== 顶部官网风格 Header ===== */
.site-header{
  background:#fff;
  border-bottom:1px solid #ddd;
}

/* 第一行 */
.site-nav{
  height:56px;
  display:grid;
  grid-template-columns:1fr auto 1fr;
  align-items:center;
  padding:0 24px;
  font-size:13px;
  color:#777;
}

.site-nav a{
  color:#777;
  text-decoration:none;
  font-weight:500;
}

.site-nav a:hover{color:#333;}

.site-nav .dot{
  margin:0 8px;
  color:#bbb;
}

.site-nav .active{
  color:#333;
  position:relative;
}

.badge{
  display:inline-block;
  margin-left:4px;
  padding:0 6px;
  height:18px;
  line-height:18px;
  font-size:11px;
  border-radius:9px;
  background:#7ac143;
  color:#fff;
  font-weight:700;
}

/* 左中右 */
.nav-left,
.nav-right{
  display:flex;
  align-items:center;
 justify-content: center;
  gap:6px;
}

.nav-center{
  text-align:center;
}

.logo{
  font-size:22px;
  line-height:1;
}

/* 右侧图标 */
.icon{
  margin-left:10px;
  cursor:pointer;
  position:relative;
}

.icon.cart .badge{
  position:absolute;
  top:-6px;
  right:-10px;
}

/* 第二行 */
.project-bar{
  height:48px;
  display:flex;
  align-items:center;
  justify-content:space-between;
  padding:0 24px;
  border-top:1px solid #eee;
}

.project-title{
  font-size:14px;
  color:#4b77b0;
  white-space:nowrap;
  overflow:hidden;
  text-overflow:ellipsis;
}

/* 覆盖你原来的 Download 按钮尺寸，使其与图一致 */
.project-bar .btn-download{
  background:#7ac143;
  border:none;
  color:#fff;
  padding:8px 16px;
  font-size:13px;
  font-weight:700;
  border-radius:3px;
  cursor:pointer;
}

.project-bar .btn-download:hover{
  background:#6ab335;
}

/* 手机端适配 */
@media (max-width: 768px){
  .site-nav{
    grid-template-columns:1fr auto;
    row-gap:6px;
    height:auto;
    padding:10px 14px;
  }
  .nav-right{display:none;}
  .project-bar{
    flex-direction:column;
    align-items:flex-start;
    gap:6px;
    height:auto;
    padding:10px 14px;
  }
}

</style>
</head>

<body>
    <!--
<div class="topbar">
  <div class="title">My 50 States Photo Map / Editor</div>
  <button class="btn-download" id="btnDownload" type="button">
    Download Files <span class="caret"></span>
  </button>
</div>-->
<!-- ===== 顶部导航（与官网样式一致）===== -->
<div class="site-header">

  <!-- 第一行：主导航 -->
  <div class="site-nav">
    <div class="nav-left">
      <a href="#">HOME</a>
      <span class="dot">·</span>
      <a href="#">PRODUCTS</a>
      <span class="dot">·</span>
      <a href="#" class="active">
        YOUR PROJECTS
        <span class="badge">2</span>
      </a>
    </div>

    <div class="nav-center">
      <!-- LOGO（可换成 img） -->
      <span class="logo">LOGO</span>
    </div>

    <div class="nav-right">
      <a href="#">GIFT GUIDE</a>
      <span class="dot">·</span>
      <a href="#">HELP</a>
      <span class="icon">👤</span>
      <span class="icon cart">
        🛒
        <span class="badge">1</span>
      </span>
    </div>
  </div>

  <!-- 第二行：项目标题 + 下载 -->
  <div class="project-bar">
    <div class="project-title">
      My 50 States Photo Map / <strong>Nebraska</strong>
    </div>

    <button class="btn-download" id="btnDownload">
      Download Files <span class="caret"></span>
    </button>
  </div>

</div>

<div class="wrap">
  <div class="leftwrap">
    <div class="colA">
      <div class="addBox">
        <div class="addBtn" id="btnAdd">
          <svg viewBox="0 0 24 24" fill="none" style="width:24px;height:24px;">
            <path d="M12 5v14M5 12h14" stroke="#fff" stroke-width="2" stroke-linecap="round"/>
          </svg>
          <div class="txt">ADD</div>
        </div>
      </div>
      <div class="thumbs" id="thumbs"></div>
    </div>

    <div class="colB">
      <div class="tool-btn" id="btnLoadSvg">
        <svg class="ico" viewBox="0 0 24 24" fill="none">
          <path d="M4 6h16v12H4z" stroke="#fff" stroke-width="1.8"/>
          <path d="M7 14l3-3 3 3 4-4" stroke="#fff" stroke-width="1.8" fill="none"/>
        </svg>
        <div class="txt">SVG</div>
        <div class="tip">Upload / Change SVG</div>
      </div>

      <div class="tool-btn" id="btnBg">
        <svg class="ico" viewBox="0 0 24 24" fill="none">
          <path d="M12 3c2.5 3 5 6.1 5 9.2A5 5 0 1 1 7 12.2C7 9.1 9.5 6 12 3Z" stroke="#fff" stroke-width="1.8"/>
        </svg>
        <div class="txt">&nbsp;</div>
        <div class="tip">Background color</div>
      </div>

      <div class="tool-btn disabled" id="btnInfo">
        <svg class="ico" viewBox="0 0 24 24" fill="none">
          <path d="M12 17v-6" stroke="#fff" stroke-width="2" stroke-linecap="round"/>
          <path d="M12 7h.01" stroke="#fff" stroke-width="3" stroke-linecap="round"/>
          <path d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" stroke="#fff" stroke-width="1.6"/>
        </svg>
        <div class="txt">&nbsp;</div>
        <div class="tip">Image Info</div>
      </div>

      <div class="tool-btn disabled" id="btnUp">
        <svg class="ico" viewBox="0 0 24 24" fill="none">
          <path d="M12 6l-6 6h12l-6-6Z" fill="#fff"/>
          <path d="M6 18h12" stroke="#fff" stroke-width="2" stroke-linecap="round"/>
        </svg>
        <div class="txt">&nbsp;</div>
        <div class="tip">Move photo up one layer</div>
      </div>

      <div class="tool-btn disabled" id="btnDown">
        <svg class="ico" viewBox="0 0 24 24" fill="none">
          <path d="M12 18l6-6H6l6 6Z" fill="#fff"/>
          <path d="M6 6h12" stroke="#fff" stroke-width="2" stroke-linecap="round"/>
        </svg>
        <div class="txt">&nbsp;</div>
        <div class="tip">Move photo down one layer</div>
      </div>

      <div class="tool-btn disabled" id="btnFlip">
        <svg class="ico" viewBox="0 0 24 24" fill="none">
          <path d="M7 7h7v10H7z" stroke="#fff" stroke-width="1.8"/>
          <path d="M17 7v10" stroke="#fff" stroke-width="1.8" stroke-dasharray="3 3"/>
        </svg>
        <div class="txt">&nbsp;</div>
        <div class="tip">Flip photo</div>
      </div>

      <div class="tool-btn disabled" id="btnDel">
        <svg class="ico" viewBox="0 0 24 24" fill="none">
          <path d="M6 7h12" stroke="#fff" stroke-width="2" stroke-linecap="round"/>
          <path d="M9 7V5h6v2" stroke="#fff" stroke-width="2" stroke-linecap="round"/>
          <path d="M8 7l1 14h6l1-14" stroke="#fff" stroke-width="1.8"/>
        </svg>
        <div class="txt">&nbsp;</div>
        <div class="tip">Delete photo</div>
      </div>
    </div>
  </div>

  <div class="stage">
    <div class="close-x" title="Load SVG"></div>

    <div class="board" id="board">
      <canvas id="c"></canvas>
    </div>

    <div class="zoom">
      <div class="zbtn" id="zoomIn">+</div>
      <div class="zbtn" id="zoomOut">−</div>
    </div>

    <input id="svgFile" type="file" accept=".svg,image/svg+xml" style="display:none;">
    <input id="imgFile" type="file" accept="image/*" multiple style="display:none;">
    <input id="bgPicker" type="color" value="#ffffff" style="display:none;">
  </div>
</div>

<div class="mask" id="mask">
  <div class="modal">
    <div class="modal-hd">
      <div>Image Information</div>
      <button class="xbtn" id="maskClose">✕</button>
    </div>
    <div class="modal-bd">
      <div class="kv" id="kv"></div>
    </div>
  </div>
</div>

<script>
(function initWhenFabricReady(){
  var tick = 0;
  var timer = setInterval(function(){
    tick++;
    if(window.fabric && window.fabric.Canvas){
      clearInterval(timer);
      main();
    }
    if(tick > 200){
      clearInterval(timer);
      alert('Fabric 仍未加载成功：请确认 fabric.min.js 路径正确或放开外网CDN');
    }
  }, 50);
})();

function main(){
  const baseUrl = <?= json_encode($baseUrl) ?>;

  const board     = document.getElementById('board');
  const thumbs    = document.getElementById('thumbs');
  const svgFile   = document.getElementById('svgFile');
  const imgFile   = document.getElementById('imgFile');
  const bgPicker  = document.getElementById('bgPicker');

  const mask = document.getElementById('mask');
  const kv   = document.getElementById('kv');
  document.getElementById('maskClose').onclick = ()=> mask.style.display='none';
  mask.onclick = (e)=>{ if(e.target===mask) mask.style.display='none'; };

  const DESIGN_W = 1100;
  const DESIGN_H = 650;

  const canvas = new fabric.Canvas('c', {
    preserveObjectStacking: true,
    selection: true
  });

  // SVG 作为：轮廓 + clip 模板
  let svgOutline = null;  // 显示轮廓（可见）
  let svgClip    = null;  // clipPath 模板（不可见/不加入画布）
  let bgFill = null; // ✅ 轮廓内背景填充层（Rect + clipPath）

  const btnInfo = document.getElementById('btnInfo');
  const btnUp   = document.getElementById('btnUp');
  const btnDown = document.getElementById('btnDown');
  const btnFlip = document.getElementById('btnFlip');
  const btnDel  = document.getElementById('btnDel');

  function setToolEnabled(el, enabled){
    if(enabled) el.classList.remove('disabled');
    else el.classList.add('disabled');
  }
  function activePhoto(){
    const o = canvas.getActiveObject();
    if(!o || !o.data || o.data.type!=='photo') return null;
    return o;
  }
  function refreshToolState(){
    const ok = !!activePhoto();
    [btnInfo, btnUp, btnDown, btnFlip, btnDel].forEach(b=>setToolEnabled(b, ok));
  }

  async function upload(file, kind){
    const fd = new FormData();
    fd.append('file', file);
    fd.append('kind', kind);

    const r = await fetch(`${baseUrl}/upload.php`, {method:'POST', body:fd});
    const txt = await r.text();
    let j;
    try{ j = JSON.parse(txt); }
    catch(e){ throw new Error('upload.php 返回的不是 JSON：\n' + txt.slice(0, 220)); }
    if(!j.ok) throw new Error(j.msg || 'upload failed');
    return j;
  }

  function getPhotos(){
    return canvas.getObjects().filter(o => o && o.data && o.data.type==='photo');
  }
  function refreshThumbs(){
    thumbs.innerHTML = '';
    const photos = getPhotos().slice().reverse();
    photos.forEach(obj=>{
      const div = document.createElement('div');
      div.className = 'thumb' + (canvas.getActiveObject()===obj ? ' active' : '');
      div.onclick = ()=>{
        canvas.setActiveObject(obj);
        canvas.requestRenderAll();
        refreshThumbs();
        refreshToolState();
      };

      const img = document.createElement('img');
      img.src = obj.data.thumb || obj.data.url;

      const mini = document.createElement('div');
      mini.className = 'mini';
      mini.textContent = `${Math.round(obj.angle||0)}°  ${(obj.scaleX||1).toFixed(2)}x`;

      div.appendChild(img);
      div.appendChild(mini);
      thumbs.appendChild(div);
    });
  }

  function resizeCanvasToBoard(){
    const rect = board.getBoundingClientRect();
    const w = Math.max(10, Math.floor(rect.width));
    const h = Math.max(10, Math.floor(rect.height));

    canvas.setWidth(w);
    canvas.setHeight(h);

    const scale = Math.min(w / DESIGN_W, h / DESIGN_H);
    canvas.setViewportTransform([scale, 0, 0, scale, 0, 0]);
    canvas.requestRenderAll();
  }
  window.addEventListener('resize', resizeCanvasToBoard);

  function fitObjectToDesign(obj, padding=30){
    obj.set({ originX:'center', originY:'center', left: DESIGN_W/2, top: DESIGN_H/2 });
    obj.setCoords();
    const b = obj.getBoundingRect(true, true);
    const s = Math.min((DESIGN_W-padding*2)/b.width, (DESIGN_H-padding*2)/b.height);
    obj.scale(isFinite(s) && s > 0 ? s : 1);
    obj.set({ left: DESIGN_W/2, top: DESIGN_H/2 });
    obj.setCoords();
  }

  function styleSvgAsOutline(group){
    const apply = (o)=>{
      if(!o || typeof o.set!=='function') return;
      const t = o.type || '';
      if(['path','polygon','polyline','rect','circle','ellipse','line'].includes(t)){
        o.set({
          fill: 'rgba(0,0,0,0)',
          stroke: '#111',
          strokeWidth: 2,
          opacity: 1,
          strokeLineJoin: 'round',
          strokeLineCap: 'round'
        });
      }
    };
    if(group && Array.isArray(group._objects)) group._objects.forEach(apply);
    else apply(group);
  }

  // ✅ 关键：兼容 Fabric 2/3/4/5 的 clone（同步 / 回调 / Promise）
  function cloneAny(obj){
    return new Promise((resolve, reject)=>{
      try{
        if(!obj) return resolve(null);

        // callback 形式：clone(cb)
        if(typeof obj.clone === 'function' && obj.clone.length >= 1){
          obj.clone((cloned)=> resolve(cloned || null));
          return;
        }

        // 同步或 Promise 形式
        const res = (typeof obj.clone === 'function') ? obj.clone() : null;
        if(res && typeof res.then === 'function'){
          res.then(resolve).catch(reject);
        }else{
          resolve(res || null);
        }
      }catch(e){
        reject(e);
      }
    });
  }

  async function applyClipToPhoto(photo){
    if(!svgClip || !photo) return;
    const c = await cloneAny(svgClip);
    if(!c || typeof c.set !== 'function') return;
    c.set({ absolutePositioned: true });
    photo.clipPath = c;
  }
  async function applyClipToBgFill(){
  if(!svgClip || !bgFill) return;
  const c = await cloneAny(svgClip);
  if(!c || typeof c.set !== 'function') return;
  c.set({ absolutePositioned: true });
  bgFill.clipPath = c;
}
async function setInnerBgColor(color){
  // 没有 SVG 轮廓时：只改 board（预览用），不做画布内填充
  if(!svgClip){
    board.style.backgroundColor = color;
    return;
  }

  // ✅ 创建背景层：覆盖整个设计稿，但会被 clip 到轮廓内
  if(!bgFill){
    bgFill = new fabric.Rect({
      left: DESIGN_W/2,
      top:  DESIGN_H/2,
      originX: 'center',
      originY: 'center',
      width: DESIGN_W,
      height: DESIGN_H,
      fill: color,
      selectable: false,
      evented: false,
      hasControls: false,
      hasBorders: false,
      hoverCursor: 'default'
    });
    canvas.add(bgFill);
    canvas.sendToBack(bgFill); // 永远最底层
  }else{
    bgFill.set({ fill: color });
  }

  // ✅ 给背景层上 clip（只显示轮廓内）
  // SVG 换了后：背景层也重新挂 clip
    if(bgFill){
      await applyClipToBgFill();
    }
    
    // SVG 换了后，重新给现有图片挂 clip
    const photos = getPhotos();
    for(const p of photos){
      await applyClipToPhoto(p);
    }

  // 轮廓线如果存在，保持它在背景层之上（可选）
  if(svgOutline){
    // 如果你希望轮廓线在图片上方：bringToFront(svgOutline)
    // 否则保持在图片下方：sendToBack(svgOutline) 再 bringForward 一次也行
  }

  canvas.requestRenderAll();
}


  function sanitizeSvg(svgText){
    svgText = svgText
      .replace(/<\?xml[\s\S]*?\?>/gi, '')
      .replace(/<!DOCTYPE[\s\S]*?>/gi, '')
      .replace(/<script[\s\S]*?<\/script>/gi, '')
      .replace(/<foreignObject[\s\S]*?<\/foreignObject>/gi, '')
      .replace(/<use\b[\s\S]*?\/>/gi, '')
      .replace(/<use\b[\s\S]*?>[\s\S]*?<\/use>/gi, '')
      .replace(/<symbol\b[\s\S]*?>[\s\S]*?<\/symbol>/gi, '')
      .replace(/<filter\b[\s\S]*?>[\s\S]*?<\/filter>/gi, '')
      .replace(/<mask\b[\s\S]*?>[\s\S]*?<\/mask>/gi, '')
      .replace(/<clipPath\b[\s\S]*?>[\s\S]*?<\/clipPath>/gi, '');

    svgText = svgText.replace(/url\(#.*?\)/g, 'none');
    return svgText;
  }

  async function loadSvgAsShape(url){
    const u = url + (url.includes('?') ? '&' : '?') + 't=' + Date.now();
    const r = await fetch(u, { cache:'no-store' });
    const raw = await r.text();
    if(!r.ok) throw new Error(`SVG HTTP ${r.status}`);
    if(!raw.toLowerCase().includes('<svg')) throw new Error('not svg');

    const svgText = sanitizeSvg(raw);

    return new Promise((resolve, reject)=>{
      try{
        fabric.loadSVGFromString(
          svgText,
          async (objects, options)=>{
            try{
              objects = (Array.isArray(objects) ? objects : []).filter(Boolean);
              if(objects.length === 0) throw new Error('SVG解析失败：objects为空（可能SVG过于复杂）');

              let group = fabric.util.groupSVGElements(objects, options);
              if(!group) throw new Error('SVG解析失败：group 为空');

              // 轮廓样式
              styleSvgAsOutline(group);

              // 移除旧 outline
              if(svgOutline) canvas.remove(svgOutline);

              // outline：可见（加入画布）
              svgOutline = group;
              svgOutline.set({
                selectable:false,
                evented:false,
                hasControls:false,
                hasBorders:false,
                hoverCursor:'default'
              });

              // clip：用 outline 克隆得到（✅ 用 cloneAny 兼容所有版本）
              svgClip = await cloneAny(group);
              if(!svgClip) throw new Error('SVG解析失败：clip clone 失败');

              // 放到设计坐标系
              fitObjectToDesign(svgOutline, 30);

              // 同步 clip 的变换（注意：clip 不加入画布，但位置/缩放必须一致）
              if(typeof svgClip.set === 'function'){
                svgClip.set({
                  absolutePositioned: true,
                  left: svgOutline.left,
                  top: svgOutline.top,
                  scaleX: svgOutline.scaleX,
                  scaleY: svgOutline.scaleY,
                  angle: svgOutline.angle,
                  originX: svgOutline.originX,
                  originY: svgOutline.originY
                });
              }

              canvas.add(svgOutline);
              canvas.sendToBack(svgOutline);

              // SVG 换了后，重新给现有图片挂 clip
              const photos = getPhotos();
              for(const p of photos){
                await applyClipToPhoto(p);
              }

              canvas.requestRenderAll();
              resolve();
            }catch(e){
              reject(e);
            }
          },
          // reviver：这里不做 set，避免触发边缘 bug
          (obj, el)=>{ /* noop */ }
        );
      }catch(err){
        reject(err);
      }
    });
  }

  function addImage(url, name='photo'){
    const finalUrl = url + (url.includes('?') ? '&' : '?') + 't=' + Date.now();
    fabric.util.loadImage(finalUrl, async (imgEl)=>{
      if(!imgEl){ alert('图片加载失败：'+finalUrl); return; }

      const img = new fabric.Image(imgEl, {
        left: DESIGN_W/2,
        top:  DESIGN_H/2,
        originX:'center',
        originY:'center',
        cornerStyle:'circle',
        transparentCorners:false
      });

      const maxW = DESIGN_W * 0.60;
      const maxH = DESIGN_H * 0.60;
      const w = img.width || imgEl.naturalWidth || 1;
      const h = img.height || imgEl.naturalHeight || 1;
      img.scale(Math.min(maxW/w, maxH/h, 1));

      img.data = { type:'photo', url:finalUrl, thumb:finalUrl, name };

      // ✅ 裁剪到 SVG 轮廓
      await applyClipToPhoto(img);

      canvas.add(img);
      canvas.setActiveObject(img);
      canvas.bringToFront(img);

      // 如果你想“轮廓线在最顶层”，打开这一句：
      // if(svgOutline) canvas.bringToFront(svgOutline);

      canvas.requestRenderAll();
      refreshThumbs();
      refreshToolState();
    }, null, 'anonymous');
  }

  // ✅ 导出：轮廓外透明（因为图片本身已 clip），可选是否导出描边线
  function downloadMergedPng(){
    const vt = canvas.viewportTransform;
    const oldW = canvas.getWidth();
    const oldH = canvas.getHeight();

    canvas.setViewportTransform([1,0,0,1,0,0]);
    canvas.setWidth(DESIGN_W);
    canvas.setHeight(DESIGN_H);

    // 不想导出轮廓线 => 临时隐藏
    const oldOutlineVisible = svgOutline ? svgOutline.visible : true;
    if(svgOutline) svgOutline.visible = false;

    canvas.requestRenderAll();

    const dataUrl = canvas.toDataURL({
      format:'png',
      multiplier: 2,
      enableRetinaScaling:true
      // 不设置 backgroundColor => 透明
    });

    // 还原
    if(svgOutline) svgOutline.visible = oldOutlineVisible;
    canvas.setWidth(oldW);
    canvas.setHeight(oldH);
    canvas.setViewportTransform(vt);
    canvas.requestRenderAll();

    const a = document.createElement('a');
    a.href = dataUrl;
    a.download = 'merged.png';
    document.body.appendChild(a);
    a.click();
    a.remove();
  }

  function getZoom(){
    const vt = canvas.viewportTransform || [1,0,0,1,0,0];
    return vt[0] || 1;
  }
  function setZoom(next){
    const z = Math.max(0.2, Math.min(4, next));
    const vt = canvas.viewportTransform || [1,0,0,1,0,0];
    vt[0] = z; vt[3] = z;
    canvas.setViewportTransform(vt);
    canvas.requestRenderAll();
  }
  document.getElementById('zoomIn').onclick  = ()=> setZoom(getZoom()*1.12);
  document.getElementById('zoomOut').onclick = ()=> setZoom(getZoom()/1.12);

  // UI 绑定
  document.getElementById('btnAdd').onclick = ()=> imgFile.click();
  document.getElementById('btnLoadSvg').onclick = ()=> svgFile.click();
  document.querySelector('.close-x').onclick = ()=> svgFile.click();
  document.getElementById('btnBg').onclick = ()=> bgPicker.click();
  document.getElementById('btnDownload').onclick = downloadMergedPng;

 // bgPicker.oninput = (e)=>{ board.style.backgroundColor = e.target.value; };
  bgPicker.oninput = async (e)=>{
  await setInnerBgColor(e.target.value);
};

  btnUp.onclick = ()=>{
    if(btnUp.classList.contains('disabled')) return;
    const o = activePhoto(); if(!o) return;
    canvas.bringForward(o);
    canvas.requestRenderAll();
    refreshThumbs();
  };
  btnDown.onclick = ()=>{
    if(btnDown.classList.contains('disabled')) return;
    const o = activePhoto(); if(!o) return;
    if(svgOutline){
      const idxBg = canvas.getObjects().indexOf(svgOutline);
      const idxO  = canvas.getObjects().indexOf(o);
      if(idxO <= idxBg + 1) return;
    }
    canvas.sendBackwards(o);
    canvas.requestRenderAll();
    refreshThumbs();
  };
  btnFlip.onclick = async ()=>{
  if(btnFlip.classList.contains('disabled')) return;
  const o = activePhoto(); if(!o) return;

  // ✅ 用 flipX 代替 scaleX 取负，避免 clipPath 裁剪错位
  o.set({ flipX: !o.flipX });

  // ✅ 保险：重新挂一次 clip（某些版本在 flip 后需要刷新 clip）
  await applyClipToPhoto(o);

  o.setCoords();
  canvas.requestRenderAll();
  refreshThumbs();
};
  btnDel.onclick = ()=>{
    if(btnDel.classList.contains('disabled')) return;
    const o = activePhoto(); if(!o) return;
    canvas.remove(o);
    canvas.discardActiveObject();
    canvas.requestRenderAll();
    refreshThumbs();
    refreshToolState();
  };
  btnInfo.onclick = ()=>{
    if(btnInfo.classList.contains('disabled')) return;
    const o = activePhoto(); if(!o) return;

    const w = Math.round(o.width || 0);
    const h = Math.round(o.height || 0);
    const dispW = Math.round(Math.abs((o.width||0) * (o.scaleX||1)));
    const dispH = Math.round(Math.abs((o.height||0) * (o.scaleY||1)));
    const z = canvas.getObjects().indexOf(o);

    const items = [
      ['文件名', o.data.name || 'photo'],
      ['原始分辨率(px)', `${w} × ${h}`],
      ['当前显示尺寸(px)', `${dispW} × ${dispH}`],
      ['角度(angle)', `${(o.angle||0).toFixed(2)}°`],
      ['位置(left,top)', `${(o.left||0).toFixed(1)}, ${(o.top||0).toFixed(1)}`],
      ['缩放(scaleX,scaleY)', `${(o.scaleX||1).toFixed(3)}, ${(o.scaleY||1).toFixed(3)}`],
      ['图层(z-index)', String(z)],
      ['URL', o.data.url]
    ];
    kv.innerHTML = '';
    items.forEach(([k,v])=>{
      const dk = document.createElement('div'); dk.className='k'; dk.textContent=k;
      const dv = document.createElement('div'); dv.className='v'; dv.textContent=v;
      kv.appendChild(dk); kv.appendChild(dv);
    });
    mask.style.display='flex';
  };

  // 图片文件
  imgFile.onchange = async (e)=>{
    const files = Array.from(e.target.files || []);
    if(!files.length) return;

    if(!svgClip){
      alert('请先上传/加载 SVG（用于裁剪轮廓）');
      imgFile.value='';
      return;
    }

    try{
      for(const f of files){
        const up = await upload(f, 'image');
        addImage(up.url, up.name || f.name);
      }
    }catch(err){
      alert('上传图片失败：'+err.message);
    }finally{
      imgFile.value='';
    }
  };

  // SVG 文件
  svgFile.onchange = async (e)=>{
    const f = e.target.files?.[0];
    if(!f) return;

    try{
      const up = await upload(f, 'svg');
      await loadSvgAsShape(up.url);
    }catch(err){
      alert('上传/加载SVG失败：'+err.message);
    }finally{
      svgFile.value='';
    }
  };

  canvas.on('selection:created', ()=>{ refreshThumbs(); refreshToolState(); });
  canvas.on('selection:updated', ()=>{ refreshThumbs(); refreshToolState(); });
  canvas.on('selection:cleared', ()=>{ refreshThumbs(); refreshToolState(); });
  //canvas.on('object:modified', ()=>{ refreshThumbs(); refreshToolState(); });
  canvas.on('object:modified', async (e)=>{
  const o = e.target;
  if(o && o.data && o.data.type==='photo'){
    await applyClipToPhoto(o);
  }
  refreshThumbs(); refreshToolState();
});

  // 初始化
 // board.style.backgroundColor = bgPicker.value;
  board.style.backgroundColor = '#ffffff'; // board 只是“纸张”底色
  setInnerBgColor(bgPicker.value);         // ✅ 默认内填充
  resizeCanvasToBoard();
  refreshToolState();

  console.log('READY. baseUrl=', baseUrl, 'fabric=', fabric.version);
}
</script>
</body>
</html>
