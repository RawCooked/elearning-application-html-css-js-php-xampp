<?php
require_once __DIR__ . '/../models/Formation.php';
require_once __DIR__ . '/../models/Participation.php';

class VideoController {
    private function requireClient(): int {
        if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'client') {
            header('Location: ' . BASE_URL . '/login.index.php');
            exit;
        }
        return (int) $_SESSION['user_id'];
    }

    public function watch(): void {
        $userId = $this->requireClient();
        $id = (int) ($_GET['id'] ?? 0);
        $formation = Formation::find($id);
        if (!$formation) {
            http_response_code(404);
            echo 'Formation not found';
            return;
        }

        Participation::incrementView($userId, $id);
        $participation = Participation::find($userId, $id);
        $chapters = json_decode($formation['chapters'] ?? '[]', true) ?: [];

        require __DIR__ . '/../views/front/video.php';
    }

    public function enroll(): void {
        $userId = $this->requireClient();
        $id = (int) ($_GET['id'] ?? 0);
        if ($id <= 0 || !Formation::find($id)) {
            header('Location: ' . BASE_URL . '/index.php?route=listing');
            exit;
        }
        Participation::enroll($userId, $id);
        header('Location: ' . BASE_URL . '/index.php?route=watch&id=' . $id);
        exit;
    }

    public function progress(): void {
        header('Content-Type: application/json');
        if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'client') {
            echo json_encode(['ok' => false, 'error' => 'unauthenticated']);
            return;
        }
        $userId = (int) $_SESSION['user_id'];
        $payload = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        $formationId = (int) ($payload['formation_id'] ?? 0);
        $seconds     = max(0, (int) ($payload['seconds'] ?? 0));
        if ($formationId <= 0) {
            echo json_encode(['ok' => false, 'error' => 'bad_request']);
            return;
        }
        Participation::saveProgress($userId, $formationId, $seconds);
        echo json_encode(['ok' => true]);
    }

    public function like(): void {
        $this->requireClient();
        $id = (int) ($_GET['id'] ?? 0);
        if ($id > 0) Formation::like($id);
        header('Location: ' . BASE_URL . '/index.php?route=watch&id=' . $id);
        exit;
    }
}
