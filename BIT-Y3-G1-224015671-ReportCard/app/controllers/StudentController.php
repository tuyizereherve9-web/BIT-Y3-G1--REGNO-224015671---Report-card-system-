<?php
class StudentController extends Controller {
    private function blank() {
        return ['reg_number' => '', 'full_name' => '', 'class_name' => '', 'parent_id' => ''];
    }

    // Admin and teachers can see the list. Only the admin can change it.
    public function index() {
        $user = Auth::requireRole(['admin', 'teacher']);
        $q = trim(isset($_GET['q']) ? $_GET['q'] : '');
        $this->render('students/index', [
            'title' => 'Students', 'rows' => StudentModel::search($q), 'q' => $q,
            'canEdit' => $user['role'] === 'admin',
        ]);
    }

    public function create() {
        Auth::requireRole(['admin']);
        $this->render('students/form', [
            'title' => 'Add student', 'mode' => 'create', 'old' => $this->blank(),
            'errors' => [], 'parents' => UserModel::parents(), 'student' => null,
        ]);
    }

    public function store() {
        Auth::requireRole(['admin']);
        $this->requirePost();
        list($data, $errors) = $this->validated(0);
        if ($errors) {
            $this->render('students/form', [
                'title' => 'Add student', 'mode' => 'create', 'old' => $data,
                'errors' => $errors, 'parents' => UserModel::parents(), 'student' => null,
            ]);
            return;
        }
        StudentModel::create($data['reg_number'], $data['full_name'], $data['class_name'], $data['parent_id'] === '' ? null : $data['parent_id']);
        flash('success', 'Student added.');
        redirect('students/index');
    }

    public function edit() {
        Auth::requireRole(['admin']);
        $student = StudentModel::find((int)(isset($_GET['id']) ? $_GET['id'] : 0));
        if (!$student) { show_error(404); }
        $old = $student;
        $old['parent_id'] = $student['parent_id'] === null ? '' : $student['parent_id'];
        $this->render('students/form', [
            'title' => 'Edit student', 'mode' => 'edit', 'old' => $old,
            'errors' => [], 'parents' => UserModel::parents(), 'student' => $student,
        ]);
    }

    public function update() {
        Auth::requireRole(['admin']);
        $this->requirePost();
        $student = StudentModel::find((int)(isset($_POST['id']) ? $_POST['id'] : 0));
        if (!$student) { show_error(404); }
        list($data, $errors) = $this->validated($student['student_id']);
        if ($errors) {
            $this->render('students/form', [
                'title' => 'Edit student', 'mode' => 'edit', 'old' => $data,
                'errors' => $errors, 'parents' => UserModel::parents(), 'student' => $student,
            ]);
            return;
        }
        StudentModel::update($student['student_id'], $data['reg_number'], $data['full_name'], $data['class_name'],
            $data['parent_id'] === '' ? null : $data['parent_id']);
        flash('success', 'Student updated.');
        redirect('students/index');
    }

    public function delete() {
        Auth::requireRole(['admin']);
        $this->requirePost();
        StudentModel::delete((int)(isset($_POST['id']) ? $_POST['id'] : 0));
        flash('success', 'Student deleted together with their marks.');
        redirect('students/index');
    }

    // Read the form, validate it, return [cleanData, errors]
    private function validated($id) {
        $data = [
            'reg_number' => strtoupper(trim(isset($_POST['reg_number']) ? $_POST['reg_number'] : '')),
            'full_name'  => trim(isset($_POST['full_name']) ? $_POST['full_name'] : ''),
            'class_name' => trim(isset($_POST['class_name']) ? $_POST['class_name'] : ''),
            'parent_id'  => trim(isset($_POST['parent_id']) ? $_POST['parent_id'] : ''),
        ];
        $v = new Validator();
        $v->required('reg_number', $data['reg_number'], 'Registration number')
          ->pattern('reg_number', $data['reg_number'], '/^[A-Z0-9\-]{3,20}$/', 'Registration number: 3 to 20 letters, digits or dashes.');
        $v->required('full_name', $data['full_name'], 'Full name')->length('full_name', $data['full_name'], 'Full name', 2, 100);
        $v->required('class_name', $data['class_name'], 'Class')->length('class_name', $data['class_name'], 'Class', 1, 30);
        if (!$v->fails() && StudentModel::regExists($data['reg_number'], $id)) {
            $v->addError('reg_number', 'This registration number already exists.');
        }
        if ($data['parent_id'] !== '') {
            $user = UserModel::find((int)$data['parent_id']);
            if (!$user || $user['role'] !== 'parent') { $v->addError('parent_id', 'Choose a valid parent account.'); }
        }
        return [$data, $v->errors()];
    }
}
