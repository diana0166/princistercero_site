<?php
require_once __DIR__.'/../includes/db.php'; require_once __DIR__.'/../includes/functions.php'; require_login();
$page_title='Dashboard';
require __DIR__.'/header.php';
$person=$conn->query('SELECT * FROM personal_info ORDER BY id LIMIT 1')->fetch_assoc()?:[];
$count=function($t) use($conn){ $r=$conn->query('SELECT COUNT(*) c FROM '.$t); return $r?(int)$r->fetch_assoc()['c']:0; };
$tables=['About'=>null,'Hobbies'=>'hobbies','Gallery'=>'gallery','Services'=>'services','Experience'=>'experience','Skills'=>'skills','Projects'=>'projects','Certifications'=>'certifications','Resume'=>null];
$h=(int)date('G'); $greet=$h<12?'Good morning':($h<18?'Good afternoon':'Good evening');
$cards=[
 ['About','Edit your personal information and summary','manage_personal_info.php','#8a6240',$ic['about']],
 ['Hobbies','Manage your hobbies and interests','manage_hobbies.php','#a8514b',$ic['hobbies']],
 ['Gallery','Upload and arrange your pictures','manage_gallery.php','#7a8a52',$ic['gallery']],
 ['Services','Edit the services you offer','manage_services.php','#c08a45',$ic['services']],
 ['Experience','Manage your education and background experiences','manage_experience.php','#a8514b',$ic['exp']],
 ['Skills','Manage your skills','manage_skills.php','#d9a23a',$ic['skills']],
 ['Projects','Manage your projects','manage_projects.php','#7a8a52',$ic['projects']],
 ['Certifications','Manage your certifications and achievements','manage_certifications.php','#5a3a28',$ic['certs']],
 ['Resume','Upload or preview your resume','manage_resume.php','#b0703c',$ic['resume']],
];
?>
<section class="dash">
  <div class="dash-intro">
    <span class="dash-greet"><?= e($greet) ?>, <?= e(first_name($person['full_name']??$uname)) ?> &#128075;</span>
    <h1>Dashboard</h1><i class="dash-rule"></i>
    <p>Manage all your portfolio content from here. You can add, edit, and delete sections including About, Hobbies, Gallery, Services, Experience, Skills, Projects, Certifications, and Resume.</p>
    <div class="owner-card"><img src="<?= e(photo_url($person,'../',true)) ?>" alt=""><div><b><?= e($person['full_name']??'') ?></b><small>Website owner</small><small><?= e($person['headline']??'') ?></small></div></div>
  </div>
  <div class="dash-grid">
  <?php foreach($cards as $c):
    if($c[0]==='Resume'){ $has=!empty($person['resume']); $stat=$has?'Uploaded':'Not uploaded'; $cls=$has?'ok':'warn'; }
    elseif($c[0]==='About'){ $stat='Profile'; $cls='ok'; }
    else { $n=$count($tables[$c[0]]); $stat=$n.($n===1?' item':' items'); $cls=$n?'ok':'warn'; }
  ?>
    <div class="dash-card rv" style="--c:<?= $c[3] ?>">
      <span class="dash-stat <?= $cls ?>"><?= e($stat) ?></span>
      <div class="dash-ico"><?= $c[4] ?></div>
      <h3><?= e($c[0]) ?></h3>
      <p><?= e($c[1]) ?></p>
      <a class="go-btn" href="<?= e($c[2]) ?>" aria-label="Go to <?= e($c[0]) ?>">Go <span aria-hidden="true">&rarr;</span></a>
    </div>
  <?php endforeach; ?>
  </div>
</section>
<?php require __DIR__.'/footer.php'; ?>
