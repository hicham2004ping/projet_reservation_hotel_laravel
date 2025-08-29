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
        <form action="/reservation" method="post">
            {{csrf_field()}}
                <label for="type_chambre">type de chambre:</label>
                <input type="text" placeholder="merci d'entrer le type de chambre que vous souhaitez" id="type_chambre" name="type_chambre" required>
                <label for="date">debut de la reservation:</label>
                <input type="date" placeholder="merci d'entrer la date de reservation" id="date_de_reservation" name="date_de_reservation" required>
                <label for="check_out">fin de la reservation:</label>
                <input type="date" placeholder="merci de saisir la date de checkout" id="date_de_checkout" name="date_de_checkout" required>
                <button value="submit">enregistrer!</button>
                </form>
                <h3>les chambres que notre hotel possedent</h3>
                <table border="1">
        <tr>
            <th>Type</th>
            <th>ID</th>
            <th>Date de Checkout</th>
        </tr>
        @foreach ($liste as $ls)
        <tr>
            <td>{{ $ls->type }}</td>
            <td>{{ $ls->id }}</td>
            <td>{{ $ls->date_de_checkout ?? 'Non réservé' }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>
