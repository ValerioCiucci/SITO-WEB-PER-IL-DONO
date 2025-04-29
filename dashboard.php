<?php include 'php/link3.php';

$nickname = $_SESSION['nickname'] ?? '';
$picture = $_SESSION['picture'] ?? '';
$name = $_SESSION['name'] ?? '';
$surname = $_SESSION['surname'] ?? '';
$date = $_SESSION['date'] ?? '';
$gender = $_SESSION['gender'] ?? '';

?>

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
    <link rel='stylesheet' type='text/css' media='screen' href='css/footer.css'>

    <link rel='stylesheet' type='text/css' media='screen' href='css/styleDropdown.css'>
    <link rel='stylesheet' type='text/css' media='screen' href='css/dashboard.css'>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Parkinsans:wght@300..800&display=swap" rel="stylesheet">
    <link rel="icon" href="img/community-logo-design-free-vector-removebg-preview_enhanced.png" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
    <script src="js/dashboard.js"></script>


</head>




<div class="dashboard">
    <div class="menu">
        <div class="logo">
            <img src="img/logodono2.png" alt="" onclick="window.location.href='index2.html'" height="100px"
                width="100px">
        </div>
        <div class="button">Informazioni personali</div>
        <div class="button">Visualizza cedolini</div>
        <div class="button">Impostazioni</div>
    </div>
    <div class="page" pid="1">
        <div class="info">
            <div class="title">

                <div>
                    <p>Informazioni di base</p>
                </div> <img src="img/pencil.png" alt="" id='edit' width="40px" height="40px" style="border-radius:50%;border: 1px solid black; padding:5px">

            </div>



            <div>Nome: <?php echo $name ?></div>
            <div>Cognome: <?php echo $surname ?></div>
            <div>Data di nascita: <?php echo $date ?></div>
            <div>Genere: <?php echo $gender ?></div>

            <div><img src="<?php echo $picture ?>" alt="" width="100px" height="100px" style="border-radius:50%;margin-top:20px"></div>

        </div>
        <div class="info">
        <div class="title">

<div>
    <p>Dati di accesso</p>
</div> <img src="img/pencil.png" alt="" id='edit' width="40px" height="40px" style="border-radius:50%;border: 1px solid black; padding:5px">

</div>

            <div>Email: <?php echo $nickname ?></div>
            <div>Password: •••••••••••••••</div>
        </div>


    </div>
</div>


<footer>
    <div>© Il Dono Cooperativa Sociale</div>
    <div><img src="img/phone-removebg-preview.png" width="50px" height="30px" alt="">+39 0774 436061</div>
    <div>Email : ildonocoop@tiscali.it</div>
</footer>