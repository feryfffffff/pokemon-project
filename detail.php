<?php
function getPokemonDetail($nameOrId) {
    $url = "https://pokeapi.co/api/v2/pokemon/" . strtolower($nameOrId);
    $response = @file_get_contents($url);
    if (!$response) return null;
    return json_decode($response, true);
}

function getPokemonSpecies($id) {
    $url = "https://pokeapi.co/api/v2/pokemon-species/$id";
    $response = @file_get_contents($url);
    if (!$response) return null;
    return json_decode($response, true);
}

function getTipeColor($type) {
    $colors = [
        'fire' => '#FF6B35', 'water' => '#4FC3F7', 'grass' => '#81C784',
        'electric' => '#FFD54F', 'ice' => '#80DEEA', 'fighting' => '#EF5350',
        'poison' => '#CE93D8', 'ground' => '#BCAAA4', 'flying' => '#90CAF9',
        'psychic' => '#F48FB1', 'bug' => '#AED581', 'rock' => '#A1887F',
        'ghost' => '#7E57C2', 'dragon' => '#5C6BC0', 'dark' => '#546E7A',
        'steel' => '#90A4AE', 'fairy' => '#F8BBD9', 'normal' => '#BDBDBD',
        'shadow' => '#424242', 'unknown' => '#757575',
    ];
    return $colors[$type] ?? '#9E9E9E';
}

function getStatColor($val) {
    if ($val >= 100) return '#81C784';
    if ($val >= 70) return '#FFD54F';
    if ($val >= 50) return '#FF6B35';
    return '#EF5350';
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header('Location: index.php'); exit; }

$pokemon = getPokemonDetail($id);
if (!$pokemon) { header('Location: index.php'); exit; }

$species = getPokemonSpecies($id);

// Ambil deskripsi bahasa Inggris
$description = '';
if ($species) {
    foreach ($species['flavor_text_entries'] as $entry) {
        if ($entry['language']['name'] === 'en') {
            $description = str_replace(["\n", "\f", "\r"], ' ', $entry['flavor_text']);
            break;
        }
    }
}

// Data pokemon
$name = $pokemon['name'];
$types = $pokemon['types'];
$stats = $pokemon['stats'];
$abilities = $pokemon['abilities'];
$height = $pokemon['height'] / 10; // dm to m
$weight = $pokemon['weight'] / 10; // hg to kg
$mainType = $types[0]['type']['name'];
$mainColor = getTipeColor($mainType);

$sprite = $pokemon['sprites']['other']['official-artwork']['front_default']
    ?? $pokemon['sprites']['front_default']
    ?? "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/{$id}.png";
$spriteBack = $pokemon['sprites']['back_default'] ?? null;
$spriteShiny = $pokemon['sprites']['other']['official-artwork']['front_shiny'] ?? null;

// Prev / Next
$prevId = $id > 1 ? $id - 1 : null;
$nextId = $id + 1;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= ucfirst($name) ?> — PokéDex</title>
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Exo+2:wght@300;400;600;900&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg: #0a0a0f;
            --surface: #12121a;
            --surface2: #1a1a26;
            --border: #2a2a3a;
            --text: #e8e8f0;
            --text-muted: #6b6b8a;
            --accent: #FFD700;
            --main: <?= $mainColor ?>;
            --glow: <?= $mainColor ?>33;
        }
        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'Exo 2', sans-serif;
            min-height: 100vh;
        }

        /* HEADER */
        header {
            background: rgba(10,10,15,0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 0 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .header-inner {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            gap: 1rem;
            height: 65px;
        }
        .back-btn {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--text-muted);
            text-decoration: none;
            font-family: 'Rajdhani', sans-serif;
            font-size: 0.95rem;
            font-weight: 600;
            letter-spacing: 1px;
            transition: color 0.2s;
        }
        .back-btn:hover { color: var(--accent); }
        .logo {
            font-family: 'Rajdhani', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--accent);
            text-decoration: none;
            letter-spacing: 2px;
            text-shadow: 0 0 15px rgba(255,215,0,0.4);
        }
        .logo span { color: #FF6B35; }
        .spacer { flex: 1; }

        /* NAV PREV/NEXT */
        .nav-pokemon {
            display: flex;
            gap: 0.5rem;
        }
        .nav-btn {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.4rem 0.9rem;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text-muted);
            text-decoration: none;
            font-family: 'Rajdhani', sans-serif;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 1px;
            transition: all 0.2s;
        }
        .nav-btn:hover { border-color: var(--main); color: var(--main); }

        /* MAIN LAYOUT */
        main {
            max-width: 1100px;
            margin: 0 auto;
            padding: 2rem;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: 380px 1fr;
            gap: 2rem;
            align-items: start;
        }

        /* LEFT PANEL */
        .left-panel {
            position: sticky;
            top: 85px;
        }
        .pokemon-showcase {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 24px;
            overflow: hidden;
            position: relative;
        }
        .showcase-bg {
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at 50% 30%, <?= $mainColor ?>20, transparent 70%);
        }
        .pokemon-number {
            position: absolute;
            top: 16px;
            left: 20px;
            font-family: 'Rajdhani', sans-serif;
            font-size: 3rem;
            font-weight: 700;
            color: rgba(255,255,255,0.06);
            letter-spacing: 2px;
        }
        .pokemon-main-img {
            position: relative;
            width: 100%;
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .pokemon-main-img img {
            width: 75%;
            height: 75%;
            object-fit: contain;
            filter: drop-shadow(0 8px 24px <?= $mainColor ?>66);
            transition: transform 0.3s;
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        /* SPRITE KECIL */
        .sprite-alts {
            display: flex;
            gap: 0.75rem;
            padding: 0 1.5rem 1.5rem;
            justify-content: center;
        }
        .sprite-alt {
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 0.5rem;
            cursor: pointer;
            transition: border-color 0.2s;
        }
        .sprite-alt:hover { border-color: var(--main); }
        .sprite-alt img { width: 50px; height: 50px; object-fit: contain; }
        .sprite-alt-label {
            font-size: 0.65rem;
            color: var(--text-muted);
            text-align: center;
            margin-top: 0.2rem;
            font-family: 'Rajdhani', sans-serif;
        }

        /* INFO BOX */
        .info-box {
            padding: 1.25rem 1.5rem;
            border-top: 1px solid var(--border);
        }
        .pokemon-name-big {
            font-family: 'Rajdhani', sans-serif;
            font-size: 2rem;
            font-weight: 700;
            text-transform: capitalize;
            letter-spacing: 2px;
            color: var(--text);
        }
        .pokemon-types-big {
            display: flex;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }
        .type-tag {
            padding: 0.3rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: capitalize;
            letter-spacing: 0.5px;
        }
        .phys-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
            margin-top: 1rem;
        }
        .phys-item {
            background: var(--surface2);
            border-radius: 10px;
            padding: 0.6rem 0.75rem;
            text-align: center;
        }
        .phys-label {
            font-size: 0.7rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-family: 'Rajdhani', sans-serif;
        }
        .phys-val {
            font-size: 1.1rem;
            font-weight: 700;
            font-family: 'Rajdhani', sans-serif;
            color: var(--main);
            margin-top: 0.1rem;
        }

        /* RIGHT PANEL */
        .right-panel { display: flex; flex-direction: column; gap: 1.5rem; }

        .section-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 1.5rem;
        }
        .section-title {
            font-family: 'Rajdhani', sans-serif;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--main);
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid var(--border);
        }

        /* DESCRIPTION */
        .description-text {
            line-height: 1.7;
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        /* STATS */
        .stats-list { display: flex; flex-direction: column; gap: 0.75rem; }
        .stat-row {
            display: grid;
            grid-template-columns: 120px 50px 1fr;
            align-items: center;
            gap: 0.75rem;
        }
        .stat-name {
            font-size: 0.8rem;
            color: var(--text-muted);
            text-transform: capitalize;
            font-family: 'Rajdhani', sans-serif;
            letter-spacing: 0.5px;
        }
        .stat-val {
            font-family: 'Rajdhani', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            text-align: right;
        }
        .stat-bar-bg {
            height: 8px;
            background: var(--border);
            border-radius: 8px;
            overflow: hidden;
        }
        .stat-bar {
            height: 100%;
            border-radius: 8px;
            transition: width 1s ease;
        }

        /* ABILITIES */
        .abilities-list { display: flex; flex-wrap: wrap; gap: 0.75rem; }
        .ability-badge {
            padding: 0.5rem 1rem;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 10px;
            font-size: 0.9rem;
            text-transform: capitalize;
            font-family: 'Rajdhani', sans-serif;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .ability-badge.hidden {
            border-style: dashed;
            color: var(--text-muted);
        }
        .ability-badge.hidden::before { content: "🔒 "; }

        /* MOVES */
        .moves-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
        }
        .move-tag {
            padding: 0.25rem 0.7rem;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 0.75rem;
            color: var(--text-muted);
            text-transform: capitalize;
            font-family: 'Exo 2', sans-serif;
        }

        @media (max-width: 800px) {
            .detail-grid { grid-template-columns: 1fr; }
            .left-panel { position: static; }
        }
    </style>
</head>
<body>

<header>
    <div class="header-inner">
        <a href="index.php" class="logo">POKÉ<span>DEX</span></a>
        <a href="index.php" class="back-btn">← Kembali</a>
        <div class="spacer"></div>
        <nav class="nav-pokemon">
            <?php if ($prevId): ?>
                <a href="detail.php?id=<?= $prevId ?>" class="nav-btn">← #<?= str_pad($prevId, 3, '0', STR_PAD_LEFT) ?></a>
            <?php endif; ?>
            <a href="detail.php?id=<?= $nextId ?>" class="nav-btn">#<?= str_pad($nextId, 3, '0', STR_PAD_LEFT) ?> →</a>
        </nav>
    </div>
</header>

<main>
    <div class="detail-grid">

        <!-- KIRI -->
        <div class="left-panel">
            <div class="pokemon-showcase">
                <div class="showcase-bg"></div>
                <div class="pokemon-number">#<?= str_pad($id, 3, '0', STR_PAD_LEFT) ?></div>
                <div class="pokemon-main-img">
                    <img id="mainSprite" src="<?= htmlspecialchars($sprite) ?>" alt="<?= htmlspecialchars($name) ?>">
                </div>

                <!-- Sprite alternatif -->
                <div class="sprite-alts">
                    <div class="sprite-alt" onclick="switchSprite('<?= htmlspecialchars($sprite) ?>')">
                        <img src="<?= htmlspecialchars($sprite) ?>" alt="Normal">
                        <div class="sprite-alt-label">Normal</div>
                    </div>
                    <?php if ($spriteShiny): ?>
                    <div class="sprite-alt" onclick="switchSprite('<?= htmlspecialchars($spriteShiny) ?>')">
                        <img src="<?= htmlspecialchars($spriteShiny) ?>" alt="Shiny">
                        <div class="sprite-alt-label">✨ Shiny</div>
                    </div>
                    <?php endif; ?>
                    <?php if ($spriteBack): ?>
                    <div class="sprite-alt" onclick="switchSprite('<?= htmlspecialchars($spriteBack) ?>')">
                        <img src="<?= htmlspecialchars($spriteBack) ?>" alt="Back">
                        <div class="sprite-alt-label">Back</div>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="info-box">
                    <div class="pokemon-name-big"><?= htmlspecialchars(ucfirst($name)) ?></div>
                    <div class="pokemon-types-big">
                        <?php foreach ($types as $t): ?>
                            <?php $tc = getTipeColor($t['type']['name']); ?>
                            <span class="type-tag" style="background: <?= $tc ?>22; color: <?= $tc ?>; border: 1px solid <?= $tc ?>55;">
                                <?= ucfirst($t['type']['name']) ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                    <div class="phys-info">
                        <div class="phys-item">
                            <div class="phys-label">Tinggi</div>
                            <div class="phys-val"><?= $height ?> m</div>
                        </div>
                        <div class="phys-item">
                            <div class="phys-label">Berat</div>
                            <div class="phys-val"><?= $weight ?> kg</div>
                        </div>
                        <div class="phys-item">
                            <div class="phys-label">Base Exp</div>
                            <div class="phys-val"><?= $pokemon['base_experience'] ?? '—' ?></div>
                        </div>
                        <div class="phys-item">
                            <div class="phys-label">Abilities</div>
                            <div class="phys-val"><?= count($abilities) ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- KANAN -->
        <div class="right-panel">

            <!-- DESKRIPSI -->
            <?php if ($description): ?>
            <div class="section-card">
                <div class="section-title">📖 Deskripsi</div>
                <p class="description-text"><?= htmlspecialchars($description) ?></p>
            </div>
            <?php endif; ?>

            <!-- BASE STATS -->
            <div class="section-card">
                <div class="section-title">📊 Base Stats</div>
                <div class="stats-list">
                    <?php foreach ($stats as $stat): ?>
                        <?php
                            $sName = $stat['stat']['name'];
                            $sVal = $stat['base_stat'];
                            $sMax = 255;
                            $sPct = round(($sVal / $sMax) * 100);
                            $sColor = getStatColor($sVal);
                            $sLabel = [
                                'hp' => 'HP',
                                'attack' => 'Attack',
                                'defense' => 'Defense',
                                'special-attack' => 'Sp. Attack',
                                'special-defense' => 'Sp. Defense',
                                'speed' => 'Speed',
                            ][$sName] ?? ucfirst($sName);
                        ?>
                        <div class="stat-row">
                            <span class="stat-name"><?= $sLabel ?></span>
                            <span class="stat-val" style="color: <?= $sColor ?>"><?= $sVal ?></span>
                            <div class="stat-bar-bg">
                                <div class="stat-bar" style="width: <?= $sPct ?>%; background: <?= $sColor ?>;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- ABILITIES -->
            <div class="section-card">
                <div class="section-title">⚡ Abilities</div>
                <div class="abilities-list">
                    <?php foreach ($abilities as $ab): ?>
                        <div class="ability-badge <?= $ab['is_hidden'] ? 'hidden' : '' ?>">
                            <?= ucfirst(str_replace('-', ' ', $ab['ability']['name'])) ?>
                            <?php if ($ab['is_hidden']): ?> <small style="color: var(--text-muted); font-size:0.7rem;">(Hidden)</small><?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- MOVES (20 pertama) -->
            <div class="section-card">
                <div class="section-title">⚔️ Moves (<?= count($pokemon['moves']) ?> total)</div>
                <div class="moves-grid">
                    <?php foreach (array_slice($pokemon['moves'], 0, 30) as $move): ?>
                        <span class="move-tag"><?= ucfirst(str_replace('-', ' ', $move['move']['name'])) ?></span>
                    <?php endforeach; ?>
                    <?php if (count($pokemon['moves']) > 30): ?>
                        <span class="move-tag" style="color: var(--accent);">+<?= count($pokemon['moves']) - 30 ?> lagi...</span>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</main>

<script>
function switchSprite(src) {
    const img = document.getElementById('mainSprite');
    img.style.opacity = '0';
    setTimeout(() => {
        img.src = src;
        img.style.opacity = '1';
    }, 200);
}
document.getElementById('mainSprite').style.transition = 'opacity 0.2s';
</script>
</body>
</html>
