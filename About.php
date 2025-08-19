<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://unpkg.com/bs-brain@2.0.4/components/navbars/navbar-1/assets/css/navbar-1.css">
</head>

<body>

     
   




    <header role="banner" id="header" class="bg-white shadow-sm position-sticky top-0 z-3">
        <!-- Navbar 1 - Bootstrap Brain Component -->
        <nav class="navbar navbar-expand-md bg-light bsb-navbar bsb-navbar-hover bsb-navbar-caret">
            <div class="container">
                <a class="navbar-brand" href="index.html">
                    <img src="./assets/img/bsb-logo.svg" alt="BootstrapBrain Logo" width="135" height="44">
                </a>
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="offcanvas"
                    data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                        class="bi bi-list" viewBox="0 0 16 16">
                        <path fill-rule="evenodd"
                            d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5z" />
                    </svg>
                </button>
                <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar"
                    aria-labelledby="offcanvasNavbarLabel">
                    <div class="offcanvas-header">
                        <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Menu</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body">
                        <ul class="navbar-nav justify-content-end flex-grow-1">
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="#!">Home</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#!" id="accountDropdown" role="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">Account</a>
                                <ul class="dropdown-menu border-0 shadow bsb-zoomIn" aria-labelledby="accountDropdown">
                                    <li><a class="dropdown-item" href="#!">Log in</a></li>
                                    <li><a class="dropdown-item" href="#!">Lost Password?</a></li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li><a class="dropdown-item" href="#!">Sign up</a></li>
                                </ul>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#!" id="servicesDropdown" role="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">Services</a>
                                <ul class="dropdown-menu border-0 shadow bsb-zoomIn" aria-labelledby="servicesDropdown">
                                    <li><a class="dropdown-item" href="#!">Writing</a></li>
                                    <li><a class="dropdown-item" href="#!">SEO</a></li>
                                    <li><a class="dropdown-item" href="#!">Web Design</a></li>
                                    <li><a class="dropdown-item" href="#!">App Development</a></li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#!">About</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#!">Contact</a>
                            </li>
                            <li class="nav-item dropdown has-megamenu" role="none">
                                <a class="nav-link dropdown-toggle dropdownMegamenu" role="menuitem" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                                  Products & Services 
                                </a>
                                <div class="dropdown-menu megamenu rounded-top-0 shadow bsb-zoomIn" role="menu">
                                  <div class="container-fluid container-lg py-lg-4">
                                    <div class="row">
                                      <div class="col-12 col-lg-3 d-none d-lg-block g-0 g-lg-3">
                                        <p class="h5 mb-2">Products & Services </p>
                                        <p>We offer you different products that will serve your day-to-day needs.</p>
                                      </div>
                                      <div class="col-12 col-lg-3 g-0 g-lg-3">
                                        <p class="d-none d-lg-block h6 mb-3">PRODUCTS</p>
                                        <ul class="list-unstyled" role="menu">
                                          <li class="nav-item" role="none">
                                            <a href="#" role="menuitem" target="_self" class="nav-link px-lg-0 py-lg-1">
                                              Credit Cards
                                            </a>
                                          </li>
                                          <li class="nav-item" role="none">
                                            <a href="#" role="menuitem" target="_self" class="nav-link px-lg-0 py-lg-1">
                                              Accounts
                                            </a>
                                          </li>
                                          <li class="nav-item" role="none">
                                            <a href="#" role="menuitem" target="_self" class="nav-link px-lg-0 py-lg-1">
                                              Loans
                                            </a>
                                          </li>
                                          <li class="nav-item" role="none">
                                            <a href="#" role="menuitem" target="_self" class="nav-link px-lg-0 py-lg-1">
                                              Investments
                                            </a>
                                          </li>
                                          <li class="nav-item" role="none">
                                            <a href="#" role="menuitem" target="_self" class="nav-link px-lg-0 py-lg-1">
                                              Insurance
                                            </a>
                                          </li>
                                          <li class="nav-item" role="none">
                                            <a href="#" role="menuitem" target="_self" class="nav-link px-lg-0 py-lg-1">
                                              Digital Wallet
                                            </a>
                                          </li>
                                        </ul>
                                      </div>
                                      <div class="col-12 col-lg-3 g-0 g-lg-3">
                                        <p class="d-none d-lg-block h6 mb-3">SERVICES</p>
                                        <ul class="list-unstyled" role="menu">
                                          <li class="nav-item" role="none">
                                            <a href="#" role="menuitem" target="_self" class="nav-link px-lg-0 py-lg-1">
                                              Financial Education
                                            </a>
                                          </li>
                                          <li class="nav-item" role="none">
                                            <a href="#" role="menuitem" target="_self" class="nav-link px-lg-0 py-lg-1">
                                              Purchase of foreign currency
                                            </a>
                                          </li>
                                          <li class="nav-item" role="none">
                                            <a href="#" role="menuitem" target="_self" class="nav-link px-lg-0 py-lg-1">
                                              Request your appointment
                                            </a>
                                          </li>
                                        </ul>
                                      </div>
                                      <div class="col-12 col-lg-3 d-none d-lg-block g-0 g-lg-3">
                                        <article class="card w-100 bg-secondary-soft">
                                          <div class="card-body d-flex flex-column">
                                            <picture class="mb-3 d-flex">
                                              <source srcset="https://cdn.modyo.cloud/uploads/c1ba2c98-6124-4f0e-b569-c603f6ab1dd1/original/hiveboxx-deX-KChuboY-unsplash.jpg" media="(orientation: portrait)">
                                              <img class="w-100 object-fit-cover rounded-1" src="https://cdn.modyo.cloud/uploads/c1ba2c98-6124-4f0e-b569-c603f6ab1dd1/original/hiveboxx-deX-KChuboY-unsplash.jpg" alt="Mortage Loan">
                                            </picture>
                                            <h6 class="mb-2">Mortage Loan</h6>
                                            <p class="mb-2 text-gray-500">We understand that each person has financial needs, get the money you need to cover personal expenses...</p>
                                            <div class="text-end mt-auto">
                                              <a href="#" class="btn btn-secondary stretched-link">
                                                Learn more
                                                <i class="d-icon bi bi-arrow-right" style="--bs-icon-component-size: 1.5rem; --bs-icon-component-loading-duration: 1.8s; --bs-icon-component-padding: 0;"></i>
                                              </a>
                                            </div>
                                          </div>          
                                        </article>
                                      </div>
                                    </div>
                                  </div>
                                </div> <!-- dropdown-mega-menu.// -->
                              </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
    </header>

        <style>
            .megamenu-backdrop {
                --bs-backdrop-zindex: 1050;
                --bs-backdrop-bg: var(--bs-gray-900-rgb);
                --bs-backdrop-opacity: 0.3;
                position: fixed;
                top: 0;
                left: 0;
                z-index: var(--bs-backdrop-zindex);
                width: 100vw;
                height: 100vh;
                background-color: rgba(var(--bs-backdrop-bg), var(--bs-backdrop-opacity));
            }
    
            body.openMegamenu {
                overflow: hidden;
            }
    
            .megamenu a.nav-link {
                color: RGBA(var(--bs-secondary-rgb), var(--bs-link-opacity, 1));
                -webkit-text-decoration-color: RGBA(var(--bs-secondary-rgb), var(--bs-link-underline-opacity, 1));
                text-decoration-color: RGBA(var(--bs-secondary-rgb), var(--bs-link-underline-opacity, 1))
            }
    
            .megamenu a.nav-link:hover {
                color: RGBA(var(--bs-secondary-900-rgb), var(--bs-link-opacity, 1));
                -webkit-text-decoration-color: RGBA(var(--bs-secondary-900-rgb), var(--bs-link-underline-opacity, 1));
                text-decoration-color: RGBA(var(--bs-secondary-900-rgb), var(--bs-link-underline-opacity, 1))
            }
    
            .openMegamenu header {
                z-index: 1051 !important;
            }
    
            /* ============ desktop view ============ */
            @media all and (min-width: 992px) {
                header .navbar {
                    position: inherit;
                }
    
                .navbar .has-megamenu {
                    position: static !important;
                }
    
                .navbar .megamenu {
                    left: 0;
                    right: 0;
                    width: 100%;
                    margin-top: 0;
                }
            }
    
            /* ============ desktop view .end// ============ */
            /* ============ mobile view ============ */
            @media(max-width: 991px) {
                #menu_panel .offcanvas-body .dropdown-menu {
                    position: relative !important;
                    transform: none !important;
                }
    
                #menu_panel .nav-item {
                    padding: 1rem 0.5rem;
                    border-bottom: 1px solid rgb(var(--bs-light-rgb)) !important;
                }
    
                #menu_panel .dropdown-menu .nav-item {
                    border-bottom: none !important;
                    padding: 0.5rem 0.5rem;
                }
    
                #menu_panel .dropdown-menu.megamenu {
                    box-shadow: none;
                    padding: 0;
                }
            }
    
            /* ============ mobile view .end// ============ */
        </style>

</body>

</html>