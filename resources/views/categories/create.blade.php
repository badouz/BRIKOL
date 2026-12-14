
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une catégorie</title>
</head>
<body>

    <h1>Ajouter une catégorie</h1>

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf

        <label>Nom en français :</label>
        <input type="text" name="name_fr" required>
        <br><br>

        <label>Nom en arabe :</label>
        <input type="text" name="name_ar">
        <br><br>

        <label>Slug :</label>
        <input type="text" name="slug" required>
        <br><br>

        <label>Icon :</label>
        <input type="text" name="icon">
        <br><br>

        <label>Catégorie parente :</label>
        <select name="parent_id">
            <option value="">Aucune</option>
            @foreach($parents as $parent)
                <option value="{{ $parent->id }}">{{ $parent->name_fr }}</option>
            @endforeach
        </select>
        <br><br>

        <label>Ordre :</label>
        <input type="number" name="display_order" value="0" required>
        <br><br>

        <label>Active :</label>
        <select name="active">
            <option value="1">Oui</option>
            <option value="0">Non</option>
        </select>
        <br><br>

        <button type="submit">Enregistrer</button>
    </form>

    <a href="{{ route('categories.index') }}">Retour</a>

</body>
</html>
