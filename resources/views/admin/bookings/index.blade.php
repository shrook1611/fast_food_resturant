@extends('admin.main');
@section('title','bookings');



@section('content')

<div class="row">
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <h4 class="card-title">Bookings</h4>
                </div>
                @if($bookings->isEmpty())
                <div class="alert alert-info" role="alert">
                <p>No bookings found.</p>
                </div>
                @else
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>email</th>
                                <th>phone</th>
                               
                                <th>number of guests</th>
                               <th>Booking Date</th>
                              
                                <th>Delete</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bookings as $book)
                            <tr>
                                <td>{{ $loop->iteration}}</td>
                              
                                <td>{{$book->name}}</td>
                                <td>{{$book->email}}</td>
                                <td>{{$book->phone}}</td>
                                <td>{{$book->number_of_guests}}</td>
                                <td>{{$book->booking_date}}</td>

                                <td>{{$book->created_at}}</td>
                                
                               
                                <td>
                                    <a href="{{route('admin.bookings.delete',$book->id)}}" class="btn btn-danger">Delete</a> 
                                </td>


                            </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </div>
@endif
    @endsection





    </body>

    </html>