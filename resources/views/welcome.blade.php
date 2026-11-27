<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f8fc">
    <title>{{ config('app.name', 'Tasks for Today') }}</title>
    <style>
        :root { color-scheme: light; font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; color: #172033; background: #f7f8fc; }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; }
        a { color: inherit; text-decoration: none; }
        .page { min-height: 100vh; display: flex; flex-direction: column; }
        header { width: min(1100px, calc(100% - 40px)); margin: 0 auto; height: 82px; display: flex; align-items: center; justify-content: space-between; }
        .brand { display: flex; align-items: center; gap: 11px; font-size: 18px; font-weight: 750; letter-spacing: -.4px; }
        .brand-mark { width: 36px; height: 36px; border-radius: 11px; display: grid; place-items: center; color: #fff; background: #4f46e5; font-size: 19px; }
        nav { display: flex; align-items: center; gap: 12px; font-size: 14px; font-weight: 650; }
        .nav-link { padding: 10px 15px; border-radius: 9px; }
        .nav-button { padding: 11px 16px; border-radius: 9px; color: #fff; background: #4f46e5; }
        main { flex: 1; display: grid; place-items: center; padding: 48px 20px 72px; }
        .hero { width: min(960px, 100%); display: grid; grid-template-columns: 1.1fr .9fr; align-items: center; gap: 48px; }
        .eyebrow { color: #4f46e5; font-size: 13px; font-weight: 750; text-transform: uppercase; letter-spacing: 1.4px; }
        h1 { max-width: 570px; margin: 17px 0; font-size: clamp(42px, 6vw, 66px); line-height: 1.04; letter-spacing: -3px; }
        .intro { max-width: 500px; margin: 0; color: #667085; font-size: 17px; line-height: 1.75; }
        .actions { display: flex; gap: 12px; margin-top: 30px; flex-wrap: wrap; }
        .primary, .secondary { display: inline-flex; justify-content: center; align-items: center; min-height: 46px; padding: 0 19px; border-radius: 10px; font-size: 14px; font-weight: 700; }
        .primary { color: #fff; background: #4f46e5; box-shadow: 0 8px 18px #4f46e533; }
        .secondary { color: #344054; background: #fff; border: 1px solid #e4e7ec; }
        .preview { padding: 25px; border: 1px solid #e7e9f1; border-radius: 19px; background: #fff; box-shadow: 0 22px 60px #27345b12; }
        .preview-title { margin: 0 0 20px; font-size: 15px; font-weight: 750; }
        .task { display: flex; align-items: center; gap: 12px; padding: 14px 0; border-top: 1px solid #f0f1f5; color: #475467; font-size: 14px; }
        .check { width: 19px; height: 19px; flex: 0 0 19px; border: 1.5px solid #c7c9d4; border-radius: 6px; }
        .task.done { color: #98a2b3; text-decoration: line-through; }
        .task.done .check { display: grid; place-items: center; border-color: #4f46e5; color: #fff; background: #4f46e5; }
        .task.done .check::after { content: '✓'; font-size: 12px; text-decoration: none; }
        .tag { margin-left: auto; padding: 5px 8px; border-radius: 20px; color: #6941c6; background: #f4f0ff; font-size: 11px; font-weight: 700; }
        footer { padding: 22px; color: #98a2b3; text-align: center; font-size: 12px; }
        @media (max-width: 700px) { header { height: 70px; } .hero { grid-template-columns: 1fr; gap: 38px; } h1 { letter-spacing: -2px; } main { padding-top: 35px; } .preview { padding: 20px; } }
    </style>
</head>
<body>
<div class="page">
    <header>
        <a class="brand" href="{{ url('/') }}"><span class="brand-mark">✓</span><span>Tasks for Today</span></a>
        <nav>
            @if (Route::has('login'))
                @auth
                    <a class="nav-link" href="{{ url('/dashboard') }}">Dashboard</a>
                @else
                    <a class="nav-link" href="{{ route('login') }}">Log in</a>
                    @if (Route::has('register'))
                        <a class="nav-button" href="{{ route('register') }}">Register</a>
                    @endif
                @endauth
            @endif
        </nav>
    </header>
    <main>
        <section class="hero">
            <div>
                <div class="eyebrow">A clearer day starts here</div>
                <h1>Make today count.</h1>
                <p class="intro">Keep your daily plans in one place. Sign in to continue or create an account to get started.</p>
                <div class="actions">
                    @if (Route::has('register'))
                        <a class="primary" href="{{ route('register') }}">Create an account</a>
                    @endif
                    @if (Route::has('login'))
                        <a class="secondary" href="{{ route('login') }}">Log in</a>
                    @endif
                </div>
            </div>
            <div class="preview" aria-label="Example task list">
                <h2 class="preview-title">Today’s focus</h2>
                <div class="task done"><span class="check"></span><span>Plan the day</span><span class="tag">Done</span></div>
                <div class="task"><span class="check"></span><span>Work on your top priority</span><span class="tag">Today</span></div>
                <div class="task"><span class="check"></span><span>Review what you accomplished</span></div>
            </div>
        </section>
    </main>
    <footer>Tasks for Today</footer>
</div>
</body>
</html>
