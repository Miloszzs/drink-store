<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Drinkstore</title>
    <link rel="stylesheet" href="pocetnaStyle.css">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;500;600&display=swap');

        .modal {
            display: none; 
            position: fixed; 
            z-index: 1000; 
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto; 
            background-color: rgba(0,0,0,0.8); 
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background: linear-gradient(145deg, #1e1e1e, #2a2a2a);
            margin: auto; 
            padding: 40px;
            border: 1px solid rgba(212, 175, 55, 0.3);
            width: 80%; 
            max-width: 450px; 
            border-radius: 20px;
            box-shadow: 
                0 25px 50px rgba(0, 0, 0, 0.5),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
            text-align: center;
            animation: fadeIn 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .modal-content::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, #d4af37, transparent);
            border-radius: 20px 20px 0 0;
        }

        .modal-content h2 {
            margin-top: 0;
            color: #d4af37;
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: 1px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .modal-content p {
            font-family: 'Inter', sans-serif;
            font-size: 16px;
            color: #cd853f;
            margin-bottom: 30px;
            line-height: 1.6;
            font-weight: 400;
        }

        .modal-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
        }

        .modal-buttons button {
            background: linear-gradient(135deg, #d4af37, #b8860b);
            color: #1a1a1a;
            padding: 14px 28px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
            font-family: 'Inter', sans-serif;
        }

        .modal-buttons button::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .modal-buttons button:hover::before {
            width: 300px;
            height: 300px;
        }

        .modal-buttons button:hover {
            background: linear-gradient(135deg, #e6c547, #d4af37);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(212, 175, 55, 0.4);
        }

        .modal-buttons button.no-access {
            background: linear-gradient(135deg, #5a2727, #3a1c1c);
            color: #d4af37;
            border: 1px solid rgba(212, 175, 55, 0.3);
        }

        .modal-buttons button.no-access:hover {
            background: linear-gradient(135deg, #6a3737, #4a2c2c);
            box-shadow: 0 8px 25px rgba(90, 39, 39, 0.4);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.8) translateY(-50px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <span class="store-name">Drinkstore</span>
            </div>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="o-nama.php" class="nav-link">O nama</a>
                </li>
                <li class="nav-item">
                    <a href="kontakt.php" class="nav-link">Kontakt</a>
                </li>
            </ul>
        </div>
    </nav>
    <div class="welcome-container">
        <h1>Dobrodošli na <span class="store-name">Drinkstore</span></h1>
        <p>Za pregled proizvoda i kupovinu molimo prijavite se.</p>
        <a href="index.php" class="login-button">Prijavi se</a>
    </div>
    <div id="ageVerificationModal" class="modal">
        <div class="modal-content">
            <h2>Provera starosti</h2>
            <p>Da li imate više od 18 godina?</p>
            <div class="modal-buttons">
                <button id="btnYes">Da</button>
                <button id="btnNo" class="no-access">Ne</button>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('ageVerificationModal');
        const btnYes = document.getElementById('btnYes');
        const btnNo = document.getElementById('btnNo');

        modal.style.display = 'flex';

        btnYes.addEventListener('click', function() {
            modal.style.display = 'none';
        });

        btnNo.addEventListener('click', function() {
            alert('Žao nam je, morate imati više od 18 godina za pristup ovom sajtu.');
            window.location.href = 'about:blank';
        });
    });
    </script>
</body>
</html>
