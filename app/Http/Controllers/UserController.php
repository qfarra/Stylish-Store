<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\Coupon;
use App\Models\Transaction;
use App\Models\OrderItem;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\AuthAdmin;

class UserController extends Controller
{
    public function index()
    {
        return view('user.index');
    }

    public function orders()
    {
        $orders = Order::where('user_id' , Auth::user()->id)->orderBy('created_at' , 'DESC')->paginate(10);
        return view('user.orders',compact('orders'));
    }

    public function order_details($order_id)
    {
        $order = Order::where('user_id' , Auth::user()->id)->where('id' , $order_id)->first();
        if($order){
            $orderItems = OrderItem::where('order_id',$order->id)->orderBy('id')->paginate(12);
            $transaction = Transaction::where('order_id',$order->id)->first();
            return view('user.order-details' , compact('order' , 'orderItems' , 'transaction'));
        }
        else{
            return redirect()->route('login');
        }
        
    }

    public function order_cancel (Request $request) {
        $order = Order:: find($request->order_id);
        $order->status = "canceled";
        $order->canceled_date = Carbon:: now();
        $order->save();
        return back()->with("status" , "Order Has been Cancelled Successfully!");
    }    
}
