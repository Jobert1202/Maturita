<?php
require 'db.php';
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