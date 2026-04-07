<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories</title>
    <link rel="stylesheet" href="{{ asset('css/style2.css') }}">
</head>
<body>
    <div class="container">
        <h1>Categories</h1>
        <a href="/categories/create">Create Category</a>

        <ul>
            @foreach($items as $item)
                <li>{{ $item->category_name }}
                    <a href="/categories/{{ $item->id }}/edit">Edit</a>
                    <form action="/categories/{{ $item->id }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </li>
            @endforeach
        </ul>

        <a href="/products">Back to Products</a>
    </div>
</body>
</html>
