<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Mavé Designs — Branding, Posters, Logos & Graphic Design</title>
<meta name="description" content="Mavé Designs makes brands impossible to ignore — bold branding, posters, memorable logos and scroll-stopping graphics." />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">
<style>
/* ============ RESET & TOKENS ============ */
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --bg:#09090b;
  --surface:#111113;
  --surface-2:#18181c;
  --surface-3:#222227;
  --border:rgba(235,230,220,.10);
  --border-strong:rgba(235,230,220,.22);
  --text:#f2efe9;
  --muted:#98958e;
  --cream:#e6e1d6;
  --cream-dim:#c7c1b4;
  --olive:#7f836c;
  --olive-bright:#a9ae93;
  --plum:#3b2435;
  --radius:18px;
  --radius-sm:11px;
  --max:1180px;
}
html{scroll-behavior:smooth;scroll-padding-top:96px}
body{
  font-family:'Inter',system-ui,-apple-system,sans-serif;
  background:var(--bg);
  color:var(--text);
  line-height:1.65;
  overflow-x:hidden;
  -webkit-font-smoothing:antialiased;
}
body::before{
  content:'';
  position:fixed;
  inset:0;
  z-index:9999;
  pointer-events:none;
  opacity:.035;
  background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
}
img,svg{display:block;max-width:100%}
a{color:inherit}
h1,h2,h3,.logo-text{font-family:'Syne','Inter',sans-serif;letter-spacing:-.03em;line-height:1.05}
.mono{font-family:'JetBrains Mono',monospace;letter-spacing:.02em}
.container{width:100%;max-width:var(--max);margin:0 auto;padding:0 24px}

/* ============ BUTTONS ============ */
.btn{
  display:inline-flex;align-items:center;justify-content:center;gap:8px;
  padding:13px 26px;border-radius:999px;font-family:inherit;
  font-weight:600;font-size:.93rem;text-decoration:none;
  border:1px solid transparent;cursor:pointer;
  transition:transform .25s ease,box-shadow .25s ease,background .25s ease,border-color .25s ease,color .25s ease;
}
.btn-primary{
  background:var(--cream);
  color:#09090b;
  box-shadow:0 12px 32px -14px rgba(230,225,214,.45);
}
.btn-primary:hover{
  background:#fffdf7;
  transform:translateY(-2px);
  box-shadow:0 18px 42px -16px rgba(230,225,214,.55);
}
.btn-ghost{
  background:rgba(235,230,220,.04);
  border-color:var(--border);
  color:var(--text);
}
.btn-ghost:hover{
  background:rgba(235,230,220,.09);
  border-color:var(--border-strong);
  transform:translateY(-2px);
}
.btn:active{transform:translateY(0) scale(.98)}

/* ============ NAV ============ */
.nav{position:fixed;top:0;left:0;right:0;z-index:100;padding:18px 0;transition:.35s ease}
.nav.scrolled{
  padding:10px 0;
  background:rgba(9,9,11,.82);
  backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px);
  border-bottom:1px solid var(--border);
}
.nav-inner{max-width:var(--max);margin:0 auto;padding:0 24px;display:flex;align-items:center;gap:32px}
.logo{display:flex;align-items:center;gap:11px;text-decoration:none;font-weight:800;font-size:1.14rem}
.logo-mark{
  display:grid;place-items:center;width:36px;height:36px;border-radius:10px;
  background:var(--cream);
  color:#09090b;font-weight:800;font-size:1.05rem;
  box-shadow:0 8px 22px -10px rgba(230,225,214,.45);
}
.logo-text span{color:var(--muted);font-weight:500;font-size:.78em;margin-left:4px;letter-spacing:.08em;text-transform:uppercase}
.nav-links{display:flex;gap:30px;list-style:none;margin-left:auto}
.nav-links a{
  color:var(--muted);text-decoration:none;font-size:.92rem;font-weight:500;
  position:relative;transition:color .2s;
}
.nav-links a::after{
  content:'';position:absolute;left:0;bottom:-6px;height:1.5px;width:0;
  background:var(--cream);border-radius:2px;transition:width .28s ease;
}
.nav-links a:hover{color:var(--text)}
.nav-links a:hover::after{width:100%}
.nav-toggle{
  display:none;flex-direction:column;gap:5px;margin-left:auto;
  background:none;border:0;cursor:pointer;padding:8px;
}
.nav-toggle span{display:block;width:24px;height:2px;background:var(--text);border-radius:2px;transition:.3s}

/* ============ HERO ============ */
.hero{position:relative;min-height:100vh;display:flex;align-items:center;padding:150px 0 90px;overflow:hidden}
.hero-bg{position:absolute;inset:0;z-index:0;pointer-events:none}
.blob{position:absolute;border-radius:50%;filter:blur(110px);opacity:.42;animation:drift 19s ease-in-out infinite}
.blob-1{width:520px;height:520px;background:var(--olive);top:-170px;left:-120px;opacity:.26}
.blob-2{width:460px;height:460px;background:var(--plum);top:60px;right:-140px;animation-delay:-6s;opacity:.55}
.blob-3{width:420px;height:420px;background:var(--cream);bottom:-200px;left:34%;opacity:.08;animation-delay:-11s}
@keyframes drift{
  0%,100%{transform:translate(0,0) scale(1)}
  33%{transform:translate(42px,-32px) scale(1.08)}
  66%{transform:translate(-32px,28px) scale(.95)}
}
.grid-overlay{
  position:absolute;inset:0;
  background-image:
    linear-gradient(rgba(235,230,220,.045) 1px,transparent 1px),
    linear-gradient(90deg,rgba(235,230,220,.045) 1px,transparent 1px);
  background-size:64px 64px;
  -webkit-mask-image:radial-gradient(ellipse 70% 60% at 50% 20%,#000 20%,transparent 75%);
  mask-image:radial-gradient(ellipse 70% 60% at 50% 20%,#000 20%,transparent 75%);
}
.hero-inner{position:relative;z-index:1;text-align:center;max-width:900px;margin:0 auto}
.pill{
  display:inline-flex;align-items:center;gap:8px;
  padding:8px 18px;border-radius:999px;font-size:.78rem;font-weight:500;
  color:var(--cream-dim);background:rgba(235,230,220,.06);
  border:1px solid var(--border-strong);margin-bottom:26px;
  font-family:'JetBrains Mono',monospace;letter-spacing:.06em;text-transform:uppercase;
  animation:fadeUp .8s ease both;
}
.hero h1{
  font-size:clamp(2.7rem,7.4vw,5.3rem);font-weight:800;text-transform:uppercase;
  margin-bottom:22px;animation:fadeUp .8s .08s ease both;
}
.gradient-text{
  background:linear-gradient(100deg,var(--cream) 0%,var(--olive-bright) 55%,var(--cream-dim) 100%);
  -webkit-background-clip:text;background-clip:text;color:transparent;
}
.hero-sub{
  font-size:clamp(1rem,2vw,1.15rem);color:var(--muted);max-width:610px;
  margin:0 auto 34px;animation:fadeUp .8s .16s ease both;
}
.hero-actions{
  display:flex;gap:14px;justify-content:center;flex-wrap:wrap;
  animation:fadeUp .8s .24s ease both;
}
.hero-note{
  margin-top:36px;text-align:center;color:var(--muted);
  font-family:'JetBrains Mono',monospace;font-size:.78rem;letter-spacing:.08em;text-transform:uppercase;
  animation:fadeUp .8s .32s ease both;
}
@keyframes fadeUp{from{opacity:0;transform:translateY(26px)}to{opacity:1;transform:none}}

/* ============ MARQUEE ============ */
.marquee{
  position:relative;z-index:1;
  border-top:1px solid var(--border);
  border-bottom:1px solid var(--border);
  background:rgba(17,17,19,.65);
  overflow:hidden;
  padding:15px 0;
}
.marquee-track{
  display:flex;width:max-content;
  animation:marquee 28s linear infinite;
}
.marquee span{
  font-family:'Syne',sans-serif;font-weight:700;text-transform:uppercase;
  font-size:.9rem;letter-spacing:.18em;color:var(--muted);
  padding:0 26px;white-space:nowrap;
}
.marquee span em{color:var(--cream);font-style:normal}
@keyframes marquee{from{transform:translateX(0)}to{transform:translateX(-50%)}}

/* ============ SECTIONS ============ */
.section{padding:110px 0;position:relative}
.section-head{max-width:640px;margin-bottom:54px}
.eyebrow{
  display:inline-block;font-family:'JetBrains Mono',monospace;
  font-size:.74rem;font-weight:500;
  text-transform:uppercase;letter-spacing:.18em;color:var(--olive-bright);margin-bottom:14px;
}
.section h2{font-size:clamp(2rem,4.2vw,3.2rem);margin-bottom:16px;text-transform:uppercase}
.section-head p{color:var(--muted)}

/* ============ SELECTED WORK / GALLERY ============ */
.work-grid{
  display:grid;
  grid-template-columns:repeat(3,1fr);
  grid-auto-rows:250px;
  grid-auto-flow:dense;
  gap:18px;
}
.work-item{
  position:relative;overflow:hidden;cursor:pointer;
  border-radius:var(--radius);
  border:1px solid var(--border);
  background:var(--surface);
  transition:transform .35s ease,border-color .35s ease,box-shadow .35s ease;
}
.work-item.tall{grid-row:span 2}
.work-item.wide{grid-column:span 2}
.work-item:hover{
  transform:translateY(-6px);
  border-color:var(--border-strong);
  box-shadow:0 30px 60px -30px rgba(0,0,0,.9);
}
.work-item img{
  width:100%;height:100%;object-fit:cover;
  transition:transform .7s cubic-bezier(.2,.8,.2,1),filter .45s ease;
  filter:grayscale(.12) contrast(1.02);
}
.work-item:hover img{transform:scale(1.06);filter:grayscale(0) contrast(1.05)}
.work-item::after{
  content:'';position:absolute;inset:0;pointer-events:none;
  background:linear-gradient(180deg,rgba(9,9,11,0) 42%,rgba(9,9,11,.92) 100%);
  opacity:.95;transition:opacity .35s ease;
}
.work-item:hover::after{opacity:1}
.work-tag{
  position:absolute;top:14px;left:14px;z-index:2;
  font-family:'JetBrains Mono',monospace;font-size:.66rem;letter-spacing:.1em;
  text-transform:uppercase;color:var(--cream);
  padding:6px 12px;border-radius:999px;
  background:rgba(9,9,11,.55);border:1px solid var(--border-strong);
  backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);
}
.work-info{
  position:absolute;left:0;right:0;bottom:0;z-index:2;
  padding:20px 22px;
  display:flex;align-items:flex-end;justify-content:space-between;gap:14px;
  transform:translateY(6px);opacity:.92;transition:.35s ease;
}
.work-item:hover .work-info{transform:translateY(0);opacity:1}
.work-info h3{font-size:1.02rem;text-transform:uppercase;letter-spacing:-.01em;margin-bottom:2px}
.work-info p{font-size:.8rem;color:var(--cream-dim);margin:0}
.work-arrow{
  flex:none;width:36px;height:36px;border-radius:50%;
  display:grid;place-items:center;
  border:1px solid var(--border-strong);
  background:rgba(235,230,220,.08);
  color:var(--cream);font-size:.95rem;line-height:1;
  transition:.3s;
}
.work-item:hover .work-arrow{background:var(--cream);color:#09090b;transform:rotate(-45deg)}

/* ============ LIGHTBOX ============ */
.lightbox{
  position:fixed;inset:0;z-index:300;
  display:flex;align-items:center;justify-content:center;
  padding:32px;
  background:rgba(6,6,8,.94);
  backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);
  opacity:0;visibility:hidden;
  transition:opacity .3s ease,visibility .3s;
}
.lightbox.open{opacity:1;visibility:visible}
.lightbox-inner{
  position:relative;
  max-width:min(960px,92vw);max-height:88vh;
  display:flex;flex-direction:column;gap:14px;
}
.lightbox img{
  max-width:100%;max-height:76vh;object-fit:contain;
  border-radius:14px;
  border:1px solid var(--border-strong);
  box-shadow:0 40px 100px rgba(0,0,0,.85);
  transform:scale(.96);
  transition:transform .35s cubic-bezier(.2,.8,.2,1);
}
.lightbox.open img{transform:scale(1)}
.lightbox-cap{
  display:flex;justify-content:space-between;gap:16px;align-items:center;
  font-family:'JetBrains Mono',monospace;font-size:.72rem;
  letter-spacing:.08em;text-transform:uppercase;color:var(--muted);
}
.lightbox-cap strong{color:var(--cream);font-weight:500}
.lightbox-close{
  position:absolute;top:-52px;right:0;
  width:40px;height:40px;border-radius:50%;
  background:rgba(235,230,220,.08);border:1px solid var(--border-strong);
  color:var(--text);font-size:1.15rem;line-height:1;cursor:pointer;
  display:grid;place-items:center;transition:.25s;
}
.lightbox-close:hover{background:var(--cream);color:#09090b}

/* ============ DESIGN CARDS ============ */
.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(285px,1fr));gap:22px}
.card{
  position:relative;padding:28px;border-radius:var(--radius);
  background:linear-gradient(180deg,rgba(235,230,220,.045),rgba(235,230,220,.012));
  border:1px solid var(--border);
  transition:transform .3s ease,border-color .3s ease,box-shadow .3s ease,background .3s ease;
  display:flex;flex-direction:column;
}
.card:hover{
  transform:translateY(-6px);
  border-color:var(--border-strong);
  background:linear-gradient(180deg,rgba(235,230,220,.07),rgba(235,230,220,.02));
  box-shadow:0 26px 54px -26px rgba(0,0,0,.85);
}
.card.selected{
  border-color:var(--cream);
  box-shadow:0 0 0 1px var(--cream),0 24px 50px -26px rgba(230,225,214,.35);
}
.card-icon{
  width:50px;height:50px;border-radius:14px;display:grid;place-items:center;
  background:rgba(235,230,220,.07);color:var(--cream);margin-bottom:20px;transition:.3s;
  border:1px solid var(--border);
}
.card-icon svg{width:23px;height:23px}
.card:nth-child(3n+2) .card-icon{background:rgba(127,131,108,.15);color:var(--olive-bright);border-color:rgba(127,131,108,.3)}
.card:nth-child(3n+3) .card-icon{background:rgba(59,36,53,.35);color:#d6b8cc;border-color:rgba(214,184,204,.22)}
.card.selected .card-icon{background:var(--cream);color:#09090b;border-color:var(--cream)}
.card h3{font-size:1.18rem;margin-bottom:9px;text-transform:uppercase;letter-spacing:-.01em}
.card p{font-size:.92rem;color:var(--muted);margin-bottom:22px;flex:1}
.card-foot{display:flex;align-items:center;justify-content:space-between;gap:12px}
.price{font-family:'JetBrains Mono',monospace;font-weight:500;font-size:.86rem;color:var(--cream-dim)}
.select-btn{
  font-family:inherit;font-size:.82rem;font-weight:600;cursor:pointer;
  padding:9px 18px;border-radius:999px;
  background:rgba(235,230,220,.06);border:1px solid var(--border);color:var(--text);
  transition:.25s;
}
.select-btn:hover{background:rgba(235,230,220,.14);border-color:var(--border-strong)}
.card.selected .select-btn{background:var(--cream);border-color:var(--cream);color:#09090b}

/* ============ BOOKING ============ */
.booking-grid{display:grid;grid-template-columns:1fr 1.05fr;gap:60px;align-items:start}
.steps{list-style:none;display:flex;flex-direction:column;gap:20px;margin-top:34px}
.steps li{display:flex;gap:16px;align-items:flex-start}
.step-num{
  flex:none;width:32px;height:32px;border-radius:50%;display:grid;place-items:center;
  font-family:'JetBrains Mono',monospace;font-weight:500;font-size:.8rem;
  background:rgba(235,230,220,.06);color:var(--cream);border:1px solid var(--border-strong);
}
.steps strong{display:block;font-size:.95rem;margin-bottom:2px;text-transform:uppercase;letter-spacing:.02em}
.steps span{font-size:.89rem;color:var(--muted)}

/* ============ FORMS & FLUENTFORMS OVERRIDE ============ */
.form-card{
  background:var(--surface);border:1px solid var(--border);
  border-radius:24px;padding:34px;
  box-shadow:0 40px 80px -50px rgba(0,0,0,.95);
}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}
.field{display:flex;flex-direction:column;gap:8px}
.field.full{grid-column:1/-1}
.field label{font-size:.82rem;font-weight:500;color:var(--muted);letter-spacing:.02em}
.field label .req{color:var(--olive-bright)}
input,select,textarea{
  width:100%;font-family:inherit;font-size:.94rem;color:var(--text);
  background:var(--surface-2);border:1px solid var(--border);
  border-radius:12px;padding:13px 15px;transition:.22s;
}
textarea{resize:vertical;min-height:110px}
input::placeholder,textarea::placeholder{color:#5d5c57}
input:focus,select:focus,textarea:focus{
  outline:none;border-color:var(--cream);
  box-shadow:0 0 0 3px rgba(230,225,214,.12);
}
select{
  appearance:none;-webkit-appearance:none;cursor:pointer;padding-right:42px;
  background-image:url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2398958e' stroke-width='2' stroke-linecap='round'><path d='M6 9l6 6 6-6'/></svg>");
  background-repeat:no-repeat;background-position:right 14px center;background-size:16px;
}
input[type="date"]{color-scheme:dark}
.form-card .btn{width:100%;margin-top:22px}
.form-note{font-size:.78rem;color:#6f6d68;text-align:center;margin-top:14px}

/* FluentForms dark monochrome harmonization */
.form-card .fluentform,
.form-card .ff_form_wrap{color:var(--text)}
.form-card .fluentform .ff-el-input--label label{
  font-size:.82rem!important;font-weight:500!important;color:var(--muted)!important;
}
.form-card .fluentform .ff-el-form-control,
.form-card .fluentform input[type="text"],
.form-card .fluentform input[type="email"],
.form-card .fluentform input[type="tel"],
.form-card .fluentform input[type="date"],
.form-card .fluentform select,
.form-card .fluentform textarea{
  background:var(--surface-2)!important;
  border:1px solid var(--border)!important;
  color:var(--text)!important;
  border-radius:12px!important;
  padding:13px 15px!important;
  font-family:'Inter',sans-serif!important;
  font-size:.94rem!important;
  box-shadow:none!important;
  transition:.22s;
}
.form-card .fluentform .ff-el-form-control:focus,
.form-card .fluentform input:focus,
.form-card .fluentform select:focus,
.form-card .fluentform textarea:focus{
  border-color:var(--cream)!important;
  box-shadow:0 0 0 3px rgba(230,225,214,.12)!important;
}
.form-card .fluentform .ff-btn-submit{
  width:100%;
  background:var(--cream)!important;
  color:#09090b!important;
  border:0!important;
  border-radius:999px!important;
  padding:14px 26px!important;
  font-family:'Inter',sans-serif!important;
  font-weight:600!important;
  font-size:.94rem!important;
  cursor:pointer;
  transition:.25s;
  margin-top:10px;
}
.form-card .fluentform .ff-btn-submit:hover{
  background:#fffdf7!important;
  transform:translateY(-2px);
}
.form-card .fluentform .ff-message-success{
  background:rgba(127,131,108,.16)!important;
  border:1px solid rgba(127,131,108,.4)!important;
  color:var(--cream)!important;
  border-radius:12px!important;
}

/* ============ CONTACT ============ */
.contact-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:20px;margin-bottom:44px}
.contact-card{
  padding:26px;border-radius:var(--radius);background:var(--surface);
  border:1px solid var(--border);transition:.3s;
}
.contact-card:hover{transform:translateY(-4px);border-color:var(--border-strong)}
.contact-card .card-icon{margin-bottom:16px}
.contact-card h3{font-size:1rem;margin-bottom:6px;text-transform:uppercase}
.contact-card a,.contact-card p{font-size:.9rem;color:var(--muted);text-decoration:none;transition:.2s}
.contact-card a:hover{color:var(--cream)}
.contact-form-wrap{max-width:760px;margin:0 auto}
.socials{display:flex;gap:10px;flex-wrap:wrap;margin-top:16px}
.socials a{
  font-size:.8rem;font-weight:500;text-decoration:none;color:var(--muted);
  padding:8px 16px;border-radius:999px;border:1px solid var(--border);
  background:rgba(235,230,220,.03);transition:.25s;
  font-family:'JetBrains Mono',monospace;
}
.socials a:hover{color:#09090b;border-color:var(--cream);background:var(--cream)}

/* ============ FOOTER ============ */
footer{border-top:1px solid var(--border);padding:38px 0;margin-top:20px}
.footer-inner{display:flex;justify-content:space-between;align-items:center;gap:22px;flex-wrap:wrap}
.footer-inner p{font-size:.85rem;color:var(--muted)}
.footer-links{display:flex;gap:22px;list-style:none}
.footer-links a{font-size:.85rem;color:var(--muted);text-decoration:none;transition:.2s}
.footer-links a:hover{color:var(--text)}

/* ============ TOAST ============ */
.toast{
  position:fixed;bottom:28px;left:50%;z-index:200;
  transform:translate(-50%,140%);opacity:0;
  max-width:calc(100% - 40px);
  display:flex;align-items:center;gap:12px;
  padding:14px 22px;border-radius:14px;
  background:var(--surface-2);border:1px solid var(--border-strong);
  border-left:3px solid var(--cream);
  font-size:.9rem;
  box-shadow:0 24px 60px rgba(0,0,0,.8);
  transition:transform .45s cubic-bezier(.2,.9,.25,1),opacity .35s;
}
.toast.show{transform:translate(-50%,0);opacity:1}
.toast-dot{width:8px;height:8px;border-radius:50%;background:var(--cream);flex:none;box-shadow:0 0 12px rgba(230,225,214,.7)}

/* ============ SCROLL REVEAL ============ */
.reveal{opacity:0;transform:translateY(28px);transition:opacity .7s cubic-bezier(.2,.8,.2,1),transform .7s cubic-bezier(.2,.8,.2,1)}
.reveal.in{opacity:1;transform:none}
.card.reveal.in:hover{transform:translateY(-6px)}
.work-item.reveal.in:hover{transform:translateY(-6px)}
.contact-card.reveal.in:hover{transform:translateY(-4px)}

/* ============ RESPONSIVE ============ */
@media (max-width:960px){
  .booking-grid{grid-template-columns:1fr;gap:44px}
}
@media (max-width:860px){
  .nav-links{
    position:fixed;top:74px;left:16px;right:16px;
    flex-direction:column;gap:2px;margin-left:0;
    background:rgba(17,17,19,.97);
    backdrop-filter:blur(22px);-webkit-backdrop-filter:blur(22px);
    border:1px solid var(--border);border-radius:18px;padding:12px;
    opacity:0;pointer-events:none;transform:translateY(-12px);
    transition:.28s ease;box-shadow:0 30px 60px rgba(0,0,0,.75);
  }
  .nav-links.open{opacity:1;pointer-events:auto;transform:none}
  .nav-links a{display:block;padding:13px 16px;border-radius:11px;font-size:.98rem}
  .nav-links a::after{display:none}
  .nav-links a:hover{background:rgba(235,230,220,.06)}
  .nav-cta{display:none}
  .nav-toggle{display:flex}
  .nav-toggle.active span:nth-child(1){transform:translateY(7px) rotate(45deg)}
  .nav-toggle.active span:nth-child(2){opacity:0}
  .nav-toggle.active span:nth-child(3){transform:translateY(-7px) rotate(-45deg)}
  .work-grid{grid-template-columns:repeat(2,1fr);grid-auto-rows:220px}
}
@media (max-width:640px){
  .section{padding:80px 0}
  .hero{padding:130px 0 70px}
  .form-card{padding:26px 20px}
  .form-grid{grid-template-columns:1fr}
  .footer-inner{flex-direction:column;text-align:center}
}
@media (max-width:560px){
  .work-grid{grid-template-columns:1fr;grid-auto-rows:280px}
  .work-item.tall{grid-row:span 1}
  .work-item.wide{grid-column:span 1}
  .work-info{padding:16px 18px}
  .lightbox{padding:18px}
  .lightbox-close{top:-46px}
}
@media (prefers-reduced-motion:reduce){
  *,*::before,*::after{animation-duration:.001ms!important;transition-duration:.001ms!important}
  html{scroll-behavior:auto}
}
/* Email selectable text (non-clickable) */
.contact-card .selectable-text{
  font-size:.9rem;
  color:var(--muted);
  cursor:text;
  user-select:text;
  -webkit-user-select:text;
  pointer-events:auto;
}
</style>
<?php wp_head();?>
</head>
<body>

<!-- ================= NAV ================= -->
<nav class="nav" id="nav">
  <div class="nav-inner">
    <a href="#top" class="logo">
      <span class="logo-mark">M</span>
      <span class="logo-text">MAVÉ<span>Designs</span></span>
    </a>
    <ul class="nav-links" id="navLinks">
      <li><a href="#work">Work</a></li>
      <li><a href="#designs">Designs</a></li>
      <li><a href="#booking">Booking</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
    <a href="#booking" class="btn btn-primary nav-cta">Book a Project</a>
    <button class="nav-toggle" id="navToggle" aria-label="Toggle menu" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>

<!-- ================= HERO ================= -->
<header class="hero" id="top">
  <div class="hero-bg">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>
    <div class="grid-overlay"></div>
  </div>

  <div class="container hero-inner">
    <span class="pill">✦ Branding · Design · Content</span>
    <h1>We make brands<br><span class="gradient-text">impossible to ignore.</span></h1>
    <p class="hero-sub">
      Mavé Designs crafts bold branding, editorial posters, memorable logos and
      scroll-stopping graphics for brands that refuse to blend in.
    </p>
    <div class="hero-actions">
      <a href="#booking" class="btn btn-primary">Book a Project</a>
      <a href="#work" class="btn btn-ghost">View Our Work</a>
    </div>
    <p class="hero-note">Clean designs — just made for you</p>
  </div>
</header>

<!-- ================= MARQUEE ================= -->
<div class="marquee" aria-hidden="true">
  <div class="marquee-track">
    <span><em>Branding</em> ✦ Posters ✦ Logos ✦ Packaging ✦ Social Graphics ✦ Editorial ✦</span>
    <span><em>Branding</em> ✦ Posters ✦ Logos ✦ Packaging ✦ Social Graphics ✦ Editorial ✦</span>
  </div>
</div>

<!-- ================= SELECTED WORK / ARTWORKS ================= -->
<section class="section" id="work">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">01 — Selected work</span>
      <h2>Art that speaks.</h2>
      <p>A selection of recent branding, poster and editorial pieces. Click any artwork to view it full-size.</p>
    </div>

    <!-- ============================================================
         📸 YOUR 10 ARTWORKS
         Upload these 10 images to WordPress Media Library / uploads folder:
         01.jpg → Hand holding MAVÉ card
         02.jpg → MAVÉ Style Report cutout
         03.jpg → Creative collage (book / paperclip)
         04.jpg → ALORA COSMETICS sign
         05.jpg → ART IS DIFFERENT WITH MAVÉ
         06.jpg → Brand Designer Lego strip
         07.jpg → ALORA COSMETICS shopping bag
         08.jpg → GIRLY fashion collage
         09.jpg → ESPRESSO / BUTTER typography
         10.jpg → BE YOU girly! pink phone

         Replace src="/wp-content/uploads/mave-work/01.jpg" with your
         actual WordPress image URL for each one.
         ============================================================ -->
    <div class="work-grid" id="workGrid">

      <!-- 01 — Hand holding MAVÉ card -->
      <article class="work-item tall reveal"
               data-title="Mavé Stationery"
               data-tag="Branding">
        <span class="work-tag">Branding</span>
        <img src="http://mavedesigns.local/wp-content/uploads/2026/12/photo_10_2026-12-14_21-02-06.jpg"
             alt="Hand holding MAVÉ stationery card"
             loading="lazy" />
        <div class="work-info">
          <div>
            <h3>Mavé Stationery</h3>
            <p>Print · Identity</p>
          </div>
          <span class="work-arrow" aria-hidden="true">↗</span>
        </div>
      </article>

      <!-- 02 — MAVÉ Style Report cutout -->
      <article class="work-item reveal"
               data-title="Style Report Vol. 1"
               data-tag="Editorial">
        <span class="work-tag">Editorial</span>
        <img src="http://mavedesigns.local/wp-content/uploads/2026/12/photo_8_2026-12-14_21-02-06.jpg"
             alt="MAVÉ Style Report Volume One cutout typography"
             loading="lazy" />
        <div class="work-info">
          <div>
            <h3>Style Report Vol. 1</h3>
            <p>Editorial Layout</p>
          </div>
          <span class="work-arrow" aria-hidden="true">↗</span>
        </div>
      </article>

      <!-- 03 — Creative collage -->
      <article class="work-item reveal"
               data-title="Creative Collage"
               data-tag="Editorial">
        <span class="work-tag">Editorial</span>
        <img src="http://mavedesigns.local/wp-content/uploads/2026/12/photo_9_2026-12-14_21-02-06.jpg"
             alt="Creative collage with book and paperclip"
             loading="lazy" />
        <div class="work-info">
          <div>
            <h3>Creative Collage</h3>
            <p>Print · Art Direction</p>
          </div>
          <span class="work-arrow" aria-hidden="true">↗</span>
        </div>
      </article>

      <!-- 04 — ALORA COSMETICS sign -->
      <article class="work-item tall reveal"
               data-title="Alora Cosmetics"
               data-tag="Branding">
        <span class="work-tag">Branding</span>
        <img src="http://mavedesigns.local/wp-content/uploads/2026/12/photo_7_2026-12-14_21-02-06.jpg"
             alt="Alora Cosmetics storefront sign"
             loading="lazy" />
        <div class="work-info">
          <div>
            <h3>Alora Cosmetics</h3>
            <p>Signage · Logo</p>
          </div>
          <span class="work-arrow" aria-hidden="true">↗</span>
        </div>
      </article>

      <!-- 05 — ART IS DIFFERENT WITH MAVÉ -->
      <article class="work-item reveal"
               data-title="Art Is Different"
               data-tag="Poster">
        <span class="work-tag">Poster</span>
        <img src="http://mavedesigns.local/wp-content/uploads/2026/12/photo_5_2026-12-14_21-02-06.jpg"
             alt="Art is different with MAVÉ torn paper typography"
             loading="lazy" />
        <div class="work-info">
          <div>
            <h3>Art Is Different</h3>
            <p>Typographic Poster</p>
          </div>
          <span class="work-arrow" aria-hidden="true">↗</span>
        </div>
      </article>

      <!-- 06 — Brand Designer Lego strip -->
      <article class="work-item tall reveal"
               data-title="Brand Designer"
               data-tag="Personal Branding">
        <span class="work-tag">Personal</span>
        <img src="http://mavedesigns.local/wp-content/uploads/2026/12/photo_6_2026-12-14_21-02-06.jpg"
             alt="Brand Designer Lego photo strip"
             loading="lazy" />
        <div class="work-info">
          <div>
            <h3>Brand Designer</h3>
            <p>Photo Strip · Social</p>
          </div>
          <span class="work-arrow" aria-hidden="true">↗</span>
        </div>
      </article>

      <!-- 07 — ALORA COSMETICS shopping bag -->
      <article class="work-item reveal"
               data-title="Alora Packaging"
               data-tag="Packaging">
        <span class="work-tag">Packaging</span>
        <img src="http://mavedesigns.local/wp-content/uploads/2026/12/photo_4_2026-12-14_21-02-06.jpg"
             alt="Alora Cosmetics shopping bag held by gloved hand"
             loading="lazy" />
        <div class="work-info">
          <div>
            <h3>Alora Packaging</h3>
            <p>Bag · Identity</p>
          </div>
          <span class="work-arrow" aria-hidden="true">↗</span>
        </div>
      </article>

      <!-- 08 — GIRLY fashion collage -->
      <article class="work-item reveal"
               data-title="Girly"
               data-tag="Fashion Branding">
        <span class="work-tag">Fashion</span>
        <img src="http://mavedesigns.local/wp-content/uploads/2026/12/photo_2_2026-12-14_21-02-06.jpg"
             alt="Girly fashion branding collage"
             loading="lazy" />
        <div class="work-info">
          <div>
            <h3>Girly</h3>
            <p>Fashion Is Here</p>
          </div>
          <span class="work-arrow" aria-hidden="true">↗</span>
        </div>
      </article>

      <!-- 09 — ESPRESSO / BUTTER -->
      <article class="work-item reveal"
               data-title="Espresso Butter"
               data-tag="Typography">
        <span class="work-tag">Typography</span>
        <img src="http://mavedesigns.local/wp-content/uploads/2026/12/photo_3_2026-12-14_21-02-06.jpg"
             alt="Espresso Butter split typography poster"
             loading="lazy" />
        <div class="work-info">
          <div>
            <h3>Espresso Butter</h3>
            <p>Type · Branding</p>
          </div>
          <span class="work-arrow" aria-hidden="true">↗</span>
        </div>
      </article>

      <!-- 10 — BE YOU girly! -->
      <article class="work-item tall reveal"
               data-title="Be You Girly!"
               data-tag="Social Media">
        <span class="work-tag">Social Media</span>
        <img src="http://mavedesigns.local/wp-content/uploads/2026/12/photo_1_2026-12-14_21-02-06.jpg"
             alt="Be You girly pink telephone poster"
             loading="lazy" />
        <div class="work-info">
          <div>
            <h3>Be You Girly!</h3>
            <p>Poster · Social</p>
          </div>
          <span class="work-arrow" aria-hidden="true">↗</span>
        </div>
      </article>

    </div>
  </div>
</section>

<!-- ================= TYPES OF DESIGNS ================= -->
<section class="section" id="designs">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">02 — Types of designs</span>
      <h2>Pick what you need.</h2>
      <p>Select a service and it auto-fills your booking form. Need more than one? Just book again — bundles get a discount.</p>
    </div>

    <div class="cards" id="designCards">

      <article class="card reveal" data-design="Poster Design">
        <div class="card-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
            <rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8M8 12h8M8 16h4"/>
          </svg>
        </div>
        <h3>Poster Design</h3>
        <p>Event, promo and campaign posters built for both print and digital — bold type, strong hierarchy, zero clutter.</p>
        <div class="card-foot">
          <span class="price">from $49</span>
          <button class="select-btn" type="button">Select</button>
        </div>
      </article>

      <article class="card reveal" data-design="Logo & Branding">
        <div class="card-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="8.5" cy="8.5" r="4.5"/><rect x="12" y="12" width="9" height="9" rx="2"/>
          </svg>
        </div>
        <h3>Logo &amp; Branding</h3>
        <p>Primary logo, monogram, color palette and typography — a compact identity kit your brand can grow into.</p>
        <div class="card-foot">
          <span class="price">from $149</span>
          <button class="select-btn" type="button">Select</button>
        </div>
      </article>

      <article class="card reveal" data-design="Social Media Graphics">
        <div class="card-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="4" width="18" height="14" rx="3"/><path d="M8 21l3-3h5"/>
          </svg>
        </div>
        <h3>Social Media Graphics</h3>
        <p>Feed posts, stories, carousels and thumbnails designed to stop the thumb and stay on-brand.</p>
        <div class="card-foot">
          <span class="price">from $29</span>
          <button class="select-btn" type="button">Select</button>
        </div>
      </article>

      <article class="card reveal" data-design="Flyer & Brochure">
        <div class="card-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
            <path d="M6 3h9l5 5v13H6z"/><path d="M15 3v5h5M9 13h7M9 17h5"/>
          </svg>
        </div>
        <h3>Flyer &amp; Brochure</h3>
        <p>Print-ready flyers, tri-folds and brochures with clean grids and a proper CMYK export.</p>
        <div class="card-foot">
          <span class="price">from $39</span>
          <button class="select-btn" type="button">Select</button>
        </div>
      </article>

      <article class="card reveal" data-design="Packaging & Label">
        <div class="card-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 3l9 4.5v9L12 21 3 16.5v-9z"/><path d="M3 7.5L12 12l9-4.5M12 12v9"/>
          </svg>
        </div>
        <h3>Packaging &amp; Label</h3>
        <p>Labels, boxes and pouches with dielines prepared — shelf-ready and print-safe.</p>
        <div class="card-foot">
          <span class="price">from $99</span>
          <button class="select-btn" type="button">Select</button>
        </div>
      </article>

      <article class="card reveal" data-design="Illustration & Art">
        <div class="card-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
            <path d="M15.5 3.5a2.1 2.1 0 0 1 3 3L7 18l-4 1 1-4z"/>
          </svg>
        </div>
        <h3>Illustration &amp; Art</h3>
        <p>Custom illustration, mascots and editorial artwork to give your brand a face that's truly yours.</p>
        <div class="card-foot">
          <span class="price">from $79</span>
          <button class="select-btn" type="button">Select</button>
        </div>
      </article>

    </div>
  </div>
</section>

<!-- ================= BOOKING ================= -->
<section class="section" id="booking">
  <div class="container booking-grid">

    <div class="reveal">
      <span class="eyebrow">03 — Booking</span>
      <h2>Let's build something bold.</h2>
      <p style="color:var(--muted)">
        Tell us what you need and we'll reply within 24 hours with a quote,
        a timeline and a first concept direction.
      </p>

      <ul class="steps">
        <li>
          <span class="step-num">01</span>
          <div><strong>Brief</strong><span>Fill the form with your project details and deadline.</span></div>
        </li>
        <li>
          <span class="step-num">02</span>
          <div><strong>Concept</strong><span>We send 2–3 directions within 2–3 business days.</span></div>
        </li>
        <li>
          <span class="step-num">03</span>
          <div><strong>Refine</strong><span>Two free revision rounds until it feels right.</span></div>
        </li>
        <li>
          <span class="step-num">04</span>
          <div><strong>Deliver</strong><span>Final files in PNG, JPG, PDF, SVG and source format.</span></div>
        </li>
      </ul>
    </div>

    <div class="form-card reveal">
      <?php echo do_shortcode('[fluentform id="3"]'); ?>
    </div>

    <form style="display:none" class="form-card reveal" id="bookingForm" novalidate>
      <div class="form-grid">
        <div class="field">
          <label for="bName">Full name <span class="req">*</span></label>
          <input id="bName" name="name" type="text" placeholder="Example Malaz" required />
        </div>
        <div class="field">
          <label for="bEmail">Email <span class="req">*</span></label>
          <input id="bEmail" name="email" type="email" placeholder="Mave@brand.com" required />
        </div>
        <div class="field">
          <label for="designType">Type of design <span class="req">*</span></label>
          <select id="designType" name="designType" required>
            <option value="" disabled selected>Select a service…</option>
            <option>Poster Design</option>
            <option>Logo &amp; Branding</option>
            <option>Social Media Graphics</option>
            <option>Flyer &amp; Brochure</option>
            <option>Packaging &amp; Label</option>
            <option>Illustration &amp; Art</option>
            <option>Something else</option>
          </select>
        </div>
        <div class="field">
          <label for="bBudget">Budget range</label>
          <select id="bBudget" name="budget">
            <option value="" disabled selected>Choose a range…</option>
            <option>Under $50</option>
            <option>$50 – $150</option>
            <option>$150 – $400</option>
            <option>$400+</option>
          </select>
        </div>
        <div class="field">
          <label for="bDate">Preferred start date</label>
          <input id="bDate" name="date" type="date" />
        </div>
        <div class="field">
          <label for="bDeadline">Deadline</label>
          <select id="bDeadline" name="deadline">
            <option value="" disabled selected>How urgent?</option>
            <option>Flexible</option>
            <option>Within 2 weeks</option>
            <option>Within 1 week</option>
            <option>ASAP (rush fee applies)</option>
          </select>
        </div>
        <div class="field full">
          <label for="bNotes">Project details <span class="req">*</span></label>
          <textarea id="bNotes" name="notes" placeholder="Tell us about the project: purpose, audience, style references, sizes needed…" required></textarea>
        </div>
      </div>

      <button type="submit" class="btn btn-primary">Send Booking Request</button>
      <p class="form-note">We reply within 24 hours. No spam, ever.</p>
    </form>

  </div>
</section>

<!-- ================= CONTACT ================= -->
<section class="section" id="contact">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">04 — Contact us</span>
      <h2>Say hello.</h2>
      <p>Questions, collabs, or just want to talk design? We're one message away.</p>
    </div>
</div>
        <div class="contact-grid">
      <div class="contact-card reveal">
        <div class="card-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="5" width="18" height="14" rx="3"/><path d="M3.5 7l8.5 6 8.5-6"/>
          </svg>
        </div>
        <h3>Email</h3>
        <p class="selectable-text">mavedesigns04@gmail.com</p>
      </div>
  <div class="contact-card reveal">
    <div class="card-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
        <path d="M5 3h4l2 5-2.5 1.5a13 13 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2.2 2A17 17 0 0 1 3 5.2 2 2 0 0 1 5 3z"/>
      </svg>
    </div>
    <h3>Phone / WhatsApp</h3>
    <div class="contact-row">
      <a href="tel:+96878482121">+968 7848 2121</a>
      <a class="wa-link"
         href="https://wa.me/96878482121?text=Hi%20Mav%C3%A9%20Designs%2C%20I%27d%20like%20to%20book%20a%20project."
         target="_blank"
         rel="noopener"
         aria-label="Chat with Mavé Designs on WhatsApp">
        <svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true">
          <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
        </svg>
        WhatsApp
      </a>
    </div>
  </div>

  <div class="contact-card reveal">
    <div class="card-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 21s7-5.5 7-11a7 7 0 1 0-14 0c0 5.5 7 11 7 11z"/><circle cx="12" cy="10" r="2.6"/>
      </svg>
    </div>
    <h3>Studio</h3>
    <p>Remote-first · Working worldwide<br>Mon – Fri, 9:00 – 18:00 (GMT+2)</p>
  </div>
</div>

    <div class="contact-form-wrap reveal">
      <div class="form-card">
        <?php echo do_shortcode('[fluentform id="4"]'); ?>
      </div>

      <form style="display:none" class="form-card" id="contactForm" novalidate>
        <div class="form-grid">
          <div class="field">
            <label for="cName">Your name <span class="req">*</span></label>
            <input id="cName" name="name" type="text" placeholder="Example Malaz" required />
          </div>
          <div class="field">
            <label for="cEmail">Email <span class="req">*</span></label>
            <input id="cEmail" name="email" type="email" placeholder="Mave@brand.com" required />
          </div>
          <div class="field full">
            <label for="cMsg">Message <span class="req">*</span></label>
            <textarea id="cMsg" name="message" placeholder="How can we help?" required></textarea>
          </div>
        </div>
        <button type="submit" class="btn btn-primary">Send Message</button>
        <p class="form-note">Usually answered within a few hours.</p>

        <div class="socials">
          <a href="https://instagram.com/mave_designss" target="_blank" rel="noopener" aria-label="Instagram">@mave_designss</a>
          <a href="#" aria-label="Behance">Behance</a>
          <a href="#" aria-label="Dribbble">Dribbble</a>
          <a href="#" aria-label="LinkedIn">LinkedIn</a>
        </div>
      </form>
    </div>
  </div>
</section>

<!-- ================= FOOTER ================= -->
<footer>
  <div class="container footer-inner">
    <p>© <span id="year"></span> Mavé Designs. All rights reserved.</p>
    <ul class="footer-links">
      <li><a href="#work">Work</a></li>
      <li><a href="#designs">Designs</a></li>
      <li><a href="#booking">Booking</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
  </div>
</footer>

<!-- ================= LIGHTBOX ================= -->
<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Artwork preview" aria-hidden="true">
  <div class="lightbox-inner">
    <button class="lightbox-close" type="button" aria-label="Close preview">✕</button>
    <img id="lightboxImg" src="" alt="" />
    <div class="lightbox-cap">
      <strong id="lightboxTitle">Artwork</strong>
      <span id="lightboxTag"></span>
    </div>
  </div>
</div>

<!-- ================= TOAST ================= -->
<div class="toast" id="toast" role="status" aria-live="polite">
  <span class="toast-dot"></span>
  <span id="toastText">Done!</span>
</div>

<script>
/* ============ UTILITIES ============ */
const $  = (sel, ctx = document) => ctx.querySelector(sel);
const $$ = (sel, ctx = document) => [...ctx.querySelectorAll(sel)];

/* ============ YEAR ============ */
$('#year').textContent = new Date().getFullYear();

/* ============ NAV: sticky background ============ */
const nav = $('#nav');
const onScroll = () => nav.classList.toggle('scrolled', window.scrollY > 24);
onScroll();
window.addEventListener('scroll', onScroll, { passive: true });

/* ============ NAV: mobile toggle ============ */
const navToggle = $('#navToggle');
const navLinks  = $('#navLinks');

navToggle.addEventListener('click', () => {
  const open = navLinks.classList.toggle('open');
  navToggle.classList.toggle('active', open);
  navToggle.setAttribute('aria-expanded', String(open));
});

$$('#navLinks a').forEach(link => {
  link.addEventListener('click', () => {
    navLinks.classList.remove('open');
    navToggle.classList.remove('active');
    navToggle.setAttribute('aria-expanded', 'false');
  });
});

/* ============ SCROLL REVEAL ============ */
const revealObserver = new IntersectionObserver((entries) => {
  entries.forEach((entry, i) => {
    if (entry.isIntersecting) {
      entry.target.style.transitionDelay = `${Math.min(i * 60, 240)}ms`;
      entry.target.classList.add('in');
      revealObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.12, rootMargin: '0px 0px -60px 0px' });

$$('.reveal').forEach(el => revealObserver.observe(el));

/* ============ TOAST ============ */
let toastTimer;
function showToast(message) {
  const toast = $('#toast');
  $('#toastText').textContent = message;
  toast.classList.add('show');
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => toast.classList.remove('show'), 3800);
}

/* ============ WORK LIGHTBOX ============ */
const lightbox      = $('#lightbox');
const lightboxImg   = $('#lightboxImg');
const lightboxTitle = $('#lightboxTitle');
const lightboxTag   = $('#lightboxTag');

function openLightbox(item) {
  const img = $('img', item);
  if (!img) return;
  lightboxImg.src = img.currentSrc || img.src;
  lightboxImg.alt = img.alt || '';
  lightboxTitle.textContent = item.dataset.title || img.alt || 'Artwork';
  lightboxTag.textContent   = item.dataset.tag || '';
  lightbox.classList.add('open');
  lightbox.setAttribute('aria-hidden', 'false');
  document.body.style.overflow = 'hidden';
}

function closeLightbox() {
  lightbox.classList.remove('open');
  lightbox.setAttribute('aria-hidden', 'true');
  document.body.style.overflow = '';
}

$$('.work-item').forEach(item => {
  item.setAttribute('role', 'button');
  item.setAttribute('tabindex', '0');
  item.addEventListener('click', () => openLightbox(item));
  item.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' || e.key === ' ') {
      e.preventDefault();
      openLightbox(item);
    }
  });
});

lightbox.addEventListener('click', (e) => {
  if (e.target === lightbox || e.target.closest('.lightbox-close')) closeLightbox();
});

document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape' && lightbox.classList.contains('open')) closeLightbox();
});

/* ============ DESIGN SELECTION ============ */
const designCards  = $$('.card[data-design]');
const designSelect = $('#designType');

designCards.forEach(card => {
  const btn = $('.select-btn', card);

  btn.addEventListener('click', () => {
    const wasSelected = card.classList.contains('selected');

    designCards.forEach(c => {
      c.classList.remove('selected');
      $('.select-btn', c).textContent = 'Select';
    });

    if (wasSelected) return;

    card.classList.add('selected');
    btn.textContent = 'Selected ✓';
    if (designSelect) designSelect.value = card.dataset.design;

    showToast(`${card.dataset.design} selected — finish your booking below.`);
    $('#booking').scrollIntoView({ behavior: 'smooth', block: 'start' });
  });
});

/* ============ FORM HANDLING ============ */
function wireForm(formId, successMessage, onSuccess) {
  const form = $('#' + formId);
  if (!form) return;

  form.addEventListener('submit', (e) => {
    e.preventDefault();

    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }

    const submitBtn = form.querySelector('button[type="submit"]');
    const originalLabel = submitBtn.textContent;
    submitBtn.disabled = true;
    submitBtn.textContent = 'Sending…';

    setTimeout(() => {
      submitBtn.disabled = false;
      submitBtn.textContent = originalLabel;
      form.reset();
      showToast(successMessage);
      if (typeof onSuccess === 'function') onSuccess();
    }, 700);
  });
}

wireForm('bookingForm', 'Booking request sent! We\'ll reply within 24 hours.', () => {
  designCards.forEach(c => {
    c.classList.remove('selected');
    $('.select-btn', c).textContent = 'Select';
  });
});

wireForm('contactForm', 'Message sent! Thanks for reaching out ✦');

/* ============ SMOOTH ANCHOR OFFSET FALLBACK ============ */
$$('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', (e) => {
    const id = anchor.getAttribute('href');
    if (id.length < 2) return;
    const target = document.querySelector(id);
    if (!target) return;
    e.preventDefault();
    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
  });
});
</script>
<?php wp_footer();?>
</body>
</html>