<!DOCTYPE html>
<html>
<head>
    <title>My Wishlist</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h1>My Wishlist</h1>
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if ($wishlists->isEmpty())
            <p>Your wishlist is empty.</p>
        @else
            <ul>
                @foreach ($wishlists as $wishlist)
                    <li>
                        {{ $wishlist->product->name }} 
                        <form action="{{ route('wishlist.remove', $wishlist->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        @endif
        <a href="{{ route('products.index') }}" class="btn btn-primary">Back to Products</a>
    </div>
</body>
</html>