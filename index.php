<?php
$host = 'localhost';
$user = 'root';
$password = 'root';
$dbname = 'maturita';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Chyba připojení k databázi: " . $e->getMessage());
}
?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // ⚠️ CO ZMĚNIT PODLE ZADÁNÍ: Hodnoty v $_POST['...'] musí PŘESNĚ odpovídat tomu, co máš v index.php u inputů v atributu name="...".
    // Pokud HTML formulář bude mít name="telefon", tady MUSÍ být $_POST['telefon'].
    $jmeno = htmlspecialchars($_POST['jmeno']);
    $email = htmlspecialchars($_POST['email']);
    $game = htmlspecialchars($_POST['game']);
    $zprava = htmlspecialchars($_POST['zprava']);

    // ⚠️ CO ZMĚNIT PODLE ZADÁNÍ: Pokud přidáš další povinné pole (třeba telefon), přidej ho sem do kontroly: || empty($telefon)
    if(empty($jmeno) || empty($email) || empty($game)) {
        header("Location: index.php?status=chyba");
        exit;
    }

    // ⚠️ CO ZMĚNIT PODLE ZADÁNÍ: 
    // 1. Název tabulky (hodnoceni)
    // 2. Názvy sloupců (jmeno, email...) - musí sedět s tím, co jsi vytvořil v phpMyAdminu!
    // 3. Počet otazníků (?) musí odpovídat počtu sloupců, kam ukládáš!
    $sql = "INSERT INTO hodnoceni (jmeno, email, game, zprava) VALUES (?, ?, ?, ?)";
    
    try {
        $stmt = $pdo->prepare($sql);
        // ⚠️ CO ZMĚNIT PODLE ZADÁNÍ: Proměnné musí být ve stejném pořadí jako sloupce v INSERT INTO o řádek výše!
        $stmt->execute([$jmeno, $email, $game, $zprava]);
        
        header("Location: index.php?status=uspech");
        exit;

    } catch(PDOException $e) {
        header("Location: index.php?status=db_chyba");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link rel="stylesheet" href="style/style.css">
    <script src="script/script.js" defer></script>
</head>
<body>
    <header>
        <div class="wrapper">
            <div class="wrapper-logo">
                <img src="img/logo.svg" alt="">
            </div>
            <div class="wrapper-hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>         
        <nav>
            <a href="#">Home page</a>
            <a href="#">Login</a>
            <a href="#">Register</a>
        </nav>
    </header>
    <main>
        <section class="hero">
            <div class="wrapper">
                <h1>Novák - Zednická práce</h1>
                
                <p>
                    Zjistěte co nabízíme za služby a ozvěte se.
                </p>

                <div class="wrapper-buttons">
                    <a href="#" class="button">Podívejte se na projekty</a>
                    <a href="#" class="button ghost">Více info</a>
                </div>

                </div>
            </div>
        </section>
        <section class="services">
            <div class="row">
                <div class="column">
                    <div class="card">
                        <img src="img/karta_1.jpg" alt="Avatar" style="width:100%">
                        <div class="container">
                            <h4><b>#####</b></h4>
                            <p>*****</p>
                        </div>
                    </div>
                </div>
                <div class="column">
                    <div class="card">
                        <img src="img/karta_2.webp" alt="Avatar" style="width:100%">
                        <div class="container">
                            <h4><b>#####</b></h4>
                            <p>*****</p>
                        </div>
                    </div>
                </div>
                <div class="column">
                    <div class="card">
                        <img src="img/karta_3.jpg" alt="Avatar" style="width:100%">
                        <div class="container">
                            <h4><b>#####</b></h4>
                            <p>*****</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="skills">

        </section>
        <section class="our-work">
            <h2>Ukázka naší práce</h2>
            <div class="carousel-container">
                <div class="carousel-slide active">
                    <img src="img/Zednicke_prace_1.jpg" alt="Obrázek 1">
                    <div class="overlay">Popisek k obrázku 1</div>
                </div>
                <div class="carousel-slide">
                    <img src="img/Zednicke_prace_2.jpg" alt="Obrázek 2">
                    <div class="overlay">Popisek k obrázku 2</div>
                </div>
                <div class="carousel-slide">
                    <img src="img/Zednicke_prace_3.jpg" alt="Obrázek 3">
                    <div class="overlay">Popisek k obrázku 3</div>
                </div>
                <button class="carousel-btn prev" onclick="posunSlide(-1)">&#10094;</button>
                <button class="carousel-btn next" onclick="posunSlide(1)">&#10095;</button>
            </div>
        </section>

        <section id="recenze" class="form-container">
            <h2>Zanechte nám recenzi</h2>

            <?php
            if (isset($_GET['status'])) {
                if ($_GET['status'] == 'uspech') echo "<div class='alert alert-success'>Recenze uložena!</div>";
                elseif ($_GET['status'] == 'chyba') echo "<div class='alert alert-error'>Vyplňte všechna povinná pole!</div>";
            }
            ?>
        </section>
        <section id="recenze" class="form-container">
            <form method="POST" action="">
                <div class="side-by-side">
                    <div class="form-group">
                        <label for="jmeno">Jméno *</label>
                        <input type="text" id="jmeno" name="jmeno" required>
                    </div>
                    <div class="form-group">
                        <label for="email">E-mail *</label>
                        <input type="email" id="email" name="email">
                    </div>
                </div>
                <div class="form-group">
                    <label for="game">Problém *</label>
                    <input type="text" id="game" name="game">
                </div>

                <div class="form-group">
                    <label for="zprava">Popis</label>
                    <textarea id="zprava" name="zprava" rows="4"></textarea>
                </div>

                <div class="button-group">
                    <button type="delete" class="btn-alt-danger">Vymazat</button>
                    <button type="submit" name="odeslat" class="btn-primary">Odeslat</button>
                </div>
            </form>
        </div>

        <div class="reviews-section">
            <h2>Předchozí hodnocení</h2>
            <div class="reviews-grid">
                <?php
                // ⚠️ CO ZMĚNIT PODLE ZADÁNÍ: Název tabulky "hodnoceni" musí sedět s databází!
                $dotaz = $pdo->query("SELECT * FROM hodnoceni ORDER BY datum_vytvoreni DESC");
                $recenze = $dotaz->fetchAll(PDO::FETCH_ASSOC);

                if ($recenze) {
                    foreach ($recenze as $r) {
                        $datum = date('d. m. Y', strtotime($r['datum_vytvoreni']));
                        
                        echo "<div class='review-card'>";
                            // ⚠️ CO ZMĚNIT PODLE ZADÁNÍ: Názvy $r['jmeno'] atd. MUSÍ PŘESNĚ sedět s názvy sloupců v databázi!
                            echo "<h3>" . htmlspecialchars($r['jmeno']) . "</h3>";
                            echo "<p>" . nl2br(htmlspecialchars($r['game'])) . "</p>";
                            echo "<p>" . nl2br(htmlspecialchars($r['zprava'])) . "</p>";
                            echo "<small>" . $datum . "</small>";
                        echo "</div>";
                    }
                } else {
                    echo "<p>Zatím tu nic není.</p>";
                }
                ?>
            </div>
        </div>
        </section>
        <section class="cta">
            
        </section>
    </main>
    <footer>
        <div class="footer-content">
            <div class="footer-section links">
                <h2>Rychlé odkazy</h2>
                <ul>
                    <li><a href="#">Domů</a></li>
                    <li><a href="#">Novinky</a></li>
                    <li><a href="#">Návody</a></li>
                    <li><a href="#">Fórum</a></li>
                </ul>
            </div>

            <div class="footer-section contact">
                <h2>Kontakt</h2>
                <p>Email: novak@seznam.cz</p>
                <p>Tel: +420 123 456 789</p>
                <p>Adresa: Vejprnická 663/56, 318 00 Plzeň 3 - Skvrňany, Česko</p>

            </div>

            <div class="footer-section about">
                <h2>Sociální sítě</h2>
                <div class="socials">
                    <a href="https://www.facebook.com/">FB</a>
                    <a href="https://www.instagram.com/">IG</a>
                    <a href="https://www.youtube.com/">YT</a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            &copy; Novák - Zednické práce
        </div>
    </footer>
</body>
</html>