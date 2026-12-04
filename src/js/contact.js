document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("contact-form")
  const successMessage = document.getElementById("contact-success")

  form.addEventListener("submit", (e) => {
    e.preventDefault()

    const formData = new FormData(form)

    fetch("php/contact.php", {
      method: "POST",
      body: formData,
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          form.reset()
          successMessage.style.display = "block"
          setTimeout(() => {
            successMessage.style.display = "none"
          }, 5000)
        } else {
          alert("Erreur lors de l'envoi: " + data.message)
        }
      })
      .catch((error) => {
        console.error("Error:", error)
        alert("Une erreur est survenue. Veuillez réessayer.")
      })
  })
})
