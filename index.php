<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

$stmt = $conn->prepare("SELECT * FROM personal_info ORDER BY id ASC LIMIT 1");
$stmt->execute(); $person = $stmt->get_result()->fetch_assoc() ?: []; $stmt->close();
$skills     = $conn->query("SELECT * FROM skills ORDER BY proficiency DESC, id DESC")->fetch_all(MYSQLI_ASSOC);
$projects   = $conn->query("SELECT * FROM projects ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
$experience = $conn->query("SELECT * FROM experience ORDER BY start_date DESC, id DESC")->fetch_all(MYSQLI_ASSOC);
$services   = $conn->query("SELECT * FROM services ORDER BY id ASC")->fetch_all(MYSQLI_ASSOC);
$certs      = $conn->query("SELECT * FROM certifications ORDER BY issued_date DESC, id DESC")->fetch_all(MYSQLI_ASSOC);
$hobbies    = $conn->query("SELECT * FROM hobbies ORDER BY id ASC")->fetch_all(MYSQLI_ASSOC);
$gallery    = $conn->query("SELECT * FROM gallery ORDER BY sort_order ASC, id ASC")->fetch_all(MYSQLI_ASSOC);
// Picture beside the About text: the first gallery picture (change the order in Admin > Gallery), else the profile photo
$aboutPhoto = $gallery ? gallery_image_url($gallery[0]['image']) : null;
if (!$aboutPhoto) $aboutPhoto = $photo;

$name     = $person['full_name'] ?? 'Your Name';
$first    = first_name($name);
$headline = $person['headline'] ?? 'IT Student & Aspiring Developer';
$location = $person['location'] ?? 'Philippines';
$email    = $person['email'] ?? 'hello@example.com';
$phone    = $person['phone'] ?? '';
$address  = $person['address'] ?? '';
$photo    = photo_url($person);
$avatar   = photo_url($person, '', true);
$resumeFile = resume_file($person);
$resumeUrl  = resume_url($person);

// Words for the typing effect, built from the person's own data
$topSkills = array_slice(array_column($skills, 'skill_name'), 0, 3);
$typed = [$headline];
if ($topSkills)  $typed[] = 'Building with ' . implode(', ', $topSkills);
if ($location)   $typed[] = 'Based in ' . $location;

$categories = array_values(array_unique(array_filter(array_column($skills, 'category'))));
function level_label($n) { return $n >= 75 ? 'Advanced' : ($n >= 50 ? 'Intermediate' : 'Learning'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($name) ?> | Portfolio</title>
<meta name="description" content="<?= e($person['short_bio'] ?? 'Portfolio of ' . $name) ?>">
<meta property="og:title" content="<?= e($name) ?> | Portfolio">
<meta property="og:image" content="<?= e($photo) ?>">
<link rel="icon" href="<?= e($avatar) ?>">
<link rel="preload" as="image" href="<?= e($photo) ?>">
<script>document.documentElement.classList.add('js-views');try{var t=localStorage.getItem('theme');if(t)document.documentElement.dataset.theme=t}catch(e){}</script>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="progress-top"></div>

<header class="site-header">
  <a class="brand" href="#home" aria-label="Back to top">
    <img src="<?= e($avatar) ?>" alt=""><span><?= e($name) ?></span>
  </a>
  <nav aria-label="Main">
    <a href="#about">About</a><a href="#services">Services</a><a href="#skills">Skills</a><a href="#experience">Journey</a><a href="#projects">Projects</a><a href="#certificates">Certificates</a>
    <a href="<?= e($resumeUrl) ?>"<?= $resumeFile ? ' download' : ' target="_blank"' ?>>Resume</a>
    <a href="admin/login.php">Admin</a>
    <a class="nav-cta" href="#contact">Contact</a>
  </nav>
  <button class="theme-toggle" type="button" aria-label="Switch light and dark theme">
    <svg class="i-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
    <svg class="i-moon" viewBox="0 0 24 24"><path d="M21 13.5A9 9 0 1 1 10.5 3a7 7 0 0 0 10.5 10.5z"/></svg>
  </button>
  <button class="nav-toggle" aria-label="Toggle menu" aria-expanded="false"><i></i><i></i><i></i></button>
</header>

<main>
<section class="hero" id="home" data-view="home">
  <div class="hero-glow" aria-hidden="true"></div>

  <div class="hero-copy">
    <p class="hello">Hello, I&rsquo;m</p>
    <h1><?= e($name) ?></h1>
    <p class="typed-line"><span class="typed" data-words='<?= e(json_encode($typed, JSON_UNESCAPED_UNICODE)) ?>'><?= e($headline) ?></span><i class="caret" aria-hidden="true"></i></p>
    <p class="hero-intro"><?= e($person['short_bio'] ?? 'Welcome to my portfolio. I enjoy learning, building, and creating useful digital experiences.') ?></p>
    <div class="hero-actions">
      <a class="btn primary" href="#projects">See my work</a>
      <a class="btn secondary" href="#contact">Get in touch</a>
      <a class="btn secondary resume-btn" href="<?= e($resumeUrl) ?>"<?= $resumeFile ? ' download' : ' target="_blank"' ?>>Resume <span aria-hidden="true">&darr;</span></a>
    </div>
  </div>

  <div class="hero-photo" id="heroPhoto">
    <div class="ph-stage">
      <div class="ph-ring" aria-hidden="true"></div>
      <div class="ph-back" aria-hidden="true"></div>
      <figure class="ph-frame"><img src="<?= e($photo) ?>" alt="Portrait of <?= e($name) ?>" width="800" height="1000" fetchpriority="high"></figure>
      <?php if ($location): ?><span class="chip c1"><i class="dot"></i><?= e($location) ?></span><?php endif; ?>
      <span class="chip c2"><i class="dot"></i><?= count($projects) ?> project<?= count($projects)===1?'':'s' ?> built</span>
      <?php if ($topSkills): ?><span class="chip c3"><i class="dot"></i><?= e($topSkills[0]) ?></span><?php endif; ?>
    </div>
  </div>

  <a class="scroll-note" href="#about">Scroll<span aria-hidden="true"></span></a>
</section>

<?php if ($skills): ?>
<div class="marquee" aria-hidden="true" data-view="home">
  <div class="marquee-track">
    <?php for ($r = 0; $r < 2; $r++): foreach ($skills as $s): ?><span><?= e($s['skill_name']) ?></span><?php endforeach; endfor; ?>
  </div>
</div>
<?php endif; ?>

<section class="section about" id="about" data-view="about">
  <div class="about-top">
    <figure class="about-photo">
      <span class="ap-back" aria-hidden="true"></span>
      <img src="<?= e($aboutPhoto) ?>" alt="<?= e($first) ?> smiling outdoors" loading="lazy">
      <figcaption><i class="dot"></i><?= e($first) ?></figcaption>
    </figure>
    <div class="about-text">
      <h2>A little about <em>me.</em></h2>
      <div class="large-copy">
        <?php foreach (preg_split('/\R{1,}/', trim((string)($person['about_me'] ?? 'I am passionate about technology and continuous learning.'))) as $para): ?>
          <p><?= e($para) ?></p>
        <?php endforeach; ?>
      </div>
      <div class="facts">
        <div><small>Location</small><strong><?= e($location) ?></strong></div>
        <div><small>Email</small><strong><?= e($email) ?></strong></div>
        <?php if ($phone): ?><div><small>Phone</small><strong><?= e($phone) ?></strong></div><?php endif; ?>
        <?php if ($address): ?><div><small>Address</small><strong><?= e($address) ?></strong></div><?php endif; ?>
      </div>
      <div class="numbers">
        <div><b data-count="<?= count($skills) ?>">0</b><span>Skills</span></div>
        <div><b data-count="<?= count($projects) ?>">0</b><span>Projects</span></div>
        <div><b data-count="<?= count($certs) ?>">0</b><span>Certificates</span></div>
      </div>
    </div>
  </div>

  <?php if ($hobbies): ?>
  <div class="about-block">
    <div class="section-heading"><h2>Things I <em>love.</em></h2><p>What keeps me happy, balanced and inspired outside of school and tech.</p></div>
    <div class="hobby-grid">
    <?php foreach ($hobbies as $h): ?>
      <article class="hobby-card">
        <span class="hobby-ico" aria-hidden="true"><?= e($h['icon'] ?: '★') ?></span>
        <h3><?= e($h['title']) ?></h3>
        <p><?= nl2br(e($h['description'])) ?></p>
      </article>
    <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

  <?php if ($gallery): ?>
  <div class="about-block">
    <div class="section-heading"><h2>My <em>moments.</em></h2><p>A few snapshots of the people, places and memories I treasure. Tap a photo to view it.</p></div>
    <div class="gallery">
    <?php foreach ($gallery as $g): $gi = gallery_image_url($g['image']); if (!$gi) continue; ?>
      <button type="button" class="gal-item" data-full="<?= e($gi) ?>" data-title="<?= e($g['caption']) ?>" aria-label="View photo: <?= e($g['caption'] ?: 'photo') ?>">
        <img src="<?= e($gi) ?>" alt="<?= e($g['caption']) ?>" loading="lazy">
        <?php if ($g['caption']): ?><span><?= e($g['caption']) ?></span><?php endif; ?>
      </button>
    <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>
</section>

<section class="section services-section" id="services" data-view="services">
  <div class="section-heading">
    <h2>What I <em>offer.</em></h2>
    <p>Services I can help with, based on my computer systems servicing training.</p>
  </div>
  <div class="service-grid">
  <?php if ($services): foreach ($services as $i => $sv): ?>
    <article class="service-card">
      <span class="service-no"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
      <h3><?= e($sv['title']) ?></h3>
      <p><?= nl2br(e($sv['description'])) ?></p>
    </article>
  <?php endforeach; else: ?><p class="muted">Services will be added soon.</p><?php endif; ?>
  </div>
</section>

<section class="section skills-section" id="skills" data-view="skills">
  <div class="section-heading">
    <h2>Skills &amp; <em>tools.</em></h2>
    <p>A growing toolkit built through learning and hands-on practice.</p>
  </div>
  <?php if (count($categories) > 1): ?>
  <div class="filters" role="group" aria-label="Filter skills by category">
    <button type="button" class="on" data-filter="*">All</button>
    <?php foreach ($categories as $c): ?><button type="button" data-filter="<?= e($c) ?>"><?= e($c) ?></button><?php endforeach; ?>
  </div>
  <?php endif; ?>
  <div class="skill-grid">
  <?php if ($skills): foreach ($skills as $s): $lv = max(0, min(100, (int)$s['proficiency'])); ?>
    <article class="skill-card" data-cat="<?= e($s['category']) ?>">
      <div class="skill-top"><span><?= e($s['category'] ?: 'Skill') ?></span><b><?= $lv ?>%</b></div>
      <h3><?= e($s['skill_name']) ?></h3>
      <div class="progress" role="progressbar" aria-valuenow="<?= $lv ?>" aria-valuemin="0" aria-valuemax="100" aria-label="<?= e($s['skill_name']) ?>"><i style="width:<?= $lv ?>%"></i></div>
      <small class="level"><?= level_label($lv) ?></small>
    </article>
  <?php endforeach; else: ?><p class="muted">Skills will be added soon.</p><?php endif; ?>
  </div>
</section>

<section class="section experience-section" id="experience" data-view="experience">
  <div class="section-heading">
    <h2>Experience &amp; <em>education.</em></h2>
    <p>Milestones and experiences that shape my journey.</p>
  </div>
  <div class="timeline">
  <?php if ($experience): foreach ($experience as $x): $current = empty($x['end_date']); ?>
    <article class="timeline-item<?= $current ? ' current' : '' ?>">
      <div class="timeline-date"><?= e(year_range($x['start_date'], $x['end_date'])) ?></div>
      <div>
        <h3><?= e($x['position']) ?></h3>
        <p class="timeline-place"><?= e($x['organization']) ?><?= $x['entry_type'] ? ' <span class="tag">' . e($x['entry_type']) . '</span>' : '' ?></p>
        <p><?= nl2br(e($x['description'])) ?></p>
      </div>
    </article>
  <?php endforeach; else: ?><p class="muted">Experience and education entries will appear here.</p><?php endif; ?>
  </div>
</section>

<section class="section projects-section" id="projects" data-view="projects">
  <div class="section-heading">
    <h2>Things I&rsquo;ve <em>made.</em></h2>
    <p>A selection of projects and experiments.</p>
  </div>
  <div class="project-grid">
  <?php if ($projects): foreach ($projects as $p): $techs = array_filter(array_map('trim', explode(',', (string)$p['technologies']))); ?>
    <article class="project-card tilt">
      <div class="project-mark" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($p['project_name'], 0, 1))) ?></div>
      <h3><?= e($p['project_name']) ?></h3>
      <p><?= nl2br(e($p['description'])) ?></p>
      <?php if ($techs): ?><div class="project-tags"><?php foreach ($techs as $t): ?><span><?= e($t) ?></span><?php endforeach; ?></div><?php endif; ?>
      <?php $pf = project_file_url($p['project_file'] ?? ''); if ($pf): ?><a class="text-link" href="<?= e($pf) ?>" download="<?= e($p['project_file_name'] ?: '') ?>">Download file <span aria-hidden="true">&darr;</span></a><?php endif; ?>
      <?php if ($p['project_url']): ?><a class="text-link" href="<?= e($p['project_url']) ?>" target="_blank" rel="noopener">View project <span aria-hidden="true">&#8599;</span></a><?php endif; ?>
    </article>
  <?php endforeach; else: ?><p class="muted">Projects will be added soon.</p><?php endif; ?>
  </div>
</section>

<section class="section certs-section" id="certificates" data-view="certificates">
  <div class="section-heading">
    <h2>Certificates &amp; <em>awards.</em></h2>
    <p>Trainings, recognitions and participation records. Tap a certificate to view it.</p>
  </div>
  <div class="cert-grid">
  <?php if ($certs): foreach ($certs as $c): $img = cert_image_url($c['image'] ?? ''); ?>
    <article class="cert-card">
      <?php if ($img): ?>
      <button type="button" class="cert-thumb" data-full="<?= e($img) ?>" data-title="<?= e($c['title']) ?>" aria-label="View certificate: <?= e($c['title']) ?>"><img src="<?= e($img) ?>" alt="<?= e($c['title']) ?>" loading="lazy"><span aria-hidden="true">View</span></button>
      <?php endif; ?>
      <div class="cert-info">
        <?php if ($c['issued_date']): ?><small><?= e(full_date($c['issued_date'])) ?></small><?php endif; ?>
        <h3><?= e($c['title']) ?></h3>
        <?php if ($c['issuer']): ?><p class="cert-issuer"><?= e($c['issuer']) ?></p><?php endif; ?>
        <?php if ($c['description']): ?><p><?= e($c['description']) ?></p><?php endif; ?>
      </div>
    </article>
  <?php endforeach; else: ?><p class="muted">Certificates will be added soon.</p><?php endif; ?>
  </div>
</section>

<section class="contact" id="contact" data-view="contact">
  <div class="contact-photo"><img src="<?= e($avatar) ?>" alt="<?= e($first) ?>"><i></i><i></i></div>
  <h2>Have a project <em>in mind?</em></h2>
  <p>I&rsquo;d love to hear from you. Let&rsquo;s connect and see what we can build together.</p>
  <div class="contact-actions">
    <a class="btn light" href="mailto:<?= e($email) ?>">Send me an email</a>
    <button class="btn ghost copy-email" type="button" data-email="<?= e($email) ?>">Copy email address</button>
    <?php if ($phone): ?><a class="btn ghost" href="tel:<?= e(preg_replace('/[^0-9+]/', '', $phone)) ?>"><?= e($phone) ?></a><?php endif; ?>
  </div>
</section>
</main>

<div class="lightbox" role="dialog" aria-modal="true" aria-label="Photo viewer" hidden>
  <button type="button" class="lb-close" aria-label="Close">&times;</button>
  <button type="button" class="lb-nav lb-prev" aria-label="Previous photo">&#8249;</button>
  <button type="button" class="lb-nav lb-next" aria-label="Next photo">&#8250;</button>
  <figure><img src="" alt=""><figcaption></figcaption></figure>
</div>

<button class="to-top" aria-label="Back to top">&uarr;</button>
<div class="toast" role="status" aria-live="polite"></div>

<footer>
  <span><img src="<?= e($avatar) ?>" alt=""> &copy; <?= date('Y') ?> <?= e($name) ?>. Built with curiosity.</span>
</footer>
<script src="assets/main.js"></script>
</body>
</html>
