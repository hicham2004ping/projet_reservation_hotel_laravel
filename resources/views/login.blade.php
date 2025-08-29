<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .container {
            text-align: center;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
            width: 90%;
            max-width: 400px;
        }

        h3 {
            font-size: 2rem;
            margin-bottom: 20px;
            color: #fff;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 20px;
            color: #ccc;
        }

        input[type="email"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 20px;
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 5px;
            font-size: 1rem;
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
            transition: border-color 0.3s ease, background-color 0.3s ease;
        }

        input[type="email"]::placeholder, input[type="password"]::placeholder {
            color: #eee;
        }

        input[type="email"]:focus, input[type="password"]:focus {
            border-color: #007bff;
            background: rgba(255, 255, 255, 0.3);
            outline: none;
        }

        button {
            display: inline-block;
            padding: 12px 25px;
            font-size: 1rem;
            font-weight: bold;
            color: #fff;
            background-color: #007bff;
            border: none;
            border-radius: 30px;
            text-decoration: none;
            cursor: pointer;
            margin-top: 20px;
            transition: background-color 0.3s ease, transform 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        button:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
        }

        button:active {
            background-color: #003f8c;
            transform: translateY(0);
        }

        .secondary-btn {
            background-color: #6c757d;
        }

        .secondary-btn:hover {
            background-color: #5a6268;
        }

        .secondary-btn:active {
            background-color: #4e555b;
        }
    </style>
</head>
<body>
    <div class="container">
        <form action="/login" method="post">
            {{ csrf_field() }}
            <h3>Connexion</h3>
            
            <label for="mail">Email :</label>
            <input type="email" name="mail" id="mail" placeholder="Entrez votre email" required>
            
            <label for="password">Mot de passe :</label>
            <input type="password" name="password" id="password" placeholder="Entrez votre mot de passe" required>
            
            <button type="submit">Se connecter</button>
            <button type="button" class="secondary-btn" onclick="window.location.href='inscription'">S'inscrire</button>
        </form>
    </div>
</body>
</html>
