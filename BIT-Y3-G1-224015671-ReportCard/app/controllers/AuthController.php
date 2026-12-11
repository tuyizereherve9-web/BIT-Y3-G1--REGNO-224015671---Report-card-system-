<?php
class AuthController extends Controller {
    public function login() {
        if (Auth::check()) { redirect('dashboard/index'); }
        $errors = [];
        $old = ['username' => ''];

        if (is_post()) {
            Csrf::verify();
            $old['username'] = trim(isset($_POST['username']) ? $_POST['username'] : '');
            $password = isset($_POST['password']) ? $_POST['password'] : '';

            $v = new Validator();
            $v->required('username', $old['username'], 'Username');
            $v->required('password', $password, 'Password');

            if ($v->fails()) {
                $errors = $v->errors();
            } else {
                $user = UserModel::findByUsername($old['username']);
                if ($user && password_verify($password, $user['password_hash'])) {
                    Auth::login($user['user_id']);
                    flash('success', 'Welcome, ' . $user['username'] . '.');
                    redirect('dashboard/index');
                }
                $errors['form'] = 'Invalid username or password.';
            }
        }
        $this->render('auth/login', ['title' => 'Login', 'errors' => $errors, 'old' => $old]);
    }

    // Parents can create their own account. Teachers are created by the admin.
    public function register() {
        if (Auth::check()) { redirect('dashboard/index'); }
        $errors = [];
        $old = ['username' => '', 'email' => ''];

        if (is_post()) {
            Csrf::verify();
            $old['username'] = trim(isset($_POST['username']) ? $_POST['username'] : '');
            $old['email'] = trim(isset($_POST['email']) ? $_POST['email'] : '');
            $password = isset($_POST['password']) ? $_POST['password'] : '';
            $confirm = isset($_POST['confirm']) ? $_POST['confirm'] : '';

            $v = new Validator();
            $v->required('username', $old['username'], 'Username')->length('username', $old['username'], 'Username', 3, 50);
            $v->required('email', $old['email'], 'Email')->email('email', $old['email']);
            $v->required('password', $password, 'Password')->length('password', $password, 'Password', 6, 100);
            $v->matches('confirm', $password, $confirm, 'Passwords do not match.');
            if (!$v->fails()) {
                if (UserModel::exists('username', $old['username'])) { $v->addError('username', 'That username is already taken.'); }
                if (UserModel::exists('email', $old['email'])) { $v->addError('email', 'That email is already registered.'); }
            }
            if (!$v->fails()) {
                UserModel::create($old['username'], $old['email'], $password, 'parent');
                flash('success', 'Account created. You can log in now.');
                redirect('auth/login');
            }
            $errors = $v->errors();
        }
        $this->render('auth/register', ['title' => 'Register', 'errors' => $errors, 'old' => $old]);
    }

    public function logout() {
        $this->requirePost();
        Auth::logout();
        flash('success', 'You have been logged out.');
        redirect('auth/login');
    }
}
