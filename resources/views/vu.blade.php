<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation</title>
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

        form {
            background: rgba(255, 255, 255, 0.1);
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
            max-width: 500px;
            width: 100%;
        }

        form label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
            color: #fff;
        }

        form input[type="text"],
        form input[type="password"],
        form input[type="date"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: none;
            border-radius: 5px;
            background: rgba(255, 255, 255, 0.8);
            font-size: 1rem;
            color: #333;
        }

        form button {
            width: 100%;
            margin-top: 20px;
            padding: 12px 20px;
            font-size: 1rem;
            font-weight: bold;
            color: #fff;
            background-color: #007bff;
            border: none;
            border-radius: 30px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        form button:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
        }

        form button:active {
            background-color: #003f8c;
            transform: translateY(0);
        }

        form h3 {
            text-align: center;
            margin-bottom: 20px;
            color: #fff;
        }
    </style>
</head>
<body>
    <form action="/inscription" method="post">
        {{ csrf_field() }}
        <h3>Inscription</h3>
        <label for="nom">Nom:</label>
        <input type="text" placeholder="Merci d'entrer votre nom" id="nom" name="nom" required>
        <label for="prenom">Prénom:</label>
        <input type="text" placeholder="Merci d'entrer votre prénom" id="prenom" name="prenom" required>
        <label for="mail">Email:</label>
        <input type="text" placeholder="Merci d'entrer votre email" id="mail" name="mail" required>
        <label for="telephone">Téléphone:</label>
        <input type="text" placeholder="Merci d'entrer votre téléphone" id="telephone" name="telephone" required>
        <label for="password">Mot de passe:</label>
        <input type="password" placeholder="Merci d'entrer votre mot de passe" id="password" name="password" required>
        <label for="password_confirmation">Confirmation mot de passe:</label>
        <input type="password" placeholder="Merci de confirmer votre mot de passe" id="password_confirmation" name="password_confirmation" required>
        <button type="submit">S'inscrire</button>
    </form>
</body>
</html>
