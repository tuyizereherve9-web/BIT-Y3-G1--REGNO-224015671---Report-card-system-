<?php
class DashboardController extends Controller {
    public function index() {
        $user = Auth::requireLogin();
        $stats = [];
        if ($user['role'] === 'admin') {
            $stats = [
                'Users' => UserModel::count(), 'Students' => StudentModel::count(),
                'Subjects' => SubjectModel::count(), 'Marks' => MarkModel::count(),
            ];
        } elseif ($user['role'] === 'teacher') {
            $stats = [
                'Students' => StudentModel::count(), 'Subjects' => SubjectModel::count(),
                'Marks I entered' => MarkModel::countByTeacher($user['user_id']),
            ];
        } else {
            $stats = ['My children' => count(StudentModel::forParent($user['user_id']))];
        }
        $this->render('dashboard/index', ['title' => 'Dashboard', 'user' => $user, 'stats' => $stats]);
    }
}
