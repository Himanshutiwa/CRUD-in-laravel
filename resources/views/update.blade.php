<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Registration</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

 <link rel="stylesheet" href="/style.css">
</head>
<body>

<div class="col-md-5 col-lg-4">
  <div class="register-card">

    <div class="register-header">
      <i class="fa-solid fa-user-plus me-2"></i> Create Account
    </div>

    <div class="p-4">
      <form action="{{ route('update', $data->id) }}" method="POST">
        @csrf

        <!-- Name -->
        <div class="mb-3 position-relative">
          <i class="fa-solid fa-user input-icon"></i>
          <input type="text" name="name" class="form-control" placeholder="Full Name" value="{{$data->name}}">
          @error('name')
            <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>

        <!-- Email -->
        <div class="mb-3 position-relative">
          <i class="fa-solid fa-envelope input-icon"></i>
          <input type="email" name="email" class="form-control" placeholder="Email Address" value="{{$data->email }}">
          @error('email')
            <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>

        <!-- Phone -->
        <div class="mb-3 position-relative">
          <i class="fa-solid fa-phone input-icon"></i>
          <input type="text" name="phone" class="form-control" placeholder="Phone Number" value="{{ $data->phone }}">
          @error('phone')
            <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>



        <!-- City -->
        <div class="mb-4 position-relative">
          <i class="fa-solid fa-city input-icon"></i>
          <input type="text" name="city" class="form-control" placeholder="City" value="{{$data->city }}">
          @error('city')
            <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>

        <!-- Button -->
        <button type="submit" class="btn btn-custom w-100">
          Update Now <i class="fa-solid fa-arrow-right ms-2"></i>
        </button>

      </form>
    </div>

  </div>
</div>

</body>
</html>
