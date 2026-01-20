<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <link rel="stylesheet"
          href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body>
<div class="container martop">
    <div class="col-md-12 center_div">

        <!-- Header -->
        <h2>
            Welcome <?= esc(session()->get('firstname')) ?>
        </h2>

        <!-- 🔹 EXPORT + LOGOUT (ADDED EXPORT BUTTON ONLY) -->
        <div class="pull-right">
            <a href="<?= base_url('exportuserdata') ?>" class="btn btn-success">
                Excel Export
            </a>

            <a href="<?= base_url('logout') ?>" class="btn btn-danger">
                Logout
            </a>
        </div>

        <div class="clearfix"></div>
        <br>

        <!-- Success Alert -->
        <?php if (session()->getFlashdata('success')) : ?>
            <div class="alert alert-success">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <!-- USERS TABLE -->
        <table class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>User Type</th>
                <th>Actions</th>
            </tr>
            </thead>

            <tbody>
            <?php if (!empty($users)) : ?>
                <?php foreach ($users as $row) : ?>
                    <tr id="row-<?= $row['id'] ?>">
                        <td><?= esc($row['id']) ?></td>
                        <td><?= esc($row['firstname']) ?></td>
                        <td><?= esc($row['lastname']) ?></td>
                        <td><?= esc($row['email']) ?></td>
                        <td><?= esc($row['phone']) ?></td>
                        <td><?= esc($row['user_type']) ?></td>
                        <td>

                            <!-- EDIT -->
                            <button class="btn btn-xs btn-primary editBtn"
                                    data-id="<?= $row['id'] ?>">
                                Edit
                            </button>

                            <!-- DELETE (AJAX) -->
                            <button class="btn btn-xs btn-danger deleteBtn"
                                    data-id="<?= $row['id'] ?>">
                                Delete
                            </button>

                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="7" class="text-center">
                        No users found
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>

    </div>
</div>

<!-- AJAX SCRIPT -->
<script>
/* DELETE USER (AJAX) */
$(document).on('click', '.deleteBtn', function () {

    if (!confirm('Are you sure you want to delete this user?')) return;

    let userId = $(this).data('id');

    $.ajax({
        url: "<?= base_url('delete') ?>/" + userId,
        type: "GET",
        success: function () {
            $('#row-' + userId).fadeOut(400, function () {
                $(this).remove();
            });
        },
        error: function () {
            alert('Delete failed!');
        }
    });
});

/* EDIT USER (REDIRECT) */
$(document).on('click', '.editBtn', function () {
    let userId = $(this).data('id');
    window.location.href = "<?= base_url('edit') ?>/" + userId;
});
</script>

</body>
</html>
