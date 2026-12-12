<?php
require_once __DIR__.'/../includes/db.php'; require_once __DIR__.'/../includes/functions.php'; require_login();
$page_title = 'Resume';

const MAX_RESUME_BYTES = 5 * 1024 * 1024; // 5 MB

function delete_resume_file($name) {
    if ($name && preg_match('/^[A-Za-z0-9_.-]+$/', $name)) {
        $path = project_root() . '/uploads/' . $name;
        if (is_file($path)) @unlink($path);
    }
}

$p = $conn->query('SELECT * FROM personal_info ORDER BY id LIMIT 1')->fetch_assoc() ?: [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (empty($p['id'])) { flash('Please fill in Personal Information first.', 'error'); redirect('manage_personal_info.php'); }
    $id = (int)$p['id'];
    $old = $p['resume'] ?? null;
    $action = $_POST['action'] ?? '';

    if ($action === 'remove') {
        $st = $conn->prepare('UPDATE personal_info SET resume=NULL WHERE id=?'); $st->bind_param('i', $id); $st->execute(); $st->close();
        delete_resume_file($old);
        flash('Uploaded resume removed. The auto-generated resume is now used.'); redirect('manage_resume.php');
    }

    if (!isset($_FILES['resume']) || $_FILES['resume']['error'] === UPLOAD_ERR_NO_FILE) { flash('Choose a PDF file first.', 'error'); redirect('manage_resume.php'); }
    $file = $_FILES['resume'];
    if ($file['error'] !== UPLOAD_ERR_OK) { flash('The resume could not be uploaded. Please try a smaller file.', 'error'); redirect('manage_resume.php'); }
    if ($file['size'] > MAX_RESUME_BYTES) { flash('Resume is too large. Maximum size is 5 MB.', 'error'); redirect('manage_resume.php'); }
    $head = (string)file_get_contents($file['tmp_name'], false, null, 0, 5);
    if ($head !== '%PDF-') { flash('Only PDF files are allowed.', 'error'); redirect('manage_resume.php'); }

    $dir = project_root() . '/uploads';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $new = 'resume_' . bin2hex(random_bytes(8)) . '.pdf';
    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $new)) { flash('Could not save the resume. Check that the uploads folder is writable.', 'error'); redirect('manage_resume.php'); }
    $st = $conn->prepare('UPDATE personal_info SET resume=? WHERE id=?'); $st->bind_param('si', $new, $id); $st->execute(); $st->close();
    if ($old && $old !== $new) delete_resume_file($old);
    flash('Resume uploaded. Visitors can now download it from your portfolio.'); redirect('manage_resume.php');
}

$current = resume_file($p);
$size = $current ? round(filesize(project_root().'/uploads/'.$current) / 1024) : 0;
require __DIR__.'/header.php';
?>
<section class="panel rv resume-status">
  <div class="resume-doc" aria-hidden="true"><svg class="ico" viewBox="0 0 24 24"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h6"/></svg></div>
  <div class="resume-info">
    <h3><?= $current ? 'Your uploaded resume is live' : 'Using the auto-generated resume' ?></h3>
    <p><?= $current ? 'PDF &middot; '.(int)$size.' KB. The &ldquo;Resume&rdquo; buttons on your portfolio download this file.' : 'No PDF uploaded yet. The &ldquo;Resume&rdquo; buttons open a printable resume built from your Personal Information, Skills, Experience and Projects.' ?></p>
    <div class="welcome-links">
      <a class="btn green small" href="<?= e(resume_url($p,'../')) ?>" target="_blank"><?= $current ? 'View uploaded PDF' : 'Preview resume' ?></a>
      <?php if ($current): ?><a class="btn soft small" href="../resume.php" target="_blank">Preview auto-generated</a><?php endif; ?>
    </div>
  </div>
</section>

<form class="form-card rv" method="post" enctype="multipart/form-data" style="margin-top:22px">
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <input type="hidden" name="action" value="upload">
  <h3><?= $current ? 'Replace resume' : 'Upload your resume' ?></h3>
  <p class="muted" style="margin:6px 0 18px">PDF only, up to 5 MB. The file is checked on the server and saved with a random name.</p>
  <div class="field"><label for="resumeInput">Resume (PDF)</label><input id="resumeInput" type="file" name="resume" accept="application/pdf,.pdf" required></div>
  <div class="form-actions"><button class="btn green"><?= $current ? 'Replace resume' : 'Upload resume' ?></button></div>
</form>

<?php if ($current): ?>
<form method="post" data-confirm="Remove the uploaded resume?" style="margin-top:14px">
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="remove">
  <button class="btn small danger">Remove uploaded resume</button>
</form>
<?php endif; ?>
<?php require __DIR__.'/footer.php'; ?>
