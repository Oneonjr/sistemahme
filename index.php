<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Em manutenção — Voltamos já</title>
  <style>
    :root{
      --bg1:#0f172a;
      --bg2:#081129;
      --accent:#00c094; /* sugerido pelo seu perfil */
      --glass: rgba(255,255,255,0.06);
      --soft: rgba(255,255,255,0.04);
      --text:#e6f0f2;
    }
    *{box-sizing:border-box}
    html,body{height:100%;margin:0;font-family:Inter,Segoe UI,Roboto,Arial,sans-serif;background:linear-gradient(135deg,var(--bg1),var(--bg2));color:var(--text);}

    /* Layout central */
    .wrap{
      min-height:100vh;
      display:grid;
      place-items:center;
      padding:40px 20px;
      overflow:hidden;
      position:relative;
    }

    /* Animated gradient rings */
    .rings{
      position:absolute;inset:0;pointer-events:none;filter:blur(40px);mix-blend-mode:screen;opacity:0.85
    }
    .ring{
      position:absolute;border-radius:999px;opacity:0.35;animation:float 8s ease-in-out infinite;
      background:radial-gradient(circle at 20% 20%, rgba(0,192,148,0.9), transparent 30%), linear-gradient(90deg, rgba(0,192,148,0.25), rgba(0,160,255,0.08));
      transform:translate3d(0,0,0);
    }
    .ring.r1{width:420px;height:420px;left:-8%;top:10%;animation-duration:12s}
    .ring.r2{width:700px;height:700px;right:-12%;bottom:5%;animation-duration:18s}
    .ring.r3{width:260px;height:260px;left:30%;bottom:-8%;animation-duration:14s}

    @keyframes float{0%{transform:translateY(0) scale(1)}50%{transform:translateY(-18px) scale(1.03)}100%{transform:translateY(0) scale(1)}}

    /* Card */
    .card{
      width:100%;max-width:980px;background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));border:1px solid rgba(255,255,255,0.04);backdrop-filter: blur(8px);border-radius:18px;padding:36px;display:flex;gap:28px;align-items:center;box-shadow:0 10px 40px rgba(2,6,23,0.6);
      transform:translateZ(0);
    }

    /* Left: content */
    .content{flex:1;min-width:240px}
    h1{margin:0;font-size:32px;letter-spacing:-0.02em}
    p.lead{margin:8px 0 18px;color:rgba(230,240,242,0.9)}

    .countdown{display:flex;gap:12px;margin-top:12px}
    .countdown .item{background:var(--glass);padding:10px 12px;border-radius:10px;min-width:64px;text-align:center}
    .countdown .n{font-weight:700;font-size:18px}
    .countdown .lbl{font-size:11px;color:rgba(230,240,242,0.6);margin-top:4px}

    .cta{margin-top:20px;display:flex;gap:12px}
    .btn{padding:10px 14px;border-radius:10px;border:0;cursor:pointer;font-weight:600}
    .btn.primary{background:linear-gradient(90deg,var(--accent),#00a0ff);color:#022;box-shadow:0 6px 22px rgba(0,192,148,0.12);}
    .btn.ghost{background:transparent;border:1px solid rgba(255,255,255,0.06);color:var(--text)}

    /* Right: image area */
    .visual{width:260px;height:260px;flex-shrink:0;display:grid;place-items:center;position:relative}
    .visual .holder{width:100%;height:100%;border-radius:14px;background:linear-gradient(180deg,rgba(255,255,255,0.02),rgba(255,255,255,0.01));display:grid;place-items:center;border:1px solid var(--soft);overflow:hidden;position:relative}

    .visual img{max-width:82%;max-height:82%;transform:translateY(0);transition:transform .6s cubic-bezier(.2,.9,.3,1)}
    .visual .glow{position:absolute;inset:0;box-shadow:0 30px 80px rgba(0,192,148,0.06) inset;pointer-events:none}

    /* Floating badges */
    .badge{position:absolute;right:-20px;top:-18px;background:linear-gradient(90deg,var(--accent),#00a0ff);color:#022;padding:8px 12px;border-radius:999px;font-weight:700;box-shadow:0 10px 30px rgba(0,160,255,0.08);transform:rotate(6deg)}

    /* Particles canvas overlay */
    canvas#particles{position:absolute;inset:0;pointer-events:none}

    /* Footer tiny text */
    .meta{font-size:12px;color:rgba(230,240,242,0.6);margin-top:8px}

    /* Responsive */
    @media (max-width:820px){
      .card{flex-direction:column;align-items:center;text-align:center;padding:28px}
      .visual{width:200px;height:200px}
      h1{font-size:26px}
      .countdown{justify-content:center}
    }

    /* Nice entrance animation */
    .card{opacity:0;transform:translateY(16px) scale(.995);animation:enter .8s cubic-bezier(.2,.9,.3,1) forwards}
    @keyframes enter{to{opacity:1;transform:none}}

    /* subtle hover */
    .card:hover img{transform:translateY(-6px) scale(1.03)}

  </style>
</head>
<body>
  <div class="wrap">

    <div class="rings" aria-hidden="true">
      <div class="ring r1" style="background:radial-gradient(circle at 30% 30%, rgba(0,192,148,0.18), transparent 35%), linear-gradient(90deg, rgba(0,192,148,0.08), rgba(0,160,255,0.04));"></div>
      <div class="ring r2" style="background:radial-gradient(circle at 70% 60%, rgba(0,160,255,0.16), transparent 34%), linear-gradient(90deg, rgba(0,192,148,0.05), rgba(0,160,255,0.06));"></div>
      <div class="ring r3" style="background:radial-gradient(circle at 40% 60%, rgba(0,140,200,0.13), transparent 36%), linear-gradient(90deg, rgba(0,192,148,0.05), rgba(0,160,255,0.03));"></div>
    </div>

    <canvas id="particles"></canvas>

    <div class="card" role="status" aria-live="polite">
      <div class="content">
        <div style="display:flex;gap:12px;align-items:center">
          <svg width="44" height="44" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M12 2v6" stroke="url(#g)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><path d="M12 16v6" stroke="url(#g)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.93 4.93l4.24 4.24" stroke="url(#g)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.83 14.83l4.24 4.24" stroke="url(#g)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><defs><linearGradient id="g" x1="0" x2="1"><stop offset="0" stop-color="#00c094"/><stop offset="1" stop-color="#00a0ff"/></linearGradient></defs></svg>
          <div>
            <h1>Em manutenção</h1>
            <p class="lead">Estamos fazendo melhorias. Voltamos em breve com novidades e desempenho melhor :)</p>
          </div>
        </div>

        <div class="countdown" id="countdown" aria-hidden="false">
          <div class="item"><div class="n" id="d">--</div><div class="lbl">Dias</div></div>
          <div class="item"><div class="n" id="h">--</div><div class="lbl">Horas</div></div>
          <div class="item"><div class="n" id="m">--</div><div class="lbl">Min</div></div>
          <div class="item"><div class="n" id="s">--</div><div class="lbl">Seg</div></div>
        </div>


        
      </div>

      <div class="visual" aria-hidden="true">
        <div class="holder">
          <!-- Substitua essa imagem pelo seu próprio arquivo. -->
          <img id="center-image" src="center-image.png" alt="Imagem central " />
          <div class="glow"></div>
        </div>
        <div class="badge">Voltamos logo</div>
      </div>
    </div>

  </div>

  <script>
    // Partículas sutis no fundo (canvas)
    const canvas = document.getElementById('particles');
    const ctx = canvas.getContext('2d');
    let W = canvas.width = innerWidth;
    let H = canvas.height = innerHeight;

    const particles = [];
    const P_COUNT = Math.round((W*H)/70000);

    function rand(min,max){return Math.random()*(max-min)+min}
    function resize(){W=canvas.width=innerWidth;H=canvas.height=innerHeight}
    addEventListener('resize', resize);

    function Particle(){
      this.x = rand(0,W); this.y = rand(0,H);
      this.vx = rand(-0.2,0.2); this.vy = rand(-0.25,0.25);
      this.r = rand(0.8,2.6);
      this.life = rand(80,240);
      this.alpha = rand(0.06,0.18);
    }
    Particle.prototype.draw = function(){
      ctx.beginPath(); ctx.arc(this.x,this.y,this.r,0,Math.PI*2); ctx.fillStyle = 'rgba(255,255,255,'+this.alpha+')'; ctx.fill();
    }

    function initParticles(){particles.length=0;for(let i=0;i<P_COUNT;i++)particles.push(new Particle())}
    initParticles();

    function anim(){
      ctx.clearRect(0,0,W,H);
      for(let p of particles){
        p.x+=p.vx; p.y+=p.vy;
        p.life--;
        if(p.life<=0 || p.x< -20 || p.x>W+20 || p.y< -20 || p.y>H+20) Object.assign(p,new Particle());
        p.draw();
      }
      requestAnimationFrame(anim);
    }
    anim();

    // Contador regressivo (exemplo: 3 dias a partir de agora)
    // Troque `target` para a data que preferir: new Date('2025-08-12T10:00:00')
// Definindo o início e o fim da manutenção (08/08/2025 00:00 até 11/08/2025 13:00)
const start = new Date('2025-08-08T00:00:00');
const target = new Date('2025-08-11T13:00:00');

function tick() {
  const now = new Date();
  
  // Se ainda não chegou no início, mostra o tempo até o começo da manutenção
  if (now < start) {
    let diff = start - now;
    const d = Math.floor(diff / (1000*60*60*24));
    diff -= d*(1000*60*60*24);
    const h = Math.floor(diff / (1000*60*60)); diff -= h*(1000*60*60);
    const m = Math.floor(diff / (1000*60)); diff -= m*(1000*60);
    const s = Math.floor(diff / 1000);
    document.getElementById('d').textContent = String(d).padStart(2,'0');
    document.getElementById('h').textContent = String(h).padStart(2,'0');
    document.getElementById('m').textContent = String(m).padStart(2,'0');
    document.getElementById('s').textContent = String(s).padStart(2,'0');
  }
  // Se já estiver na manutenção, mostra o tempo até o fim
  else if (now >= start && now <= target) {
    let diff = target - now;
    const d = Math.floor(diff / (1000*60*60*24));
    diff -= d*(1000*60*60*24);
    const h = Math.floor(diff / (1000*60*60)); diff -= h*(1000*60*60);
    const m = Math.floor(diff / (1000*60)); diff -= m*(1000*60);
    const s = Math.floor(diff / 1000);
    document.getElementById('d').textContent = String(d).padStart(2,'0');
    document.getElementById('h').textContent = String(h).padStart(2,'0');
    document.getElementById('m').textContent = String(m).padStart(2,'0');
    document.getElementById('s').textContent = String(s).padStart(2,'0');
  }
  // Depois do fim da manutenção
  else {
    document.getElementById('d').textContent = '00';
    document.getElementById('h').textContent = '00';
    document.getElementById('m').textContent = '00';
    document.getElementById('s').textContent = '00';
  }
}
tick();
setInterval(tick, 1000);

    // Botões mock
    document.getElementById('notifyBtn').addEventListener('click',()=>{
      alert('Legal — enviaremos uma notificação (simulação).');
    });
    document.getElementById('statusBtn').addEventListener('click',()=>{
      alert('Página de status temporária (substitua por link real).');
    });

    // Pequena interação com o mouse: inclina a imagem e move as rings levemente
    const holder = document.querySelector('.holder');
    addEventListener('mousemove', e=>{
      const cx = innerWidth/2, cy = innerHeight/2;
      const dx = (e.clientX - cx)/cx; const dy = (e.clientY - cy)/cy;
      holder.style.transform = `translate3d(${dx*6}px,${dy*6}px,0) rotateZ(${dx*4}deg)`;
    });
    addEventListener('mouseleave', ()=>{holder.style.transform='none'});

    // Acessibilidade: se a imagem central não existir, mostra um placeholder text
    const img = document.getElementById('center-image');
    img.addEventListener('error', ()=>{
      img.style.display='none';
      const t = document.createElement('div'); t.textContent='Coloque sua imagem: center-image.png'; t.style.padding='12px 16px'; t.style.color='rgba(255,255,255,0.7)'; t.style.fontSize='13px'; document.querySelector('.holder').appendChild(t);
    });

    // Pequeno efeito de entrada para rings
    document.querySelectorAll('.ring').forEach((r,i)=>{ r.style.animationDelay = (i*0.9)+'s' });
  </script>
</body>
</html>
