<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CreateUser</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="{{asset('css\login.css')}}">
</head>
<body>
<div class="container-fluid h-100" style="background-color:lightblue">
        <div class="row h-100 ">
            <div class="col-md-4  d-flex align-items-center offset-4" style="background-color:lightblue">
                <div class="container-fluid" style="background-color:lightgray; box-shadow: 5px 5px;">
                    <div class="my-3 ">
                        <label for="emailInput" class="form-label" style="color:orange; font-weight: bold;">Adresse Email</label>
                        <input type="email" class="form-control" id="emailInput" placeholder="name@example.com">
                    </div>
                    <br>
                    <div class="mb-3">
                        <label for="pswInput" class="form-label" style="color:orange; font-weight: bold;">Mot de passe</label>
                        <input type="password" class="form-control" id="pswInput">
                    </div>
                    <div class="mb-3">
                        <label for="pswInput" class="form-label" style="color:orange; font-weight: bold;">Confirmer le mot de passe</label>
                        <input type="password" class="form-control" id="pswInput">
                    </div>
                    <br>
                    <br>
                    <div class="mt-2">
                        <button type="submit" class="btn btn-dark btn-lg mb-3">Confirmer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>