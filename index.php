<?php


$nom_site = "Halder Palasa - Créateur d'univers";
$email_contact = "halder@palasa.com";
$fichier_messages = "messages.txt";


function nettoyer_donnees($donnee) {
    $donnee = trim($donnee);
    $donnee = stripslashes($donnee);
    $donnee = htmlspecialchars($donnee);
    return $donnee;
}


$message_envoye = false;
$erreur = '';
$page_active = 'accueil';

if (isset($_GET['page'])) {
    $page_active = nettoyer_donnees($_GET['page']);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'envoyer_message') {
    
    $nom = nettoyer_donnees($_POST['nom'] ?? '');
    $email = nettoyer_donnees($_POST['email'] ?? '');
    $sujet = nettoyer_donnees($_POST['sujet'] ?? '');
    $message = nettoyer_donnees($_POST['message'] ?? '');
    
    if (empty($nom) || empty($email) || empty($sujet) || empty($message)) {
        $erreur = "Tous les champs sont obligatoires !";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "L'adresse email n'est pas valide !";
    } else {
        $nouveau_message = [
            'date' => date('Y-m-d H:i:s'),
            'nom' => $nom,
            'email' => $email,
            'sujet' => $sujet,
            'message' => $message
        ];
        
        $messages_actuels = [];
        if (file_exists($fichier_messages)) {
            $contenu = file_get_contents($fichier_messages);
            if (!empty($contenu)) {
                $messages_actuels = unserialize($contenu);
            }
        }
        
        $messages_actuels[] = $nouveau_message;
        
        if (file_put_contents($fichier_messages, serialize($messages_actuels))) {
            $message_envoye = true;
        } else {
            $erreur = "Erreur lors de l'envoi du message. Veuillez réessayer.";
        }
    }
}

$messages = [];
if ($page_active == 'messages' && file_exists($fichier_messages)) {
    $contenu = file_get_contents($fichier_messages);
    if (!empty($contenu)) {
        $messages = unserialize($contenu);
        $messages = array_reverse($messages);
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $nom_site; ?></title>
    <style>
        
        
        
        @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Syne:wght@400;500;600;700;800&display=swap');
        
        
        @keyframes fondCosmique {
            0% { background-position: 0% 0%; }
            50% { background-position: 100% 100%; }
            100% { background-position: 0% 0%; }
        }
        
        
        @keyframes flottement {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            25% { transform: translateY(-10px) rotate(1deg); }
            75% { transform: translateY(10px) rotate(-1deg); }
        }
        
        
        @keyframes lueur {
            0%, 100% { opacity: 0.5; filter: blur(20px); }
            50% { opacity: 0.8; filter: blur(25px); }
        }
        
        
        @keyframes rotationLente {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            cursor: none; 
        }

        body {
            font-family: 'Space Grotesk', sans-serif;
            line-height: 1.6;
            color: #fff;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }
        
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 30%, #ff0080, #8000ff, #00ccff, #00ff80);
            background-size: 400% 400%;
            animation: fondCosmique 20s ease infinite;
            z-index: -2;
        }
        
        
        body::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;utf8,<svg width="100" height="100" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"><circle cx="10" cy="10" r="1" fill="white" opacity="0.3"/><circle cx="90" cy="30" r="1.5" fill="white" opacity="0.4"/><circle cx="30" cy="80" r="1" fill="white" opacity="0.3"/><circle cx="70" cy="60" r="2" fill="white" opacity="0.5"/><circle cx="50" cy="20" r="1" fill="white" opacity="0.3"/></svg>');
            background-size: 200px 200px;
            animation: rotationLente 200s linear infinite;
            z-index: -1;
            opacity: 0.5;
            pointer-events: none;
        }

        
        .curseur-personnalise {
            width: 30px;
            height: 30px;
            border: 2px solid #fff;
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9999;
            mix-blend-mode: difference;
            transition: transform 0.2s ease;
            transform: translate(-50%, -50%);
        }
        
        .curseur-personnalise.agrandi {
            transform: translate(-50%, -50%) scale(1.5);
            background: rgba(255,255,255,0.1);
        }

        .conteneur {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
            position: relative;
            backdrop-filter: blur(10px);
        }

       
        .navigation {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 60px;
            padding: 1.2rem 2rem;
            margin-bottom: 50px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            animation: flottement 6s ease-in-out infinite;
        }

        .navigation ul {
            list-style: none;
            display: flex;
            justify-content: center;
            gap: 50px;
        }

        .navigation a {
            text-decoration: none;
            color: #fff;
            font-weight: 600;
            font-size: 1.2rem;
            padding: 10px 25px;
            border-radius: 40px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-family: 'Syne', sans-serif;
        }
        
        .navigation a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s ease;
            z-index: -1;
        }
        
        .navigation a:hover::before {
            left: 100%;
        }

        .navigation a:hover, .navigation a.actif {
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 0 0 30px rgba(255,255,255,0.3);
            transform: translateY(-3px) scale(1.05);
        }

        
        .en-tete {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 40px;
            padding: 80px 50px;
            text-align: center;
            margin-bottom: 60px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.4);
            position: relative;
            overflow: hidden;
        }
        
        .en-tete::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: rotationLente 30s linear infinite;
        }

        .en-tete h1 {
            font-size: 6rem;
            font-weight: 800;
            font-family: 'Syne', sans-serif;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #fff, #ffd700, #ff69b4, #00ffff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 10px 30px rgba(0,0,0,0.3);
            letter-spacing: 5px;
            position: relative;
        }
        
        .en-tete h1::after {
            content: '✨';
            font-size: 3rem;
            position: absolute;
            top: -20px;
            right: 20%;
            animation: flottement 3s ease-in-out infinite;
        }
        
        .en-tete h1::before {
            content: '⚡';
            font-size: 3rem;
            position: absolute;
            bottom: -20px;
            left: 20%;
            animation: flottement 4s ease-in-out infinite reverse;
        }

        .en-tete h2 {
            font-size: 2.2rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 30px;
            font-weight: 400;
            letter-spacing: 3px;
            text-transform: uppercase;
            position: relative;
            display: inline-block;
        }
        
        .en-tete h2::before, .en-tete h2::after {
            content: '✦';
            margin: 0 20px;
            font-size: 1.5rem;
            color: #ffd700;
        }

        .en-tete p {
            color: rgba(255, 255, 255, 0.8);
            max-width: 700px;
            margin: 0 auto;
            font-size: 1.3rem;
            line-height: 1.8;
        }

        
        .grille-cartes {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 40px;
            margin-top: 50px;
        }

        .carte {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 40px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }

        .carte:hover {
            transform: translateY(-20px) scale(1.02);
            border-color: rgba(255, 255, 255, 0.4);
            box-shadow: 0 40px 80px rgba(0,0,0,0.5);
        }
        
        .carte::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #ff0080, #8000ff, #00ccff, #00ff80);
            transform: scaleX(0);
            transition: transform 0.5s ease;
            transform-origin: left;
        }
        
        .carte:hover::before {
            transform: scaleX(1);
        }
        
        .carte::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%);
            border-radius: 50%;
            animation: lueur 8s ease-in-out infinite;
        }

        .carte h3 {
            font-size: 2rem;
            margin-bottom: 20px;
            font-family: 'Syne', sans-serif;
            background: linear-gradient(135deg, #fff, #ffd700);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
            z-index: 1;
        }

        .carte ul, .carte p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.1rem;
            line-height: 2;
            position: relative;
            z-index: 1;
        }

        .carte li {
            margin-bottom: 15px;
            list-style: none;
            padding-left: 30px;
            position: relative;
        }
        
        .carte li::before {
            content: '→';
            position: absolute;
            left: 0;
            color: #ffd700;
            font-weight: bold;
        }

       
        .formulaire-contact {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 60px;
            padding: 60px;
            max-width: 700px;
            margin: 0 auto;
            box-shadow: 0 30px 60px rgba(0,0,0,0.4);
            position: relative;
            overflow: hidden;
        }
        
        .formulaire-contact::before {
            content: '';
            position: absolute;
            bottom: -50%;
            right: -50%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(255,0,128,0.2) 0%, transparent 70%);
            border-radius: 50%;
            animation: lueur 10s ease-in-out infinite;
        }

        .groupe-champ {
            margin-bottom: 30px;
            position: relative;
            z-index: 1;
        }

        label {
            display: block;
            margin-bottom: 10px;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
            font-size: 1.1rem;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        input, textarea {
            width: 100%;
            padding: 15px 20px;
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 30px;
            font-size: 1.1rem;
            color: #fff;
            transition: all 0.3s ease;
            font-family: 'Space Grotesk', sans-serif;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #ffd700;
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 30px rgba(255,215,0,0.3);
        }

        textarea {
            resize: vertical;
            min-height: 150px;
        }

        .bouton {
            background: linear-gradient(135deg, #ff0080, #8000ff, #00ccff);
            background-size: 300% 300%;
            color: white;
            border: none;
            padding: 20px 40px;
            font-size: 1.3rem;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.5s ease;
            width: 100%;
            font-weight: bold;
            letter-spacing: 3px;
            text-transform: uppercase;
            animation: fondCosmique 8s ease infinite;
            border: 2px solid rgba(255,255,255,0.3);
            position: relative;
            z-index: 1;
        }

        .bouton:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            border-color: #fff;
        }

       
        .zone-messages {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 60px;
            padding: 50px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.4);
        }

        .message-item {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-left: 6px solid;
            border-image: linear-gradient(180deg, #ff0080, #8000ff, #00ccff) 1;
            padding: 30px;
            margin-bottom: 30px;
            border-radius: 30px;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }
        
        .message-item:hover {
            transform: translateX(10px);
            background: rgba(255, 255, 255, 0.1);
        }
        
        .message-item::before {
            content: '💬';
            position: absolute;
            bottom: 10px;
            right: 10px;
            font-size: 4rem;
            opacity: 0.1;
            transform: rotate(10deg);
        }

        .message-item h3 {
            font-size: 1.8rem;
            color: #ffd700;
            margin-bottom: 15px;
        }

        .message-meta {
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.6);
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px dashed rgba(255, 255, 255, 0.2);
        }

       
        .alerte {
            padding: 20px 30px;
            border-radius: 50px;
            margin-bottom: 30px;
            font-size: 1.1rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            text-align: center;
        }

        .alerte-succes {
            background: rgba(0, 255, 0, 0.2);
            color: #fff;
            border-color: #00ff00;
        }

        .alerte-erreur {
            background: rgba(255, 0, 0, 0.2);
            color: #fff;
            border-color: #ff0000;
        }

        
        .titre-page {
            font-size: 4rem;
            text-align: center;
            margin-bottom: 50px;
            font-family: 'Syne', sans-serif;
            background: linear-gradient(135deg, #fff, #ffd700, #ff69b4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: 5px;
            position: relative;
        }
        
        .titre-page::after {
            content: '✦✦✦';
            display: block;
            font-size: 2rem;
            margin-top: 10px;
            opacity: 0.7;
        }

        
        .pied-page {
            text-align: center;
            margin-top: 80px;
            color: rgba(255, 255, 255, 0.7);
            padding: 30px;
            font-size: 1.1rem;
            letter-spacing: 2px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }

        
        @media (max-width: 768px) {
            .en-tete h1 {
                font-size: 3rem;
            }
            
            .titre-page {
                font-size: 2.5rem;
            }
            
            .navigation ul {
                flex-direction: column;
                align-items: center;
                gap: 20px;
            }
            
            .formulaire-contact {
                padding: 30px;
            }
        }
    </style>
</head>
<body>
    
    <div class="curseur-personnalise" id="curseur"></div>

    <div class="conteneur">
        
        <nav class="navigation">
            <ul>
                <li><a href="?page=accueil" class="<?php echo $page_active == 'accueil' ? 'actif' : ''; ?>">Accueil</a></li>
                <li><a href="?page=contact" class="<?php echo $page_active == 'contact' ? 'actif' : ''; ?>">Contact</a></li>
                <li><a href="?page=messages" class="<?php echo $page_active == 'messages' ? 'actif' : ''; ?>">Messages</a></li>
            </ul>
        </nav>

        
        <?php if ($page_active == 'accueil'): ?>
            
            <header class="en-tete">
                <h1>Halder Palasa</h1>
                <h2>Je suis Halder palasa Explorateur de l'impossibles</h2>
                <p>Je ne crée pas juste des sites web, je façonne des expériences numériques qui défient les conventions et éveillent l'imagination.</p>
            </header>

            <div class="grille-cartes">
                <div class="carte">
                    <h3>Ma vision</h3>
                    <p>Je vois le code comme une toile, les pixels comme de la peinture, et chaque projet comme une opportunité de créer quelque chose d'extraordinaire.</p>
                </div>

                <div class="carte">
                    <h3>Mes pouvoirs 😂</h3>
                    <ul>
                        <li>Alchimie PHP/MySQL</li>
                        <li>Sortilèges JavaScript</li>
                        <li>Design dimensionnel</li>
                        <li>Réalité augmentée web</li>
                    </ul>
                </div>

                <div class="carte">
                    <h3>Univers créés</h3>
                    <ul>
                        <li>Galaxie E-commerce pour amazon</li>
                        <li>Portails interactifs</li>
                        <li>Mondes virtuels</li>
                        <li>Expériences AR/VR</li>
                    </ul>
                </div>
            </div>

        <?php elseif ($page_active == 'contact'): ?>
            <!-- CONTACT -->
            <h1 class="titre-page">Écris-moi Halder palasa</h1>

            <?php if ($message_envoye): ?>
                <div class="alerte alerte-succes">
                    ✨ Message envoyé vers l'univers de Halder palasa ! ✨
                </div>
            <?php endif; ?>

            <?php if ($erreur): ?>
                <div class="alerte alerte-erreur">
                    ⚡ <?php echo $erreur; ?> ⚡
                </div>
            <?php endif; ?>

            <form method="POST" action="?page=contact" class="formulaire-contact">
                <input type="hidden" name="action" value="envoyer_message">
                
                <div class="groupe-champ">
                    <label for="nom">Ton nom cosmique</label>
                    <input type="text" id="nom" name="nom" required placeholder="ex: Voyageur stellaire">
                </div>

                <div class="groupe-champ">
                    <label for="email">Ton email galactique</label>
                    <input type="email" id="email" name="email" required placeholder="etoile@univers.com">
                </div>

                <div class="groupe-champ">
                    <label for="sujet">Sujet de ta quête</label>
                    <input type="text" id="sujet" name="sujet" required placeholder="Une mission passionnante...">
                </div>

                <div class="groupe-champ">
                    <label for="message">Ton message interstellaire</label>
                    <textarea id="message" name="message" required placeholder="Écris ton message ici..."></textarea>
                </div>

                <button type="submit" class="bouton">Envoyer dans l'espace</button>
            </form>

        <?php elseif ($page_active == 'messages'): ?>
            <!-- MESSAGES -->
            <h1 class="titre-page">Messages de l'espace</h1>

            <div class="zone-messages">
                <?php if (empty($messages)): ?>
                    <p style="text-align: center; color: rgba(255,255,255,0.7); font-size: 1.5rem;">Aucun message spatial pour le moment...</p>
                <?php else: ?>
                    <?php foreach ($messages as $msg): ?>
                        <div class="message-item">
                            <h3>✦ <?php echo htmlspecialchars($msg['sujet']); ?> ✦</h3>
                            <p><strong>De :</strong> <?php echo htmlspecialchars($msg['nom']); ?> (<?php echo htmlspecialchars($msg['email']); ?>)</p>
                            <p><?php echo nl2br(htmlspecialchars($msg['message'])); ?></p>
                            <div class="message-meta">
                                Reçu le <?php echo htmlspecialchars($msg['date']); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

        <?php else: ?>
            <?php header('Location: ?page=accueil'); ?>
        <?php endif; ?>

        <footer class="pied-page">
            <p>⚡ Halder Palasa - Créateur d'univers numériques ⚡</p>
            <p style="font-size: 0.9rem; margin-top: 10px;">✨ L'imagination est la seule limite ✨</p>
        </footer>
    </div>

    
    <script>
        const curseur = document.getElementById('curseur');
        
        document.addEventListener('mousemove', (e) => {
            curseur.style.left = e.clientX + 'px';
            curseur.style.top = e.clientY + 'px';
        });
        
        document.querySelectorAll('a, button, input, textarea').forEach(element => {
            element.addEventListener('mouseenter', () => {
                curseur.classList.add('agrandi');
            });
            
            element.addEventListener('mouseleave', () => {
                curseur.classList.remove('agrandi');
            });
        });
    </script>
</body>
</html>