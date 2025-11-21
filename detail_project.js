document.addEventListener('DOMContentLoaded', () => {
    const uploadInput = document.getElementById('thumbnail_input');
    const uploadLabel = document.querySelector('.upload-label');
    const uploadStatus = document.getElementById('uploadStatus');
    const form = document.getElementById('thumbnailUploadForm');
    
    const PROJECT_ROOT_FOLDER = 'vinix7_showcase_project'; 
    const PROJECT_ROOT_URL = '/' + PROJECT_ROOT_FOLDER + '/'; 

    function getAbsoluteThumbnailPath(relativePathFromBackend) {
        if (relativePathFromBackend && relativePathFromBackend.startsWith('/uploads/')) {
            return PROJECT_ROOT_URL + 'backend' + relativePathFromBackend;
        }
        return relativePathFromBackend; 
    }

    if (uploadInput && form) {
        uploadInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                uploadStatus.textContent = 'Mengunggah... Mohon Tunggu.';
                uploadStatus.style.color = '#ff9800'; 
                
                submitThumbnail(this.files[0]);
            }
        });
    }

    function submitThumbnail(file) {
        const formData = new FormData(form);
        formData.append('new_thumbnail', file);

        uploadStatus.innerHTML = '';
        
        fetch(PROJECT_ROOT_URL + 'backend/src/update_thumbnail.php', {
            method: 'POST',
            body: formData,
        })
        .then(response => {
            if (!response.ok) {
                uploadStatus.textContent = `Error Server: Gagal terhubung (${response.status}).`;
                uploadStatus.style.color = '#dc3545';
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Sukses: Update background gambar
                const serverPath = getAbsoluteThumbnailPath(data.new_path);
                
                // Memastikan gambar dimuat ulang agar cache browser teratasi
                const newPathWithCacheBuster = serverPath + '?' + new Date().getTime();
                
                uploadLabel.style.backgroundImage = `url('${newPathWithCacheBuster}')`;
                uploadStatus.textContent = data.message;
                uploadStatus.style.color = '#28a745'; 
                
            } else {
                uploadStatus.textContent = `Gagal: ${data.message}`;
                uploadStatus.style.color = '#dc3545'; 
                console.error('AJAX Error:', data);
            }
        })
        .catch(error => {
            uploadStatus.textContent = 'Kesalahan jaringan atau server.';
            uploadStatus.style.color = '#dc3545';
            console.error('Fetch Error:', error);
        });
    }
});