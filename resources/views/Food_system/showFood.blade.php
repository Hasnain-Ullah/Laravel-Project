<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Show Food Items</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
    }
    .card {
      border-radius: 1rem;
      box-shadow: 0 0.75rem 1.5rem rgba(0, 0, 0, 0.1);
    }
    div button {
      margin: 50px 0px -40px 140px;
    }
    .table img {
      width: 100px;
      height: auto;
      border-radius: 0.5rem;
    }
  </style>
</head>
<body>
  <div>
    <a href="{{ route('item.page')}}"><button class="btn btn-primary">Select an Items</button></a>
  </div>

  <div class="container py-5">
    <div class="card p-4">
      <h2 class="text-center mb-4">🍽️ Food Items</h2>

      <!-- Success Message -->
      @if(session('success'))
        <div class="alert alert-success text-center">
          {{ session('success') }}
        </div>
      @endif

      <!-- Table -->
      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
          <thead class="table-dark">
            <tr>
              <th scope="col">S.No</th>
              <th scope="col">Name</th>
              <th scope="col">Price</th>
              <th scope="col">Image</th>
              <th colspan="3">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($items as $item)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->name_items }}</td>
                <td>₹{{ number_format($item->price_items, 2) }}</td>
                <td><img src="{{ Storage::url($item->image_items) }}" alt="{{ $item->name_items }}"></td>
                <td style="width:260px;"><a href="{{ route('show.item.data',$item->id) }}" class="btn btn-success">View</a>
                <a href="{{ route('delete.item',$item->id)}}" onclick="return confirm('Are you sure you want to delete this record?')" class="btn btn-danger">Delete</a>
                <a href="{{ route('customer.data',$item->id) }}" class="btn btn-primary">Order</a></td>
              </tr>
              @empty
                <tr>
                  <td colspan="5" class="text-center">No items found.</td>
                </tr>
            @endforelse
          </tbody>
        </table>
      </div>

    </div>
  </div>
  

</body>
</html>
