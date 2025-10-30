<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Darryldecode\Cart\Facades\CartFacade as Cart;
use App\Models\Product;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::session(auth()->id())->getContent();
        return view('cart.index', compact('cartItems'));
    }

    public function add(Product $product)
    {
        Cart::session(auth()->id())->add([
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'quantity' => 1,
            'attributes' => [
                'image' => $product->image
            ]
        ]);

        return back()->with('success', 'Product added to cart!');
    }

    public function remove($id)
    {
        Cart::session(auth()->id())->remove($id);
        return back()->with('success', 'Product removed.');
    }

    public function clear()
    {
        Cart::session(auth()->id())->clear();
        return back()->with('success', 'Cart cleared.');
    }
}

