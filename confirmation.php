<?php
require_once 'config.php';

// Récupération des paramètres de retour de Mastercard
$resultIndicator = isset($_GET['resultIndicator']) ? $_GET['resultIndicator'] : '';
$sessionVersion = isset($_GET['sessionVersion']) ? $_GET['sessionVersion'] : '';
$orderId = isset($_GET['orderId']) ? $_GET['orderId'] : '';
$amount = isset($_GET['amount']) ? $_GET['amount'] : '';

// Log des paramètres reçus pour debug
error_log("Confirmation - resultIndicator: " . $resultIndicator);
error_log("Confirmation - sessionVersion: " . $sessionVersion);
error_log("Confirmation - orderId: " . $orderId);
error_log("Confirmation - amount: " . $amount);

$status = '';
$message = '';
$icon = '';
$title = '';

// Traitement simple basé sur le resultIndicator
if (!empty($resultIndicator)) {
    // Logique simple : si resultIndicator est long, considérer comme succès
    if (strlen($resultIndicator) > 10) {
        $status = 'success';
        $message = 'Votre don a été traité avec succès !';
        $icon = '✅';
        $title = 'Paiement Réussi';
    } else {
        $status = 'error';
        $message = 'Le paiement a échoué. Veuillez réessayer.';
        $icon = '❌';
        $title = 'Paiement Échoué';
    }
} else {
    $status = 'warning';
    $message = 'Informations de transaction incomplètes.';
    $icon = '⚠️';
    $title = 'Transaction Incomplète';
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?> - Winner ASBL</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <style>
        .confirmation-container {
            max-width: 600px;
            margin: 0 auto;
            text-align: center;
            padding: 60px 40px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            border: 1px solid #e5e7eb;
        }
        
        .status-icon {
            font-size: 5em;
            margin-bottom: 30px;
            display: block;
        }
        
        .status-title {
            font-size: 2.2em;
            font-weight: 700;
            margin-bottom: 15px;
            color: #1f2937;
        }
        
        .status-message {
            font-size: 1.2em;
            font-weight: 400;
            margin-bottom: 40px;
            color: #6b7280;
            line-height: 1.6;
        }
        
        .order-details {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 30px;
            margin: 30px 0;
            text-align: left;
        }
        
        .order-details h3 {
            color: #1f2937;
            font-size: 1.3em;
            font-weight: 600;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .detail-row:last-child {
            border-bottom: none;
        }
        
        .detail-label {
            font-weight: 500;
            color: #6b7280;
        }
        
        .detail-value {
            font-weight: 600;
            color: #1f2937;
        }
        

        
        .back-btn {
            display: inline-block;
            padding: 18px 32px;
            background: #10b981;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1.1em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.2s ease;
            margin-top: 20px;
            min-width: 200px;
        }
        
        .back-btn:hover {
            background: #059669;
        }
        
        .back-btn:active {
            background: #047857;
        }
        
        /* Couleurs selon le statut */
        .success .status-icon { color: #10b981; }
        .success .status-title { color: #10b981; }
        .success .back-btn { background: #10b981; }
        .success .back-btn:hover { background: #059669; }
        
        .error .status-icon { color: #ef4444; }
        .error .status-title { color: #ef4444; }
        .error .back-btn { background: #ef4444; }
        .error .back-btn:hover { background: #dc2626; }
        
        .warning .status-icon { color: #f59e0b; }
        .warning .status-title { color: #f59e0b; }
        .warning .back-btn { background: #f59e0b; }
        .warning .back-btn:hover { background: #d97706; }
        
        .info .status-icon { color: #3b82f6; }
        .info .status-title { color: #3b82f6; }
        .info .back-btn { background: #3b82f6; }
        .info .back-btn:hover { background: #2563eb; }
        
        .thank-you-message {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
        }
        
        .thank-you-message h2 {
            font-size: 1.5em;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .thank-you-message p {
            font-size: 1em;
            opacity: 0.9;
            margin: 0;
        }
        
        @media (max-width: 768px) {
            .confirmation-container {
                padding: 40px 25px;
                margin: 20px;
            }
            
            .status-icon {
                font-size: 4em;
            }
            
            .status-title {
                font-size: 1.8em;
            }
            
            .order-details {
                padding: 20px;
            }
            
            .detail-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="confirmation-container <?php echo $status; ?>">
            <div class="status-icon"><?php echo $icon; ?></div>
            <h1 class="status-title"><?php echo htmlspecialchars($title); ?></h1>
            <p class="status-message"><?php echo htmlspecialchars($message); ?></p>
            
            <?php if ($status === 'success'): ?>
            <div class="thank-you-message">
                <h2>Merci pour votre générosité !</h2>
                <p>Votre don aide directement les enfants atteints d'hydrocéphalie à recevoir les soins dont ils ont besoin.</p>
            </div>
            <?php endif; ?>
            
            <?php if ($orderId || $amount || $resultIndicator): ?>
            <div class="order-details">
                <h3>Détails de la transaction</h3>
                
                <?php if ($orderId): ?>
                <div class="detail-row">
                    <span class="detail-label">Numéro de commande :</span>
                    <span class="detail-value"><?php echo htmlspecialchars($orderId); ?></span>
                </div>
                <?php endif; ?>
                
                <?php if ($amount): ?>
                <div class="detail-row">
                    <span class="detail-label">Montant du don :</span>
                    <span class="detail-value">$<?php echo number_format($amount, 2); ?></span>
                </div>
                <?php endif; ?>
                
                <div class="detail-row">
                    <span class="detail-label">Statut :</span>
                    <span class="detail-value"><?php echo ucfirst($status); ?></span>
                </div>
                
                <?php if (!empty($sessionVersion)): ?>
                <div class="detail-row">
                    <span class="detail-label">Version de session :</span>
                    <span class="detail-value"><?php echo htmlspecialchars($sessionVersion); ?></span>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($resultIndicator)): ?>
                <div class="detail-row">
                    <span class="detail-label">Indicateur de résultat :</span>
                    <span class="detail-value"><?php echo htmlspecialchars($resultIndicator); ?></span>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            
            <a href="index.php" class="back-btn">Retour à Winner ASBL</a>
        </div>
    </div>
</body>
</html>
