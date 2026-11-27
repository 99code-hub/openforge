<?php
declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . $path, true, 303);
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $sent = (string)($_POST['csrf'] ?? '');
    if ($sent === '' || !hash_equals(csrf_token(), $sent)) {
        http_response_code(419);
        exit('Your session token expired. Go back, refresh the page, and try again.');
    }
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function take_flashes(): array
{
    $items = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $items;
}

function current_user(): ?array
{
    static $loaded = false;
    static $user = null;
    if ($loaded) return $user;
    $loaded = true;
    $id = (int)($_SESSION['user_id'] ?? 0);
    if ($id < 1) return null;
    $stmt = db()->prepare('SELECT id, username, email, display_name, bio, role, created_at FROM users WHERE id = ? AND is_active = 1 LIMIT 1');
    $stmt->execute([$id]);
    $user = $stmt->fetch() ?: null;
    if (!$user) unset($_SESSION['user_id']);
    return $user;
}

function require_login(): array
{
    $user = current_user();
    if (!$user) {
        flash('info', 'Please sign in to continue.');
        redirect('login.php');
    }
    return $user;
}

function is_project_member(int $projectId, int $userId): bool
{
    $stmt = db()->prepare('SELECT 1 FROM project_members WHERE project_id = ? AND user_id = ?');
    $stmt->execute([$projectId, $userId]);
    return (bool)$stmt->fetchColumn();
}

function can_manage_project(array $project, ?array $user): bool
{
    if (!$user) return false;
    if ((int)$project['owner_id'] === (int)$user['id'] || $user['role'] === 'admin') return true;
    $stmt = db()->prepare("SELECT 1 FROM project_members WHERE project_id = ? AND user_id = ? AND member_role = 'maintainer'");
    $stmt->execute([(int)$project['id'], (int)$user['id']]);
    return (bool)$stmt->fetchColumn();
}

function can_view_project(array $project, ?array $user): bool
{
    if ($project['visibility'] !== 'private') return true;
    if (!$user) return false;
    return (int)$project['owner_id'] === (int)$user['id']
        || $user['role'] === 'admin'
        || is_project_member((int)$project['id'], (int)$user['id']);
}

function project_url(array $project): string
{
    return 'project.php?slug=' . rawurlencode($project['slug']);
}

function valid_repository_url(string $provider, string $url): bool
{
    $parts = parse_url(trim($url));
    if (!$parts || strtolower($parts['scheme'] ?? '') !== 'https') return false;
    if (isset($parts['user']) || isset($parts['pass']) || isset($parts['port']) || isset($parts['query']) || isset($parts['fragment'])) return false;
    $host = strtolower($parts['host'] ?? '');
    $allowed = $provider === 'github' ? ['github.com'] : ['codeberg.org'];
    if (!in_array($host, $allowed, true)) return false;
    $path = trim($parts['path'] ?? '', '/');
    $segments = explode('/', $path);
    return count($segments) === 2
        && preg_match('/^[A-Za-z0-9_.-]{1,100}$/', $segments[0])
        && preg_match('/^[A-Za-z0-9_.-]{1,100}$/', preg_replace('/\.git$/', '', $segments[1]));
}

function safe_slug(string $name): string
{
    $slug = strtolower(trim($name));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';
    return trim($slug, '-');
}

function initials(string $name): string
{
    $words = preg_split('/\s+/', trim($name)) ?: [];
    $out = '';
    foreach (array_slice($words, 0, 2) as $word) $out .= mb_strtoupper(mb_substr($word, 0, 1));
    return $out ?: 'O';
}

function format_date(string $date): string
{
    $time = strtotime($date);
    return $time ? date('M j, Y', $time) : $date;
}
