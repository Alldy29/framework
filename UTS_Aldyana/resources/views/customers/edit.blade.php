<!DOCTYPE html>
<html>

<head>
    <title>Edit Customer</title>
</head>

<body>

    <h2>Edit Data Customer</h2>

    <a href="{{ route('customers.index') }}">Kembali</a>

    <br><br>

    <form action="{{ route('customers.update', $customer->id) }}" method="POST">
    @csrf
    @method('PUT')

        <table>

            <tr>
                <td>Customer Code</td>
                <td>
                    <input type="text" name="customer_code" value="{{ $customer->customer_code }}">
                </td>
            </tr>

            <tr>
                <td>Customer Name</td>
                <td>
                    <input type="text" name="customer_name" value="{{ $customer->customer_name }}">
                </td>
            </tr>

            <tr>
                <td>Email</td>
                <td>
                    <input type="email" name="email" value="{{ $customer->email }}">
                </td>
            </tr>

            <tr>
                <td>Phone</td>
                <td>
                    <input type="text" name="phone" value="{{ $customer->phone }}">
                </td>
            </tr>

            <tr>
                <td>Address</td>
                <td>
                    <textarea name="address">{{ $customer->address }}</textarea>
                </td>
            </tr>

            <tr>
                <td>City</td>
                <td>
                    <input type="text" name="city" value="{{ $customer->city }}">
                </td>
            </tr>

            <tr>
                <td>Province</td>
                <td>
                    <input type="text" name="province" value="{{ $customer->province }}">
                </td>
            </tr>

            <tr>
                <td>Postal Code</td>
                <td>
                    <input type="text" name="postal_code" value="{{ $customer->postal_code }}">
                </td>
            </tr>

            <tr>
                <td>Status</td>
                <td>
                    <select name="status">
                        <option value="1" {{ $customer->status == 1 ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ $customer->status == 0 ? 'selected' : '' }}>Non Aktif</option>
                    </select>
                </td>
            </tr>

            <tr>
                <td></td>
                <td>
                    <button type="submit">Update</button>
                </td>
            </tr>

        </table>

    </form>

</body>

</html>
