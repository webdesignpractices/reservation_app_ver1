<x-layout>
    <x-slot:title>サインアップ</x-slot:title>
        <form action="{{route('user.store')}}" method="post">  
            @csrf   
            <h1>新規登録</h1>
            <div>
                <label>お名前</label>
                <input type="text" name="name" value="{{old('name')}}">
            </div>
            @error('name')
             <p class="error">{{$message}}</p>
            @enderror 
            <div>
                <label>メールアドレス</label>
                <input type="email" name="email" value="{{old('email')}}">
            </div> 
            @error('email')
             <p class="error">{{$message}}</p>
            @enderror 
                         
            <div>
                <label>パスワード</label>
                <input type="password" name="password">
            </div>   
            @error('password')
             <p class="error">{{$message}}</p>
            @enderror 
                                
            <div>
                <label>パスワード(確認用)</label>
                <input type="password" name="password_confirmation">
            </div>    
            <button type="submit">登録する</button>
        </form>

</x-layout>