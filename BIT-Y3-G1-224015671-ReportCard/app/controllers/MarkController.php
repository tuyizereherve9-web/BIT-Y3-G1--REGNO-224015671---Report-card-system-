<?php
// Teachers enter marks. A teacher can change only their own marks. The admin can change all.
class MarkController extends Controller {
    public function index() {
        $user = Auth::requireRole(['admin', 'teacher']);
        $term = isset($_GET['term']) ? $_GET['term'] : '';
        if (!in_array($term, TERMS, true)) { $term = ''; }
        $q = trim(isset($_GET['q']) ? $_GET['q'] : '');
        $subjectId = (int)(isset($_GET['subject']) ? $_GET['subject'] : 0);
        $this->render('marks/index', [
            'title' => 'Marks', 'user' => $user, 'rows' => MarkModel::search($term, $q, $subjectId),
            'term' => $term, 'q' => $q, 'subjectId' => $subjectId, 'subjects' => SubjectModel::all(),
        ]);
    }

    public function create() {
        Auth::requireRole(['admin', 'teacher']);
        $this->form(['student_id' => (isset($_GET['student']) ? (int)$_GET['student'] : ''), 'subject_id' => '', 'term' => TERMS[0], 'marks_obtained' => ''], []);
    }

    public function store() {
        $user = Auth::requireRole(['admin', 'teacher']);
        $this->requirePost();
        $data = [
            'student_id'     => (int)(isset($_POST['student_id']) ? $_POST['student_id'] : 0),
            'subject_id'     => (int)(isset($_POST['subject_id']) ? $_POST['subject_id'] : 0),
            'term'           => isset($_POST['term']) ? $_POST['term'] : '',
            'marks_obtained' => trim(isset($_POST['marks_obtained']) ? $_POST['marks_obtained'] : ''),
        ];
        $v = new Validator();
        if (!StudentModel::find($data['student_id'])) { $v->addError('student_id', 'Choose a student.'); }
        if (!SubjectModel::find($data['subject_id'])) { $v->addError('subject_id', 'Choose a subject.'); }
        $v->inList('term', $data['term'], TERMS, 'term');
        $v->required('marks_obtained', $data['marks_obtained'], 'Marks')->range('marks_obtained', $data['marks_obtained'], 'Marks', 0, 100);
        if (!$v->fails() && MarkModel::exists($data['student_id'], $data['subject_id'], $data['term'])) {
            $v->addError('subject_id', 'A mark for this student, subject and term already exists. Use Edit on the marks list.');
        }
        if ($v->fails()) { $this->form($data, $v->errors()); return; }

        $marks = (float)$data['marks_obtained'];
        MarkModel::create($data['student_id'], $data['subject_id'], $data['term'], $marks, Grade::fromMarks($marks), $user['user_id']);
        flash('success', 'Mark saved. Grade: ' . Grade::fromMarks($marks) . '.');
        redirect('marks/index');
    }

    public function edit() {
        $user = Auth::requireRole(['admin', 'teacher']);
        $mark = $this->ownedMark($user, isset($_GET['id']) ? $_GET['id'] : 0);
        $this->render('marks/edit', ['title' => 'Edit mark', 'mark' => $mark, 'errors' => [], 'value' => $mark['marks_obtained']]);
    }

    public function update() {
        $user = Auth::requireRole(['admin', 'teacher']);
        $this->requirePost();
        $mark = $this->ownedMark($user, isset($_POST['id']) ? $_POST['id'] : 0);
        $value = trim(isset($_POST['marks_obtained']) ? $_POST['marks_obtained'] : '');
        $v = new Validator();
        $v->required('marks_obtained', $value, 'Marks')->range('marks_obtained', $value, 'Marks', 0, 100);
        if ($v->fails()) {
            $this->render('marks/edit', ['title' => 'Edit mark', 'mark' => $mark, 'errors' => $v->errors(), 'value' => $value]);
            return;
        }
        MarkModel::update($mark['mark_id'], (float)$value, Grade::fromMarks((float)$value));
        flash('success', 'Mark updated.');
        redirect('marks/index');
    }

    public function delete() {
        $user = Auth::requireRole(['admin', 'teacher']);
        $this->requirePost();
        $mark = $this->ownedMark($user, isset($_POST['id']) ? $_POST['id'] : 0);
        MarkModel::delete($mark['mark_id']);
        flash('success', 'Mark deleted.');
        redirect('marks/index');
    }

    private function form($old, $errors) {
        $this->render('marks/form', [
            'title' => 'Enter mark', 'old' => $old, 'errors' => $errors,
            'students' => StudentModel::search(''), 'subjects' => SubjectModel::all(),
        ]);
    }

    // The mark must exist, and a teacher may only touch their own marks
    private function ownedMark($user, $id) {
        $mark = MarkModel::find((int)$id);
        if (!$mark) { show_error(404); }
        if ($user['role'] === 'teacher' && (int)$mark['teacher_id'] !== (int)$user['user_id']) { show_error(403); }
        return $mark;
    }
}
