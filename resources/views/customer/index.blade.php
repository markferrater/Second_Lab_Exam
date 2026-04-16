<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        .btn{
            text-decoration: none;  
            text-color: #0000;
        }

        .btn2{
            border: 1px black solid;
            border-radius: 5px;
            transition: 0.5s;
        }

        .btn:hover{
            transition: 0.3s;
            background-color: black;
            color: white;
        }

        .btn2:hover{
            transition: 0.3s;
            background-color: black;
            color: white;
        }


    </style>

</head>
<body>
    <h1 style="text-align: center;">Customer Management</h1>
    <hr>

    <div>
            <button class='btn2'><a class='btn' style="text-decoration: none;" href="{{route('customer.create')}}">Create</a></button>
    </div>

    <br>

    <div>
        <table border="1" style="width: 100%; text-align: center;">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>

            @foreach($customer_data as $customer)
            <tr>
                <td>{{$customer->id}}</td>
                <td>{{$customer->name}}</td>
                <td>{{$customer->email}}</td>
                <td>{{$customer->course}}</td>

                <td><button class='btn2' ><a class='btn' href="{{route('customer.edit', ['customer' => $customer])}}">Edit</a></button></td>
                <td>
                    <form method='post' action="{{route('customer.delete',['customer' => $customer])}}">
                        @csrf
                        @method('delete')

                        <button class='btn2' type="submit"><a class='btn'>Delete</a></button>

                    </form>
                </td>
            </tr>
            @endforeach

        </table>
    </div>
    
    
</body>
</html>