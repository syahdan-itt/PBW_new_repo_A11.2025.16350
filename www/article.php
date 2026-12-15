<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/upload_foto.php';
$connection = require __DIR__ . '/connection.php';
$username = $_SESSION['username'];

function article_redirect_with_message(string $type, string $message): void
{
    $_SESSION['article_message'] = ['type' => $type, 'text' => $message];
    header('Location: article.php');
    exit;
}

function article_escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function article_post_id(): ?int
{
    $value = $_POST['id'] ?? '';
    if (!is_string($value)) {
        return null;
    }

    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? null : $id;
}

if (!isset($_SESSION['article_csrf_token'])) {
    $_SESSION['article_csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (
        !is_string($csrfToken)
        || !hash_equals($_SESSION['article_csrf_token'], $csrfToken)
    ) {
        http_response_code(403);
        exit('Token keamanan tidak valid. Muat ulang halaman dan coba lagi.');
    }

    $action = $_POST['action'] ?? '';
    if (!is_string($action)) {
        article_redirect_with_message('danger', 'Aksi tidak valid.');
    }

    if ($action === 'create' || $action === 'update') {
        $titleInput = $_POST['judul'] ?? '';
        $contentInput = $_POST['isi'] ?? '';
        $title = is_string($titleInput) ? trim($titleInput) : '';
        $content = is_string($contentInput) ? $contentInput : '';

        if ($title === '' || trim($content) === '') {
            article_redirect_with_message('danger', 'Judul dan isi artikel wajib diisi.');
        }

        $id = null;
        $existingImage = '';
        if ($action === 'update') {
            $id = article_post_id();
            if ($id === null) {
                article_redirect_with_message('danger', 'ID artikel tidak valid.');
            }

            $findStatement = $connection->prepare(
                'SELECT gambar FROM article WHERE id = ? AND username = ?'
            );
            $findStatement->bind_param('is', $id, $username);
            $findStatement->execute();
            $existingArticle = $findStatement->get_result()->fetch_assoc();
            $findStatement->close();

            if (!$existingArticle) {
                article_redirect_with_message('danger', 'Artikel tidak ditemukan.');
            }
            $existingImage = $existingArticle['gambar'];
        }

        $uploadedFile = $_FILES['gambar'] ?? ['error' => UPLOAD_ERR_NO_FILE];
        if (!is_array($uploadedFile)) {
            article_redirect_with_message('danger', 'Data upload gambar tidak valid.');
        }

        try {
            $newImage = upload_foto($uploadedFile);
        } catch (RuntimeException $exception) {
            article_redirect_with_message('danger', $exception->getMessage());
        }

        $image = $newImage ?? $existingImage;
        $date = date('Y-m-d H:i:s');

        if ($action === 'create') {
            $statement = $connection->prepare(
                'INSERT INTO article (judul, isi, gambar, tanggal, username) VALUES (?, ?, ?, ?, ?)'
            );
            $statement->bind_param('sssss', $title, $content, $image, $date, $username);
            $statement->execute();
            $statement->close();
            article_redirect_with_message('success', 'Article berhasil ditambahkan.');
        }

        $statement = $connection->prepare(
            'UPDATE article SET judul = ?, isi = ?, gambar = ?, tanggal = ? WHERE id = ? AND username = ?'
        );
        $statement->bind_param('ssssis', $title, $content, $image, $date, $id, $username);
        $statement->execute();
        $statement->close();

        if ($newImage !== null && $existingImage !== '') {
            try {
                hapus_foto($existingImage);
            } catch (RuntimeException $exception) {
                error_log($exception->getMessage());
                article_redirect_with_message(
                    'warning',
                    'Article berhasil diubah, tetapi gambar lama gagal dibersihkan.'
                );
            }
        }

        article_redirect_with_message('success', 'Article berhasil diubah.');
    }

    if ($action === 'delete') {
        $id = article_post_id();
        if ($id === null) {
            article_redirect_with_message('danger', 'ID artikel tidak valid.');
        }

        $findStatement = $connection->prepare(
            'SELECT gambar FROM article WHERE id = ? AND username = ?'
        );
        $findStatement->bind_param('is', $id, $username);
        $findStatement->execute();
        $article = $findStatement->get_result()->fetch_assoc();
        $findStatement->close();

        if (!$article) {
            article_redirect_with_message('danger', 'Artikel tidak ditemukan.');
        }

        $statement = $connection->prepare(
            'DELETE FROM article WHERE id = ? AND username = ?'
        );
        $statement->bind_param('is', $id, $username);
        $statement->execute();
        $statement->close();

        try {
            hapus_foto($article['gambar']);
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            article_redirect_with_message(
                'warning',
                'Article berhasil dihapus, tetapi file gambarnya gagal dibersihkan.'
            );
        }

        article_redirect_with_message('success', 'Article berhasil dihapus.');
    }

    article_redirect_with_message('danger', 'Aksi tidak dikenal.');
}

$message = $_SESSION['article_message'] ?? null;
unset($_SESSION['article_message']);

$statement = $connection->prepare(
    'SELECT id, judul, isi, gambar, tanggal FROM article WHERE username = ? ORDER BY tanggal DESC, id DESC'
);
$statement->bind_param('s', $username);
$statement->execute();
$articles = $statement->get_result()->fetch_all(MYSQLI_ASSOC);
$statement->close();
$connection->close();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Article - Daily Journal</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous">
</head>
<body>
<main class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h2">Kelola Article</h1>
        <div>
            <a class="btn btn-outline-secondary" href="admin.php">Kembali</a>
            <a class="btn btn-outline-danger" href="logout.php">Logout</a>
        </div>
    </div>

    <?php if (is_array($message)): ?>
        <div class="alert alert-<?= article_escape($message['type']) ?>" role="alert">
            <?= article_escape($message['text']) ?>
        </div>
    <?php endif; ?>

    <button class="btn btn-primary mb-3" type="button" data-bs-toggle="modal" data-bs-target="#modalTambah">
        Tambah Article
    </button>

    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead>
            <tr>
                <th scope="col">Judul</th>
                <th scope="col">Isi</th>
                <th scope="col">Gambar</th>
                <th scope="col">Tanggal</th>
                <th scope="col">Aksi</th>
            </tr>
            </thead>
            <tbody>
            <?php if (!$articles): ?>
                <tr><td colspan="5" class="text-center">Belum ada article.</td></tr>
            <?php endif; ?>
            <?php foreach ($articles as $article): ?>
                <?php
                $articleId = (int) $article['id'];
                $modalEditId = 'modalEdit' . $articleId;
                $modalHapusId = 'modalHapus' . $articleId;
                ?>
                <tr>
                    <td><?= article_escape($article['judul']) ?></td>
                    <td><?= nl2br(article_escape($article['isi'])) ?></td>
                    <td>
                        <?php if ($article['gambar'] !== ''): ?>
                            <img
                                src="img/<?= article_escape($article['gambar']) ?>"
                                alt="Gambar <?= article_escape($article['judul']) ?>"
                                style="max-width: 120px; max-height: 90px">
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td><?= article_escape($article['tanggal']) ?></td>
                    <td class="text-nowrap">
                        <button
                            class="btn btn-sm btn-success"
                            type="button"
                            data-bs-toggle="modal"
                            data-bs-target="#<?= article_escape($modalEditId) ?>">Edit</button>
                        <button
                            class="btn btn-sm btn-danger"
                            type="button"
                            data-bs-toggle="modal"
                            data-bs-target="#<?= article_escape($modalHapusId) ?>">Hapus</button>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php foreach ($articles as $article): ?>
        <?php
        $articleId = (int) $article['id'];
        $modalEditId = 'modalEdit' . $articleId;
        $modalHapusId = 'modalHapus' . $articleId;
        ?>
        <div class="modal fade" id="<?= article_escape($modalEditId) ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form method="post" enctype="multipart/form-data">
                        <div class="modal-header">
                            <h2 class="modal-title fs-5">Edit Article</h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="csrf_token" value="<?= article_escape($_SESSION['article_csrf_token']) ?>">
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="id" value="<?= $articleId ?>">
                            <div class="mb-3">
                                <label class="form-label" for="judul-<?= $articleId ?>">Judul</label>
                                <input
                                    class="form-control"
                                    id="judul-<?= $articleId ?>"
                                    name="judul"
                                    maxlength="255"
                                    value="<?= article_escape($article['judul']) ?>"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="isi-<?= $articleId ?>">Isi</label>
                                <textarea
                                    class="form-control"
                                    id="isi-<?= $articleId ?>"
                                    name="isi"
                                    rows="5"
                                    required><?= article_escape($article['isi']) ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="gambar-<?= $articleId ?>">Ganti gambar (opsional)</label>
                                <input class="form-control" id="gambar-<?= $articleId ?>" type="file" name="gambar" accept=".jpg,.jpeg,.png,.gif">
                                <?php if ($article['gambar'] !== ''): ?>
                                    <img
                                        class="mt-2"
                                        src="img/<?= article_escape($article['gambar']) ?>"
                                        alt="Gambar saat ini"
                                        style="max-width: 160px; max-height: 120px">
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Batal</button>
                            <button class="btn btn-primary" type="submit">Simpan perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="<?= article_escape($modalHapusId) ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="post">
                        <div class="modal-header">
                            <h2 class="modal-title fs-5">Konfirmasi Hapus</h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="csrf_token" value="<?= article_escape($_SESSION['article_csrf_token']) ?>">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $articleId ?>">
                            Hapus article “<?= article_escape($article['judul']) ?>”?
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Batal</button>
                            <button class="btn btn-danger" type="submit">Hapus</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</main>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="post" enctype="multipart/form-data">
                <div class="modal-header">
                    <h2 class="modal-title fs-5">Tambah Article</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?= article_escape($_SESSION['article_csrf_token']) ?>">
                    <input type="hidden" name="action" value="create">
                    <div class="mb-3">
                        <label class="form-label" for="judul-baru">Judul</label>
                        <input class="form-control" id="judul-baru" name="judul" maxlength="255" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="isi-baru">Isi</label>
                        <textarea class="form-control" id="isi-baru" name="isi" rows="5" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="gambar-baru">Gambar (opsional, maks. 500 KB)</label>
                        <input class="form-control" id="gambar-baru" type="file" name="gambar" accept=".jpg,.jpeg,.png,.gif">
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary" type="submit">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>
</body>
</html>
