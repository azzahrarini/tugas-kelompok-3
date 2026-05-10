<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laundry Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background: #dfeeff;
            font-family: 'Segoe UI', sans-serif;
        }

        .hero{
            background: linear-gradient(135deg,#1f7ae0,#49a3ff);
            border-radius: 20px;
            padding: 30px;
            color: white;
            margin-bottom: 30px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        .card-custom{
            border: none;
            border-radius: 20px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
        }

        .btn-custom{
            background: #2c7be5;
            color: white;
            border-radius: 10px;
        }

        .btn-custom:hover{
            background: #1763c7;
            color: white;
        }

        .btn-edit{
            background: #22c55e;
            color: white;
            border-radius: 10px;
        }

        .btn-delete{
            background: #ff4d4d;
            color: white;
            border-radius: 10px;
        }

        .form-control,
        .form-select{
            border-radius: 10px;
        }

    </style>

</head>
<body>

<div class="container py-5">

    @yield('content')

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>