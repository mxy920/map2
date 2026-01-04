<?php
$baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
?>
<!doctype html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>My 50 States Photo Map / Projects</title>
<style>
  *{box-sizing:border-box}
  body{margin:0;font-family:system-ui,-apple-system,"Segoe UI",Roboto,"PingFang SC","Microsoft YaHei"; background:#f2f2f2;}
  .site-header{background:#fff;border-bottom:1px solid #ddd;}
  .site-nav{height:56px;display:grid;grid-template-columns:1fr auto 1fr;align-items:center;padding:0 24px;font-size:13px;color:#777;}
  .site-nav a{color:#777;text-decoration:none;font-weight:500}
  .dot{margin:0 8px;color:#bbb}
  .active{color:#333}
  .badge{display:inline-block;margin-left:4px;padding:0 6px;height:18px;line-height:18px;font-size:11px;border-radius:9px;background:#7ac143;color:#fff;font-weight:700}
  .nav-left,.nav-right{display:flex;align-items:center;gap:6px;justify-content:center}
  .nav-center{text-align:center}
  .logo{font-size:24px;line-height:1}
  .project-bar{height:48px;display:flex;align-items:center;justify-content:space-between;padding:0 24px;border-top:1px solid #eee}
  .project-title{font-size:14px;color:#4b77b0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
  .btn-download{background:#7ac143;border:none;color:#fff;padding:8px 16px;font-size:13px;font-weight:700;border-radius:3px;cursor:pointer}
  .btn-download:hover{background:#6ab335}

  .wrap{display:flex;height:calc(100vh - 104px);}
  .leftbar{width:74px;background:#3b3b3b;color:#fff;display:flex;flex-direction:column;align-items:stretch;padding-top:10px}
  .leftbar .item{height:58px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;font-size:11px;color:#ddd;cursor:pointer;border-bottom:1px solid rgba(255,255,255,.08)}
  .leftbar .item.active{background:#2f2f2f;color:#fff}
  .stage{flex:1;background:#fff;position:relative;overflow:hidden}
  .mapbox{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;padding:18px}
  .mapbox svg{max-width:1200px;width:100%;height:auto}

  /* hover/可点击效果 */
  .clickable{cursor:pointer;transition:filter .12s ease}
  .clickable:hover{filter:brightness(.92)}
  .saved-mark{stroke:#2f8f2f;stroke-width:2.5;paint-order:stroke;stroke-linejoin:round}
</style>
</head>
<body>

<div class="site-header">
  <div class="site-nav">
    <div class="nav-left">
      <a href="#">HOME</a><span class="dot">·</span>
      <a href="#">PRODUCTS</a><span class="dot">·</span>
      <a class="active" href="#">YOUR PROJECTS <span class="badge">2</span></a>
    </div>
    <div class="nav-center"><span class="logo">🐰</span></div>
    <div class="nav-right">
      <a href="#">GIFT GUIDE</a><span class="dot">·</span>
      <a href="#">HELP</a>
      <span style="margin-left:10px">👤</span>
      <span style="margin-left:10px;position:relative">🛒<span class="badge" style="position:absolute;top:-10px;right:-14px">1</span></span>
    </div>
  </div>

  <div class="project-bar">
    <div class="project-title">My 50 States Photo Map / <strong>Projects</strong></div>
    <button class="btn-download" id="btnDownloadAll" type="button">Download Files ▾</button>
  </div>
</div>

<div class="wrap">
  <div class="leftbar">
    <div class="item active">🌐<div>Edit</div></div>
    <div class="item">👥<div>Collaborate</div></div>
    <div class="item">🗓️<div>Timeline</div></div>
    <div class="item">🖨️<div>Print</div></div>
  </div>

  <div class="stage">
    <div class="mapbox" id="mapbox">Loading SVG...</div>
  </div>
</div>

<script>
const baseUrl = <?= json_encode($baseUrl) ?>;
const MASTER_SVG_URL = `j.svg?t=` + Date.now();

// 读取已保存的子图：/exports/{sid}.png
async function fetchSaved(){
  try{
    const r = await fetch(`${baseUrl}/list_states.php?t=`+Date.now(), {cache:'no-store'});
    const txt = await r.text();
    if(!txt.trim()) return {};
    const j = JSON.parse(txt);
    if(!j.ok) return {};
    return j.data || {};
  }catch(e){
    console.warn('list_states.php invalid:', e);
    return {};
  }
}


// 加载 master.svg 到页面
async function loadMaster(){
  const r = await fetch(MASTER_SVG_URL, {cache:'no-store'});
  const svgText = await r.text();
  if(!r.ok || !svgText.toLowerCase().includes('<svg')) throw new Error('master.svg 读取失败');
  return svgText;
}

// 把拼图（已保存 png）覆盖到 master.svg 上，并绑定点击
async function render(){
  const box = document.getElementById('mapbox');
  const [svgText, saved] = await Promise.all([loadMaster(), fetchSaved()]);
  box.innerHTML = svgText;

  const svg = box.querySelector('svg');
  if(!svg) throw new Error('master.svg 内没有 svg 根节点');

  // 确保 defs 存在
  let defs = svg.querySelector('defs');
  if(!defs){
    defs = document.createElementNS('http://www.w3.org/2000/svg','defs');
    svg.insertBefore(defs, svg.firstChild);
  }

  // 让所有带 id="state-xxx" 的 path 可点击
  const nodes = svg.querySelectorAll('[id^="state-"]');
  nodes.forEach(el=>{
    el.classList.add('clickable');

    // 如果该州已有保存图，加描边提示
    const pid = el.getAttribute('id');
    const sid = pid.replace(/^state-/, ''); // nebraska
    if(saved[sid]){
      el.classList.add('saved-mark');

      // 用原 path 做 clipPath（use 引用）
      const clipId = `clip-${sid}`;
      if(!svg.querySelector(`#${clipId}`)){
        const cp = document.createElementNS('http://www.w3.org/2000/svg','clipPath');
        cp.setAttribute('id', clipId);
        const use = document.createElementNS('http://www.w3.org/2000/svg','use');
        use.setAttributeNS('http://www.w3.org/1999/xlink','href', `#${pid}`);
        cp.appendChild(use);
        defs.appendChild(cp);
      }

      // 计算该子区域 bbox，用 bbox 放置 png（png 是编辑页导出的“子画布”）
      const bb = el.getBBox();

      // 插入 image（放到地图底层上方即可）
      const img = document.createElementNS('http://www.w3.org/2000/svg','image');
      img.setAttribute('href', saved[sid] + (saved[sid].includes('?')?'&':'?') + 't=' + Date.now());
      img.setAttribute('x', bb.x);
      img.setAttribute('y', bb.y);
      img.setAttribute('width', bb.width);
      img.setAttribute('height', bb.height);
      img.setAttribute('preserveAspectRatio', 'none');
      img.setAttribute('clip-path', `url(#clip-${sid})`);
      img.style.pointerEvents = 'none'; // 不挡点击
      svg.appendChild(img);
    }

    // 点击跳转编辑页（把 pid + bbox 传过去）
    el.addEventListener('click', ()=>{
      const pid = el.getAttribute('id');
      const sid = pid.replace(/^state-/, '');
      const bb = el.getBBox();
      const url =
        `${baseUrl}/editor.php?sid=${encodeURIComponent(sid)}&pid=${encodeURIComponent(pid)}` +
        `&bx=${encodeURIComponent(bb.x)}&by=${encodeURIComponent(bb.y)}` +
        `&bw=${encodeURIComponent(bb.width)}&bh=${encodeURIComponent(bb.height)}` +
        `&master=${encodeURIComponent('assets/master.svg')}`;
      location.href = url;
    });
  });
}

// 下载拼好的“总图 SVG”
async function downloadAllSvg(){
  const box = document.getElementById('mapbox');
  const svg = box.querySelector('svg');
  if(!svg){ alert('SVG 未加载'); return; }
  const xml = new XMLSerializer().serializeToString(svg);
  const blob = new Blob([xml], {type:'image/svg+xml;charset=utf-8'});
  const a = document.createElement('a');
  a.href = URL.createObjectURL(blob);
  a.download = 'photo-map-merged.svg';
  document.body.appendChild(a);
  a.click();
  a.remove();
  URL.revokeObjectURL(a.href);
}

document.getElementById('btnDownloadAll').onclick = downloadAllSvg;

render().catch(e=>{
  document.getElementById('mapbox').textContent = 'Load failed: ' + e.message;
});
</script>
</body>
</html>
