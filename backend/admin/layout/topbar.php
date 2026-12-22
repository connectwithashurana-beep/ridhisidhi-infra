<div class="main-panel">
    <div class="main-header">
        <div class="main-header-logo">
            <div class="logo-header" data-background-color="dark">
                <a href="properties.php" class="logo admin-brand">Ridhi Sidhi&nbsp;<b>Infra</b></a>
                <div class="nav-toggle">
                    <button class="btn btn-toggle toggle-sidebar" aria-label="Toggle menu"><i class="gg-menu-right"></i></button>
                    <button class="btn btn-toggle sidenav-toggler" aria-label="Toggle menu"><i class="gg-menu-left"></i></button>
                </div>
                <button class="topbar-toggler more" aria-label="More"><i class="gg-more-vertical-alt"></i></button>
            </div>
        </div>
        <nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
            <div class="container-fluid">
                <ul class="navbar-nav topbar-nav ms-auto align-items-center">
                    <li class="nav-item topbar-user dropdown hidden-caret">
                        <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                            <i class="fas fa-user-circle fs-4 me-2"></i><span class="fw-bold"><?= e($_SESSION['userids']) ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-user">
                            <li><a class="dropdown-item" href="accounts.php">Admins &amp; Users</a></li>
                            <li><a class="dropdown-item" href="password.php">Change Password</a></li>
                            <li><a class="dropdown-item" href="../logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
