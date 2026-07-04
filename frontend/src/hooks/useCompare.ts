import { useState, useEffect } from 'react';

export interface CompareProduct {
  id: number;
  name: string;
  slug: string;
  price: string;
  salePrice: string | null;
  thumbnail: string | null;
  material: string | null;
  woodType: string | null;
  color: string | null;
  dimensions: string | null;
  weight: string | null;
}

export const useCompare = () => {
  const [compareItems, setCompareItems] = useState<CompareProduct[]>([]);

  useEffect(() => {
    const stored = localStorage.getItem('nova_wood_compare');
    if (stored) {
      try {
        setCompareItems(JSON.parse(stored));
      } catch (e) {
        console.error('Error loading compare items:', e);
      }
    }
  }, []);

  const addToCompare = (product: CompareProduct) => {
    if (compareItems.some(item => item.id === product.id)) {
      return { success: false, message: 'Product is already in the comparison list.' };
    }
    if (compareItems.length >= 4) {
      return { success: false, message: 'You can compare a maximum of 4 products.' };
    }

    const updated = [...compareItems, product];
    setCompareItems(updated);
    localStorage.setItem('nova_wood_compare', JSON.stringify(updated));
    return { success: true, message: 'Product added to comparison list.' };
  };

  const removeFromCompare = (productId: number) => {
    const updated = compareItems.filter(item => item.id !== productId);
    setCompareItems(updated);
    localStorage.setItem('nova_wood_compare', JSON.stringify(updated));
    return { success: true, message: 'Product removed from comparison list.' };
  };

  const clearCompare = () => {
    setCompareItems([]);
    localStorage.removeItem('nova_wood_compare');
    return { success: true, message: 'Comparison list cleared.' };
  };

  const isInCompare = (productId: number) => {
    return compareItems.some(item => item.id === productId);
  };

  return {
    compareItems,
    addToCompare,
    removeFromCompare,
    clearCompare,
    isInCompare
  };
};
