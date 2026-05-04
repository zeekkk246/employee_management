<?php
$current_url = $_SERVER['PHP_SELF'];
$baseUrl = (strpos($current_url, '/absensi/') !== false || strpos($current_url, '/employee/') !== false ||
            strpos($current_url, '/department/') !== false || strpos($current_url, '/projects/') !== false ||
            strpos($current_url, '/pengeluaran/') !== false || strpos($current_url, '/laporan/') !== false ||
            strpos($current_url, '/admin/') !== false) ? '../' : '';
?>
<style>
#dp-root{position:fixed;inset:0;pointer-events:none;z-index:99999999;overflow:hidden;}

/* WRAP: clickable, never transformed */
#dp-wrap{
  position:absolute;width:80px;height:108px;
  pointer-events:auto;cursor:grab;
}
#dp-wrap:active{cursor:grabbing;}

/* IMG LAYER: only thing that flips & animates */
#dp-img-wrap{
  position:absolute; bottom:8px; left:50%;
  transform:translateX(-50%);
  width:68px;
  transform-origin:center bottom;
}

#dp-img{
  width:68px;height:auto;display:block;
  transform-origin:center bottom;
  pointer-events:none;
  filter:drop-shadow(0 4px 6px rgba(0,0,0,.3));
}

/* SHADOW: below everything */
#dp-shadow{
  position:absolute;bottom:2px;left:50%;transform:translateX(-50%);
  width:34px;height:6px;
  background:radial-gradient(ellipse,rgba(0,0,0,.3) 0%,transparent 80%);
  border-radius:50%;pointer-events:none;
  transition:opacity .2s,width .2s;
}

/* BUBBLE: anchored to wrap, NEVER flipped, text always readable */
#dp-bubble{
  position:absolute;bottom:112px;left:50%;
  transform:translateX(-50%) scale(0);
  transform-origin:bottom center;
  background:#fff;border:2.5px solid #8B1A2B;border-radius:16px;
  padding:5px 12px;font:900 10px/1.4 'Segoe UI',sans-serif;color:#8B1A2B;
  white-space:nowrap;box-shadow:0 5px 16px rgba(0,0,0,.2);
  pointer-events:none;opacity:0;
  transition:transform .25s cubic-bezier(.34,1.56,.64,1),opacity .2s;z-index:200;
}
#dp-bubble.show{opacity:1;transform:translateX(-50%) scale(1);}
#dp-bubble::after{
  content:'';position:absolute;bottom:-8px;left:50%;transform:translateX(-50%);
  border:5px solid transparent;border-top-color:#8B1A2B;
}

/* EMOTE: top-right, never flipped */
#dp-emote{
  position:absolute;top:0;right:-8px;
  font-size:18px;pointer-events:none;opacity:0;z-index:200;
}
#dp-emote.pop{animation:emote-fly 2s ease forwards;}
@keyframes emote-fly{
  0%{opacity:0;transform:scale(0)translateY(0);}
  20%{opacity:1;transform:scale(1.3)translateY(-5px);}
  80%{opacity:.8;transform:scale(1)translateY(-22px);}
  100%{opacity:0;transform:scale(.8)translateY(-32px);}
}

/* ── WALK: weight shifts L→R to simulate 2-leg stepping ── */
@keyframes walk-anim{
  0%  {transform:rotate(-9deg) translateY(0)   translateX(-3px) scaleY(1);}
  25% {transform:rotate(0deg)  translateY(-7px) translateX(0)   scaleY(.93);}
  50% {transform:rotate(9deg)  translateY(0)   translateX(3px)  scaleY(1);}
  75% {transform:rotate(0deg)  translateY(-7px) translateX(0)   scaleY(.93);}
  100%{transform:rotate(-9deg) translateY(0)   translateX(-3px) scaleY(1);}
}

/* ── IDLE: soft breathe ── */
@keyframes idle-anim{
  0%,100%{transform:translateY(0) scaleY(1);}
  50%    {transform:translateY(-3px) scaleY(1.05);}
}

/* ── PANIC (drag): stretch tall + rapid wiggle ── */
@keyframes panic-anim{
  0%  {transform:scaleX(.8) scaleY(1.45) rotate(-18deg);}
  25% {transform:scaleX(.85)scaleY(1.5)  rotate(18deg);}
  50% {transform:scaleX(.8) scaleY(1.45) rotate(-14deg);}
  75% {transform:scaleX(.85)scaleY(1.5)  rotate(14deg);}
  100%{transform:scaleX(.8) scaleY(1.45) rotate(-18deg);}
}

/* ── SQUASH (land): slam down then spring back ── */
@keyframes squash-anim{
  0%  {transform:scaleX(1.7) scaleY(.45);}
  40% {transform:scaleX(.9)  scaleY(1.15);}
  70% {transform:scaleX(1.05)scaleY(.97);}
  100%{transform:scaleX(1)   scaleY(1);}
}

/* ── JUMP STRETCH ── */
@keyframes jump-anim{
  0%  {transform:scaleX(1.15)scaleY(.65);}
  100%{transform:scaleX(.82) scaleY(1.45);}
}

/* ── SPIN ATTACK ── */
@keyframes spin-anim{
  0%  {transform:rotate(0deg);}
  100%{transform:rotate(720deg);}
}

/* ── PAIN SHAKE (hard landing) ── */
@keyframes pain-anim{
  0%  {transform:scaleX(1.5) scaleY(.4) rotate(-5deg);}
  15% {transform:scaleX(.95) scaleY(1.1) rotate(10deg) translateX(-5px);}
  30% {transform:scaleX(.95) scaleY(1.1) rotate(-10deg) translateX(5px);}
  45% {transform:scaleX(.97) scaleY(1.05) rotate(7deg) translateX(-3px);}
  60% {transform:scaleX(.97) scaleY(1.05) rotate(-7deg) translateX(3px);}
  80% {transform:scaleX(.99) scaleY(1.02) rotate(3deg);}
  100%{transform:scaleX(1) scaleY(1) rotate(0deg);}
}

/* ── SLEEP (idle too long) ── */
@keyframes sleep-anim{
  0%,100%{transform:translateY(0) rotate(0deg) scaleX(1);}
  50%    {transform:translateY(2px) rotate(8deg) scaleX(.98);}
}

/* ── ZZZ FLOAT ── */
#dp-zzz{
  position:absolute;top:-5px;left:55px;
  font-size:13px;pointer-events:none;opacity:0;
  animation:none;
}
#dp-zzz.sleep{animation:zzz-float 2s ease-in-out infinite;}
@keyframes zzz-float{
  0%  {opacity:0;transform:translateY(0) scale(.7);}
  30% {opacity:1;transform:translateY(-8px) scale(1);}
  70% {opacity:.8;transform:translateY(-16px) scale(1.1);}
  100%{opacity:0;transform:translateY(-24px) scale(.8);}
}
/* Eye effects are baked into canvas sprites — no CSS needed */
</style>

<div id="dp-root">
  <div id="dp-wrap">
    <div id="dp-img-wrap">
      <img id="dp-img" src="" alt="" draggable="false"/>
    </div>
    <div id="dp-shadow"></div>
    <div id="dp-bubble"></div>
    <div id="dp-emote"></div>
    <div id="dp-zzz">💤</div>
  </div>
</div>

<script>
;(function(){
'use strict';
const CFG={G:.52,AIR:.95,GND:.84,WALK:1.9,W:80,H:108,SCAN_MS:5000};

const wrap    = document.getElementById('dp-wrap');
const imgWrap = document.getElementById('dp-img-wrap');
const img     = document.getElementById('dp-img');
const shadow  = document.getElementById('dp-shadow');
const bubble  = document.getElementById('dp-bubble');
const emote   = document.getElementById('dp-emote');
/* ─── EYE SPRITE SYSTEM (canvas-baked, no CSS overlay needed) ─── */
let spriteNormal='', spriteBlink='', spriteWide='';
let blinkInterval=null, eyeState='normal';

function doBlink(){
  if(eyeState!=='normal') return;
  img.src=spriteBlink;
  setTimeout(()=>{ if(eyeState==='normal') img.src=spriteNormal; },120);
}
function startBlink(){
  if(blinkInterval)return;
  blinkInterval=setInterval(()=>{
    if(!dragging&&physState!=='FALLING') doBlink();
  },3000+Math.random()*2500);
}
function stopBlink(){
  clearInterval(blinkInterval); blinkInterval=null;
}
function setEyeState(s){
  if(eyeState===s)return; eyeState=s;
  if(s==='wide'){ img.src=spriteWide; stopBlink(); }
  else{ img.src=spriteNormal; startBlink(); }
}

let x=0,y=-220,vx=0,vy=0,facing=1;
let physState='FALLING'; // FALLING | GROUND | DRAG
let animState='';        // idle | walk | panic | squash | jump | spin | (fall=manual transform)
// Store DOM elements, resolve positions LIVE every frame to survive scrolling
let platEls=[], curPlatEl=null;
let dragging=false, drag={ox:0,oy:0,px:0,pvx:0};
let lastT=performance.now(), aiT=0, bTimer=null, jCharged=false;
let clicks=0, clickT=null;
let idleTimer=null, isSleeping=false, isHurt=false;
const zzz=document.getElementById('dp-zzz');

/* ─── IMAGE LOAD: creates 3 canvas sprites for eye states ─── */
function loadSprite(){
  return new Promise(res=>{
    const raw=new Image(); raw.crossOrigin='anonymous';
    raw.src='<?= $baseUrl ?>uploads/deadpool_chibi.png';
    raw.onload=()=>{
      const W=raw.width, H=raw.height;

      // Helper: draw raw image with BG removed onto a canvas, return {canvas,ctx}
      function makeCanvas(){
        const cv=document.createElement('canvas'); cv.width=W; cv.height=H;
        const cx=cv.getContext('2d'); cx.drawImage(raw,0,0);
        const pd=cx.getImageData(0,0,W,H),d=pd.data;
        for(let i=0;i<d.length;i+=4){
          if(d[i]>120&&d[i+1]>120&&d[i+2]>120&&Math.abs(d[i]-d[i+1])<40&&Math.abs(d[i+1]-d[i+2])<40)
            d[i+3]=0;
        }
        cx.putImageData(pd,0,0);
        return {cv,cx};
      }

      // Scan for eye bounding boxes (white pixels, upper 55%)
      const {cv:bc,cx:bctx}=makeCanvas();
      const scanH=Math.floor(H*0.55);
      const fd=bctx.getImageData(0,0,W,scanH).data;
      const lp=[],rp=[]; const mx=W/2;
      for(let r=0;r<scanH;r++) for(let c=0;c<W;c++){
        const i=(r*W+c)*4;
        // Relaxed threshold to catch anti-aliased or slightly off-white pixels
        if(fd[i+3]>80 && fd[i]>150 && fd[i+1]>150 && fd[i+2]>150){
          if(c<mx)lp.push({x:c,y:r}); else rp.push({x:c,y:r});
        }
      }
      function bbox(pts,fb){
        if(pts.length<8)return fb;
        return{x1:Math.min(...pts.map(p=>p.x)),x2:Math.max(...pts.map(p=>p.x)),
               y1:Math.min(...pts.map(p=>p.y)),y2:Math.max(...pts.map(p=>p.y))};
      }
      // Fallbacks if auto-detect fails
      const fbL={x1:W*.20,x2:W*.38,y1:H*.29,y2:H*.42};
      const fbR={x1:W*.55,x2:W*.74,y1:H*.29,y2:H*.42};
      const bL=bbox(lp,fbL), bR=bbox(rp,fbR);

      // ── SPRITE 1: Normal
      spriteNormal=makeCanvas().cv.toDataURL();

      // ── SPRITE 2: Blink (Pixel-perfect replacement of white eye pixels with black)
      const {cv:bv,cx:bx}=makeCanvas();
      const blinkData = bx.getImageData(0,0,W,H);
      const bD = blinkData.data;

      function closeEyePixels(b){
        if(!b)return;
        // Pad the bounding box slightly
        const minX = Math.max(0, Math.floor(b.x1) - 4);
        const maxX = Math.min(W-1, Math.ceil(b.x2) + 4);
        const minY = Math.max(0, Math.floor(b.y1) - 4);
        const maxY = Math.min(H-1, Math.ceil(b.y2) + 4);

        for(let r=minY; r<=maxY; r++){
          for(let c=minX; c<=maxX; c++){
            const i = (r*W + c) * 4;
            // If pixel is whitish (the eye), turn it into dark mask color
            if(bD[i+3]>50 && bD[i]>130 && bD[i+1]>130 && bD[i+2]>130){
              bD[i]   = 20; // R
              bD[i+1] = 10; // G
              bD[i+2] = 10; // B
              // Keep original alpha to maintain smooth anti-aliased edges
            }
          }
        }
      }
      closeEyePixels(bL); closeEyePixels(bR);
      bx.putImageData(blinkData, 0, 0);
      spriteBlink=bv.toDataURL();

      // ── SPRITE 3: Wide eyes (bright white radial glow around each eye)
      const {cv:wv,cx:wx}=makeCanvas();
      function drawGlow(cx2,b){
        const ex=(b.x1+b.x2)/2, ey=(b.y1+b.y2)/2;
        const rx=(b.x2-b.x1)/2+4, ry=(b.y2-b.y1)/2+4;
        const g=cx2.createRadialGradient(ex,ey,0,ex,ey,Math.max(rx,ry)*1.4);
        g.addColorStop(0,'rgba(255,255,255,0.7)');
        g.addColorStop(0.5,'rgba(255,220,220,0.3)');
        g.addColorStop(1,'rgba(255,255,255,0)');
        cx2.fillStyle=g; cx2.beginPath();
        cx2.ellipse(ex,ey,rx*1.4,ry*1.4,0,0,Math.PI*2); cx2.fill();
      }
      drawGlow(wx,bL); drawGlow(wx,bR);
      spriteWide=wv.toDataURL();

      // Set initial sprite
      img.src=spriteNormal;
      res();
    };
    raw.onerror=res;
  });
}

/* ─── PLATFORMS: store elements, resolve positions live ─── */
function scan(){
  platEls = Array.from(document.querySelectorAll(
    '.card,.stat-card,table,.navbar,.hero-inner,section,footer,hr'
  )).filter(el=>el.offsetWidth>50);
}

// Get live platform rects right now (scroll-safe)
function getLivePlatforms(){
  const list=[];
  for(const el of platEls){
    const r=el.getBoundingClientRect();
    // Only surfaces whose top edge is visible
    if(r.width>50 && r.top>-5 && r.top<window.innerHeight+5)
      list.push({t:r.top, l:r.left, r:r.right, el});
  }
  // Virtual floor always last
  list.push({t:window.innerHeight-2, l:-9999, r:9999, floor:true, el:null});
  return list;
}

function spawn(){
  scan();
  const live=getLivePlatforms();
  const opts=live.filter(p=>!p.floor);
  if(opts.length){
    const p=opts[Math.floor(Math.random()*opts.length)];
    x=p.l+(p.r-p.l)/2-CFG.W/2; y=p.t-CFG.H;
    physState='GROUND'; curPlatEl=p.el;
  } else {
    x=window.innerWidth/2-CFG.W/2; y=-CFG.H; physState='FALLING';
    curPlatEl=null;
  }
  vx=0;vy=0;
}

// Get current platform rect (live)
function getCurPlat(){
  if(!curPlatEl) return {t:window.innerHeight-2, l:-9999, r:9999, floor:true};
  const r=curPlatEl.getBoundingClientRect();
  return {t:r.top, l:r.left, r:r.right, el:curPlatEl};
}

/* ─── ANIMATION SYSTEM ─── */
// Apply animation ONLY to img element, never to bubble/emote containers
function setAnim(name, dur, timing='ease-in-out', repeat='infinite', onEnd){
  if(animState===name&&repeat==='infinite')return;
  animState=name;
  img.style.animation = name ? `${name} ${dur}s ${timing} ${repeat}` : 'none';
  if(onEnd&&repeat!=='infinite'){
    setTimeout(()=>{img.style.animation='none';animState='';onEnd();},dur*1000+20);
  }
}

function playOnce(name, dur, cb){
  animState='__'+name;
  img.style.animation=`${name} ${dur}s ease forwards`;
  setTimeout(()=>{img.style.animation='none';animState='';if(cb)cb();},dur*1000+20);
}

/* The facing scaleX is applied directly to imgWrap (which contains only the image) */
function applyFacing(){
  imgWrap.style.transform = `translateX(-50%) scaleX(${facing})`;
}

/* ─── SPEECH + EMOTE ─── */
function say(list, ms=2800){
  bubble.textContent=list[Math.floor(Math.random()*list.length)];
  bubble.classList.add('show');
  clearTimeout(bTimer);
  bTimer=setTimeout(()=>bubble.classList.remove('show'),ms);
}
function hideSay(){ bubble.classList.remove('show'); clearTimeout(bTimer); }

function showEmote(e){
  emote.textContent=e; emote.className='pop';
  setTimeout(()=>emote.className='',2200);
}

/* ─── WAKE UP ─── */
function wakeUp(){
  if(!isSleeping)return;
  isSleeping=false; zzz.className='';
  img.style.animation='none'; animState='';
}

/* ─── START SLEEP ─── */
function startIdleTimer(){
  clearTimeout(idleTimer);
  idleTimer=setTimeout(()=>{
    if(physState==='GROUND'&&!dragging&&Math.abs(vx)<.1){
      isSleeping=true;
      setAnim('sleep-anim',4,'ease-in-out','infinite');
      zzz.className='sleep';
      say(['Zzz... 😴','*Ngorok* 😪','Mimpiin chimichanga... 🌮💤','Healing factor mode hemat... 💤','Jangan berisik... shhh! 🤫'],6000);
    }
  },12000);
}

/* ─── LAND/SQUASH — 3 SEVERITY LEVELS ─── */
function doLand(impact){
  wakeUp(); startIdleTimer();
  isHurt=false;
  setEyeState('normal'); // Mata normal lagi setelah mendarat
  if(impact < 6){
    playOnce('squash-anim',.3);
  } else if(impact < 14){
    playOnce('squash-anim',.35);
    showEmote('😣');
    say(['Oof! 😣','Aduh lutut gue...','Lumayan kerasa tuh!','Untung superhero... 😅','Pendaratan kurang mulus!'],2500);
  } else {
    isHurt=true;
    playOnce('pain-anim',.7,()=>{ isHurt=false; say(['Masih hidup! 😤','Cuma patah tulang dikit... 🦴','Healing factor: ON 💊','Gua gak butuh BPJS! 💪','Sakitnya tuh di sini... ❤️‍🩹'],3000); });
    showEmote('💥');
    say(['ADUUUH!! 🤕💥','TULANG GUE!! 💀','BINTAAAAANG ⭐⭐⭐','SIAPA YANG NARUH LANTAI DI SINI?! 🤬'],3500);
  }
}

/* ─── EVENTS ─── */
wrap.addEventListener('mousedown',e=>{
  e.preventDefault(); e.stopPropagation();
  // Read position from actual rendered style, not from x/y which may lag
  const curLeft = parseFloat(wrap.style.left)||x;
  const curTop  = parseFloat(wrap.style.top)||y;
  dragging=true; physState='DRAG'; curPlatEl=null;
  // Offset = where on the character the user grabbed
  drag.ox = e.clientX - curLeft;
  drag.oy = e.clientY - curTop;
  drag.px = e.clientX; drag.pvx = 0;
  vx=0; vy=0;
  // Clear any one-shot animation cleanly
  img.style.animation='none';
  animState='drag';
  img.style.animation='panic-anim .14s ease-in-out infinite';
  wrap.style.transform='';
  shadow.style.opacity='0';
  wakeUp();
  setEyeState('wide'); // TERBELALAK saat diangkat
  say(['WAAA! 😱','OI JANGAN PEGANG-PEGANG!','MAU KEMANA KITA?? 🚀','TURUNIN GUE BRAY! 🆘','HEI, ITU PELECEHAN! 🤬','TOLONG! PENCULIKAN! 🚨','GUE LAPORIN HRD LU! 📝'],9999);
},{passive:false});

window.addEventListener('mousemove',e=>{
  if(!dragging)return;
  drag.pvx=e.clientX-drag.px; drag.px=e.clientX;
  // Update x,y directly — loop will apply these to wrap.style
  x=e.clientX-drag.ox;
  y=e.clientY-drag.oy;
  const sw=Math.max(-30,Math.min(30,drag.pvx*3));
  wrap.style.transform=`rotateZ(${sw}deg)`;
  if(drag.pvx>1){facing=1;applyFacing();}
  else if(drag.pvx<-1){facing=-1;applyFacing();}
});

window.addEventListener('mouseup',()=>{
  if(!dragging)return;
  dragging=false;
  physState='FALLING';
  vx=drag.pvx*1.2; vy=0;
  wrap.style.transform='';
  shadow.style.opacity='1';
  // Reset animation state cleanly
  img.style.animation='none';
  animState='';
  hideSay();
  const spd=Math.abs(drag.pvx);
  if(spd>8){showEmote('💨');say(['WUUUUUSHHH!! 💨','Ninja flight! 🥷','YOLO! 🌮','I BELIEVE I CAN FLY~ 🎶','AWAS MINGGIR! 🚀'],3000);}
  else say(['Pendaratan sempurna! 🦸‍♂️','Bebas dari cengkeraman! 😤','Fiuh... 😮‍💨','Jangan diulangi ya bos! 😒','Kurang kerjaan lu!'],2500);
  // Mata masih terbelalak saat jatuh, normal saat landing (diatur di doLand)
  startIdleTimer();
});

// Click interactions
wrap.addEventListener('click',e=>{
  e.stopPropagation();
  clicks++;
  clearTimeout(clickT);
  clickT=setTimeout(()=>{
    if(clicks>=3){
      playOnce('spin-anim',.6);
      showEmote('⚔️');
      say(['KATANA TIME! ⚔️','Maximum effort! 💪','SLICE N DICE! 🥩','Jurus rahasia ninja! 🥷','Mati kau bug! 🐛'],3000);
    } else {
      say(['Yoo bos! 👋','Mau chimichangas? 🌮','Data HR aman di tangan gue! 💼','Lagi ngoding bang? 💻','Ninja mode: Standby! 🥷','Jangan lupa minum air putih! 💧'],3000);
    }
    clicks=0;
  },340);
});

// Hover
wrap.addEventListener('mouseenter',()=>{
  if(dragging||physState==='FALLING')return;
  setAnim('idle-anim',3,'ease-in-out','infinite');
  showEmote('👋');
  say(['Geli woy! 😂','Ada apa bos? 👀','Kerja woy kerja! 💼','Awas kesentuh katana! ⚔️','Hai orang di balik layar! 👋'],2000);
});

// Right-click taunt
wrap.addEventListener('contextmenu',e=>{
  e.preventDefault();
  showEmote('😎');
  say(['Ngapain klik kanan? Mau inspect elemen ya? 🕵️‍♂️','Gua DEADPOOL, bukan menu context! 😎','Keempat dinding udah gue hancurin! 🧱','Developer web ini ganteng juga... 😏'],4000);
});

// Double-click = heal taunt
let lastClick=0;
wrap.addEventListener('dblclick',e=>{
  e.stopPropagation();
  wakeUp();
  playOnce('spin-anim',.4);
  showEmote('💊');
  say(['Healing factor! 💊','Regenerasi! ✨','Gua ga bisa mati! 😏'],3000);
});

// Dance key
document.addEventListener('keydown',e=>{
  if(e.key.toLowerCase()==='d'&&physState==='GROUND'&&!animState.startsWith('__')){
    wakeUp(); showEmote('🕺'); say(['Dance time! 🕺','Ninja moves! 💃']);
    let t=0; const dInt=setInterval(()=>{ t++; facing*=-1; applyFacing(); if(t>8){clearInterval(dInt);facing=1;applyFacing();}},180);
  }
  // Space = jump cheat
  if(e.key===' '&&physState==='GROUND'&&!jCharged&&!animState.startsWith('__')){
    e.preventDefault(); jCharged=true; vx=0; wakeUp();
    playOnce('jump-anim',.13,()=>{ vy=-13; vx=facing*4; physState='FALLING'; jCharged=false; say(['To infinity and beyond! 🚀','JUMP! ⚡','HAP! 🥷']); });
  }
});

// Scroll reaction
let scrollT2=null;
window.addEventListener('scroll',()=>{
  if(dragging)return;
  clearTimeout(scrollT2);
  scrollT2=setTimeout(()=>{
    wakeUp();
    if(Math.random()<.4) say(['WOY GUNCANG-GUNCANG! 😵','GEMPA BUMI!! 🌋','Buset scrollnya ngebut amat bang! 🎢','Mual nih... 🤢'],2500);
  },300);
},true);

// Window blur = bored
window.addEventListener('blur',()=>{ if(physState==='GROUND') say(['Woy, buka tab apa tuh?! 🤨','Ditinggalin mulu... sedih akutu 🥺','Awas ya kalo buka yang aneh-aneh! 🔞'],3500); });
window.addEventListener('focus',()=>{ wakeUp(); say(['Nah gitu dong balik! 🎉','Ketahuan lu habis main sosmed! 👀','Ayo kerja lagi bos! 💼'],2500); });

/* ─── COLLISION (live positions, scroll-safe) ─── */
function checkLand(){
  if(vy<0)return false;
  const foot=y+CFG.H, cx=x+CFG.W/2;
  const live=getLivePlatforms();
  for(const p of live){
    if(foot>=p.t-4&&foot<=p.t+18&&cx>=p.l&&cx<=p.r){
      const imp=vy; y=p.t-CFG.H; vy=0; vx*=.5;
      physState='GROUND'; curPlatEl=p.el||null;
      doLand(imp); return true;
    }
  }
  return false;
}

// Called each ground frame — re-check if still on platform
function checkEdgeLive(){
  if(!curPlatEl){
    // On floor, always valid
    return;
  }
  const p=getCurPlat();
  const cx=x+CFG.W/2;
  // Also check: if platform top has scrolled far from where Deadpool stands
  const foot=y+CFG.H;
  const platformMoved = Math.abs(foot - p.t) > 20; // platform scrolled away
  if(cx < p.l-10 || cx > p.r+10 || platformMoved){
    physState='FALLING'; curPlatEl=null;
  } else {
    // Snap Y to follow platform as page scrolls
    y = p.t - CFG.H;
  }
}

/* ─── AI BRAIN ─── */
const idleSays=['Bosen nih... ada penjahat gak? 🥱','Kapan break siang nih? 🌮','Kode HR ini spaghetti banget! 🍝','Cek laporan absen ah... 📋','Gue butuh liburan ke Bahamas! 🏝️','Sssst... jangan bilang bos gue lagi santai 🤫','Katana gue berdebu nih ⚔️','Ada yang lihat Wolverine? 🐺','Gaji bulan ini aman gak bos? 💰','Fourth wall mana fourth wall? 🧱','Psst... yang lagi baca ini jomblo ya? 👀'];
function runAI(dt){
  if(isSleeping||isHurt)return;
  aiT+=dt; if(aiT<58)return; aiT=0;
  const r=Math.random();
  if(r<.32){ const d=Math.random()>.5?1:-1; vx=d*CFG.WALK; facing=d; applyFacing(); startIdleTimer(); }
  else if(r<.50){ vx=0; }
  else if(r<.58&&!jCharged&&!animState.startsWith('__')){
    jCharged=true; vx=0; startIdleTimer();
    playOnce('squash-anim',.15,()=>{
      playOnce('jump-anim',.13,()=>{
        vy=-(11+Math.random()*3); vx=facing*(3+Math.random()*4);
        physState='FALLING'; jCharged=false;
        say(['PARKOUR! 🤸‍♂️','YEEHAAW! 🤠','Terbang bebas! 🕊️','Ninja leap! 🌮','Lihat aksi gue! 🎥']);
      });
    });
  } else if(r<.66){ showEmote(['🤔','😏','🥷','💪','🌮','⚔️','😤','💼'][Math.floor(Math.random()*8)]); }
  else if(r<.75){ say(idleSays); }
  else if(r<.82){ // Sprint burst
    const d=Math.random()>.5?1:-1; facing=d; applyFacing(); vx=d*CFG.WALK*2.8; startIdleTimer();
    setTimeout(()=>{vx=0;},500);
  }
}

/* ─── MAIN LOOP ─── */
function loop(now){
  const dt=Math.min((now-lastT)/16.667,2.5); lastT=now;

  if(!dragging){
    if(physState==='FALLING'){
      vy+=CFG.G*dt; y+=vy*dt; x+=vx*dt;
      vx*=Math.pow(CFG.AIR,dt);
      shadow.style.opacity='.2'; shadow.style.width='20px';
      setEyeState('wide'); // TERBELALAK saat jatuh
      // Tilt during flight
      if(!animState.startsWith('__')){
        const tilt=Math.max(-22,Math.min(22,vx*2));
        img.style.animation='none'; animState='fall';
        img.style.transform=`rotate(${tilt}deg)`;
      }
      if(!checkLand()&&y>window.innerHeight-CFG.H){
        y=window.innerHeight-CFG.H; const imp=vy; vy=0; vx*=.5;
        physState='GROUND'; curPlatEl=null; doLand(imp); // doLand resets eyes
      }
    } else if(physState==='GROUND'){
      x+=vx*dt; vx*=Math.pow(CFG.GND,dt);
      shadow.style.opacity='1'; shadow.style.width='34px';
      // Live edge check — snaps Y when scrolling, falls off if edge reached
      checkEdgeLive();
      if(!animState.startsWith('__')) runAI(dt);
      if(!animState.startsWith('__')){
        img.style.transform=''; // clear tilt
        if(Math.abs(vx)>0.3){
          if(vx>0)facing=1; else if(vx<0)facing=-1;
          applyFacing();
          setAnim('walk-anim',.42,'ease-in-out','infinite');
        } else {
          setAnim('idle-anim',3,'ease-in-out','infinite');
        }
      }
    }
    if(x<0){x=0;vx=Math.abs(vx)*.5;}
    if(x>window.innerWidth-CFG.W){x=window.innerWidth-CFG.W;vx=-Math.abs(vx)*.5;}
    if(y>window.innerHeight-CFG.H+5){y=window.innerHeight-CFG.H;vy=0;}
  }

  // Apply position every frame regardless of state
  wrap.style.left=x+'px';
  wrap.style.top=y+'px';
  requestAnimationFrame(loop);
}

/* ─── BOOT ─── */
async function boot(){
  await loadSprite(); scan(); spawn();
  setInterval(scan, CFG.SCAN_MS);
  window.addEventListener('resize',()=>{scan();wakeUp();});
  requestAnimationFrame(loop);
  startIdleTimer();
  startBlink(); // Mulai kedip-kedip saat boot
  setTimeout(()=>{say(['Halo bos! 🌮','Wade Wilson siap! ⚡','Ninja HR mode! 🥷']);showEmote('👋');},900);
  setInterval(()=>{if(!dragging&&physState==='GROUND'&&!isSleeping) showEmote(['❤️','💼','📊','🌮','⚔️','🥷','😎','🤙'][Math.floor(Math.random()*8)]);},18000);
}
boot();
})();
</script>
