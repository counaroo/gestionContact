<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails du contact</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <a class="navbar-brand" href="#"><h2>Application Gestion Contact</h2></a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
            </ul>
        </div>
        <a href="{{ route('index') }}" class="btn btn-info ml-auto">Retour</a>
    </div>
</nav>

<div class="container mt-2">
    <div class="card bg-light" style="max-width: 800px;">
        <div class="card-body" style="border: 6px solid #000; padding: 80px; width: 800px; background-color: #f9f5f5; text-align: left;">
            <h1 class="card-title">Détails du contact:</h1>
            <p class="card-text" style="border-bottom: 2px solid #000; padding: 5px 0;"><strong>Nom:</strong> {{ $contact->nom }}</p>
            <p class="card-text" style="border-bottom: 2px solid #000; padding: 5px 0;"><strong>Prénom:</strong> {{ $contact->prenom }}</p>
            <p class="card-text" style="border-bottom: 2px solid #000; padding: 5px 0;"><strong>Email:</strong> {{ $contact->email }}</p>
            <p class="card-text" style="border-bottom: 2px solid #000; padding: 5px 0;"><strong>Téléphone:</strong> {{ $contact->telephone }}</p>
        </div>
    </div>
</div>

</body>
</html>
