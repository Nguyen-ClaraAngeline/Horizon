<header>
    <div class="logo">
        <a href="index.php">
            <img src="assets/logo.png" alt="Logo Horizon" height="40">
        </a>
    </div>

    <nav>
        <ul>
            <li><a href="company_add_offer_controller.php">Ajouter offres</a></li>
            <li><a href="#status">Status des offres</a></li>
            <li><a href="#reservations">Réservations</a></li>

            <?php if (isset($_SESSION['user'])): ?>
                <li class="has-menu">
                    <a href="#">Bonjour <?= htmlspecialchars($_SESSION['user']['nom'] . " " . $_SESSION['user']['prenom']) ?> ▼</a>
                    <ul class="menu">
                        <li><a href="log_out_controller.php">Déconnexion</a></li>
                    </ul>
                </li>
            <?php else: ?>
                <li><a href="../index.php" class="login">Se connecter</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
