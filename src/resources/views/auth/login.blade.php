<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VanessaNayls — Accesso</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            display: flex;
            font-family: 'Inter', sans-serif;
            background: #fff9fb;
        }

        /* ── Pannello decorativo sinistro ── */
        .panel-left {
            flex: 1;
            background: linear-gradient(145deg, #1a0520 0%, #5c1a3a 40%, #a0295e 80%, #c2185b 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3rem 2.5rem;
            position: relative;
            overflow: hidden;
        }

        /* Cerchi decorativi fluttuanti */
        .panel-left::before,
        .panel-left::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,0.04);
        }
        .panel-left::before {
            width: 420px; height: 420px;
            top: -120px; right: -120px;
        }
        .panel-left::after {
            width: 300px; height: 300px;
            bottom: -80px; left: -80px;
        }

        .panel-left .deco-circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,0.05);
        }

        .brand-logo {
            font-family: 'Playfair Display', serif;
            font-size: 2.8rem;
            color: #fff;
            font-weight: 700;
            letter-spacing: -0.5px;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .brand-logo span {
            color: #f9a8c9;
        }

        .brand-sub {
            color: rgba(255,255,255,0.6);
            font-size: 0.9rem;
            letter-spacing: 0.25em;
            text-transform: uppercase;
            margin-top: 0.5rem;
            position: relative;
            z-index: 1;
        }

        .nail-icons {
            display: flex;
            gap: 1rem;
            margin-top: 3rem;
            position: relative;
            z-index: 1;
        }

        .nail-icon {
            width: 52px; height: 52px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            backdrop-filter: blur(4px);
            animation: float 3s ease-in-out infinite;
        }

        .nail-icon:nth-child(2) { animation-delay: 0.5s; }
        .nail-icon:nth-child(3) { animation-delay: 1s; }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        .panel-left .tagline {
            color: rgba(255,255,255,0.5);
            font-size: 0.85rem;
            margin-top: 2.5rem;
            text-align: center;
            line-height: 1.7;
            max-width: 280px;
            position: relative;
            z-index: 1;
        }

        /* ── Pannello form destro ── */
        .panel-right {
            width: 440px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2.5rem;
            background: #fff;
        }

        .form-wrapper {
            width: 100%;
            max-width: 360px;
            animation: slideUp 0.5s ease both;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .form-title {
            font-size: 1.6rem;
            font-weight: 700;
            color: #1a0520;
            margin-bottom: 0.4rem;
        }

        .form-subtitle {
            color: #9e8a96;
            font-size: 0.9rem;
            margin-bottom: 2rem;
        }

        /* Input moderno con linea inferiore */
        .input-group-modern {
            position: relative;
            margin-bottom: 1.4rem;
        }

        .input-group-modern label {
            display: block;
            font-size: 0.78rem;
            font-weight: 600;
            color: #9e8a96;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 0.4rem;
        }

        .input-group-modern .input-wrap {
            position: relative;
        }

        .input-group-modern input {
            width: 100%;
            border: none;
            border-bottom: 2px solid #e8dce4;
            background: transparent;
            padding: 0.6rem 2.2rem 0.6rem 0;
            font-size: 0.95rem;
            color: #1a0520;
            outline: none;
            transition: border-color 0.25s;
            font-family: 'Inter', sans-serif;
        }

        .input-group-modern input:focus {
            border-bottom-color: #c2185b;
        }

        .input-group-modern .input-icon {
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            color: #c8aeba;
            font-size: 1rem;
        }

        .input-group-modern .invalid-msg {
            font-size: 0.8rem;
            color: #c2185b;
            margin-top: 0.3rem;
        }

        .input-group-modern input.is-invalid {
            border-bottom-color: #c2185b;
        }

        /* Checkbox */
        .remember-row {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.8rem;
        }

        .remember-row input[type="checkbox"] {
            accent-color: #c2185b;
            width: 15px; height: 15px;
            cursor: pointer;
        }

        .remember-row label {
            font-size: 0.85rem;
            color: #9e8a96;
            cursor: pointer;
        }

        /* Bottone */
        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, #c2185b, #880e4f);
            color: #fff;
            border: none;
            padding: 0.85rem;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: opacity 0.2s, transform 0.15s;
            letter-spacing: 0.02em;
        }

        .btn-login:hover {
            opacity: 0.92;
            transform: translateY(-1px);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        /* Responsive: su mobile si vede solo il form */
        @media (max-width: 768px) {
            .panel-left { display: none; }
            .panel-right {
                width: 100%;
                background: linear-gradient(160deg, #fff9fb 0%, #fce4ec 100%);
            }
        }

        @media (max-width: 400px) {
            .panel-right { padding: 1.5rem; }
        }
    </style>
</head>
<body>

<!-- Pannello sinistro decorativo -->
<div class="panel-left">
    <div class="deco-circle" style="width:200px;height:200px;top:30%;left:-60px;"></div>
    <div class="deco-circle" style="width:120px;height:120px;top:10%;right:20%;"></div>

    <div class="brand-logo">
        Vanessa<span>Nayls</span>
    </div>
    <div class="brand-sub">Gestionale Onicotecnica</div>

    <div class="nail-icons">
        <div class="nail-icon">💅</div>
        <div class="nail-icon">✨</div>
        <div class="nail-icon">🌸</div>
    </div>

    <p class="tagline">
        Organizza la tua attività con eleganza.<br>
        Clienti, appuntamenti e finanze<br>
        sempre a portata di mano.
    </p>
</div>

<!-- Pannello destro con form -->
<div class="panel-right">
    <div class="form-wrapper">

        <div class="form-title">Bentornata 👋</div>
        <div class="form-subtitle">Accedi al tuo gestionale</div>

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="input-group-modern">
                <label for="email">Email</label>
                <div class="input-wrap">
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        autofocus
                        class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                        placeholder="tuaemail@esempio.it"
                    >
                    <span class="input-icon"><i class="bi bi-envelope"></i></span>
                </div>
                @error('email')
                    <div class="invalid-msg">{{ $message }}</div>
                @enderror
            </div>

            <div class="input-group-modern">
                <label for="password">Password</label>
                <div class="input-wrap">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                    >
                    <span class="input-icon"><i class="bi bi-lock"></i></span>
                </div>
            </div>

            <div class="remember-row">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">Ricordami</label>
            </div>

            <button type="submit" class="btn-login">
                Accedi <i class="bi bi-arrow-right ms-1"></i>
            </button>
        </form>
    </div>
</div>

</body>
</html>
