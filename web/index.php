<!DOCTYPE html>
<html lang="ru-ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href="/IV1-23-1.loc/">
    <title>НОВОСТИ - НЕДЕЛИ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"
        defer></script>
    <link rel="shortcut icon" href="img/favicon.png" type="image/png">
    <link rel="stylesheet" href="css/main.css">
    <script src="web/js/script.js?v=11" defer></script>
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container">
                <a class="navbar-brand" href="main.html"><img src="img/favicon.svg" alt="Логотип">
                    <h2>НОВОСТИ</h2>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" href="/IV1-23-1.loc/articles">Статьи</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">О нас</a>
                        </li>
                    </ul>
                    <form class="d-flex" role="search" action="article/search">
                        <input class="form-control me-2" type="search" placeholder="Поиск..." aria-label="Search"
                            name="q" />
                        <button class="btn btn-dark" type="submit">Найти</button>
                    </form>
                </div>
            </div>
        </nav>
    </header>

    <main class="container mt-4">
        <button type="button" class="btn btn-primary mb-2 p-2 rounded-4 fs-4 w-100" data-bs-toggle="modal" data-bs-target="#exampleModal">
            Создать статью
        </button>

        <ul class="articles list-unstyled row mt-3"></ul>

        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Создание статьи</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                    </div>
                    <div class="modal-body">
                        <form id="createArticleForm" enctype="multipart/form-data" method="post">
                            <div class="mb-3">
                                <label for="title" class="form-label">Заголовок</label>
                                <input type="text" name="name" class="form-control" id="title" required>
                            </div>

                            <div class="mb-3">
                                <label for="text" class="form-label">Текст статьи</label>
                                <textarea class="form-control" name="text" id="text" rows="3" required></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="file" class="form-label">Файл</label>
                                <input type="file" name="file" class="form-control" id="file">
                            </div>
                            <button type="submit" class="btn btn-primary w-100 rounded-4">Отправить</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>


        <div class="modal fade" id="editArticleModal" tabindex="-1" aria-labelledby="editArticleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="editArticleModalLabel">Редактирование статьи</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                    </div>
                    <div class="modal-body">
                        <form id="editArticleForm" enctype="multipart/form-data" method="post">
                            <input type="hidden" id="edit-article-id">

                            <div class="mb-3">
                                <label for="edit-title" class="form-label">Заголовок</label>
                                <input type="text" name="name" class="form-control" id="edit-title" required>
                            </div>

                            <div class="mb-3">
                                <label for="edit-text" class="form-label">Текст статьи</label>
                                <textarea class="form-control" name="text" id="edit-text" rows="3" required></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="edit-file" class="form-label">Новый файл</label>
                                <input type="file" name="file" class="form-control" id="edit-file">
                            </div>
                            <button type="submit" class="btn btn-primary w-100 rounded-4">Сохранить изменения</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <footer>
        <h2>Контакты:</h2>
        <h3>+7(123)-456-78-90</h3>
        <h3>example@gmail.com</h3>
        <h3>2026 &copy;</h3>
    </footer>
    <script src="web/js/script.js?v=12"></script>
    <script src="web/js/createArticle.js?v=12"></script>
</body>

</html>