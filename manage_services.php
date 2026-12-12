<?php
require_once __DIR__.'/../includes/db.php'; require_once __DIR__.'/../includes/functions.php'; require_login();
$page_title = 'Services';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? ''; $id = (int)($_POST['id'] ?? 0);
    if ($action === 'delete' && $id) {
        $s = $conn->prepare('DELETE FROM services WHERE id=?'); $s->bind_param('i', $id); $s->execute(); $s->close();
        flash('Service deleted.');
    } else {
        $title = clean('title', 150); $desc = clean('description', 1500);
        if ($title === '') { flash('Enter a service title.', 'error'); redirect('manage_services.php'); }
        if ($action === 'edit' && $id) {
            $s = $conn->prepare('UPDATE services SET title=?,description=? WHERE id=?'); $s->bind_param('ssi', $title, $desc, $id);
        } else {
            $s = $conn->prepare('INSERT INTO services(title,description) VALUES(?,?)'); $s->bind_param('ss', $title, $desc);
        }
        $s->execute(); $s->close(); flash('Service saved.');
    }
    redirect('manage_services.php');
}
$edit = null;
if (isset($_GET['edit'])) { $id = (int)$_GET['edit']; $s = $conn->prepare('SELECT * FROM services WHERE id=?'); $s->bind_param('i', $id); $s->execute(); $edit = $s->get_result()->fetch_assoc(); $s->close(); }
$rows = $conn->query('SELECT * FROM services ORDER BY id ASC');
require __DIR__.'/header.php';
?>
<div class="form-card rv" id="form"><h3><?= $edit ? 'Edit service' : 'Add a service' ?></h3>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="<?= $edit ? 'edit' : 'add' ?>"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
  <div class="form-grid">
    <div class="field full"><label>Service title</label><input name="title" required value="<?= e($edit['title'] ?? '') ?>"></div>
    <div class="field full"><label>Description</label><textarea name="description"><?= e($edit['description'] ?? '') ?></textarea></div>
  </div>
  <div class="form-actions"><button class="btn green"><?= $edit ? 'Update service' : 'Add service' ?></button><?php if ($edit): ?><a class="btn soft" href="manage_services.php">Cancel</a><?php endif; ?></div>
</form></div>

<section class="panel rv" style="margin-top:22px"><div class="panel-head"><h3>All services</h3><div class="actions"><span class="badge"><?= $rows->num_rows ?> records</span><a class="btn small green" href="?#form">+ Add service</a></div></div>
<div class="table-wrap"><table><thead><tr><th>SERVICE</th><th>DESCRIPTION</th><th>ACTIONS</th></tr></thead><tbody>
<?php while ($r = $rows->fetch_assoc()): ?>
<tr><td><b><?= e($r['title']) ?></b></td><td><?= e($r['description']) ?></td>
<td><div class="actions"><a class="btn small soft" href="?edit=<?= (int)$r['id'] ?>">Edit</a>
<form method="post" data-confirm="Delete this service?"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn small danger">Delete</button></form></div></td></tr>
<?php endwhile; ?>
</tbody></table></div></section>
<?php require __DIR__.'/footer.php'; ?>
