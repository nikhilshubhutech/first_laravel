<x-layout>
    <style>
        th,td{
            width: 200px;
        }

        th,td,thead,tbody,table{
            border: 1px solid black;
        }
    </style>
    <div class=" min-h-screen flex flex-col justify-center items-center">
        <h2 class="text-4xl">User List</h2>
        <table>
            <thead>
                <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
            </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone }}</td>
                    </tr>
                    @endforeach
            </tbody>
        </table>
    </div>
</x-layout>