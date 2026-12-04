document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("inscription-form")
  const sujetSelect = document.getElementById("sujet")
  const autreSujetGroup = document.getElementById("autre-sujet-group")
  const successMessage = document.getElementById("success-message")

  // Affichage conditionnel du champ "Autre sujet"
  sujetSelect.addEventListener("change", function () {
    if (this.value === "autre") {
      autreSujetGroup.style.display = "block"
      document.getElementById("autre_sujet").required = true
    } else {
      autreSujetGroup.style.display = "none"
      document.getElementById("autre_sujet").required = false
    }
  })

  // Soumission du formulaire via AJAX
  form.addEventListener("submit", (e) => {
    e.preventDefault()
    const formData = new FormData(form)

    fetch(form.action, {
      method: "POST",
      body: formData,
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          form.style.display = "none"
          successMessage.style.display = "block"
          window.scrollTo({ top: 0, behavior: "smooth" })
        } else {
          alert("Erreur lors de l'inscription : " + data.message)
        }
      })
      .catch((error) => {
        console.error("Erreur JS/serveur:", error)
        alert("Une erreur est survenue. Veuillez réessayer.")
      })
  })
})
