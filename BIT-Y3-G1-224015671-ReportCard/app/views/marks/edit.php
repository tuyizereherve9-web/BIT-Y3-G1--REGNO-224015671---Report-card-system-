<p><a href="<?= e(url('marks/index')) ?>">← All marks</a></p>
<h2>Edit mark</h2>
<div class="card">
  <p><b><?= e($mark['reg_number']) ?> – <?= e($mark['full_name']) ?></b><br>
     <?= e($mark['subject']) ?> · <?= e($mark['term']) ?> · entered by <?= e($mark['teacher']) ?></p>
  <form method="post" action="<?= e(url('marks/update')) ?>" data-validate novalidate>
    <?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int)$mark['mark_id'] ?>">
    <div class="field"><label for="marks">Marks (0 to 100) <span id="grade-preview" class="grade-preview" aria-live="polite"></span></label>
      <input id="marks" type="number" name="marks_obtained" min="0" max="100" step="0.5" value="<?= e($value) ?>" required data-label="Marks"
             data-grade-url="<?= e(url('api/grade')) ?>" data-grade-target="grade-preview">
      <small class="field-error"><?= e(isset($errors['marks_obtained']) ? $errors['marks_obtained'] : '') ?></small></div>
    <button class="btn">Save changes</button>
  </form>
</div>
<script src="<?= e(asset('js/grade-preview.js')) ?>"></script>
