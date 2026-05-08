 <?php
    session_start();
    require '../config.php';

    if (!isset($_SESSION['user']) || $_SESSION['user']['id_role'] !== 1) {
        header('Location: /login.php');
        exit;
    }
    ?>



 <!DOCTYPE html>
 <html lang="fr">

 <head>
     <meta charset="UTF-8">
     <title>Admin - Dashboard</title>
     <style>
         body {
             font-family: Arial;
             background: #f5f5f5;
             padding: 30px;
         }

         h1 {
             margin-bottom: 30px;
         }

         .grid {
             display: grid;
             grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
             gap: 20px;
         }

         .card {
             background: white;
             padding: 20px;
             border-radius: 8px;
             text-decoration: none;
             color: #333;
             box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
         }

         .card:hover {
             background: #1a1a2e;
             color: white;
         }
     </style>
 </head>

 <body>

     <h1>Back-office</h1>

     <div class="grid">
         <a href="games/index.php" class="card">🎮 Jeux</a>
         <a href="users/index.php" class="card">👥 Utilisateurs</a>
         <a href="reviews/index.php" class="card">⭐ Reviews</a>
         <a href="comments/index.php" class="card">💬 Commentaires</a>
         <a href="categories/index.php" class="card">📂 Catégories</a>
         <a href="platforms/index.php" class="card">🕹 Plateformes</a>
         <a href="logs/index.php" class="card">📋 Logs</a>
     </div>

 </body>

 </html>