
@include('layouts.header');
            <table>
                 <thead>
                    <tr>
                        <th>No</th>
                        <th>Durasi </th>
                        <th>Tanggal </th>
                        <th>Studio </th>
                        <th>Flim </th>
          
                    </tr>
                 </thead>
                 <tbody>
                        @foreach ($ResultJadwal as $item => $value)
                            <tr>
                                 <td>{{$item +1}}</td>
                                 <td>{{ $value->waktu_tayang }} </td>
                                 <td>{{ $value->tanggal_tayang }} </td>
                                    <td>{{ $value->studio->nama_studio ?? '-' }}</td>
                                    <td>{{ $value->flim->judul ?? '-' }}</td>                                   
                            </tr>
                        @endforeach
                 </tbody>

            </table>
            @include('layouts.footer');
   