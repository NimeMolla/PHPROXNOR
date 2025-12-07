<!doctype html>
<html>

<head>
    <meta charset="utf-8" />
    <title>Roxnor - Submission System</title>
    <link rel="stylesheet" href="/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <header>
        <!-- <nav>
            <?php if (!empty($_SESSION['user_id'])): ?>
                <a href="/submission/create">New Submission</a> |
                <a href="/submission/list">Reports</a> |
                <span>Hello, <?= htmlspecialchars($_SESSION['user_name']) ?></span> |
                <a href="/logout">Logout</a>
            <?php else: ?>
                <a href="/login">Login</a> |
                <a href="/signup">Signup</a>
            <?php endif; ?>
        </nav> -->

        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Roxnor</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <?php if (!empty($_SESSION['user_id'])): ?>
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="/submission/create">New Submission</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/submission/list">Reports</a>
                            </li>
                            <span class="nav-link">Hello, | <?= htmlspecialchars($_SESSION['user_name']) ?></span>
                            <li class="nav-item">
                                <a class="nav-link" href="/logout">Logout</a>
                            </li>
                        </ul>
                    <?php else: ?>
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link" href="/login">Login |</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/signup">Signup</a>
                            </li>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </header>
    <main>