<?php
require_once __DIR__ . '/Database.php';

class Formation {
    public static function all(array $filters = []): array {
        $sql = 'SELECT f.*, COALESCE(SUM(p.views),0) AS total_views
                FROM formations f
                LEFT JOIN participations p ON p.formation_id = f.id
                WHERE 1=1';
        $params = [];

        if (!empty($filters['q'])) {
            $sql .= ' AND f.title LIKE ?';
            $params[] = '%' . $filters['q'] . '%';
        }
        if (!empty($filters['difficulty'])) {
            $sql .= ' AND f.difficulty = ?';
            $params[] = (int) $filters['difficulty'];
        }

        $sql .= ' GROUP BY f.id';

        switch ($filters['sort'] ?? '') {
            case 'price_asc':   $sql .= ' ORDER BY f.price ASC'; break;
            case 'price_desc':  $sql .= ' ORDER BY f.price DESC'; break;
            case 'popularity':  $sql .= ' ORDER BY f.likes DESC, total_views DESC'; break;
            case 'difficulty':  $sql .= ' ORDER BY f.difficulty ASC'; break;
            default:            $sql .= ' ORDER BY f.id DESC';
        }

        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array {
        $stmt = Database::pdo()->prepare('SELECT * FROM formations WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function popular(int $limit = 6): array {
        $sql = 'SELECT f.*, COALESCE(SUM(p.views),0) AS total_views
                FROM formations f
                LEFT JOIN participations p ON p.formation_id = f.id
                GROUP BY f.id
                ORDER BY f.likes DESC, total_views DESC
                LIMIT ' . (int) $limit;
        return Database::pdo()->query($sql)->fetchAll();
    }

    public static function create(array $d): int {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO formations
             (title, description, price, difficulty, certification, tutor, duration, video_path, chapters)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $d['title'], $d['description'], (float) $d['price'], (int) $d['difficulty'],
            $d['certification'], $d['tutor'], (int) $d['duration'],
            $d['video_path'] ?? null, $d['chapters'] ?? '[]',
        ]);
        return (int) Database::pdo()->lastInsertId();
    }

    public static function update(int $id, array $d): void {
        $fields = ['title=?','description=?','price=?','difficulty=?','certification=?','tutor=?','duration=?','chapters=?'];
        $vals   = [
            $d['title'], $d['description'], (float) $d['price'], (int) $d['difficulty'],
            $d['certification'], $d['tutor'], (int) $d['duration'], $d['chapters'] ?? '[]',
        ];
        if (!empty($d['video_path'])) {
            $fields[] = 'video_path=?';
            $vals[]   = $d['video_path'];
        }
        $vals[] = $id;
        $stmt = Database::pdo()->prepare('UPDATE formations SET ' . implode(',', $fields) . ' WHERE id=?');
        $stmt->execute($vals);
    }

    public static function delete(int $id): void {
        $stmt = Database::pdo()->prepare('DELETE FROM formations WHERE id=?');
        $stmt->execute([$id]);
    }

    public static function count(): int {
        return (int) Database::pdo()->query('SELECT COUNT(*) FROM formations')->fetchColumn();
    }

    public static function totalViews(): int {
        return (int) Database::pdo()->query('SELECT COALESCE(SUM(views),0) FROM participations')->fetchColumn();
    }

    public static function like(int $id): void {
        $stmt = Database::pdo()->prepare('UPDATE formations SET likes = likes + 1 WHERE id=?');
        $stmt->execute([$id]);
    }

    /** Aggregated counts of formations by difficulty, returned as [1=>n,2=>n,3=>n]. */
    public static function difficultyDistribution(): array {
        $rows = Database::pdo()->query(
            'SELECT difficulty, COUNT(*) AS c FROM formations GROUP BY difficulty'
        )->fetchAll();
        $out = [1 => 0, 2 => 0, 3 => 0];
        foreach ($rows as $r) $out[(int) $r['difficulty']] = (int) $r['c'];
        return $out;
    }

    /** Top N formations by total view count (for the bar chart). */
    public static function viewsPerFormation(int $limit = 8): array {
        $sql = 'SELECT f.id, f.title, COALESCE(SUM(p.views),0) AS total_views
                FROM formations f
                LEFT JOIN participations p ON p.formation_id = f.id
                GROUP BY f.id
                ORDER BY total_views DESC
                LIMIT ' . (int) $limit;
        return Database::pdo()->query($sql)->fetchAll();
    }

    public static function mostLiked(): ?array {
        $row = Database::pdo()->query(
            'SELECT * FROM formations ORDER BY likes DESC, id ASC LIMIT 1'
        )->fetch();
        return $row ?: null;
    }

    public static function mostViewed(): ?array {
        $sql = 'SELECT f.*, COALESCE(SUM(p.views),0) AS total_views
                FROM formations f
                LEFT JOIN participations p ON p.formation_id = f.id
                GROUP BY f.id
                ORDER BY total_views DESC, f.id ASC
                LIMIT 1';
        $row = Database::pdo()->query($sql)->fetch();
        return $row ?: null;
    }

    /**
     * Per-formation table row: title, total views, likes, average progress %
     * (progress_seconds / duration averaged over participations).
     */
    public static function performanceTable(): array {
        $sql = "SELECT f.id,
                       f.title,
                       f.likes,
                       f.duration,
                       COALESCE(SUM(p.views),0) AS total_views,
                       CASE WHEN f.duration > 0 AND COUNT(p.id) > 0
                            THEN ROUND(AVG(LEAST(p.progress_seconds, f.duration)) / f.duration * 100)
                            ELSE 0 END AS avg_progress_pct
                FROM formations f
                LEFT JOIN participations p ON p.formation_id = f.id
                GROUP BY f.id
                ORDER BY total_views DESC, f.likes DESC";
        return Database::pdo()->query($sql)->fetchAll();
    }
}
