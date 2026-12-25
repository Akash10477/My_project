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

<form action="/login" method="POST" id="loginForm">
 @csrf
 <div class="mb-3">
             <label class="form-label">Email<span class="text-danger">*</span></label>
              <input type="email" name="email" class="form-control" id="email" placeholder= "Enter your Email">
             <small id="emailError" class="text-danger" style="font-size: 0.9rem;"></small>
            </div>
     <div class="mb-3">
               <label class="form-label">Password <span class="text-danger">*</span></span></label>
                <input type="password" name="password" class="form-control" id="password" placeholder= "Enter your Password">
            <small id="passwordError" class="text-danger" style="font-size: 0.9rem;"></small>
            </div>
     <button type="submit" name="submit" class="btn btn-success w-25 d-block mx-auto py-2">
    Login
</button>

    </form>
    <p class="text-center mt-3"> No account yet?
    <a href="/register" class="text-success text-decoration-none">Register</a></p>

 </div>
  </div>
 </div>
</div>
 </div>
<script src="{{ asset('js/login.js') }}"></script>
 @if ($errors->any())
<script>
    
    document.getElementById("passwordError").innerHTML = "Wrong Password";
</script>
@endif
</body>
</html>
