import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head, router } from "@inertiajs/react";

export default function Index({ data }) {
    const total = data.data.reduce((sum, i) => sum + i.subtotal, 0);

    return (
        <AuthenticatedLayout>
            <Head title="My Cart" />
            <div className="py-12">
                <div className="max-w-4xl mx-auto sm:px-6 lg:px-8">
                    <div className="p-6 bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                        <h2 className="mb-4 text-xl font-semibold text-white">
                            My Cart
                        </h2>
                        {data.data.length === 0 && (
                            <p className="text-white">Your cart is empty.</p>
                        )}
                        {data.data.length > 0 && (
                            <>
                                <ul>
                                    {data.data.map((i) => (
                                        <li
                                            key={i.id}
                                            className="flex items-center justify-between py-2 border-b"
                                        >
                                            <span>
                                                {i.product.name} × {i.quantity}
                                            </span>
                                            <span>${i.subtotal_fmt}</span>
                                            <div className="flex items-center gap-3">
                                                {/* Quantity changer */}
                                                <input
                                                    type="number"
                                                    min="1"
                                                    max={
                                                        i.product.stock_quantity
                                                    }
                                                    value={i.quantity}
                                                    onChange={(e) => {
                                                        const qty = parseInt(
                                                            e.target.value
                                                        );
                                                        if (qty <= 0) return;
                                                        router.put(
                                                            route(
                                                                "auth.cart.update",
                                                                i.id
                                                            ),
                                                            { quantity: qty },
                                                            {
                                                                preserveScroll: true,
                                                            }
                                                        );
                                                    }}
                                                    className="w-20 text-center border rounded dark:bg-gray-900 dark:border-gray-700"
                                                />

                                                {/* Remove button */}
                                                <button
                                                    onClick={() => {
                                                        if (
                                                            confirm(
                                                                "Remove this item?"
                                                            )
                                                        ) {
                                                            router.delete(
                                                                route(
                                                                    "auth.cart.destroy",
                                                                    i.id
                                                                ),
                                                                {
                                                                    preserveScroll: true,
                                                                }
                                                            );
                                                        }
                                                    }}
                                                    className="text-sm text-red-600 hover:underline"
                                                >
                                                    Remove
                                                </button>
                                            </div>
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
