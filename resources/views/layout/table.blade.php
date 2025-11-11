<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Hello, world!</title>
  </head>
  <body>
    <x-navbar></x-navbar>
    
    <h1 style="text-align: center;" class="text-primary">Ini adalah table sederhana</h1>
      @yield("Container")

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <div class="container my-5 p-4 shadow-sm bg-light">
        <h2 class="mb-4">Contoh Form</h2>  
        <div class="mb-3">
            <label for="exampleFormControlInput1" class="form-label">Email address</label>
            <input type="email" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com">
        </div>

        <div class="mb-3">
            <label for="exampleFormControlInput1" class="form-label">Nama Lengkap</label>
            <input type="string" class="form-control" id="exampleFormControlInput1" placeholder="Adit Suroso">
        </div>

        <div class="mb-3">
            <label for="exampleFormControlInput1" class="form-label">Fakultas </label>
            <input type="string" class="form-control" id="exampleFormControlInput1" placeholder="Teknik">
        </div>

        <div class="mb-3">
            <label for="exampleFormControlInput1" class="form-label">Prodi</label>
            <input type="string" class="form-control" id="exampleFormControlInput1" placeholder="Mesin">
        </div>
        
        <div class="mb-3"> 
            <label for="inputPassword" class="form-label">Password</label> 
            <input type="password" class="form-control" id="inputPassword" placeholder="************">
        </div>
        
        <input class="btn btn-primary" type="submit" value="Submit">

    </div>

  </body>
</html>