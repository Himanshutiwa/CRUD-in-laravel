<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Records</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body {
      background: linear-gradient(135deg, #667eea, #764ba2);
      min-height: 100vh;
      padding: 40px;
    }

    .table-card {
      background: rgba(255,255,255,0.9);
      border-radius: 18px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.2);
      overflow: hidden;
    }

    .table-header {
      background: linear-gradient(135deg, #667eea, #764ba2);
      color: #fff;
      padding: 15px 20px;
      font-size: 1.3rem;
      font-weight: 600;
    }

    .table thead {
      background: #f4f6ff;
    }

    .table th {
      text-transform: uppercase;
      font-size: 0.8rem;
      letter-spacing: 1px;
      color: #555;
    }

    .table tbody tr {
      transition: 0.3s;
    }

    .table tbody tr:hover {
      background: #eef1ff;
      transform: scale(1.01);
    }

    .action-btn {
      border-radius: 50%;
      width: 34px;
      height: 34px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      transition: 0.3s;
    }

    .action-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    }
  </style>
</head>
<body>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-lg-10">

      <div class="table-card">
        <div class="table-header">
          <i class="fa-solid fa-database me-2"></i> User Records
        </div>

        <div class="table-responsive p-3">
          <table class="table table-borderless align-middle mb-0">
            <thead>
              <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>City</th>
                <th class="text-center">Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($record as $rec)
              <tr>
                <td><span class="badge bg-dark">{{ $rec->id }}</span></td>
                <td class="fw-semibold">{{ $rec->name }}</td>
                <td>{{ $rec->email }}</td>
                <td>{{ $rec->phone }}</td>
                <td>
                  <span class="badge bg-primary-subtle text-primary px-3 py-2">
                    {{ $rec->city }}
                  </span>
                </td>
                 <td class="text-center">
                  <a href="{{ route('update',$rec->id) }}" class="btn btn-success btn-sm action-btn me-1">
                    <i class="fa-solid fa-pen-to-square"></i>
                  </a>
                  <a href="{{ route('delete',$rec->id) }}" class="btn btn-danger btn-sm action-btn">
                    <i class="fa-solid fa-trash"></i>
                  </a>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>

      </div>

    </div>
  </div>
</div>

</body>
</html>
