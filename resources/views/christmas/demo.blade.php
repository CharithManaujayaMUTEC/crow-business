<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex,nofollow">
    <title>Christmas preview for {{ $company }}</title>
    <style>
        *{box-sizing:border-box}
        html,body{margin:0;height:100%;font-family:'Segoe UI',system-ui,-apple-system,Arial,sans-serif;background:#fff;overflow:hidden}
        /* ---- the customer's site (or a sample) ---- */
        .site{position:fixed;inset:0;border:0;width:100%;height:100%;background:#fff}
        .sample{position:fixed;inset:0;overflow:auto;background:linear-gradient(180deg,#f4f7fb,#fff);color:#1f2a3a}
        .sample nav{display:flex;align-items:center;justify-content:space-between;padding:20px 6vw;background:#fff;box-shadow:0 2px 14px #0001}
        .sample nav b{font-size:22px}.sample nav span{display:flex;gap:26px;color:#5d6b82;font-size:15px}
        .sample header{padding:110px 6vw 90px;max-width:900px}
        .sample h1{font-size:clamp(34px,6vw,64px);line-height:1.05;margin:0 0 18px}
        .sample p{font-size:18px;color:#5d6b82;max-width:560px;line-height:1.6}
        .sample .btn{display:inline-block;margin-top:14px;background:#2563eb;color:#fff;padding:14px 28px;border-radius:10px;font-weight:600}
        .sample .cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px;padding:0 6vw 120px}
        .sample .cards div{background:#fff;border-radius:16px;padding:28px;box-shadow:0 8px 30px #0001;height:150px}
        .note-sample{position:fixed;top:64px;left:50%;transform:translateX(-50%);z-index:60;background:#0b1f17cc;color:#cfe8da;font-size:12px;padding:6px 14px;border-radius:999px;backdrop-filter:blur(6px)}

        /* ---- Christmas layer ---- */
        #xmas{position:fixed;inset:0;z-index:50;pointer-events:none;transition:opacity .5s}
        #xmas.off{opacity:0}
        #snow{position:absolute;inset:0;width:100%;height:100%}
        .lights{position:absolute;top:0;left:0;right:0;height:60px}
        .lights svg{position:absolute;inset:0;width:100%;height:100%;overflow:visible}
        .bulb{position:absolute;width:12px;height:18px;border-radius:50% 50% 55% 55%;transform-origin:top center;animation:twinkle 1.6s ease-in-out infinite}
        .bulb:before{content:"";position:absolute;top:-5px;left:3px;width:6px;height:6px;background:#334;border-radius:2px}
        @keyframes twinkle{0%,100%{opacity:1;filter:brightness(1.25) drop-shadow(0 0 8px currentColor)}50%{opacity:.35;filter:brightness(.7)}}
        .garland{position:absolute;top:0;width:min(46vw,520px);height:auto}
        .garland.l{left:-10px}.garland.r{right:-10px;transform:scaleX(-1)}
        .ornaments{position:absolute;top:0;left:0;right:0}
        .orn{position:absolute;top:0;transform-origin:top center;animation:swing 3.6s ease-in-out infinite;display:flex;flex-direction:column;align-items:center}
        .orn i{display:block;width:1px;background:#d9c68a}
        .orn b{display:block;border-radius:50%;box-shadow:inset -6px -8px 14px #0005,inset 5px 6px 10px #fff7,0 6px 14px #0004}
        @keyframes swing{0%,100%{transform:rotate(5deg)}50%{transform:rotate(-5deg)}}
        .hat{position:absolute;top:34px;left:6px;width:clamp(86px,11vw,150px);transform:rotate(-14deg);filter:drop-shadow(0 8px 10px #0004)}
        .greeting{position:absolute;top:74px;left:50%;transform:translateX(-50%);white-space:nowrap;padding:10px 28px;border-radius:999px;color:#fff;font-weight:700;font-size:clamp(14px,2.2vw,20px);letter-spacing:.02em;background:linear-gradient(90deg,#b3121e,#e5322d,#b3121e);box-shadow:0 10px 26px #0006,inset 0 0 0 2px #ffd36a;animation:greet 7s ease-in-out infinite}
        @keyframes greet{0%,6%{opacity:0;transform:translate(-50%,-16px)}12%,88%{opacity:1;transform:translate(-50%,0)}96%,100%{opacity:0;transform:translate(-50%,-16px)}}
        .sleigh{position:absolute;top:18%;left:-200px;font-size:54px;white-space:nowrap;animation:fly 16s linear infinite;filter:drop-shadow(0 10px 10px #0003)}
        .sleigh:after{content:"✨ ✨ ✨";font-size:18px;margin-left:8px;opacity:.8}
        @keyframes fly{0%{transform:translate(0,30px) rotate(-4deg)}50%{transform:translate(55vw,-30px) rotate(3deg)}100%{transform:translate(115vw,20px) rotate(-3deg)}}
        .gifts{position:absolute;bottom:92px;left:14px;font-size:clamp(30px,5vw,52px);display:flex;gap:6px}
        .gifts span{animation:hop 2.2s ease-in-out infinite;display:inline-block}.gifts span:nth-child(2){animation-delay:.3s}.gifts span:nth-child(3){animation-delay:.6s}
        @keyframes hop{0%,60%,100%{transform:translateY(0)}30%{transform:translateY(-16px) rotate(-6deg)}}
        .ribbon{position:absolute;top:104px;right:0;background:#0b1f17ee;color:#ffe08a;font-weight:700;font-size:13px;padding:8px 16px 8px 22px;border-radius:999px 0 0 999px;box-shadow:0 8px 20px #0005;border:1px solid #f5c51855}

        /* ---- decision bar ---- */
        .bar{position:fixed;left:50%;bottom:14px;transform:translateX(-50%);z-index:80;width:min(980px,calc(100vw - 20px));color:#fff;border-radius:22px;background:linear-gradient(135deg,#0f3d2cf2,#0b1f17f2);backdrop-filter:blur(14px);border:1px solid #2c6b50;box-shadow:0 24px 60px #0008;padding:14px 18px;display:grid;grid-template-columns:1fr auto;gap:14px;align-items:center}
        .bar h2{margin:0;font-size:16px}.bar h2 em{font-style:normal;color:#f5c518}
        .bar p{margin:3px 0 0;font-size:12.5px;color:#a8cdb9}
        .price{font-size:22px;font-weight:800;color:#fff;white-space:nowrap}.price small{display:block;font-size:11px;font-weight:500;color:#a8cdb9}
        .actions{display:flex;align-items:center;gap:10px;flex-wrap:wrap;justify-content:flex-end}
        button{font:inherit;cursor:pointer;border:0}
        .btn-yes{background:linear-gradient(135deg,#e5322d,#b3121e);color:#fff;font-weight:700;padding:12px 22px;border-radius:999px;box-shadow:0 8px 20px #b3121e66;transition:transform .15s}
        .btn-yes:hover{transform:translateY(-2px)}
        .btn-ghost{background:#ffffff14;color:#e8f5ee;padding:11px 16px;border-radius:999px;border:1px solid #ffffff2b;font-size:13px}
        .btn-ghost:hover{background:#ffffff24}
        .toggle{display:inline-flex;align-items:center;gap:8px}
        .toggle i{width:34px;height:20px;border-radius:99px;background:#e5322d;position:relative;transition:.2s}
        .toggle i:after{content:"";position:absolute;top:2px;left:16px;width:16px;height:16px;border-radius:50%;background:#fff;transition:.2s}
        .toggle.off i{background:#5a6b63}.toggle.off i:after{left:2px}
        .more{grid-column:1/-1;display:none;border-top:1px solid #2c6b50;padding-top:10px;font-size:13px;color:#cfe8da}
        .more ul{margin:6px 0 0;padding:0;list-style:none;display:flex;flex-wrap:wrap;gap:6px 18px}.more li:before{content:"🎄 "}
        .more.show{display:block}
        .done{grid-column:1/-1;text-align:center;font-weight:600;padding:6px}
        .tiny{position:fixed;right:12px;top:68px;z-index:70;font-size:12px;color:#fff;background:#0b1f17cc;border-radius:99px;padding:6px 12px;border:1px solid #2c6b50;text-decoration:none;pointer-events:auto;backdrop-filter:blur(6px)}
        @media(max-width:700px){.bar{grid-template-columns:1fr}.actions{justify-content:stretch}.actions>*{flex:1}.ribbon{display:none}}
        @media(prefers-reduced-motion:reduce){.bulb,.orn,.sleigh,.gifts span,.greeting{animation:none}.greeting{opacity:1}}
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

<div id="xmas" aria-hidden="true">
    <canvas id="snow"></canvas>
    <div class="lights" id="lights"></div>

    @if ($package['level'] >= 2)
        <svg class="garland l" viewBox="0 0 520 150" fill="none"><path d="M0 18 C130 70 250 70 340 26 C400 0 470 8 520 40" stroke="#14532d" stroke-width="34" stroke-linecap="round"/><path d="M0 18 C130 70 250 70 340 26 C400 0 470 8 520 40" stroke="#22803f" stroke-width="22" stroke-linecap="round" stroke-dasharray="3 9"/><circle cx="90" cy="52" r="10" fill="#e5322d"/><circle cx="190" cy="68" r="10" fill="#ffd36a"/><circle cx="290" cy="52" r="10" fill="#e5322d"/><circle cx="410" cy="10" r="9" fill="#ffd36a"/><g transform="translate(22 30)"><path d="M0 0 L26 10 L8 28Z" fill="#b3121e"/><path d="M0 0 L-22 14 L-2 30Z" fill="#e5322d"/><circle r="8" fill="#ffd36a"/></g></svg>
        <svg class="garland r" viewBox="0 0 520 150" fill="none"><path d="M0 18 C130 70 250 70 340 26 C400 0 470 8 520 40" stroke="#14532d" stroke-width="34" stroke-linecap="round"/><path d="M0 18 C130 70 250 70 340 26 C400 0 470 8 520 40" stroke="#22803f" stroke-width="22" stroke-linecap="round" stroke-dasharray="3 9"/><circle cx="110" cy="58" r="10" fill="#ffd36a"/><circle cx="220" cy="66" r="10" fill="#e5322d"/><circle cx="330" cy="30" r="10" fill="#ffd36a"/></svg>
        <div class="ornaments">
            @foreach ([[12, 70, 34, '#e5322d'], [27, 120, 40, '#ffd36a'], [43, 60, 30, '#3b82f6'], [58, 110, 38, '#e5322d'], [73, 76, 32, '#ffd36a'], [88, 130, 42, '#22a559']] as $i => [$x, $len, $size, $color])
                <div class="orn" style="left:{{ $x }}%;animation-delay:-{{ $i * 0.6 }}s"><i style="height:{{ $len }}px"></i><b style="width:{{ $size }}px;height:{{ $size }}px;background:radial-gradient(circle at 32% 30%,#fff9,{{ $color }} 45%)"></b></div>
            @endforeach
        </div>
        <svg class="hat" viewBox="0 0 160 130"><path d="M16 92 C20 40 62 8 110 18 C136 24 146 52 150 70 C120 60 80 66 16 92Z" fill="#e5322d"/><path d="M110 18 C128 20 146 40 150 70 C140 60 128 52 112 50Z" fill="#b3121e"/><rect x="4" y="86" width="150" height="34" rx="17" fill="#fff"/><circle cx="150" cy="64" r="15" fill="#fff"/></svg>
        <div class="greeting">🎅 Merry Christmas from {{ $company }}!</div>
    @endif

    @if ($package['level'] >= 3)
        <div class="sleigh">🎅🛷🦌</div>
        <div class="gifts"><span>🎁</span><span>🎁</span><span>🎁</span></div>
        <div class="ribbon">⏳ {{ $daysLeft === 0 ? "It's Christmas Day!" : $daysLeft.' '.\Illuminate\Support\Str::plural('day', $daysLeft).' to Christmas' }}</div>
    @endif
</div>

<aside class="bar" id="bar">
    @if ($offer->status === 'accepted' || $offer->status === 'declined')
        <div class="done" id="doneBox">{{ $offer->status === 'accepted' ? '🎉 Thank you! We will contact you shortly to get your website decorated.' : 'Thanks for letting us know. Merry Christmas! 🎄' }}</div>
    @else
        <div>
            <h2>🎄 {{ $company }} · <em>{{ $package['name'] }}</em> Christmas package</h2>
            <p>{{ $package['tagline'] }}@if($offer->valid_until) · offer valid until {{ $offer->valid_until->format('d M Y') }}@endif</p>
        </div>
        <div class="actions" id="actions">
            <div class="price">LKR {{ number_format((float) $offer->price, 0) }}<small>one-time</small></div>
            <button class="btn-ghost toggle" id="toggle" type="button"><i></i><span>Decorations on</span></button>
            <button class="btn-ghost" id="info" type="button">What's included</button>
            <button class="btn-yes" id="yes" type="button">Yes, decorate my site</button>
            <button class="btn-ghost" id="no" type="button">Not now</button>
        </div>
        <div class="more" id="more">
            @if ($offer->message)<div style="margin-bottom:6px;color:#fff">{{ $offer->message }}</div>@endif
            <ul>@foreach ($package['features'] as $feature)<li>{{ $feature }}</li>@endforeach</ul>
            @if (! $embed)<div style="margin-top:8px"><a style="color:#f5c518" href="{{ $offer->website_url }}" target="_blank" rel="noopener">Open your real website ↗</a></div>@endif
        </div>
    @endif
</aside>

<script>
(() => {
    const xmas = document.getElementById('xmas');
    const bar = document.getElementById('bar');

    // Light string
    const lights = document.getElementById('lights');
    const colors = ['#ff3b3b', '#ffd23f', '#3bd16f', '#4da3ff', '#ff7ad9'];
    const build = () => {
        lights.innerHTML = '';
        const w = innerWidth, count = Math.ceil(w / 38);
        const svg = `<svg viewBox="0 0 ${w} 60" preserveAspectRatio="none"><path d="${Array.from({length: count + 1}, (_, i) => `${i ? 'L' : 'M'}${i * 38} ${10 + Math.sin(i * 1.1) * 0 + (i % 2 ? 16 : 6)}`).join(' ')}" stroke="#1d3d30" stroke-width="2" fill="none"/></svg>`;
        lights.insertAdjacentHTML('beforeend', svg);
        for (let i = 0; i < count; i++) {
            const b = document.createElement('i');
            b.className = 'bulb';
            const c = colors[i % colors.length];
            b.style.cssText = `left:${i * 38 + 6}px;top:${(i % 2 ? 18 : 8)}px;background:${c};color:${c};animation-delay:${(i % 5) * .3}s`;
            lights.appendChild(b);
        }
    };
    build(); addEventListener('resize', build);

    // Snowfall
    const canvas = document.getElementById('snow'), ctx = canvas.getContext('2d');
    let flakes = [];
    const size = () => { canvas.width = innerWidth; canvas.height = innerHeight; flakes = Array.from({length: Math.min(160, Math.floor(innerWidth / 8))}, () => flake(true)); };
    const flake = initial => ({x: Math.random() * innerWidth, y: initial ? Math.random() * innerHeight : -10, r: Math.random() * 3 + 1, s: Math.random() * 1 + .5, d: Math.random() * Math.PI * 2});
    size(); addEventListener('resize', size);
    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    (function tick() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        ctx.fillStyle = 'rgba(255,255,255,.92)';
        ctx.shadowColor = 'rgba(120,160,200,.6)'; ctx.shadowBlur = 4;
        for (const f of flakes) {
            ctx.beginPath(); ctx.arc(f.x, f.y, f.r, 0, 6.283); ctx.fill(); ctx.strokeStyle = 'rgba(140,180,225,.75)'; ctx.lineWidth = .8; ctx.stroke();
            if (!reduce) { f.d += .01; f.y += f.s; f.x += Math.sin(f.d) * .6; }
            if (f.y > canvas.height + 5) Object.assign(f, flake(false));
        }
        requestAnimationFrame(tick);
    })();

    // Bar controls
    const toggle = document.getElementById('toggle');
    toggle?.addEventListener('click', () => {
        const off = xmas.classList.toggle('off');
        toggle.classList.toggle('off', off);
        toggle.querySelector('span').textContent = off ? 'Decorations off' : 'Decorations on';
    });
    document.getElementById('info')?.addEventListener('click', () => document.getElementById('more').classList.toggle('show'));

    const respond = async choice => {
        try {
            await fetch(@json(route('christmas.respond', $offer->token)), {
                method: 'POST',
                headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content},
                body: JSON.stringify({choice}),
            });
        } catch (e) { /* the team still sees the view; they can follow up */ }
        bar.innerHTML = '<div class="done">' + (choice === 'accept'
            ? '🎉 Thank you! We will contact you shortly to get your website decorated.'
            : 'Thanks for letting us know. Merry Christmas! 🎄') + '</div>';
    };
    document.getElementById('yes')?.addEventListener('click', () => respond('accept'));
    document.getElementById('no')?.addEventListener('click', () => respond('decline'));
})();
</script>
</body>
</html>
