<?php
// Admin manages user accounts (teachers and parents). Admin accounts are not editable here.
class UserController extends Controller {
    public function index() {
        Auth::requireRole(['admin']);
        $role = isset($_GET['role']) ? $_GET['role'] : '';
        if (!in_array($role, ['admin', 'teacher', 'parent'], true)) { $role = ''; }
        $this->render('users/index', ['title' => 'Users', 'rows' => UserModel::all($role), 'role' => $role]);
    }

    public function create() {
        Auth::requireRole(['admin']);
        $this->render('users/form', ['title' => 'Add user', 'mode' => 'create',
            'old' => ['username' => '', 'email' => '', 'role' => 'teacher'], 'errors' => [], 'target' => null]);
    }

    public function store() {
        Auth::requireRole(['admin']);
        $this->requirePost();
        list($data, $errors) = $this->validated(0, true);
        if ($errors) {
            $this->render('users/form', ['title' => 'Add user', 'mode' => 'create', 'old' => $data, 'errors' => $errors, 'target' => null]);
            return;
        }
        UserModel::create($data['username'], $data['email'], $data['password'], $data['role']);
        flash('success', 'User created.');
        redirect('users/index');
    }

    public function edit() {
        Auth::requireRole(['admin']);
        $target = $this->editableUser(isset($_GET['id']) ? $_GET['id'] : 0);
        $this->render('users/form', ['title' => 'Edit user', 'mode' => 'edit', 'old' => $target, 'errors' => [], 'target' => $target]);
    }

    public function update() {
        Auth::requireRole(['admin']);
        $this->requirePost();
        $target = $this->editableUser(isset($_POST['id']) ? $_POST['id'] : 0);
        list($data, $errors) = $this->validated($target['user_id'], false);
        if ($errors) {
            $this->render('users/form', ['title' => 'Edit user', 'mode' => 'edit', 'old' => $data, 'errors' => $errors, 'target' => $target]);
            return;
        }
        UserModel::update($target['user_id'], $data['username'], $data['email'], $data['role'], $data['password']);
        flash('success', 'User updated.');
        redirect('users/index');
    }

    public function delete() {
        Auth::requireRole(['admin']);
        $this->requirePost();
        $target = $this->editableUser(isset($_POST['id']) ? $_POST['id'] : 0);
        try {
            UserModel::delete($target['user_id']);
            flash('success', 'User deleted.');
        } catch (PDOException $e) {
            // A teacher who entered marks is protected by a foreign key
            flash('error', 'This user cannot be deleted because marks were entered by them. Delete those marks first.');
        }
        redirect('users/index');
    }

    private function editableUser($id) {
        $user = UserModel::find((int)$id);
        if (!$user) { show_error(404); }
        if ($user['role'] === 'admin') { show_error(403); }
        return $user;
    }

    private function validated($id, $passwordRequired) {
        $data = [
            'username' => trim(isset($_POST['username']) ? $_POST['username'] : ''),
            'email'    => trim(isset($_POST['email']) ? $_POST['email'] : ''),
            'role'     => isset($_POST['role']) ? $_POST['role'] : '',
            'password' => isset($_POST['password']) ? $_POST['password'] : '',
        ];
        $v = new Validator();
        $v->required('username', $data['username'], 'Username')->length('username', $data['username'], 'Username', 3, 50);
        $v->required('email', $data['email'], 'Email')->email('email', $data['email']);
        $v->inList('role', $data['role'], ['teacher', 'parent'], 'role');
        if ($passwordRequired) { $v->required('password', $data['password'], 'Password'); }
        if ($data['password'] !== '') { $v->length('password', $data['password'], 'Password', 6, 100); }
        if (!$v->fails()) {
            if (UserModel::exists('username', $data['username'], $id)) { $v->addError('username', 'That username is already taken.'); }
            if (UserModel::exists('email', $data['email'], $id)) { $v->addError('email', 'That email is already used.'); }
        }
        return [$data, $v->errors()];
    }
}
