import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head, router } from "@inertiajs/react";

export default function Index({ products }) {
    return (
        <AuthenticatedLayout>
            <Head title="Products" />
            <div className="py-12">
                <div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
                    <div className="p-6 overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                        <h2 className="mb-4 text-xl font-semibold text-white">
                            Products
                        </h2>
                        <div className="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                            {products.data.map((p) => (
                                <div
                                    key={p.id}
                                    className="p-4 border rounded dark:border-gray-700"
                                >
                                    <h3 className="font-bold text-white">
                                        {p.name}
                                    </h3>
                                    <p className="text-gray-600 dark:text-gray-400">
                                        ${p.price_fmt}
                                    </p>
                                    <p
                                        className={`text-sm ${
                                            p.in_stock
                                                ? "text-green-600"
                                                : "text-red-600"
                                        }`}
                                    >
                                        {p.in_stock
                                            ? `In stock (${p.stock_quantity})`
                                            : "Out of stock"}
                                    </p>
                                    <form
                                        onSubmit={(e) => {
                                            e.preventDefault();
                                            router.post(
                                                route("auth.cart.store"),
                                                {
                                                    product_id: p.id,
                                                    quantity: 1,
                                                },
                                                { preserveScroll: true }
                                            );
                                        }}
                                        className="mt-3"
                                    >
                                        <button
                                            type="submit"
                                            disabled={!p.in_stock}
                                            className="px-4 py-2 text-white bg-indigo-600 rounded disabled:opacity-50"
                                        >
                                            Add to cart
                                        </button>
                                    </form>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
