<?php
class MarkModel {
    // Marks list with optional filters (term, student text, subject)
    public static function search($term = '', $q = '', $subjectId = 0) {
        $sql = 'SELECT m.*, s.reg_number, s.full_name, sub.name AS subject, sub.code, u.username AS teacher
                FROM marks m
                JOIN students s ON s.student_id = m.student_id
                JOIN subjects sub ON sub.subject_id = m.subject_id
                JOIN users u ON u.user_id = m.teacher_id
                WHERE 1 = 1';
        $params = [];
        if ($term !== '') { $sql .= ' AND m.term = ?'; $params[] = $term; }
        if ($q !== '') { $sql .= ' AND (s.reg_number LIKE ? OR s.full_name LIKE ?)'; $params[] = '%' . $q . '%'; $params[] = '%' . $q . '%'; }
        if ($subjectId > 0) { $sql .= ' AND m.subject_id = ?'; $params[] = $subjectId; }
        $sql .= ' ORDER BY m.mark_id DESC LIMIT 200';
        $st = Database::pdo()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public static function find($id) {
        $st = Database::pdo()->prepare(
            'SELECT m.*, s.reg_number, s.full_name, sub.name AS subject, u.username AS teacher
             FROM marks m
             JOIN students s ON s.student_id = m.student_id
             JOIN subjects sub ON sub.subject_id = m.subject_id
             JOIN users u ON u.user_id = m.teacher_id
             WHERE m.mark_id = ?');
        $st->execute([$id]);
        return $st->fetch();
    }

    public static function exists($studentId, $subjectId, $term) {
        $st = Database::pdo()->prepare('SELECT COUNT(*) FROM marks WHERE student_id = ? AND subject_id = ? AND term = ?');
        $st->execute([$studentId, $subjectId, $term]);
        return $st->fetchColumn() > 0;
    }

    public static function create($studentId, $subjectId, $term, $marks, $grade, $teacherId) {
        $st = Database::pdo()->prepare(
            'INSERT INTO marks (student_id, subject_id, term, marks_obtained, grade, teacher_id) VALUES (?, ?, ?, ?, ?, ?)');
        $st->execute([$studentId, $subjectId, $term, $marks, $grade, $teacherId]);
    }

    public static function update($id, $marks, $grade) {
        $st = Database::pdo()->prepare('UPDATE marks SET marks_obtained = ?, grade = ? WHERE mark_id = ?');
        $st->execute([$marks, $grade, $id]);
    }

    public static function delete($id) {
        $st = Database::pdo()->prepare('DELETE FROM marks WHERE mark_id = ?');
        $st->execute([$id]);
    }

    // All marks of one student in one term (for the report card)
    public static function report($studentId, $term) {
        $st = Database::pdo()->prepare(
            'SELECT sub.name, sub.code, m.marks_obtained, m.grade, u.username AS teacher
             FROM marks m
             JOIN subjects sub ON sub.subject_id = m.subject_id
             JOIN users u ON u.user_id = m.teacher_id
             WHERE m.student_id = ? AND m.term = ?
             ORDER BY sub.name');
        $st->execute([$studentId, $term]);
        return $st->fetchAll();
    }

    public static function count() {
        return (int)Database::pdo()->query('SELECT COUNT(*) FROM marks')->fetchColumn();
    }

    public static function countByTeacher($teacherId) {
        $st = Database::pdo()->prepare('SELECT COUNT(*) FROM marks WHERE teacher_id = ?');
        $st->execute([$teacherId]);
        return (int)$st->fetchColumn();
    }
}
