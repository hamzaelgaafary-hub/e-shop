<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\Request;
use Auth;

class WishlistController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        $wishlists = $user->wishlists()->with('product')->get();
        return view('user.wishlist.index', compact('wishlists'));
    }

    public function add($productId)
    {
        $user = Auth::user();
        $product = Product::findOrFail($productId);

        // Check if the product is already in the wishlist
        $exists = $user->wishlists()->where('product_id', $productId)->exists();
        if (!$exists) {
            Wishlist::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
            ]);
            return redirect()->back()->with('success', 'Product added to wishlist!');
        }

        return redirect()->back()->with('info', 'Product is already in your wishlist.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $wishlist = Wishlist::firstOrCreate([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id
        ]);

        return redirect()->back()->with('success', 'Product added to wishlist!');
    }

    // Remove a product from the wishlist
    public function remove($id)
    {
        $wishlist = Wishlist::where('user_id', Auth::id())->where('id', $id)->firstOrFail();
        $wishlist->delete();
        return redirect()->back()->with('success', 'Product removed from wishlist!');
    }
}
