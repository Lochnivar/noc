<?php
// 1. LOAD ENVIRONMENT CONFIG
$configPath = '/var/www/html/NOC/app/Bones/configs/environment.json';
if (!file_exists($configPath)) {
    http_response_code(500);
    exit('Config file not found');
}

$env = json_decode(file_get_contents($configPath), true);

// adjust these keys based on your JSON structure
$dbHost   = $env['recording']['database']['host']        ?? $env['recording']['database']['host']       ?? 'localhost';
$dbName   = $env['recording']['database']['db']    ?? $env['recording']['database']['dbname']     ?? '';
$dbUser   = $env['recording']['database']['username']    ?? $env['recording']['database']['user']       ?? '';
$dbPass   = $env['recording']['database']['password']    ?? $env['recording']['database']['pass']       ?? '';
$charset  = $env['recording']['database']['charset']     ?? 'utf8mb4';

$dsn = "mysql:host={$dbHost};dbname={$dbName};charset={$charset}";

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    exit('DB Connection failed');
}

// table names
$tableSrc   = 'Issues';
$tableSites = 'Sites';
$tableLink  = 'siteLink';

// 2. HANDLE POST (AJAX or full reload)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $srcId     = (int) ($_POST['source_id'] ?? 0);
    $choice    = $_POST['target_id']  ?? '0';
    $siteText  = $_POST['site_text']  ?? '';

    // determine chosen site_id
    $siteId = ($choice === 'manual')
        ? (int) ($_POST['manual_id'] ?? 0)
        : (int) $choice;

    // insert into siteLink
    $ins = $pdo->prepare("
        INSERT INTO {$tableLink} (siteid, alias)
        VALUES (:sid, :stxt)
    ");
    $ins->execute([
        ':sid'  => $siteId,
        ':stxt' => $siteText
    ]);

    // AJAX response: fetch next record & render fragment
    $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']);
    if ($isAjax) {
        $next = $pdo->query("
            SELECT * FROM {$tableSrc}
            WHERE site_name NOT IN (
                SELECT alias FROM {$tableLink}
            )
            ORDER BY id
            LIMIT 1
        ")->fetch();

        if (!$next) {
            echo json_encode(['done' => true]);
            exit;
        }

        // fuzzy candidates
        $like = "%{$next['site_name']}%";
        $cstmt = $pdo->prepare("
            SELECT id, name FROM {$tableSites}
            WHERE name LIKE :like
               OR SOUNDEX(name) = SOUNDEX(:nm)
            ORDER BY name
            LIMIT 10
        ");
        $cstmt->execute([':like' => $like, ':nm' => $next['site_name']]);
        $candidates = $cstmt->fetchAll();

        // all sites for manual dropdown
        $allSites = $pdo->query("
            SELECT id, name FROM {$tableSites}
            ORDER BY name
        ")->fetchAll();

        ob_start();
        include __DIR__ . '/_fragment.php';
        $html = ob_get_clean();

        echo json_encode([
            'done' => false,
            'html' => $html
        ]);
        exit;
    }

    // full-page fallback
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// 3. INITIAL PAGE LOAD
$source = $pdo->query("
    SELECT * FROM {$tableSrc}
    WHERE site_name NOT IN (
        SELECT alias FROM {$tableLink}
    )
    ORDER BY id
    LIMIT 1
")->fetch();

if (!$source) {
    echo "<h2>All records processed!</h2>";
    exit;
}

// fuzzy candidates
$like = "%{$source['site_name']}%";
$cstmt = $pdo->prepare("
    SELECT id, name FROM {$tableSites}
    WHERE name LIKE :like
       OR SOUNDEX(name) = SOUNDEX(:nm)
    ORDER BY name
    LIMIT 10
");
$cstmt->execute([':like' => $like, ':nm' => $source['site_name']]);
$candidates = $cstmt->fetchAll();

// all sites for manual dropdown
$allSites = $pdo->query("
    SELECT id, name FROM {$tableSites}
    ORDER BY name
")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Site Link Matcher</title>
    <style>
      body { font-family: sans-serif; margin: 2em; }
      .candidate { margin: .3em 0; }
      .hidden    { display: none; }
    </style>
</head>
<body>

<div id="matcher-container">
  <?php include __DIR__ . '/_fragment.php'; ?>
</div>

<script>
const container = document.getElementById('matcher-container');

function attachFormHandler() {
  const form      = container.querySelector('form');
  const manualRad = form.querySelector('input[value="manual"]');
  const manualDiv = manualRad.closest('.candidate').querySelector('div');
  const siteText  = form.dataset.siteText;

  // preload hidden site_text field
  form.querySelector('input[name="site_text"]').value = siteText;

  // toggle dropdown on radio change
  form.querySelectorAll('input[name="target_id"]').forEach(r => {
    r.addEventListener('change', () => {
      manualDiv.style.display = manualRad.checked ? 'block' : 'none';
    });
  });

  // AJAX submit
  form.addEventListener('submit', e => {
    e.preventDefault();
    const data = new FormData(form);

    fetch(form.action, {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      body: data
    })
    .then(res => res.json())
    .then(json => {
      if (json.done) {
        container.innerHTML = '<h2>All records processed!</h2>';
      } else {
        container.innerHTML = json.html;
        attachFormHandler();
      }
    })
    .catch(console.error);
  });
}

attachFormHandler();
</script>

</body>
</html>
