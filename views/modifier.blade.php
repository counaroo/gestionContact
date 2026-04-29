<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le contact</title>
    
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
            <a href="{{ route('index') }}" class="btn btn-info ml-auto">Liste des contacts</a>
        </div>
    </nav>
    <div class="container mt-6">
        <div class="card mx-auto bg-light" style="max-width: 600px;">
            <div class="card-body"  style="border: 4px solid #000; padding: 20px; width: 600px; background-color: #c9c3c3; text-align: center;">
                <h1 class="card-title">Modifier le contact</h1>
                <form method="POST" action="{{ route('contacts.update', ['id' => $contact->id]) }}">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label><strong>Nom:</strong></label>
                        <input type="text" id="nom" name="nom" value="{{ $contact->nom }}" class="form-control">
                    </div>

                    <div class="form-group">
                        <label><strong>Prénom:</strong></label>
                        <input type="text" id="prenom" name="prenom" value="{{ $contact->prenom }}" class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label><strong>Email:</strong></label>
                        <input type="text" id="email" name="email" value="{{ $contact->email }}" class="form-control">
                    </div>

                    <div class="form-group">
                        <label><strong>téléphone:</strong></label>
                        <input type="text" id="phone" name="phone" value="{{ $contact->telephone }}" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-dark">Modifier</button>
                    <a href="{{ route('index') }}" class="btn btn-danger">Annuler</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
