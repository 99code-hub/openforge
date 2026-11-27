<?php
require __DIR__ . '/includes/bootstrap.php';
$user = require_login();
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM projects WHERE id=?');
$stmt->execute([$id]);
$p = $stmt->fetch();
if (!$p || !can_manage_project($p, $user)) { http_response_code(404); exit('Project not found.'); }
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = (string)($_POST['action'] ?? 'update');
    if ($action === 'add_member') {
        $memberName = strtolower(trim((string)($_POST['member_username'] ?? '')));
        $memberRole = (string)($_POST['member_role'] ?? 'contributor');
        if (!preg_match('/^[a-z0-9_]{3,24}$/', $memberName)) $error = 'Enter a valid OpenForge username.';
        elseif (!in_array($memberRole, ['maintainer', 'contributor'], true)) $error = 'Choose a valid collaborator role.';
        else {
            $find = db()->prepare('SELECT id FROM users WHERE username=? AND is_active=1 LIMIT 1');
            $find->execute([$memberName]);
            $memberId = (int)$find->fetchColumn();
            if (!$memberId) $error = 'No active OpenForge account was found for that username.';
            elseif ($memberId === (int)$p['owner_id']) $error = 'The project owner is already a maintainer.';
            else {
                db()->prepare('INSERT INTO project_members (project_id,user_id,member_role) VALUES (?,?,?) ON DUPLICATE KEY UPDATE member_role=VALUES(member_role)')->execute([$id,$memberId,$memberRole]);
                flash('success', 'Collaborator added or role updated.');
                redirect('manage-project.php?id=' . $id);
            }
        }
    } elseif ($action === 'remove_member') {
        $memberId = (int)($_POST['member_id'] ?? 0);
        if ($memberId > 0 && $memberId !== (int)$p['owner_id']) {
            db()->prepare('DELETE FROM project_members WHERE project_id=? AND user_id=?')->execute([$id,$memberId]);
            flash('success', 'Collaborator removed from the OpenForge listing.');
            redirect('manage-project.php?id=' . $id);
        }
        $error = 'That collaborator cannot be removed.';
    } else {
        $name = trim((string)($_POST['name'] ?? ''));
        $summary = trim((string)($_POST['summary'] ?? ''));
        $description = trim((string)($_POST['description'] ?? ''));
        $provider = (string)($_POST['provider'] ?? 'github');
        $repo = trim((string)($_POST['repository_url'] ?? ''));
        $visibility = (string)($_POST['visibility'] ?? 'public');
        $topics = trim((string)($_POST['topics'] ?? ''));
        if (mb_strlen($name) < 2 || mb_strlen($name) > 100) $error = 'Project name must be 2–100 characters.';
        elseif (mb_strlen($summary) < 10 || mb_strlen($summary) > 240) $error = 'Summary must be 10–240 characters.';
        elseif (!valid_repository_url($provider, $repo)) $error = 'Invalid repository URL.';
        elseif (!in_array($visibility, ['public','unlisted','private'], true)) $error = 'Invalid visibility.';
        elseif (mb_strlen($description) > 12000 || mb_strlen($topics) > 500) $error = 'Description or topics are too long.';
        else {
            db()->prepare('UPDATE projects SET name=?,summary=?,description=?,provider=?,repository_url=?,visibility=?,topics=? WHERE id=?')->execute([$name,$summary,$description,$provider,$repo,$visibility,$topics,$id]);
            flash('success', 'Project details updated.');
            redirect('project.php?slug=' . rawurlencode($p['slug']));
        }
    }
}
$membersStmt = db()->prepare('SELECT u.id,u.username,u.display_name,m.member_role,m.created_at FROM project_members m JOIN users u ON u.id=m.user_id WHERE m.project_id=? ORDER BY m.member_role,u.username');
$membersStmt->execute([$id]);
$members = $membersStmt->fetchAll();
$pageTitle = 'Manage ' . $p['name'];
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><span class="eyebrow">Project settings</span><h1>Manage project</h1><p>Update your OpenForge listing and manage its OpenForge collaborators. Repository permissions still live on the provider.</p></div></section>
<div class="container content-wrap">
  <div class="form-card" style="max-width:760px;margin:0 auto;box-shadow:none">
    <?php if ($error): ?><div class="flash flash-error" style="margin:0 0 18px"><?=e($error)?></div><?php endif; ?>
    <h2>Project details</h2>
    <form method="post"><?=csrf_field()?><input type="hidden" name="id" value="<?=e($p['id'])?>"><input type="hidden" name="action" value="update">
      <div class="field"><label>Project name</label><input name="name" required maxlength="100" value="<?=e($_POST['name']??$p['name'])?>"></div>
      <div class="field"><label>Short summary</label><input name="summary" required minlength="10" maxlength="240" value="<?=e($_POST['summary']??$p['summary'])?>"></div>
      <div class="form-row"><div class="field"><label>Git provider</label><select name="provider"><option value="github" <?=$p['provider']==='github'?'selected':''?>>GitHub</option><option value="codeberg" <?=$p['provider']==='codeberg'?'selected':''?>>Codeberg</option></select></div><div class="field"><label>OpenForge visibility</label><select name="visibility"><?php foreach(['public','unlisted','private'] as $v):?><option value="<?=e($v)?>" <?=$p['visibility']===$v?'selected':''?>><?=e(ucfirst($v))?></option><?php endforeach;?></select></div></div>
      <div class="field"><label>Repository URL</label><input name="repository_url" type="url" required value="<?=e($_POST['repository_url']??$p['repository_url'])?>"></div>
      <div class="field"><label>Topics</label><input name="topics" maxlength="500" value="<?=e($_POST['topics']??$p['topics'])?>"></div>
      <div class="field"><label>Description</label><textarea name="description" maxlength="12000"><?=e($_POST['description']??$p['description'])?></textarea></div>
      <button class="button button-primary button-wide">Save project details</button>
    </form>
    <div class="divider"></div>
    <h2>Collaborators</h2>
    <p class="small muted">Add OpenForge members to help manage the project page and access private OpenForge listings. This does not grant access to the linked Git repository; configure repository access separately at GitHub or Codeberg.</p>
    <form method="post" class="form-row" style="align-items:end"><?=csrf_field()?><input type="hidden" name="id" value="<?=e($id)?>"><input type="hidden" name="action" value="add_member"><div class="field"><label>OpenForge username</label><input name="member_username" required minlength="3" maxlength="24" placeholder="username"></div><div class="field"><label>Role</label><select name="member_role"><option value="contributor">Contributor</option><option value="maintainer">Maintainer</option></select></div><button class="button button-dark" style="margin-bottom:17px">Add collaborator</button></form>
    <?php if ($members): ?><div class="stack"><?php foreach ($members as $m): ?><div class="flex-between" style="padding:11px 0;border-top:1px solid var(--line)"><div><strong><?=e($m['display_name'])?></strong><div class="small muted">@<?=e($m['username'])?> · <?=e(ucfirst($m['member_role']))?></div></div><form method="post" data-confirm="Remove this collaborator from the OpenForge project?"> <?=csrf_field()?><input type="hidden" name="id" value="<?=e($id)?>"><input type="hidden" name="action" value="remove_member"><input type="hidden" name="member_id" value="<?=e($m['id'])?>"><button class="button button-danger button-small">Remove</button></form></div><?php endforeach;?></div><?php else: ?><p class="small muted">No additional collaborators yet.</p><?php endif; ?>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
