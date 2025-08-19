// Fonction pour créer une alerte personnalisée
function showCustomAlert(title, message, type = "info", callback = null) {
  // Créer l'overlay
  const overlay = document.createElement("div");
  overlay.className = "custom-alert-overlay";

  // Créer l'alerte
  const alert = document.createElement("div");
  alert.className = "custom-alert";

  // Définir l'icône et la couleur selon le type
  let icon, headerClass;
  switch (type) {
    case "error":
      icon = "❌";
      headerClass = "error";
      break;
    case "success":
      icon = "✅";
      headerClass = "success";
      break;
    case "warning":
      icon = "⚠️";
      headerClass = "warning";
      break;
    default:
      icon = "ℹ️";
      headerClass = "";
  }

  alert.innerHTML = `
   
    <div class="custom-alert-body">
      <p class="custom-alert-message">${message}</p>
    </div>
    <div class="custom-alert-footer">
      <button class="custom-alert-btn primary" onclick="closeCustomAlert()">OK</button>
    </div>
  `;

  // Ajouter au DOM
  document.body.appendChild(overlay);
  document.body.appendChild(alert);

  // Focus sur le bouton OK
  setTimeout(() => {
    const okButton = alert.querySelector(".custom-alert-btn");
    if (okButton) okButton.focus();
  }, 100);

  // Stocker le callback
  if (callback) {
    alert.dataset.callback = "true";
    window.alertCallback = callback;
  }
}

// Fonction pour fermer l'alerte personnalisée
function closeCustomAlert() {
  const overlay = document.querySelector(".custom-alert-overlay");
  const alert = document.querySelector(".custom-alert");

  if (overlay) overlay.remove();
  if (alert) {
    alert.remove();

    // Exécuter le callback si présent
    if (alert.dataset.callback && window.alertCallback) {
      window.alertCallback();
      window.alertCallback = null;
    }
  }
}

// Fermer l'alerte avec la touche Escape
document.addEventListener("keydown", function (e) {
  if (e.key === "Escape") {
    closeCustomAlert();
  }
});

// Fermer l'alerte en cliquant sur l'overlay
document.addEventListener("click", function (e) {
  if (e.target.classList.contains("custom-alert-overlay")) {
    closeCustomAlert();
  }
});

// Fonction de gestion des erreurs de paiement
function errorCallback(error) {
  showCustomAlert(
    "Erreur de Paiement",
    "Une erreur s'est produite lors du traitement de votre paiement. Veuillez réessayer.",
    "error",
    () => (window.location = "http://localhost:8080")
  );
}

// Fonction de gestion de l'annulation de paiement
function cancelCallback() {
  showCustomAlert(
    "Paiement Annulé",
    "Votre paiement a été annulé. Vous pouvez réessayer à tout moment.",
    "warning"
  );
}

// Configuration de Checkout si sessionId est disponible
function configureCheckout(sessionId, sessionVersion, amount, merchant) {
  if (sessionId) {
    Checkout.configure({
      session: {
        id: sessionId,
        version: sessionVersion,
      },
      order: {
        amount: function () {
          return amount;
        },
        currency: "USD",
        description: "Don à " + merchant,
      },
      interaction: {
        merchant: {
          name: merchant,
          address: {
            line1: "Kinshasa",
            line2: "RDC",
          },
        },
      },
    });
  }
}

// Validation du formulaire
function validateAmount(amount) {
  const numAmount = parseFloat(amount);
  if (isNaN(numAmount) || numAmount < 1 || numAmount > 10000) {
    showCustomAlert(
      "Montant Invalide",
      "Veuillez entrer un montant valide entre 1$ et 10,000$.",
      "warning"
    );
    return false;
  }
  return true;
}

// Formatage du montant pour l'affichage
function formatAmount(amount) {
  return parseFloat(amount).toFixed(2);
}

// Animation de chargement pour les boutons
function showLoading(button) {
  const originalText = button.innerHTML;
  button.innerHTML = '<span class="loading-spinner"></span> Traitement...';
  button.disabled = true;
  return originalText;
}

function hideLoading(button, originalText) {
  button.innerHTML = originalText;
  button.disabled = false;
}
