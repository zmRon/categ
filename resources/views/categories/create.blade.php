<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Category</title>
    <link rel="stylesheet" href="{{ asset('css/style2.css') }}">
</head>
<body>
    <div class="container">
        <h1>Create Category</h1>

        <form action="/categories123" method="POST">
            @csrf
            <div>
                <label for="category_name123">Category Name:</label>
                <input type="text" id="category_name123" name="category_name123" required>
            </div>
            <button type="submit">Save Category</button>
        </form>

        <a href="/categories">Back to Categories</a>
    </div>
</body>
</html>
