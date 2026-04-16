<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
        <h1>Add Customer</h1>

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
        <form method="post" action="{{route('customer.store')}}">
            @csrf
            @method('post')

            <input type="text" name="name" placeholder="Name">
            <input type="text" name="email" placeholder="Email">
            <input type="text" name="course" placeholder="course">

            <button type="submit">Submit</button>
        </form>
       </div>

    </div>


</body>
</html>