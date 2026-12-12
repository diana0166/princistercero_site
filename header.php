<?php require_once __DIR__.'/../includes/functions.php'; require_login(); $current=basename($_SERVER['PHP_SELF']); $f=flash();
function nav_link($file,$label,$icon,$current){ return '<a class="side-link '.($current===$file?'active':'').'" href="'.$file.'">'.$icon.'<span>'.$label.'</span></a>'; }
$uname=$_SESSION['admin_username']??'Admin';
$__person=$conn->query('SELECT * FROM personal_info ORDER BY id LIMIT 1')->fetch_assoc()?:[];
$ic=[
 'about'=>'<svg class="ico" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>',
 'services'=>'<svg class="ico" viewBox="0 0 24 24"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V4h6v3"/></svg>',
 'hobbies'=>'<svg class="ico" viewBox="0 0 24 24"><path d="M12 21s-8-5.2-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 10c0 5.8-8 11-8 11z"/></svg>',
 'gallery'=>'<svg class="ico" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M21 16l-5-5-9 9"/></svg>',
 'exp'=>'<svg class="ico" viewBox="0 0 24 24"><path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11.5V16c0 1.5 3 3 6 3s6-1.5 6-3v-4.5"/></svg>',
 'skills'=>'<svg class="ico" viewBox="0 0 24 24"><path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.5 10.9c.6.5 1 1.2 1 2.1h5c0-.9.4-1.6 1-2.1A6 6 0 0 0 12 3z"/></svg>',
 'projects'=>'<svg class="ico" viewBox="0 0 24 24"><path d="M3 6a2 2 0 0 1 2-2h4l2 3h8a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>',
 'certs'=>'<svg class="ico" viewBox="0 0 24 24"><circle cx="12" cy="9" r="6"/><path d="M8.5 14L7 22l5-3 5 3-1.5-8"/></svg>',
 'resume'=>'<svg class="ico" viewBox="0 0 24 24"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h6"/></svg>',
 'dash'=>'<svg class="ico" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>',
 'web'=>'<svg class="ico" viewBox="0 0 24 24"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/></svg>',
 'logout'=>'<svg class="ico" viewBox="0 0 24 24"><path d="M9 4H5a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h4M16 8l4 4-4 4M20 12H9"/></svg>',
]; ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e($page_title??'Dashboard') ?> | My Portfolio</title><link rel="icon" href="<?= e(photo_url($__person,'../',true)) ?>"><link rel="stylesheet" href="admin_style.css"></head><body>
<div class="scrim"></div>
<div class="admin-shell"><aside class="sidebar"><a class="side-brand" href="dashboard.php"><img src="<?= e(photo_url($__person,'../',true)) ?>" alt=""><span><?= e(first_name($__person['full_name']??$uname)) ?>&rsquo;s Portfolio</span></a>
<nav class="side-nav">
<?= nav_link('manage_personal_info.php','About',$ic['about'],$current) ?>
<?= nav_link('manage_hobbies.php','Hobbies',$ic['hobbies'],$current) ?>
<?= nav_link('manage_gallery.php','Gallery',$ic['gallery'],$current) ?>
<?= nav_link('manage_services.php','Services',$ic['services'],$current) ?>
<?= nav_link('manage_experience.php','Experiences',$ic['exp'],$current) ?>
<?= nav_link('manage_skills.php','Skills',$ic['skills'],$current) ?>
<?= nav_link('manage_projects.php','Projects',$ic['projects'],$current) ?>
<?= nav_link('manage_certifications.php','Certifications',$ic['certs'],$current) ?>
<?= nav_link('manage_resume.php','Resume',$ic['resume'],$current) ?>
<?= nav_link('dashboard.php','Dashboard',$ic['dash'],$current) ?>
<a class="side-link" href="../index.php" target="_blank" rel="noopener"><?= $ic['web'] ?><span>View website</span></a>
<?= nav_link('logout.php','Log out',$ic['logout'],$current) ?>
</nav></aside>
<main class="main"><button type="button" class="menu-btn" aria-label="Open menu"><svg class="ico" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button>
<?php if($f): ?><div class="alert <?= e($f['type']) ?>" role="alert"><?= $f['type']==='success'?'&#10003;':'&#9888;' ?> <?= e($f['message']) ?></div><?php endif; ?>
<?php if(($page_title??'Dashboard')!=='Dashboard'): ?><div class="page-head"><h1><?= e($page_title) ?></h1><a class="back" href="dashboard.php">&larr; Dashboard</a></div><?php endif; ?>
