<?php
require_once __DIR__.'/../includes/db.php'; require_once __DIR__.'/../includes/functions.php'; require_login();
$page_title = 'About';

const MAX_PHOTO_BYTES = 4 * 1024 * 1024; // 4 MB

/** Delete an uploaded photo file (never touches the bundled default). */
function delete_photo_file($name) {
    if ($name && preg_match('/^[A-Za-z0-9_.-]+$/', $name)) {
        $path = project_root() . '/uploads/' . $name;
        if (is_file($path)) @unlink($path);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $v = [];
    foreach (['full_name','headline','short_bio','about_me','email','phone','address','location','ref_name','ref_position','ref_phone','ref_email'] as $f) {
        $v[$f] = clean($f, $f === 'about_me' ? 3000 : 500);
    }
    if ($v['full_name'] === '' || $v['email'] === '' || !filter_var($v['email'], FILTER_VALIDATE_EMAIL)) {
        flash('Please provide a name and valid email address.', 'error'); redirect('manage_personal_info.php');
    }

    // Current photo (if the record already exists)
    $oldPhoto = null;
    if ($id) {
        $q = $conn->prepare('SELECT photo FROM personal_info WHERE id=?'); $q->bind_param('i', $id); $q->execute();
        $row = $q->get_result()->fetch_assoc(); $q->close();
        $oldPhoto = $row['photo'] ?? null;
    }
    $photo = $oldPhoto;

    // New upload
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['photo'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            flash('The photo could not be uploaded. Please try a smaller file.', 'error'); redirect('manage_personal_info.php');
        }
        if ($file['size'] > MAX_PHOTO_BYTES) {
            flash('Photo is too large. Maximum size is 4 MB.', 'error'); redirect('manage_personal_info.php');
        }
        $info = @getimagesize($file['tmp_name']);
        $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
        if (!$info || !isset($types[$info[2]])) {
            flash('Only JPG, PNG or WebP images are allowed.', 'error'); redirect('manage_personal_info.php');
        }
        $dir = project_root() . '/uploads';
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        $newName = 'profile_' . bin2hex(random_bytes(8)) . '.' . $types[$info[2]];
        if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $newName)) {
            flash('Could not save the photo. Check that the uploads folder is writable.', 'error'); redirect('manage_personal_info.php');
        }
        $photo = $newName;
    } elseif (!empty($_POST['remove_photo'])) {
        $photo = null;
    }

    if ($v['ref_email'] !== '' && !filter_var($v['ref_email'], FILTER_VALIDATE_EMAIL)) {
        flash('The reference email address is not valid.', 'error'); redirect('manage_personal_info.php');
    }
    if ($id) {
        $st = $conn->prepare('UPDATE personal_info SET full_name=?,headline=?,short_bio=?,about_me=?,email=?,phone=?,address=?,location=?,ref_name=?,ref_position=?,ref_phone=?,ref_email=?,photo=? WHERE id=?');
        $st->bind_param('sssssssssssssi', $v['full_name'], $v['headline'], $v['short_bio'], $v['about_me'], $v['email'], $v['phone'], $v['address'], $v['location'], $v['ref_name'], $v['ref_position'], $v['ref_phone'], $v['ref_email'], $photo, $id);
    } else {
        $st = $conn->prepare('INSERT INTO personal_info(full_name,headline,short_bio,about_me,email,phone,address,location,ref_name,ref_position,ref_phone,ref_email,photo) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)');
        $st->bind_param('sssssssssssss', $v['full_name'], $v['headline'], $v['short_bio'], $v['about_me'], $v['email'], $v['phone'], $v['address'], $v['location'], $v['ref_name'], $v['ref_position'], $v['ref_phone'], $v['ref_email'], $photo);
    }
    $st->execute(); $st->close();
    if ($oldPhoto && $oldPhoto !== $photo) delete_photo_file($oldPhoto);
    flash('Personal information saved.'); redirect('manage_personal_info.php');
}

$r = $conn->query('SELECT * FROM personal_info ORDER BY id LIMIT 1');
$p = $r->fetch_assoc() ?: ['id'=>0,'full_name'=>'','headline'=>'','short_bio'=>'','about_me'=>'','email'=>'','phone'=>'','address'=>'','location'=>'','photo'=>null,'ref_name'=>'','ref_position'=>'','ref_phone'=>'','ref_email'=>''];
require __DIR__.'/header.php';
$hasCustom = !empty($p['photo']);
?>
<form class="form-card rv" method="post" enctype="multipart/form-data">
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">

  <div class="photo-field">
    <div class="photo-drop" id="photoDrop">
      <img id="photoPreview" src="<?= e(photo_url($p, '../')) ?>" alt="Current profile photo">
      <span class="photo-badge">Live preview</span>
    </div>
    <div class="photo-info">
      <h3>Profile photo</h3>
      <p>Shown in the hero section, contact section and admin area of your portfolio. A portrait photo (4:5) works best. JPG, PNG or WebP, up to 4 MB.</p>
      <div class="photo-actions">
        <label class="btn green" for="photoInput">Choose photo</label>
        <input type="file" id="photoInput" name="photo" accept="image/jpeg,image/png,image/webp" hidden>
        <?php if ($hasCustom): ?>
          <label class="check"><input type="checkbox" name="remove_photo" value="1" id="removePhoto"> Use default photo instead</label>
        <?php endif; ?>
      </div>
      <small id="photoName" class="photo-name">You can also drag and drop an image onto the preview.</small>
    </div>
  </div>

  <div class="form-grid">
  <?php
  $fields = ['full_name'=>'Full name','headline'=>'Headline / role','email'=>'Email address','phone'=>'Phone number','address'=>'Home address','location'=>'Location (shown on the website)','short_bio'=>'Short introduction','about_me'=>'About me / professional summary','--'=>'Reference person (shown on your resume)','ref_name'=>'Reference name','ref_position'=>'Reference position / workplace','ref_phone'=>'Reference contact number','ref_email'=>'Reference email'];
  foreach ($fields as $key=>$label):
    if ($key === '--'): ?><div class="section-note"><?= e($label) ?></div><?php continue; endif; ?>
    <div class="field <?= in_array($key,['short_bio','about_me'])?'full':'' ?>">
      <label><?= e($label) ?></label>
      <?php if (in_array($key,['short_bio','about_me'])): ?>
        <textarea name="<?= e($key) ?>"><?= e($p[$key] ?? '') ?></textarea>
      <?php else: ?>
        <input name="<?= e($key) ?>" <?= in_array($key,['email','ref_email'])?'type="email"':'type="text"' ?> value="<?= e($p[$key] ?? '') ?>" <?= in_array($key,['full_name','email'])?'required':'' ?>>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
  </div>
  <div class="form-actions"><button class="btn green">Save changes</button><a class="btn soft" href="dashboard.php">Cancel</a></div>
</form>
<?php require __DIR__.'/footer.php'; ?>
