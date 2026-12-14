
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détail catégorie</title>
</head>
<body>

    <h1>Détail de la catégorie</h1>

    <p>ID : {{ $category->id }}</p>
    <p>Nom : {{ $category->name_fr }}</p>
    <p>Nom arabe : {{ $category->name_ar }}</p>
    <p>Slug : {{ $category->slug }}</p>
    <p>Icon : {{ $category->icon }}</p>
    <p>Ordre : {{ $category->display_order }}</p>
    <p>Active : {{ $category->active ? 'Oui' : 'Non' }}</p>

    <a href="{{ route('categories.index') }}">Retour</a>

</body>
</html>
