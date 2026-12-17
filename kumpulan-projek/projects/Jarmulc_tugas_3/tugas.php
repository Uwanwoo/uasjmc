<?php
// Inisialisasi variabel hasil
$result = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $targetUrl = trim($_POST['url'] ?? '');

    // Validasi URL sederhana
    if (!preg_match("~^(?:f|ht)tps?://~i", $targetUrl)) {
        $targetUrl = "https://" . $targetUrl;
    }

    $parsedUrl = parse_url($targetUrl);
    $domain = $parsedUrl['host'] ?? '';

    if ($domain) {
        // --- 1. DETEKSI JARINGAN (IP & Latensi) ---
        $ip = gethostbyname($domain);
        
        // Ukur latensi menggunakan fsockopen ke port 80/443
        $startTime = microtime(true);
        $port = (parse_url($targetUrl, PHP_URL_SCHEME) === 'https') ? 443 : 80;
        $connection = @fsockopen($domain, $port, $errno, $errstr, 2);
        
        if ($connection) {
            $latency = round((microtime(true) - $startTime) * 1000, 2); // dalam milidetik (ms)
            fclose($connection);
        } else {
            $latency = -1; // Timeout / Gagal terhubung
        }

        // --- 2. DETEKSI HARDWARE & SERVER (Header Fingerprinting) ---
        $ch = curl_init($targetUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, true);
        curl_setopt($ch, CURLOPT_NOBODY, true); // Hanya ambil header agar cepat
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Mengabaikan verifikasi SSL untuk menghindari error pada beberapa situs

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $serverHeader = curl_getinfo($ch, CURLINFO_PRIMARY_IP) ?? 'Tidak Diketahui';
        $headers = $response;
        $serverSoftware = 'Unknown / Hidden';

        // Ekstrak Server Software dari header
        if (preg_match('/^Server: (.*)$/mi', $headers, $matches)) {
            $serverSoftware = $matches[1] ?? 'Unknown / Hidden';
        }

        // --- 3. LOGIKA "AI" / RULE-BASED SYSTEM UNTUK MEMPREDIKSI HARDWARE & JARINGAN ---
        // Karena kita tidak bisa membedah hardware asli, AI sederhana ini menebak berdasarkan latensi & Server Header
        $aiScore = 0;
        $networkQuality = "Unknown";
        $predictedHardware = "Standard Cloud Instance (2 vCPU, 4GB RAM)";

        // Prediksi hardware berdasarkan jenis web server / response time
        if ($latency > 300 || $latency == -1) {
            $aiScore = 0;
            $networkQuality = "Poor / High Congestion";
            $predictedHardware = "Server Down / Restricted Access";
        } elseif ($latency <= 150) {
            $aiScore += 20;
            $networkQuality = "Moderate / Average";
        }

        // Deteksi berdasarkan string pada header Server
        if (stripos($serverSoftware, 'cloudflare') !== false) {
            $aiScore += 30;
            $predictedHardware = "High-Performance CDN Network (Distributed Proxy)";
        } elseif (stripos($serverSoftware, 'nginx') !== false) {
            $aiScore += 20;
            $predictedHardware = "High-Performance Dedicated Server (SSD, Optimized RAM)";
        } elseif (stripos($serverSoftware, 'apache') !== false) {
            $aiScore += 15;
            $predictedHardware = "Standard VPS / Cloud Instance (SATA/SSD)";
        } elseif (stripos($serverSoftware, 'iis') !== false) {
            $aiScore += 10;
            $predictedHardware = "Windows Server Environment (Azure/AWS/On-Premise)";
        }

        // Jika skor akhir masih rendah, berarti tidak ada indikasi server yang jelas
        if ($aiScore <= 10) {
            $predictedHardware = "Server Down / Restricted Access";
        }

        $result = [
            'domain' => $domain,
            'ip' => $ip,
            'latency' => $latency,
            'http_code' => $httpCode,
            'server_software' => trim($serverSoftware),
            'ai_score' => $aiScore,
            'network_quality' => $networkQuality,
            'predicted_hardware' => $predictedHardware
        ];
    } else {
        $error = "Domain tidak valid. Silakan masukkan URL yang benar.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>AI Web Network & Server Scanner</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen p-6">
    <div class="max-w-3xl mx-auto">
        <h1 class="text-3xl font-bold mb-2 text-indigo-400">AI Network & Server Scanner</h1>
        <p class="text-slate-400 mb-6">Praktikum Jaringan Cerdas Multimedia: Deteksi Jaringan & Hardware Server Target via PHP.</p>

        <!-- Form Input -->
        <form method="POST" class="bg-slate-800 p-6 rounded-xl shadow-lg mb-6 flex gap-4">
            <input type="text" name="url" placeholder="Contoh: github.com atau google.com" required 
                   class="flex-1 bg-slate-900 border border-slate-700 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-indigo-500">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 px-6 py-2 rounded-lg font-semibold transition">
                Target
            </button>
        </form>

        <?php if ($error): ?>
            <div class="bg-red-500/20 border border-red-500 text-red-300 p-4 rounded-lg mb-6">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <!-- Hasil Analisis -->
        <?php if ($result): ?>
            <div class="bg-slate-800 rounded-xl p-6 shadow-lg space-y-6">
                <h2 class="text-xl font-semibold text-emerald-400">Hasil Analisis untuk: <span class="text-white"><?= htmlspecialchars($result['domain']) ?></span></h2>
                <p class="text-sm text-slate-400">IP Server: <span class="text-indigo-300 font-mono"><?= $result['ip'] ?></span> | HTTP Status: <span class="<?= ($result['http_code'] >= 200 && $result['http_code'] < 400) ? 'text-green-400' : 'text-red-400' ?>"><?= $result['http_code'] ?></span></p>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Kartu Latensi -->
                    <div class="bg-slate-900 p-4 rounded-lg border border-slate-700">
                        <p class="text-sm text-slate-400">Latensi Jaringan</p>
                        <p class="text-2xl font-bold text-indigo-300">
                            <?= $result['latency'] == -1 ? 'Timeout' : $result['latency'] . ' ms' ?>
                        </p>
                    </div>
                    <!-- Kartu Kualitas Jaringan -->
                    <div class="bg-slate-900 p-4 rounded-lg border border-slate-700">
                        <p class="text-sm text-slate-400">Kualitas Jaringan</p>
                        <p class="text-lg font-bold text-amber-300"><?= htmlspecialchars($result['network_quality']) ?></p>
                    </div>
                    <!-- Kartu Skor -->
                    <div class="bg-slate-900 p-4 rounded-lg border border-slate-700">
                        <p class="text-sm text-slate-400">Skor Kesehatan</p>
                        <p class="text-2xl font-bold text-emerald-400"><?= $result['ai_score'] ?> / 100</p>
                    </div>
                </div>

                <!-- Kartu Prediksi Hardware & Server -->
                <div class="bg-slate-900 p-4 rounded-lg border border-slate-700 space-y-2">
                    <p class="text-sm text-slate-400">AI Signature (Rule-Based AI)</p>
                    <div class="text-sm">
                        <span class="text-slate-400">Web Server Software:</span> 
                        <strong class="text-white"><?= htmlspecialchars($result['server_software']) ?></strong>
                    </div>
                    <div class="text-sm">
                        <span class="text-slate-400">Prediksi Kapasitas Hardware:</span> 
                        <strong class="text-white"><?= htmlspecialchars($result['predicted_hardware']) ?></strong>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>