<div class="d-flex align-items-center p-2 border-bottom-light">
    <div class="col-8">
        <img height="80px" width="40px" src="{{asset('img/EduFunLogo.jpeg')}}" alt="Logo EduFun">
    </div>
    <div class="col-4 justify-content-between">
        <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="{{ route('category', $cat=1)}}" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Category</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('category', $cat=1)}}">Data Science</a></li>
                        <li><a class="dropdown-item" href="{{ route('category', $cat=2)}}">Network Security</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('writers')}}">Writers</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('about')}}">About Us</a>
                </li>
            </ul>
            </div>
        </div>
        </nav>
    </div>
</div>