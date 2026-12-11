<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DawaCare - Accueil</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f8f7;
            color: #1f2d3d;
            line-height: 1.6;
        }

        /* HEADER / NAVBAR */
        header {
            background: #ffffff;
            min-height: 84px;
            padding: 12px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
            position: sticky;
            top: 0;
            z-index: 100;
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
            width: 56px;
            height: 56px;
            object-fit: contain;
            display: block;
        }

        .brand span {
            font-size: 26px;
            font-weight: 700;
            color: #268b80;
        }

        /* NAVIGATION */
        nav {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 26px;
            flex-wrap: wrap;
        }

        nav a {
            text-decoration: none;
            color: #344b59;
            font-size: 15px;
            font-weight: 500;
            transition: color 0.25s ease, background-color 0.25s ease;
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
            color: #ffffff;
            padding: 11px 18px;
            border-radius: 8px;
            font-weight: 600;
        }

        nav .register-btn:hover {
            background: #1f746b;
            color: #ffffff;
        }

        /* HERO */
        .hero {
            padding: 64px 8%;
            text-align: center;
            background: linear-gradient(135deg, #e7f6f2 0%, #f4faf8 100%);
        }

        .hero h1 {
            font-size: clamp(32px, 4vw, 50px);
            font-weight: 700;
            color: #268b80;
            margin-bottom: 18px;
        }

        .hero p {
            font-size: 18px;
            line-height: 1.8;
            color: #455d64;
            max-width: 780px;
            margin: 0 auto 22px;
        }

        .hero-highlights {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 28px;
        }

        .hero-pill {
            background: #ffffff;
            color: #268b80;
            border: 1px solid #cce7e1;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn {
            display: inline-block;
            background: #268b80;
            color: #ffffff;
            padding: 13px 28px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            transition: background-color 0.25s ease, transform 0.2s ease;
        }

        .btn:hover {
            background: #1f746b;
            transform: translateY(-2px);
        }

        /* SECTIONS */
        .section {
            padding: 56px 8%;
            text-align: center;
        }

        .section h2 {
            margin-bottom: 30px;
            font-size: 30px;
            color: #1f2d3d;
            font-weight: 700;
        }

        /* GRID DES CARTES (3 COLONNES SUR DESKTOP) */
        .cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
            max-width: 1140px;
            margin: 0 auto;
        }

        .card {
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            background: #ffffff;
            padding: 28px 22px;
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
            border: 1px solid #eef2f1;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 22px rgba(38, 139, 128, 0.08);
        }

        .step-badge {
            display: inline-block;
            background: #e7f6f2;
            color: #268b80;
            font-weight: 700;
            font-size: 13px;
            padding: 4px 12px;
            border-radius: 20px;
            margin-bottom: 12px;
        }

        .card h3 {
            color: #268b80;
            margin-bottom: 10px;
            font-size: 18px;
            font-weight: 700;
        }

        .card p {
            color: #5b6d73;
            font-size: 14.5px;
            line-height: 1.65;
        }

        .about-box {
            background: #ffffff;
            max-width: 860px;
            margin: 0 auto;
            padding: 34px 32px;
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
            border: 1px solid #eef2f1;
        }

        .about-box p {
            color: #455d64;
            font-size: 16px;
            line-height: 1.8;
        }

        .about-note {
            margin-top: 14px;
            padding-top: 14px;
            border-top: 1px solid #eef2f1;
            color: #5b6d73;
            font-size: 14px;
        }

        /* FOOTER */
        footer {
            background: #263d4b;
            color: #ffffff;
            text-align: center;
            padding: 22px;
            font-size: 14px;
            margin-top: 16px;
        }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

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

        @media (max-width: 600px) {
            .cards {
                grid-template-columns: 1fr;
            }

            .hero {
                padding: 48px 6%;
            }

            .section {
                padding: 44px 6%;
            }
        }
    </style>
</head>
<body>

<header>
    <a href="{{ url('/') }}" class="brand">
        <img src="{{ asset('images/dawacare-logo.PNG') }}" alt="DawaCare Logo">
        <span>DawaCare</span>
    </a>

    <nav>
        <a href="{{ url('/') }}">Accueil</a>
        <a href="#fonctionnalites">Fonctionnalités</a>
        <a href="#comment-ca-marche">Comment ça marche</a>
        <a href="#apropos">À propos</a>
        <a href="{{ route('login') }}" class="login-btn">Connexion</a>
        <a href="{{ route('register') }}" class="register-btn">Créer un compte</a>
    </nav>
</header>

<section class="hero" id="accueil">
    <h1>Bienvenue sur DawaCare</h1>
    <p>
        Organisez vos médicaments, suivez vos prises
        et recevez des rappels au bon moment.
    </p>
    <div class="hero-highlights">
        <span class="hero-pill">Rappels ponctuels</span>
        <span class="hero-pill">Suivi du stock</span>
        <span class="hero-pill">Historique clair</span>
    </div>
    <a href="#fonctionnalites" class="btn">Découvrir l'application</a>
</section>

<section class="section" id="fonctionnalites">
    <h2>Nos fonctionnalités</h2>

    <div class="cards">
        <div class="card">
            <h3>Gestion des médicaments</h3>
            <p>
                Ajoutez et gérez facilement vos médicaments,
                posologies et durées de traitement en un seul endroit.
            </p>
        </div>

        <div class="card">
            <h3>Rappels des prises</h3>
            <p>
                Recevez des notifications selon votre planning
                pour ne manquer aucune prise quotidienne.
            </p>
        </div>

        <div class="card">
            <h3>Suivi du stock</h3>
            <p>
                Surveillez la quantité restante de vos médicaments
                et anticipez le renouvellement avant la rupture.
            </p>
        </div>
    </div>
</section>

<section class="section" id="comment-ca-marche">
    <h2>Comment ça marche ?</h2>

    <div class="cards">
        <div class="card">
            <span class="step-badge">Étape 1</span>
            <h3>Ajoutez votre traitement</h3>
            <p>
                Renseignez le nom du médicament, la dose
                et la quantité disponible.
            </p>
        </div>

        <div class="card">
            <span class="step-badge">Étape 2</span>
            <h3>Planifiez vos rappels</h3>
            <p>
                Définissez les heures et la fréquence de vos prises
                selon votre routine.
            </p>
        </div>

        <div class="card">
            <span class="step-badge">Étape 3</span>
            <h3>Suivez vos prises et votre stock</h3>
            <p>
                Confirmez vos prises au fil de la journée et suivez
                la mise à jour automatique du stock.
            </p>
        </div>
    </div>
</section>

<section class="section" id="apropos">
    <h2>À propos de DawaCare</h2>
    <div class="about-box">
        <p>
            DawaCare est une application web qui aide
            les utilisateurs à organiser et suivre leurs
            prises de médicaments selon les instructions
            de leur professionnel de santé.
        </p>
        <p class="about-note">
            DawaCare accompagne l'organisation quotidienne du traitement
            et ne remplace en aucun cas l'avis d'un médecin ou d'un pharmacien.
        </p>
    </div>
</section>

<footer>
    <p>© 2026 DawaCare - Tous droits réservés</p>
</footer>

</body>
</html>