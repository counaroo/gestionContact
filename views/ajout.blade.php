<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un nouveau contact</title>
    
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="#"><h2>Application de Gestion de Contact</h2></a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-4" style="max-width: 700px;">
        <div class="row justify-content-center" >
            <div class="col-md-8">
                <div class="card mx-auto">
                    <div class="card-header"><h2>Ajouter un Contact</h2></div>

                    <div class="card-body bg-light">
                        <div class="card-body"  style="border: 4px solid #000; padding: 20px; width: 400px; background-color: #c9c3c3; text-align: center;">
                        <form method="POST" action="{{ route('contacts.store') }}">
                            @csrf

                            <div class="form-group">
                                <label for="name"><STRong>Nom :</STRong></label>
                                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
                            </div>
                            <div class="form-group">
                                <label for="name"><strong>Prénom :</strong></label>
                                <input type="text" name="prenom" id="prenom" class="form-control" value="{{ old('prenom') }}" required>
                            </div>

                            <div class="form-group">
                                <label for="email"><strong>E-mail :</strong></label>
                                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
                            </div>

                            <div class="form-group">
                                <label for="phone"><strong>Téléphone :</strong></label>
                                <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone') }}">
                            </div>

                            <button type="submit" class="btn btn-primary">Ajouter</button>
                            <a href="{{ route('index') }}" class="btn btn-danger">Annuler</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
