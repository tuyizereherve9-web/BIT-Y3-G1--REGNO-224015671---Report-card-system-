<p><a href="<?= e(url('subjects/index')) ?>">← All subjects</a></p>
<h2><?= $mode === 'edit' ? 'Edit subject' : 'Add subject' ?></h2>
<div class="card">
  <form method="post" action="<?= e(url($mode === 'edit' ? 'subjects/update' : 'subjects/store')) ?>" data-validate novalidate>
    <?= Csrf::field() ?>
    <?php if ($mode === 'edit'): ?><input type="hidden" name="id" value="<?= (int)$subject['subject_id'] ?>"><?php endif; ?>
    <div class="field"><label for="name">Subject name</label>
      <input id="name" name="name" value="<?= e($old['name']) ?>" required minlength="2" maxlength="100" data-label="Subject name">
      <small class="field-error"><?= e(isset($errors['name']) ? $errors['name'] : '') ?></small></div>
    <div class="field"><label for="code">Code</label>
      <input id="code" name="code" value="<?= e($old['code']) ?>" required data-label="Code" placeholder="e.g. DBS"
             data-pattern="^[A-Za-z0-9]{2,10}$" data-pattern-msg="Code: 2 to 10 letters or digits.">
      <small class="field-error"><?= e(isset($errors['code']) ? $errors['code'] : '') ?></small></div>
    <button class="btn"><?= $mode === 'edit' ? 'Save changes' : 'Add subject' ?></button>
  </form>
</div>
<?php if ($mode === 'edit'): ?>
<div class="card danger-zone">
  <h3>Delete subject</h3>
  <p>This also deletes all marks of this subject.</p>
  <form method="post" action="<?= e(url('subjects/delete')) ?>" data-confirm="Delete this subject and all its marks?">
    <?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int)$subject['subject_id'] ?>">
    <button class="btn danger">Delete subject</button>
  </form>
</div>
<?php endif; ?>
