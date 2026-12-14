<x-admin.layout>
    <x-slot:title>予約編集</x-slot:title>

    <div>
        <form action="{{route('admin.update.reservation', $appointment->id)}}" method="post">
            @csrf
            @method('PATCH')
        @php
        $startAt = $appointment->start_at;
        $date = $startAt->format('Y-m-d');
        $time = $startAt->format('H:i');
        $endAt = $appointment->end_at;
        $endDate = $endAt->format('Y-m-d');
        $endTime = $endAt->format('H:i');
        @endphp
        <p>開始：{{ $date }} {{ $time }} ～　終了： {{ $endTime }}</p>
        <input type="hidden" name="start_at" value="{{ $date }} {{ $time }}">

        <h2>選択されているメニュー</h2>
        @foreach($services as $service)
        <div  class="menu-container">
            <input type="checkbox" name="service_ids[]" value="{{$service->id}}" id="service_{{$service->id}}"
            {{in_array($service->id, old('service_ids',session('selected.service_ids', $appointment->services->pluck('id')->all()))) ? 'checked' : ''}}>
            <label for="service_{{$service->id}}">
            <div>
                <p>メニュー：<span>{{$service->name}}</span></p>               
                <p>所要時間：<span>{{$service->formatted_duration}}</span></p>                
                <p>料金:<span>{{$service->formatted_price}}</span></p>                
            </div>
            </label>
        </div>
        @endforeach
            <div>
                <h2>選択されているスタイリスト</h2>
            @foreach($staff_s as $staff)
                <div class="staff_container">
                    <input type="radio" 
                            name="staff_id" 
                            value="{{$staff->id}}" 
                            id="staff_{{$staff->id}}" 
                    {{(string) old('staff_id', $appointment->staff_id) === (string) $staff->id ? 'checked' :''}}>
                    <label for="staff_{{$staff->id}}">
                        <span>スタイリスト名：</span>
                        <span>{{$staff->name}}</span><br>
                        
                        <span>{{$staff->description}}</span>
                    </label>
                </div>        
            @endforeach
            </div>
            @php
            $defaultCustomerType = $appointment->user_id ? 'member' : 'guest';
            $customerType = old('customerType', $defaultCustomerType);
            @endphp
            <div>
                <h2>顧客情報</h2>
                <select name="customer_type" id="customer_type">
                    <option value="member" {{old('customer_type','member') === 'member' ? 'selected' : ' '}}>
                        既存会員から選ぶ
                    </option>
                    <option value="guest" {{old('customer_type') === 'guest' ? 'selected' : ' '}}>
                        ゲスト（非会員・電話）
                    </option>
                </select>
                
                <div id="member_select_box">
                    <label for="member_search">会員検索</label>
                    <input
                        type="text"
                        id="member_search"
                        placeholder="会員名を入力して検索"
                        autocomplete="off"
                    >
                    <input
                        type="hidden"
                        name="user_id"
                        id="user_id"
                        value="{{ old('user_id', $appointment->user_id ?? '' )}}"
                    >
                    <ul id="member_results"></ul>
                </div>
                <script>
                    document.addEventListener('DOMContentLoaded', () => {
                        const searchInput = document.getElementById('member_search');
                        const hiddenUserId = document.getElementById('user_id');
                        const resultsList = document.getElementById('member_results');

                        //bladeの$usersをJS配列に変換
                        const users = @json($users->map(fn($u) => ['id' => $u->id, 'name' => $u->name, 'tel' => $u->tel]));
                        //old('user_id')で選択済みのIDがある場合は検索欄に名前を復元する
                        if(hiddenUserId.value){
                            const selectedUser = users.find(u => String(u.id) === String(hiddenUserId.value));
                            if(selectedUser) {
                                searchInput.value = selectedUser.name;
                            }
                        }
                        const renderResults = (filteredUsers) => {
                            resultsList.innerHTML = '';

                            if(filteredUsers.length === 0){
                                resultsList.innerHTML = '<li style="padding: 8px; color: #666;">該当する会員が見つかりません</li>'
                                resultsList.style.display = 'block';
                                return;
                            }

                            filteredUsers.forEach(user => {
                                const li = document.createElement('li');
                                li.className = 'member-result-item';

                                const nameSpan = document.createElement('span');
                                nameSpan.textContent = user.name;

                                const telSpan = document.createElement('span');
                                telSpan.className = 'member-result-tel';
                                telSpan.textContent = user.tel ? ` (${user.tel}) `: '';

                                li.appendChild(nameSpan);
                                li.appendChild(telSpan);

                                li.style.padding = '8px';
                                li.style.cursor = 'pointer';

                                li.addEventListener('click', () => {
                                    searchInput.value = user.tel ? `${user.name} (${user.tel})` :user.name;
                                    hiddenUserId.value = user.id;
                                    resultsList.classList.add('is-hidden');
                                });

                                resultsList.appendChild(li);

                            });

                        };

                        searchInput.addEventListener('input', () => {
                            const rawKeyword = searchInput.value.trim();
                            const keyword = searchInput.value.trim().toLowerCase();
                            const normalizedKeyword = rawKeyword.replace(/-/g, '');

                            hiddenUserId.value = '';

                            if(keyword === ''){
                                resultsList.style.display = 'none';
                                return;
                            }

                            const matched = users.filter(user => {
                                const nameMatch = user.name.toLowerCase().includes(keyword)
                                const rawTel = String(user.tel ?? '')
                                const normalizedTel = rawTel.replace(/-/g , '');

                                const telMatch = rawTel.includes(rawKeyword) ||
                                (normalizedKeyword !== '' && normalizedTel.includes(normalizedKeyword));

                                return nameMatch && telMatch;
                        });

                            renderResults(matched);
                        });
                        document.addEventListener('click', (e) => {
                            if(!e.target.closest('#member_select_box')){
                                resultsList.style.display = 'none';
                            }
                        });
                    });
                </script>
                <div id="guest_input_box">
                    <label>ゲストお名前</label>
                    <input type="text" name="guest_name" id="guest_name" value="{{ old('guest_name', $appointment->guest_name ?? '' )}}">
                    <label>ゲスト電話番号</label>
                    <input type="text" name="guest_tel" id="guest_tel" value="{{ old('guest_tel', $appointment->guest_tel ?? '')}}">
                </div>
                <script>
                    document.addEventListener('DOMContentLoaded' , () =>{
                        const customerTypeSelect = document.getElementById('customer_type');
                        const memberBox = document.getElementById('member_select_box');
                        const guestBox = document.getElementById('guest_input_box');

                        const memberSelect = document.getElementById('user_id');
                        const guestNameInput = document.getElementById('guest_name');
                        const guestTelInput = document.getElementById('guest_tel');

                        const toggleCustomerFields = () => {
                            const isGuest = customerTypeSelect.value === 'guest';

                            //表示・非表示の切替
                            memberBox.style.display = isGuest ? 'none' : 'flex';
                            guestBox.style.display = isGuest ? 'flex' : 'none';

                            //使わないほうのフォーム要素をdisabledにして送信対象から外す
                            memberSelect.disabled = isGuest;
                            guestNameInput.disabled = !isGuest;
                            guestTelInput.disabled = !isGuest;

                            //会員選択に戻したときにゲスト入力をリセットしたい場合
                            if(!isGuest){
                                guestNameInput.value = '';
                                guestTelInput.value = '';
                            }
                        };
                        //初期表示時の状態を反映(old()の復元にも対応)
                        toggleCustomerFields();
                        //選択変更時に切替
                        customerTypeSelect.addEventListener('change',toggleCustomerFields);
                    });
                </script>   
                <div class="note">
                    <label>備考</label>
                    <input type="text" name="memo" value="{{old("memo")}}">
                </div>
            </div>
            <div class="next_button">
                <button type="submit">編集を確定する</button>
            </div>
        </form>
    </div>    
</x-admin.layout>