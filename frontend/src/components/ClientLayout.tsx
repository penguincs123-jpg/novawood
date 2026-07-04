'use client';

import { TranslationProvider } from '@/lib/translations';
import Navbar from '@/components/Navbar';
import Footer from '@/components/Footer';
import Toast from '@/components/Toast';

export default function ClientLayout({ children }: { children: React.ReactNode }) {
  return (
    <TranslationProvider>
      <Navbar />
      <main style={{ paddingTop: 'var(--header-h)' }}>
        {children}
      </main>
      <Footer />
      <Toast />
    </TranslationProvider>
  );
}
