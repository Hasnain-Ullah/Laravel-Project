<!DOCTYPE html>
<html>
<head>
    <title>Order Confirmation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h3 class="mb-0">Order Confirmation</h3>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>Customer Information</h5>
                        <p><strong>Name:</strong> {{ $orderItems->customer_name }}</p>
                        <p><strong>Phone:</strong> {{ $orderItems->phone }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5>Order Details</h5>
                        <p><strong>Order ID:</strong> {{ $orderItems->id }}</p>
                        <p><strong>Date:</strong> {{ $orderItems->created_at->format('Y-m-d H:i') }}</p>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>Item</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ $items->name_items }}</td>
                                <td>₹{{ number_format($items->price_items, 2) }}</td>
                                <td>{{ $orderItems->quantity }}</td>
                                <td>₹{{ number_format($orderItems->amount, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="text-end mt-4">
                    <a href="{{ url('food/item/show') }}" class="btn btn-primary">
                        Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>