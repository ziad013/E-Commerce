
<!DOCTYPE html>
<html>
<head>

    @include('admin.css')

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style type="text/css">

        .div_deg
        {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 60px;
        }
        .table_deg
        {
            border: 2px solid greenyellow;
        }
        th
        {
            background-color: skyblue;
            color: white;
            font-size: 19px;
            font-weight: bold;
            padding: 15px;
        }
        td
        {
            border: 1px solid skyblue;
            text-align: center;
            color: white;
        }
        input[type='search']
        {
            width: 500px;
            height: 60px;
            margin-left: 50px;
        }
        </style>

</head>
<body>
@include('admin.header')
@include('admin.sidebar')
<!-- Sidebar Navigation end-->
<div class="page-content">
    <div class="page-header">
        <div class="container-fluid">

            <form action="{{url('product_search')}}" method="get">
                @csrf
                <input type="search" name="search">
                <input type="submit" class="btn btn-secondary" value="Search">
            </form>


            <div class="div_deg">

                <table class="table_deg">

                    <tr>

                        <th>Product Title</th>

                        <th>Description</th>

                        <th>Category</th>

                        <th>Price</th>

                        <th>Quantity</th>

                        <th>Image</th>

                        <th>Edit</th>

                        <th>Delete</th>

                    </tr>
                    @foreach($products as $product)

                    <tr>

                        <td>{{$product->title}}</td>

                        <td>{!!Str::limit($product->description,50) !!}</td>

                        <td>{{$product->category}}</td>

                        <td>{{$product->price}}</td>

                        <td>{{$product->quantity}}</td>

                        <td>
                            <img height="120" width="120" src="product/{{$product->image}}">
                        </td>

                        <td>
                            <a href="{{url('update_product',$product->id)}}" class="btn btn-success">Edit</a>
                        </td>

                        <td>
                            <a href="{{url('delete_product',$product->id)}}" class="btn btn-danger" onclick="confirmation(event)">Delete</a>
                        </td>


                    </tr>
                    @endforeach

                </table>

            </div>
            <div class="div_deg">
                {{$products->links()}}
            </div>

        </div>
    </div>
</div>
<!-- JavaScript files-->
@include('admin.js');
</body>
</html>
