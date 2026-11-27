<?php
require __DIR__ . '/includes/bootstrap.php';
$user = require_login();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $display = trim((string)($_POST['display_name'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $bio = trim((string)($_POST['bio'] ?? ''));
    $currentPassword = (string)($_POST['current_password'] ?? '');
    $newPassword = (string)($_POST['new_password'] ?? '');
    if (mb_strlen($display) < 2 || mb_strlen($display) > 80) $error = 'Display name must be 2–80 characters.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $error = 'Enter a valid email address.';
    elseif (mb_strlen($bio) > 280) $error = 'Your bio can be up to 280 characters.';
    else {
        $check = db()->prepare('SELECT id FROM users WHERE email=? AND id<>? LIMIT 1');
        $check->execute([$email,$user['id']]);
        if ($check->fetchColumn()) $error = 'That email address is already in use.';
        else {
            try {
                if ($newPassword !== '') {
                    $hashStmt = db()->prepare('SELECT password_hash FROM users WHERE id=?');
                    $hashStmt->execute([$user['id']]);
                    $hash = (string)$hashStmt->fetchColumn();
                    if (!password_verify($currentPassword, $hash)) $error = 'Your current password is incorrect.';
                    elseif (strlen($newPassword) < 12) $error = 'Your new password must contain at least 12 characters.';
                    else db()->prepare('UPDATE users SET display_name=?,email=?,bio=?,password_hash=? WHERE id=?')->execute([$display,$email,$bio,password_hash($newPassword,PASSWORD_DEFAULT),$user['id']]);
                } else {
                    db()->prepare('UPDATE users SET display_name=?,email=?,bio=? WHERE id=?')->execute([$display,$email,$bio,$user['id']]);
                }
                if ($error === '') { flash('success','Your account settings have been updated.'); redirect('settings.php'); }
            } catch (Throwable) { $error = 'Could not update your settings. Please try again.'; }
        }
    }
}
$stmt=db()->prepare('SELECT display_name,email,bio FROM users WHERE id=?');$stmt->execute([$user['id']]);$profile=$stmt->fetch();
$pageTitle='Account settings';require __DIR__.'/includes/header.php';
?>
<section class="page-hero"><div class="container"><span class="eyebrow">Your account</span><h1>Account settings</h1><p>Keep your public profile current and protect your account with a strong password.</p></div></section>
<div class="container content-wrap"><div class="form-card" style="max-width:680px;margin:0 auto;box-shadow:none">
<?php if($error):?><div class="flash flash-error" style="margin:0 0 18px"><?=e($error)?></div><?php endif;?>
<form method="post"><?=csrf_field()?>
<div class="field"><label>Username</label><input value="<?=e($user['username'])?>" disabled><span class="field-hint">Usernames cannot be changed in this release.</span></div>
<div class="field"><label for="display_name">Display name</label><input id="display_name" name="display_name" required maxlength="80" value="<?=e($_POST['display_name']??$profile['display_name'])?>"></div>
<div class="field"><label for="email">Email</label><input id="email" name="email" type="email" required maxlength="190" value="<?=e($_POST['email']??$profile['email'])?>"></div>
<div class="field"><label for="bio">Short bio</label><textarea id="bio" name="bio" maxlength="280"><?=e($_POST['bio']??$profile['bio'])?></textarea><span class="field-hint">Up to 280 characters. This appears on your public profile.</span></div>
<div class="divider"></div><h3>Change password</h3><p class="small muted">Leave these fields blank to keep your current password.</p>
<div class="field"><label for="current_password">Current password</label><input id="current_password" name="current_password" type="password" autocomplete="current-password"></div>
<div class="field"><label for="new_password">New password</label><input id="new_password" name="new_password" type="password" minlength="12" autocomplete="new-password"><span class="field-hint">At least 12 characters.</span></div>
<button class="button button-primary button-wide">Save account settings</button>
</form></div></div>
<?php require __DIR__.'/includes/footer.php';?>
