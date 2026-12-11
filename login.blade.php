<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Connexion - DawaCare</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f7f9fc;
            color: #263445;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        header {
            background: #ffffff;
            min-height: 88px;
            padding: 10px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
        }

        /* LOGO */
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            flex-shrink: 0;
        }

        .brand img {
            width: 68px;
            height: 68px;
            object-fit: contain;
        }

        .brand span {
            font-family: Arial, sans-serif;
            font-size: 27px;
            font-weight: 700;
            color: #268b80;
        }

        /* NAVIGATION */
        nav {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 28px;
            flex-wrap: wrap;
        }

        nav a {
            text-decoration: none;
            color: #344b59;
            font-family: Arial, sans-serif;
            font-size: 15px;
            font-weight: 500;
            margin: 0;
            transition: 0.3s;
        }

        nav a:hover {
            color: #268b80;
        }

        nav .login-btn {
            color: #268b80;
            font-weight: 600;
        }

        nav .register-btn {
            background: #268b80;
            color: white;
            padding: 12px 19px;
            border-radius: 8px;
            font-weight: 600;
        }

        nav .register-btn:hover {
            background: #20766d;
            color: white;
        }

        /* RESPONSIVE */
        @media (max-width: 850px) {
            header {
                flex-direction: column;
                padding: 15px 4%;
            }

            nav {
                justify-content: center;
                gap: 16px;
            }
        }

        .active {
            color: #268b80;
            font-weight: bold;
        }

        .login-section {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 50px 20px;
        }

        .container {
            background: white;
            width: 100%;
            max-width: 430px;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 25px #00000012;
        }

        h2 {
            text-align: center;
            margin-bottom: 10px;
        }

        .description {
            text-align: center;
            color: #777;
            margin-bottom: 28px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        input[type="email"],
        input[type="password"],
        input[type="text"].password-input {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 7px;
            outline: none;
            font-size: 14px;
        }

        .input-wrapper input {
            padding-right: 78px;
        }

        input:focus {
            border-color: #268b80;
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            background: none;
            border: none;
            color: #268b80;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            padding: 4px 6px;
            width: auto;
        }

        .toggle-password:hover {
            color: #20766d;
            background: none;
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
            font-size: 13.5px;
        }

        .remember-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 0;
            font-weight: normal;
            color: #344b59;
            cursor: pointer;
        }

        .remember-label input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: #268b80;
            cursor: pointer;
        }

        .alert-success {
            color: #1e7e34;
            background: #eaf7ee;
            border: 1px solid #c3e6cb;
            border-radius: 7px;
            padding: 10px 12px;
            text-align: center;
            margin-bottom: 16px;
            font-size: 13.5px;
        }

        .field-error {
            color: #c62828;
            font-size: 13px;
            margin-top: 6px;
        }

        .submit-btn {
            width: 100%;
            padding: 13px;
            background: #268b80;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 16px;
            cursor: pointer;
        }

        .submit-btn:hover {
            background: #20766d;
        }

        .register-link {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
        }

        .register-link a {
            color: #268b80;
            text-decoration: none;
            font-weight: bold;
        }

        footer {
            background: #263d4b;
            color: white;
            text-align: center;
            padding: 22px;
        }

        @media (max-width: 700px) {
            header {
                flex-direction: column;
                gap: 20px;
            }

            nav a {
                margin: 0 5px;
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header>
        <a href="{{ url('/') }}" class="brand">
            <img src="{{ asset('images/dawacare-logo.png') }}" alt="DawaCare Logo">
            <span>DawaCare</span>
        </a>

        <nav>
            <a href="{{ url('/') }}">Accueil</a>
            <a href="{{ url('/') }}#fonctionnalites">Fonctionnalités</a>
            <a href="{{ url('/') }}#apropos">À propos</a>
            <a href="{{ route('login') }}" class="login-btn active">Connexion</a>
            <a href="{{ route('register') }}" class="register-btn">Créer un compte</a>
        </nav>
    </header>

    <!-- LOGIN FORM -->
    <main class="login-section">
        <div class="container">
            <h2>Bienvenue !</h2>
            <p class="description">
                Connectez-vous à votre espace DawaCare.
            </p>

            @if(session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('login.authenticate') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">Adresse e-mail</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        placeholder="Entrez votre e-mail"
                        value="{{ old('email') }}"
                        required
                    >
                    @error('email')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <div class="input-wrapper">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="password-input"
                            placeholder="Entrez votre mot de passe"
                            required
                        >
                        <button type="button" class="toggle-password" onclick="togglePassword()">
                            Afficher
                        </button>
                    </div>
                    @error('password')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-options">
                    <label class="remember-label">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        Se souvenir de moi
                    </label>
                </div>

                <button type="submit" class="submit-btn">Se connecter</button>
            </form>

            <div class="register-link">
                Vous n'avez pas encore de compte ?
                <a href="{{ route('register') }}">
                    Créer un compte
                </a>
            </div>
        </div>
    </main>

    <!-- FOOTER -->
    <footer>
        <p>© 2026 DawaCare - Tous droits réservés</p>
    </footer>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const btn = document.querySelector('.toggle-password');
            if (input.type === 'password') {
                input.type = 'text';
                btn.textContent = 'Masquer';
            } else {
                input.type = 'password';
                btn.textContent = 'Afficher';
            }
        }
    </script>

</body>
</html>