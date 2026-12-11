<?php
// Report cards. Admin and teachers can open any student. A parent can open only their own children.
class ReportController extends Controller {
    public function index() {
        $user = Auth::requireLogin();
        $term = isset($_GET['term']) ? $_GET['term'] : TERMS[0];
        if (!in_array($term, TERMS, true)) { $term = TERMS[0]; }
        $studentId = (int)(isset($_GET['student']) ? $_GET['student'] : 0);

        $student = null;
        $rows = [];
        $summary = null;
        if ($studentId > 0) {
            $student = StudentModel::find($studentId);
            if (!$student) { show_error(404); }
            if ($user['role'] === 'parent' && (int)$student['parent_id'] !== (int)$user['user_id']) { show_error(403); }
            $rows = MarkModel::report($student['student_id'], $term);
            if ($rows) {
                $total = 0;
                foreach ($rows as $row) { $total += $row['marks_obtained']; }
                $average = $total / count($rows);
                $summary = ['total' => $total, 'max' => count($rows) * 100, 'average' => $average,
                            'grade' => Grade::fromMarks($average), 'remark' => Grade::remark($average)];
            }
        }
        $list = ($user['role'] === 'parent') ? StudentModel::forParent($user['user_id']) : StudentModel::search('');
        $this->render('report/index', [
            'title' => 'Report cards', 'user' => $user, 'term' => $term, 'student' => $student,
            'rows' => $rows, 'summary' => $summary, 'list' => $list,
        ]);
    }
}
