<?php
require_once __DIR__ . '/config/database.php';
$creatorName = 'Muhammad Ikhwan Firdaus';
$projects = [
  ['Jarmulc_tugas_1','Management Aset Multimedia','Projek tugas pertama'],
  ['Jarmulc_tugas_2','Random AI Quiz','Projek tugas kedua'],
  ['Jarmulc_tugas_3','Analisis Jaringan & Server','Projek tugas ketiga'],
  ['Jarmulc_tugas_4','Flashcard Suara','Projek tugas keempat'],
  ['Jarmulc_tugas_5','Game AI Vision','Projek tugas kelima'],
  ['Jarmulc_tugas_6','Catur','Projek tugas keenam'],
  ['Jarmulc_tugas_7','Sanke Arcade','Projek tugas ketujuh'],
  ['Jarmulc_tugas_8','Pemutar Musik','Projek tugas kedelapan'],
  ['Jarmulc_tugas_9','Teka-Teki Silang','Projek tugas kesembilan'],
  ['Jarmulc_tugas_10','Tetris','Projek tugas kesepuluh'],
  ['Jarmulc_tugas_11','Management File Multimedia','Projek tugas kesebelas'],
  ['web sejarah','Web Sejarah','Jelajah sejarah dunia'],
];
$projectEntryFiles = [
  'Jarmulc_tugas_1' => 'tugas1.php',
  'Jarmulc_tugas_2' => 'index.html',
  'Jarmulc_tugas_3' => 'tugas.php',
  'Jarmulc_tugas_4' => 'tugas4.php',
  'Jarmulc_tugas_5' => 'tugas5..php',
  'Jarmulc_tugas_6' => 'Catur.html',
  'Jarmulc_tugas_7' => 'snake.html',
  'Jarmulc_tugas_8' => 'WEBAMP - Music Player.html',
  'Jarmulc_tugas_9' => 'TTS.html',
  'Jarmulc_tugas_10' => 'tetris.html',
  'Jarmulc_tugas_11' => 'index.php',
  'web sejarah' => 'index.html',
];
$projectIcons = [
  'Jarmulc_tugas_1' => ['asset', 'Manajemen aset', 'asset'],
  'Jarmulc_tugas_2' => ['quiz', 'Web quiz', 'web'],
  'Jarmulc_tugas_3' => ['network', 'Analisis jaringan', 'code'],
  'Jarmulc_tugas_4' => ['audio', 'Flashcard suara', 'number'],
  'Jarmulc_tugas_5' => ['vision', 'Deteksi objek AI', 'audio'],
  'Jarmulc_tugas_6' => ['chess', 'Permainan catur', 'chess'],
  'Jarmulc_tugas_7' => ['snake', 'Permainan snake', 'snake'],
  'Jarmulc_tugas_8' => ['music', 'Pemutar musik', 'music'],
  'Jarmulc_tugas_9' => ['crossword', 'Permainan TTS', 'puzzle'],
  'Jarmulc_tugas_10' => ['tetris', 'Permainan tetris', 'blocks'],
  'Jarmulc_tugas_11' => ['exam', 'Cetak kartu ujian', 'exam'],
  'web sejarah' => ['history', 'Jelajah sejarah', 'history'],
];
$projectCategories = [
  'Jarmulc_tugas_1' => 'web-database',
  'Jarmulc_tugas_2' => 'ai-network',
  'Jarmulc_tugas_3' => 'ai-network',
  'Jarmulc_tugas_4' => 'ai-network',
  'Jarmulc_tugas_5' => 'ai-network',
  'Jarmulc_tugas_6' => 'game',
  'Jarmulc_tugas_7' => 'game',
  'Jarmulc_tugas_8' => 'multimedia',
  'Jarmulc_tugas_9' => 'game',
  'Jarmulc_tugas_10' => 'game',
  'Jarmulc_tugas_11' => 'multimedia',
  'web sejarah' => 'web-database',
];
$categoryLabels = [
  'web-database' => 'Web & Database',
  'ai-network' => 'AI & Jaringan',
  'game' => 'Game',
  'multimedia' => 'Multimedia',
];
$projectIconSvg = static function (string $icon): string {
  $art = [
    'asset' => '<g transform="rotate(-5 300 130)"><rect x="175" y="42" width="250" height="166" rx="16" fill="#eaf1ff"/><rect x="175" y="42" width="250" height="30" rx="16" fill="#c6d7f4"/><circle cx="195" cy="57" r="4" fill="#7694c4"/><circle cx="210" cy="57" r="4" fill="#7694c4"/><rect x="195" y="91" width="91" height="70" rx="9" fill="#8bb4ea"/><path d="m205 148 24-27 17 18 14-13 18 22" fill="none" stroke="#f4f8ff" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"/><rect x="301" y="92" width="104" height="12" rx="6" fill="#b9c9e4"/><rect x="301" y="116" width="84" height="10" rx="5" fill="#cbd7e9"/><rect x="301" y="137" width="95" height="10" rx="5" fill="#cbd7e9"/><rect x="195" y="174" width="210" height="8" rx="4" fill="#bbcbe3"/></g>',
    'quiz' => '<g transform="rotate(5 300 130)"><rect x="190" y="30" width="220" height="190" rx="20" fill="#f7f4ff"/><rect x="190" y="30" width="220" height="39" rx="20" fill="#d8c8f5"/><text x="215" y="56" fill="#5c4a8f" font-size="16" font-family="Arial" font-weight="700">RANDOM QUIZ</text><text x="215" y="96" fill="#38415c" font-size="14" font-family="Arial" font-weight="700">Planet terbesar di tata surya?</text><rect x="210" y="112" width="82" height="34" rx="9" fill="#d7e8ff"/><rect x="302" y="112" width="87" height="34" rx="9" fill="#e6dcfa"/><rect x="210" y="157" width="82" height="34" rx="9" fill="#d8f1e7"/><rect x="302" y="157" width="87" height="34" rx="9" fill="#ffe2c9"/><text x="228" y="134" fill="#4a638a" font-size="13" font-family="Arial">A · Bumi</text><text x="319" y="134" fill="#66538d" font-size="13" font-family="Arial">B · Mars</text><text x="228" y="179" fill="#38785d" font-size="13" font-family="Arial" font-weight="700">C · Jupiter ✓</text><text x="319" y="179" fill="#9a6849" font-size="13" font-family="Arial">D · Venus</text></g>',
    'network' => '<g stroke="#99ceff" stroke-width="3" fill="none"><path d="M180 144 280 83l113 30-58 79-155-48 213-31-58 79"/><rect x="145" y="125" width="58" height="43" rx="10" fill="#234e80"/><rect x="250" y="58" width="58" height="43" rx="10" fill="#29619a"/><rect x="365" y="93" width="58" height="43" rx="10" fill="#234e80"/><rect x="305" y="171" width="58" height="43" rx="10" fill="#29619a"/><circle cx="174" cy="146" r="7" fill="#c5e5ff"/><circle cx="279" cy="79" r="7" fill="#c5e5ff"/><circle cx="394" cy="114" r="7" fill="#c5e5ff"/><circle cx="334" cy="192" r="7" fill="#c5e5ff"/></g><text x="250" y="240" fill="#b9dcff" font-size="12" font-family="Arial" letter-spacing="3">IP · HTTP · DNS</text>',
    'audio' => '<g fill="#a8e2ff"><rect x="150" y="112" width="10" height="38" rx="5"/><rect x="169" y="91" width="10" height="80" rx="5"/><rect x="188" y="77" width="10" height="108" rx="5"/><rect x="207" y="96" width="10" height="70" rx="5"/><rect x="226" y="63" width="10" height="137" rx="5"/><rect x="245" y="85" width="10" height="96" rx="5"/><rect x="264" y="102" width="10" height="61" rx="5"/><rect x="283" y="56" width="10" height="148" rx="5"/><rect x="302" y="77" width="10" height="112" rx="5"/><rect x="321" y="97" width="10" height="73" rx="5"/><rect x="340" y="69" width="10" height="125" rx="5"/><rect x="359" y="91" width="10" height="82" rx="5"/><rect x="378" y="108" width="10" height="48" rx="5"/><rect x="397" y="99" width="10" height="68" rx="5"/><rect x="416" y="115" width="10" height="34" rx="5"/></g><text x="224" y="232" fill="#c5e9ff" font-size="14" font-family="Arial" font-weight="700" letter-spacing="4">TEXT  →  AUDIO</text>',
    'vision' => '<rect x="210" y="38" width="180" height="155" rx="18" fill="#173c68" stroke="#80c8ff" stroke-width="4"/><rect x="228" y="55" width="144" height="118" rx="10" fill="none" stroke="#8dcfff" stroke-dasharray="6 5"/><circle cx="300" cy="112" r="34" fill="none" stroke="#a8dcff" stroke-width="8"/><circle cx="300" cy="112" r="18" fill="#7fc5f1"/><path d="M210 113h180" stroke="#80c8ff" stroke-width="4"/><text x="230" y="224" fill="#c5e9ff" font-size="14" font-family="Arial" font-weight="700" letter-spacing="3">OBJECT DETECTION</text>',
    'chess' => '<g transform="rotate(-8 300 130)"><rect x="214" y="37" width="172" height="172" rx="3" fill="#e8d0a7" stroke="#d7b889" stroke-width="8"/><path fill="#9d754a" d="M214 37h43v43h-43zm86 0h43v43h-43zm43 43h43v43h-43zm-86 0h43v43h-43zm-43 43h43v43h-43zm86 0h43v43h-43zm43 43h43v43h-43zm-86 0h43v43h-43z"/><text x="267" y="76" font-size="34" fill="#142236">♛</text><text x="310" y="119" font-size="34" fill="#142236">♟</text><text x="267" y="162" font-size="34" fill="#142236">♞</text><text x="353" y="162" font-size="34" fill="#f9f3e7">♙</text><text x="310" y="205" font-size="34" fill="#f9f3e7">♔</text></g>',
    'snake' => '<rect x="182" y="37" width="236" height="184" rx="12" fill="#122d46" stroke="#a3d8ff" stroke-width="4"/><path d="M182 83h236M229 37v184M276 37v184M323 37v184M370 37v184M182 129h236M182 175h236" stroke="#ffffff22" stroke-width="2"/><g fill="#69b7ff"><rect x="224" y="112" width="34" height="28" rx="5"/><rect x="266" y="112" width="34" height="28" rx="5"/><rect x="308" y="112" width="34" height="28" rx="5"/><rect x="350" y="112" width="34" height="28" rx="5"/></g><circle cx="368" cy="72" r="12" fill="#ffb562"/><circle cx="362" cy="69" r="2" fill="#25364c"/><circle cx="374" cy="69" r="2" fill="#25364c"/>',
    'music' => '<circle cx="245" cy="132" r="68" fill="#172333" stroke="#617c91" stroke-width="8"/><circle cx="245" cy="132" r="53" fill="none" stroke="#35495b" stroke-width="5"/><circle cx="245" cy="132" r="39" fill="none" stroke="#35495b" stroke-width="4"/><circle cx="245" cy="132" r="15" fill="#dca56d"/><circle cx="245" cy="132" r="5" fill="#303744"/><path d="M323 115h122" stroke="#f0c992" stroke-width="7" stroke-linecap="round"/><path d="M332 194v-29m18 29v-48m18 48v-34m18 34v-59m18 59v-39m18 39v-25" stroke="#f6bd70" stroke-width="8" stroke-linecap="round"/><text x="356" y="104" fill="#ffe0a6" font-size="43" font-family="Arial">♫</text>',
    'crossword' => '<g transform="rotate(6 300 130)"><rect x="222" y="40" width="156" height="178" fill="#f2f6f7" stroke="#18384b" stroke-width="8"/><path d="M261 40v178M300 40v178M339 40v178M222 84h156M222 128h156M222 172h156" stroke="#29485b" stroke-width="5"/><path d="M300 40h39v44h-39zm-78 44h39v44h-39zm117 44h39v44h-39zm-78 44h39v46h-39z" fill="#29485b"/><g fill="#24739a" font-family="Arial" font-size="22" font-weight="700"><text x="267" y="76">M</text><text x="306" y="76">U</text><text x="346" y="76">L</text><text x="267" y="120">E</text><text x="306" y="120">D</text><text x="346" y="120">A</text><text x="306" y="164">A</text><text x="306" y="207">A</text></g></g>',
    'tetris' => '<rect x="208" y="32" width="184" height="194" fill="#142a46" stroke="#7ab5ed" stroke-width="4"/><path d="M254 32v194M300 32v194M346 32v194M208 80h184M208 128h184M208 176h184" stroke="#ffffff24" stroke-width="2"/><g fill="#80baff"><rect x="258" y="133" width="38" height="38" rx="5"/><rect x="304" y="133" width="38" height="38" rx="5"/><rect x="350" y="133" width="38" height="38" rx="5"/></g><rect x="304" y="85" width="38" height="38" rx="5" fill="#d5f0ff"/><rect x="258" y="85" width="38" height="38" rx="5" fill="#5591cc"/><circle cx="278" cy="60" r="12" fill="#ffb36b"/>',
    'exam' => '<g transform="rotate(-4 300 130)"><rect x="188" y="37" width="224" height="178" rx="15" fill="#edf2ff"/><rect x="188" y="37" width="224" height="36" rx="15" fill="#b8c9eb"/><text x="210" y="61" fill="#33496d" font-size="14" font-family="Arial" font-weight="700">KARTU PESERTA UJIAN</text><circle cx="249" cy="125" r="34" fill="#98b4dc"/><circle cx="249" cy="115" r="12" fill="#e9f1ff"/><path d="M225 150c6-22 42-22 48 0" fill="#e9f1ff"/><rect x="300" y="99" width="84" height="10" rx="5" fill="#8da5cb"/><rect x="300" y="121" width="66" height="8" rx="4" fill="#b2c2dc"/><rect x="300" y="140" width="74" height="8" rx="4" fill="#b2c2dc"/><rect x="210" y="176" width="180" height="7" rx="4" fill="#c0cde2"/></g>',
    'history' => '<circle cx="300" cy="60" r="28" fill="#f4c27e"/><path d="M175 203h250M193 190V111h214v79M176 111l124-52 124 52z" fill="#e1c49a" stroke="#f1ddbb" stroke-width="5"/><path d="M220 125v57M260 125v57M300 125v57M340 125v57M380 125v57" stroke="#8b6a48" stroke-width="13"/><path d="M182 111h236M209 99h182" stroke="#f9e9cc" stroke-width="6"/><text x="251" y="236" fill="#f5dfbd" font-size="13" font-family="Arial" font-weight="700" letter-spacing="3">JELAJAH SEJARAH</text>',
  ];
  $content = $art[$icon] ?? '<rect x="210" y="45" width="180" height="170" rx="18" fill="#eaf1ff"/><path d="M245 100h110M245 130h110M245 160h70" stroke="#7894be" stroke-width="12" stroke-linecap="round"/>';
  return '<svg viewBox="0 0 600 260" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">' . $content . '</svg>';
};
$projectUrl = static function (string $folder) use ($projectEntryFiles): string {
  $entryFile = $projectEntryFiles[$folder] ?? null;
  if ($entryFile !== null && is_file(__DIR__ . '/projects/' . $folder . '/' . $entryFile)) {
    return 'projects/' . rawurlencode($folder) . '/' . rawurlencode($entryFile);
  }
  return 'projects/' . rawurlencode($folder) . '/';
};
$dbOnline = false;
try {
  $pdo = db();
  $dbOnline = true;
  $pdo->exec("CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    folder_name VARCHAR(100) NOT NULL UNIQUE,
    title VARCHAR(150) NOT NULL,
    description TEXT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
  $stmt = $pdo->prepare("
    INSERT INTO projects (folder_name,title,description,sort_order)
    VALUES (?,?,?,?)
    ON DUPLICATE KEY UPDATE title=VALUES(title), description=VALUES(description), sort_order=VALUES(sort_order)
  ");
  foreach ($projects as $i => $p) $stmt->execute([$p[0],$p[1],$p[2],$i+1]);
  $rows = $pdo->query("SELECT folder_name,title,description FROM projects ORDER BY sort_order,id")->fetchAll();
  if ($rows) {
    $projects = array_map(fn($r) => [$r['folder_name'],$r['title'],$r['description']], $rows);
  }
} catch (Throwable $e) { /* Portal tetap bisa dibuka saat database belum dikonfigurasi. */ }
$projects = array_map(static function (array $project) use ($projectUrl, $projectIcons, $projectIconSvg, $projectCategories): array {
  $icon = $projectIcons[$project[0]] ?? ['folder', 'Projek', 'folder'];
  $icon[] = $projectIconSvg($icon[0]);
  $category = $projectCategories[$project[0]] ?? 'web-database';
  return [$project[0], $project[1], $project[2], $projectUrl($project[0]), $icon, $category];
}, $projects);
$categoryCounts = array_fill_keys(array_keys($categoryLabels), 0);
foreach ($projects as $project) {
  $categoryCounts[$project[5]]++;
}
?>
<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Ruang Projek — Kumpulan Tugas</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{--bg:#0b1020;--panel:#121a2d;--line:#26334d;--muted:#9aa8c1;--white:#f4f7ff;--accent:#8b9cff;--mint:#6ee7c2}
*{box-sizing:border-box}body{margin:0;background:radial-gradient(ellipse at 80% -10%,#27346a 0,transparent 36%),var(--bg);color:var(--white);font-family:'DM Sans',sans-serif;min-height:100vh}
.wrap{width:min(1440px,calc(100% - 64px));margin:auto}.top{display:flex;justify-content:space-between;align-items:center;padding:28px 0;border-bottom:1px solid #ffffff14}
.brand{display:flex;gap:12px;align-items:center;font-weight:800;letter-spacing:-.4px}.logo{width:38px;height:38px;border-radius:12px;background:linear-gradient(135deg,#9ba9ff,#6576e8);display:grid;place-items:center;color:#10172b;font-size:20px}
.db{font-size:12px;color:var(--muted);border:1px solid var(--line);padding:8px 12px;border-radius:30px}.dot{display:inline-block;width:7px;height:7px;border-radius:50%;background:<?= $dbOnline ? '#6ee7c2' : '#f5bd65' ?>;margin-right:7px}
.hero{padding:70px 0 38px}.eyebrow{color:var(--mint);font-size:12px;font-weight:800;letter-spacing:2px;text-transform:uppercase}.hero h1{font:700 clamp(38px,6vw,64px)/1.04 'Space Grotesk';letter-spacing:-2.5px;margin:14px 0}.hero p{color:var(--muted);max-width:580px;line-height:1.7;margin:0}
.tools{display:flex;gap:12px;align-items:center;margin:25px 0 22px}.search{flex:1;max-width:430px;background:#121a2d;border:1px solid var(--line);border-radius:12px;padding:13px 15px;color:white;font:inherit;outline:none}.search:focus{border-color:var(--accent)}.count{color:var(--muted);font-size:13px}
.grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;padding-bottom:70px}.card{height:310px;background:linear-gradient(145deg,#17223a,#11192b);border:1px solid var(--line);border-radius:18px;overflow:hidden;display:flex;flex-direction:column;transition:transform .25s ease,border-color .25s ease,box-shadow .25s ease,color .25s ease;color:inherit;text-decoration:none}.card:hover{transform:translateY(-7px);border-color:#7284ed;box-shadow:0 18px 42px #0005}.card:focus-visible{outline:2px solid var(--accent);outline-offset:3px}.cardvisual{height:155px;min-height:155px;position:relative;display:grid;place-items:center;overflow:hidden;background:linear-gradient(135deg,#315da5,#1c3568);transition:filter .25s ease}.cardvisual.asset{background:linear-gradient(135deg,#5874c2,#202b5f)}.cardvisual.web{background:linear-gradient(135deg,#8b63b7,#394c87)}.cardvisual.code{background:linear-gradient(135deg,#4b82c3,#263c68)}.cardvisual.number{background:linear-gradient(135deg,#3d8ca2,#214166)}.cardvisual.audio{background:linear-gradient(135deg,#3e75ae,#22375f)}.cardvisual.chess{background:linear-gradient(135deg,#c48b56,#60462f)}.cardvisual.snake{background:linear-gradient(135deg,#58a875,#235e52)}.cardvisual.music{background:linear-gradient(135deg,#bb6aa7,#5a3d82)}.cardvisual.card{background:linear-gradient(135deg,#8b79bc,#394a82)}.cardvisual.blocks{background:linear-gradient(135deg,#5d87c4,#263765)}.cardvisual.exam{background:linear-gradient(135deg,#6a78b9,#29345e)}.cardvisual.history{background:linear-gradient(135deg,#c19a6b,#5d4c38)}.cardvisual.folder{background:linear-gradient(135deg,#5f78ad,#26365a)}.cardvisual:before,.cardvisual:after{content:'';position:absolute;border:1px solid #ffffff26;border-radius:50%;width:180px;height:180px;transition:transform .35s ease,opacity .35s ease}.cardvisual:after{width:110px;height:110px}.card:hover .cardvisual:before{transform:scale(1.12);opacity:.8}.card:hover .cardvisual:after{transform:scale(.88);opacity:1}.projecticon{position:relative;z-index:1;width:82px;height:82px;border:1px solid #ffffff55;border-radius:22px;display:grid;place-items:center;color:#fff;background:#ffffff18;box-shadow:0 18px 38px #0a102655,0 0 30px #ffffff12;backdrop-filter:blur(4px);transition:transform .28s cubic-bezier(.2,.8,.2,1),background .25s ease,box-shadow .25s ease}.projecticon svg{width:52px;height:52px}.card:hover .projecticon{transform:scale(1.1) rotate(-3deg);background:#ffffff22;box-shadow:0 22px 42px #0a102688,0 0 34px #aebaff55}.cardbody{height:155px;padding:20px 21px 18px;display:flex;flex-direction:column}.cardtop{display:flex;justify-content:space-between;align-items:center}.num{font:700 11px 'Space Grotesk';color:#aebaff;background:#29345c;padding:7px 10px;border-radius:8px}.arrow{color:#aebaff;font-size:20px;transition:transform .25s ease,color .25s ease}.card:hover .arrow{transform:translate(4px,-4px);color:#fff}.card h2{font:600 19px 'Space Grotesk';margin:16px 0 7px}.card p{color:var(--muted);font-size:13px;line-height:1.5;margin:0 0 18px}.open{margin-top:auto;color:var(--mint);font-size:13px;font-weight:700;transition:color .25s ease,letter-spacing .25s ease}.card:hover .open{color:white;letter-spacing:.2px}
.cardvisual{display:block;background-color:#1c3568;background-image:linear-gradient(#ffffff0c 1px,transparent 1px),linear-gradient(90deg,#ffffff0c 1px,transparent 1px);background-size:28px 28px}.cardvisual.asset{background-color:#263762}.cardvisual.web{background-color:#544283}.cardvisual.code{background-color:#263c68}.cardvisual.number{background-color:#214166}.cardvisual.audio{background-color:#24456c}.cardvisual.chess{background-color:#916b48}.cardvisual.snake{background-color:#60463f}.cardvisual.music{background-color:#1d3d60}.cardvisual.card{background-color:#668092}.cardvisual.blocks{background-color:#263765}.cardvisual.exam{background-color:#314566}.cardvisual.history{background-color:#80664b}.cardvisual:before,.cardvisual:after{display:none}.projecticon{position:absolute;inset:0;width:100%;height:100%;border:0;border-radius:0;display:block;background:none;box-shadow:none;backdrop-filter:none}.projecticon svg{width:100%;height:100%;overflow:visible;filter:drop-shadow(0 10px 12px #09132255);transition:transform .35s cubic-bezier(.2,.8,.2,1),filter .35s ease}.card:hover .projecticon{transform:none;background:none;box-shadow:none}.card:hover .projecticon svg{transform:scale(1.06) translateY(-2px);filter:drop-shadow(0 15px 15px #09132288)}.visual-label{position:absolute;z-index:2;left:14px;top:14px;padding:7px 10px;border:1px solid #ffffff25;border-radius:7px;background:#101a2bd9;color:#f4f7ff;font:700 10px 'Space Grotesk';letter-spacing:.8px;box-shadow:0 4px 12px #09132233}
.categorybar{margin:28px 0 22px}.category-top{display:flex;justify-content:space-between;align-items:flex-start;gap:24px}.category-heading h2{font:700 30px 'Space Grotesk';margin:0 0 5px}.category-heading p{color:var(--muted);font-size:14px;margin:0 0 22px}.category-top .tools{width:min(430px,45%);margin:0}.category-top .search{width:100%;max-width:none;flex:none}.category-filters{display:flex;flex-wrap:wrap;gap:10px}.category-btn{display:inline-flex;align-items:center;gap:10px;padding:10px 15px;border:1px solid #2b3c58;border-radius:11px;background:#121e33;color:#c6d4ec;font:600 14px 'DM Sans',sans-serif;cursor:pointer;transition:background .2s ease,border-color .2s ease,color .2s ease,transform .2s ease}.category-btn:hover{border-color:#7188bf;background:#192a47;transform:translateY(-1px)}.category-btn:focus-visible{outline:2px solid var(--accent);outline-offset:3px}.category-btn[aria-pressed=true]{background:#8dbbff;border-color:#8dbbff;color:#0c1a31}.category-count{min-width:21px;padding:3px 6px;border-radius:6px;background:#ffffff14;color:inherit;text-align:center;font-size:12px;font-weight:700}.category-btn[aria-pressed=true] .category-count{background:#6599e7;color:#102144}.grid{gap:24px}.card{height:340px}.card[hidden]{display:none!important}.cardbody{height:auto;min-height:185px;padding:20px 21px 24px}.cardvisual.puzzle{background-color:#668092}
.creator{display:flex;align-items:center;gap:11px;margin-top:24px}.creator-avatar{width:38px;height:38px;display:grid;place-items:center;border:1px solid #aebaff66;border-radius:50%;background:linear-gradient(135deg,#9ba9ff,#6576e8);color:#10172b;font:700 12px 'Space Grotesk';box-shadow:0 7px 20px #0003}.creator-info{display:flex;flex-direction:column;gap:3px}.creator-label{color:var(--muted);font-size:10px;font-weight:700;letter-spacing:1.2px}.creator-name{color:var(--white);font-size:14px;font-weight:700}
html{scroll-behavior:smooth;scroll-padding-top:110px}.top{position:sticky;top:0;z-index:20;background:transparent;border-bottom:0;backdrop-filter:none}.top:before{content:'';position:absolute;z-index:-1;top:0;bottom:0;left:50%;width:100vw;transform:translateX(-50%);background:#0b1020ed;border-bottom:1px solid #ffffff14;backdrop-filter:blur(14px);pointer-events:none}.main-nav{display:flex;align-items:center;gap:8px}.main-nav a{padding:9px 13px;border:1px solid transparent;border-radius:10px;color:var(--muted);font-size:14px;font-weight:600;text-decoration:none;transition:background .2s ease,border-color .2s ease,color .2s ease}.main-nav a:hover,.main-nav a:focus-visible{background:#ffffff0b;border-color:var(--line);color:var(--white)}.main-nav a:focus-visible{outline:2px solid var(--accent);outline-offset:2px}
@media(max-width:540px){.wrap{width:calc(100% - 32px)}}
@media(max-width:540px){.category-top{flex-direction:column;align-items:stretch}.category-top .tools{width:100%}}
footer{border-top:1px solid #ffffff14;padding:22px 0 32px;color:#73819c;font-size:12px;display:flex;justify-content:space-between}
@media(max-width:800px){.grid{grid-template-columns:repeat(2,1fr)}}@media(max-width:540px){.grid{grid-template-columns:1fr}.hero{padding-top:48px}.top{align-items:flex-start;gap:12px;flex-direction:column}footer{gap:8px;flex-direction:column}}
body,body *{font-family:'Playfair Display',serif!important}
body{font-size:17px}.brand{font-size:24px}.db,.main-nav a,.category-btn,.card p,.category-heading p{font-size:15px}.eyebrow{font-size:13px}.hero h1{font-size:clamp(40px,6.2vw,68px)}.hero p{font-size:17px}.category-heading h2{font-size:32px}.num,.visual-label{font-size:12px}.card h2{font-size:20px}.open,.creator-name{font-size:15px}.creator-label{font-size:11px}.category-count{font-size:13px}footer{font-size:13px}
</style></head><body><div class="wrap">
<header class="top"><div class="brand">WooProject</div><nav class="main-nav" aria-label="Navigasi utama"><a href="#beranda">Beranda</a><a href="#daftar-tugas">Daftar Tugas</a></nav><div class="db"><span class="dot"></span><?= $dbOnline ? 'Database MySQL terhubung' : 'Mode lokal · database belum terhubung' ?></div></header>
<section class="hero" id="beranda"><div class="eyebrow">Project collection / 2026</div><h1>Semua projek,<br>ada di satu tempat.</h1><p>Portal untuk membuka dan mengelola kumpulan projek tugas. Pilih projek yang ingin dijalankan dari daftar di bawah.</p><div class="creator"><span class="creator-avatar" aria-hidden="true">MF</span><div class="creator-info"><span class="creator-label">DIBUAT OLEH</span><strong class="creator-name"><?= htmlspecialchars($creatorName,ENT_QUOTES) ?></strong></div></div></section>
<section class="categorybar" id="daftar-tugas" aria-labelledby="category-title">
 <div class="category-top">
  <div class="category-heading"><h2 id="category-title">Daftar tugas</h2><p id="results-summary">Menampilkan semua <?= count($projects) ?> tugas</p></div>
  <div class="tools"><input id="search" class="search" type="search" placeholder="Cari Projek" aria-label="Cari projek"></div>
 </div>
 <div class="category-filters" role="group" aria-label="Filter kategori projek">
  <button class="category-btn" type="button" data-category="all" aria-pressed="true">Semua <span class="category-count"><?= count($projects) ?></span></button>
  <?php foreach($categoryLabels as $categoryKey => $categoryLabel): ?>
  <button class="category-btn" type="button" data-category="<?= htmlspecialchars($categoryKey,ENT_QUOTES) ?>" aria-pressed="false"><?= htmlspecialchars($categoryLabel) ?> <span class="category-count"><?= $categoryCounts[$categoryKey] ?></span></button>
  <?php endforeach; ?>
 </div>
</section>
<main class="grid" id="grid">
<?php foreach($projects as $i=>$p): ?>
<a class="card" data-search="<?= htmlspecialchars(strtolower($p[1].' '.$p[2]),ENT_QUOTES) ?>" data-category="<?= htmlspecialchars($p[5],ENT_QUOTES) ?>" href="<?= htmlspecialchars($p[3],ENT_QUOTES) ?>">
 <div class="cardvisual <?= htmlspecialchars($p[4][2],ENT_QUOTES) ?>" aria-hidden="true">
  <span class="visual-label">TUGAS <?= str_pad((string)($i+1),2,'0',STR_PAD_LEFT) ?></span>
  <div class="projecticon"><?= $p[4][3] ?></div>
 </div>
 <div class="cardbody">
  <div class="cardtop"><span class="num">PROJEK <?= str_pad((string)($i+1),2,'0',STR_PAD_LEFT) ?></span></div>
  <h2><?= htmlspecialchars($p[1]) ?></h2><p><?= htmlspecialchars($p[4][1].' · '.$p[2]) ?></p>
  <span class="open">Buka projek</span>
 </div>
</a>
<?php endforeach; ?>
</main>
<footer><span>RUANG PROJEK · Personal project hub</span><span>Dibuat untuk mengakses semua tugas dari satu portal.</span></footer>
</div>
<script>
const input=document.getElementById('search'),cards=[...document.querySelectorAll('.card')];
const categoryButtons=[...document.querySelectorAll('.category-btn')],summary=document.getElementById('results-summary');
let activeCategory='all';
function updateProjects(){
 const query=input.value.toLowerCase().trim();
 let visible=0;
 cards.forEach(card=>{
  const matchesCategory=activeCategory==='all'||card.dataset.category===activeCategory;
  const matchesSearch=card.dataset.search.includes(query);
  card.hidden=!(matchesCategory&&matchesSearch);
  if(!card.hidden) visible++;
 });
 summary.textContent=visible===cards.length&&activeCategory==='all'&&!query
  ?`Menampilkan semua ${cards.length} tugas`
  :visible===0?'Tidak ada tugas ditemukan':`Menampilkan ${visible} dari ${cards.length} tugas`;
}
input.addEventListener('input',updateProjects);
categoryButtons.forEach(button=>button.addEventListener('click',()=>{
 activeCategory=button.dataset.category;
 categoryButtons.forEach(item=>item.setAttribute('aria-pressed',String(item===button)));
 updateProjects();
}));
</script></body></html>