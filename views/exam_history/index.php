<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= asset_url('images/cat.png') ?>" type="image/x-icon">
    <title>Riwayat Ujian - CAT System</title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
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

        .empty-state {
            text-align: center;
            padding: 4rem 1rem;
            background: #fff;
            border-radius: 16px;
            box-shadow: var(--shadow);
            color: var(--muted);
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            opacity: 0.4;
            display: block;
        }

        .empty-state h3 {
            margin: 0 0 0.5rem;
            color: var(--dark);
            font-weight: 700;
        }

        .empty-state p {
            margin: 0;
            font-size: 1rem;
        }

        .history-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1.5rem;
        }

        @media (max-width: 1199px) {
            .history-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 991px) {
            .history-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 575px) {
            .history-grid {
                grid-template-columns: 1fr;
            }
        }

        .history-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 1.5rem;
            box-shadow: var(--shadow);
            transition: all 0.2s ease;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .history-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
            border-color: var(--primary);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .card-title {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--dark);
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .card-duration {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--primary);
            background: rgba(37, 99, 235, 0.1);
            padding: 0.35rem 0.75rem;
            border-radius: 8px;
            white-space: nowrap;
        }

        .card-meta {
            margin-bottom: 1rem;
            font-size: 0.875rem;
            color: var(--muted);
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .card-meta span {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .card-meta i {
            width: 16px;
            text-align: center;
        }

        .card-actions {
            margin-top: auto;
        }

        .btn-detail {
            display: block;
            width: 100%;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            background: var(--primary);
            color: #fff;
            text-align: center;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            box-shadow: 0 2px 4px rgba(37, 99, 235, 0.2);
        }

        .btn-detail:hover {
            background: var(--primary-dark);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(37, 99, 235, 0.3);
        }

        .text-format {
            font-size: 0.85rem;
            color: var(--muted);
        }
    </style>
</head>

<body>
    <?php include VIEW_PATH . '/partials/navbar.php'; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="modal fade" id="errorModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-warning text-white">
                        <h5 class="modal-title"><i class="fas fa-exclamation-circle me-2"></i>Warning</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <?php echo htmlspecialchars($_SESSION['error']);
                        unset($_SESSION['error']); ?>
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
        <div class="page-header">
            <h1>
                <i class="fas fa-history"></i>
                Riwayat Ujian Anda
            </h1>
        </div>

        <?php if (empty($history)): ?>
            <div class="empty-state">
                <i class="fas fa-clipboard-list"></i>
                <h3>Belum Ada Riwayat Ujian</h3>
                <p>Anda belum mengikuti ujian apapun. Riwayat akan tampil di sini setelah Anda mengikuti ujian.</p>
            </div>
        <?php else: ?>
            <div class="history-grid">
                <?php foreach ($history as $item): ?>
                    <div class="history-card">
                        <div class="card-header">
                            <h4 class="card-title" title="<?= htmlspecialchars($item['title']) ?>">
                                <?= htmlspecialchars($item['title']) ?>
                            </h4>
                        </div>
                        <div class="card-meta">
                            <span><i class="far fa-calendar"></i> <?= date('d M Y', strtotime($item['started_at'])) ?></span>
                            <span><i class="fas fa-hourglass-half"></i> <?= $item['duration'] ?> menit </span>
                            <span><i class="far fa-clock"></i> <?= date('H:i', strtotime($item['started_at'])) ?> WIB</span>
                        </div>
                        <div class="card-actions">
                            <a href="<?= config('app_url') ?>/exam-history/detail/<?= $item['exam_id'] ?>" class="btn-detail">
                                <i class="fas fa-eye"></i> Lihat Soal
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="<?= $bootstrapJsUrl ?>"></script>
</body>

</html>