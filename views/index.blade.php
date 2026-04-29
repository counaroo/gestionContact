<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Application Gestion Contact</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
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
        <a href="{{ route('contacts.create') }}" class="btn btn-info ">Ajouter</a>
    </div>
</nav>

<div class="container mt-5">
  <h2>Liste des Contacts</h2>
  <table class="table table-striped">
    <thead>
      <tr>
        <th>Nom</th>
        <th>Prenom</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
    @foreach ($contacts as $contact)
      <tr>
      <td>{{ $contact['nom'] }}</td>
     <td>{{ $contact['prenom'] }}</td>

        <td>
<form action="{{ route('show', ['id' => $contact['id']]) }}" method="GET" style="display: inline;">
  <button class="btn btn-info btn-sm">Détails</button>
</form>

<form action="{{ route('contacts.edit', ['id' => $contact['id']]) }}" method="PUT" style="display: inline;">
  @method('PUT')
  <button class="btn btn-dark btn-sm">Modifier</button>
</form>

<form action="{{ route('destroy', ['id' => $contact['id']]) }}" method="POST" style="display: inline;">
  @method('DELETE')
  <button class="btn btn-danger btn-sm" onclick="if(confirm('êtes vous sur?')){
    document.getElementById('form-{{$contact->id}}').submit()}">Supprimer</button>

</form>

        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>

<footer class="footer mt-6 py-3 bg-light">
    <div class="container text-center">
        <span class="text-muted">© 2024 Application Gestion Contact. Tous droits réservés.</span>
    </div>
  
</footer>

</body>
</html>
