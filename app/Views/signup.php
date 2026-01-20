<!DOCTYPE html>
<html>
<head>
    <title>Signup</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body>
<div class="container martop">
    <div class="col-md-6 center_div">

        <?php if (isset($validation)) : ?>
            <div class="alert alert-danger">
                <?= $validation->listErrors() ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= base_url('signup') ?>">

            <div class="form-group">
                <label>First Name</label>
                <input type="text" name="firstname" class="form-control" value="<?= set_value('firstname') ?>" required>
            </div>

            <div class="form-group">
                <label>Last Name</label>
                <input type="text" name="lastname" class="form-control" value="<?= set_value('lastname') ?>" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?= set_value('email') ?>" required>
            </div>

            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control" value="<?= set_value('phone') ?>" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="password_confirm" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">Signup</button>
        </form>

        <br>
        <a href="<?= base_url() ?>">Already have an account? Login</a>

    </div>
</div>
</body>
</html>
