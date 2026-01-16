<?php
require_once 'C:\wamp64\www\Digital_Garden_Avancee\entity\Note.php';
require_once 'C:\wamp64\www\Digital_Garden_Avancee\entity\Theme.php';
require_once  'C:\wamp64\www\Digital_Garden_Avancee\entity\User.php';
require_once 'C:\wamp64\www\Digital_Garden_Avancee\repository\ThemeRepository.php';
require_once 'C:\wamp64\www\Digital_Garden_Avancee\service\NoteService.php';
require_once 'C:\wamp64\www\Digital_Garden_Avancee\config\Connection.php';

class NoteController
{
    private NoteService $noteService;
    private ThemeRepository $themeRepo;

    public function __construct()
    {
        $this->noteService = new NoteService(Connection::getConnection());
        $this->themeRepo = new ThemeRepository(Connection::getConnection());
    }

    // ✅ ADD NOTE
    public function addNote()
    {
        $titre = trim($_POST['titre']);
        $importance = (int) $_POST['importance-value'];
        $contenu = trim($_POST['contenu']);
        $idTheme = (int) $_POST['categorie-value'];

        if (!$titre || !$contenu || !$idTheme) {
            echo json_encode(['type' => 'error', 'message' => 'Champs obligatoires']);
            exit;
        }

        // User mapping
        $user = new User('', '');
        $user->setId($_SESSION['idUser']);

        // Theme mapping
        $themeTmp = new Theme('', '', '');
        $themeTmp->setId($idTheme);
        $themeTmp->setUser($user);

        $theme = $this->themeRepo->getThemeById($themeTmp);
        if (!$theme) {
            echo json_encode(['type' => 'error', 'message' => 'Thème introuvable']);
            exit;
        }

        $theme->setUser($user);

        // Note via composition
        $note = $theme->addNote($titre, $importance, $contenu);

        $this->noteService->addNote($note);

        echo json_encode(['type' => 'success', 'message' => 'Note ajoutée avec succès']);
        exit;
    }

    // ✅ UPDATE NOTE
    public function updateNote()
    {
        $idNote = (int) $_POST['idNote'];
        $titre = trim($_POST['titre']);
        $importance = (int) $_POST['importance-value'];
        $contenu = trim($_POST['contenu']);
        $idTheme = (int) $_POST['categorie-value'];

        if (!$idNote || !$titre || !$contenu || !$idTheme) {
            echo json_encode(['type' => 'error', 'message' => 'Champs obligatoires']);
            exit;
        }

        $user = new User('', '');
        $user->setId($_SESSION['idUser']);
        $themeTmp = $user->addTheme('', '', '');
        $themeTmp->setId($idTheme);

        $theme = $this->themeRepo->getThemeById($themeTmp);
        if (!$theme) {
            echo json_encode(['type' => 'error', 'message' => 'Thème introuvable']);
            exit;
        }

        $theme->setUser($user);
        $note = $theme->addNote($titre, $importance, $contenu);
        $note->setId($idNote);
        $note->setTheme($theme);
        $this->noteService->updateNote($note);

        echo json_encode(['type' => 'success', 'message' => 'Note modifiée avec succès']);
        exit;
    }

    // ✅ DELETE NOTE
    public function deleteNote()
    {
        $idNote = (int) $_POST['idNote'];

        if (!$idNote) {
            echo json_encode(['type' => 'error', 'message' => 'ID invalide']);
            exit;
        }
        // Theme mapping

        $user = new User('', '');
        $user->setId($_SESSION['idUser']);
        $theme = $user->addTheme('', '', '');
        $note = $theme->addNote('', 0, '');
        $note->setId($idNote);
        $this->noteService->deleteNote($note);

        echo json_encode(['type' => 'success', 'message' => 'Note supprimée avec succès']);
        exit;
    }

    // ✅ GET ALL NOTES
    public function getAllNotes()
    {
        $user = new User('', '');
        $user->setId($_SESSION['idUser']);

        $notes = $this->noteService->getAllNotes($user);

        $result = [];

        foreach ($notes as $note) {
            $result[] = [
                'id' => $note->getId(),
                'titre' => $note->getTitre(),
                'importance' => $note->getImportance(),
                'contenu' => $note->getContenu(),
                'theme' => [
                    'id' => $note->getTheme()->getId(),
                    'titre' => $note->getTheme()->getTitre(),
                    'couleur' => $note->getTheme()->getCouleur()
                ]
            ];
        }

        echo json_encode([
            'type' => 'success',
            'notes' => $result
        ]);
        exit;
    }
}
