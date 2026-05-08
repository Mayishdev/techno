<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop Owner Dashboard</title>
    <style>
        /* General Setup */
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            color: #333;
        }

        /* Top Navigation Bar */
        .navbar {
            background-color: #ffffff;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }

        .navbar h1 {
            margin: 0;
            font-size: 20px;
            color: #4A90E2;
        }

        .nav-actions {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        /* Container */
        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden; /* Rounds the corners of the table */
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }

        th {
            background-color: #f1f5f9;
            color: #475569;
            font-weight: 600;
            text-align: left;
            padding: 15px;
            border-bottom: 2px solid #e2e8f0;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        tr:hover {
            background-color: #f8fafc;
        }

        /* Image styling */
        .product-img {
            border-radius: 4px;
            object-fit: cover;
            border: 1px solid #eee;
        }

        /* Button & Link Styling */
        .btn {
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 500;
            display: inline-block;
            cursor: pointer;
            border: none;
            transition: 0.2s;
        }

        .btn-add {
            background-color: #4A90E2;
            color: white;
        }

        .btn-add:hover { background-color: #357ABD; }

        .btn-edit {
            background-color: #f1f5f9;
            color: #475569;
            margin-right: 5px;
        }

        .btn-edit:hover { background-color: #e2e8f0; }

        .btn-delete {
            background-color: #fee2e2;
            color: #b91c1c;
        }

        .btn-delete:hover { background-color: #fecaca; }

        .btn-logout {
            background-color: transparent;
            color: #666;
            border: 1px solid #ccc;
        }

        .btn-logout:hover { background-color: #eee; }

        /* Actions column */
        .actions-cell {
            display: flex;
            align-items: center;
        }

        form {
            display: inline;
        }

        /* Badge for Status */
        .status-badge {
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: bold;
        text-transform: uppercase;
        }
        .status-pending { background: #fef3c7; color: #92400e; } /* Yellow */
        .section-title { margin-top: 50px; margin-bottom: 20px; border-bottom: 2px solid #4A90E2; display: inline-block; padding-bottom: 5px;}
    </style>
</head>
<body>

    <div class="navbar">
        <h1>Shop Management</h1>
        <div class="nav-actions">
            <a href="{{ route('products.create') }}" class="btn btn-add">+ Add Product</a>
            
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-logout">Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        <h2>Product List</h2>

        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <td>
                        @if($product->image)
                            <img src="/images/{{ $product->image }}" width="60" height="60" class="product-img">
                        @else
                            <div style="width:60px; height:60px; background:#eee; border-radius:4px;"></div>
                        @endif
                    </td>
                    <td><strong>{{ $product->name }}</strong></td>
                    <td>PHP {{ number_format($product->price, 2) }}</td>
                    <td class="actions-cell" style="justify-content: flex-end;">
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-edit">Edit</a>

                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Delete this product?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <h2 class="section-title">Customer Orders</h2>
<table>
    <thead>
        <tr>
            <th>Customer</th>
            <th>Product</th>
            <th>Quantity</th>
            <th>Total Price</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        @foreach($orders as $order)
        <tr>
            <td>{{ $order->user->name }}</td>
            <td>{{ $order->product->name }}</td>
            <td>{{ $order->quantity }}</td>
            <td>PHP {{ number_format($order->product->price * $order->quantity, 2) }}</td>
            <td>{{ $order->created_at->format('M d, Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@if($orders->isEmpty())
    <p style="text-align: center; color: #999;">No active orders yet.</p>
@endif


<h2 class="section-title">Custom Craft Inquiries</h2>
<table>
    <thead>
        <tr>
            <th>Customer</th>
            <th>Requested Item</th>
            <th>Requirements</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        @foreach($customInquiries as $inquiry)
        <tr>
            <td>{{ $inquiry->user->name }}</td>
            <td><strong>{{ $inquiry->item_name }}</strong></td>
            <td><small>{{ $inquiry->requirements }}</small></td>
            <td><span class="status-badge status-pending">{{ $inquiry->status }}</span></td>
            <td>{{ $inquiry->created_at->format('M d, Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@if($customInquiries->isEmpty())
    <p style="text-align: center; color: #999;">No custom requests at the moment.</p>
@endif

        @if($products->isEmpty())
            <p style="text-align: center; color: #999; margin-top: 40px;">No products found. Start by adding one!</p>
        @endif
    </div>

</body>
</html>