<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Register;
use App\Models\Courier;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Mail\UpiPaymentConfirmMail; 
use App\Mail\UpiPaymentConfirmProcessMail;
use App\Mail\OrderCancelled;
use App\Mail\OrderReturnedProcessMail;
use Illuminate\Support\Facades\Mail;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Facades\View;
use Carbon\Carbon;


class OrderController extends Controller
{
    public function generateQRCode(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1'
        ]);

        $amount = $request->input('amount');
        $upiId = "8160632327@axl"; 
        $upiUrl = "upi://pay?pa={$upiId}&pn=Merchant&mc=&tid=&tr=&tn=Payment&am={$amount}&cu=INR";

        return view('users.pages.show-qrcode', compact('upiUrl', 'amount', 'upiId'));
    }
    public function payment_process(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer',
            'total_amount' => 'required|numeric',
            'total_items' => 'required|integer',
            'product_info' => 'required|string',
            'payment_method' => 'required|in:UPI,COD',
        ]);

        Order::create([
            'user_id' => $request->user_id,
            'total_amount' => $request->total_amount,
            'total_items' => $request->total_items,
            'product_info' => $request->product_info,
            'payment_method' => $request->payment_method,
            'status' => $request->status,
        ]);


        return redirect('orders')->with('success', 'Order placed successfully!');
    }
    public function upi_payment_process(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer',
            'total_amount' => 'required|numeric',
            'total_items' => 'required|integer',
            'product_info' => 'required|string',
            'payment_method' => 'required|in:UPI,COD',
            'upi_id' => 'required|regex:/^[a-zA-Z0-9.\-_]+@[a-zA-Z]+$/',
        ]);

        $order = Order::create([
            'user_id' => $request->user_id,
            'total_amount' => $request->total_amount,
            'total_items' => $request->total_items,
            'product_info' => $request->product_info,
            'payment_method' => $request->payment_method,
            'upi_id' => $request->upi_id,
            'status' => $request->status,
        ]);

        $user = $order->register;

        Mail::to($user->email)->send(new UpiPaymentConfirmProcessMail($order));

        return redirect('orders')->with('success', 'Order placed successfully!');
    }
    public function orders_show(Request $request)
    {
        $userId = $request->session()->get('user');

        if ($userId) {
            $user = Register::find($userId);

            $orders = Order::with('register')->where('user_id', $userId)->get();

            if ($user) {
                return view('users.pages.orderspage', [
                    'user' => $user,
                    'orders' => $orders
                ]);
            }
        }

        return redirect('login_form')->withErrors('User not found');
    }

    public function cancelOrderReason(Request $request, $id) 
    {
        $order = Order::find($id);
        
        if (!$order) {
            return redirect()->back()->with('error', 'Order not found.');
        }

        $order->status = 'cancel';
        $order->cancel_reason = $request->cancel_reason;
        $order->canceled_at = now();
        $order->save();

        $user = $order->register;

        Mail::to($user->email)->send(new OrderCancelled($order));

        return redirect()->back()->with('success', 'Order cancelled successfully.');
    }

    //Admin Panel
    public function orders_crud()
    { 
        $orders = Order::whereHas('courier', function ($query) {
            $query->where('is_return', 1)
                  ->where('is_received', 1)
                  ->where('user_available', 1)
                  ->where('status', 'returned');
        })
        ->get();
    $returnorderCount = $orders->count();
    $assignorder = Order::with('courier') 
                 ->where('status', 'confirm')
                 ->withoutTrashed()  
                 ->get();

    $assignorder_count = $assignorder->count();
    $updatetracking = Order::with('courier')  
                 ->where('status', 'confirm') 
                 ->whereHas('courier', function($query) {
                     $query->whereNotNull('courier_name') 
                           ->whereNotNull('expected_delivery') 
                           ->where('is_return', 0) 
                           ->where('user_available', 1) 
                           ->where('is_received', 0);
                 })
                 ->withoutTrashed() 
                 ->get();
    $updatetracking_count = $updatetracking->count();
    $upipaymentpending = Order::with('courier')  
                 ->where('status', 'pending')
                 ->where('payment_method', 'UPI') 
                 ->withoutTrashed() 
                 ->get();
    $upipaymentpending_count = $upipaymentpending->count();
    $userunavailable = Order::with('courier')  
                 ->where('status', 'confirm') 
                 ->whereHas('courier', function($query) {
                     $query->where('is_return', 0) 
                           ->where('user_available', 0) 
                           ->where('is_received', 0);
                 })
                 ->withoutTrashed() 
                 ->get();
    $userunavailable_count = $userunavailable->count();
    $receivedcouriers = Order::with('courier')  
                     ->where('status', 'confirm') 
                     ->whereHas('courier', function($query) {
                         $query->whereNotNull('courier_name') 
                               ->whereNotNull('expected_delivery') 
                               ->where('is_return', 0) 
                               ->where('user_available', 1) 
                               ->where('is_received', 1)
                               ->where('status', 'Delivered');
                     })
                     ->withoutTrashed() 
                     ->get();
    $receivedcouriers_count = $receivedcouriers->count();
    $canceledcouriers = Order::with('courier')  
                     ->where('status', 'cancel')
                     ->withoutTrashed() 
                     ->get();
    $canceledcouriers_count = $canceledcouriers->count();

    session(['assignorder_count' => $assignorder_count,
             'returnorder_count' => $returnorderCount,
             'updatetracking_count' => $updatetracking_count,
             'upipaymentpending_count' => $upipaymentpending_count,
             'userunavailable_count' => $userunavailable_count,
             'receivedcouriers_count' => $receivedcouriers_count,
             'canceledcouriers_count' => $canceledcouriers_count]);

        return view('admin.pages.orders_crud');
    }
    public function updatePaymentStatus(Request $request, $id)
     {
        $order = Order::find($id);
        
        if ($order) {
            $order->status = $request->status;
            $order->save();

            if ($order->status == 'confirm' && $order->payment_method == 'UPI') {
                
                $user = $order->register;
                
                Mail::to($user->email)->send(new UpiPaymentConfirmMail($order));
            }

            return redirect()->back()->with('success', 'Payment status updated successfully!');
        }

        return redirect()->back()->with('error', 'Order not found!');
    }
    public function orders_delete($id)
    {
        $orderItem = Order::find($id);

        if ($orderItem) {
            $orderItem->deleted_at = now(); 
            $orderItem->save(); 
        }

        return redirect()->route('assign_couriers');
    }

    //assign couriers page
public function assign_couriers()
{
    $data = Order::with('courier') 
                 ->where('status', 'confirm')
                 ->withoutTrashed()  
                 ->get();

    return view('admin.pages.assign_couriers', compact('data'));
}

//update courier tracking
public function updatetracking()
{
    $data = Order::with('courier')  
                 ->where('status', 'confirm') 
                 ->whereHas('courier', function($query) {
                     $query->whereNotNull('courier_name') 
                           ->whereNotNull('expected_delivery') 
                           ->where('is_return', 0) 
                           ->where('user_available', 1) 
                           ->where('is_received', 0);
                 })
                 ->withoutTrashed() 
                 ->get();             

    return view('admin.pages.updatecourier_tracking', compact('data'));
}

    //return orders page
    public function showReturnedOrders()
    {
        $orders = Order::whereHas('courier', function ($query) {
            $query->where('is_return', 1)
                  ->where('is_received', 1)
                  ->where('user_available', 1)
                  ->where('status', 'returned');
        })
        ->get();

        return view('admin.pages.return_orders', compact('orders'));
    }

    //frontend page return button
   public function CourierReturnMethod(Request $request, $order_id)
    {
        $order = Order::findOrFail($order_id);
        $courier = Courier::where('order_id', $order_id)->firstOrFail(); 

        $courier->status = 'Returned';
        $courier->is_return = 1;
        $courier->return_reason = $request->return_reason;
        $courier->returned_at = now();
        $courier->save();

        if ($request->has('upi_id')) {
            if (empty($order->return_reason) && $request->has('return_reason')) {
                $courier->return_reason = $request->return_reason;
                $courier->save();
            }

            $order->upi_id = $request->upi_id;
            $order->save();

            $courier->is_return = 1;
            $courier->status = 'Returned';
            $courier->save();

            Mail::to($order->register->email)->send(new OrderReturnedProcessMail($order, $courier));

            return redirect()->back();
        }

        return redirect()->back()->with('error', 'Please select a return reason and provide your UPI ID.');
    }



    /***************************************/
    //User Unavailable page
    public function UserUnavailable()
    {
        $orders = Order::with('courier')  
                 ->where('status', 'confirm') 
                 ->whereHas('courier', function($query) {
                     $query->where('is_return', 0) 
                           ->where('user_available', 0) 
                           ->where('is_received', 0);
                 })
                 ->withoutTrashed() 
                 ->get();         

        return view('admin.pages.user_unavailable', compact('orders'));
    }
    public function BackToAssignCourier($order_id)
    {
        $courier = Courier::where('order_id', $order_id)->firstOrFail();
        $order = Order::findOrFail($courier->order_id);

        $courier->is_return = 0;
        $courier->is_received = 0;
        $courier->user_available = true; 
        $courier->save();

        return redirect()->back()->with('success', 'Order returned successfully.');
    }

    /***************************************/

    //UPI payment pending page

    public function UPIPaymentPending()
    {
        $orders = Order::with('courier')  
                 ->where('status', 'pending')
                 ->where('payment_method', 'UPI') 
                 ->withoutTrashed() 
                 ->get();        

        return view('admin.pages.upi_payment_pending', compact('orders'));
    }

public function filter(Request $request)
{
    $request->validate([
        'from_date' => 'required|date',
        'to_date'   => 'nullable|date|after_or_equal:from_date',
        'report_type' => 'required|in:upi_pending_report,unassign_couriers_report,update_traking_couriers_report,returned_couriers_report,user_unavailable_report,received_couriers_report,canceled_couriers_report'
    ]);

    $from = Carbon::parse($request->from_date)->startOfDay();
    $to = Carbon::parse($request->to_date ?? $request->from_date)->endOfDay();
    $reportType = $request->report_type;

    $orders = collect();

    if ($reportType === 'upi_pending_report') {
        $orders = Order::with('courier')
            ->where('status', 'pending')
            ->where('payment_method', 'UPI')
            ->whereBetween('updated_at', [$from, $to])
            ->get();

        $today = Carbon::now()->format('Y-m-d');    

        $view = View::make('admin.adminreportpdf.upi_payment_pending_pdf', compact('orders', 'from', 'to','today'))->render();

    } elseif ($reportType === 'unassign_couriers_report') {
        $orders = Order::with('courier')
            ->where('status', 'confirm')
            ->whereBetween('created_at', [$from, $to])
            ->get();

        $today = Carbon::now()->format('Y-m-d');    

        $view = View::make('admin.adminreportpdf.unassign_couriers_pdf', compact('orders', 'from', 'to','today'))->render();
    } elseif ($reportType === 'update_traking_couriers_report') {
        $orders = Order::with('courier')  
                 ->where('status', 'confirm') 
                 ->whereHas('courier', function($query) use ($from, $to) {
                     $query->whereNotNull('courier_name') 
                           ->whereNotNull('expected_delivery') 
                           ->where('is_return', 0) 
                           ->where('user_available', 1) 
                           ->where('is_received', 0)
                           ->whereBetween('updated_at', [$from, $to]);
                 })
                 ->withoutTrashed() 
                 ->get();

        $today = Carbon::now()->format('Y-m-d');    

        $view = View::make('admin.adminreportpdf.courier_tracking_management_pdf', compact('orders', 'from', 'to','today'))->render();
    } elseif ($reportType === 'returned_couriers_report') {
        $orders = Order::whereHas('courier', function ($query) use ($from, $to) {
                            $query->where('is_return', 1)
                                  ->where('is_received', 1)
                                  ->where('user_available', 1)
                                  ->where('status', 'returned')
                                  ->whereBetween('returned_at', [$from, $to]);
                        })
                        ->get();

        $today = Carbon::now()->format('Y-m-d');    

        $view = View::make('admin.adminreportpdf.returned_couriers_pdf', compact('orders', 'from', 'to','today'))->render();
    } elseif ($reportType === 'user_unavailable_report') {
        $orders = Order::with('courier')  
                 ->where('status', 'confirm') 
                 ->whereHas('courier', function($query) use ($from, $to) {
                     $query->where('is_return', 0) 
                           ->where('user_available', 0) 
                           ->where('is_received', 0)
                           ->whereBetween('user_unavailable_at', [$from, $to]);
                 })
                 ->withoutTrashed() 
                 ->get();

        $today = Carbon::now()->format('Y-m-d');    

        $view = View::make('admin.adminreportpdf.customer_unavailable_at_delivery_pdf', compact('orders', 'from', 'to','today'))->render();
    } elseif ($reportType === 'received_couriers_report') {
        $orders = Order::with('courier')  
                     ->where('status', 'confirm') 
                     ->whereHas('courier', function($query) use ($from, $to) {
                         $query->whereNotNull('courier_name') 
                               ->whereNotNull('expected_delivery') 
                               ->where('is_return', 0) 
                               ->where('user_available', 1) 
                               ->where('is_received', 1)
                               ->where('status', 'Delivered')
                               ->whereBetween('received_at', [$from, $to]);
                     })
                     ->withoutTrashed() 
                     ->get();

        $today = Carbon::now()->format('Y-m-d');    

        $view = View::make('admin.adminreportpdf.received_couriers_pdf', compact('orders', 'from', 'to','today'))->render();
    } elseif ($reportType === 'canceled_couriers_report') {
        $orders = Order::with('courier')  
                 ->where('status', 'cancel')
                 ->withoutTrashed() 
                 ->get();

        $today = Carbon::now()->format('Y-m-d');    

        $view = View::make('admin.adminreportpdf.canceled_orders_pdf', compact('orders', 'from', 'to','today'))->render();
    }

    if (!isset($view)) {
        abort(400, 'Invalid report type or no view available.');
    }

    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isPhpEnabled', true);

    $pdf = new Dompdf($options);
    $pdf->loadHtml($view);
    $pdf->setPaper('A4', 'portrait');
    $pdf->render();

    return $pdf->stream($reportType . '_' . now()->format('Ymd_His') . '.pdf');
}


    /***************************************/

    //Courier Received Successfully

    public function ReceivedCouriers()
    {
        $orders = Order::with('courier')  
                     ->where('status', 'confirm') 
                     ->whereHas('courier', function($query) {
                         $query->whereNotNull('courier_name') 
                               ->whereNotNull('expected_delivery') 
                               ->where('is_return', 0) 
                               ->where('user_available', 1) 
                               ->where('is_received', 1)
                               ->where('status', 'Delivered');
                     })
                     ->withoutTrashed() 
                     ->get();            

        return view('admin.pages.received_order', compact('orders'));
    }

    /***************************************/

    //Canceled Couriers page

    public function CanceledCouriers()
    {
        $orders = Order::with('courier')  
                 ->where('status', 'cancel')
                 ->withoutTrashed() 
                 ->get();

        return view('admin.pages.canceled_couriers', compact('orders'));
    }
}
