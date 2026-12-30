
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Développement Front-End React - Imane Mkadem</title>

    <style>

        /* GENERAL */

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

        /* HEADER */

        header {
            background: white;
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

        /* CONTAINER */

        .container {
            width: 85%;
            max-width: 1000px;
            margin: 45px auto;
        }

        .back {
            display: inline-block;
            margin-bottom: 25px;
            text-decoration: none;
            color: #4f46e5;
            font-weight: 600;
        }

        /* TITLE */

        .title {
            text-align: center;
            margin-bottom: 40px;
        }

        .title .icon {
            font-size: 65px;
            margin-bottom: 10px;
        }

        .title h2 {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .title p {
            color: #64748b;
            line-height: 1.7;
        }

        /* MODULE INFO */

        .module-info {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 35px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.06);
        }

        .module-info h3 {
            color: #4f46e5;
            margin-bottom: 12px;
        }

        .module-info p {
            color: #64748b;
            line-height: 1.8;
        }

        /* TP LIST */

        .tp-list {
            display: grid;
            gap: 20px;
        }

        .tp-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            transition: 0.3s;
        }

        .tp-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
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
            line-height: 1.6;
        }

        .tag {
            display: inline-block;
            background: #e0e7ff;
            color: #4338ca;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            margin-top: 10px;
        }

        .tp-link {
            background: #4f46e5;
            color: white;
            text-decoration: none;
            padding: 11px 20px;
            border-radius: 8px;
            font-weight: 600;
            white-space: nowrap;
            text-align: center;
        }

        .tp-link:hover {
            background: #3730a3;
        }

        /* FOOTER */

        footer {
            text-align: center;
            padding: 30px;
            color: #64748b;
        }

        /* RESPONSIVE */

        @media (max-width: 650px) {

            .container {
                width: 90%;
            }

            .tp-card {
                flex-direction: column;
                align-items: flex-start;
            }

            .tp-link {
                width: 100%;
            }

            .title h2 {
                font-size: 24px;
            }

        }

    </style>
</head>

<body>

    <!-- HEADER -->

    <header>
        <h1>Imane Mkadem</h1>
        <p>Mes Travaux Pratiques</p>
    </header>

    <div class="container">

        <a href="index.php" class="back">
            ← Retour au portfolio
        </a>

        <!-- TITLE -->

        <div class="title">

            <div class="icon">⚛️</div>

            <h2>Développement Front-End React</h2>

            <p>
                Découvrez mes travaux pratiques et mes réalisations
                dans le développement Front-End avec React.
            </p>

        </div>

        <!-- MODULE INFORMATION -->

        <div class="module-info">

            <h3>À propos du module</h3>

            <p>
                Ce module permet de découvrir et de maîtriser
                les concepts fondamentaux de React pour créer
                des interfaces web modernes, interactives
                et dynamiques.
            </p>

        </div>

        <!-- TP LIST -->

        <div class="tp-list">

            <!-- TP 1 -->

            <div class="tp-card">

                <div class="tp-info">
                    <h3>Atelier 1 - Introduction à JavaScript</h3>

                    <p>
                        Découverte de React, création d'un projet
                        et compréhension de son fonctionnement.
                    </p>

                    <span class="tag">React JS</span>
                </div>

                <a href="../public/docs/Atelier1REACT.pdf"
                   class="tp-link"
                   target="_blank"
                   rel="noopener noreferrer">
                    Voir le Rapport
                </a>
                <a href="../public/docs/atelier1.js"
                   class="tp-link"
                   target="_blank"
                   rel="noopener noreferrer">
                    Voir les codes se forme fichier js
                </a>

            </div>

            <!-- TP 2 -->

            <div class="tp-card">

                <div class="tp-info">
                    <h3>atelier 2 </h3>

                    <p>
                        
                    </p>

                    <span class="tag">Components</span>
                </div>

                <a href="../public/docs/Game.zip"
                   class="tp-link"
                   target="_blank"
                   rel="noopener noreferrer" download>
                    Voir l'atelier dossier
                </a>
                <a href="../public/images/atelier2.png"
                   class="tp-link"
                   target="_blank"
                   rel="noopener noreferrer">
                    Voir screenshot
                </a>
<a href="https://game-kappa-plum.vercel.app/"
                   class="tp-link"
                   target="_blank"
                   rel="noopener noreferrer">
                   visiter le lien en ligne
                </a>
            </div>

            <!-- TP 3 -->

            <div class="tp-card">

                <div class="tp-info">
                    <h3>atelier 3</h3>

                    <p>
                        quranKarim
                    </p>

                    <span class="tag"></span>
                </div>

                <a href="../public/docs/quran-app.zip"
                   class="tp-link"
                   target="_blank"
                   rel="noopener noreferrer" download>
                    Voir le dossier
                </a>
 <a href="https://qurankarim-coral.vercel.app/"
                   class="tp-link"
                   target="_blank"
                   rel="noopener noreferrer" download>
                    Voir le lien en ligne
                </a>
            </div>

            <!-- TP 4 -->

            <div class="tp-card">

                <div class="tp-info">
                    <h3>EFM </h3>

                    <p>
                        .
                    </p>

                    <span class="tag"></span>
                </div>

                <a href="../public/docs/EFF.pdf"
                   class="tp-link"
                   target="_blank"
                   rel="noopener noreferrer">
                    Voir l'EFF
                </a>

            </div>

            <!-- PROJECT -->

            <div class="tp-card">

                <div class="tp-info">
                    <h3>Atelier 1 REACT </h3>

                    <p>
                        
                    </p>

                    <span class="tag"></span>
                </div>

                <a href="https://reactapp-26c6ed.gitlab.io"
                   class="tp-link"
                   target="_blank"
                   rel="noopener noreferrer">
                    Voir l'atelier
                </a>
               <a href="../public/docs/Atelier4REACT.pdf"
                   class="tp-link"
                   target="_blank"
                   rel="noopener noreferrer">
                    Voir les captures d'écran
                </a>
            </div>


            <div class="tp-card">

                <div class="tp-info">
                    <h3>Atelier 2 REACT </h3>

                    <p>
                        
                    </p>

                    <span class="tag"></span>
                </div>

                <a href="https://appcartes-ebdfe4.gitlab.io/"
                   class="tp-link"
                   target="_blank"
                   rel="noopener noreferrer">
                    Voir l'atelier
                </a>
               <a href="../public/docs/atelier5REACT.pdf"
                   class="tp-link"
                   target="_blank"
                   rel="noopener noreferrer">
                    Voir les captures d'écran
                </a>
            </div>


<div class="tp-card">

                <div class="tp-info">
                    <h3>Atelier 3 REACT </h3>

                    <p>
                        
                    </p>

                    <span class="tag"></span>
                </div>

                <a href="https://atelier3-c1c4c2.gitlab.io/"
                   class="tp-link"
                   target="_blank"
                   rel="noopener noreferrer">
                    Voir l'atelier
                </a>
               
            </div>


            
<div class="tp-card">

                <div class="tp-info">
                    <h3>Atelier 4 REACT </h3>

                    <p>
                        
                    </p>

                    <span class="tag"></span>
                </div>

                <a href="https://atelier4-34c313.gitlab.io/"
                   class="tp-link"
                   target="_blank"
                   rel="noopener noreferrer">
                    Voir l'atelier
                </a>
               
            </div>


            
<div class="tp-card">

                <div class="tp-info">
                    <h3>Atelier 5 REACT </h3>

                    <p>
                        
                    </p>

                    <span class="tag"></span>
                </div>

                <a href="
https://atelier5-ce8774.gitlab.io"
                   class="tp-link"
                   target="_blank"
                   rel="noopener noreferrer">
                    Voir l'atelier
                </a>
               
            </div>
           
<div class="tp-card">

                <div class="tp-info">
                    <h3>Atelier 6 REACT </h3>

                    <p>
                        
                    </p>

                    <span class="tag"></span>
                </div>

                <a href="
https://atelier6-5b96fa.gitlab.io/"
                   class="tp-link"
                   target="_blank"
                   rel="noopener noreferrer">
                    Voir l'atelier
                </a>
               
            </div>



        </div>

    </div>

    <!-- FOOTER -->

    <footer>
        © 2026 Imane Mkadem — Portfolio
    </footer>

</body>
</html>
