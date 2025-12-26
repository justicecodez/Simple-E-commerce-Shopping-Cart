@component('mail::message')
# Low Stock Alert

**{{ $product->name }}** has only **{{ $product->stock_quantity }}** unit(s) left.

@component('mail::button', ['url' => route('auth.products')])
View Products
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
