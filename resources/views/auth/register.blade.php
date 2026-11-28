<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar | PetCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
:root{--sage:#789B7C;--cream:#F7F2E8;--ink:#243528;--forest:#3E5C43;--forest-dark:#2F4A35}
body{min-height:100vh;margin:0;display:grid;place-items:center;padding:132px 20px 40px;background:var(--sage);color:var(--ink);font-family:'Nunito',sans-serif;position:relative;overflow-x:hidden}
.blob{position:fixed;border-radius:50%;background:rgba(255,255,255,.14);pointer-events:none}
.b1{width:340px;height:340px;left:-120px;top:-100px}.b2{width:440px;height:440px;right:-170px;bottom:-190px}
.paw{position:fixed;width:34px;height:34px;fill:#fff;opacity:.3;pointer-events:none}
.auth-shell{width:min(100%,460px)}
.card-wrap{position:relative}
.auth-panel{position:relative;z-index:1;background:#fff;border-radius:28px;padding:clamp(28px,6vw,40px);box-shadow:0 20px 50px rgba(23,38,27,.22)}
.pet{position:absolute;z-index:2;width:clamp(104px,33%,150px);bottom:calc(100% - 18px)}
.pet.cat{left:6%}.pet.dog{right:6%}
.pet svg{display:block;width:100%;height:auto;animation:bob 3.6s ease-in-out infinite}
.pet.dog svg{animation-delay:-1.8s}
.bubble{position:absolute;top:-34px;background:#fff;color:#17261B;font:600 15px Fredoka,sans-serif;padding:2px 12px;border-radius:999px;white-space:nowrap}
.cat .bubble{left:-6px}.dog .bubble{right:-6px}
.bubble::after{content:"";position:absolute;bottom:-5px;left:18px;width:10px;height:10px;background:#fff;transform:rotate(45deg)}
.dog .bubble::after{left:auto;right:18px}
.eyes{transform-box:fill-box;transform-origin:center;animation:blink 4.5s infinite}
.twitch{transform-box:fill-box;transform-origin:50% 100%;animation:twitch 6s infinite}
@keyframes bob{0%,100%{transform:translateY(0)}50%{transform:translateY(-4px)}}
@keyframes blink{0%,92%,100%{transform:scaleY(1)}96%{transform:scaleY(.1)}}
@keyframes twitch{0%,90%,100%{transform:rotate(0)}94%{transform:rotate(-8deg)}97%{transform:rotate(4deg)}}
@keyframes hop{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
.auth-shell:has(.btn-pet:hover) .pet svg{animation:hop .5s ease-in-out infinite}
.brand{display:flex;align-items:center;justify-content:center;gap:10px;font:600 26px Fredoka,sans-serif;color:var(--forest);text-decoration:none;margin-bottom:18px}
.brand i{width:38px;height:38px;border-radius:12px;background:var(--sage);display:grid;place-items:center}
.brand svg{width:20px;height:20px;fill:#fff}
h1{font-family:Fredoka,sans-serif;font-weight:600;color:#17261B}
.lead-text{color:#4F6353}
.form-label{font-weight:700;font-size:14px}
.form-control{min-height:48px;border:2px solid #E6DFCF;border-radius:14px;background:var(--cream);padding:.6rem 1rem}
.form-control:focus{background:#fff;border-color:var(--sage);box-shadow:0 0 0 .25rem rgba(120,155,124,.3)}
.form-check-input:checked{background-color:var(--forest);border-color:var(--forest)}
.form-check-input:focus{border-color:var(--sage);box-shadow:0 0 0 .25rem rgba(120,155,124,.3)}
.alert{border-radius:14px;font-size:14px}
.btn-pet{display:flex;align-items:center;justify-content:center;gap:8px;width:100%;min-height:50px;border-radius:999px;background:var(--forest);border:2px solid var(--forest);color:#fff;font-weight:800;transition:transform .15s,background .15s,box-shadow .15s}
.btn-pet svg{width:18px;height:18px;fill:currentColor}
.btn-pet:hover,.btn-pet:focus-visible{background:var(--forest-dark);border-color:var(--forest-dark);color:#fff;transform:translateY(-2px);box-shadow:0 8px 18px rgba(47,74,53,.3)}
.alt a{color:var(--forest);font-weight:800}
.back{color:#17261B;font-weight:700;text-decoration:none}.back:hover{text-decoration:underline;color:#17261B}
@media (prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition:none!important}}
</style>
</head>
<body>
<svg width="0" height="0" style="position:absolute" aria-hidden="true"><symbol id="paw" viewBox="0 0 24 24"><circle cx="6" cy="11" r="2.4"/><circle cx="10" cy="6.5" r="2.4"/><circle cx="14.5" cy="6.5" r="2.4"/><circle cx="18.5" cy="11" r="2.4"/><path d="M12 12c-3 0-6 3-6 5.5S8 20 9 19.7c1-.3 2-.5 3-.5s2 .2 3 .5c1 .3 3-.2 3-2.2S15 12 12 12z"/></symbol></svg>
<div class="blob b1"></div><div class="blob b2"></div>
<svg class="paw" style="left:6%;top:72%;transform:rotate(-20deg)" aria-hidden="true"><use href="#paw"/></svg><svg class="paw" style="right:8%;top:62%;transform:rotate(18deg)" aria-hidden="true"><use href="#paw"/></svg><svg class="paw" style="left:14%;top:22%;transform:rotate(10deg)" aria-hidden="true"><use href="#paw"/></svg><svg class="paw" style="right:16%;top:12%;transform:rotate(-12deg)" aria-hidden="true"><use href="#paw"/></svg><svg class="paw" style="left:46%;bottom:3%;transform:rotate(80deg)" aria-hidden="true"><use href="#paw"/></svg>
<main class="auth-shell">
    <div class="card-wrap">
        <div class="pet cat"><span class="bubble">Halo!</span><svg viewBox="0 0 180 120" role="img" aria-label="Kucing lucu mengintip"><g stroke="#2F4A35" stroke-width="3" stroke-linejoin="round" stroke-linecap="round"><path d="M42 38L38 4L74 20Z" fill="#F2D3A8"/><path d="M46 30L44 14L60 22Z" fill="#F4B9AE" stroke="none"/><g class="twitch"><path d="M138 38L142 4L106 20Z" fill="#F2D3A8"/><path d="M134 30L136 14L120 22Z" fill="#F4B9AE" stroke="none"/></g><ellipse cx="90" cy="60" rx="60" ry="44" fill="#F2D3A8"/><path d="M82 22v10M90 20v12M98 22v10" stroke-width="3" fill="none"/><ellipse cx="54" cy="108" rx="17" ry="11" fill="#F2D3A8"/><ellipse cx="126" cy="108" rx="17" ry="11" fill="#F2D3A8"/><path d="M48 104v8M54 103v9M60 104v8M120 104v8M126 103v9M132 104v8M30 66L10 62M30 74L10 78M150 66L170 62M150 74L170 78" stroke-width="2"/></g><g class="eyes"><ellipse cx="66" cy="58" rx="7" ry="9" fill="#17261B"/><ellipse cx="114" cy="58" rx="7" ry="9" fill="#17261B"/><circle cx="68.5" cy="54" r="3" fill="#fff"/><circle cx="116.5" cy="54" r="3" fill="#fff"/><circle cx="64" cy="62" r="1.5" fill="#fff"/><circle cx="112" cy="62" r="1.5" fill="#fff"/></g><ellipse cx="46" cy="75" rx="9" ry="5" fill="#F4B9AE" opacity=".85"/><ellipse cx="134" cy="75" rx="9" ry="5" fill="#F4B9AE" opacity=".85"/><path d="M85 68h10l-5 6z" fill="#E58E80"/><path d="M90 74q-5 7-11 3M90 74q5 7 11 3" stroke="#2F4A35" stroke-width="2.5" fill="none" stroke-linecap="round"/></svg></div>
        <div class="pet dog"><span class="bubble">Woof!</span><svg viewBox="0 0 180 120" role="img" aria-label="Anjing lucu mengintip"><g stroke="#2F4A35" stroke-width="3" stroke-linejoin="round" stroke-linecap="round"><ellipse cx="36" cy="52" rx="15" ry="30" transform="rotate(14 36 52)" fill="#A9794C"/><ellipse cx="144" cy="52" rx="15" ry="30" transform="rotate(-14 144 52)" fill="#A9794C"/><ellipse cx="90" cy="60" rx="56" ry="44" fill="#F3E3C3"/><ellipse cx="66" cy="54" rx="15" ry="14" fill="#A9794C" stroke="none"/><ellipse cx="90" cy="78" rx="27" ry="16" fill="#FFF6E6"/><ellipse cx="54" cy="108" rx="17" ry="11" fill="#F3E3C3"/><ellipse cx="126" cy="108" rx="17" ry="11" fill="#F3E3C3"/><path d="M48 104v8M54 103v9M60 104v8M120 104v8M126 103v9M132 104v8" stroke-width="2"/></g><g class="eyes"><ellipse cx="66" cy="54" rx="6.5" ry="8.5" fill="#17261B"/><ellipse cx="114" cy="54" rx="6.5" ry="8.5" fill="#17261B"/><circle cx="68" cy="50.5" r="2.8" fill="#fff"/><circle cx="116" cy="50.5" r="2.8" fill="#fff"/></g><ellipse cx="44" cy="76" rx="8" ry="5" fill="#F4B9AE" opacity=".85"/><ellipse cx="136" cy="76" rx="8" ry="5" fill="#F4B9AE" opacity=".85"/><ellipse cx="90" cy="68" rx="10" ry="6.5" fill="#17261B"/><ellipse cx="86.5" cy="66" rx="2.5" ry="1.5" fill="#fff"/><path d="M90 74v7M90 81q-7 5-13 0M90 81q7 5 13 0" stroke="#2F4A35" stroke-width="2.5" fill="none" stroke-linecap="round"/><path d="M84 83q6 15 12 0z" fill="#F4A0A0" stroke="#2F4A35" stroke-width="2.5" stroke-linejoin="round"/></svg></div>
        <section class="auth-panel">
            <a class="brand" href="{{ route('home') }}"><i><svg aria-hidden="true"><use href="#paw"/></svg></i>PetCare</a>
            <h1 class="h3 text-center mb-1">Buat akun PetCare</h1>
            <p class="lead-text text-center mb-4">Bergabung untuk memulai perjalanan adopsi.</p>
            @if ($errors->any())<div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <div class="mb-3"><label class="form-label" for="name">Nama lengkap</label><input id="name" name="name" class="form-control" value="{{ old('name') }}" autocomplete="name" maxlength="100" required autofocus></div>
                <div class="mb-3"><label class="form-label" for="email">Email</label><input id="email" name="email" type="email" class="form-control" value="{{ old('email') }}" autocomplete="email" required></div>
                <div class="mb-3"><label class="form-label" for="password">Kata sandi</label><input id="password" name="password" type="password" class="form-control" autocomplete="new-password" minlength="8" required><div class="form-text">Minimal 8 karakter.</div></div>
                <div class="mb-4"><label class="form-label" for="password_confirmation">Ulangi kata sandi</label><input id="password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password" minlength="8" required></div>
                <button class="btn btn-pet"><svg aria-hidden="true"><use href="#paw"/></svg>Daftar</button>
            </form>
            <p class="alt text-center small mt-4 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
        </section>
    </div>
    <p class="text-center mt-4 mb-0"><a class="back small" href="{{ route('home') }}">Kembali ke beranda</a></p>
</main>
</body>
</html>