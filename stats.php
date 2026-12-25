<?php
// Usage stats for the Org-mode tutorial, read from the log written by track.php.

const LOG_FILE = __DIR__ . '/data/stats.log';

// Per visitor: first and last time seen, number of visits, furthest lesson opened, solved lessons, completed
$visitors = [];
$lessonNames = [];
$lessonTotal = 0; // sent with each visit
foreach (is_file(LOG_FILE) ? file(LOG_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [] as $row) {
    [$time, $id, $event, $lesson, $name] = array_pad(explode("\t", $row), 5, '');
    $v = &$visitors[$id];
    $v ??= ['first' => $time, 'last' => $time, 'visits' => 0, 'reached' => 1, 'solved' => [], 'completed' => false];
    $v['last'] = $time;
    if ($event === 'visit') {
        $v['visits']++;
        $lessonTotal = max($lessonTotal, (int) $lesson);
    }
    if ($event === 'open' || $event === 'solved') {
        $v['reached'] = max($v['reached'], (int) $lesson);
        if ($name !== '') $lessonNames[(int) $lesson] = $name;
    }
    if ($event === 'solved') $v['solved'][(int) $lesson] = true;
    if ($event === 'completed') $v['completed'] = true;
    unset($v);
}
$lessonTotal = max($lessonTotal, $lessonNames ? max(array_keys($lessonNames)) : 0);
uasort($visitors, fn($a, $b) => strcmp($b['last'], $a['last']));

$total = count($visitors);
$completed = count(array_filter($visitors, fn($v) => $v['completed']));
$visits = array_sum(array_column($visitors, 'visits'));
$solvedBy = fn($n) => count(array_filter($visitors, fn($v) => isset($v['solved'][$n])));
// Visitors who did not finish, by the furthest lesson they opened
$stoppedAt = fn($n) => count(array_filter($visitors, fn($v) => !$v['completed'] && $v['reached'] === $n));
$pct = fn($n) => $total ? round(100 * $n / $total) : 0;
$h = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES);
$when = fn($t) => $t ? date('Y-m-d H:i', strtotime($t)) : '';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>Org tutorial stats</title>
  <style>
    body { margin: 0; padding: 24px; background: #0d1017; color: #bfbdb6; font: 14px system-ui, sans-serif; }
    main { max-width: 900px; margin: 0 auto; display: flex; flex-direction: column; gap: 18px; }
    h1 { margin: 0; font-size: 20px; color: #59c2ff; }
    h2 { margin: 0 0 8px; font-size: 13px; text-transform: uppercase; letter-spacing: 0.06em; color: #565b66; }
    .cards { display: flex; gap: 10px; flex-wrap: wrap; }
    .card { flex: 1; min-width: 150px; padding: 12px 14px; background: #131721; border: 1px solid #2a364a; border-radius: 8px; }
    .card b { display: block; font-size: 26px; color: #ffffff; }
    table { width: 100%; border-collapse: collapse; background: #131721; border: 1px solid #2a364a; border-radius: 8px; }
    th, td { padding: 6px 10px; text-align: left; border-bottom: 1px solid #1f2633; }
    th { color: #565b66; font-weight: 600; }
    .bar { height: 8px; background: #59c2ff; border-radius: 4px; }
    a { color: #59c2ff; }
    p { margin: 0; }
    .yes { color: #7fd962; }
    .mono { font-family: "DejaVu Sans Mono", monospace; }
  </style>
</head>
<body>
<main>
  <h1>Org-mode tutorial: stats</h1>
  <p>Each visitor is a random id kept in their browser. The log holds no names or IP addresses.
    <a href="org-mode-tutorial.html">Open the tutorial</a></p>

  <div class="cards">
    <div class="card">Visitors<b><?= $total ?></b></div>
    <div class="card">Visits<b><?= $visits ?></b></div>
    <div class="card">Completed the tutorial<b><?= $completed ?> <small>(<?= $pct($completed) ?>%)</small></b></div>
  </div>

  <section>
    <h2>Lessons (visitors)</h2>
    <table>
      <tr><th>#</th><th>Lesson</th><th>Solved</th><th>Stopped here</th><th style="width:35%"></th></tr>
      <?php for ($n = 1; $n <= $lessonTotal; $n++): $count = $solvedBy($n); ?>
        <tr>
          <td><?= $n ?></td>
          <td><?= $h($lessonNames[$n] ?? '') ?></td>
          <td><?= $count ?> (<?= $pct($count) ?>%)</td>
          <td><?= $stoppedAt($n) ?></td>
          <td><div class="bar" style="width: <?= $pct($count) ?>%"></div></td>
        </tr>
      <?php endfor; ?>
    </table>
  </section>

  <section>
    <h2>Visitors</h2>
    <table>
      <tr><th>Visitor</th><th>First seen</th><th>Last seen</th><th>Visits</th><th>Furthest lesson</th><th>Lessons solved</th><th>Completed</th></tr>
      <?php foreach ($visitors as $id => $v): ?>
        <tr>
          <td class="mono"><?= $h($id) ?></td>
          <td><?= $when($v['first']) ?></td>
          <td><?= $when($v['last']) ?></td>
          <td><?= $v['visits'] ?></td>
          <td><?= $v['reached'] ?>. <?= $h($lessonNames[$v['reached']] ?? '') ?></td>
          <td><?= count($v['solved']) ?> / <?= $lessonTotal ?></td>
          <td><?= $v['completed'] ? '<span class="yes">yes</span>' : 'no' ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  </section>
</main>
</body>
</html>
