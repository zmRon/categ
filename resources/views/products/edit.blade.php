<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link rel="stylesheet" href="{{ asset('css/style2.css') }}">
</head>
<body>
    <div class="container">
        <h1>Edit Product</h1>
        <form action="/products/{{ $item->id }}" method="POST">
            @csrf
            @method('PUT')
            <div>
                <label>Name:</label>
                <input type="text" name="name123" value="{{ $item->name }}" required>
            </div>
            <div>
                <label>Price:</label>
                <input type="text" name="price123" value="{{ $item->price }}" required>
            </div>
            <div>
                <label>Category:</label>
            <select name="category123" required>
                <option value="">Select a category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $category->id == $item->category_id ? 'selected' : '' }}>
                        {{ $category->category_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit">Update</button>
    </form>
    <br>
    <a href="/products">Back</a>
    </div>
</body>
</html>