<?php
require_once __DIR__ . '/../models/Formation.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Participation.php';

class AdminController {
    private function requireAdmin(): void {
        if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
            header('Location: ' . BASE_URL . '/login.index.php');
            exit;
        }
    }

    public function dashboard(): void {
        $this->requireAdmin();

        $stats = [
            'formations'   => Formation::count(),
            'clients'      => User::countClients(),
            'views'        => Formation::totalViews(),
            'avg_progress' => Participation::averageProgressPct(),
        ];

        $highlights = [
            'most_liked'  => Formation::mostLiked(),
            'most_viewed' => Formation::mostViewed(),
        ];

        $charts = [
            'difficulty'   => Formation::difficultyDistribution(),
            'views'        => Formation::viewsPerFormation(8),
            'timeline'     => Participation::weeklyTimeline(),
            'progress_buckets' => Participation::progressDistribution(),
        ];

        $performance = Formation::performanceTable();

        require __DIR__ . '/../views/admin/dashboard.php';
    }

    public function formations(): void {
        $this->requireAdmin();
        $formations = Formation::all([]);
        require __DIR__ . '/../views/admin/formations.php';
    }

    public function save(): void {
        $this->requireAdmin();

        $id            = (int) ($_POST['id'] ?? 0);
        $title         = trim($_POST['title'] ?? '');
        $description   = trim($_POST['description'] ?? '');
        $price         = $_POST['price'] ?? '';
        $difficulty    = (int) ($_POST['difficulty'] ?? 1);
        $certification = trim($_POST['certification'] ?? '');
        $tutor         = trim($_POST['tutor'] ?? '');
        $duration      = (int) ($_POST['duration'] ?? 0);

        // Build chapters JSON from the structured form arrays.
        $chapters = '[]';
        if (!empty($_POST['chapter_title']) && is_array($_POST['chapter_title'])) {
            $titles = $_POST['chapter_title'];
            $starts = $_POST['chapter_start'] ?? [];
            $ends   = $_POST['chapter_end']   ?? [];
            $list   = [];
            foreach ($titles as $i => $cTitle) {
                $cTitle = trim((string) $cTitle);
                if ($cTitle === '') continue;
                $list[] = [
                    'title' => $cTitle,
                    'time'  => max(0, (int) ($starts[$i] ?? 0)),
                    'end'   => max(0, (int) ($ends[$i]   ?? 0)),
                ];
            }
            $chapters = json_encode($list, JSON_UNESCAPED_UNICODE);
        }

        $errors = [];
        if ($title === '')                                                      $errors[] = 'Title is required.';
        if ($description === '')                                                $errors[] = 'Description is required.';
        if (!is_numeric($price) || (float) $price < 0)                          $errors[] = 'Price must be a positive number.';
        if ($difficulty < 1 || $difficulty > 3)                                 $errors[] = 'Difficulty must be 1, 2 or 3.';
        if ($duration < 0)                                                      $errors[] = 'Duration must be positive.';

        if ($errors) {
            $_SESSION['flash'] = implode(' ', $errors);
            header('Location: ' . BASE_URL . '/index.php?route=admin/formations');
            exit;
        }

        $videoPath = null;
        if (!empty($_FILES['video']['name']) && $_FILES['video']['error'] === UPLOAD_ERR_OK) {
            $tmp  = $_FILES['video']['tmp_name'];
            $orig = basename($_FILES['video']['name']);
            $ext  = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
            if ($ext !== 'mp4') {
                $_SESSION['flash'] = 'Only MP4 videos are allowed.';
                header('Location: ' . BASE_URL . '/index.php?route=admin/formations');
                exit;
            }
            if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0777, true);
            $newName = 'video_' . time() . '_' . bin2hex(random_bytes(4)) . '.mp4';
            $target  = UPLOAD_DIR . $newName;
            if (move_uploaded_file($tmp, $target)) {
                $videoPath = $newName;
            }
        }

        $data = compact('title','description','price','difficulty','certification','tutor','duration','chapters');
        if ($videoPath) $data['video_path'] = $videoPath;

        if ($id > 0) {
            Formation::update($id, $data);
            $_SESSION['flash'] = 'Formation updated.';
        } else {
            Formation::create($data);
            $_SESSION['flash'] = 'Formation created.';
        }
        header('Location: ' . BASE_URL . '/index.php?route=admin/formations');
        exit;
    }

    public function delete(): void {
        $this->requireAdmin();
        $id = (int) ($_GET['id'] ?? 0);
        if ($id > 0) Formation::delete($id);
        $_SESSION['flash'] = 'Formation deleted.';
        header('Location: ' . BASE_URL . '/index.php?route=admin/formations');
        exit;
    }
}
