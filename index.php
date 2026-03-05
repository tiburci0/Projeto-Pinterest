<?php
require_once('includes/conexao.php');

session_start();

$sql = "SELECT p.*, u.nome AS user_nome
    FROM posts p
    LEFT JOIN users u ON p.user_id = u.id
    ORDER BY p.id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinterest</title>
    <link type="image/png" sizes="32x32" rel="icon" href="images/favicon.png">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <header class="bg-white shadow p-4 mb-6">
        <div class="max-w-6xl mx-auto flex items-center justify-between">
            <a href="index.php" class="text-2xl font-bold">Pinterest</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <div class="flex">
                    <a href="painel/index.php" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition mr-1">Painel</a>
                    <a href="../sair.php" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition">Sair</a>
                </div>
            <?php else: ?>
                <a href="login.php" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Minha Conta</a>
            <?php endif; ?>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4">
        <div class="columns-1 sm:columns-2 md:columns-3 lg:columns-4 gap-4 space-y-4">
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="break-inside-avoid bg-white rounded-lg overflow-hidden shadow hover:shadow-lg transition-shadow duration-200 relative" data-post-id="<?php echo $row['id']; ?>" data-title="<?php echo htmlspecialchars($row['title'], ENT_QUOTES); ?>" data-description="<?php echo htmlspecialchars($row['description'], ENT_QUOTES); ?>" data-author="<?php echo htmlspecialchars($row['user_nome'], ENT_QUOTES); ?>" data-date="<?php echo htmlspecialchars($row['created_at'], ENT_QUOTES); ?>" data-image="<?php echo htmlspecialchars($row['image_name'], ENT_QUOTES); ?>">
                        <img src="./uploads/<?php echo $row['image_name']; ?>" 
                             alt="<?php echo $row['title']; ?>" 
                             class="w-full h-auto object-cover cursor-pointer modal-trigger">
                        <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity duration-200 cursor-pointer hover-overlay">
                            <span class="text-white text-lg font-semibold text-center">Visualizar</span>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-center text-gray-500">Nenhuma imagem encontrada.</p>
            <?php endif; ?>
        </div>

    </main>

    <div id="viewModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden">
        <div class="bg-white w-full max-w-3xl p-6 rounded-lg relative max-h-screen overflow-y-auto grid grid-cols-1 md:grid-cols-2 gap-4">
            <button id="closeViewModalBtn" class="absolute top-4 right-4 bg-gray-300 hover:bg-gray-400 text-gray-700 p-1 rounded transition" title="Fechar">✕</button>
            <div class="flex justify-center items-center h-full">
                <img id="viewImage" src="" alt="" class="w-full h-[20rem] object-contain rounded">
            </div>
            <div class="flex flex-col justify-start">
                <h2 id="viewTitle" class="text-2xl font-bold mb-4"></h2>
                <p id="viewDescription" class="text-gray-700 whitespace-pre-wrap leading-relaxed mb-4"></p>
                <span id="viewAuthor" class="text-sm text-gray-500 mb-2"></span>
                <span id="viewDate" class="text-sm text-gray-500"></span>
            </div>
        </div>
    </div>
            
    <script>
        (function(){
            const viewModal = document.getElementById('viewModal');
            const closeViewBtn = document.getElementById('closeViewModalBtn');
            const viewTitle = document.getElementById('viewTitle');
            const viewDescription = document.getElementById('viewDescription');
            const viewAuthor = document.getElementById('viewAuthor');
            const viewDate = document.getElementById('viewDate');
            const viewImage = document.getElementById('viewImage');

            function openView(data) {
                viewImage.src = './uploads/' + data.image;
                viewImage.alt = data.title;
                viewTitle.textContent = data.title;
                viewDescription.textContent = data.description;
                viewAuthor.textContent = 'Por: ' + data.author;
                viewDate.textContent = 'Publicado em: ' + new Date(data.date).toLocaleDateString('pt-BR');
                viewModal.classList.remove('hidden');
            }

            function closeView() { viewModal.classList.add('hidden'); }

            if(closeViewBtn) closeViewBtn.addEventListener('click', closeView);
            window.addEventListener('click', function(e){ if(e.target === viewModal) closeView(); });
            window.addEventListener('keydown', function(e){ if(e.key === 'Escape') closeView(); });

            document.querySelectorAll('.modal-trigger').forEach(function(img) {
                img.addEventListener('click', function(e) {
                    e.preventDefault();
                    const postDiv = this.closest('.break-inside-avoid');
                    const data = {
                        image: postDiv.getAttribute('data-image'),
                        title: postDiv.getAttribute('data-title'),
                        description: postDiv.getAttribute('data-description'),
                        author: postDiv.getAttribute('data-author'),
                        date: postDiv.getAttribute('data-date')
                    };
                    openView(data);
                });
            });

            document.querySelectorAll('.hover-overlay').forEach(function(overlay) {
                overlay.addEventListener('click', function(e) {
                    e.preventDefault();
                    const postDiv = this.closest('.break-inside-avoid');
                    const data = {
                        image: postDiv.getAttribute('data-image'),
                        title: postDiv.getAttribute('data-title'),
                        description: postDiv.getAttribute('data-description'),
                        author: postDiv.getAttribute('data-author'),
                        date: postDiv.getAttribute('data-date')
                    };
                    openView(data);
                });
            });

            document.querySelectorAll('.viewMoreBtn').forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const postDiv = this.closest('.break-inside-avoid');
                    const data = {
                        image: postDiv.getAttribute('data-image'),
                        title: postDiv.getAttribute('data-title'),
                        description: postDiv.getAttribute('data-description'),
                        author: postDiv.getAttribute('data-author'),
                        date: postDiv.getAttribute('data-date')
                    };
                    openView(data);
                });
            });
        })();
    </script>

</body>
</html>