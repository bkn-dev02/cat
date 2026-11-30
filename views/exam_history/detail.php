<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= asset_url('images/cat.png') ?>" type="image/x-icon">
    <title><?= htmlspecialchars($exam['title'] ?? 'Detail Ujian') ?> - CAT System</title>
    <link href="<?= $bootstrapCssUrl ?>" rel="stylesheet">
    <link href="<?= $fontAwesomeCssUrl ?>" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --success: #16a34a;
            --warning: #d97706;
            --danger: #dc2626;
            --dark: #1f2937;
            --muted: #6b7280;
            --light: #f8fafc;
            --border: #e2e8f0;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        }

        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .main-content {
            padding: 2rem 0;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            background: #fff;
            border: 1px solid #e5e7eb;
            color: var(--dark);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            box-shadow: var(--shadow);
        }

        .btn-back:hover {
            background: var(--primary);
            color: #fff;
            border-color: var(--primary);
            transform: translateY(-2px);
        }

        .page-header {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow);
        }

        .page-header h1 {
            margin: 0;
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .page-header h1 i {
            color: var(--primary);
        }

        .exam-meta {
            display: flex;
            gap: 1rem;
            margin-bottom: 0.75rem;
            font-size: 0.875rem;
            color: var(--muted);
        }

        .exam-meta span {
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .exam-meta i {
            width: 16px;
            text-align: center;
        }

        /* PDF Viewer - full width, no question list */
        .pdf-container {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 1.5rem;
            box-shadow: var(--shadow);
            margin-bottom: 2rem;
            text-align: center;
        }

        .pdf-container iframe {
            width: 100%;
            height: 800px;
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .pdf-help {
            font-size: 0.875rem;
            color: var(--muted);
        }

        /* Question List - for non-PDF exams */
        .questions-container {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .question-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 1.5rem;
            box-shadow: var(--shadow);
            transition: all 0.2s ease;
        }

        .question-card:hover {
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.08);
        }

        .question-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .question-number {
            font-size: 0.875rem;
            font-weight: 700;
            color: var(--primary);
            background: rgba(37, 99, 235, 0.1);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            white-space: nowrap;
        }

        .question-text {
            font-size: 1.05rem;
            color: var(--dark);
            line-height: 1.6;
            margin-bottom: 1rem;
            word-wrap: break-word;
        }

        .question-image {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            border: 1px solid var(--border);
            margin-bottom: 1rem;
            display: block;
            background: #f8fafc;
        }

        .options-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            gap: 0.5rem;
        }

        .options-list li {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 10px;
            font-size: 0.95rem;
            color: var(--dark);
            transition: all 0.15s ease;
        }

        .options-list li:hover {
            background: rgba(37, 99, 235, 0.05);
            border-color: rgba(37, 99, 235, 0.2);
        }

        .option-letter {
            font-weight: 700;
            color: var(--primary);
            width: 24px;
            text-align: center;
        }

        .audio-player {
            width: 100%;
            margin-top: 0.75rem;
        }

        .image-fallback {
            display: none;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 8px;
            padding: 1rem;
            color: #dc2626;
            font-size: 0.875rem;
            margin-top: 0.5rem;
        }

        .image-fallback i {
            margin-right: 0.5rem;
        }

        @media (max-width: 575px) {
            .question-header {
                flex-direction: column;
                gap: 0.5rem;
                align-items: flex-start;
            }

            .pdf-container iframe {
                height: 500px;
            }
        }
    </style>
</head>

<body>
    <?php include VIEW_PATH . '/partials/navbar.php'; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="modal fade" id="errorModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title"><i class="fas fa-exclamation-circle me-2"></i>Error</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <?= htmlspecialchars((string)$_SESSION['error']) ?>
                        <?php unset($_SESSION['error']); ?>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var errorModal = new bootstrap.Modal(document.getElementById('errorModal'));
                errorModal.show();
            });
        </script>
    <?php endif; ?>

    <div class="container main-content">
        <a href="<?= config('app_url') ?>/exam-history" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Ujian
        </a>

        <div class="page-header">
            <h1>
                <i class="fas fa-file-alt"></i>
                <?= htmlspecialchars($exam['title'] ?? 'Detail Ujian') ?>
            </h1>
            <div class="exam-meta">
                <span><i class="far fa-clock"></i> Durasi: <?= (int)$exam['duration'] ?> menit</span>
                <span><i class="far fa-calendar"></i> <?= date('d M Y H:i', strtotime($exam['start_time'])) ?> WIB</span>
            </div>
        </div>

        <?php if ($isPdf): ?>
            <!-- Ujian berbasis PDF: tampilkan hanya PDF di iframe -->
            <div class="pdf-container">
                <iframe
                    src="<?= htmlspecialchars($pdfUrl) ?>"
                    title="<?= htmlspecialchars($exam['title'] ?? 'Soal Ujian') ?>"></iframe>

                <p class="pdf-help mt-3 mb-0">
                    PDF tidak tampil?
                    <a href="<?= htmlspecialchars($pdfUrl) ?>" target="_blank" rel="noopener">Buka di tab baru</a>
                </p>
            </div>
        <?php else: ?>
            <!-- Ujian non-PDF: tampilkan daftar soal -->
            <?php if (empty($questions)): ?>
                <div style="text-align: center; padding: 3rem; color: var(--muted); background: #fff; border-radius: 14px; box-shadow: var(--shadow);">
                    <i class="fas fa-question-circle" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.4; display: block;"></i>
                    <p>Tidak ada soal yang tersedia untuk ujian ini.</p>
                </div>
            <?php else: ?>
                <div class="questions-container">
                    <?php foreach ($questions as $i => $q): ?>
                        <?php $no = $i + 1; ?>
                        <div class="question-card">
                            <div class="question-header">
                                <span class="question-number">Soal <?= $no ?></span>
                            </div>

                            <div class="question-text">
                                <?= nl2br(htmlspecialchars($q['question_text'] ?? '')) ?>
                            </div>

                            <?php if (!empty($q['image_url'])): ?>
                                <div style="text-align:center; margin-bottom: 1rem;">
                                    <img
                                        src="<?= htmlspecialchars($q['image_url']) ?>"
                                        alt="Gambar Soal <?= $no ?>"
                                        class="question-image"
                                        onerror="this.style.display='none'; this.parentElement.querySelector('.image-fallback').style.display='block';">
                                    <div class="image-fallback">
                                        <i class="fas fa-image"></i> Gambar tidak dapat dimuat
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($q['audio_url'])): ?>
                                <audio class="audio-player" controls>
                                    <source src="<?= htmlspecialchars($q['audio_url']) ?>" type="audio/mpeg">
                                    Browser Anda tidak mendukung elemen audio.
                                </audio>
                            <?php endif; ?>

                            <?php if (!empty($q['pdf_url'])): ?>
                                <div style="margin-top: 1rem;">
                                    <a href="<?= htmlspecialchars($q['pdf_url']) ?>"
                                        target="_blank"
                                        rel="noopener"
                                        class="btn btn-primary btn-sm">
                                        <i class="fas fa-file-pdf"></i> Buka File Soal
                                    </a>
                                </div>
                            <?php endif; ?>

                            <?php if (($q['type'] ?? '') === 'multiple_choice'): ?>
                                <ul class="options-list">
                                    <?php foreach (['a', 'b', 'c', 'd', 'e'] as $letter): ?>
                                        <?php if (!empty($q['option_' . $letter])): ?>
                                            <li>
                                                <span class="option-letter"><?= strtoupper($letter) ?></span>
                                                <?= htmlspecialchars($q['option_' . $letter]) ?>
                                            </li>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </ul>
                            <?php elseif (($q['type'] ?? '') === 'essay'): ?>
                                <div style="background: #f1f5f9; border: 1px dashed var(--border); border-radius: 8px; padding: 1rem; font-style: italic; color: var(--muted);">
                                    <i class="fas fa-paragraph"></i> Soal essay - tuliskan jawaban Anda di kolom yang disediakan saat ujian.
                                </div>
                            <?php elseif (($q['type'] ?? '') === 'tkp'): ?>
                                <div style="background: #fef2f2; border: 1px dashed var(--border); border-radius: 8px; padding: 1rem; font-style: italic; color: var(--muted);">
                                    <i class="fas fa-brain"></i> Soal TKP (Tes Kemampuan Psikotes).
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <script src="<?= $bootstrapJsUrl ?>"></script>
</body>

</html>