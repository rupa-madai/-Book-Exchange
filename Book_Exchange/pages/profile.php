<?php /* expects $user */ ?>
<section class="card">
  <h2>Edit Profile</h2>
  <form action="profile_edit.php" method="post" enctype="multipart/form-data" class="form">
    <div class="form-row">
      <div>
        <label>First name</label>
        <input type="text" name="firstname" value="<?=esc($user['firstname'])?>" required>
      </div>
      <div>
        <label>Middle name</label>
        <input type="text" name="middlename" value="<?=esc($user['middlename'])?>">
      </div>
      <div>
        <label>Last name</label>
        <input type="text" name="lastname" value="<?=esc($user['lastname'])?>" required>
      </div>
    </div>

    <div class="form-row-2">
      <div>
        <label>Gender</label>
        <select name="gender">
          <option <?= $user['gender']=='Other'?'selected':'' ?>>Other</option>
          <option <?= $user['gender']=='Male'?'selected':'' ?>>Male</option>
          <option <?= $user['gender']=='Female'?'selected':'' ?>>Female</option>
        </select>
      </div>
      <div>
        <label>Contact</label>
        <input type="text" name="contact" value="<?=esc($user['contact'])?>">
      </div>
    </div>

    <div class="form-row-1">
      <div>
        <label>Profile picture</label>
        <input type="file" name="profile_pic" accept="image/*">
      </div>
    </div>

    <div class="form-actions btn-group">
      <button class="btn" type="submit">Save</button>
      <a href="dashboard.php?page=view_books" class="btn btn-outline">Cancel</a>
    </div>
  </form>

  <details class="toggle" id="toggle-change">
    <summary>Change Password</summary>
    <div class="toggle-body">
      <form action="profile_edit.php" method="post" class="form">
        <input type="hidden" name="change_password" value="1">
        <div class="form-row-1">
          <div>
            <label>Current password</label>
            <div class="pw-field">
              <input type="password" name="current_password" id="current-password" required>
              <span class="pw-emoji" data-target="current-password">🔒</span>
            </div>
          </div>
        </div>
        <div class="form-row-2">
          <div>
            <label>New password (min 6)</label>
            <div class="pw-field">
              <input type="password" name="new_password" id="new-password" required>
              <span class="pw-emoji" data-target="new-password">🔒</span>
            </div>
          </div>
          <div>
            <label>Confirm new password</label>
            <div class="pw-field">
              <input type="password" name="confirm_new_password" id="confirm-new-password" required>
              <span class="pw-emoji" data-target="confirm-new-password">🔒</span>
            </div>
          </div>
        </div>
        <div class="form-actions btn-group">
          <button class="btn" type="submit">Update Password</button>
          <button class="btn btn-outline" type="button" data-close="change">Cancel</button>
        </div>
      </form>
    </div>
  </details>

  <details class="toggle" id="toggle-delete">
    <summary>Delete Account</summary>
    <div class="toggle-body">
      <form action="delete_account.php" method="post" class="form" onsubmit="return confirm('Really delete your account?');">
        <div class="form-row-1">
          <div>
            <label>Confirm with password</label>
            <div class="pw-field">
              <input type="password" name="confirm_password" id="confirm-password" required>
              <span class="pw-emoji" data-target="confirm-password">🔒</span>
            </div>
          </div>
        </div>
        <div class="form-actions btn-group">
          <button class="btn btn-danger" type="submit">Delete Account</button>
          <button class="btn btn-outline" type="button" data-close="delete">Cancel</button>
        </div>
      </form>
    </div>
  </details>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const toggleChange = document.getElementById('toggle-change');
  const toggleDelete = document.getElementById('toggle-delete');

  document.addEventListener('click', (e) => {
    const closeBtn = e.target.closest('[data-close]');
    if (closeBtn) {
      const target = closeBtn.getAttribute('data-close');
      if (target === 'change' && toggleChange) toggleChange.open = false;
      if (target === 'delete' && toggleDelete) toggleDelete.open = false;
    }
  });
});
</script>