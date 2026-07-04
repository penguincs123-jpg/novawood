'use client';

import React, { createContext, useContext, useState, useCallback } from 'react';

interface ToastItem {
  id: string;
  message: string;
  type: 'success' | 'error' | 'info';
}

interface ToastContextType {
  showToast: (message: string, type?: ToastItem['type']) => void;
}

const ToastContext = createContext<ToastContextType>({
  showToast: () => {},
});

export const useToast = () => useContext(ToastContext);

function ToastMessage({ item, onRemove }: { item: ToastItem; onRemove: (id: string) => void }) {
  React.useEffect(() => {
    const t = setTimeout(() => onRemove(item.id), 3500);
    return () => clearTimeout(t);
  }, [item.id, onRemove]);

  const icon = item.type === 'success' ? '✓' : item.type === 'error' ? '✕' : 'ℹ';

  return (
    <div className={`nw-toast ${item.type}`}>
      <span style={{
        width: 22, height: 22, borderRadius: '50%',
        background: item.type === 'success' ? '#22c55e' : item.type === 'error' ? '#ef4444' : 'var(--nw-wood)',
        color: '#fff', display: 'flex', alignItems: 'center', justifyContent: 'center',
        fontSize: '0.75rem', fontWeight: 700, flexShrink: 0,
      }}>
        {icon}
      </span>
      <span style={{ flex: 1, lineHeight: 1.4 }}>{item.message}</span>
      <button
        onClick={() => onRemove(item.id)}
        style={{ background: 'none', border: 'none', color: 'rgba(255,255,255,0.5)', cursor: 'pointer', padding: 0, fontSize: '1rem', lineHeight: 1 }}
        aria-label="Dismiss"
      >
        ×
      </button>
    </div>
  );
}

export function ToastProvider({ children }: { children: React.ReactNode }) {
  const [toasts, setToasts] = useState<ToastItem[]>([]);

  const showToast = useCallback((message: string, type: ToastItem['type'] = 'info') => {
    const id = Math.random().toString(36).slice(2);
    setToasts(prev => [...prev, { id, message, type }]);
  }, []);

  const removeToast = useCallback((id: string) => {
    setToasts(prev => prev.filter(t => t.id !== id));
  }, []);

  return (
    <ToastContext.Provider value={{ showToast }}>
      {children}
      <div className="nw-toast-container" aria-live="polite">
        {toasts.map(t => (
          <ToastMessage key={t.id} item={t} onRemove={removeToast} />
        ))}
      </div>
    </ToastContext.Provider>
  );
}

// Standalone Toast component (renders nothing, used as a marker for ClientLayout)
export default function Toast() {
  return null; // Actual toasts are rendered via ToastProvider
}
