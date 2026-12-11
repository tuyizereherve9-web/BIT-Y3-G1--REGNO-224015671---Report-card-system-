<?php
class SubjectController extends Controller {
    public function index() {
        Auth::requireRole(['admin']);
        $this->render('subjects/index', ['title' => 'Subjects', 'rows' => SubjectModel::all()]);
    }

    public function create() {
        Auth::requireRole(['admin']);
        $this->render('subjects/form', ['title' => 'Add subject', 'mode' => 'create',
            'old' => ['name' => '', 'code' => ''], 'errors' => [], 'subject' => null]);
    }

    public function store() {
        Auth::requireRole(['admin']);
        $this->requirePost();
        list($data, $errors) = $this->validated(0);
        if ($errors) {
            $this->render('subjects/form', ['title' => 'Add subject', 'mode' => 'create', 'old' => $data, 'errors' => $errors, 'subject' => null]);
            return;
        }
        SubjectModel::create($data['name'], $data['code']);
        flash('success', 'Subject added.');
        redirect('subjects/index');
    }

    public function edit() {
        Auth::requireRole(['admin']);
        $subject = SubjectModel::find((int)(isset($_GET['id']) ? $_GET['id'] : 0));
        if (!$subject) { show_error(404); }
        $this->render('subjects/form', ['title' => 'Edit subject', 'mode' => 'edit', 'old' => $subject, 'errors' => [], 'subject' => $subject]);
    }

    public function update() {
        Auth::requireRole(['admin']);
        $this->requirePost();
        $subject = SubjectModel::find((int)(isset($_POST['id']) ? $_POST['id'] : 0));
        if (!$subject) { show_error(404); }
        list($data, $errors) = $this->validated($subject['subject_id']);
        if ($errors) {
            $this->render('subjects/form', ['title' => 'Edit subject', 'mode' => 'edit', 'old' => $data, 'errors' => $errors, 'subject' => $subject]);
            return;
        }
        SubjectModel::update($subject['subject_id'], $data['name'], $data['code']);
        flash('success', 'Subject updated.');
        redirect('subjects/index');
    }

    public function delete() {
        Auth::requireRole(['admin']);
        $this->requirePost();
        SubjectModel::delete((int)(isset($_POST['id']) ? $_POST['id'] : 0));
        flash('success', 'Subject deleted together with its marks.');
        redirect('subjects/index');
    }

    private function validated($id) {
        $data = [
            'name' => trim(isset($_POST['name']) ? $_POST['name'] : ''),
            'code' => strtoupper(trim(isset($_POST['code']) ? $_POST['code'] : '')),
        ];
        $v = new Validator();
        $v->required('name', $data['name'], 'Subject name')->length('name', $data['name'], 'Subject name', 2, 100);
        $v->required('code', $data['code'], 'Code')->pattern('code', $data['code'], '/^[A-Z0-9]{2,10}$/', 'Code: 2 to 10 capital letters or digits.');
        if (!$v->fails() && SubjectModel::codeExists($data['code'], $id)) { $v->addError('code', 'This subject code already exists.'); }
        return [$data, $v->errors()];
    }
}
