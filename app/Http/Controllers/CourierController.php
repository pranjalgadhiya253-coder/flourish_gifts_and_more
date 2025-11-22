<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Courier;
use Illuminate\Support\Facades\Mail;
use App\Models\DeliveryBoy;
use App\Mail\OrderShipped;
use App\Mail\DeliveryBoyMail;
use App\Mail\OrderReturnedMail;
use App\Mail\UserUnavailableNotification;

class CourierController extends Controller
{
 public function showCourierForm($orderId)
{
    $order = Order::with('courier')->findOrFail($orderId);
    $deliveryBoys = DeliveryBoy::all();

    return view('admin.pages.courier_management', compact('order', 'deliveryBoys'));
}
 public function AssignCourierForm($orderId)
{
    $order = Order::with('courier')->findOrFail($orderId);
    $deliveryBoys = DeliveryBoy::all();

    return view('admin.pages.assign_courier_form', compact('order', 'deliveryBoys'));
}

public function assignCourier(Request $request, $orderId)
{
    $request->validate([
        'courier_name' => 'required|string|regex:/^[a-zA-Z\s]+$/',
        'expected_delivery' => 'required|date',
    ]);

    $courier = Courier::create([
        'order_id' => $orderId,
        'courier_name' => $request->courier_name,
        'expected_delivery' => $request->expected_delivery,
        'status' => 'Shipped' 
    ]);

    $courier->save();

    return back()->with('success', 'Courier Assigned Successfully');
}

public function updateCourier(Request $request, $orderId)
{
    $request->validate([
        'courier_name' => 'required|string|regex:/^[a-zA-Z\s]+$/',
        'expected_delivery' => 'required|date',
    ]);

    $courier = Courier::where('order_id', $orderId)->firstOrFail();
    $courier->update([
        'courier_name' => $request->courier_name,
        'expected_delivery' => $request->expected_delivery,
    ]);

    return back()->with('success', 'Courier Details Updated Successfully');
}

public function updateTrackingStatus(Request $request, $courierId) {
    $courier = Courier::findOrFail($courierId);
    $courier->status = $request->status;
    if ($courier->status == 'Delivered') {
        $courier->is_received = 1;
    }
    $courier->save();

    return redirect()->back()->with('success', 'Tracking status updated!');
}

public function assignDeliveryBoy(Request $request, $courierId) {
    $request->validate([
        'delivery_boy_id' => 'required|exists:delivery_boys,id' 
    ]);

    $courier = Courier::findOrFail($courierId);
    $courier->delivery_boy_id = $request->delivery_boy_id;
    $courier->save();

    return redirect()->back()->with('success', 'Delivery Boy ' . ($courier->wasChanged() ? 'Updated' : 'Assigned') . ' Successfully.');
}


public function sendotp($order_id)
{
    $courier = Courier::where('order_id', $order_id)->firstOrFail();
    $order = Order::findOrFail($courier->order_id);
    $deliveryBoy = DeliveryBoy::findOrFail($courier->delivery_boy_id);

    $otp = rand(100000, 999999);
    $courier->otp = $otp;
    $courier->save();

    if (empty($courier->return_reason)) {
        Mail::to($order->register->email)->send(new OrderShipped($order, $courier));
    } else {
        Mail::to($order->register->email)->send(new OrderReturnedMail($order, $courier));
    }

    Mail::to($deliveryBoy->email)->send(new DeliveryBoyMail($order, $otp, $courier));

    return back()->with('success', 'Emails sent to both the customer and the delivery boy!');
}


public function confirmDelivery($order_id, $otp)
{
    $courier = Courier::where('order_id', $order_id)->firstOrFail();
    $order = Order::findOrFail($courier->order_id);

    if ($courier->otp == $otp) {

        $courier->update(['is_received' => 1]);

        $courier->update(['status' => 'Delivered']);

        $courier->received_at = now();
        $courier->save();

        return "Order has been successfully delivered!";
    } else {
        return "OTP verification failed. Please try again.";
    }
}

public function markUserUnavailable($order_id)
{
    $courier = Courier::where('order_id', $order_id)->firstOrFail();
    $order = Order::findOrFail($courier->order_id);
    
    if ($courier->user_available == true) {
        $courier->update(['user_available' => false]);
        $courier->user_unavailable_at = now();
        $courier->save();

        Mail::to($order->register->email)->send(new UserUnavailableNotification($order));

        return "The user has been marked as unavailable, and a notification email has been sent successfully.";
    } else {
        return "The user is already unavailable or there was an issue updating the status";
    }
}
}
