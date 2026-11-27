<?php
require __DIR__ . '/includes/bootstrap.php';
if (current_user()) redirect('dashboard.php');
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $username=strtolower(trim((string)($_POST['username']??''))); $email=strtolower(trim((string)($_POST['email']??''))); $display=trim((string)($_POST['display_name']??'')); $password=(string)($_POST['password']??'');
    if (!preg_match('/^[a-z0-9_]{3,24}$/',$username)) $error='Username must be 3–24 characters using letters, numbers and underscores.';
    elseif (!filter_var($email,FILTER_VALIDATE_EMAIL)) $error='Enter a valid email address.';
    elseif (mb_strlen($display)<2 || mb_strlen($display)>80) $error='Display name must be 2–80 characters.';
    elseif (strlen($password)<12) $error='Use a password with at least 12 characters.';
    else {
      try {$stmt=db()->prepare('INSERT INTO users (username,email,password_hash,display_name) VALUES (?,?,?,?)');$stmt->execute([$username,$email,password_hash($password,PASSWORD_DEFAULT),$display]);session_regenerate_id(true);$_SESSION['user_id']=(int)db()->lastInsertId();flash('success','Your OpenForge account is ready.');redirect('dashboard.php');}
      catch(PDOException $ex){$error=(string)$ex->getCode()==='23000'?'That username or email is already registered.':'Could not create your account. Please try again.';}
    }
}
$pageTitle='Create your account';require __DIR__.'/includes/header.php';
?>
<div class="form-card"><span class="section-kicker">Join the community</span><h1>Create your account</h1><p class="form-intro">Build your profile, share projects and find people to build with.</p><?php if($error):?><div class="flash flash-error" style="margin:0 0 18px"><?=e($error)?></div><?php endif;?>
<form method="post"><?=csrf_field()?><div class="field"><label for="display_name">Display name</label><input id="display_name" name="display_name" required maxlength="80" value="<?=e($_POST['display_name']??'')?>"></div><div class="field"><label for="username">Username</label><input id="username" name="username" required minlength="3" maxlength="24" pattern="[A-Za-z0-9_]+" value="<?=e($_POST['username']??'')?>"><span class="field-hint">3–24 letters, numbers or underscores.</span></div><div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" required maxlength="190" value="<?=e($_POST['email']??'')?>"></div><div class="field"><label for="password">Password</label><input id="password" name="password" type="password" required minlength="12" autocomplete="new-password"><span class="field-hint">At least 12 characters.</span></div><button class="button button-primary button-wide" type="submit">Create account</button></form><p class="form-foot">Already a member? <a href="login.php">Sign in</a>.</p></div>
<?php require __DIR__.'/includes/footer.php';?>
