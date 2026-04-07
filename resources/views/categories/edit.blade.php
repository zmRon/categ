<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Category</title>
    <link rel="stylesheet" href="{{ asset('css/style2.css') }}">
</head>
<body>
    <div class="container">
        <h1>Edit Category</h1>

        <form action="/categories/{{ $item->id }}" method="POST">
            @csrf
            @method('PUT')
            <div>
                <label for="category_name123">Category Name:</label>
                <input type="text" id="category_name123" name="category_name123" value="{{ $item->category_name }}" required>
            </div>
            <button type="submit">Update Category</button>
        </form>

        <a href="/categories">Back to Categories</a>
    </div>
</body>
</html>