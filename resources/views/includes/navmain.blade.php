<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Blog</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
      data-bs-target="#navbarLoginRegister">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarLoginRegister">
      <ul class="navbar-nav ms-auto">

        <li class="nav-item">
          <a class="nav-link" href="{{route('login')}}">Login</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="{{route('register')}}">Register</a>
        </li>

      </ul>
    </div>
  </div>
</nav>
