<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
        <h1>Edit Customer</h1>

        <hr>

        <div>
            <button><a style="text-decoration: none;" href="{{route('customer.index')}}">back</a></button>
       </div>

       <br> 

       <div>
            @if($errors->any())
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{$error}}</li>
                        @endforeach
                    </ul>
            @endif
       <div>
    
       <div>
        <form method="post" action="{{route('customer.update', ['customer'=> $customer])}}">
            @csrf
            @method('put')

            <input type="text" name="name" placeholder="Name" value="{{$customer->name}}">
            <input type="text" name="email" placeholder="Email" value="{{$customer->email}}">
            <input type="text" name="course" placeholder="course" value="{{$customer->course}}">

            <button type="submit">Update</button>
        </form>
       </div>

    </div>


</body>
</html>