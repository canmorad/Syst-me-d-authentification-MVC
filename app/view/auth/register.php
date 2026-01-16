<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Styles -->
    <link rel="stylesheet" href="../../../public/assets/css/style_register.css">
    <link rel="stylesheet" href="../../../public/assets/css/all.min.css">

    <!-- Font -->
    <link
        href="https://fonts.googleapis.com/css2?family=Kranky&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=PT+Serif:ital,wght@0,400;0,700;1,400;1,700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Work+Sans:wght@410&display=swap"
        rel="stylesheet">
</head>

<body>

    <section class="page-inscription">

        <div class="carte-inscription">

            <form class="formulaire-inscription" id="formInscription" method="post">

                <h1 class="titre-inscription">Créer un compte</h1>

                <!-- Nom complet -->
                <div class="groupe-champ">
                    <label for="nomComplet">Nom complet</label>
                    <div class="champ-icone">
                        <i class="fa-regular fa-user icone"></i>
                        <input type="text" id="nomComplet" name="nomComplet" required>
                    </div>
                </div>

                <!-- Nom utilisateur -->
                <div class="groupe-champ">
                    <label for="nomUtilisateur">Nom d'utilisateur</label>
                    <div class="champ-icone">
                        <i class="fa-regular fa-circle-user icone"></i>
                        <input type="text" id="nomUtilisateur" name="nomUtilisateur" required>
                    </div>
                </div>

                <!-- Mot de passe -->
                <div class="groupe-champ">
                    <label for="motDePasse">Mot de passe</label>
                    <div class="champ-icone">
                        <i class="fa-solid fa-lock icone"></i>
                        <input type="password" id="motDePasse" name="motDePasse" required>
                    </div>
                </div>

                <!-- Confirmation -->
                <div class="groupe-champ">
                    <label for="confirmationMotDePasse">Confirmer le mot de passe</label>
                    <div class="champ-icone">
                        <i class="fa-solid fa-lock icone"></i>
                        <input type="password" id="confirmationMotDePasse" name="confirmationMotDePasse" required>
                    </div>
                </div>

                <!-- Role -->
                <div class="groupe-champ">
                    <label>Type de compte</label>
                    <div class="champ-icone">
                        <i class="fa-solid fa-user-tag icone"></i>
                        <select name="role" required>
                            <option value="">-- Choisir --</option>
                            <option value="candidate">Candidat</option>
                            <option value="company">Entreprise</option>
                        </select>
                    </div>
                    <small class="error"></small>
                </div>

                <!-- Bouton -->
                <button type="submit" class="bouton-principal">
                    S'inscrire
                </button>

                <!-- Lien connexion -->
                <p class="texte-connexion">
                    Vous avez déjà un compte ?
                    <a href="login.php">Se connecter</a>
                </p>

            </form>

        </div>

    </section>

</body>

</html>