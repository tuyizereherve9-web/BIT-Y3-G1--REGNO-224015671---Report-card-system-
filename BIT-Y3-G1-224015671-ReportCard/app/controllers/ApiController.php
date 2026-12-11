<?php
// JSON API used by the JavaScript (fetch). All endpoints use GET and need a logged-in user.
//   index.php?r=api/students&q=text   -> live student search
//   index.php?r=api/grade&marks=85    -> grade preview while typing marks
class ApiController extends Controller {
    public function students() {
        $user = Auth::user();
        if (!$user) { $this->json(['error' => 'Not logged in'], 401); }
        $q = trim(isset($_GET['q']) ? $_GET['q'] : '');
        // A parent can only find their own children
        $rows = ($user['role'] === 'parent') ? StudentModel::forParent($user['user_id'], $q) : StudentModel::search($q);
        $out = [];
        foreach ($rows as $row) {
            $out[] = [
                'student_id' => (int)$row['student_id'], 'reg_number' => $row['reg_number'],
                'full_name' => $row['full_name'], 'class_name' => $row['class_name'],
                'parent_name' => $row['parent_name'],
            ];
        }
        $this->json(['count' => count($out), 'students' => $out]);
    }

    public function grade() {
        if (!Auth::user()) { $this->json(['error' => 'Not logged in'], 401); }
        $marks = isset($_GET['marks']) ? trim($_GET['marks']) : '';
        if ($marks === '' || !is_numeric($marks) || $marks < 0 || $marks > 100) {
            $this->json(['valid' => false, 'message' => 'Marks must be a number from 0 to 100.']);
        }
        $this->json(['valid' => true, 'marks' => (float)$marks, 'grade' => Grade::fromMarks((float)$marks)]);
    }
}
