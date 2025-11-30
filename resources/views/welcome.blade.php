<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pokédex Moderna</title>

    <style>
        body {
            font-family: 'Trebuchet MS', sans-serif;
            background: url('pokedex.jpg'); 
            background-size: cover;
            background-attachment: fixed;
            margin: 0;
            padding: 40px;
            color: white;
        }

        h1 {
            text-align: center;
            font-size: 65px;
            font-weight: 900;
            font-family: 'Pokemon Solid', sans-serif;
            letter-spacing: 4px;
            color: #00eaff;
            text-shadow: 0 0 10px #00eaff, 0 0 20px #00eaff, 0 0 40px #00eaff;
            margin-bottom: 50px;
        }

      
        .grid-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 35px;
            width: 90%;
            max-width: 1400px;
            margin: auto;
        }

        .card {
            background: rgba(0, 0, 0, 0.55);
            border: 4px solid #00eaff;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 0 12px #00eaff, 0 0 25px #00eaff;
            display: flex;
            align-items: center;
            gap: 30px;
            transition: 0.4s;
            backdrop-filter: blur(10px);
        }

        .card:hover {
            transform: translateY(-10px) scale(1.03);
            box-shadow: 0 0 18px #00eaff, 0 0 35px #00eaff, 0 0 55px #00eaff;
        }

        .pokemon-id {
            font-size: 26px;
            font-weight: 900;
            color: #ff00f7;
            padding: 6px 14px;
            border-radius: 10px;
            background: rgba(0,0,0,0.35);
            box-shadow: 0 0 8px #ff00f7, 0 0 16px #ff00f7;
            display: inline-block;
            margin-bottom: 10px;
            text-shadow: 0 0 8px #ff00f7, 0 0 14px #ff00f7;
        }

        img {
            width: 220px;
            height: 220px;
            filter: drop-shadow(0 8px 16px rgba(0,0,0,0.7));
            transition: 0.25s;
        }

        .card:hover img {
            transform: scale(1.15);
        }

        .pokemon-name {
            margin-top: 10px;
            font-size: 40px;
            font-weight: 900;
            font-family: 'Pokemon Solid', sans-serif;
            color: #39ff14;
            padding: 10px 20px;
            border-radius: 12px;
            background: rgba(0, 0, 0, 0.35);
            box-shadow: 0 0 8px #39ff14, 0 0 16px #39ff14;
            display: inline-block;
            text-transform: capitalize;
            text-shadow: 0 0 8px #39ff14, 0 0 14px #39ff14, 0 0 22px #39ff14;
        }
    </style>
</head>

<body>
    <h1>Pokédex Moderna</h1>

    <div class="grid-container">
        @foreach ($pokemones as $pokemon)
            @php
                $url = $pokemon['url'];
                $id = explode('/', trim($url, '/'));
                $id = end($id);
            @endphp

            <div class="card">
                <div class="pokemon-id">#{{ $id }}</div>

                <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/{{ $id }}.png" alt="{{ $pokemon['name'] }}">

                <div class="pokemon-name">{{ $pokemon['name'] }}</div>
            </div>
        @endforeach
    </div>

</body>
</html>
