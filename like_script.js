document.addEventListener('DOMContentLoaded', () => {
    const likeIcons = document.querySelectorAll('.like-icon');
    const PROJECT_ROOT = '/vinix7_showcase_project/'; 

    likeIcons.forEach(icon => {
        icon.addEventListener('click', function() {

            fetch(PROJECT_ROOT + 'backend/src/like_handler.php', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    const countElement = document.querySelector(`.like-count[data-project-id="${projectId}"]`);
                    
                    if (data.action === 'liked') {
                        this.classList.add('liked');
                        this.dataset.liked = 'true';
                    } else {
                        this.classList.remove('liked');
                        this.dataset.liked = 'false';
                    }

                    if (countElement) {
                        countElement.textContent = `${data.total_likes} Suka`;
                    }

                } else {
                    console.error('Like processing error:', data.error_info);
                    alert('Gagal memproses like. Cek log server.');
                }
            })
            .catch(error => {
                console.error('Koneksi Gagal/Error Server:', error);
                alert('Terjadi kesalahan koneksi atau server.');
            });
        });
    });
});