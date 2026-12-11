<div class="page-head"><h2>Students</h2>
  <?php if ($canEdit): ?><a class="btn" href="<?= e(url('students/create')) ?>">+ Add student</a><?php endif; ?></div>
<div class="card">
  <form method="get" action="<?= e(url('students/index')) ?>" class="inline">
    <input type="hidden" name="r" value="students/index">
    <input type="search" id="search" name="q" value="<?= e($q) ?>" placeholder="Search by registration number, name or class"
           aria-label="Search students" autocomplete="off"
           data-live-search data-endpoint="<?= e(url('api/students')) ?>" data-target="student-rows" data-status="search-status"
           data-can-edit="<?= $canEdit ? '1' : '0' ?>" data-edit-url="<?= e(url('students/edit', ['id' => ''])) ?>"
           data-report-url="<?= e(url('report/index', ['student' => ''])) ?>">
    <button class="btn">Search</button>
  </form>
  <p id="search-status" class="hint" aria-live="polite">Results update while you type.</p>
</div>
<div class="table-wrap"><table>
  <thead><tr><th>Reg. number</th><th>Full name</th><th>Class</th><th>Parent account</th><th></th></tr></thead>
  <tbody id="student-rows">
  <?php foreach ($rows as $r): ?>
    <tr><td><?= e($r['reg_number']) ?></td><td><?= e($r['full_name']) ?></td><td><?= e($r['class_name']) ?></td>
        <td><?= e($r['parent_name'] ? $r['parent_name'] : '–') ?></td>
        <td class="actions"><a class="btn small alt" href="<?= e(url('report/index', ['student' => $r['student_id']])) ?>">Report</a>
          <?php if ($canEdit): ?><a class="btn small" href="<?= e(url('students/edit', ['id' => $r['student_id']])) ?>">Edit</a><?php endif; ?></td></tr>
  <?php endforeach; if (!$rows): ?><tr><td colspan="5">No students found.</td></tr><?php endif; ?>
  </tbody>
</table></div>
<script src="<?= e(asset('js/live-search.js')) ?>"></script>
