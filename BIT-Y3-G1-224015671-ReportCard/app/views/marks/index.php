<div class="page-head"><h2>Marks</h2><a class="btn" href="<?= e(url('marks/create')) ?>">+ Enter mark</a></div>
<div class="card">
  <form method="get" action="<?= e(url('marks/index')) ?>" class="inline">
    <input type="hidden" name="r" value="marks/index">
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Student name or reg. number" aria-label="Search student">
    <select name="term" aria-label="Term"><option value="">All terms</option>
      <?php foreach (TERMS as $t): ?><option <?= selected($term, $t) ?>><?= e($t) ?></option><?php endforeach; ?></select>
    <select name="subject" aria-label="Subject"><option value="0">All subjects</option>
      <?php foreach ($subjects as $s): ?><option value="<?= (int)$s['subject_id'] ?>" <?= selected($subjectId, $s['subject_id']) ?>><?= e($s['name']) ?></option><?php endforeach; ?></select>
    <button class="btn">Filter</button>
  </form>
</div>
<div class="table-wrap"><table>
  <thead><tr><th>Student</th><th>Subject</th><th>Term</th><th>Marks</th><th>Grade</th><th>Teacher</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): $canChange = ($user['role'] === 'admin' || (int)$r['teacher_id'] === (int)$user['user_id']); ?>
    <tr><td><?= e($r['reg_number']) ?> – <?= e($r['full_name']) ?></td><td><?= e($r['subject']) ?></td><td><?= e($r['term']) ?></td>
        <td><?= e($r['marks_obtained']) ?></td><td><span class="g g-<?= e($r['grade']) ?>"><?= e($r['grade']) ?></span></td><td><?= e($r['teacher']) ?></td>
        <td class="actions"><?php if ($canChange): ?>
          <a class="btn small" href="<?= e(url('marks/edit', ['id' => $r['mark_id']])) ?>">Edit</a>
          <form method="post" action="<?= e(url('marks/delete')) ?>" data-confirm="Delete this mark?">
            <?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int)$r['mark_id'] ?>"><button class="btn small danger">Delete</button></form>
        <?php endif; ?></td></tr>
  <?php endforeach; if (!$rows): ?><tr><td colspan="7">No marks found.</td></tr><?php endif; ?>
  </tbody>
</table></div>
