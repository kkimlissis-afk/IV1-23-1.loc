document.addEventListener('DOMContentLoaded', () => {
    const formNode = document.getElementById('createArticleForm');
    const inputTitle = document.querySelector('#title');
    const inputText = document.querySelector('#text');

    if (!formNode) return;

    formNode.addEventListener('submit', (event) => {
        event.preventDefault(); 

        const formData = new FormData(formNode);

        fetch('api/articles', { 
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) throw new Error(`Ошибка: ${response.status}`);
            return response.json();
        })
        .then(data => {
            formNode.reset(); 
            window.location.reload(); 
        })
        .catch(error => {
            console.error('Ошибка отправки:', error);
        });
    });


});


function openEditModal(id, name, text) {
    document.getElementById('edit-article-id').value = id;
    document.getElementById('edit-title').value = name;
    document.getElementById('edit-text').value = text;
    document.getElementById('edit-file').value = ""; 


    const editModal = new bootstrap.Modal(document.getElementById('editArticleModal'));
    editModal.show();
}

document.addEventListener('DOMContentLoaded', () => {
    const editForm = document.getElementById('editArticleForm');
    if (!editForm) return;

    editForm.addEventListener('submit', (event) => {
        event.preventDefault(); 

        const id = document.getElementById('edit-article-id').value;
        const formData = new FormData(editForm);


        fetch(`api/article/${id}`, {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) throw new Error(`Ошибка сервера: ${response.status}`);
            return response.json();
        })
        .then(data => {
            console.log('Статья успешно обновлена:', data);
            editForm.reset();
            
            // Закрываем модалку
            const modalElement = document.getElementById('editArticleModal');
            const modalInstance = bootstrap.Modal.getInstance(modalElement);
            if (modalInstance) modalInstance.hide();

            window.location.reload();
        })
        .catch(error => {
            console.error('Ошибка при обновлении статьи:', error);
            alert('Не удалось сохранить изменения: ' + error.message);
        });
    });
});

