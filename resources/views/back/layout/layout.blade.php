<!DOCTYPE html>
<html lang="fr">
<head>
    <!-- ... tes metas et CSS ... -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body {
            overflow-x: hidden;
            background-color: #f8f9fa;
        }
        /* Style pour la sidebar */
        .sidebar {
            width: 280px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
        }
        /* L'astuce est ici : on pousse le contenu principal de 280px vers la droite */
        .main-content {
            margin-left: 280px; 
            width: calc(100% - 280px);
            min-height: 100vh;
            padding: 20px;
        }
    </style>
</head>
<body>

    <div class="d-flex">
        <!-- Sidebar -->
        @include('back.layout.navbar')

        <!-- Main Content -->
        <main class="main-content">
            @yield('content')
        </main>
    </div>

</body>
</html>