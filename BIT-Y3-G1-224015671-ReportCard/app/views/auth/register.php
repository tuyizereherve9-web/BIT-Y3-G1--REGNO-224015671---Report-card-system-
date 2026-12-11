<div class="card narrow">
  <h2>Parent registration</h2>
  <form method="post" action="<?= e(url('auth/register')) ?>" data-validate novalidate>
    <?= Csrf::field() ?>
    <div class="field"><label for="username">Username</label>
      <input id="username" name="username" value="<?= e($old['username']) ?>" required minlength="3" maxlength="50" data-label="Username">
      <small class="field-error"><?= e(isset($errors['username']) ? $errors['username'] : '') ?></small></div>
    <div class="field"><label for="email">Email</label>
      <input id="email" type="email" name="email" value="<?= e($old['email']) ?>" required data-label="Email">
      <small class="field-error"><?= e(isset($errors['email']) ? $errors['email'] : '') ?></small></div>
    <div class="field"><label for="password">Password (at least 6 characters)</label>
      <input id="password" type="password" name="password" required minlength="6" data-label="Password">
      <small class="field-error"><?= e(isset($errors['password']) ? $errors['password'] : '') ?></small></div>
    <div class="field"><label for="confirm">Confirm password</label>
      <input id="confirm" type="password" name="confirm" required data-match="password" data-label="Confirmation">
      <small class="field-error"><?= e(isset($errors['confirm']) ? $errors['confirm'] : '') ?></small></div>
    <button class="btn">Create account</button>
  </form>
  <p><a href="<?= e(url('auth/login')) ?>">Back to login</a></p>
</div>
