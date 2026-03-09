<!DOCTYPE html>
<html>

<head>
    <title>Tambah Customer</title>
</head>

<body>

    <h2>Tambah Data Customer</h2>

    <a href="{{ route('customers.index') }}">Kembali</a>

    <br><br>

    <form action="{{ route('customers.store') }}" method="POST">
        @csrf

        <table>

            <tr>
                <td>Customer Code</td>
                <td><input type="text" name="customer_code" required></td>
            </tr>

            <tr>
                <td>Customer Name</td>
                <td><input type="text" name="customer_name" required></td>
            </tr>

            <tr>
                <td>Email</td>
                <td><input type="email" name="email" required></td>
            </tr>

            <tr>
                <td>Phone</td>
                <td><input type="text" name="phone" required></td>
            </tr>

            <tr>
                <td>Address</td>
                <td>
                    <textarea name="address" required></textarea>
                </td>
            </tr>

            <tr>
                <td>City</td>
                <td><input type="text" name="city" required></td>
            </tr>

            <tr>
                <td>Province</td>
                <td><input type="text" name="province" required></td>
            </tr>

            <tr>
                <td>Postal Code</td>
                <td><input type="text" name="postal_code" required></td>
            </tr>

            <tr>
                <td>Status</td>
                <td>
                    <select name="status">
                        <option value="1">Aktif</option>
                        <option value="0">Non Aktif</option>
                    </select>
                </td>
            </tr>

            <tr>
                <td></td>
                <td>
                    <button type="submit">Simpan</button>
                </td>
            </tr>

        </table>

    </form>

</body>

</html>
