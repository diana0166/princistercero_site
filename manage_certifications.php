<?php
require_once __DIR__.'/../includes/db.php'; require_once __DIR__.'/../includes/functions.php'; require_login();
$page_title = 'Certifications';
const MAX_CERT_BYTES = 5 * 1024 * 1024; // 5 MB

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? ''; $id = (int)($_POST['id'] ?? 0);

    // Current record (for its existing picture)
    $old = null;
    if ($id) { $q = $conn->prepare('SELECT image FROM certifications WHERE id=?'); $q->bind_param('i', $id); $q->execute(); $old = ($q->get_result()->fetch_assoc()['image'] ?? null); $q->close(); }

    if ($action === 'delete' && $id) {
        $s = $conn->prepare('DELETE FROM certifications WHERE id=?'); $s->bind_param('i', $id); $s->execute(); $s->close();
        delete_upload($old);
        flash('Certificate deleted.'); redirect('manage_certifications.php');
    }

    $title = clean('title', 200); $issuer = clean('issuer', 200); $date = clean('issued_date', 10); $desc = clean('description', 1500);
    if ($title === '' || ($date !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date))) {
        flash('Enter a title and a valid date (or leave the date blank).', 'error'); redirect('manage_certifications.php');
    }

    $image = $old;
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['image'];
        if ($file['error'] !== UPLOAD_ERR_OK) { flash('The picture could not be uploaded. Please try a smaller file.', 'error'); redirect('manage_certifications.php'); }
        if ($file['size'] > MAX_CERT_BYTES) { flash('Picture is too large. Maximum size is 5 MB.', 'error'); redirect('manage_certifications.php'); }
        $info = @getimagesize($file['tmp_name']);
        $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
        if (!$info || !isset($types[$info[2]])) { flash('Only JPG, PNG or WebP images are allowed.', 'error'); redirect('manage_certifications.php'); }
        $dir = project_root() . '/uploads'; if (!is_dir($dir)) mkdir($dir, 0755, true);
        $new = 'cert_' . bin2hex(random_bytes(8)) . '.' . $types[$info[2]];
        if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $new)) { flash('Could not save the picture. Check that the uploads folder is writable.', 'error'); redirect('manage_certifications.php'); }
        $image = $new;
    }

    if ($action === 'edit' && $id) {
        $s = $conn->prepare("UPDATE certifications SET title=?,issuer=?,issued_date=NULLIF(?, ''),description=?,image=? WHERE id=?");
        $s->bind_param('sssssi', $title, $issuer, $date, $desc, $image, $id);
    } else {
        $s = $conn->prepare("INSERT INTO certifications(title,issuer,issued_date,description,image) VALUES(?,?,NULLIF(?, ''),?,?)");
        $s->bind_param('sssss', $title, $issuer, $date, $desc, $image);
    }
    $s->execute(); $s->close();
    if ($old && $old !== $image) delete_upload($old);
    flash('Certificate saved.'); redirect('manage_certifications.php');
}

$edit = null;
if (isset($_GET['edit'])) { $id = (int)$_GET['edit']; $s = $conn->prepare('SELECT * FROM certifications WHERE id=?'); $s->bind_param('i', $id); $s->execute(); $edit = $s->get_result()->fetch_assoc(); $s->close(); }
$rows = $conn->query('SELECT * FROM certifications ORDER BY issued_date DESC, id DESC');
require __DIR__.'/header.php';
?>
<div class="form-card rv" id="form"><h3><?= $edit ? 'Edit certificate' : 'Add a certificate' ?></h3>
<form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="<?= $edit ? 'edit' : 'add' ?>"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
  <div class="form-grid">
    <div class="field full"><label>Certificate title</label><input name="title" required value="<?= e($edit['title'] ?? '') ?>"></div>
    <div class="field"><label>Issued by</label><input name="issuer" value="<?= e($edit['issuer'] ?? '') ?>"></div>
    <div class="field"><label>Date issued</label><input type="date" name="issued_date" value="<?= e($edit['issued_date'] ?? '') ?>"></div>
    <div class="field full"><label>Description</label><textarea name="description"><?= e($edit['description'] ?? '') ?></textarea></div>
    <div class="field full"><label>Picture of the certificate (JPG, PNG or WebP, up to 5 MB)</label>
      <?php $cur = $edit ? cert_image_url($edit['image'] ?? '', '../') : null; if ($cur): ?><div class="cert-preview"><img src="<?= e($cur) ?>" alt="Current certificate picture"></div><?php endif; ?>
      <input type="file" name="image" accept="image/jpeg,image/png,image/webp"><?php if ($cur): ?><small class="muted">Leave empty to keep the current picture.</small><?php endif; ?>
    </div>
  </div>
  <div class="form-actions"><button class="btn green"><?= $edit ? 'Update certificate' : 'Add certificate' ?></button><?php if ($edit): ?><a class="btn soft" href="manage_certifications.php">Cancel</a><?php endif; ?></div>
</form></div>

<section class="panel rv" style="margin-top:22px"><div class="panel-head"><h3>All certificates</h3><div class="actions"><span class="badge"><?= $rows->num_rows ?> records</span><a class="btn small green" href="?#form">+ Add certificate</a></div></div>
<div class="table-wrap"><table><thead><tr><th>PICTURE</th><th>CERTIFICATE</th><th>ISSUED BY</th><th>DATE</th><th>ACTIONS</th></tr></thead><tbody>
<?php while ($r = $rows->fetch_assoc()): $img = cert_image_url($r['image'] ?? '', '../'); ?>
<tr><td><?= $img ? '<img class="thumb" src="'.e($img).'" alt="">' : '<div class="thumb-none">No image</div>' ?></td>
<td><b><?= e($r['title']) ?></b></td><td><?= e($r['issuer']) ?></td><td><?= e(full_date($r['issued_date'])) ?></td>
<td><div class="actions"><a class="btn small soft" href="?edit=<?= (int)$r['id'] ?>">Edit</a>
<form method="post" data-confirm="Delete this certificate?"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn small danger">Delete</button></form></div></td></tr>
<?php endwhile; ?>
</tbody></table></div></section>
<?php require __DIR__.'/footer.php'; ?>
