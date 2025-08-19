<?php
session_start();
$message = ""; // Variable pour afficher les messages d'erreur
require "connexion.php";

if (isset($_POST["username"]) && isset($_POST["password"])) {
    try {
        $req = "SELECT * FROM user WHERE username = ?";
        $pdostat = $pdo->prepare($req);
        $pdostat->execute([$_POST["username"]]);

        if ($utilisateur = $pdostat->fetch()) {
            if ($utilisateur['password'] === $_POST["password"]) {
                $_SESSION["username"] = $utilisateur["username"];
                $_SESSION["role"] = $utilisateur["role"]; 
                $_SESSION["active_user"] = $utilisateur["username"];  
                $_SESSION["id_active_user"] = $utilisateur["idUser"];  
                if ($utilisateur["role"] === "admin") {
                    header("Location: index.php");
                } else {
                    header("Location: Resturant.php");
                }
                exit();
            } else {
                $message = "Mot de passe incorrect.";
            }
        } else {
            $message = "Utilisateur introuvable.";
        }
    } catch (Exception $e) {
        $message = "Erreur : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        * {
            padding: 0px;
            margin: 0px;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        body {
            background-color: #beb49562;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
            background-attachment: fixed;
        }
        .warper {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: transparent;
        }
        .login-box {
            position: relative;
            width: 450px;
            backdrop-filter: blur(3px);
            border: 2px solid #a0784d;
            border-radius: 15px;
            padding: 7.5em 2.5em 4em 2.5em;
            color: #835f3e;
            box-shadow: 0px 0px 10px 2px rgba(0, 0, 0, 0.3);
            background-color: rgba(255, 255, 255, 0.85);
        }
        .login-header {
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #7a652d6d;
            width: 140px;
            height: 70px;
            border-radius: 0 0 20px 20px;
        }
        .login-header span {
            font-size: 30px;
            color: #835f3e;
        }
        .input-box {
            position: relative;
            display: flex;
            flex-direction: column;
            margin: 20px 0;
        }
        .input-field {
            width: 100%;
            height: 55px;
            font-size: 16px;
            background: transparent;
            color: black;
            padding-inline: 20px 50px;
            border: 2px solid #835f3e;
            border-radius: 30px;
            outline: none;
        }
        .label {
            position: absolute;
            top: 15px;
            left: 20px;
            transition: 0.2s;
            color: #835f3e;
        }
        .input-field:focus ~ .label,
        .input-field:valid ~ .label {
            position: absolute;
            top: -10px;
            left: 20px;
            font-size: 14px;
            background-color: #835f3e;
            border-radius: 30px;
            color: #000000;
            padding: 0 10px;
        }
        .forget a {
            font-weight: 500;
            text-decoration: none;
            color: #8b7039cd;
            margin-left: 180px;
        }
        .forget a:hover {
            text-decoration: underline;
            color: rgb(56, 39, 0);
        }
        .input-submit {
            width: 100%;
            height: 50px;
            color: #000000;
            background-color: #835f3e;
            font-size: 16px;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            transition: 0.3s;
        }
        .input-submit:hover {
            background-color: #81704cb2;
        }
        .registre {
            text-align: center;
        }
        .registre a {
            font-weight: 500;
            text-decoration: none;
            color: #835f3e;
        }
        .registre a:hover {
            text-decoration: underline;
            color: #81704cb2;
        }
        .msg {
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="warper">
        <div class="login-box">
            <div class="login-header">
                <span>Connexion</span>
            </div>
            <form method="post">
                <div class="input-box">
                    <input type="text" id="username" name="username" class="input-field" required />
                    <label class="label">Nom d'utilisateur</label>
                </div>
                <div class="input-box">
                    <input type="password" id="password" name="password" class="input-field" required />
                    <label class="label">Mot de passe</label>
                </div>
                <div class="remember-forget">
                    <div class="forget"><a href="#">Mot de passe oublié?</a></div>
                </div>
                <button type="submit" class="input-submit">Se connecter</button>
                <div class="registre">
                    <p>Pas encore membre ? <a href="inscrire.php">S'inscrire</a></p>
                </div>
                <!-- La fonction htmlspecialchars convertit les caractères spéciaux en entités HTML pour éviter les problèmes d’interprétation dans le navigateur. -->

                <div><p class="msg"><?php echo htmlspecialchars($message); ?></p></div>
            </form>
        </div>
    </div>
</body>
</html>
