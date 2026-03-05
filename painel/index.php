<?php
session_start();
require_once('../includes/conexao.php');  

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$posts = $conn->query("SELECT * FROM posts WHERE user_id='$user_id' ORDER BY created_at DESC");


if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'], $_POST['description'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $conn->query("INSERT INTO posts(user_id, title, description, created_at) VALUES ('$user_id', '$title', '$description', NOW())");
    header("Location: painel.php");
    exit;
}

if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM posts WHERE id='$id' AND user_id='$user_id'");
    header("Location: index.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_id'], $_POST['edit_title'], $_POST['edit_description'])) {
    $edit_id = intval($_POST['edit_id']);
    $edit_title = $conn->real_escape_string($_POST['edit_title']);
    $edit_description = $conn->real_escape_string($_POST['edit_description']);
    
    $conn->query("UPDATE posts SET title='$edit_title', description='$edit_description' WHERE id=$edit_id AND user_id='$user_id'");
    header("Location: index.php");
    exit;
}


?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Pinterest - Painel</title>
    <link type="image/png" sizes="32x32" rel="icon" href="../images/favicon.png">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <header class="bg-blue-600 text-white p-4 flex justify-center">
        <div class="flex justify-between items-center w-full max-w-6xl">
            <h1 class="text-xl font-bold">Painel de Publicações</h1>
            <div class="flex items-center gap-2">
                <button id="openModalBtn" class="bg-white text-blue-600 px-4 py-2 rounded hover:bg-gray-100 transition">Criar Post</button>
                <a href="../sair.php" class="bg-red-500 hover:bg-red-600 text-white p-2 rounded transition" title="Sair da conta">Sair</a>
            </div>
        </div>
    </header>

    <main class="p-6 max-w-4xl mx-auto">
        <div id="uploadModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden">
            <div class="bg-white w-full max-w-lg p-6 rounded-lg relative">
                <button id="closeModalBtn" class="absolute top-4 right-4 bg-gray-300 hover:bg-gray-400 text-gray-700 p-1 rounded transition" title="Fechar">✕</button>
                <h2 class="text-2xl font-bold mb-4">Novo Post</h2>
                <form action="upload.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                    <input type="text" name="title" placeholder="Título" required class="w-full p-2 border rounded">
                    <textarea name="description" placeholder="Descrição" required class="w-full p-2 border rounded"></textarea>
                    <input type="file" name="image" required class="w-full p-2 border rounded">
                    <div class="flex justify-end">
                        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Enviar</button>
                    </div>
                </form>
            </div>
        </div>

        <div id="editModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden">
            <div class="bg-white w-full max-w-lg p-6 rounded-lg relative">
                <button id="closeEditModalBtn" class="absolute top-4 right-4 bg-gray-300 hover:bg-gray-400 text-gray-700 p-1 rounded transition" title="Fechar">✕</button>
                <h2 class="text-2xl font-bold mb-4">Editar Post</h2>
                <form id="editForm" method="POST" class="space-y-4">
                    <input type="hidden" name="edit_id" id="editPostId">
                    <input type="text" name="edit_title" id="editTitle" placeholder="Título" required class="w-full p-2 border rounded">
                    <textarea name="edit_description" id="editDescription" placeholder="Descrição" required class="w-full p-2 border rounded"></textarea>
                    <div class="flex justify-between">
                        <button type="button" id="cancelEditBtn" class="text-blue-600 hover:underline">Cancelar</button>
                        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Salvar</button>
                    </div>
                </form>
            </div>
        </div>


        <div id="viewModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden">
            <div class="bg-white w-full max-w-lg p-6 rounded-lg relative max-h-96 overflow-y-auto">
                <button id="closeViewModalBtn" class="absolute top-4 right-4 bg-gray-300 hover:bg-gray-400 text-gray-700 p-1 rounded transition" title="Fechar">✕</button>
                <h2 id="viewTitle" class="text-2xl font-bold mb-2"></h2>
                <p id="viewDescription" class="text-gray-700 whitespace-pre-wrap"></p>
            </div>
        </div>

        <div class="max-w-6xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">Meus Posts</h1>
        <div class="grid gap-3 md:grid-cols-3 lg:grid-cols-4">
            <?php if($posts->num_rows > 0): ?>
                <?php while($post = $posts->fetch_assoc()): ?>
                    <div class="bg-white p-2 rounded-lg shadow hover:shadow-lg transition">
                        <img src="../uploads/<?php echo $post['image_name']; ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="w-full max-h-[11rem] mb-1 rounded">
                        <h3 class="text-sm font-bold mb-1 line-clamp-2"><?php echo htmlspecialchars($post['title']); ?></h3>
                        <p class="text-gray-700 mb-1 text-xs line-clamp-2"><?php echo htmlspecialchars($post['description']); ?></p>
                        <div class="mb-1">
                            <button type="button" class="viewBtn text-purple-600 hover:underline text-xs" data-title="<?php echo htmlspecialchars($post['title'], ENT_QUOTES); ?>" data-description="<?php echo htmlspecialchars($post['description'], ENT_QUOTES); ?>">Ler mais</button>
                        </div>
                        <div class="flex justify-between items-center text-xs text-gray-500">
                            <span><?php echo date('d/m/Y', strtotime($post['created_at'])); ?></span>
                            <span class="space-x-1 flex">
                                <button type="button" class="editBtn bg-blue-500 hover:bg-blue-600 text-white p-1 rounded transition" title="Editar" data-id="<?php echo $post['id']; ?>" data-title="<?php echo htmlspecialchars($post['title'], ENT_QUOTES); ?>" data-description="<?php echo htmlspecialchars($post['description'], ENT_QUOTES); ?>">✏️</button>
                                <a href="?delete=<?php echo $post['id']; ?>" onclick="return confirm('Deseja deletar?')" class="bg-red-500 hover:bg-red-600 text-white p-1 rounded transition text-center" title="Deletar">🗑️</a>
                            </span>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-gray-600 col-span-2">Você ainda não tem posts.</p>
            <?php endif; ?>
        </div>
    </main>

    <script>
        (function(){
            
            const uploadModal = document.getElementById('uploadModal');
            const openHeaderBtn = document.getElementById('openModalBtn');
            const closeUploadBtn = document.getElementById('closeModalBtn');

            function openUpload() { uploadModal.classList.remove('hidden'); }
            function closeUpload() { uploadModal.classList.add('hidden'); }

            if(openHeaderBtn) openHeaderBtn.addEventListener('click', openUpload);
            if(closeUploadBtn) closeUploadBtn.addEventListener('click', closeUpload);
            window.addEventListener('click', function(e){ if(e.target === uploadModal) closeUpload(); });
            window.addEventListener('keydown', function(e){ if(e.key === 'Escape') closeUpload(); });

                        
            const editModal = document.getElementById('editModal');
            const closeEditBtn = document.getElementById('closeEditModalBtn');
            const cancelEditBtn = document.getElementById('cancelEditBtn');
            const editTitle = document.getElementById('editTitle');
            const editDescription = document.getElementById('editDescription');
            const editPostId = document.getElementById('editPostId');

            function openEdit(data) {
                editPostId.value = data.id;
                editTitle.value = data.title;
                editDescription.value = data.description;
                editModal.classList.remove('hidden');
            }

            function closeEdit() { editModal.classList.add('hidden'); }

            if(closeEditBtn) closeEditBtn.addEventListener('click', closeEdit);
            if(cancelEditBtn) cancelEditBtn.addEventListener('click', closeEdit);
            window.addEventListener('click', function(e){ if(e.target === editModal) closeEdit(); });
            window.addEventListener('keydown', function(e){ if(e.key === 'Escape') closeEdit(); });

                        
            const viewModal = document.getElementById('viewModal');
            const closeViewBtn = document.getElementById('closeViewModalBtn');
            const viewTitle = document.getElementById('viewTitle');
            const viewDescription = document.getElementById('viewDescription');

            function openView(data) {
                viewTitle.textContent = data.title;
                viewDescription.textContent = data.description;
                viewModal.classList.remove('hidden');
            }

            function closeView() { viewModal.classList.add('hidden'); }

            if(closeViewBtn) closeViewBtn.addEventListener('click', closeView);
            window.addEventListener('click', function(e){ if(e.target === viewModal) closeView(); });
            window.addEventListener('keydown', function(e){ if(e.key === 'Escape') closeView(); });

                        
            document.querySelectorAll('.editBtn').forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const data = {
                        id: this.getAttribute('data-id'),
                        title: this.getAttribute('data-title'),
                        description: this.getAttribute('data-description')
                    };
                    openEdit(data);
                });
            });

                        
            document.querySelectorAll('.viewBtn').forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const data = {
                        title: this.getAttribute('data-title'),
                        description: this.getAttribute('data-description')
                    };
                    openView(data);
                });
            });
        })();
    </script>
</body>
</html>