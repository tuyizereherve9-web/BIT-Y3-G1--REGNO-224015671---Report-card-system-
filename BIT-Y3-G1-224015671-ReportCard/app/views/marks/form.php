<p><a href="<?= e(url('marks/index')) ?>">← All marks</a></p>
<h2>Enter mark</h2>
<div class="card">
  <form method="post" action="<?= e(url('marks/store')) ?>" data-validate novalidate>
    <?= Csrf::field() ?>
    <div class="field"><label for="student_id">Student</label>
      <select id="student_id" name="student_id" required data-label="Student">
        <option value="">Choose a student…</option>
        <?php foreach ($students as $s): ?>
          <option value="<?= (int)$s['student_id'] ?>" <?= selected($old['student_id'], $s['student_id']) ?>><?= e($s['reg_number']) ?> – <?= e($s['full_name']) ?> (<?= e($s['class_name']) ?>)</option>
        <?php endforeach; ?>
      </select>
      <small class="field-error"><?= e(isset($errors['student_id']) ? $errors['student_id'] : '') ?></small></div>
    <div class="field"><label for="subject_id">Subject</label>
      <select id="subject_id" name="subject_id" required data-label="Subject">
        <option value="">Choose a subject…</option>
        <?php foreach ($subjects as $s): ?><option value="<?= (int)$s['subject_id'] ?>" <?= selected($old['subject_id'], $s['subject_id']) ?>><?= e($s['name']) ?></option><?php endforeach; ?>
      </select>
      <small class="field-error"><?= e(isset($errors['subject_id']) ? $errors['subject_id'] : '') ?></small></div>
    <div class="field"><label for="term">Term</label>
      <select id="term" name="term" required data-label="Term">
        <?php foreach (TERMS as $t): ?><option <?= selected($old['term'], $t) ?>><?= e($t) ?></option><?php endforeach; ?>
      </select>
      <small class="field-error"><?= e(isset($errors['term']) ? $errors['term'] : '') ?></small></div>
    <div class="field"><label for="marks">Marks (0 to 100) <span id="grade-preview" class="grade-preview" aria-live="polite"></span></label>
      <input id="marks" type="number" name="marks_obtained" min="0" max="100" step="0.5" value="<?= e($old['marks_obtained']) ?>" required data-label="Marks"
             data-grade-url="<?= e(url('api/grade')) ?>" data-grade-target="grade-preview">
      <small class="field-error"><?= e(isset($errors['marks_obtained']) ? $errors['marks_obtained'] : '') ?></small></div>
    <button class="btn">Save mark</button>
  </form>
</div>
<script src="<?= e(asset('js/grade-preview.js')) ?>"></script>
