<?php
require_once __DIR__.'/../includes/db.php'; require_once __DIR__.'/../includes/functions.php'; require_login();
$page_title = 'Hobbies';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? ''; $id = (int)($_POST['id'] ?? 0);
    if ($action === 'delete' && $id) {
        $s = $conn->prepare('DELETE FROM hobbies WHERE id=?'); $s->bind_param('i', $id); $s->execute(); $s->close();
        flash('Hobby deleted.');
    } else {
        $title = clean('title', 120); $desc = clean('description', 1500); $icon = clean('icon', 8);
        if ($title === '') { flash('Enter a hobby title.', 'error'); redirect('manage_hobbies.php'); }
        if ($action === 'edit' && $id) {
            $s = $conn->prepare('UPDATE hobbies SET title=?,description=?,icon=? WHERE id=?'); $s->bind_param('sssi', $title, $desc, $icon, $id);
        } else {
            $s = $conn->prepare('INSERT INTO hobbies(title,description,icon) VALUES(?,?,?)'); $s->bind_param('sss', $title, $desc, $icon);
        }
        $s->execute(); $s->close(); flash('Hobby saved.');
    }
    redirect('manage_hobbies.php');
}
$edit = null;
if (isset($_GET['edit'])) { $id = (int)$_GET['edit']; $s = $conn->prepare('SELECT * FROM hobbies WHERE id=?'); $s->bind_param('i', $id); $s->execute(); $edit = $s->get_result()->fetch_assoc(); $s->close(); }
$rows = $conn->query('SELECT * FROM hobbies ORDER BY id ASC');
require __DIR__.'/header.php';
?>
<div class="form-card rv" id="form"><h3><?= $edit ? 'Edit hobby' : 'Add a hobby' ?></h3>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="<?= $edit ? 'edit' : 'add' ?>"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
  <div class="form-grid">
    <div class="field"><label>Hobby title</label><input name="title" required value="<?= e($edit['title'] ?? '') ?>"></div>
    <div class="field"><label>Emoji icon (e.g. 🎬 💃 💖)</label><input name="icon" maxlength="8" value="<?= e($edit['icon'] ?? '') ?>"></div>
    <div class="field full"><label>Description</label><textarea name="description"><?= e($edit['description'] ?? '') ?></textarea></div>
  </div>
  <div class="form-actions"><button class="btn green"><?= $edit ? 'Update hobby' : 'Add hobby' ?></button><?php if ($edit): ?><a class="btn soft" href="manage_hobbies.php">Cancel</a><?php endif; ?></div>
</form></div>

<section class="panel rv" style="margin-top:22px"><div class="panel-head"><h3>All hobbies</h3><div class="actions"><span class="badge"><?= $rows->num_rows ?> records</span><a class="btn small green" href="?#form">+ Add hobby</a></div></div>
<div class="table-wrap"><table><thead><tr><th>ICON</th><th>HOBBY</th><th>DESCRIPTION</th><th>ACTIONS</th></tr></thead><tbody>
<?php while ($r = $rows->fetch_assoc()): ?>
<tr><td style="font-size:22px"><?= e($r['icon']) ?></td><td><b><?= e($r['title']) ?></b></td><td><?= e($r['description']) ?></td>
<td><div class="actions"><a class="btn small soft" href="?edit=<?= (int)$r['id'] ?>">Edit</a>
<form method="post" data-confirm="Delete this hobby?"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn small danger">Delete</button></form></div></td></tr>
<?php endwhile; ?>
</tbody></table></div></section>
<?php require __DIR__.'/footer.php'; ?>
