
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une catégorie</title>
</head>
<body>

    <h1>Modifier une catégorie</h1>

    <form action="{{ route('categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nom en français :</label>
        <input type="text" name="name_fr" value="{{ $category->name_fr }}" required>
        <br><br>

        <label>Nom en arabe :</label>
        <input type="text" name="name_ar" value="{{ $category->name_ar }}">
        <br><br>

        <label>Slug :</label>
        <input type="text" name="slug" value="{{ $category->slug }}" required>
        <br><br>

        <label>Icon :</label>
        <input type="text" name="icon" value="{{ $category->icon }}">
        <br><br>

        <label>Catégorie parente :</label>
        <select name="parent_id">
            <option value="">Aucune</option>
            @foreach($parents as $parent)
                <option value="{{ $parent->id }}" {{ $category->parent_id == $parent->id ? 'selected' : '' }}>
                    {{ $parent->name_fr }}
                </option>
            @endforeach
        </select>
        <br><br>

        <label>Ordre :</label>
        <input type="number" name="display_order" value="{{ $category->display_order }}" required>
        <br><br>

        <label>Active :</label>
        <select name="active">
            <option value="1" {{ $category->active ? 'selected' : '' }}>Oui</option>
            <option value="0" {{ !$category->active ? 'selected' : '' }}>Non</option>
        </select>
        <br><br>

        <button type="submit">Modifier</button>
    </form>

    <a href="{{ route('categories.index') }}">Retour</a>

</body>
</html>
