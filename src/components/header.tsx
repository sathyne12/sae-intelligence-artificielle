import Image from "next/image"
import Link from "next/link"

export function Header() {
  return (
    <header className="border-b border-border bg-background/95 backdrop-blur supports-[backdrop-filter]:bg-background/60">
      <div className="container mx-auto px-4 py-4 flex items-center justify-between">
        {/* Logo on the left */}
        <Link href="/" className="flex items-center gap-3 hover:opacity-80 transition-opacity">
          <Image src="/logo-iut.png" alt="IUT Logo" width={50} height={50} className="w-12 h-12" />
        </Link>

        {/* Title in the middle */}
        <div className="absolute left-1/2 transform -translate-x-1/2 text-center">
          <h1 className="text-xl md:text-2xl font-bold text-foreground">L'Esprit Artificiel</h1>
          <p className="text-xs md:text-sm text-muted-foreground">12 Mars 2026 - IUT Littoral Côte d'Opale</p>
        </div>

        {/* Navigation on the right */}
        <nav className="flex items-center gap-4">
          <Link
            href="/inscription"
            className="px-4 py-2 rounded-lg bg-accent text-accent-foreground hover:bg-accent/90 transition-colors text-sm font-medium"
          >
            S'inscrire
          </Link>
        </nav>
      </div>
    </header>
  )
}
