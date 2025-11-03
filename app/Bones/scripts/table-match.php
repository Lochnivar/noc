<?php
// 1. LOAD ENVIRONMENT CONFIG
$configPath = '/var/www/html/NOC/app/Bones/configs/environment.json';
if (!file_exists($configPath)) {
    http_response_code(500);
    exit('Config file not found');
}

$env = json_decode(file_get_contents($configPath), true);

// --- PRIMARY DB (Call_Logs + siteLink) ---
$mainHost   = $env['kams-issues']['database']['host']    ?? 'localhost';
$mainName   = $env['kams-issues']['database']['db']      ?? '';
$mainUser   = $env['kams-issues']['database']['username']?? '';
$mainPass   = $env['kams-issues']['database']['password']?? '';
$mainCharset= $env['kams-issues']['database']['charset'] ?? 'utf8mb4';

$dsnMain = "mysql:host={$mainHost};dbname={$mainName};charset={$mainCharset}";
try {
    $pdoMain = new PDO($dsnMain, $mainUser, $mainPass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Primary DB Connection failed');
}

// --- SITES DB (Sites table) ---
$siteHost   = $env['pa-kams']['database']['host']    ?? 'localhost';
$siteName   = $env['pa-kams']['database']['db']      ?? '';
$siteUser   = $env['pa-kams']['database']['username']?? '';
$sitePass   = $env['pa-kams']['database']['password']?? '';
$siteCharset= $env['pa-kams']['database']['charset'] ?? 'utf8mb4';

$dsnSites = "mysql:host={$siteHost};dbname={$siteName};charset={$siteCharset}";
try {
    $pdoSites = new PDO($dsnSites, $siteUser, $sitePass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Sites DB Connection failed');
}

// 2. TABLE NAMES
$tableSrc   = 'Entries';
$tableLink  = 'siteLink';
$tableSites = 'kamsSites';

// 3. HANDLE POST (AJAX or full reload)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $srcId    = (int)($_POST['source_id'] ?? 0);
    $choice   = $_POST['target_id']     ?? '0';
    $siteText = $_POST['site_text']     ?? '';

    // resolve site_id
    $siteId = $choice === 'manual'
            ? (int)($_POST['manual_id'] ?? 0)
            : (int)$choice;

    // insert into siteLink
    $ins = $pdoMain->prepare("
        INSERT INTO {$tableLink} (siteid, alias)
        VALUES (:sid, :alias)
    ");
    $ins->execute([
        ':sid'   => $siteId,
        ':alias' => $siteText
    ]);

    $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']);
    if ($isAjax) {
        // fetch next unprocessed record
        $next = $pdoMain->query("
            SELECT * FROM {$tableSrc}
            WHERE site NOT IN (SELECT alias FROM {$tableLink})
            ORDER BY id
            LIMIT 1
        ")->fetch();

        if (!$next) {
            echo json_encode(['done' => true]);
            exit;
        }

        // fuzzy candidates from Sites DB
        $like  = "%{$next['Site']}%";
        $cstmt = $pdoSites->prepare("
            SELECT id, siteName 
              FROM {$tableSites}
             WHERE siteName LIKE :like
                OR SOUNDEX(siteName) = SOUNDEX(:nm)
             ORDER BY siteName
             LIMIT 10
        ");
        $cstmt->execute([':like' => $like, ':nm' => $next['Site']]);
        $candidates = $cstmt->fetchAll();

        // all sites for manual dropdown
        $allSites = $pdoSites
            ->query("SELECT id, siteName FROM {$tableSites} ORDER BY siteName")
            ->fetchAll();

        ob_start();
        include __DIR__ . '/_fragment.php';
        $html = ob_get_clean();

        echo json_encode([
            'done' => false,
            'html' => $html
        ]);
        exit;
    }

    // non-AJAX fallback
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// 4. INITIAL PAGE LOAD
$source = $pdoMain->query("
    SELECT * 
      FROM {$tableSrc}
     WHERE site NOT IN (SELECT alias FROM {$tableLink})
     ORDER BY id
     LIMIT 1
")->fetch();

if (!$source) {
    echo '<h2>All records processed!</h2>';
    exit;
}

// fuzzy candidates
$like  = "%{$source['Site']}%";
$cstmt = $pdoSites->prepare("
    SELECT id, siteName 
      FROM {$tableSites}
     WHERE siteName LIKE :like
        OR SOUNDEX(siteName) = SOUNDEX(:nm)
     ORDER BY siteName
     LIMIT 10
");
$cstmt->execute([':like' => $like, ':nm' => $source['Site']]);
$candidates = $cstmt->fetchAll();

// all sites for manual
$allSites = $pdoSites
    ->query("SELECT id, siteName FROM {$tableSites} ORDER BY siteName")
    ->fetchAll();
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

    // preload hidden input
    form.querySelector('input[name="site_text"]').value = siteText;

    // toggle manual dropdown
    form.querySelectorAll('input[name="target_id"]').forEach(radio => {
      radio.addEventListener('change', () => {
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
