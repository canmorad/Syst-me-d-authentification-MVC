<?php
require_once 'C:\wamp64\www\Digital_Garden_Avancee\entity\Theme.php';
require_once 'C:\wamp64\www\Digital_Garden_Avancee\entity\User.php';
require_once 'C:\wamp64\www\Digital_Garden_Avancee\repository\ThemeRepository.php';
require_once 'C:\wamp64\www\Digital_Garden_Avancee\service\ThemeService.php';
require_once 'C:\wamp64\www\Digital_Garden_Avancee\config\Connection.php';

class ThemeController
{
    private ThemeService $themeService;

    public function __construct()
    {
        $this->themeService = new ThemeService(Connection::getConnection());
    }

    // Ajouter un thème via fetch API
    public function addTheme()
    {
        $titre = $_POST['titre'];
        $description = $_POST['description'];
        $couleur = $_POST['couleur'];

        if (!$titre || !$description || !$couleur) {
            echo json_encode(['type' => 'error', 'message' => 'Champs obligatoires !']);
            exit;
        }

        $user = new User('', '');
        $user->setId($_SESSION['idUser']);
        $theme = $user->addTheme($titre, $couleur, $description);
        $result = $this->themeService->addTheme($theme);

        if (!$result) {
            echo json_encode(['type' => 'error', 'message' => 'Cette categorie existe deja !']);
            exit;
        }

        echo json_encode(['type' => 'success', 'message' => 'Categorie ajoutee avec succes']);
        exit;
    }

    public function deleteTheme()
    {
        $idTheme = (int) $_POST['idTheme'];
        if (!$idTheme) {
            echo json_encode(['type' => 'error', 'message' => 'ID invalide']);
            exit;
        }

        $user = new User('', '');
        $user->setId($_SESSION['idUser']);
        $theme = $user->addTheme('', '', '');
        $theme->setId($idTheme);

        $success = $this->themeService->deleteTheme($theme);

        if ($success) {
            echo json_encode(['type' => 'success', 'message' => 'Theme supprimé avec succès']);
        } else {
            echo json_encode(['type' => 'error', 'message' => 'Impossible de supprimer le theme']);
        }
        exit;
    }


    // Modifier plusieurs thèmes
    public function updateThemes()
    {
        $user = new User('', '');
        $user->setId($_SESSION['idUser']);

        foreach ($_POST['themes'] as $data) {
            $theme = $user->addTheme(
                trim($data['titre']),
                trim($data['couleur']),
                trim($data['description'])
            );

            $theme->setId((int) $data['id']);
            $success = $this->themeService->updateTheme($theme);

            if (!$success) {
                echo json_encode(['type' => 'error', 'message' => 'Cette categorie existe deja !']);
                exit;
            }
        }

        echo json_encode(['type' => 'success', 'message' => 'Catégorie modifiée avec succès']);
        exit;
    }

    // ✅ GET ALL NOTES
    public function getAllThemes()
    {
        $user = new User('', '');
        $user->setId($_SESSION["idUser"]);
        $themes = $this->themeService->getAllThemes($user);
        $result = [];

        foreach ($themes as $theme) {
            $result[] = [
                'id' => $theme->getId(),
                'titre' => $theme->getTitre(),
                'couleur' => $theme->getCouleur(),
                'description' => $theme->getDescription(),
                'nbrNotes' => count($theme->getNotes()),
                'user' => [
                    'id' => $theme->getUser()->getId(),
                ]
            ];
        }

        echo json_encode([
            'type' => 'success',
            'themes' => $result
        ]);
        exit;
    }
}

// session_start();

// // Simuler un utilisateur connecté
// $_SESSION['idUser'] = 1;

// // Simuler les données POST comme si elles venaient du formulaire
// $_POST['themes'] = [
//     [
//         'id' => 1,
//         'titre' => 'Travail',
//         'couleur' => '#FF0000',
//         'description' => 'Catégorie liée au travail'
//     ],
//     [
//         'id' => 2,
//         'titre' => 'Études',
//         'couleur' => '#00FF00',
//         'description' => 'Catégorie liée aux études'
//     ]
// ];

// // Tester la fonction
// $controller = new ThemeController();
// $controller->updateThemes();
?>