<nav class="navbar navbar-expand-lg fixed-top navbar-dark bg-dark" aria-label="Main navigation">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">rvioMKT</a>
        <button class="navbar-toggler p-0 border-0" type="button" id="navbarSideCollapse" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="navbar-collapse offcanvas-collapse" id="navbarsExampleDefault">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="#">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= url(); ?>">Início</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">Sobre</a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="<?= url("about-us"); ?>">Sobre Nós</a>
                        </li>
                        <li class="nav-item">
                            <a class="dropdown-item" href="<?= url("cookies-policies"); ?>">Políticas de Cookies</a>
                        </li>
                        <li class="nav-item">
                            <a class="dropdown-item" href="<?= url("privacy-policies"); ?>">Políticas de Privacidade</a>
                        </li>
                        <li class="nav-item">
                            <a class="dropdown-item" href="<?= url("service-terms"); ?>">Termos do Serviço</a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= url("contact"); ?>">Contato</a>
                </li>
            </ul>

        </div>
    </div>
</nav>
