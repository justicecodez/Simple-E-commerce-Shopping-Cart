@component('mail::message')
# Daily Sales Report – {{ today()->format('Y-m-d') }}

<table width="100%" cellpadding="6" cellspacing="0" border="1" style="border-collapse: collapse;">
    <thead>
        <tr style="background-color: #f4f4f4;">
            <th align="left">Product</th>
            <th align="right">Units</th>
            <th align="right">Revenue</th>
        </tr>
    </thead>
    <tbody>
        @foreach($sold as $row)
            <tr>
                <td>{{ $row['product'] }}</td>
                <td align="right">{{ $row['qty'] }}</td>
                <td align="right">
                    ${{ number_format($row['revenue'] / 100, 2) }}
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<br>

Thanks,<br>
{{ config('app.name') }}
@endcomponent
