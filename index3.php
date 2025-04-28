<?php include 'php/link3.php';

$nickname = $_SESSION['nickname'] ?? '';
$picture = $_SESSION['picture'] ?? '';

?>

<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset='utf-8'>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Kanit:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Playwrite+BE+VLG:wght@100..400&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>Il Dono Coop</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' type='text/css' media='screen' href='css/style2.css'>
    <link rel='stylesheet' type='text/css' media='screen' href='css/navbar.css'>
    <link rel='stylesheet' type='text/css' media='screen' href='css/footer.css'>

    <link rel='stylesheet' type='text/css' media='screen' href='css/styleDropdown.css'>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Parkinsans:wght@300..800&display=swap" rel="stylesheet">
    <link rel="icon" href="img/community-logo-design-free-vector-removebg-preview_enhanced.png" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">

</head>

<body>
    <!-- NAVBAR -->
    <header>

        <div class="navbar">
            <img id="logo" src="img/logodono2.png" onclick="window.location.href='index2.html'">
            <div class="nav-right">

                <div class="profile">
                    <div>
                        <?php echo htmlspecialchars($nickname); ?>
                    </div>
                    <div id="picture">
                        <img src="<?php echo htmlspecialchars($picture); ?>" alt="" onclick="window.location.href='dashboard.php'">
                    </div>

                </div>




                <div class="social"><a href="http://www.facebook.com/coopsociale.ildono"><img src="img/facebook.png"
                            style="background-color: white;" alt="" height="50px" width="50px"></a></div>



            </div>
        </div>
        <div class="separator">&nbsp;</div>
        <div class="main">

            <div class="nav">
                <div class="buttons">

                    <div class="button dropdown dropdown-4">
                        <div>
                            <li class="dropdown dropdown-4">
                                CHI SIAMO
                                <ul class="dropdown_menu dropdown_menu-4">
                                    <li class="dropdown_item-1">LAVORA CON NOI</li>


                                </ul>
                            </li>
                        </div> <img src="img/Arrow-down.svg" height="15px" width="15px" alt="">


                    </div>


                    <div class="button" onclick="window.location.href='partners.html'">DONA IL TUO 5 PER MILLE</div>


                    <div class="button" onclick="window.location.href='partners.html'">PARTNERS</div>
                    <div class="button" onclick="window.location.href='partners.html'">CONTATTI</div>
                    <div class="button dropdown dropdown-4">
                        <div>
                            <li class="dropdown dropdown-4">
                                I NOSTRI SERVIZI
                                <ul class="dropdown_menu dropdown_menu-4">
                                    <li class="dropdown_item-1" onclick="window.location.href='partners.html'">PORTA
                                        SOCIALE</li>
                                    <li class="dropdown_item-2" onclick="window.location.href='partners.html'">SPORTELLO
                                        IMMIGRATI</li>
                                    <li class="dropdown_item-3" onclick="window.location.href='partners.html'">SPORTELLO
                                        BADANTI</li>
                                    <li class="dropdown_item-4" onclick="window.location.href='partners.html'">SERVIZI
                                        SOCIO-EDUCATIVI PRIMA INFANZIA</li>


                                </ul>
                            </li>




                        </div> <img src="img/Arrow-down.svg" height="15px" width="15px" alt="">
                    </div>

                </div>

            </div>
        </div>

    </header>


    <!-- NAVBAR -->
    <div id="carouselExampleAutoplaying" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="img/slide1_enhanced.jpg" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
                <img src="img/slide2.jpg" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
                <img src="img/slide3.jpg" class="d-block w-100" alt="...">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying"
            data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying"
            data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    </div>
    <div class="main-b">
        <div class="card"><img src="img/psbox.jpg" alt="">
            <div class="text">
                <p>Porta Sociale</p>Il servizio “Porta Sociale- Punto di Primo accesso e orientamento all’interno delle
                istituzioni” intende facilitare l’accesso ai servizi con risposte individualizzate e personalizzate,
                al fine di garantire la presa in carico globale del cittadino.
            </div>
        </div>
        <div class="card"><img src="img/blueprint.png" alt="">
            <div class="text">
                <p>Gioco d'azzardo</p>STAI GIOCANDO O TI STANNO GIOCANDO? Lo sportello GAP si occupa di combattere
                combattere il gioco d'azzardo patologico mettendo a disposizione del giocatore e delle loro famiglie un
                team di esperti come educatori, psicologi assistenti sociali con formazione specifica sul tema
            </div>
        </div>
        <div class="card"><img src="img/docs.png" alt="">
            <div class="text">
                <p>Servizi socio educativi prima infanzia</p>I Servizi socio-educativi per la prima infanzia offrono un
                ambiente accogliente e stimolante per bambini da 0 a 6 anni, favorendo il loro sviluppo cognitivo,
                emotivo e sociale. Attraverso attività educative e ludiche, supportiamo il benessere del bambino e
                offriamo alle famiglie un aiuto concreto nella conciliazione tra vita lavorativa e familiare.
            </div>
        </div>
    </div>

    <div class="main-c">
        <div class="post">
            <p>POST RECENTI</p>
        </div>
    </div>



</body>
<footer>
    <div>© Il Dono Cooperativa Sociale</div>
    <div><img src="img/phone-removebg-preview.png" width="50px" height="30px" alt="">+39 0774 436061</div>
    <div>Email : ildonocoop@tiscali.it</div>
</footer>

</html>