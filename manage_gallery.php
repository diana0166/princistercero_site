<?php
require_once __DIR__.'/../includes/db.php'; require_once __DIR__.'/../includes/functions.php'; require_login();
$page_title = 'Gallery';
const MAX_GALLERY_BYTES = 5 * 1024 * 1024; // 5 MB

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? ''; $id = (int)($_POST['id'] ?? 0);
    $old = null;
    if ($id) { $q = $conn->prepare('SELECT image FROM gallery WHERE id=?'); $q->bind_param('i', $id); $q->execute(); $old = ($q->get_result()->fetch_assoc()['image'] ?? null); $q->close(); }

    if ($action === 'delete' && $id) {
        $s = $conn->prepare('DELETE FROM gallery WHERE id=?'); $s->bind_param('i', $id); $s->execute(); $s->close();
        delete_upload($old);
        flash('Picture deleted.'); redirect('manage_gallery.php');
    }

    $caption = clean('caption', 200); $order = (int)($_POST['sort_order'] ?? 0);
    $image = $old;
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['image'];
        if ($file['error'] !== UPLOAD_ERR_OK) { flash('The picture could not be uploaded. Please try a smaller file.', 'error'); redirect('manage_gallery.php'); }
        if ($file['size'] > MAX_GALLERY_BYTES) { flash('Picture is too large. Maximum size is 5 MB.', 'error'); redirect('manage_gallery.php'); }
        $info = @getimagesize($file['tmp_name']);
        $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
        if (!$info || !isset($types[$info[2]])) { flash('Only JPG, PNG or WebP images are allowed.', 'error'); redirect('manage_gallery.php'); }
        $dir = project_root() . '/uploads'; if (!is_dir($dir)) mkdir($dir, 0755, true);
        $new = 'gal_' . bin2hex(random_bytes(8)) . '.' . $types[$info[2]];
        if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $new)) { flash('Could not save the picture. Check that the uploads folder is writable.', 'error'); redirect('manage_gallery.php'); }
        $image = $new;
    }
    if (!$image) { flash('Please choose a picture to upload.', 'error'); redirect('manage_gallery.php'); }

    if ($action === 'edit' && $id) {
        $s = $conn->prepare('UPDATE gallery SET caption=?,image=?,sort_order=? WHERE id=?'); $s->bind_param('ssii', $caption, $image, $order, $id);
    } else {
        if ($order === 0) $order = (int)$conn->query('SELECT COALESCE(MAX(sort_order),0)+1 AS n FROM gallery')->fetch_assoc()['n'];
        $s = $conn->prepare('INSERT INTO gallery(caption,image,sort_order) VALUES(?,?,?)'); $s->bind_param('ssi', $caption, $image, $order);
    }
    $s->execute(); $s->close();
    if ($old && $old !== $image) delete_upload($old);
    flash('Picture saved.'); redirect('manage_gallery.php');
}

$edit = null;
if (isset($_GET['edit'])) { $id = (int)$_GET['edit']; $s = $conn->prepare('SELECT * FROM gallery WHERE id=?'); $s->bind_param('i', $id); $s->execute(); $edit = $s->get_result()->fetch_assoc(); $s->close(); }
$rows = $conn->query('SELECT * FROM gallery ORDER BY sort_order ASC, id ASC');
require __DIR__.'/header.php';
?>
<div class="form-card rv" id="form"><h3><?= $edit ? 'Edit picture' : 'Add a picture' ?></h3>
<form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="<?= $edit ? 'edit' : 'add' ?>"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
  <div class="form-grid">
    <div class="field"><label>Caption</label><input name="caption" value="<?= e($edit['caption'] ?? '') ?>"></div>
    <div class="field"><label>Order (1 = first)</label><input type="number" name="sort_order" min="0" value="<?= e($edit['sort_order'] ?? '') ?>"></div>
    <div class="field full"><label>Picture (JPG, PNG or WebP, up to 5 MB)</label>
      <?php $cur = $edit ? gallery_image_url($edit['image'] ?? '', '../') : null; if ($cur): ?><div class="cert-preview"><img src="<?= e($cur) ?>" alt="Current picture"></div><?php endif; ?>
      <input type="file" name="image" accept="image/jpeg,image/png,image/webp" <?= $edit ? '' : 'required' ?>><?php if ($cur): ?><small class="muted">Leave empty to keep the current picture.</small><?php endif; ?>
    </div>
  </div>
  <div class="form-actions"><button class="btn green"><?= $edit ? 'Update picture' : 'Add picture' ?></button><?php if ($edit): ?><a class="btn soft" href="manage_gallery.php">Cancel</a><?php endif; ?></div>
</form></div>

<section class="panel rv" style="margin-top:22px"><div class="panel-head"><h3>All pictures</h3><div class="actions"><span class="badge"><?= $rows->num_rows ?> records</span><a class="btn small green" href="?#form">+ Add picture</a></div></div>
<div class="table-wrap"><table><thead><tr><th>PICTURE</th><th>CAPTION</th><th>ORDER</th><th>ACTIONS</th></tr></thead><tbody>
<?php while ($r = $rows->fetch_assoc()): $img = gallery_image_url($r['image'] ?? '', '../'); ?>
<tr><td><?= $img ? '<img class="thumb" src="'.e($img).'" alt="">' : '<div class="thumb-none">No image</div>' ?></td>
<td><b><?= e($r['caption']) ?></b></td><td><?= (int)$r['sort_order'] ?></td>
<td><div class="actions"><a class="btn small soft" href="?edit=<?= (int)$r['id'] ?>">Edit</a>
<form method="post" data-confirm="Delete this picture?"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn small danger">Delete</button></form></div></td></tr>
<?php endwhile; ?>
</tbody></table></div></section>
<?php require __DIR__.'/footer.php'; ?>
