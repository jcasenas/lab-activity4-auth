<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ url('/dashboard') }}">AuthTest</a>
        <div class="ms-auto">
            <form method="POST" action="{{ url('/logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-10">

            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <h4>Welcome back, {{ auth()->user()->name }}!</h4>
                </div>

                <div class="card-body">
                    <div class="alert alert-info">
                        You are logged in with <strong>{{ auth()->user()->email }}</strong>
                    </div>

                    <p class="lead">This is the dashboard page.</p>

                    <!-- You can add more content here later -->
                    <div class="mt-4">
                        <a href="#" class="btn btn-primary">My Profile</a>
                        <a href="#" class="btn btn-outline-secondary">Settings</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>