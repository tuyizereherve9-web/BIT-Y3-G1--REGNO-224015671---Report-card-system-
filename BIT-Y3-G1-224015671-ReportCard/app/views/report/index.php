<h2 class="no-print">Report cards</h2>
<div class="card no-print">
<?php if ($user['role'] === 'parent'): ?>
  <p><b>My children</b></p>
  <?php if (!$list): ?><p class="hint">No student is linked to your account yet. Ask the school admin to link your child to your account.</p><?php endif; ?>
  <?php foreach ($list as $c): ?>
    <p><?= e($c['full_name']) ?> (<?= e($c['reg_number']) ?>, <?= e($c['class_name']) ?>) –
      <?php foreach (TERMS as $t): ?>
        <a class="btn small <?= ($student && $student['student_id'] == $c['student_id'] && $term === $t) ? '' : 'alt' ?>" href="<?= e(url('report/index', ['student' => $c['student_id'], 'term' => $t])) ?>"><?= e($t) ?></a>
      <?php endforeach; ?></p>
  <?php endforeach; ?>
<?php else: ?>
  <div class="inline">
    <input type="search" id="search" placeholder="Search a student by registration number or name" aria-label="Search student" autocomplete="off"
           data-live-search data-endpoint="<?= e(url('api/students')) ?>" data-target="student-rows" data-status="search-status" data-can-edit="0"
           data-report-url="<?= e(url('report/index', ['term' => $term, 'student' => ''])) ?>">
    <?php if ($student): ?>
    <form method="get" action="<?= e(url('report/index')) ?>" class="inline-form">
      <input type="hidden" name="r" value="report/index"><input type="hidden" name="student" value="<?= (int)$student['student_id'] ?>">
      <select name="term" aria-label="Term" onchange="this.form.submit()">
        <?php foreach (TERMS as $t): ?><option <?= selected($term, $t) ?>><?= e($t) ?></option><?php endforeach; ?>
      </select>
    </form>
    <?php endif; ?>
  </div>
  <p id="search-status" class="hint" aria-live="polite">Results update while you type. Choose Report to open a report card.</p>
  <div class="table-wrap"><table>
    <thead><tr><th>Reg. number</th><th>Full name</th><th>Class</th><th>Parent account</th><th></th></tr></thead>
    <tbody id="student-rows">
    <?php foreach ($list as $r): ?>
      <tr><td><?= e($r['reg_number']) ?></td><td><?= e($r['full_name']) ?></td><td><?= e($r['class_name']) ?></td>
          <td><?= e($r['parent_name'] ? $r['parent_name'] : '–') ?></td>
          <td class="actions"><a class="btn small" href="<?= e(url('report/index', ['term' => $term, 'student' => $r['student_id']])) ?>">Report</a></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <script src="<?= e(asset('js/live-search.js')) ?>"></script>
<?php endif; ?>
</div>

<?php if ($student): ?>
<div class="report">
  <div class="report-head"><h1>STUDENT REPORT CARD</h1><p><?= e($term) ?></p></div>
  <div class="info">
    <div><b>Name:</b> <?= e($student['full_name']) ?></div>
    <div><b>Reg. number:</b> <?= e($student['reg_number']) ?></div>
    <div><b>Class:</b> <?= e($student['class_name']) ?></div>
  </div>
  <?php if ($rows): ?>
  <div class="table-wrap"><table>
    <thead><tr><th>Code</th><th>Subject</th><th>Marks /100</th><th>Grade</th><th>Teacher</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr><td><?= e($r['code']) ?></td><td><?= e($r['name']) ?></td><td><?= e($r['marks_obtained']) ?></td>
          <td><span class="g g-<?= e($r['grade']) ?>"><?= e($r['grade']) ?></span></td><td><?= e($r['teacher']) ?></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <div class="summary">
    <div><b>Total:</b> <?= e(round($summary['total'], 2)) ?> / <?= (int)$summary['max'] ?></div>
    <div><b>Average:</b> <?= e(number_format($summary['average'], 1)) ?>%</div>
    <div><b>Overall grade:</b> <?= e($summary['grade']) ?></div>
    <div><b>Remark:</b> <?= e($summary['remark']) ?></div>
  </div>
  <button type="button" class="btn no-print" onclick="window.print()">🖨 Print report card</button>
  <?php else: ?>
    <p>No marks have been entered for this student in <?= e($term) ?>.</p>
  <?php endif; ?>
</div>
<?php endif; ?>
