<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

$person     = $conn->query("SELECT * FROM personal_info ORDER BY id ASC LIMIT 1")->fetch_assoc() ?: [];
$skills     = $conn->query("SELECT * FROM skills ORDER BY category ASC, proficiency DESC, id ASC")->fetch_all(MYSQLI_ASSOC);
$experience = $conn->query("SELECT * FROM experience ORDER BY start_date DESC, id DESC")->fetch_all(MYSQLI_ASSOC);
$certs      = $conn->query("SELECT * FROM certifications ORDER BY issued_date DESC, id DESC")->fetch_all(MYSQLI_ASSOC);

$name = $person['full_name'] ?? 'Your Name';
$byCat = [];
foreach ($skills as $s) { $byCat[$s['category'] ?: 'Other'][] = $s['skill_name']; }
$of = function ($type) use ($experience) {
    return array_values(array_filter($experience, fn($x) => strcasecmp((string)$x['entry_type'], $type) === 0));
};
$edu = array_reverse($of('Education')); $work = $of('Experience'); $train = $of('Training');
$bullets = function ($text) { return array_values(array_filter(array_map('trim', preg_split('/\R+/', (string)$text)), 'strlen')); };
$eduLabel = function ($pos) {
    if (stripos($pos, 'primary') !== false) return 'Primary Education';
    if (stripos($pos, 'secondary') !== false) return 'Secondary Education';
    return "Bachelor’s Degree";
};
$summary = $person['about_me'] ?: ($person['short_bio'] ?? '');
$hasRef = !empty($person['ref_name']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Resume | <?= e($name) ?></title>
<link rel="icon" href="<?= e(photo_url($person, '', true)) ?>">
<link rel="stylesheet" href="assets/resume.css">
</head>
<body>
<div class="toolbar">
  <a href="index.php">&larr; Back to portfolio</a>
  <button type="button" onclick="window.print()">Print / Save as PDF</button>
</div>

<article class="paper">
  <header class="r-head">
    <div class="r-id">
      <h1><?= e($name) ?></h1>
      <ul class="contact">
        <?php if (!empty($person['phone'])): ?><li><svg viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg><?= e($person['phone']) ?></li><?php endif; ?>
        <?php if (!empty($person['email'])): ?><li><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg><?= e($person['email']) ?></li><?php endif; ?>
        <?php $addr = $person['address'] ?: ($person['location'] ?? ''); if ($addr): ?><li><svg viewBox="0 0 24 24"><path d="M12 21s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/></svg><?= e($addr) ?></li><?php endif; ?>
      </ul>
    </div>
    <img class="r-photo" src="<?= e(resume_photo_url($person)) ?>" alt="Photo of <?= e($name) ?>">
  </header>

  <?php if ($summary): ?>
  <section><h2>Professional Summary</h2><p class="summary"><?= nl2br(e($summary)) ?></p></section>
  <?php endif; ?>

  <?php if ($edu): ?>
  <section><h2>Educational Background</h2>
    <?php foreach ($edu as $x):
        $label = $eduLabel($x['position']);
        if ($label === "Bachelor’s Degree") { $line1 = $x['position']; $line2 = $x['organization']; }
        else { $parts = explode(',', $x['organization'], 2); $line1 = trim($parts[0]); $line2 = trim($parts[1] ?? ''); }
    ?>
    <div class="item">
      <h3><?= e($label) ?></h3>
      <ul class="dots"><li><?= e($line1) ?></li></ul>
      <div class="sub"><?php if ($line2): ?><?= e($line2) ?><br><?php endif; ?><?= e(year_range($x['start_date'], $x['end_date'])) ?></div>
    </div>
    <?php endforeach; ?>
  </section>
  <?php endif; ?>

  <?php if ($work): ?>
  <section><h2>Work Experience</h2>
    <?php foreach ($work as $x): ?>
    <div class="item">
      <h3><?= e($x['position']) ?></h3>
      <ul class="dots"><?php foreach ($bullets($x['description']) as $b): ?><li><?= e($b) ?></li><?php endforeach; ?></ul>
    </div>
    <?php endforeach; ?>
  </section>
  <?php endif; ?>

  <?php if ($byCat): ?>
  <section><h2>Skills</h2>
    <ul class="dots cols"><?php foreach ($byCat as $list): foreach ($list as $sk): ?><li><?= e($sk) ?></li><?php endforeach; endforeach; ?></ul>
  </section>
  <?php endif; ?>

  <?php if ($train): ?>
  <section><h2>Training and Certifications</h2>
    <?php foreach ($train as $x): ?>
    <div class="item">
      <h3><?= e($x['position']) ?></h3>
      <ul class="dots"><?php foreach ($bullets($x['description']) as $b): ?><li><?= e($b) ?></li><?php endforeach; ?></ul>
    </div>
    <?php endforeach; ?>
  </section>
  <?php endif; ?>

  <?php if ($certs): ?>
  <section><h2>Achievements</h2>
    <ul class="dots"><?php foreach ($certs as $c): ?><li><?= e($c['title']) ?></li><?php endforeach; ?></ul>
  </section>
  <?php endif; ?>

  <?php if ($hasRef): ?>
  <section><h2>References</h2>
    <div class="ref">
      <div><b><?= e($person['ref_name']) ?></b><?php if (!empty($person['ref_position'])): ?><span><?= e($person['ref_position']) ?></span><?php endif; ?></div>
      <div><?php if (!empty($person['ref_phone'])): ?><span><b>Contact Number:</b> <?= e($person['ref_phone']) ?></span><?php endif; ?>
           <?php if (!empty($person['ref_email'])): ?><span><b>Email:</b> <?= e($person['ref_email']) ?></span><?php endif; ?></div>
    </div>
  </section>
  <?php endif; ?>
</article>

</body>
</html>
