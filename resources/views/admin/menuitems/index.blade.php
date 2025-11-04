

@extends('admin.main');
@section('title','products');



@section('content')

<div class="row">

    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <h4 class="card-title">Products</h4>
                    <a href="{{route('menuitem.create')}}" type="submit" class="btn btn-primary mr-2">create</a>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                 <th>Image</th>
                                <th>Name</th>
                                <th>description</th>
                                <th>price</th>
                                <th>quantity</th>
                                <th>category</th>
                               
                                <th>Update</th>
                                <th>Delete</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach($menuitems as $menuitem)
                            <tr>
                                <td>{{ $loop->iteration}}</td>
                                <td><img src="{{asset('storage/'.$menuitem->image)}}" width="50px" alt="image"></td>
                                <td>{{$menuitem->name}}</td>
                                <td>{{$menuitem->description}}</td>
                                <td>{{$menuitem->price}}</td>
                                <td>{{$menuitem->quantity}}</td>
                                <td>{{$menuitem->menu->name}}</td>
                                <td>
                                    <a href="{{route('menuitem.edit',$menuitem->id)}}" class="btn btn-primary">Edit</a>
                                </td>
                                <td>
                                    <a href="{{route('menuitem.delete',$menuitem->id)}}" class="btn btn-danger">Delete</a>
                                </td>


                            </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </div>







    
</div>
 @endsection