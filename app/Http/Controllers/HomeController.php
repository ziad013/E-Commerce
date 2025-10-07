<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Cart;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

use stripe;
use Session;

class HomeController extends Controller
{
    public function index()
    {
        $user = User::where('usertype','user')->get()->count();

        $product = Product::all()->count();

        $order = Order::all()->count();

        $delivered = Order::where('status' , 'Delivered')->get()->count();

        return view('admin.index',compact('user','product','order','delivered'));
    }
    public function home()
    {
        $product = Product::all();

        if (Auth::id())
        {
            $user = Auth::user();

            $userId = $user->id;

            $count = Cart::where('user_id' , $userId)->count();
        }

        else
        {
            $count = '';
        }

        return view('home.index',compact('product','count'));
    }
    public function home_login()
    {
        $product = Product::all();

        if (Auth::id())
        {
            $user = Auth::user();

            $userId = $user->id;

            $count = Cart::where('user_id' , $userId)->count();
        }

        else
        {
            $count = '';
        }

        return view('home.index',compact('product','count'));

    }
    public function product_details($id)
    {
        $data = Product::find($id);

        if (Auth::id())
        {
            $user = Auth::user();

            $userId = $user->id;

            $count = Cart::where('user_id' , $userId)->count();
        }

        else
        {
            $count = '';
        }

        return view('home.product_details',compact('data','count'));
    }
    public function add_cart($id)
    {
       $product_id = $id;

       $user = Auth::user();

       $user_id = $user->id;

       $data = new Cart;

       $data->user_id = $user_id;

       $data->product_id = $product_id;

       $data->save();

       return redirect()->back();

    }
    public function myCart()
    {
        if (Auth::id())
        {
            $user = Auth::user();

            $userId = $user->id;

            $count = Cart::where('user_id' , $userId)->count();

            $cart = Cart::where('user_id' , $userId)->get();
        }

        return view('home.myCart',compact('count','cart'));
    }
    public function cart_remove($id)
    {
        $data = Cart::find($id);

        $data->delete();

        return redirect()->back();

    }


    public function confirm_order(Request $request)
    {
        $name = $request->name;

        $address = $request->address;

        $phone = $request->phone;

        $user = Auth::user();

        $userId = $user->id;

        $cart = Cart::where('user_id' , $userId)->get();

        foreach ($cart as $carts)
        {
            $order = new Order();

            $order->name = $name;

            $order->rec_address = $address;

            $order->phone = $phone;

            $order->user_id = $userId;

            $order->product_id = $carts->product_id;

            $order->save();

        }

        $cart_remove = Cart::where('user_id' , $userId)->get();

        foreach ($cart_remove as $remove)
        {
            $data = Cart::find($remove->id);

            $data->delete();
        }
        return redirect()->back();
    }

    public function myOrders()
    {

        $user = Auth::user()->id;

        $count = Cart::where('user_id' , $user)->get()->count();

        $order = Order::where('user_id' , $user)->get();

        return view('home.order',compact('count','order'));
    }

    public function stripe()
    {
        return view('home.stripe');
    }
    public function stripePost(Request $request)

    {

        Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));



        Stripe\Charge::create ([

            "amount" => 100 * 100,

            "currency" => "usd",

            "source" => $request->stripeToken,

            "description" => "Test payment from complete"

        ]);



        Session::flash('success', 'Payment successful!');



        return back();

    }

    public function Shop()
    {
        $product = Product::all();

        if (Auth::id())
        {
            $user = Auth::user();

            $userId = $user->id;

            $count = Cart::where('user_id' , $userId)->count();
        }

        else
        {
            $count = '';
        }

        return view('home.Shop',compact('product','count'));
    }

    public function why()
    {

        if (Auth::id())
        {
            $user = Auth::user();

            $userId = $user->id;

            $count = Cart::where('user_id' , $userId)->count();
        }

        else
        {
            $count = '';
        }

        return view('home.why',compact('count'));
    }

    public function testimonial()
    {

        if (Auth::id())
        {
            $user = Auth::user();

            $userId = $user->id;

            $count = Cart::where('user_id' , $userId)->count();
        }

        else
        {
            $count = '';
        }

        return view('home.testimonial',compact('count'));
    }

    public function contact()
    {

        if (Auth::id())
        {
            $user = Auth::user();

            $userId = $user->id;

            $count = Cart::where('user_id' , $userId)->count();
        }

        else
        {
            $count = '';
        }

        return view('home.contact',compact('count'));
    }
}
