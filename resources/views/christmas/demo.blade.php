<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex,nofollow">
    <title>Christmas preview for {{ $company }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Mountains+of+Christmas:wght@700&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box}
        html,body{margin:0;height:100%;font-family:'Inter','Segoe UI',system-ui,-apple-system,Arial,sans-serif;background:#fff;overflow:hidden}
        button{font:inherit;cursor:pointer;border:0;background:none;color:inherit}

        /* ---- the customer's site (or a sample) ---- */
        .site{position:fixed;inset:0;border:0;width:100%;height:100%;background:#fff}
        .sample{position:fixed;inset:0;overflow:auto;background:linear-gradient(180deg,#f4f7fb,#fff);color:#1f2a3a}
        .sample nav{display:flex;align-items:center;justify-content:space-between;padding:20px 6vw;background:#fff;box-shadow:0 2px 14px #0001}
        .sample nav b{font-size:22px}.sample nav span{display:flex;gap:26px;color:#5d6b82;font-size:15px}
        .sample header{padding:130px 6vw 90px;max-width:900px}
        .sample h1{font-size:clamp(34px,6vw,64px);line-height:1.05;margin:0 0 18px}
        .sample p{font-size:18px;color:#5d6b82;max-width:560px;line-height:1.6}
        .sample .btn{display:inline-block;margin-top:14px;background:#2563eb;color:#fff;padding:14px 28px;border-radius:10px;font-weight:600}
        .sample .cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px;padding:0 6vw 220px}
        .sample .cards div{background:#fff;border-radius:16px;padding:28px;box-shadow:0 8px 30px #0001;height:150px}
        .note-sample{position:fixed;bottom:104px;left:50%;transform:translateX(-50%);z-index:60;background:#0b1226cc;color:#cdd8f0;font-size:11.5px;padding:6px 12px;border-radius:999px;backdrop-filter:blur(6px)}

        /* ============ Christmas layer ============ */
        #xmas{position:fixed;inset:0;z-index:50;pointer-events:none;overflow:hidden;transition:opacity .6s ease}
        #xmas.off{opacity:0}
        #xmas>*,#xmas>.lvl>*{position:absolute}
        .lvl{display:contents}
        #xmas[data-level="1"] .lvl2,#xmas[data-level="1"] .lvl3,#xmas[data-level="2"] .lvl3{display:none}
        .defs{position:absolute;width:0;height:0}
        .vignette{inset:0;background:radial-gradient(120% 90% at 50% 38%,transparent 55%,rgba(10,22,52,.26) 100%),linear-gradient(180deg,rgba(10,22,52,.07),transparent 14%)}
        #snow{inset:0;width:100%;height:100%;z-index:6}

        /* string lights */
        .lights{top:0;left:0;right:0;height:78px;z-index:7}
        .lights svg{position:absolute;inset:0;width:100%;height:100%;overflow:visible}
        .bulb{position:absolute;width:10px;height:15px;margin-left:-5px;border-radius:50% 50% 48% 48%/60% 60% 40% 40%;background:radial-gradient(circle at 36% 26%,#fff 0 12%,var(--c) 48%,color-mix(in srgb,var(--c) 60%,#000) 100%);transform-origin:50% 0;animation:glow 2.6s ease-in-out infinite}
        .bulb:before{content:"";position:absolute;top:-5px;left:2px;width:6px;height:6px;border-radius:1.5px;background:linear-gradient(90deg,#3a3f4a,#1a1d24)}
        .bulb:after{content:"";position:absolute;left:50%;top:50%;width:46px;height:46px;margin:-23px 0 0 -23px;border-radius:50%;background:radial-gradient(circle,var(--c) 0,transparent 68%);opacity:.5;pointer-events:none}
        @keyframes glow{0%,100%{opacity:1}50%{opacity:.5}}

        /* hills + trees */
        .hill-back{left:0;right:0;bottom:0;height:clamp(96px,18vh,180px);z-index:2}
        .hill-front{left:0;right:0;bottom:0;height:clamp(72px,12.5vh,140px);z-index:4}
        .hill-back svg,.hill-front svg{width:100%;height:100%;display:block}
        .sp{position:absolute;width:3px;height:3px;border-radius:50%;background:#fff;box-shadow:0 0 7px 2px #a9d2ff;animation:tw 3.2s ease-in-out infinite}
        @keyframes tw{0%,100%{opacity:.15;transform:scale(.6)}50%{opacity:1;transform:scale(1.2)}}
        .tree{position:absolute;bottom:clamp(38px,7.6vh,76px);z-index:3;height:auto;filter:drop-shadow(0 10px 14px rgba(8,18,44,.35))}
        .tree.t1{left:1.4%;width:clamp(90px,10.4vw,168px)}
        .tree.t2{left:8.6%;width:clamp(56px,6vw,98px);bottom:clamp(34px,6.6vh,64px)}
        .tree.t3{right:1.6%;width:clamp(100px,11.2vw,184px)}
        .tree.t4{right:9.4%;width:clamp(54px,6vw,98px);bottom:clamp(34px,6.6vh,64px)}
        .tl circle{animation:tl 2.2s ease-in-out infinite}
        @keyframes tl{0%,100%{opacity:1}50%{opacity:.25}}
        .tree .star{transform-box:fill-box;transform-origin:center;animation:starp 2.4s ease-in-out infinite}
        @keyframes starp{0%,100%{transform:scale(1);filter:drop-shadow(0 0 3px #ffd36a)}50%{transform:scale(1.22);filter:drop-shadow(0 0 9px #ffd36a)}}
        .gifts{left:3.5%;bottom:clamp(6px,2vh,22px);z-index:5;display:flex;align-items:flex-end;gap:2px}
        .gifts.r{left:auto;right:4.5%}
        .gift{width:clamp(30px,3.8vw,56px);height:auto;filter:drop-shadow(0 6px 6px rgba(8,18,44,.35));animation:hop 3.4s ease-in-out infinite}
        .gift:nth-child(2){width:clamp(24px,3vw,44px);animation-delay:.5s}.gift:nth-child(3){animation-delay:1s}
        @keyframes hop{0%,70%,100%{transform:translateY(0)}82%{transform:translateY(-9px) rotate(-3deg)}92%{transform:translateY(0)}}

        /* holly corners */
        .holly{top:-4px;z-index:8;width:clamp(210px,25vw,400px);height:auto;filter:drop-shadow(0 12px 12px rgba(6,16,40,.45));transform-origin:0 0;animation:sway 7s ease-in-out infinite}
        .holly.l{left:-6px}.holly.r{right:-6px;transform:scaleX(-1);animation-name:swayr}
        .holly svg{display:block;width:100%;height:auto;overflow:visible}
        @keyframes sway{0%,100%{transform:rotate(.6deg)}50%{transform:rotate(-.6deg)}}
        @keyframes swayr{0%,100%{transform:scaleX(-1) rotate(.6deg)}50%{transform:scaleX(-1) rotate(-.6deg)}}
        .bell{transform-box:fill-box;transform-origin:50% 0;animation:swing 3.2s ease-in-out infinite}
        .fl{animation:tl 2.4s ease-in-out infinite}

        /* hanging baubles */
        .ornaments{top:0;left:0;right:0;height:0;z-index:7}
        .orn{position:absolute;top:0;transform-origin:50% 0;animation:swing 4.2s ease-in-out infinite;display:flex;flex-direction:column;align-items:center}
        .orn i{display:block;width:1.5px;background:linear-gradient(#f1d98f,#c9a24a)}
        .orn b{position:relative;display:block;border-radius:50%;background:radial-gradient(circle at 30% 26%,#fffd 0 5%,var(--c) 34%,var(--c2) 100%);box-shadow:inset -5px -8px 12px #0007,0 10px 16px -4px #0006}
        .orn b:before{content:"";position:absolute;top:-8px;left:50%;width:34%;height:10px;transform:translateX(-50%);border-radius:2px 2px 1px 1px;background:linear-gradient(90deg,#c8921c,#ffeaa3 45%,#c8921c)}
        .orn b.stripe:after{content:"";position:absolute;inset:0;border-radius:50%;background:repeating-linear-gradient(150deg,transparent 0 9px,#ffffff38 9px 13px)}
        @keyframes swing{0%,100%{transform:rotate(5deg)}50%{transform:rotate(-5deg)}}

        /* greeting banner */
        .greet{top:78px;left:50%;z-index:9;transform:translateX(-50%);text-align:center;padding:9px 38px 11px;border-radius:12px;color:#fff;background:linear-gradient(180deg,#ea2b35,#a30f1b);box-shadow:0 18px 34px -10px #000b,inset 0 0 0 2px #f6d27a,inset 0 0 0 5px rgba(120,8,20,.55);text-shadow:0 2px 0 #7a0a14;animation:greetIn 10s .8s both;isolation:isolate}
        .greet span{display:block;font-family:'Mountains of Christmas','Brush Script MT',cursive;font-weight:700;font-size:clamp(22px,3.1vw,34px);line-height:1.05}
        .greet small{display:block;font-size:11px;letter-spacing:.14em;text-transform:uppercase;color:#ffe3a3;margin-top:3px}
        .greet:before,.greet:after{content:"";position:absolute;top:12px;width:36px;height:100%;background:#8c0c18;z-index:-1;clip-path:polygon(0 0,100% 0,100% 100%,0 100%,24% 50%)}
        .greet:before{left:-28px}.greet:after{right:-28px;transform:scaleX(-1)}
        @keyframes greetIn{0%{opacity:0;transform:translate(-50%,-34px) scale(.9)}5%{opacity:1;transform:translate(-50%,0) scale(1.05)}8%{transform:translate(-50%,0) scale(1)}88%{opacity:1;transform:translate(-50%,0)}100%{opacity:0;transform:translate(-50%,-24px)}}

        /* santa, shooting star, countdown (Magic) */
        .sleigh{top:13%;left:0;width:clamp(230px,27vw,400px);z-index:9;animation:fly 28s 1.5s linear infinite;opacity:0}
        .sleigh svg{display:block;width:100%;height:auto;overflow:visible;filter:drop-shadow(0 12px 14px rgba(6,16,40,.45)) drop-shadow(0 0 18px rgba(255,214,120,.35));animation:bob 2.6s ease-in-out infinite}
        .sleigh .trail{position:absolute;right:98%;top:42%;width:min(34vw,420px);height:26px;transform:translateY(-50%);background:linear-gradient(270deg,rgba(255,224,150,.85),rgba(255,224,150,0));clip-path:polygon(100% 40%,0 0,0 100%,100% 60%);filter:blur(2px)}
        .sleigh .trail i{position:absolute;width:4px;height:4px;border-radius:50%;background:#fff6c8;box-shadow:0 0 8px 2px #ffd36a;animation:tw 1.4s ease-in-out infinite}
        @keyframes bob{0%,100%{transform:translateY(0) rotate(-1deg)}50%{transform:translateY(-8px) rotate(1.4deg)}}
        @keyframes fly{0%{opacity:0;transform:translate3d(-130%,50px,0) rotate(6deg)}3%{opacity:1}45%{transform:translate3d(calc(50vw - 50%),-34px,0) rotate(-1deg)}78%{opacity:1}82%{opacity:0;transform:translate3d(calc(100vw + 40%),24px,0) rotate(-6deg)}100%{opacity:0;transform:translate3d(calc(100vw + 40%),24px,0) rotate(-6deg)}}
        .shoot{top:9%;left:58%;width:150px;height:2px;background:linear-gradient(90deg,#fff,rgba(255,255,255,0));border-radius:2px;box-shadow:0 0 10px 1px #fff9;opacity:0;z-index:6;animation:shoot 12s 4s infinite}
        @keyframes shoot{0%{opacity:0;transform:translate(0,0) rotate(-25deg)}1.5%{opacity:1}9%{opacity:0;transform:translate(-340px,160px) rotate(-25deg)}100%{opacity:0}}
        .count{top:84px;right:16px;z-index:9;display:flex;align-items:stretch;gap:6px;padding:8px 10px 8px 14px;border-radius:16px;background:linear-gradient(180deg,rgba(16,26,52,.82),rgba(8,14,30,.88));border:1px solid rgba(255,255,255,.14);backdrop-filter:blur(10px);box-shadow:0 16px 34px -10px #000a;color:#fff}
        .count .lbl{align-self:center;font-size:10px;letter-spacing:.16em;text-transform:uppercase;color:#ffd78a;line-height:1.25;margin-right:6px;font-weight:600}
        .count .c{min-width:44px;text-align:center;padding:5px 4px;border-radius:10px;background:rgba(255,255,255,.07)}
        .count .c b{display:block;font-size:19px;font-weight:800;font-variant-numeric:tabular-nums;color:#fff3c4}
        .count .c small{display:block;font-size:9px;text-transform:uppercase;letter-spacing:.1em;color:#a7b6d6}
        .count.day{padding:10px 16px;font-weight:700;color:#ffe3a3}

        /* ============ decision bar ============ */
        .bar{position:fixed;left:50%;bottom:16px;transform:translateX(-50%);z-index:80;width:min(960px,calc(100vw - 24px));color:#fff}
        .panel{display:grid;grid-template-rows:0fr;transition:grid-template-rows .35s ease,margin .35s ease;margin-bottom:0}
        .panel.show{grid-template-rows:1fr;margin-bottom:10px}
        .panel>div{overflow:hidden}
        .panel-in{border-radius:20px;padding:18px 20px;background:linear-gradient(180deg,rgba(18,28,52,.9),rgba(9,14,30,.94));backdrop-filter:blur(18px);border:1px solid rgba(255,255,255,.12);box-shadow:0 30px 70px -20px #000b}
        .panel-in q{display:block;quotes:none;font-size:14px;line-height:1.55;color:#e7edf9;margin-bottom:12px;padding-left:12px;border-left:3px solid #f5c04a}
        .feats{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:8px}
        .feats li{display:flex;gap:10px;align-items:flex-start;font-size:13px;color:#d5def2;line-height:1.4;padding:9px 11px;border-radius:12px;background:rgba(255,255,255,.05)}
        .feats svg{flex:none;margin-top:1px}
        .panel-in a{display:inline-block;margin-top:12px;font-size:13px;color:#ffd36a;text-decoration:none}
        .bar-main{position:relative;border-radius:24px;padding:14px 16px 14px 18px;display:grid;grid-template-columns:minmax(0,1fr) auto auto;gap:18px;align-items:center;background:linear-gradient(180deg,rgba(20,32,60,.84),rgba(9,14,30,.92));backdrop-filter:blur(20px) saturate(1.3);border:1px solid rgba(255,255,255,.13);box-shadow:0 34px 80px -24px #000c,inset 0 1px 0 rgba(255,255,255,.14)}
        .bar-main:before{content:"";position:absolute;left:28px;right:28px;top:-1px;height:1px;background:linear-gradient(90deg,transparent,#f5c04a,transparent);opacity:.8}
        .who{display:flex;align-items:center;gap:14px;min-width:0}
        .emblem{flex:none;width:46px;height:46px;border-radius:15px;display:grid;place-items:center;background:linear-gradient(145deg,#1f7a4c,#0d3b2a);box-shadow:inset 0 1px 0 #fff3,0 8px 18px -6px #0a8f4f88}
        .kick{white-space:nowrap;display:flex;align-items:center;gap:8px;font-size:10.5px;letter-spacing:.14em;text-transform:uppercase;color:#f5c04a;font-weight:700}
        .kick .stars{letter-spacing:.2em;color:#ffe08a}
        .who h2{margin:2px 0 0;font-size:17px;line-height:1.25;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .who p{margin:2px 0 0;font-size:12.5px;color:#9fb0d0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .price{display:flex;flex-direction:column;align-items:flex-end;padding:0 4px;white-space:nowrap}
        .price .amt{font-size:27px;font-weight:800;line-height:1;letter-spacing:-.01em;background:linear-gradient(180deg,#fff6cf,#f2b632);-webkit-background-clip:text;background-clip:text;color:transparent}
        .price .amt small{font-size:12px;font-weight:700;letter-spacing:.08em;margin-right:5px;-webkit-text-fill-color:#c9d3ea}
        .price .once{font-size:11px;color:#9fb0d0;margin-top:5px}
        .act{display:flex;align-items:center;gap:8px}
        .sw{display:inline-flex;align-items:center;gap:8px;padding:8px 12px 8px 9px;border-radius:999px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.14);font-size:12.5px;color:#dbe5f8;transition:background .2s}
        .sw:hover,.icon:hover{background:rgba(255,255,255,.13)}
        .sw i{position:relative;width:32px;height:19px;border-radius:99px;background:#22a05c;transition:background .25s}
        .sw i:after{content:"";position:absolute;top:2px;left:15px;width:15px;height:15px;border-radius:50%;background:#fff;box-shadow:0 2px 4px #0005;transition:left .25s}
        .sw.off i{background:#56627d}.sw.off i:after{left:2px}
        .icon{width:38px;height:38px;border-radius:50%;display:grid;place-items:center;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.14);transition:background .2s,transform .3s}
        .icon.open{transform:rotate(180deg)}
        .btn-yes{position:relative;overflow:hidden;padding:13px 24px;border-radius:999px;font-weight:700;font-size:14.5px;color:#fff;background:linear-gradient(135deg,#ff4d57,#c3121f);box-shadow:0 12px 28px -8px #e11d2eaa,inset 0 1px 0 #ffffff55;transition:transform .15s,box-shadow .15s;white-space:nowrap}
        .btn-yes:hover{transform:translateY(-2px);box-shadow:0 16px 34px -8px #e11d2ecc,inset 0 1px 0 #ffffff55}
        .btn-yes:after{content:"";position:absolute;top:0;bottom:0;width:46%;left:-60%;background:linear-gradient(100deg,transparent,rgba(255,255,255,.5),transparent);transform:skewX(-20deg);animation:shine 3.6s ease-in-out infinite}
        @keyframes shine{0%,55%{left:-60%}100%{left:130%}}
        .btn-no{padding:10px 8px;font-size:13px;color:#9fb0d0;text-decoration:underline;text-underline-offset:3px;text-decoration-color:#9fb0d055}
        .btn-no:hover{color:#fff}
        .pkbar{display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:8px;margin-bottom:10px}
        .pkbar span{font-size:12.5px;color:#cbd6ec;text-shadow:0 1px 6px #000a}
        .pkbar button{padding:8px 16px;border-radius:999px;font-weight:700;font-size:13px;color:#fff;background:rgba(10,16,34,.82);border:1.5px solid rgba(255,255,255,.22);backdrop-filter:blur(10px);transition:.15s}
        .pkbar button small{font-weight:600;color:#ffd36a;margin-left:6px}
        .pkbar button.on{background:linear-gradient(135deg,#f5c04a,#e29a14);color:#2a1a00;border-color:#fff5}
        .pkbar button.on small{color:#5a3a00}
        .pay{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:14px}
        .pay label{position:relative;display:block;padding:12px 14px;border-radius:14px;border:1.5px solid rgba(255,255,255,.15);background:rgba(255,255,255,.04);cursor:pointer;font-size:13px;color:#b6c3dd}
        .pay input{position:absolute;opacity:0}
        .pay b{display:block;color:#fff;font-size:14.5px;margin-bottom:2px}
        .pay label:has(input:checked){border-color:#f5c04a;background:rgba(245,192,74,.12);box-shadow:0 0 0 3px rgba(245,192,74,.2)}
        .slipbox{margin-top:12px;padding:12px 14px;border-radius:14px;background:rgba(255,255,255,.05);font-size:13px;color:#cbd6ec;display:none}
        .slipbox.show{display:block}.slipbox .bank div{display:flex;justify-content:space-between;gap:10px;padding:2px 0}.slipbox .bank b{color:#fff}
        .slipbox input[type=file]{margin-top:8px;color:#cbd6ec;font-size:12.5px}
        .ord{position:fixed;inset:0;z-index:120;display:none;align-items:flex-end;justify-content:center;background:rgba(5,9,20,.55);backdrop-filter:blur(4px);padding:12px}
        .ord.show{display:flex}
        .ord-box{width:min(760px,100%);max-height:calc(100vh - 24px);overflow:auto;border-radius:24px;padding:22px;color:#fff;background:linear-gradient(180deg,#16233f,#0a1022);border:1px solid rgba(255,255,255,.14);box-shadow:0 40px 90px -20px #000}
        .ord-box h3{margin:0 0 4px;font-size:20px}.ord-box .sub{margin:0 0 16px;color:#9fb0d0;font-size:13.5px}
        .pk{display:grid;grid-template-columns:repeat(3,1fr);gap:10px}
        .pk label{position:relative;display:block;padding:14px;border-radius:16px;border:1.5px solid rgba(255,255,255,.15);background:rgba(255,255,255,.04);cursor:pointer;transition:.15s}
        .pk input{position:absolute;opacity:0}
        .pk label:has(input:checked){border-color:#f5c04a;background:rgba(245,192,74,.12);box-shadow:0 0 0 3px rgba(245,192,74,.2)}
        .pk b{display:block;font-size:15px}.pk .pp{font-size:19px;font-weight:800;color:#ffd36a;margin:2px 0 4px}.pk small{display:block;color:#b6c3dd;font-size:12px;line-height:1.4}
        .pk ul{margin:8px 0 0;padding-left:16px;font-size:11.5px;color:#cbd6ec}
        .ord-f{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:14px}
        .ord-f input,.ord-f textarea{width:100%;padding:11px 13px;border-radius:12px;border:1.5px solid rgba(255,255,255,.16);background:rgba(255,255,255,.06);color:#fff;font:inherit;font-size:14px}
        .ord-f textarea{grid-column:1/-1;min-height:60px}
        .ord-f label{font-size:12px;color:#9fb0d0;display:block;margin-bottom:4px}
        .ord-err{color:#fca5a5;font-size:13px;margin-top:8px;min-height:1em}
        .ord-go{margin-top:12px;width:100%;padding:14px;border-radius:999px;font-weight:800;font-size:15px;background:linear-gradient(135deg,#ff4d57,#c3121f);color:#fff}
        .ord-go[disabled]{opacity:.6}
        .ord-x{float:right;color:#9fb0d0;font-size:22px;line-height:1}
        .bank{margin-top:6px;font-size:13px;color:#cbd6ec;text-align:left}.bank div{display:flex;gap:8px}.bank span{color:#9fb0d0;min-width:110px}
        @media(max-width:640px){.pk{grid-template-columns:1fr}.ord-f{grid-template-columns:1fr}}
        .done{grid-column:1/-1;display:flex;align-items:center;justify-content:center;gap:14px;padding:10px 6px;font-weight:600;font-size:15px;text-align:left}
        .done .ok{flex:none;width:44px;height:44px;border-radius:50%;display:grid;place-items:center;background:linear-gradient(145deg,#2fbf71,#15803d);box-shadow:0 8px 20px -6px #16a34aaa}
        .done .ok path{stroke-dasharray:30;stroke-dashoffset:30;animation:draw .6s .15s ease forwards}
        @keyframes draw{to{stroke-dashoffset:0}}
        .confetti{position:fixed;z-index:95;left:50%;bottom:70px;width:8px;height:12px;border-radius:2px;pointer-events:none}

        @media(max-width:860px){
            .bar-main{grid-template-columns:1fr auto;gap:12px 14px}
            .act{grid-column:1/-1;flex-wrap:wrap}
            .btn-yes{flex:1 1 auto}
            .who h2{font-size:15px}
            .count{display:none}
            .tree.t2,.tree.t4{display:none}
            .note-sample{display:none}
        }
        @media(max-width:560px){
            .who p{display:none}.emblem{width:40px;height:40px}
            .price .amt{font-size:22px}
            .holly{width:190px}
            .greet{top:62px;padding:7px 26px 9px}
        }
        @media(prefers-reduced-motion:reduce){
            .bulb,.orn,.sleigh,.sleigh svg,.gift,.holly,.bell,.fl,.tl circle,.sp,.shoot,.btn-yes:after,.tree .star{animation:none}
            .greet{animation:none;opacity:1;transform:translateX(-50%)}
            .sleigh,.shoot{display:none}
        }
    </style>
</head>
<body>
@if ($embed)
    <iframe class="site" src="{{ $offer->website_url }}" title="{{ $company }} website" referrerpolicy="no-referrer"></iframe>
@else
    <div class="sample">
        <nav><b>{{ $company }}</b><span><a>Home</a><a>About</a><a>Services</a><a>Contact</a></span></nav>
        <header>
            <h1>Welcome to {{ $company }}</h1>
            <p>This is a sample view of your homepage so you can see how the Christmas decorations will look. Your real website is shown the same way once we install them.</p>
            <a class="btn">Get in touch</a>
        </header>
        <div class="cards"><div></div><div></div><div></div></div>
    </div>
    <span class="note-sample">Sample view · {{ parse_url($offer->website_url, PHP_URL_HOST) }}</span>
@endif

<div id="xmas" aria-hidden="true" data-level="{{ $package['level'] }}">
    <svg class="defs" aria-hidden="true">
        <defs>
            <linearGradient id="gPine" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#2f9560"/><stop offset=".55" stop-color="#16603d"/><stop offset="1" stop-color="#0a2f22"/></linearGradient>
            <linearGradient id="gSnow" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fff"/><stop offset="1" stop-color="#d7e5f8"/></linearGradient>
            <linearGradient id="gGold" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#fff3b8"/><stop offset=".5" stop-color="#f3bb35"/><stop offset="1" stop-color="#b7791a"/></linearGradient>
            <linearGradient id="hillB" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#d4e1f4"/><stop offset="1" stop-color="#8aa5cf"/></linearGradient>
            <linearGradient id="hillF" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ffffff"/><stop offset=".45" stop-color="#e9f1fc"/><stop offset="1" stop-color="#b3c8e8"/></linearGradient>
        </defs>
    </svg>

    <div class="vignette"></div>

    <div class="hill-back"><svg viewBox="0 0 1440 150" preserveAspectRatio="none"><path d="M0 70 C160 30 300 78 520 52 S900 14 1120 56 S1360 70 1440 40 V150 H0Z" fill="url(#hillB)"/></svg></div>
    <div class="hill-front" id="hillFront"><svg viewBox="0 0 1440 110" preserveAspectRatio="none"><path d="M0 44 C120 30 220 58 420 62 S760 40 980 58 S1300 74 1440 36 V110 H0Z" fill="url(#hillF)" stroke="#c4d6ef" stroke-width="1.5"/></svg></div>

    <canvas id="snow"></canvas>
    <div class="lights" id="lights"></div>

    <div class="lvl lvl2">
        <div class="holly l" id="hollyL"></div>
        <div class="holly r" id="hollyR"></div>

        @include('christmas._tree', ['class' => 't1'])
        @include('christmas._tree', ['class' => 't2'])
        @include('christmas._tree', ['class' => 't3'])
        @include('christmas._tree', ['class' => 't4'])

        <div class="ornaments">
            @foreach ([[21, 64, 30, '#ff5a5a', '#8d0f1a', ''], [30, 112, 38, '#ffd36a', '#a8700f', 'stripe'], [66, 78, 32, '#6aa8ff', '#143a8f', ''], [74, 126, 40, '#ff5a5a', '#8d0f1a', 'stripe'], [83, 70, 30, '#ffd36a', '#a8700f', ''], [48, 54, 26, '#4ade80', '#0d5a2c', '']] as $i => [$x, $len, $size, $c1, $c2, $cls])
                <div class="orn" style="left:{{ $x }}%;animation-delay:-{{ $i * 0.7 }}s"><i style="height:{{ $len }}px"></i><b class="{{ $cls }}" style="--c:{{ $c1 }};--c2:{{ $c2 }};width:{{ $size }}px;height:{{ $size }}px"></b></div>
            @endforeach
        </div>
        <div class="greet"><span>Merry Christmas</span><small>from {{ $company }}</small></div>
    </div>

    <div class="lvl lvl3">
        <div class="shoot"></div>
        <div class="sleigh" aria-hidden="true">
            <div class="trail"><i style="left:12%;top:20%"></i><i style="left:38%;top:62%;animation-delay:.4s"></i><i style="left:60%;top:30%;animation-delay:.8s"></i><i style="left:82%;top:58%;animation-delay:.2s"></i></div>
            <svg viewBox="0 0 430 150" fill="none">
                @foreach ([0, 98] as $k => $dx)
                    <g transform="translate({{ $dx }} {{ $k ? 6 : 0 }})">
                        <path d="M26 52 L8 74 M30 54 L18 80" stroke="#6b4426" stroke-width="5" stroke-linecap="round"/>
                        <path d="M64 56 L86 74 L92 72 M58 58 L76 82" stroke="#6b4426" stroke-width="5" stroke-linecap="round"/>
                        <ellipse cx="46" cy="48" rx="28" ry="13" fill="#8a5a3b"/>
                        <ellipse cx="46" cy="53" rx="22" ry="7" fill="#b88458" opacity=".6"/>
                        <path d="M66 42 L82 22" stroke="#8a5a3b" stroke-width="11" stroke-linecap="round"/>
                        <ellipse cx="88" cy="20" rx="11" ry="7" fill="#8a5a3b" transform="rotate(-18 88 20)"/>
                        <circle cx="98" cy="21" r="3.6" fill="{{ $k ? '#3a2616' : '#ff3b3b' }}" @if(!$k) style="filter:drop-shadow(0 0 5px #ff3b3b)" @endif/>
                        <circle cx="86" cy="17" r="1.6" fill="#1b1209"/>
                        <path d="M80 12 L76 -4 L68 -8 M77 4 L69 3 M82 10 L88 -6 L96 -9 M85 3 L92 2" stroke="#d6b27a" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M19 44 Q12 46 14 54" stroke="#8a5a3b" stroke-width="5" stroke-linecap="round"/>
                    </g>
                @endforeach
                <path d="M118 62 Q170 58 214 70 M200 50 Q206 56 214 70" stroke="#f3bb35" stroke-width="1.6" fill="none"/>
                <path d="M204 70 L304 70 Q308 92 292 100 L216 100 Q202 90 204 70Z" fill="#cc1624"/>
                <path d="M204 70 L304 70 Q304 78 302 84 L206 84 Q204 78 204 70Z" fill="#e63946"/>
                <path d="M210 90 L298 90" stroke="#f6d27a" stroke-width="2.5" stroke-linecap="round"/>
                <path d="M304 70 Q324 66 322 46" stroke="#f3bb35" stroke-width="4.5" stroke-linecap="round"/>
                <path d="M198 112 Q198 120 214 120 L292 120 Q316 120 322 96" stroke="#f3bb35" stroke-width="4" stroke-linecap="round"/>
                <path d="M222 100 L222 118 M280 100 L280 118" stroke="#f3bb35" stroke-width="3"/>
                <circle cx="226" cy="62" r="19" fill="#9a6a3c"/><path d="M214 50 Q226 42 238 50" stroke="#caa06a" stroke-width="2" fill="none"/><path d="M220 46 L232 46" stroke="#f6d27a" stroke-width="3" stroke-linecap="round"/>
                <path d="M250 74 L252 50 Q262 40 272 50 L274 74Z" fill="#e63946"/>
                <circle cx="262" cy="42" r="9" fill="#f6cfa8"/>
                <path d="M254 46 Q262 62 270 46 Q268 58 262 60 Q256 58 254 46Z" fill="#fff"/>
                <path d="M253 40 Q262 20 274 36 L271 41 Q262 37 253 40Z" fill="#e63946"/>
                <circle cx="276" cy="34" r="4" fill="#fff"/><rect x="252" y="39" width="20" height="4" rx="2" fill="#fff"/>
            </svg>
        </div>
        <div class="count" id="count"></div>
        <div class="gifts l">
            @foreach ([['#e5322d', '#ffd36a'], ['#2563eb', '#fff'], ['#16a34a', '#ffd36a']] as [$c, $r])
                <svg class="gift" viewBox="0 0 64 64"><rect x="8" y="28" width="48" height="33" rx="4" fill="{{ $c }}"/><rect x="8" y="28" width="48" height="9" rx="3" fill="#000" opacity=".12"/><rect x="28" y="28" width="8" height="33" fill="{{ $r }}"/><rect x="4" y="21" width="56" height="12" rx="3" fill="{{ $c }}"/><rect x="4" y="21" width="56" height="5" rx="2.5" fill="#fff" opacity=".24"/><rect x="28" y="21" width="8" height="12" fill="{{ $r }}"/><path d="M32 21 C20 3 6 12 18 21Z M32 21 C44 3 58 12 46 21Z" fill="{{ $r }}"/><circle cx="32" cy="21" r="4.2" fill="{{ $r }}" stroke="#0002"/></svg>
            @endforeach
        </div>
        <div class="gifts r">
            @foreach ([['#7c3aed', '#ffd36a'], ['#e5322d', '#fff']] as [$c, $r])
                <svg class="gift" viewBox="0 0 64 64"><rect x="8" y="28" width="48" height="33" rx="4" fill="{{ $c }}"/><rect x="8" y="28" width="48" height="9" rx="3" fill="#000" opacity=".12"/><rect x="28" y="28" width="8" height="33" fill="{{ $r }}"/><rect x="4" y="21" width="56" height="12" rx="3" fill="{{ $c }}"/><rect x="4" y="21" width="56" height="5" rx="2.5" fill="#fff" opacity=".24"/><rect x="28" y="21" width="8" height="12" fill="{{ $r }}"/><path d="M32 21 C20 3 6 12 18 21Z M32 21 C44 3 58 12 46 21Z" fill="{{ $r }}"/><circle cx="32" cy="21" r="4.2" fill="{{ $r }}" stroke="#0002"/></svg>
            @endforeach
        </div>
    </div>
</div>

<aside class="bar" id="bar">
    @if ($offer->status === 'accepted' || $offer->status === 'declined')
        <div class="bar-main"><div class="done">
            @if ($offer->status === 'accepted')
                <span class="ok"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M5 12.5l4.5 4.5L19 7.5" stroke="#fff" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                <span>{{ $offer->paid_at ? 'Payment received - thank you! We will decorate your website shortly.' : "Thank you! We'll be in touch shortly to get your website decorated." }}</span>
            @else
                <span>Thanks for letting us know. Merry Christmas! 🎄</span>
            @endif
        </div></div>
    @else
        @if (request('paid') && ! $offer->paid_at)
            <div class="pkbar"><span style="background:rgba(10,16,34,.9);padding:8px 14px;border-radius:999px">Your payment is being confirmed. Please refresh this page in a few seconds.</span></div>
        @endif
        <div class="pkbar" id="pkbar">
            <span>See how each package looks on your site:</span>
            @foreach (config('christmas.packages') as $key => $pk)
                <button type="button" data-key="{{ $key }}" data-level="{{ $pk['level'] }}" data-price="{{ $pk['price'] }}" data-name="{{ $pk['name'] }}" class="{{ $key === $offer->package ? 'on' : '' }}">{{ $pk['name'] }}<small>LKR {{ number_format($pk['price']) }}</small></button>
            @endforeach
        </div>
        <div class="panel" id="more"><div><div class="panel-in">
            @if ($offer->message)<q>{{ $offer->message }}</q>@endif
            <ul class="feats">
                @foreach ($package['features'] as $feature)
                    <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="11" fill="#1f9d57" opacity=".25"/><path d="M7 12.5l3.2 3.2L17 9" stroke="#4ade80" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg><span>{{ $feature }}</span></li>
                @endforeach
            </ul>
            @if (! $embed)<a href="{{ $offer->website_url }}" target="_blank" rel="noopener">Open your real website ↗</a>@endif
        </div></div></div>

        <div class="bar-main" id="barMain">
            <div class="who">
                <span class="emblem"><svg width="26" height="26" viewBox="0 0 24 24"><path d="M12 2l1.7 3.7 4 .5-3 2.7.9 4L12 11l-3.6 1.9.9-4-3-2.7 4-.5z" fill="url(#gGold)"/><path d="M12 11l7 9H5z" fill="#34d399"/><path d="M12 15l5 6H7z" fill="#10b981"/></svg></span>
                <div style="min-width:0">
                    <div class="kick"><span>{{ $offer->customerChooses() ? 'Choose your package' : $package['name'].' package' }}</span><span class="stars">{{ str_repeat('★', (int) $package['level']) }}</span></div>
                    <h2>{{ $company }}</h2>
                    <p>{{ $package['tagline'] }}@if($offer->valid_until) · valid until {{ $offer->valid_until->format('d M Y') }}@endif</p>
                </div>
            </div>
            <div class="price"><div class="amt"><small>{{ $offer->customerChooses() ? 'from LKR' : 'LKR' }}</small>{{ number_format($offer->displayPrice(), 0) }}</div><div class="once">one-time price</div></div>
            <div class="act">
                <button class="sw" id="toggle" type="button" role="switch" aria-checked="true"><i></i><span>Decorations</span></button>
                <button class="icon" id="info" type="button" aria-label="What's included" aria-expanded="false" title="What's included"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M6 15l6-6 6 6" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
                <button class="btn-yes" id="yes" type="button">Yes, decorate my site</button>
                <button class="btn-no" id="no" type="button">Not now</button>
            </div>
        </div>
    @endif
</aside>

@if (! in_array($offer->status, ['accepted', 'declined'], true))
@php
    $packages = config('christmas.packages');
    $pkPrices = collect($packages)->map(fn ($p, $k) => $k === $offer->package && (float) $offer->price > 0 ? (float) $offer->price : (float) $p['price']);
@endphp
<div class="ord" id="ord" role="dialog" aria-modal="true" aria-labelledby="ordT">
    <form class="ord-box" id="ordForm" autocomplete="on">
        <button type="button" class="ord-x" id="ordX" aria-label="Close">&times;</button>
        <h3 id="ordT">Choose your package &amp; place your order</h3>
        <p class="sub">Pick the level of decoration - the preview behind updates instantly. We'll raise your invoice right away.</p>
        <div class="pk">
            @foreach ($packages as $key => $pk)
                <label>
                    <input type="radio" name="package" required value="{{ $key }}" data-level="{{ $pk['level'] }}" data-price="{{ $pkPrices[$key] }}" @checked($key === $offer->package)>
                    <b>{{ $pk['name'] }} {{ str_repeat('★', (int) $pk['level']) }}</b>
                    <div class="pp">LKR {{ number_format($pkPrices[$key], 0) }}</div>
                    <small>{{ $pk['tagline'] }}</small>
                    <ul>@foreach (array_slice($pk['features'], 0, 4) as $f)<li>{{ $f }}</li>@endforeach</ul>
                </label>
            @endforeach
        </div>
        <div class="ord-f">
            <div><label for="oPhone">Your phone *</label><input id="oPhone" name="phone" required value="{{ $offer->customer?->phone }}"></div>
            <div><label for="oEmail">Email</label><input id="oEmail" name="email" type="email" value="{{ $offer->customer?->email }}"></div>
            <textarea name="note" placeholder="Anything we should know? (optional)"></textarea>
        </div>
        <div class="pay">
            <label><input type="radio" name="payment_method" value="card" checked><b>Pay now by card</b>Visa, Master, Amex, eZ Cash, Genie and more - secure PayHere checkout</label>
            <label><input type="radio" name="payment_method" value="bank"><b>Bank deposit</b>Transfer to our account and upload the slip</label>
        </div>
        <div class="slipbox" id="slipBox">
            @if ($bank = app(\App\Services\ChristmasOrderService::class)->bankDetails())
                <div class="bank">@foreach ($bank as $k => $v)<div><span>{{ $k }}</span><b>{{ $v }}</b></div>@endforeach</div>
            @endif
            <label for="oSlip" style="margin-top:8px;display:block">Upload your deposit slip (optional, JPG/PNG/PDF)</label>
            <input id="oSlip" name="slip" type="file" accept=".jpg,.jpeg,.png,.pdf">
        </div>
        <div class="ord-err" id="ordErr"></div>
        <button class="ord-go" id="ordGo" type="submit">Continue</button>
    </form>
</div>
@endif

<script>
(() => {
    const xmas = document.getElementById('xmas');
    const bar = document.getElementById('bar');
    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const dpr = Math.min(window.devicePixelRatio || 1, 2);

    /* ---------- string lights on a sagging wire ---------- */
    const lights = document.getElementById('lights');
    const palette = ['#ff4d4d', '#ffc83d', '#4ade80', '#60a5fa', '#f472b6'];
    const buildLights = () => {
        lights.innerHTML = '';
        const w = innerWidth, seg = Math.max(190, Math.min(300, w / 5)), n = Math.ceil(w / seg), sag = w < 700 ? 18 : 26, y0 = 3;
        let d = `M0 ${y0}`, html = '', k = 0;
        for (let i = 0; i < n; i++) {
            const x0 = i * seg, x1 = (i + 1) * seg;
            d += ` Q${(x0 + x1) / 2} ${y0 + sag * 2} ${x1} ${y0}`;
            const count = Math.round(seg / 34);
            for (let j = 1; j < count; j++) {
                const t = j / count, x = x0 + t * seg, y = y0 + 4 * sag * t * (1 - t);
                const c = palette[k % palette.length];
                html += `<i class="bulb" style="left:${x.toFixed(1)}px;top:${(y + 1).toFixed(1)}px;--c:${c};animation-delay:${((k * 0.37) % 2.6).toFixed(2)}s"></i>`;
                k++;
            }
        }
        lights.innerHTML = `<svg viewBox="0 0 ${w} 78" preserveAspectRatio="none"><path d="${d}" stroke="#1a2a22" stroke-width="2" fill="none"/></svg>` + html;
    };
    buildLights(); addEventListener('resize', buildLights);

    /* ---------- sparkles on the snow ---------- */
    const hill = document.getElementById('hillFront');
    for (let i = 0; i < 26; i++) {
        const s = document.createElement('i');
        s.className = 'sp';
        s.style.cssText = `left:${Math.random() * 100}%;bottom:${8 + Math.random() * 62}%;animation-delay:${(Math.random() * 3).toFixed(2)}s;transform:scale(${(0.6 + Math.random()).toFixed(2)})`;
        hill.appendChild(s);
    }

    /* ---------- depth snowfall with wind ---------- */
    const canvas = document.getElementById('snow'), ctx = canvas.getContext('2d');
    const sprite = (r, a, glow) => {
        const d = Math.ceil(r * 2 + glow * 2 + 6), c = document.createElement('canvas');
        c.width = c.height = d * dpr;
        const x = c.getContext('2d'); x.scale(dpr, dpr);
        x.shadowColor = 'rgba(150,190,245,.95)'; x.shadowBlur = glow;
        x.beginPath(); x.arc(d / 2, d / 2, r, 0, 6.2832); x.fillStyle = `rgba(255,255,255,${a})`; x.fill();
        x.shadowBlur = 0; x.lineWidth = .8; x.strokeStyle = 'rgba(105,145,205,.5)'; x.stroke();
        return {c, d};
    };
    const layers = [
        {sp: sprite(1.3, .65, 2), speed: [.35, .7], count: .55, sway: .25},
        {sp: sprite(2.3, .88, 4), speed: [.8, 1.3], count: .32, sway: .45},
        {sp: sprite(4, .95, 7), speed: [1.7, 2.5], count: .1, sway: .8},
    ];
    let flakes = [];
    const spawn = (L, anywhere) => ({L, x: Math.random() * innerWidth, y: anywhere ? Math.random() * innerHeight : -12, v: L.speed[0] + Math.random() * (L.speed[1] - L.speed[0]), p: Math.random() * 6.28});
    const sizeCanvas = () => {
        canvas.width = innerWidth * dpr; canvas.height = innerHeight * dpr;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        const total = Math.min(190, Math.floor(innerWidth / 7));
        flakes = layers.flatMap(L => Array.from({length: Math.round(total * L.count)}, () => spawn(L, true)));
    };
    sizeCanvas(); addEventListener('resize', sizeCanvas);
    (function tick(now) {
        if (!xmas.classList.contains('off')) {
            ctx.clearRect(0, 0, innerWidth, innerHeight);
            const wind = Math.sin(now / 4200) * .7 + .25;
            for (const f of flakes) {
                ctx.drawImage(f.L.sp.c, f.x - f.L.sp.d / 2, f.y - f.L.sp.d / 2, f.L.sp.d, f.L.sp.d);
                if (reduce) continue;
                f.p += .012; f.y += f.v; f.x += wind * f.v * .9 + Math.sin(f.p) * f.L.sway;
                if (f.y > innerHeight + 12 || f.x > innerWidth + 20 || f.x < -20) Object.assign(f, spawn(f.L, false), f.x > innerWidth + 20 ? {x: -10} : f.x < -20 ? {x: innerWidth + 10} : {});
            }
        }
        requestAnimationFrame(tick);
    })(0);

    /* ---------- holly & pine corner clusters (Festive+) ---------- */
    const hl = document.getElementById('hollyL'), hr = document.getElementById('hollyR');
    if (hl && hr) {
        let seed = 7;
        const rnd = () => { seed = (seed * 16807) % 2147483647; return (seed - 1) / 2147483646; };
        const bez = (p, t) => { const u = 1 - t; return [u * u * p[0][0] + 2 * u * t * p[1][0] + t * t * p[2][0], u * u * p[0][1] + 2 * u * t * p[1][1] + t * t * p[2][1]]; };
        const dbz = (p, t) => { const u = 1 - t; return [2 * u * (p[1][0] - p[0][0]) + 2 * t * (p[2][0] - p[1][0]), 2 * u * (p[1][1] - p[0][1]) + 2 * t * (p[2][1] - p[1][1])]; };
        const greens = ['#0f4d31', '#15683f', '#1c8450', '#2aa066'];
        const f1 = v => v.toFixed(1);
        const sprig = (p, n, w) => {
            let o = `<path d="M${p[0]} Q${p[1]} ${p[2]}" stroke="#4a301c" stroke-width="3.2" fill="none" stroke-linecap="round"/>`;
            for (let i = 1; i <= n; i++) {
                const t = i / n, [x, y] = bez(p, t), [dx, dy] = dbz(p, t), a = Math.atan2(dy, dx), L = w * (1.25 - t * .75);
                for (const s of [-1, 1]) {
                    const aa = a + s * (.75 + rnd() * .4);
                    o += `<path d="M${f1(x)} ${f1(y)} L${f1(x + Math.cos(aa) * L)} ${f1(y + Math.sin(aa) * L)}" stroke="${greens[(rnd() * 4) | 0]}" stroke-width="2.7" stroke-linecap="round"/>`;
                }
                if (i % 3 === 0) o += `<circle cx="${f1(x + rnd() * 8 - 4)}" cy="${f1(y - 4 - rnd() * 7)}" r="${f1(1.5 + rnd() * 1.7)}" fill="#fff" opacity=".92"/>`;
            }
            return o;
        };
        const leaf = (x, y, rot, s) => `<g transform="translate(${f1(x)} ${f1(y)}) rotate(${f1(rot)}) scale(${s})"><path d="M0 0 Q4 -9 10 -7 Q12 -14 20 -12 Q24 -18 30 -10 Q40 -6 44 0 Q40 6 30 10 Q24 18 20 12 Q12 14 10 7 Q4 9 0 0Z" fill="#1d7a49" stroke="#0e4a2c" stroke-width=".8"/><path d="M2 0 L40 0" stroke="#4fbf84" stroke-width="1"/></g>`;
        const berry = (x, y, r) => `<circle cx="${f1(x)}" cy="${f1(y)}" r="${r}" fill="#d8212b" stroke="#8c0d16" stroke-width=".8"/><circle cx="${f1(x - r * .3)}" cy="${f1(y - r * .35)}" r="${f1(r * .32)}" fill="#fff" opacity=".75"/>`;
        const bell = (x, y, delay) => `<g transform="translate(${x} ${y})"><g class="bell" style="animation-delay:${delay}s"><path d="M0 0 V12" stroke="#c9a24a" stroke-width="1.4"/><path d="M-11 36 Q-11 15 0 12 Q11 15 11 36 L14 40 L-14 40Z" fill="url(#gGold)" stroke="#a87614" stroke-width=".8"/><circle cy="42" r="3.4" fill="#a87614"/><path d="M-6 30 Q-6 20 -2 17" stroke="#fff" stroke-opacity=".7" stroke-width="1.6" fill="none" stroke-linecap="round"/></g></g>`;
        const bow = (x, y) => `<g transform="translate(${x} ${y})"><path d="M-4 6 L-22 46 L-9 40 L-2 52 L4 10Z" fill="#a60f1b"/><path d="M4 6 L24 44 L11 40 L4 52Z" fill="#c9161f"/><path d="M0 0 C-32 -28 -48 4 -20 15Z" fill="#e5252f"/><path d="M0 0 C32 -28 48 4 20 15Z" fill="#e5252f"/><path d="M-4 0 C-24 -18 -34 2 -18 10" stroke="#ff8088" stroke-width="1.4" fill="none"/><path d="M4 0 C24 -18 34 2 18 10" stroke="#ff8088" stroke-width="1.4" fill="none"/><circle r="7.5" fill="#ff4650"/><circle cx="-2" cy="-2" r="2.4" fill="#fff" opacity=".55"/></g>`;
        const cone = (x, y, rot) => { let o = `<g transform="translate(${f1(x)} ${f1(y)}) rotate(${rot})"><ellipse rx="11" ry="17" fill="#5e3a1f"/>`; for (let r = -3; r <= 3; r++) for (let c = -1; c <= 1; c++) o += `<path d="M${c * 6 - 4} ${r * 4.4 + 2} Q${c * 6} ${r * 4.4 - 3} ${c * 6 + 4} ${r * 4.4 + 2}" stroke="#a8743f" stroke-width="1.6" fill="none"/>`; return o + `<path d="M-3 -14 Q0 -22 3 -14" fill="#fff" opacity=".9"/></g>`; };
        const corner = s => {
            seed = s;
            const S = [[[-20, 4], [170, 72], [345, 24]], [[-10, -6], [120, 86], [250, 160]], [[2, -18], [56, 120], [34, 240]], [[-10, 16], [90, 46], [190, 20]]];
            let o = '';
            S.forEach((p, i) => o += sprig(p, [34, 28, 26, 22][i], [17, 16, 15, 13][i]));
            const at = (i, t, off) => { const [x, y] = bez(S[i], t), [dx, dy] = dbz(S[i], t), a = Math.atan2(dy, dx) * 57.3; return [x, y, a + off]; };
            [[0, .2, 38], [0, .26, -30], [0, .56, 42], [0, .62, -28], [0, .86, 35], [1, .5, 40], [1, .56, -32], [1, .82, 30], [2, .5, 38], [2, .56, -34], [2, .8, 30]].forEach(([i, t, off]) => { const [x, y, a] = at(i, t, off); o += leaf(x, y, a, .82 + rnd() * .3); });
            [[0, .2], [0, .58], [1, .52], [2, .52]].forEach(([i, t]) => { const [x, y] = bez(S[i], t); o += berry(x + 2, y + 5, 5.6) + berry(x + 11, y, 5.2) + berry(x + 7, y + 11, 5.2); });
            const [cx, cy, ca] = at(1, .7, 0); o += cone(cx, cy, ca * .3 + 20);
            [[0, .4, '#ffc83d'], [0, .74, '#ff5a5a'], [2, .38, '#60a5fa'], [2, .72, '#4ade80'], [3, .55, '#f472b6'], [1, .3, '#ffc83d']].forEach(([i, t, c], k) => { const [x, y] = bez(S[i], t); o += `<circle cx="${f1(x)}" cy="${f1(y + 3)}" r="11" fill="${c}" opacity=".26" class="fl" style="animation-delay:${k * .35}s"/><circle cx="${f1(x)}" cy="${f1(y + 3)}" r="4" fill="${c}" class="fl" style="animation-delay:${k * .35}s"/>`; });
            o += bow(76, 62) + bell(52, 96, 0) + bell(106, 100, -.8);
            return `<svg viewBox="-10 -14 370 270" aria-hidden="true">${o}</svg>`;
        };
        hl.innerHTML = corner(7); hr.innerHTML = corner(19);
    }

    /* ---------- Christmas countdown (Magic) ---------- */
    const count = document.getElementById('count');
    if (count) {
        const pad = n => String(n).padStart(2, '0');
        const upd = () => {
            const now = new Date();
            if (now.getMonth() === 11 && now.getDate() === 25) { count.className = 'count day'; count.textContent = "🎅 It's Christmas Day!"; return; }
            let t = new Date(now.getFullYear(), 11, 25);
            if (t < now) t = new Date(now.getFullYear() + 1, 11, 25);
            let s = Math.floor((t - now) / 1000);
            const d = Math.floor(s / 86400); s %= 86400;
            const h = Math.floor(s / 3600); s %= 3600;
            count.innerHTML = `<span class="lbl">Santa<br>arrives in</span>` + [[d, 'days'], [pad(h), 'hrs'], [pad(Math.floor(s / 60)), 'min'], [pad(s % 60), 'sec']].map(([v, l]) => `<div class="c"><b>${v}</b><small>${l}</small></div>`).join('');
        };
        upd(); setInterval(upd, 1000);
    }

    /* ---------- bar controls ---------- */
    const greet = xmas.querySelector('.greet');
    const toggle = document.getElementById('toggle');
    toggle?.addEventListener('click', () => {
        const off = xmas.classList.toggle('off');
        toggle.classList.toggle('off', off);
        toggle.setAttribute('aria-checked', String(!off));
        toggle.querySelector('span').textContent = off ? 'Decorations off' : 'Decorations';
        if (!off && greet) { greet.style.animation = 'none'; void greet.offsetWidth; greet.style.animation = ''; }
    });
    const info = document.getElementById('info'), more = document.getElementById('more');
    info?.addEventListener('click', () => {
        const open = more.classList.toggle('show');
        info.classList.toggle('open', open);
        info.setAttribute('aria-expanded', String(open));
    });

    const burst = () => {
        const cols = ['#ff4d57', '#ffc83d', '#4ade80', '#60a5fa', '#fff', '#f472b6'];
        for (let i = 0; i < 46; i++) {
            const c = document.createElement('i');
            c.className = 'confetti';
            c.style.background = cols[i % cols.length];
            document.body.appendChild(c);
            const a = -Math.PI / 2 + (Math.random() - .5) * 1.7, v = 240 + Math.random() * 320;
            c.animate([
                {transform: 'translate(0,0) rotate(0)', opacity: 1},
                {transform: `translate(${Math.cos(a) * v}px,${Math.sin(a) * v + 260}px) rotate(${Math.random() * 720}deg)`, opacity: 0},
            ], {duration: 1400 + Math.random() * 900, easing: 'cubic-bezier(.2,.7,.3,1)'}).onfinish = () => c.remove();
        }
    };
    const respond = async choice => {
        try {
            await fetch(@json(route('christmas.respond', $offer->token)), {
                method: 'POST',
                headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content},
                body: JSON.stringify({choice}),
            });
        } catch (e) { /* the team still sees the view; they can follow up */ }
        const ok = '<span class="ok"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M5 12.5l4.5 4.5L19 7.5" stroke="#fff" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>';
        bar.innerHTML = '<div class="bar-main"><div class="done">' + (choice === 'accept'
            ? ok + "<span>Thank you! We'll be in touch shortly to get your website decorated.</span>"
            : '<span>Thanks for letting us know. Merry Christmas! 🎄</span>') + '</div></div>';
        if (choice === 'accept' && !reduce) burst();
    };
    const ord = document.getElementById('ord'), ordForm = document.getElementById('ordForm');
    const isSample = @json(! $offer->exists);
    const fmt = n => Number(n).toLocaleString('en-US', {maximumFractionDigits: 0});
    const picked = () => ordForm.querySelector('input[name=package]:checked');
    const refreshGo = () => {
        const p = picked(); if (!p) return;
        xmas.dataset.level = p.dataset.level;
        const card = ordForm.querySelector('input[name=payment_method]:checked').value === 'card';
        document.getElementById('slipBox').classList.toggle('show', !card);
        document.getElementById('ordGo').textContent = (card ? 'Pay by card · LKR ' : 'Place order · LKR ') + fmt(p.dataset.price);
        document.querySelectorAll('#pkbar button').forEach(b => b.classList.toggle('on', b.dataset.key === p.value));
    };
    document.querySelectorAll('#pkbar button').forEach(b => b.addEventListener('click', () => {
        xmas.dataset.level = b.dataset.level;
        document.querySelectorAll('#pkbar button').forEach(x => x.classList.toggle('on', x === b));
        const r = ordForm.querySelector(`input[name=package][value="${b.dataset.key}"]`); if (r) r.checked = true;
        const amt = document.querySelector('.price .amt'); if (amt) amt.innerHTML = '<small>LKR</small>' + fmt(b.dataset.price);
        const kick = document.querySelector('.kick span'); if (kick) kick.textContent = b.dataset.name + ' package';
    }));
    const closeOrd = () => { ord.classList.remove('show'); xmas.dataset.level = picked()?.dataset.level || xmas.dataset.level; };
    document.getElementById('yes')?.addEventListener('click', () => { ord.classList.add('show'); refreshGo(); });
    document.getElementById('ordX')?.addEventListener('click', closeOrd);
    ord?.addEventListener('click', e => { if (e.target === ord) closeOrd(); });
    ordForm?.addEventListener('change', refreshGo);
    ordForm?.addEventListener('submit', async e => {
        e.preventDefault();
        const go = document.getElementById('ordGo'), err = document.getElementById('ordErr');
        err.textContent = ''; go.disabled = true;
        const p = picked();
        let order;
        try {
            if (isSample) {
                if (ordForm.querySelector('input[name=payment_method]:checked').value === 'card') { err.textContent = 'Sample page: card checkout is skipped here.'; go.disabled = false; return; }
                order = {package: p.closest('label').querySelector('b').textContent.replace(/★/g, '').trim(), amount: fmt(p.dataset.price), invoice: 'INV-SAMPLE', bank: {}};
            } else {
                const res = await fetch(@json(route('christmas.order', $offer->token)), {
                    method: 'POST',
                    headers: {'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content},
                    body: new FormData(ordForm),
                });
                const json = await res.json();
                if (!res.ok) throw new Error(Object.values(json.errors || {}).flat()[0] || json.message || 'Could not place the order.');
                order = json.order;
                if (order.payhere) {
                    const f = document.createElement('form');
                    f.method = 'POST'; f.action = order.payhere.url;
                    Object.entries(order.payhere.fields).forEach(([k, v]) => { const i = document.createElement('input'); i.type = 'hidden'; i.name = k; i.value = v; f.appendChild(i); });
                    document.body.appendChild(f); f.submit();
                    go.textContent = 'Redirecting to secure payment...';
                    return;
                }
            }
        } catch (ex) {
            err.textContent = ex.message; go.disabled = false; return;
        }
        ord.classList.remove('show');
        const ok = '<span class="ok"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M5 12.5l4.5 4.5L19 7.5" stroke="#fff" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>';
        const bank = Object.entries(order.bank || {}).map(([k, v]) => `<div><span>${k}</span><b>${v}</b></div>`).join('');
        bar.innerHTML = '<div class="bar-main"><div class="done" style="flex-wrap:wrap">' + ok
            + `<span>Order placed! ${order.package} package · LKR ${order.amount} · invoice ${order.invoice}. We'll contact you shortly to get your website decorated.</span>`
            + (bank ? `<div class="bank" style="flex-basis:100%"><div style="color:#ffd36a">Pay by bank transfer (use the invoice number as reference):</div>${bank}</div>` : '')
            + '</div></div>';
        if (!reduce) burst();
    });
    document.getElementById('no')?.addEventListener('click', () => respond('decline'));
})();
</script>
</body>
</html>
