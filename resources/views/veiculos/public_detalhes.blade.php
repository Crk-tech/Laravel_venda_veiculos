@extends('template_public.index')
@section('title', $veiculo->modelo->nome . ' - Detalhes')

@section('content')

@php
    $fotos = array_values(array_filter([
        $veiculo->foto_principal ?? null,
        $veiculo->foto_dois ?? null,
        $veiculo->foto_tres ?? null,
    ]));
@endphp

<style>
    .carousel-item img {
        height: 450px;
        width: 100%;
        object-fit: cover;
        border-radius: 12px;
        cursor: pointer;
    }

    .thumb-img {
        width: 120px;
        height: 70px;
        object-fit: cover;
        border-radius: 10px;
        cursor: pointer;
        border: 2px solid transparent;
        transition: 0.18s;
    }
    .thumb-img.active-thumb {
        border-color: #0d6efd;
        transform: scale(1.03);
    }

    .modal-img {
        width: 100%;
        max-height: 80vh;
        object-fit: contain;
    }

    .card-info {
        border-left: 4px solid #5fa9e8;
        padding-left: 15px;
    }

    .carousel-controls-bottom {
        display:flex;
        justify-content:center;
        gap:10px;
        margin-top:14px;
        align-items:center;
    }

    .share-btn {
        border: none;
        background: none;
        font-size: 1.4rem;
        cursor: pointer;
    }
</style>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-7">

            <div id="carouselFotos" class="carousel slide shadow" data-bs-ride="carousel" data-bs-interval="3000">
                <div class="carousel-inner">
                    @foreach($fotos as $i => $foto)
                        <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                            <img src="{{ $foto }}" data-index="{{ $i }}" class="d-block w-100 carousel-image" alt="Foto {{ $i+1 }}">
                        </div>
                    @endforeach
                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#carouselFotos" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Anterior</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselFotos" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Próximo</span>
                </button>
            </div>

            <div class="d-flex justify-content-center gap-3 mt-3" id="thumbsWrap">
                @foreach($fotos as $i => $foto)
                    <img class="thumb-img {{ $i === 0 ? 'active-thumb' : '' }}" data-index="{{ $i }}" src="{{ $foto }}" alt="Mini {{ $i+1 }}">
                @endforeach
            </div>

            <div class="mt-4 text-center">
                <button class="btn btn-outline-dark px-4 me-2" id="btnFavorito">
                    <i class="bi bi-heart" id="iconFavorito"></i> <span id="txtFavorito">Salvar favorito</span>
                </button>

                <div class="mt-3">
                    <span class="fw-bold me-2">Compartilhar:</span>

                    <button class="share-btn" onclick="shareWhatsApp()" title="Compartilhar no WhatsApp">
                        <i class="bi bi-whatsapp text-success fs-4"></i>
                    </button>

                    <button class="share-btn" onclick="shareFacebook()" title="Compartilhar no Facebook">
                        <i class="bi bi-facebook text-primary fs-4"></i>
                    </button>

                    <button class="share-btn" onclick="shareX()" title="Compartilhar no X">
                        <i class="bi bi-twitter-x fs-4"></i>
                    </button>
                </div>
            </div>

        </div>

        <div class="col-md-5">
            <small class="text-uppercase fw-bold" style="color:#5fa9e8; font-size: 1.25rem;">
                {{ $veiculo->marca->nome }} • <span style="font-size:1.25rem;">{{ $veiculo->ano }}</span>
            </small>

            <h1 class="fw-bold mt-1" style="font-size:1.8rem;">{{ $veiculo->modelo->nome }}</h1>

            <h3 class="fw-bold my-3" style="color:#333;">
                R$ {{ number_format($veiculo->valor, 2, ',', '.') }}
                <small class="text-muted fs-6">à vista</small>
            </h3>

            <div class="card p-3 mb-3 shadow-sm card-info">
                <p><strong>Cor:</strong> {{ $veiculo->cor->nome }}</p>
                <p><strong>Quilometragem:</strong> {{ number_format($veiculo->quilometragem,0,',','.') }} km</p>
                <p><strong>Descrição:</strong></p>
                <p class="text-muted">{{ $veiculo->descricao }}</p>
            </div>

            <div class="d-flex flex-column gap-3">
                <a class="btn btn-success d-flex align-items-center justify-content-center gap-2"
                   href="https://wa.me/55{{ preg_replace('/\D/','', '(11) 90000-0000') }}" target="_blank">
                    <i class="bi bi-whatsapp fs-4"></i> Fale pelo WhatsApp
                </a>

                <button class="btn text-light d-flex align-items-center justify-content-center gap-2"
                        style="background:#33393eff;" onclick="mostrarTelefone()">
                    <i class="bi bi-telephone-fill fs-4"></i> Ver Telefone
                </button>

                <a href="mailto:contato@carhub.com" class="btn btn-primary d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-envelope-fill fs-4"></i> Enviar Email
                </a>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalGaleria" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-dark">
            <div class="modal-body p-0">
                <img id="modalImg" class="modal-img" alt="Foto ampliada">
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const fotos = @json($fotos);

    const carouselEl = document.getElementById('carouselFotos');
    const carousel = new bootstrap.Carousel(carouselEl, {
        interval: 3000,
        ride: 'carousel',
        pause: 'hover'
    });

    function setActiveThumb(index) {
        document.querySelectorAll('#thumbsWrap .thumb-img').forEach((el) => el.classList.remove('active-thumb'));
        const thumb = document.querySelector('#thumbsWrap .thumb-img[data-index="'+index+'"]');
        if (thumb) thumb.classList.add('active-thumb');
    }

    document.querySelectorAll('#thumbsWrap .thumb-img').forEach((el) => {
        el.addEventListener('click', function() {
            const idx = parseInt(this.getAttribute('data-index'));
            carousel.to(idx);
            setActiveThumb(idx);
        });
    });

    carouselEl.addEventListener('slid.bs.carousel', function(event) {
        const idx = event.to; 
        setActiveThumb(idx);
    });

    document.querySelectorAll('.carousel-image').forEach((img) => {
        img.addEventListener('click', function() {
            const idx = parseInt(this.getAttribute('data-index'));
            abrirModal(idx);
        });
    });

    function abrirModal(index) {
        const modalImg = document.getElementById('modalImg');
        modalImg.src = fotos[index] || fotos[0];
        const modal = new bootstrap.Modal(document.getElementById('modalGaleria'));
        modal.show();
    }

    function mostrarTelefone() {
        alert("Telefone do vendedor: (11) 4003-7214");
    }

    function shareWhatsApp() {
        window.open("https://wa.me/?text=" + encodeURIComponent(window.location.href), "_blank");
    }
    function shareFacebook() {
        window.open("https://www.facebook.com/sharer/sharer.php?u=" + encodeURIComponent(window.location.href), "_blank");
    }
    function shareX() {
        window.open("https://twitter.com/intent/tweet?url=" + encodeURIComponent(window.location.href), "_blank");
    }

    const btnFav = document.getElementById('btnFavorito');
    const iconFav = document.getElementById('iconFavorito');
    const txtFav  = document.getElementById('txtFavorito');
    btnFav.addEventListener('click', function() {
        if (iconFav.classList.contains('bi-heart-fill')) {
            iconFav.classList.remove('bi-heart-fill');
            iconFav.classList.add('bi-heart');
            txtFav.innerText = 'Salvar favorito';
        } else {
            iconFav.classList.remove('bi-heart');
            iconFav.classList.add('bi-heart-fill');
            txtFav.innerText = 'Favorito';
        }
    });
</script>

@endsection
