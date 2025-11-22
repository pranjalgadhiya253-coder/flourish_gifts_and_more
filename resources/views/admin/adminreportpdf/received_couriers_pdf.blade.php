<!DOCTYPE html>
<html>
<head>
    <title>UPI Payment Pending Orders</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            margin: 0;
            padding: 0;
        }
        h2 {
            text-align: center;
            margin-bottom: 6%;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table th, table td {
            padding: 8px;
            text-align: left;
            border: 1px solid black;
            text-align: center;
        }
        p:nth-of-type(2){
            margin-top: 20px;
        }
        hr {
            margin: 24px 0px;
        }
    </style>
</head>
<body>

    <h2><b>Title:</b>Received Couriers Report</h2>
    <p><b>Report Generated On: {{ \Carbon\Carbon::parse($today)->format('d M Y') }}</b></p>
    <p><b>Prepared by:</b> Krishna Soni – Team Leader</p>
    <p><b>Prepared by:</b> {{ session('first_name') ?? 'Firstname' }} {{ session('last_name') ?? 'Lastname' }}</p>
    <p><b>Report Type:</b> Received Couriers Analysis</p>
    <p><b>Period Covered:</b> {{ \Carbon\Carbon::parse($from)->format('d M Y') }} to {{ \Carbon\Carbon::parse($to)->format('d M Y') }}</p>

    <hr>
    <h3>All Details:</h3>
    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer Name</th>
                <th>Courier Name</th>
                <th>Total Amount</th>
                <th>Delivery Status</th>
                <th>Expected Delivery Date</th>
                <th>Received Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->register->first_name}} {{ $order->register->last_name}}</td>
                    <td>{{ $order->courier->courier_name }}</td>
                    <td>{{ $order->total_amount }}</td>
                    <td>{{ $order->courier->status }}</td>
                    <td>
                        {{ $order->courier && $order->courier->expected_delivery 
                            ? \Carbon\Carbon::parse($order->courier->expected_delivery)->format('d/m/Y') 
                            : 'N/A' 
                        }}
                    </td>
                    <td>
                        {{ $order->courier && $order->courier->expected_delivery 
                            ? \Carbon\Carbon::parse($order->courier->received_at)->format('d/m/Y') 
                            : 'N/A' 
                        }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <hr>

    <h3>Shop Details:</h3>

    <p><b>Address:</b>8, Shreeji Estate, Near Gota Railway Crossing, Gota, Gandhi Nagar,Ahmedabad-382481,Gujarat.</p>
    <p><b>Phone Number:</b>7927605122 | 9525123157</p>
    <p><b>Site:</b>www.flourishgiftsandmore.com</p>
    <p><b>Email:</b>flourishgiftsandmore@gmail.com</p>

</body>
</html>
