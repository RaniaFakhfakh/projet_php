<?php
$message = "";
require "connexion.php";

if (isset($_POST["username"]) && isset($_POST["password"]) && isset($_POST["email"])) {
    try {
        $req2 = "SELECT * FROM user WHERE username = ? OR email = ?";
        $res = $pdo->prepare($req2);
        $res->execute([$_POST['username'], $_POST['email']]);

        if ($res->fetch()) {
            $message = "Nom d'utilisateur ou email déjà utilisé!";
        } else {
            $role = isset($_POST['role']) && !empty($_POST['role']) ? $_POST['role'] : 'client';

            $req1 = "INSERT INTO user (username, password, email, role) VALUES (?, ?, ?, ?)";
            $pdostat = $pdo->prepare($req1);
            $pdostat->execute([
                $_POST["username"], 
                $_POST["password"], 
                $_POST["email"], 
                $role
            ]);

            header("Location: login.php");
            exit();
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
    <title>Inscription</title>
    <style>
        /* Styles personnalisés */
        * {
            padding: 0px;
            margin: 0px;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        :root {
            --primary-color: #c6c3c3;
            --second-color: #ffffff;
            --black-color: #000000;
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
        .msg {
            color: red;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="warper">
        <div class="login-box">
            <div class="login-header">
                <span>Inscription</span>
            </div>
            <form method="post">
                <div class="input-box">
                    <input type="text" id="user" name="username" class="input-field" required />
                    <label class="label">Nom d'utilisateur</label>
                </div>
                <div class="input-box">
                    <input type="email" name="email" class="input-field" required />
                    <label class="label">Email</label>
                </div>
                <div class="input-box">
                    <input type="password" name="password" class="input-field" required />
                    <label class="label">Mot de passe</label>
                </div>
                <div class="input-box">
                    <input type="text" name="role" class="input-field" placeholder="admin ou client (optionnel)" />
                    <label class="label">Rôle (optionnel)</label>
                </div>
                <button type="submit" class="input-submit">S'inscrire</button>
                <div class="text-center">
                    <p>Déjà membre? <a href="login.php">Se connecter</a></p>
                    <div><p class="msg"><?php echo htmlspecialchars($message); ?></p></div>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
