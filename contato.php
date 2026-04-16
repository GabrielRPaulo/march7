<?php $pageTitle = 'Contato | MARCH7'; ?>
<?php include 'includes/header.php'; ?>

<!-- Page Header -->
<section class="section-padding" style="background-color: var(--text-graphite); color: var(--white); padding-top: 150px;">
    <div class="container text-center reveal-up">
        <span class="section-label" style="color: var(--gray-300);">Fale Conosco</span>
        <h2 class="section-title" style="color: var(--white);">Contato</h2>
        <p class="mt-3" style="color: var(--gray-300); font-size: 1.1rem;">Tem um projeto em mente? Entre em contato e vamos conversar.</p>
    </div>
</section>

<!-- Contact Section -->
<section class="section-padding bg-light-section">
    <div class="container">
        <!-- Mapa do Google -->
        <div class="row mb-5 reveal-up">
            <div class="col-12">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3981.2845663715367!2d-44.29828468524021!3d-2.515222098256569!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x7f68c74f514bf25%3A0xe545c8b556b60ad2!2sAv.%20Daniel%20de%20La%20Touche%2C%20S%C3%A3o%20Lu%C3%ADs%20-%20MA!5e0!3m2!1spt-BR!2sbr!4v1714083515432!5m2!1spt-BR!2sbr" width="100%" height="500" style="border:0; border-radius: 4px; filter: grayscale(0.5);" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>

        <div class="row g-5 align-items-center">
            <!-- Contact Info -->
            <div class="col-lg-5 mb-5 mb-lg-0 reveal-up" style="transition-delay: 0.2s;">
                <h3 class="mb-5" style="font-family: var(--font-heading); font-size: 2.5rem; color: var(--primary-blue);">Conecte-se<br>conosco</h3>
                
                <p class="mb-2" style="font-family: var(--font-heading); font-size: 1.2rem; font-weight: 600;">Endereço</p>
                <p class="mb-4" style="color: var(--gray-500); font-size: 1.1rem;">Av. Daniel de La Touche, 01<br>São Luís, Maranhão.</p>
                
                <p class="mb-2" style="font-family: var(--font-heading); font-size: 1.2rem; font-weight: 600;">Telefone / WhatsApp</p>
                <p class="mb-4" style="color: var(--gray-500); font-size: 1.1rem;">(98) 98123-6885</p>

                <p class="mb-2" style="font-family: var(--font-heading); font-size: 1.2rem; font-weight: 600;">E-mail e Redes Sociais</p>
                <p class="mb-1" style="color: var(--gray-500); font-size: 1.1rem;">march7.br@gmail.com</p>
                <p style="color: var(--gray-500); font-size: 1.1rem;">@march7.br</p>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-6 offset-lg-1 reveal-up" style="transition-delay: 0.3s;">
                <form class="p-5" style="background-color: var(--white); border-radius: 4px; box-shadow: 0 10px 40px rgba(0,0,0,0.03);">
                    <h4 class="mb-4" style="font-weight: 400;">Envie uma Mensagem</h4>
                    <div class="form-floating-custom">
                        <input type="text" placeholder="Seu Nome" required>
                    </div>
                    <div class="form-floating-custom">
                        <input type="email" placeholder="O seu E-mail" required>
                    </div>
                    <div class="form-floating-custom">
                        <input type="tel" placeholder="Telefone">
                    </div>
                    <div class="form-floating-custom">
                        <input type="text" placeholder="Assunto do Contato">
                    </div>
                    <div class="form-floating-custom mb-4">
                        <textarea rows="5" placeholder="Sua Mensagem..." required></textarea>
                    </div>
                    <button type="submit" class="btn-primary-custom w-100 border-0 mt-3">Enviar Mensagem</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
