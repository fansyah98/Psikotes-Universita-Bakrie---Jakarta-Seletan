
@include('layouts.header');
            <table>
                 <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Kursi </th>
                        <th>ID Studio </th>
                
                    </tr>
                 </thead>
                 <tbody>    
                        @foreach ($ResultKursi as $item => $value)
                            <tr>
                                 <td>{{$item +1}}</td>
                                 <td>{{ $value->nomor_kursi }} </td>
                                 <td>{{ $value->stduio->studio->nama }} </td>

                                 
                            </tr>
                        @endforeach
                 </tbody>

            </table>
            @include('layouts.footer');
   