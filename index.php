<?php $pageTitle = 'MARCH7 | Arquitetura e Engenharia'; ?>
<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero-custom">
    <div id="heroCarouselFade" class="carousel slide carousel-fade h-100 w-100" data-bs-ride="carousel" data-bs-interval="6000" data-bs-pause="false">
        <div class="carousel-inner h-100">
            <!-- Slide 1 -->
            <div class="carousel-item active h-100">
                <img src="assets/img/projetos/CASA TRAMA - CASA PARA VENDA/01.webp" class="hero-img-bg d-block w-100" alt="CASA TRAMA">
            </div>
            <!-- Slide 2 -->
            <div class="carousel-item h-100">
                <img src="assets/img/projetos/CASA PARA VENDA EM BALSAS/Hero 02.jpeg" class="hero-img-bg d-block w-100" alt="CASA BALSAS">
            </div>
        </div>
        
        <!-- Hero Overlay & Content -->
        <div class="hero-overlay d-flex align-items-center">
            <div class="container relative z-index-2">
                <div class="hero-content">
                    <p class="hero-subtitle reveal-up">Arquitetura e Engenharia liderada por Caio Maciel</p>
                    <h1 class="hero-title reveal-up" style="transition-delay: 0.2s;">MARCH7: Onde a precisão técnica encontra a sensibilidade criativa.</h1>
                    <div class="mt-5 reveal-up" style="transition-delay: 0.4s;">
                        <a href="projetos.php" class="btn-primary-custom me-3">Portfólio</a>
                        <a href="contato.php" class="btn-outline-dark-custom" style="color: white; border-color: white;">Fale Conosco</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Marquee de Atuação -->
<section class="marquee-section">
    <div class="marquee-content">
        <!-- Repetir conteúdo para criar loop infinito na animação css -->
        <span class="marquee-item">ARQUITETURA</span>
        <span class="marquee-item">ENGENHARIA</span>
        <span class="marquee-item">DESIGN DE INTERIORES</span>
        <span class="marquee-item">GESTÃO DE OBRAS</span>
        <span class="marquee-item">PROJETOS RESIDENCIAIS</span>
        <span class="marquee-item">PROJETOS COMERCIAIS</span>
        <span class="marquee-item">ARQUITETURA</span>
        <span class="marquee-item">ENGENHARIA</span>
        <span class="marquee-item">DESIGN DE INTERIORES</span>
        <span class="marquee-item">GESTÃO DE OBRAS</span>
    </div>
</section>

<!-- Inspirações / Sobre (Híbrido - fundo claro) -->
<section class="section-padding bg-light-section">
    <div class="container">
        <div class="about-grid">
            <div class="reveal-up">
                <span class="section-label">Sobre a MARCH7</span>
                <h2 class="section-title">Mais que desenho, entregamos soluções completas.</h2>
                <p class="mb-4" style="color: var(--gray-500); font-size: 1.1rem;">Unimos a precisão da engenharia com o requinte da arquitetura. Focados na transparência ao longo do processo e em um rigor técnico inegociável na escolha de cada material.</p>
                <div class="d-flex flex-column gap-3 mt-5">
                    <div class="stat-item d-flex justify-content-between align-items-center">
                        <span style="font-family: var(--font-heading); font-size: 1.5rem; color: var(--primary-blue);">Transparência Absoluta</span>
                        <span style="color: var(--gray-300);">01</span>
                    </div>
                    <div class="stat-item d-flex justify-content-between align-items-center">
                        <span style="font-family: var(--font-heading); font-size: 1.5rem; color: var(--primary-blue);">Rigor Técnico</span>
                        <span style="color: var(--gray-300);">02</span>
                    </div>
                </div>
                <a href="sobre.php" class="btn-primary-custom mt-5">Nossa História</a>
            </div>
            
            <?php
            $pathKw = 'assets/img/projetos/KW BRASIL';
            $imagesKw = [];
            if (is_dir($pathKw)) {
                $filesKw = scandir($pathKw);
                foreach ($filesKw as $f) {
                    $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                        $imagesKw[] = $f;
                    }
                }
            }
            ?>
            <style>
                .swiper-about-thumbs .swiper-slide-thumb-active { opacity: 1 !important; border-bottom: 3px solid var(--primary-blue); }
            </style>
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
            
            <div class="about-img-wrapper reveal-up" style="transition-delay: 0.3s; padding-left: 2rem; min-width: 0;">
                
                <!-- Swiper Principal -->
                <div class="swiper swiper-about-main" style="height: 500px; border-radius: 4px; overflow: hidden;">
                    <div class="swiper-wrapper">
                        <?php foreach($imagesKw as $img): ?>
                        <div class="swiper-slide">
                            <img src="<?php echo $pathKw . '/' . $img; ?>" style="width: 100%; height: 100%; object-fit: cover;" alt="KW Brasil">
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Swiper Thumbs -->
                <div class="swiper swiper-about-thumbs mt-2" style="height: 85px;">
                    <div class="swiper-wrapper">
                        <?php foreach($imagesKw as $img): ?>
                        <div class="swiper-slide" style="opacity: 0.4; cursor: pointer; transition: opacity 0.3s;">
                            <img src="<?php echo $pathKw . '/' . $img; ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 2px;" alt="KW Brasil Thumb">
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Serviços (Dark Mode) -->
<section class="section-padding" style="background-color: var(--text-graphite); color: var(--bg-light);">
    <div class="container">
        <div class="text-center mb-5 reveal-up">
            <span class="section-label" style="color: var(--gray-300);">Expertise</span>
            <h2 class="section-title" style="color: var(--white);">Como ajudamos nossos clientes</h2>
        </div>
        
        <div class="row pt-4 reveal-up">
            <div class="col-12">
                <div class="service-item">
                    <div>
                        <h4 class="service-title" style="color: var(--white);">Residencial</h4>
                        <p class="mt-3 mb-0" style="color: var(--gray-300); max-width: 500px;">Transformamos a experiência de morar através de um design otimizado e elegante, focado em trazer sua visão à realidade com eficiência.</p>
                    </div>
                    <div><span style="color: var(--gray-500); font-size: 2rem;">→</span></div>
                </div>
                <div class="service-item">
                    <div>
                        <h4 class="service-title" style="color: var(--white);">Comercial</h4>
                        <p class="mt-3 mb-0" style="color: var(--gray-300); max-width: 500px;">Criamos ambientes que potencializam resultados, aliando layout inteligente a uma identidade visual forte.</p>
                    </div>
                    <div><span style="color: var(--gray-500); font-size: 2rem;">→</span></div>
                </div>
                <div class="service-item border-bottom-0">
                    <div>
                        <h4 class="service-title" style="color: var(--white);">Interiores e Gestão</h4>
                        <p class="mt-3 mb-0" style="color: var(--gray-300); max-width: 500px;">Detalhes definem o luxo. Coordenamos as obras do início ao fim garantindo a perfeita execução dos projetos 3D.</p>
                    </div>
                    <div><span style="color: var(--gray-500); font-size: 2rem;">→</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Projetos em Destaque -->
<section class="section-padding">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5 reveal-up">
            <div>
                <span class="section-label">Portfólio</span>
                <h2 class="section-title mb-0">Projetos em Destaque</h2>
            </div>
            <a href="projetos.php" class="btn-outline-dark-custom d-none d-md-block">Ver todos</a>
        </div>
        
        <div class="row g-4 reveal-up" style="transition-delay: 0.2s;">
            <!-- Projeto 1 (Largo) -->
            <div class="col-lg-8">
                <a href="projetos.php" class="project-card">
                    <img src="assets/img/projetos/APTO LIBERTY HOME/IMG_20210820_160909.jpg" alt="Liberty Home">
                    <div class="project-info">
                        <p>Residencial / Interiores</p>
                        <h3>Apto Liberty Home</h3>
                    </div>
                </a>
            </div>
            <!-- Projeto 2 -->
            <div class="col-lg-4">
                <a href="projetos.php" class="project-card">
                    <img src="assets/img/projetos/APTO SOLAR DAS PALMEIRAS/IMG_0296.webp" alt="Solar das Palmeiras">
                    <div class="project-info">
                        <p>Interiores</p>
                        <h3>Solar das Palmeiras</h3>
                    </div>
                </a>
            </div>
            <!-- Projeto 3 -->
            <div class="col-lg-6">
                <a href="projetos.php" class="project-card">
                    <img src="assets/img/projetos/SALÃO DE FESTAS SOLAR DAS PALMEIRAS/IMG_1169.webp" alt="Case Salão de Festas">
                    <div class="project-info">
                        <p>Comercial / Área Comum</p>
                        <h3>Salão de Festas</h3>
                    </div>
                </a>
            </div>
            <!-- Projeto 4 -->
            <div class="col-lg-6">
                <a href="projetos.php" class="project-card">
                    <img src="assets/img/projetos/CASE ID - GEES MAQUINAS/c5aec4a2-e475-4eb7-bb42-0bfb9b1b5779.jpg" alt="Gees Maquinas">
                    <div class="project-info">
                        <p>Comercial</p>
                        <h3>GEES Máquinas</h3>
                    </div>
                </a>
            </div>
        </div>
        <div class="text-center mt-4 d-block d-md-none reveal-up">
            <a href="projetos.php" class="btn-outline-dark-custom w-100">Ver todos</a>
        </div>
    </div>
</section>

<!-- FAQ / Acordeon -->
<section class="section-padding bg-light-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-5 mb-lg-0 reveal-up">
                <span class="section-label">Dúvidas Frequentes</span>
                <h2 class="section-title">Como<br>funcionamos.</h2>
                <p class="mt-4" style="color: var(--gray-500);">A transparência é o nosso principal pilar. Esclarecemos os pontos chaves para iniciar o seu projeto de arquitetura com confiança.</p>
            </div>
            <div class="col-lg-7 offset-lg-1 reveal-up" style="transition-delay: 0.2s;">
                <div class="accordion faq-accordion" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                Como funciona o processo de orçamento?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Apresentamos um escopo detalhado de cada fase da obra logo após a primeira reunião de briefing. A transparência na escolha de materiais permite que você veja para onde cada centavo está indo, sem surpresas no decorrer do projeto.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                A MARCH7 gerencia a execução da obra?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Sim. Oferecemos o acompanhamento completo da obra para garantir que o rigor técnico projetado nas plantas e visuais 3D seja perfeitamente replicado no espaço físico.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Qual o tempo médio para o desenvolvimento de um projeto?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                O tempo varia dependendo da complexidade do projeto, porém, estipulamos prazos concisos em cronograma. Projetos de interiores habitualmente variam entre 4 a 8 semanas para finalização dos estudos e entrega executiva.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contato Minimalista Simplificado -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 mb-5 mb-lg-0 reveal-up">
                <h2 class="section-title">Vamos construir juntos.</h2>
                <div class="mt-5">
                    <p class="mb-2" style="font-family: var(--font-heading); font-size: 1.5rem; color: var(--primary-blue);">E-mail</p>
                    <p class="mb-4" style="color: var(--gray-500); font-size: 1.1rem;">march7.br@gmail.com</p>
                    
                    <p class="mb-2" style="font-family: var(--font-heading); font-size: 1.5rem; color: var(--primary-blue);">WhatsApp</p>
                    <p class="mb-4" style="color: var(--gray-500); font-size: 1.1rem;">(98) 98123 6885</p>
                    
                    <p class="mb-2" style="font-family: var(--font-heading); font-size: 1.5rem; color: var(--primary-blue);">Endereço</p>
                    <p style="color: var(--gray-500); font-size: 1.1rem;">Av. Daniel de La Touche, 01<br>São Luís, Maranhão.</p>
                </div>
            </div>
            
            <div class="col-lg-6 offset-lg-1 reveal-up" style="transition-delay: 0.2s;">
                <form class="p-5" style="background-color: var(--bg-light); border-radius: 4px;">
                    <h3 class="mb-4" style="font-family: var(--font-body); font-weight: 300; font-size: 1.2rem;">Envie-nos uma mensagem</h3>
                    <div class="form-floating-custom">
                        <input type="text" placeholder="Seu nome" required>
                    </div>
                    <div class="form-floating-custom">
                        <input type="email" placeholder="O seu e-mail" required>
                    </div>
                    <div class="form-floating-custom">
                        <input type="text" placeholder="Assunto (Residencial, Comercial...)">
                    </div>
                    <div class="form-floating-custom mb-4">
                        <textarea rows="4" placeholder="Conte mais sobre suas ideias:" required></textarea>
                    </div>
                    <button type="submit" class="btn-primary-custom w-100 border-0 mt-3">Enviar Mensagem</button>
                </form>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var swiperAboutThumbs = new Swiper(".swiper-about-thumbs", {
            spaceBetween: 10,
            slidesPerView: 4,
            freeMode: true,
            watchSlidesProgress: true,
        });
        var swiperAboutMain = new Swiper(".swiper-about-main", {
            spaceBetween: 0,
            effect: "fade",
            thumbs: {
                swiper: swiperAboutThumbs,
            },
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            }
        });
    });
</script>
<?php include 'includes/footer.php'; ?>
