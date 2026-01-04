<?php
$baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
?>
<!doctype html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1,user-scalable=no">
<title>My 50 States Photo Map / Editor</title>

<script src="fabric.min.js"></script>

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

  /* 顶部栏 */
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

  /* 主体 */
  .wrap{display:flex; height:calc(100vh - 56px);}

  /* 左侧两列容器（桌面） */
  .leftwrap{
    width:240px;
    display:flex;
    background:var(--panel);
    border-right:1px solid rgba(255,255,255,.08);
  }

  /* 第一列：ADD + 缩略图 */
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

  .thumbs{
    flex:1; overflow:auto;
    padding:10px 8px;
  }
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

  /* 第二列：工具按钮 */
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

  /* tooltip（桌面hover） */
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

  /* 右侧画布区域 */
  .stage{
    flex:1;
    background:#fff;
    position:relative;
    overflow:hidden;
  }

  /* 关闭按钮（右上角 X） */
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

  /* 画板容器（Canvas） */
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
    touch-action:none; /* 让fabric触控更稳定 */
  }

  /* 右下角缩放按钮 */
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

  /* 信息弹窗 */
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

  /* ========== 手机端适配：底部工具栏 ========== */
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
</style>
</head>
<body>

<div class="topbar">
  <div class="title">My 50 States Photo Map / Missouri</div>
  <button class="btn-download" id="btnDownload" type="button">
    Download Files <span class="caret"></span>
  </button>
</div>

<div class="wrap">

  <!-- 左侧两列 -->
  <div class="leftwrap">

    <!-- 第 1 列：ADD + 缩略图 -->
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

    <!-- 第 2 列：工具按钮 -->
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

  <!-- 右侧画布 -->
  <div class="stage">
    <div class="close-x" title="Close"></div>

    <div class="board" id="board">
      <canvas id="c"></canvas>
    </div>

    <div class="zoom">
      <div class="zbtn" id="zoomIn">+</div>
      <div class="zbtn" id="zoomOut">−</div>
    </div>

    <!-- 隐藏输入 -->
    <input id="svgFile" type="file" accept=".svg,image/svg+xml" style="display:none;">
    <input id="imgFile" type="file" accept="image/*" multiple style="display:none;">
    <input id="bgPicker" type="color" value="#ffffff" style="display:none;">
  </div>

</div>

<!-- 信息弹窗 -->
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

// 设计稿尺寸（用来做手机/窗口自适应缩放）
const DESIGN_W = 1100;
const DESIGN_H = 650;

// Fabric 画布
const canvas = new fabric.Canvas('c', {
  preserveObjectStacking: true,
  selection: true
});

// SVG 底图对象（Fabric）
let svgBgObj = null;

// ===== 工具按钮：启用/禁用（没选中图片时置灰） =====
const btnInfo = document.getElementById('btnInfo');
const btnUp   = document.getElementById('btnUp');
const btnDown = document.getElementById('btnDown');
const btnFlip = document.getElementById('btnFlip');
const btnDel  = document.getElementById('btnDel');

function setToolEnabled(el, enabled){
  if(enabled) el.classList.remove('disabled');
  else el.classList.add('disabled');
}
function refreshToolState(){
  const o = activePhoto();
  const ok = !!o;
  [btnInfo, btnUp, btnDown, btnFlip, btnDel].forEach(b=>setToolEnabled(b, ok));
}

// ===== 上传 =====
async function upload(file, kind){
  const fd = new FormData();
  fd.append('file', file);
  fd.append('kind', kind);
  const r = await fetch(`${baseUrl}/upload.php`, {method:'POST', body:fd});
  const j = await r.json();
  if(!j.ok) throw new Error(j.msg || 'upload failed');
  return j;
}

// ===== 缩略图 =====
function getPhotos(){
  return canvas.getObjects().filter(o => o && o.data && o.data.type==='photo');
}
function refreshThumbs(){
  thumbs.innerHTML = '';
  const photos = getPhotos().slice().reverse(); // 上层在前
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

// ===== 当前选中图片 =====
function activePhoto(){
  const o = canvas.getActiveObject();
  if(!o || !o.data || o.data.type!=='photo') return null;
  return o;
}

// ===== 适配：让内容按比例显示在当前屏幕 =====
function resizeCanvasToBoard(){
  const rect = board.getBoundingClientRect();
  const w = Math.max(10, Math.floor(rect.width));
  const h = Math.max(10, Math.floor(rect.height));

  canvas.setWidth(w);
  canvas.setHeight(h);

  // viewportTransform 做整体缩放（SVG+图片一起）
  const scale = Math.min(w / DESIGN_W, h / DESIGN_H);
  canvas.setViewportTransform([scale, 0, 0, scale, 0, 0]);

  canvas.requestRenderAll();
}
window.addEventListener('resize', ()=>{ resizeCanvasToBoard(); });

// ===== 让 SVG 一定可见 =====
function ensureSvgVisible(group){
  const ensureVisible = (o) => {
    if (!o || typeof o.set !== 'function') return;
    const type = o.type || '';
    if (['path','polygon','polyline','rect','circle','ellipse','line'].includes(type)) {
      const hasStroke = o.stroke && o.stroke !== 'none';
      const hasFill = o.fill && o.fill !== 'none';
      if (!hasStroke) o.set({ stroke: '#111', strokeWidth: 2 });
      if (!hasFill) o.set({ fill: 'rgba(0,0,0,0.02)' });
      if ((o.strokeWidth || 0) < 1.5) o.set({ strokeWidth: 2 });
    }
  };
  if (group._objects && Array.isArray(group._objects)) group._objects.forEach(ensureVisible);
  else ensureVisible(group);
}

// ===== 将 SVG 加入 Fabric 作为底图 =====
function fitObjectToDesign(obj, padding=30){
  // 以设计稿 1100x650 为基准摆放（后续viewportTransform缩放到屏幕）
  obj.set({ originX:'center', originY:'center', left: DESIGN_W/2, top: DESIGN_H/2 });
  obj.setCoords();

  const b = obj.getBoundingRect(true, true);
  const s = Math.min((DESIGN_W-padding*2)/b.width, (DESIGN_H-padding*2)/b.height);
  obj.scale(isFinite(s) && s > 0 ? s : 1);

  obj.set({ left: DESIGN_W/2, top: DESIGN_H/2 });
  obj.setCoords();
}

async function loadSvgAsBackground(url){
  const u = url + (url.includes('?') ? '&' : '?') + 't=' + Date.now();
  const r = await fetch(u, { cache:'no-store' });
  const svgText = await r.text();
  if(!r.ok) throw new Error(`SVG HTTP ${r.status}`);
  if(!svgText.toLowerCase().includes('<svg')) throw new Error('not svg');

  return new Promise((resolve, reject)=>{
    fabric.loadSVGFromString(svgText, (objects, options)=>{
      if(!objects || objects.length===0) return reject(new Error('SVG解析失败'));

      const group = fabric.util.groupSVGElements(objects, options);

      ensureSvgVisible(group);

      // 移除旧SVG
      if(svgBgObj) canvas.remove(svgBgObj);

      group.set({
        selectable:false,
        evented:false,
        hasControls:false,
        hasBorders:false,
        hoverCursor:'default'
      });

      svgBgObj = group;
      canvas.add(svgBgObj);
      canvas.sendToBack(svgBgObj);

      // 放到“设计稿坐标系”里
      fitObjectToDesign(svgBgObj, 30);

      canvas.requestRenderAll();
      resolve();
    });
  });
}

// ===== 添加图片（使用 loadImage 更稳）=====
function addImage(url, name='photo'){
  const finalUrl = url + (url.includes('?') ? '&' : '?') + 't=' + Date.now();
  fabric.util.loadImage(finalUrl, (imgEl)=>{
    if(!imgEl){ alert('图片加载失败：'+finalUrl); return; }

    const img = new fabric.Image(imgEl, {
      left: DESIGN_W/2,
      top:  DESIGN_H/2,
      originX:'center',
      originY:'center',
      cornerStyle:'circle',
      transparentCorners:false
    });

    // 初始缩放（按设计稿基准）
    const maxW = DESIGN_W * 0.60;
    const maxH = DESIGN_H * 0.60;
    const w = img.width || imgEl.naturalWidth || 1;
    const h = img.height || imgEl.naturalHeight || 1;
    const s = Math.min(maxW/w, maxH/h, 1);
    img.scale(s);

    img.data = { type:'photo', url:finalUrl, thumb:finalUrl, name };

    canvas.add(img);
    canvas.setActiveObject(img);
    canvas.bringToFront(img);

    canvas.requestRenderAll();
    refreshThumbs();
    refreshToolState();
  }, null, 'anonymous');
}

// ===== 下载合成 PNG（SVG + 图片合成）=====
function downloadMergedPng(){
  // 导出前：临时把 viewportTransform 还原到设计稿 1:1，导出更清晰可控
  const vt = canvas.viewportTransform;
  canvas.setViewportTransform([1,0,0,1,0,0]);

  // 确保导出尺寸=设计稿尺寸
  const oldW = canvas.getWidth();
  const oldH = canvas.getHeight();
  canvas.setWidth(DESIGN_W);
  canvas.setHeight(DESIGN_H);
  canvas.requestRenderAll();

  const dataUrl = canvas.toDataURL({
    format:'png',
    multiplier: 2,
    enableRetinaScaling:true
  });

  // 还原回屏幕显示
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

// ===== 右下角缩放：缩放整个画布（viewportTransform）=====
function getZoom(){
  const vt = canvas.viewportTransform || [1,0,0,1,0,0];
  return vt[0] || 1;
}
function setZoom(next){
  // 在当前viewportTransform基础上放大缩小
  const z = Math.max(0.2, Math.min(4, next));
  const vt = canvas.viewportTransform || [1,0,0,1,0,0];
  vt[0] = z; vt[3] = z;
  canvas.setViewportTransform(vt);
  canvas.requestRenderAll();
}
document.getElementById('zoomIn').onclick  = ()=> setZoom(getZoom()*1.12);
document.getElementById('zoomOut').onclick = ()=> setZoom(getZoom()/1.12);

// ===== 事件绑定 =====
document.getElementById('btnAdd').onclick = ()=> imgFile.click();
document.getElementById('btnLoadSvg').onclick = ()=> svgFile.click();
document.querySelector('.close-x').onclick = ()=> svgFile.click();
document.getElementById('btnBg').onclick = ()=> bgPicker.click();
document.getElementById('btnDownload').onclick = downloadMergedPng;

// 背景色：改 board 背景（等同“背景纸张”）
bgPicker.oninput = (e)=>{ board.style.backgroundColor = e.target.value; };

// 图层上移/下移（Fabric 内部堆叠顺序）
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
  // 不要压到 svgBgObj 下面（底图永远最底）
  if(svgBgObj){
    const idxBg = canvas.getObjects().indexOf(svgBgObj);
    const idxO  = canvas.getObjects().indexOf(o);
    if(idxO <= idxBg + 1) return;
  }
  canvas.sendBackwards(o);
  canvas.requestRenderAll();
  refreshThumbs();
};

// 镜像
btnFlip.onclick = ()=>{
  if(btnFlip.classList.contains('disabled')) return;
  const o = activePhoto(); if(!o) return;
  o.scaleX *= -1;
  o.setCoords();
  canvas.requestRenderAll();
  refreshThumbs();
};

// 删除
btnDel.onclick = ()=>{
  if(btnDel.classList.contains('disabled')) return;
  const o = activePhoto(); if(!o) return;
  canvas.remove(o);
  canvas.discardActiveObject();
  canvas.requestRenderAll();
  refreshThumbs();
  refreshToolState();
};

// 信息弹窗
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

// 文件选择：图片
imgFile.onchange = async (e)=>{
  const files = Array.from(e.target.files || []);
  if(!files.length) return;

  // 没加载SVG也允许加图（你想强制可加判断）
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

// 文件选择：SVG
svgFile.onchange = async (e)=>{
  const f = e.target.files?.[0];
  if(!f) return;
  try{
    const up = await upload(f, 'svg');
    await loadSvgAsBackground(up.url);
  }catch(err){
    alert('上传/加载SVG失败：'+err.message);
  }finally{
    svgFile.value='';
  }
};

// 画布事件：刷新缩略图/工具状态
canvas.on('selection:created', ()=>{ refreshThumbs(); refreshToolState(); });
canvas.on('selection:updated', ()=>{ refreshThumbs(); refreshToolState(); });
canvas.on('selection:cleared', ()=>{ refreshThumbs(); refreshToolState(); });
canvas.on('object:modified', ()=>{ refreshThumbs(); refreshToolState(); });

// 初始化：背景色、尺寸自适应
board.style.backgroundColor = bgPicker.value;
resizeCanvasToBoard();
refreshToolState();
</script>
</body>
</html>
