<?php
session_start();
$error = $_SESSION['error'] ?? [];
$success = $_SESSION['success'] ?? '';
$code = $_SESSION['code'] ?? [];
unset($_SESSION['error'], $_SESSION['success'], $_SESSION['code']);


?>

<!DOCTYPE html>
<html>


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
    <link rel='stylesheet' type='text/css' media='screen' href='css/login.css'>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Parkinsans:wght@300..800&display=swap" rel="stylesheet">
    <link rel="icon" href="img/community-logo-design-free-vector-removebg-preview_enhanced.png" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
</head>



<!-- NAVBAR -->
<header>

    <div class="navbar">
        <img id="logo" src="img/logodono2.png" onclick="window.location.href='index2.html'">
        <div class="nav-right">
            <div class="button green " onclick="window.location.href='login.php'">ACCEDI</div>
            <div class="button green" onclick="window.location.href='registrazione.php'">REGISTRATI</div>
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

</header>


<!-- NAVBAR -->


<body>


    <div class="mregister">
        <div class="mr1">&nbsp;
        </div>
        <div class="mr2">

            <div class="wrapper">
                <div class="title">
                    <img src="img/community-logo-design-free-vector-removebg-preview_enhanced.png" width="30%">
                </div>

                <?php if (!empty($error)): ?>
                    <div class="errors">
                        <?php foreach ($error as $index => $err): ?>

                            <div class="error-message" pid="<?php echo htmlspecialchars($code[$index] ?? ''); ?>">
                                <?php echo htmlspecialchars($err); ?>
                            </div>

                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>


                <?php if (!empty($success)): ?>
                    <div class="success-message">
                        <?php echo htmlspecialchars($success); ?>
                    </div>
                <?php endif; ?>

                <form action="php/link.php" method="POST">
                    <div class="field">
                        <input type="text" name="name" required>
                        <label>Nome</label>
                    </div>
                    <div class="field">
                        <input type="text" name="surname" required>
                        <label>Cognome</label>
                    </div>
                    <div class="field" onclick="document.getElementById('birthdate').focus()">
                        <input id="birthdate" type="text" name="date" required onfocus="(this.type='date')"
                            onblur="(this.type='text')">
                        <label>Data di nascita</label>
                    </div>
                    <div class="field">
                        <select name="gender" required>
                            <option value=""></option>
                            <option value="uomo">Uomo</option>
                            <option value="donna">Donna</option>
                            <option value="altro">Altro</option>
                            <option value="pnd">Preferisco non dirlo</option>
                        </select>
                        <label>Genere</label>
                    </div>

                    <div class="field">
                        <input type="text" name="email" required>
                        <label>Email</label>
                    </div>
                    <div class="field">
                        <input type="password" name="password" required>
                        <label>Password</label>
                        <span class="toggle-password">
                            <img src="img/eye-svgrepo-com.svg" alt="Mostra/Nascondi password">
                        </span>



                    </div>


                    <div class="content">
                        
                        <div class="pass-link">

                        </div>
                        <div>
                            <input type="checkbox" name="accetto" value="no" required>
                            <span>Accetto i termini delle condizioni</span>
                        </div>
                    </div>
                    <div class="field">
                        <input type="submit" value="REGISTRATI">
                    </div>
                    <div class="signup-link">
                        Sei già registrato? <a href="login.php">Accedi</a>
                    </div>
                </form>
            </div>

        </div>

    </div>

</body>
<footer>
    <div>© Il Dono Cooperativa Sociale</div>
    <div><img src="img/phone-removebg-preview.png" width="50px" height="30px" alt="">+39 0774 436061</div>
    <div>Email : ildonocoop@tiscali.it</div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.js"></script>

<script src='js/script.js'></script>

</html>