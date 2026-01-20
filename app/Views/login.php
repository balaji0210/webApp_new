<!-- <h1>LOGIN PAGE LOADED</h1> -->


 <!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body>
    <div class="container martop">
        <div class="col-md-6 center_div">

            <form method="post"  action="<?= base_url('login') ?>">
                <div class="form-group">
                    <label>Email address:</label>
                    <input type="email" class="form-control" name="email">
                </div>

                <div class="form-group">
                    <label>Password:</label>
                    <input type="password" class="form-control" name="password">
                </div>

                <button type="submit" class="btn btn-default">Login</button>
            </form>

            <br>

            <!-- Signup link -->
            <p>
                Don't have an account?
                <a href="<?= base_url('signup') ?>">Signup</a>
            </p>

        </div>
    </div>
</body>
</html>

