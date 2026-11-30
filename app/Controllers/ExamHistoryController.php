<?php

namespace App\Controllers;

class ExamHistoryController
{
    public function index(): void
    {
        requireAuth();
        requireRole(['siswa']);

        $user = auth();
        $model = new \App\Models\ExamHistoryModel();
        $history = $model->getHistoryByUser((int)$user['id']);

        view('exam_history/index', [
            'history' => $history,
            'user' => $user,
            'bootstrapCssUrl'   => asset_url('vendor/bootstrap/5.3.0/dist/css/bootstrap.min.css'),
            'fontAwesomeCssUrl' => asset_url('vendor/fontawesome/6.0.0/css/all.min.css'),
            'bootstrapJsUrl'    => asset_url('vendor/bootstrap/5.3.0/dist/js/bootstrap.bundle.min.js'),
        ]);
    }

    public function detail($examId = null): void
    {
        requireAuth();
        requireRole(['siswa']);

        if (!$examId) {
            $_SESSION['error'] = 'ID ujian tidak ditemukan.';
            redirect('exam-history');
            return;
        }
        $examId = (int)$examId;
        $user = auth();
        $model = new \App\Models\ExamHistoryModel();

        // Verifikasi 1: Record session harus ada di tabel exam_sessions
        $session = $model->getHistoryByUserAndExam((int)$user['id'], $examId);
        if (!$session) {
            $_SESSION['error'] = 'Soal ini belum bisa diakses. Riwayat ujian tidak ditemukan.';
            redirect('exam-history');
            return;
        }

        // Verifikasi 2: Status harus submitted
        if ($session['status'] !== 'submitted') {
            $_SESSION['error'] = 'Soal ini belum bisa diakses. Ujian masih status ' . ucfirst($session['status']) . '.';
            redirect('exam-history');
            return;
        }

        // Verifikasi 3: Soal hanya bisa diakses setelah submitted_at + waktu tunggu
        if (!empty($session['submitted_at'])) {
            $submitTime = strtotime($session['submitted_at']);
            $accessTime = $submitTime + (120 * 60);
            if (time() < $accessTime) {
                $menitTersisa = ceil(($accessTime - time()) / 60);
                $_SESSION['error'] = 'Soal ini belum bisa diakses. Tunggu ' . $menitTersisa . ' menit lagi setelah ujian disubmit.';
                redirect('exam-history');
                return;
            }
        } else {
            $_SESSION['error'] = 'Soal ini belum bisa diakses. Waktu submit ujian tidak tersedia.';
            redirect('exam-history');
            return;
        }

        $exam = $model->getExamInfo($examId);
        if (!$exam) {
            $_SESSION['error'] = 'Soal ini belum bisa direview. Informasi ujian tidak ditemukan.';
            redirect('exam-history');
            return;
        }

        $pdfFile = trim((string)($exam['exam_pdf'] ?? ''));
        $isPdf   = $pdfFile !== '';

        if ($isPdf && isset($_GET['pdf'])) {
            $this->streamPdf($pdfFile);
            return;
        }

        $questions = [];
        $pdfUrl    = '';

        if ($isPdf) {
            $pdfUrl = rtrim(config('app_url'), '/') . '/exam-history/detail/' . $examId . '?pdf=1';
        } else {
            $questions = $model->getQuestions($examId);

            foreach ($questions as &$q) {
                $q['image_url'] = $this->resolveFileUrl((string)($q['question_image'] ?? ''), 'questions');
                $q['audio_url'] = $this->resolveFileUrl((string)($q['audio_file'] ?? ''), 'questions');
                $q['pdf_url']   = $this->resolveFileUrl((string)($q['pdf_file'] ?? ''), 'questions');
            }
            unset($q);
        }

        view('exam_history/detail', [
            'exam' => $exam,
            'session' => $session,
            'questions' => $questions,
            'isPdf' => $isPdf,
            'pdfUrl' => $pdfUrl,
            'user' => $user,
            'bootstrapCssUrl'   => asset_url('vendor/bootstrap/5.3.0/dist/css/bootstrap.min.css'),
            'fontAwesomeCssUrl' => asset_url('vendor/fontawesome/6.0.0/css/all.min.css'),
            'bootstrapJsUrl'    => asset_url('vendor/bootstrap/5.3.0/dist/js/bootstrap.bundle.min.js'),
        ]);
    }

    private function streamPdf(string $storedPath): void
    {
        $root = $this->findProjectRoot();

        $relative = preg_replace('#^/?public/#', '', ltrim(trim($storedPath), '/'));

        $full       = $root ? realpath($root . '/public/' . $relative) : false;
        $uploadsDir = $root ? realpath($root . '/public/uploads') : false;

        $valid = $full !== false
            && $uploadsDir !== false
            && strpos($full, $uploadsDir . DIRECTORY_SEPARATOR) === 0
            && is_file($full)
            && strtolower(pathinfo($full, PATHINFO_EXTENSION)) === 'pdf';

        if (!$valid) {
            http_response_code(404);
            header('Content-Type: text/plain; charset=utf-8');
            echo 'File PDF tidak ditemukan.' . "\n";
            echo 'Nilai di database: ' . $storedPath . "\n";
            echo 'Dicari di: ' . ($root ? $root . '/public/' . $relative : '(folder project tidak ditemukan)');
            exit;
        }

        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . basename($full) . '"');
        header('Content-Length: ' . filesize($full));
        header('X-Frame-Options: SAMEORIGIN');
        header('Cache-Control: private, max-age=0, must-revalidate');
        readfile($full);
        exit;
    }


    private function findProjectRoot(): ?string
    {
        if (defined('BASE_PATH') && is_dir(BASE_PATH . '/public')) {
            return rtrim(BASE_PATH, '/\\');
        }

        $dir = __DIR__;
        for ($i = 0; $i < 6; $i++) {
            if (is_dir($dir . '/public')) {
                return $dir;
            }
            $parent = dirname($dir);
            if ($parent === $dir) {
                break;
            }
            $dir = $parent;
        }
        return null;
    }

    private function resolveFileUrl(string $path, string $defaultDir): string
    {
        $path = trim($path);
        if ($path === '') {
            return '';
        }
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        $base = rtrim(config('app_url'), '/');

        if (str_starts_with($path, '/')) {
            return $base . $path;
        }
        return $base . '/uploads/' . trim($defaultDir, '/') . '/' . $path;
    }
}
