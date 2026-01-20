<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link rel="stylesheet"
          href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>

<body>
<div class="container">

    <h2>Edit User</h2>

    <?php if (!empty($user)) : ?>

        <?php if (session()->getFlashdata('error')) : ?>
            <div class="alert alert-danger">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= base_url('update/'.$user['id']) ?>">

            <div class="form-group">
                <label>First Name</label>
                <input type="text"
                       name="firstname"
                       class="form-control"
                       value="<?= esc($user['firstname']) ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Last Name</label>
                <input type="text"
                       name="lastname"
                       class="form-control"
                       value="<?= esc($user['lastname']) ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email"
                       name="email"
                       class="form-control"
                       value="<?= esc($user['email']) ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Phone</label>
                <input type="text"
                       name="phone"
                       class="form-control"
                       value="<?= esc($user['phone']) ?>"
                       required>
            </div>

            <button type="submit" class="btn btn-primary">
                Update
            </button>

            <a href="<?= base_url('dashboard') ?>" class="btn btn-default">
                Cancel
            </a>

        </form>

    <?php else : ?>

        <div class="alert alert-danger">
            User not found.
        </div>

        <a href="<?= base_url('dashboard') ?>" class="btn btn-default">
            Back to Dashboard
        </a>

    <?php endif; ?>

</div>
</body>
</html>
