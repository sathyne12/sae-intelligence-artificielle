import { Brain, Calendar, Clock, MapPin, Users, Sparkles, ChevronRight } from "lucide-react"
import { Button } from "@/components/ui/button"
import { Card } from "@/components/ui/card"
import { Header } from "@/components/header"
import Link from "next/link"

export default function Home() {
  return (
    <main className="min-h-screen bg-background circuit-bg">
      {/* Header Section */}
      <Header />

      {/* Hero Section */}
      <section className="relative overflow-hidden">
        {/* Decorative elements */}
        <div className="absolute inset-0 opacity-20">
          <div className="absolute top-20 left-10 w-40 h-40 bg-accent/30 rounded-full blur-3xl" />
          <div className="absolute bottom-20 right-10 w-60 h-60 bg-primary/30 rounded-full blur-3xl" />
        </div>

        <div className="relative container mx-auto px-4 py-12 md:py-20">
          {/* Main Title */}
          <div className="text-center max-w-4xl mx-auto">
            <h2 className="text-4xl md:text-6xl lg:text-7xl font-bold text-balance mb-6 leading-tight">
              L'ESPRIT
              <br />
              <span className="text-accent">ARTIFICIEL</span>
            </h2>
            <p className="text-lg md:text-xl lg:text-2xl text-muted-foreground text-balance mb-8 leading-relaxed">
              Explorer les mystères de l'apprentissage machine et ses applications.
            </p>
            <Link href="/inscription">
              <Button
                size="lg"
                className="glow-accent text-base md:text-lg px-8 py-6 bg-accent text-accent-foreground hover:bg-accent/90"
              >
                Inscription gratuite
                <ChevronRight className="ml-2 h-5 w-5" />
              </Button>
            </Link>
          </div>
        </div>
      </section>

      {/* Info Section */}
      <section className="py-12 md:py-16">
        <div className="container mx-auto px-4">
          <div className="grid md:grid-cols-2 gap-8 max-w-5xl mx-auto">
            {/* Left Column - Details */}
            <Card className="p-6 md:p-8 bg-card border-border">
              <h2 className="text-2xl md:text-3xl font-bold mb-6 text-foreground">Informations Clés</h2>

              <div className="space-y-6">
                <div className="flex items-start gap-4">
                  <div className="bg-accent/20 p-3 rounded-lg shrink-0">
                    <Calendar className="h-6 w-6 text-accent" />
                  </div>
                  <div>
                    <p className="font-semibold text-foreground text-lg">12 mars 2026</p>
                    <p className="text-muted-foreground text-sm">Mercredi</p>
                  </div>
                </div>

                <div className="flex items-start gap-4">
                  <div className="bg-accent/20 p-3 rounded-lg shrink-0">
                    <Clock className="h-6 w-6 text-accent" />
                  </div>
                  <div>
                    <p className="font-semibold text-foreground text-lg">9h00 à 12h00</p>
                    <p className="text-muted-foreground text-sm">Conférences: 9h15 à 10h45</p>
                  </div>
                </div>

                <div className="flex items-start gap-4">
                  <div className="bg-accent/20 p-3 rounded-lg shrink-0">
                    <MapPin className="h-6 w-6 text-accent" />
                  </div>
                  <div>
                    <p className="font-semibold text-foreground text-lg">Grand Amphithéâtre</p>
                    <p className="text-muted-foreground text-sm">Bâtiment GEA</p>
                    <p className="text-muted-foreground text-sm">IUT du Littoral Côte d'Opale</p>
                    <p className="text-muted-foreground text-sm">19 rue Louis David, 62100 Calais</p>
                  </div>
                </div>

                <div className="flex items-start gap-4">
                  <div className="bg-accent/20 p-3 rounded-lg shrink-0">
                    <Users className="h-6 w-6 text-accent" />
                  </div>
                  <div>
                    <p className="font-semibold text-foreground text-lg">~100 personnes attendues</p>
                    <p className="text-muted-foreground text-sm">Places limitées</p>
                  </div>
                </div>
              </div>
            </Card>

            {/* Right Column - Topics */}
            <Card className="p-6 md:p-8 bg-card border-border">
              <h2 className="text-2xl md:text-3xl font-bold mb-6 text-foreground">Thématiques</h2>

              <div className="space-y-6">
                <div className="flex items-start gap-4">
                  <div className="bg-primary/20 p-3 rounded-lg shrink-0">
                    <Sparkles className="h-6 w-6 text-primary" />
                  </div>
                  <div>
                    <p className="font-semibold text-foreground text-lg">Intelligence Artificielle Générative</p>
                    <p className="text-muted-foreground text-sm leading-relaxed">
                      Découvrez les dernières avancées en génération de contenu par IA
                    </p>
                  </div>
                </div>

                <div className="flex items-start gap-4">
                  <div className="bg-primary/20 p-3 rounded-lg shrink-0">
                    <Brain className="h-6 w-6 text-primary" />
                  </div>
                  <div>
                    <p className="font-semibold text-foreground text-lg">Intelligence Artificielle Prédictive</p>
                    <p className="text-muted-foreground text-sm leading-relaxed">
                      Explorez les modèles d'apprentissage et de prédiction
                    </p>
                  </div>
                </div>

                <div className="mt-8 pt-6 border-t border-border">
                  <p className="text-sm font-semibold text-accent mb-2">PUBLIC</p>
                  <p className="text-foreground text-lg">Tout le monde, même débutants</p>
                  <p className="text-muted-foreground text-sm mt-2">Aucune connaissance préalable requise</p>
                </div>
              </div>
            </Card>
          </div>
        </div>
      </section>

      {/* Speakers Section */}
      <section className="py-12 md:py-16 bg-secondary/30">
        <div className="container mx-auto px-4">
          <div className="max-w-4xl mx-auto text-center mb-12">
            <h2 className="text-3xl md:text-4xl font-bold mb-4 text-foreground">Intervenants Phares</h2>
            <p className="text-muted-foreground text-lg">Des experts passionnés pour vous guider</p>
          </div>

          <div className="grid sm:grid-cols-2 gap-6 max-w-3xl mx-auto">
            <Card className="p-6 md:p-8 text-center bg-card border-border">
              <div className="w-24 h-24 mx-auto mb-4 bg-accent/20 rounded-full flex items-center justify-center">
                <Users className="h-12 w-12 text-accent" />
              </div>
              <h3 className="text-xl md:text-2xl font-bold mb-2 text-foreground">Alice Dupont</h3>
              <p className="text-muted-foreground mb-4">Ingénieure en Informatique</p>
              <p className="text-sm text-muted-foreground leading-relaxed">
                Spécialiste en apprentissage machine et applications industrielles
              </p>
            </Card>

            <Card className="p-6 md:p-8 text-center bg-card border-border">
              <div className="w-24 h-24 mx-auto mb-4 bg-primary/20 rounded-full flex items-center justify-center">
                <Users className="h-12 w-12 text-primary" />
              </div>
              <h3 className="text-xl md:text-2xl font-bold mb-2 text-foreground">Nathan Dubois</h3>
              <p className="text-muted-foreground mb-4">Chercheur en IA</p>
              <p className="text-sm text-muted-foreground leading-relaxed">
                Expert en intelligence artificielle à l'IUT
              </p>
            </Card>
          </div>
        </div>
      </section>

      {/* CTA Section */}
      <section className="py-16 md:py-20">
        <div className="container mx-auto px-4">
          <Card className="max-w-3xl mx-auto p-8 md:p-12 text-center bg-card border-border glow-accent">
            <h2 className="text-3xl md:text-4xl font-bold mb-4 text-foreground">Entrée Gratuite</h2>
            <p className="text-lg text-muted-foreground mb-8 leading-relaxed">Sur inscription via le site web</p>
            <div className="space-y-4">
              <Link href="/inscription">
                <Button
                  size="lg"
                  className="w-full sm:w-auto bg-accent text-accent-foreground hover:bg-accent/90 text-lg px-12 py-6"
                >
                  S'inscrire maintenant
                  <ChevronRight className="ml-2 h-5 w-5" />
                </Button>
              </Link>
              <p className="text-sm text-muted-foreground">Inscription recommandée - Places limitées</p>
            </div>
          </Card>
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
