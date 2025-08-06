<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Main Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #f5f7fa, #c3cfe2);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .card {
      width: 90%;
      max-width: 500px;
      border-radius: 1rem;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .btn-custom {
      padding: 0.75rem 1.5rem;
      font-size: 1.1rem;
      border-radius: 0.5rem;
      width: 100%;
    }

    .btn-department {
      background-color: #6c63ff;
      color: white;
    }

    .btn-department:hover {
      background-color: #5a52e0;
      color:blue;
    }

    .btn-faculty {
      background-color: #ff6f61;
      color: white;
    }

    .btn-faculty:hover {
      background-color: #e05c50;
      color:blue;
    }
  </style>
</head>
<body>

  <div class="card text-center p-4">
    <h2 class="mb-4 fw-bold">University Dashboard</h2>

    <div class="d-grid gap-3">
      <a href="{{ route('fetch.dept')}}" class="btn btn-custom btn-department">Go to Department </a>
      <a href="{{ route('fetch.faculty')}}" class="btn btn-custom btn-faculty">Go to Faculty </a>
    </div>
  </div>

</body>
</html>
