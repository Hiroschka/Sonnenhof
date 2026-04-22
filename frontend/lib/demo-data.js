export const siteSettings = {
  siteName: 'Sonnenhof Reittherapie',
};

export const services = [
  {
    _id: 'service-1',
    title: 'Therapeutisches Reiten',
    description: 'Gezielte Foerderung von Koerperwahrnehmung, Gleichgewicht und Selbstvertrauen.',
  },
  {
    _id: 'service-2',
    title: 'Hippotherapie',
    description: 'Physiotherapeutische Behandlung auf dem Pferd mit medizinischer Begleitung.',
  },
  {
    _id: 'service-3',
    title: 'Heilpaedagogische Foerderung',
    description: 'Individuelle Unterstuetzung fuer Kinder, Jugendliche und Erwachsene.',
  },
];

export const testimonials = [
  {
    _id: 'testimonial-1',
    name: 'Familie M.',
    role: 'Elternteil',
    content: 'Unser Sohn hat durch die Reittherapie deutlich mehr Selbstvertrauen gewonnen.',
  },
  {
    _id: 'testimonial-2',
    name: 'Anna K.',
    role: 'Klientin',
    content: 'Die ruhige Atmosphaere und die Pferde helfen mir sehr beim Stressabbau.',
  },
];

export const blogPosts = [
  {
    _id: 'post-1',
    slug: 'wie-reittherapie-kindern-helfen-kann',
    title: 'Wie Reittherapie Kindern helfen kann',
    excerpt: 'Warum die Arbeit mit Pferden Entwicklung, Mut und Konzentration staerkt.',
    content:
      'Reittherapie verbindet Bewegung, Beziehung und Struktur. Besonders Kinder profitieren von der unmittelbaren Rueckmeldung des Pferdes und den wiederkehrenden Ritualen. So werden Koordination, soziale Kompetenzen und Selbstwirksamkeit gezielt gefoerdert.',
    category: 'Kinder',
    createdAt: '2026-03-10T09:00:00.000Z',
  },
  {
    _id: 'post-2',
    slug: 'ersttermin-so-laeuft-das-kennenlernen-ab',
    title: 'Ersttermin: So laeuft das Kennenlernen ab',
    excerpt: 'Ein kurzer Einblick in den Ablauf von der Anfrage bis zur ersten Einheit.',
    content:
      'Im Erstgespraech klaeren wir Ziele, Voraussetzungen und den passenden Ablauf. Danach folgt ein behutsames Kennenlernen von Hof, Team und Pferden. Schritt fuer Schritt entsteht eine vertrauensvolle Basis fuer die weitere Therapie.',
    category: 'Ablauf',
    createdAt: '2026-02-20T14:30:00.000Z',
  },
];

export function getBlogPostBySlug(slug) {
  return blogPosts.find((post) => post.slug === slug) || null;
}