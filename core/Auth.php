<?php
final class Auth
{
    public static function attempt(string $email, string $password): bool
    {
        $stmt = Database::connection()->prepare('SELECT u.*, r.name role_name FROM users u LEFT JOIN roles r ON r.id=u.role_id WHERE u.email=? AND u.status="active" LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if (!$user || !password_verify($password, $user['password_hash'])) return false;
        session_regenerate_id(true);
        unset($user['password_hash']);
        $_SESSION['user'] = $user;
        self::audit('login', 'users', (int)$user['id'], null, ['email'=>$email]);
        return true;
    }
    public static function user(): ?array { return $_SESSION['user'] ?? null; }
    public static function id(): ?int { return isset($_SESSION['user']['id']) ? (int)$_SESSION['user']['id'] : null; }
    public static function check(): bool { return self::user() !== null; }
    public static function requireLogin(): void { if (!self::check()) redirect('index.php?page=login'); }
    public static function logout(): void { if (self::id()) self::audit('logout', 'users', self::id()); $_SESSION=[]; session_destroy(); }
    public static function can(string $permission): bool {
        if (!self::check()) return false;
        if (($_SESSION['user']['role_name'] ?? '') === 'Super Administrator') return true;
        $stmt = Database::connection()->prepare('SELECT COUNT(*) FROM permissions p JOIN role_permissions rp ON rp.permission_id=p.id WHERE rp.role_id=? AND p.code=?');
        $stmt->execute([$_SESSION['user']['role_id'], $permission]);
        return (bool)$stmt->fetchColumn();
    }
    public static function authorize(string $permission): void { if (!self::can($permission)) { http_response_code(403); exit('You are not authorized to perform this action.'); } }
    public static function audit(string $action, string $module, ?int $recordId=null, mixed $old=null, mixed $new=null): void {
        try {
            $stmt = Database::connection()->prepare('INSERT INTO audit_logs(user_id,action,module,record_id,old_values,new_values,ip_address,user_agent,created_at) VALUES(?,?,?,?,?,?,?,?,NOW())');
            $stmt->execute([self::id(),$action,$module,$recordId,$old ? json_encode($old) : null,$new ? json_encode($new) : null,$_SERVER['REMOTE_ADDR'] ?? null,substr($_SERVER['HTTP_USER_AGENT'] ?? '',0,255)]);
        } catch (Throwable $e) { /* avoid breaking business flow */ }
    }
}
