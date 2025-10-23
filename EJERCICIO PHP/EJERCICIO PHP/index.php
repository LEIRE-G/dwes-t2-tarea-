<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú de Ejercicios PHP</title>
    <style>
        /* === Reset y fuente === */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }
 
        body {
            background: linear-gradient(135deg, #6ab7ff, #f990f9ff);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
 
        main {
            background-color: #ffffff;
            padding: 40px 50px;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            text-align: center;
            width: 90%;
            max-width: 500px;
        }
 
        h1 {
            font-size: 2rem;
            color: #000000ff;
            margin-bottom: 25px;
        }
 
        nav ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 15px;
            padding: 0;
        }
 
        nav ul li a {
            display: block;
            text-decoration: none;
            color: #ffffff;
            background-color: #ff00e6ff;
            padding: 12px 20px;
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 3px 8px rgba(25, 118, 210, 0.3);
        }
 
        nav ul li a:hover {
            background-color: #ff00e6ff;
            transform: scale(1.05);
            box-shadow: 0 6px 12px rgba(13, 71, 161, 0.4);
        }
 
        /* Responsive */
        @media (max-width: 480px) {
            main {
                padding: 30px 25px;
            }
            h1 {
                font-size: 1.6rem;
            }
            nav ul li a {
                font-size: 0.95rem;
            }
        }
    </style>
 
</head>
<body>
    <main>
        <h1>Menú de Ejercicios</h1>
        <nav>
            <ul>
                <li><a href="./academy.php">Academia</a></li>
                
                <li><a href="./biblioteca.php">Biblioteca</a></li>
               
                <li><a href="./triangle.php">Triángulo</a></li>
            </ul>
        </nav>
    </main>
</body>
</html>