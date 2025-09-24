<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue - BiblioTech</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>
    <header class="header">
        <nav class="navbar">
            <div class="logo">
                <a href="#">Biblio<span>Tech</span></a>
            </div>
            <ul class="nav-links">
                <li><a href="{{ route('login') }}" class="btn-login">Se connecter</a></li>
                <li><a href="{{ route('register') }}" class="btn-signup">S'inscrire</a></li>
            </ul>
        </nav>
    </header>

    <main class="main-content">
        <section class="hero-section">
            <div class="hero-text-container">
                <h1 class="fade-in-up">Votre voyage littéraire commence ici.</h1>
                <p class="fade-in-up-delay">Gérez votre bibliothèque avec une plateforme moderne et intuitive, conçue pour les amoureux des livres.</p>
                <div class="hero-buttons fade-in-up-delay-more">
                    <a href="{{ route('login') }}" class="cta-primary pulse-effect">Commencer</a>
                </div>
            </div>
        </section>

        <section class="features-section">
            <div class="feature-card hidden">
                <i class="icon-easy-manage"></i>
                <h3>Gestion Facile</h3>
                <p>Inventoriez, organisez et suivez votre collection sans effort.</p>
            </div>
            <div class="feature-card hidden">
                <i class="icon-universal-access"></i>
                <h3>Accès Universel</h3>
                <p>Accédez à votre bibliothèque depuis n'importe où, sur n'importe quel appareil.</p>
            </div>
            <div class="feature-card hidden">
                <i class="icon-community"></i>
                <h3>Communauté</h3>
                <p>Connectez-vous avec d'autres lecteurs et partagez vos découvertes.</p>
            </div>
        </section>
    </main>

    <footer class="footer">
        <p>&copy; 2025 BiblioTech. Tous droits réservés.</p>
    </footer>

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>