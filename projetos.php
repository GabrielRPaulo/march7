<?php $pageTitle = 'Projetos | Studio Arquitetura'; ?>
<?php include 'includes/header.php'; ?>

<!-- Page Header -->
<section class="section-padding" style="background-color: var(--bg-light); padding-top: 150px;">
    <div class="container">
        <div class="text-center mb-5 reveal-up">
            <span class="section-label">Portfólio</span>
            <h2 class="section-title">Nossos Projetos</h2>
            <p class="text-muted mt-3" style="font-size: 1.1rem;">Conheça alguns dos projetos que desenvolvemos com dedicação, técnica e criatividade.</p>
        </div>
    </div>
</section>

<!-- Projects Grid -->
<section class="section-padding pt-5">
    <div class="container">
        <div class="row g-4 reveal-up" style="transition-delay: 0.2s;">
            <?php
            $projetosDir = 'assets/img/projetos/';
            $folders = [];
            if (is_dir($projetosDir)) {
                $items = scandir($projetosDir);
                foreach ($items as $item) {
                    if ($item !== '.' && $item !== '..' && is_dir($projetosDir . $item)) {
                        $folders[] = $item;
                    }
                }
            }

            foreach ($folders as $index => $folder):
                $id = 'modalProject' . $index;
                
                // Pega a primeira imagem para a capa do card
                $coverImage = '';
                $allImages = [];
                // varre a pasta para pegar arquivos
                $path = $projetosDir . $folder;
                $files = scandir($path);
                foreach ($files as $file) {
                    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'heic']) && !is_dir($path . '/' . $file)) {
                        $allImages[] = $file;
                        if ($coverImage === '') {
                            $coverImage = $file;
                        }
                    }
                }
            ?>
                <!-- Project Card -->
                <div class="col-lg-4 col-md-6">
                    <a href="projeto-view.php?projeto=<?php echo urlencode($folder); ?>" style="text-decoration: none;">
                        <div class="project-card">
                            <?php if ($coverImage !== ''): ?>
                                <img src="<?php echo $path . '/' . $coverImage; ?>" alt="<?php echo htmlspecialchars($folder); ?>" loading="lazy">
                            <?php else: ?>
                                <div class="img-placeholder"><?php echo htmlspecialchars($folder); ?></div>
                            <?php endif; ?>
                            
                            <div class="project-info">
                                <h3><?php echo htmlspecialchars(ucwords(strtolower($folder))); ?></h3>
                            </div>
                        </div>
                    </a>
                </div>

            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
