@include('layouts.header');
<table>
    <tr>
        <th>No</th>
        <th>Nama studio</th>
        <th>Kapasitas</th>
        <th>Date</th>

    </tr>
    <tbody>
        <tr>
            @foreach ($ResultStudio as $item => $value )
                <tr>
                    <td>{{ $item +1 }}</td>
                    <td>{{ $value->nama_studio }}</td>
                    <td>{{ $value->kapasitas }}</td>
                    <td>{{ $value->created_at }}</td>
                    
                </tr>
            @endforeach
        </tr>
    </tbody>
</table>    
@include('layouts.footer')
