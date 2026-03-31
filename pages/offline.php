<?php
/** Paramount E-mart — Offline Fallback Page */
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <meta name="robots" content="noindex"/>
  <title>You're Offline — Paramount E-mart</title>
  <link rel="icon" href="/images/icons/favicon-32.png"/>
  <style>
    :root { --dark:#0a0a0a; --dark2:#111; --white:#f5f5f0; --gray:#888; }
    * { margin:0; padding:0; box-sizing:border-box; }
    html,body { height:100%; background:var(--dark); color:var(--white); font-family:'Montserrat',sans-serif; display:flex; align-items:center; justify-content:center; min-height:100dvh; }
    body::before { content:''; position:fixed; inset:0; background-image:linear-gradient(rgba(255,255,255,0.025) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,0.025) 1px,transparent 1px); background-size:60px 60px; pointer-events:none; animation:gridPulse 8s ease-in-out infinite; }
    @keyframes gridPulse { 0%,100%{opacity:0.6;} 50%{opacity:1;} }
    .container { text-align:center; padding:40px 24px; max-width:480px; position:relative; z-index:1; }
    .signal-wrap { position:relative; width:80px; height:80px; margin:0 auto 32px; display:flex; align-items:center; justify-content:center; }
    .signal-ring { position:absolute; inset:0; border:1px solid rgba(255,255,255,0.12); border-radius:50%; animation:signalPulse 2.4s ease-out infinite; }
    .signal-ring:nth-child(2){animation-delay:0.8s;} .signal-ring:nth-child(3){animation-delay:1.6s;}
    @keyframes signalPulse { 0%{transform:scale(0.6);opacity:0.7;} 100%{transform:scale(1.8);opacity:0;} }
    .signal-icon { position:relative; z-index:1; width:48px; height:48px; background:var(--dark2); border:1px solid rgba(255,255,255,0.1); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:22px; }
    h1 { font-size:clamp(22px,5vw,32px); font-weight:800; margin-bottom:16px; }
    h1 span { display:block; font-size:0.55em; font-weight:400; color:var(--gray); margin-top:6px; }
    .desc { font-size:14px; color:var(--gray); line-height:1.7; margin-bottom:36px; }
    .btn-group { display:flex; gap:12px; justify-content:center; flex-wrap:wrap; }
    .btn-primary { background:var(--white); color:var(--dark); border:none; padding:13px 28px; font-size:11px; font-weight:700; letter-spacing:0.14em; text-transform:uppercase; cursor:pointer; text-decoration:none; display:inline-flex; align-items:center; gap:8px; }
    .btn-secondary { background:transparent; color:var(--gray); border:1px solid rgba(255,255,255,0.12); padding:13px 28px; font-size:11px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; cursor:pointer; text-decoration:none; display:inline-flex; align-items:center; gap:8px; }
    .logo { font-size:11px; font-weight:800; letter-spacing:0.25em; text-transform:uppercase; color:var(--white); margin-bottom:48px; opacity:0.6; }
  </style>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet"/>
</head>
<body>
  <div class="container">
    <div class="logo">Paramount E-mart</div>
    <div class="signal-wrap" aria-hidden="true">
      <div class="signal-ring"></div><div class="signal-ring"></div><div class="signal-ring"></div>
      <div class="signal-icon">📡</div>
    </div>
    <h1>You're Offline<span>Check your internet connection and try again</span></h1>
    <p class="desc">The Paramount E-mart store requires an internet connection to load fresh products and process orders.</p>
    <div class="btn-group">
      <button class="btn-primary" onclick="location.reload()">↺ Try Again</button>
      <a href="/" class="btn-secondary">← Go Home</a>
    </div>
  </div>
  <script>
    window.addEventListener('online', function() { location.reload(); });
  </script>
</body>
</html>
