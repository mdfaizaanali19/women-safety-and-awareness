<?php
declare(strict_types=1);
/**
 * Accessible Native <dialog> Modal & Embedded JSON Data
 */

$modalPayload = [
    'safety' => [],
    'rights' => [],
];

foreach ($safetyTips as $tip) {
    $modalPayload['safety'][$tip['id']] = [
        'badge' => 'Personal Safety · ' . $tip['badge'],
        'title' => $tip['title'],
        'subtitle' => $tip['modal']['subtitle'],
        'body' => $tip['modal']['overview'],
        'listHeading' => 'Practical Action Checklist',
        'items' => $tip['modal']['checklist'],
        'disclaimer' => '',
    ];
}

foreach ($legalRights as $right) {
    $modalPayload['rights'][$right['id']] = [
        'badge' => 'Know Your Rights · India',
        'title' => $right['title'],
        'subtitle' => $right['modal']['act'],
        'body' => $right['modal']['details'],
        'listHeading' => 'Key Legal Safeguards',
        'items' => $right['modal']['protections'],
        'disclaimer' => 'Educational awareness summary only — not formal legal advice. For legal representation or case-specific guidance, consult a qualified advocate or call NALSA Free Legal Aid at 15100.',
    ];
}
?>

<dialog id="sheild-modal" class="sheild-dialog" closedby="any" aria-labelledby="dialog-title">
  <div class="dialog-shell">
    <div class="dialog-header">
      <div>
        <p id="dialog-badge" class="dialog-badge"></p>
        <h1 id="dialog-title" class="dialog-title"></h1>
      </div>
      <form method="dialog">
        <button type="submit" class="dialog-close-btn" aria-label="Close modal" autofocus>
          <?= lucide_icon('x', 'icon') ?>
        </button>
      </form>
    </div>

    <div class="dialog-body">
      <p id="dialog-subtitle" class="dialog-subtitle"></p>
      <p id="dialog-overview" class="dialog-overview"></p>

      <h2 id="dialog-list-heading" class="dialog-list-heading"></h2>
      <ul id="dialog-list" class="dialog-list" role="list"></ul>

      <p id="dialog-disclaimer" class="dialog-disclaimer" hidden></p>
    </div>

    <div class="dialog-footer">
      <a class="btn btn-dialog-help" href="#emergency-help" id="dialog-help-link">
        <?= lucide_icon('phone-call', 'btn-icon') ?>
        <span>Emergency Helplines</span>
      </a>
      <form method="dialog">
        <button type="submit" class="btn btn-dialog-done">Close</button>
      </form>
    </div>
  </div>
</dialog>

<script id="sheild-modal-data" type="application/json">
<?= json_encode($modalPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>
</script>
