<body>
    <h1>Halaman Customers</h1>

    <a href="{{ route('customers.create') }}">Tambah Data</a>

    <br><br>

    <!-- FORM SEARCH -->
    <form method="GET" action="{{ route('customers.index') }}">
        <input type="text" name="search" placeholder="Cari Customer Name..." value="{{ request('search') }}">
        <button type="submit">Search</button>
    </form>

    <br>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer Code</th>
                <th>Customer Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>City</th>
                <th>Province</th>
                <th>Postal Code</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($customers as $customer)
            <tr>
                <td>{{ $customer->id }}</td>
                <td>{{ $customer->customer_code }}</td>
                <td>{{ $customer->customer_name }}</td>
                <td>{{ $customer->email }}</td>
                <td>{{ $customer->phone }}</td>
                <td>{{ $customer->address }}</td>
                <td>{{ $customer->city }}</td>
                <td>{{ $customer->province }}</td>
                <td>{{ $customer->postal_code }}</td>
                <td>{{ $customer->status }}</td>

                <td>
                    <a href="{{ route('customers.edit', $customer->id) }}">Edit</a>

                    <form action="{{ route('customers.delete',$customer->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')

                        <button type="submit" onclick="return confirm('Yakin ingin menghapus data?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>