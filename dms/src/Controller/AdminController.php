<?php
namespace App\Controller;

use App\Core\{Auth, Config, Database, Request, Response, Security, Session, View};
use PDO;

final class AdminController
{
    public static function users(\App\Core\Request $request): void
    {
        if (!Auth::check() || (Auth::user()['role'] ?? 'user') !== 'admin') { Response::redirect('/dashboard'); }
        $config = Config::load(BASE_PATH . '/config/config.php');
        $pdo = Database::getConnection($config);
        $users = $pdo->query('SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);
        View::render('admin/users.php', [
            'title' => 'Users',
            'users' => $users,
            'user' => Auth::user(),
        ]);
    }

    public static function audit(\App\Core\Request $request): void
    {
        if (!Auth::check() || (Auth::user()['role'] ?? 'user') !== 'admin') { Response::redirect('/dashboard'); }
        $config = Config::load(BASE_PATH . '/config/config.php');
        $pdo = Database::getConnection($config);
        $stmt = $pdo->query('SELECT a.id, a.action, a.entity, a.entity_id, a.meta, a.created_at, u.email as actor_email, u.name as actor_name
                             FROM audit_log a JOIN users u ON u.id = a.user_id
                             ORDER BY a.created_at DESC LIMIT 200');
        $entries = $stmt->fetchAll(PDO::FETCH_ASSOC);
        View::render('admin/audit.php', [
            'title' => 'Audit Log',
            'entries' => $entries,
            'user' => Auth::user(),
        ]);
    }

    public static function createUser(Request $request): void
    {
        if (!Auth::check() || (Auth::user()['role'] ?? 'user') !== 'admin') { Response::redirect('/dashboard'); }
        if (!Security::validateCsrfToken($request->csrf())) { Session::flash('error', 'Invalid CSRF token.'); Response::redirect('/admin/users'); }
        $name = trim((string)$request->input('name'));
        $email = trim((string)$request->input('email'));
        $role = in_array($request->input('role'), ['admin', 'user'], true) ? $request->input('role') : 'user';
        $password = (string)$request->input('password');
        if ($email === '' || $password === '') { Session::flash('error', 'Email and password required.'); Response::redirect('/admin/users'); }
        $hash = Security::hashPassword($password);
        $config = Config::load(BASE_PATH . '/config/config.php');
        $pdo = Database::getConnection($config);
        try {
            $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (:name, :email, :hash, :role)');
            $stmt->execute([':name'=>$name, ':email'=>$email, ':hash'=>$hash, ':role'=>$role]);
            Session::flash('success', 'User created.');
        } catch (\Throwable $e) {
            Session::flash('error', 'Failed to create user.');
        }
        Response::redirect('/admin/users');
    }

    public static function updateUser(Request $request): void
    {
        if (!Auth::check() || (Auth::user()['role'] ?? 'user') !== 'admin') { Response::redirect('/dashboard'); }
        if (!Security::validateCsrfToken($request->csrf())) { Session::flash('error', 'Invalid CSRF token.'); Response::redirect('/admin/users'); }
        $id = (int)$request->input('id');
        $name = trim((string)$request->input('name'));
        $email = trim((string)$request->input('email'));
        $role = in_array($request->input('role'), ['admin', 'user'], true) ? $request->input('role') : 'user';
        $config = Config::load(BASE_PATH . '/config/config.php');
        $pdo = Database::getConnection($config);
        try {
            $stmt = $pdo->prepare('UPDATE users SET name = :name, email = :email, role = :role WHERE id = :id');
            $stmt->execute([':name'=>$name, ':email'=>$email, ':role'=>$role, ':id'=>$id]);
            Session::flash('success', 'User updated.');
        } catch (\Throwable $e) {
            Session::flash('error', 'Failed to update user.');
        }
        Response::redirect('/admin/users');
    }

    public static function deleteUser(Request $request): void
    {
        if (!Auth::check() || (Auth::user()['role'] ?? 'user') !== 'admin') { Response::redirect('/dashboard'); }
        if (!Security::validateCsrfToken($request->csrf())) { Session::flash('error', 'Invalid CSRF token.'); Response::redirect('/admin/users'); }
        $id = (int)$request->input('id');
        $config = Config::load(BASE_PATH . '/config/config.php');
        $pdo = Database::getConnection($config);
        try {
            $stmt = $pdo->prepare('DELETE FROM users WHERE id = :id');
            $stmt->execute([':id'=>$id]);
            Session::flash('success', 'User deleted.');
        } catch (\Throwable $e) {
            Session::flash('error', 'Failed to delete user.');
        }
        Response::redirect('/admin/users');
    }
}
