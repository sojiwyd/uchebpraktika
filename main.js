// Инициализация после загрузки DOM
document.addEventListener('DOMContentLoaded', function () {
    // Гамбургер-меню
    const navToggle = document.getElementById('navToggle');
    const mainNav = document.getElementById('mainNav');
    if (navToggle && mainNav) {
        navToggle.addEventListener('click', () => {
            mainNav.classList.toggle('nav-open');
        });
    }

    // Лайки (главная страница и страница поста)
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.like-btn');
        if (!btn) return;

        const postId = btn.dataset.postId;
        if (!postId) return;

        fetch('like.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: 'post_id=' + encodeURIComponent(postId)
        })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    const countEl = btn.querySelector('.like-count');
                    if (countEl) {
                        countEl.textContent = data.likes;
                    }
                    if (data.liked) {
                        btn.classList.add('liked');
                    } else {
                        btn.classList.remove('liked');
                    }
                } else if (data.error) {
                    alert(data.error);
                }
            })
            .catch(() => {
                alert('Ошибка при отправке лайка');
            });
    });

    // AJAX-комментарии на странице поста
    const commentForm = document.getElementById('commentForm');
    if (commentForm) {
        commentForm.addEventListener('submit', function (e) {
            e.preventDefault();

            const textArea = document.getElementById('commentText');
            const errorBox = document.getElementById('commentError');
            const commentsList = document.getElementById('commentsList');
            const postElement = document.querySelector('article.card[data-post-id]');

            if (!textArea || !errorBox || !commentsList || !postElement) {
                return;
            }

            const text = textArea.value.trim();
            if (!text) {
                errorBox.style.display = 'block';
                errorBox.textContent = 'Комментарий не может быть пустым.';
                return;
            }

            const postId = postElement.getAttribute('data-post-id');
            if (!postId) return;

            fetch('add_comment.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: 'post_id=' + encodeURIComponent(postId) +
                    '&content=' + encodeURIComponent(text)
            })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        errorBox.style.display = 'none';
                        textArea.value = '';

                        const div = document.createElement('div');
                        div.className = 'comment';
                        div.innerHTML =
                            '<div class="comment-meta">' +
                            data.comment.author + ', ' + data.comment.created_at +
                            '</div>' +
                            '<div>' + data.comment.content_html + '</div>';
                        commentsList.appendChild(div);
                    } else if (data.error) {
                        errorBox.style.display = 'block';
                        errorBox.textContent = data.error;
                    }
                })
                .catch(() => {
                    errorBox.style.display = 'block';
                    errorBox.textContent = 'Ошибка при отправке комментария.';
                });
        });
    }
});

