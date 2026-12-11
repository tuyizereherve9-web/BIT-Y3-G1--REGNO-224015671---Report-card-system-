<?php
class SubjectModel {
    public static function all() {
        return Database::pdo()->query('SELECT * FROM subjects ORDER BY name')->fetchAll();
    }

    public static function find($id) {
        $st = Database::pdo()->prepare('SELECT * FROM subjects WHERE subject_id = ?');
        $st->execute([$id]);
        return $st->fetch();
    }

    public static function codeExists($code, $exceptId = 0) {
        $st = Database::pdo()->prepare('SELECT COUNT(*) FROM subjects WHERE code = ? AND subject_id <> ?');
        $st->execute([$code, $exceptId]);
        return $st->fetchColumn() > 0;
    }

    public static function create($name, $code) {
        $st = Database::pdo()->prepare('INSERT INTO subjects (name, code) VALUES (?, ?)');
        $st->execute([$name, $code]);
    }

    public static function update($id, $name, $code) {
        $st = Database::pdo()->prepare('UPDATE subjects SET name = ?, code = ? WHERE subject_id = ?');
        $st->execute([$name, $code, $id]);
    }

    public static function delete($id) {
        $st = Database::pdo()->prepare('DELETE FROM subjects WHERE subject_id = ?');
        $st->execute([$id]);
    }

    public static function count() {
        return (int)Database::pdo()->query('SELECT COUNT(*) FROM subjects')->fetchColumn();
    }
}
