
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

 <div class="container mt-5">
   <div class="row justify-content-center align-items-center">
     <div class="col-lg-5">
 <div class="card shadow border-0 rounded-4">
    <div class="card-body p-4">
<h2 class="text-center mb-4 fw-bold text-success">  Login Here!</h2>

<form action="/login" method="POST">
 @csrf
<div class="mb-3">
    <label class="form-label fw-semibold"> Email Address </label>
    <input type="email" name="email" class="form-control form-control-lg" placeholder="Enter your email">
</div>

<div class="mb-4">
    <label class="form-label fw-semibold"> Password </label>
     <input type="password" name="password" class="form-control form-control-lg" placeholder="Enter your password">
</div>

    <button type="submit" class="btn btn-success btn-lg w-100"> Login </button>

    </form>

 </div>
  </div>
 </div>
</div>
 </div>

</body>
</html>
