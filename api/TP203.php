
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mes TPs - Imane Mkadem</title>

    <style>

        /* ================= GENERAL ================= */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #eef2ff;
            color: #1e293b;
            min-height: 100vh;
        }

        header {
            background: #ffffff;
            padding: 25px 8%;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        header h1 {
            color: #4f46e5;
            margin-bottom: 5px;
        }

        header p {
            color: #64748b;
        }

        .container {
            width: 85%;
            max-width: 1000px;
            margin: 50px auto;
        }

        .back {
            display: inline-block;
            margin-bottom: 25px;
            text-decoration: none;
            color: #4f46e5;
            font-weight: 600;
        }

        .title {
            text-align: center;
            margin-bottom: 35px;
        }

        .title h2 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .title p {
            color: #64748b;
        }

        /* ================= CATEGORIES ================= */

        .categories {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        .category-card {
            background: white;
            padding: 35px 30px;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            text-align: center;
            cursor: pointer;
            transition: 0.3s;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        }

        .category-icon {
            font-size: 55px;
            margin-bottom: 15px;
        }

        .category-card h3 {
            font-size: 25px;
            margin-bottom: 10px;
        }

        .category-card p {
            color: #64748b;
            line-height: 1.6;
        }

        /* ================= CONTENT ================= */

        .content-section {
            display: none;
        }

        .content-section.active {
            display: block;
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
        }

        .section-header h2 {
            color: #4f46e5;
        }

        .back-category {
            border: none;
            background: #e2e8f0;
            color: #1e293b;
            padding: 10px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
        }

        .back-category:hover {
            background: #cbd5e1;
        }

        /* ================= TP CARDS ================= */

        .tp-list {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    align-items: stretch;
}

       .tp-card {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);

    display: flex;
    flex-direction: column;
    align-items: stretch;
    justify-content: space-between;

    gap: 15px;
    min-height: 180px;
    transition: 0.3s;
}

.tp-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.12);
}

.tp-link {
    display: block;
    width: 100%;
    background: #4f46e5;
    color: white;
    text-decoration: none;
    padding: 11px 15px;
    border-radius: 8px;
    font-weight: 600;
    text-align: center;
}

        .tp-card:hover {
            transform: translateY(-3px);
        }

        .tp-info {
            flex: 1;
        }

        .tp-info h3 {
            margin-bottom: 8px;
            color: #1e293b;
        }

        .tp-info p {
            color: #64748b;
        }

        .tp-link:hover {
            background: #3730a3;
        }

        /* ================= FOOTER ================= */

        footer {
            text-align: center;
            padding: 30px;
            color: #64748b;
        }

        /* ================= RESPONSIVE ================= */


        @media (max-width: 650px) {
    .categories,
    .tp-list {
        grid-template-columns: 1fr;
    }

    .section-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
}
        @media (max-width: 650px) {

            .categories {
                grid-template-columns: 1fr;
            }

            .tp-card {
                flex-direction: column;
                align-items: flex-start;
            }

            .tp-link {
                width: 100%;
            }

            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
        }

    </style>
</head>

<body>

    <!-- ================= HEADER ================= -->

    <header>
        <h1>Imane Mkadem</h1>
        <p>Mes Travaux Pratiques</p>
    </header>

    <div class="container">

        <!-- ================= RETOUR PORTFOLIO ================= -->

        <a href="index.php" class="back">
            ← Retour au portfolio
        </a>

        <!-- ================= PAGE PRINCIPALE ================= -->

        <div id="home-section">

            <div class="title">

                <h2>Mes TPs</h2>

                <p>
                    Choisissez une catégorie pour découvrir mes travaux.
                </p>

            </div>

            <div class="categories">

                <!-- ================= LES ATELIERS ================= -->

                <div class="category-card" onclick="showSection('uml')">

                    <div class="category-icon">📐</div>

                    <h3>Les Ateliers</h3>

                    <p>
                        Mes travaux pratiques : Base de données relationnelle.
                    </p>

                </div>

                <!-- ================= MONGODB ================= -->

                <div class="category-card" onclick="showSection('mongodb')">

                    <div class="category-icon">🍃</div>

                    <h3>MongoDB</h3>

                    <p>
                        Mes travaux pratiques en bases de données NoSQL.
                    </p>

                </div>

            </div>

        </div>

        <!-- ================= LES ATELIERS ================= -->

        <div id="uml-section" class="content-section">

            <div class="section-header">

                <h2>📐 Les Ateliers</h2>

                <button
                    class="back-category"
                    onclick="showSection('home')">
                    ← Retour
                </button>

            </div>

            <div class="tp-list">

                <!-- TP ATELIER 1 -->

                <div class="tp-card">

                    <div class="tp-info">
                        <h3>Atelier 1</h3>
                        <p>Exercices pratiques.</p>
                    </div>

                    <a href="../public/docs/Atelier1SQL.pdf"
                       class="tp-link" download>
                        Voir le TP 
                    </a>

                </div>

                <!-- TP ATELIER 2 -->

                <div class="tp-card">

                    <div class="tp-info">
                        <h3>Atelier 2</h3>
                        <p>Procedures et fonctions</p>
                    </div>

                    <a href="../public/docs/Atelier2SQL.pdf"
                       class="tp-link" download>
                        Voir l'Atelier
                    </a>

                </div>

                <!-- TP ATELIER 3 -->

                <div class="tp-card">

                    <div class="tp-info">
                        <h3>Atelier 3</h3>
                        <p>Travail pratique.</p>
                    </div>

                    <a href="../public/docs/Atelier3SQL.pdf"
                       class="tp-link" download>
                        Voir l'Atelier
                    </a>

                </div>

                <!-- TP ATELIER  -->

                <div class="tp-card">

                    <div class="tp-info">
                        <h3>Fonctions et Procédures </h3>
                        <p>de chriwbie</p>
                    </div>

                    <a href="../public/docs/FP.pdf"
                       class="tp-link"
                       target="_blank"
                       rel="noopener noreferrer">
                        voir l'Atelier
                    </a>

                </div>

                <!-- TP ATELIER 4 -->

                <div class="tp-card">

                    <div class="tp-info">
                        <h3>Atelier 4</h3>
                        <p>Travail pratique.</p>
                    </div>

                    <a href="../public/docs/atelier4SQL.pdf"
                       class="tp-link" target="_blank"
                       rel="noopener noreferrer">
                        Voir l'Atelier
                    </a>

                </div>

 <!-- TP ATELIER 5 -->

                <div class="tp-card">

                    <div class="tp-info">
                        <h3>Atelier 5</h3>
                        <p>Travail pratique.</p>
                    </div>

                    <a href="../public/docs/atelier5SQL.pdf"
                       class="tp-link" target="_blank"
                       rel="noopener noreferrer">
                        Voir l'Atelier
                    </a>

                </div>

                <!-- TP ATELIER 6 -->

                <div class="tp-card">

                    <div class="tp-info">
                        <h3>Atelier 6</h3>
                        <p>Travail pratique.</p>
                    </div>

                    <a href="../public/docs/Atelier6SQL.pdf"
                       class="tp-link" target="_blank"
                       rel="noopener noreferrer">
                        Voir l'Atelier
                    </a>

                </div>
                <!-- TP ATELIER 7 -->

                <div class="tp-card">

                    <div class="tp-info">
                        <h3>Atelier 7</h3>
                        <p>Travail pratique.</p>
                    </div>

                    <a href="../public/docs/Atelier7SQL.pdf"
                       class="tp-link" target="_blank"
                       rel="noopener noreferrer">
                        Voir l'Atelier
                    </a>

                </div>
<!-- SPRINT -->

                <div class="tp-card">

                    <div class="tp-info">
                        <h3>Sprint CHRIWBIE SQL</h3>
                        <p>Travail pratique.</p>
                    </div>

                    <a href="../public/docs/sprint.pdf"
                       class="tp-link" target="_blank"
                       rel="noopener noreferrer">
                        Voir le rapport de sprint
                    </a>
                     <a href="../public/docs/sqlC.pdf"
                       class="tp-link" target="_blank"
                       rel="noopener noreferrer">
                        Voir les captures d'écran
                    </a>
                    <a href="../public/docs/pratique.pdf"
                       class="tp-link" target="_blank"
                       rel="noopener noreferrer">
                        Voir les captures d'écran
                    </a>
 
 
                </div>
            </div>

        </div>

        <!-- ================= MONGODB ================= -->

        <div id="mongodb-section" class="content-section">

            <div class="section-header">

                <h2>🍃 Mes travaux pratiques MongoDB</h2>

                <button
                    class="back-category"
                    onclick="showSection('home')">
                    ← Retour
                </button>

            </div>

            <div class="tp-list">

                <!-- MONGODB ATELIER 1 -->

                <div class="tp-card">

                    <div class="tp-info">

                        <h3>Atelier 1</h3>

                        <p>
                            MongoDB
                        </p>

                    </div>

                    <a href="../public/docs/Atelier1MONGO.pdf"
                       class="tp-link"
                       target="_blank"
                       rel="noopener noreferrer">
                       voir atelier 1
                    </a>

                </div>



 <div class="tp-card">

<div class="tp-info">

                        <h3>Atelier 2</h3>

                        <p>
                            MongoDB
                        </p>

                    </div>

                    <a href="../public/docs/Atelier2MONGO.pdf"
                       class="tp-link"
                       target="_blank"
                       rel="noopener noreferrer">
                       voir atelier 2 (captures d'écran)
                    </a>

                    <a href="../public/docs/Atelier2MONGO2.pdf"
                       class="tp-link"
                       target="_blank"
                       rel="noopener noreferrer">
                       voir atelier 2 (Questions de synthèse)
                    </a>
                </div>


                <div class="tp-card">

<div class="tp-info">

                        <h3>Atelier 3</h3>

                        <p>
                            MongoDB
                        </p>

                    </div>

                    <a href="../public/docs/Atelier3MONGO.pdf"
                       class="tp-link"
                       target="_blank"
                       rel="noopener noreferrer">
                       voir atelier 3 (captures d'écran)
                    </a>

                    <a href="../public/docs/Atelier3MONGO2.pdf"
                       class="tp-link"
                       target="_blank"
                       rel="noopener noreferrer">
                       voir atelier 3 (Questions de synthèse)
                    </a>
                </div>
        

              <div class="tp-card">

                    <div class="tp-info">

                        <h3>Atelier 4</h3>

                        <p>
                            MongoDB
                        </p>

                    </div>

                    <a href="../public/docs/Atelier4MONGO.pdf"
                       class="tp-link"
                       target="_blank"
                       rel="noopener noreferrer">
                       voir atelier 4 (captures d'écran)
                    </a>

                </div>
        


           <div class="tp-card">

<div class="tp-info">

                        <h3>Atelier 5</h3>

                        <p>
                            MongoDB
                        </p>

                    </div>

                    <a href="../public/docs/Atelier5MONGO.pdf"
                       class="tp-link"
                       target="_blank"
                       rel="noopener noreferrer">
                       voir atelier 5 (captures d'écran)
                    </a>

                    <a href="../public/docs/Atelier5MONGO2.pdf"
                       class="tp-link"
                       target="_blank"
                       rel="noopener noreferrer">
                       voir atelier 5 (Questions de synthèse)
                    </a>
                </div>
      

           <div class="tp-card">

<div class="tp-info">

                        <h3>Atelier 6</h3>

                        <p>
                            MongoDB
                        </p>

                    </div>

                    <a href="../public/docs/gui_atlas.py"
                       class="tp-link"
                       target="_blank"
                       rel="noopener noreferrer">
                       voir atelier 6 ( gui_atlas.py code Python)
                    </a>
                     <a href="../public/docs/dashboard.py"
                       class="tp-link"
                       target="_blank"
                       rel="noopener noreferrer">
                       voir atelier 6 ( dashboard.py code Python)
                    </a>
                    <br>
                    <a href="../public/docs/config.py"
                       class="tp-link"
                       target="_blank"
                       rel="noopener noreferrer">
                       voir atelier 6 ( config.py code Python)
                    </a>
<br>
                    <a href="../public/docs/Atelier6MONGO2.pdf"
                       class="tp-link"
                       target="_blank"
                       rel="noopener noreferrer">
                       voir atelier 6 (captures d'écran)
                    </a>
                </div>
          

              

                <div class="tp-card">

                    <div class="tp-info">

                        <h3>EFF NOSQL</h3>

                        <p>
                            MongoDB
                        </p>

                    </div>

                    <a href="../public/docs/EFFNOSQL.pdf"
                       class="tp-link"
                       target="_blank"
                       rel="noopener noreferrer">
                       voir EFF
                    </a>

                </div>



        </div>

    </div>

    <!-- ================= FOOTER ================= -->

    <footer>
        © 2026 Imane Mkadem — Portfolio
    </footer>

    <!-- ================= JAVASCRIPT ================= -->

    <script>

        function showSection(section) {

            const sections = [
                "home-section",
                "uml-section",
                "mongodb-section"
            ];

            sections.forEach(id => {

                const element = document.getElementById(id);

                if (element) {
                    element.classList.remove("active");
                    element.style.display = "none";
                }

            });

            const selected = document.getElementById(section + "-section");

            if (selected) {

                selected.style.display = "block";

                if (section !== "home") {
                    selected.classList.add("active");
                }

            }

        }

    </script>

</body>
</html>
