<nav class="navbar navbar-dark bg-dark sticky-top flex-md-nowrap shadow">
    <div class="container-fluid">
        <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="#">MyApp</a>
        <div class="navbar-nav">
            <div class="nav-item text-nowrap">
                <span class="nav-link text-white">Hello, <?= $_SESSION['username'] ?? 'User'; ?></span>
            </div>
        </div>
    </div>
</nav>