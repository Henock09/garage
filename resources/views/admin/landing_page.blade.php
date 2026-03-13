<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue - Garage</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container"
style="background:linear-gradient(to bottom,
    #1e9600ba,#b2ab30b1,#91229dab)
    no-repeat fixed;
    background-size: cover;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;">
    <div class="min-h-screen flex flex-col justify-center items-center">
        <h1 class="text-4xl font-bold mb-4" style="font-weight: bolder; font-size: 60px">Bienvenue chez
            <div>
                <img src="{{asset('assets/images/jin.png')}}" alt="" style="width: 300px; height:100px">
            </div>
            <div>
                <img src="{{asset('assets/images/garage.png')}}" alt="">
            </div>
        </h1>
        <p class="mb-8" style="color:rgb(81, 21, 177); font-size: 1.6rem; font-family: Arial, sans-serif; font-weight: bold;">Vous devez vous connecter pour accéder à l'application.</p>

        <div class="space-x-4">
            @guest
                <a href="{{ route('login') }}" class="btn btn-primary rounded hover:bg-blue-700" style="width: 150px"><strong>Connexion</strong></a>
                <a href="{{ route('register') }}" class="btn btn-success rounded hover:bg-green-700" style="width: 150px"><strong>Inscription</strong></a>
            @else
                <a href="{{ route('reparations.index') }}" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Aller à l'application
                </a>
            @endguest
        </div>
    </div>
</body>
</html>