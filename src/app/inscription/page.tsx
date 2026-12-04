"use client"

import type React from "react"

import { useState } from "react"
import { Header } from "@/components/header"
import { Button } from "@/components/ui/button"
import { Card } from "@/components/ui/card"
import { ChevronRight, ChevronDown } from "lucide-react"

const CONFERENCE_TOPICS = [
  {
    id: "sujet1",
    title: "Comprendre l'IA prédictive : comment les machines apprennent à anticiper ?",
  },
  {
    id: "sujet2",
    title: "IA générative : comment une machine peut-elle créer du texte, des images ou de la musique ?",
  },
  {
    id: "sujet3",
    title: "IA et vérité : comment éviter les hallucinations et les erreurs ?",
  },
  {
    id: "sujet4",
    title: "Les impacts de l'IA sur la société : entre opportunités et inquiétudes",
  },
  {
    id: "sujet5",
    title: "L'IA dans la vie quotidienne : ce que vous utilisez déjà sans le savoir",
  },
  {
    id: "sujet6",
    title: "Création artistique : la collaboration humain–IA",
  },
  {
    id: "sujet7",
    title: "IA éthique : comment créer des machines responsables ?",
  },
  {
    id: "sujet8",
    title: "Le futur de l'IA : quelles évolutions dans 5 à 10 ans ?",
  },
  {
    id: "sujet9",
    title: "Comment fonctionne un modèle d'IA ? Explication simple et intuitive",
  },
  {
    id: "sujet10",
    title: "Construire une IA : de la donnée au modèle déployé",
  },
  {
    id: "sujet11",
    title: "Deepfakes, fausses informations et cybersécurité",
  },
  {
    id: "sujet12",
    title: "IA et écologie : quel est le vrai coût environnemental ?",
  },
  {
    id: "sujet13",
    title: "L'IA expliquée aux enfants (ou aux non-technophiles)",
  },
  {
    id: "sujet14",
    title: "Le rôle de l'humain dans un monde rempli d'IA",
  },
  {
    id: "sujet15",
    title: "Les coulisses de l'IA générative : du texte au multimodal",
  },
]

export default function InscriptionPage() {
  const [formData, setFormData] = useState({
    nom: "",
    prenom: "",
    email: "",
    entreprise: "",
    fonction: "",
    recontacter: false,
    sujetConferenceSelect: "",
    sujetConference: "",
  })

  const [submitted, setSubmitted] = useState(false)
  const [topicsOpen, setTopicsOpen] = useState(false)

  const handleChange = (e: React.ChangeEvent<HTMLInputElement | HTMLTextAreaElement | HTMLSelectElement>) => {
    const { name, value, type } = e.target
    const checked = (e.target as HTMLInputElement).checked

    setFormData((prev) => ({
      ...prev,
      [name]: type === "checkbox" ? checked : value,
    }))
  }

  const handleTopicSelect = (topicId: string) => {
    setFormData((prev) => ({
      ...prev,
      sujetConferenceSelect: topicId,
      sujetConference: "",
    }))
    setTopicsOpen(false)
  }

  const handleOtherSelect = () => {
    setFormData((prev) => ({
      ...prev,
      sujetConferenceSelect: "autre",
    }))
  }

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault()
    console.log("[v0] Form submitted:", formData)
    setSubmitted(true)
  }

  if (submitted) {
    return (
      <main className="min-h-screen bg-background circuit-bg">
        <Header />
        <div className="container mx-auto px-4 py-20">
          <Card className="max-w-2xl mx-auto p-8 md:p-12 text-center bg-card border-border">
            <div className="mb-6">
              <div className="w-16 h-16 mx-auto bg-accent/20 rounded-full flex items-center justify-center mb-4">
                <ChevronRight className="h-8 w-8 text-accent rotate-[-90deg]" />
              </div>
            </div>
            <h1 className="text-3xl md:text-4xl font-bold mb-4 text-foreground">Inscription confirmée !</h1>
            <p className="text-lg text-muted-foreground mb-8">
              Merci pour votre inscription à "L'Esprit Artificiel". Un email de confirmation a été envoyé à{" "}
              <strong>{formData.email}</strong>.
            </p>
            <p className="text-muted-foreground mb-8">
              Nous vous attendons le 12 mars 2026 au Grand Amphithéâtre de l'IUT Littoral Côte d'Opale.
            </p>
            <Button
              onClick={() => (window.location.href = "/")}
              className="bg-accent text-accent-foreground hover:bg-accent/90"
            >
              Retour à l'accueil
            </Button>
          </Card>
        </div>
      </main>
    )
  }

  return (
    <main className="min-h-screen bg-background circuit-bg">
      <Header />

      <section className="py-12 md:py-20">
        <div className="container mx-auto px-4">
          <div className="max-w-2xl mx-auto">
            <div className="text-center mb-12">
              <h1 className="text-4xl md:text-5xl font-bold mb-4 text-foreground">Inscription</h1>
              <p className="text-lg text-muted-foreground">
                Rejoignez-nous pour cette conférence exceptionnelle sur l'intelligence artificielle
              </p>
            </div>

            <Card className="p-8 md:p-10 bg-card border-border">
              <form onSubmit={handleSubmit} className="space-y-6">
                {/* Nom */}
                <div>
                  <label htmlFor="nom" className="block text-sm font-semibold text-foreground mb-2">
                    Nom *
                  </label>
                  <input
                    type="text"
                    id="nom"
                    name="nom"
                    value={formData.nom}
                    onChange={handleChange}
                    required
                    className="w-full px-4 py-2 rounded-lg bg-input border border-border text-foreground placeholder-muted-foreground focus:outline-none focus:ring-2 focus:ring-accent"
                    placeholder="Votre nom"
                  />
                </div>

                {/* Prénom */}
                <div>
                  <label htmlFor="prenom" className="block text-sm font-semibold text-foreground mb-2">
                    Prénom *
                  </label>
                  <input
                    type="text"
                    id="prenom"
                    name="prenom"
                    value={formData.prenom}
                    onChange={handleChange}
                    required
                    className="w-full px-4 py-2 rounded-lg bg-input border border-border text-foreground placeholder-muted-foreground focus:outline-none focus:ring-2 focus:ring-accent"
                    placeholder="Votre prénom"
                  />
                </div>

                {/* Email */}
                <div>
                  <label htmlFor="email" className="block text-sm font-semibold text-foreground mb-2">
                    Adresse email *
                  </label>
                  <input
                    type="email"
                    id="email"
                    name="email"
                    value={formData.email}
                    onChange={handleChange}
                    required
                    className="w-full px-4 py-2 rounded-lg bg-input border border-border text-foreground placeholder-muted-foreground focus:outline-none focus:ring-2 focus:ring-accent"
                    placeholder="vous@example.com"
                  />
                </div>

                {/* Entreprise */}
                <div>
                  <label htmlFor="entreprise" className="block text-sm font-semibold text-foreground mb-2">
                    Nom de l'entreprise
                  </label>
                  <input
                    type="text"
                    id="entreprise"
                    name="entreprise"
                    value={formData.entreprise}
                    onChange={handleChange}
                    className="w-full px-4 py-2 rounded-lg bg-input border border-border text-foreground placeholder-muted-foreground focus:outline-none focus:ring-2 focus:ring-accent"
                    placeholder="Votre entreprise"
                  />
                </div>

                {/* Fonction functionnelle */}
                <div>
                  <label htmlFor="fonction" className="block text-sm font-semibold text-foreground mb-2">
                    Fonction professionnelle
                  </label>
                  <input
                    type="text"
                    id="fonction"
                    name="fonction"
                    value={formData.fonction}
                    onChange={handleChange}
                    className="w-full px-4 py-2 rounded-lg bg-input border border-border text-foreground placeholder-muted-foreground focus:outline-none focus:ring-2 focus:ring-accent"
                    placeholder="Votre fonction"
                  />
                </div>

                {/* Accord de contact */}
                <div className="flex items-start gap-3">
                  <input
                    type="checkbox"
                    id="recontacter"
                    name="recontacter"
                    checked={formData.recontacter}
                    onChange={handleChange}
                    className="mt-1 w-4 h-4 rounded border-border bg-input cursor-pointer accent-accent"
                  />
                  <label htmlFor="recontacter" className="text-sm text-foreground cursor-pointer">
                    J'accepte d'être recontacté pour des informations supplémentaires et futures conférences
                  </label>
                </div>

                {/* Sujet de conférence */}
                <div>
                  <label className="block text-sm font-semibold text-foreground mb-4">
                    Sujet de conférence que vous souhaiteriez
                  </label>

                  {/* Expandable Topics Button */}
                  <button
                    type="button"
                    onClick={() => setTopicsOpen(!topicsOpen)}
                    className="w-full flex items-center justify-between px-4 py-3 rounded-lg bg-input border border-border text-foreground hover:bg-input/80 transition-colors"
                  >
                    <span className="text-sm">
                      {formData.sujetConferenceSelect
                        ? formData.sujetConferenceSelect === "autre"
                          ? "Autre - Proposer un sujet"
                          : CONFERENCE_TOPICS.find((t) => t.id === formData.sujetConferenceSelect)?.title
                        : "Cliquez pour sélectionner un sujet"}
                    </span>
                    <ChevronDown className={`h-5 w-5 transition-transform ${topicsOpen ? "rotate-180" : ""}`} />
                  </button>

                  {/* Topics List */}
                  {topicsOpen && (
                    <div className="mt-3 space-y-2 p-4 rounded-lg bg-secondary/30 border border-border">
                      {CONFERENCE_TOPICS.map((topic) => (
                        <label
                          key={topic.id}
                          className="flex items-start gap-3 p-3 rounded-lg hover:bg-secondary/50 cursor-pointer transition-colors"
                        >
                          <input
                            type="radio"
                            name="sujetConferenceSelect"
                            value={topic.id}
                            checked={formData.sujetConferenceSelect === topic.id}
                            onChange={() => handleTopicSelect(topic.id)}
                            className="mt-1 w-4 h-4 rounded-full border-border bg-input cursor-pointer accent-accent"
                          />
                          <span className="text-sm text-foreground">{topic.title}</span>
                        </label>
                      ))}

                      {/* Autre option */}
                      <label className="flex items-start gap-3 p-3 rounded-lg hover:bg-secondary/50 cursor-pointer transition-colors border-t border-border pt-3 mt-3">
                        <input
                          type="radio"
                          name="sujetConferenceSelect"
                          value="autre"
                          checked={formData.sujetConferenceSelect === "autre"}
                          onChange={handleOtherSelect}
                          className="mt-1 w-4 h-4 rounded-full border-border bg-input cursor-pointer accent-accent"
                        />
                        <span className="text-sm text-foreground font-medium">Autre - Proposer mon propre sujet</span>
                      </label>
                    </div>
                  )}
                </div>

                {/* Custom proposal field */}
                {formData.sujetConferenceSelect === "autre" && (
                  <div>
                    <label htmlFor="sujetConference" className="block text-sm font-semibold text-foreground mb-2">
                      Votre proposition de sujet
                    </label>
                    <textarea
                      id="sujetConference"
                      name="sujetConference"
                      value={formData.sujetConference}
                      onChange={handleChange}
                      className="w-full px-4 py-2 rounded-lg bg-input border border-border text-foreground placeholder-muted-foreground focus:outline-none focus:ring-2 focus:ring-accent resize-none"
                      placeholder="Décrivez votre suggestion de sujet de conférence..."
                      rows={4}
                    />
                  </div>
                )}

                {/* Submit Button */}
                <div className="pt-4">
                  <Button
                    type="submit"
                    className="w-full bg-accent text-accent-foreground hover:bg-accent/90 text-base py-3 font-semibold"
                  >
                    Confirmer l'inscription
                    <ChevronRight className="ml-2 h-5 w-5" />
                  </Button>
                  <p className="text-xs text-muted-foreground text-center mt-4">* Champs obligatoires</p>
                </div>
              </form>
            </Card>
          </div>
        </div>
      </section>

      {/* Footer */}
      <footer className="border-t border-border py-8 md:py-12 bg-secondary/20">
        <div className="container mx-auto px-4">
          <div className="max-w-4xl mx-auto text-center">
            <p className="text-sm text-muted-foreground mb-4">
              Organisateurs: IUTLCO spécifiquement Mme Fernandez, Mme Paoou, M. Synave et les étudiants
            </p>
            <div className="flex flex-wrap justify-center gap-4 text-sm text-muted-foreground">
              <span>Laboratoire LISIC</span>
              <span>•</span>
              <span>ULCO Côte d'Opale</span>
              <span>•</span>
              <span>#AILCO2026</span>
            </div>
          </div>
        </div>
      </footer>
    </main>
  )
}
