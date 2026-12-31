
<?php
session_start();
include 'koneksi.php';
require_once 'includes/security.php';
require_once 'includes/audit.php';

auto_login_remember($conn);

if (isset($_SESSION['id_pengguna'])) {
    $r = $_SESSION['role'] ?? 'user';
    header('Location: ' . ($r === 'admin' ? 'admin/index.php' : ($r === 'ticket_manager' ? 'ticket_manager/index.php' : 'index.php')));
    exit;
}

$pesan_error = '';

if (isset($_GET['daftar']) && $_GET['daftar'] === 'berhasil') {
    $pesan_sukses = "Registrasi berhasil! Silakan login.";
} else {
    $pesan_sukses = '';
}

if (isset($_POST['login'])) {
    require_csrf_form();
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "
        SELECT id_pengguna, nama, email, password, role
        FROM pengguna
        WHERE email = ?
        LIMIT 1
    ");

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user && !empty($user['password']) &&
        password_verify($password, $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['id_pengguna'] = $user['id_pengguna'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        if (!empty($_POST['remember'])) {
            set_remember_cookie($conn, (int)$user['id_pengguna']);
        }

        catat_log_akses($conn, (int)$user['id_pengguna'], 'LOGIN_BERHASIL', 'Role: ' . $user['role']);

        mysqli_stmt_close($stmt);

        if ($user['role'] === 'admin') {
            header("Location: admin/index.php");
        } elseif ($user['role'] === 'ticket_manager') {
            header("Location: ticket_manager/index.php");
        } else {
            header("Location: index.php");
        }

        exit;

    } else {
        catat_log_akses($conn, $user ? (int)$user['id_pengguna'] : null, 'LOGIN_GAGAL', 'Email: ' . $email);
        $pesan_error = "Email atau password salah.";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - TICKETIN</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 25px;
    font-family: Arial, sans-serif;
    background: #080b16;
    color: white;
    overflow-x: hidden;
    position: relative;
}

.background-glow {
    position: fixed;
    width: 450px;
    height: 450px;
    border-radius: 50%;
    filter: blur(120px);
    opacity: .16;
    pointer-events: none;
    z-index: 0;
}

.glow-one {
    background: #8055ff;
    top: -150px;
    right: -100px;
}

.glow-two {
    background: #2779ff;
    bottom: -150px;
    left: -150px;
}

#lilyBg {
    position: fixed;
    inset: 0;
    width: 100%;
    height: 100%;
    z-index: 0;
    pointer-events: none;
    display: block;
}

.container {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 430px;
    padding: 35px;
    background: rgba(23, 23, 41, 0.88);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    border: 1px solid #343b5c;
    border-radius: 18px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.45);
}

.logo {
    text-align: center;
    font-size: 27px;
    font-weight: bold;
    margin-bottom: 25px;
}

.logo span {
    color: #a78bfa;
}

h2 {
    text-align: center;
    margin-bottom: 10px;
}

.subtitle {
    text-align: center;
    color: #969db4;
    font-size: 14px;
    margin-bottom: 25px;
}

label {
    display: block;
    margin: 18px 0 8px;
    font-size: 14px;
}

input {
    width: 100%;
    padding: 13px;
    border-radius: 9px;
    border: 1px solid #424b70;
    background: #0e1429;
    color: white;
    outline: none;
}

input:focus {
    border-color: #a78bfa;
}

button {
    width: 100%;
    padding: 14px;
    margin-top: 25px;
    border: none;
    border-radius: 9px;
    background: linear-gradient(90deg, #7657e8, #3989e8);
    color: white;
    font-weight: bold;
    font-size: 15px;
    cursor: pointer;
}

button:hover {
    opacity: 0.9;
}

.error, .success {
    padding: 12px;
    border-radius: 8px;
    font-size: 14px;
    margin-bottom: 15px;
}

.error {
    background: #572c3c;
    color: #ffd7df;
}

.success {
    background: #244b48;
    color: #70e6bd;
}

.footer {
    text-align: center;
    color: #969db4;
    font-size: 14px;
    margin-top: 22px;
}

a {
    color: #b9a5ff;
    text-decoration: none;
}
</style>
<link rel="stylesheet" href="assets/css/page-transition.css">
<script>if(!matchMedia('(prefers-reduced-motion:reduce)').matches&&!('onpageswap'in window))document.documentElement.classList.add('tt-pre-enter');</script>
</head>

<body>

<canvas id="lilyBg" aria-hidden="true"></canvas>
<div class="background-glow glow-one"></div>
<div class="background-glow glow-two"></div>

<div class="container">

    <div class="logo">TICKET<span>IN.</span></div>

    <h2>Selamat Datang Kembali</h2>

    <p class="subtitle">
        Login untuk melanjutkan pengalaman event kamu.
    </p>

    <?php if ($pesan_sukses !== ''): ?>
        <div class="success">
            <?= htmlspecialchars($pesan_sukses) ?>
        </div>
    <?php endif; ?>

    <?php if ($pesan_error !== ''): ?>
        <div class="error">
            <?= htmlspecialchars($pesan_error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <?= csrf_field() ?>

        <label>Email</label>
        <input
            type="email"
            name="email"
            placeholder="Masukkan email"
            required
        >

        <label>Password</label>
        <input
            type="password"
            name="password"
            placeholder="Masukkan password"
            required
        >

        <label style="display:flex;align-items:center;gap:8px;margin-top:14px;cursor:pointer;font-size:13px;color:#969db4;">
            <input type="checkbox" name="remember" value="1" style="width:auto;margin:0;">
            Ingat saya (30 hari)
        </label>

        <button type="submit" name="login">
            Login Sekarang
        </button>

    </form>

    <div class="footer">
        Belum punya akun?
        <a href="register.php">Daftar di sini</a>
    </div>

    <div class="footer">
        <a href="index.php">← Kembali ke Beranda</a>
    </div>

</div>

<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@700&display=swap" rel="stylesheet">
<script>
/* LILY GARDEN: ASCII flower background (sama seperti index.php) */
(()=>{
const cv=document.getElementById('lilyBg'),ctx=cv.getContext('2d');
const FF="'JetBrains Mono','Fira Code',ui-monospace,Menlo,Consolas,monospace";
const R=Math.random,PI=Math.PI,sin=Math.sin,cos=Math.cos;
const clamp=(v,a,b)=>v<a?a:v>b?b:v;
let W,H,DPR,CELL=7,bg;
const PAL=[
 {n:'Casablanca',dot:'#fff',base:[255,250,236],mid:[250,250,252],tip:[218,224,240],edge:[160,170,196]},
 {n:'Ivory',dot:'#f3e9c6',base:[255,243,205],mid:[250,241,218],tip:[232,222,190],edge:[184,170,132]},
 {n:'Moonlight',dot:'#b9c2d8',base:[236,240,252],mid:[206,214,230],tip:[158,170,198],edge:[110,122,152]},
 {n:'Lavender',dot:'#b99cf0',base:[246,236,255],mid:[214,194,248],tip:[166,136,224],edge:[124,100,182]}];
const rg=(c,k=1,a=1)=>`rgba(${c[0]*k|0},${c[1]*k|0},${c[2]*k|0},${a})`;
function glowSprite(r,g,b){const s=document.createElement('canvas');s.width=s.height=128;const x=s.getContext('2d');
 const gr=x.createRadialGradient(64,64,0,64,64,64);gr.addColorStop(0,`rgba(${r},${g},${b},1)`);gr.addColorStop(.35,`rgba(${r},${g},${b},.3)`);gr.addColorStop(1,`rgba(${r},${g},${b},0)`);
 x.fillStyle=gr;x.fillRect(0,0,128,128);return s}
const GW=glowSprite(255,250,238),GL=glowSprite(190,160,240);
const CH='.:+*#@';
let flowers=[],P=[],rings=[],sel=-1,wind=0;
const M={x:-999,y:-999,tx:-999,ty:-999,on:false};

function mk(){
 const z=.3+R()*.7,sc=clamp(Math.min(W,H)/850,.6,1.1);
 const hr=Math.round((6+z*14)*sc),SL=Math.round(hr*.2),ex=Math.ceil(hr*1.5);
 const cvs=document.createElement('canvas');cvs.width=ex*2;cvs.height=(Math.ceil(hr*1.45)+2)*2;
 const pm=[0,0,1,2,3,3][R()*6|0];
 return{z,hr,SL,bw:cvs.width,bh:cvs.height,cy:Math.ceil(hr*1.45)+2,g:cvs.getContext('2d',{willReadFrequently:true}),
  hx:R()*W,hy:R()*H,vx:(R()-.5)*26*z,vy:(R()-.5)*16-2,ph:R()*6.28,f1:.15+R()*.25,f2:.12+R()*.25,
  bend:(R()-.5)*80,pitch:.55+R()*.75,sd:R()<.5?1:-1,palMix:pm,pal:sel<0?pm:sel,
  bloom:R(),bt:R(),bTimer:R()*6,ox:0,oy:0,ovx:0,ovy:0,k:1.6,scatter:0,mode:R()<.5?1:-1,
  nearS:0,x:0,y:0,sp:0,rotS:0,
  leaves:[{u:.3+R()*.1,s:1,len:.9},{u:.52+R()*.1,s:-1,len:1.05},{u:.75+R()*.08,s:1,len:.8}]};
}
function buildBg(){
 bg=document.createElement('canvas');bg.width=W*DPR;bg.height=H*DPR;const b=bg.getContext('2d');b.scale(DPR,DPR);
 b.font=`${CELL}px ${FF}`;b.textAlign='center';b.textBaseline='middle';b.fillStyle='rgba(190,180,225,.1)';
 for(let y=CELL/2;y<H;y+=CELL)for(let x=CELL/2;x<W;x+=CELL)b.fillText('.',x,y);
}
let rt;
function resize(){
 DPR=Math.min(devicePixelRatio||1,2);W=innerWidth;H=innerHeight;CELL=W<600?6:7;
 cv.width=W*DPR;cv.height=H*DPR;ctx.setTransform(DPR,0,0,DPR,0,0);
 clearTimeout(rt);rt=setTimeout(()=>{buildBg();
  const n=clamp(Math.round(W*H/170000),4,8);
  while(flowers.length<n)flowers.push(mk());while(flowers.length>n)flowers.pop();
  flowers.sort((a,b)=>a.z-b.z)},120);
 if(!bg)buildBg();
}
addEventListener('resize',resize);

function proj(r,a,e,sP,cP){return[r*cos(e)*cos(a),r*cos(e)*sin(a)*sP-r*sin(e)*cP]}
function paint(f,t){
 const g=f.g,Pl=PAL[f.pal],b=f.bloom,hr=f.hr,SL=f.SL,wf=wind+sin(t*1.3+f.ph)*.15;
 g.setTransform(1,0,0,1,0,0);g.clearRect(0,0,f.bw,f.bh);
 g.translate(f.bw/2,f.cy);g.rotate(f.rotS);g.lineCap='round';
 const e0=(1-b)*1.25+.1,curl=.9*b,pitch=f.pitch+wf*.1+(1-b)*.3,sP=sin(pitch),cP=cos(pitch);
 const Lr=hr*(.55+.45*b),wid=hr*.2*(.6+.4*b),spin=f.ph+t*.04*f.sd;
 for(let pass=0;pass<2;pass++)for(let p=0;p<6;p++){
  const a=spin+p*PI/3+sin(t*1.5+p*1.1+f.ph)*.06*(1+Math.abs(wf)*2),sa=sin(a);
  if((sa<0)!==(pass===0))continue;
  const inn=p&1,len=Lr*(inn?.9:1),wd=wid*(inn?1.15:1),k=pass===0?.76:1;
  const[mx,my]=proj(len*.5,a,e0-curl*.5,sP,cP),[tx,ty]=proj(len,a,e0-curl,sP,cP);
  const wx=-sa*wd*2,wy=cos(a)*sP*wd*2;
  const pg=g.createLinearGradient(0,0,tx,ty);pg.addColorStop(0,rg(Pl.base,k));pg.addColorStop(.5,rg(Pl.mid,k));pg.addColorStop(1,rg(Pl.tip,k));
  g.fillStyle=pg;g.beginPath();g.moveTo(0,0);g.quadraticCurveTo(mx+wx,my+wy,tx,ty);g.quadraticCurveTo(mx-wx,my-wy,0,0);g.fill();
  g.strokeStyle=rg(Pl.edge,1,.55);g.lineWidth=.8;g.stroke();
  g.strokeStyle='rgba(255,255,255,.4)';g.lineWidth=.7;g.beginPath();g.moveTo(0,0);g.lineTo(tx*.8,ty*.8);g.stroke();
  if(pass===1&&b>.5){g.fillStyle=rg(Pl.edge,1,.75);g.fillRect(tx*.28+wx*.15,ty*.28+wy*.15,1,1);g.fillRect(tx*.4-wx*.2,ty*.4-wy*.2,1,1);g.fillRect(tx*.5+wx*.1,ty*.5+wy*.1,1,1)}
 }
 g.fillStyle='rgba(224,240,178,.9)';g.beginPath();g.arc(0,0,Math.max(1.2,hr*.13),0,7);g.fill();
 if(b>.3){for(let p=0;p<6;p++){const a=spin+p*PI/3+.5,[sx,sy]=proj(Lr*.6*(.8+.2*b),a,.35-.4*b,sP,cP);
  g.strokeStyle='rgba(252,242,214,.95)';g.lineWidth=.8;g.beginPath();g.moveTo(0,0);g.lineTo(sx,sy);g.stroke();
  g.fillStyle='rgb(255,224,166)';g.fillRect(sx-1,sy-.6,2.2,1.5)}
  const[px,py]=proj(Lr*.78,spin+.3,.5-.3*b,sP,cP);g.strokeStyle='#fff';g.lineWidth=1;g.beginPath();g.moveTo(0,0);g.lineTo(px,py);g.stroke();g.fillStyle='#fff';g.fillRect(px-1,py-1,2,2)}
}
const BK=new Array(4096),BC=new Array(4096),used=[];
function add(k,x,y,i){let a=BK[k];if(!a)a=BK[k]=[];if(!a.length)used.push(k);a.push(x,y,i)}
function flush(){for(const k of used){const a=BK[k];let c=BC[k];if(!c)c=BC[k]=`rgb(${(k>>8)*17},${((k>>4)&15)*17},${(k&15)*17})`;
 ctx.fillStyle=c;for(let i=0;i<a.length;i+=3)ctx.fillText(CH[a[i+2]],a[i],a[i+1]);a.length=0}used.length=0}
function raster(f,tick){
 const L0=Math.round(f.x/CELL-f.bw/2),T0=Math.round(f.y/CELL-f.cy);
 if((L0+f.bw)*CELL<0||L0*CELL>W||(T0+f.bh)*CELL<0||T0*CELL>H)return false;
 paint(f,tickT);
 const d=f.g.getImageData(0,0,f.bw,f.bh).data,bw=f.bw;
 for(let j=0;j<f.bh;j++){const row=j*bw*4;for(let i=0;i<bw;i++){const o=row+i*4,al=d[o+3];if(al<110)continue;
  const r=d[o],gg=d[o+1],bb=d[o+2],lum=(r*.3+gg*.59+bb*.11)/255;
  let ix=lum<.2?0:lum<.38?1:lum<.52?2:lum<.66?3:lum<.8?4:5;
  if(al<200&&ix>0)ix--;
  if(((i*7+j*13+tick*5)&15)===0)ix=clamp(ix+((i+j+tick)&1?1:-1),0,5);
  add((r>>4)<<8|(gg>>4)<<4|(bb>>4),(L0+i)*CELL+CELL/2,(T0+j)*CELL+CELL/2,ix)}}
 return true;
}
let tickT=0;
const snap=v=>Math.round(v/CELL)*CELL;
function spark(x,y,pal,v,life,ch){P.push({k:0,x,y,vx:(R()-.5)*v,vy:(R()-.5)*v-6,life,max:life,ph:R()*6.28,ch:ch||'.:+'[R()*3|0],pal})}
function petalP(x,y,vx,vy){if(P.length>380)return;P.push({k:1,x,y,vx:vx||0,vy:vy||20,g:22+R()*26,life:16,max:16,ph:R()*6.28,rot:R()*6.28,sp:(R()-.5)*3,pal:sel<0?[0,0,1,2,3][R()*5|0]:sel})}

let last=0,tAcc=0;
function frame(ts){
 requestAnimationFrame(frame);
 const dt=Math.min((ts-last)/1000,.05);last=ts;if(dt<=0)return;tAcc+=dt;const t=tAcc;tickT=t;const tick=Math.floor(t*4);
 wind=.55*sin(t*.5)+.35*sin(t*.23+2)+.25*Math.max(0,sin(t*.11))*sin(t*1.7);
 M.x+=(M.tx-M.x)*Math.min(1,dt*10);M.y+=(M.ty-M.y)*Math.min(1,dt*10);
 ctx.globalAlpha=1;ctx.globalCompositeOperation='source-over';ctx.clearRect(0,0,W,H);
 ctx.drawImage(bg,0,0,W,H);
 ctx.textAlign='center';ctx.textBaseline='middle';ctx.font=`700 ${CELL+1}px ${FF}`;
 if(M.on){const cx=Math.round(M.x/CELL),cy=Math.round(M.y/CELL),rr=9;ctx.fillStyle='#cdb8f0';
  for(let j=-rr;j<=rr;j++)for(let i=-rr;i<=rr;i++){const d=Math.hypot(i,j);if(d>rr)continue;
   ctx.globalAlpha=Math.pow(1-d/rr,2)*.6;ctx.fillText(d<2.2?'+':':',(cx+i)*CELL+CELL/2,(cy+j)*CELL+CELL/2)}
  ctx.globalAlpha=1}
 const Rm=200;
 for(const f of flowers){
  f.hx+=f.vx*dt;f.hy+=f.vy*dt;const mg=f.hr*2+f.SL;
  if(f.hx<-mg)f.hx=W+mg;if(f.hx>W+mg)f.hx=-mg;if(f.hy<-mg*CELL*.3)f.hy=H+mg*CELL*.3;if(f.hy>H+mg*CELL*.3)f.hy=-mg*CELL*.3;
  const px=f.hx+sin(t*f.f1+f.ph)*40*f.z,py=f.hy+cos(t*f.f2+f.ph*1.3)*24*f.z;
  const cx=px+f.ox,cy=py+f.oy;let near=0;
  if(M.on){const dx=cx-M.x,dy=cy-M.y,d=Math.hypot(dx,dy)||1,rr=Rm*(.7+f.z*.5);
   if(d<rr){near=1-d/rr;const ux=dx/d,uy=dy/d;let s=f.mode>0?-1:1;if(f.mode>0&&d<rr*.4)s=.8;
    const a=near*(f.mode>0?170:240)*s;f.ovx+=ux*a*dt;f.ovy+=uy*a*dt}}
  f.scatter-=dt;const kT=f.scatter>0?.1:1.6;f.k+=(kT-f.k)*Math.min(1,dt*2);
  f.ovx+=(-f.k*f.ox-2.4*f.ovx)*dt;f.ovy+=(-f.k*f.oy-2.4*f.ovy)*dt;
  f.ox=clamp(f.ox+f.ovx*dt,-600,600);f.oy=clamp(f.oy+f.ovy*dt,-600,600);
  const nx=px+f.ox,ny=py+f.oy,vxm=(nx-f.x)/dt;f.sp=Math.hypot(nx-f.x,ny-f.y)/dt;f.x=nx;f.y=ny;
  if(f.sp<4000){const rt_=clamp(vxm*.0035,-.35,.35)+wind*.07;f.rotS+=(rt_-f.rotS)*Math.min(1,dt*3)}
  f.nearS+=(near-f.nearS)*Math.min(1,dt*4);
  f.bTimer-=dt;if(near>.15)f.bt=1;else if(f.bTimer<=0){f.bt=R()<.45?.04+R()*.2:.8+R()*.2;f.bTimer=4+R()*8}
  f.bloom+=(f.bt-f.bloom)*Math.min(1,dt*.7);
  const al=clamp((.35+f.z*.65+f.nearS*.2)*.8,0,1);
  const gs=f.hr*CELL*(2.2+f.bloom*.8+f.nearS*1.2);
  ctx.globalCompositeOperation='lighter';ctx.globalAlpha=clamp((.08+.07*sin(t*1.6+f.ph)+f.nearS*.3)*al,0,.6);
  ctx.drawImage(f.pal===3?GL:GW,f.x-gs/2,f.y-gs/2,gs,gs);ctx.globalCompositeOperation='source-over';
  ctx.globalAlpha=al;
  if(raster(f,tick)){flush();
   if(f.sp>25&&R()<dt*45)spark(snap(f.x+(R()-.5)*f.hr*CELL*.8),snap(f.y+(R()-.5)*f.hr*CELL*.8),f.pal,0,.9,'.');
   if(R()<dt*5*f.z)spark(f.x+(R()-.5)*f.hr*CELL*1.6,f.y+(R()-.5)*f.hr*CELL*1.6,f.pal,14,1.4+R(),'+');
   if(f.bloom>.7&&R()<dt*.16)petalP(f.x+(R()-.5)*f.hr*CELL,f.y,(R()-.5)*20,15)}
 }
 ctx.globalAlpha=1;
 if(R()<dt*1.3)petalP(R()*W*1.1-W*.05,-12);
 for(let i=P.length-1;i>=0;i--){const p=P[i];p.life-=dt;
  if(p.life<=0||(p.k===1&&p.y>H+20)){P[i]=P[P.length-1];P.pop();continue}
  const Pl=PAL[p.pal];
  if(p.k===1){p.vx+=((wind*36-p.vx)*.8+sin(t*2+p.ph)*28)*dt;p.vy+=(p.g-p.vy)*dt*.6;p.rot+=p.sp*dt;
   if(M.on){const dx=p.x-M.x,dy=p.y-M.y,d=Math.hypot(dx,dy);if(d<120&&d>1){p.vx+=dx/d*(1-d/120)*280*dt;p.vy+=dy/d*(1-d/120)*280*dt}}
   p.x+=p.vx*dt;p.y+=p.vy*dt;ctx.globalAlpha=.85;ctx.fillStyle=rg(Pl.mid);
   const ca=cos(p.rot)*CELL,sa=sin(p.rot)*CELL;
   ctx.fillText('#',snap(p.x),snap(p.y));ctx.fillText('+',snap(p.x+ca),snap(p.y+sa));ctx.fillText(':',snap(p.x-ca),snap(p.y-sa));
  }else{p.vx*=.985;p.vy*=.985;p.x+=(p.vx+wind*6)*dt;p.y+=p.vy*dt;
   ctx.globalAlpha=Math.min(1,p.life/p.max*1.6)*(.6+.4*sin(t*8+p.ph))*.9;ctx.fillStyle=rg(Pl.base);ctx.fillText(p.ch,snap(p.x),snap(p.y))}
 }
 ctx.fillStyle='#cdb8f0';
 for(let i=rings.length-1;i>=0;i--){const r=rings[i];r.t+=dt;if(r.t>1.1){rings.splice(i,1);continue}
  const rad=r.t*260,n=Math.round(rad/5)+16;ctx.globalAlpha=(1-r.t/1.1)*.85;
  for(let j=0;j<n;j++){const an=j/n*PI*2;ctx.fillText(j%2?'.':'+',snap(r.x+cos(an)*rad),snap(r.y+sin(an)*rad))}}
 ctx.globalAlpha=1;
}
function move(e){M.tx=e.clientX;M.ty=e.clientY;if(!M.on){M.x=M.tx;M.y=M.ty}M.on=true}
addEventListener('pointermove',move);
document.addEventListener('mouseleave',()=>{M.on=false});
addEventListener('pointerdown',e=>{
 if(e.target.closest&&e.target.closest('a,button,input,select,textarea,label'))return;
 move(e);const mx=e.clientX,my=e.clientY;rings.push({x:mx,y:my,t:0});
 for(const f of flowers){const dx=f.x-mx,dy=f.y-my,d=Math.hypot(dx,dy)||1;
  if(d<380){const k=1-d/380;f.ovx+=dx/d*640*k*(.6+f.z*.5);f.ovy+=dy/d*640*k*(.6+f.z*.5);f.scatter=3.4;f.bt=1;f.bTimer=6}}
 for(let i=0;i<30;i++){const a=R()*PI*2,v=40+R()*130;P.push({k:0,x:mx,y:my,vx:cos(a)*v,vy:sin(a)*v,life:1.2+R()*1.2,max:2.4,ph:R()*6.28,ch:'.:+*'[R()*4|0],pal:sel<0?R()*4|0:sel})}
 for(let i=0;i<14;i++){const a=R()*PI*2,v=40+R()*110;petalP(mx,my,cos(a)*v,sin(a)*v)}
});

resize();
(document.fonts&&document.fonts.load?document.fonts.load('700 8px "JetBrains Mono"').catch(()=>{}):Promise.resolve()).then(()=>{buildBg();requestAnimationFrame(frame)});
})();
</script>
<script src="assets/js/page-transition.js" defer></script>
</body>
</html>
