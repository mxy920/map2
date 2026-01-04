<?php
$baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
?>
<!doctype html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>SVG 背景 + 图片编辑器</title>

<script src="https://cdn.jsdelivr.net/npm/fabric@5.3.0/dist/fabric.min.js"></script>

<style>
  body{margin:0;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto}
  .app{display:flex;height:100vh;background:#f5f6fa}
  .sidebar{width:260px;background:#2f343c;color:#fff;padding:12px;display:flex;flex-direction:column;gap:10px}
  .group{background:rgba(255,255,255,.08);border-radius:10px;padding:10px}
  .btn{border:0;border-radius:8px;padding:8px;cursor:pointer;background:#4a90e2;color:#fff}
  .btn.gray{background:#555}
  .btn.danger{background:#e74c3c}
  .row{display:flex;gap:6px}
  input{width:100%}

  .stage{flex:1;display:flex;justify-content:center;align-items:center}

  /* 画板：固定大小，SVG 和 Canvas 都在里面叠放 */
  .board{
    width:1100px;
    height:650px;
    position:relative;
    border-radius:12px;
    box-shadow:0 10px 30px rgba(0,0,0,.2);
    overflow:hidden;
    background:#ffffff; /* 底色（可调） */
  }

  /* SVG 底图 */
  #svgBg{
    position:absolute;
    inset:0;
    width:100%;
    height:100%;
    object-fit:contain;     /* 关键：按比例完整显示 */
    pointer-events:none;
    z-index:0;
  }

  /* Canvas 透明叠在上面 */
  canvas{
    position:absolute;
    inset:0;
    z-index:1;
    background:transparent; /* 关键：不能是白色，否则盖住 SVG */
  }
</style>
</head>
<body>

<div class="app">
  <div class="sidebar">

    <div class="group">
      <b>SVG 背景</b>
      <input type="file" id="svgFile" accept=".svg">
      <div style="font-size:12px;opacity:.8;margin-top:6px;">SVG 作为背景显示，不走 Fabric 解析</div>
    </div>

    <div class="group">
      <b>添加图片</b>
      <input type="file" id="imgFile" accept="image/*" multiple>
      <button class="btn" id="btnAddImg" style="margin-top:6px;">添加</button>
    </div>

    <div class="group">
      <b>图片操作</b>
      <div class="row" style="margin-top:6px;">
        <button class="btn gray" id="up">上一层</button>
        <button class="btn gray" id="down">下一层</button>
      </div>
      <div class="row" style="margin-top:6px;">
        <button class="btn gray" id="flipX">水平镜像</button>
        <button class="btn gray" id="flipY">垂直镜像</button>
      </div>
      <div class="row" style="margin-top:6px;">
        <button class="btn danger" id="del">删除</button>
      </div>
      <div style="font-size:12px;opacity:.8;margin-top:6px;">
        拖动：鼠标拖拽；旋转/缩放：选中后控制点
      </div>
    </div>

    <div class="group">
      <b>底色</b>
      <input type="color" id="bgColor" value="#ffffff" style="margin-top:6px;">
    </div>

  </div>

  <div class="stage">
    <div class="board" id="board">
      <img id="svgBg" alt="">
      <canvas id="c" width="1100" height="650"></canvas>
    </div>
  </div>
</div>

<script>
const baseUrl = <?= json_encode($baseUrl) ?>;

const board = document.getElementById('board');
const svgBg = document.getElementById('svgBg');

const canvas = new fabric.Canvas('c', {
  preserveObjectStacking:true,
  selection:true
});

// 上传 SVG → 直接作为背景显示
document.getElementById('svgFile').onchange = async e=>{
  const f = e.target.files?.[0];
  if(!f) return;
  try{
    const fd = new FormData();
    fd.append('file',f);
    fd.append('kind','svg');
    const r = await fetch(`${baseUrl}/upload.php`, {method:'POST', body:fd});
    const j = await r.json();
    if(!j.ok) throw new Error(j.msg || 'upload failed');

    // 关键：直接给 <img> 设置 src
    svgBg.src = j.url + '?t=' + Date.now(); // 防缓存
  }catch(err){
    alert('SVG 上传/显示失败：' + err.message);
  }finally{
    e.target.value = '';
  }
};

// 上传图片并添加到 Fabric
document.getElementById('btnAddImg').onclick = async ()=>{
  const files = [...(document.getElementById('imgFile').files || [])];
  if(!files.length) return alert('请选择图片');

  for(const f of files){
    const fd = new FormData();
    fd.append('file',f);
    fd.append('kind','image');
    const r = await fetch(`${baseUrl}/upload.php`, {method:'POST', body:fd});
    const j = await r.json();
    if(j.ok) addImage(j.url);
    else alert(j.msg);
  }
  document.getElementById('imgFile').value = '';
};

function addImage(url){
  const finalUrl = url + (url.includes('?') ? '&' : '?') + 't=' + Date.now(); // 防缓存

  fabric.util.loadImage(finalUrl, (imgEl) => {
    if (!imgEl) {
      alert('图片加载失败：' + finalUrl + '\n请在浏览器直接打开该URL看是否能显示');
      return;
    }

    const img = new fabric.Image(imgEl, {
      left: canvas.getWidth()/2,
      top: canvas.getHeight()/2,
      originX:'center',
      originY:'center',
      cornerStyle:'circle',
      transparentCorners:false
    });

    // 有些图片可能非常大/非常小，做个安全缩放
    const maxW = canvas.getWidth() * 0.5;
    const maxH = canvas.getHeight() * 0.5;
    const w = img.width || imgEl.naturalWidth || 1;
    const h = img.height || imgEl.naturalHeight || 1;
    const s = Math.min(maxW / w, maxH / h, 1);
    img.scale(s);

    canvas.add(img);
    canvas.setActiveObject(img);
    canvas.requestRenderAll();
  }, null, 'anonymous'); // crossOrigin
}


const active = ()=>canvas.getActiveObject();

// 图层
up.onclick=()=>{const o=active(); if(o){canvas.bringForward(o); canvas.requestRenderAll();}}
down.onclick=()=>{const o=active(); if(o){canvas.sendBackwards(o); canvas.requestRenderAll();}}

// 镜像
flipX.onclick=()=>{const o=active(); if(o){o.scaleX*=-1; o.setCoords(); canvas.requestRenderAll();}}
flipY.onclick=()=>{const o=active(); if(o){o.scaleY*=-1; o.setCoords(); canvas.requestRenderAll();}}

// 删除
del.onclick=()=>{const o=active(); if(o){canvas.remove(o); canvas.discardActiveObject(); canvas.requestRenderAll();}}

// 底色：改 board 背景色（不会盖住 SVG）
bgColor.oninput = e => {
  board.style.backgroundColor = e.target.value;
};
</script>

</body>
</html>
