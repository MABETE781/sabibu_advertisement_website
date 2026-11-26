<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SABIBU FINANCE LIMITED – Financial Solutions</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--bg:#fff;--alt:#F5F5F3;--tx:#252525;--mu:#5d5d5d;--gold:#C6A15B;--champ:#E8D8B6;--card:#fff;--line:#E8D8B6;--btxt:#252525;--overlay:rgba(255,255,255,.82);
        box-sizing:border-box;padding-top:env(safe-area-inset-top,0px);padding-bottom:env(safe-area-inset-bottom,0px)}
        @media(prefers-color-scheme:dark){:root:not([data-theme="light"]){--bg:#171614;--alt:#1f1e1b;--tx:#f2efe8;--mu:#b9b4a8;--card:#24221e;--line:#3a362e;--champ:#3a362e;--overlay:rgba(23,22,20,.86)}}
        :root[data-theme="dark"]{--bg:#171614;--alt:#1f1e1b;--tx:#f2efe8;--mu:#b9b4a8;--card:#24221e;--line:#3a362e;--champ:#3a362e;--overlay:rgba(23,22,20,.86)}
        *{box-sizing:border-box;margin:0;padding:0}
        html{scroll-behavior:smooth;scroll-padding-top:calc(76px + env(safe-area-inset-top,0px));height:100%}
        body{background:linear-gradient(var(--overlay),var(--overlay)),url('/images/background.jpg') center/cover no-repeat var(--bg);background-attachment:fixed;color:var(--tx);font-family:Poppins,"Segoe UI",Arial,sans-serif;line-height:1.65;min-height:100%}
        body::before{content:"";position:fixed;inset:0 0 auto;height:env(safe-area-inset-top,0px);background:var(--bg);z-index:40}
        a{color:inherit;text-decoration:none}button{font:inherit;color:inherit;background:none;border:0;cursor:pointer}
        :focus-visible{outline:2px solid var(--gold);outline-offset:2px}
        header{position:sticky;top:env(safe-area-inset-top,0px);z-index:30;background:var(--bg);border-bottom:1px solid var(--line)}
        .hd{max-width:1120px;margin:auto;height:68px;display:flex;align-items:center;gap:14px;padding:0 20px}
        .logo{display:flex;align-items:center;gap:10px;font-weight:600}
        .logo i{width:36px;height:36px;border:2px solid var(--gold);border-radius:50% 50% 50% 8px;display:grid;place-items:center;font-style:normal;color:var(--gold)}
        .sp{flex:1}
        nav{display:flex;gap:4px;margin-left:26px}
        nav a{padding:8px 12px;border-radius:8px;font-size:.9rem;color:var(--tx);transition:color .3s ease,background-color .3s ease}
        nav a:hover{background:rgba(198,161,91,.16);color:var(--gold)}
        .lang{display:flex;border:1px solid var(--gold);border-radius:20px;overflow:hidden}
        .lang button{padding:4px 11px;font-size:.78rem}
        .lang .on{background:var(--gold);color:#171614}
        .ic{width:36px;height:36px;border-radius:50%;border:1px solid var(--line)}
        #bg{display:none;font-size:1.3rem}
        .w{max-width:1120px;margin:auto;padding:70px 20px}
        h1{font-size:clamp(2.1rem,5.4vw,3.6rem);line-height:1.12;font-weight:700;max-width:14ch}
        h2{font-size:clamp(1.5rem,3vw,2.1rem);margin-bottom:6px}
        h3{font-size:1.05rem;margin-bottom:6px}
        p.l{color:var(--mu);max-width:56ch}
        .bar{width:50px;height:3px;background:var(--gold);margin:10px 0 28px}
        .btn{display:inline-block;padding:12px 26px;border-radius:30px;background:var(--gold);color:#171614;font-weight:600;border:2px solid var(--gold);transition:.25s}
        .btn:hover{transform:translateY(-2px);box-shadow:0 8px 22px rgba(198,161,91,.35)}
        .btn.o{background:none;color:var(--tx)}
        .btn.o:hover{background:var(--gold);color:#171614}
        .row{display:flex;flex-wrap:wrap;gap:12px;margin-top:26px}
        .hero{background:linear-gradient(115deg,var(--bg) 52%,var(--alt));border-bottom:1px solid var(--line)}
        .hero .w{display:grid;gap:40px;grid-template-columns:1.15fr .85fr;align-items:center;padding-top:80px;padding-bottom:80px;animation:in .9s ease both}
        @keyframes in{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:none}}
        .hero p{margin-top:18px}
        .cardbox{background:var(--card);border:1px solid var(--line);border-radius:18px;padding:26px;box-shadow:0 14px 40px rgba(0,0,0,.08)}
        .grid{display:grid;gap:18px;grid-template-columns:repeat(auto-fit,minmax(235px,1fr))}
        .card{background:var(--card);border:1px solid var(--line);border-radius:14px;padding:24px;transition:.3s;display:flex;flex-direction:column}
        .card:hover{border-color:var(--gold);transform:translateY(-3px);box-shadow:0 12px 28px rgba(198,161,91,.14)}
        .card .ico{width:44px;height:44px;border-radius:12px;background:var(--champ);display:grid;place-items:center;font-size:1.25rem;margin-bottom:12px}
        .card p{color:var(--mu);font-size:.92rem;flex:1}
        .card a{color:var(--gold);font-weight:600;margin-top:14px;font-size:.9rem}
        .alt{background:var(--alt)}
        .st{counter-reset:s}
        .st .card:before{counter-increment:s;content:counter(s);width:32px;height:32px;border-radius:50%;background:var(--gold);color:#171614;display:grid;place-items:center;font-weight:700;margin-bottom:12px}
        label{font-size:.84rem;font-weight:500;display:block;margin-top:14px}
        input,select,textarea{width:100%;margin-top:4px;padding:11px 13px;border:1px solid var(--line);border-radius:10px;background:var(--bg);color:var(--tx);font:inherit}
        input[type=range]{padding:0;accent-color:var(--gold)}
        .rs{margin-top:20px;padding:16px;border-radius:12px;background:var(--alt);border:1px solid var(--line)}
        .rs b{display:block;font-size:1.7rem;color:var(--gold)}
        .note{font-size:.76rem;color:var(--mu);margin-top:12px}
        .two{display:grid;gap:14px;grid-template-columns:1fr 1fr}
        details{border:1px solid var(--line);border-radius:12px;padding:14px 18px;margin-bottom:10px;background:var(--card)}
        summary{cursor:pointer;font-weight:500}
        details p{margin-top:8px;color:var(--mu);font-size:.92rem}
        .msg{display:none;margin-top:12px;padding:12px;border-radius:10px;background:var(--champ)}
        .disc{background:var(--alt);border-top:1px solid var(--line);font-size:.78rem;color:var(--mu)}
        .disc .w{padding:26px 20px}
        footer{background:#252525;color:#ddd;padding:34px 20px calc(24px + env(safe-area-inset-bottom,0px))}
        footer div{max-width:1120px;margin:auto;display:flex;flex-wrap:wrap;gap:12px 28px;justify-content:space-between;font-size:.85rem}
        footer a{transition:color .3s ease}
        footer a:hover{color:var(--gold)}
        .chatbot{position:fixed;right:20px;bottom:calc(16px + env(safe-area-inset-bottom,0px));z-index:35;width:min(360px,calc(100vw - 24px));display:flex;flex-direction:column;gap:8px}
        .chat-panel{background:var(--card);border:1px solid var(--line);border-radius:16px;box-shadow:0 18px 50px rgba(0,0,0,.18);overflow:hidden;display:flex;flex-direction:column;max-height:min(420px,55vh)}
        .chat-panel[hidden]{display:none}
        .chat-head{display:flex;align-items:center;gap:8px;padding:10px 14px;border-bottom:1px solid var(--line);font-size:.85rem;background:var(--alt)}
        .chat-dot{width:8px;height:8px;border-radius:50%;background:var(--gold)}
        .chat-head button{margin-left:auto;font-size:1.2rem;line-height:1;padding:0 4px}
        .chat-log{padding:14px;overflow-y:auto;display:flex;flex-direction:column;gap:10px;min-height:80px}
        .chat-msg{max-width:88%;padding:9px 12px;border-radius:14px;font-size:.86rem;line-height:1.5;white-space:pre-wrap;word-break:break-word}
        .chat-msg.bot{align-self:flex-start;background:var(--alt);border:1px solid var(--line);border-bottom-left-radius:4px}
        .chat-msg.user{align-self:flex-end;background:var(--gold);color:#171614;border-bottom-right-radius:4px}
        .chat-suggestions{display:flex;flex-wrap:wrap;gap:6px;padding:0 14px 12px}
        .chat-suggestions button{font-size:.74rem;padding:5px 10px;border:1px solid var(--line);border-radius:20px;color:var(--mu)}
        .chat-suggestions button:hover{border-color:var(--gold);color:var(--gold)}
        .chat-composer{display:flex;align-items:center;gap:8px;background:var(--card);border:1px solid var(--gold);border-radius:30px;padding:5px 6px 5px 16px;box-shadow:0 10px 30px rgba(0,0,0,.16)}
        .chat-composer input{flex:1;min-width:0;margin:0;padding:8px 0;border:0;border-radius:0;background:transparent;color:var(--tx);font-size:.88rem}
        .chat-composer input:focus{outline:none}
        .chat-composer button{width:34px;height:34px;flex:0 0 34px;border-radius:50%;background:var(--gold);color:#171614;display:grid;place-items:center;font-size:.95rem;transition:.2s}
        .chat-composer button:hover{transform:scale(1.06)}
        .chat-composer button[disabled]{opacity:.55;cursor:not-allowed;transform:none}
        .sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
        @media(max-width:860px){
            .hero .w{grid-template-columns:1fr}h1{max-width:none}
            #bg{display:block}
            nav{position:absolute;top:68px;left:0;right:0;flex-direction:column;background:var(--bg);border-bottom:1px solid var(--line);padding:8px 14px;margin-left:0;display:none}
            nav.o{display:flex}
        }
        @media(max-width:480px){.two{grid-template-columns:1fr}.logo span{display:none}}
        @media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important;scroll-behavior:auto!important}}
        @media(max-width:480px){.chatbot{right:12px;left:12px;width:auto}.chat-panel{max-height:50vh}}
    </style>
</head>
<body>
    @include('sections.01-header')

    @yield('content')

    @include('sections.08-disclaimer')
    @include('sections.09-footer')

    @include('sections.10-chatbot')
    @include('sections.scripts')
</body>
</html>
