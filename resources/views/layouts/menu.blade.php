<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">CRUD App</a>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('categoria.index') }}">
                        <i class="fas fa-tags"></i> Categorías
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('productos.index') }}">
                        <i class="fas fa-boxes"></i> Productos
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
