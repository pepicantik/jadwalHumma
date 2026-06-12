<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<style>
    body{
        background-color: #F4F4F4;
    }
    .card-body{
        padding: 40px;
    }
    .custom-card{
        border: 0;
        background-color: #ffff;
        border-radius: 15px;
        box-shadow: 0 10px 20px 10px rgba(44, 94, 173, 0.15);
        overflow: hidden;
        margin-top: 120px;        
    }
    .custom-card-header{
        padding: 25px 20px;
        border-bottom: none;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .custom-label{
        font-size: 15px;
        font-weight: 600;
        margin-bottom: 8px;
        text-align: left;
        display: block;
    }
    .custom-input{
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 12px 15px;
    }
    .custom-select{
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 12px 15px;
    }
    .custom-container{
        width: 100%;
        min-height: 100vh;
    }
    .form-control:focus {
    border-color: #2F578A !important;
    box-shadow: 0 0 0 0.25rem rgba(47, 87, 138, 0.25);
    }
</style>
<body>

<div class="container" style="min-height: 100vh;">
    <div class="row justify-content-center">
        <div class="col-md-8">

        <div class="card custom-card ">
        <div class="card-body">
            <h5 class="mb-4 text-center">Login</h5>

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                    <label class="custom-label">Email</label>
                    <input class="form-control custom-input" type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="Email" required>

                    <label class="mt-2 custom-label">Password</label>
                    <input class="form-control custom-input" type="password" name="password" class="form-control" placeholder="Password" required>

                <button type="submit" class="form-control mt-3" style="background-color: #2F578A; color:#ffff;" >Masuk</button>
            </form>
        </div>
        </div>
        </div>
    </div>
</div>

</body>
</html>