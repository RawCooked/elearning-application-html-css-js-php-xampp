<?php
require_once __DIR__ . '/../models/Formation.php';

class AiController {
    public function chat(): void {
        header('Content-Type: application/json');

        if (empty($_SESSION['user_id'])) {
            echo json_encode(['ok' => false, 'error' => 'unauthenticated']);
            return;
        }

        $payload     = json_decode(file_get_contents('php://input'), true) ?: [];
        $formationId = (int) ($payload['formation_id'] ?? 0);
        $question    = trim((string) ($payload['question'] ?? ''));

        if ($formationId <= 0 || $question === '') {
            echo json_encode(['ok' => false, 'error' => 'bad_request']);
            return;
        }

        $formation = Formation::find($formationId);
        if (!$formation) {
            echo json_encode(['ok' => false, 'error' => 'not_found']);
            return;
        }

        if (!defined('GEMINI_API_KEY') || GEMINI_API_KEY === '' || GEMINI_API_KEY === 'YOUR_GEMINI_API_KEY') {
            echo json_encode([
                'ok'      => true,
                'reply'   => "🤖 (AI demo mode — set GEMINI_API_KEY in config/config.php to enable real answers.)\n\nQuick note about \"" . $formation['title'] . "\": " . mb_strimwidth($formation['description'], 0, 220, '…'),
                'demo'    => true,
            ]);
            return;
        }

        $prompt =
            "You are an enthusiastic teaching assistant for an online course.\n" .
            "Course title: {$formation['title']}\n" .
            "Course description: {$formation['description']}\n" .
            "Difficulty: {$formation['difficulty']} (1=beginner, 3=advanced)\n" .
            "Tutor: " . ($formation['tutor'] ?: 'Unknown') . "\n\n" .
            "A learner asks: \"{$question}\"\n\n" .
            "Reply concisely (max ~120 words), friendly tone, and stay focused on the course topic. " .
            "If the question is unrelated, politely redirect them to the course material.";

        $body = [
            'contents' => [[ 'parts' => [[ 'text' => $prompt ]] ]],
            'generationConfig' => [
                'temperature'     => 0.7,
                'maxOutputTokens' => 400,
            ],
        ];

        $url = 'https://generativelanguage.googleapis.com/v1beta/models/'
             . rawurlencode(GEMINI_MODEL) . ':generateContent?key=' . rawurlencode(GEMINI_API_KEY);

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS     => json_encode($body),
            CURLOPT_TIMEOUT        => 25,
        ]);
        $raw  = curl_exec($ch);
        $err  = curl_error($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($err) {
            echo json_encode(['ok' => false, 'error' => 'network', 'detail' => $err]);
            return;
        }

        $decoded = json_decode($raw, true);
        if ($code !== 200) {
            echo json_encode([
                'ok'    => false,
                'error' => 'gemini',
                'code'  => $code,
                'detail'=> $decoded['error']['message'] ?? 'Unexpected response',
            ]);
            return;
        }

        $reply = $decoded['candidates'][0]['content']['parts'][0]['text'] ?? '';
        if ($reply === '') $reply = '🤖 No response from AI. Please try again.';

        echo json_encode(['ok' => true, 'reply' => $reply]);
    }
}
