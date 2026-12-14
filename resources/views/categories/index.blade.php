
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Catégories - BRIKOL</title>
</head>
<body>

    <h1>Liste des catégories</h1>

    <a href="{{ route('categories.create') }}">Ajouter une catégorie</a>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Slug</th>
            <th>Ordre</th>
            <th>Actions</th>
        </tr>

        @foreach($categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td>{{ $category->name_fr }}</td>
                <td>{{ $category->slug }}</td>
                <td>{{ $category->display_order }}</td>
                <td>
                    <a href="{{ route('categories.edit', $category->id) }}">Modifier</a>
                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>

</body>
</html>
