import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head } from '@inertiajs/react';

export default function Index({ data }) {
  const total = data.data.reduce((sum, i) => sum + i.subtotal, 0);
  return (
    <AuthenticatedLayout>
      <Head title="My Cart" />
      <div className="py-12">
        <div className="max-w-4xl mx-auto sm:px-6 lg:px-8">
          <div className="p-6 bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
            <h2 className="mb-4 text-xl font-semibold text-white">My Cart</h2>
            {data.data.length === 0 && <p class="text-white">Your cart is empty.</p>}
            {data.data.length > 0 && (
              <>
                <ul>
                  {data.data.map(i => (
                    <li key={i.id} className="flex items-center justify-between py-2 border-b">
                      <span>{i.product.name} × {i.quantity}</span>
                      <span>${i.subtotal_fmt}</span>
                    </li>
                  ))}
                </ul>
                <div className="mt-4 font-bold text-right">
                  Total: ${(total / 100).toFixed(2)}
                </div>
              </>
            )}
          </div>
        </div>
      </div>
    </AuthenticatedLayout>
  );
}
