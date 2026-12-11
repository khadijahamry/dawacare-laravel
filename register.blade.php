<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - DawaCare</title>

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

        /* HEADER */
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

        /* REGISTER */
        .register-section {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 36px 20px;
        }

        .container {
            background: white;
            width: 100%;
            max-width: 450px;
            padding: 30px 32px;
            border-radius: 15px;
            box-shadow: 0 5px 25px #00000012;
        }

        h2 {
            text-align: center;
            margin-bottom: 8px;
            color: #263445;
        }

        .description {
            text-align: center;
            color: #777;
            margin-bottom: 22px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            font-size: 14px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="text"].password-input {
            width: 100%;
            padding: 11px 12px;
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
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            padding: 4px 6px;
            width: auto;
        }

        .toggle-password:hover {
            color: #20766d;
            background: none;
        }

        .field-hint {
            display: block;
            color: #777;
            font-size: 12px;
            margin-top: 4px;
        }

        .field-error {
            display: block;
            color: #c62828;
            font-size: 12.5px;
            margin-top: 4px;
        }

        .submit-btn {
            width: 100%;
            padding: 12px;
            background: #268b80;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 4px;
        }

        .submit-btn:hover {
            background: #20766d;
        }

        .login-link {
            text-align: center;
            margin-top: 18px;
            font-size: 14px;
        }

        .login-link a {
            color: #268b80;
            text-decoration: none;
            font-weight: bold;
        }

        /* FOOTER */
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
            <a href="{{ route('login') }}" class="login-btn">Connexion</a>
            <a href="{{ route('register') }}" class="register-btn">Créer un compte</a>
        </nav>
    </header>

    <!-- REGISTER FORM -->
    <main class="register-section">
        <div class="container">
            <h2>Créer un compte</h2>
            <p class="description">
                Rejoignez DawaCare pour organiser vos médicaments.
            </p>

            <form action="{{ route('register.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="name">Nom complet</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        placeholder="Entrez votre nom"
                        value="{{ old('name') }}"
                        required
                    >
                    @error('name')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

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
                        <small class="field-error">{{ $message }}</small>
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
                            placeholder="Créez un mot de passe"
                            required
                        >
                        <button type="button" class="toggle-password" onclick="toggleField('password', this)">
                            Afficher
                        </button>
                    </div>
                    <small class="field-hint">8 caractères minimum.</small>
                    @error('password')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirmer le mot de passe</label>
                    <div class="input-wrapper">
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            class="password-input"
                            placeholder="Confirmez votre mot de passe"
                            required
                        >
                        <button type="button" class="toggle-password" onclick="toggleField('password_confirmation', this)">
                            Afficher
                        </button>
                    </div>
                </div>

                <button type="submit" class="submit-btn">Créer mon compte</button>
            </form>

            <div class="login-link">
                Vous avez déjà un compte ?
                <a href="{{ route('login') }}">Se connecter</a>
            </div>
        </div>
    </main>

    <!-- FOOTER -->
    <footer>
        <p>© 2026 DawaCare - Tous droits réservés</p>
    </footer>

    <script>
        function toggleField(inputId, btn) {
            const input = document.getElementById(inputId);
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