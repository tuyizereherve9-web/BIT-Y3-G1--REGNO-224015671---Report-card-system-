<h2>Welcome, <?= e($user['username']) ?></h2>
<div class="stats">
  <?php foreach ($stats as $label => $n): ?>
    <div class="stat"><b><?= (int)$n ?></b><?= e($label) ?></div>
  <?php endforeach; ?>
</div>
<div class="card">
  <?php if ($user['role'] === 'admin'): ?>
    <p>Manage <a href="<?= e(url('students/index')) ?>">students</a>, <a href="<?= e(url('subjects/index')) ?>">subjects</a>,
       <a href="<?= e(url('users/index')) ?>">user accounts</a> and <a href="<?= e(url('marks/index')) ?>">marks</a>.</p>
  <?php elseif ($user['role'] === 'teacher'): ?>
    <p>Go to <a href="<?= e(url('marks/create')) ?>">Enter mark</a> to record a result, or see <a href="<?= e(url('marks/index')) ?>">all marks</a>.</p>
  <?php else: ?>
    <p>Open <a href="<?= e(url('report/index')) ?>">Report cards</a> to see your child's results.</p>
  <?php endif; ?>
</div>
