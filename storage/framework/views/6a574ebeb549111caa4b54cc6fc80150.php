<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #fdf6f8, #fdecef);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            border: none;
            border-radius: 18px;
        }
        .form-control {
            border-radius: 12px;
            padding: 10px;
        }
        .btn-custom {
            border-radius: 30px;
            padding: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-lg">
                <div class="card-body p-4">
                    <h3 class="text-center mb-4 fw-semibold">
                        Login
                    </h3>

                    <form method="POST" action="/login">
                        <?php echo csrf_field(); ?>

                        <div class="mb-3">
                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                placeholder="Nama"
                                required
                            >
                        </div>

                        <div class="mb-4">
                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Password"
                                required
                            >
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-danger btn-custom">
                                Login
                            </button>
                        </div>
                    </form>

                    <?php if(session('error')): ?>
                        <p class="text-danger text-center mt-3 mb-0">
                            <?php echo e(session('error')); ?>

                        </p>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\harijadi\resources\views/login.blade.php ENDPATH**/ ?>