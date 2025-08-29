<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>reservation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 20px;
        }
        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: auto;
        }
        label {
            font-weight: bold;
            margin-top: 10px;
        }
        input[type="text"], input[type="password"], input[type="date"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 3px;
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
        h3 {
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color:rgb(76, 175, 158);
            color: white;
        }
    </style>
</head>
<body>
        <form action="/inscription" method="post">
            {{csrf_field()}}
                <label for="nom">nom:</label>
                <input type="text" placeholder="merci d'entrer votre nom" id="nom" name="nom" required>
                <label for="mail">email:</label>
                <input type="text" placeholder="merci d'entrer votre email" id="mail" name="mail" required>
                <label for="telephone">telephone:</label>
                <input type="text" placeholder="merci d'entrer votre phone" id="telephone" name="telephone" required>
                <label for="prenom">prenom:</label>
                <input type="text" placeholder="merci d'entrer votre prenom" id="prenom" name="prenom" required>
                <label for="password">mot de passe:</label>
                <input type="password" placeholder="merci d'entrer votre mot de passe" id="password" name="password" required>
                <label for="password">confirmation mot de passe:</label>
                <input type="password" placeholder="merci de confirme votre mot de passe" id="password" name="password_confirmation" required>
                <button value="submit">s'inscrire</button>
        </form>
</body>
</html>
