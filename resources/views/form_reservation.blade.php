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
            flex-direction: column;
            align-items: center;
            padding: 20px;
        }

        form {
            background: rgba(255, 255, 255, 0.1);
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
            max-width: 600px;
            width: 100%;
            margin-bottom: 40px;
        }

        form label {
            font-weight: bold;
            color: #fff;
            display: block;
            margin-top: 15px;
        }

        form input[type="text"],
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

        h3 {
            text-align: center;
            margin-bottom: 20px;
            color: #fff;
        }

        table {
            width: 100%;
            max-width: 600px;
            border-collapse: collapse;
            margin-top: 20px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }

        th, td {
            padding: 12px;
            text-align: left;
            color: #fff;
        }

        th {
            background-color: rgba(0, 0, 0, 0.6);
            font-weight: bold;
        }

        td {
            background-color: rgba(255, 255, 255, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        tr:hover td {
            background-color: rgba(0, 0, 0, 0.2);
        }

        tr:last-child td {
            border-bottom: none;
        }
    </style>
</head>
<body>
    <form action="/reservation" method="post">
        {{ csrf_field() }}
        <label for="type_chambre">Type de chambre:</label>
        <input type="text" placeholder="Merci d'entrer le type de chambre que vous souhaitez" id="type_chambre" name="type_chambre" required>
        
        <label for="date">Début de la réservation:</label>
        <input type="date" id="date_de_reservation" name="date_de_reservation" required>
        
        <label for="check_out">Fin de la réservation:</label>
        <input type="date" id="date_de_checkout" name="date_de_checkout" required>
        
        <button type="submit">Enregistrer!</button>
    </form>

    <h3>Les chambres que notre hôtel possède</h3>
    <table>
        <tr>
            <th>Type</th>
            <th>Date de Checkout</th>
            <th>Prix</th>
            <th>Nombre de perssonne</th>
        </tr>
        @foreach ($liste as $ls)
        <tr>
            <td>{{ $ls->type }}</td>
            <td>
                {{$ls->prix}}
            </td>
            <td>
                {{$ls->numero}}
            </td>
            <td>
                @if(is_null($ls->date_de_checkout))
                Non réservé
                @else
                {{ $ls->date_de_checkout }}
                @endif
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>
