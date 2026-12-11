<?php
class StudentModel {
    // List or search students (by registration number, name or class)
    public static function search($q = '') {
        $like = '%' . $q . '%';
        $st = Database::pdo()->prepare(
            'SELECT s.*, u.username AS parent_name
             FROM students s LEFT JOIN users u ON u.user_id = s.parent_id
             WHERE s.reg_number LIKE ? OR s.full_name LIKE ? OR s.class_name LIKE ?
             ORDER BY s.class_name, s.full_name LIMIT 100');
        $st->execute([$like, $like, $like]);
        return $st->fetchAll();
    }

    public static function forParent($parentId, $q = '') {
        $like = '%' . $q . '%';
        $st = Database::pdo()->prepare(
            'SELECT s.*, u.username AS parent_name
             FROM students s LEFT JOIN users u ON u.user_id = s.parent_id
             WHERE s.parent_id = ? AND (s.reg_number LIKE ? OR s.full_name LIKE ?)
             ORDER BY s.full_name');
        $st->execute([$parentId, $like, $like]);
        return $st->fetchAll();
    }

    public static function find($id) {
        $st = Database::pdo()->prepare('SELECT * FROM students WHERE student_id = ?');
        $st->execute([$id]);
        return $st->fetch();
    }

    public static function findByReg($reg) {
        $st = Database::pdo()->prepare('SELECT * FROM students WHERE reg_number = ?');
        $st->execute([$reg]);
        return $st->fetch();
    }

    public static function regExists($reg, $exceptId = 0) {
        $st = Database::pdo()->prepare('SELECT COUNT(*) FROM students WHERE reg_number = ? AND student_id <> ?');
        $st->execute([$reg, $exceptId]);
        return $st->fetchColumn() > 0;
    }

    public static function create($reg, $name, $class, $parentId) {
        $st = Database::pdo()->prepare('INSERT INTO students (reg_number, full_name, class_name, parent_id) VALUES (?, ?, ?, ?)');
        $st->execute([$reg, $name, $class, $parentId]);
    }

    public static function update($id, $reg, $name, $class, $parentId) {
        $st = Database::pdo()->prepare('UPDATE students SET reg_number = ?, full_name = ?, class_name = ?, parent_id = ? WHERE student_id = ?');
        $st->execute([$reg, $name, $class, $parentId, $id]);
    }

    public static function delete($id) {
        $st = Database::pdo()->prepare('DELETE FROM students WHERE student_id = ?');
        $st->execute([$id]);
    }

    public static function count() {
        return (int)Database::pdo()->query('SELECT COUNT(*) FROM students')->fetchColumn();
    }
}
