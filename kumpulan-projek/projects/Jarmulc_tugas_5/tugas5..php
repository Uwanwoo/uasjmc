<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// ==========================================
// DAFTAR TARGET BARU (ImageNet Classes)
// ==========================================
$daftar_target = [
    'bicycle' => 'Sepeda',
    'pizza' => 'Pizza',
    'strawberry' => 'Stroberi',
    'grand piano' => 'Piano',
    'teddy bear' => 'Boneka Beruang',
    'umbrella' => 'Payung',
    'toaster' => 'Pemanggang Roti (Toaster)',
    'sports car' => 'Mobil Balap',
    'coffee mug' => 'Cangkir Kopi',
    'cellular telephone' => 'Handphone / HP'
];

if (isset($_GET['reset']) || !isset($_SESSION['target_key'])) {
    $random_key = array_rand($daftar_target);
    $_SESSION['target_key'] = $random_key;
    $_SESSION['target_label'] = $daftar_target[$random_key];
}

$target_key = $_SESSION['target_key'];
$target_label = $_SESSION['target_label'];

$message = "";
$status = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ai_label'])) {
    $detected_label = strtolower(trim($_POST['ai_label']));
    $confidence = isset($_POST['ai_confidence']) ? $_POST['ai_confidence'] : '0';

    if (!empty($detected_label)) {
        // Pengecekan kecocokan keyword target pada hasil AI
        if (strpos($detected_label, $target_key) !== false || strpos($detected_label, explode(',', $target_key)[0]) !== false) {
            $status = "success";
            $message = "🎉 BERHASIL! AI mendeteksi '" . strtoupper($detected_label) . "' dengan keyakinan " . $confidence . "%!";
            
            // Acak target baru untuk ronde berikutnya
            $random_key = array_rand($daftar_target);
            $_SESSION['target_key'] = $random_key;
            $_SESSION['target_label'] = $daftar_target[$random_key];
        } else {
            $status = "danger";
            $message = "❌ SALAH! Gambar terdeteksi sebagai '" . strtoupper($detected_label) . "', padahal targetnya adalah '" . strtoupper($target_label) . "'. Coba lagi!";
        }
    } else {
        $status = "warning";
        $message = "AI tidak menemukan objek yang dikenali pada gambar.";
    }
}
?>
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game AI Vision Multi-Target - PHP & TF.js</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@1/css/pico.min.css">

    <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow-models/mobilenet"></script>

    <style>
        body { padding: 20px; max-width: 650px; margin: auto; }
        
        /* Tema Terang */
        .target-box { 
            background: #f1f5f9; 
            padding: 20px; 
            border-radius: 8px; 
            text-align: center; 
            margin-bottom: 20px; 
            border-top: 4px solid #3b82f6; 
            border-bottom: 1px solid #e2e8f0;
        }
        
        .target-box p { 
            font-size: 1.5em; 
            font-weight: bold; 
            color: #1d4ed8; 
            margin-bottom: 5px; 
        }

        .result-card { padding: 15px; border-radius: 8px; margin-top: 15px; text-align: center; }
        .success { background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .danger { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .warning { background-color: #fef9c3; color: #854d0e; border: 1px solid #fef08a; }
        
        #loading_status { font-weight: bold; color: #ca8a04; display: none; }
        
        .btn-reset { 
            background-color: #64748b; 
            color: white;
            border: none; 
            padding: 8px 16px; 
            font-size: 0.85em; 
            width: auto; 
            margin-top: 10px; 
            display: inline-block; 
            text-decoration: none;
            border-radius: 4px;
        }
        .btn-reset:hover { background-color: #475569; }
        
        #preview { max-height: 250px; display: none; margin: 15px auto; border-radius: 8px; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1); }
    </style>
</head>
<body>
<main class="container">

    <h2 style="text-align: center;">🎮 Game Vision AI Multi-Target</h2>
    <p style="text-align: center;"><small>Praktikum Minggu ke-5: Client-Side AI + PHP State Management</small></p>

    <div class="target-box">
        <h3 style="margin-bottom: 5px; font-size: 1.1em; color: #475569;">Misi Saat Ini:</h3>
        <p>
            🎯 <?php echo strtoupper($target_label); ?>
        </p>
        <p><small style="color: #64748b;">(Keyword AI: <code style="color: #3b82f6;"><?php echo $target_key; ?></code>)</small></p>

        <a href="?reset=1" class="btn-reset">🔄 Ganti Misi Acak</a>
    </div>

    <form id="game_form" action="" method="POST">
        <label for="image_input">Unggah Foto Objek Target:</label>
        <input type="file" id="image_input" accept="image/*" onchange="processImage(event)" required>

        <img id="preview" src="#" alt="Preview">

        <p id="loading_status" style="text-align: center;">⏳ AI sedang membaca gambar...</p>

        <input type="hidden" name="ai_label" id="ai_label">
        <input type="hidden" name="ai_confidence" id="ai_confidence">

        <button type="submit" id="submit_btn" disabled style="background-color: #3b82f6; border-color: #3b82f6;">Periksa dengan AI 🚀</button>
    </form>

    <?php if (!empty($message)): ?>
        <div class="result-card <?php echo $status; ?>">
            <h4>Hasil Evaluasi:</h4>
            <p><?php echo $message; ?></p>
        </div>
    <?php endif; ?>
</main>

<script>
    let model = null;

    async function loadModel() {
        model = await mobilenet.load();
        console.log("Model AI MobileNet Siap!");
    }
    loadModel();

    async function processImage(event) {
        const file = event.target.files[0];
        if (!file) return;

        const preview = document.getElementById('preview');
        const loading = document.getElementById('loading_status');
        const submitBtn = document.getElementById('submit_btn');

        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';

        if (!model) {
            alert("Model AI masih dimuat, mohon tunggu sebentar...");
            return;
        }

        loading.style.display = 'block';
        submitBtn.disabled = true;

        preview.onload = async () => {
            const predictions = await model.classify(preview);
            loading.style.display = 'none';

            if (predictions.length > 0) {
                const topPrediction = predictions[0];
                document.getElementById('ai_label').value = topPrediction.className;
                document.getElementById('ai_confidence').value = Math.round(topPrediction.probability * 100);

                submitBtn.disabled = false;
            }
        };
    }
</script>
</body>
</html>