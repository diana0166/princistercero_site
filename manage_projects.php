<?php
require_once __DIR__.'/../includes/db.php'; require_once __DIR__.'/../includes/functions.php'; require_login();
$page_title = 'Projects';
const MAX_PROJECT_FILE = 10 * 1024 * 1024; // 10 MB
const PROJECT_EXT = ['pdf','zip','rar','7z','doc','docx','ppt','pptx','xls','xlsx','txt','png','jpg','jpeg','webp'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? ''; $id = (int)($_POST['id'] ?? 0);

    $oldFile = null;
    if ($id) { $q = $conn->prepare('SELECT project_file FROM projects WHERE id=?'); $q->bind_param('i', $id); $q->execute(); $oldFile = $q->get_result()->fetch_assoc()['project_file'] ?? null; $q->close(); }

    if ($action === 'delete' && $id) {
        $s = $conn->prepare('DELETE FROM projects WHERE id=?'); $s->bind_param('i', $id); $s->execute(); $s->close();
        delete_upload($oldFile);
        flash('Project deleted.'); redirect('manage_projects.php');
    }

    $name = clean('project_name', 150); $desc = clean('description', 3000); $tech = clean('technologies', 300); $url = clean('project_url', 500);
    if (!$name || ($url !== '' && !filter_var($url, FILTER_VALIDATE_URL))) { flash('Enter a project name and a valid URL (or leave URL blank).', 'error'); redirect('manage_projects.php'); }

    $file = $oldFile; $fileName = null;
    if ($oldFile) { $q = $conn->prepare('SELECT project_file_name FROM projects WHERE id=?'); $q->bind_param('i', $id); $q->execute(); $fileName = $q->get_result()->fetch_assoc()['project_file_name'] ?? null; $q->close(); }

    if (isset($_FILES['project_file']) && $_FILES['project_file']['error'] !== UPLOAD_ERR_NO_FILE) {
        $f = $_FILES['project_file'];
        if ($f['error'] !== UPLOAD_ERR_OK) { flash('The file could not be uploaded. Please try a smaller file.', 'error'); redirect('manage_projects.php'); }
        if ($f['size'] > MAX_PROJECT_FILE) { flash('File is too large. Maximum size is 10 MB.', 'error'); redirect('manage_projects.php'); }
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, PROJECT_EXT, true)) { flash('Allowed files: PDF, ZIP, RAR, 7Z, Word, PowerPoint, Excel, TXT, PNG, JPG, WebP.', 'error'); redirect('manage_projects.php'); }
        if ($ext === 'pdf' && file_get_contents($f['tmp_name'], false, null, 0, 4) !== '%PDF') { flash('That file is not a valid PDF.', 'error'); redirect('manage_projects.php'); }
        if (in_array($ext, ['png','jpg','jpeg','webp'], true) && !@getimagesize($f['tmp_name'])) { flash('That file is not a valid image.', 'error'); redirect('manage_projects.php'); }
        $dir = project_root() . '/uploads'; if (!is_dir($dir)) mkdir($dir, 0755, true);
        $new = 'proj_' . bin2hex(random_bytes(8)) . '.' . $ext;
        if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $new)) { flash('Could not save the file. Check that the uploads folder is writable.', 'error'); redirect('manage_projects.php'); }
        $file = $new;
        $fileName = mb_substr(preg_replace('/[^\p{L}\p{N}._ ()-]/u', '_', basename($f['name'])), 0, 200);
    } elseif (!empty($_POST['remove_file'])) { $file = null; $fileName = null; }

    if ($action === 'edit' && $id) {
        $s = $conn->prepare("UPDATE projects SET project_name=?,description=?,technologies=?,project_url=NULLIF(?, ''),project_file=?,project_file_name=? WHERE id=?");
        $s->bind_param('ssssssi', $name, $desc, $tech, $url, $file, $fileName, $id);
    } else {
        $s = $conn->prepare("INSERT INTO projects(project_name,description,technologies,project_url,project_file,project_file_name) VALUES(?,?,?,NULLIF(?, ''),?,?)");
        $s->bind_param('ssssss', $name, $desc, $tech, $url, $file, $fileName);
    }
    $s->execute(); $s->close();
    if ($oldFile && $oldFile !== $file) delete_upload($oldFile);
    flash('Project saved.'); redirect('manage_projects.php');
}

$edit = null;
if (isset($_GET['edit'])) { $id = (int)$_GET['edit']; $s = $conn->prepare('SELECT * FROM projects WHERE id=?'); $s->bind_param('i', $id); $s->execute(); $edit = $s->get_result()->fetch_assoc(); $s->close(); }
$rows = $conn->query('SELECT * FROM projects ORDER BY id DESC');
require __DIR__.'/header.php';
?>
<div class="form-card rv" id="form"><h3><?= $edit ? 'Edit project' : 'Add a project' ?></h3>
<form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="<?= $edit ? 'edit' : 'add' ?>"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
  <div class="form-grid">
    <div class="field full"><label>Project name</label><input name="project_name" required value="<?= e($edit['project_name'] ?? '') ?>"></div>
    <div class="field full"><label>Description</label><textarea name="description"><?= e($edit['description'] ?? '') ?></textarea></div>
    <div class="field"><label>Technologies</label><input name="technologies" placeholder="PHP, MySQL, HTML, CSS" value="<?= e($edit['technologies'] ?? '') ?>"></div>
    <div class="field"><label>Project URL</label><input type="url" name="project_url" value="<?= e($edit['project_url'] ?? '') ?>"></div>
    <div class="field full"><label>Project file (PDF, ZIP, Word, PowerPoint, Excel, TXT or image &middot; up to 10 MB)</label>
      <?php $curFile = $edit ? project_file_url($edit['project_file'] ?? '', '../') : null; if ($curFile): ?>
        <div class="file-current">&#128206; <a href="<?= e($curFile) ?>" target="_blank" rel="noopener"><?= e($edit['project_file_name'] ?: $edit['project_file']) ?></a>
          <label class="check"><input type="checkbox" name="remove_file" value="1"> Remove this file</label></div>
      <?php endif; ?>
      <input type="file" name="project_file" accept=".pdf,.zip,.rar,.7z,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.png,.jpg,.jpeg,.webp">
      <?php if ($curFile): ?><small class="muted">Choose a new file to replace the current one.</small><?php endif; ?>
    </div>
  </div>
  <div class="form-actions"><button class="btn green"><?= $edit ? 'Update project' : 'Add project' ?></button><?php if ($edit): ?><a class="btn soft" href="manage_projects.php">Cancel</a><?php endif; ?></div>
</form></div>

<section class="panel rv" style="margin-top:22px"><div class="panel-head"><h3>All projects</h3><div class="actions"><span class="badge"><?= $rows->num_rows ?> records</span><a class="btn small green" href="?#form">+ Add project</a></div></div>
<div class="table-wrap"><table><thead><tr><th>PROJECT</th><th>TECHNOLOGIES</th><th>URL</th><th>FILE</th><th>ACTIONS</th></tr></thead><tbody>
<?php while ($r = $rows->fetch_assoc()): $fu = project_file_url($r['project_file'] ?? '', '../'); ?>
<tr><td><b><?= e($r['project_name']) ?></b></td><td><?= e($r['technologies']) ?></td>
<td><?= $r['project_url'] ? '<a href="'.e($r['project_url']).'" target="_blank" rel="noopener">Open ↗</a>' : '—' ?></td>
<td><?= $fu ? '<a href="'.e($fu).'" target="_blank" rel="noopener">&#128206; '.e($r['project_file_name'] ?: 'File').'</a>' : '—' ?></td>
<td><div class="actions"><a class="btn small soft" href="?edit=<?= (int)$r['id'] ?>">Edit</a>
<form method="post" data-confirm="Delete this project?"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn small danger">Delete</button></form></div></td></tr>
<?php endwhile; ?>
</tbody></table></div></section>
<?php require __DIR__.'/footer.php'; ?>
