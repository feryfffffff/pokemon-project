<?php
// Ambil daftar tipe/elemen pokemon dari PokeAPI
function getTipes() {
    $url = "https://pokeapi.co/api/v2/type?limit=18";
    $response = @file_get_contents($url);
    if (!$response) return [];
    $data = json_decode($response, true);
    $tipes = [];
    foreach ($data['results'] as $t) {
        $tipes[] = $t['name'];
    }
    return $tipes;
}

// Ambil list pokemon dengan limit dan offset
function getPokemonList($limit = 20, $offset = 0) {
    $url = "https://pokeapi.co/api/v2/pokemon?limit=$limit&offset=$offset";
    $response = @file_get_contents($url);
    if (!$response) return ['results' => [], 'count' => 0];
    return json_decode($response, true);
}

// Ambil detail satu pokemon
function getPokemonDetail($nameOrId) {
    $url = "https://pokeapi.co/api/v2/pokemon/" . strtolower($nameOrId);
    $response = @file_get_contents($url);
    if (!$response) return null;
    return json_decode($response, true);
}

// Ambil pokemon by tipe
function getPokemonByType($type) {
    $url = "https://pokeapi.co/api/v2/type/" . strtolower($type);
    $response = @file_get_contents($url);
    if (!$response) return [];
    $data = json_decode($response, true);
    $list = [];
    foreach (array_slice($data['pokemon'], 0, 20) as $p) {
        $list[] = $p['pokemon'];
    }
    return $list;
}

// Warna per tipe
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

// Handle request
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$filterType = isset($_GET['type']) ? trim($_GET['type']) : '';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

$pokemonList = [];
$totalCount = 0;
$searchError = '';

$tipes = getTipes();

if ($search !== '') {
    $detail = getPokemonDetail($search);
    if ($detail) {
        $pokemonList = [['name' => $detail['name'], 'url' => '']];
        $totalCount = 1;
    } else {
        $searchError = "Pokemon \"$search\" tidak ditemukan.";
    }
} elseif ($filterType !== '') {
    $raw = getPokemonByType($filterType);
    $pokemonList = $raw;
    $totalCount = count($raw);
} else {
    $data = getPokemonList($limit, $offset);
    $pokemonList = $data['results'];
    $totalCount = $data['count'];
}

// Ambil detail tiap pokemon untuk ditampilkan
$pokemonDetails = [];
foreach ($pokemonList as $p) {
    $name = $p['name'];
    $d = getPokemonDetail($name);
    if ($d) $pokemonDetails[] = $d;
}

$totalPages = ceil($totalCount / $limit);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PokéDex — Explore All Pokémon</title>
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
            --accent2: #FF6B35;
            --glow: rgba(255, 215, 0, 0.15);
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'Exo 2', sans-serif;
            min-height: 100vh;
            background-image:
                radial-gradient(ellipse at 20% 20%, rgba(255,107,53,0.05) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 80%, rgba(79,195,247,0.05) 0%, transparent 50%);
        }

        /* HEADER */
        header {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(10,10,15,0.92);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 0 2rem;
        }
        .header-inner {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            gap: 2rem;
            height: 70px;
        }
        .logo {
            font-family: 'Rajdhani', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--accent);
            text-decoration: none;
            letter-spacing: 2px;
            white-space: nowrap;
            text-shadow: 0 0 20px rgba(255,215,0,0.5);
        }
        .logo span { color: #FF6B35; }

        /* SEARCH BAR */
        .search-form {
            flex: 1;
            display: flex;
            gap: 0.5rem;
            max-width: 500px;
        }
        .search-input {
            flex: 1;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 0.5rem 1rem;
            color: var(--text);
            font-family: 'Exo 2', sans-serif;
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .search-input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--glow);
        }
        .search-input::placeholder { color: var(--text-muted); }
        .btn-search {
            background: var(--accent);
            color: #000;
            border: none;
            border-radius: 8px;
            padding: 0.5rem 1.2rem;
            font-family: 'Rajdhani', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            letter-spacing: 1px;
            transition: background 0.2s, transform 0.1s;
        }
        .btn-search:hover { background: #ffe033; transform: scale(1.03); }

        /* MAIN */
        main {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        /* HERO */
        .hero {
            text-align: center;
            padding: 2.5rem 0 1.5rem;
        }
        .hero h1 {
            font-family: 'Rajdhani', sans-serif;
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 700;
            letter-spacing: 4px;
            background: linear-gradient(135deg, #FFD700, #FF6B35);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hero p {
            color: var(--text-muted);
            margin-top: 0.5rem;
            font-size: 1rem;
        }

        /* FILTER TIPE */
        .filter-section {
            margin: 1.5rem 0;
        }
        .filter-label {
            font-family: 'Rajdhani', sans-serif;
            font-size: 0.85rem;
            letter-spacing: 2px;
            color: var(--text-muted);
            text-transform: uppercase;
            margin-bottom: 0.75rem;
        }
        .type-filters {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        .type-btn {
            padding: 0.3rem 0.9rem;
            border-radius: 20px;
            border: 1px solid transparent;
            font-family: 'Exo 2', sans-serif;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            text-transform: capitalize;
            text-decoration: none;
            transition: all 0.2s;
            letter-spacing: 0.5px;
        }
        .type-btn:hover { opacity: 0.8; transform: translateY(-1px); }
        .type-btn.active { border-color: white; box-shadow: 0 0 10px rgba(255,255,255,0.3); }
        .type-btn-all {
            background: var(--surface2);
            color: var(--text);
            border-color: var(--border);
        }
        .type-btn-all.active, .type-btn-all:hover { border-color: var(--accent); color: var(--accent); }

        /* ERROR */
        .error-box {
            background: rgba(239,83,80,0.1);
            border: 1px solid rgba(239,83,80,0.3);
            border-radius: 10px;
            padding: 1rem 1.5rem;
            color: #EF5350;
            margin: 1rem 0;
            text-align: center;
        }

        /* GRID */
        .pokemon-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 1.2rem;
            margin: 1.5rem 0;
        }

        /* CARD */
        .pokemon-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            text-decoration: none;
            color: inherit;
            transition: transform 0.25s, box-shadow 0.25s, border-color 0.25s;
            position: relative;
            display: block;
        }
        .pokemon-card:hover {
            transform: translateY(-6px);
            border-color: var(--accent);
            box-shadow: 0 12px 40px rgba(255,215,0,0.12), 0 4px 16px rgba(0,0,0,0.4);
        }
        .card-img-wrap {
            position: relative;
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .card-bg {
            position: absolute;
            inset: 0;
            opacity: 0.12;
        }
        .card-img {
            position: relative;
            width: 75%;
            height: 75%;
            object-fit: contain;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.5));
            transition: transform 0.3s;
        }
        .pokemon-card:hover .card-img { transform: scale(1.1) translateY(-3px); }
        .card-number {
            position: absolute;
            top: 8px;
            right: 10px;
            font-family: 'Rajdhani', sans-serif;
            font-size: 0.75rem;
            color: rgba(255,255,255,0.3);
            font-weight: 600;
        }
        .card-body {
            padding: 0.75rem 1rem 1rem;
        }
        .card-name {
            font-family: 'Rajdhani', sans-serif;
            font-size: 1.05rem;
            font-weight: 700;
            text-transform: capitalize;
            letter-spacing: 1px;
            margin-bottom: 0.4rem;
        }
        .card-types {
            display: flex;
            gap: 0.4rem;
            flex-wrap: wrap;
        }
        .type-badge {
            padding: 0.15rem 0.6rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: capitalize;
            letter-spacing: 0.5px;
            color: rgba(0,0,0,0.75);
        }

        /* STATS BAR MINI */
        .card-stat {
            margin-top: 0.6rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.7rem;
            color: var(--text-muted);
        }
        .stat-bar-wrap {
            flex: 1;
            height: 4px;
            background: var(--border);
            border-radius: 4px;
            overflow: hidden;
        }
        .stat-bar-fill {
            height: 100%;
            border-radius: 4px;
            background: var(--accent);
        }

        /* PAGINATION */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.5rem;
            margin: 2rem 0;
            flex-wrap: wrap;
        }
        .page-btn {
            min-width: 40px;
            height: 40px;
            padding: 0 0.75rem;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            text-decoration: none;
            font-family: 'Rajdhani', sans-serif;
            font-weight: 600;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }
        .page-btn:hover { border-color: var(--accent); color: var(--accent); }
        .page-btn.active { background: var(--accent); color: #000; border-color: var(--accent); }
        .page-btn.disabled { opacity: 0.3; pointer-events: none; }

        /* FOOTER */
        footer {
            text-align: center;
            padding: 2rem;
            color: var(--text-muted);
            font-size: 0.8rem;
            border-top: 1px solid var(--border);
            margin-top: 2rem;
        }

        /* LOADING SKELETON */
        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        /* RESULT INFO */
        .result-info {
            color: var(--text-muted);
            font-size: 0.85rem;
            margin: 0.5rem 0 1rem;
        }
        .result-info strong { color: var(--accent); }
    </style>
</head>
<body>

<header>
    <div class="header-inner">
        <a href="index.php" class="logo">POKÉ<span>DEX</span></a>
        <form class="search-form" method="GET" action="index.php">
            <input
                class="search-input"
                type="text"
                name="search"
                placeholder="Cari pokemon... (contoh: pikachu)"
                value="<?= htmlspecialchars($search) ?>"
                autocomplete="off"
            >
            <button class="btn-search" type="submit">CARI</button>
        </form>
    </div>
</header>

<main>
    <div class="hero">
        <h1>EXPLORE POKÉMON</h1>
        <p>Temukan semua pokemon dengan detail lengkap & filter elemen</p>
    </div>

    <!-- FILTER TIPE -->
    <div class="filter-section">
        <div class="filter-label">⚡ Filter by Elemen / Tipe</div>
        <div class="type-filters">
            <a href="index.php" class="type-btn type-btn-all <?= ($filterType === '' && $search === '') ? 'active' : '' ?>">Semua</a>
            <?php foreach ($tipes as $tipe): ?>
                <?php $color = getTipeColor($tipe); ?>
                <a href="index.php?type=<?= urlencode($tipe) ?>"
                   class="type-btn <?= $filterType === $tipe ? 'active' : '' ?>"
                   style="background: <?= $color ?>22; color: <?= $color ?>; border-color: <?= $color ?>55;">
                    <?= ucfirst($tipe) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- ERROR -->
    <?php if ($searchError): ?>
        <div class="error-box">❌ <?= htmlspecialchars($searchError) ?></div>
    <?php endif; ?>

    <!-- RESULT INFO -->
    <?php if (!$searchError): ?>
        <div class="result-info">
            Menampilkan <strong><?= count($pokemonDetails) ?></strong>
            <?php if ($filterType): ?>
                pokemon bertipe <strong><?= ucfirst($filterType) ?></strong>
            <?php elseif ($search): ?>
                hasil untuk <strong>"<?= htmlspecialchars($search) ?>"</strong>
            <?php else: ?>
                dari <strong><?= number_format($totalCount) ?></strong> total pokemon
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- GRID POKEMON -->
    <div class="pokemon-grid">
        <?php foreach ($pokemonDetails as $p): ?>
            <?php
                $id = $p['id'];
                $name = $p['name'];
                $types = $p['types'];
                $sprite = $p['sprites']['other']['official-artwork']['front_default']
                    ?? $p['sprites']['front_default']
                    ?? "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/{$id}.png";
                $hp = 0;
                foreach ($p['stats'] as $stat) {
                    if ($stat['stat']['name'] === 'hp') $hp = $stat['base_stat'];
                }
                $mainType = $types[0]['type']['name'];
                $mainColor = getTipeColor($mainType);
            ?>
            <a href="detail.php?id=<?= $id ?>" class="pokemon-card">
                <div class="card-img-wrap">
                    <div class="card-bg" style="background: radial-gradient(circle, <?= $mainColor ?>, transparent);"></div>
                    <span class="card-number">#<?= str_pad($id, 3, '0', STR_PAD_LEFT) ?></span>
                    <img class="card-img" src="<?= htmlspecialchars($sprite) ?>" alt="<?= htmlspecialchars($name) ?>" loading="lazy">
                </div>
                <div class="card-body">
                    <div class="card-name"><?= htmlspecialchars(ucfirst($name)) ?></div>
                    <div class="card-types">
                        <?php foreach ($types as $t): ?>
                            <?php $tc = getTipeColor($t['type']['name']); ?>
                            <span class="type-badge" style="background: <?= $tc ?>; color: rgba(0,0,0,0.8);">
                                <?= ucfirst($t['type']['name']) ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                    <div class="card-stat">
                        <span>HP</span>
                        <div class="stat-bar-wrap">
                            <div class="stat-bar-fill" style="width: <?= min(100, $hp) ?>%; background: <?= $mainColor ?>;"></div>
                        </div>
                        <span><?= $hp ?></span>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- PAGINATION (hanya jika tidak search/filter) -->
    <?php if ($search === '' && $filterType === '' && $totalPages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?>" class="page-btn">‹ Prev</a>
            <?php else: ?>
                <span class="page-btn disabled">‹ Prev</span>
            <?php endif; ?>

            <?php
                $start = max(1, $page - 2);
                $end = min($totalPages, $page + 2);
                if ($start > 1) echo '<span class="page-btn disabled">...</span>';
                for ($i = $start; $i <= $end; $i++):
            ?>
                <a href="?page=<?= $i ?>" class="page-btn <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
            <?php if ($end < $totalPages) echo '<span class="page-btn disabled">...</span>'; ?>

            <?php if ($page < $totalPages): ?>
                <a href="?page=<?= $page + 1 ?>" class="page-btn">Next ›</a>
            <?php else: ?>
                <span class="page-btn disabled">Next ›</span>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</main>

<footer>
    Data dari <a href="https://pokeapi.co" style="color: var(--accent);">PokeAPI.co</a> &nbsp;·&nbsp; PokéDex Project &copy; <?= date('Y') ?>
</footer>

</body>
</html>
