<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background: #e6f0ed;
        }

        .register-container {
            max-width: 900px;
            margin: 5% auto;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
            border-radius: 10px;
            overflow: hidden;
        }

        .left-panel {
            background: #33393eff;
            color: #fff;
            padding: 60px 40px;
        }

        .right-panel {
            background: #fff;
            padding: 60px 40px;
        }

        .btn-custom {
            background: #33393eff;
            border: none;
        }

        .btn-custom:hover {
            background: #0f1010ff;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 38px;
            cursor: pointer;
            color: #777;
        }
    </style>
</head>

<body>

<div class="register-container d-flex">

    <div class="left-panel col-5 d-flex flex-column justify-content-center text-center">
        <h2 class="mb-4">AutoStore</h2>
        <p>Crie sua conta e aproveite o sistema.</p>
        <i class="bi bi-person-plus" style="font-size: 110px; opacity: 0.8;"></i>
    </div>

    <div class="right-panel col-7">

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <h3 class="mb-4 fw-bold text-center">Criar Conta</h3>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-4">
                <label class="form-label">Nome</label>
                <input type="text" name="name" class="form-control"
                       value="{{ old('name') }}" required autofocus>
            </div>

            <div class="mb-4">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control"
                       value="{{ old('email') }}" required>
            </div>

            <div class="mb-4 position-relative">
                <label class="form-label">Senha</label>
                <input id="password" type="password" name="password" class="form-control" required>

                <span class="toggle-password" onclick="togglePassword('password')">
                    <i class="bi bi-eye"></i>
                </span>
            </div>

            <div class="mb-4 position-relative">
                <label class="form-label">Confirmar Senha</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required>

                <span class="toggle-password" onclick="togglePassword('password_confirmation')">
                    <i class="bi bi-eye"></i>
                </span>
            </div>

            <button type="submit" class="btn btn-custom text-white w-100 py-2">
                Registrar
            </button>

            <div class="text-center mt-3">
                <a href="{{ route('login') }}">Já tem conta? Faça login</a>
            </div>
        </form>
    </div>
</div>

<script>
    function togglePassword(id) {
        let field = document.getElementById(id);
        field.type = field.type === "password" ? "text" : "password";
    }
</script>

</body>
</html>
