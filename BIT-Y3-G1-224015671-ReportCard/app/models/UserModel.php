<?php
class UserModel {
    public static function find($id) {
        $st = Database::pdo()->prepare('SELECT * FROM users WHERE user_id = ?');
        $st->execute([$id]);
        return $st->fetch();
    }

    public static function findByUsername($username) {
        $st = Database::pdo()->prepare('SELECT * FROM users WHERE username = ?');
        $st->execute([$username]);
        return $st->fetch();
    }

    public static function all($role = '') {
        if ($role !== '') {
            $st = Database::pdo()->prepare('SELECT * FROM users WHERE role = ? ORDER BY role, username');
            $st->execute([$role]);
        } else {
            $st = Database::pdo()->query('SELECT * FROM users ORDER BY role, username');
        }
        return $st->fetchAll();
    }

    public static function parents() {
        $st = Database::pdo()->query("SELECT user_id, username FROM users WHERE role = 'parent' ORDER BY username");
        return $st->fetchAll();
    }

    // Is the username/email already used by another user?
    public static function exists($field, $value, $exceptId = 0) {
        if ($field !== 'username' && $field !== 'email') { return true; }   // column names are whitelisted
        $st = Database::pdo()->prepare('SELECT COUNT(*) FROM users WHERE ' . $field . ' = ? AND user_id <> ?');
        $st->execute([$value, $exceptId]);
        return $st->fetchColumn() > 0;
    }

    public static function create($username, $email, $password, $role) {
        $st = Database::pdo()->prepare('INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, ?)');
        $st->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
        return Database::pdo()->lastInsertId();
    }

    public static function update($id, $username, $email, $role, $password = '') {
        if ($password !== '') {
            $st = Database::pdo()->prepare('UPDATE users SET username = ?, email = ?, role = ?, password_hash = ? WHERE user_id = ?');
            $st->execute([$username, $email, $role, password_hash($password, PASSWORD_DEFAULT), $id]);
        } else {
            $st = Database::pdo()->prepare('UPDATE users SET username = ?, email = ?, role = ? WHERE user_id = ?');
            $st->execute([$username, $email, $role, $id]);
        }
    }

    public static function delete($id) {
        $st = Database::pdo()->prepare('DELETE FROM users WHERE user_id = ?');
        $st->execute([$id]);
    }

    public static function count($role = '') {
        if ($role !== '') {
            $st = Database::pdo()->prepare('SELECT COUNT(*) FROM users WHERE role = ?');
            $st->execute([$role]);
        } else {
            $st = Database::pdo()->query('SELECT COUNT(*) FROM users');
        }
        return (int)$st->fetchColumn();
    }
}
