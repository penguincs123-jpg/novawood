import type { Metadata } from 'next';
import './globals.css';
import ClientLayout from '@/components/ClientLayout';

export const metadata: Metadata = {
  title: {
    default: 'Nova Wood — Premium Egyptian Furniture',
    template: '%s | Nova Wood',
  },
  description:
    'Nova Wood crafts premium Egyptian furniture — office desks, wardrobes, bedrooms & custom wood designs built to last.',
  keywords: ['furniture', 'Egyptian furniture', 'wood', 'office desks', 'wardrobes', 'Nova Wood'],
  authors: [{ name: 'Nova Wood' }],
  openGraph: {
    type: 'website',
    locale: 'en_US',
    url: 'https://novawood.com',
    siteName: 'Nova Wood',
    title: 'Nova Wood — Premium Egyptian Furniture',
    description: 'Handcrafted Egyptian furniture made from the finest natural wood.',
  },
};

export default function RootLayout({ children }: { children: React.ReactNode }) {
  return (
    <html lang="en" dir="ltr" suppressHydrationWarning>
      <head>
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossOrigin="anonymous" />
        <link
          href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet"
        />
      </head>
      <body>
        <ClientLayout>{children}</ClientLayout>
      </body>
    </html>
  );
}
