<?php
require __DIR__ . '/includes/bootstrap.php';
if (is_installed()) { require __DIR__ . '/includes/header.php'; echo '<div class="container content-wrap"><div class="panel"><h2>OpenForge is already installed</h2><p>You can now use your site.</p><a class="button button-primary" href="index.php">Open OpenForge</a></div></div>'; require __DIR__ . '/includes/footer.php'; exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = strtolower(trim((string)($_POST['username'] ?? '')));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $display = trim((string)($_POST['display_name'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    if (!preg_match('/^[a-z0-9_]{3,24}$/', $username)) $error = 'Username must be 3–24 characters using letters, numbers and underscores.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $error = 'Enter a valid email address.';
    elseif (mb_strlen($display) < 2 || mb_strlen($display) > 80) $error = 'Display name must be 2–80 characters.';
    elseif (strlen($password) < 12) $error = 'Use a password with at least 12 characters.';
    else {
        try {
            $schema = file_get_contents(__DIR__ . '/database/schema.sql');
            foreach (array_filter(array_map('trim', explode(';', (string)$schema))) as $statement) db()->exec($statement);
            db()->beginTransaction();
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = db()->prepare("INSERT INTO users (username,email,password_hash,display_name,role) VALUES (?,?,?,?, 'admin')");
            $stmt->execute([$username,$email,$hash,$display]);
            $adminId = (int)db()->lastInsertId();
            $stmt = db()->prepare("INSERT INTO site_settings (setting_key,setting_value) VALUES ('installed','1')");
            $stmt->execute();
            db()->commit();
            session_regenerate_id(true);
            $_SESSION['user_id'] = $adminId;
            flash('success', 'OpenForge is installed. Welcome aboard!');
            redirect('index.php');
        } catch (Throwable $ex) {
            if (db()->inTransaction()) db()->rollBack();
            $error = 'Installation failed. Confirm the database details in config/database.php and that the database is empty. Database message: ' . $ex->getMessage();
        }
    }
}
$pageTitle = 'Install OpenForge';
require __DIR__ . '/includes/header.php';
?>
<div class="form-card"><span class="section-kicker">First-time setup</span><h1>Install OpenForge</h1><p class="form-intro">Create the initial administrator account. Database tables will be created automatically.</p>
<?php if ($error): ?><div class="flash flash-error" style="margin:0 0 18px"><?= e($error) ?></div><?php endif; ?>
<form method="post"><?= csrf_field() ?><div class="field"><label for="username">Administrator username</label><input id="username" name="username" required minlength="3" maxlength="24" pattern="[A-Za-z0-9_]+" value="<?= e($_POST['username'] ?? '') ?>"></div><div class="field"><label for="email">Email address</label><input id="email" type="email" name="email" required maxlength="190" value="<?= e($_POST['email'] ?? '') ?>"></div><div class="field"><label for="display_name">Display name</label><input id="display_name" name="display_name" required maxlength="80" value="<?= e($_POST['display_name'] ?? '') ?>"></div><div class="field"><label for="password">Strong password</label><input id="password" type="password" name="password" required minlength="12" autocomplete="new-password"><span class="field-hint">At least 12 characters. Save it securely.</span></div><button class="button button-primary button-wide" type="submit">Install OpenForge</button></form><p class="form-foot">Before setup, configure <code>config/database.php</code> using your InfinityFree MySQL credentials.</p></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
