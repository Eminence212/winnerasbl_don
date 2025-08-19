<?php
// Inclusion des fichiers de configuration et fonctions
require_once 'config.php';

// Traitement du formulaire
$amount = "1"; // Valeur par défaut
$sessionId = "";
$sessionVersion = "";
$error = null;

if ($_POST && isset($_POST['amount'])) {
    $amount = sanitizeInput($_POST['amount']);
    
    if (validateAmount($amount)) {
        $sessionResult = createPaymentSession($amount, $merchant, $apipassword, $currency, $returnUrl, $sessionEndpoint);
        $sessionId = $sessionResult['sessionId'];
        $sessionVersion = $sessionResult['sessionVersion'];
        $error = $sessionResult['error'];
    } else {
        $error = "Montant invalide. Veuillez entrer un montant entre 1$ et 10,000$.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faire un Don - Winner ASBL</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <script src="https://ap-gateway.mastercard.com/checkout/version/59/checkout.js" 
            data-error="errorCallback" data-cancel="cancelCallback"></script>
    <script src="script.js"></script>
</head>
<body>
    <div class="container">
        <div class="content">
            <?php if ($error): ?>
                <div class="error-message">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($_POST && $sessionId): ?>
                <div class="success-message">
                    Session de paiement créée avec succès !
                </div>
                

                
                <div class="amount-display">
                    <div class="amount">$<?php echo number_format($amount, 2); ?></div>
                    <div class="label">Montant du don</div>
                </div>
                
                <button class="payment-btn" onclick="Checkout.showPaymentPage();">
                    <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4zM18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z"/>
                    </svg>
                    Faire un don sécurisé
                </button>
                
                <div class="security-info">
                    <h3>🔒 Paiement 100% Sécurisé</h3>
                    <p>Vos informations sont sécurisées et ne seront jamais partagées. Ensemble, construisons un avenir meilleur pour ces enfants extraordinaires.</p>
                </div>
                
            <?php else: ?>
                <div class="form-section">
                  
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="amount">Montant du don (USD)</label>
                            <div class="amount-input">
                                <span class="currency-symbol">$</span>
                                <input type="number" 
                                       id="amount" 
                                       name="amount" 
                                       value="<?php echo htmlspecialchars($amount); ?>"
                                       min="1" 
                                       max="10000" 
                                       step="0.01" 
                                       required 
                                       placeholder="Montant">
                            </div>
                        </div>
                        
                        <button type="submit" class="submit-btn">
                            Faire un don sécurisé
                        </button>
                    </form>
                </div>
                
                <div class="security-info">
                    <h3>🔒 Paiement 100% Sécurisé</h3>
                    <p>Vos informations sont sécurisées et ne seront jamais partagées. Ensemble, construisons un avenir meilleur pour ces enfants extraordinaires.</p>
                    <div class="payment-methods">
                        <span>Méthodes de paiement</span>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script type="text/javascript">
        // Configuration de Checkout si sessionId est disponible
        <?php if ($sessionId): ?>
        configureCheckout('<?php echo $sessionId; ?>', '<?php echo $sessionVersion; ?>', <?php echo $amount; ?>, '<?php echo $merchant; ?>');
        <?php endif; ?>
    </script>
</body>
</html>