<?php

function upload_foto(array $file): ?string
{
    $error = $file['error'] ?? null;
    if (!is_int($error)) {
        throw new RuntimeException('Data upload gambar tidak valid.');
    }

    if ($error === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($error !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Gambar gagal diunggah.');
    }

    $temporaryPath = $file['tmp_name'] ?? '';
    $fileSize = $file['size'] ?? null;
    if (!is_string($temporaryPath) || !is_uploaded_file($temporaryPath)) {
        throw new RuntimeException('File gambar upload tidak valid.');
    }

    if (!is_int($fileSize) || $fileSize < 1 || $fileSize > 500000) {
        throw new RuntimeException('Ukuran gambar maksimal 500 KB.');
    }

    $mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($temporaryPath);
    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
    ];

    if (!is_string($mimeType) || !isset($extensions[$mimeType]) || @getimagesize($temporaryPath) === false) {
        throw new RuntimeException('Format gambar harus JPG, PNG, atau GIF.');
    }

    $uploadDirectory = __DIR__ . '/img';
    if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
        throw new RuntimeException('Folder upload gambar tidak dapat dibuat.');
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mimeType];
    if (!move_uploaded_file($temporaryPath, $uploadDirectory . '/' . $filename)) {
        throw new RuntimeException('Gambar tidak dapat disimpan.');
    }

    return $filename;
}

function hapus_foto(?string $filename): void
{
    if ($filename === null || $filename === '') {
        return;
    }

    if (
        basename($filename) !== $filename
        || !preg_match('/\A[a-f0-9]{32}\.(?:jpg|png|gif)\z/', $filename)
    ) {
        throw new RuntimeException('Nama file gambar tidak valid; file tidak dihapus.');
    }

    $path = __DIR__ . '/img/' . $filename;
    if (is_file($path) && !unlink($path)) {
        throw new RuntimeException('File gambar lama gagal dihapus.');
    }
}
