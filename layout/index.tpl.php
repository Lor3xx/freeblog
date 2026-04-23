<!doctype html>
<html lang="en" class="h-100">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="A blogging platform">
        <meta name="author" content="Lorenzo">
        
        <title>Free blog</title>

        <link href='https://fonts.googleapis.com/css?family=Noto+Sans' rel='stylesheet'>

        <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css' integrity='sha512-SzlrxWUlpfuzQ+pcUCosxcglQRNAq/DZjVsC0lE40xsADsfeQoEypE+enwcOiGjk/bSuGGKHEyjSoQ1zVisanQ==' crossorigin='anonymous' referrerpolicy='no-referrer' />

        <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.2/dist/css/bootstrap.min.css' rel='stylesheet'>
        <link href='css/style.css' rel='stylesheet'>
    </head>

    <body class="d-flex flex-column h-100">
        
        <header>
        <!-- Fixed navbar -->
            <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
                <div class="container-fluid">
                    <a class="navbar-brand" href="#">Free blog</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    
                    
                    <div class="collapse navbar-collapse" id="navbarCollapse">
                        <?php if (isUserLoggedIn()): ?>
                        <ul class="navbar-nav me-auto mb-2 mb-md-0">
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="/">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/posts">Posts</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/posts/create">New Post</a>
                            </li>
                        </ul>

                        <ul class="navbar-nav mb-2 mb-md-0 align-items-center">

                            <!-- Welcome -->
                            <li class="nav-item">
                                <span class="nav-link text-white">
                                    Welcome <?= htmlspecialchars(getUserData()['username'] ?? 'User'); ?>
                                </span>
                            </li>

                            <!-- Logout -->
                            <li class="nav-item">
                                <form action="/auth/logout" method="POST" class="d-inline">
                                    <button type="submit" class="btn btn-sm btn-outline-light ms-2">
                                        Logout
                                    </button>
                                </form>
                            </li>

                        </ul>
                        <?php else:  ?>
                        <ul class="navbar-nav me-auto mb-2 mb-md-0">
                            <li class="nav-item">
                                <a class="nav-link" href="/posts">Posts</a>
                            </li>
                        </ul>
                        <ul class="navbar-nav mb-2 mb-md-0 align-items-right">
                            <li class="nav-item">
                                <form action="/auth/login" method="GET" class="d-inline">
                                    <button type="submit" class="btn btn-sm btn-outline-light ms-2">
                                        Login
                                    </button>
                                </form>
                            </li>
                            <li class="nav-item">
                                <form action="/auth/signup" method="GET" class="d-inline">
                                    <button type="submit" class="btn btn-sm btn-outline-light ms-2">
                                        Register
                                    </button>
                                </form>
                            </li>
                        </ul>
                        <?php endif; ?>
                    </div>

                </div>
            </nav>
        </header>

        <!-- Begin page content -->
        <main class="flex-shrink-0">
            <div class='container mt-5 p-3'>
                <!-- Messaggio errore/successo -->
                <?php
                if (isset($_SESSION['message'])) {
                    $alertType = $_SESSION['success'] ? 'success' : 'danger';
                    $message = $_SESSION['message'];
                    unset($_SESSION['message'], $_SESSION['success']);
                    ?>
                    
                    <div id="alertMessage" class="p-4 mt-2 text-center alert alert-<?= $alertType ?? 'success' ?>">
                        <h3><?=  $message ?? '' ?></h3>
                    </div>
                    
                <?php
                }
                ?>
                <?= $this->content ?>
            </div>
        </main>

        <footer class="footer mt-auto py-3 bg-light">
            <div class="container">
                <span class="text-muted">&copy;Lore <?= date('Y') ?></span>
            </div>
        </footer>

        <script src='https://cdn.jsdelivr.net/npm/bootstrap@5.2/dist/js/bootstrap.bundle.min.js'></script>

        <script>
            // Auto-hide message after 2 seconds
            setTimeout(() => {
                const message = document.getElementById('alertMessage');
                if (message) {
                    message.style.transition = 'opacity 0.5s ease-out';
                    message.style.opacity = '0';
                    setTimeout(() => message.remove(), 500);
                }
            }, 2000);
        </script>
    </body>
</html>
