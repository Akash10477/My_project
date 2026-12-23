<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
@include('layouts.navbar')

<section class="py-5 bg-info">
    <div class="container">
    <div class="row align-items-center">
    <div class="col-lg-11">

<h1 class="fw-bold text-light"> Welcome to Dashboard!</h1>
 
   <p class="text-light fs-5 mt-3">Hello! </p>
<button class="btn btn-dark btn-lg mt-3"> Get Started</button>
      </div>
       </div>
      </div>

</section>

<section class="py-5">
<div class="container">
 <h2 class="fw-bold mb-4">Dashboard Overview</h2>
<div class="row">

<div class="col-lg-4 mb-3">

  <div class="card shadow border-0 rounded-3">
   <div class="card-body p-4">
    <h4 class="card-title fw-bold ">Profile</h4>
   
    <p class="card-text text-secondary">
                View and manage your personal profile.</p>

            <a href="" class="btn btn-success">
                View Profile
            </a>
       </div>
         </div>
         </div>

<div class="col-lg-4 mb-3">

  <div class="card shadow border-0 rounded-3">
   <div class="card-body p-4">
    <h4 class="card-title fw-bold ">Settings</h4>
   
      <p class="card-text text-secondary">
              Account settings</p>

            <a href="" class="btn btn-success">
               Go to Settings </a>
       </div>
         </div>
         </div>

            <div class="col-lg-4 mb-3">

  <div class="card shadow border-0 rounded-3">
   <div class="card-body p-4">
    <h4 class="card-title fw-bold ">Activity</h4>
   
      <p class="card-text text-secondary">
             Recent activity</p>

            <a href="" class="btn btn-success">
               Activity </a>
       </div>
         </div>
         </div>

        </div>

    </div>

</section>

@include('layouts.footer')
</body>
</html>