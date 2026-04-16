<?php 
$projetoParam = isset($_GET['projeto']) ? $_GET['projeto'] : '';
if (!$projetoParam) {
    header('Location: projetos.php');
    exit;
}

$projetosDir = 'assets/img/projetos/';
$path = $projetosDir . $projetoParam;

if (!is_dir($path)) {
    header('Location: projetos.php');
    exit;
}

$allImages = [];
$files = scandir($path);
foreach ($files as $file) {
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'heic', 'webp']) && !is_dir($path . '/' . $file)) {
        $allImages[] = $file;
    }
}

$title = htmlspecialchars(ucwords(strtolower($projetoParam)));
$pageTitle = $title . ' | MARCH7'; 
include 'includes/header.php'; 

// Copys exclusivas baseadas no nome do projeto para combinar com a identidade
$copyText = "Decorar um projeto vai muito além de escolher móveis e cores. É sobre criar um ambiente que combine conforto, sofisticação e alto padrão, atendendo às necessidades únicas dos nossos clientes com sensibilidade criativa e rigor técnico.";

if (stripos($projetoParam, 'liberty') !== false) {
    $copyText = "Este projeto residencial foi concebido para entregar o máximo de conforto em um layout integrado e moderno. Tons sóbrios conversam perfeitamente com iluminação indireta, criando um refúgio acolhedor, espaçoso e cheio de personalidade.";
} elseif (stripos($projetoParam, 'salão') !== false) {
    $copyText = "Áreas comuns repensadas para inspirar encontros memoráveis. Através do uso inteligente de materiais nobres, espelhos bem posicionados e fluxos dinâmicos para o convívio social, entregamos um espaço que une praticidade à amplitude visual de alto padrão.";
} elseif (stripos($projetoParam, 'balsas') !== false) {
    $copyText = "Uma residência monumental desenhada para tirar proveito da ventilação cruzada e cenários deslumbrantes. Fachada imponente com linhas retas contundentes que contrastam lindamente com a geometria moderna, tornando cada ambiente uma extensão da própria arquitetura.";
} elseif (stripos($projetoParam, 'gees') !== false || stripos($projetoParam, 'maquinas') !== false) {
    $copyText = "Projeto corporativo focado em eficiência térmica e inteligência de layout. A imponente estrutura modernizou o setor de atendimento com linhas robustas e materiais industriais com toques premium, entregando seriedade digna de grandes marcas.";
}

?>

<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />

<style>
    .project-header {
        padding-top: 10rem;
        padding-bottom: 2rem;
        background-color: var(--white);
        color: var(--text-graphite);
        text-align: center;
    }
    
    /* Overrides para manter a pílula visível sobre o fundo limpo se a página estiver no topo */
    .navbar:not(.scrolled) .navbar-pill-container {
        background: rgba(0, 0, 0, 0.05) !important;
        border-color: rgba(0, 0, 0, 0.1) !important;
    }
    .navbar:not(.scrolled) .nav-link {
        color: var(--text-graphite) !important;
    }
    .navbar:not(.scrolled) .navbar-brand img {
        filter: none !important;
    }
    .navbar:not(.scrolled) .btn-outline-quote {
        color: var(--primary-blue);
        border-color: var(--primary-blue);
    }
    .navbar:not(.scrolled) .btn-outline-quote:hover {
        background: var(--primary-blue);
        color: var(--white);
    }
    .swiper-main {
        width: 100%;
        height: 70vh;
        background-color: var(--text-graphite);
    }
    .swiper-main img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .swiper-thumbs {
        width: 100%;
        height: 140px;
        box-sizing: border-box;
        padding: 15px 0;
        background-color: var(--text-graphite);
    }
    .swiper-thumbs .swiper-slide {
        width: 25%;
        height: 100%;
        opacity: 0.3;
        cursor: pointer;
        transition: opacity 0.3s ease, border 0.3s ease;
    }
    .swiper-thumbs .swiper-slide-thumb-active {
        opacity: 1;
    }
    .swiper-thumbs .swiper-slide img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 4px;
    }
    .swiper-button-next, .swiper-button-prev {
        color: var(--white) !important;
        background: rgba(0,0,0,0.5);
        border-radius: 50%;
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .swiper-button-next::after, .swiper-button-prev::after {
        font-size: 1.5rem !important;
    }
    
    .copy-section {
        padding: 6rem 0;
        background-color: var(--bg-light);
    }
    .copy-section .copy-label {
        font-family: var(--font-body);
        font-size: 0.9rem;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: var(--primary-blue);
        margin-bottom: 1rem;
        display: block;
    }
    .copy-section h2 {
        font-family: var(--font-heading);
        font-size: clamp(2.5rem, 4vw, 3.5rem);
        color: var(--text-graphite);
        margin-bottom: 2rem;
        font-weight: 300;
    }
    .copy-section p {
        font-size: 1.25rem;
        color: var(--gray-500);
        line-height: 1.8;
        font-weight: 300;
        max-width: 800px;
        margin: 0 auto;
    }
</style>

<div class="project-header">
    <div class="container reveal-up">
        <p style="letter-spacing: 3px; text-transform: uppercase; color: var(--gray-500); font-size: 0.9rem;">Visão do Projeto</p>
        <h1 style="font-family: var(--font-heading); font-size: clamp(3rem, 5vw, 4.5rem); font-weight: 300; margin-top: 1rem; color: var(--text-graphite);"><?php echo $title; ?></h1>
    </div>
</div>

<!-- Imagem Principal Responsiva (Carrossel) -->
<div class="swiper swiper-main reveal-up" style="transition-delay: 0.2s;">
    <div class="swiper-wrapper">
        <?php foreach ($allImages as $img): ?>
            <div class="swiper-slide">
                <img src="<?php echo $path . '/' . $img; ?>" alt="Vista do Projeto">
            </div>
        <?php endforeach; ?>
    </div>
    <!-- Setas Navegação -->
    <div class="swiper-button-next"></div>
    <div class="swiper-button-prev"></div>
</div>

<!-- Miniaturas (Slider Auxiliar) -->
<div class="swiper swiper-thumbs reveal-up" style="transition-delay: 0.4s;">
    <div class="swiper-wrapper">
        <?php foreach ($allImages as $img): ?>
            <div class="swiper-slide">
                <img src="<?php echo $path . '/' . $img; ?>" alt="Thumbnail">
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Seção da Copy -> Fundo Claro Conforme Regras -->
<section class="copy-section reveal-up">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-10">
                <span class="copy-label">Arquitetura Estratégica</span>
                <h2>Conforto e Personalidade.</h2>
                <p><?php echo $copyText; ?></p>
                
                <div class="mt-5 pt-4">
                    <a href="projetos.php" class="btn-outline-dark-custom" style="padding: 1.2rem 3rem;">VOLTAR AO PORTFÓLIO</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Imports JS do Swiper (CDN) -->
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
<script>
    // Inicialização do slider de miniaturas
    var swiperThumbs = new Swiper(".swiper-thumbs", {
        spaceBetween: 10,
        slidesPerView: 4,
        freeMode: true,
        watchSlidesProgress: true,
        breakpoints: {
            576: { slidesPerView: 5 },
            768: { slidesPerView: 6 },
            1024: { slidesPerView: 8 }
        }
    });

    // Inicialização do slider principal acoplado ao de miniaturas
    var swiperMain = new Swiper(".swiper-main", {
        spaceBetween: 0,
        effect: "fade", // Efeito suave premium invés de arrasto duro
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        thumbs: {
            swiper: swiperThumbs,
        },
    });
</script>

<?php include 'includes/footer.php'; ?>
