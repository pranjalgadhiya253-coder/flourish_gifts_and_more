@extends('admin.layout.admin-master')

@section('content')
<div id="loader">
  <div class="circle-loader"></div>
</div>
<div class="main-admin-palen-body">
  <div class="sidenev">
    <div class="admin-panel-company-logo">
      <img src="{{ asset('images/logo.png') }}">
    </div>
    <div class="sidenav">
      <ul>
        <li><a href="{{ route('dashboard') }}"><i class="fa-brands fa-intercom" id="tag"></i><p class="menu_list">Dashboard</p></a></li>
        <li><a href="{{ route('popularproduct_crud') }}"><i class="fa fa-cubes" id="tag"></i><p class="menu_list">Popular Products</p></a></li>
        <li><a href="{{ route('blog_crud') }}"><i class="fa-solid fa-blog" id="tag"></i><p class="menu_list">Blogs</p></a></li>
        <li><a href="{{ route('orders_crud') }}"><i class="fa-solid fa-boxes-packing" id="tag"></i><p class="menu_list">Orders</p></a></li>
        <li><a><i class="fa-solid fa-layer-group" id="tag"></i><p class="menu_list" id="flip">Collections</p></a></li>
        <div class="collections-categories" id="panel">
          <div class="admin-categorie-option"><a href="{{ route('macrameproducts_crud') }}"><i class="fa-solid fa-stop"></i><p>Macrame products</p></a></div>
          <div class="admin-categorie-option"><a href="{{ route('plants_crud') }}"><i class="fa-solid fa-stop"></i><p>Plants</p></a></div>
          <div class="admin-categorie-option"><a href="{{ route('customizedproducts_crud') }}"><i class="fa-solid fa-stop"></i><p>Customized products</p></a></div>
          <div class="admin-categorie-option"><a href="{{ route('giftboxhampers_crud') }}"><i class="fa-solid fa-stop"></i><p>Gift box hampers</p></a></div>
          <div class="admin-categorie-option"><a href="{{ route('beautyandgrooming_crud') }}"><i class="fa-solid fa-stop"></i><p>Beauty and Grooming</p></a></div>
        </div>
        <li class="logout_i">
          <form method="POST" action="{{ route('admin_logout') }}">
            @csrf
            <i class="fa-solid fa-arrow-right-from-bracket" id="logout_tag"></i>
            <button type="submit" class="menu_logout_button"><p class="menu_list">Logout</p></button>
          </form>
        </li>
      </ul>
    </div>
  </div>
  <div class="main-body">
   <div class="orders-sections">
    <div class="orders-management-system-tables">
      <div class="main-tables-frame-section">
        <div class="tables-frame">
          <h3>upi payment pending</h3>
          <p>{{ session('upipaymentpending_count', 0) }}</p>
          <button onclick="window.location='{{ route('pendingupipayment') }}'">Show Data</button>
          <button href="#" id="adminreport" class="generate-btn" style="background: #ef852f;">Report</button>
        </div>
        <div class="admin-report-section" id="adminreportsection">  
          <form method="POST" action="{{ route('report.filter') }}">
            @csrf
            <div class="admin-report-section-inputs">
              <div>
                <label>From Date:</label><br>
                <input type="date" name="from_date" required>
              </div>

              <div>
                <label>To Date:</label><br>
                <input type="date" name="to_date"><br>
              </div>
            </div>
            <select name="report_type" required style="display: none;">
                <option value="upi_pending_report" selected>UPI Payment Pending</option>
            </select>

            <button type="submit">Generate Report</button>
            </form>
        </div>
      </div>

      <div class="main-tables-frame-section">
        <div class="tables-frame">
          <h3>Assign Couriers</h3>
          <p>{{ session('assignorder_count', 0) }}</p>
          <button onclick="window.location='{{route('assign_couriers')}}'">Show Data</button>
          <button href="#" id="adminreport" class="generate-btn" style="background: #ef852f;">Report</button>
        </div>
        <div class="admin-report-section" id="adminreportsection">  
          <form method="POST" action="{{ route('report.filter') }}">
            @csrf
            <div class="admin-report-section-inputs">
              <div>
                <label>From Date:</label><br>
                <input type="date" name="from_date" required>
              </div>

              <div>
                <label>To Date:</label><br>
                <input type="date" name="to_date"><br>
              </div>
            </div>
            <select name="report_type" required style="display: none;">
                <option value="unassign_couriers_report" selected>Unassign Couriers</option>
            </select>

            <button type="submit">Generate Report</button>
            </form>
        </div>
      </div>

      <div class="main-tables-frame-section">
        <div class="tables-frame">
          <h3>Update Couriers Tracking</h3>
          <p>{{ session('updatetracking_count', 0) }}</p>
          <button onclick="window.location='{{route('updatetracking')}}'">Show Data</button>
          <button href="#" id="adminreport" class="generate-btn" style="background: #ef852f;">Report</button>
        </div>
        <div class="admin-report-section" id="adminreportsection">  
          <form method="POST" action="{{ route('report.filter') }}">
            @csrf
            <div class="admin-report-section-inputs">
              <div>
                <label>From Date:</label><br>
                <input type="date" name="from_date" required>
              </div>

              <div>
                <label>To Date:</label><br>
                <input type="date" name="to_date"><br>
              </div>
            </div>
            <select name="report_type" required style="display: none;">
                <option value="update_traking_couriers_report" selected>Update Tracking Couriers</option>
            </select>

            <button type="submit">Generate Report</button>
            </form>
        </div>
      </div>

      <div class="main-tables-frame-section">
        <div class="tables-frame">
          <h3>Returned Orders</h3>
          <p>{{ session('returnorder_count', 0) }}</p>
          <button onclick="window.location='{{route('return_orders')}}'">Show Data</button>
          <button href="#" id="adminreport" class="generate-btn" style="background: #ef852f;">Report</button>
        </div>
        <div class="admin-report-section" id="adminreportsection">  
          <form method="POST" action="{{ route('report.filter') }}">
            @csrf
            <div class="admin-report-section-inputs">
              <div>
                <label>From Date:</label><br>
                <input type="date" name="from_date" required>
              </div>

              <div>
                <label>To Date:</label><br>
                <input type="date" name="to_date"><br>
              </div>
            </div>
            <select name="report_type" required style="display: none;">
                <option value="returned_couriers_report" selected>Returned Couriers</option>
            </select>

            <button type="submit">Generate Report</button>
            </form>
        </div>
      </div>

      <div class="main-tables-frame-section">
        <div class="tables-frame">
          <h3>User unavailable</h3>
          <p>{{ session('userunavailable_count', 0) }}</p>
          <button onclick="window.location='{{route('userunavailable')}}'">Show Data</button>
          <button href="#" id="adminreport" class="generate-btn" style="background: #ef852f;">Report</button>
        </div>
        <div class="admin-report-section" id="adminreportsection">  
          <form method="POST" action="{{ route('report.filter') }}">
            @csrf
            <div class="admin-report-section-inputs">
              <div>
                <label>From Date:</label><br>
                <input type="date" name="from_date" required>
              </div>

              <div>
                <label>To Date:</label><br>
                <input type="date" name="to_date"><br>
              </div>
            </div>
            <select name="report_type" required style="display: none;">
                <option value="user_unavailable_report" selected>User Unavailable</option>
            </select>

            <button type="submit">Generate Report</button>
            </form>
        </div>
      </div>

      <div class="main-tables-frame-section">
        <div class="tables-frame">
          <h3>Received Couriers</h3>
          <p>{{ session('receivedcouriers_count', 0) }}</p>
          <button onclick="window.location='{{route('receivedcouriers')}}'">Show Data</button>
          <button href="#" id="adminreport" class="generate-btn" style="background: #ef852f;">Report</button>
        </div>
        <div class="admin-report-section" id="adminreportsection">  
          <form method="POST" action="{{ route('report.filter') }}">
            @csrf
            <div class="admin-report-section-inputs">
              <div>
                <label>From Date:</label><br>
                <input type="date" name="from_date" required>
              </div>

              <div>
                <label>To Date:</label><br>
                <input type="date" name="to_date"><br>
              </div>
            </div>
            <select name="report_type" required style="display: none;">
                <option value="received_couriers_report" selected>Received Couriers</option>
            </select>

            <button type="submit">Generate Report</button>
            </form>
        </div>
      </div>

      <div class="main-tables-frame-section">
        <div class="tables-frame">
          <h3>Canceled Orders</h3>
          <p>{{ session('canceledcouriers_count', 0) }}</p>
          <button onclick="window.location='{{route('canceledcouriers')}}'">Show Data</button>
          <button href="#" id="adminreport" class="generate-btn" style="background: #ef852f;">Report</button>
        </div>
        <div class="admin-report-section" id="adminreportsection">  
          <form method="POST" action="{{ route('report.filter') }}">
            @csrf
            <div class="admin-report-section-inputs">
              <div>
                <label>From Date:</label><br>
                <input type="date" name="from_date" required>
              </div>

              <div>
                <label>To Date:</label><br>
                <input type="date" name="to_date"><br>
              </div>
            </div>
            <select name="report_type" required style="display: none;">
                <option value="canceled_couriers_report" selected>Canceled Couriers</option>
            </select>

            <button type="submit">Generate Report</button>
            </form>
        </div>
      </div>

    </div>
   </div>
  </div>
</div>
@endsection
