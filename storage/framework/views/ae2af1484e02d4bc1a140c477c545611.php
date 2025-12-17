<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Satu Bulan</title>

    <!-- icons -->
    <link rel="icon" type="image/png" href="<?php echo e(asset('icons.png')); ?>">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #f8f9fa, #ffeef2);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            border: none;
            border-radius: 18px;
        }
        h1 {
            font-weight: 600;
        }
        .btn-custom {
            border-radius: 30px;
            padding: 10px 28px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-lg text-center p-4">
                <div class="card-body">
                    <h1 class="mb-3">
                        Selamat hari jadi yang pertama,  
                        <span class="text-danger">Sayangku.</span>
                    </h1>

                    <p class="text-muted mb-4">
                        Terima kasih sudah menjadi bagian terindah  
                        dari perjalanan hidupku.
                    </p>

                    <a href="/page1" class="btn btn-danger btn-custom">
                        Klik di sini
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\harijadi\resources\views/home.blade.php ENDPATH**/ ?>