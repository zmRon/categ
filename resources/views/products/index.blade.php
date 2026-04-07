<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <link rel="stylesheet" href="{{ asset('css/style2.css') }}">
</head>

<body>

    <div class="container">
        <h1>Products</h1>
        <form action="/products123" method="POST" class="product-form">
            @csrf

            <div class="form-group">

                <label for="name123">Name:</label>

                <input type="text" id="name" name="name123">

            </div>

            <div class="form-group">

                <label for="price123">Price:</label>

                <input type="text" id="price" name="price123">

            </div>

            <div class="form-group">

                <label for="category123">Category:</label>

                <select id="category" name="category123" required>
                    <option value="">Select a category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                    @endforeach
                </select>

            </div>

            <button type="submit" class="btn-submit">Save</button>
        </form>

        <p><a href="/categories/create">Add a new category</a></p>

        <hr>

        <table class="product-table">

            <thead>

                <tr>

                    <th>ID</th>

                    <th>Name</th>

                    <th>Price</th>

                    <th>Category</th>

                    <th>Actions</th>

                </tr>

            </thead>

            <tbody>

                @foreach($items as $item)

                    <tr>

                        <td>{{ $item->id }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->price }}</td>
                        <td>{{ optional($item->category)->category_name }}</td>
                        <td>
                            <a href="/products/{{ $item->id }}/edit">Edit</a>
                            <form action="/products/{{ $item->id }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        </td>

                    </tr>

                @endforeach

            </tbody>
        </table>
    </div>

</body>
</html>