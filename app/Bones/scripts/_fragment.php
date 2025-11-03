<?php
// _fragment.php
// Renders a single matching form for Call_Logs
// Expects in scope: $source, $candidates, $allSites
?>
<h1>Match Call_Log #<?= htmlspecialchars($source['id']) ?></h1>

<div class="record">
  <h3>Source Site Text</h3>
  <?php foreach ($source as $field => $value): ?>
      <li><strong><?=$field?>:</strong> <?=htmlspecialchars($value)?></li>
    <?php endforeach ?>
</div>

<form method="post"
      action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>"
      data-site-text="<?= htmlspecialchars($source['site_name']) ?>">

  <input type="hidden" name="source_id" value="<?= htmlspecialchars($source['id']) ?>">
  <input type="hidden" name="site_text" value="">

  <div class="candidates">
    <h3>Select a Site Match</h3>

    <?php if (empty($candidates)): ?>
      <p>No fuzzy matches found.</p>
    <?php else: ?>
      <?php foreach ($candidates as $site): ?>
        <div class="candidate">
          <label>
            <input
              type="radio"
              name="target_id"
              value="<?= htmlspecialchars($site['id']) ?>"
            >
            [#<?= htmlspecialchars($site['id']) ?>] <?= htmlspecialchars($site['name']) ?>
          </label>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>

    <div class="candidate">
      <label>
        <input
          type="radio"
          name="target_id"
          value="manual"
        >
        No good match—select from all sites
      </label>
      <div style="margin-left:1.5em; display:none;">
        <select name="manual_id">
          <?php foreach ($allSites as $site): ?>
            <option value="<?= htmlspecialchars($site['id']) ?>">
              <?= htmlspecialchars($site['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
  </div>

  <button type="submit">Save & Next</button>
</form>
