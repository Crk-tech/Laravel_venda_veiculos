<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            color: #333;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .label-title{
            font-family: 'Montserrat', sans-serif; font-size: 30px; letter-spacing: -1.5px;"
        }

        .navbar-custom {
            background-color: #33393eff;
        }

        .navbar-custom .nav-link,
        .navbar-custom .navbar-brand {
            color: #fff !important;
            font-weight: 500;
        }

        .navbar-custom .nav-link:hover {
            text-decoration: underline;
        }

        .hero {
            position: relative;
            background-image: url('https://agencianovofoco.com.br/wp-content/uploads/2024/11/estrategias-de-marketing-digital-para-concessionarias.jpeg');
            background-size: cover;
            background-position: center;
            height: 500px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
        }

        .hero-overlay {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.55);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            max-width: 700px;
            background: rgba(53, 53, 53, 0.45);
            padding: 30px;
            border-radius: 12px;
            backdrop-filter: blur(5px);
        }

        .hero-content h1 {
            font-size: 2.8rem;
            font-weight: bold;
        }

        .hero-content h1 span {
            color: #5fa9e8;
        }

        footer {
            background-color: #33393e;
            color: #ccc;
            padding: 60px 0 30px;
        }

        footer h5 {
            color: #fff;
            margin-bottom: 15px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        footer p, footer li, footer a {
            font-size: 0.95rem;
            color: #ccc;
        }

        footer a {
            text-decoration: none;
            transition: color 0.3s ease;
        }

        footer a:hover {
            color: #5fa9e8;
        }

        footer ul {
            padding-left: 0;
        }

        footer ul li {
            margin-bottom: 6px;
        }

        footer i {
            font-size: 1.3rem;
            color: #ccc;
            background: #444;
            padding: 8px;
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        footer i:hover {
            color: #fff;
            background: #5fa9e8;
        }

        .footer-bottom {
            border-top: 1px solid #6a717b;
            text-align: center;
            color: #999;
            font-size: 0.9rem;
        }

        .footer-bottom a {
            color: #5fa9e8;
        }

        .footer-bottom a:hover {
            color: #fff;
        }

    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}"> <label class="label-title">CarHub</label> </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item"><a href="#" class="nav-link">Comprar</a></li>
                    <li class="nav-item"><a href="#" class="nav-link">Vender</a></li>
                    <li class="nav-item"><a href="#" class="nav-link">Serviços</a></li>
                    <li class="nav-item"><a href="{{ route('home') }}" class="nav-link">Home</a></li>
                    <li class="nav-item"><a href="#" class="nav-link">Sobre nós</a></li>
                    <li class="nav-item mx-2" style="border-left: 1px solid #ffffff55; height: 24px; margin-top: 8px;"></li>

                    @guest
                        <li class="nav-item">
                            <a href="{{ route('login') }}" class="nav-link">
                                <i class="bi bi-box-arrow-in-right"></i> Entrar
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('register') }}" class="nav-link">
                                <i class="bi bi-person-plus"></i> Registrar
                            </a>
                        </li>
                    @endguest

                    @auth

                        @if (!Auth::user()->is_admin)
                            <li class="nav-item">
                                <span class="nav-link">
                                    <i class="bi bi-person-circle"></i>
                                    Olá, {{ Auth::user()->name }}
                                </span>
                            </li>
                        @endif

                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="nav-link btn btn-link p-0" style="color: #fff;">
                                    <i class="bi bi-box-arrow-right"></i> Sair
                                </button>
                            </form>
                        </li>
                    @endauth

                </ul>

            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="hero-overlay"></div>
        <div class="hero-content text-light">
            <small>Tradição e compromisso com você</small>
            <h1>Compre aqui o seu veículo dos sonhos!</h1>
            <p>Escolha com segurança: laudo, revisão e transparência total.</p>
            <small>Perícia técnica • Qualidade comprovada</small>
        </div>
    </section>

    <div class="container my-5">
        @yield('content')
    </div>

<footer>
    <div class="container">
        <div class="row text-center text-md-start">
            <div class="col-md-4 mb-4">
                <h5>Sobre Nós</h5>
                <p>
                    A <strong>AutoStore</strong> conecta pessoas e carros com transparência e confiança.  
                    Nosso compromisso é oferecer veículos de qualidade e uma experiência de compra sem complicações.
                </p>
            </div>

            <div class="col-md-3 mb-4">
                <h5>Links Rápidos</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="#">Veículos</a></li>
                    <li><a href="#">Financiamento</a></li>
                    <li><a href="#">Contato</a></li>
                </ul>
            </div>

            <div class="col-md-3 mb-4">
                <h5>Suporte</h5>
                <ul class="list-unstyled">
                    <li><a href="#">Central de Ajuda</a></li>
                    <li><a href="#">Perguntas Frequentes</a></li>
                    <li><a href="#">Política de Privacidade</a></li>
                    <li><a href="#">Termos de Uso</a></li>
                </ul>
            </div>

            <div class="col-md-2 mb-4 text-md-center">
                <h5>Siga-nos</h5>
                <div class="d-flex justify-content-md-center justify-content-center gap-3">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>
        </div>

        <div class="footer-bottom mt-4 pt-3">
            <p class="mb-0">
                © {{ date('Y') }} AutoStore. Todos os direitos reservados.  
                | <a href="#">Política de Privacidade</a> |
                <a href="#">Termos & Condições</a>
            </p>
        </div>
    </div>
</footer>

</body>
</html>
