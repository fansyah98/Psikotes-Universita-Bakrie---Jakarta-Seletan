
@include('layouts.header');
            <table>
                 <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Flim </th>
                        <th>Nama Durasi </th>
                        <th>Nama Rating </th>
                        <th>Nama Genre </th>
          
                    </tr>
                 </thead>
                 <tbody>
                        @foreach ($ResultFlim as $item => $value)
                            <tr>
                                 <td>{{$item +1}}</td>
                                 <td>{{ $value->judul }} </td>
                                 <td>{{ $value->durasi }} </td>
                                 <td>{{ $value->rating }} </td>
                                 <td>{{ $value->genre }} </td>
                                
                            </tr>
                        @endforeach
                 </tbody>

            </table>
            @include('layouts.footer');
   