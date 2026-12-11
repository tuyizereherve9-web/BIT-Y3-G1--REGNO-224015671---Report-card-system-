<p><a href="<?= e(url('students/index')) ?>">← All students</a></p>
<h2><?= $mode === 'edit' ? 'Edit student' : 'Add student' ?></h2>
<div class="card">
  <form method="post" action="<?= e(url($mode === 'edit' ? 'students/update' : 'students/store')) ?>" data-validate novalidate>
    <?= Csrf::field() ?>
    <?php if ($mode === 'edit'): ?><input type="hidden" name="id" value="<?= (int)$student['student_id'] ?>"><?php endif; ?>
    <div class="field"><label for="reg_number">Registration number</label>
      <input id="reg_number" name="reg_number" value="<?= e($old['reg_number']) ?>" required data-label="Registration number"
             data-pattern="^[A-Za-z0-9\-]{3,20}$" data-pattern-msg="Registration number: 3 to 20 letters, digits or dashes.">
      <small class="field-error"><?= e(isset($errors['reg_number']) ? $errors['reg_number'] : '') ?></small></div>
    <div class="field"><label for="full_name">Full name</label>
      <input id="full_name" name="full_name" value="<?= e($old['full_name']) ?>" required minlength="2" maxlength="100" data-label="Full name">
      <small class="field-error"><?= e(isset($errors['full_name']) ? $errors['full_name'] : '') ?></small></div>
    <div class="field"><label for="class_name">Class</label>
      <input id="class_name" name="class_name" value="<?= e($old['class_name']) ?>" required maxlength="30" data-label="Class" placeholder="e.g. BIT Year 3">
      <small class="field-error"><?= e(isset($errors['class_name']) ? $errors['class_name'] : '') ?></small></div>
    <div class="field"><label for="parent_id">Parent account (optional)</label>
      <select id="parent_id" name="parent_id">
        <option value="">– none –</option>
        <?php foreach ($parents as $p): ?>
          <option value="<?= (int)$p['user_id'] ?>" <?= selected($old['parent_id'], $p['user_id']) ?>><?= e($p['username']) ?></option>
        <?php endforeach; ?>
      </select>
      <small class="field-error"><?= e(isset($errors['parent_id']) ? $errors['parent_id'] : '') ?></small></div>
    <button class="btn"><?= $mode === 'edit' ? 'Save changes' : 'Add student' ?></button>
  </form>
</div>
<?php if ($mode === 'edit'): ?>
<div class="card danger-zone">
  <h3>Delete student</h3>
  <p>This also deletes all marks of this student.</p>
  <form method="post" action="<?= e(url('students/delete')) ?>" data-confirm="Delete this student and all their marks?">
    <?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int)$student['student_id'] ?>">
    <button class="btn danger">Delete student</button>
  </form>
</div>
<?php endif; ?>
