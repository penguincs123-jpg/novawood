import type { Metadata } from 'next';
import AdminGuard from './AdminGuard';

export const metadata: Metadata = {
  title: { default: 'Admin — Nova Wood', template: '%s | Admin — Nova Wood' },
  robots: { index: false, follow: false },
};

export default function AdminRootLayout({ children }: { children: React.ReactNode }) {
  return <AdminGuard>{children}</AdminGuard>;
}
