<?php
include 'db.php';

function h($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

$action = isset($_GET['action']) ? $_GET['action'] : 'list';

if ($action == 'download' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT file_path FROM multimedia WHERE id = ?");
    if (!$stmt) {
        http_response_code(500);
        exit('Gagal menyiapkan permintaan download.');
    }

    $stmt->bind_param('i', $id);
    if (!$stmt->execute()) {
        $stmt->close();
        http_response_code(500);
        exit('Gagal mengambil data file.');
    }

    $stmt->bind_result($storedPath);
    $found = $stmt->fetch();
    $stmt->close();

    if (!$found) {
        http_response_code(404);
        exit('File tidak ditemukan.');
    }

    $uploadRoot = realpath(__DIR__ . DIRECTORY_SEPARATOR . 'uploads');
    $relativePath = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $storedPath);
    $resolvedPath = realpath(__DIR__ . DIRECTORY_SEPARATOR . $relativePath);
    $uploadPrefix = $uploadRoot ? strtolower($uploadRoot . DIRECTORY_SEPARATOR) : '';

    if (!$uploadRoot || !$resolvedPath || strpos(strtolower($resolvedPath), $uploadPrefix) !== 0 || !is_file($resolvedPath) || !is_readable($resolvedPath)) {
        http_response_code(404);
        exit('File tidak tersedia untuk diunduh.');
    }

    $downloadName = basename(str_replace('\\', '/', $resolvedPath));
    $fallbackName = preg_replace('/[^A-Za-z0-9._-]/', '_', $downloadName);
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $fallbackName . '"; filename*=UTF-8\'\'' . rawurlencode($downloadName));
    header('Content-Length: ' . filesize($resolvedPath));
    header('X-Content-Type-Options: nosniff');
    readfile($resolvedPath);
    exit;
}

if ($action == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $result = $conn->query("SELECT * FROM multimedia WHERE id=$id");
    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        $file = $data['file_path'];

        // Hapus file fisik jika ada
        if ($file && file_exists($file)) {
            unlink($file);
        }
        $sql = "DELETE FROM multimedia WHERE id=$id";
        $conn->query($sql);
    }
    
    header("Location: index.php");
    exit;
}

if ($action == 'upload_process' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];

    $targetDir = "uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileName = basename($_FILES["file"]["name"]);
    $targetFilePath = $targetDir . time() . "_" . $fileName;
    $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

    if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath)) {
        $sql = "INSERT INTO multimedia (title, description, file_path, file_type)
                VALUES ('$title', '$description', '$targetFilePath', '$fileType')";
        
        if ($conn->query($sql) === TRUE) {
            header("Location: index.php");
            exit;
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "Gagal mengupload file.";
    }
}

if ($action == 'edit_process' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $description = $_POST['description'];

    $sql = "UPDATE multimedia SET title='$title', description='$description'";

    if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        
        $fileName = basename($_FILES["file"]["name"]);
        $targetFilePath = $targetDir . time() . "_" . $fileName;
        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

        if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath)) {
            // Hapus file lama
            $oldData = $conn->query("SELECT file_path FROM multimedia WHERE id=$id")->fetch_assoc();
            if ($oldData && file_exists($oldData['file_path'])) {
                unlink($oldData['file_path']);
            }
            
            $sql .= ", file_path='$targetFilePath', file_type='$fileType'";
        }
    }

    $sql .= " WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Multimedia</title>
    <style>
        :root {
            --ink: #172033;
            --muted: #718096;
            --line: #e8edf4;
            --primary: #019386;
            --primary-dark: #00796f;
            --surface: #ffffff;
            --background: #f5f7fb;
            --danger: #e05252;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 85% 0%, rgba(1, 147, 134, .09), transparent 28rem),
                var(--background);
        }

        .navbar {
            height: 72px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(232, 237, 244, .9);
            background: rgba(255, 255, 255, .88);
            backdrop-filter: blur(14px);
        }

        .nav-inner,
        .container {
            width: min(1120px, calc(100% - 40px));
            margin: 0 auto;
        }

        .nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: var(--ink);
            font-weight: 800;
            text-decoration: none;
            letter-spacing: -.3px;
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            color: white;
            background: linear-gradient(135deg, #20aa9d, #019386);
            box-shadow: 0 8px 20px rgba(1, 147, 134, .22);
        }

        .container { padding: 44px 0 64px; }

        .page-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 28px;
        }

        .page-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .filter-select {
            min-height: 44px;
            padding: 0 36px 0 13px;
            border: 1px solid var(--line);
            border-radius: 12px;
            color: var(--ink);
            background: white;
            font: inherit;
            font-size: 14px;
            font-weight: 650;
            cursor: pointer;
        }

        .filter-select:focus {
            border-color: var(--primary);
            outline: 0;
            box-shadow: 0 0 0 4px rgba(1, 147, 134, .10);
        }

        .eyebrow {
            margin: 0 0 7px;
            color: var(--primary);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        h1, h2, h3, p { margin-top: 0; }
        h1 { margin-bottom: 4px; font-size: clamp(28px, 4vw, 38px); letter-spacing: -1.2px; }
        h2 { margin-bottom: 8px; font-size: 28px; letter-spacing: -.7px; }

        .subtitle { margin: 0; color: var(--muted); }

        .button {
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 17px;
            border: 0;
            border-radius: 12px;
            color: white;
            background: var(--primary);
            font: inherit;
            font-weight: 750;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 8px 18px rgba(1, 147, 134, .18);
            transition: .2s ease;
        }

        .button:hover { background: var(--primary-dark); transform: translateY(-1px); }
        .button.secondary {
            color: var(--ink);
            background: white;
            border: 1px solid var(--line);
            box-shadow: none;
        }
        .button.secondary:hover { border-color: #cfd7e5; background: #fafbfe; }
        .button.danger { color: var(--danger); background: #fff; border: 1px solid #f1d9d9; box-shadow: none; }
        .button.danger:hover { color: #c53b3b; background: #fff7f7; border-color: #eabebe; }

        .delete-dialog {
            width: min(440px, calc(100% - 32px));
            padding: 28px;
            border: 1px solid var(--line);
            border-radius: 20px;
            color: var(--ink);
            background: white;
            box-shadow: 0 24px 70px rgba(23, 32, 51, .22);
        }

        .delete-dialog::backdrop { background: rgba(17, 24, 39, .48); backdrop-filter: blur(3px); }
        .delete-dialog-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            margin-bottom: 18px;
            border-radius: 15px;
            color: var(--danger);
            background: #fff0f0;
        }

        .delete-dialog-icon svg { width: 23px; height: 23px; }
        .delete-dialog h2 { margin-bottom: 8px; font-size: 21px; }
        .delete-dialog p { margin-bottom: 0; color: var(--muted); line-height: 1.55; }
        .delete-dialog-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 26px; }
        .delete-dialog-actions .button { min-height: 42px; }

        .preview-dialog {
            width: min(900px, calc(100% - 32px));
            max-width: none;
            max-height: calc(100% - 40px);
            padding: 20px;
            border: 1px solid var(--line);
            border-radius: 18px;
            color: var(--ink);
            background: white;
            box-shadow: 0 24px 70px rgba(23, 32, 51, .22);
        }

        .preview-dialog::backdrop { background: rgba(17, 24, 39, .62); backdrop-filter: blur(3px); }
        .preview-dialog-header { display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .preview-dialog-header h2 { overflow: hidden; margin: 0; font-size: 19px; text-overflow: ellipsis; white-space: nowrap; }
        .preview-close {
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            border: 1px solid var(--line);
            border-radius: 10px;
            color: var(--ink);
            background: white;
            font-size: 23px;
            cursor: pointer;
        }

        .preview-dialog-content {
            min-height: 180px;
            display: grid;
            place-items: center;
            overflow: hidden;
            margin-top: 16px;
            border-radius: 12px;
            background: #10151d;
        }

        .preview-dialog-content img,
        .preview-dialog-content video {
            display: block;
            max-width: 100%;
            max-height: 72vh;
        }

        .preview-dialog-content img { object-fit: contain; }
        .preview-dialog-content audio { width: min(600px, calc(100% - 40px)); }
        .preview-dialog-content iframe { width: 100%; height: min(72vh, 720px); border: 0; background: white; }
        .preview-fallback { padding: 32px; color: white; text-align: center; }
        .preview-fallback p { margin-bottom: 18px; }

        .stats {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
            color: var(--muted);
            font-size: 14px;
        }

        .stats strong { color: var(--ink); }

        .media-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .media-card {
            min-width: 0;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 18px;
            background: var(--surface);
            box-shadow: 0 10px 30px rgba(31, 42, 68, .05);
            transition: .22s ease;
        }

        .media-card[hidden] { display: none; }
        .empty-state[hidden] { display: none; }

        .media-card:hover { transform: translateY(-4px); box-shadow: 0 16px 36px rgba(31, 42, 68, .10); }

        .preview {
            position: relative;
            height: 210px;
            display: grid;
            place-items: center;
            overflow: hidden;
            background: #f0f3f8;
        }

        .preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            cursor: zoom-in;
        }

        .preview video { width: 100%; height: 100%; object-fit: cover; }
        .preview audio { width: 88%; }

        .preview-open {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 1;
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            padding: 0;
            border: 1px solid rgba(255, 255, 255, .8);
            border-radius: 11px;
            color: var(--ink);
            background: rgba(255, 255, 255, .94);
            box-shadow: 0 4px 12px rgba(23, 32, 51, .12);
            cursor: pointer;
        }

        .preview-open svg { width: 18px; height: 18px; }

        .file-preview {
            display: grid;
            place-items: center;
            gap: 7px;
            padding: 0;
            border: 0;
            color: var(--muted);
            background: transparent;
            font: inherit;
            font-size: 13px;
            cursor: pointer;
        }

        .file-preview-icon {
            width: 58px;
            height: 58px;
            display: grid;
            place-items: center;
            border-radius: 16px;
            color: var(--primary);
            background: white;
            font-weight: 800;
            box-shadow: 0 8px 20px rgba(31, 42, 68, .08);
        }

        .card-body { padding: 18px; }
        .card-body h3 {
            overflow: hidden;
            margin-bottom: 7px;
            font-size: 17px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .description {
            min-height: 42px;
            display: -webkit-box;
            overflow: hidden;
            margin-bottom: 14px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.5;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }

        .meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 15px;
            color: var(--muted);
            font-size: 12px;
        }

        .badge {
            max-width: 90px;
            overflow: hidden;
            padding: 5px 8px;
            border-radius: 999px;
            color: #00796f;
            background: #e0f2f1;
            font-weight: 800;
            text-overflow: ellipsis;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .card-actions {
            display: flex;
            gap: 8px;
            padding-top: 14px;
            border-top: 1px solid var(--line);
        }

        .card-actions .button {
            position: relative;
            min-height: 38px;
            width: 40px;
            flex: 0 0 40px;
            padding: 0;
        }

        .card-actions .button::after {
            position: absolute;
            z-index: 5;
            bottom: calc(100% + 8px);
            left: 50%;
            padding: 6px 9px;
            border-radius: 7px;
            color: white;
            background: #172033;
            content: attr(data-tooltip);
            font-size: 12px;
            font-weight: 650;
            line-height: 1.2;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transform: translate(-50%, 4px);
            transition: opacity .15s ease, transform .15s ease;
        }

        .card-actions .button:hover::after,
        .card-actions .button:focus-visible::after {
            opacity: 1;
            transform: translate(-50%, 0);
        }

        .card-actions .button svg {
            width: 18px;
            height: 18px;
        }

        .empty-state {
            grid-column: 1 / -1;
            min-height: 360px;
            display: grid;
            place-items: center;
            padding: 40px;
            border: 1px dashed #dce3ef;
            border-radius: 18px;
            text-align: center;
            background: rgba(255, 255, 255, .65);
        }

        .empty-state-inner { max-width: 360px; }
        .empty-icon {
            width: 70px;
            height: 70px;
            display: grid;
            place-items: center;
            margin: 0 auto 18px;
            border-radius: 22px;
            color: var(--primary);
            background: #e0f2f1;
            font-size: 28px;
        }

        .form-card {
            max-width: 720px;
            margin: 0 auto;
            padding: 32px;
            border: 1px solid var(--line);
            border-radius: 20px;
            background: white;
            box-shadow: 0 12px 36px rgba(31, 42, 68, .06);
        }

        .form-card-header { margin-bottom: 26px; }
        .form-card-header h2 { color: var(--primary); }
        .form-group { margin-bottom: 20px; }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 800;
        }

        input[type="text"], textarea, input[type="file"] {
            width: 100%;
            border: 1px solid #dfe5ef;
            border-radius: 12px;
            color: var(--ink);
            background: #fbfcfe;
            font: inherit;
            outline: none;
            transition: .18s ease;
        }

        input[type="text"], textarea { padding: 12px 14px; }
        textarea { min-height: 120px; resize: vertical; }
        input[type="file"] { padding: 10px; }

        input[type="file"]::file-selector-button {
            margin-right: 12px;
            padding: 9px 13px;
            border: 0;
            border-radius: 8px;
            color: white;
            background: #019386;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
            transition: background .18s ease;
        }

        input[type="file"]:hover::file-selector-button { background: #00796f; }

        input[type="text"]:focus, textarea:focus, input[type="file"]:focus {
            border-color: #019386;
            background: white;
            box-shadow: 0 0 0 4px rgba(1, 147, 134, .10);
        }

        .old-file {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
            padding: 10px 12px;
            border-radius: 10px;
            color: var(--muted);
            background: #f5f7fb;
            font-size: 13px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 26px;
        }

        @media (max-width: 900px) {
            .media-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 620px) {
            .navbar { height: 64px; }
            .nav-inner, .container { width: min(100% - 28px, 1120px); }
            .container { padding-top: 28px; }
            .page-heading { align-items: stretch; flex-direction: column; }
            .page-actions { width: 100%; }
            .page-actions .filter-select { min-width: 0; flex: 1; }
            .page-actions .button { width: auto; flex: 0 0 auto; }
            .media-grid { grid-template-columns: 1fr; }
            .preview { height: 230px; }
            .form-card { padding: 22px 18px; }
            .form-actions { flex-direction: column-reverse; }
            .form-actions .button { width: 100%; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-inner">
            <a class="brand" href="index.php">
                <span class="brand-mark" aria-hidden="true">W</span>
                <span>WanWOO</span>
            </a>
        </div>
    </nav>

    <main class="container">
    <?php if ($action == 'list'): ?>
        <?php
        $result = $conn->query("SELECT * FROM multimedia ORDER BY uploaded_at DESC");
        $totalFiles = $result ? $result->num_rows : 0;
        ?>
        <div class="page-heading">
            <div>
                <h1>Galeri Portofolio</h1>
                <p class="subtitle">Simpan dan kelola file kamu disini.</p>
            </div>
            <div class="page-actions">
                <select class="filter-select" id="fileTypeFilter" aria-label="Filter jenis file">
                    <option value="all">Semua jenis file</option>
                    <option value="image">Gambar</option>
                    <option value="video">Video</option>
                    <option value="audio">Audio</option>
                    <option value="document">Dokumen</option>
                    <option value="other">Lainnya</option>
                </select>
                <a class="button" href="index.php?action=upload">+ Upload Baru</a>
            </div>
        </div>

        <div class="stats"><strong id="visibleFileCount"><?php echo $totalFiles; ?></strong> <span id="fileCountLabel">file tersimpan</span></div>
        <div class="media-grid">
            <?php if ($totalFiles === 0): ?>
                <div class="empty-state">
                    <div class="empty-state-inner">
                        <div class="empty-icon" aria-hidden="true">+</div>
                        <h2>Belum ada media</h2>
                        <p class="subtitle">Mulai dengan mengunggah file multimedia pertama Anda.</p>
                        <br>
                        <a class="button" href="index.php?action=upload">Upload File</a>
                    </div>
                </div>
            <?php else: ?>
                <?php while ($row = $result->fetch_assoc()):
                    $ext = strtolower(pathinfo($row['file_path'], PATHINFO_EXTENSION));
                    $filePath = h($row['file_path']);
                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                        $fileKind = 'image';
                    } elseif (in_array($ext, ['mp4', 'webm'])) {
                        $fileKind = 'video';
                    } elseif (in_array($ext, ['mp3', 'wav', 'ogg'])) {
                        $fileKind = 'audio';
                    } elseif (in_array($ext, ['pdf', 'doc', 'docx', 'txt', 'rtf', 'xls', 'xlsx', 'ppt', 'pptx', 'csv'])) {
                        $fileKind = 'document';
                    } else {
                        $fileKind = 'other';
                    }
                ?>
                    <article class="media-card" data-file-kind="<?php echo $fileKind; ?>">
                        <div class="preview" data-preview-type="<?php echo h($ext); ?>" data-preview-src="<?php echo $filePath; ?>" data-preview-title="<?php echo h($row['title']); ?>" data-download-url="index.php?action=download&amp;id=<?php echo (int)$row['id']; ?>">
                            <?php if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])): ?>
                                <img src="<?php echo $filePath; ?>" alt="<?php echo h($row['title']); ?>">
                            <?php elseif (in_array($ext, ['mp4', 'webm'])): ?>
                                <video controls preload="metadata">
                                    <source src="<?php echo $filePath; ?>" type="video/<?php echo h($ext); ?>">
                                </video>
                                <button class="preview-open" type="button" aria-label="Buka pratinjau video">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                        <path d="M8 3H5a2 2 0 0 0-2 2v3m13-5h3a2 2 0 0 1 2 2v3M3 16v3a2 2 0 0 0 2 2h3m8 0h3a2 2 0 0 0 2-2v-3" />
                                    </svg>
                                </button>
                            <?php elseif (in_array($ext, ['mp3', 'wav', 'ogg'])): ?>
                                <audio controls preload="metadata">
                                    <source src="<?php echo $filePath; ?>" type="audio/<?php echo h($ext); ?>">
                                </audio>
                                <button class="preview-open" type="button" aria-label="Buka pratinjau audio">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                        <path d="M8 3H5a2 2 0 0 0-2 2v3m13-5h3a2 2 0 0 1 2 2v3M3 16v3a2 2 0 0 0 2 2h3m8 0h3a2 2 0 0 0 2-2v-3" />
                                    </svg>
                                </button>
                            <?php else: ?>
                                <button class="file-preview" type="button">
                                    <span class="file-preview-icon"><?php echo strtoupper(h($ext ?: 'FILE')); ?></span>
                                    <span>Lihat pratinjau</span>
                                </button>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <h3 title="<?php echo h($row['title']); ?>"><?php echo h($row['title']); ?></h3>
                            <p class="description"><?php echo h($row['description'] ?: 'Tidak ada deskripsi.'); ?></p>
                            <div class="meta">
                                <span class="badge"><?php echo h($row['file_type'] ?: $ext); ?></span>
                                <span><?php echo h($row['uploaded_at']); ?></span>
                            </div>
                            <div class="card-actions">
                                <a class="button secondary" href="index.php?action=edit&id=<?php echo (int)$row['id']; ?>" aria-label="Edit file" data-tooltip="Edit">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                        <path d="M12 20h9" />
                                        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z" />
                                    </svg>
                                </a>
                                <a class="button" href="index.php?action=download&amp;id=<?php echo (int)$row['id']; ?>" aria-label="Download file" data-tooltip="Download">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                        <path d="M12 3v12m0 0 5-5m-5 5-5-5" />
                                        <path d="M5 17v4h14v-4" />
                                    </svg>
                                </a>
                                <a class="button danger delete-trigger" href="index.php?action=delete&amp;id=<?php echo (int)$row['id']; ?>" data-title="<?php echo h($row['title']); ?>" aria-label="Hapus file" data-tooltip="Hapus">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                        <path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endwhile; ?>
                <div class="empty-state" id="filterEmptyState" hidden>
                    <div class="empty-state-inner">
                        <div class="empty-icon" aria-hidden="true">⌕</div>
                        <h2>File tidak ditemukan</h2>
                        <p class="subtitle">Tidak ada file dalam jenis yang dipilih.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>

    <?php elseif ($action == 'upload'): ?>
        <div class="form-card">
            <div class="form-card-header">
                <p class="eyebrow">Tambah Porto</p>
                <h2>Upload File Baru</h2>
                <p class="subtitle">Tambahkan informasi singkat agar file mudah dikenali.</p>
            </div>
            <form action="index.php?action=upload_process" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">Judul</label>
                    <input id="title" type="text" name="title" placeholder="Masukkan judul" required>
                </div>
                <div class="form-group">
                    <label for="description">Deskripsi</label>
                    <textarea id="description" name="description" placeholder="Tuliskan deskripsi singkat"></textarea>
                </div>
                <div class="form-group">
                    <label for="file">Pilih File</label>
                    <input id="file" type="file" name="file" required>
                </div>
                <div class="form-actions">
                    <a class="button secondary" href="index.php">Batal</a>
                    <button class="button" type="submit">Upload File</button>
                </div>
            </form>
        </div>

    <?php elseif ($action == 'edit' && isset($_GET['id'])): ?>
        <?php
        $id = (int)$_GET['id'];
        $result = $conn->query("SELECT * FROM multimedia WHERE id=$id");
        $data = $result ? $result->fetch_assoc() : null;
        ?>
        <?php if ($data): ?>
            <div class="form-card">
                <div class="form-card-header">
                    <h2>Edit File</h2>
                    <p class="subtitle">Perbarui detail atau ganti file tanpa kehilangan data lain.</p>
                </div>
                <form action="index.php?action=edit_process" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo (int)$data['id']; ?>">
                    <div class="form-group">
                        <label for="title">Judul</label>
                        <input id="title" type="text" name="title" value="<?php echo h($data['title']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="description">Deskripsi</label>
                        <textarea id="description" name="description"><?php echo h($data['description']); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>File Lama</label>
                        <div class="old-file"><?php echo h(basename($data['file_path'])); ?></div>
                        <label for="file">Ganti File <span style="color: var(--muted); font-weight: 500;">(opsional)</span></label>
                        <input id="file" type="file" name="file">
                    </div>
                    <div class="form-actions">
                        <a class="button secondary" href="index.php">Batal</a>
                        <button class="button" type="submit">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-state-inner">
                    <h2>File tidak ditemukan</h2>
                    <p class="subtitle">Data yang Anda cari sudah tidak tersedia.</p>
                    <br><a class="button" href="index.php">Kembali</a>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
    </main>
    <dialog class="delete-dialog" id="deleteDialog" aria-labelledby="deleteDialogTitle" aria-describedby="deleteDialogDescription">
        <div class="delete-dialog-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" focusable="false">
                <path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6" />
            </svg>
        </div>
        <h2 id="deleteDialogTitle">Hapus file ini?</h2>
        <p id="deleteDialogDescription">File <strong id="deleteFileTitle"></strong> akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.</p>
        <div class="delete-dialog-actions">
            <button class="button secondary" type="button" id="cancelDelete">Batal</button>
            <button class="button danger" type="button" id="confirmDelete">Ya, Hapus</button>
        </div>
    </dialog>
    <dialog class="preview-dialog" id="previewDialog" aria-labelledby="previewDialogTitle">
        <div class="preview-dialog-header">
            <h2 id="previewDialogTitle"></h2>
            <button class="preview-close" type="button" id="closePreview" aria-label="Tutup pratinjau">&times;</button>
        </div>
        <div class="preview-dialog-content" id="previewDialogContent"></div>
    </dialog>
    <script>
        const fileTypeFilter = document.getElementById('fileTypeFilter');
        if (fileTypeFilter) {
            const mediaCards = document.querySelectorAll('.media-card[data-file-kind]');
            const visibleFileCount = document.getElementById('visibleFileCount');
            const fileCountLabel = document.getElementById('fileCountLabel');
            const filterEmptyState = document.getElementById('filterEmptyState');

            fileTypeFilter.addEventListener('change', () => {
                let visibleCount = 0;
                mediaCards.forEach((card) => {
                    const matches = fileTypeFilter.value === 'all' || card.dataset.fileKind === fileTypeFilter.value;
                    card.hidden = !matches;
                    if (matches) visibleCount += 1;
                });

                visibleFileCount.textContent = visibleCount;
                fileCountLabel.textContent = fileTypeFilter.value === 'all' ? 'file tersimpan' : 'file ditampilkan';
                if (filterEmptyState) filterEmptyState.hidden = visibleCount !== 0;
            });
        }

        const previewDialog = document.getElementById('previewDialog');
        const previewDialogTitle = document.getElementById('previewDialogTitle');
        const previewDialogContent = document.getElementById('previewDialogContent');

        function openPreview(preview) {
            const type = preview.dataset.previewType.toLowerCase();
            const source = preview.dataset.previewSrc;
            previewDialogTitle.textContent = preview.dataset.previewTitle;
            previewDialogContent.replaceChildren();

            let media;
            if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(type)) {
                media = document.createElement('img');
                media.src = source;
                media.alt = preview.dataset.previewTitle;
            } else if (['mp4', 'webm'].includes(type)) {
                media = document.createElement('video');
                media.src = source;
                media.controls = true;
                media.autoplay = true;
            } else if (['mp3', 'wav', 'ogg'].includes(type)) {
                media = document.createElement('audio');
                media.src = source;
                media.controls = true;
                media.autoplay = true;
            } else if (type === 'pdf') {
                media = document.createElement('iframe');
                media.src = source;
                media.title = preview.dataset.previewTitle;
            } else {
                const fallback = document.createElement('div');
                fallback.className = 'preview-fallback';
                const message = document.createElement('p');
                message.textContent = 'Pratinjau tidak tersedia untuk format file ini.';
                const download = document.createElement('a');
                download.className = 'button';
                download.href = preview.dataset.downloadUrl;
                download.textContent = 'Download file';
                fallback.append(message, download);
                previewDialogContent.append(fallback);
                previewDialog.showModal();
                return;
            }

            previewDialogContent.append(media);
            previewDialog.showModal();
        }

        document.querySelectorAll('.preview').forEach((preview) => {
            preview.addEventListener('click', (event) => {
                const type = preview.dataset.previewType.toLowerCase();
                const openButton = event.target.closest('.preview-open');
                if (!openButton && (['mp4', 'webm', 'mp3', 'wav', 'ogg'].includes(type))) return;
                openPreview(preview);
            });
        });

        document.getElementById('closePreview').addEventListener('click', () => previewDialog.close());
        previewDialog.addEventListener('click', (event) => {
            if (event.target === previewDialog) previewDialog.close();
        });

        const deleteDialog = document.getElementById('deleteDialog');
        const deleteFileTitle = document.getElementById('deleteFileTitle');
        const confirmDelete = document.getElementById('confirmDelete');
        let deleteUrl = '';

        document.querySelectorAll('.delete-trigger').forEach((trigger) => {
            trigger.addEventListener('click', (event) => {
                event.preventDefault();
                deleteUrl = trigger.href;
                deleteFileTitle.textContent = trigger.dataset.title;
                deleteDialog.showModal();
                document.getElementById('cancelDelete').focus();
            });
        });

        document.getElementById('cancelDelete').addEventListener('click', () => deleteDialog.close());
        confirmDelete.addEventListener('click', () => {
            if (deleteUrl) window.location.href = deleteUrl;
        });
        deleteDialog.addEventListener('click', (event) => {
            if (event.target === deleteDialog) deleteDialog.close();
        });
    </script>
</body>
</html>