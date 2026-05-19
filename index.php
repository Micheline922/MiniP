<?php
/**
 * PROJET FINAL : DASHBOARD BIBLIOTHÈQUE MLN PRO
 * TOUT-EN-UN : PHP / CSS / JS / JSON
 */
session_start();
error_reporting(E_ALL);

// --- PARTIE 1 : LOGIQUE PHP (MLN CORE) ---

// Initialisation des données en session (Simule une base de données)
if (!isset($_SESSION['mln_data'])) {
    $_SESSION['mln_data'] = [
        ["id" => 1, "titre" => "L'Art du Code", "auteur" => "MLN Expert", "annee" => 2023, "dispo" => true],
        ["id" => 2, "titre" => "PHP Masterclass", "auteur" => "Jean Dupont", "annee" => 2022, "dispo" => false]
    ];
}

// Fonction mln_ : Ajouter un livre
if (isset($_POST['mln_btn_add'])) {
    $mln_new_t = htmlspecialchars($_POST['mln_t']);
    $mln_new_a = htmlspecialchars($_POST['mln_a']);
    $mln_new_y = (int)$_POST['mln_y'];

    if (!empty($mln_new_t) && !empty($mln_new_a)) {
        $_SESSION['mln_data'][] = [
            "id" => time(),
            "titre" => $mln_new_t,
            "auteur" => $mln_new_a,
            "annee" => $mln_new_y,
            "dispo" => true
        ];
        header("Location: index.php");
        exit();
    }
}

// Fonction mln_ : Toggle Statut
if (isset($_GET['mln_action_toggle'])) {
    $mln_id = (int)$_GET['mln_action_id'];
    foreach ($_SESSION['mln_data'] as &$mln_item) {
        if ($mln_item['id'] === $mln_id) {
            $mln_item['dispo'] = !$mln_item['dispo'];
            break;
        }
    }
    header("Location: index.php");
    exit();
}

// Données pour le JS (Format JSON)
$mln_json_books = json_encode($_SESSION['mln_data']);

// Statistiques
$mln_count_total = count($_SESSION['mln_data']);
$mln_count_dispo = count(array_filter($_SESSION['mln_data'], fn($l) => $l['dispo']));
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MLN | Admin Library</title>
    
    <!-- Google Fonts & Bootstrap 5 & FontAwesome -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* --- STYLE CSS PREMIUM MLN --- */
        :root {
            --mln-primary: #6366f1;
            --mln-secondary: #4f46e5;
            --mln-bg: #f8fafc;
            --mln-card-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            --mln-sidebar-width: 280px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--mln-bg);
            margin: 0;
            display: flex;
        }

        /* Layout Sidebar */
        .mln-sidebar {
            width: var(--mln-sidebar-width);
            background: #0f172a;
            height: 100vh;
            position: fixed;
            color: white;
            padding: 2rem 1.5rem;
            z-index: 1000;
        }

        .mln-main-content {
            margin-left: var(--mln-sidebar-width);
            width: calc(100% - var(--mln-sidebar-width));
            padding: 2rem;
        }

        /* Elements Stylés */
        .mln-card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: var(--mln-card-shadow);
            border: 1px solid #f1f5f9;
        }

        .mln-stat-box {
            background: linear-gradient(135deg, var(--mln-primary) 0%, var(--mln-secondary) 100%);
            color: white;
            border-radius: 15px;
            padding: 1.5rem;
        }

        .mln-btn {
            background: var(--mln-primary);
            color: white;
            border-radius: 12px;
            padding: 0.8rem 1.5rem;
            border: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .mln-btn:hover {
            background: var(--mln-secondary);
            transform: scale(1.02);
            color: white;
        }

        .mln-form-input {
            border-radius: 10px;
            padding: 0.7rem;
            border: 1px solid #e2e8f0;
            margin-bottom: 1rem;
        }

        /* Badge Status */
        .mln-badge {
            padding: 0.5rem 1rem;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 700;
        }
        .mln-bg-success { background: #dcfce7; color: #166534; }
        .mln-bg-danger { background: #fee2e2; color: #991b1b; }

        /* --- MEDIA QUERIES (RESPONSIVE) --- */
        @media (max-width: 992px) {
            body { flex-direction: column; }
            .mln-sidebar { 
                width: 100%; height: auto; position: relative; 
                padding: 1.5rem;
            }
            .mln-main-content { margin-left: 0; width: 100%; padding: 1rem; }
        }

        @media (max-width: 576px) {
            .mln-table thead { display: none; }
            .mln-table tr { 
                display: block; background: white; margin-bottom: 1rem; 
                border-radius: 15px; padding: 1rem; box-shadow: var(--mln-card-shadow);
            }
            .mln-table td { 
                display: flex; justify-content: space-between; 
                padding: 0.5rem 0; border: none;
            }
            .mln-table td::before { content: attr(data-label); font-weight: bold; color: var(--mln-primary); }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR : FORMULAIRE D'AJOUT -->
    <aside class="mln-sidebar">
        <h3 class="fw-bold mb-4"><i class="fas fa-book-open me-2 text-primary"></i> MLN Admin</h3>
        <p class="text-white-50 small mb-5">Gestionnaire de Bibliothèque Professionnel</p>
        
        <form method="POST" action="index.php">
            <label class="small text-white-50">TITRE</label>
            <input type="text" name="mln_t" class="form-control mln-form-input" required placeholder="L'art du PHP">
            
            <label class="small text-white-50">AUTEUR</label>
            <input type="text" name="mln_a" class="form-control mln-form-input" required placeholder="Auteur MLN">
            
            <label class="small text-white-50">ANNÉE</label>
            <input type="number" name="mln_y" class="form-control mln-form-input" value="2024">
            
            <button type="submit" name="mln_btn_add" class="mln-btn w-100 mt-3">
                <i class="fas fa-plus me-2"></i> Ajouter Livre
            </button>
        </form>

        <div class="mt-auto pt-5">
            <div class="text-white-50 small">Groupe : <strong>MLN Identifier</strong></div>
        </div>
    </aside>

    <!-- MAIN CONTENT : DASHBOARD -->
    <main class="mln-main-content">
        
        <!-- Header & Stats -->
        <div class="row g-4 mb-5">
            <div class="col-md-8">
                <h2 class="fw-bold">Tableau de Bord</h2>
                <p class="text-muted">Gérez votre inventaire en temps réel.</p>
            </div>
            <div class="col-md-2">
                <div class="mln-stat-box text-center">
                    <div class="small opacity-75">TOTAL</div>
                    <div class="fs-3 fw-bold"><?= $mln_count_total ?></div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="mln-stat-box text-center" style="background: #10b981;">
                    <div class="small opacity-75">DISPOS</div>
                    <div class="fs-3 fw-bold"><?= $mln_count_dispo ?></div>
                </div>
            </div>
        </div>

        <!-- Inventaire Table -->
        <div class="mln-card">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                <h4 class="m-0 fw-bold">Inventaire Actuel</h4>
                <div class="input-group style-search" style="max-width: 300px;">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" id="mln_js_search" class="form-control border-start-0" placeholder="Filtrer les livres...">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table mln-table align-middle">
                    <thead class="text-muted small text-uppercase">
                        <tr>
                            <th>Titre du livre</th>
                            <th>Auteur / Année</th>
                            <th>Statut</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="mln_table_body">
                        <?php foreach ($_SESSION['mln_data'] as $mln_book): ?>
                        <tr class="mln-row">
                            <td data-label="Livre">
                                <div class="fw-bold text-dark"><?= $mln_book['titre'] ?></div>
                            </td>
                            <td data-label="Détails">
                                <div class="small text-muted"><?= $mln_book['auteur'] ?></div>
                                <div class="badge bg-light text-dark small" style="font-size: 0.65rem;"><?= $mln_book['annee'] ?></div>
                            </td>
                            <td data-label="Statut">
                                <span class="mln-badge <?= $mln_book['dispo'] ? 'mln-bg-success' : 'mln-bg-danger' ?>">
                                    <?= $mln_book['dispo'] ? 'DISPONIBLE' : 'EMPRUNTÉ' ?>
                                </span>
                            </td>
                            <td data-label="Actions" class="text-end">
                                <a href="index.php?mln_action_toggle=1&mln_action_id=<?= $mln_book['id'] ?>" 
                                   class="btn btn-sm btn-light border px-3">
                                   <?= $mln_book['dispo'] ? '<i class="fas fa-arrow-right me-1"></i> Sortir' : '<i class="fas fa-undo me-1"></i> Retour' ?>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- --- JAVASCRIPT (REACTIVE FILTERING) --- -->
    <script>
        // On récupère les données PHP via JSON
        const mln_books_list = <?php echo $mln_json_books; ?>;

        // Fonction de recherche réactive (Live Search)
        document.getElementById('mln_js_search').addEventListener('input', function(e) {
            const mln_term = e.target.value.toLowerCase();
            const mln_rows = document.querySelectorAll('.mln-row');

            mln_rows.forEach((row, index) => {
                const title = mln_books_list[index].titre.toLowerCase();
                const author = mln_books_list[index].auteur.toLowerCase();
                
                if (title.includes(mln_term) || author.includes(mln_term)) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            });
        });
    </script>

    <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
