<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    @vite(['resources/css/app.css','resources/js/app.js']) 
    <title>{{$title ?? 'トップページ'}}</title>
</head>
    <header class = "header">
            <div class="logo">
                <ul>
                    <li><a href="{{route('admin.dashboard')}}">Hair Salon</a></li>
                    <li><p>{{\App\Services\BookingAuth::actorName()}}さん</p></li>
                </ul>
            </div>

        <nav class="nav">
            <ul>
                @if(\App\Services\BookingAuth::isStaffOrAdmin())
                
                <li>
                <form action="{{route('admin.logout')}}" method="post">
                @csrf
                <button type="submit">ログアウト</button>
                </form>
                </li>
                @else

                <li><a href="{{route('admin.login')}}">ログイン</a></li>
                
                @endif
            </ul>
        </nav> 
    </header>
<body>
    

    <div class="container">
        <div class="main">
            {{$slot}}
        </div>
    </div>
</body>
</html>