(() => {
    const authHeader = localStorage.getItem('authHeader');
    const currentUser = JSON.parse(localStorage.getItem('currentUser') || 'null');

    function initPage() {
        const articlesContainer = document.querySelector('.articles') || document.querySelector('ul.row');

        // 1. Скрываем кнопку "Создать статью", если пользователь не авторизован
        const createArticleBtn = document.querySelector('[data-bs-target="#exampleModal"]');
        if (createArticleBtn && !currentUser) {
            createArticleBtn.classList.add('d-none');
        }

        // 2. Создаём модальное окно авторизации Bootstrap
        if (!document.getElementById('loginModal')) {
            const modalHtml = `
                <div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content rounded-4 border-0 shadow">
                            <form id="modalLoginForm">
                                <div class="modal-header border-0 pb-0">
                                    <h5 class="modal-title fw-bold">Вход в систему</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="modalLoginInput" class="form-label">Логин</label>
                                        <input type="text" id="modalLoginInput" name="nickname" class="form-control rounded-3" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="modalPasswordInput" class="form-label">Пароль</label>
                                        <input type="password" id="modalPasswordInput" name="password" class="form-control rounded-3" required>
                                    </div>
                                    <div id="modalLoginError" class="alert alert-danger py-2 d-none" role="alert"></div>
                                </div>
                                <div class="modal-footer border-0 pt-0">
                                    <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Отмена</button>
                                    <button type="submit" class="btn btn-primary rounded-3 px-4">Войти</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            `;
            document.body.insertAdjacentHTML('beforeend', modalHtml);

            const modalLoginForm = document.getElementById('modalLoginForm');
            const modalLoginError = document.getElementById('modalLoginError');

            modalLoginForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                modalLoginError.classList.add('d-none');

                const loginVal = document.getElementById('modalLoginInput').value;
                const passVal = document.getElementById('modalPasswordInput').value;
                const formData = new FormData(modalLoginForm);

                try {
                    const response = await fetch('api/user/login', {
                        method: 'POST',
                        body: formData
                    });
                    const data = await response.json();

                    if (response.ok && data.user && data.user !== 'No authenticated') {
                        const basicToken = 'Basic ' + btoa(unescape(encodeURIComponent(`${loginVal}:${passVal}`)));
                        localStorage.setItem('authHeader', basicToken);
                        localStorage.setItem('currentUser', JSON.stringify({ name: data.user, id: data.id }));

                        window.location.reload();
                    } else {
                        modalLoginError.textContent = data.error || 'Неверный логин или пароль';
                        modalLoginError.classList.remove('d-none');
                    }
                } catch (err) {
                    modalLoginError.textContent = 'Ошибка соединения с сервером';
                    modalLoginError.classList.remove('d-none');
                }
            });
        }

        // 3. Панель авторизации вверху <main>
        const mainContainer = document.querySelector('main');
        if (mainContainer && !document.getElementById('authPanelCard')) {
            const authCard = document.createElement('div');
            authCard.id = 'authPanelCard';
            authCard.className = 'card border-0 shadow-sm rounded-4 mb-3';

            if (currentUser) {
                authCard.innerHTML = `
                    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2 py-3 px-4">
                        <span class="fs-5">Вы вошли как: <strong>${currentUser.name}</strong></span>
                        <button id="logoutBtn" class="btn btn-danger rounded-3 px-4 py-2">Выход</button>
                    </div>
                `;
                mainContainer.prepend(authCard);

                document.getElementById('logoutBtn').addEventListener('click', () => {
                    localStorage.removeItem('authHeader');
                    localStorage.removeItem('currentUser');
                    window.location.reload();
                });
            } else {
                authCard.innerHTML = `
                    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2 py-3 px-4">
                        <span class="text-muted fs-5">Для добавления и редактирования статей выполните вход</span>
                        <button type="button" class="btn btn-primary rounded-4 px-4 py-2 fs-5" data-bs-toggle="modal" data-bs-target="#loginModal">Войти</button>
                    </div>
                `;
                mainContainer.prepend(authCard);
            }
        }

        // 4. Отрисовка карточки статьи одинакового размера
        function addArticleToPage(item) {
            if (!articlesContainer) return;

            const isAuthor = currentUser && Number(currentUser.id) === Number(item.author_id);

            const safeName = String(item.name || '').replace(/'/g, "\\'").replace(/"/g, '&quot;');
            const safeText = String(item.text || '').replace(/'/g, "\\'").replace(/"/g, '&quot;');

            const manageButtons = isAuthor ? `
                <button class="btn btn-warning btn-sm w-100 mt-1" onclick="openEditModal(${item.id}, '${safeName}', '${safeText}')">Редактировать</button>
                <button class="btn btn-danger btn-sm w-100 mt-2" onclick="deleteArticle(${item.id})">Удалить</button>
            ` : '';

            const imgBlock = item.img
                ? `<img class="img-fluid rounded-4 w-100 mb-2" style="height: 200px; object-fit: cover;" src="${item.img}" alt="">`
                : `<div class="rounded-4 w-100 mb-2 bg-light d-flex align-items-center justify-content-center text-muted" style="height: 200px;">${item.name}</div>`;

            articlesContainer.innerHTML += `
                <li class="col-sm-6 col-md-4 col-xl-3 mb-3 d-flex">
                    <div class="card h-100 w-100">
                        <div class="card-body d-flex flex-column">
                            ${imgBlock}
                            <h2 class="card-title">${item.name}</h2>
                            <p class="card-text" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">${item.text}</p>
                            <div class="mt-auto">
                                <p>Автор: ${item.author_id}</p>
                                <a href="article/${item.id}">Подробнее</a>
                                ${manageButtons}
                            </div>
                        </div>
                    </div>
                </li>
            `;
        }

        // 5. Загрузка всех статей
        async function getAllArticles() {
            try {
                const response = await fetch('api/articles');
                if (!response.ok) {
                    throw new Error(`Ошибка HTTP: ${response.status}`);
                }
                const data = await response.json();
                return data.articles || [];
            } catch (error) {
                console.error('Не удалось получить статьи:', error);
                if (articlesContainer) {
                    articlesContainer.innerHTML = '<p>Ошибка загрузки данных.</p>';
                }
                return [];
            }
        }

        (async () => {
            const articlesData = await getAllArticles();
            if (articlesContainer) {
                articlesContainer.innerHTML = '';
                articlesData.forEach(addArticleToPage);
            }
        })();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initPage);
    } else {
        initPage();
    }
})();

// 6. Удаление статьи
async function deleteArticle(id) {
    if (!confirm('Вы уверены, что хотите удалить эту статью?')) {
        return;
    }

    const authHeader = localStorage.getItem('authHeader');

    try {
        const response = await fetch(`api/article/${id}`, {
            method: 'DELETE',
            headers: authHeader ? { 'Authorization': authHeader } : {}
        });

        if (!response.ok) {
            const errData = await response.json().catch(() => ({}));
            throw new Error(errData.error || `Ошибка HTTP: ${response.status}`);
        }

window.location.reload();
} catch (error) {
console.error('Не удалось удалить статью:', error);
alert('Ошибка при удалении: ' + error.message);
}
}